<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Reset Spatie permission cache
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Create Admin role if it doesn't exist
        $adminRole = Role::firstOrCreate([
            'name' => 'Admin',
            'guard_name' => 'web',
        ]);

        // Create or retrieve administrator account
        $admin = User::updateOrCreate(
            ['email' => 'admin@archiboards.com'],
            [
                'name' => 'Administrator',
                'email' => 'admin@archiboards.com',
                'password' => Hash::make('Admin@123456'),
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // Assign Admin role
        $admin->syncRoles([$adminRole]);

        $this->command->info('Administrator account created successfully!');
    }
}
