<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Improve accounts table by making calculated fields nullable.
     * 
     * paid_amount and remaining_amount should be calculated dynamically from collections.
     * However, for backward compatibility and gradual migration, we mark them as nullable
     * and let the application logic calculate them from collections.
     * 
     * Calculated values:
     * - paid_amount = SUM(collections.amount WHERE account_id = accounts.id)
     * - remaining_amount = survey_amount - paid_amount
     * 
     * This prevents data duplication and synchronization issues.
     */
    public function up(): void
    {
        Schema::table('accounts', function (Blueprint $table) {
            // Make paid_amount nullable to support calculated values
            $table->decimal('paid_amount', 12, 2)->nullable()->change();

            // Make remaining_amount nullable to support calculated values
            $table->decimal('remaining_amount', 12, 2)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('accounts', function (Blueprint $table) {
            $table->decimal('paid_amount', 12, 2)->default(0)->change();
            $table->decimal('remaining_amount', 12, 2)->default(0)->change();
        });
    }
};
