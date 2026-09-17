<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Branch;
use Illuminate\Support\Facades\Auth;
use App\Models\Leave;
use App\Services\ActivityLogService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class LeaveController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request): View
    {
        $query = Leave::query();
        /** @var User $user */
        $user = Auth::user();

        if (!$user->isSuperAdmin()) {
            if ($user->isBranchAdmin()) {
                $query->where('branch_id', $user->branch_id);
            } else {
                $query->where('user_id', $user->id);
            }
        }

        if ($request->user_id && ($user->isSuperAdmin() || $user->isBranchAdmin())) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->type) {
            $query->where('type', $request->type);
        }

        if ($request->filled('from_date')) {
            $query->whereDate('start_date', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('end_date', '<=', $request->to_date);
        }

        $leaveCounts = [
            'pending' => (clone $query)->where('status', 'pending')->count(),
            'approved' => (clone $query)->where('status', 'approved')->count(),
            'rejected' => (clone $query)->where('status', 'rejected')->count(),
        ];

        $leaves = $query->orderBy('start_date', 'desc')->paginate(15);

        $employees = collect();
        if ($user->isSuperAdmin() || $user->isBranchAdmin()) {
            $employeesQuery = User::where('role', 'employee')->where('status', 'active');
            if (!$user->isSuperAdmin()) {
                $employeesQuery->where('branch_id', $user->branch_id);
            }
            $employees = $employeesQuery->get();
        }

        return view('leaves.index', compact('leaves', 'employees', 'leaveCounts'));
    }

    public function create(): View
    {
        return view('leaves.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'type' => 'required|in:casual,sick,earned,maternity,paternity,other',
            'reason' => 'required|string',
        ]);

        /** @var User $user */
        $user = Auth::user();

        $validated['user_id'] = $user->id;
        $validated['branch_id'] = $user->branch_id;
        $validated['status'] = 'pending';

        $leave = Leave::create($validated);
        ActivityLogService::logCreated($leave);

        // Notify Branch Admin and Super Admins
        $superAdmins = User::where('role', 'super_admin')->pluck('id')->toArray();
        if ($user->branch_id) {
            $branchAdmin = User::where('role', 'branch_admin')
                              ->where('branch_id', $user->branch_id)
                              ->first();
            if ($branchAdmin) {
                NotificationService::notify(
                    $branchAdmin,
                    'leave_requested',
                    'New Leave Request',
                    "{$user->name} has requested leave from {$leave->start_date} to {$leave->end_date}.",
                    'Leave',
                    $leave->id,
                    route('leaves.show', $leave)
                );
            }
        }
        NotificationService::notifyMultiple($superAdmins, 'leave_requested', 'New Leave Request', "{$user->name} has requested leave from {$leave->start_date} to {$leave->end_date}.", 'Leave', $leave->id, route('leaves.show', $leave));

        return redirect()->route('leaves.index')->with('success', 'Leave request submitted successfully.');
    }

    public function show(Leave $leave): View
    {
        return view('leaves.show', compact('leave'));
    }

    public function approve(Request $request, Leave $leave): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$user->isSuperAdmin() && !$user->isBranchAdmin()) {
            abort(403);
        }

        if ($user->isBranchAdmin() && $user->branch_id !== $leave->branch_id) {
            abort(403);
        }

        if ($leave->status !== 'pending') {
            return redirect()->back()->with('error', 'Leave request has already been processed.');
        }

        $validated = $request->validate([
            'admin_notes' => 'nullable|string',
        ]);

        $leave->update([
            'status' => 'approved',
            'approved_by' => $user->id,
            'admin_notes' => $validated['admin_notes'],
        ]);

        // Notify employee
        NotificationService::notify(
            $leave->user,
            'leave_approved',
            'Leave Approved',
            "Your leave request from {$leave->start_date} to {$leave->end_date} has been approved.",
            'Leave',
            $leave->id,
            route('leaves.show', $leave)
        );

        return redirect()->back()->with('success', 'Leave approved successfully.');
    }

    public function reject(Request $request, Leave $leave): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$user->isSuperAdmin() && !$user->isBranchAdmin()) {
            abort(403);
        }

        if ($user->isBranchAdmin() && $user->branch_id !== $leave->branch_id) {
            abort(403);
        }

        if ($leave->status !== 'pending') {
            return redirect()->back()->with('error', 'Leave request has already been processed.');
        }

        $validated = $request->validate([
            'admin_notes' => 'required|string',
        ]);

        $leave->update([
            'status' => 'rejected',
            'approved_by' => $user->id,
            'admin_notes' => $validated['admin_notes'],
        ]);

        // Notify employee
        NotificationService::notify(
            $leave->user,
            'leave_rejected',
            'Leave Rejected',
            "Your leave request from {$leave->start_date} to {$leave->end_date} has been rejected.",
            'Leave',
            $leave->id,
            route('leaves.show', $leave)
        );

        return redirect()->back()->with('success', 'Leave rejected successfully.');
    }

    public function edit(Leave $leave): View
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$user->isSuperAdmin() && $user->id !== $leave->user_id) {
            abort(403);
        }

        return view('leaves.edit', compact('leave'));
    }

    public function update(Request $request, Leave $leave): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$user->isSuperAdmin() && $user->id !== $leave->user_id) {
            abort(403);
        }

        if ($leave->status !== 'pending') {
            return redirect()->back()->with('error', 'You can only update pending leave requests.');
        }

        $validated = $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'type' => 'required|in:casual,sick,earned,maternity,paternity,other',
            'reason' => 'required|string',
        ]);

        $leave->update($validated);
        ActivityLogService::logUpdated($leave, $leave->getChanges());

        return redirect()->route('leaves.index')->with('success', 'Leave request updated successfully.');
    }

    public function destroy(Leave $leave): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$user->isSuperAdmin() && $user->id !== $leave->user_id) {
            abort(403);
        }

        if ($leave->status !== 'pending') {
            return redirect()->back()->with('error', 'You can only delete pending leave requests.');
        }

        $leave->delete();
        return redirect()->route('leaves.index')->with('success', 'Leave request deleted successfully.');
    }
}
