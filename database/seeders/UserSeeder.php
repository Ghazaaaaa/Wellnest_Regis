<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // $user = \App\Models\User::create([
        //     'name' => 'scannerhalalfest',
        //     'email' => 'scannerhalalfest@gmail.com',
        //     'password' =>Hash::make('scannerhalalfest123') ,
        // ]);

        $user = \App\Models\User::find(1000);

        $user->assignRole('exhibitor');
    }
}
