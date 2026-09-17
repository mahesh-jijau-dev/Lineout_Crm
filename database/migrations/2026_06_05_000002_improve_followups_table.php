<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add tracking fields to followups table.
     * 
     * Adds:
     * - created_by: Who created/recorded the followup
     * - assigned_employee_id: Which employee performed the followup
     * 
     * This enables proper followup tracking and accountability.
     */
    public function up(): void
    {
        Schema::table('followups', function (Blueprint $table) {
            $table->foreignId('created_by')
                ->nullable()
                ->after('status')
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('assigned_employee_id')
                ->nullable()
                ->after('created_by')
                ->constrained('users')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('followups', function (Blueprint $table) {
            $table->dropForeign(['assigned_employee_id']);
            $table->dropColumn('assigned_employee_id');

            $table->dropForeign(['created_by']);
            $table->dropColumn('created_by');
        });
    }
};
