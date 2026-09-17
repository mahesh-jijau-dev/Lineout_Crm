<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Super Admin
        User::updateOrCreate([
            'email' => 'super@admin.com',
        ], [
            'name' => 'Super Admin',
            'password' => Hash::make('password'),
            'role' => 'super_admin',
            'branch_id' => null,
            'status' => 'active',
            'email_verified_at' => now(),
        ]);

        // Get all branches
        $branches = [
            'BR-001' => Branch::where('branch_code', 'BR-001')->first(),
            'BR-002' => Branch::where('branch_code', 'BR-002')->first(),
            'BR-003' => Branch::where('branch_code', 'BR-003')->first(),
        ];

        // Branch Admins for each branch
        foreach ($branches as $code => $branch) {
            if (!$branch) continue;
            
            $branchAdminEmail = 'branch' . strtolower($code) . '@admin.com';
            $branchAdminName = 'Branch Admin ' . $code;

            $branchAdmin = User::updateOrCreate([
                'email' => $branchAdminEmail,
            ], [
                'name' => $branchAdminName,
                'password' => Hash::make('password'),
                'role' => 'branch_admin',
                'branch_id' => $branch->id,
                'status' => 'active',
                'email_verified_at' => now(),
            ]);

            // Update branch to link to admin as branch_admin_id
            $branch->update(['branch_admin_id' => $branchAdmin->id]);
        }

        // Employees for each branch
        $employeeCount = 1;
        foreach ($branches as $code => $branch) {
            if (!$branch) continue;
            
            // Create 2 employees per branch
            for ($i = 1; $i <= 2; $i++) {
                User::updateOrCreate([
                    'email' => 'emp' . $code . '-' . $i . '@test.com',
                ], [
                    'name' => 'Employee ' . $code . ' #' . $i,
                    'password' => Hash::make('password'),
                    'role' => 'employee',
                    'branch_id' => $branch->id,
                    'status' => 'active',
                    'email_verified_at' => now(),
                ]);
                $employeeCount++;
            }
        }
    }
}
