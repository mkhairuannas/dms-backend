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
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // To define permissions : Loop through array approach
        $permissions = [
            'view documents',
            'download documents', 
            'create documents',
            'edit documents',
            'delete documents',
        ];
        
        foreach ($permissions as $permission){
            Permission::create(['name'=> $permission]);
        }

        // To create roles : Create individually approach
        $admin = Role::create(['name' => 'admin']);
        $manager = Role::create(['name' => 'manager']);
        $employee = Role::create(['name' => 'employee']);

        // Assign permissions to each roles

        $admin->givePermissionTo(Permission::all());
        $manager->givePermissionTo(Permission::all());
        $employee->givePermissionTo(['view documents','download documents']);

    }
}
