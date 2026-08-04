<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Exception;

class EstimateStatusSeeder extends Seeder
{
    public function run(): void
    {
        try {
            DB::table('estimate_statuses')->insert([
                ['id' => 1, 'name' => 'DRAFT'],
                ['id' => 2, 'name' => 'SENT'],
                ['id' => 3, 'name' => 'ACCEPTED'],
                ['id' => 4, 'name' => 'REJECTED'],
            ]);
        } catch (Exception $e) {
            //
        }
    }
}
