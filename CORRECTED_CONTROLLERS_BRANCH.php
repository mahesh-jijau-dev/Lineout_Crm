<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

use App\Models\Branch;
use App\Models\User;
use App\Services\ActivityLogService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

/**
 * CORRECTED BRANCH CONTROLLER
 * 
 * Key Changes:
 * 1. Branch creation now auto-creates Branch Admin user
 * 2. Accepts branch admin details in create form
 * 3. Links branch to branch_admin_id (not manager_id)
 * 4. Validates email uniqueness
 * 5. Uses database transaction to ensure consistency
 */
class BranchControllerCorrected extends Controller
{
    public function __construct()
    {
        $this->middleware('super_admin');
        $this->authorizeResource(Branch::class);
    }

    public function index(): View
    {
        $branches = Branch::with('branchAdmin', 'employees')->paginate(15);
        return view('branches.index', compact('branches'));
    }

    public function create(): View
    {
        return view('branches.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            // Branch fields
            'branch_code' => 'required|unique:branches',
            'name' => 'required',
            'address' => 'required',
            'city' => 'required',
            'state' => 'required',
            'pincode' => 'required',
            'contact_number' => 'required',
            'email' => 'required|email',
            'status' => 'in:active,inactive',

            // Branch Admin fields
            'admin_name' => 'required',
            'admin_username' => 'required',
            'admin_email' => 'required|email|unique:users,email',
            'admin_password' => 'required|min:6',
        ]);

        try {
            DB::beginTransaction();

            // Create Branch Admin user first
            $adminUser = User::create([
                'name' => $validated['admin_name'],
                'email' => $validated['admin_email'],
                'password' => Hash::make($validated['admin_password']),
                'role' => 'branch_admin',
                'status' => 'active',
            ]);

            // Create Branch record with branch_admin_id
            $branchData = [
                'branch_code' => $validated['branch_code'],
                'name' => $validated['name'],
                'address' => $validated['address'],
                'city' => $validated['city'],
                'state' => $validated['state'],
                'pincode' => $validated['pincode'],
                'contact_number' => $validated['contact_number'],
                'email' => $validated['email'],
                'branch_admin_id' => $adminUser->id,
                'status' => $validated['status'] ?? 'active',
            ];

            $branch = Branch::create($branchData);

            // Update admin user with branch_id
            $adminUser->update([
                'branch_id' => $branch->id,
            ]);

            DB::commit();

            ActivityLogService::logCreated($branch);

            // Send notifications
            $superAdmins = User::where('role', 'super_admin')->pluck('id')->toArray();
            NotificationService::notifyMultiple(
                $superAdmins,
                'branch_created',
                'New Branch Created',
                "New branch {$branch->name} has been created with admin {$adminUser->name}.",
                'Branch',
                $branch->id,
                route('branches.show', $branch)
            );

            NotificationService::notify(
                $adminUser,
                'branch_admin_assigned',
                'You are now a Branch Admin',
                "You have been assigned as Branch Admin for {$branch->name}.",
                'Branch',
                $branch->id,
                route('dashboard')
            );

            return redirect()->route('branches.show', $branch)
                ->with('success', 'Branch and Branch Admin created successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            report($e);
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to create branch: ' . $e->getMessage());
        }
    }

    public function show(Branch $branch): View
    {
        $branch->load('branchAdmin', 'employees', 'leads');
        return view('branches.show', compact('branch'));
    }

    public function edit(Branch $branch): View
    {
        return view('branches.edit', compact('branch'));
    }

    public function update(Request $request, Branch $branch): RedirectResponse
    {
        $validated = $request->validate([
            'branch_code' => 'required|unique:branches,branch_code,' . $branch->id,
            'name' => 'required',
            'address' => 'required',
            'city' => 'required',
            'state' => 'required',
            'pincode' => 'required',
            'contact_number' => 'required',
            'email' => 'required|email',
            'status' => 'in:active,inactive',
        ]);

        $changes = $branch->getChanges();
        $branch->update($validated);
        ActivityLogService::logUpdated($branch, $changes);

        // Send notifications only if changes were made
        if (count($changes) > 0) {
            $superAdmins = User::where('role', 'super_admin')->pluck('id')->toArray();
            NotificationService::notifyMultiple(
                $superAdmins,
                'branch_updated',
                'Branch Updated',
                "Branch {$branch->name} has been updated.",
                'Branch',
                $branch->id,
                route('branches.show', $branch)
            );

            if ($branch->branchAdmin) {
                NotificationService::notify(
                    $branch->branchAdmin,
                    'branch_updated',
                    'Your Branch Information Updated',
                    "Your branch {$branch->name} details have been updated.",
                    'Branch',
                    $branch->id,
                    route('dashboard')
                );
            }
        }

        return redirect()->route('branches.show', $branch)
            ->with('success', 'Branch updated successfully.');
    }

    public function destroy(Branch $branch): RedirectResponse
    {
        try {
            DB::beginTransaction();

            ActivityLogService::logDeleted($branch);

            // Delete branch admin user
            if ($branch->branch_admin_id) {
                User::destroy($branch->branch_admin_id);
            }

            $branch->delete();

            DB::commit();

            // Send notifications
            $superAdmins = User::where('role', 'super_admin')->pluck('id')->toArray();
            NotificationService::notifyMultiple(
                $superAdmins,
                'branch_deleted',
                'Branch Deleted',
                "Branch {$branch->name} has been deleted.",
                'Branch',
                $branch->id,
                ''
            );

            return redirect()->route('branches.index')
                ->with('success', 'Branch deleted successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            report($e);
            return redirect()->back()
                ->with('error', 'Failed to delete branch: ' . $e->getMessage());
        }
    }
}
