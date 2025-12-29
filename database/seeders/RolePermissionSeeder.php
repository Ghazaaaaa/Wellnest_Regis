<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Membuat permission
        // Permission::create(['name' => 'manage exhibitor']);
        // Permission::create(['name' => 'manage visitor']);
        // Permission::create(['name' => 'book booth']);

        // // Membuat role Admin dan memberikan semua permission
        // $admin = Role::firstWhere('name', 'admin');
        // $admin->givePermissionTo(Permission::all());

        // // Membuat role Exhibitor
        // $librarian = Role::create(['name' => 'exhibitor']);
        // $librarian->givePermissionTo(['book booth']);
        $role = Role::create(['name' => 'scanner']);


        // New Role
        // Permission::create(['name' => 'set-to-paid-umkm']);
        // Permission::create(['name' => 'set-to-paid-business']);
        // Permission::create(['name' => 'manage-booth-umkm']);
        // Permission::create(['name' => 'manage-booth-business']);

        // $teamEvent = Role::create(['name' => 'event-team']);
        // $teamEvent->givePermissionTo(['set-to-paid-umkm']);
        // $teamEvent->givePermissionTo(['manage-booth-umkm']);
        
        // $temBusiness = Role::create(['name' => 'business-team']);
        // $teamEvent->givePermissionTo(['set-to-paid-business']);
        // $teamEvent->givePermissionTo(['manage-booth-business']);

    }
}
