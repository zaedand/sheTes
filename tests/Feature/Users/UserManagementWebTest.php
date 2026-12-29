<?php

namespace Tests\Feature\Users;

use App\Enums\RoleName;
use App\Models\Division;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class UserManagementWebTest extends TestCase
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

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('users.index'))->assertRedirect(route('login'));
    }

    public function test_non_super_admin_cannot_access_users_page(): void
    {
        foreach ([RoleName::Foreman, RoleName::Supervisor, RoleName::She, RoleName::Manager, RoleName::PlantHead] as $role) {
            $user = $this->makeUser($role);

            $this->actingAs($user)
                ->get(route('users.index'))
                ->assertForbidden();
        }
    }

    public function test_super_admin_can_view_and_manage_users_via_web(): void
    {
        $admin = $this->makeUser(RoleName::SuperAdmin);
        $division = Division::create(['name' => 'PPIC', 'sort_order' => 1]);
        $supervisorRoleId = Role::where('name', RoleName::Supervisor->value)->value('id');

        $this->actingAs($admin)
            ->get(route('users.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('users/Index')
                ->has('roles', 6)
                ->has('divisions', 1)
                ->where('auth.can.manageUsers', true)
            );

        // Create
        $this->actingAs($admin)
            ->post(route('users.store'), [
                'username' => 'web_user',
                'name' => 'Web User',
                'email' => 'web.user@example.com',
                'password' => 'secret1234',
                'password_confirmation' => 'secret1234',
                'role_id' => $supervisorRoleId,
                'division_id' => $division->id,
                'is_active' => true,
            ])
            ->assertRedirect();

        $created = User::where('email', 'web.user@example.com')->firstOrFail();

        // Update
        $this->actingAs($admin)
            ->put(route('users.update', $created), [
                'name' => 'Web User Edited',
                'email' => 'web.user@example.com',
                'role_id' => $supervisorRoleId,
                'division_id' => $division->id,
                'is_active' => false,
            ])
            ->assertRedirect();

        $this->assertSame('Web User Edited', $created->fresh()->name);
        $this->assertFalse($created->fresh()->is_active);

        // Soft delete
        $this->actingAs($admin)
            ->delete(route('users.destroy', $created))
            ->assertRedirect();

        $this->assertSoftDeleted('users', ['id' => $created->id]);

        // Restore
        $this->actingAs($admin)
            ->post(route('users.restore', $created->id))
            ->assertRedirect();

        $this->assertNotSoftDeleted('users', ['id' => $created->id]);
    }

    public function test_inertia_shares_role_based_menu_abilities(): void
    {
        $foreman = $this->makeUser(RoleName::Foreman);
        $she = $this->makeUser(RoleName::She);

        $this->actingAs($foreman)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('auth.can.manageUsers', false)
                ->where('auth.can.viewKyt', false)
                ->where('auth.can.viewFire', false)
            );

        $this->actingAs($she)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('auth.can.manageUsers', false)
                ->where('auth.can.viewKyt', true)
                ->where('auth.can.viewFire', true)
            );
    }
}
