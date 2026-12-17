@extends('layouts.app')

@section('title', 'Tickets')
@section('page-title', 'Survey Tickets')

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <h2 class="text-2xl font-bold text-slate-900">Survey Tickets</h2>
            <div class="flex flex-wrap gap-2">
                @can('create', App\Models\Ticket::class)
                    <a href="{{ route('tickets.create') }}"
                        class="inline-flex items-center gap-2 px-4 py-2 bg-primary-600 text-white rounded-xl hover:bg-primary-700 transition-all shadow-md">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        New Ticket
                    </a>
                @endcan
                <a href="{{ route('tickets.kanban') }}"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-info-600 text-white rounded-xl hover:bg-info-700 transition-all shadow-md">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 17V7m6 10V7M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                    Kanban Board
                </a>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
            <form method="GET" action="{{ route('tickets.index') }}"
                class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
                <div>
                    <input type="text" name="search" placeholder="Search ticket #, lead name..."
                        value="{{ request('search') }}"
                        class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all">
                </div>
                <div>
                    <select name="status"
                        class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all">
                        <option value="">All Status</option>
                        <option value="assigned" {{ request('status') == 'assigned' ? 'selected' : '' }}>Assigned</option>
                        <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In Progress
                        </option>
                        <option value="survey_running" {{ request('status') == 'survey_running' ? 'selected' : '' }}>Survey
                            Running</option>
                        <option value="verification" {{ request('status') == 'verification' ? 'selected' : '' }}>
                            Verification</option>
                        <option value="ready_for_closure" {{ request('status') == 'ready_for_closure' ? 'selected' : '' }}>
                            Ready for Closure</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed
                        </option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled
                        </option>
                    </select>
                </div>
                <div>
                    <input type="date" name="from_date" value="{{ request('from_date') }}"
                        class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all"
                        placeholder="From Date">
                </div>
                <div>
                    <input type="date" name="to_date" value="{{ request('to_date') }}"
                        class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all"
                        placeholder="To Date">
                </div>
                <div class="flex gap-2">
                    <button type="submit"
                        class="flex-1 px-4 py-3 bg-primary-600 text-white rounded-xl hover:bg-primary-700 transition-all font-medium">
                        Filter
                    </button>
                    <a href="{{ route('tickets.index') }}"
                        class="px-4 py-3 bg-slate-200 text-slate-700 rounded-xl hover:bg-slate-300 transition-all font-medium">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Desktop Table View -->
        <div class="hidden lg:block bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Ticket #</th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Lead</th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Employee</th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Status</th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Progress</th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Survey Date</th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Location</th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($tickets as $ticket)
                            <tr class="hover:bg-slate-50 transition-all">
                                <td class="px-6 py-4 font-medium text-slate-900 whitespace-nowrap">
                                    {{ $ticket->ticket_number }}</td>
                                <td class="px-6 py-4 text-slate-900 min-w-[150px]">{{ $ticket->lead?->name ?? '-' }}</td>
                                <td class="px-6 py-4 text-slate-900 whitespace-nowrap">
                                    {{ $ticket->assignedEmployee->name ?? '-' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        class="px-3 py-1 rounded-full text-xs font-semibold
                                {{ $ticket->status == 'completed' ? 'bg-success-100 text-success-800' : ($ticket->status == 'cancelled' ? 'bg-danger-100 text-danger-800' : 'bg-primary-100 text-primary-800') }}">
                                        {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="w-32 bg-slate-200 rounded-full h-2">
                                        <div class="bg-primary-600 h-2 rounded-full"
                                            style="width: {{ $ticket->progress_percentage }}%"></div>
                                    </div>
                                    <p class="text-xs text-slate-500 mt-1">{{ $ticket->progress_percentage }}%</p>
                                </td>
                                <td class="px-6 py-4 text-slate-900 whitespace-nowrap">
                                    {{ $ticket->survey_date?->format('d M Y') ?? '-' }}</td>
                                <td class="px-6 py-4 text-slate-900 min-w-[200px] max-w-[260px]">
                                    @if ($ticket->survey_location)
                                        <p class="break-words" title="{{ $ticket->survey_location }}">
                                            {{ $ticket->survey_location }}</p>
                                        <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($ticket->survey_location) }}"
                                            target="_blank" rel="noopener"
                                            class="inline-flex items-center gap-1 text-xs text-primary-600 hover:text-primary-800 font-medium mt-1">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z">
                                                </path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            </svg>
                                            Open in Maps
                                        </a>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap space-x-2">
                                    <a href="{{ route('tickets.show', $ticket) }}"
                                        class="text-primary-600 hover:text-primary-900 font-medium">View</a>
                                    @can('update', $ticket)
                                        <a href="{{ route('tickets.edit', $ticket) }}"
                                            class="text-success-600 hover:text-success-900 font-medium">Edit</a>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-6 py-8 text-center text-slate-500">No tickets found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Mobile Card View -->
        <div class="lg:hidden space-y-4">
            @forelse($tickets as $ticket)
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5">
                    <div class="flex items-start justify-between mb-4">
                        <div class="min-w-0">
                            <h3 class="text-lg font-semibold text-slate-900 truncate">{{ $ticket->ticket_number }}</h3>
                            <p class="text-sm text-slate-500 mt-1 truncate">{{ $ticket->lead?->name ?? '-' }}</p>
                        </div>
                        <span
                            class="px-3 py-1 rounded-full text-xs font-semibold
                    {{ $ticket->status == 'completed' ? 'bg-success-100 text-success-800' : ($ticket->status == 'cancelled' ? 'bg-danger-100 text-danger-800' : 'bg-primary-100 text-primary-800') }}">
                            {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
                        </span>
                    </div>
                    <div class="space-y-3 text-sm">
                        <!-- Employee -->
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            <span
                                class="text-slate-700 truncate">{{ $ticket->assignedEmployee->name ?? 'Unassigned' }}</span>
                        </div>

                        <!-- Survey Date -->
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                </path>
                            </svg>
                            <span class="text-slate-700">{{ $ticket->survey_date?->format('d M Y') ?? '-' }}</span>
                        </div>

                        <!-- Survey Location -->
                        @if ($ticket->survey_location)
                            <div class="flex items-start gap-2">
                                <svg class="w-4 h-4 text-slate-400 flex-shrink-0 mt-0.5" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z">
                                    </path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                <div class="min-w-0">
                                    <span class="text-slate-700 break-words">{{ $ticket->survey_location }}</span>
                                    <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($ticket->survey_location) }}"
                                        target="_blank" rel="noopener"
                                        class="block text-xs text-primary-600 hover:text-primary-800 font-medium mt-0.5">
                                        Open in Google Maps
                                    </a>
                                </div>
                            </div>
                        @endif

                        <!-- Progress -->
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <svg class="w-4 h-4 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                                </svg>
                                <span class="text-slate-700">Progress</span>
                            </div>
                            <div class="w-full bg-slate-200 rounded-full h-2">
                                <div class="bg-primary-600 h-2 rounded-full"
                                    style="width: {{ $ticket->progress_percentage }}%"></div>
                            </div>
                            <p class="text-xs text-slate-500 mt-1">{{ $ticket->progress_percentage }}%</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 pt-4 mt-4 border-t border-slate-200">
                        <a href="{{ route('tickets.show', $ticket) }}"
                            class="flex-1 inline-flex items-center justify-center gap-2 px-3 py-2 bg-primary-50 text-primary-600 rounded-xl hover:bg-primary-100 transition-all font-medium text-sm">
                            View
                        </a>
                        @can('update', $ticket)
                            <a href="{{ route('tickets.edit', $ticket) }}"
                                class="flex-1 inline-flex items-center justify-center gap-2 px-3 py-2 bg-success-50 text-success-600 rounded-xl hover:bg-success-100 transition-all font-medium text-sm">
                                Edit
                            </a>
                        @endcan
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-10 text-center">
                    <svg class="w-16 h-16 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M9 17V7m6 10V7M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                    <p class="text-lg font-semibold text-slate-700">No tickets found</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if ($tickets->hasPages())
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-4">
                {{ $tickets->appends(request()->query())->links() }}
            </div>
        @endif
    </div>
@endsection

