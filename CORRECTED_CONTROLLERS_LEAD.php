<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

use App\Models\Lead;
use App\Models\Branch;
use App\Services\ActivityLogService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class LeadControllerCorrected extends Controller
{
    public function __construct()
    {
        $this->middleware('employee');
        $this->authorizeResource(Lead::class);
    }

    public function index(Request $request): View
    {
        $query = Lead::query();
        /** @var User $user */
        $user = Auth::user();

        // Super Admin sees all leads
        if ($user->isSuperAdmin()) {
            // No branch filtering
        } 
        // Branch Admin sees only leads in their branch
        elseif ($user->isBranchAdmin()) {
            $query->where('branch_id', $user->branch_id);
        } 
        // Employee sees only assigned leads
        elseif ($user->isEmployee()) {
            $query->where('assigned_employee_id', $user->id);
        }

        // Search
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('mobile_number', 'like', '%' . $request->search . '%')
                    ->orWhere('email', 'like', '%' . $request->search . '%')
                    ->orWhere('lead_number', 'like', '%' . $request->search . '%');
            });
        }

        // Filters
        if ($request->status) {
            $query->where('status', $request->status);
        }
        if ($request->priority) {
            $query->where('priority', $request->priority);
        }
        if ($request->source) {
            $query->where('referral_source', $request->source);
        }

        // Sort
        $sortBy = $request->sort_by ?? 'created_at';
        $sortDir = $request->sort_dir ?? 'desc';
        $query->orderBy($sortBy, $sortDir);

        $leads = $query->with(['latestFollowup', 'followups'])->paginate(15);

        // Convert to array for safe JSON serialization
        $leadsArray = $leads->map(function ($lead) {
            $leadArray = $lead->toArray();
            $leadArray['followups'] = $lead->followups->map(function ($followup) {
                return $followup->toArray();
            })->toArray();
            return $leadArray;
        })->keyBy('id')->toArray();

        return view('leads.index', compact('leads', 'leadsArray'));
    }

    public function create(): View
    {
        /** @var User $user */
        $user = Auth::user();
        
        // Super Admin can assign to any branch
        $branches = $user->isSuperAdmin() ? Branch::where('status', 'active')->get() : collect([$user->branch]);
        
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

        return view('leads.create', compact('branches', 'employees'));
    }

    public function store(Request $request): RedirectResponse
    {
        try {
            $validated = $request->validate([
                'name' => 'required',
                'mobile_number' => 'required',
                'alternate_number' => 'nullable',
                'email' => 'nullable|email',
                'address' => 'required',
                'referral_source' => 'required|in:reference,website,google_ads,facebook,instagram,walk_in,other',
                'priority' => 'required|in:low,medium,high',
                'notes' => 'nullable',
                'branch_id' => 'required|exists:branches,id',
                'assigned_employee_id' => 'nullable|exists:users,id',
            ]);

            // Validate that assigned employee belongs to the branch
            if ($validated['assigned_employee_id']) {
                $employee = User::find($validated['assigned_employee_id']);
                if ($employee->branch_id !== $validated['branch_id']) {
                    return redirect()->back()->with('error', 'Selected employee does not belong to the selected branch.');
                }
            }

            // Validate that branch admin can only create for their branch
            $user = Auth::user();
            if ($user->isBranchAdmin() && $validated['branch_id'] !== $user->branch_id) {
                return redirect()->back()->with('error', 'You can only create leads for your own branch.');
            }

            $validated['lead_number'] = 'LEAD-' . time();
            $validated['created_by'] = Auth::id();

            $lead = Lead::create($validated);
            ActivityLogService::logCreated($lead);

            // Send notifications
            if ($validated['assigned_employee_id']) {
                $user = User::find($validated['assigned_employee_id']);
                if ($user) {
                    NotificationService::notify(
                        $user, 
                        'lead_assigned', 
                        'New Lead Assigned', 
                        'You have been assigned a new lead: ' . $lead->name, 
                        'Lead', 
                        $lead->id,
                        route('leads.show', $lead)
                    );
                }
            }

            NotificationService::notifyBranch(
                $lead->branch_id,
                'lead_created',
                'New Lead Created',
                'A new lead has been created: ' . $lead->name,
                'Lead',
                $lead->id,
                route('leads.show', $lead)
            );

            $superAdmins = User::where('role', 'super_admin')->pluck('id')->toArray();
            NotificationService::notifyMultiple(
                $superAdmins,
                'lead_created',
                'New Lead Created',
                'A new lead has been created: ' . $lead->name,
                'Lead',
                $lead->id,
                route('leads.show', $lead)
            );

            return redirect()->route('leads.show', $lead)->with('success', 'Lead created successfully.');
        } catch (\Exception $e) {
            report($e);
            return redirect()->back()->withInput()->with('error', 'Failed to create lead: ' . $e->getMessage());
        }
    }

    public function show(Lead $lead): View
    {
        $lead->load('branch', 'assignedEmployee', 'followups', 'confirmations', 'tickets');
        return view('leads.show', compact('lead'));
    }

    public function edit(Lead $lead): View
    {
        /** @var User $user */
        $user = Auth::user();

        $branches = $user->isSuperAdmin() ? Branch::where('status', 'active')->get() : collect([$user->branch]);
        
        if ($user->isSuperAdmin()) {
            $employees = User::where('role', 'employee')->where('status', 'active')->get();
        } else {
            $employees = User::where('role', 'employee')
                ->where('branch_id', $user->branch_id)
                ->where('status', 'active')
                ->get();
        }

        return view('leads.edit', compact('lead', 'branches', 'employees'));
    }

    public function update(Request $request, Lead $lead): RedirectResponse
    {
        try {
            $validated = $request->validate([
                'name' => 'required',
                'mobile_number' => 'required',
                'alternate_number' => 'nullable',
                'email' => 'nullable|email',
                'address' => 'required',
                'referral_source' => 'required|in:reference,website,google_ads,facebook,instagram,walk_in,other',
                'priority' => 'required|in:low,medium,high',
                'notes' => 'nullable',
                'branch_id' => 'required|exists:branches,id',
                'assigned_employee_id' => 'nullable|exists:users,id',
                'status' => 'required|in:new,contacted,followup,interested,finalized,converted,closed,cancelled',
            ]);

            // Validate that assigned employee belongs to the branch
            if ($validated['assigned_employee_id']) {
                $employee = User::find($validated['assigned_employee_id']);
                if ($employee->branch_id !== $validated['branch_id']) {
                    return redirect()->back()->with('error', 'Selected employee does not belong to the selected branch.');
                }
            }

            $changes = $lead->getChanges();
            $lead->update($validated);
            ActivityLogService::logUpdated($lead, $changes);

            return redirect()->route('leads.show', $lead)->with('success', 'Lead updated successfully.');
        } catch (\Exception $e) {
            report($e);
            return redirect()->back()->withInput()->with('error', 'Failed to update lead: ' . $e->getMessage());
        }
    }

    public function destroy(Lead $lead): RedirectResponse
    {
        ActivityLogService::logDeleted($lead);
        $lead->delete();

        return redirect()->route('leads.index')->with('success', 'Lead deleted successfully.');
    }
}
