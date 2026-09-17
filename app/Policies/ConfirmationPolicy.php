<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Confirmation;

class ConfirmationPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Confirmation $confirmation): bool
    {
        // Super Admin sees everything
        if ($user->isSuperAdmin()) {
            return true;
        }

        // Branch Admin sees only confirmations in their branch
        if ($user->isBranchAdmin() && $user->branch_id === $confirmation->branch_id) {
            return true;
        }

        // Employee sees only confirmations for leads assigned to them
        if ($user->isEmployee() && $confirmation->lead->assigned_employee_id === $user->id) {
            return true;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->isSuperAdmin() || $user->isBranchAdmin();
    }

    public function update(User $user, Confirmation $confirmation): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        if ($user->isBranchAdmin() && $user->branch_id === $confirmation->branch_id) {
            return true;
        }

        if ($user->isEmployee() && $confirmation->lead->assigned_employee_id === $user->id) {
            return true;
        }

        return false;
    }

    public function delete(User $user, Confirmation $confirmation): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        if ($user->isBranchAdmin() && $user->branch_id === $confirmation->branch_id) {
            return true;
        }

        return false;
    }
}
