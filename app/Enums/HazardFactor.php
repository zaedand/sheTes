<?php

namespace App\Enums;

enum HazardFactor: string
{
    case Man = 'man';
    case Machine = 'machine';
    case Method = 'method';
    case Material = 'material';
    case Environment = 'environment';

    public function label(): string
    {
        return match ($this) {
            self::Man => 'Man',
            self::Machine => 'Machine',
            self::Method => 'Method',
            self::Material => 'Material',
            self::Environment => 'Environment',
        };
    }
}
