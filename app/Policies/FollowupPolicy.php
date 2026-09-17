<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Followup;

class FollowupPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Followup $followup): bool
    {
        // Super Admin sees everything
        if ($user->isSuperAdmin()) {
            return true;
        }

        // Branch Admin sees only followups in their branch
        if ($user->isBranchAdmin() && $user->branch_id === $followup->branch_id) {
            return true;
        }

        // Employee sees only followups for leads assigned to them
        if ($user->isEmployee() && $followup->lead->assigned_employee_id === $user->id) {
            return true;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->isSuperAdmin() || $user->isBranchAdmin();
    }

    public function update(User $user, Followup $followup): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        if ($user->isBranchAdmin() && $user->branch_id === $followup->branch_id) {
            return true;
        }

        // Employee can update followups for their assigned leads
        if ($user->isEmployee() && $followup->lead->assigned_employee_id === $user->id) {
            return true;
        }

        return false;
    }

    public function delete(User $user, Followup $followup): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        if ($user->isBranchAdmin() && $user->branch_id === $followup->branch_id) {
            return true;
        }

        return false;
    }
}
