<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Confirmation;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;

use App\Models\Followup;
use App\Models\Lead;
use App\Services\ActivityLogService;
use App\Services\LeadTimelineService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class FollowupController extends Controller
{
    public function __construct()
    {
        $this->middleware('employee');
        $this->authorizeResource(\App\Models\Followup::class);
    }

    public function index(Request $request): View
    {
        $query = Followup::query();
        /** @var User $user */
        $user = Auth::user();

        if ($user->isBranchAdmin()) {
            $query->whereHas('lead', function ($q) {
                $q->where('branch_id', Auth::user()->branch_id);
            });
        } elseif ($user->role === 'employee') {
            // CRITICAL: Employee sees followups for ONLY assigned leads
            $query->whereHas('lead', function ($q) {
                $q->where('assigned_employee_id', Auth::user()->id);
            });
        }

        // Filter by lead
        if ($request->lead_id) {
            $query->where('lead_id', $request->lead_id);
        }

        // Filter by status
        if ($request->status) {
            $query->where('status', $request->status);
        }

        // Filter by date
        if ($request->date) {
            $query->whereDate('followup_date', $request->date);
        }

        // Today's followups
        if ($request->today) {
            $query->whereDate('followup_date', today());
        }

        $followups = $query->orderBy('followup_date', 'asc')->paginate(15);
        $leads = Lead::where('status', '!=', 'closed')->get();

        return view('followups.index', compact('followups', 'leads'));
    }

    public function create(Request $request): View
    {
        /** @var User $user */
        $user = Auth::user();
        $lead = $request->lead_id ? Lead::find($request->lead_id) : null;

        // CRITICAL: Filter leads by user role
        if ($user->isSuperAdmin()) {
            $leads = Lead::where('status', '!=', 'closed')->get();
        } elseif ($user->isBranchAdmin()) {
            $leads = Lead::where('branch_id', $user->branch_id)->where('status', '!=', 'closed')->get();
        } else {
            // Employee sees only ASSIGNED leads
            $leads = Lead::where('assigned_employee_id', $user->id)->where('status', '!=', 'closed')->get();
        }

        return view('followups.create', compact('lead', 'leads'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'lead_id' => 'required|exists:leads,id',
            'followup_date' => 'required|date',
            'type' => 'required|in:call,whatsapp,meeting,site_visit,email',
            'notes' => 'nullable',
            'remarks' => 'nullable',
            'next_followup_date' => 'nullable|date',
            'status' => 'required|in:pending,completed,rescheduled',
        ]);

        // CRITICAL: Validate lead is accessible to user
        $lead = Lead::find($validated['lead_id']);
        $user = Auth::user();

        if (!$lead) {
            return redirect()->back()->withInput()->with('error', 'Lead not found.');
        }

        if ($user->isEmployee() && $lead->assigned_employee_id !== $user->id) {
            return redirect()->back()->withInput()->with('error', 'You cannot create followup for this lead.');
        }

        if ($user->isBranchAdmin() && $lead->branch_id !== $user->branch_id) {
            return redirect()->back()->withInput()->with('error', 'You cannot create followup for this lead.');
        }

        // Handle datetime-local input (extract time for followup_time if needed)
        if (isset($validated['followup_date'])) {
            $dateTime = Carbon::parse($validated['followup_date']);
            $validated['followup_date'] = $dateTime->toDateString();
            $validated['followup_time'] = $dateTime->toTimeString();
        }

        // CRITICAL: Set branch_id from lead
        $validated['branch_id'] = $lead->branch_id;
        $validated['created_by'] = Auth::id();

        $followup = Followup::create($validated);
        ActivityLogService::logCreated($followup);

        // to create confirmation
        Confirmation::create([
            'lead_id'              => $lead->id,
            'branch_id'            => $lead->branch_id,
            'assigned_employee_id' => $lead->assigned_employee_id ?? Auth::id(),
            'reminder_date'        => $dateTime,
            'reminder_type'        => $validated['type'],
            'notes'                => $validated['notes'] ?? 'New followup confirmation generated.',
            'status'               => 'pending',
        ]);

        // Log to lead timeline
        LeadTimelineService::logFollowupAdded(
            $lead,
            'Followup added',
            Auth::id()
        );

        // Send notifications for today's follow-up
        $lead = Lead::find($followup->lead_id);
        if ($lead) {
            $superAdmins = User::where('role', 'super_admin')->pluck('id')->toArray();
            foreach ($superAdmins as $adminId) {
                $user = User::find($adminId);
                if ($user) {
                    \App\Services\NotificationService::notify(
                        $user,
                        'followup_created',
                        'New Follow-up Scheduled',
                        "Follow-up scheduled for Lead: {$lead->name}",
                        'Lead',
                        $lead->id,
                        route('leads.show', $lead)
                    );
                }
            }

            if ($lead->branch_id) {
                \App\Services\NotificationService::notifyBranch(
                    $lead->branch_id,
                    'followup_created',
                    'New Follow-up Scheduled',
                    "Follow-up scheduled for Lead: {$lead->name}",
                    'Lead',
                    $lead->id,
                    route('leads.show', $lead)
                );
            }

            // Check if follow-up is today and send today's follow-up notification
            if (Carbon::parse($followup->followup_date)->isToday()) {
                foreach ($superAdmins as $adminId) {
                    $user = User::find($adminId);
                    if ($user) {
                        \App\Services\NotificationService::notify(
                            $user,
                            'followup_today',
                            "Today's Follow-up",
                            "Today's follow-up scheduled for Lead: {$lead->name}",
                            'Lead',
                            $lead->id,
                            route('leads.show', $lead)
                        );
                    }
                }

                if ($lead->branch_id) {
                    \App\Services\NotificationService::notifyBranch(
                        $lead->branch_id,
                        'followup_today',
                        "Today's Follow-up",
                        "Today's follow-up scheduled for Lead: {$lead->name}",
                        'Lead',
                        $lead->id,
                        route('leads.show', $lead)
                    );
                }
            }
        }

        // Redirect back to leads index if we came from there
        if (url()->previous() === route('leads.index')) {
            return redirect()->route('leads.index')->with('success', 'Follow-up added successfully.');
        }

        return redirect()->route('leads.show', $followup->lead_id)->with('success', 'Follow-up added successfully.');
    }

    public function edit(Followup $followup): View
    {
        $leads = Lead::where('status', '!=', 'closed')->get();
        return view('followups.edit', compact('followup', 'leads'));
    }

    public function update(Request $request, Followup $followup): RedirectResponse
    {
        $validated = $request->validate([
            'followup_date' => 'required|date',
            'type' => 'required|in:call,whatsapp,meeting,site_visit,email',
            'notes' => 'nullable',
            'remarks' => 'nullable',
            'next_followup_date' => 'nullable|date',
            'status' => 'required|in:pending,completed,rescheduled',
        ]);

        $oldStatus = $followup->status;
        $oldNextFollowupDate = $followup->next_followup_date;

        // Handle datetime-local input (extract time for followup_time if needed)
        if (isset($validated['followup_date'])) {
            $dateTime = Carbon::parse($validated['followup_date']);
            $validated['followup_date'] = $dateTime->toDateString();
            $validated['followup_time'] = $dateTime->toTimeString();
        }

        $followup->update($validated);
        $changes = $followup->getChanges();
        ActivityLogService::logUpdated($followup, $changes);

        // confirmation update
        if ($validated['status'] === 'rescheduled') {
            $lead = Lead::find($followup->lead_id);


            Confirmation::where('lead_id', $followup->lead_id)
                ->where('status', 'pending')
                ->update(['status' => 'cancelled']);


            Confirmation::create([
                'lead_id'              => $followup->lead_id,
                'branch_id'            => $lead->branch_id,
                'assigned_employee_id' => $lead->assigned_employee_id ?? Auth::id(),
                'reminder_date'        => Carbon::parse($validated['followup_date'] . ' ' . ($validated['followup_time'] ?? '00:00:00')),
                'reminder_type'        => $validated['type'],
                'notes'                => 'Rescheduled: ' . ($validated['notes'] ?? ''),
                'status'               => 'pending',
            ]);
        }

        // Log to lead timeline if status changed to completed
        if ($oldStatus !== 'completed' && $validated['status'] === 'completed') {
            LeadTimelineService::logFollowupAdded($lead, 'Followup completed', Auth::id());
        }

        // Send notifications for rescheduled follow-up
        if ($validated['status'] === 'rescheduled' || ($oldNextFollowupDate && $oldNextFollowupDate != $followup->next_followup_date)) {
            $lead = Lead::find($followup->lead_id);
            if ($lead) {
                $superAdmins = User::where('role', 'super_admin')->pluck('id')->toArray();
                foreach ($superAdmins as $adminId) {
                    $user = User::find($adminId);
                    if ($user) {
                        \App\Services\NotificationService::notify(
                            $user,
                            'followup_rescheduled',
                            'Follow-up Rescheduled',
                            "Follow-up rescheduled for Lead: {$lead->name}",
                            'Lead',
                            $lead->id,
                            route('leads.show', $lead)
                        );
                    }
                }

                if ($lead->branch_id) {
                    \App\Services\NotificationService::notifyBranch(
                        $lead->branch_id,
                        'followup_rescheduled',
                        'Follow-up Rescheduled',
                        "Follow-up rescheduled for Lead: {$lead->name}",
                        'Lead',
                        $lead->id,
                        route('leads.show', $lead)
                    );
                }
            }
        }

        // Redirect back to leads index if we came from there
        if (url()->previous() === route('leads.index')) {
            return redirect()->route('leads.index')->with('success', 'Follow-up updated successfully.');
        }

        return redirect()->route('leads.show', $followup->lead_id)->with('success', 'Follow-up updated successfully.');
    }

    public function show(Followup $followup): View
    {
        return view('followups.show', compact('followup'));
    }

    public function destroy(Followup $followup): RedirectResponse
    {
        $leadId = $followup->lead_id;
        ActivityLogService::logDeleted($followup);

        // Send notifications
        $lead = Lead::find($leadId);
        if ($lead) {
            $superAdmins = User::where('role', 'super_admin')->pluck('id')->toArray();
            foreach ($superAdmins as $adminId) {
                $user = User::find($adminId);
                if ($user) {
                    \App\Services\NotificationService::notify(
                        $user,
                        'followup_deleted',
                        'Follow-up Deleted',
                        "Follow-up deleted for Lead: {$lead->name}",
                        'Lead',
                        $lead->id,
                        route('leads.show', $lead)
                    );
                }
            }

            if ($lead->branch_id) {
                \App\Services\NotificationService::notifyBranch(
                    $lead->branch_id,
                    'followup_deleted',
                    'Follow-up Deleted',
                    "Follow-up deleted for Lead: {$lead->name}",
                    'Lead',
                    $lead->id,
                    route('leads.show', $lead)
                );
            }
        }

        $followup->delete();
        return redirect()->route('leads.show', $leadId)->with('success', 'Followup deleted successfully.');
    }
}
