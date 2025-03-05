<?php

namespace Database\Seeders;

use DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Nette\Utils\Random;

class UserOfficeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $office = DB::table('offices')->count();
        for($i = 1; $i <= $office; $i++){
            DB::table('user_offices')->insert([
                [
                    'user_id' => 1,
                    'office_id' => $i,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            ]);

            DB::table('user_offices')->insert([
                [
                    'user_id' => 2,
                    'office_id' => $i,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            ]);
        }

        $user = DB::table('users')->count();
        for($i = 3; $i <= $user; $i++){
            DB::table('user_offices')->insert([
                [
                    'user_id' => $i,
                    'office_id' => rand(1, $office),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            ]);
        }
    }
}
