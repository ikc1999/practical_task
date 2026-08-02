<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Task;
use Exception;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $taskStatusIds = [1, 2, 3]; // 1: OPEN, 2: IN_PROGRESS, 3: DONE
        $tasks = [];
        for ($i = 1; $i <= 25; $i++) {
            // Assign to the manager or member of that contact
            $salesManagerId = $i % 2 == 0 ? 2 : 3;
            $leadGeneratorId = $i % 2 == 0 ? 4 : 5;
            $assigneeId = rand(0, 1) ? $salesManagerId : $leadGeneratorId;
            
            $tasks[] = [
                'contact_id' => rand(1, 15),
                'assigned_to' => $assigneeId,
                'title' => 'Task ' . $i,
                'due_date' => now()->addDays(rand(-5, 15)),
                'task_status_id' => $taskStatusIds[array_rand($taskStatusIds)],
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        try {
            DB::table('tasks')->insert($tasks);
        } catch (Exception $e) {
            // Ignore if tables are not yet created
        }
    }
}
