<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            if (!Schema::hasColumn('tickets', 'survey_amount')) {
                $table->decimal('survey_amount', 12, 2)->nullable()->after('collection_amount');
            }
            if (!Schema::hasColumn('tickets', 'paid_amount')) {
                $table->decimal('paid_amount', 12, 2)->default(0)->after('survey_amount');
            }
            if (!Schema::hasColumn('tickets', 'remaining_amount')) {
                $table->decimal('remaining_amount', 12, 2)->default(0)->after('paid_amount');
            }
            if (!Schema::hasColumn('tickets', 'payment_status')) {
                $table->string('payment_status')->default('pending')->after('remaining_amount');
            }
        });

        Schema::table('collections', function (Blueprint $table) {
            if (!Schema::hasColumn('collections', 'ticket_id')) {
                $table->foreignId('ticket_id')->nullable()->after('account_id')->constrained('tickets')->nullOnDelete();
            }
            if (!Schema::hasColumn('collections', 'lead_id')) {
                $table->foreignId('lead_id')->nullable()->after('ticket_id')->constrained('leads')->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('collections', function (Blueprint $table) {
            if (Schema::hasColumn('collections', 'lead_id')) {
                $table->dropConstrainedForeignId('lead_id');
            }
            if (Schema::hasColumn('collections', 'ticket_id')) {
                $table->dropConstrainedForeignId('ticket_id');
            }
        });

        Schema::table('tickets', function (Blueprint $table) {
            if (Schema::hasColumn('tickets', 'payment_status')) {
                $table->dropColumn('payment_status');
            }
            if (Schema::hasColumn('tickets', 'remaining_amount')) {
                $table->dropColumn('remaining_amount');
            }
            if (Schema::hasColumn('tickets', 'paid_amount')) {
                $table->dropColumn('paid_amount');
            }
            if (Schema::hasColumn('tickets', 'survey_amount')) {
                $table->dropColumn('survey_amount');
            }
        });
    }
};
