<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $roles = [
            'super_admin' => [
                'description' => 'Full system access with all permissions',
                'permissions' => Permission::all()->pluck('name')->toArray() // Automatically gets all
            ],
            
            'admin' => [
                'description' => 'Administrative access excluding user/role management',
                'permissions' => [
                    // Dashboard & Reports
                    'view dashboard', 'view reports', 'export reports',
                    // Website Content
                    'manage landing page', 'manage services', 'manage team members',
                    // Blog
                    'view blog', 'create blog', 'edit blog', 'delete blog', 'publish blog',
                    // Testimonials
                    'view testimonials', 'create testimonials', 'edit testimonials', 'delete testimonials', 'approve testimonials',
                    // Bookings
                    'view bookings', 'manage bookings', 'assign bookings',
                ]
            ],

            'content_manager' => [
                'description' => 'Can manage website text, blog posts, and team info, but no bookings',
                'permissions' => [
                    'view dashboard',
                    'manage landing page', 'manage services', 'manage team members',
                    'view blog', 'create blog', 'edit blog', 'delete blog', 'publish blog',
                    'view testimonials', 'create testimonials', 'edit testimonials', 'approve testimonials',
                ]
            ],

            'counselor' => [
                'description' => 'Can view and manage client bookings and read approved testimonials',
                'permissions' => [
                    'view dashboard',
                    'view bookings', 'manage bookings',
                    'view testimonials',
                ]
            ],
            
            'editor' => [
                'description' => 'Can write blogs and manage testimonials, but requires approval to publish',
                'permissions' => [
                    'view dashboard',
                    'view blog', 'create blog', 'edit blog',
                    'view testimonials', 'create testimonials', 'edit testimonials',
                ]
            ],
        ];

        foreach ($roles as $roleName => $roleData) {
            $role = Role::firstOrCreate([
                'name' => $roleName,
                'guard_name' => 'web'
            ]);
            
            if (!empty($roleData['permissions'])) {
                $role->syncPermissions($roleData['permissions']);
            }
            
            $this->command->info("Role '{$roleName}' created/updated with " . count($roleData['permissions']) . " permissions");
        }

        $this->command->info('Roles seeded successfully!');
    }
}