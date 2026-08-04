<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Exception;

class TaskStatusSeeder extends Seeder
{
    public function run(): void
    {
        try {
            DB::table('task_statuses')->insert([
                ['id' => 1, 'name' => 'OPEN'],
                ['id' => 2, 'name' => 'IN_PROGRESS'],
                ['id' => 3, 'name' => 'DONE'],
            ]);
        } catch (Exception $e) {
            //
        }
    }
}
