@extends('layouts.app')

@section('title', 'Attendance Report')
@section('page-title', 'Attendance Report')

@section('content')
<div class="min-h-screen bg-linear-to-br from-slate-50 via-blue-50 to-indigo-50 py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto space-y-6">
        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 text-sm text-slate-500 mb-1">
                    <a href="{{ route('reports.index') }}" class="hover:text-indigo-600 transition-colors">Reports</a>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                    <span class="text-slate-700 font-medium">Attendance Report</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">Attendance Report</h1>
                <p class="text-slate-500 mt-1 text-sm">Attendance records and statistics</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('reports.attendance', array_merge(request()->all(), ['export' => 'pdf'])) }}"
                    class="inline-flex items-center gap-2 h-10 px-4 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 active:bg-indigo-800 transition-all text-sm font-semibold shadow-md hover:shadow-lg leading-none">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H8a2 2 0 01-2-2V5a2 2 0 012-2h6l6 6v11a2 2 0 01-2 2z" />
                    </svg>
                    Export PDF
                </a>
                <a href="{{ route('reports.attendance', array_merge(request()->all(), ['export' => 'csv'])) }}"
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
            <div class="px-6 py-5 border-b border-slate-100 bg-linear-to-r from-indigo-600 to-blue-600">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-base font-semibold text-white">Filter Attendance</h2>
                        <p class="text-indigo-200 text-xs mt-0.5">Narrow down by date range and status</p>
                    </div>
                </div>
            </div>
            <div class="p-6">
                <form method="GET" action="{{ route('reports.attendance') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-5 items-end">
                    <div class="lg:col-span-3 space-y-1.5">
                        <label class="block text-sm font-semibold text-slate-700">From Date</label>
                        <input type="date" name="from_date" value="{{ request('from_date') }}"
                            class="w-full h-11 px-4 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent focus:bg-white transition-all text-slate-800">
                    </div>
                    <div class="lg:col-span-3 space-y-1.5">
                        <label class="block text-sm font-semibold text-slate-700">To Date</label>
                        <input type="date" name="to_date" value="{{ request('to_date') }}"
                            class="w-full h-11 px-4 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent focus:bg-white transition-all text-slate-800">
                    </div>
                    <div class="lg:col-span-4 space-y-1.5">
                        <label class="block text-sm font-semibold text-slate-700">Status</label>
                        <select name="status"
                            class="w-full h-11 px-4 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent focus:bg-white transition-all text-slate-800 appearance-none cursor-pointer">
                            <option value="">All Status</option>
                            <option value="not_checked_in" {{ request('status') == 'not_checked_in' ? 'selected' : '' }}>Not Checked In</option>
                            <option value="checked_in" {{ request('status') == 'checked_in' ? 'selected' : '' }}>Checked In</option>
                            <option value="on_break" {{ request('status') == 'on_break' ? 'selected' : '' }}>On Break</option>
                            <option value="checked_out" {{ request('status') == 'checked_out' ? 'selected' : '' }}>Checked Out</option>
                        </select>
                    </div>
                    <div class="lg:col-span-2 flex gap-2">
                        <button type="submit"
                            class="flex-1 inline-flex items-center justify-center gap-2 h-11 px-4 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 active:bg-indigo-800 transition-all text-sm font-semibold shadow-md hover:shadow-lg leading-none">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            Filter
                        </button>
                        <a href="{{ route('reports.attendance') }}" title="Reset filters"
                            class="inline-flex items-center justify-center h-11 w-11 shrink-0 bg-slate-100 text-slate-600 rounded-xl hover:bg-slate-200 active:bg-slate-300 transition-all border border-slate-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </a>
                    </div>
                </form>
            </div>
        </div>

        {{-- Stat Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-5">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 border-t-4 border-t-slate-700 p-5">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Not Checked In</p>
                <p class="text-3xl font-bold text-slate-900 mt-2">{{ $stats['not_checked_in'] ?? 0 }}</p>
            </div>
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 border-t-4 border-t-emerald-500 p-5">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Checked In</p>
                <p class="text-3xl font-bold text-emerald-700 mt-2">{{ $stats['checked_in'] ?? 0 }}</p>
            </div>
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 border-t-4 border-t-amber-500 p-5">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">On Break</p>
                <p class="text-3xl font-bold text-amber-700 mt-2">{{ $stats['on_break'] ?? 0 }}</p>
            </div>
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 border-t-4 border-t-blue-500 p-5">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Checked Out</p>
                <p class="text-3xl font-bold text-blue-700 mt-2">{{ $stats['checked_out'] ?? 0 }}</p>
            </div>
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 border-t-4 border-t-indigo-500 p-5">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Total Hours</p>
                <p class="text-3xl font-bold text-indigo-700 mt-2">{{ number_format($stats['total_hours'] ?? 0, 2) }}</p>
            </div>
        </div>

        {{-- Table --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Date</th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Employee</th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Branch</th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Check In</th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Check Out</th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Hours</th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($attendances as $attendance)
                        <tr class="hover:bg-slate-50 transition-all">
                            <td class="px-6 py-4 text-slate-700 whitespace-nowrap">{{ $attendance->date->format('d M Y') }}</td>
                            <td class="px-6 py-4 text-slate-800 whitespace-nowrap">{{ $attendance->user?->name ?? '-' }}</td>
                            <td class="px-6 py-4 text-slate-700 whitespace-nowrap">{{ $attendance->branch?->name ?? '-' }}</td>
                            <td class="px-6 py-4 text-slate-700 whitespace-nowrap">{{ $attendance->check_in_time?->format('h:i A') ?? '-' }}</td>
                            <td class="px-6 py-4 text-slate-700 whitespace-nowrap">{{ $attendance->check_out_time?->format('h:i A') ?? '-' }}</td>
                            <td class="px-6 py-4 text-slate-700 whitespace-nowrap">{{ number_format($attendance->total_hours ?? 0, 2) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold leading-none {{ $attendance->status == 'present' ? 'bg-emerald-100 text-emerald-700' : ($attendance->status == 'absent' ? 'bg-red-100 text-red-700' : ($attendance->status == 'late' ? 'bg-amber-100 text-amber-700' : 'bg-blue-100 text-blue-700')) }}">
                                    {{ ucfirst(str_replace('_', ' ', $attendance->status)) }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-6 py-16 text-center text-slate-500">
                                <div class="flex flex-col items-center">
                                    <svg class="w-14 h-14 text-slate-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 10h18M7 15h1m4 0h1m-7 4h12a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                    <p class="font-semibold text-slate-600">No attendance records found</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
