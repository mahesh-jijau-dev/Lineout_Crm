<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Account;

class AccountPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Account $account): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }
        if ($user->isBranchAdmin() && $user->branch_id === $account->lead->branch_id) {
            return true;
        }
        if ($user->isEmployee() && $user->branch_id === $account->lead->branch_id) {
            return true;
        }
        return false;
    }

    public function create(User $user): bool
    {
        return $user->isSuperAdmin() || $user->isBranchAdmin();
    }

    public function update(User $user, Account $account): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }
        if ($user->isBranchAdmin() && $user->branch_id === $account->lead->branch_id) {
            return true;
        }
        return false;
    }

    public function delete(User $user, Account $account): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }
        if ($user->isBranchAdmin() && $user->branch_id === $account->lead->branch_id) {
            return true;
        }
        return false;
    }
}
