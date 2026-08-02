<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Invoice;
use Exception;

class InvoiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $invoiceStatusIds = [1, 2, 3, 4]; // DRAFT, SENT, PAID, OVERDUE
        $invoices = [];
        for ($i = 1; $i <= 25; $i++) {
            $statusId = $invoiceStatusIds[array_rand($invoiceStatusIds)];
            $invoices[] = [
                'contact_id' => rand(1, 15),
                'invoice_number' => 'INV-' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'amount' => rand(500, 5000),
                'currency' => 'USD',
                'issue_date' => now()->subDays(rand(10, 60)),
                'due_date' => now()->addDays(rand(-10, 30)),
                'invoice_status_id' => $statusId,
                'paid_at' => $statusId === 3 ? now()->subDays(rand(1, 5)) : null,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        
        try {
            DB::table('invoices')->insert($invoices);
        } catch (Exception $e) {
            // Ignore if tables are not yet created
        }
    }
}
