<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // First, make columns nullable if they aren't already
        Schema::table('confirmations', function (Blueprint $table) {
            $table->foreignId('assigned_employee_id')->nullable()->change();
        });

        Schema::table('expenses', function (Blueprint $table) {
            $table->foreignId('employee_id')->nullable()->change();
        });

        Schema::table('tickets', function (Blueprint $table) {
            $table->foreignId('assigned_employee_id')->nullable()->change();
        });

        Schema::table('tasks', function (Blueprint $table) {
            $table->foreignId('assigned_employee_id')->nullable()->change();
        });

        Schema::table('targets', function (Blueprint $table) {
            $table->foreignId('employee_id')->nullable()->change();
        });

        Schema::table('incentives', function (Blueprint $table) {
            $table->foreignId('employee_id')->nullable()->change();
        });

        // Now set all to null
        DB::statement('UPDATE `leads` SET `assigned_employee_id` = NULL');
        DB::statement('UPDATE `confirmations` SET `assigned_employee_id` = NULL');
        DB::statement('UPDATE `tickets` SET `assigned_employee_id` = NULL');
        DB::statement('UPDATE `tasks` SET `assigned_employee_id` = NULL');
        DB::statement('UPDATE `expenses` SET `employee_id` = NULL');
        DB::statement('UPDATE `targets` SET `employee_id` = NULL');
        DB::statement('UPDATE `incentives` SET `employee_id` = NULL');

        // Helper to drop foreign key if exists
        $dropForeignIfExists = function ($table, $foreignKeyName) {
            $conn = Schema::getConnection();
            $dbName = $conn->getDatabaseName();
            $exists = DB::select("
                SELECT CONSTRAINT_NAME 
                FROM information_schema.TABLE_CONSTRAINTS 
                WHERE TABLE_SCHEMA = ? 
                AND TABLE_NAME = ? 
                AND CONSTRAINT_NAME = ?
            ", [$dbName, $table, $foreignKeyName]);

            if (count($exists) > 0) {
                Schema::table($table, function (Blueprint $t) use ($foreignKeyName) {
                    $t->dropForeign($foreignKeyName);
                });
            }
        };

        // Leads table
        $dropForeignIfExists('leads', 'leads_assigned_employee_id_foreign');
        Schema::table('leads', function (Blueprint $table) {
            $table->foreign('assigned_employee_id')->references('id')->on('users')->nullOnDelete();
        });

        // Confirmations table
        $dropForeignIfExists('confirmations', 'confirmations_assigned_employee_id_foreign');
        Schema::table('confirmations', function (Blueprint $table) {
            $table->foreign('assigned_employee_id')->references('id')->on('users')->nullOnDelete();
        });

        // Tickets table
        $dropForeignIfExists('tickets', 'tickets_assigned_employee_id_foreign');
        Schema::table('tickets', function (Blueprint $table) {
            $table->foreign('assigned_employee_id')->references('id')->on('users')->nullOnDelete();
        });

        // Tasks table
        $dropForeignIfExists('tasks', 'tasks_assigned_employee_id_foreign');
        Schema::table('tasks', function (Blueprint $table) {
            $table->foreign('assigned_employee_id')->references('id')->on('users')->nullOnDelete();
        });

        // Expenses table
        $dropForeignIfExists('expenses', 'expenses_employee_id_foreign');
        Schema::table('expenses', function (Blueprint $table) {
            $table->foreign('employee_id')->references('id')->on('users')->nullOnDelete();
        });

        // Targets table
        $dropForeignIfExists('targets', 'targets_employee_id_foreign');
        Schema::table('targets', function (Blueprint $table) {
            $table->foreign('employee_id')->references('id')->on('users')->nullOnDelete();
        });

        // Incentives table
        $dropForeignIfExists('incentives', 'incentives_employee_id_foreign');
        Schema::table('incentives', function (Blueprint $table) {
            $table->foreign('employee_id')->references('id')->on('users')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Helper to drop foreign key if exists
        $dropForeignIfExists = function ($table, $foreignKeyName) {
            $conn = Schema::getConnection();
            $dbName = $conn->getDatabaseName();
            $exists = DB::select("
                SELECT CONSTRAINT_NAME 
                FROM information_schema.TABLE_CONSTRAINTS 
                WHERE TABLE_SCHEMA = ? 
                AND TABLE_NAME = ? 
                AND CONSTRAINT_NAME = ?
            ", [$dbName, $table, $foreignKeyName]);

            if (count($exists) > 0) {
                Schema::table($table, function (Blueprint $t) use ($foreignKeyName) {
                    $t->dropForeign($foreignKeyName);
                });
            }
        };

        // First, set all to null
        DB::statement('UPDATE `leads` SET `assigned_employee_id` = NULL');
        DB::statement('UPDATE `confirmations` SET `assigned_employee_id` = NULL');
        DB::statement('UPDATE `tickets` SET `assigned_employee_id` = NULL');
        DB::statement('UPDATE `tasks` SET `assigned_employee_id` = NULL');
        DB::statement('UPDATE `expenses` SET `employee_id` = NULL');
        DB::statement('UPDATE `targets` SET `employee_id` = NULL');
        DB::statement('UPDATE `incentives` SET `employee_id` = NULL');

        // Leads table
        $dropForeignIfExists('leads', 'leads_assigned_employee_id_foreign');
        Schema::table('leads', function (Blueprint $table) {
            $table->foreign('assigned_employee_id')->references('id')->on('employees')->nullOnDelete();
        });

        // Confirmations table
        $dropForeignIfExists('confirmations', 'confirmations_assigned_employee_id_foreign');
        Schema::table('confirmations', function (Blueprint $table) {
            $table->foreign('assigned_employee_id')->references('id')->on('employees')->cascadeOnDelete();
        });

        // Tickets table
        $dropForeignIfExists('tickets', 'tickets_assigned_employee_id_foreign');
        Schema::table('tickets', function (Blueprint $table) {
            $table->foreign('assigned_employee_id')->references('id')->on('employees')->nullOnDelete();
        });

        // Tasks table
        $dropForeignIfExists('tasks', 'tasks_assigned_employee_id_foreign');
        Schema::table('tasks', function (Blueprint $table) {
            $table->foreign('assigned_employee_id')->references('id')->on('employees')->nullOnDelete();
        });

        // Expenses table
        $dropForeignIfExists('expenses', 'expenses_employee_id_foreign');
        Schema::table('expenses', function (Blueprint $table) {
            $table->foreign('employee_id')->references('id')->on('employees')->cascadeOnDelete();
        });

        // Targets table
        $dropForeignIfExists('targets', 'targets_employee_id_foreign');
        Schema::table('targets', function (Blueprint $table) {
            $table->foreign('employee_id')->references('id')->on('employees')->cascadeOnDelete();
        });

        // Incentives table
        $dropForeignIfExists('incentives', 'incentives_employee_id_foreign');
        Schema::table('incentives', function (Blueprint $table) {
            $table->foreign('employee_id')->references('id')->on('employees')->cascadeOnDelete();
        });
    }
};
