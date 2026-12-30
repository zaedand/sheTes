<?php

namespace Tests\Feature\Ibpr;

use App\Enums\RiskScaleType;
use App\Models\RiskScaleItem;
use App\Services\RiskScoringService;
use Database\Seeders\RiskMasterSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class RiskScoringServiceTest extends TestCase
{
    use RefreshDatabase;

    private RiskScoringService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RiskMasterSeeder::class);
        $this->service = new RiskScoringService;
    }

    public function test_computes_all_four_ibpr_risk_levels(): void
    {
        // Level I: 1 + 1 + 1 = 3, 1 + 2 + 1 = 4
        $minI = $this->service->score(1, 1, 1);
        $this->assertSame(3, $minI['risk_point']);
        $this->assertSame('I', $minI['risk_level']->code);

        $maxI = $this->service->score(1, 2, 1);
        $this->assertSame(4, $maxI['risk_point']);
        $this->assertSame('I', $maxI['risk_level']->code);

        // Level II: 3 + 1 + 1 = 5, 3 + 2 + 2 = 7
        $minII = $this->service->score(3, 1, 1);
        $this->assertSame(5, $minII['risk_point']);
        $this->assertSame('II', $minII['risk_level']->code);

        $maxII = $this->service->score(3, 2, 2);
        $this->assertSame(7, $maxII['risk_point']);
        $this->assertSame('II', $maxII['risk_level']->code);

        // Level III: 6 + 1 + 1 = 8, 6 + 4 + 1 = 11
        $minIII = $this->service->score(6, 1, 1);
        $this->assertSame(8, $minIII['risk_point']);
        $this->assertSame('III', $minIII['risk_level']->code);

        $maxIII = $this->service->score(6, 4, 1);
        $this->assertSame(11, $maxIII['risk_point']);
        $this->assertSame('III', $maxIII['risk_level']->code);

        // Level IV: 10 + 1 + 1 = 12, 10 + 6 + 3 = 19
        $minIV = $this->service->score(10, 1, 1);
        $this->assertSame(12, $minIV['risk_point']);
        $this->assertSame('IV', $minIV['risk_level']->code);

        $maxIV = $this->service->score(10, 6, 3);
        $this->assertSame(19, $maxIV['risk_point']);
        $this->assertSame('IV', $maxIV['risk_level']->code);
    }

    public function test_rejects_invalid_ibpr_scale_values(): void
    {
        try {
            $this->service->score(5, 3, 4);
            $this->fail('Expected ValidationException for invalid IBPR scale values.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('severity_value', $e->errors());
            $this->assertArrayHasKey('likelihood_value', $e->errors());
            $this->assertArrayHasKey('frequency_value', $e->errors());
        }
    }

    public function test_rejects_point_outside_risk_level_range(): void
    {
        RiskScaleItem::create([
            'applies_to' => 'patrol',
            'scale_type' => RiskScaleType::Severity->value,
            'label' => 'Ekstrem',
            'value' => 15,
            'sort_order' => 1,
            'is_active' => true,
        ]);
        RiskScaleItem::create([
            'applies_to' => 'patrol',
            'scale_type' => RiskScaleType::Likelihood->value,
            'label' => 'Sangat tinggi',
            'value' => 6,
            'sort_order' => 1,
            'is_active' => true,
        ]);
        RiskScaleItem::create([
            'applies_to' => 'patrol',
            'scale_type' => RiskScaleType::Frequency->value,
            'label' => 'Sampel F=4',
            'value' => 4,
            'sort_order' => 1,
            'is_active' => true,
        ]);

        try {
            $this->service->score(15, 6, 4, 'patrol');
            $this->fail('Expected ValidationException for risk_point 25 (>20).');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('risk_point', $e->errors());
        }
    }

    public function test_patrol_reads_scales_dynamically_from_database_including_f_4(): void
    {
        RiskScaleItem::create([
            'applies_to' => 'patrol',
            'scale_type' => RiskScaleType::Severity->value,
            'label' => 'S=3',
            'value' => 3,
            'sort_order' => 1,
            'is_active' => true,
        ]);
        RiskScaleItem::create([
            'applies_to' => 'patrol',
            'scale_type' => RiskScaleType::Likelihood->value,
            'label' => 'P=2',
            'value' => 2,
            'sort_order' => 1,
            'is_active' => true,
        ]);
        RiskScaleItem::create([
            'applies_to' => 'patrol',
            'scale_type' => RiskScaleType::Frequency->value,
            'label' => 'F=4',
            'value' => 4,
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $result = $this->service->score(3, 2, 4, 'patrol');

        $this->assertSame(9, $result['risk_point']);
        $this->assertSame('III', $result['risk_level']->code);
    }

    public function test_rejects_inactive_scale_item(): void
    {
        RiskScaleItem::where('applies_to', 'ibpr')
            ->where('scale_type', RiskScaleType::Severity->value)
            ->where('value', 10)
            ->update(['is_active' => false]);

        $this->expectException(ValidationException::class);

        $this->service->score(10, 4, 2);
    }

    public function test_rejects_unknown_applies_to_scope(): void
    {
        $this->expectException(ValidationException::class);

        $this->service->score(1, 1, 1, 'unknown');
    }
}
