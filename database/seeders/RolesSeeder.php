<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $roles = [
            'super_admin' => [
                'permissions' => Permission::all()->pluck('name')->toArray(),
            ],

            'admin' => [
                'permissions' => [
                    'view dashboard', 'view reports', 'export reports',
                    'manage landing page', 'manage services', 'manage team members',
                    'view blog', 'create blog', 'edit blog', 'delete blog', 'publish blog',
                    'view testimonials', 'create testimonials', 'edit testimonials', 'delete testimonials', 'approve testimonials',
                    'view bookings', 'manage bookings', 'assign bookings',
                ],
            ],

            'content_manager' => [
                'permissions' => [
                    'view dashboard',
                    'manage landing page', 'manage services', 'manage team members',
                    'view blog', 'create blog', 'edit blog', 'delete blog', 'publish blog',
                    'view testimonials', 'create testimonials', 'edit testimonials', 'approve testimonials',
                ],
            ],

            'counselor' => [
                'permissions' => [
                    'view dashboard',
                    'view bookings', 'manage bookings',
                    'view testimonials',
                ],
            ],

            'editor' => [
                'permissions' => [
                    'view dashboard',
                    'view blog', 'create blog', 'edit blog',
                    'view testimonials', 'create testimonials', 'edit testimonials',
                ],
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
        }
    }
}