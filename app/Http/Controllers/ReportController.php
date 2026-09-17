<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

use App\Models\Lead;
use App\Models\Ticket;
use App\Models\Account;
use App\Models\Expense;
use App\Models\Collection;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\Response;

class ReportController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(): View
    {
        return view('reports.index');
    }

    public function leads(Request $request)
    {
        $query = Lead::query();
        /** @var User $user */
        $user = Auth::user();

        if (!$user->isSuperAdmin()) {
            $query->where('branch_id', $user->branch_id);
        }

        // Filters
        if ($request->from_date && $request->to_date) {
            $query->whereBetween('created_at', [$request->from_date, $request->to_date]);
        }
        if ($request->status) {
            $query->where('status', $request->status);
        }

        $leads = $query->get();

        if ($request->export === 'pdf') {
            return $this->exportLeadsPdf($leads);
        } elseif ($request->export === 'excel') {
            return $this->exportLeadsExcel($leads);
        } elseif ($request->export === 'csv') {
            return $this->exportLeadsCsv($leads);
        }

        return view('reports.leads', compact('leads'));
    }

    public function tickets(Request $request)
    {
        $query = Ticket::query();
        /** @var User $user */
        $user = Auth::user();

        if (!$user->isSuperAdmin()) {
            $query->whereHas('lead', function ($q) {
                $q->where('branch_id', Auth::user()->branch_id);
            });
        }

        if ($request->from_date && $request->to_date) {
            $query->whereBetween('created_at', [$request->from_date, $request->to_date]);
        }
        if ($request->status) {
            $query->where('status', $request->status);
        }

        $tickets = $query->with('lead', 'assignedEmployee', 'closingForm')->get();

        if ($request->export === 'pdf') {
            return $this->exportTicketsPdf($tickets);
        } elseif ($request->export === 'excel') {
            return $this->exportTicketsExcel($tickets);
        } elseif ($request->export === 'csv') {
            return $this->exportTicketsCsv($tickets);
        }

        return view('reports.tickets', compact('tickets'));
    }

    public function collections(Request $request)
    {
        $query = Collection::query();
        /** @var User $user */
        $user = Auth::user();

        if (!$user->isSuperAdmin()) {
            $query->whereHas('account.lead', function ($q) {
                $q->where('branch_id', Auth::user()->branch_id);
            });
        }

        if ($request->from_date && $request->to_date) {
            $query->whereBetween('payment_date', [$request->from_date, $request->to_date]);
        }

        $collections = $query->with('account.lead', 'collectedBy')->get();

        if ($request->export === 'pdf') {
            return $this->exportCollectionsPdf($collections);
        } elseif ($request->export === 'excel') {
            return $this->exportCollectionsExcel($collections);
        } elseif ($request->export === 'csv') {
            return $this->exportCollectionsCsv($collections);
        }

        $totalCollected = $collections->sum('amount');

        return view('reports.collections', compact('collections', 'totalCollected'));
    }

    public function expenses(Request $request)
    {
        $query = Expense::query();
        /** @var User $user */
        $user = Auth::user();

        if (!$user->isSuperAdmin()) {
            $query->where('branch_id', $user->branch_id);
        }

        if ($request->from_date && $request->to_date) {
            $query->whereBetween('date', [$request->from_date, $request->to_date]);
        }
        if ($request->type) {
            $query->where('type', $request->type);
        }

        $expenses = $query->with('branch', 'employee', 'createdBy')->get();

        if ($request->export === 'pdf') {
            return $this->exportExpensesPdf($expenses);
        } elseif ($request->export === 'excel') {
            return $this->exportExpensesExcel($expenses);
        } elseif ($request->export === 'csv') {
            return $this->exportExpensesCsv($expenses);
        }

        $totalExpenses = $expenses->sum('amount');

        return view('reports.expenses', compact('expenses', 'totalExpenses'));
    }

    public function performance(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();
        $year = $request->year ?? now()->year;
        $month = $request->month ?? now()->month;
        
        $query = User::where('role', 'employee');

        if (!$user->isSuperAdmin()) {
            $query->where('branch_id', $user->branch_id);
        }

        $employees = $query->with('assignedTickets', 'targets', 'incentives')->get();

        // Sort employees by selected month's achievement percentage descending
        $sortedEmployees = $employees->sortByDesc(function ($employee) use ($year, $month) {
            $currentTarget = $employee->targets()->where('year', $year)->where('month', $month)->first();
            return $currentTarget ? $currentTarget->achievement_percentage : 0;
        })->values();

        if ($request->export === 'pdf') {
            return $this->exportPerformancePdf($sortedEmployees, $year, $month);
        } elseif ($request->export === 'excel') {
            return $this->exportPerformanceExcel($sortedEmployees, $year, $month);
        } elseif ($request->export === 'csv') {
            return $this->exportPerformanceCsv($sortedEmployees, $year, $month);
        }

        return view('reports.performance', ['employees' => $sortedEmployees, 'year' => $year, 'month' => $month]);
    }

    public function accounts(Request $request)
    {
        $query = Account::query();
        /** @var User $user */
        $user = Auth::user();

        if (!$user->isSuperAdmin()) {
            $query->whereHas('lead', function ($q) {
                $q->where('branch_id', Auth::user()->branch_id);
            });
        }

        if ($request->payment_status) {
            $query->where('payment_status', $request->payment_status);
        }

        $accounts = $query->with('lead', 'collections')->get();

        if ($request->export === 'pdf') {
            return $this->exportAccountsPdf($accounts);
        } elseif ($request->export === 'excel') {
            return $this->exportAccountsExcel($accounts);
        } elseif ($request->export === 'csv') {
            return $this->exportAccountsCsv($accounts);
        }

        return view('reports.accounts', compact('accounts'));
    }

    public function profitLoss(Request $request)
    {
        $collectionsQuery = Collection::query();
        $expensesQuery = Expense::query();
        /** @var User $user */
        $user = Auth::user();

        if (!$user->isSuperAdmin()) {
            $collectionsQuery->whereHas('account.lead', function ($q) {
                $q->where('branch_id', Auth::user()->branch_id);
            });
            $expensesQuery->where('branch_id', $user->branch_id);
        }

        if ($request->from_date && $request->to_date) {
            $collectionsQuery->whereBetween('payment_date', [$request->from_date, $request->to_date]);
            $expensesQuery->whereBetween('date', [$request->from_date, $request->to_date]);
        }

        $collections = $collectionsQuery->with('account.lead', 'collectedBy')->get();
        $expenses = $expensesQuery->with('branch', 'employee', 'createdBy')->get();
        $totalRevenue = $collections->sum('amount');
        $totalExpenses = $expenses->sum('amount');
        $netProfit = $totalRevenue - $totalExpenses;

        if ($request->export === 'pdf') {
            return $this->exportProfitLossPdf($totalRevenue, $totalExpenses, $netProfit, $collections, $expenses);
        } elseif ($request->export === 'excel') {
            return $this->exportProfitLossExcel($totalRevenue, $totalExpenses, $netProfit, $collections, $expenses);
        } elseif ($request->export === 'csv') {
            return $this->exportProfitLossCsv($totalRevenue, $totalExpenses, $netProfit, $collections, $expenses);
        }

        return view('reports.profit-loss', compact('totalRevenue', 'totalExpenses', 'netProfit', 'collections', 'expenses'));
    }

    public function attendance(Request $request)
    {
        $query = Attendance::query();
        /** @var User $user */
        $user = Auth::user();

        if (!$user->isSuperAdmin()) {
            $query->where('branch_id', $user->branch_id);
        }

        if ($request->user_id) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('from_date')) {
            $query->whereDate('date', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('date', '<=', $request->to_date);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $attendances = $query->with('user', 'branch')->orderBy('date', 'desc')->get();
        $stats = $this->calculateAttendanceStats($attendances);

        if ($request->export === 'pdf') {
            return $this->exportAttendancePdf($attendances, $stats);
        } elseif ($request->export === 'excel') {
            return $this->exportAttendanceExcel($attendances);
        } elseif ($request->export === 'csv') {
            return $this->exportAttendanceCsv($attendances);
        }

        $employees = User::where('role', 'employee');
        if (!$user->isSuperAdmin()) {
            $employees->where('branch_id', $user->branch_id);
        }
        $employees = $employees->get();

        return view('reports.attendance', compact('attendances', 'employees', 'stats'));
    }

    private function exportAttendanceCsv($attendances)
    {
        $headers = ['Date', 'Employee', 'Branch', 'Check In', 'Check Out', 'Total Hours', 'Status'];
        return $this->streamCsvDownload($attendances->map(function ($attendance) {
            return [
                $attendance->date->format('Y-m-d'),
                $attendance->user->name ?? '-',
                $attendance->branch->name ?? '-',
                optional($attendance->check_in_time)->format('h:i A') ?? '-',
                optional($attendance->check_out_time)->format('h:i A') ?? '-',
                number_format($attendance->total_hours ?? 0, 2),
                ucfirst(str_replace('_', ' ', $attendance->status)),
            ];
        })->all(), 'attendance-report.csv', $headers);
    }

    private function exportAttendanceExcel($attendances)
    {
        $headers = ['Date', 'Employee', 'Branch', 'Check In', 'Check Out', 'Total Hours', 'Status'];
        return $this->streamCsvDownload($attendances->map(function ($attendance) {
            return [
                $attendance->date->format('Y-m-d'),
                $attendance->user->name ?? '-',
                $attendance->branch->name ?? '-',
                optional($attendance->check_in_time)->format('h:i A') ?? '-',
                optional($attendance->check_out_time)->format('h:i A') ?? '-',
                number_format($attendance->total_hours ?? 0, 2),
                ucfirst(str_replace('_', ' ', $attendance->status)),
            ];
        })->all(), 'attendance-report.xls', $headers, 'application/vnd.ms-excel');
    }

    private function exportAttendancePdf($attendances, $stats)
    {
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('reports.pdf.attendance', compact('attendances', 'stats'));
        return $pdf->download('attendance-report.pdf');
    }

    private function calculateAttendanceStats($attendances)
    {
        $stats = [
            'not_checked_in' => 0,
            'checked_in' => 0,
            'on_break' => 0,
            'checked_out' => 0,
            'total_hours' => 0,
        ];

        foreach ($attendances as $attendance) {
            $stats[$attendance->status] = ($stats[$attendance->status] ?? 0) + 1;
            $stats['total_hours'] += $attendance->total_hours ?? round(($attendance->working_minutes ?? 0) / 60, 2);
        }

        return $stats;
    }

    private function exportProfitLossCsv($totalRevenue, $totalExpenses, $netProfit, $collections, $expenses)
    {
        $headers = ['Type', 'Date', 'Reference', 'Amount'];
        $rows = [
            ['Total Revenue', '', '', $totalRevenue],
            ['Total Expenses', '', '', $totalExpenses],
            ['Net Profit/Loss', '', '', $netProfit],
            [],
            ['Collections', '', '', '']
        ];
        foreach ($collections as $collection) {
            $rows[] = [
                'Collection',
                $collection->payment_date->format('Y-m-d'),
                $collection->account->lead->lead_number ?? '-',
                $collection->amount
            ];
        }
        $rows[] = [];
        $rows[] = ['Expenses', '', '', ''];
        foreach ($expenses as $expense) {
            $rows[] = [
                'Expense',
                $expense->date->format('Y-m-d'),
                $expense->type,
                $expense->amount
            ];
        }

        return $this->streamCsvDownload($rows, 'profit-loss-report.csv', $headers);
    }

    private function exportProfitLossExcel($totalRevenue, $totalExpenses, $netProfit, $collections, $expenses)
    {
        $headers = ['Type', 'Date', 'Reference', 'Amount'];
        $rows = [
            ['Total Revenue', '', '', $totalRevenue],
            ['Total Expenses', '', '', $totalExpenses],
            ['Net Profit/Loss', '', '', $netProfit],
            [],
            ['Collections', '', '', '']
        ];
        foreach ($collections as $collection) {
            $rows[] = [
                'Collection',
                $collection->payment_date->format('Y-m-d'),
                $collection->account->lead->lead_number ?? '-',
                $collection->amount
            ];
        }
        $rows[] = [];
        $rows[] = ['Expenses', '', '', ''];
        foreach ($expenses as $expense) {
            $rows[] = [
                'Expense',
                $expense->date->format('Y-m-d'),
                $expense->type,
                $expense->amount
            ];
        }

        return $this->streamCsvDownload($rows, 'profit-loss-report.xls', $headers, 'application/vnd.ms-excel');
    }

    private function exportProfitLossPdf($totalRevenue, $totalExpenses, $netProfit, $collections, $expenses)
    {
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('reports.pdf.profit-loss', [
            'totalRevenue' => $totalRevenue,
            'totalExpenses' => $totalExpenses,
            'netProfit' => $netProfit,
            'collections' => $collections,
            'expenses' => $expenses,
        ]);
        return $pdf->download('profit-loss-report.pdf');
    }

    // Export methods
    private function exportLeadsCsv($leads)
    {
        $headers = ['Lead Number', 'Name', 'Email', 'Mobile', 'Status', 'Priority', 'Branch', 'Created At'];

        return $this->streamCsvDownload($leads->map(function ($lead) {
            return [
                $lead->lead_number,
                $lead->name,
                $lead->email,
                $lead->mobile_number,
                ucfirst($lead->status),
                ucfirst($lead->priority),
                $lead->branch?->name ?? '-',
                $lead->created_at->format('Y-m-d H:i:s'),
            ];
        })->all(), 'lead-report.csv', $headers);
    }

    private function exportLeadsExcel($leads)
    {
        return $this->streamCsvDownload($leads->map(function ($lead) {
            return [
                $lead->lead_number,
                $lead->name,
                $lead->email,
                $lead->mobile_number,
                ucfirst($lead->status),
                ucfirst($lead->priority),
                $lead->branch?->name ?? '-',
                $lead->created_at->format('Y-m-d H:i:s'),
            ];
        })->all(), 'lead-report.xls', ['Lead Number', 'Name', 'Email', 'Mobile', 'Status', 'Priority', 'Branch', 'Created At'], 'application/vnd.ms-excel');
    }

    private function exportLeadsPdf($leads)
    {
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('reports.pdf.leads', compact('leads'));
        return $pdf->download('lead-report.pdf');
    }

    private function exportTicketsCsv($tickets)
    {
        return $this->streamCsvDownload($tickets->map(function ($ticket) {
            return [
                $ticket->ticket_number,
                $ticket->lead->lead_number ?? '-',
                $ticket->lead->name ?? '-',
                ucfirst(str_replace('_', ' ', $ticket->status)),
                $ticket->assignedEmployee?->name ?? '-',
                $ticket->survey_date?->format('Y-m-d') ?? '-',
                $ticket->created_at->format('Y-m-d H:i:s'),
            ];
        })->all(), 'ticket-report.csv', ['Ticket Number', 'Lead Number', 'Lead Name', 'Status', 'Assigned Employee', 'Survey Date', 'Created At']);
    }

    private function exportTicketsExcel($tickets)
    {
        return $this->streamCsvDownload($tickets->map(function ($ticket) {
            return [
                $ticket->ticket_number,
                $ticket->lead->lead_number ?? '-',
                $ticket->lead->name ?? '-',
                ucfirst(str_replace('_', ' ', $ticket->status)),
                $ticket->assignedEmployee?->name ?? '-',
                $ticket->survey_date?->format('Y-m-d') ?? '-',
                $ticket->created_at->format('Y-m-d H:i:s'),
            ];
        })->all(), 'ticket-report.xls', ['Ticket Number', 'Lead Number', 'Lead Name', 'Status', 'Assigned Employee', 'Survey Date', 'Created At'], 'application/vnd.ms-excel');
    }

    private function exportTicketsPdf($tickets)
    {
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('reports.pdf.tickets', compact('tickets'));
        return $pdf->download('ticket-report.pdf');
    }

    private function exportCollectionsCsv($collections)
    {
        return $this->streamCsvDownload($collections->map(function ($collection) {
            return [
                $collection->account->lead->lead_number ?? '-',
                $collection->account->lead->name ?? '-',
                $collection->amount,
                ucfirst(str_replace('_', ' ', $collection->payment_method)),
                $collection->collectedBy?->name ?? '-',
                $collection->payment_date->format('Y-m-d'),
            ];
        })->all(), 'collection-report.csv', ['Lead Number', 'Lead Name', 'Amount', 'Payment Method', 'Collected By', 'Payment Date']);
    }

    private function exportCollectionsExcel($collections)
    {
        return $this->streamCsvDownload($collections->map(function ($collection) {
            return [
                $collection->account->lead->lead_number ?? '-',
                $collection->account->lead->name ?? '-',
                $collection->amount,
                ucfirst(str_replace('_', ' ', $collection->payment_method)),
                $collection->collectedBy?->name ?? '-',
                $collection->payment_date->format('Y-m-d'),
            ];
        })->all(), 'collection-report.xls', ['Lead Number', 'Lead Name', 'Amount', 'Payment Method', 'Collected By', 'Payment Date'], 'application/vnd.ms-excel');
    }

    private function exportCollectionsPdf($collections)
    {
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('reports.pdf.collections', compact('collections'));
        return $pdf->download('collection-report.pdf');
    }

    private function exportExpensesCsv($expenses)
    {
        return $this->streamCsvDownload($expenses->map(function ($expense) {
            return [
                $expense->date->format('Y-m-d'),
                ucfirst($expense->type),
                $expense->amount,
                $expense->branch?->name ?? '-',
                $expense->employee?->name ?? '-',
                $expense->notes,
            ];
        })->all(), 'expense-report.csv', ['Date', 'Type', 'Amount', 'Branch', 'Employee', 'Notes']);
    }

    private function exportExpensesExcel($expenses)
    {
        return $this->streamCsvDownload($expenses->map(function ($expense) {
            return [
                $expense->date->format('Y-m-d'),
                ucfirst($expense->type),
                $expense->amount,
                $expense->branch?->name ?? '-',
                $expense->employee?->name ?? '-',
                $expense->notes,
            ];
        })->all(), 'expense-report.xls', ['Date', 'Type', 'Amount', 'Branch', 'Employee', 'Notes'], 'application/vnd.ms-excel');
    }

    private function exportExpensesPdf($expenses)
    {
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('reports.pdf.expenses', compact('expenses'));
        return $pdf->download('expense-report.pdf');
    }

    private function exportAccountsCsv($accounts)
    {
        return $this->streamCsvDownload($accounts->map(function ($account) {
            return [
                $account->lead->lead_number ?? '-',
                $account->lead->name ?? '-',
                $account->survey_amount,
                $account->paid_amount,
                $account->remaining_amount,
                ucfirst($account->payment_status),
            ];
        })->all(), 'accounts-report.csv', ['Lead Number', 'Lead Name', 'Survey Amount', 'Paid Amount', 'Remaining Amount', 'Payment Status']);
    }

    private function exportAccountsExcel($accounts)
    {
        return $this->streamCsvDownload($accounts->map(function ($account) {
            return [
                $account->lead->lead_number ?? '-',
                $account->lead->name ?? '-',
                $account->survey_amount,
                $account->paid_amount,
                $account->remaining_amount,
                ucfirst($account->payment_status),
            ];
        })->all(), 'accounts-report.xls', ['Lead Number', 'Lead Name', 'Survey Amount', 'Paid Amount', 'Remaining Amount', 'Payment Status'], 'application/vnd.ms-excel');
    }

    private function exportAccountsPdf($accounts)
    {
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('reports.pdf.accounts', compact('accounts'));
        return $pdf->download('accounts-report.pdf');
    }

    private function streamCsvDownload(array $rows, string $filename, array $headers, string $contentType = 'text/csv')
    {
        return response()->streamDownload(function () use ($rows, $headers) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, $headers);

            foreach ($rows as $row) {
                fputcsv($handle, $row);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => $contentType,
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    private function exportPerformanceCsv($employees, $year, $month)
    {
        $headers = ['Rank', 'Employee Name', 'Designation', 'Tickets Completed', 'Target Amount', 'Achievement Amount', 'Achievement %', 'Incentive Earned'];
        $rows = [];
        foreach ($employees as $index => $employee) {
            $currentTarget = $employee->targets()->where('year', $year)->where('month', $month)->first();
            $currentIncentive = $employee->incentives()->where('year', $year)->where('month', $month)->first();
            $rows[] = [
                $index + 1,
                $employee->name,
                $employee->designation,
                $employee->assignedTickets()->where('status', 'completed')->count(),
                $currentTarget?->target_amount ?? 0,
                $currentTarget?->achievement_amount ?? 0,
                $currentTarget ? min(100, $currentTarget->achievement_percentage) : 0,
                $currentIncentive?->incentive_amount ?? 0,
            ];
        }
        return $this->streamCsvDownload($rows, "performance-report-{$year}-{$month}.csv", $headers);
    }

    private function exportPerformanceExcel($employees, $year, $month)
    {
        $headers = ['Rank', 'Employee Name', 'Designation', 'Tickets Completed', 'Target Amount', 'Achievement Amount', 'Achievement %', 'Incentive Earned'];
        $rows = [];
        foreach ($employees as $index => $employee) {
            $currentTarget = $employee->targets()->where('year', $year)->where('month', $month)->first();
            $currentIncentive = $employee->incentives()->where('year', $year)->where('month', $month)->first();
            $rows[] = [
                $index + 1,
                $employee->name,
                $employee->designation,
                $employee->assignedTickets()->where('status', 'completed')->count(),
                $currentTarget?->target_amount ?? 0,
                $currentTarget?->achievement_amount ?? 0,
                $currentTarget ? min(100, $currentTarget->achievement_percentage) : 0,
                $currentIncentive?->incentive_amount ?? 0,
            ];
        }
        return $this->streamCsvDownload($rows, "performance-report-{$year}-{$month}.xls", $headers, 'application/vnd.ms-excel');
    }

    private function exportPerformancePdf($employees, $year, $month)
    {
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('reports.pdf.performance', [
            'employees' => $employees,
            'year' => $year,
            'month' => $month,
        ]);
        return $pdf->download("performance-report-{$year}-{$month}.pdf");
    }
}
