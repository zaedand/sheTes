<?php

namespace App\Enums;

enum ApproverRole: string
{
    case Supervisor = 'supervisor';
    case Manager = 'manager';
    case PlantHead = 'plant_head';

    public function label(): string
    {
        return match ($this) {
            self::Supervisor => 'Supervisor',
            self::Manager => 'Manager',
            self::PlantHead => 'Plant Head',
        };
    }
}
