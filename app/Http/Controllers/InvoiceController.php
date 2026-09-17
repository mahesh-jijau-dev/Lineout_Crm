<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Invoice;
use App\Models\Ticket;
use App\Models\User;
use App\Services\ActivityLogService;
use App\Services\FinancialService;
use App\Services\NotificationService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class InvoiceController extends Controller
{
    public function __construct()
    {
        $this->middleware('employee');
        $this->authorizeResource(Invoice::class);
    }

    public function index(Request $request): View
    {
        $query = Invoice::with(['lead', 'ticket', 'account', 'generatedBy']);
        /** @var User $user */
        $user = Auth::user();

        if ($user->isBranchAdmin()) {
            $query->whereHas('lead', fn($q) => $q->where('branch_id', $user->branch_id));
        } elseif ($user->isEmployee()) {
            $query->whereHas('ticket', fn($q) => $q->where('assigned_employee_id', $user->id));
        }

        if ($request->search) {
            $query->where('invoice_number', 'like', '%' . $request->search . '%')
                ->orWhereHas('lead', fn($q) => $q->where('name', 'like', '%' . $request->search . '%'))
                ->orWhereHas('ticket', fn($q) => $q->where('ticket_number', 'like', '%' . $request->search . '%'));
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->from_date) {
            $query->whereDate('invoice_date', '>=', $request->from_date);
        }

        if ($request->to_date) {
            $query->whereDate('invoice_date', '<=', $request->to_date);
        }

        $query->orderByDesc('invoice_date')->orderByDesc('id');

        $invoices = $query->paginate(15)->withQueryString();

        return view('invoices.index', compact('invoices'));
    }

    public function create(Request $request): View|RedirectResponse
    {
        $ticketId = $request->ticket_id;

        if (!$ticketId) {
            return redirect()->route('invoices.index')->with('error', 'Ticket not specified for invoice generation.');
        }

        $ticket = Ticket::with(['lead.branch', 'lead.account', 'assignedEmployee', 'invoice'])
            ->findOrFail($ticketId);

        if ($ticket->status !== 'completed') {
            return redirect()->route('tickets.show', $ticket)->with('error', 'Invoice can only be generated for completed tickets.');
        }

        if ($ticket->invoice) {
            return redirect()->route('invoices.show', $ticket->invoice)->with('warning', 'Invoice already exists for this ticket.');
        }

        $user = Auth::user();
        assert($user instanceof User);
        if ($user->isBranchAdmin() && $user->branch_id !== $ticket->lead->branch_id) {
            abort(403, 'Unauthorized to generate invoice for this ticket.');
        }

        if ($user->isEmployee() && $ticket->assigned_employee_id !== $user->id) {
            abort(403, 'Unauthorized to generate invoice for this ticket.');
        }

        $invoiceData = $this->calculateInvoiceData($ticket);
        $account = $ticket->lead->account;

        return view('invoices.create', compact('ticket', 'invoiceData', 'account'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ticket_id' => 'required|exists:tickets,id',
        ]);

        $ticket = Ticket::with(['lead.branch', 'lead.account', 'assignedEmployee', 'invoice'])
            ->findOrFail($validated['ticket_id']);

        if ($ticket->status !== 'completed') {
            return redirect()->route('tickets.show', $ticket)->with('error', 'Invoice can only be generated for completed tickets.');
        }

        if ($ticket->invoice) {
            return redirect()->route('invoices.show', $ticket->invoice)->with('warning', 'Invoice already exists for this ticket.');
        }

        $user = Auth::user();
        assert($user instanceof User);
        if ($user->isBranchAdmin() && $user->branch_id !== $ticket->lead->branch_id) {
            abort(403, 'Unauthorized to generate invoice for this ticket.');
        }

        if ($user->isEmployee() && $ticket->assigned_employee_id !== $user->id) {
            abort(403, 'Unauthorized to generate invoice for this ticket.');
        }

        $invoiceData = $this->calculateInvoiceData($ticket);

        $invoice = Invoice::create([
            'lead_id' => $ticket->lead_id,
            'ticket_id' => $ticket->id,
            'account_id' => optional($ticket->lead->account)->id,
            'invoice_date' => now()->toDateString(),
            'subtotal' => $invoiceData['subtotal'],
            'discount' => $invoiceData['discount'],
            'gst_percentage' => $invoiceData['gst_percentage'],
            'gst_amount' => $invoiceData['gst_amount'],
            'total_amount' => $invoiceData['total_amount'],
            'paid_amount' => $invoiceData['paid_amount'],
            'remaining_amount' => $invoiceData['remaining_amount'],
            'status' => $invoiceData['status'],
            'generated_by' => $user->id,
        ]);

        $invoiceNumber = sprintf('INV-%s-%05d', now()->year, $invoice->id);
        $invoice->update(['invoice_number' => $invoiceNumber]);

        ActivityLogService::logCreated($invoice);
        NotificationService::notifyBranch(
            $ticket->lead->branch_id,
            'invoice_generated',
            'Invoice Generated',
            "Invoice {$invoice->invoice_number} has been generated for ticket {$ticket->ticket_number}.",
            'Invoice',
            $invoice->id,
            route('invoices.show', $invoice)
        );

        return redirect()->route('invoices.show', $invoice)->with('success', 'Invoice generated successfully.');
    }

    public function show(Invoice $invoice): View
    {
        $invoice->load(['lead', 'ticket.assignedEmployee', 'account', 'generatedBy']);

        return view('invoices.show', compact('invoice'));
    }

    public function preview(Invoice $invoice): View
    {
        $invoice->load(['lead', 'ticket.assignedEmployee', 'account', 'generatedBy']);
        return view('invoices.preview', compact('invoice'));
    }

    public function downloadPdf(Invoice $invoice)
    {
        $invoice->load(['lead', 'ticket.assignedEmployee', 'account', 'generatedBy']);

        $pdf = Pdf::loadView('invoices.pdf.invoice', compact('invoice'));
        $filename = $invoice->invoice_number . '.pdf';

        Storage::disk('uploads')->makeDirectory('invoices');
        $pdfPath = 'invoices/' . $filename;
        Storage::disk('uploads')->put($pdfPath, $pdf->output());

        $invoice->update(['pdf_path' => $pdfPath]);

        ActivityLogService::log('downloaded', $invoice, Auth::user(), null, 'Invoice downloaded');

        return response()->download(public_path('uploads/' . $pdfPath), $filename);
    }

    public function print(Invoice $invoice): View
    {
        $invoice->load(['lead', 'ticket.assignedEmployee', 'account', 'generatedBy']);
        return view('invoices.print', compact('invoice'));
    }

    public function destroy(Invoice $invoice): RedirectResponse
    {
        if ($invoice->pdf_path && Storage::disk('uploads')->exists($invoice->pdf_path)) {
            Storage::disk('uploads')->delete($invoice->pdf_path);
        }

        ActivityLogService::logDeleted($invoice);
        $invoice->delete();

        return redirect()->route('invoices.index')->with('success', 'Invoice deleted successfully.');
    }

    private function calculateInvoiceData(Ticket $ticket): array
    {
        $subtotal = (float) ($ticket->survey_amount ?? $ticket->collection_amount ?? 0);
        $discount = 0;
        $gstPercentage = 0;
        $gstAmount = 0.00;
        $totalAmount = round($subtotal - $discount, 2);
        $paidAmount = (float) ($ticket->paid_amount ?? $ticket->collection_amount_paid ?? 0);
        $remainingAmount = max(0, $totalAmount - $paidAmount);
        $status = $paidAmount >= $totalAmount ? 'paid' : ($paidAmount > 0 ? 'partial' : 'unpaid');

        return [
            'subtotal' => $subtotal,
            'discount' => $discount,
            'gst_percentage' => $gstPercentage,
            'gst_amount' => $gstAmount,
            'total_amount' => $totalAmount,
            'paid_amount' => $paidAmount,
            'remaining_amount' => $remainingAmount,
            'status' => $status,
        ];
    }
}
