<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Create ticket_status_logs table.
     * 
     * This table maintains a complete audit trail of all ticket status changes.
     * 
     * Fields:
     * - ticket_id: Reference to the ticket
     * - old_status: Previous status
     * - new_status: New status
     * - remarks: Optional notes about the change
     * - updated_by: User who made the change
     * - created_at: When the change occurred
     * 
     * Every ticket status update must create a log record.
     */
    public function up(): void
    {
        Schema::create('ticket_status_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ticket_id')
                ->constrained('tickets')
                ->cascadeOnDelete();

            $table->enum('old_status', [
                'assigned',
                'in_progress',
                'survey_running',
                'verification',
                'ready_for_closure',
                'completed',
                'cancelled'
            ])->nullable();

            $table->enum('new_status', [
                'assigned',
                'in_progress',
                'survey_running',
                'verification',
                'ready_for_closure',
                'completed',
                'cancelled'
            ]);

            $table->text('remarks')->nullable();

            $table->foreignId('updated_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('created_at')->useCurrent();

            // Indexes for common queries
            $table->index('ticket_id');
            $table->index('updated_by');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket_status_logs');
    }
};
