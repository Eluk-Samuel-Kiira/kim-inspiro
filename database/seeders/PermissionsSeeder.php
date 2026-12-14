<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class PermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            // User & Access Management
            'view users', 'create users', 'edit users', 'delete users', 'assign roles',
            
            // Role & Permission Management
            'view roles', 'create roles', 'edit roles', 'delete roles',
            'view permissions', 'assign permissions',
            
            // Website Content (Landing Page)
            'manage landing page', 
            'manage services', 
            'manage team members',
            
            // Blog Management
            'view blog', 'create blog', 'edit blog', 'delete blog', 'publish blog',
            
            // Testimonials (Voices)
            'view testimonials', 'create testimonials', 'edit testimonials', 'delete testimonials', 'approve testimonials',
            
            // Bookings & Consultations
            'view bookings', 'manage bookings', 'assign bookings',
            
            // Dashboard & Reports
            'view dashboard', 'view reports', 'export reports',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web'
            ]);
        }

        $this->command->info('Permissions seeded successfully! Total: ' . count($permissions));
    }
}