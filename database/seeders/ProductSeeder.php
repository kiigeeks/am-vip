<?php

namespace Database\Seeders;

use DB;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = DB::table('product_categories')->pluck('id')->toArray();
        $offices = DB::table('offices')->pluck('id')->toArray();

        if (empty($categories) || empty($offices)) {
            return;
        }

        $products = [
            [
                'name' => 'Laptop Dell XPS 13',
                'code' => 'PRD-001',
                'description' => 'Laptop ultrabook dengan performa tinggi.',
                'type' => 'hardware',
                'status' => 'available',
                'is_active' => true,
                'category_id' => $categories[array_rand($categories)],
                'office_id' => $offices[array_rand($offices)],
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'MacBook Pro M2',
                'code' => 'PRD-002',
                'description' => 'Powerful MacBook with Apple M2 chip.',
                'type' => 'hardware',
                'status' => 'available',
                'is_active' => true,
                'category_id' => $categories[array_rand($categories)],
                'office_id' => $offices[array_rand($offices)],
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Microsoft Office 365',
                'code' => 'PRD-003',
                'description' => 'Subscription-based Office suite with cloud integration.',
                'type' => 'software',
                'status' => 'available',
                'is_active' => true,
                'category_id' => $categories[array_rand($categories)],
                'office_id' => $offices[array_rand($offices)],
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Logitech MX Master 3',
                'code' => 'PRD-004',
                'description' => 'Ergonomic wireless mouse with advanced features.',
                'type' => 'hardware',
                'status' => 'available',
                'is_active' => true,
                'category_id' => $categories[array_rand($categories)],
                'office_id' => $offices[array_rand($offices)],
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Adobe Photoshop CC',
                'code' => 'PRD-005',
                'description' => 'Industry-standard photo editing software.',
                'type' => 'software',
                'status' => 'available',
                'is_active' => true,
                'category_id' => $categories[array_rand($categories)],
                'office_id' => $offices[array_rand($offices)],
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'HP LaserJet Pro MFP',
                'code' => 'PRD-006',
                'description' => 'High-speed laser printer for office use.',
                'type' => 'hardware',
                'status' => 'available',
                'is_active' => true,
                'category_id' => $categories[array_rand($categories)],
                'office_id' => $offices[array_rand($offices)],
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Microsoft Office 365',
                'code' => 'PRD-007',
                'description' => 'Software produktivitas dengan fitur cloud.',
                'type' => 'software',
                'status' => 'available',
                'is_active' => true,
                'category_id' => $categories[array_rand($categories)],
                'office_id' => $offices[array_rand($offices)],
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Mouse Logitech MX Master 3',
                'code' => 'PRD-008',
                'description' => 'Mouse ergonomis dengan fitur canggih.',
                'type' => 'hardware',
                'status' => 'available',
                'is_active' => true,
                'category_id' => $categories[array_rand($categories)],
                'office_id' => $offices[array_rand($offices)],
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Adobe Photoshop CC',
                'code' => 'PRD-009',
                'description' => 'Software desain grafis profesional.',
                'type' => 'software',
                'status' => 'available',
                'is_active' => true,
                'category_id' => $categories[array_rand($categories)],
                'office_id' => $offices[array_rand($offices)],
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Printer HP LaserJet Pro',
                'code' => 'PRD-010',
                'description' => 'Printer laserjet untuk kantor.',
                'type' => 'hardware',
                'status' => 'available',
                'is_active' => true,
                'category_id' => $categories[array_rand($categories)],
                'office_id' => $offices[array_rand($offices)],
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('products')->insert($products);
    }
}
