<?php

namespace App\Policies;

use App\Enums\ApproverRole;
use App\Enums\RoleName;
use App\Models\User;

class VerificationPolicy
{
    public function canView(User $user): bool
    {
        return $this->isActiveWithRole($user);
    }

    public function canEditStage(User $user, string $stage, ?int $divisionId = null): bool
    {
        if (! $this->isActiveWithRole($user)) {
            return false;
        }

        if ($user->hasRole(RoleName::SuperAdmin->value)) {
            return true;
        }

        return match ($stage) {
            'spv' => $user->hasRole(RoleName::Supervisor->value)
                && $this->isActiveDivisionApprover($user, ApproverRole::Supervisor, $divisionId),
            'she' => $user->hasRole(RoleName::She->value),
            'manager' => $user->hasRole(RoleName::Manager->value)
                && $this->isActiveDivisionApprover($user, ApproverRole::Manager, $divisionId),
            'plant_head' => $user->hasRole(RoleName::PlantHead->value)
                && $this->isActiveDivisionApprover($user, ApproverRole::PlantHead, $divisionId),
            default => false,
        };
    }

    private function isActiveWithRole(User $user): bool
    {
        return $user->is_active && $user->role !== null;
    }

    private function isActiveDivisionApprover(User $user, ApproverRole $approverRole, ?int $divisionId): bool
    {
        $query = $user->divisionApprovals()
            ->where('approver_role', $approverRole->value)
            ->where('is_active', true);

        if ($divisionId !== null) {
            $query->where('division_id', $divisionId);
        }

        return $query->exists();
    }
}
