<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

use App\Models\Branch;
use App\Models\Lead;
use App\Models\Ticket;
use App\Models\Account;
use App\Models\Expense;
use App\Models\Collection;
use App\Models\Confirmation;
use App\Models\Task;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        /** @var User $user */
        $user = Auth::user();

        if ($user->isSuperAdmin()) {
            return $this->superAdminDashboard();
        } elseif ($user->isBranchAdmin()) {
            return $this->branchAdminDashboard();
        } else {
            return $this->employeeDashboard();
        }
    }

    private function superAdminDashboard(): View
    {
        $data = [
            'total_branches' => Branch::count(),
            'total_employees' => User::where('role', 'employee')->count(),
            'total_leads' => Lead::count(),
            'finalized_leads' => Lead::where('status', 'finalized')->count(),
            'active_tickets' => Ticket::whereIn('status', ['assigned', 'in_progress', 'survey_running', 'verification', 'ready_for_closure'])->count(),
            'completed_tickets' => Ticket::where('status', 'completed')->count(),
            'total_collection' => Ticket::sum('paid_amount') + Collection::whereNull('ticket_id')->sum('amount'),
            'total_expenses' => Expense::sum('amount') ?? 0,
        ];

        $data['net_profit'] = $data['total_collection'] - $data['total_expenses'];

        // Monthly data for charts
        $data['monthly_leads'] = $this->getMonthlyLeads();
        $data['monthly_collections'] = $this->getMonthlyCollections();
        $data['monthly_expenses'] = $this->getMonthlyExpenses();

        // Follow-up data
        $data['todays_followups'] = \App\Models\Followup::whereDate('followup_date', today())->where('status', 'pending')->get();
        $data['upcoming_followups'] = \App\Models\Followup::whereDate('followup_date', '>', today())->where('status', 'pending')->limit(5)->get();
        $data['missed_followups'] = \App\Models\Followup::whereDate('followup_date', '<', today())->where('status', 'pending')->limit(5)->get();

        // Top employees
        $data['top_employees'] = User::where('role', 'employee')->withCount('completedTickets')
            ->orderBy('completed_tickets_count', 'desc')
            ->limit(5)
            ->get();

        // Recent activities
        $data['recent_leads'] = Lead::orderBy('created_at', 'desc')->limit(5)->get();
        $data['pending_confirmations'] = Confirmation::where('status', 'pending')->limit(5)->get();
        $data['recent_collections'] = Collection::orderBy('created_at', 'desc')->limit(5)->get();

        return view('dashboards.super-admin', $data);
    }

    private function branchAdminDashboard(): View
    {
        $branch = Auth::user()->branch;

        $data = [
            'branch_leads' => Lead::where('branch_id', $branch->id)->count(),
            'active_tickets' => Ticket::whereHas('lead', function ($query) {
                $query->where('branch_id', Auth::user()->branch_id);
            })->whereIn('status', ['assigned', 'in_progress', 'survey_running', 'verification', 'ready_for_closure'])->count(),
            'completed_tickets' => Ticket::whereHas('lead', function ($query) {
                $query->where('branch_id', Auth::user()->branch_id);
            })->where('status', 'completed')->count(),
            'branch_collections' => Ticket::whereHas('lead', function ($query) {
                $query->where('branch_id', Auth::user()->branch_id);
            })->sum('paid_amount') + Collection::whereNull('ticket_id')->whereHas('account.lead', function ($query) {
                $query->where('branch_id', Auth::user()->branch_id);
            })->sum('amount'),
            'branch_expenses' => Expense::where('branch_id', $branch->id)->sum('amount') ?? 0,
        ];

        $data['branch_profit'] = $data['branch_collections'] - $data['branch_expenses'];

        // Follow-up data
        $data['todays_followups'] = \App\Models\Followup::whereHas('lead', function ($query) {
            $query->where('branch_id', Auth::user()->branch_id);
        })->where('status', 'pending')
            ->whereDate('followup_date', today())
            ->limit(5)
            ->get();
        $data['upcoming_followups'] = \App\Models\Followup::whereHas('lead', function ($query) {
            $query->where('branch_id', Auth::user()->branch_id);
        })->where('status', 'pending')
            ->whereDate('followup_date', '>', today())
            ->limit(5)
            ->get();
        $data['missed_followups'] = \App\Models\Followup::whereHas('lead', function ($query) {
            $query->where('branch_id', Auth::user()->branch_id);
        })->where('status', 'pending')
            ->whereDate('followup_date', '<', today())
            ->limit(5)
            ->get();

        // Today's tasks
        $data['todays_tasks'] = Task::where('created_by', Auth::id())
            ->whereDate('start_date', '<=', today())
            ->whereDate('due_date', '>=', today())
            ->limit(5)
            ->get();

        // Pending confirmations
        $data['pending_confirmations'] = Confirmation::where('status', 'pending')
            ->whereHas('lead', function ($query) {
                $query->where('branch_id', Auth::user()->branch_id);
            })->limit(5)->get();

        return view('dashboards.branch-admin', $data);
    }

    private function employeeDashboard(): View
    {
        /** @var User $user */
        $user = Auth::user();

        $data = [
            'assigned_tickets_count' => Ticket::where('assigned_employee_id', $user->id)->count(),
            'active_tickets' => Ticket::where('assigned_employee_id', $user->id)
                ->whereIn('status', ['assigned', 'in_progress', 'survey_running', 'verification', 'ready_for_closure'])
                ->count(),
            'completed_tickets' => Ticket::where('assigned_employee_id', $user->id)
                ->where('status', 'completed')
                ->count(),
            'assigned_tasks' => Task::where('assigned_employee_id', $user->id)->count(),
            'pending_tasks' => Task::where('assigned_employee_id', $user->id)
                ->where('status', 'pending')
                ->count(),
            'completed_tasks' => Task::where('assigned_employee_id', $user->id)
                ->where('status', 'completed')
                ->count(),
        ];

        // Get current month target and achievement
        $currentMonth = now()->month;
        $currentYear = now()->year;
        $target = \App\Models\Target::where('employee_id', $user->id)
            ->where('year', $currentYear)
            ->where('month', $currentMonth)
            ->first();

        $data['monthly_target'] = $target?->target_amount ?? 0;
        $data['achievement'] = $target?->achievement_amount ?? 0;
        $data['achievement_percentage'] = $target?->achievement_percentage ?? 0;

        // Get incentive
        $incentive = \App\Models\Incentive::where('employee_id', $user->id)
            ->where('year', $currentYear)
            ->where('month', $currentMonth)
            ->first();

        $data['incentive_earned'] = $incentive?->incentive_amount ?? 0;

        // Follow-up data for employee
        $data['todays_followups'] = \App\Models\Followup::whereHas('lead', function ($query) use ($user) {
            $query->where('assigned_employee_id', $user->id);
        })->where('status', 'pending')
            ->whereDate('followup_date', today())
            ->limit(5)
            ->get();
        $data['upcoming_followups'] = \App\Models\Followup::whereHas('lead', function ($query) use ($user) {
            $query->where('assigned_employee_id', $user->id);
        })->where('status', 'pending')
            ->whereDate('followup_date', '>', today())
            ->limit(5)
            ->get();
        $data['missed_followups'] = \App\Models\Followup::whereHas('lead', function ($query) use ($user) {
            $query->where('assigned_employee_id', $user->id);
        })->where('status', 'pending')
            ->whereDate('followup_date', '<', today())
            ->limit(5)
            ->get();

        // Today's tasks
        $data['todays_tasks'] = Task::where('assigned_employee_id', $user->id)
            ->whereDate('start_date', '<=', today())
            ->whereDate('due_date', '>=', today())
            ->limit(5)
            ->get();

        // Assigned tickets (collection for display)
        $data['assigned_tickets_list'] = Ticket::where('assigned_employee_id', $user->id)
            ->limit(5)
            ->get();

        // For the card, use the count
        $data['assigned_tickets'] = $data['assigned_tickets_count'];

        // Notifications
        $data['notifications'] = \App\Models\CrmNotification::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('dashboards.employee', $data);
    }

    private function getMonthlyLeads()
    {
        $months = [];
        $data = [];

        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $months[] = $date->format('M');
            $data[] = Lead::whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->count();
        }

        return ['months' => $months, 'data' => $data];
    }

    private function getMonthlyCollections()
    {
        $months = [];
        $data = [];

        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $months[] = $date->format('M');
            $data[] = Collection::whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->sum('amount');
        }

        return ['months' => $months, 'data' => $data];
    }

    private function getMonthlyExpenses()
    {
        $months = [];
        $data = [];

        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $months[] = $date->format('M');
            $data[] = Expense::whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->sum('amount');
        }

        return ['months' => $months, 'data' => $data];
    }
}
