<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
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
            'task_assigned',
            'ticket_assigned',
            'ticket_updated',
            'ticket_closed',
            'payment_received',
            'confirmation_pending',
            'target_assigned',
            'target_updated',
            'incentive_calculated',
            'expense_created',
            'expense_updated'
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
            'task_assigned',
            'ticket_assigned',
            'ticket_updated',
            'ticket_closed',
            'payment_received',
            'confirmation_pending',
            'expense_created',
            'expense_updated'
        ) DEFAULT 'lead_created'");
    }
};
