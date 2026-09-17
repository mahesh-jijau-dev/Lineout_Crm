<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Branch;
use App\Services\ActivityLogService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class EmployeeController extends Controller
{
    public function __construct()
    {
        $this->middleware('branch_admin');
        $this->authorizeResource(\App\Models\User::class, 'employee');
    }

    public function index(Request $request): View
    {
        $query = User::where('role', 'employee');
        /** @var User $user */
        $user = Auth::user();

        if ($user->isBranchAdmin()) {
            $query->where('branch_id', $user->branch_id);
        }

        // Search
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('employee_code', 'like', '%' . $request->search . '%')
                    ->orWhere('mobile', 'like', '%' . $request->search . '%')
                    ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        // Filter by status
        if ($request->status) {
            $query->where('status', $request->status);
        }

        $employees = $query->paginate(15);

        return view('employees.index', compact('employees'));
    }

    public function create(): View
    {
        /** @var User $user */
        $user = Auth::user();
        $branches = $user->isSuperAdmin() ? Branch::where('status', 'active')->get() : collect([$user->branch]);

        return view('employees.create', compact('branches'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'employee_code' => 'required|unique:users',
            'name' => 'required',
            'mobile' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'branch_id' => 'required|exists:branches,id',
            'designation' => 'required',
            'joining_date' => 'required|date',
            'status' => 'in:active,inactive',
        ]);

        $validated['role'] = 'employee';
        $validated['password'] = Hash::make($validated['password']);

        $employee = User::create($validated);
        ActivityLogService::logCreated($employee);

        // Send notifications
        NotificationService::notifyBranch(
            $employee->branch_id,
            'employee_created',
            'New Employee Added',
            "New employee {$employee->name} has been added.",
            'User',
            $employee->id,
            route('employees.show', $employee)
        );

        $superAdmins = User::where('role', 'super_admin')->pluck('id')->toArray();
        NotificationService::notifyMultiple(
            $superAdmins,
            'employee_created',
            'New Employee Added',
            "New employee {$employee->name} has been added.",
            'User',
            $employee->id,
            route('employees.show', $employee)
        );

        return redirect()->route('employees.show', $employee)->with('success', 'Employee created successfully.');
    }

    public function show(User $employee): View
    {
        $employee->load('branch', 'assignedLeads', 'assignedTickets', 'assignedTasks');
        return view('employees.show', compact('employee'));
    }

    public function edit(User $employee): View
    {
        /** @var User $user */
        $user = Auth::user();
        $branches = $user->isSuperAdmin() ? Branch::where('status', 'active')->get() : collect([$user->branch]);

        return view('employees.edit', compact('employee', 'branches'));
    }

    public function update(Request $request, User $employee): RedirectResponse
    {
        $validated = $request->validate([
            'employee_code' => 'required|unique:users,employee_code,' . $employee->id,
            'name' => 'required',
            'mobile' => 'required',
            'email' => 'required|email|unique:users,email,' . $employee->id,
            'password' => 'nullable|min:6',
            'branch_id' => 'required|exists:branches,id',
            'designation' => 'required',
            'joining_date' => 'required|date',
            'status' => 'in:active,inactive',
        ]);

        if (empty($validated['password'])) {
            unset($validated['password']);
        } else {
            $validated['password'] = Hash::make($validated['password']);
        }

        $employee->update($validated);
        $changes = $employee->getChanges();
        ActivityLogService::logUpdated($employee, $changes);

        // Send notifications
        if (count($changes) > 0) {
            NotificationService::notifyBranch(
                $employee->branch_id,
                'employee_updated',
                'Employee Updated',
                "Employee {$employee->name} has been updated.",
                'User',
                $employee->id,
                route('employees.show', $employee)
            );

            $superAdmins = User::where('role', 'super_admin')->pluck('id')->toArray();
            NotificationService::notifyMultiple(
                $superAdmins,
                'employee_updated',
                'Employee Updated',
                "Employee {$employee->name} has been updated.",
                'User',
                $employee->id,
                route('employees.show', $employee)
            );
        }

        return redirect()->route('employees.show', $employee)->with('success', 'Employee updated successfully.');
    }

    public function destroy(User $employee): RedirectResponse
    {
        ActivityLogService::logDeleted($employee);
        $employee->delete();

        // Send notifications
        NotificationService::notifyBranch(
            $employee->branch_id,
            'employee_deleted',
            'Employee Deleted',
            "Employee {$employee->name} has been deleted.",
            'User',
            $employee->id
        );

        $superAdmins = User::where('role', 'super_admin')->pluck('id')->toArray();
        NotificationService::notifyMultiple(
            $superAdmins,
            'employee_deleted',
            'Employee Deleted',
            "Employee {$employee->name} has been deleted.",
            'User',
            $employee->id
        );

        return redirect()->route('employees.index')->with('success', 'Employee deleted successfully.');
    }
}