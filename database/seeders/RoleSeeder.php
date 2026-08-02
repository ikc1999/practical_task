<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Exception;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            ['name' => 'ADMIN', 'guard_name' => 'web'],
            ['name' => 'MANAGER', 'guard_name' => 'web'],
            ['name' => 'MEMBER', 'guard_name' => 'web'],
        ];

        try {
            DB::table('roles')->insert($roles);
        } catch (Exception $e) {
            // Ignore if tables are not yet created
        }
    }
}
