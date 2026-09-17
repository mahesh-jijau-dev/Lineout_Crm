<?php

namespace Database\Seeders;

use App\Models\Branch;
use Illuminate\Database\Seeder;

class BranchSeeder extends Seeder
{
    public function run(): void
    {
        Branch::updateOrCreate([
            'branch_code' => 'BR-001',
        ], [
            'name' => 'Main Branch',
            'address' => '123 Business Park, Tech City',
            'city' => 'Mumbai',
            'state' => 'Maharashtra',
            'pincode' => '400001',
            'contact_number' => '9876543210',
            'email' => 'mumbai@branch.com',
            'manager_id' => null,
            'status' => 'active',
        ]);

        Branch::updateOrCreate([
            'branch_code' => 'BR-002',
        ], [
            'name' => 'Secondary Branch',
            'address' => '456 Business Center, Tech Park',
            'city' => 'Pune',
            'state' => 'Maharashtra',
            'pincode' => '411001',
            'contact_number' => '9876543211',
            'email' => 'pune@branch.com',
            'status' => 'active',
        ]);

        Branch::updateOrCreate([
            'branch_code' => 'BR-003',
        ], [
            'name' => 'Tertiary Branch',
            'address' => '789 Business Complex, Tech Square',
            'city' => 'Bangalore',
            'state' => 'Karnataka',
            'pincode' => '560001',
            'contact_number' => '9876543212',
            'email' => 'bangalore@branch.com',
            'status' => 'active',
        ]);
    }
}
