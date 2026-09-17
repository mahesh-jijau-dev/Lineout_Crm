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
        Schema::table('survey_documents', function (Blueprint $table) {
            $table->boolean('is_finalized')->default(false)->after('description');
            $table->foreignId('finalized_by')->nullable()->constrained('users')->nullOnDelete()->after('is_finalized');
            $table->timestamp('finalized_at')->nullable()->after('finalized_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('survey_documents', function (Blueprint $table) {
            $table->dropColumn(['is_finalized', 'finalized_by', 'finalized_at']);
        });
    }
};
