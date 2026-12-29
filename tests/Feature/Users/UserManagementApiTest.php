<?php

namespace Tests\Feature\Users;

use App\Enums\RoleName;
use App\Models\Division;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class UserManagementApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleSeeder::class);
    }

    private function makeUser(RoleName $roleName, array $overrides = []): User
    {
        $roleId = Role::where('name', $roleName->value)->value('id');

        return User::factory()->create(array_merge([
            'role_id' => $roleId,
            'is_active' => true,
        ], $overrides));
    }

    public function test_unauthenticated_request_is_rejected(): void
    {
        $this->getJson('/api/v1/users')->assertUnauthorized();
    }

    public function test_non_super_admin_roles_are_forbidden(): void
    {
        $target = $this->makeUser(RoleName::Foreman);
        $division = Division::create(['name' => 'PPIC', 'sort_order' => 1]);
        $foremanRoleId = Role::where('name', RoleName::Foreman->value)->value('id');

        $deniedRoles = [
            RoleName::Foreman,
            RoleName::Supervisor,
            RoleName::She,
            RoleName::Manager,
            RoleName::PlantHead,
        ];

        foreach ($deniedRoles as $role) {
            Sanctum::actingAs($this->makeUser($role));

            $this->getJson('/api/v1/users')->assertForbidden();
            $this->getJson("/api/v1/users/{$target->id}")->assertForbidden();
            $this->postJson('/api/v1/users', [
                'name' => 'Blocked User',
                'email' => "blocked-{$role->value}@example.com",
                'password' => 'password123',
                'password_confirmation' => 'password123',
                'role_id' => $foremanRoleId,
                'division_id' => $division->id,
            ])->assertForbidden();
            $this->putJson("/api/v1/users/{$target->id}", ['name' => 'Edited'])->assertForbidden();
            $this->deleteJson("/api/v1/users/{$target->id}")->assertForbidden();
        }
    }

    public function test_super_admin_can_list_and_filter_users(): void
    {
        $admin = $this->makeUser(RoleName::SuperAdmin, ['name' => 'Admin Utama']);
        $division = Division::create(['name' => 'PPIC', 'sort_order' => 1]);
        $this->makeUser(RoleName::Supervisor, ['name' => 'Jupron', 'division_id' => $division->id]);
        $this->makeUser(RoleName::Foreman, ['name' => 'Budi Nonaktif', 'is_active' => false]);

        Sanctum::actingAs($admin);

        $this->getJson('/api/v1/users?search=Jupron')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Jupron')
            ->assertJsonPath('data.0.division.name', 'PPIC');

        $this->getJson('/api/v1/users?is_active=false')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Budi Nonaktif');

        $this->getJson("/api/v1/users?division_id={$division->id}")
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Jupron');
    }

    public function test_super_admin_can_create_show_update_soft_delete_and_restore_user(): void
    {
        $admin = $this->makeUser(RoleName::SuperAdmin);
        $division = Division::create(['name' => 'D55L', 'sort_order' => 1]);
        $supervisorRoleId = Role::where('name', RoleName::Supervisor->value)->value('id');
        $sheRoleId = Role::where('name', RoleName::She->value)->value('id');

        Sanctum::actingAs($admin);

        // Create
        $createResponse = $this->postJson('/api/v1/users', [
            'username' => 'user_baru',
            'name' => 'User Baru',
            'email' => 'USER.BARU@EXAMPLE.COM',
            'password' => 'secret1234',
            'password_confirmation' => 'secret1234',
            'role_id' => $supervisorRoleId,
            'division_id' => $division->id,
            'phone' => '081234567890',
            'is_active' => true,
        ])->assertCreated()
            ->assertJsonPath('data.email', 'user.baru@example.com')
            ->assertJsonPath('data.role.name', 'supervisor')
            ->assertJsonPath('data.division.name', 'D55L');

        $userId = (int) $createResponse->json('data.id');
        $createdUser = User::findOrFail($userId);
        $this->assertTrue(Hash::check('secret1234', $createdUser->password));

        // Show
        $this->getJson("/api/v1/users/{$userId}")
            ->assertOk()
            ->assertJsonPath('data.username', 'user_baru');

        // Update without changing password
        $this->putJson("/api/v1/users/{$userId}", [
            'name' => 'User Diperbarui',
            'role_id' => $sheRoleId,
            'password' => '',
            'password_confirmation' => '',
        ])->assertOk()
            ->assertJsonPath('data.name', 'User Diperbarui')
            ->assertJsonPath('data.role.name', 'she');

        $this->assertTrue(Hash::check('secret1234', $createdUser->fresh()->password));

        // Update with new password
        $this->putJson("/api/v1/users/{$userId}", [
            'password' => 'newpass5678',
            'password_confirmation' => 'newpass5678',
        ])->assertOk();

        $this->assertTrue(Hash::check('newpass5678', $createdUser->fresh()->password));

        // Soft delete also revokes active tokens
        $createdUser->createToken('test-device');
        $this->assertSame(1, $createdUser->tokens()->count());

        $this->deleteJson("/api/v1/users/{$userId}")->assertOk();

        $this->assertSoftDeleted('users', ['id' => $userId]);
        $this->assertSame(0, $createdUser->tokens()->count());

        // Restore
        $this->postJson("/api/v1/users/{$userId}/restore")
            ->assertOk()
            ->assertJsonPath('data.id', $userId);

        $this->assertNotSoftDeleted('users', ['id' => $userId]);
    }

    public function test_super_admin_cannot_delete_self(): void
    {
        $admin = $this->makeUser(RoleName::SuperAdmin);
        Sanctum::actingAs($admin);

        $this->deleteJson("/api/v1/users/{$admin->id}")->assertForbidden();
        $this->assertNotSoftDeleted('users', ['id' => $admin->id]);
    }

    public function test_create_user_validates_duplicates_and_foreign_keys(): void
    {
        $admin = $this->makeUser(RoleName::SuperAdmin, ['username' => 'admin_unik', 'email' => 'admin@example.com']);
        Sanctum::actingAs($admin);

        $this->postJson('/api/v1/users', [
            'username' => 'admin_unik',
            'name' => 'Duplicate',
            'email' => 'admin@example.com',
            'password' => 'password123',
            'password_confirmation' => 'different',
            'role_id' => 9999,
            'division_id' => 9999,
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['username', 'email', 'password', 'role_id', 'division_id']);
    }
}
