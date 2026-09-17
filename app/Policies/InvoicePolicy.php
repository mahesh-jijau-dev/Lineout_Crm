<?php

namespace App\Policies;

use App\Models\Invoice;
use App\Models\User;

class InvoicePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Invoice $invoice): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        if ($user->isBranchAdmin() && $user->branch_id === $invoice->lead->branch_id) {
            return true;
        }

        if ($user->isEmployee() && $invoice->ticket->assigned_employee_id === $user->id) {
            return true;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->isSuperAdmin() || $user->isBranchAdmin() || $user->isEmployee();
    }

    public function delete(User $user, Invoice $invoice): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        if ($user->isBranchAdmin() && $user->branch_id === $invoice->lead->branch_id) {
            return true;
        }

        return false;
    }
}
