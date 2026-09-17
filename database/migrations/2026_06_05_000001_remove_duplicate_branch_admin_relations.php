<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Remove duplicate branch admin and manager_id relationships.
     * 
     * The users table already contains:
     * - role ENUM('super_admin', 'branch_admin', 'employee')
     * - branch_id
     * 
     * This is sufficient to identify branch administrators.
     * No need for redundant branch_admin_id or manager_id in branches table.
     */
    public function up(): void
    {
        Schema::table('branches', function (Blueprint $table) {
            // Remove duplicate branch_admin_id
            if (Schema::hasColumn('branches', 'branch_admin_id')) {
                $table->dropForeign(['branch_admin_id']);
                $table->dropColumn('branch_admin_id');
            }

            // Remove manager_id as it's not currently used
            if (Schema::hasColumn('branches', 'manager_id')) {
                $table->dropForeign(['manager_id']);
                $table->dropColumn('manager_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('branches', function (Blueprint $table) {
            // Restore manager_id
            $table->foreignId('manager_id')->nullable()->constrained('users')->cascadeOnDelete();

            // Restore branch_admin_id
            $table->foreignId('branch_admin_id')
                ->nullable()
                ->after('manager_id')
                ->constrained('users')
                ->cascadeOnDelete();
        });
    }
};
