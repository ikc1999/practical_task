<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Only run this if we're using PostgreSQL
        if (DB::connection()->getDriverName() !== 'pgsql') {
            return;
        }

        // 1. Enable RLS on core tables
        $tables = ['contacts', 'tasks', 'invoices', 'estimates', 'activities', 'attachments'];
        foreach ($tables as $table) {
            DB::statement("ALTER TABLE {$table} ENABLE ROW LEVEL SECURITY;");
        }

        // 2. Create the AI read-only role (must run as superuser)
        try {
            DB::statement("DO $$ BEGIN
                IF NOT EXISTS (SELECT FROM pg_catalog.pg_roles WHERE rolname = 'ai_readonly') THEN
                    CREATE ROLE ai_readonly WITH LOGIN PASSWORD 'ai_readonly_password';
                END IF;
            END $$;");
            
            DB::statement("GRANT USAGE ON SCHEMA public TO ai_readonly;");
            DB::statement("GRANT SELECT ON ALL TABLES IN SCHEMA public TO ai_readonly;");
            DB::statement("ALTER DEFAULT PRIVILEGES IN SCHEMA public GRANT SELECT ON TABLES TO ai_readonly;");
        } catch (\Exception $e) {
            // Might fail if not superuser, but necessary for the AI pipeline
        }

        // 3. Define RLS Policies for the contacts table
        // Contacts policy:
        // Admin: all
        // Manager: sales_manager_id = crm.current_user_id
        // Member: lead_generator_id = crm.current_user_id
        $contactPolicy = "
        CREATE POLICY ai_contacts_policy ON contacts FOR SELECT TO ai_readonly USING (
            current_setting('crm.current_user_role', true) = 'ADMIN' 
            OR (current_setting('crm.current_user_role', true) = 'MANAGER' AND sales_manager_id = NULLIF(current_setting('crm.current_user_id', true), '')::bigint)
            OR (current_setting('crm.current_user_role', true) = 'MEMBER' AND lead_generator_id = NULLIF(current_setting('crm.current_user_id', true), '')::bigint)
        );
        ";
        DB::statement($contactPolicy);

        // 4. Define inherited RLS Policies for child tables
        // They join back to the contacts table to check access
        $dependentTables = ['tasks', 'invoices', 'estimates', 'activities', 'attachments'];
        foreach ($dependentTables as $table) {
            $policy = "
            CREATE POLICY ai_{$table}_policy ON {$table} FOR SELECT TO ai_readonly USING (
                EXISTS (
                    SELECT 1 FROM contacts c 
                    WHERE c.id = {$table}.contact_id 
                    AND (
                        current_setting('crm.current_user_role', true) = 'ADMIN' 
                        OR (current_setting('crm.current_user_role', true) = 'MANAGER' AND c.sales_manager_id = NULLIF(current_setting('crm.current_user_id', true), '')::bigint)
                        OR (current_setting('crm.current_user_role', true) = 'MEMBER' AND c.lead_generator_id = NULLIF(current_setting('crm.current_user_id', true), '')::bigint)
                    )
                )
            );
            ";
            DB::statement($policy);
        }
    }

    public function down(): void
    {
        if (DB::connection()->getDriverName() !== 'pgsql') {
            return;
        }

        $tables = ['tasks', 'invoices', 'estimates', 'activities', 'attachments', 'contacts'];
        foreach ($tables as $table) {
            DB::statement("DROP POLICY IF EXISTS ai_{$table}_policy ON {$table};");
            DB::statement("ALTER TABLE {$table} DISABLE ROW LEVEL SECURITY;");
        }
    }
};
