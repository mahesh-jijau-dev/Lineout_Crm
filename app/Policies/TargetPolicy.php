<?php

namespace App\Policies;

use App\Models\Target;
use App\Models\User;

class TargetPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Target $target): bool
    {
        // Super Admin sees everything
        if ($user->isSuperAdmin()) {
            return true;
        }

        // Branch Admin sees only targets for employees in their branch
        if ($user->isBranchAdmin()) {
            $employee = User::find($target->employee_id);
            return $employee && $employee->branch_id === $user->branch_id;
        }

        // Employee sees only their own targets
        if ($user->isEmployee()) {
            return $target->employee_id === $user->id;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->isSuperAdmin() || $user->isBranchAdmin();
    }

    public function update(User $user, Target $target): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        if ($user->isBranchAdmin()) {
            $employee = User::find($target->employee_id);
            return $employee && $employee->branch_id === $user->branch_id;
        }

        return false;
    }

    public function delete(User $user, Target $target): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        if ($user->isBranchAdmin()) {
            $employee = User::find($target->employee_id);
            return $employee && $employee->branch_id === $user->branch_id;
        }

        return false;
    }

    public function restore(User $user, Target $target): bool
    {
        return false;
    }

    public function forceDelete(User $user, Target $target): bool
    {
        return false;
    }
}
