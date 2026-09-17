<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Task;

class TaskPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Task $task): bool
    {
        // Super Admin sees everything
        if ($user->isSuperAdmin()) {
            return true;
        }

        // Branch Admin sees only tasks in their branch
        if ($user->isBranchAdmin() && $user->branch_id === $task->branch_id) {
            return true;
        }

        // Employee sees only tasks assigned to them
        if ($user->isEmployee() && $task->assigned_employee_id === $user->id) {
            return true;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->isSuperAdmin() || $user->isBranchAdmin();
    }

    public function update(User $user, Task $task): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        if ($user->isBranchAdmin() && $user->branch_id === $task->branch_id) {
            return true;
        }

        // Employee can update only their own assigned tasks
        if ($user->isEmployee() && $task->assigned_employee_id === $user->id) {
            return true;
        }

        return false;
    }

    public function delete(User $user, Task $task): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        if ($user->isBranchAdmin() && $user->branch_id === $task->branch_id) {
            return true;
        }

        return false;
    }

    public function restore(User $user, Task $task): bool
    {
        return $this->delete($user, $task);
    }

    public function forceDelete(User $user, Task $task): bool
    {
        return $this->delete($user, $task);
    }
}
