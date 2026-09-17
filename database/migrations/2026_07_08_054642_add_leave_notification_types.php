<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE crm_notifications MODIFY COLUMN type ENUM(
            'lead_created',
            'lead_updated',
            'lead_deleted',
            'lead_assigned',
            'followup_created',
            'followup_today',
            'followup_reminder',
            'followup_rescheduled',
            'followup_deleted',
            'followup_missed',
            'task_assigned',
            'task_reminder',
            'task_due',
            'ticket_assigned',
            'ticket_updated',
            'ticket_closed',
            'payment_received',
            'confirmation_pending',
            'confirmation',
            'target_assigned',
            'target_updated',
            'target_achieved',
            'incentive_calculated',
            'expense_created',
            'expense_updated',
            'branch_created',
            'branch_admin_created',
            'branch_updated',
            'branch_deleted',
            'employee_created',
            'employee_updated',
            'employee_deleted',
            'invoice_generated',
            'leave_requested',
            'leave_approved',
            'leave_rejected'
        ) DEFAULT 'lead_created'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE crm_notifications MODIFY COLUMN type ENUM(
            'lead_created',
            'lead_updated',
            'lead_deleted',
            'lead_assigned',
            'followup_created',
            'followup_today',
            'followup_reminder',
            'followup_rescheduled',
            'followup_deleted',
            'followup_missed',
            'task_assigned',
            'task_reminder',
            'task_due',
            'ticket_assigned',
            'ticket_updated',
            'ticket_closed',
            'payment_received',
            'confirmation_pending',
            'confirmation',
            'target_assigned',
            'target_updated',
            'target_achieved',
            'incentive_calculated',
            'expense_created',
            'expense_updated',
            'branch_created',
            'branch_admin_created',
            'branch_updated',
            'branch_deleted',
            'employee_created',
            'employee_updated',
            'employee_deleted',
            'invoice_generated'
        ) DEFAULT 'lead_created'");
    }
};
