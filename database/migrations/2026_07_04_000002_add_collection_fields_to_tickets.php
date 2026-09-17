<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            if (!Schema::hasColumn('tickets', 'collection_amount')) {
                $table->decimal('collection_amount', 12, 2)->nullable()->after('remarks');
            }
            if (!Schema::hasColumn('tickets', 'collection_amount_paid')) {
                $table->decimal('collection_amount_paid', 12, 2)->default(0)->after('collection_amount');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            if (Schema::hasColumn('tickets', 'collection_amount_paid')) {
                $table->dropColumn('collection_amount_paid');
            }
            if (Schema::hasColumn('tickets', 'collection_amount')) {
                $table->dropColumn('collection_amount');
            }
        });
    }
};
