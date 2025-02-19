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
            ['name' => 'Electronics', 'description' => 'Gadgets and electronic devices'],
            ['name' => 'Furniture', 'description' => 'Home and office furniture'],
            ['name' => 'Clothing', 'description' => 'Men and women apparel'],
            ['name' => 'Sports', 'description' => 'Sports equipment and accessories'],
            ['name' => 'Books', 'description' => 'Educational and leisure books'],
        ];

        foreach ($categories as $category) {
            DB::table('product_categories')->insert([
                'name' => $category['name'],
                'slug' => Str::slug($category['name']), 
                'description' => $category['description'],
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
