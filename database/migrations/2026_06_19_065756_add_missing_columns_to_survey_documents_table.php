<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('survey_documents', 'type')) {
            Schema::table('survey_documents', function (Blueprint $table) {
                $table->enum('type', [
                    'photo',
                    'land_document',
                    'measurement_file',
                    'report_pdf',
                    'client_document',
                    'cad_drawing'
                ])->default('photo')->after('file_type');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('survey_documents', 'type')) {
            Schema::table('survey_documents', function (Blueprint $table) {
                $table->dropColumn('type');
            });
        }
    }
};
