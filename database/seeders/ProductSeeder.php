<?php

namespace Database\Seeders;

use Carbon\Carbon;
use DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // === INSERT CATEGORIES ===
        $categories = [
            ['id' => 1, 'name' => 'Platinum Area (Booth 8x5m)', 'description' => "Booth 8x5m", "price" => 1000000000, 'stock' => 8],
            ['id' => 2, 'name' => 'Diamond Area (Booth 6x5m)', 'description' => "Booth 6x5m", "price" => 450000000, 'stock' => 8],
            ['id' => 3, 'name' => 'Diamond Custom Area (Booth 6x5m)', 'description' => "Booth 6x5m", "price" => 450000000, 'stock' => 4],
            ['id' => 4, 'name' => 'Gold Area (Booth 6x3m)', 'description' => "Booth 6x3m", "price" => 175000000, 'stock' => 32],
            ['id' => 5, 'name' => 'Silver Area (Booth 3x3m)', 'description' => "Booth 3x3m", "price" => 50000000, 'stock' => 40],
            ['id' => 6, 'name' => 'Bronze UMKM Area (Booth 3x2m)', 'description' => "Booth 3x2m", "price" => 15000000, 'stock' => 69],
            ['id' => 7, 'name' => 'Bronze Area (Booth 3x2m)', 'description' => "Booth 3x2m", "price" => 15000000, 'stock' => 20],
            ['id' => 8, 'name' => 'Bronze Tambahan', 'description' => "Booth 3x2m", 'price' => 15000000, 'stock' => 20],
        ];

        // DB::table('categories')->truncate();
        DB::table('categories')->insert($categories);

        // === GENERATE PRODUCTS ===
        $products = [];

        foreach ($categories as $category) {
            $lower = Str::lower($category['name']);

            // Skip bronze & diamond, mereka ditangani khusus
            if (Str::contains($lower, 'bronze') || Str::contains($lower, 'diamond')) {
                continue;
            }

            $baseName = trim(preg_replace('/\s*Area\s*\(.*?\)/', '', $category['name']));
            $slug = Str::slug($baseName);

            for ($i = 1; $i <= $category['stock']; $i++) {
                $products[] = [
                    'name' => $slug . '-' . $i,
                    'description' => $category['description'],
                    'price' => $category['price'],
                    'stock' => 1,
                    'category_id' => $category['id'],
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ];
            }
        }

        // === BRONZE CUSTOM RULE ===
        for ($i = 1; $i <= 89; $i++) {
            $categoryId = $i <= 69 ? 6 : 8;
            $products[] = [
                'name' => 'bronze-' . $i,
                'description' => "Booth 3x2m",
                'price' => 15000000,
                'stock' => 1,
                'category_id' => $categoryId,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ];
        }

        // === DIAMOND CUSTOM RULE ===
        for ($i = 1; $i <= 12; $i++) {
            if (in_array($i, [5, 6, 7, 8])) {
                $categoryId = 3; // Diamond Custom
            } else {
                $categoryId = 2; // Diamond
            }

            $products[] = [
                'name' => 'diamond-' . $i,
                'description' => "Booth 6x5m",
                'price' => 450000000,
                'stock' => 1,
                'category_id' => $categoryId,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ];
        }

        // DB::table('products')->truncate();
        DB::table('products')->insert($products);
    }
}
