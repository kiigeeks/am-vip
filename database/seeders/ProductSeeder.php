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
                'photo' => 'products/laptop_dell_xps_13.jpg',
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
                'code' => 'PRD-002',
                'description' => 'Software produktivitas dengan fitur cloud.',
                'photo' => 'products/ms_office_365.jpg',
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
                'code' => 'PRD-003',
                'description' => 'Mouse ergonomis dengan fitur canggih.',
                'photo' => 'products/mouse_logitech_mx.jpg',
                'type' => 'hardware',
                'status' => 'borrowed',
                'is_active' => true,
                'category_id' => $categories[array_rand($categories)],
                'office_id' => $offices[array_rand($offices)],
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Adobe Photoshop CC',
                'code' => 'PRD-004',
                'description' => 'Software desain grafis profesional.',
                'photo' => 'products/adobe_photoshop_cc.jpg',
                'type' => 'software',
                'status' => 'maintenence',
                'is_active' => true,
                'category_id' => $categories[array_rand($categories)],
                'office_id' => $offices[array_rand($offices)],
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Printer HP LaserJet Pro',
                'code' => 'PRD-005',
                'description' => 'Printer laserjet untuk kantor.',
                'photo' => 'products/printer_hp_laserjet.jpg',
                'type' => 'hardware',
                'status' => 'damaged',
                'is_active' => false,
                'category_id' => $categories[array_rand($categories)],
                'office_id' => $offices[array_rand($offices)],
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('products')->insert($products);
    }
}
