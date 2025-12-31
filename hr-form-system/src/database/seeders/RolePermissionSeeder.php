<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $permissions = [
        'manage_users',
        'create_forms',
        'view_forms',
        'submit_forms',
        'import_forms',
        'export_forms',
    ];

    foreach ($permissions as $perm) {
        Permission::firstOrCreate(['name' => $perm]);
    }

    $admin = Role::firstOrCreate(['name' => 'Admin']);
    $hr = Role::firstOrCreate(['name' => 'HR']);
    $employee = Role::firstOrCreate(['name' => 'Employee']);

    $admin->givePermissionTo(Permission::all());
    $hr->givePermissionTo([
        'create_forms','view_forms','import_forms','export_forms'
    ]);
    $employee->givePermissionTo(['submit_forms']);
    
    }
}
