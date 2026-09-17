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
        Schema::table('crm_notifications', function (Blueprint $table) {
            $table->string('action_url')->nullable()->after('related_id');
        });

        DB::statement("ALTER TABLE crm_notifications MODIFY COLUMN type ENUM(
            'lead_assigned', 
            'lead_created', 
            'lead_updated',
            'followup_reminder', 
            'followup_created',
            'followup_today', 
            'followup_missed', 
            'followup_rescheduled',
            'task_assigned', 
            'task_reminder',
            'task_due',
            'ticket_assigned', 
            'ticket_updated', 
            'ticket_closed', 
            'payment_received', 
            'invoice_generated',
            'confirmation_pending',
            'confirmation',
            'target_achieved'
        ) DEFAULT 'lead_assigned'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('crm_notifications', function (Blueprint $table) {
            $table->dropColumn('action_url');
        });

        DB::statement("ALTER TABLE crm_notifications MODIFY COLUMN type ENUM(
            'lead_assigned', 
            'followup_reminder', 
            'task_assigned', 
            'ticket_assigned', 
            'ticket_updated', 
            'ticket_closed', 
            'payment_received', 
            'confirmation_pending', 
            'target_achieved'
        ) DEFAULT 'lead_assigned'");
    }
};
