<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Exception;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $password = Hash::make('password');
        
        $users = [
            ['id' => 1, 'name' => 'Admin User', 'email' => 'admin@example.com', 'password' => $password, 'role' => 'ADMIN', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'name' => 'Manager One', 'email' => 'manager1@example.com', 'password' => $password, 'role' => 'MANAGER', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'name' => 'Manager Two', 'email' => 'manager2@example.com', 'password' => $password, 'role' => 'MANAGER', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 4, 'name' => 'Member One', 'email' => 'member1@example.com', 'password' => $password, 'role' => 'MEMBER', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 5, 'name' => 'Member Two', 'email' => 'member2@example.com', 'password' => $password, 'role' => 'MEMBER', 'created_at' => now(), 'updated_at' => now()],
        ];
        
        try {
            DB::table('users')->insert($users);

            // Assign Spatie Roles
            DB::table('model_has_roles')->insert([
                ['role_id' => 1, 'model_type' => User::class, 'model_id' => 1],
                ['role_id' => 2, 'model_type' => User::class, 'model_id' => 2],
                ['role_id' => 2, 'model_type' => User::class, 'model_id' => 3],
                ['role_id' => 3, 'model_type' => User::class, 'model_id' => 4],
                ['role_id' => 3, 'model_type' => User::class, 'model_id' => 5],
            ]);
        } catch (Exception $e) {
            // Ignore if tables are not yet created
        }
    }
}
