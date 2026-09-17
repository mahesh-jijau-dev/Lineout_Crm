<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Expense;

class ExpensePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Expense $expense): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }
        if ($user->isBranchAdmin() && $user->branch_id === $expense->branch_id) {
            return true;
        }
        if ($user->isEmployee() && ($user->id === $expense->created_by || $user->id === $expense->employee_id)) {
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

    public function update(User $user, Expense $expense): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }
        if ($user->isBranchAdmin() && $user->branch_id === $expense->branch_id) {
            return true;
        }
        if ($user->isEmployee() && $user->id === $expense->created_by) {
            return true;
        }
        return false;
    }

    public function delete(User $user, Expense $expense): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }
        if ($user->isBranchAdmin() && $user->branch_id === $expense->branch_id) {
            return true;
        }
        if ($user->isEmployee() && $user->id === $expense->created_by) {
            return true;
        }
        return false;
    }
}
