<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE survey_documents MODIFY COLUMN file_type VARCHAR(10) NULL");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE survey_documents MODIFY COLUMN file_type ENUM('photo','land_document','measurement_file','report_pdf','client_document') DEFAULT 'photo'");
    }
};
