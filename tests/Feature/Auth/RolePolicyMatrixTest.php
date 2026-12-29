<?php

namespace Tests\Feature\Auth;

use App\Enums\ApproverRole;
use App\Enums\RoleName;
use App\Models\Division;
use App\Models\DivisionApprover;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\DivisionSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class RolePolicyMatrixTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleSeeder::class);
    }

    private function makeUser(RoleName $roleName, bool $isActive = true): User
    {
        $roleId = Role::where('name', $roleName->value)->value('id');

        return User::factory()->create([
            'role_id' => $roleId,
            'is_active' => $isActive,
        ]);
    }

    private function attachApprover(User $user, Division $division, ApproverRole $approverRole): void
    {
        DivisionApprover::create([
            'division_id' => $division->id,
            'approver_role' => $approverRole->value,
            'user_id' => $user->id,
            'is_active' => true,
        ]);
    }

    /**
     * @return array<string, array{role: RoleName, ability: string, expected: bool}>
     */
    public static function moduleAbilityMatrixProvider(): array
    {
        $matrix = [
            RoleName::SuperAdmin->value => [
                'ibpr.viewAny' => true, 'ibpr.view' => true, 'ibpr.create' => true, 'ibpr.update' => true, 'ibpr.delete' => true,
                'finding.viewAny' => true, 'finding.view' => true, 'finding.create' => true, 'finding.update' => true, 'finding.delete' => true,
                'kyt.viewAny' => true, 'kyt.view' => true, 'kyt.create' => true, 'kyt.update' => true, 'kyt.delete' => true,
                'fire.viewAny' => true, 'fire.view' => true, 'fire.create' => true, 'fire.update' => true, 'fire.delete' => true,
                'verification.viewAny' => true, 'verification.view' => true,
                'verification.edit.spv' => true, 'verification.edit.she' => true, 'verification.edit.manager' => true, 'verification.edit.plant_head' => true,
            ],
            RoleName::Foreman->value => [
                'ibpr.viewAny' => true, 'ibpr.view' => true, 'ibpr.create' => true, 'ibpr.update' => true, 'ibpr.delete' => false,
                'finding.viewAny' => true, 'finding.view' => true, 'finding.create' => true, 'finding.update' => true, 'finding.delete' => false,
                'kyt.viewAny' => false, 'kyt.view' => false, 'kyt.create' => false, 'kyt.update' => false, 'kyt.delete' => false,
                'fire.viewAny' => false, 'fire.view' => false, 'fire.create' => false, 'fire.update' => false, 'fire.delete' => false,
                'verification.viewAny' => true, 'verification.view' => true,
                'verification.edit.spv' => false, 'verification.edit.she' => false, 'verification.edit.manager' => false, 'verification.edit.plant_head' => false,
            ],
            RoleName::Supervisor->value => [
                'ibpr.viewAny' => true, 'ibpr.view' => true, 'ibpr.create' => true, 'ibpr.update' => true, 'ibpr.delete' => false,
                'finding.viewAny' => true, 'finding.view' => true, 'finding.create' => true, 'finding.update' => true, 'finding.delete' => false,
                'kyt.viewAny' => false, 'kyt.view' => false, 'kyt.create' => false, 'kyt.update' => false, 'kyt.delete' => false,
                'fire.viewAny' => false, 'fire.view' => false, 'fire.create' => false, 'fire.update' => false, 'fire.delete' => false,
                'verification.viewAny' => true, 'verification.view' => true,
                'verification.edit.spv' => true, 'verification.edit.she' => false, 'verification.edit.manager' => false, 'verification.edit.plant_head' => false,
            ],
            RoleName::She->value => [
                'ibpr.viewAny' => true, 'ibpr.view' => true, 'ibpr.create' => true, 'ibpr.update' => true, 'ibpr.delete' => false,
                'finding.viewAny' => true, 'finding.view' => true, 'finding.create' => true, 'finding.update' => true, 'finding.delete' => true,
                'kyt.viewAny' => true, 'kyt.view' => true, 'kyt.create' => true, 'kyt.update' => true, 'kyt.delete' => true,
                'fire.viewAny' => true, 'fire.view' => true, 'fire.create' => true, 'fire.update' => true, 'fire.delete' => true,
                'verification.viewAny' => true, 'verification.view' => true,
                'verification.edit.spv' => false, 'verification.edit.she' => true, 'verification.edit.manager' => false, 'verification.edit.plant_head' => false,
            ],
            RoleName::Manager->value => [
                'ibpr.viewAny' => true, 'ibpr.view' => true, 'ibpr.create' => true, 'ibpr.update' => true, 'ibpr.delete' => false,
                'finding.viewAny' => true, 'finding.view' => true, 'finding.create' => true, 'finding.update' => true, 'finding.delete' => false,
                'kyt.viewAny' => true, 'kyt.view' => true, 'kyt.create' => false, 'kyt.update' => false, 'kyt.delete' => false,
                'fire.viewAny' => true, 'fire.view' => true, 'fire.create' => false, 'fire.update' => false, 'fire.delete' => false,
                'verification.viewAny' => true, 'verification.view' => true,
                'verification.edit.spv' => false, 'verification.edit.she' => false, 'verification.edit.manager' => true, 'verification.edit.plant_head' => false,
            ],
            RoleName::PlantHead->value => [
                'ibpr.viewAny' => true, 'ibpr.view' => true, 'ibpr.create' => true, 'ibpr.update' => true, 'ibpr.delete' => false,
                'finding.viewAny' => true, 'finding.view' => true, 'finding.create' => true, 'finding.update' => true, 'finding.delete' => false,
                'kyt.viewAny' => true, 'kyt.view' => true, 'kyt.create' => false, 'kyt.update' => false, 'kyt.delete' => false,
                'fire.viewAny' => true, 'fire.view' => true, 'fire.create' => false, 'fire.update' => false, 'fire.delete' => false,
                'verification.viewAny' => true, 'verification.view' => true,
                'verification.edit.spv' => false, 'verification.edit.she' => false, 'verification.edit.manager' => false, 'verification.edit.plant_head' => true,
            ],
        ];

        $cases = [];

        foreach ($matrix as $roleSlug => $abilities) {
            $role = RoleName::from($roleSlug);
            foreach ($abilities as $ability => $expected) {
                $cases["{$roleSlug} -> {$ability}"] = [
                    'role' => $role,
                    'ability' => $ability,
                    'expected' => $expected,
                ];
            }
        }

        return $cases;
    }

    #[DataProvider('moduleAbilityMatrixProvider')]
    public function test_role_module_ability_matrix(RoleName $role, string $ability, bool $expected): void
    {
        $user = $this->makeUser($role);

        if (in_array($ability, ['verification.edit.spv', 'verification.edit.manager', 'verification.edit.plant_head'], true)) {
            $division = Division::create(['name' => 'Test Division', 'sort_order' => 1]);
            $approverRole = match ($ability) {
                'verification.edit.spv' => ApproverRole::Supervisor,
                'verification.edit.manager' => ApproverRole::Manager,
                'verification.edit.plant_head' => ApproverRole::PlantHead,
            };

            if ($role !== RoleName::SuperAdmin && $expected) {
                $this->attachApprover($user, $division, $approverRole);
            }

            $this->assertSame($expected, Gate::forUser($user)->allows($ability, $division->id));

            return;
        }

        $this->assertSame($expected, Gate::forUser($user)->allows($ability));
    }

    public function test_only_super_admin_can_manage_users_and_cannot_delete_self(): void
    {
        $superAdmin = $this->makeUser(RoleName::SuperAdmin);
        $target = $this->makeUser(RoleName::Foreman);

        $this->assertTrue(Gate::forUser($superAdmin)->allows('viewAny', User::class));
        $this->assertTrue(Gate::forUser($superAdmin)->allows('view', $target));
        $this->assertTrue(Gate::forUser($superAdmin)->allows('create', User::class));
        $this->assertTrue(Gate::forUser($superAdmin)->allows('update', $target));
        $this->assertTrue(Gate::forUser($superAdmin)->allows('delete', $target));
        $this->assertTrue(Gate::forUser($superAdmin)->allows('restore', $target));
        $this->assertFalse(Gate::forUser($superAdmin)->allows('delete', $superAdmin));

        foreach ([RoleName::Foreman, RoleName::Supervisor, RoleName::She, RoleName::Manager, RoleName::PlantHead] as $role) {
            $user = $this->makeUser($role);
            $this->assertFalse(Gate::forUser($user)->allows('viewAny', User::class));
            $this->assertFalse(Gate::forUser($user)->allows('view', $target));
            $this->assertFalse(Gate::forUser($user)->allows('create', User::class));
            $this->assertFalse(Gate::forUser($user)->allows('update', $target));
            $this->assertFalse(Gate::forUser($user)->allows('delete', $target));
            $this->assertFalse(Gate::forUser($user)->allows('restore', $target));
        }
    }

    public function test_seeded_approver_scoping_for_shared_supervisors_manager_and_plant_head(): void
    {
        $this->seed(DivisionSeeder::class);

        $ppic = Division::where('name', 'PPIC')->firstOrFail();
        $d55l = Division::where('name', 'D55L')->firstOrFail();
        $headrest = Division::where('name', 'Headrest')->firstOrFail();

        $jupron = User::where('email', 'jupron@example.com')->firstOrFail();
        $wahyu = User::where('email', 'wahyu@example.com')->firstOrFail();
        $taslimah = User::where('email', 'taslimah@example.com')->firstOrFail();
        $rita = User::where('email', 'rita@example.com')->firstOrFail();
        $sesarTri = User::where('email', 'sesar.tri@example.com')->firstOrFail();
        $riaR = User::where('email', 'ria.r@example.com')->firstOrFail();
        $hanang = User::where('email', 'hanang@example.com')->firstOrFail();
        $imamS = User::where('email', 'imam.s@example.com')->firstOrFail();

        // Shared supervisors on PPIC (Jupron/Wahyu)
        $this->assertSame('Jupron/Wahyu', $ppic->supervisor_display_name);
        $this->assertTrue(Gate::forUser($jupron)->allows('verification.edit.spv', $ppic->id));
        $this->assertTrue(Gate::forUser($wahyu)->allows('verification.edit.spv', $ppic->id));
        $this->assertFalse(Gate::forUser($jupron)->allows('verification.edit.spv', $headrest->id));

        // Shared supervisors on D55L (Taslimah/Rita)
        $this->assertSame('Taslimah/Rita', $d55l->supervisor_display_name);
        $this->assertTrue(Gate::forUser($taslimah)->allows('verification.edit.spv', $d55l->id));
        $this->assertTrue(Gate::forUser($rita)->allows('verification.edit.spv', $d55l->id));
        $this->assertFalse(Gate::forUser($rita)->allows('verification.edit.spv', $ppic->id));

        // Manager stage: Sesar Tri only; Ria R & Hanang cannot verify manager stage
        $this->assertTrue(Gate::forUser($sesarTri)->allows('verification.edit.manager', $ppic->id));
        $this->assertTrue(Gate::forUser($sesarTri)->allows('verification.edit.manager', $headrest->id));
        $this->assertFalse(Gate::forUser($riaR)->allows('verification.edit.manager', $ppic->id));
        $this->assertFalse(Gate::forUser($hanang)->allows('verification.edit.manager', $ppic->id));

        // SHE stage: Hanang (role she) can verify
        $this->assertTrue(Gate::forUser($hanang)->allows('verification.edit.she', $ppic->id));

        // Plant Head stage: Imam S can verify
        $this->assertTrue(Gate::forUser($imamS)->allows('verification.edit.plant_head', $ppic->id));
        $this->assertFalse(Gate::forUser($sesarTri)->allows('verification.edit.plant_head', $ppic->id));
    }

    public function test_inactive_user_and_roleless_user_are_denied_everywhere(): void
    {
        $inactiveAdmin = $this->makeUser(RoleName::SuperAdmin, isActive: false);
        $rolelessUser = User::factory()->create(['role_id' => null, 'is_active' => true]);

        foreach (['ibpr.viewAny', 'finding.viewAny', 'kyt.viewAny', 'fire.viewAny', 'verification.viewAny', 'verification.edit.spv'] as $ability) {
            $this->assertFalse(Gate::forUser($inactiveAdmin)->allows($ability));
            $this->assertFalse(Gate::forUser($rolelessUser)->allows($ability));
        }

        $this->assertFalse(Gate::forUser($inactiveAdmin)->allows('viewAny', User::class));
        $this->assertFalse(Gate::forUser($rolelessUser)->allows('viewAny', User::class));
    }
}
