<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\User;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $branchOne = Branch::where('branch_code', 'BR-001')->first()?->id;
        $branchTwo = Branch::where('branch_code', 'BR-002')->first()?->id;
        $branchThree = Branch::where('branch_code', 'BR-003')->first()?->id;

        User::updateOrCreate([
            'employee_code' => 'EMP-001',
        ], [
            'name' => 'John Doe',
            'mobile' => '9876543210',
            'email' => 'john@employee.com',
            'branch_id' => $branchOne,
            'designation' => 'Senior Survey Technician',
            'joining_date' => now()->subMonths(12),
            'status' => 'active',
            'role' => 'employee',
        ]);

        User::updateOrCreate([
            'employee_code' => 'EMP-002',
        ], [
            'name' => 'Jane Smith',
            'mobile' => '9876543211',
            'email' => 'jane@employee.com',
            'branch_id' => $branchOne,
            'designation' => 'Survey Technician',
            'joining_date' => now()->subMonths(6),
            'status' => 'active',
            'role' => 'employee',
        ]);

        User::updateOrCreate([
            'employee_code' => 'EMP-003',
        ], [
            'name' => 'Mike Johnson',
            'mobile' => '9876543212',
            'email' => 'mike@employee.com',
            'branch_id' => $branchTwo,
            'designation' => 'Survey Technician',
            'joining_date' => now()->subMonths(3),
            'status' => 'active',
            'role' => 'employee',
        ]);

        User::updateOrCreate([
            'employee_code' => 'EMP-004',
        ], [
            'name' => 'Sarah Williams',
            'mobile' => '9876543213',
            'email' => 'sarah@employee.com',
            'branch_id' => $branchTwo,
            'designation' => 'Senior Survey Technician',
            'joining_date' => now()->subMonths(24),
            'status' => 'active',
            'role' => 'employee',
        ]);

        User::updateOrCreate([
            'employee_code' => 'EMP-005',
        ], [
            'name' => 'Robert Brown',
            'mobile' => '9876543214',
            'email' => 'robert@employee.com',
            'branch_id' => $branchThree,
            'designation' => 'Survey Technician',
            'joining_date' => now()->subMonths(9),
            'status' => 'active',
            'role' => 'employee',
        ]);
    }
}
