<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isSuperAdmin() || $user->isBranchAdmin();
    }

    public function view(User $user, User $employee): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }
        if ($user->isBranchAdmin() && $user->branch_id === $employee->branch_id) {
            return true;
        }
        return false;
    }

    public function create(User $user): bool
    {
        return $user->isSuperAdmin() || $user->isBranchAdmin();
    }

    public function update(User $user, User $employee): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }
        if ($user->isBranchAdmin() && $user->branch_id === $employee->branch_id) {
            return true;
        }
        return false;
    }

    public function delete(User $user, User $employee): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }
        if ($user->isBranchAdmin() && $user->branch_id === $employee->branch_id) {
            return true;
        }
        return false;
    }
}
