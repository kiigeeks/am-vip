<?php

namespace Database\Seeders;

use DB;
use Illuminate\Database\Seeder;
use Str;

class OfficeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('offices')->insert([
            [
                'name' => 'Head Office',
                'code' => 'HOE',
                'slug' => Str::slug('Head Office'),
                'address' => 'Jl. Sudirman No. 1, Jakarta, Indonesia',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Branch Office Surabaya',
                'code' => 'BOS',
                'slug' => Str::slug('Branch Office Surabaya'),
                'address' => 'Jl. Raya Darmo No. 12, Surabaya, Indonesia',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Branch Office Bandung',
                'code' => 'BOB',
                'slug' => Str::slug('Branch Office Bandung'),
                'address' => 'Jl. Asia Afrika No. 34, Bandung, Indonesia',
                'is_active' => false, 
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
