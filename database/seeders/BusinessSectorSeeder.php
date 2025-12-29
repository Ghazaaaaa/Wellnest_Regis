<?php

namespace Database\Seeders;

use DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BusinessSectorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('business_sectors')->insert([
            ['name' => 'Technology/Software/Development'],
            ['name' => 'Finance/Banking/Investment'],
            ['name' => 'Healthcare/Pharmaceuticals/Biotech'],
            ['name' => 'Education/E-Learning/Training'],
            ['name' => 'Retail/E-Commerce/Fashion'],
            ['name' => 'Manufacturing/Automotive/Industrial'],
            ['name' => 'Energy/Oil & Gas/Renewables'],
            ['name' => 'Real Estate/Construction/Property'],
            ['name' => 'Food & Beverage/Hospitality/Tourism'],
            ['name' => 'Telecommunication/Networking/IT Services'],
            ['name' => 'Media/Advertising/Entertainment'],
            ['name' => 'Transportation/Logistics/Supply Chain'],
            ['name' => 'Legal/Consulting/Professional Services'],
            ['name' => 'Agriculture/Farming/Livestock'],
            ['name' => 'Non-Profit/Social Services/Charity'],
            ['name' => 'Other'],
        ]);
    }
}
