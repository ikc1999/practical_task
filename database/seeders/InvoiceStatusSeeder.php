<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Exception;

class InvoiceStatusSeeder extends Seeder
{
    public function run(): void
    {
        try {
            DB::table('invoice_statuses')->insert([
                ['id' => 1, 'name' => 'DRAFT'],
                ['id' => 2, 'name' => 'SENT'],
                ['id' => 3, 'name' => 'PAID'],
                ['id' => 4, 'name' => 'OVERDUE'],
            ]);
        } catch (Exception $e) {
            //
        }
    }
}
