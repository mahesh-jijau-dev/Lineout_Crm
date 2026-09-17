@extends('layouts.app')

@section('title', 'Ticket Report')
@section('page-title', 'Ticket Report')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto space-y-6">

        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 text-sm text-slate-500 mb-1">
                    <a href="{{ route('reports.index') }}" class="hover:text-purple-600 transition-colors">Reports</a>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                    <span class="text-slate-700 font-medium">Ticket Report</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">Ticket Report</h1>
                <p class="text-slate-500 mt-1 text-sm">Survey ticket status, progress and completion</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('reports.tickets', array_merge(request()->all(), ['export' => 'pdf'])) }}"
                    class="inline-flex items-center gap-2 h-10 px-4 bg-purple-600 text-white rounded-xl hover:bg-purple-700 active:bg-purple-800 transition-all text-sm font-semibold shadow-md hover:shadow-lg leading-none">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H8a2 2 0 01-2-2V5a2 2 0 012-2h6l6 6v11a2 2 0 01-2 2z" />
                    </svg>
                    Export PDF
                </a>
                <a href="{{ route('reports.tickets', array_merge(request()->all(), ['export' => 'csv'])) }}"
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
            <div class="px-6 py-5 border-b border-slate-100 bg-gradient-to-r from-purple-600 to-indigo-600">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-base font-semibold text-white">Filter Tickets</h2>
                        <p class="text-purple-200 text-xs mt-0.5">Narrow down by date range and status</p>
                    </div>
                </div>
            </div>
            <div class="p-6">
                <form method="GET" action="{{ route('reports.tickets') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-5 items-end">
                    <div class="lg:col-span-3 space-y-1.5">
                        <label class="block text-sm font-semibold text-slate-700">From Date</label>
                        <input type="date" name="from_date" value="{{ request('from_date') }}"
                            class="w-full h-11 px-4 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent focus:bg-white transition-all text-slate-800">
                    </div>
                    <div class="lg:col-span-3 space-y-1.5">
                        <label class="block text-sm font-semibold text-slate-700">To Date</label>
                        <input type="date" name="to_date" value="{{ request('to_date') }}"
                            class="w-full h-11 px-4 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent focus:bg-white transition-all text-slate-800">
                    </div>
                    <div class="lg:col-span-4 space-y-1.5">
                        <label class="block text-sm font-semibold text-slate-700">Status</label>
                        <select name="status"
                            class="w-full h-11 px-4 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent focus:bg-white transition-all text-slate-800 appearance-none cursor-pointer">
                            <option value="">All Status</option>
                            <option value="assigned" {{ request('status') == 'assigned' ? 'selected' : '' }}>Assigned</option>
                            <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="survey_running" {{ request('status') == 'survey_running' ? 'selected' : '' }}>Survey Running</option>
                            <option value="verification" {{ request('status') == 'verification' ? 'selected' : '' }}>Verification</option>
                            <option value="ready_for_closure" {{ request('status') == 'ready_for_closure' ? 'selected' : '' }}>Ready for Closure</option>
                            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>
                    <div class="lg:col-span-2 flex gap-2">
                        <button type="submit"
                            class="flex-1 inline-flex items-center justify-center gap-2 h-11 px-4 bg-purple-600 text-white rounded-xl hover:bg-purple-700 active:bg-purple-800 transition-all text-sm font-semibold shadow-md hover:shadow-lg leading-none">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            Filter
                        </button>
                        <a href="{{ route('reports.tickets') }}" title="Reset filters"
                            class="inline-flex items-center justify-center h-11 w-11 flex-shrink-0 bg-slate-100 text-slate-600 rounded-xl hover:bg-slate-200 active:bg-slate-300 transition-all border border-slate-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </a>
                    </div>
                </form>
            </div>
        </div>

        {{-- Table --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Ticket</th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Lead</th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Status</th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Assigned To</th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Created</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($tickets as $ticket)
                        <tr class="hover:bg-slate-50 transition-all">
                            <td class="px-6 py-4 font-semibold text-slate-900 whitespace-nowrap">{{ $ticket->ticket_number }}</td>
                            <td class="px-6 py-4 text-slate-700 whitespace-nowrap">{{ $ticket->lead->name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                $ticketStatusColors = [
                                'assigned' => 'bg-slate-100 text-slate-700',
                                'in_progress' => 'bg-blue-100 text-blue-700',
                                'survey_running' => 'bg-indigo-100 text-indigo-700',
                                'verification' => 'bg-amber-100 text-amber-700',
                                'ready_for_closure' => 'bg-violet-100 text-violet-700',
                                'completed' => 'bg-emerald-100 text-emerald-700',
                                'cancelled' => 'bg-red-100 text-red-700',
                                ];
                                @endphp
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold leading-none {{ $ticketStatusColors[$ticket->status] ?? 'bg-slate-100 text-slate-700' }}">
                                    {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-slate-700 whitespace-nowrap">
                                @if ($ticket->assignedEmployee)
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 bg-violet-100 rounded-full flex items-center justify-center flex-shrink-0">
                                        <span class="text-violet-700 text-[10px] font-bold">{{ strtoupper(substr($ticket->assignedEmployee->name, 0, 1)) }}</span>
                                    </div>
                                    {{ $ticket->assignedEmployee->name }}
                                </div>
                                @else
                                —
                                @endif
                            </td>
                            <td class="px-6 py-4 text-slate-700 whitespace-nowrap">{{ $ticket->created_at->format('d M Y') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-16 text-center text-slate-500">
                                <div class="flex flex-col items-center">
                                    <svg class="w-14 h-14 text-slate-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 012 2h2a2 2 0 012-2M9 5a2 2 0 012-2h2a2 2 0 012-2m-6 9l2 2 4-4" />
                                    </svg>
                                    <p class="font-semibold text-slate-600">No tickets found</p>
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