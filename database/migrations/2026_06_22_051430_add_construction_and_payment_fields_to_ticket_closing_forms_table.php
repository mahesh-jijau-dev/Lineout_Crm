<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('ticket_closing_forms', function (Blueprint $table) {
            // Personnel fields
            $table->foreignId('supervisor_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('assistant_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('vehicle_name')->nullable();

            // Structural points columns & notes
            $table->string('excavation_columns')->nullable();
            $table->text('excavation_notes')->nullable();

            $table->string('pcc_columns')->nullable();
            $table->text('pcc_notes')->nullable();

            $table->string('footing_columns')->nullable();
            $table->text('footing_notes')->nullable();

            $table->string('plinth_columns')->nullable();
            $table->text('plinth_notes')->nullable();

            $table->string('floors_columns')->nullable();
            $table->text('floors_notes')->nullable();

            // Split Payments Structure
            $table->string('payment_mode')->default('cash'); // cash, online, split
            $table->decimal('cash_amount', 10, 2)->default(0.00);
            $table->decimal('online_amount', 10, 2)->default(0.00);

            // Layout field
            $table->string('architect_design_path')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ticket_closing_forms', function (Blueprint $table) {
            $table->dropForeign(['supervisor_id']);
            $table->dropForeign(['assistant_id']);

            $table->dropColumn([
                'supervisor_id',
                'assistant_id',
                'vehicle_name',
                'excavation_columns',
                'excavation_notes',
                'pcc_columns',
                'pcc_notes',
                'footing_columns',
                'footing_notes',
                'plinth_columns',
                'plinth_notes',
                'floors_columns',
                'floors_notes',
                'payment_mode',
                'cash_amount',
                'online_amount',
                'architect_design_path'
            ]);
        });
    }
};
