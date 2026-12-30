<?php

namespace Tests\Feature\Master;

use App\Enums\HazardFactor;
use App\Enums\RiskScaleType;
use App\Models\PatrolCategory;
use App\Models\RiskLevel;
use App\Models\RiskScaleItem;
use Database\Seeders\PatrolCategorySeeder;
use Database\Seeders\RiskMasterSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasterSeedersTest extends TestCase
{
    use RefreshDatabase;

    public function test_risk_master_seeder_populates_levels_and_ibpr_scales(): void
    {
        $this->seed(RiskMasterSeeder::class);

        $this->assertDatabaseCount('risk_levels', 4);
        $this->assertSame(['I', 'II', 'III', 'IV'], RiskLevel::orderBy('min_point')->pluck('code')->all());

        $this->assertSame(11, RiskScaleItem::where('applies_to', 'ibpr')->count());
        $this->assertSame(0, RiskScaleItem::where('applies_to', 'patrol')->count());

        $this->assertSame(
            [10, 6, 3, 1],
            RiskScaleItem::where('applies_to', 'ibpr')
                ->where('scale_type', RiskScaleType::Severity->value)
                ->orderByDesc('value')
                ->pluck('value')
                ->all(),
        );

        $this->assertSame(
            [6, 4, 2, 1],
            RiskScaleItem::where('applies_to', 'ibpr')
                ->where('scale_type', RiskScaleType::Likelihood->value)
                ->orderByDesc('value')
                ->pluck('value')
                ->all(),
        );

        $this->assertSame(
            [3, 2, 1],
            RiskScaleItem::where('applies_to', 'ibpr')
                ->where('scale_type', RiskScaleType::Frequency->value)
                ->orderByDesc('value')
                ->pluck('value')
                ->all(),
        );

        // Idempotent re-seed
        $this->seed(RiskMasterSeeder::class);
        $this->assertDatabaseCount('risk_levels', 4);
        $this->assertSame(11, RiskScaleItem::where('applies_to', 'ibpr')->count());
    }

    public function test_patrol_category_seeder_populates_stop_6_codes(): void
    {
        $this->seed(PatrolCategorySeeder::class);

        $this->assertDatabaseCount('patrol_categories', 8);
        $this->assertSame(
            ['A', 'B', 'C', 'D', 'E', 'F', '2S', 'ENV'],
            PatrolCategory::orderBy('sort_order')->pluck('code')->all(),
        );
        $this->assertSame(
            ['STOP 6'],
            PatrolCategory::query()->distinct()->pluck('group_name')->all(),
        );

        // Idempotent re-seed
        $this->seed(PatrolCategorySeeder::class);
        $this->assertDatabaseCount('patrol_categories', 8);
    }

    public function test_hazard_factor_enum_contains_full_4m1e_including_method(): void
    {
        $values = array_map(fn (HazardFactor $factor): string => $factor->value, HazardFactor::cases());

        $this->assertSame(['man', 'machine', 'method', 'material', 'environment'], $values);
    }
}
