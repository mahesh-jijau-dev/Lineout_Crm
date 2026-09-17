<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

use App\Models\Account;
use App\Models\Ticket;
use App\Models\Branch;
use App\Models\Collection;
use App\Models\Expense;
use App\Models\Lead;
use App\Services\ActivityLogService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class AccountController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->authorizeResource(Account::class);
    }

    public function index(Request $request): View
    {
        $query = Account::with(['lead.branch', 'collections']);
        /** @var User $user */
        $user = Auth::user();
        $branches = collect();

        if ($user->isSuperAdmin()) {
            $branches = Branch::where('status', 'active')->orderBy('name')->get();
            if ($request->branch_id) {
                $query->whereHas('lead', function ($q) use ($request) {
                    $q->where('branch_id', $request->branch_id);
                });
            }
        } else {
            $query->whereHas('lead', function ($q) use ($user) {
                $q->where('branch_id', $user->branch_id);
            });
        }

        // Filter by payment status
        if ($request->payment_status) {
            $query->where('payment_status', $request->payment_status);
        }

        // Search
        if ($request->search) {
            $query->whereHas('lead', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('mobile_number', 'like', '%' . $request->search . '%');
            });
        }

        $accounts = $query->paginate(15);

        // Calculate summary statistics using actual stored account payment values and collection records.
        $baseQuery = Account::query();
        $collectionQuery = Collection::query();
        $accountsWithoutCollectionsQuery = Account::doesntHave('collections');
        $expenseQuery = Expense::query();
        
        if ($user->isSuperAdmin()) {
            if ($request->branch_id) {
                $baseQuery->whereHas('lead', function ($q) use ($request) {
                    $q->where('branch_id', $request->branch_id);
                });
                $collectionQuery->whereHas('account.lead', function ($q) use ($request) {
                    $q->where('branch_id', $request->branch_id);
                });
                $accountsWithoutCollectionsQuery->whereHas('lead', function ($q) use ($request) {
                    $q->where('branch_id', $request->branch_id);
                });
                $expenseQuery->where('branch_id', $request->branch_id);
            }
        } else {
            $baseQuery->whereHas('lead', function ($q) use ($user) {
                $q->where('branch_id', $user->branch_id);
            });
            $collectionQuery->whereHas('account.lead', function ($q) use ($user) {
                $q->where('branch_id', $user->branch_id);
            });
            $accountsWithoutCollectionsQuery->whereHas('lead', function ($q) use ($user) {
                $q->where('branch_id', $user->branch_id);
            });
            $expenseQuery->where('branch_id', $user->branch_id);
        }
        
        $totalSurveyAmount = $baseQuery->sum('survey_amount') ?? 0;
        $collectionTotal = $collectionQuery->sum('amount') ?? 0;
        $storedPaidAmount = $accountsWithoutCollectionsQuery->sum('paid_amount') ?? 0;
        $totalCollections = $collectionTotal + $storedPaidAmount;
        
        $totalOutstanding = 0;
        foreach ($baseQuery->with('collections')->cursor() as $account) {
            $totalOutstanding += $account->remaining_amount;
        }
        
        $totalExpenses = $expenseQuery->sum('amount') ?? 0;
        $netProfit = $totalCollections - $totalExpenses;
        $collectionRate = $totalSurveyAmount > 0 ? round((($totalSurveyAmount - $totalOutstanding) / $totalSurveyAmount) * 100, 2) : 0;

        return view('accounts.index', compact('accounts', 'branches', 'totalOutstanding', 'totalCollections', 'collectionRate', 'totalExpenses', 'netProfit'));
    }

    public function show(Account $account): View
    {
        $account->load('lead', 'collections');
        return view('accounts.show', compact('account'));
    }

    public function addCollection(Account $account): View
    {
        $this->authorize('update', $account);
        return view('accounts.add-collection', compact('account'));
    }

    public function storeCollection(Request $request, Account $account): RedirectResponse
    {
        $this->authorize('update', $account);

        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:cash,online,bank_transfer,cheque',
            'transaction_id' => 'nullable|required_if:payment_method,online',
            'cheque_number' => 'nullable|required_if:payment_method,cheque',
            'payment_date' => 'required|date',
            'notes' => 'nullable',
        ]);

        $validated['account_id'] = $account->id;
        $validated['lead_id'] = $account->lead_id;
        $validated['collected_by'] = Auth::id();

        $ticket = null;
        if (!empty($request->ticket_id)) {
            $ticket = Ticket::find($request->ticket_id);
        }

        if (!$ticket && $account->lead) {
            $ticket = $account->lead->tickets()->latest()->first();
        }

        if ($ticket) {
            $validated['ticket_id'] = $ticket->id;
        }

        $collection = Collection::create($validated);

        if ($ticket) {
            $financialService = app(\App\Services\FinancialService::class);
            $financials = $financialService->calculateTicketFinancials((float) ($ticket->survey_amount ?? $ticket->collection_amount ?? 0), (float) ($ticket->paid_amount ?? 0) + (float) $validated['amount']);
            $ticket->update([
                'paid_amount' => $financials['paid_amount'],
                'remaining_amount' => $financials['remaining_amount'],
                'payment_status' => $financials['payment_status'],
            ]);
        }

        // Update account as a legacy sync row
        $newPaidAmount = $account->paid_amount + $validated['amount'];
        $newRemainingAmount = max(0, $account->survey_amount - $newPaidAmount);
        $newPaymentStatus = $newPaidAmount >= $account->survey_amount ? 'completed' : ($newPaidAmount > 0 ? 'partial' : 'pending');

        $account->update([
            'paid_amount' => $newPaidAmount,
            'remaining_amount' => $newRemainingAmount,
            'payment_status' => $newPaymentStatus,
        ]);

        ActivityLogService::logCreated($collection);

        // Send notification
        NotificationService::notifyBranch($account->lead->branch_id, 'payment_received', 'Payment Received', 'Payment of ₹' . $validated['amount'] . ' received for ' . $account->lead->name, 'Account', $account->id);

        return redirect()->route('accounts.show', $account)->with('success', 'Collection recorded successfully.');
    }

    public function destroy(Account $account): RedirectResponse
    {
        ActivityLogService::logDeleted($account);
        $account->delete();
        return redirect()->route('accounts.index')->with('success', 'Account deleted successfully.');
    }
}
