@extends('layouts.app')

@section('title', 'Performance Report')
@section('page-title', 'Performance Report')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto space-y-6">

        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 text-sm text-slate-500 mb-1">
                    <a href="{{ route('reports.index') }}" class="hover:text-amber-600 transition-colors">Reports</a>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                    <span class="text-slate-700 font-medium">Performance Report</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">Employee Performance Report</h1>
                <p class="text-slate-500 mt-1 text-sm">Targets, achievements, incentives and ranking</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('reports.performance', array_merge(request()->all(), ['export' => 'pdf'])) }}"
                    class="inline-flex items-center gap-2 h-10 px-4 bg-amber-600 text-white rounded-xl hover:bg-amber-700 active:bg-amber-800 transition-all text-sm font-semibold shadow-md hover:shadow-lg leading-none">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H8a2 2 0 01-2-2V5a2 2 0 012-2h6l6 6v11a2 2 0 01-2 2z" />
                    </svg>
                    Export PDF
                </a>
                <a href="{{ route('reports.performance', array_merge(request()->all(), ['export' => 'csv'])) }}"
                    class="inline-flex items-center gap-2 h-10 px-4 bg-white border border-slate-200 text-slate-700 rounded-xl hover:bg-slate-50 active:bg-slate-100 transition-all text-sm font-semibold leading-none">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H8a2 2 0 01-2-2V5a2 2 0 012-2h6l6 6v11a2 2 0 01-2 2z" />
                    </svg>
                    Export CSV
                </a>
            </div>
        </div>

        {{-- Filter --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-100 bg-gradient-to-r from-amber-500 to-orange-600">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-base font-semibold text-white">Select Period</h2>
                        <p class="text-amber-100 text-xs mt-0.5">Choose year and month</p>
                    </div>
                </div>
            </div>
            <div class="p-6">
                <form method="GET" action="{{ route('reports.performance') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-5 items-end">
                    <div class="lg:col-span-4 space-y-1.5">
                        <label class="block text-sm font-semibold text-slate-700">Year</label>
                        <select name="year"
                            class="w-full h-11 px-4 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent focus:bg-white transition-all text-slate-800 appearance-none cursor-pointer">
                            @for($y = now()->year - 2; $y <= now()->year + 1; $y++)
                                <option value="{{ $y }}" {{ request('year', now()->year) == $y ? 'selected' : '' }}>{{ $y }}</option>
                                @endfor
                        </select>
                    </div>
                    <div class="lg:col-span-4 space-y-1.5">
                        <label class="block text-sm font-semibold text-slate-700">Month</label>
                        <select name="month"
                            class="w-full h-11 px-4 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent focus:bg-white transition-all text-slate-800 appearance-none cursor-pointer">
                            @for($m = 1; $m <= 12; $m++)
                                <option value="{{ $m }}" {{ request('month', now()->month) == $m ? 'selected' : '' }}>{{ date('F', mktime(0, 0, 0, $m, 1)) }}</option>
                                @endfor
                        </select>
                    </div>
                    <div class="lg:col-span-4 flex gap-2">
                        <button type="submit"
                            class="flex-1 inline-flex items-center justify-center gap-2 h-11 px-4 bg-amber-600 text-white rounded-xl hover:bg-amber-700 active:bg-amber-800 transition-all text-sm font-semibold shadow-md hover:shadow-lg leading-none">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            Filter
                        </button>
                        <a href="{{ route('reports.performance') }}" title="Reset filters"
                            class="inline-flex items-center justify-center h-11 w-11 flex-shrink-0 bg-slate-100 text-slate-600 rounded-xl hover:bg-slate-200 active:bg-slate-300 transition-all border border-slate-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </a>
                    </div>
                </form>
            </div>
        </div>

        {{-- Ranking Table --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Rank</th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Employee</th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Designation</th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Tickets Completed</th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Target Amount</th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Achievement</th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Incentive Earned</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @if($employees->count() > 0)
                        @foreach($employees as $index => $employee)
                        <tr class="hover:bg-slate-50 transition-all">
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center justify-center w-8 h-8 rounded-full font-bold text-sm leading-none {{ $index === 0 ? 'bg-yellow-400 text-yellow-900' : ($index === 1 ? 'bg-slate-300 text-slate-800' : ($index === 2 ? 'bg-orange-500 text-white' : 'bg-slate-100 text-slate-600')) }}">
                                    {{ $index + 1 }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 bg-violet-100 rounded-full flex items-center justify-center flex-shrink-0">
                                        <span class="text-violet-700 text-xs font-bold">{{ strtoupper(substr($employee->name, 0, 1)) }}</span>
                                    </div>
                                    <span class="font-semibold text-slate-900 whitespace-nowrap">{{ $employee->name }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-slate-600 whitespace-nowrap">{{ $employee->designation }}</td>
                            <td class="px-6 py-4 text-slate-900 whitespace-nowrap">{{ $employee->assignedTickets()->where('status', 'completed')->count() }}</td>
                            <td class="px-6 py-4 text-slate-900 whitespace-nowrap">₹{{ number_format($employee->targets()->where('year', $year)->where('month', $month)->first()?->target_amount ?? 0, 2) }}</td>
                            <td class="px-6 py-4">
                                @php
                                $currentTarget = $employee->targets()->where('year', $year)->where('month', $month)->first();
                                $achievementPercent = $currentTarget ? min(100, $currentTarget->achievement_percentage) : 0;
                                @endphp
                                <div class="w-32 bg-slate-100 rounded-full h-2 mb-1">
                                    <div class="h-2 rounded-full {{ $achievementPercent >= 100 ? 'bg-emerald-500' : 'bg-indigo-500' }}" style="width: {{ $achievementPercent }}%"></div>
                                </div>
                                <span class="text-xs text-slate-500">₹{{ number_format($currentTarget?->achievement_amount ?? 0, 2) }}</span>
                            </td>
                            <td class="px-6 py-4 font-semibold text-emerald-700 whitespace-nowrap">₹{{ number_format($employee->incentives()->where('year', $year)->where('month', $month)->first()?->incentive_amount ?? 0, 2) }}</td>
                        </tr>
                        @endforeach
                        @else
                        <tr>
                            <td colspan="7" class="px-6 py-16 text-center text-slate-500">
                                <div class="flex flex-col items-center">
                                    <svg class="w-14 h-14 text-slate-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-1.13a4 4 0 100-8 4 4 0 000 8zm6 3c0-1.657-3.582-3-8-3s-8 1.343-8 3v2h16v-2z" />
                                    </svg>
                                    <p class="font-semibold text-slate-600">No employees found</p>
                                </div>
                            </td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Per-Employee Detail Cards --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            @foreach($employees as $employee)
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                <div class="flex items-center justify-between mb-6">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-violet-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <span class="text-violet-700 text-sm font-bold">{{ strtoupper(substr($employee->name, 0, 1)) }}</span>
                        </div>
                        <div>
                            <h3 class="text-base font-semibold text-slate-900">{{ $employee->name }}</h3>
                            <p class="text-xs text-slate-500">{{ $employee->designation }}</p>
                        </div>
                    </div>
                    <a href="{{ route('employees.show', $employee) }}"
                        class="inline-flex items-center gap-1 text-indigo-600 hover:text-indigo-800 text-sm font-semibold">
                        View Details
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>
                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-slate-50 rounded-xl p-4">
                            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Total Tickets</p>
                            <p class="text-2xl font-bold text-slate-900 mt-1">{{ $employee->assignedTickets->count() }}</p>
                        </div>
                        <div class="bg-emerald-50 rounded-xl p-4">
                            <p class="text-xs font-semibold text-emerald-600 uppercase tracking-wide">Completed</p>
                            <p class="text-2xl font-bold text-emerald-700 mt-1">{{ $employee->assignedTickets()->where('status', 'completed')->count() }}</p>
                        </div>
                    </div>
                    @php
                    $currentTarget = $employee->targets()->where('year', $year)->where('month', $month)->first();
                    $currentIncentive = $employee->incentives()->where('year', $year)->where('month', $month)->first();
                    @endphp
                    @if($currentTarget)
                    <div>
                        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">Target ({{ date('F Y', mktime(0, 0, 0, $month, 1, $year)) }})</p>
                        <div class="w-full bg-slate-100 rounded-full h-3 mb-2 overflow-hidden">
                            <div class="bg-gradient-to-r from-indigo-500 to-emerald-500 h-3 rounded-full transition-all duration-500" style="width: {{ min(100, $currentTarget->achievement_percentage) }}%"></div>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-slate-500">Target: ₹{{ number_format($currentTarget->target_amount, 2) }}</span>
                            <span class="text-slate-900 font-semibold">Achieved: ₹{{ number_format($currentTarget->achievement_amount, 2) }}</span>
                        </div>
                    </div>
                    @if($currentIncentive)
                    <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-4">
                        <p class="text-xs font-semibold text-emerald-600 uppercase tracking-wide">This Month's Incentive</p>
                        <p class="text-3xl font-bold text-emerald-700 mt-1">₹{{ number_format($currentIncentive->incentive_amount, 2) }}</p>
                        <p class="text-xs text-emerald-600 mt-1">Rank: {{ $currentIncentive->rank }}</p>
                    </div>
                    @endif
                    @else
                    <div class="text-center py-6 text-slate-500 text-sm">
                        No target assigned for this month
                    </div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection