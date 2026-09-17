<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Lead;

class LeadPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Lead $lead): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }
        if ($user->isBranchAdmin() && $user->branch_id === $lead->branch_id) {
            return true;
        }
        // CRITICAL FIX: Employee can only view assigned leads
        if ($user->isEmployee() && $lead->assigned_employee_id === $user->id) {
            return true;
        }
        return false;
    }

    public function create(User $user): bool
    {
        return $user->isSuperAdmin() || $user->isBranchAdmin();
    }

    public function update(User $user, Lead $lead): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }
        if ($user->isBranchAdmin() && $user->branch_id === $lead->branch_id) {
            return true;
        }
        return false;
    }

    public function delete(User $user, Lead $lead): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }
        if ($user->isBranchAdmin() && $user->branch_id === $lead->branch_id) {
            return true;
        }
        return false;
    }
}
