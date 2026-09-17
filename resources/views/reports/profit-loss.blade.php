@extends('layouts.app')

@section('title', 'Profit & Loss Report')
@section('page-title', 'Profit & Loss Report')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto space-y-6">

        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 text-sm text-slate-500 mb-1">
                    <a href="{{ route('reports.index') }}" class="hover:text-teal-600 transition-colors">Reports</a>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                    <span class="text-slate-700 font-medium">Profit &amp; Loss</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">Profit &amp; Loss Report</h1>
                <p class="text-slate-500 mt-1 text-sm">Revenue, expenses and net profit for your business</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('reports.profit-loss', array_merge(request()->all(), ['export' => 'pdf'])) }}"
                    class="inline-flex items-center gap-2 h-10 px-4 bg-teal-600 text-white rounded-xl hover:bg-teal-700 active:bg-teal-800 transition-all text-sm font-semibold shadow-md hover:shadow-lg leading-none">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H8a2 2 0 01-2-2V5a2 2 0 012-2h6l6 6v11a2 2 0 01-2 2z" />
                    </svg>
                    Export PDF
                </a>
                <a href="{{ route('reports.profit-loss', array_merge(request()->all(), ['export' => 'csv'])) }}"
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
            <div class="px-6 py-5 border-b border-slate-100 bg-gradient-to-r from-teal-600 to-emerald-600">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-base font-semibold text-white">Filter Period</h2>
                        <p class="text-teal-100 text-xs mt-0.5">Narrow down by date range</p>
                    </div>
                </div>
            </div>
            <div class="p-6">
                <form method="GET" action="{{ route('reports.profit-loss') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-5 items-end">
                    <div class="lg:col-span-4 space-y-1.5">
                        <label class="block text-sm font-semibold text-slate-700">From Date</label>
                        <input type="date" name="from_date" value="{{ request('from_date') }}"
                            class="w-full h-11 px-4 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-transparent focus:bg-white transition-all text-slate-800">
                    </div>
                    <div class="lg:col-span-4 space-y-1.5">
                        <label class="block text-sm font-semibold text-slate-700">To Date</label>
                        <input type="date" name="to_date" value="{{ request('to_date') }}"
                            class="w-full h-11 px-4 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-transparent focus:bg-white transition-all text-slate-800">
                    </div>
                    <div class="lg:col-span-4 flex gap-2">
                        <button type="submit"
                            class="flex-1 inline-flex items-center justify-center gap-2 h-11 px-4 bg-teal-600 text-white rounded-xl hover:bg-teal-700 active:bg-teal-800 transition-all text-sm font-semibold shadow-md hover:shadow-lg leading-none">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            Filter
                        </button>
                        <a href="{{ route('reports.profit-loss') }}" title="Reset filters"
                            class="inline-flex items-center justify-center h-11 w-11 flex-shrink-0 bg-slate-100 text-slate-600 rounded-xl hover:bg-slate-200 active:bg-slate-300 transition-all border border-slate-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </a>
                    </div>
                </form>
            </div>
        </div>

        {{-- Stat Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 border-t-4 border-t-emerald-500 p-5">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Total Revenue</p>
                <p class="text-3xl font-bold text-emerald-700 mt-2">₹{{ number_format($totalRevenue, 2) }}</p>
            </div>
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 border-t-4 border-t-rose-500 p-5">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Total Expenses</p>
                <p class="text-3xl font-bold text-rose-700 mt-2">₹{{ number_format($totalExpenses, 2) }}</p>
            </div>
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 border-t-4 {{ $netProfit >= 0 ? 'border-t-emerald-500' : 'border-t-rose-500' }} p-5">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Net Profit / Loss</p>
                <p class="text-3xl font-bold {{ $netProfit >= 0 ? 'text-emerald-700' : 'text-rose-700' }} mt-2">₹{{ number_format($netProfit, 2) }}</p>
            </div>
        </div>

        {{-- Breakdown Tables --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            {{-- Collections --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 flex items-center gap-2">
                    <div class="w-7 h-7 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V6m0 2v8m0 0v2m0-2c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-base font-semibold text-slate-900">Collections</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-slate-50 border-b border-slate-200">
                            <tr>
                                <th class="px-6 py-3 text-left font-semibold text-slate-700 whitespace-nowrap">Date</th>
                                <th class="px-6 py-3 text-left font-semibold text-slate-700 whitespace-nowrap">Lead</th>
                                <th class="px-6 py-3 text-left font-semibold text-slate-700 whitespace-nowrap">Amount</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @forelse($collections as $collection)
                            <tr class="hover:bg-slate-50 transition-all">
                                <td class="px-6 py-3 text-slate-700 whitespace-nowrap">{{ $collection->payment_date->format('d M Y') }}</td>
                                <td class="px-6 py-3 text-slate-700 whitespace-nowrap">{{ $collection->account->lead->lead_number ?? '-' }} - {{ $collection->account->lead->name ?? '-' }}</td>
                                <td class="px-6 py-3 font-semibold text-emerald-700 whitespace-nowrap">₹{{ number_format($collection->amount, 2) }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="px-6 py-10 text-center text-slate-500">No collections found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Expenses --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 flex items-center gap-2">
                    <div class="w-7 h-7 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <h3 class="text-base font-semibold text-slate-900">Expenses</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-slate-50 border-b border-slate-200">
                            <tr>
                                <th class="px-6 py-3 text-left font-semibold text-slate-700 whitespace-nowrap">Date</th>
                                <th class="px-6 py-3 text-left font-semibold text-slate-700 whitespace-nowrap">Type</th>
                                <th class="px-6 py-3 text-left font-semibold text-slate-700 whitespace-nowrap">Amount</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @forelse($expenses as $expense)
                            <tr class="hover:bg-slate-50 transition-all">
                                <td class="px-6 py-3 text-slate-700 whitespace-nowrap">{{ $expense->date->format('d M Y') }}</td>
                                <td class="px-6 py-3 text-slate-700 whitespace-nowrap">{{ ucfirst($expense->type) }}</td>
                                <td class="px-6 py-3 font-semibold text-rose-700 whitespace-nowrap">₹{{ number_format($expense->amount, 2) }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="px-6 py-10 text-center text-slate-500">No expenses found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection