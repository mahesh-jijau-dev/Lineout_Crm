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

class TaskController extends Controller
{
    public function __construct()
    {
        $this->middleware('employee');
        $this->authorizeResource(Task::class, 'task');
    }

    public function index(Request $request): View
    {
        $query = Task::query();
        /** @var User $user */
        $user = Auth::user();

        if ($user->isEmployee()) {
            $query->where('assigned_employee_id', $user->id);
        } elseif ($user->isBranchAdmin()) {
            // Branch Admin should see tasks for employees in their branch
            $query->whereHas('assignedEmployee', function($q) use ($user) {
                $q->where('branch_id', $user->branch_id);
            });
        }

        // Search
        if ($request->search) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // Filter by status
        if ($request->status) {
            $query->where('status', $request->status);
        }

        // Filter by priority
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
        // CRITICAL FIX: Filter employees by branch (not all system employees)
        if ($user->isSuperAdmin()) {
            $employees = User::where('role', 'employee')->where('status', 'active')->get();
        } else {
            $employees = User::where('branch_id', $user->branch_id)
                ->where('role', 'employee')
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
            'assigned_employee_id' => 'required|exists:users,id',
            'priority' => 'required|in:low,medium,high',
            'start_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:start_date',
        ]);

        // CRITICAL FIX: Validate employee belongs to user's branch
        $assignedEmployee = User::find($validated['assigned_employee_id']);
        /** @var User $user */
        $user = Auth::user();
        
        if (!$assignedEmployee || $assignedEmployee->branch_id !== $user->branch_id) {
            return redirect()->back()->withInput()->with('error', 'Selected employee does not belong to your branch.');
        }

        // CRITICAL FIX: Set branch_id (was completely missing)
        $validated['created_by'] = Auth::id();
        $validated['branch_id'] = $user->branch_id;

        $task = Task::create($validated);
        ActivityLogService::logCreated($task);

        // Notify employee
        $user = User::find($validated['assigned_employee_id']);

        if ($user) {
            NotificationService::notify(
                $user, 
                'task_assigned', 
                'New Task Assigned', 
                'You have been assigned a new task: ' . $task->title, 
                'Task', 
                $task->id,
                route('tasks.show', $task)
            );
        }

        return redirect()->route('tasks.index')->with('success', 'Task created successfully.');
    }

    public function show(Task $task): View
    {
        return view('tasks.show', compact('task'));
    }

    public function edit(Task $task): View
    {
        /** @var User $user */
        $user = Auth::user();
        // CRITICAL FIX: Filter employees by branch
        if ($user->isSuperAdmin()) {
            $employees = User::where('role', 'employee')->where('status', 'active')->get();
        } else {
            $employees = User::where('branch_id', $user->branch_id)
                ->where('role', 'employee')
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
            'assigned_employee_id' => 'required|exists:users,id',
            'priority' => 'required|in:low,medium,high',
            'start_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:start_date',
            'status' => 'required|in:pending,in_progress,completed,cancelled',
        ]);

        // CRITICAL FIX: Validate employee belongs to user's branch
        $assignedEmployee = User::find($validated['assigned_employee_id']);
        /** @var User $user */
        $user = Auth::user();
        
        if (!$assignedEmployee || $assignedEmployee->branch_id !== $user->branch_id) {
            return redirect()->back()->withInput()->with('error', 'Selected employee does not belong to your branch.');
        }

        $task->update($validated);
        $changes = $task->getChanges();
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
