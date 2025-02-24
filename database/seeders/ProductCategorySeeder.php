<?php

namespace Database\Seeders;

use DB;
use Illuminate\Database\Seeder;
use Str;

class ProductCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Electronics', 'code'=>'ETR', 'description' => 'Gadgets and electronic devices'],
            ['name' => 'Furniture', 'code'=>'FRN', 'description' => 'Home and office furniture'],
            ['name' => 'Clothing', 'code'=>'CLO', 'description' => 'Men and women apparel'],
            ['name' => 'Sports', 'code'=>'SPT', 'description' => 'Sports equipment and accessories'],
            ['name' => 'Books', 'code'=>'BKS', 'description' => 'Educational and leisure books'],
        ];

        foreach ($categories as $category) {
            DB::table('product_categories')->insert([
                'name' => $category['name'],
                'code' => $category['code'],
                'slug' => Str::slug($category['name']), 
                'description' => $category['description'],
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
