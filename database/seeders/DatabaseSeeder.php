<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Database\Seeders\RoleSeeder;
use Database\Seeders\UserSeeder;
use Database\Seeders\ContactSeeder;
use Database\Seeders\InvoiceSeeder;
use Database\Seeders\TaskSeeder;
use Database\Seeders\ActivitySeeder;
use Database\Seeders\TaskStatusSeeder;
use Database\Seeders\InvoiceStatusSeeder;
use Database\Seeders\EstimateStatusSeeder;
use Database\Seeders\ActivityTypeSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            TaskStatusSeeder::class,
            InvoiceStatusSeeder::class,
            EstimateStatusSeeder::class,
            ActivityTypeSeeder::class,
            RoleSeeder::class,
            UserSeeder::class,
            ContactSeeder::class,
            InvoiceSeeder::class,
            TaskSeeder::class,
            ActivitySeeder::class,
        ]);
    }
}
