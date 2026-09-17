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
        Schema::create('ticket_closing_forms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ticket_id')->constrained('tickets')->cascadeOnDelete();
            $table->string('client_name');
            $table->date('survey_completion_date');
            $table->text('survey_notes')->nullable();
            $table->text('final_measurement_notes')->nullable();
            $table->string('customer_confirmation');
            $table->text('closing_remarks')->nullable();
            $table->decimal('final_amount', 12, 2);
            $table->timestamp('closed_at');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket_closing_forms');
    }
};
