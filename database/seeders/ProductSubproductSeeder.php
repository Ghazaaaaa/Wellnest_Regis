<?php

namespace Database\Seeders;

use DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSubproductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $data = [];

        // 182–189 → subproduct_id = 5
        foreach (range(182, 189) as $productId) {
            $data[] = ['product_id' => $productId, 'subproduct_id' => 5];
        }

        // 190–221 → subproduct_id = 2 & 1
        foreach (range(190, 221) as $productId) {
            $data[] = ['product_id' => $productId, 'subproduct_id' => 2];
            $data[] = ['product_id' => $productId, 'subproduct_id' => 1];
        }

        // 222–261 → subproduct_id = 3
        foreach (range(222, 261) as $productId) {
            $data[] = ['product_id' => $productId, 'subproduct_id' => 3];
        }

        // 262–330 → subproduct_id = 11
        foreach (range(262, 330) as $productId) {
            $data[] = ['product_id' => $productId, 'subproduct_id' => 11];
        }

        // 331–350 → subproduct_id = 7
        foreach (range(331, 350) as $productId) {
            $data[] = ['product_id' => $productId, 'subproduct_id' => 7];
        }

        // 351–354 → subproduct_id = 4
        foreach (range(351, 354) as $productId) {
            $data[] = ['product_id' => $productId, 'subproduct_id' => 4];
        }

        // 359–362 → subproduct_id = 4
        foreach (range(359, 362) as $productId) {
            $data[] = ['product_id' => $productId, 'subproduct_id' => 4];
        }

        // Spesifik
        $data[] = ['product_id' => 355, 'subproduct_id' => 10];
        $data[] = ['product_id' => 356, 'subproduct_id' => 8];
        $data[] = ['product_id' => 357, 'subproduct_id' => 6];
        $data[] = ['product_id' => 358, 'subproduct_id' => 9];

        // Insert ke DB
        DB::table('product_subproducts')->insert($data);
    }
}
