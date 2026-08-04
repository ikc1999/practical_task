<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ExportController extends Controller
{
    public function initiate(Request $request, $entity)
    {
        $validEntities = ['contacts', 'tasks', 'invoices'];
        if (!in_array($entity, $validEntities)) {
            return response()->json(['error' => 'Invalid entity for export'], 400);
        }

        \App\Jobs\GenerateExportJob::dispatch($request->user()->id, $entity);

        return response()->json([
            'message' => 'Export job started',
            'status_url' => "/api/exports/{$entity}/status"
        ], 202);
    }

    public function status(Request $request, $entity)
    {
        $userId = $request->user()->id;
        $statusPath = public_path("exports/{$entity}_{$userId}_status.json");

        if (!file_exists($statusPath)) {
            return response()->json(['status' => 'pending']);
        }

        $statusData = json_decode(file_get_contents($statusPath), true);
        
        if ($statusData['status'] === 'completed') {
            return response()->json([
                'status' => 'completed',
                'download_url' => "/api/exports/{$entity}/download"
            ]);
        }

        return response()->json(['status' => $statusData['status']]);
    }

    public function download(Request $request, $entity)
    {
        $userId = $request->user()->id;
        $filePath = public_path("exports/{$entity}_{$userId}.csv");

        if (!file_exists($filePath)) {
            return response()->json(['error' => 'Export not found'], 404);
        }

        return response()->download($filePath)->deleteFileAfterSend(true);
    }
}
