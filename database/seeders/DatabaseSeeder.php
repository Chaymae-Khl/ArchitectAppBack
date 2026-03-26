<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 🔹 Reset cache
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // 🔹 Permissions (same as Angular)
        $permissions = [
            'canViewOffres',
            'canViewProjets',
            'canViewDocuments',
            'canViewPlanning',
            'canViewComptabilite',
            'canViewHR',
            'canViewParametre',
            'canViewDashboard',
            'canViewPlanningAgenda',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // 🔹 Roles
        $admin = Role::firstOrCreate(['name' => 'Admin']);
        $user = Role::firstOrCreate(['name' => 'User']);
        $architect = Role::firstOrCreate(['name' => 'Architecte']); // fixed typo
        $ingCivil = Role::firstOrCreate(['name' => 'Ing civil']);
        $assistante = Role::firstOrCreate(['name' => 'Assistante']);
        $technicien = Role::firstOrCreate(['name' => 'Technicien']);

        // 🔥 Assign permissions EXACTLY like Angular

        // ✅ Admin (all)
        $admin->syncPermissions($permissions);

        // ✅ Assistante
        $assistante->syncPermissions([
            'canViewOffres',
            'canViewDocuments',
            'canViewPlanning',
            'canViewComptabilite',
        ]);

        // ✅ Technicien
        $technicien->syncPermissions([
            'canViewProjets',
            'canViewPlanning',
        ]);

        // ✅ Architecte
        $architect->syncPermissions([
            'canViewProjets',
            'canViewPlanning',
        ]);

        // ✅ Ing civil
        $ingCivil->syncPermissions([
            'canViewProjets',
            'canViewPlanning',
        ]);

        // ✅ User
        $user->syncPermissions([
            'canViewPlanning',
        ]);
    }
}