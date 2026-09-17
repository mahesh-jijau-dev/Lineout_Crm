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

class BranchController extends Controller
{
    public function __construct()
    {
        $this->middleware('super_admin');
        $this->authorizeResource(Branch::class);
    }

    public function index(Request $request): View
    {
        $query = Branch::with('branchAdmin', 'employees');

        // Search
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('branch_code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhere('contact_number', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Status Filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $branches = $query->latest()->paginate(15)->appends($request->query());

        return view('branches.index', compact('branches'));
    }

    public function create(): View
    {
        return view('branches.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'branch_code' => 'required|unique:branches',
            'name' => 'required',
            'address' => 'required',
            'city' => 'required',
            'state' => 'required',
            'pincode' => 'required',
            'contact_number' => 'required',
            'email' => 'required|email',
            'admin_name' => 'required|string',
            'admin_email' => 'required|email|unique:users,email',
            'admin_password' => 'required|min:8|confirmed',
            'status' => 'in:active,inactive',
        ]);

        try {
            // CRITICAL FIX: Use transaction to ensure data consistency
            DB::beginTransaction();

            // Step 1: Create branch admin user FIRST
            $adminUser = User::create([
                'name' => $validated['admin_name'],
                'email' => $validated['admin_email'],
                'password' => Hash::make($validated['admin_password']),
                'role' => 'branch_admin',
                'status' => 'active',
            ]);

            // Step 2: Create branch with branch_admin_id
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

            // Step 3: Update admin user with branch_id
            $adminUser->update(['branch_id' => $branch->id]);

            ActivityLogService::logCreated($branch);

            DB::commit();

            try {
                $superAdmins = User::where('role', 'super_admin')->pluck('id')->toArray();
                NotificationService::notifyMultiple(
                    $superAdmins,
                    'branch_created',
                    'New Branch Created',
                    "New branch {$branch->name} has been created.",
                    'Branch',
                    $branch->id,
                    route('branches.show', $branch)
                );

                NotificationService::notify(
                    $adminUser,
                    'branch_admin_created',
                    'Welcome to ' . $branch->name,
                    "You have been created as Branch Admin for {$branch->name}. Your login credentials have been set.",
                    'Branch',
                    $branch->id,
                    route('branches.show', $branch)
                );
            } catch (\Exception $notificationException) {
                report($notificationException);
            }

            return redirect()->route('branches.show', $branch)->with('success', 'Branch and admin user created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            report($e);
            return redirect()->back()->withInput()->with('error', 'Failed to create branch: ' . $e->getMessage());
        }
    }

    public function show(Branch $branch): View
    {
        $branch->load('branchAdmin', 'employees', 'leads');
        return view('branches.show', compact('branch'));
    }

    public function edit(Branch $branch): View
    {
        $managers = \App\Models\User::where('role', 'branch_admin')->where('status', 'active')->get();
        return view('branches.edit', compact('branch', 'managers'));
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
            'branch_admin_id' => 'nullable|exists:users,id',
            'status' => 'in:active,inactive',
        ]);

        $oldBranchAdminId = $branch->branch_admin_id;
        $branch->fill($validated);
        $changes = $branch->getDirty();
        $branch->save();
        ActivityLogService::logUpdated($branch, $changes);

        if ($oldBranchAdminId !== $branch->branch_admin_id) {
            if ($oldBranchAdminId) {
                $oldAdmin = User::find($oldBranchAdminId);
                if ($oldAdmin && $oldAdmin->branch_id === $branch->id) {
                    $oldAdmin->update(['branch_id' => null]);
                }
            }

            if ($branch->branch_admin_id) {
                $newAdmin = User::find($branch->branch_admin_id);
                if ($newAdmin) {
                    $newAdmin->update(['branch_id' => $branch->id]);
                }
            }
        }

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

            if ($branch->branch_admin_id && $oldBranchAdminId !== $branch->branch_admin_id) {
                NotificationService::notify(
                    User::find($branch->branch_admin_id),
                    'branch_updated',
                    'Branch Assignment',
                    "You have been assigned as Branch Admin for branch {$branch->name}.",
                    'Branch',
                    $branch->id,
                    route('branches.show', $branch)
                );
            }
        }

        return redirect()->route('branches.show', $branch)->with('success', 'Branch updated successfully.');
    }

    public function destroy(Branch $branch): RedirectResponse
    {
        ActivityLogService::logDeleted($branch);

        // CRITICAL FIX: Also delete the branch admin user
        if ($branch->branch_admin_id) {
            $adminUser = User::find($branch->branch_admin_id);
            if ($adminUser) {
                $adminUser->delete();
            }
        }

        $branch->delete();

        // Send notifications
        $superAdmins = User::where('role', 'super_admin')->pluck('id')->toArray();
        NotificationService::notifyMultiple(
            $superAdmins,
            'branch_deleted',
            'Branch Deleted',
            "Branch {$branch->name} has been deleted.",
            'Branch',
            $branch->id
        );

        return redirect()->route('branches.index')->with('success', 'Branch deleted successfully.');
    }
}
