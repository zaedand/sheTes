<?php

namespace App\Enums;

enum ControlType: string
{
    case Elimination = 'elimination';
    case Substitution = 'substitution';
    case EngineeringControl = 'engineering_control';
    case Administrative = 'administrative';
    case Ppe = 'ppe';

    public function label(): string
    {
        return match ($this) {
            self::Elimination => 'Eliminasi',
            self::Substitution => 'Substitusi',
            self::EngineeringControl => 'Rekayasa Teknik (Engineering Control)',
            self::Administrative => 'Administratif',
            self::Ppe => 'APD (PPE)',
        };
    }

    public function rank(): int
    {
        return match ($this) {
            self::Elimination => 1,
            self::Substitution => 2,
            self::EngineeringControl => 3,
            self::Administrative => 4,
            self::Ppe => 5,
        };
    }
}
