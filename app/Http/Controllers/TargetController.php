<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

use App\Models\Target;
use App\Models\Incentive;
use App\Services\ActivityLogService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class TargetController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->authorizeResource(\App\Models\Target::class);
    }

    public function index(Request $request): View
    {
        $query = Target::with('employee');
        /** @var User $user */
        $user = Auth::user();

        if ($user->isEmployee()) {
            // Employee sees only their own targets
            $query->where('employee_id', $user->id);
        } elseif (!$user->isSuperAdmin()) {
            // Branch Admin sees targets for employees in their branch
            $query->whereHas('employee', function ($q) {
                $q->where('branch_id', Auth::user()->branch_id);
            });
        }

        // Filter by month/year
        if ($request->year) {
            $query->where('year', $request->year);
        }
        if ($request->month) {
            $query->where('month', $request->month);
        }

        $targets = $query->paginate(15);

        return view('targets.index', compact('targets'));
    }

    public function create(): View
    {
        /** @var User $user */
        $user = Auth::user();
        if ($user->isEmployee()) {
            abort(403);
        }
        if ($user->isSuperAdmin()) {
            $employees = User::where('role', 'employee')->where('status', 'active')->get();
        } else {
            $employees = User::where('branch_id', $user->branch_id)
                ->where('role', 'employee')
                ->where('status', 'active')
                ->get();
        }

        return view('targets.create', compact('employees'));
    }

    public function store(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        if ($user->isEmployee()) {
            abort(403);
        }
        $validated = $request->validate([
            'employee_id' => 'required|exists:users,id',
            'year' => 'required|integer',
            'month' => 'required|integer|min:1|max:12',
            'target_amount' => 'required|numeric|min:0',
            'incentive_percentage' => 'required|numeric|min:0|max:100',
        ]);

        // CRITICAL: Validate employee belongs to user's branch
        $employee = User::find($validated['employee_id']);
        if (!$employee || $employee->branch_id !== $user->branch_id) {
            return redirect()->back()->withInput()->with('error', 'Selected employee does not belong to your branch.');
        }

        // Check if target already exists
        $exists = Target::where('employee_id', $validated['employee_id'])
            ->where('year', $validated['year'])
            ->where('month', $validated['month'])
            ->exists();

        if ($exists) {
            return redirect()->back()->withErrors(['error' => 'Target already exists for this employee and month.']);
        }

        $target = Target::create($validated);
        ActivityLogService::logCreated($target);

        // Notify employee about new target
        $employee = User::find($validated['employee_id']);
        if ($employee) {
            NotificationService::notify(
                $employee,
                'target_assigned',
                'New Target Assigned',
                'You have been assigned a new target for ' . $target->month . '/' . $target->year . '.',
                'Target',
                $target->id,
                route('targets.show', $target)
            );
        }

        return redirect()->route('targets.show', $target)->with('success', 'Target created successfully.');
    }

    public function show(Target $target): View
    {
        /** @var User $user */
        $user = Auth::user();
        if ($user->isEmployee() && $target->employee_id !== $user->id) {
            abort(403);
        }
        $target->load('employee', 'incentives');
        return view('targets.show', compact('target'));
    }

    public function edit(Target $target): View
    {
        /** @var User $user */
        $user = Auth::user();
        if ($user->isEmployee()) {
            abort(403);
        }
        if ($user->isSuperAdmin()) {
            $employees = User::where('role', 'employee')->where('status', 'active')->get();
        } else {
            $employees = User::where('branch_id', $user->branch_id)
                ->where('role', 'employee')
                ->where('status', 'active')
                ->get();
        }

        return view('targets.edit', compact('target', 'employees'));
    }

    public function update(Request $request, Target $target): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        if ($user->isEmployee()) {
            abort(403);
        }
        $validated = $request->validate([
            'target_amount' => 'required|numeric|min:0',
            'incentive_percentage' => 'required|numeric|min:0|max:100',
        ]);

        $target->update($validated);
        $changes = $target->getChanges();
        ActivityLogService::logUpdated($target, $changes);

        // Notify employee about target update
        $employee = $target->employee;
        if ($employee) {
            NotificationService::notify(
                $employee,
                'target_updated',
                'Target Updated',
                'Your target for ' . $target->month . '/' . $target->year . ' has been updated.',
                'Target',
                $target->id,
                route('targets.show', $target)
            );
        }

        return redirect()->route('targets.show', $target)->with('success', 'Target updated successfully.');
    }

    public function calculateIncentives(Request $request, Target $target): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        if ($user->isEmployee()) {
            abort(403);
        }
        // Get all completed tickets for this employee in this month
        $completedTickets = \App\Models\Ticket::where('assigned_employee_id', $target->employee_id)
            ->where('status', 'completed')
            ->whereMonth('created_at', $target->month)
            ->whereYear('created_at', $target->year)
            ->with('closingForm')
            ->get();

        $achievementAmount = $completedTickets->sum(function ($ticket) {
            return $ticket->closingForm?->final_amount ?? 0;
        });

        $achievementPercentage = $target->target_amount > 0 ? round(($achievementAmount / $target->target_amount) * 100, 2) : 0;

        $target->update([
            'achievement_amount' => $achievementAmount,
            'achievement_percentage' => $achievementPercentage,
        ]);

        // Calculate extra amount and incentive
        $extraAmount = max(0, $achievementAmount - $target->target_amount);
        $incentiveAmount = ($achievementAmount * $target->incentive_percentage) / 100;

        // Calculate rank
        $sameMonthTargets = Target::where('year', $target->year)
            ->where('month', $target->month)
            ->get();

        $rank = $sameMonthTargets->filter(function ($t) use ($achievementPercentage) {
            return $t->achievement_percentage > $achievementPercentage;
        })->count() + 1;

        // Create or update incentive record
        $incentive = Incentive::updateOrCreate(
            [
                'employee_id' => $target->employee_id,
                'target_id' => $target->id,
                'year' => $target->year,
                'month' => $target->month,
            ],
            [
                'achievement_amount' => $achievementAmount,
                'achievement_percentage' => $achievementPercentage,
                'extra_amount' => $extraAmount,
                'incentive_percentage' => $target->incentive_percentage,
                'incentive_amount' => $incentiveAmount,
                'rank' => $rank,
            ]
        );

        ActivityLogService::logCreated($incentive);

        // Notify employee about incentive calculation
        $employee = $target->employee;
        if ($employee) {
            NotificationService::notify(
                $employee,
                'incentive_calculated',
                'Incentive Calculated',
                'Your incentive for ' . $target->month . '/' . $target->year . ' has been calculated: ₹' . number_format($incentive->incentive_amount, 2),
                'Incentive',
                $target->id,
                route('targets.show', $target)
            );
        }

        return redirect()->route('targets.show', $target)->with('success', 'Incentives calculated successfully.');
    }

    public function destroy(Target $target): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        if ($user->isEmployee()) {
            abort(403);
        }
        ActivityLogService::logDeleted($target);
        $target->delete();
        return redirect()->route('targets.index')->with('success', 'Target deleted successfully.');
    }
}
