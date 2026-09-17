@extends('layouts.app')

@section('title', 'Dashboard - Branch Admin')
@section('page-title', 'Branch Admin Dashboard')

@section('content')

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <div class="space-y-5 sm:space-y-6">

        {{-- Welcome Bar --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-lg sm:text-xl font-bold text-slate-800">Good morning, {{ auth()->user()->name }} 👋</h2>
                <p class="text-xs sm:text-sm text-slate-400 mt-0.5">Here's your branch overview for today.</p>
            </div>
            <div
                class="flex items-center gap-2 text-xs text-slate-500 bg-white border border-slate-200 rounded-xl px-3.5 py-2 sm:px-4 sm:py-2.5 w-fit">
                <i class="fa-regular fa-calendar text-slate-400"></i>
                <span>{{ now()->format('l, d M Y') }}</span>
            </div>
        </div>

        {{-- Top KPI Cards --}}
        <div class="grid grid-cols-2 md:grid-cols-3 gap-3 sm:gap-4">

            <div
                class="relative bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 overflow-hidden group hover:border-violet-300 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300 col-span-2 md:col-span-1">
                <div
                    class="absolute top-0 right-0 w-20 h-20 sm:w-24 sm:h-24 bg-violet-50 rounded-full -mr-8 -mt-8 group-hover:bg-violet-100 transition-colors">
                </div>
                <div class="relative">
                    <div
                        class="w-9 h-9 sm:w-10 sm:h-10 bg-violet-100 rounded-xl flex items-center justify-center mb-3 sm:mb-4">
                        <i class="fa-solid fa-user-tie text-violet-600 text-sm sm:text-base"></i>
                    </div>
                    <p class="text-[10px] sm:text-xs font-semibold text-slate-400 uppercase tracking-widest">Branch Leads
                    </p>
                    <p class="text-2xl sm:text-4xl font-black text-slate-800 mt-1">{{ $branch_leads }}</p>
                    <div class="mt-2 sm:mt-3 flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 bg-violet-500 rounded-full flex-shrink-0"></span>
                        <span class="text-[11px] sm:text-xs text-slate-400 truncate">In pipeline</span>
                    </div>
                </div>
            </div>

            <div
                class="relative bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 overflow-hidden group hover:border-amber-300 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300">
                <div
                    class="absolute top-0 right-0 w-20 h-20 sm:w-24 sm:h-24 bg-amber-50 rounded-full -mr-8 -mt-8 group-hover:bg-amber-100 transition-colors">
                </div>
                <div class="relative">
                    <div
                        class="w-9 h-9 sm:w-10 sm:h-10 bg-amber-100 rounded-xl flex items-center justify-center mb-3 sm:mb-4">
                        <i class="fa-solid fa-ticket text-amber-600 text-sm sm:text-base"></i>
                    </div>
                    <p class="text-[10px] sm:text-xs font-semibold text-slate-400 uppercase tracking-widest">Active Tickets
                    </p>
                    <p class="text-2xl sm:text-4xl font-black text-slate-800 mt-1">{{ $active_tickets }}</p>
                    <div class="mt-2 sm:mt-3 flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 bg-amber-500 rounded-full flex-shrink-0"></span>
                        <span class="text-[11px] sm:text-xs text-slate-400 truncate">In progress</span>
                    </div>
                </div>
            </div>

            <div
                class="relative bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 overflow-hidden group hover:border-emerald-300 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300">
                <div
                    class="absolute top-0 right-0 w-20 h-20 sm:w-24 sm:h-24 bg-emerald-50 rounded-full -mr-8 -mt-8 group-hover:bg-emerald-100 transition-colors">
                </div>
                <div class="relative">
                    <div
                        class="w-9 h-9 sm:w-10 sm:h-10 bg-emerald-100 rounded-xl flex items-center justify-center mb-3 sm:mb-4">
                        <i class="fa-solid fa-circle-check text-emerald-600 text-sm sm:text-base"></i>
                    </div>
                    <p class="text-[10px] sm:text-xs font-semibold text-slate-400 uppercase tracking-widest">Completed
                        Tickets</p>
                    <p class="text-2xl sm:text-4xl font-black text-slate-800 mt-1">{{ $completed_tickets }}</p>
                    <div class="mt-2 sm:mt-3 flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full flex-shrink-0"></span>
                        <span class="text-[11px] sm:text-xs text-slate-400 truncate">Done</span>
                    </div>
                </div>
            </div>

        </div>

        {{-- Finance Stats --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4">

            <div
                class="bg-white rounded-2xl border border-slate-200 p-3.5 sm:p-4 flex flex-col gap-2 hover:shadow-md transition-all">
                <div class="flex items-center justify-between">
                    <span
                        class="text-[10px] sm:text-xs font-semibold text-slate-400 uppercase tracking-widest">Collections</span>
                    <i class="fa-solid fa-indian-rupee-sign text-emerald-400 text-sm flex-shrink-0"></i>
                </div>
                <p class="text-xl sm:text-2xl font-black text-emerald-600 truncate">
                    ₹{{ number_format($branch_collections, 0) }}</p>
                <div class="h-1 rounded-full bg-emerald-100">
                    <div class="h-1 rounded-full bg-emerald-500" style="width: 70%"></div>
                </div>
            </div>

            <div
                class="bg-white rounded-2xl border border-slate-200 p-3.5 sm:p-4 flex flex-col gap-2 hover:shadow-md transition-all">
                <div class="flex items-center justify-between">
                    <span
                        class="text-[10px] sm:text-xs font-semibold text-slate-400 uppercase tracking-widest">Expenses</span>
                    <i class="fa-solid fa-arrow-trend-up text-red-400 text-sm flex-shrink-0"></i>
                </div>
                <p class="text-xl sm:text-2xl font-black text-red-600 truncate">₹{{ number_format($branch_expenses, 0) }}
                </p>
                <div class="h-1 rounded-full bg-red-100">
                    <div class="h-1 rounded-full bg-red-500" style="width: 85%"></div>
                </div>
            </div>

            <div
                class="bg-white rounded-2xl border border-slate-200 p-3.5 sm:p-4 flex flex-col gap-2 hover:shadow-md transition-all">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] sm:text-xs font-semibold text-slate-400 uppercase tracking-widest">Branch
                        Profit</span>
                    <i
                        class="fa-solid fa-chart-line {{ $branch_profit >= 0 ? 'text-blue-400' : 'text-red-400' }} text-sm flex-shrink-0"></i>
                </div>
                <p
                    class="text-xl sm:text-2xl font-black {{ $branch_profit >= 0 ? 'text-blue-600' : 'text-red-600' }} truncate">
                    ₹{{ number_format($branch_profit, 0) }}</p>
                <div class="h-1 rounded-full bg-blue-100">
                    <div class="h-1 rounded-full bg-blue-500" style="width: 30%"></div>
                </div>
            </div>

        </div>

        {{-- Charts: Branch Collections & Sales Trend --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-3 sm:gap-4">
            <div class="bg-white rounded-2xl border border-slate-200 p-4 relative">
                <div class="flex items-center justify-between mb-3">
                    <h4 class="text-sm font-semibold text-slate-700">This Branch Collections</h4>
                    <div class="text-sm text-slate-500">{{ auth()->user()->branch?->name ?? 'Branch' }}</div>
                </div>
                <div class="h-64">
                    <canvas id="chartBranchCollections" role="img" aria-label="This branch collections chart showing total collected amount"></canvas>
                </div>
                <p id="branchCollectionsSummary" class="sr-only" aria-live="polite">Branch collections summary will appear here.</p>
                <div id="branchCollectionsOverlay" class="absolute inset-0 flex items-center justify-center bg-white/70" style="display:none;">
                    <div id="branchCollectionsOverlayText" class="text-sm text-slate-500">Loading...</div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-4 relative">
                <div class="flex items-center justify-between mb-3">
                    <h4 class="text-sm font-semibold text-slate-700">Sales Trend (last 6 months)</h4>
                    <div class="text-sm text-slate-500">Branch</div>
                </div>
                <div class="h-64">
                    <canvas id="chartBranchSalesTrend" role="img" aria-label="Branch sales trend for last 6 months showing monthly collections"></canvas>
                </div>
                <p id="branchSalesSummary" class="sr-only" aria-live="polite">Branch sales summary will appear here.</p>
                <div id="branchSalesOverlay" class="absolute inset-0 flex items-center justify-center bg-white/70" style="display:none;">
                    <div id="branchSalesOverlayText" class="text-sm text-slate-500">Loading...</div>
                </div>
            </div>
        </div>

        {{-- Today's Followups + Tasks + Confirmations --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-3 sm:gap-4">

            {{-- Today's Followups (2 cols) --}}
            <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 overflow-hidden">
                <div
                    class="px-4 sm:px-5 py-3.5 sm:py-4 border-b border-slate-100 bg-slate-50 flex items-center justify-between">
                    <div class="flex items-center gap-2 sm:gap-2.5 min-w-0">
                        <div class="w-7 h-7 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-calendar-day text-blue-600 text-xs"></i>
                        </div>
                        <h3 class="text-sm font-bold text-slate-700 truncate">Today's Follow-ups</h3>
                    </div>
                    <span
                        class="text-xs bg-blue-600 text-white font-bold px-2.5 py-1 rounded-full flex-shrink-0 ml-2">{{ $todays_followups->count() }}</span>
                </div>
                <div class="divide-y divide-slate-100 max-h-80 overflow-y-auto">
                    @forelse($todays_followups as $followup)
                        <div
                            class="px-4 sm:px-5 py-3.5 flex items-center justify-between gap-2 hover:bg-blue-50/40 transition-colors">
                            <div class="flex items-center gap-3 min-w-0">
                                <div
                                    class="w-9 h-9 rounded-xl bg-blue-100 flex items-center justify-center text-blue-700 text-sm font-black flex-shrink-0">
                                    {{ strtoupper(substr($followup->lead->name, 0, 1)) }}
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-slate-800 truncate">{{ $followup->lead->name }}
                                    </p>
                                    <p class="text-xs text-slate-400 flex items-center gap-1">
                                        <i class="fa-solid fa-mobile-screen text-[10px]"></i>
                                        {{ $followup->lead->mobile_number }}
                                    </p>
                                </div>
                            </div>
                            <div class="text-right flex flex-col items-end gap-1.5 flex-shrink-0">
                                <span class="text-xs font-bold text-blue-600 flex items-center gap-1 whitespace-nowrap">
                                    <i class="fa-regular fa-clock text-[10px]"></i>
                                    {{ $followup->followup_date->format('H:i') }}
                                </span>
                                <span
                                    class="text-xs bg-sky-50 text-sky-700 font-semibold px-2.5 py-1 rounded-lg border border-sky-100 whitespace-nowrap">
                                    {{ ucfirst($followup->type) }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="px-5 py-12 text-center">
                            <i class="fa-regular fa-calendar-check text-slate-200 text-4xl mb-3"></i>
                            <p class="text-sm text-slate-400 font-medium">No follow-ups today</p>
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Tasks + Confirmations stacked --}}
            <div class="flex flex-col gap-3 sm:gap-4">

                {{-- Today's Tasks --}}
                <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden flex-1">
                    <div
                        class="px-4 sm:px-5 py-3.5 sm:py-4 border-b border-slate-100 bg-slate-50 flex items-center justify-between">
                        <div class="flex items-center gap-2 sm:gap-2.5 min-w-0">
                            <div class="w-7 h-7 bg-violet-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i class="fa-solid fa-list-check text-violet-600 text-xs"></i>
                            </div>
                            <h3 class="text-sm font-bold text-slate-700 truncate">Today's Tasks</h3>
                        </div>
                        <span
                            class="text-xs bg-violet-600 text-white font-bold px-2.5 py-1 rounded-full flex-shrink-0 ml-2">{{ $todays_tasks->count() }}</span>
                    </div>
                    <div class="divide-y divide-slate-100 max-h-48 overflow-y-auto">
                        @forelse($todays_tasks as $task)
                            <div
                                class="px-4 sm:px-5 py-3 flex items-center justify-between gap-2 hover:bg-slate-50 transition-colors">
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-slate-800 truncate">{{ $task->title }}</p>
                                    <p class="text-xs mt-0.5">
                                        Priority:
                                        <span
                                            class="font-semibold {{ $task->priority === 'high' ? 'text-red-600' : ($task->priority === 'medium' ? 'text-amber-600' : 'text-slate-500') }}">
                                            {{ ucfirst($task->priority) }}
                                        </span>
                                    </p>
                                </div>
                                <i
                                    class="fa-solid {{ $task->priority === 'high' ? 'fa-circle-exclamation text-red-400' : ($task->priority === 'medium' ? 'fa-circle-dot text-amber-400' : 'fa-circle text-slate-300') }} text-sm flex-shrink-0"></i>
                            </div>
                        @empty
                            <div class="px-5 py-8 text-center">
                                <p class="text-sm text-slate-400">No tasks today</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- Pending Confirmations --}}
                <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden flex-1">
                    <div
                        class="px-4 sm:px-5 py-3.5 sm:py-4 border-b border-slate-100 bg-slate-50 flex items-center justify-between">
                        <div class="flex items-center gap-2 sm:gap-2.5 min-w-0">
                            <div class="w-7 h-7 bg-amber-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i class="fa-solid fa-file-signature text-amber-600 text-xs"></i>
                            </div>
                            <h3 class="text-sm font-bold text-slate-700 truncate">Pending Confirmations</h3>
                        </div>
                        <span
                            class="text-xs bg-amber-500 text-white font-bold px-2.5 py-1 rounded-full flex-shrink-0 ml-2">{{ $pending_confirmations->count() }}</span>
                    </div>
                    <div class="divide-y divide-slate-100 max-h-48 overflow-y-auto">
                        @forelse($pending_confirmations as $confirmation)
                            <div
                                class="px-4 sm:px-5 py-3 flex items-center justify-between gap-2 hover:bg-amber-50/40 transition-colors">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <div
                                        class="w-7 h-7 rounded-lg bg-amber-100 flex items-center justify-center text-amber-700 text-xs font-black flex-shrink-0">
                                        {{ strtoupper(substr($confirmation->lead->name, 0, 1)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-sm font-semibold text-slate-800 truncate">
                                            {{ $confirmation->lead->name }}
                                        </p>
                                        <p class="text-xs text-slate-400 flex items-center gap-1">
                                            <i class="fa-regular fa-calendar text-[10px]"></i>
                                            {{ $confirmation->created_at->format('d M Y') }}
                                        </p>
                                    </div>
                                </div>
                                <span
                                    class="text-xs bg-amber-50 text-amber-700 font-semibold px-2 py-1 rounded-lg border border-amber-100 flex-shrink-0">Pending</span>
                            </div>
                        @empty
                            <div class="px-5 py-8 text-center">
                                <p class="text-sm text-slate-400">No pending confirmations</p>
                            </div>
                        @endforelse
                    </div>
                </div>

            </div>

        </div>

    </div>

@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        (function(){
            const branchId = '{{ auth()->user()->branch_id }}';
            const collectionsCtx = document.getElementById('chartBranchCollections')?.getContext('2d');
            const salesCtx = document.getElementById('chartBranchSalesTrend')?.getContext('2d');
            let collectionsChart = null;
            let salesChart = null;

            async function loadBranchCollections(){
                const overlay = document.getElementById('branchCollectionsOverlay');
                const overlayText = document.getElementById('branchCollectionsOverlayText');
                overlayText.textContent = 'Loading...';
                overlay.style.display = 'flex';

                try {
                    const url = `/api/stats/collections-by-branch?branch_id=${branchId}`;
                    const res = await fetch(url);
                    if(!res.ok) throw new Error('HTTP ' + res.status);
                    const json = await res.json();
                    const row = json.data[0] || { branch_name: 'This Branch', total: 0 };

                    if(!json.data.length || parseFloat(row.total) === 0){
                        overlayText.textContent = 'No data to display';
                        if(collectionsChart) { collectionsChart.destroy(); collectionsChart = null; }
                        return;
                    }

                    if(collectionsChart) collectionsChart.destroy();
                    collectionsChart = new Chart(collectionsCtx, {
                        type: 'doughnut',
                        data: { labels: [row.branch_name], datasets: [{ data: [parseFloat(row.total || 0)], backgroundColor: ['#10B981'] }] },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: { display: true, position: 'bottom' },
                                tooltip: {
                                    callbacks: {
                                        label: function(ctx){ const v = ctx.dataset.data[ctx.dataIndex]; return ctx.label + ': ' + formatCurrency(v); }
                                    }
                                }
                            }
                        }
                    });
                    try{
                        const total = parseFloat(row.total || 0);
                        const summaryEl = document.getElementById('branchCollectionsSummary');
                        if(summaryEl){ summaryEl.textContent = `Total collections for this branch ${formatCurrency(total)}.`; }
                    }catch(e){console.error(e)}
                    overlay.style.display = 'none';
                } catch (err) {
                    overlayText.textContent = 'Failed to load';
                    console.error('Branch collections error', err);
                }
            }

            async function loadBranchSales(){
                const overlay = document.getElementById('branchSalesOverlay');
                const overlayText = document.getElementById('branchSalesOverlayText');
                overlayText.textContent = 'Loading...';
                overlay.style.display = 'flex';

                try {
                    const url = `/api/stats/sales-by-month?months=6&branch_id=${branchId}`;
                    const res = await fetch(url);
                    if(!res.ok) throw new Error('HTTP ' + res.status);
                    const json = await res.json();
                    const labels = json.labels;
                    const values = json.values;

                    if(!labels.length || values.reduce((a,b)=>a+b,0) === 0){
                        overlayText.textContent = 'No data to display';
                        if(salesChart) { salesChart.destroy(); salesChart = null; }
                        return;
                    }

                    if(salesChart) salesChart.destroy();
                    salesChart = new Chart(salesCtx, {
                        type: 'line',
                        data: { labels, datasets: [{ label: 'Collections (₹)', data: values, borderColor: '#2563EB', backgroundColor: 'rgba(37,99,235,0.08)', fill: true, tension: 0.3 }] },
                        options: {
                            responsive: true,
                            interaction: { mode: 'index', intersect: false },
                            plugins: {
                                legend: { display: false, position: 'bottom' },
                                tooltip: {
                                    callbacks: {
                                        label: function(ctx){ const v = ctx.parsed && ctx.parsed.y !== undefined ? ctx.parsed.y : ctx.raw; return formatCurrency(v); }
                                    }
                                }
                            },
                            scales: {
                                y: { ticks: { callback: function(v){ return formatCurrency(v); } } }
                            }
                        }
                    });
                    try{
                        const total = values.reduce((a,b)=>a + (Number(b)||0),0);
                        const summaryEl = document.getElementById('branchSalesSummary');
                        if(summaryEl){ summaryEl.textContent = `Total across months ${formatCurrency(total)} for this branch.`; }
                    }catch(e){console.error(e)}
                    overlay.style.display = 'none';
                } catch (err) {
                    overlayText.textContent = 'Failed to load';
                    console.error('Branch sales error', err);
                }
            }

            document.addEventListener('DOMContentLoaded', function(){
                if(branchId){
                    loadBranchCollections();
                    loadBranchSales();
                }
            });
        })();
    </script>
@endpush
