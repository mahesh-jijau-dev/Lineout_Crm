<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\Task;
use App\Services\ActivityLogService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

/**
 * CORRECTED TASK CONTROLLER
 * 
 * Key Changes:
 * 1. Added branch_id to all tasks (was completely missing)
 * 2. Fixed index query to filter by branch for admin, assigned for employee
 * 3. Added branch_id in store/update methods
 * 4. Proper employee dropdown filtering
 */
class TaskControllerCorrected extends Controller
{
    public function __construct()
    {
        $this->middleware('employee');
        $this->authorizeResource(Task::class);
    }

    public function index(Request $request): View
    {
        $query = Task::query();
        /** @var User $user */
        $user = Auth::user();

        // Super Admin sees all tasks
        if ($user->isSuperAdmin()) {
            // No filtering
        }
        // Branch Admin sees tasks in their branch
        elseif ($user->isBranchAdmin()) {
            $query->where('branch_id', $user->branch_id);
        }
        // Employee sees only assigned tasks
        elseif ($user->isEmployee()) {
            $query->where('assigned_employee_id', $user->id);
        }

        // Search
        if ($request->search) {
            $query->where('title', 'like', '%' . $request->search . '%')
                ->orWhere('description', 'like', '%' . $request->search . '%');
        }

        // Filter by status
        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->priority) {
            $query->where('priority', $request->priority);
        }

        $tasks = $query->orderBy('due_date', 'asc')->paginate(15);

        return view('tasks.index', compact('tasks'));
    }

    public function create(): View
    {
        /** @var User $user */
        $user = Auth::user();

        if ($user->isSuperAdmin()) {
            $employees = User::where('role', 'employee')->where('status', 'active')->get();
        } else {
            $employees = User::where('role', 'employee')
                ->where('branch_id', $user->branch_id)
                ->where('status', 'active')
                ->get();
        }

        return view('tasks.create', compact('employees'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required',
            'description' => 'nullable',
            'assigned_employee_id' => 'nullable|exists:users,id',
            'priority' => 'required|in:low,medium,high',
            'start_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:start_date',
            'status' => 'in:pending,in_progress,completed',
        ]);

        /** @var User $user */
        $user = Auth::user();

        // CRITICAL: Add branch_id to task
        $validated['branch_id'] = $user->branch_id;
        $validated['created_by'] = Auth::id();
        $validated['status'] = 'pending';

        // Validate employee belongs to branch
        if ($validated['assigned_employee_id']) {
            $employee = User::find($validated['assigned_employee_id']);
            if ($employee->branch_id !== $validated['branch_id']) {
                return redirect()->back()->with('error', 'Employee does not belong to your branch.');
            }
        }

        $task = Task::create($validated);
        ActivityLogService::logCreated($task);

        if ($validated['assigned_employee_id']) {
            $employee = User::find($validated['assigned_employee_id']);
            NotificationService::notify(
                $employee,
                'task_assigned',
                'New Task Assigned',
                'You have been assigned a new task: ' . $task->title,
                'Task',
                $task->id,
                route('tasks.show', $task)
            );
        }

        return redirect()->route('tasks.show', $task)->with('success', 'Task created successfully.');
    }

    public function show(Task $task): View
    {
        $task->load('assignedEmployee', 'createdBy');
        return view('tasks.show', compact('task'));
    }

    public function edit(Task $task): View
    {
        /** @var User $user */
        $user = Auth::user();

        if ($user->isSuperAdmin()) {
            $employees = User::where('role', 'employee')->where('status', 'active')->get();
        } else {
            $employees = User::where('role', 'employee')
                ->where('branch_id', $user->branch_id)
                ->where('status', 'active')
                ->get();
        }

        return view('tasks.edit', compact('task', 'employees'));
    }

    public function update(Request $request, Task $task): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required',
            'description' => 'nullable',
            'assigned_employee_id' => 'nullable|exists:users,id',
            'priority' => 'required|in:low,medium,high',
            'start_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:start_date',
            'status' => 'in:pending,in_progress,completed',
        ]);

        // Validate employee belongs to branch
        if ($validated['assigned_employee_id']) {
            $employee = User::find($validated['assigned_employee_id']);
            if ($employee->branch_id !== $task->branch_id) {
                return redirect()->back()->with('error', 'Employee does not belong to this task\'s branch.');
            }
        }

        $changes = $task->getChanges();
        $task->update($validated);
        ActivityLogService::logUpdated($task, $changes);

        return redirect()->route('tasks.show', $task)->with('success', 'Task updated successfully.');
    }

    public function destroy(Task $task): RedirectResponse
    {
        ActivityLogService::logDeleted($task);
        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Task deleted successfully.');
    }
}
