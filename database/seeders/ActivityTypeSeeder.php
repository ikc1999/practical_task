<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Exception;

class ActivityTypeSeeder extends Seeder
{
    public function run(): void
    {
        try {
            DB::table('activity_types')->insert([
                ['id' => 1, 'name' => 'CALL'],
                ['id' => 2, 'name' => 'EMAIL'],
                ['id' => 3, 'name' => 'MEETING'],
                ['id' => 4, 'name' => 'NOTE'],
            ]);
        } catch (Exception $e) {
            //
        }
    }
}
