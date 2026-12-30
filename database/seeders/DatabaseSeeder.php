<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            DivisionSeeder::class,
            RiskMasterSeeder::class,
            PatrolCategorySeeder::class,
        ]);

        $superAdminRoleId = Role::where('name', 'super_admin')->value('id');

        User::updateOrCreate(
            ['email' => 'superadmin@example.com'],
            [
                'username' => 'super_admin',
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'role_id' => $superAdminRoleId,
                'is_active' => true,
                'email_verified_at' => null,
            ],
        );
    }
}
