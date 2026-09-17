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
        Schema::create('confirmations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->constrained('leads')->cascadeOnDelete();
            $table->foreignId('assigned_employee_id')->constrained('employees')->cascadeOnDelete();
            $table->dateTime('reminder_date');
            $table->enum('reminder_type', ['call', 'whatsapp', 'message'])->default('call');
            $table->text('notes')->nullable();
            $table->enum('action', ['call', 'whatsapp', 'confirmed', 'postponed', 'cancelled'])->nullable();
            $table->dateTime('postponed_date')->nullable();
            $table->enum('status', ['pending', 'completed', 'postponed', 'cancelled'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('confirmations');
    }
};
