<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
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

        // Fix expenses table: migrate from employees to users
        $dropForeignIfExists('expenses', 'expenses_employee_id_foreign');
        Schema::table('expenses', function (Blueprint $table) {
            $table->foreign('employee_id')
                ->references('id')
                ->on('users')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        // Rollback
    }
};
