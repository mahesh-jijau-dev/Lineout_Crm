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
        if (!Schema::hasColumn('survey_documents', 'uploaded_by')) {
            Schema::table('survey_documents', function (Blueprint $table) {
                $table->foreignId('uploaded_by')->nullable()->after('ticket_id')
                    ->constrained('users')->nullOnDelete();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('survey_documents', 'uploaded_by')) {
            Schema::table('survey_documents', function (Blueprint $table) {
                $table->dropForeign(['uploaded_by']);
                $table->dropColumn('uploaded_by');
            });
        }
    }
};
