<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

use App\Models\Expense;
use App\Models\Branch;
use App\Models\Ticket;
use App\Services\ActivityLogService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ExpenseController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->authorizeResource(\App\Models\Expense::class);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $query = Expense::query();
        /** @var User $user */
        $user = Auth::user();

        // ── Data Isolation Restrictions Multi-Tenant Filters ──
        if (!$user->isSuperAdmin()) {
            if ($user->isBranchAdmin()) {
                $query->where('branch_id', $user->branch_id);
            } elseif ($user->isEmployee()) {
                $query->where(function ($q) use ($user) {
                    $q->where('created_by', $user->id)
                        ->orWhere('employee_id', $user->id);
                });
                if ($user->branch_id) {
                    $query->where('branch_id', $user->branch_id);
                }
            }
        }

        // Filter by type (with updated support for water configuration)
        if ($request->type) {
            $query->where('type', $request->type);
        }

        // Date range filter
        if ($request->from_date && $request->to_date) {
            $query->whereBetween('date', [$request->from_date, $request->to_date]);
        }

        // Branch filter (super admin)
        if ($user->isSuperAdmin() && $request->filled('branch_id')) {
            $query->where('branch_id', $request->branch_id);
        }

        $expenses = $query->orderBy('date', 'desc')->paginate(15);

        // ── Calculate Summary Statistics Safely ──
        $baseQuery = Expense::query();
        if (!$user->isSuperAdmin()) {
            if ($user->isBranchAdmin()) {
                $baseQuery->where('branch_id', $user->branch_id);
            } elseif ($user->isEmployee()) {
                $baseQuery->where(function ($q) use ($user) {
                    $q->where('created_by', $user->id)
                        ->orWhere('employee_id', $user->id);
                });
                if ($user->branch_id) {
                    $baseQuery->where('branch_id', $user->branch_id);
                }
            }
        }

        $totalExpenses = $baseQuery->sum('amount') ?? 0;
        $expenseCount = $baseQuery->count();
        $avgExpense = $expenseCount > 0 ? $totalExpenses / $expenseCount : 0;

        $branches = null;
        if ($user->isSuperAdmin()) {
            $branches = Branch::where('status', 'active')->get();
        }

        return view('expenses.index', compact('expenses', 'totalExpenses', 'expenseCount', 'avgExpense', 'branches'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request): View
    {
        /** @var User $user */
        $user = Auth::user();

        $branches = $user->isSuperAdmin() ? Branch::where('status', 'active')->get() : collect([$user->branch]);

        // CRITICAL: Employees can only log their own entries
        if ($user->isEmployee()) {
            $employees = collect([$user]);
        } elseif ($user->isSuperAdmin()) {
            $employees = User::where('role', 'employee')->where('status', 'active')->get();
        } else {
            // Branch Admin sees employees inside their operational branch matrix
            $employees = User::where('branch_id', $user->branch_id)
                ->where('role', 'employee')
                ->where('status', 'active')
                ->get();
        }

        // Pull active tickets belonging exclusively to this branch context for selection mapping
        $tickets = Ticket::whereHas('lead', function ($q) use ($user) {
            if (!$user->isSuperAdmin()) {
                $q->where('branch_id', $user->branch_id);
            }
        })->where('status', '!=', 'completed')->get();

        // Pre-select ticket if it was passed via ?ticket_id= (e.g. "Add Expense" button on ticket show page)
        $selectedTicket = null;
        if ($request->filled('ticket_id')) {
            $selectedTicket = $tickets->firstWhere('id', (int) $request->ticket_id);
        }

        return view('expenses.create', compact('branches', 'employees', 'tickets', 'selectedTicket'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'type' => 'required|in:travel,fuel,food,water,equipment,office,miscellaneous', // Updated enum parameters
            'amount' => 'required|numeric|min:0',
            'branch_id' => 'required|exists:branches,id',
            'employee_id' => 'nullable|exists:users,id',
            'date' => 'required|date',
            // SMART VALIDATION: If ticket_id isn't provided, description notes field becomes mandatory
            'notes' => 'required_without:ticket_id|nullable|string',
            'ticket_id' => 'nullable|exists:tickets,id',
        ]);

        $validated['created_by'] = Auth::id();

        /** @var User $user */
        $user = Auth::user();

        // Safe injection overrides if submitted by branch field worker role
        if ($user->isEmployee()) {
            $validated['branch_id'] = $user->branch_id;
            $validated['employee_id'] = $user->id;
        }

        $expense = Expense::create($validated);
        ActivityLogService::logCreated($expense);

        // Dispatch background broadcast notifications alert streams
        $superAdmins = User::where('role', 'super_admin')->pluck('id')->toArray();
        NotificationService::notifyMultiple($superAdmins, 'expense_created', 'New Expense Added', "New expense of ₹{$expense->amount} has been added.", 'Expense', $expense->id, route('expenses.show', $expense));

        if ($expense->branch_id) {
            NotificationService::notifyBranch($expense->branch_id, 'expense_created', 'New Expense Added', "New expense of ₹{$expense->amount} has been added.", 'Expense', $expense->id, route('expenses.show', $expense));
        }

        return redirect()->route('expenses.index')->with('success', 'Expense created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Expense $expense): View
    {
        /** @var User $user */
        $user = Auth::user();

        // Branch Isolation Policy Validation Guard
        if ($user->isBranchAdmin() && $user->branch_id !== $expense->branch_id) {
            abort(403);
        }

        if (
            !$user->isSuperAdmin() &&
            !$user->isBranchAdmin() &&
            $expense->created_by !== $user->id
        ) {
            abort(403);
        }

        $branches = $user->isSuperAdmin() ? Branch::where('status', 'active')->get() : collect([$user->branch]);

        if ($user->isEmployee()) {
            $employees = User::where('id', $user->id)->get();
        } else {
            $employees = User::where('role', 'employee')
                ->where('status', 'active')
                ->when(!$user->isSuperAdmin(), function ($q) use ($user) {
                    return $q->where('branch_id', $user->branch_id);
                })->get();
        }

        $tickets = Ticket::whereHas('lead', function ($q) use ($user, $expense) {
            if (!$user->isSuperAdmin()) {
                $q->where('branch_id', $user->branch_id);
            } else {
                $q->where('branch_id', $expense->branch_id);
            }
        })->where('status', '!=', 'completed')->get();

        return view('expenses.edit', compact('expense', 'branches', 'employees', 'tickets'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Expense $expense): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        // Security Permissions Framework Lock check
        if (!$user->isSuperAdmin() && !$user->isBranchAdmin() && $expense->created_by !== $user->id) {
            abort(403);
        }

        $validated = $request->validate([
            'type' => 'required|in:travel,fuel,food,water,equipment,office,miscellaneous',
            'amount' => 'required|numeric|min:0',
            'branch_id' => 'required|exists:branches,id',
            'employee_id' => 'nullable|exists:users,id',
            'date' => 'required|date',
            'notes' => 'required_without:ticket_id|nullable|string',
            'ticket_id' => 'nullable|exists:tickets,id',
        ]);

        // Enforcement locks for Employees updating tracking parameters
        if ($user->isEmployee()) {
            $validated['branch_id'] = $user->branch_id;
            $validated['employee_id'] = $user->id;
        }

        $expense->update($validated);
        $changes = $expense->getChanges();
        ActivityLogService::logUpdated($expense, $changes);

        // Dispatch updates alerting modules map if row alterations registered
        if (count($changes) > 0) {
            $superAdmins = User::where('role', 'super_admin')->pluck('id')->toArray();
            NotificationService::notifyMultiple($superAdmins, 'expense_updated', 'Expense Updated', "Expense of ₹{$expense->amount} has been updated.", 'Expense', $expense->id, route('expenses.show', $expense));

            if ($expense->branch_id) {
                NotificationService::notifyBranch($expense->branch_id, 'expense_updated', 'Expense Updated', "Expense of ₹{$expense->amount} has been updated.", 'Expense', $expense->id, route('expenses.show', $expense));
            }
        }

        return redirect()->route('expenses.index')->with('success', 'Expense updated successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Expense $expense): View
    {
        /** @var User $user */
        $user = Auth::user();

        // Branch Admin strict view context boundaries scope mapping
        if ($user->isBranchAdmin() && $user->branch_id !== $expense->branch_id) {
            abort(403);
        }

        // Employee multi-column tracking ownership logic mapping
        if (!$user->isSuperAdmin() && !$user->isBranchAdmin()) {
            if ($expense->created_by !== $user->id && $expense->employee_id !== $user->id) {
                abort(403);
            }
        }

        return view('expenses.show', compact('expense'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Expense $expense): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        // Validation execution checking before row isolation removal execution 
        if ($user->isBranchAdmin() && $user->branch_id !== $expense->branch_id) {
            abort(403);
        }

        if (!$user->isSuperAdmin() && !$user->isBranchAdmin() && $expense->created_by !== $user->id) {
            abort(403);
        }

        ActivityLogService::logDeleted($expense);
        $expense->delete();

        return redirect()->route('expenses.index')->with('success', 'Expense deleted successfully.');
    }
}
