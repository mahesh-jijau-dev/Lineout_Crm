<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Non-destructive migration: copy employees -> users and remap FK ids
        DB::beginTransaction();

        $mapping = [];

        $employees = DB::table('employees')->get();

        foreach ($employees as $emp) {
            // Try to find existing user by email
            $existing = DB::table('users')->where('email', $emp->email)->first();

            if ($existing) {
                $userId = $existing->id;
                // Update fields if missing
                $update = [];
                if (empty($existing->employee_code) && !empty($emp->employee_code)) {
                    $update['employee_code'] = $emp->employee_code;
                }
                if (empty($existing->mobile) && !empty($emp->mobile)) {
                    $update['mobile'] = $emp->mobile;
                }
                if (empty($existing->designation) && !empty($emp->designation)) {
                    $update['designation'] = $emp->designation;
                }
                if (empty($existing->joining_date) && !empty($emp->joining_date)) {
                    $update['joining_date'] = $emp->joining_date;
                }
                if (empty($existing->branch_id) && !empty($emp->branch_id)) {
                    $update['branch_id'] = $emp->branch_id;
                }
                if (!empty($update)) {
                    DB::table('users')->where('id', $userId)->update($update + ['updated_at' => now()]);
                }
            } else {
                // Create a new user row for the employee
                $password = Str::random(24);
                $userId = DB::table('users')->insertGetId([
                    'name' => $emp->name,
                    'email' => $emp->email,
                    'password' => bcrypt($password),
                    'role' => 'employee',
                    'branch_id' => $emp->branch_id,
                    'status' => $emp->status ?? 'active',
                    'employee_code' => $emp->employee_code,
                    'mobile' => $emp->mobile,
                    'designation' => $emp->designation,
                    'joining_date' => $emp->joining_date,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $mapping[$emp->id] = $userId;
        }

        // Remap FK columns in related tables if they exist
        $tables = [
            'leads' => 'assigned_employee_id',
            'confirmations' => 'assigned_employee_id',
            'tickets' => 'assigned_employee_id',
            'tasks' => 'assigned_employee_id',
            'expenses' => 'employee_id',
            'targets' => 'employee_id',
            'incentives' => 'employee_id',
        ];

        // Disable FK checks for safe updates
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        foreach ($tables as $table => $column) {
            if (!Schema::hasTable($table) || !Schema::hasColumn($table, $column)) {
                continue;
            }

            foreach ($mapping as $oldId => $newId) {
                DB::table($table)->where($column, $oldId)->update([$column => $newId]);
            }
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Log mapping for audit
        $logPath = storage_path('logs/migrate_employees_to_users_' . date('Ymd_His') . '.log');
        file_put_contents($logPath, json_encode(['mapping' => $mapping], JSON_PRETTY_PRINT));

        DB::commit();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // This migration is non-destructive and not automatically reversible.
        // To rollback, restore from DB backup and/or inspect the log files in storage/logs.
    }
};
