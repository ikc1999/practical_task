<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Auth;

class GenerateExportJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $userId;
    protected $entity;
    protected $modelClass;

    public function __construct($userId, $entity)
    {
        $this->userId = $userId;
        $this->entity = $entity;
        
        $this->modelClass = match($entity) {
            'contacts' => \App\Models\Contact::class,
            'tasks' => \App\Models\Task::class,
            'invoices' => \App\Models\Invoice::class,
            default => null,
        };
    }

    public function handle()
    {
        if (!$this->modelClass) return;

        // Login the user so Global Scopes (RLS) automatically apply!
        Auth::loginUsingId($this->userId);

        $exportDir = public_path('exports');
        if (!file_exists($exportDir)) {
            mkdir($exportDir, 0755, true);
        }

        $filename = "{$this->entity}_{$this->userId}.csv";
        $filePath = $exportDir . '/' . $filename;
        $statusPath = $exportDir . "/{$this->entity}_{$this->userId}_status.json";

        file_put_contents($statusPath, json_encode(['status' => 'processing']));

        $file = fopen($filePath, 'w');

        // Write CSV headers (fetch from first record if it exists)
        $firstRecord = $this->modelClass::first();
        if ($firstRecord) {
            fputcsv($file, array_keys($firstRecord->toArray()));
        }

        // Process in chunks to prevent memory exhaustion
        $this->modelClass::query()->chunk(500, function ($records) use ($file) {
            foreach ($records as $record) {
                fputcsv($file, $record->toArray());
            }
        });

        fclose($file);

        // Mark as completed
        file_put_contents($statusPath, json_encode([
            'status' => 'completed', 
            'file' => $filename
        ]));
    }
}
