<?php

namespace App\Enums;

enum IbprReportStatus: string
{
    case WaitingSpv = 'waiting_spv';
    case WaitingShe = 'waiting_she';
    case WaitingManager = 'waiting_manager';
    case WaitingPlantHead = 'waiting_plant_head';
    case Verified = 'verified';
    case Rejected = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::WaitingSpv => 'Menunggu Verifikasi SPV',
            self::WaitingShe => 'Menunggu Verifikasi SHE',
            self::WaitingManager => 'Menunggu Verifikasi Manager',
            self::WaitingPlantHead => 'Menunggu Verifikasi Plant Head',
            self::Verified => 'Terverifikasi',
            self::Rejected => 'Ditolak',
        };
    }

    public static function fromStage(VerificationStage $stage): self
    {
        return match ($stage) {
            VerificationStage::Spv => self::WaitingSpv,
            VerificationStage::She => self::WaitingShe,
            VerificationStage::Manager => self::WaitingManager,
            VerificationStage::PlantHead => self::WaitingPlantHead,
        };
    }
}
