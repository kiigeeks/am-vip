<?php

namespace Database\Seeders;

use DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SpecificationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $products = DB::table('products')->pluck('id'); 

        $specifications = [];

        foreach ($products as $product_id) {
            $specifications[] = [
                'merk' => fake()->company(),
                'type' => fake()->word(),
                'model' => strtoupper(fake()->bothify('??-###')),
                'serial_number' => strtoupper(fake()->bothify('SN-########')),
                'price' => fake()->numberBetween(1000000, 50000000),
                'due_date' => fake()->optional()->date(),
                'purchase_date' => fake()->date(),
                'warranty_date' => fake()->optional()->date(),
                'supplier_notes' => fake()->optional()->sentence(),
                'product_id' => $product_id,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('specifications')->insert($specifications);
    }
}
