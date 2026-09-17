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
        // Helper function for safe foreign key dropping across environments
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

        // Old employees key check & cleanup if mapped previously
        $dropForeignIfExists('expenses', 'expenses_employee_id_foreign');

        Schema::table('expenses', function (Blueprint $table) {
            // 1. Employee reference mapping strict validation with users table
            $table->foreign('employee_id')
                ->references('id')
                ->on('users')
                ->nullOnDelete()
                ->change();

            // 2. Introducing 'water' type configuration in enum category mapping
            $table->enum('type', ['travel', 'fuel', 'food', 'water', 'equipment', 'office', 'miscellaneous'])
                ->default('miscellaneous')
                ->change();

            // 3. Dynamic Injection of optional ticket_id field matrix 
            if (!Schema::hasColumn('expenses', 'ticket_id')) {
                $table->foreignId('ticket_id')
                    ->nullable()
                    ->after('employee_id')
                    ->constrained('tickets')
                    ->nullOnDelete();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('expenses', function (Blueprint $table) {
            if (Schema::hasColumn('expenses', 'ticket_id')) {
                $table->dropForeign(['ticket_id']);
                $table->dropColumn('ticket_id');
            }

            $table->enum('type', ['travel', 'fuel', 'food', 'equipment', 'office', 'miscellaneous'])
                ->default('miscellaneous')
                ->change();
        });
    }
};