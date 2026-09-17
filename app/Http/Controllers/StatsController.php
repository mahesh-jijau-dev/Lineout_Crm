<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class StatsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Return branch-wise collection totals.
     */
    public function collectionsByBranch(Request $request): JsonResponse
    {
        $user = Auth::user();

        $collectionTotals = DB::table('collections')
            ->select('account_id', DB::raw('SUM(amount) as total'))
            ->groupBy('account_id');

        $query = DB::table('accounts')
            ->leftJoinSub($collectionTotals, 'collection_totals', function ($join) {
                $join->on('collection_totals.account_id', '=', 'accounts.id');
            })
            ->join('leads', 'accounts.lead_id', '=', 'leads.id')
            ->join('branches', 'leads.branch_id', '=', 'branches.id')
            ->select('branches.id as branch_id', 'branches.name as branch_name', DB::raw('SUM(COALESCE(collection_totals.total, accounts.paid_amount, 0)) as total'))
            ->groupBy('branches.id', 'branches.name');

        if ($request->filled('branch_id') && $user->isSuperAdmin()) {
            $query->where('branches.id', $request->branch_id);
        }

        if ($user->isBranchAdmin() && !$user->isSuperAdmin()) {
            $query->where('branches.id', $user->branch_id);
        }

        $data = $query->get();

        return response()->json(['success' => true, 'data' => $data]);
    }

    /**
     * Return sales/collection totals by month for the last N months.
     */
    public function salesByMonth(Request $request): JsonResponse
    {
        $months = (int) $request->get('months', 6);
        $user = Auth::user();

        $collectionQuery = DB::table('collections')
            ->join('accounts', 'collections.account_id', '=', 'accounts.id')
            ->join('leads', 'accounts.lead_id', '=', 'leads.id')
            ->select(DB::raw("DATE_FORMAT(collections.payment_date, '%Y-%m') as ym"), DB::raw('SUM(collections.amount) as total'))
            ->groupBy('ym')
            ->orderBy('ym', 'asc');

        if ($request->filled('branch_id') && $user->isSuperAdmin()) {
            $collectionQuery->join('branches', 'leads.branch_id', '=', 'branches.id')
                ->where('branches.id', $request->branch_id);
        } elseif ($user->isBranchAdmin() && !$user->isSuperAdmin()) {
            $collectionQuery->join('branches', 'leads.branch_id', '=', 'branches.id')
                ->where('branches.id', $user->branch_id);
        }

        $from = now()->subMonths($months - 1)->startOfMonth()->toDateString();
        $to = now()->endOfMonth()->toDateString();

        $collectionQuery->whereBetween('collections.payment_date', [$from, $to]);

        $rows = $collectionQuery->get()->pluck('total', 'ym')->toArray();

        if (array_sum($rows) === 0) {
            $collectionTotals = DB::table('collections')
                ->select('account_id', DB::raw('SUM(amount) as total'))
                ->groupBy('account_id');

            $fallbackQuery = DB::table('accounts')
                ->leftJoinSub($collectionTotals, 'collection_totals', function ($join) {
                    $join->on('collection_totals.account_id', '=', 'accounts.id');
                })
                ->join('leads', 'accounts.lead_id', '=', 'leads.id')
                ->join('branches', 'leads.branch_id', '=', 'branches.id')
                ->whereNull('collection_totals.total')
                ->where('accounts.paid_amount', '>', 0)
                ->select(DB::raw("DATE_FORMAT(accounts.created_at, '%Y-%m') as ym"), DB::raw('SUM(accounts.paid_amount) as total'))
                ->groupBy('ym')
                ->orderBy('ym', 'asc');

            if ($request->filled('branch_id') && $user->isSuperAdmin()) {
                $fallbackQuery->where('branches.id', $request->branch_id);
            } elseif ($user->isBranchAdmin() && !$user->isSuperAdmin()) {
                $fallbackQuery->where('branches.id', $user->branch_id);
            }

            $fallbackQuery->whereBetween('accounts.created_at', [$from, $to]);
            $rows = $fallbackQuery->get()->pluck('total', 'ym')->toArray();
        }

        $labels = [];
        $values = [];
        for ($i = $months - 1; $i >= 0; $i--) {
            $m = now()->subMonths($i)->format('Y-m');
            $labels[] = now()->subMonths($i)->format('M Y');
            $values[] = isset($rows[$m]) ? (float) $rows[$m] : 0;
        }

        return response()->json(['success' => true, 'labels' => $labels, 'values' => $values]);
    }
}
