<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // 1. Define Permissions
        $permissions = [
            // Admin Panel Access
            'access admin panel',

            // User Management
            'view users',
            'create users',
            'edit users',
            'delete users',

            // Blood Bank
            'view blood donors',
            'manage blood donors',
            'view blood requests',
            'manage blood requests',
            'manage blood camps',

            // Volunteering
            'view volunteers',
            'manage volunteers',
            'assign volunteer tasks',

            // Projects & Events
            'view projects',
            'manage projects',
            'view events',
            'manage events',

            // Donations
            'view donations',
            'manage donations',
            'view campaigns',
            'manage campaigns',

            // Content CMS
            'manage news',
            'manage pages',
            'manage gallery',
            
            // Settings
            'manage settings',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission);
        }

        // 2. Define Roles and Assign Permissions
        
        // Super Admin gets all permissions via Gate::before in AuthServiceProvider
        $superAdmin = Role::findOrCreate('Super Admin');
        
        // Admin
        $admin = Role::findOrCreate('Admin');
        $admin->givePermissionTo(Permission::all());

        // Trust Staff
        $staff = Role::findOrCreate('Trust Staff');
        $staff->givePermissionTo([
            'access admin panel',
            'view users',
            'view blood donors',
            'manage blood requests',
            'view volunteers',
            'assign volunteer tasks',
            'view projects',
            'view events',
            'view donations',
            'manage news',
            'manage gallery',
        ]);

        // Project Coordinator
        $coordinator = Role::findOrCreate('Project Coordinator');
        $coordinator->givePermissionTo([
            'access admin panel',
            'view volunteers',
            'assign volunteer tasks',
            'view projects',
            'manage projects',
            'view events',
            'manage events',
        ]);

        // Hospital Partner
        $hospital = Role::findOrCreate('Hospital Partner');
        $hospital->givePermissionTo([
            'access admin panel',
            'view blood donors',
            'manage blood requests',
        ]);

        // Standard user roles (no admin panel access)
        Role::findOrCreate('Registered Member');
        Role::findOrCreate('Blood Donor');
        Role::findOrCreate('Volunteer');
        Role::findOrCreate('Donor');

        // 3. Create Super Admin User
        $superAdminUser = User::updateOrCreate([
            'email' => 'admin@helpersevatrust.org',
        ], [
            'first_name' => 'Super',
            'last_name' => 'Admin',
            'phone' => '9876543210',
            'password' => 'password', // User model 'hashed' cast auto-hashes this
            'email_verified_at' => now(),
            'is_active' => true,
        ]);

        $superAdminUser->assignRole('Super Admin');
    }
}
