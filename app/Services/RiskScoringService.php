<?php

namespace App\Services;

use App\Enums\RiskScaleType;
use App\Models\RiskLevel;
use App\Models\RiskScaleItem;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class RiskScoringService
{
    /**
     * Validate S/P/F against active risk_scale_items for the given module ("ibpr" or "patrol"),
     * compute total risk point server-side, and resolve the matching RiskLevel.
     *
     * @return array{severity_value: int, likelihood_value: int, frequency_value: int, risk_point: int, risk_level: RiskLevel}
     *
     * @throws ValidationException
     */
    public function score(int $severity, int $likelihood, int $frequency, string $appliesTo = 'ibpr'): array
    {
        if (! in_array($appliesTo, ['ibpr', 'patrol'], true)) {
            throw ValidationException::withMessages([
                'applies_to' => ['Jenis skala risiko tidak valid.'],
            ]);
        }

        $scales = $this->getScales($appliesTo);

        $errors = [];

        if (! $scales[RiskScaleType::Severity->value]->contains('value', $severity)) {
            $errors['severity_value'] = ['Nilai Keparahan (S) tidak sesuai dengan skala yang berlaku.'];
        }

        if (! $scales[RiskScaleType::Likelihood->value]->contains('value', $likelihood)) {
            $errors['likelihood_value'] = ['Nilai Kemungkinan (P) tidak sesuai dengan skala yang berlaku.'];
        }

        if (! $scales[RiskScaleType::Frequency->value]->contains('value', $frequency)) {
            $errors['frequency_value'] = ['Nilai Frekuensi (F) tidak sesuai dengan skala yang berlaku.'];
        }

        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }

        $point = $severity + $likelihood + $frequency;

        // Matches seeded risk_levels (I: 3-4, II: 5-7, III: 8-11, IV: 12-20)
        $riskLevel = RiskLevel::query()
            ->where('min_point', '<=', $point)
            ->where('max_point', '>=', $point)
            ->first();

        if (! $riskLevel) {
            throw ValidationException::withMessages([
                'risk_point' => ["Total poin risiko ({$point}) berada di luar rentang level yang valid."],
            ]);
        }

        return [
            'severity_value' => $severity,
            'likelihood_value' => $likelihood,
            'frequency_value' => $frequency,
            'risk_point' => $point,
            'risk_level' => $riskLevel,
        ];
    }

    /**
     * Load active scale items grouped by RiskScaleType value.
     *
     * @return array<string, Collection<int, RiskScaleItem>>
     */
    public function getScales(string $appliesTo = 'ibpr'): array
    {
        $items = RiskScaleItem::query()
            ->where('applies_to', $appliesTo)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->groupBy(fn (RiskScaleItem $item): string => $item->scale_type->value);

        return [
            RiskScaleType::Severity->value => $items->get(RiskScaleType::Severity->value, collect()),
            RiskScaleType::Likelihood->value => $items->get(RiskScaleType::Likelihood->value, collect()),
            RiskScaleType::Frequency->value => $items->get(RiskScaleType::Frequency->value, collect()),
        ];
    }
}
