<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add branch_id to tasks
        Schema::table('tasks', function (Blueprint $table) {
            $table->foreignId('branch_id')
                ->nullable()
                ->after('created_by')
                ->constrained('branches')
                ->cascadeOnDelete();
        });

        // Add branch_id to followups
        Schema::table('followups', function (Blueprint $table) {
            $table->foreignId('branch_id')
                ->nullable()
                ->after('lead_id')
                ->constrained('branches')
                ->cascadeOnDelete();
        });

        // Add branch_id to confirmations
        Schema::table('confirmations', function (Blueprint $table) {
            $table->foreignId('branch_id')
                ->nullable()
                ->after('lead_id')
                ->constrained('branches')
                ->cascadeOnDelete();
        });

        // Add branch_id to survey_documents
        Schema::table('survey_documents', function (Blueprint $table) {
            $table->foreignId('branch_id')
                ->nullable()
                ->after('ticket_id')
                ->constrained('branches')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropForeign(['branch_id']);
            $table->dropColumn('branch_id');
        });

        Schema::table('followups', function (Blueprint $table) {
            $table->dropForeign(['branch_id']);
            $table->dropColumn('branch_id');
        });

        Schema::table('confirmations', function (Blueprint $table) {
            $table->dropForeign(['branch_id']);
            $table->dropColumn('branch_id');
        });

        Schema::table('survey_documents', function (Blueprint $table) {
            $table->dropForeign(['branch_id']);
            $table->dropColumn('branch_id');
        });
    }
};
