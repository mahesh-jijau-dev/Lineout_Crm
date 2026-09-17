@extends('layouts.app')

@section('title', 'Dashboard - Super Admin')
@section('page-title', 'Super Admin Dashboard')

@section('content')

    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <div class="space-y-5 sm:space-y-6">

        {{-- Welcome Bar --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-lg sm:text-xl font-bold text-slate-800">Good morning, {{ auth()->user()->name }} 👋</h2>
                <p class="text-xs sm:text-sm text-slate-400 mt-0.5">Here's what's happening across your branches today.</p>
            </div>
            <div
                class="flex items-center gap-2 text-xs text-slate-500 bg-white border border-slate-200 rounded-xl px-3.5 py-2 sm:px-4 sm:py-2.5 w-fit">
                <i class="fa-regular fa-calendar text-slate-400"></i>
                <span>{{ now()->format('l, d M Y') }}</span>
            </div>
        </div>

        {{-- Top KPI Cards --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">

            <div
                class="relative bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 overflow-hidden group hover:border-blue-300 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300">
                <div
                    class="absolute top-0 right-0 w-20 h-20 sm:w-24 sm:h-24 bg-blue-50 rounded-full -mr-8 -mt-8 group-hover:bg-blue-100 transition-colors">
                </div>
                <div class="relative">
                    <div
                        class="w-9 h-9 sm:w-10 sm:h-10 bg-blue-100 rounded-xl flex items-center justify-center mb-3 sm:mb-4">
                        <i class="fa-solid fa-code-branch text-blue-600 text-sm sm:text-base"></i>
                    </div>
                    <p class="text-[10px] sm:text-xs font-semibold text-slate-400 uppercase tracking-widest">Branches</p>
                    <p class="text-2xl sm:text-4xl font-black text-slate-800 mt-1">{{ $total_branches }}</p>
                    <div class="mt-2 sm:mt-3 flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 bg-blue-500 rounded-full flex-shrink-0"></span>
                        <span class="text-[11px] sm:text-xs text-slate-400 truncate">All active</span>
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
                        <i class="fa-solid fa-users text-emerald-600 text-sm sm:text-base"></i>
                    </div>
                    <p class="text-[10px] sm:text-xs font-semibold text-slate-400 uppercase tracking-widest">Employees</p>
                    <p class="text-2xl sm:text-4xl font-black text-slate-800 mt-1">{{ $total_employees }}</p>
                    <div class="mt-2 sm:mt-3 flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full flex-shrink-0"></span>
                        <span class="text-[11px] sm:text-xs text-slate-400 truncate">Across all branches</span>
                    </div>
                </div>
            </div>

            <div
                class="relative bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 overflow-hidden group hover:border-violet-300 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300">
                <div
                    class="absolute top-0 right-0 w-20 h-20 sm:w-24 sm:h-24 bg-violet-50 rounded-full -mr-8 -mt-8 group-hover:bg-violet-100 transition-colors">
                </div>
                <div class="relative">
                    <div
                        class="w-9 h-9 sm:w-10 sm:h-10 bg-violet-100 rounded-xl flex items-center justify-center mb-3 sm:mb-4">
                        <i class="fa-solid fa-user-tie text-violet-600 text-sm sm:text-base"></i>
                    </div>
                    <p class="text-[10px] sm:text-xs font-semibold text-slate-400 uppercase tracking-widest">Total Leads</p>
                    <p class="text-2xl sm:text-4xl font-black text-slate-800 mt-1">{{ $total_leads }}</p>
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
                        <i class="fa-solid fa-circle-check text-amber-600 text-sm sm:text-base"></i>
                    </div>
                    <p class="text-[10px] sm:text-xs font-semibold text-slate-400 uppercase tracking-widest">Finalized</p>
                    <p class="text-2xl sm:text-4xl font-black text-slate-800 mt-1">{{ $finalized_leads }}</p>
                    <div class="mt-2 sm:mt-3 flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 bg-amber-500 rounded-full flex-shrink-0"></span>
                        <span class="text-[11px] sm:text-xs text-slate-400 truncate">Closed leads</span>
                    </div>
                </div>
            </div>

        </div>

        {{-- Finance + Ticket Row --}}
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3 sm:gap-4">

            <div
                class="bg-white rounded-2xl border border-slate-200 p-3.5 sm:p-4 flex flex-col gap-2 hover:shadow-md transition-all">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] sm:text-xs font-semibold text-slate-400 uppercase tracking-widest">Active
                        Tickets</span>
                    <i class="fa-solid fa-ticket text-red-400 text-sm flex-shrink-0"></i>
                </div>
                <p class="text-2xl sm:text-3xl font-black text-red-600">{{ $active_tickets }}</p>
                <div class="h-1 rounded-full bg-red-100">
                    <div class="h-1 rounded-full bg-red-500" style="width: 60%"></div>
                </div>
            </div>

            <div
                class="bg-white rounded-2xl border border-slate-200 p-3.5 sm:p-4 flex flex-col gap-2 hover:shadow-md transition-all">
                <div class="flex items-center justify-between">
                    <span
                        class="text-[10px] sm:text-xs font-semibold text-slate-400 uppercase tracking-widest">Completed</span>
                    <i class="fa-solid fa-clipboard-check text-emerald-400 text-sm flex-shrink-0"></i>
                </div>
                <p class="text-2xl sm:text-3xl font-black text-emerald-600">{{ $completed_tickets }}</p>
                <div class="h-1 rounded-full bg-emerald-100">
                    <div class="h-1 rounded-full bg-emerald-500" style="width: 80%"></div>
                </div>
            </div>

            <div
                class="bg-white rounded-2xl border border-slate-200 p-3.5 sm:p-4 flex flex-col gap-2 hover:shadow-md transition-all">
                <div class="flex items-center justify-between">
                    <span
                        class="text-[10px] sm:text-xs font-semibold text-slate-400 uppercase tracking-widest">Pending</span>
                    <i class="fa-solid fa-hourglass-half text-amber-400 text-sm flex-shrink-0"></i>
                </div>
                <p class="text-2xl sm:text-3xl font-black text-amber-600">{{ $pending_confirmations->count() }}</p>
                <div class="h-1 rounded-full bg-amber-100">
                    <div class="h-1 rounded-full bg-amber-500" style="width: 40%"></div>
                </div>
            </div>

            <div
                class="bg-white rounded-2xl border border-slate-200 p-3.5 sm:p-4 flex flex-col gap-2 hover:shadow-md transition-all">
                <div class="flex items-center justify-between">
                    <span
                        class="text-[10px] sm:text-xs font-semibold text-slate-400 uppercase tracking-widest">Collection</span>
                    <i class="fa-solid fa-indian-rupee-sign text-emerald-400 text-sm flex-shrink-0"></i>
                </div>
                <p class="text-base sm:text-lg font-black text-emerald-600 truncate">
                    ₹{{ number_format($total_collection, 0) }}</p>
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
                <p class="text-base sm:text-lg font-black text-red-600 truncate">₹{{ number_format($total_expenses, 0) }}
                </p>
                <div class="h-1 rounded-full bg-red-100">
                    <div class="h-1 rounded-full bg-red-500" style="width: 85%"></div>
                </div>
            </div>

            <div
                class="bg-white rounded-2xl border border-slate-200 p-3.5 sm:p-4 flex flex-col gap-2 hover:shadow-md transition-all">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] sm:text-xs font-semibold text-slate-400 uppercase tracking-widest">Net
                        Profit</span>
                    <i
                        class="fa-solid fa-chart-line {{ $net_profit >= 0 ? 'text-blue-400' : 'text-red-400' }} text-sm flex-shrink-0"></i>
                </div>
                <p
                    class="text-base sm:text-lg font-black {{ $net_profit >= 0 ? 'text-blue-600' : 'text-red-600' }} truncate">
                    ₹{{ number_format($net_profit, 0) }}</p>
                <div class="h-1 rounded-full bg-blue-100">
                    <div class="h-1 rounded-full bg-blue-500" style="width: 30%"></div>
                </div>
            </div>

        </div>

        {{-- Charts: Collections by Branch & Sales Trend --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-3 sm:gap-4">
            <div class="bg-white rounded-2xl border border-slate-200 p-4 relative">
                <div class="flex items-center justify-between mb-3">
                    <h4 class="text-sm font-semibold text-slate-700">Collections by Branch</h4>
                    <select id="sa-branch-filter" class="text-sm bg-slate-50 border border-slate-200 rounded-xl px-3 py-1">
                        <option value="">All Branches</option>
                        @foreach(
                            \App\Models\Branch::where('status','active')->get() as $b)
                            <option value="{{ $b->id }}">{{ $b->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="h-64">
                    <canvas id="chartCollectionsByBranch" role="img" aria-label="Collections by branch chart showing collection amounts per branch"></canvas>
                </div>
                <p id="collectionsSummary" class="sr-only" aria-live="polite">Collections summary will appear here.</p>
                <div id="collectionsOverlay" class="absolute inset-0 flex items-center justify-center bg-white/70" style="display:none;">
                    <div id="collectionsOverlayText" class="text-sm text-slate-500">Loading...</div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-4 relative">
                <div class="flex items-center justify-between mb-3">
                    <h4 class="text-sm font-semibold text-slate-700">Sales Trend (last 6 months)</h4>
                    <div class="text-sm text-slate-500">Auto</div>
                </div>
                <div class="h-64">
                    <canvas id="chartSalesTrend" role="img" aria-label="Sales trend chart for last 6 months showing monthly collections"></canvas>
                </div>
                <p id="salesSummary" class="sr-only" aria-live="polite">Sales summary will appear here.</p>
                <div id="salesOverlay" class="absolute inset-0 flex items-center justify-center bg-white/70" style="display:none;">
                    <div id="salesOverlayText" class="text-sm text-slate-500">Loading...</div>
                </div>
            </div>
        </div>

        {{-- Follow-ups --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-3 sm:gap-4">

            {{-- Today --}}
            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
                <div
                    class="px-4 sm:px-5 py-3.5 sm:py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50">
                    <div class="flex items-center gap-2 sm:gap-2.5 min-w-0">
                        <div class="w-7 h-7 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-calendar-day text-blue-600 text-xs"></i>
                        </div>
                        <h3 class="text-sm font-bold text-slate-700 truncate">Today's Follow-ups</h3>
                    </div>
                    <span
                        class="text-xs bg-blue-600 text-white font-bold px-2.5 py-1 rounded-full flex-shrink-0 ml-2">{{ $todays_followups->count() }}</span>
                </div>
                <div class="divide-y divide-slate-100 max-h-72 overflow-y-auto">
                    @forelse($todays_followups as $followup)
                        <div
                            class="px-4 sm:px-5 py-3.5 flex items-center justify-between gap-2 hover:bg-blue-50/50 transition-colors">
                            <div class="flex items-center gap-3 min-w-0">
                                <div
                                    class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-700 text-xs font-black flex-shrink-0">
                                    {{ strtoupper(substr($followup->lead->name, 0, 1)) }}
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-slate-800 truncate">{{ $followup->lead->name }}
                                    </p>
                                    <p class="text-xs text-slate-400 flex items-center gap-1">
                                        <i class="fa-solid fa-phone text-[10px]"></i> {{ $followup->type }}
                                    </p>
                                </div>
                            </div>
                            <span
                                class="text-xs bg-blue-50 text-blue-700 font-semibold px-2.5 py-1 rounded-lg border border-blue-100 flex-shrink-0">Today</span>
                        </div>
                    @empty
                        <div class="px-5 py-12 text-center">
                            <i class="fa-regular fa-calendar-check text-slate-200 text-4xl mb-3"></i>
                            <p class="text-sm text-slate-400 font-medium">No follow-ups today</p>
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Upcoming --}}
            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
                <div
                    class="px-4 sm:px-5 py-3.5 sm:py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50">
                    <div class="flex items-center gap-2 sm:gap-2.5 min-w-0">
                        <div class="w-7 h-7 bg-amber-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-clock text-amber-600 text-xs"></i>
                        </div>
                        <h3 class="text-sm font-bold text-slate-700 truncate">Upcoming Follow-ups</h3>
                    </div>
                    <span
                        class="text-xs bg-amber-500 text-white font-bold px-2.5 py-1 rounded-full flex-shrink-0 ml-2">{{ $upcoming_followups->count() }}</span>
                </div>
                <div class="divide-y divide-slate-100 max-h-72 overflow-y-auto">
                    @forelse($upcoming_followups as $followup)
                        <div
                            class="px-4 sm:px-5 py-3.5 flex items-center justify-between gap-2 hover:bg-amber-50/50 transition-colors">
                            <div class="flex items-center gap-3 min-w-0">
                                <div
                                    class="w-8 h-8 rounded-full bg-amber-100 flex items-center justify-center text-amber-700 text-xs font-black flex-shrink-0">
                                    {{ strtoupper(substr($followup->lead->name, 0, 1)) }}
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-slate-800 truncate">{{ $followup->lead->name }}
                                    </p>
                                    <p class="text-xs text-slate-400 flex items-center gap-1">
                                        <i class="fa-solid fa-tag text-[10px]"></i> {{ $followup->type }}
                                    </p>
                                </div>
                            </div>
                            <span
                                class="text-xs bg-amber-50 text-amber-700 font-semibold px-2.5 py-1 rounded-lg border border-amber-100 flex-shrink-0">
                                {{ \Illuminate\Support\Facades\Date::parse($followup->followup_date)->format('d M') }}
                            </span>
                        </div>
                    @empty
                        <div class="px-5 py-12 text-center">
                            <i class="fa-regular fa-clock text-slate-200 text-4xl mb-3"></i>
                            <p class="text-sm text-slate-400 font-medium">No upcoming follow-ups</p>
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Missed --}}
            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
                <div
                    class="px-4 sm:px-5 py-3.5 sm:py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50">
                    <div class="flex items-center gap-2 sm:gap-2.5 min-w-0">
                        <div class="w-7 h-7 bg-red-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-triangle-exclamation text-red-600 text-xs"></i>
                        </div>
                        <h3 class="text-sm font-bold text-slate-700 truncate">Missed Follow-ups</h3>
                    </div>
                    <span
                        class="text-xs bg-red-600 text-white font-bold px-2.5 py-1 rounded-full flex-shrink-0 ml-2">{{ $missed_followups->count() }}</span>
                </div>
                <div class="divide-y divide-slate-100 max-h-72 overflow-y-auto">
                    @forelse($missed_followups as $followup)
                        <div
                            class="px-4 sm:px-5 py-3.5 flex items-center justify-between gap-2 hover:bg-red-50/50 transition-colors">
                            <div class="flex items-center gap-3 min-w-0">
                                <div
                                    class="w-8 h-8 rounded-full bg-red-100 flex items-center justify-center text-red-700 text-xs font-black flex-shrink-0">
                                    {{ strtoupper(substr($followup->lead->name, 0, 1)) }}
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-slate-800 truncate">{{ $followup->lead->name }}
                                    </p>
                                    <p class="text-xs text-slate-400 flex items-center gap-1">
                                        <i class="fa-solid fa-tag text-[10px]"></i> {{ $followup->type }}
                                    </p>
                                </div>
                            </div>
                            <span
                                class="text-xs bg-red-50 text-red-700 font-semibold px-2.5 py-1 rounded-lg border border-red-100 flex-shrink-0">Missed</span>
                        </div>
                    @empty
                        <div class="px-5 py-12 text-center">
                            <i class="fa-solid fa-circle-check text-slate-200 text-4xl mb-3"></i>
                            <p class="text-sm text-slate-400 font-medium">No missed follow-ups</p>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>

        {{-- Recent Activity --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-3 sm:gap-4">

            {{-- Recent Leads --}}
            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
                <div
                    class="px-4 sm:px-5 py-3.5 sm:py-4 border-b border-slate-100 bg-slate-50 flex items-center justify-between">
                    <div class="flex items-center gap-2 sm:gap-2.5 min-w-0">
                        <div class="w-7 h-7 bg-violet-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-user-plus text-violet-600 text-xs"></i>
                        </div>
                        <h3 class="text-sm font-bold text-slate-700 truncate">Recent Leads</h3>
                    </div>
                    <a href="{{ route('leads.index') }}"
                        class="text-xs text-blue-600 hover:text-blue-700 font-semibold flex items-center gap-1 flex-shrink-0 ml-2">
                        <span class="hidden sm:inline">View all</span> <i class="fa-solid fa-arrow-right text-[10px]"></i>
                    </a>
                </div>
                <div class="divide-y divide-slate-100">
                    @foreach ($recent_leads as $lead)
                        <div
                            class="px-4 sm:px-5 py-3.5 flex items-center justify-between gap-2 hover:bg-slate-50 transition-colors">
                            <div class="flex items-center gap-3 min-w-0">
                                <div
                                    class="w-9 h-9 rounded-xl bg-violet-100 flex items-center justify-center text-violet-700 text-sm font-black flex-shrink-0">
                                    {{ strtoupper(substr($lead->name, 0, 1)) }}
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-slate-800 truncate">{{ $lead->name }}</p>
                                    <p class="text-xs text-slate-400 flex items-center gap-1">
                                        <i class="fa-solid fa-mobile-screen text-[10px]"></i> {{ $lead->mobile_number }}
                                    </p>
                                </div>
                            </div>
                            <span
                                class="text-xs bg-violet-50 text-violet-700 font-semibold px-2.5 py-1 rounded-lg border border-violet-100 whitespace-nowrap flex-shrink-0">
                                {{ ucfirst(str_replace('_', ' ', $lead->status)) }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Recent Collections --}}
            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
                <div
                    class="px-4 sm:px-5 py-3.5 sm:py-4 border-b border-slate-100 bg-slate-50 flex items-center justify-between">
                    <div class="flex items-center gap-2 sm:gap-2.5 min-w-0">
                        <div class="w-7 h-7 bg-emerald-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-sack-dollar text-emerald-600 text-xs"></i>
                        </div>
                        <h3 class="text-sm font-bold text-slate-700 truncate">Recent Collections</h3>
                    </div>
                </div>
                <div class="divide-y divide-slate-100">
                    @foreach ($recent_collections as $collection)
                        <div
                            class="px-4 sm:px-5 py-3.5 flex items-center justify-between gap-2 hover:bg-slate-50 transition-colors">
                            <div class="flex items-center gap-3 min-w-0">
                                <div
                                    class="w-9 h-9 rounded-xl bg-emerald-100 flex items-center justify-center flex-shrink-0">
                                    <i class="fa-solid fa-indian-rupee-sign text-emerald-600 text-sm"></i>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-slate-800 truncate">
                                        {{ $collection->account->lead->name }}
                                    </p>
                                    <p class="text-xs text-slate-400 flex items-center gap-1">
                                        <i class="fa-regular fa-calendar text-[10px]"></i>
                                        {{ $collection->created_at->format('d M Y') }}
                                    </p>
                                </div>
                            </div>
                            <span
                                class="text-sm font-black text-emerald-600 flex-shrink-0">₹{{ number_format($collection->amount, 0) }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Pending Confirmations --}}
            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
                <div
                    class="px-4 sm:px-5 py-3.5 sm:py-4 border-b border-slate-100 bg-slate-50 flex items-center justify-between">
                    <div class="flex items-center gap-2 sm:gap-2.5 min-w-0">
                        <div class="w-7 h-7 bg-amber-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-file-signature text-amber-600 text-xs"></i>
                        </div>
                        <h3 class="text-sm font-bold text-slate-700 truncate">Pending Confirmations</h3>
                    </div>
                    <a href="{{ route('confirmations.index') }}"
                        class="text-xs text-blue-600 hover:text-blue-700 font-semibold flex items-center gap-1 flex-shrink-0 ml-2">
                        <span class="hidden sm:inline">View all</span> <i class="fa-solid fa-arrow-right text-[10px]"></i>
                    </a>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse($pending_confirmations as $confirmation)
                        <div
                            class="px-4 sm:px-5 py-3.5 flex items-center justify-between gap-2 hover:bg-slate-50 transition-colors">
                            <div class="flex items-center gap-3 min-w-0">
                                <div
                                    class="w-9 h-9 rounded-xl bg-amber-100 flex items-center justify-center text-amber-700 text-sm font-black flex-shrink-0">
                                    {{ strtoupper(substr($confirmation->lead->name, 0, 1)) }}
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-slate-800 truncate">
                                        {{ $confirmation->lead->name }}</p>
                                    <p class="text-xs text-slate-400 flex items-center gap-1">
                                        <i class="fa-regular fa-calendar text-[10px]"></i> Due:
                                        {{ $confirmation->created_at->format('d M Y') }}
                                    </p>
                                </div>
                            </div>
                            <span
                                class="text-xs bg-amber-50 text-amber-700 font-semibold px-2.5 py-1 rounded-lg border border-amber-100 flex-shrink-0">Pending</span>
                        </div>
                    @empty
                        <div class="px-5 py-12 text-center">
                            <i class="fa-solid fa-circle-check text-slate-200 text-4xl mb-3"></i>
                            <p class="text-sm text-slate-400 font-medium">No pending confirmations</p>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>

    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        (function(){
            const collectionsCtx = document.getElementById('chartCollectionsByBranch')?.getContext('2d');
            const salesCtx = document.getElementById('chartSalesTrend')?.getContext('2d');
            let collectionsChart = null;
            let salesChart = null;

            async function loadCollections(branchId = ''){
                const overlay = document.getElementById('collectionsOverlay');
                const overlayText = document.getElementById('collectionsOverlayText');
                overlayText.textContent = 'Loading...';
                overlay.style.display = 'flex';

                try {
                    const url = `/api/stats/collections-by-branch` + (branchId ? `?branch_id=${branchId}` : '');
                    const res = await fetch(url);
                    if(!res.ok) throw new Error('HTTP ' + res.status);
                    const json = await res.json();
                    const labels = json.data.map(d => d.branch_name);
                    const values = json.data.map(d => parseFloat(d.total));

                    if(!labels.length){
                        overlayText.textContent = 'No data to display';
                        if(collectionsChart) { collectionsChart.destroy(); collectionsChart = null; }
                        return;
                    }

                    if(collectionsChart) collectionsChart.destroy();
                    collectionsChart = new Chart(collectionsCtx, {
                        type: 'bar',
                        data: { labels, datasets: [{ label: 'Collections (₹)', data: values, backgroundColor: '#10B981' }] },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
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
                                y: { ticks: { callback: function(v){ return '₹' + Number(v).toLocaleString('en-IN'); } } }
                            }
                        }
                    });
                    // update accessible summary
                    try{
                        const total = values.reduce((a,b)=>a+ (Number(b)||0),0);
                        const max = Math.max(...values.map(v=>Number(v)||0));
                        const topIdx = values.indexOf(max.toString()) !== -1 ? values.indexOf(max.toString()) : values.findIndex(v=>Number(v)===max);
                        const topLabel = labels[topIdx] || '';
                        const summaryEl = document.getElementById('collectionsSummary');
                        if(summaryEl){
                            summaryEl.textContent = `Total collections ${formatCurrency(total)}. Top branch ${topLabel ? topLabel + ' with ' + formatCurrency(max) : 'N/A' }.`;
                        }
                    }catch(e){console.error(e)}
                    overlay.style.display = 'none';
                } catch (err) {
                    overlayText.textContent = 'Failed to load';
                    console.error('Collections load error', err);
                }
            }

            async function loadSales(branchId = ''){
                const overlay = document.getElementById('salesOverlay');
                const overlayText = document.getElementById('salesOverlayText');
                overlayText.textContent = 'Loading...';
                overlay.style.display = 'flex';

                try {
                    const url = `/api/stats/sales-by-month?months=6` + (branchId ? `&branch_id=${branchId}` : '');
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
                            maintainAspectRatio: false,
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
                                y: { ticks: { callback: function(v){ return '₹' + Number(v).toLocaleString('en-IN'); } } }
                            }
                        }
                    });
                    try{
                        const total = values.reduce((a,b)=>a+ (Number(b)||0),0);
                        const months = labels.join(', ');
                        const summaryEl = document.getElementById('salesSummary');
                        if(summaryEl){
                            summaryEl.textContent = `Total for selected months ${formatCurrency(total)} across ${labels.length} months (${months}).`;
                        }
                    }catch(e){console.error(e)}
                    overlay.style.display = 'none';
                } catch (err) {
                    overlayText.textContent = 'Failed to load';
                    console.error('Sales load error', err);
                }
            }

            document.addEventListener('DOMContentLoaded', function(){
                const select = document.getElementById('sa-branch-filter');
                loadCollections();
                loadSales();
                if(select){
                    select.addEventListener('change', function(){
                        loadCollections(this.value);
                        loadSales(this.value);
                    });
                }
            });
        })();
    </script>
@endpush
