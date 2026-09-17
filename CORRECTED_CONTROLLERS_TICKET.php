<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\Ticket;
use App\Models\Lead;
use App\Services\ActivityLogService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

/**
 * CORRECTED TICKET CONTROLLER
 * 
 * Key Changes:
 * 1. Fixed employee dropdown to only show branch employees (not all employees)
 * 2. Added proper branch filtering for leads dropdown
 * 3. Added branch_id validation when assigning tickets
 * 4. Index query properly filters by branch for admin, assigned for employee
 */
class TicketControllerCorrected extends Controller
{
    public function __construct()
    {
        $this->middleware('employee');
        $this->authorizeResource(Ticket::class);
    }

    public function index(Request $request): View
    {
        $query = Ticket::query();
        /** @var User $user */
        $user = Auth::user();

        // Super Admin sees all tickets
        if ($user->isSuperAdmin()) {
            // No filtering
        }
        // Branch Admin sees tickets from leads in their branch
        elseif ($user->isBranchAdmin()) {
            $query->whereHas('lead', function ($q) {
                $q->where('branch_id', Auth::user()->branch_id);
            });
        } 
        // Employee sees only assigned tickets
        elseif ($user->isEmployee()) {
            $query->where('assigned_employee_id', $user->id);
        }

        // Search
        if ($request->search) {
            $query->where('ticket_number', 'like', '%' . $request->search . '%')
                ->orWhereHas('lead', function ($q) use ($request) {
                    $q->where('name', 'like', '%' . $request->search . '%');
                });
        }

        // Filter by status
        if ($request->status) {
            $query->where('status', $request->status);
        }

        $tickets = $query->paginate(15);

        return view('tickets.index', compact('tickets'));
    }

    public function create(Request $request): View
    {
        /** @var User $user */
        $user = Auth::user();

        $lead = $request->lead_id ? Lead::find($request->lead_id) : null;
        
        // Super Admin sees all finalized leads
        // Branch Admin sees only finalized leads in their branch
        if ($user->isSuperAdmin()) {
            $leads = Lead::where('status', 'finalized')->get();
        } else {
            $leads = Lead::where('status', 'finalized')
                ->where('branch_id', $user->branch_id)
                ->get();
        }

        if ($lead && !$leads->contains('id', $lead->id)) {
            $leads->prepend($lead);
        }

        // Super Admin sees all employees
        // Branch Admin sees only employees in their branch
        if ($user->isSuperAdmin()) {
            $employees = User::where('role', 'employee')->where('status', 'active')->get();
        } else {
            $employees = User::where('role', 'employee')
                ->where('branch_id', $user->branch_id)
                ->where('status', 'active')
                ->get();
        }

        return view('tickets.create', compact('lead', 'leads', 'employees'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'lead_id' => 'required|exists:leads,id',
            'assigned_employee_id' => 'required|exists:users,id',
            'survey_location' => 'required',
            'survey_date' => 'required|date',
            'remarks' => 'nullable',
        ]);

        // VALIDATION: Verify lead belongs to employee's branch
        $lead = Lead::find($validated['lead_id']);
        $employee = User::find($validated['assigned_employee_id']);
        $user = Auth::user();

        if ($lead->branch_id !== $employee->branch_id) {
            return redirect()->back()->with('error', 'Lead and employee must belong to the same branch.');
        }

        // VALIDATION: Branch admin can only assign to their branch
        if ($user->isBranchAdmin() && $lead->branch_id !== $user->branch_id) {
            return redirect()->back()->with('error', 'You can only create tickets for your branch.');
        }

        $validated['ticket_number'] = 'TKT-' . time();
        $validated['status'] = 'assigned';

        $ticket = Ticket::create($validated);
        ActivityLogService::logCreated($ticket);

        // Notify employee
        if ($employee) {
            NotificationService::notify(
                $employee, 
                'ticket_assigned', 
                'New Ticket Assigned', 
                'You have been assigned ticket ' . $ticket->ticket_number, 
                'Ticket', 
                $ticket->id,
                route('tickets.show', $ticket)
            );
        }

        return redirect()->route('tickets.show', $ticket)->with('success', 'Ticket created successfully.');
    }

    public function show(Ticket $ticket): View
    {
        $ticket->load('lead', 'assignedEmployee', 'documents', 'closingForm');
        return view('tickets.show', compact('ticket'));
    }

    public function edit(Ticket $ticket): View
    {
        /** @var User $user */
        $user = Auth::user();

        // Filter leads based on user role
        if ($user->isSuperAdmin()) {
            $leads = Lead::where('status', 'finalized')->get();
            $employees = User::where('role', 'employee')->where('status', 'active')->get();
        } else {
            $leads = Lead::where('status', 'finalized')
                ->where('branch_id', $user->branch_id)
                ->get();
            $employees = User::where('role', 'employee')
                ->where('branch_id', $user->branch_id)
                ->where('status', 'active')
                ->get();
        }

        return view('tickets.edit', compact('ticket', 'leads', 'employees'));
    }

    public function update(Request $request, Ticket $ticket): RedirectResponse
    {
        $validated = $request->validate([
            'survey_location' => 'required',
            'survey_date' => 'required|date',
            'remarks' => 'nullable',
            'progress_percentage' => 'required|numeric|min:0|max:100',
            'status' => 'required|in:assigned,in_progress,survey_running,verification,ready_for_closure,completed,cancelled',
        ]);

        $changes = $ticket->getChanges();
        $oldStatus = $ticket->status;

        $ticket->update($validated);

        if ($oldStatus !== 'ready_for_closure' && $validated['status'] === 'ready_for_closure') {
            NotificationService::notify(
                Auth::user(), 
                'ticket_updated', 
                'Ticket Ready for Closure', 
                'Ticket ' . $ticket->ticket_number . ' is ready for closure.', 
                'Ticket', 
                $ticket->id,
                route('tickets.show', $ticket)
            );
        }

        ActivityLogService::logUpdated($ticket, $changes);

        return redirect()->route('tickets.show', $ticket)->with('success', 'Ticket updated successfully.');
    }

    public function destroy(Ticket $ticket): RedirectResponse
    {
        ActivityLogService::logDeleted($ticket);
        $ticket->delete();

        return redirect()->route('tickets.index')->with('success', 'Ticket deleted successfully.');
    }
}
