<?php

namespace App\Enums;

enum RoleName: string
{
    case SuperAdmin = 'super_admin';
    case Foreman = 'foreman';
    case Supervisor = 'supervisor';
    case She = 'she';
    case Manager = 'manager';
    case PlantHead = 'plant_head';

    public function label(): string
    {
        return match ($this) {
            self::SuperAdmin => 'Super Admin',
            self::Foreman => 'Leader/Foreman (PIC)',
            self::Supervisor => 'Supervisor',
            self::She => 'SHE',
            self::Manager => 'Manager',
            self::PlantHead => 'Plant Head',
        };
    }
}
