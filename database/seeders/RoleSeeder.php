<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Seed the 6 Anzen Information System roles with permissions JSON.
     */
    public function run(): void
    {
        $roles = [
            [
                'id' => 1,
                'name' => 'super_admin',
                'description' => 'Super Admin: akses semua + menu khusus',
                'permissions' => ['*'],
            ],
            [
                'id' => 2,
                'name' => 'foreman',
                'description' => 'Leader/Foreman (PIC): akses semua kecuali KYT, Fire, dan edit verifikasi SPV/SHE/Manager/Plant Head',
                'permissions' => [
                    'dashboard.view',
                    'ibpr.create',
                    'ibpr.view',
                    'patrol.create',
                    'patrol.view',
                    'verification.view',
                ],
            ],
            [
                'id' => 3,
                'name' => 'supervisor',
                'description' => 'Supervisor: akses semua kecuali KYT, Fire, dan edit verifikasi SHE/Manager/Plant Head',
                'permissions' => [
                    'dashboard.view',
                    'ibpr.create',
                    'ibpr.view',
                    'patrol.create',
                    'patrol.view',
                    'verification.view',
                    'verification.spv.edit',
                ],
            ],
            [
                'id' => 4,
                'name' => 'she',
                'description' => 'SHE: akses semua kecuali edit verifikasi SPV/Manager/Plant Head',
                'permissions' => [
                    'dashboard.view',
                    'ibpr.create',
                    'ibpr.view',
                    'patrol.manage',
                    'kyt.manage',
                    'fire.manage',
                    'verification.view',
                    'verification.she.edit',
                ],
            ],
            [
                'id' => 5,
                'name' => 'manager',
                'description' => 'Manager: akses semua kecuali edit verifikasi SPV/SHE/Plant Head',
                'permissions' => [
                    'dashboard.view',
                    'ibpr.create',
                    'ibpr.view',
                    'patrol.view',
                    'kyt.view',
                    'fire.view',
                    'verification.view',
                    'verification.manager.edit',
                ],
            ],
            [
                'id' => 6,
                'name' => 'plant_head',
                'description' => 'Plant Head: akses semua kecuali edit verifikasi SPV/Manager/SHE',
                'permissions' => [
                    'dashboard.view',
                    'ibpr.create',
                    'ibpr.view',
                    'patrol.view',
                    'kyt.view',
                    'fire.view',
                    'verification.view',
                    'verification.plant_head.edit',
                ],
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(
                ['name' => $role['name']],
                [
                    'description' => $role['description'],
                    'permissions' => $role['permissions'],
                ],
            );
        }
    }
}
