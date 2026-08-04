<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AiQuery;
use App\Http\Requests\AiQueryRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use OpenAI\Laravel\Facades\OpenAI;
use PHPSQLParser\PHPSQLParser;
use Exception;

/**
 * Handles AI natural language query operations and SQL generation.
 */
class AiAssistantController extends Controller
{
    /**
     * Process a natural language query using AI and execute read-only PostgreSQL query with RLS.
     *
     * @param AiQueryRequest $request The incoming validated AI query request containing the natural language query.
     * @return \Illuminate\Http\JsonResponse JSON response containing the generated SQL and query results, or error details.
     */
    public function query(AiQueryRequest $request)
    {
        // Fallback to Admin User (ID 1) if not authenticated for testing purposes
        $user = $request->user() ?? \App\Models\User::find(1);
        
        if (!$user) {
            return response()->json(['error' => 'No testing user found.'], 401);
        }

        $userQuery = $request->input('query');

        // 1. Define schema context for the LLM
        $schemaContext = "
            You are a PostgreSQL expert for a CRM system. 
            Analyze the user's natural language request and generate a read-only SQL query to fulfill it.

            You MUST respond with a strict JSON object containing two keys:
            1. \"sql\": The raw PostgreSQL query string. Do not include markdown formatting or explanations. Ensure it is a single SELECT statement.
            2. \"interpretation\": A one-line, user-friendly restatement of how you interpreted their question (e.g. 'Showing all open tasks for your contacts.').

            Schema:
            - contacts (id, first_name, last_name, email, phone, company_name, sales_manager_id, lead_generator_id)
            - tasks (id, contact_id, assigned_to, title, description, due_date, task_status_id (1:OPEN, 2:IN_PROGRESS, 3:DONE))
            - invoices (id, contact_id, invoice_number, amount, currency, issue_date, due_date, invoice_status_id (1:DRAFT, 2:SENT, 3:PAID, 4:OVERDUE), paid_at)
            - activities (id, contact_id, user_id, activity_type_id (1:CALL, 2:EMAIL, 3:MEETING, 4:NOTE), body, occurred_at)

            Example valid response:
            {
                \"sql\": \"SELECT * FROM contacts\",
                \"interpretation\": \"Finding all your contacts.\"
            }
            ";

        $sqlQuery = null;

        try {
            // 2. Call Groq API enforcing JSON output
            $apiKey = env('GROQ_API_KEY');
            if (empty($apiKey)) {
                throw new Exception("GROQ_API_KEY is not configured.");
            }

            $url = "https://api.groq.com/openai/v1/chat/completions";

            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Authorization' => "Bearer {$apiKey}",
            ])->post($url, [
                'model' => 'llama-3.3-70b-versatile',
                'messages' => [
                    [
                        'role' => 'user',
                        'content' => $schemaContext . "\n\nUser Question: " . $userQuery
                    ]
                ],
                'temperature' => 0.1,
                'response_format' => ['type' => 'json_object']
            ]);

            if (!$response->successful()) {
                throw new Exception("Groq API Error: " . $response->body());
            }

            $content = $response->json('choices.0.message.content');
            $json = json_decode($content, true);

            if (!$json || !isset($json['sql']) || !isset($json['interpretation'])) {
                throw new Exception("LLM returned invalid JSON structure.");
            }

            $sqlQuery = trim($json['sql']);
            $interpretation = $json['interpretation'];
            
            // 3. Strict AST SQL Validation
            $parser = new PHPSQLParser();
            $parsed = $parser->parse($sqlQuery);

            if (!$parsed || !isset($parsed['SELECT'])) {
                throw new Exception("The query must be a valid SELECT statement.");
            }

            // Reject any DML, DDL, or multiple statements
            $forbiddenTopLevelKeys = ['INSERT', 'UPDATE', 'DELETE', 'DROP', 'CREATE', 'ALTER', 'TRUNCATE', 'REPLACE', 'SET', 'SHOW'];
            foreach ($forbiddenTopLevelKeys as $key) {
                if (isset($parsed[$key])) {
                    throw new Exception("Forbidden statement type detected.");
                }
            }

            // Recursive function to deeply search the AST for forbidden words (CTE writes, system tables, functions)
            $forbiddenStrings = ['pg_sleep', 'pg_catalog', 'information_schema', 'pg_authid', 'pg_shadow'];
            $checkAstNodes = function($node) use (&$checkAstNodes, $forbiddenStrings) {
                if (is_array($node)) {
                    foreach ($node as $k => $v) {
                        $checkAstNodes($v);
                    }
                } elseif (is_string($node)) {
                    $upperNode = strtoupper($node);
                    foreach ($forbiddenStrings as $forbidden) {
                        if (str_contains($upperNode, strtoupper($forbidden))) {
                            throw new Exception("Forbidden system reference or function detected.");
                        }
                    }
                    // Reject writes inside CTEs (WITH)
                    if (str_contains($upperNode, 'INSERT ') || str_contains($upperNode, 'UPDATE ') || str_contains($upperNode, 'DELETE ')) {
                        throw new Exception("Forbidden DML operation detected inside the query.");
                    }
                }
            };
            
            $checkAstNodes($parsed);

            // 4. Execute with RLS, Read-Only Role, Timeouts, and Row Limits
            $results = [];
            
            DB::transaction(function () use ($user, $sqlQuery, &$results) {
                $role = $user->roles->first()->name ?? 'MEMBER';
                
                // Enforce Statement Timeout (5 seconds)
                DB::statement("SET LOCAL statement_timeout = '5s'");

                // Set the session variables for RLS
                DB::statement("SET LOCAL crm.current_user_id = '{$user->id}'");
                DB::statement("SET LOCAL crm.current_user_role = '{$role}'");
                
                // Switch to the ai_readonly role for execution
                DB::statement("SET LOCAL ROLE ai_readonly");
                
                // Execute the generated query safely wrapped in a derived table to guarantee LIMIT 1000
                $safeQuery = "SELECT * FROM ({$sqlQuery}) AS ai_query LIMIT 1000";
                
                $results = DB::select($safeQuery);
                
                // Reset role
                DB::statement("RESET ROLE");
            });

            // 5. Log the query
            AiQuery::create([
                'user_id' => $user->id,
                'question' => $userQuery,
                'generated_sql' => $sqlQuery,
                'was_blocked' => false,
                'row_count' => count($results)
            ]);

            return response()->json([
                'sql' => $sqlQuery,
                'interpretation' => $interpretation,
                'results' => $results
            ]);

        } catch (Exception $e) {
            // Provide a neutral error response to avoid leaking parser internals
            $neutralMessage = "Your query could not be safely executed or parsed.";
            
            AiQuery::create([
                'user_id' => $user->id,
                'question' => $userQuery,
                'generated_sql' => $sqlQuery ?? null,
                'was_blocked' => true,
                'block_reason' => mb_substr($e->getMessage(), 0, 255)
            ]);

            return response()->json([
                'error' => $neutralMessage,
                'details' => env('APP_DEBUG') ? $e->getMessage() : null
            ], 400);
        }
    }
}
