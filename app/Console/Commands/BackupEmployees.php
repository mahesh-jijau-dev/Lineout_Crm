<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class BackupEmployees extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'employees:backup';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Backup employees table to SQL file in storage/backups';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('Backing up employees table...');

        if (!DB::getSchemaBuilder()->hasTable('employees')) {
            $this->info('No employees table found, nothing to backup.');
            return 0;
        }

        $backupDir = storage_path('backups');
        if (!File::exists($backupDir)) {
            File::makeDirectory($backupDir, 0755, true);
        }

        $timestamp = date('Ymd_His');
        $filePath = $backupDir . DIRECTORY_SEPARATOR . "employees_backup_{$timestamp}.sql";

        // Get create table DDL
        $create = DB::select("SHOW CREATE TABLE `employees`");
        $ddl = $create[0]->{'Create Table'} ?? null;

        $content = "-- employees backup generated at {$timestamp}\n\n";
        if ($ddl) {
            $content .= $ddl . ";\n\n";
        }

        $rows = DB::table('employees')->get();
        foreach ($rows as $row) {
            $cols = array_keys((array)$row);
            $values = array_map(function ($v) {
                if (is_null($v)) return 'NULL';
                return DB::getPdo()->quote((string)$v);
            }, array_values((array)$row));

            $content .= 'INSERT INTO `employees` (`' . implode('`,`', $cols) . '`) VALUES (' . implode(',', $values) . ');\n';
        }

        File::put($filePath, $content);

        $this->info("Backup written to: {$filePath}");
        return 0;
    }
}
