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
        Schema::table('confirmations', function (Blueprint $table) {
            // Drop existing foreign key
            $table->dropForeign(['assigned_employee_id']);
            
            // Modify the column to reference users table
            $table->foreign('assigned_employee_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('confirmations', function (Blueprint $table) {
            // Drop foreign key to users
            $table->dropForeign(['assigned_employee_id']);
            
            // Restore foreign key to employees (if needed)
            $table->foreign('assigned_employee_id')
                  ->references('id')
                  ->on('employees')
                  ->onDelete('cascade');
        });
    }
};
