<?php

namespace App\Enums;

enum RiskScaleType: string
{
    case Severity = 'severity';
    case Likelihood = 'likelihood';
    case Frequency = 'frequency';

    public function label(): string
    {
        return match ($this) {
            self::Severity => 'Keparahan (S)',
            self::Likelihood => 'Kemungkinan (P)',
            self::Frequency => 'Frekuensi (F)',
        };
    }
}
