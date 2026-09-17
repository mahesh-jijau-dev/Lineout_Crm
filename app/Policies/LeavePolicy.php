<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Leave;

class LeavePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Leave $leave): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }
        if ($user->isBranchAdmin() && $user->branch_id === $leave->branch_id) {
            return true;
        }
        if ($user->isEmployee() && $user->id === $leave->user_id) {
            return true;
        }
        return false;
    }

    public function create(User $user): bool
    {
        return $user->isEmployee()
            || $user->isBranchAdmin()
            || $user->isSuperAdmin();
    }

    public function update(User $user, Leave $leave): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }
        if ($user->isBranchAdmin() && $user->branch_id === $leave->branch_id) {
            return true;
        }
        if ($user->isEmployee() && $user->id === $leave->user_id) {
            return true;
        }
        return false;
    }

    public function delete(User $user, Leave $leave): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }
        if ($user->isBranchAdmin() && $user->branch_id === $leave->branch_id) {
            return true;
        }
        if ($user->isEmployee() && $user->id === $leave->user_id) {
            return true;
        }
        return false;
    }
}
