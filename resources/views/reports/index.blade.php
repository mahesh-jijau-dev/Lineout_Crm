@extends('layouts.app')

@section('title', 'Reports')
@section('page-title', 'Business Reports & Analytics')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto space-y-6">

        {{-- Header --}}
        <div>
            <div class="flex items-center gap-2 text-sm text-slate-500 mb-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
                <span class="text-slate-700 font-medium">Reports</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">Reports &amp; Analytics</h1>
            <p class="text-slate-500 mt-1 text-sm">Business insights across leads, tickets, finance and team performance</p>
        </div>

        {{-- Report Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">

            @php
                $reports = [
                    [
                        'title' => 'Attendance Report',
                        'desc'  => 'Employee attendance, check-in/out and leave management',
                        'route' => 'reports.attendance',
                        'color' => 'cyan',
                        'icon'  => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z',
                    ],
                    [
                        'title' => 'Lead Report',
                        'desc'  => 'Lead status distribution and conversion metrics',
                        'route' => 'reports.leads',
                        'color' => 'blue',
                        'icon'  => 'M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z',
                    ],
                    [
                        'title' => 'Ticket Report',
                        'desc'  => 'Survey ticket status and completion metrics',
                        'route' => 'reports.tickets',
                        'color' => 'purple',
                        'icon'  => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 012 2h2a2 2 0 012-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4',
                    ],
                    [
                        'title' => 'Collection Report',
                        'desc'  => 'Payment collections and outstanding amount analysis',
                        'route' => 'reports.collections',
                        'color' => 'emerald',
                        'icon'  => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V6m0 2v8m0 0v2m0-2c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
                    ],
                    [
                        'title' => 'Expense Report',
                        'desc'  => 'Expense breakdown by category and branch',
                        'route' => 'reports.expenses',
                        'color' => 'rose',
                        'icon'  => 'M3 10h18M7 15h1m4 0h1m-7 4h12a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z',
                    ],
                    [
                        'title' => 'Performance Report',
                        'desc'  => 'Employee targets, achievements and incentives',
                        'route' => 'reports.performance',
                        'color' => 'amber',
                        'icon'  => 'M13 7h8m0 0v8m0-8l-8 8-4-4-6 6',
                    ],
                    [
                        'title' => 'Account Report',
                        'desc'  => 'Lead-wise financial summary and payment status',
                        'route' => 'reports.accounts',
                        'color' => 'indigo',
                        'icon'  => 'M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2',
                    ],
                    [
                        'title' => 'Profit & Loss Report',
                        'desc'  => 'Revenue, expenses and net profit analysis',
                        'route' => 'reports.profit-loss',
                        'color' => 'teal',
                        'icon'  => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
                    ],
                ];

                $colorMap = [
                    'cyan'    => ['bg' => 'bg-cyan-50',    'text' => 'text-cyan-600',    'btn' => 'bg-cyan-600 hover:bg-cyan-700',       'ring' => 'group-hover:ring-cyan-100'],
                    'blue'    => ['bg' => 'bg-blue-50',    'text' => 'text-blue-600',    'btn' => 'bg-blue-600 hover:bg-blue-700',       'ring' => 'group-hover:ring-blue-100'],
                    'purple'  => ['bg' => 'bg-purple-50',  'text' => 'text-purple-600',  'btn' => 'bg-purple-600 hover:bg-purple-700',   'ring' => 'group-hover:ring-purple-100'],
                    'emerald' => ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-600', 'btn' => 'bg-emerald-600 hover:bg-emerald-700', 'ring' => 'group-hover:ring-emerald-100'],
                    'rose'    => ['bg' => 'bg-rose-50',    'text' => 'text-rose-600',    'btn' => 'bg-rose-600 hover:bg-rose-700',       'ring' => 'group-hover:ring-rose-100'],
                    'amber'   => ['bg' => 'bg-amber-50',   'text' => 'text-amber-600',   'btn' => 'bg-amber-600 hover:bg-amber-700',     'ring' => 'group-hover:ring-amber-100'],
                    'indigo'  => ['bg' => 'bg-indigo-50',  'text' => 'text-indigo-600',  'btn' => 'bg-indigo-600 hover:bg-indigo-700',   'ring' => 'group-hover:ring-indigo-100'],
                    'teal'    => ['bg' => 'bg-teal-50',    'text' => 'text-teal-600',    'btn' => 'bg-teal-600 hover:bg-teal-700',       'ring' => 'group-hover:ring-teal-100'],
                ];
            @endphp

            @foreach ($reports as $report)
                @php $c = $colorMap[$report['color']]; @endphp
                <a href="{{ route($report['route']) }}"
                    class="group bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:shadow-lg hover:-translate-y-0.5 hover:border-slate-300 transition-all duration-200 flex flex-col">
                    <div class="flex items-start justify-between mb-5">
                        <div
                            class="w-12 h-12 rounded-xl {{ $c['bg'] }} {{ $c['text'] }} flex items-center justify-center ring-4 ring-transparent {{ $c['ring'] }} transition-all">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="{{ $report['icon'] }}" />
                            </svg>
                        </div>
                        <svg class="w-4 h-4 text-slate-300 group-hover:text-slate-400 group-hover:translate-x-0.5 transition-all mt-1"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </div>

                    <h3 class="text-base font-semibold text-slate-900 mb-1.5">{{ $report['title'] }}</h3>
                    <p class="text-sm text-slate-500 leading-relaxed flex-1">{{ $report['desc'] }}</p>

                    <div
                        class="inline-flex items-center gap-1.5 mt-5 text-sm font-semibold {{ $c['text'] }}">
                        View Report
                        <svg class="w-3.5 h-3.5 group-hover:translate-x-1 transition-transform" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                        </svg>
                    </div>
                </a>
            @endforeach

        </div>
    </div>
</div>
@endsection