<?php

namespace App\Enums;

enum PhotoPhase: string
{
    case Before = 'before';
    case After = 'after';

    public function label(): string
    {
        return match ($this) {
            self::Before => 'Sebelum',
            self::After => 'Sesudah',
        };
    }
}
