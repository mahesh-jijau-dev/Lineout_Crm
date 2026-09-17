<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Create lead_timelines table.
     * 
     * This table maintains a complete timeline of all lead-related activities.
     * 
     * Fields:
     * - lead_id: Reference to the lead
     * - action: Type of action (created, updated, finalized, etc.)
     * - description: Detailed description of what happened
     * - user_id: User who performed the action
     * - created_at: When the action occurred
     * 
     * Actions include:
     * - Lead Created
     * - Lead Updated
     * - Followup Added
     * - Followup Completed
     * - Lead Finalized
     * - Confirmation Added
     * - Ticket Created
     * - Ticket Updated
     * - Status Changed
     * 
     * Powers the CRM timeline feature in lead detail view.
     */
    public function up(): void
    {
        Schema::create('lead_timelines', function (Blueprint $table) {
            $table->id();

            $table->foreignId('lead_id')
                ->constrained('leads')
                ->cascadeOnDelete();

            $table->string('action');
            // Actions: 'created', 'updated', 'finalized', 'followup_added', 'followup_completed',
            // 'confirmation_added', 'ticket_created', 'ticket_updated', 'status_changed'

            $table->text('description')->nullable();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('created_at')->useCurrent();

            // Indexes for common queries
            $table->index('lead_id');
            $table->index('user_id');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lead_timelines');
    }
};
