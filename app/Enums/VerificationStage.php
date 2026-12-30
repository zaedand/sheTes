<?php

namespace App\Enums;

enum VerificationStage: string
{
    case Spv = 'spv';
    case She = 'she';
    case Manager = 'manager';
    case PlantHead = 'plant_head';

    public function label(): string
    {
        return match ($this) {
            self::Spv => 'Supervisor',
            self::She => 'SHE',
            self::Manager => 'Manager',
            self::PlantHead => 'Plant Head',
        };
    }

    public function order(): int
    {
        return match ($this) {
            self::Spv => 1,
            self::She => 2,
            self::Manager => 3,
            self::PlantHead => 4,
        };
    }

    public function next(): ?self
    {
        return match ($this) {
            self::Spv => self::She,
            self::She => self::Manager,
            self::Manager => self::PlantHead,
            self::PlantHead => null,
        };
    }
}
