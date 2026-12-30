<?php

namespace Tests\Feature\Ibpr;

use App\Enums\ControlType;
use App\Enums\HazardFactor;
use App\Enums\IbprReportStatus;
use App\Enums\PhotoPhase;
use App\Enums\RoleName;
use App\Enums\VerificationStage;
use App\Enums\VerificationStatus;
use App\Models\Division;
use App\Models\IbprReport;
use App\Models\IbprReportPhoto;
use App\Models\IbprReportVerification;
use App\Models\RiskLevel;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RiskMasterSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IbprSchemaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([RoleSeeder::class, RiskMasterSeeder::class]);
    }

    public function test_ibpr_report_supports_multi_4m1e_per_row_photos_and_four_verification_stages(): void
    {
        $foremanRoleId = Role::where('name', RoleName::Foreman->value)->value('id');
        $reporter = User::factory()->create(['role_id' => $foremanRoleId]);
        $division = Division::create(['name' => 'PPIC', 'sort_order' => 1]);
        $picDivision = Division::create(['name' => 'Maintenance', 'sort_order' => 2]);
        $levelIII = RiskLevel::where('code', 'III')->firstOrFail();

        $report = IbprReport::create([
            'report_code' => 'IBR-2026-12-0001',
            'report_date' => '2026-12-30',
            'reporter_id' => $reporter->id,
            'division_id' => $division->id,
            'location_note' => 'Area Loading Dock',
            'hazard_factors' => [HazardFactor::Man->value, HazardFactor::Method->value, HazardFactor::Machine->value],
            'description' => 'Karena prosedur pengangkatan kurang jelas maka pekerja berisiko terjepit.',
            'control_type' => ControlType::EngineeringControl->value,
            'severity_value' => 6,
            'likelihood_value' => 2,
            'frequency_value' => 2,
            'risk_point' => 10,
            'risk_level_id' => $levelIII->id,
            'repair_pic_division_id' => $picDivision->id,
            'status' => IbprReportStatus::WaitingSpv->value,
        ]);

        // Per-row photos
        $beforePhoto = IbprReportPhoto::create([
            'report_id' => $report->id,
            'phase' => PhotoPhase::Before->value,
            'file_path' => 'private/ibpr/before-1.jpg',
            'uploaded_by' => $reporter->id,
        ]);
        $afterPhoto = IbprReportPhoto::create([
            'report_id' => $report->id,
            'phase' => PhotoPhase::After->value,
            'file_path' => 'private/ibpr/after-1.jpg',
            'uploaded_by' => $reporter->id,
        ]);

        // Four verification stages
        $stages = [
            VerificationStage::Spv,
            VerificationStage::She,
            VerificationStage::Manager,
            VerificationStage::PlantHead,
        ];

        foreach ($stages as $stage) {
            IbprReportVerification::create([
                'report_id' => $report->id,
                'stage' => $stage->value,
                'round' => 1,
                'status' => VerificationStatus::Pending->value,
            ]);
        }

        $report->refresh()->load(['reporter', 'division', 'repairPicDivision', 'riskLevel', 'beforePhotos', 'afterPhotos', 'verifications']);

        $this->assertSame(['man', 'method', 'machine'], $report->hazard_factors);
        $this->assertSame(ControlType::EngineeringControl, $report->control_type);
        $this->assertSame(IbprReportStatus::WaitingSpv, $report->status);
        $this->assertSame('Maintenance', $report->repairPicDivision->name);
        $this->assertCount(1, $report->beforePhotos);
        $this->assertCount(1, $report->afterPhotos);
        $this->assertCount(4, $report->verifications);

        // Soft delete check on all three models
        $beforePhoto->delete();
        $afterPhoto->delete();
        $verification = $report->verifications->first();
        $verification->delete();
        $report->delete();

        $this->assertSoftDeleted('ibpr_report_photos', ['id' => $beforePhoto->id]);
        $this->assertSoftDeleted('ibpr_report_photos', ['id' => $afterPhoto->id]);
        $this->assertSoftDeleted('ibpr_report_verifications', ['id' => $verification->id]);
        $this->assertSoftDeleted('ibpr_reports', ['id' => $report->id]);
    }

    public function test_ibpr_verification_enforces_unique_report_stage_round(): void
    {
        $reporter = User::factory()->create();
        $division = Division::create(['name' => 'D55L', 'sort_order' => 1]);

        $report = IbprReport::create([
            'report_code' => 'IBR-2026-12-0002',
            'report_date' => '2026-12-30',
            'reporter_id' => $reporter->id,
            'division_id' => $division->id,
            'hazard_factors' => [HazardFactor::Environment->value],
            'description' => 'Potensi bahaya lingkungan kerja.',
            'status' => IbprReportStatus::WaitingSpv->value,
        ]);

        IbprReportVerification::create([
            'report_id' => $report->id,
            'stage' => VerificationStage::Spv->value,
            'round' => 1,
            'status' => VerificationStatus::Approved->value,
            'verifier_id' => $reporter->id,
        ]);

        $this->expectException(QueryException::class);

        IbprReportVerification::create([
            'report_id' => $report->id,
            'stage' => VerificationStage::Spv->value,
            'round' => 1,
            'status' => VerificationStatus::Pending->value,
        ]);
    }

    public function test_verification_stage_chain_and_control_hierarchy_helpers(): void
    {
        $this->assertSame(VerificationStage::She, VerificationStage::Spv->next());
        $this->assertSame(VerificationStage::Manager, VerificationStage::She->next());
        $this->assertSame(VerificationStage::PlantHead, VerificationStage::Manager->next());
        $this->assertNull(VerificationStage::PlantHead->next());

        $this->assertSame(IbprReportStatus::WaitingSpv, IbprReportStatus::fromStage(VerificationStage::Spv));
        $this->assertSame(IbprReportStatus::WaitingShe, IbprReportStatus::fromStage(VerificationStage::She));
        $this->assertSame(IbprReportStatus::WaitingManager, IbprReportStatus::fromStage(VerificationStage::Manager));
        $this->assertSame(IbprReportStatus::WaitingPlantHead, IbprReportStatus::fromStage(VerificationStage::PlantHead));

        $this->assertLessThan(ControlType::Substitution->rank(), ControlType::Elimination->rank());
        $this->assertLessThan(ControlType::Ppe->rank(), ControlType::Administrative->rank());
    }
}
