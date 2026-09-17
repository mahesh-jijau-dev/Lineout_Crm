<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ticket_closing_forms', function (Blueprint $table) {
            if (! Schema::hasColumn('ticket_closing_forms', 'collected_amount')) {
                $table->decimal('collected_amount', 12, 2)->default(0)->after('final_amount');
            }
        });
    }

    public function down(): void
    {
        Schema::table('ticket_closing_forms', function (Blueprint $table) {
            if (Schema::hasColumn('ticket_closing_forms', 'collected_amount')) {
                $table->dropColumn('collected_amount');
            }
        });
    }
};
