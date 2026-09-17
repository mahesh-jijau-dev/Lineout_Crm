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
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_number')->unique();
            $table->foreignId('lead_id')->constrained('leads')->cascadeOnDelete();
            $table->foreignId('assigned_employee_id')->constrained('employees')->cascadeOnDelete();
            $table->text('survey_location');
            $table->date('survey_date');
            $table->text('remarks')->nullable();
            $table->integer('progress_percentage')->default(0);
            $table->enum('status', ['assigned', 'in_progress', 'survey_running', 'verification', 'ready_for_closure', 'completed', 'cancelled'])->default('assigned');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
