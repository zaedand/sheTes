<?php

namespace Database\Seeders;

use App\Enums\RiskScaleType;
use App\Models\RiskLevel;
use App\Models\RiskScaleItem;
use Illuminate\Database\Seeder;

class RiskMasterSeeder extends Seeder
{
    /**
     * Seed risk_levels (I-IV) and IBPR risk_scale_items (S/P/F).
     * Patrol S/P/F scale legend is intentionally omitted until officially confirmed.
     */
    public function run(): void
    {
        $levels = [
            [
                'code' => 'I',
                'min_point' => 3,
                'max_point' => 4,
                'evaluation' => 'Risiko rendah',
                'priority_action' => 'Lakukan langkah pengurangan risiko seperlunya',
                'color' => '#12b76a',
            ],
            [
                'code' => 'II',
                'min_point' => 5,
                'max_point' => 7,
                'evaluation' => 'Risiko sedang',
                'priority_action' => 'Lakukan tindakan pengurangan risiko berdasarkan planning',
                'color' => '#f79009',
            ],
            [
                'code' => 'III',
                'min_point' => 8,
                'max_point' => 11,
                'evaluation' => 'Risiko tinggi',
                'priority_action' => 'Lakukan tindakan pengurangan risiko',
                'color' => '#fb6514',
            ],
            [
                'code' => 'IV',
                'min_point' => 12,
                'max_point' => 20,
                'evaluation' => 'Risiko sangat tinggi',
                'priority_action' => 'Segera lakukan tindakan pengurangan risiko',
                'color' => '#f04438',
            ],
        ];

        foreach ($levels as $level) {
            RiskLevel::updateOrCreate(
                ['code' => $level['code']],
                $level,
            );
        }

        $ibprScales = [
            ['scale_type' => RiskScaleType::Severity->value, 'label' => 'Cedera fatal', 'value' => 10, 'sort_order' => 1],
            ['scale_type' => RiskScaleType::Severity->value, 'label' => 'Luka berat', 'value' => 6, 'sort_order' => 2],
            ['scale_type' => RiskScaleType::Severity->value, 'label' => 'Luka ringan', 'value' => 3, 'sort_order' => 3],
            ['scale_type' => RiskScaleType::Severity->value, 'label' => 'Cedera ringan', 'value' => 1, 'sort_order' => 4],

            ['scale_type' => RiskScaleType::Likelihood->value, 'label' => 'Pasti terjadi', 'value' => 6, 'sort_order' => 1],
            ['scale_type' => RiskScaleType::Likelihood->value, 'label' => 'Kemungkinannya tinggi', 'value' => 4, 'sort_order' => 2],
            ['scale_type' => RiskScaleType::Likelihood->value, 'label' => 'Ada kemungkinan', 'value' => 2, 'sort_order' => 3],
            ['scale_type' => RiskScaleType::Likelihood->value, 'label' => 'Kemungkinannya hampir tidak ada', 'value' => 1, 'sort_order' => 4],

            ['scale_type' => RiskScaleType::Frequency->value, 'label' => 'Sering (1 hari lebih dari 1 kali)', 'value' => 3, 'sort_order' => 1],
            ['scale_type' => RiskScaleType::Frequency->value, 'label' => 'Kadang-kadang (1 minggu lebih dari 1 kali)', 'value' => 2, 'sort_order' => 2],
            ['scale_type' => RiskScaleType::Frequency->value, 'label' => 'Jarang (setengah tahun di bawah 1 kali)', 'value' => 1, 'sort_order' => 3],
        ];

        foreach ($ibprScales as $item) {
            RiskScaleItem::updateOrCreate(
                [
                    'applies_to' => 'ibpr',
                    'scale_type' => $item['scale_type'],
                    'value' => $item['value'],
                ],
                [
                    'label' => $item['label'],
                    'standard' => null,
                    'sort_order' => $item['sort_order'],
                    'is_active' => true,
                ],
            );
        }
    }
}
