<?php

namespace Database\Seeders;

use DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'fullname' => 'Super Admin',
                'email' => 'superadmin@gmail.com',
                'password' => bcrypt('12345'),
                'role' => 'superadmin',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'fullname' => 'Admin User',
                'email' => 'admin@gmail.com',
                'password' => bcrypt('12345'),
                'role' => 'admin',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'fullname' => 'Manager User',
                'email' => 'manager@gmail.com',
                'password' => bcrypt('12345'),
                'role' => 'manager',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'fullname' => 'Employee User',
                'email' => 'employee@gmail.com',
                'password' => bcrypt('12345'),
                'role' => 'employee',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
