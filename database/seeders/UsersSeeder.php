<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UsersSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // 1. Create Core Super Admin & Admin Users
        $coreUsers = [
            [
                'first_name' => 'Samuel',
                'last_name' => 'Kiraelu',
                'name' => 'Samuel Kiraelu',
                'email' => 'samuelkiiraeluk@gmail.com',
                'password' => 'Samuel@13',
                'phone' => '+256712345678',
                'role' => 'super_admin',
                'is_active' => true,
            ],
            [
                'first_name' => 'Benedict',
                'last_name' => 'Kigozi',
                'name' => 'Benedict Kigozi',
                'email' => 'benkconsult@gmail.com',
                'password' => 'Ben123#',
                'phone' => '+256785299824',
                'role' => 'super_admin',
                'is_active' => true,
            ],
            [
                'first_name' => 'Esther',
                'last_name' => 'Nyadoi',
                'name' => 'Esther Nyadoi',
                'email' => 'nyadoiesther10@gmail.com',
                'password' => 'Esther@123',
                'phone' => '+256775936722',
                'role' => 'admin',
                'is_active' => true,
            ],
        ];

        foreach ($coreUsers as $userData) {
            $user = User::firstOrCreate(
                ['email' => $userData['email']],
                [
                    'uuid' => (string) Str::uuid(),
                    'first_name' => $userData['first_name'],
                    'last_name' => $userData['last_name'],
                    'name' => $userData['name'],
                    'password' => Hash::make($userData['password']),
                    'phone' => $userData['phone'],
                    'country_code' => '+256',
                    'is_active' => $userData['is_active'],
                    'email_verified_at' => now(),
                ]
            );
            
            $user->assignRole($userData['role']);
            $this->command->info("User created: {$user->email} as {$userData['role']}");
        }

        // 2. Create Sample Users for the new mental health roles
        // FIX: Each user now has a unique phone number
        $sampleUsers = [
            [
                'first_name' => 'Content',
                'last_name' => 'Manager',
                'email' => 'content@kim-inspirations.com',
                'password' => 'Password@123',
                'phone' => '+256700000001',
                'role' => 'content_manager',
            ],
            [
                'first_name' => 'Counselor',
                'last_name' => 'One',
                'email' => 'counselor@kim-inspirations.com',
                'password' => 'Password@123',
                'phone' => '+256700000002',
                'role' => 'counselor',
            ],
            [
                'first_name' => 'Blog',
                'last_name' => 'Editor',
                'email' => 'editor@kim-inspirations.com',
                'password' => 'Password@123',
                'phone' => '+256700000003',
                'role' => 'editor',
            ],
        ];

        foreach ($sampleUsers as $userData) {
            $user = User::firstOrCreate(
                ['email' => $userData['email']],
                [
                    'uuid' => (string) Str::uuid(),
                    'first_name' => $userData['first_name'],
                    'last_name' => $userData['last_name'],
                    'name' => $userData['first_name'] . ' ' . $userData['last_name'],
                    'password' => Hash::make($userData['password']),
                    'phone' => $userData['phone'],
                    'country_code' => '+256',
                    'is_active' => true,
                    'email_verified_at' => now(),
                ]
            );
            
            $user->assignRole($userData['role']);
            $this->command->info("Sample User created: {$user->email} as {$userData['role']}");
        }

        $this->command->info('Users seeded successfully! Total users: ' . User::count());
    }
}