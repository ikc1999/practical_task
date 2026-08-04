<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Contact;
use Exception;

class ContactSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $contacts = [];
        for ($i = 1; $i <= 15; $i++) {
            $contacts[] = [
                'id' => $i,
                'company_name' => 'Company ' . $i,
                'contact_name' => 'Contact Person ' . $i,
                'email' => "contact{$i}@example.com",
                'phone' => '123456789' . str_pad($i, 2, '0', STR_PAD_LEFT),
                'status' => 'ACTIVE',
                'sales_manager_id' => $i % 2 == 0 ? 2 : 3,
                'lead_generator_id' => $i % 2 == 0 ? 4 : 5,
                'created_at' => now()->subDays(rand(1, 30)),
                'updated_at' => now(),
            ];
        }
        
        try {
            DB::table('contacts')->insert($contacts);
        } catch (Exception $e) {
            // Ignore if tables are not yet created
        }
    }
}
