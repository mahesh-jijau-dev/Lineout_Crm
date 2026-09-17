<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Attendance;

class AttendancePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Attendance $attendance): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }
        if ($user->isBranchAdmin() && $user->branch_id === $attendance->branch_id) {
            return true;
        }
        if ($user->isEmployee() && $user->id === $attendance->user_id) {
            return true;
        }
        return false;
    }

    public function create(User $user): bool
    {
        return $user->isSuperAdmin()
            || $user->isBranchAdmin()
            || $user->isEmployee();
    }

    public function update(User $user, Attendance $attendance): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }
        if ($user->isBranchAdmin() && $user->branch_id === $attendance->branch_id) {
            return true;
        }
        return false;
    }

    public function delete(User $user, Attendance $attendance): bool
    {
        return $user->isSuperAdmin()
            || ($user->isBranchAdmin() && $user->branch_id === $attendance->branch_id);
    }
}
