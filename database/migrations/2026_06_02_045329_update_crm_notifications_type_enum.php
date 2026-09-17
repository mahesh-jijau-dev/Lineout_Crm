<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE crm_notifications MODIFY COLUMN type ENUM('lead_assigned', 'followup_reminder', 'task_assigned', 'ticket_assigned', 'ticket_updated', 'ticket_closed', 'payment_received', 'confirmation_pending', 'target_achieved', 'followup_created', 'followup_today', 'followup_missed', 'followup_rescheduled') DEFAULT 'lead_assigned'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE crm_notifications MODIFY COLUMN type ENUM('lead_assigned', 'followup_reminder', 'task_assigned', 'ticket_assigned', 'ticket_updated', 'ticket_closed', 'payment_received', 'confirmation_pending', 'target_achieved') DEFAULT 'lead_assigned'");
    }
};
