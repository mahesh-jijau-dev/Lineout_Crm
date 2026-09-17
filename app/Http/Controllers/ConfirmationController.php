<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

use App\Models\Confirmation;
use App\Models\Lead;
use App\Services\ActivityLogService;
use App\Services\LeadTimelineService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Barryvdh\DomPDF\Facade\Pdf;


class ConfirmationController extends Controller
{
    public function __construct()
    {
        $this->middleware('branch_admin');
        $this->authorizeResource(\App\Models\Confirmation::class);
    }

    public function index(Request $request): View
    {
        $query = Confirmation::query();
        /** @var User $user */
        $user = Auth::user();

        if ($user->isBranchAdmin()) {
            $query->whereHas('lead', function ($q) {
                $q->where('branch_id', Auth::user()->branch_id);
            });
        } elseif ($user->isEmployee()) {
            // CRITICAL: Employee sees confirmations for ONLY assigned leads
            $query->whereHas('lead', function ($q) {
                $q->where('assigned_employee_id', Auth::user()->id);
            });
        }

        // Filter by status (default to pending and postponed if no status selected)
        $status = $request->status;
        if ($status) {
            $query->where('status', $status);
        } else {
            $query->whereIn('status', ['pending', 'postponed']);
        }

        // Date filter: default to today AND tomorrow if not specified
        $today = $request->today ?? '1';
        if ($today == '1') {
            $query->whereBetween('reminder_date', [
                now()->startOfDay(),
                now()->addDay(2)->endOfDay()
            ]);
        }

        $confirmations = $query->orderBy('reminder_date', 'asc')->paginate(15);

        return view('confirmations.index', compact('confirmations'));
    }

    public function show(Confirmation $confirmation): View
    {
        return view('confirmations.show', compact('confirmation'));
    }

    public function markAction(Request $request, Confirmation $confirmation): RedirectResponse|\Illuminate\Http\JsonResponse
    {
        $validated = $request->validate([
            'action' => 'required|in:call,whatsapp,confirmed,postponed,cancelled',
            'postponed_date' => 'nullable|date_format:Y-m-d H:i',
        ]);

        if ($validated['action'] === 'postponed') {
            $confirmation->update([
                'action' => 'postponed',
                'postponed_date' => $validated['postponed_date'],
                'status' => 'postponed',
                'reminder_date' => $validated['postponed_date'],
            ]);
        } else if ($validated['action'] === 'cancelled') {
            $confirmation->update([
                'action' => 'cancelled',
                'status' => 'cancelled',
            ]);
        } else {
            $status = $validated['action'] === 'confirmed' ? 'completed' : 'pending';
            $confirmation->update([
                'action' => $validated['action'],
                'status' => $status,
            ]);
        }

        ActivityLogService::logUpdated($confirmation, $validated);

        // Log to lead timeline when confirmation is completed/confirmed
        if ($validated['action'] === 'confirmed' || $validated['action'] === 'call' || $validated['action'] === 'whatsapp') {
            LeadTimelineService::logConfirmationAdded($confirmation->lead, Auth::id());
        }

        // Log to lead timeline
        if ($validated['action'] === 'confirmed') {
            LeadTimelineService::logConfirmationAdded($confirmation->lead, Auth::id());
        }

        // Send notifications
        $user = Auth::user();
        $actionText = ucfirst($validated['action']);
        $leadName = $confirmation->lead->name;

        if ($user->role === 'super_admin') {
            // Notify branch admins if super admin takes action
            if ($confirmation->lead->branch_id) {
                NotificationService::notifyBranch(
                    $confirmation->lead->branch_id,
                    'confirmation',
                    "Confirmation Action: {$actionText}",
                    "Confirmation for lead {$leadName} was {$actionText}",
                    'Confirmation',
                    $confirmation->id,
                    route('leads.show', $confirmation->lead)
                );
            }
        } else {
            // Notify super admin if branch admin/staff takes action
            $superAdmins = User::where('role', 'super_admin')->pluck('id')->toArray();
            NotificationService::notifyMultiple(
                $superAdmins,
                'confirmation',
                "Confirmation Action: {$actionText}",
                "Confirmation for lead {$leadName} was {$actionText}",
                'Confirmation',
                $confirmation->id,
                route('leads.show', $confirmation->lead)
            );
        }

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Confirmation action recorded.']);
        }

        return redirect()->back()->with('success', 'Confirmation action recorded.');
    }

    public function destroy(Confirmation $confirmation): RedirectResponse
    {
        ActivityLogService::logDeleted($confirmation);
        $confirmation->delete();
        return redirect()->back()->with('success', 'Confirmation deleted successfully.');
    }

    public function downloadPdf(Request $request)
    {
        $query = Confirmation::query();
        /** @var User $user */
        $user = Auth::user();

        // 1. Role-based Security Filter: Restrict data visibility based on user role
        if ($user->isBranchAdmin()) {
            // Branch Admin can only see confirmations belonging to their specific branch
            $query->whereHas('lead', function ($q) {
                $q->where('branch_id', Auth::user()->branch_id);
            });
        } elseif ($user->isEmployee()) {
            // CRITICAL: Employees can only see confirmations for leads directly assigned to them
            $query->whereHas('lead', function ($q) {
                $q->where('assigned_employee_id', Auth::user()->id);
            });
        }

        // 2. Status Filter: Filter by selected status or default to pending/postponed
        $status = $request->status;
        if ($status) {
            $query->where('status', $status);
        } else {
            $query->whereIn('status', ['pending', 'postponed']);
        }

        // 3. Date Filter Fix: Capture all follow-ups from today's start till tomorrow's end
        $today = $request->today ?? '1';
        if ($today == '1') {
            $query->whereBetween('reminder_date', [
                now()->startOfDay(),       // Today 00:00:00
                now()->addDay()->endOfDay() // Tomorrow 23:59:59
            ]);
        }

        // Fetch the filtered confirmations ordered by reminder date
        $confirmations = $query->orderBy('reminder_date', 'asc')->get();

        // Load the PDF view and pass the confirmations data
        $pdf = Pdf::loadView('confirmations.pdf', compact('confirmations'));

        // Download the generated PDF file
        return $pdf->download('confirmations.pdf');
    }

    public function getPendingCount(): \Illuminate\Http\JsonResponse
    {
        $query = Confirmation::query();
        /** @var User $user */
        $user = Auth::user();

        if ($user->isBranchAdmin()) {
            $query->whereHas('lead', function ($q) {
                $q->where('branch_id', Auth::user()->branch_id);
            });
        } elseif ($user->isEmployee()) {
            $query->whereHas('lead', function ($q) {
                $q->where('assigned_employee_id', Auth::user()->id);
            });
        }

        $pendingCount = $query->whereIn('status', ['pending', 'postponed'])->count();

        return response()->json([
            'pending_count' => $pendingCount
        ]);
    }
}
