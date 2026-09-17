<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Ticket;

class TicketPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Ticket $ticket): bool
    {
        // Super Admin sees everything
        if ($user->isSuperAdmin()) {
            return true;
        }

        // Branch Admin sees only tickets in their branch
        if ($user->isBranchAdmin() && $user->branch_id === $ticket->lead->branch_id) {
            return true;
        }

        // Employee sees only tickets assigned to them
        if ($user->isEmployee() && $ticket->assigned_employee_id === $user->id) {
            return true;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->isSuperAdmin() || $user->isBranchAdmin();
    }

    public function update(User $user, Ticket $ticket): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        if ($user->isBranchAdmin() && $user->branch_id === $ticket->lead->branch_id) {
            return true;
        }

        if ($user->isEmployee() && $ticket->assigned_employee_id === $user->id) {
            return true;
        }

        return false;
    }

    public function delete(User $user, Ticket $ticket): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        if ($user->isBranchAdmin() && $user->branch_id === $ticket->lead->branch_id) {
            return true;
        }

        return false;
    }
}
