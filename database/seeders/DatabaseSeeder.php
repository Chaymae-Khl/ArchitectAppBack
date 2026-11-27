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
            'canViewNone',
            'canViewMenu',
            'canViewResources',
            'canViewDemandes',
            'canViewLiensUtile',
        ];

        foreach ($permissions as $permission) {
            Permission::updateOrCreate(['name' => $permission]);
        }

        // 🔹 Roles
        $admin = Role::updateOrCreate(['name' => 'Admin']);
        $user = Role::updateOrCreate(['name' => 'User']);
        $architect = Role::updateOrCreate(['name' => 'Architecte']); // fixed typo
        $ingCivil = Role::updateOrCreate(['name' => 'Ing civil']);
        $assistante = Role::updateOrCreate(['name' => 'Assistante']);
        $technicien = Role::updateOrCreate(['name' => 'Technicien']);
        $intervenant = Role::updateOrCreate(['name' => 'Intervenant']);

        // 🔥 Assign permissions EXACTLY like Angular

        // ✅ Admin (all)
        $admin->syncPermissions($permissions);

        // ✅ Assistante
        $assistante->syncPermissions([
            'canViewOffres',
            'canViewDocuments',
            'canViewPlanning',
            'canViewComptabilite',
            'canViewMenu',
            'canViewResources',
            'canViewDemandes',
            'canViewLiensUtile',
        ]);

        // ✅ Technicien
        $technicien->syncPermissions([
            'canViewProjets',
            'canViewPlanning',
            'canViewMenu',
            'canViewResources',
            'canViewDemandes',
            'canViewLiensUtile',
        ]);

        // ✅ Architecte
        $architect->syncPermissions([
            'canViewProjets',
            'canViewPlanning',
            'canViewMenu',
            'canViewResources',
            'canViewDemandes',
            'canViewLiensUtile',
        ]);

        // ✅ Ing civil
        $ingCivil->syncPermissions([
            'canViewProjets',
            'canViewPlanning',
            'canViewMenu',
            'canViewResources',
            'canViewDemandes',
            'canViewLiensUtile',
        ]);

        // ✅ User
        $user->syncPermissions([
            'canViewPlanning',
            'canViewMenu',
            'canViewResources',
            'canViewDemandes',
            'canViewLiensUtile',
        ]);
        // ✅ Intervenant
        $intervenant->syncPermissions([
            'canViewNone',
        ]);
    }
}