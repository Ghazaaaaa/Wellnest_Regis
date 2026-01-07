<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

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

        // $user = \App\Models\User::find(1000);

        // $user->assignRole('exhibitor');

        User::create([
            'name' => 'iqbal',
            'email' => 'iqbal@gmail.com',
            'password' =>Hash::make('password123'),
            'email_verified_at' => '2025-12-31 11:56:23',
        ]);
    }
}
