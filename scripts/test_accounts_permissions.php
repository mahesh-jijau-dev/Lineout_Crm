<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

// Create or fetch branches
$branchA = App\Models\Branch::first() ?? App\Models\Branch::create([
    'name' => 'Perms Branch A',
    'branch_code' => 'PBA',
    'address' => 'Addr A',
    'city' => 'CityA',
    'state' => 'StateA',
    'pincode' => '400001',
    'contact_number' => '9000000001',
    'email' => 'pba@example.com',
    'created_by' => 1,
    'status' => 'active'
]);
$branchB = App\Models\Branch::where('name', 'Perms Branch B')->first() ?? App\Models\Branch::create([
    'name' => 'Perms Branch B',
    'branch_code' => 'PBB',
    'address' => 'Addr B',
    'city' => 'CityB',
    'state' => 'StateB',
    'pincode' => '400002',
    'contact_number' => '9000000002',
    'email' => 'pbb@example.com',
    'created_by' => 1,
    'status' => 'active'
]);

// Ensure users
$super = App\Models\User::where('role', 'super_admin')->first();
if (! $super) {
    $super = App\Models\User::create([
        'name' => 'Script Super',
        'email' => 'script_super@example.com',
        'password' => Hash::make('password'),
        'role' => 'super_admin',
        'branch_id' => null,
        'status' => 'active',
    ]);
}

$branchAdminA = App\Models\User::where('role', 'branch_admin')->where('branch_id', $branchA->id)->first();
if (! $branchAdminA) {
    $branchAdminA = App\Models\User::create([
        'name' => 'Branch A Admin',
        'email' => 'branch_a_admin_' . time() . '@example.com',
        'password' => Hash::make('password'),
        'role' => 'branch_admin',
        'branch_id' => $branchA->id,
        'status' => 'active',
    ]);
}

$branchAdminB = App\Models\User::where('role', 'branch_admin')->where('branch_id', $branchB->id)->first();
if (! $branchAdminB) {
    $branchAdminB = App\Models\User::create([
        'name' => 'Branch B Admin',
        'email' => 'branch_b_admin_' . time() . '@example.com',
        'password' => Hash::make('password'),
        'role' => 'branch_admin',
        'branch_id' => $branchB->id,
        'status' => 'active',
    ]);
}

// Create a lead in branchA and its account
$lead = App\Models\Lead::create([
    'lead_number' => 'LD-PERM-' . time(),
    'name' => 'Perms Lead A',
    'mobile_number' => '9000000000',
    'email' => 'perms_lead_a_' . time() . '@example.com',
    'address' => 'Addr LA',
    'branch_id' => $branchA->id,
    'status' => 'finalized',
    'created_by' => $super->id,
]);

$account = App\Models\Account::create([
    'lead_id' => $lead->id,
    'survey_amount' => 20000,
    'advance_amount' => 0,
    'paid_amount' => 0,
    'remaining_amount' => 20000,
    'payment_status' => 'pending',
]);

// Check permissions
function checkPerm($user, $action, $model) {
    $can = $user->can($action, $model) ? 'YES' : 'NO';
    echo "User ({$user->role}, branch:" . ($user->branch_id ?? 'NULL') . ") can {$action} Account {$model->id}? {$can}\n";
}

checkPerm($super, 'view', $account);
checkPerm($super, 'update', $account);

checkPerm($branchAdminA, 'view', $account);
checkPerm($branchAdminA, 'update', $account);

checkPerm($branchAdminB, 'view', $account);
checkPerm($branchAdminB, 'update', $account);

// Also test gate for custom action via controller: simulate branchAdminB attempting to store collection
$canStoreB = $branchAdminB->can('update', $account) ? 'ALLOWED' : 'DENIED';
echo "BranchAdminB storeCollection => {$canStoreB}\n";

// Output account record
var_export(DB::select("SELECT id, lead_id, survey_amount, paid_amount, remaining_amount, payment_status FROM accounts WHERE id={$account->id}"));

echo "\nDONE\n";

