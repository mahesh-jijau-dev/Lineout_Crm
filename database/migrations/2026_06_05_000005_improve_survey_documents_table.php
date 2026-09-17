<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Fixes survey_documents so it matches what the application actually writes:
     *
     * 1. The previous migration renamed the original 'type' (category) column to
     *    'file_type' "for clarity". But the app needs TWO separate columns:
     *      - type:      category  (photo / land_document / ... / cad_drawing)
     *      - file_type: raw extension (pdf / jpg / dwg / dxf / ...)
     *    The data currently sitting in 'file_type' is category data, so we rename
     *    it back to 'type', then add a fresh 'file_type' column for the extension.
     * 2. 'type' becomes a plain string instead of a fixed enum, so new categories
     *    (like 'cad_drawing') don't need a schema change every time.
     * 3. 'branch_id' never existed on this table even though the app sets it on
     *    every insert - added here and backfilled from ticket -> lead -> branch.
     * 4. 'file_size' was a string ("2.45 MB"); the app now stores raw bytes.
     *    Converted in place so old rows aren't left in a different format than new ones.
     *
     * Requires doctrine/dbal (`composer require doctrine/dbal`) for column ->change().
     */
    public function up(): void
    {
        // Step 1: rename the existing 'file_type' (really category data) back to 'type'
        if (Schema::hasColumn('survey_documents', 'file_type') && !Schema::hasColumn('survey_documents', 'type')) {
            Schema::table('survey_documents', function (Blueprint $table) {
                $table->renameColumn('file_type', 'type');
            });
        }

        // Step 2: widen 'type' to a plain string (was a fixed enum, no room for 'cad_drawing')
        Schema::table('survey_documents', function (Blueprint $table) {
            $table->string('type', 50)->default('client_document')->change();
        });

        // Step 3: add a fresh 'file_type' column for the raw file extension
        if (!Schema::hasColumn('survey_documents', 'file_type')) {
            Schema::table('survey_documents', function (Blueprint $table) {
                $table->string('file_type', 20)->nullable()->after('type');
            });

            // Backfill from file_name extension for rows created before this column existed
            DB::table('survey_documents')->orderBy('id')->chunkById(200, function ($rows) {
                foreach ($rows as $row) {
                    $ext = pathinfo($row->file_name, PATHINFO_EXTENSION);
                    DB::table('survey_documents')->where('id', $row->id)
                        ->update(['file_type' => $ext ? strtolower($ext) : null]);
                }
            });
        }

        // Step 4: add branch_id (used by SurveyDocumentController / TicketController
        // for branch-scoped authorization, but never existed on this table)
        if (!Schema::hasColumn('survey_documents', 'branch_id')) {
            Schema::table('survey_documents', function (Blueprint $table) {
                $table->foreignId('branch_id')->nullable()->after('uploaded_by')
                    ->constrained('branches')->nullOnDelete();
            });

            // Backfill branch_id via ticket -> lead -> branch
            DB::statement('
                UPDATE survey_documents sd
                JOIN tickets t ON t.id = sd.ticket_id
                JOIN leads l ON l.id = t.lead_id
                SET sd.branch_id = l.branch_id
                WHERE sd.branch_id IS NULL
            ');
        }

        // Step 5: convert file_size from "x.xx MB" strings to raw byte integers
        DB::table('survey_documents')->select('id', 'file_size')->orderBy('id')
            ->chunkById(200, function ($rows) {
                foreach ($rows as $row) {
                    if (is_numeric($row->file_size)) {
                        continue; // already a byte count
                    }
                    if (preg_match('/([\d.]+)\s*MB/i', (string) $row->file_size, $m)) {
                        $bytes = (int) round(((float) $m[1]) * 1024 * 1024);
                        DB::table('survey_documents')->where('id', $row->id)->update(['file_size' => $bytes]);
                    } else {
                        DB::table('survey_documents')->where('id', $row->id)->update(['file_size' => 0]);
                    }
                }
            });

        Schema::table('survey_documents', function (Blueprint $table) {
            $table->unsignedBigInteger('file_size')->default(0)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('survey_documents', function (Blueprint $table) {
            if (Schema::hasColumn('survey_documents', 'branch_id')) {
                $table->dropForeign(['branch_id']);
                $table->dropColumn('branch_id');
            }
        });

        Schema::table('survey_documents', function (Blueprint $table) {
            if (Schema::hasColumn('survey_documents', 'file_type')) {
                $table->dropColumn('file_type');
            }
        });

        Schema::table('survey_documents', function (Blueprint $table) {
            $table->enum('type', ['photo', 'land_document', 'measurement_file', 'report_pdf', 'client_document'])
                ->default('photo')->change();
        });

        Schema::table('survey_documents', function (Blueprint $table) {
            $table->string('file_size')->change();
        });
    }
};
