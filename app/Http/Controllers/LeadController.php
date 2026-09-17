<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

use App\Models\Lead;
use App\Models\Branch;
use App\Services\ActivityLogService;
use App\Services\LeadTimelineService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class LeadController extends Controller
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

        // CRITICAL FIX: Proper role-based filtering
        if ($user->isBranchAdmin()) {
            // Branch Admin sees all leads in their branch
            $query->where('branch_id', $user->branch_id);
        } elseif ($user->isEmployee()) {
            // CRITICAL: Employee sees ONLY assigned leads (not all branch leads)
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
        $branches = $user->isSuperAdmin() ? Branch::where('status', 'active')->get() : collect([$user->branch]);
        // CRITICAL FIX: Filter employees by branch (not all system employees)
        if ($user->isSuperAdmin()) {
            $employees = User::where('role', 'employee')->where('status', 'active')->get();
        } else {
            $employees = User::where('branch_id', $user->branch_id)
                ->where('role', 'employee')
                ->where('status', 'active')
                ->get();
        }

        return view('leads.create', compact('branches', 'employees'));
    }

    // public function store(Request $request): RedirectResponse
    // {
    //     try {
    //         $validated = $request->validate([
    //             'name' => 'required',
    //             'mobile_number' => 'required',
    //             'alternate_number' => 'nullable',
    //             'email' => 'nullable|email',
    //             'address' => 'required',
    //             'referral_source' => 'required|in:reference,website,google_ads,facebook,instagram,walk_in,other',
    //             'priority' => 'required|in:low,medium,high',
    //             'notes' => 'nullable',
    //             'branch_id' => 'required|exists:branches,id',
    //             'assigned_employee_id' => 'nullable|exists:users,id',
    //         ]);

    //         // CRITICAL FIX: Validate employee belongs to the same branch
    //         if ($validated['assigned_employee_id']) {
    //             $assignedEmployee = User::find($validated['assigned_employee_id']);
    //             if (!$assignedEmployee || $assignedEmployee->branch_id !== $validated['branch_id']) {
    //                 return redirect()->back()->withInput()->with('error', 'Selected employee does not belong to the selected branch.');
    //             }
    //         }

    //         $validated['lead_number'] = 'LEAD-' . time();
    //         $validated['created_by'] = Auth::id();

    //         $lead = Lead::create($validated);
    //         ActivityLogService::logCreated($lead);

    //         // Log to lead timeline
    //         LeadTimelineService::logCreated($lead, Auth::user());

    //         // Send notifications
    //         // 1. Notify assigned employee
    //         if ($validated['assigned_employee_id']) {
    //             $user = User::find($validated['assigned_employee_id']);
    //             if ($user) {
    //                 NotificationService::notify(
    //                     $user, 
    //                     'lead_assigned', 
    //                     'New Lead Assigned', 
    //                     'You have been assigned a new lead: ' . $lead->name, 
    //                     'Lead', 
    //                     $lead->id,
    //                     route('leads.show', $lead)
    //                 );
    //             }
    //         }
    //         // 2. Notify branch admins
    //         NotificationService::notifyBranch(
    //             $lead->branch_id,
    //             'lead_created',
    //             'New Lead Created',
    //             'A new lead has been created: ' . $lead->name,
    //             'Lead',
    //             $lead->id,
    //             route('leads.show', $lead)
    //         );
    //         // 3. Notify super admins
    //         $superAdmins = User::where('role', 'super_admin')->pluck('id')->toArray();
    //         NotificationService::notifyMultiple(
    //             $superAdmins,
    //             'lead_created',
    //             'New Lead Created',
    //             'A new lead has been created: ' . $lead->name,
    //             'Lead',
    //             $lead->id,
    //             route('leads.show', $lead)
    //         );

    //         return redirect()->route('leads.show', $lead)->with('success', 'Lead created successfully.');
    //     } catch (\Exception $e) {
    //         report($e);
    //         return redirect()->back()->withInput()->with('error', 'Failed to create lead: ' . $e->getMessage());
    //     }
    // }

    public function store(Request $request): RedirectResponse
    {
        try {
            /** @var User $user */
            $user = Auth::user();

            $rules = [
                'name' => 'required',
                'mobile_number' => 'required',
                'alternate_number' => 'nullable',
                'email' => 'nullable|email',
                'address' => 'required',
                'referral_source' => 'required|in:reference,website,google_ads,facebook,instagram,walk_in,other',
                'priority' => 'required|in:low,medium,high',
                'notes' => 'nullable',
                'assigned_employee_id' => 'nullable|exists:users,id',
            ];

            // Only Super Admin selects branch
            if ($user->isSuperAdmin()) {
                $rules['branch_id'] = 'required|exists:branches,id';
            }

            $validated = $request->validate($rules);

            // Auto assign branch for Branch Admin
            if (!$user->isSuperAdmin()) {
                $validated['branch_id'] = $user->branch_id;
            }

            // Validate employee belongs to selected branch
            if (!empty($validated['assigned_employee_id'])) {
                $assignedEmployee = User::find($validated['assigned_employee_id']);

                if (
                    !$assignedEmployee ||
                    $assignedEmployee->branch_id != $validated['branch_id']
                ) {
                    return redirect()
                        ->back()
                        ->withInput()
                        ->with('error', 'Selected employee does not belong to the selected branch.');
                }
            }

            $validated['lead_number'] = 'LEAD-' . time();
            $validated['created_by'] = $user->id;

            $lead = Lead::create($validated);

            ActivityLogService::logCreated($lead);
            // LeadTimelineService::logCreated($lead, $user);
            LeadTimelineService::logCreated($lead, Auth::id());

            // Notify assigned employee
            if (!empty($validated['assigned_employee_id'])) {
                $assignedUser = User::find($validated['assigned_employee_id']);

                if ($assignedUser) {
                    NotificationService::notify(
                        $assignedUser,
                        'lead_assigned',
                        'New Lead Assigned',
                        'You have been assigned a new lead: ' . $lead->name,
                        'Lead',
                        $lead->id,
                        route('leads.show', $lead)
                    );
                }
            }

            // Notify branch admins
            NotificationService::notifyBranch(
                $lead->branch_id,
                'lead_created',
                'New Lead Created',
                'A new lead has been created: ' . $lead->name,
                'Lead',
                $lead->id,
                route('leads.show', $lead)
            );

            // Notify super admins
            $superAdmins = User::where('role', 'super_admin')
                ->pluck('id')
                ->toArray();

            NotificationService::notifyMultiple(
                $superAdmins,
                'lead_created',
                'New Lead Created',
                'A new lead has been created: ' . $lead->name,
                'Lead',
                $lead->id,
                route('leads.show', $lead)
            );

            return redirect()
                ->route('leads.show', $lead)
                ->with('success', 'Lead created successfully.');
        } catch (\Exception $e) {
            report($e);

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Failed to create lead: ' . $e->getMessage());
        }
    }

    public function show(Lead $lead): View
    {
        $lead->load('followups', 'confirmations', 'tickets', 'account', 'timelines');
        return view('leads.show', compact('lead'));
    }

    public function edit(Lead $lead): View
    {
        /** @var User $user */
        $user = Auth::user();
        $branches = $user->isSuperAdmin() ? Branch::where('status', 'active')->get() : collect([$user->branch]);
        // CRITICAL FIX: Filter employees by branch
        if ($user->isSuperAdmin()) {
            $employees = User::where('role', 'employee')->where('status', 'active')->get();
        } else {
            $employees = User::where('branch_id', $user->branch_id)
                ->where('role', 'employee')
                ->where('status', 'active')
                ->get();
        }

        return view('leads.edit', compact('lead', 'branches', 'employees'));
    }

    // public function update(Request $request, Lead $lead): RedirectResponse
    // {
    //     try {
    //         $validated = $request->validate([
    //             'name' => 'required',
    //             'mobile_number' => 'required',
    //             'alternate_number' => 'nullable',
    //             'email' => 'nullable|email',
    //             'address' => 'required',
    //             'referral_source' => 'required|in:reference,website,google_ads,facebook,instagram,walk_in,other',
    //             'priority' => 'required|in:low,medium,high',
    //             'notes' => 'nullable',
    //             'branch_id' => 'required|exists:branches,id',
    //             'assigned_employee_id' => 'nullable|exists:users,id',
    //             'status' => 'required|in:new,contacted,followup,interested,finalized,converted,closed,cancelled',
    //         ]);

    //         // CRITICAL FIX: Validate employee belongs to the same branch
    //         if ($validated['assigned_employee_id']) {
    //             $assignedEmployee = User::find($validated['assigned_employee_id']);
    //             if (!$assignedEmployee || $assignedEmployee->branch_id !== $validated['branch_id']) {
    //                 return redirect()->back()->withInput()->with('error', 'Selected employee does not belong to the selected branch.');
    //             }
    //         }

    //         // Check if status changed to finalized and create confirmation
    //         $oldStatus = $lead->status;
    //         $oldAssignedId = $lead->assigned_employee_id;

    //         $lead->update($validated);
    //         $changes = $lead->getChanges();

    //         // Log status change to timeline if status changed
    //         if ($oldStatus !== $validated['status']) {
    //             LeadTimelineService::logUpdated($lead, Auth::user(), $oldStatus, $validated['status']);
    //         }

    //         // Log finalized action if status changed to finalized
    //         if ($oldStatus !== 'finalized' && $validated['status'] === 'finalized') {
    //             LeadTimelineService::logFinalized($lead, Auth::user());
    //             // Create confirmation reminder
    //             if ($validated['assigned_employee_id']) {
    //                 \App\Models\Confirmation::create([
    //                     'lead_id' => $lead->id,
    //                     'assigned_employee_id' => $validated['assigned_employee_id'],
    //                     'reminder_date' => now()->addDay(),
    //                     'reminder_type' => 'call',
    //                     'status' => 'pending',
    //                 ]);
    //             }
    //         } elseif ($oldStatus === 'finalized' && $validated['status'] !== 'finalized') {
    //             // If reverting from finalized, just log update
    //         } else {
    //             // Create confirmation reminder if newly finalized
    //             if ($oldStatus !== 'finalized' && $validated['status'] === 'finalized') {
    //                 if ($validated['assigned_employee_id']) {
    //                     \App\Models\Confirmation::create([
    //                         'lead_id' => $lead->id,
    //                         'assigned_employee_id' => $validated['assigned_employee_id'],
    //                         'reminder_date' => now()->addDay(),
    //                         'reminder_type' => 'call',
    //                         'status' => 'pending',
    //                     ]);
    //                 }
    //             }
    //         }

    //         ActivityLogService::logUpdated($lead, $changes);

    //         // Send notifications
    //         if (count($changes) > 0) {
    //             // 1. If assigned employee changed, notify new employee
    //             if ($oldAssignedId != $validated['assigned_employee_id'] && $validated['assigned_employee_id']) {
    //                 $user = User::find($validated['assigned_employee_id']);
    //                 if ($user) {
    //                     NotificationService::notify(
    //                         $user,
    //                         'lead_assigned',
    //                         'Lead Assigned',
    //                         'You have been assigned a lead: ' . $lead->name,
    //                         'Lead',
    //                         $lead->id,
    //                         route('leads.show', $lead)
    //                     );
    //                 }
    //             }
    //             // 2. Notify branch admins
    //             NotificationService::notifyBranch(
    //                 $lead->branch_id,
    //                 'lead_updated',
    //                 'Lead Updated',
    //                 'Lead has been updated: ' . $lead->name,
    //                 'Lead',
    //                 $lead->id,
    //                 route('leads.show', $lead)
    //             );
    //             // 3. Notify super admins
    //             $superAdmins = User::where('role', 'super_admin')->pluck('id')->toArray();
    //             NotificationService::notifyMultiple(
    //                 $superAdmins,
    //                 'lead_updated',
    //                 'Lead Updated',
    //                 'Lead has been updated: ' . $lead->name,
    //                 'Lead',
    //                 $lead->id,
    //                 route('leads.show', $lead)
    //             );
    //         }

    //         return redirect()->route('leads.show', $lead)->with('success', 'Lead updated successfully.');
    //     } catch (\Exception $e) {
    //         report($e);
    //         return redirect()->back()->withInput()->with('error', 'Failed to update lead: ' . $e->getMessage());
    //     }
    // }

    public function update(Request $request, Lead $lead): RedirectResponse
    {
        try {
            /** @var User $user */
            $user = Auth::user();

            $rules = [
                'name' => 'required',
                'mobile_number' => 'required',
                'alternate_number' => 'nullable',
                'email' => 'nullable|email',
                'address' => 'required',
                'referral_source' => 'required|in:reference,website,google_ads,facebook,instagram,walk_in,other',
                'priority' => 'required|in:low,medium,high',
                'notes' => 'nullable',
                'assigned_employee_id' => 'nullable|exists:users,id',
                'status' => 'required|in:new,contacted,followup,interested,finalized,converted,closed,cancelled',
            ];

            if ($user->isSuperAdmin()) {
                $rules['branch_id'] = 'required|exists:branches,id';
            }

            $validated = $request->validate($rules);

            // Auto assign branch for Branch Admin
            if (!$user->isSuperAdmin()) {
                $validated['branch_id'] = $user->branch_id;
            }

            // Validate employee belongs to selected branch
            if (!empty($validated['assigned_employee_id'])) {
                $assignedEmployee = User::find($validated['assigned_employee_id']);

                if (
                    !$assignedEmployee ||
                    $assignedEmployee->branch_id != $validated['branch_id']
                ) {
                    return redirect()
                        ->back()
                        ->withInput()
                        ->with('error', 'Selected employee does not belong to the selected branch.');
                }
            }

            $oldStatus = $lead->status;
            $oldAssignedId = $lead->assigned_employee_id;

            $lead->update($validated);

            $changes = $lead->getChanges();

            if ($oldStatus !== $validated['status']) {
                LeadTimelineService::logUpdated(
                    $lead,
                    ['status' => $validated['status']],
                    $user->id
                );
            }

            ActivityLogService::logUpdated($lead, $changes);

            return redirect()
                ->route('leads.show', $lead)
                ->with('success', 'Lead updated successfully.');
        } catch (\Exception $e) {
            report($e);

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Failed to update lead: ' . $e->getMessage());
        }
    }

    //delete lead
    public function destroy(Lead $lead): RedirectResponse
    {
        try {
            ActivityLogService::logDeleted($lead);
            $lead->delete();

            // Send notifications
            NotificationService::notifyBranch(
                $lead->branch_id,
                'lead_deleted',
                'Lead Deleted',
                'Lead has been deleted: ' . $lead->name,
                'Lead',
                $lead->id
            );

            $superAdmins = User::where('role', 'super_admin')->pluck('id')->toArray();
            NotificationService::notifyMultiple(
                $superAdmins,
                'lead_deleted',
                'Lead Deleted',
                'Lead has been deleted: ' . $lead->name,
                'Lead',
                $lead->id
            );

            return redirect()->route('leads.index')->with('success', 'Lead deleted successfully.');
        } catch (\Exception $e) {
            report($e);
            return redirect()->back()->with('error', 'Failed to delete lead: ' . $e->getMessage());
        }
    }
}
