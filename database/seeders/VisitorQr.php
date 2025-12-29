<?php

namespace Database\Seeders;

use DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VisitorQr extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        $batchSize = 1000; // insert per batch biar ringan
        $data = [];

        for ($i = 1; $i <= 31967; $i++) {
            $data[] = ['index' => $i];

            // Insert per batch
            if (count($data) >= $batchSize) {
                DB::table('visitor_qrs')->insert($data);
                $data = [];
            }
        }

        // Insert sisa data kalau ada
        if (!empty($data)) {
            DB::table('visitor_qrs')->insert($data);
        }
    }
}
