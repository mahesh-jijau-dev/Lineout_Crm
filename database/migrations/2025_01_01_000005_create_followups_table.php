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
        Schema::create('followups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->constrained('leads')->cascadeOnDelete();
            $table->dateTime('followup_date');
            $table->time('followup_time')->nullable();
            $table->enum('type', ['call', 'whatsapp', 'meeting', 'site_visit', 'email'])->default('call');
            $table->text('notes')->nullable();
            $table->dateTime('next_followup_date')->nullable();
            $table->enum('status', ['pending', 'completed', 'rescheduled'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('followups');
    }
};
