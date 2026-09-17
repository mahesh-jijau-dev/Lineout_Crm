<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add branch_admin_id to branches table
        Schema::table('branches', function (Blueprint $table) {
            $table->foreignId('branch_admin_id')
                ->nullable()
                ->after('manager_id')
                ->constrained('users')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('branches', function (Blueprint $table) {
            $table->dropForeign(['branch_admin_id']);
            $table->dropColumn('branch_admin_id');
        });
    }
};
