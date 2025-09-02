<?php

namespace Database\Seeders;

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
        // Create permissions
        $permissions = [
            // User management
            'view users',
            'create users',
            'edit users',
            'delete users',

            // Classroom management
            'view classrooms',
            'create classrooms',
            'edit classrooms',
            'delete classrooms',

            // Material management
            'view materials',
            'create materials',
            'edit materials',
            'delete materials',

            // Question management
            'view questions',
            'create questions',
            'edit questions',
            'delete questions',

            // Game management
            'view games',
            'create games',
            'edit games',
            'delete games',

            // Result management
            'view results',
            'create results',
            'edit results',
            'delete results',

            // Student management
            'view students',
            'create students',
            'edit students',
            'delete students',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Create roles
        $adminRole = Role::create(['name' => 'admin']);
        $guruRole = Role::create(['name' => 'guru']);

        // Assign all permissions to admin
        $adminRole->givePermissionTo(Permission::all());

        // Assign limited permissions to guru
        $guruRole->givePermissionTo([
            'view classrooms',
            'view materials',
            'create materials',
            'edit materials',
            'delete materials',
            'view questions',
            'create questions',
            'edit questions',
            'delete questions',
            'view games',
            'create games',
            'edit games',
            'delete games',
            'view results',
            'view students',
        ]);
    }
}
