<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Ticket;
use Illuminate\Support\Facades\Auth;

use App\Models\WhatsappPendingReminder;
use App\Models\Lead;
use App\Models\Account;
use App\Models\TicketClosingForm;
use App\Models\Collection;
use App\Models\Confirmation;
use App\Models\SurveyDocument;
use App\Services\ActivityLogService;
use App\Services\FinancialService;
use App\Services\NotificationService;
use App\Services\TicketStatusLogService;
use App\Services\LeadTimelineService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;


class TicketController extends \App\Http\Controllers\Controller
{
    public function __construct()
    {
        $this->middleware('employee');
        $this->authorizeResource(Ticket::class);
    }

    public function index(Request $request): View
    {
        $query = Ticket::query()->with(['lead', 'assignedEmployee']);
        /** @var User $user */
        $user = Auth::user();

        if ($user->isBranchAdmin()) {
            $query->whereHas('lead', function ($q) {
                $q->where('branch_id', Auth::user()->branch_id);
            });
        } elseif ($user->isEmployee()) {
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

        // Filter by from date
        if ($request->from_date) {
            $query->whereDate('survey_date', '>=', $request->from_date);
        }

        // Filter by to date
        if ($request->to_date) {
            $query->whereDate('survey_date', '<=', $request->to_date);
        }

        // Sort by created at latest
        $query->orderBy('created_at', 'desc');

        $tickets = $query->paginate(15);
        // dd($tickets);
        return view('tickets.index', compact('tickets'));
    }

    public function create(Request $request): View
    {
        /** @var User $user */
        $user = Auth::user();

        $lead = $request->lead_id ? Lead::find($request->lead_id) : null;

        // CRITICAL FIX: Filter leads by branch
        if ($user->isSuperAdmin()) {
            $leads = Lead::where('status', 'finalized')->get();
        } else {
            $leads = Lead::where('branch_id', $user->branch_id)
                ->where('status', 'finalized')
                ->get();
        }

        if ($lead && !$leads->contains('id', $lead->id)) {
            $leads->prepend($lead);
        }

        // CRITICAL FIX: Filter employees by branch
        if ($user->isSuperAdmin()) {
            $employees = User::where('role', 'employee')->where('status', 'active')->get();
        } else {
            $employees = User::where('branch_id', $user->branch_id)
                ->where('role', 'employee')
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
            'collection_amount' => 'nullable|numeric|min:0',
        ]);

        // CRITICAL FIX: Validate lead and employee belong to the same branch
        $lead = Lead::find($validated['lead_id']);
        $employee = User::find($validated['assigned_employee_id']);

        if (!$lead || !$employee) {
            return redirect()->back()->withInput()->with('error', 'Invalid lead or employee.');
        }

        if ($lead->branch_id !== $employee->branch_id) {
            return redirect()->back()->withInput()->with('error', 'Lead and employee do not belong to the same branch.');
        }

        $validated['ticket_number'] = 'TKT-' . time();
        $validated['status'] = 'assigned';

        $financialService = app(FinancialService::class);

        $surveyAmount = (float) ($validated['collection_amount'] ?? 0);
        $financials = $financialService->calculateTicketFinancials($surveyAmount, 0);

        $validated['survey_amount'] = $financials['survey_amount'];
        $validated['paid_amount'] = $financials['paid_amount'];
        $validated['remaining_amount'] = $financials['remaining_amount'];
        $validated['payment_status'] = $financials['payment_status'];

        // Ensure collection_amount_paid is initialised
        if (!isset($validated['collection_amount'])) {
            $validated['collection_amount'] = null;
        }
        $validated['collection_amount_paid'] = 0;

        $ticket = Ticket::create($validated);
        ActivityLogService::logCreated($ticket);

        //Create an automatic entry in the confirmations table for the Survey Date
        Confirmation::create([
            'lead_id'              => $lead->id,
            'branch_id'            => $lead->branch_id,
            'assigned_employee_id' => $validated['assigned_employee_id'],
            'reminder_date'        => \Carbon\Carbon::parse($validated['survey_date']), // Set to survey date
            'reminder_type'        => 'call', // Default to call for confirmation
            'notes'                => "Automated Survey Confirmation for Ticket: {$ticket->ticket_number}. Location: {$validated['survey_location']}.",
            'status'               => 'pending',
        ]);

        // Log to lead timeline
        LeadTimelineService::logTicketCreated(
            $lead,
            $ticket->ticket_number,
            Auth::id()
        );

        // Log initial status to ticket_status_logs
        TicketStatusLogService::logStatusChange(
            $ticket,
            null,
            'assigned',
            'Ticket created',
            Auth::id()
        );

        // Notify employee
        $user = User::find($validated['assigned_employee_id']);

        if ($user) {
            NotificationService::notify(
                $user,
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
        $ticket->load(['lead', 'assignedEmployee', 'documents', 'closingForm.supervisor', 'closingForm.assistant', 'statusLogs', 'invoice']);
        $previousFinalizedDocuments = $ticket->lead->previousFinalizedDocuments($ticket->id);
        $previousSiteLocation = $ticket->lead->lastSiteLocation($ticket->id);
        return view('tickets.show', compact('ticket', 'previousFinalizedDocuments', 'previousSiteLocation'));
    }

    public function edit(Ticket $ticket): View
    {
        $employees = User::where('role', 'employee')
            ->where('status', 'active')
            ->where('branch_id', $ticket->lead->branch_id)
            ->get();

        return view('tickets.edit', compact('ticket', 'employees'));
    }

    public function update(Request $request, Ticket $ticket): RedirectResponse
    {
        $validated = $request->validate([
            'assigned_employee_id' => [
                'required',
                Rule::exists('users', 'id')->where(function ($query) use ($ticket) {
                    $query->where('role', 'employee')
                        ->where('status', 'active')
                        ->where('branch_id', $ticket->lead->branch_id);
                }),
            ],
            'survey_location' => 'required',
            'survey_date' => 'required|date',
            'remarks' => 'nullable',
            'progress_percentage' => 'required|numeric|min:0|max:100',
            'status' => 'required|in:assigned,in_progress,survey_running,verification,ready_for_closure,completed,cancelled',
            'collection_amount' => 'nullable|numeric|min:0',
        ]);

        $oldStatus = $ticket->status;
        $oldSurveyDate = $ticket->survey_date;
        $oldAssignedEmployeeId = $ticket->assigned_employee_id;

        // Only allow collection_amount changes by Super Admin or Branch Admin
        if (isset($validated['collection_amount'])) {
            /** @var User $user */
            $user = Auth::user();
            if (!($user->isSuperAdmin() || $user->isBranchAdmin())) {
                unset($validated['collection_amount']);
            }
        }

        $financialService = app(FinancialService::class);

        $ticket->update($validated);
        // If collection_amount was updated, sync to ticket financials
        if (isset($validated['collection_amount'])) {
            $financials = $financialService->calculateTicketFinancials((float) $validated['collection_amount'], (float) ($ticket->paid_amount ?? 0));
            $ticket->update([
                'survey_amount' => $financials['survey_amount'],
                'paid_amount' => $financials['paid_amount'],
                'remaining_amount' => $financials['remaining_amount'],
                'payment_status' => $financials['payment_status'],
            ]);
        }
        $changes = $ticket->getChanges();

        //If survey date is updated, reschedule the pending confirmation
        if ($oldSurveyDate != $validated['survey_date']) {
            Confirmation::where('lead_id', $ticket->lead_id)
                ->where('status', 'pending')
                ->where('notes', 'like', '%Automated Survey Confirmation%')
                ->update([
                    'reminder_date' => \Carbon\Carbon::parse($validated['survey_date']),
                    'notes' => "Automated Survey Confirmation (Rescheduled) for Ticket: {$ticket->ticket_number}."
                ]);
        }

        // If status changed to ready for closure or completed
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

        if ((int) $oldAssignedEmployeeId !== (int) $validated['assigned_employee_id']) {
            Confirmation::where('lead_id', $ticket->lead_id)
                ->where('status', 'pending')
                ->where('notes', 'like', '%Ticket: ' . $ticket->ticket_number . '%')
                ->update(['assigned_employee_id' => $validated['assigned_employee_id']]);

            $assignedEmployee = User::findOrFail($validated['assigned_employee_id']);
            NotificationService::notify(
                $assignedEmployee,
                'ticket_assigned',
                'Ticket Assigned to You',
                'You have been assigned ticket ' . $ticket->ticket_number,
                'Ticket',
                $ticket->id,
                route('tickets.show', $ticket)
            );
        }

        return redirect()->route('tickets.show', $ticket)->with('success', 'Ticket updated successfully.');
    }

    public function kanban(Request $request): View
    {
        /** @var User $user */
        $user = Auth::user();
        $statuses = ['assigned', 'in_progress', 'survey_running', 'verification', 'ready_for_closure', 'completed'];
        $kanban = [];

        foreach ($statuses as $status) {
            $query = Ticket::query()->where('status', $status);

            if ($user->isBranchAdmin()) {
                $query->whereHas('lead', function ($q) {
                    $q->where('branch_id', Auth::user()->branch_id);
                });
            } elseif ($user->isEmployee()) {
                $query->where('assigned_employee_id', $user->id);
            }

            $kanban[$status] = $query->with(['lead', 'assignedEmployee'])->get();
        }

        return view('tickets.kanban', compact('kanban'));
    }

    public function updateStatus(Request $request, Ticket $ticket): RedirectResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:assigned,in_progress,survey_running,verification,ready_for_closure,completed,cancelled',
        ]);

