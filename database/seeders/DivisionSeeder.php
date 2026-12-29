<?php

namespace Database\Seeders;

use App\Enums\ApproverRole;
use App\Models\Division;
use App\Models\DivisionApprover;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DivisionSeeder extends Seeder
{
    /**
     * Seed divisions, supervisor/manager/plant_head users, and division_approvers.
     *
     * Temporary emails use @example.com with email_verified_at = null.
     * Only Sesar Tri (manager) and Imam S (plant_head) verify at those stages.
     * PPIC (Jupron/Wahyu) and D55L (Taslimah/Rita) intentionally keep both supervisors active.
     */
    public function run(): void
    {
        $roleIds = Role::pluck('id', 'name');
        $defaultPassword = Hash::make('password');

        $supervisorUsers = [
            'wahab' => ['name' => 'Wahab', 'username' => 'wahab', 'email' => 'wahab@example.com'],
            'enang_s' => ['name' => 'Enang S', 'username' => 'enang_s', 'email' => 'enang.s@example.com'],
            'bayu_agung' => ['name' => 'Bayu Agung', 'username' => 'bayu_agung', 'email' => 'bayu.agung@example.com'],
            'edy_s' => ['name' => 'Edy S', 'username' => 'edy_s', 'email' => 'edy.s@example.com'],
            'jupron' => ['name' => 'Jupron', 'username' => 'jupron', 'email' => 'jupron@example.com'],
            'wahyu' => ['name' => 'Wahyu', 'username' => 'wahyu', 'email' => 'wahyu@example.com'],
            'ernawati' => ['name' => 'Ernawati', 'username' => 'ernawati', 'email' => 'ernawati@example.com'],
            'taslimah' => ['name' => 'Taslimah', 'username' => 'taslimah', 'email' => 'taslimah@example.com'],
            'rita' => ['name' => 'Rita', 'username' => 'rita', 'email' => 'rita@example.com'],
            'atikah' => ['name' => 'Atikah', 'username' => 'atikah', 'email' => 'atikah@example.com'],
            'chairuli' => ['name' => 'Chairuli', 'username' => 'chairuli', 'email' => 'chairuli@example.com'],
            'yunita_indah' => ['name' => 'Yunita Indah', 'username' => 'yunita_indah', 'email' => 'yunita.indah@example.com'],
            'yulyanti' => ['name' => 'Yulyanti', 'username' => 'yulyanti', 'email' => 'yulyanti@example.com'],
            'pratama' => ['name' => 'Pratama', 'username' => 'pratama', 'email' => 'pratama@example.com'],
            'ady_f' => ['name' => 'Ady F', 'username' => 'ady_f', 'email' => 'ady.f@example.com'],
        ];

        $userModels = [];

        foreach ($supervisorUsers as $key => $data) {
            $userModels[$key] = User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'username' => $data['username'],
                    'name' => $data['name'],
                    'password' => $defaultPassword,
                    'role_id' => $roleIds['supervisor'],
                    'is_active' => true,
                    'email_verified_at' => null,
                ],
            );
        }

        // Manager verifier (only Sesar Tri has active manager verifier assignments)
        $sesarTri = User::updateOrCreate(
            ['email' => 'sesar.tri@example.com'],
            [
                'username' => 'sesar_tri',
                'name' => 'Sesar Tri',
                'password' => $defaultPassword,
                'role_id' => $roleIds['manager'],
                'is_active' => true,
                'email_verified_at' => null,
            ],
        );

        // SHE Manager (view-only on manager stage; SHE verification via role she)
        User::updateOrCreate(
            ['email' => 'hanang@example.com'],
            [
                'username' => 'hanang',
                'name' => 'Hanang',
                'password' => $defaultPassword,
                'role_id' => $roleIds['she'],
                'is_active' => true,
                'email_verified_at' => null,
            ],
        );

        // HRR Manager (view-only on manager stage)
        User::updateOrCreate(
            ['email' => 'ria.r@example.com'],
            [
                'username' => 'ria_r',
                'name' => 'Ria R',
                'password' => $defaultPassword,
                'role_id' => $roleIds['manager'],
                'is_active' => true,
                'email_verified_at' => null,
            ],
        );

        // Plant Head verifier
        $imamS = User::updateOrCreate(
            ['email' => 'imam.s@example.com'],
            [
                'username' => 'imam_s',
                'name' => 'Imam S',
                'password' => $defaultPassword,
                'role_id' => $roleIds['plant_head'],
                'is_active' => true,
                'email_verified_at' => null,
            ],
        );

        $divisions = [
            ['name' => 'Headrest', 'supervisors' => ['wahab']],
            ['name' => 'Saidan', 'supervisors' => ['enang_s']],
            ['name' => 'Quality Headrest', 'supervisors' => ['bayu_agung']],
            ['name' => 'Quality Sewing', 'supervisors' => ['edy_s']],
            ['name' => 'PPIC', 'supervisors' => ['jupron', 'wahyu']],
            ['name' => 'Sewing D52B', 'supervisors' => ['ernawati']],
            ['name' => 'D55L', 'supervisors' => ['taslimah', 'rita']],
            ['name' => 'D14N', 'supervisors' => ['taslimah']],
            ['name' => 'D26A Front', 'supervisors' => ['atikah']],
            ['name' => 'D26A Rear', 'supervisors' => ['chairuli']],
            ['name' => 'D74A', 'supervisors' => ['chairuli']],
            ['name' => 'Sewing Training', 'supervisors' => ['yunita_indah']],
            ['name' => 'HRGA', 'supervisors' => ['yulyanti']],
            ['name' => 'IT', 'supervisors' => ['pratama']],
            ['name' => 'Maintenance', 'supervisors' => ['ady_f']],
            ['name' => 'Kaizen', 'supervisors' => ['chairuli']],
        ];

        foreach ($divisions as $index => $entry) {
            $division = Division::updateOrCreate(
                ['name' => $entry['name']],
                [
                    'description' => null,
                    'target_karyawan' => 0,
                    'sort_order' => $index + 1,
                ],
            );

            foreach ($entry['supervisors'] as $supervisorKey) {
                $supervisor = $userModels[$supervisorKey];

                if ($supervisor->division_id === null) {
                    $supervisor->update(['division_id' => $division->id]);
                }

                DivisionApprover::updateOrCreate(
                    [
                        'division_id' => $division->id,
                        'approver_role' => ApproverRole::Supervisor->value,
                        'user_id' => $supervisor->id,
                    ],
                    ['is_active' => true],
                );
            }

            // Manager verifier: Pak Sesar Tri only
            DivisionApprover::updateOrCreate(
                [
                    'division_id' => $division->id,
                    'approver_role' => ApproverRole::Manager->value,
                    'user_id' => $sesarTri->id,
                ],
                ['is_active' => true],
            );

            // Plant Head verifier: Imam S
            DivisionApprover::updateOrCreate(
                [
                    'division_id' => $division->id,
                    'approver_role' => ApproverRole::PlantHead->value,
                    'user_id' => $imamS->id,
                ],
                ['is_active' => true],
            );
        }
    }
}
