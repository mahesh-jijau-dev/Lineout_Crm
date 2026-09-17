<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add indexes for better query performance
        Schema::table('tasks', function (Blueprint $table) {
            $table->index(['branch_id', 'created_at']);
            $table->index(['assigned_employee_id', 'status']);
        });

        Schema::table('followups', function (Blueprint $table) {
            $table->index(['branch_id', 'followup_date']);
            $table->index(['lead_id', 'status']);
        });

        Schema::table('confirmations', function (Blueprint $table) {
            $table->index(['branch_id', 'created_at']);
            $table->index(['assigned_employee_id', 'status']);
        });

        Schema::table('survey_documents', function (Blueprint $table) {
            $table->index(['branch_id', 'created_at']);
        });

        Schema::table('leads', function (Blueprint $table) {
            $table->index(['branch_id', 'assigned_employee_id']);
            $table->index(['branch_id', 'status']);
        });

        Schema::table('tickets', function (Blueprint $table) {
            $table->index(['assigned_employee_id', 'status']);
        });

        Schema::table('targets', function (Blueprint $table) {
            $table->index(['employee_id', 'year', 'month']);
        });

        Schema::table('expenses', function (Blueprint $table) {
            $table->index(['employee_id', 'created_at']);
        });
    }

    public function down(): void
    {
        // Drop indexes
    }
};