        $oldStatus = $ticket->status;
        $newStatus = $validated['status'];

        $ticket->update($validated);

        // Log the status change in ticket_status_logs
        TicketStatusLogService::logStatusChange(
            $ticket,
            $oldStatus,
            $newStatus,
            'Status updated',
            Auth::id()
        );

        // Log to activity log
        ActivityLogService::logUpdated($ticket, ['status' => $newStatus]);

        // Log to lead timeline
        LeadTimelineService::logTicketStatusChanged(
            $ticket->lead,
            $ticket->ticket_number,
            $oldStatus,
            $newStatus,
            Auth::id()
        );

        // return response()->json(['success' => true, 'message' => 'Ticket status updated.']);
        return redirect()
            ->route('tickets.show', $ticket)
            ->with('success', 'Ticket status updated.');
    }

    // 1. Modified Form Opener - Passing Branch Specific Assistants
    public function closeForm(Ticket $ticket): View
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$user->isSuperAdmin() && !$user->isBranchAdmin()) {
            abort(403, 'Unauthorized.');
        }
        // Fetch only employees belonging to the ticket's specific branch
        $branchId = $ticket->lead->branch_id;

        $branchEmployees = \App\Models\User::where('branch_id', $branchId)
            ->where('role', 'employee')
            ->where('status', 'active')
            ->where('id', '!=', $ticket->assigned_employee_id) // Exclude main supervisor from helper list
            ->get();

        return view('tickets.close-form', compact('ticket', 'branchEmployees'));
    }

    // 2. Updated Close Processor Method
    public function close(Request $request, Ticket $ticket): RedirectResponse
    {
        $validated = $request->validate([
            'client_name' => 'required|string|max:255',
            'survey_completion_date' => 'required|date',
            'customer_confirmation' => 'required',
            'closing_remarks' => 'nullable|string',

            // Logistics
            'supervisor_id' => 'required|exists:users,id',
            'assistant_id' => 'nullable|exists:users,id',
            'vehicle_name' => 'nullable|string|max:255', // Open field validation

            // Site columns 
            'excavation_columns' => 'nullable|string',
            'excavation_notes' => 'nullable|string',
            'pcc_columns'        => 'nullable|string',
            'pcc_notes'        => 'nullable|string',
            'footing_columns'    => 'nullable|string',
            'footing_notes'    => 'nullable|string',
            'plinth_columns'     => 'nullable|string',
            'plinth_notes'     => 'nullable|string',
            'floors_columns'     => 'nullable|string',
            'floors_notes'     => 'nullable|string',

            // Financials (Split/Cash/Online matrix)
            'payment_mode' => 'required|in:cash,online,split',
            'cash_amount' => 'nullable|numeric|min:0',
            'online_amount' => 'nullable|numeric|min:0',

            'architect_design' => 'nullable|file|mimes:pdf,jpg,jpeg,png,dwg,dxf|max:25600',
        ]);

        // Financial calculations dynamically balancing fields
        $cash = $validated['cash_amount'] ?? 0;
        $online = $validated['online_amount'] ?? 0;

        if ($validated['payment_mode'] === 'cash') {
            $online = 0;
        } elseif ($validated['payment_mode'] === 'online') {
            $cash = 0;
        }

        $validated['cash_amount'] = $cash;
        $validated['online_amount'] = $online;
        $validated['final_amount'] = $cash + $online; // Total calculated on server

        if ($validated['final_amount'] <= 0) {
            return redirect()->back()->withInput()->with('error', 'Final amount must be greater than 0.');
        }

        // Validate that collected amount does not exceed ticket's expected collection amount (quotation)
        $ticketExpected = $ticket->collection_amount ?? null;
        if ($ticketExpected !== null && $validated['final_amount'] > $ticketExpected) {
            return redirect()->back()->withInput()->with('error', 'Collected amount (₹' . number_format($validated['final_amount'], 2) . ") cannot exceed ticket expected amount (₹" . number_format($ticketExpected, 2) . ').');
        }

        // Handle Architectural upload
        if ($request->hasFile('architect_design')) {
            $file = $request->file('architect_design');
            $path = $file->storeAs(
                'tickets/' . $ticket->ticket_number . '/final',
                time() . '_architect_' . $file->getClientOriginalName(),
                'uploads'
            );
            $validated['architect_design_path'] = $path;
        }

        $validated['ticket_id'] = $ticket->id;
        $validated['closed_at'] = now();
        $validated['collected_amount'] = $validated['final_amount'];

        TicketClosingForm::create($validated);

        $oldStatus = $ticket->status;
        $ticket->update(['status' => 'completed']);

        // Update ticket collection paid amount
        $paidBefore = (float) ($ticket->collection_amount_paid ?? 0);
        $newPaid = $paidBefore + (float) ($validated['final_amount'] ?? 0);
        $ticket->collection_amount_paid = $newPaid;

        $financialService = app(FinancialService::class);
        $financials = $financialService->calculateTicketFinancials((float) ($ticket->survey_amount ?? $ticket->collection_amount ?? 0), $newPaid);
        $ticket->survey_amount = $financials['survey_amount'];
        $ticket->paid_amount = $financials['paid_amount'];
        $ticket->remaining_amount = $financials['remaining_amount'];
        $ticket->payment_status = $financials['payment_status'];
        $ticket->save();

        // Compute pending amount and send WhatsApp notifications
        $expected = (float) ($ticket->survey_amount ?? $ticket->collection_amount ?? 0);
        $pending = max(0, $expected - $newPaid);

        // Always send survey completion thank-you immediately
        \App\Services\NotificationService::sendSurveyCompletionWhatsapp(
            $ticket->lead_id,
            $ticket->lead->name,
            $ticket->ticket_number
        );

        // If pending amount exists, schedule payment reminder for 7 days later
        if ($pending > 0) {
            WhatsappPendingReminder::create([
                'lead_id' => $ticket->lead_id,
                'ticket_id' => $ticket->id,
                'scheduled_at' => now()->addDays(7),
                'status' => 'pending',
            ]);
        }

        TicketStatusLogService::logStatusChange($ticket, $oldStatus, 'completed', 'Ticket closed with verified payment splits', Auth::id());

        $account = Account::where('lead_id', $ticket->lead_id)->first();
        if (!$account) {
            $account = Account::create([
                'lead_id' => $ticket->lead_id,
                'survey_amount' => $ticket->survey_amount,
                'advance_amount' => 0,
                'paid_amount' => $ticket->paid_amount,
                'remaining_amount' => $ticket->remaining_amount,
                'payment_status' => $ticket->payment_status,
            ]);
        }

        Collection::create([
            'account_id' => $account->id,
            'ticket_id' => $ticket->id,
            'lead_id' => $ticket->lead_id,
            'amount' => $validated['final_amount'],
            'payment_method' => $this->normalizePaymentMethod($validated['payment_mode']),
            'payment_date' => now()->toDateString(),
            'notes' => 'Ticket closure payment',
            'collected_by' => Auth::id(),
        ]);

        // Keep the legacy account row synchronized for any older screens, but do not let it control ticket finance
        if ($account) {
            $account->update([
                'survey_amount' => max($account->survey_amount, $ticket->survey_amount),
                'paid_amount' => $ticket->paid_amount,
                'remaining_amount' => $ticket->remaining_amount,
                'payment_status' => $ticket->payment_status,
            ]);
        }

        if ($ticket->assigned_employee_id) {
            $this->calculateTargetAndIncentiveForEmployee($ticket->assigned_employee_id);
        }

        NotificationService::notifyBranch($ticket->lead->branch_id, 'ticket_closed', 'Ticket Closed', "Ticket {$ticket->ticket_number} successfully fulfilled.", 'Ticket', $ticket->id, route('tickets.show', $ticket));
        LeadTimelineService::logTicketStatusChanged($ticket->lead, $ticket->ticket_number, $oldStatus, 'completed', Auth::id());

        return redirect()->route('tickets.show', $ticket)->with('success', 'Ticket closed successfully.');
    }

    public function printClosingForm(Ticket $ticket): View
    {
        $ticket->load(['lead', 'assignedEmployee', 'closingForm.supervisor', 'closingForm.assistant']);
        abort_if(!$ticket->closingForm, 404);

        return view('tickets.pdf.closing-form', compact('ticket'));
    }

    public function downloadClosingFormPdf(Ticket $ticket)
    {
        $ticket->load(['lead', 'assignedEmployee', 'closingForm.supervisor', 'closingForm.assistant']);
        abort_if(!$ticket->closingForm, 404);

        $pdf = Pdf::loadView('tickets.pdf.closing-form', compact('ticket'));
        $filename = "ticket-{$ticket->ticket_number}-closing-form.pdf";

        return $pdf->download($filename);
    }

    private function normalizePaymentMethod(string $paymentMode): string
    {
        return match ($paymentMode) {
            'online' => 'online',
            'bank_transfer' => 'bank_transfer',
            'cheque' => 'cheque',
            default => 'cash',
        };
    }

    private function calculateTargetAndIncentiveForEmployee(int $employeeId): void
    {
        $currentYear = now()->year;
        $currentMonth = now()->month;

        // Find target for this employee, current month/year
        $target = \App\Models\Target::where('employee_id', $employeeId)
            ->where('year', $currentYear)
            ->where('month', $currentMonth)
            ->first();

        if (!$target) {
            return;
        }

        // Get all completed tickets for this employee in current month/year
        $completedTickets = \App\Models\Ticket::where('assigned_employee_id', $employeeId)
            ->where('status', 'completed')
            ->whereMonth('created_at', $currentMonth)
            ->whereYear('created_at', $currentYear)
            ->with('closingForm')
            ->get();

        $achievementAmount = $completedTickets->sum(function ($ticket) {
            return $ticket->closingForm?->final_amount ?? 0;
        });

        $achievementPercentage = $target->target_amount > 0
            ? round(($achievementAmount / $target->target_amount) * 100, 2)
            : 0;

        $target->update([
            'achievement_amount' => $achievementAmount,
            'achievement_percentage' => $achievementPercentage,
        ]);

        // Calculate extra amount and incentive
        $extraAmount = max(0, $achievementAmount - $target->target_amount);
        $incentiveAmount = ($achievementAmount * $target->incentive_percentage) / 100;

        // Calculate rank
        $sameMonthTargets = \App\Models\Target::where('year', $currentYear)
            ->where('month', $currentMonth)
            ->get();

        $rank = $sameMonthTargets->filter(function ($t) use ($achievementPercentage) {
            return $t->achievement_percentage > $achievementPercentage;
        })->count() + 1;

        // Create or update incentive record
        \App\Models\Incentive::updateOrCreate(
            [
                'employee_id' => $employeeId,
                'target_id' => $target->id,
                'year' => $currentYear,
                'month' => $currentMonth,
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
    }

    /**
     * Handle document upload and interaction while the ticket is open
     */
    public function uploadDocument(Request $request, Ticket $ticket): RedirectResponse
    {
        /** @var User $currentUser */
        $currentUser = Auth::user();

        // SECURITY FIX: Same branch/assignment check used in SurveyDocumentController::store()
        // Without this, any authenticated employee/branch admin could upload a file to ANY
        // ticket, including ones from another branch or not assigned to them.
        if (!$currentUser->isSuperAdmin()) {
            if ($currentUser->isBranchAdmin() && $currentUser->branch_id !== $ticket->lead->branch_id) {
                abort(403, 'Unauthorized: Cannot access ticket from another branch');
            } elseif ($currentUser->isEmployee() && $ticket->assigned_employee_id !== $currentUser->id) {
                abort(403, 'Unauthorized: This ticket is not assigned to you');
            }
        }

        // Validate request - PDF, images, and AutoCAD drawings (.dwg / .dxf)
        // FIX: 'mimes' sniffs file content and does not reliably recognize CAD formats,
        // so extension + size are validated explicitly via a closure instead.
        $request->validate([
            'document' => [
                'required',
                'file',
                'max:25600', // Max size: 25MB
                function ($attribute, $value, $fail) {
                    $allowed = array_merge(['pdf', 'jpg', 'jpeg', 'png'], SurveyDocument::CAD_EXTENSIONS);
                    $ext = strtolower($value->getClientOriginalExtension());
                    if (!in_array($ext, $allowed, true)) {
                        $fail('The document must be one of: ' . implode(', ', $allowed) . '.');
                    }
                },
            ],
            'description' => 'nullable|string|max:1000'
        ]);

        if ($request->hasFile('document')) {
            $file = $request->file('document');
            $extension = strtolower($file->getClientOriginalExtension());
            $fileSizeInBytes = $file->getSize();
            $isCad = in_array($extension, SurveyDocument::CAD_EXTENSIONS, true);

            // Store file securely inside a directory named after the ticket number
            $path = $file->storeAs(
                'tickets/' . $ticket->ticket_number,
                time() . '_' . $file->getClientOriginalName(),
                'uploads'
            );

            // Fallback to current user's branch if lead branch is missing
            $branchId = $ticket->lead->branch_id ?? $currentUser->branch_id;

            // CONSISTENCY FIX: store file_size as raw bytes (integer), same as
            // SurveyDocumentController::store(), so sorting/formatting stays uniform
            // across both upload paths. Convert to human-readable form only in the view.
            // CONSISTENCY FIX: reuse the same 'type' vocabulary as SurveyDocumentController
            // ('photo', 'land_document', 'measurement_file', 'report_pdf', 'client_document')
            // plus a new 'cad_drawing' value for AutoCAD files, instead of a second,
            // incompatible vocabulary ('autocad' / 'document').
            SurveyDocument::create([
                'ticket_id'   => $ticket->id,
                'uploaded_by' => $currentUser->id,
                'branch_id'   => $branchId,
                'file_type'   => $extension,
                'type'        => $isCad ? 'cad_drawing' : 'client_document',
                'file_path'   => $path,
                'file_name'   => $file->getClientOriginalName(),
                'file_size'   => $fileSizeInBytes,
                'description' => $request->description, // Stores the user modification notes
            ]);

            // ── Real-time Notification & Timeline Logging ──

            // 1. If uploaded by Branch Admin or Super Admin, notify the assigned Employee
            if ($currentUser->isBranchAdmin() || $currentUser->isSuperAdmin()) {
                if ($ticket->assigned_employee_id) {
                    $employee = $ticket->assignedEmployee;
                    if ($employee) {
                        NotificationService::notify(
                            $employee,
                            'ticket_updated',
                            'New Version Received from Admin',
                            "Admin uploaded a new file/drawing for ticket {$ticket->ticket_number}.",
                            'Ticket',
                            $ticket->id,
                            route('tickets.show', $ticket)
                        );
                    }
                }
            }
            // 2. If uploaded by Employee, notify the respective Branch Admin
            else {
                NotificationService::notifyBranch(
                    $branchId,
                    'ticket_updated',
                    'Employee Sent Updated File',
                    "Employee updated a CAD drawing/document for ticket {$ticket->ticket_number}.",
                    'Ticket',
                    $ticket->id,
                    route('tickets.show', $ticket)
                );
            }

            // Log action on the lead timeline for comprehensive audit tracking
            if ($ticket->lead) {
                LeadTimelineService::logTicketStatusChanged(
                    $ticket->lead,
                    $ticket->ticket_number,
                    $ticket->status,
                    $ticket->status, // Status remains the same, only logging the file interaction activity
                    $currentUser->id
                );
            }

            return redirect()->back()->with('success', 'File shared and opposite user notified successfully.');
        }

        return redirect()->back()->with('error', 'Failed to upload the file.');
    }


    /**
     * when employee reachout to side then mark gps.
     * Only assigned employee and same-branch admin mark able to mark.
     */
    public function markSiteLocation(Request $request, Ticket $ticket): \Illuminate\Http\JsonResponse
    {
        /** @var User $user */
        $user = Auth::user();

        // Authorization:only assigned employee or branch admin
        if ($user->isEmployee() && $ticket->assigned_employee_id !== $user->id) {
            return response()->json(['success' => false, 'message' => 'Unauthorized.'], 403);
        }

        if ($user->isBranchAdmin() && $user->branch_id !== $ticket->lead->branch_id) {
            return response()->json(['success' => false, 'message' => 'Unauthorized.'], 403);
        }

        $validated = $request->validate([
            'latitude'  => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'address'   => 'nullable|string|max:500',
        ]);

        $location = \App\Models\TicketSiteLocation::create([
            'ticket_id'  => $ticket->id,
            'marked_by'  => $user->id,
            'latitude'   => $validated['latitude'],
            'longitude'  => $validated['longitude'],
            'address'    => $validated['address'] ?? null,
            'marked_at'  => now(),
        ]);

        // Lead timeline log 
        LeadTimelineService::logTicketStatusChanged(
            $ticket->lead,
            $ticket->ticket_number,
            $ticket->status,
            $ticket->status,
            $user->id
        );

        // Branch admin  notify 
        NotificationService::notifyBranch(
            $ticket->lead->branch_id,
            'ticket_updated',
            'Site Location Marked',
            "{$user->name} has marked the site location for ticket {$ticket->ticket_number}.",
            'Ticket',
            $ticket->id,
            route('tickets.show', $ticket)
        );

        return response()->json([
            'success'         => true,
            'message'         => 'Site location marked successfully.',
            'latitude'        => $location->latitude,
            'longitude'       => $location->longitude,
            'marked_by'       => $user->name,
            'marked_at'       => $location->marked_at->format('d M Y, h:i A'),
            'google_maps_url' => $location->google_maps_url,
        ]);
    }

    public function destroy(Ticket $ticket): RedirectResponse
    {
        ActivityLogService::logDeleted($ticket);
        $ticket->delete();
        return redirect()->route('tickets.index')->with('success', 'Ticket deleted successfully.');
    }
}
