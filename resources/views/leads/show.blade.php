@extends('layouts.app')

@section('title', $lead->name)
@section('page-title', 'Lead Details: ' . $lead->name)

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 py-8 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto space-y-6">

            {{-- Page Header --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2 text-sm text-slate-500 mb-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <a href="{{ route('leads.index') }}" class="hover:text-indigo-600 transition-colors">Leads</a>
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                        <span
                            class="text-slate-700 font-medium truncate max-w-[160px] sm:max-w-none">{{ $lead->name }}</span>
                    </div>
                    <div class="flex flex-wrap items-center gap-3">
                        <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">{{ $lead->name }}</h1>

                        @php
                            $statusColors = [
                                'converted' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                'cancelled' => 'bg-red-50 text-red-700 border-red-200',
                                'finalized' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                                'closed' => 'bg-slate-100 text-slate-600 border-slate-200',
                                'interested' => 'bg-blue-50 text-blue-700 border-blue-200',
                                'followup' => 'bg-amber-50 text-amber-700 border-amber-200',
                                'contacted' => 'bg-violet-50 text-violet-700 border-violet-200',
                                'new' => 'bg-sky-50 text-sky-700 border-sky-200',
                            ];
                            $statusColor =
                                $statusColors[$lead->status] ?? 'bg-slate-100 text-slate-600 border-slate-200';

                            $priorityColors = [
                                'high' => 'bg-red-50 text-red-700 border-red-200',
                                'medium' => 'bg-amber-50 text-amber-700 border-amber-200',
                                'low' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                            ];
                            $priorityColor =
                                $priorityColors[$lead->priority] ?? 'bg-slate-100 text-slate-600 border-slate-200';
                        @endphp

                        <span
                            class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-semibold rounded-full border {{ $statusColor }}">
                            <span
                                class="w-1.5 h-1.5 rounded-full
                        {{ $lead->status == 'converted' ? 'bg-emerald-500 animate-pulse' : ($lead->status == 'cancelled' ? 'bg-red-400' : 'bg-current opacity-60') }}">
                            </span>
                            {{ ucfirst(str_replace('_', ' ', $lead->status)) }}
                        </span>

                        <span
                            class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-semibold rounded-full border {{ $priorityColor }}">
                            {{ ucfirst($lead->priority) }} Priority
                        </span>
                    </div>
                    <p class="text-slate-500 mt-1 text-sm">
                        <span
                            class="font-mono text-xs bg-indigo-50 text-indigo-600 px-2 py-0.5 rounded font-semibold">{{ $lead->lead_number }}</span>
                        <span class="ml-2">· Created {{ $lead->created_at->format('d M Y') }}</span>
                    </p>
                </div>
                <div class="flex items-center gap-2 self-start sm:self-auto">
                    @can('update', $lead)
                        <a href="{{ route('leads.edit', $lead) }}"
                            class="inline-flex items-center gap-2 px-4 py-2.5 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 transition-all text-sm font-semibold shadow-md hover:shadow-lg">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                            Edit Lead
                        </a>
                    @endcan
                    <a href="{{ route('leads.index') }}"
                        class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 transition-all text-sm font-medium shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        Back
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                {{-- Left: Main Content --}}
                <div class="lg:col-span-2 space-y-6">

                    {{-- Lead Details Card --}}
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                        <div class="px-6 py-5 border-b border-slate-100 bg-gradient-to-r from-indigo-600 to-blue-600">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                </div>
                                <div>
                                    <h2 class="text-base font-semibold text-white">Lead Information</h2>
                                    <p class="text-indigo-200 text-xs mt-0.5">Full contact details of this lead</p>
                                </div>
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                                <div class="space-y-1">
                                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Mobile Number
                                    </p>
                                    <div class="flex items-center gap-1.5">
                                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                        </svg>
                                        <a href="tel:{{ $lead->mobile_number }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-800 hover:underline transition-colors" title="Call {{ $lead->mobile_number }}"> {{ $lead->mobile_number }} </a>
                                    </div>
                                </div>

                                <div class="space-y-1">
                                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Alternate
                                        Mobile</p>
                                    
                                </div>

                                <div class="space-y-1">
                                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Email</p>
                                    <div class="flex items-center gap-1.5">
                                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        </svg>
                                        <p class="text-sm font-semibold text-slate-800 break-all">{{ $lead->email ?? '—' }}
                                        </p>
                                    </div>
                                </div>

                                <div class="space-y-1">
                                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Referral Source
                                    </p>
                                    <p class="text-sm font-semibold text-slate-800">
                                        {{ ucfirst(str_replace('_', ' ', $lead->referral_source)) }}</p>
                                </div>

                                <div class="space-y-1">
                                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Assigned
                                        Employee</p>
                                    @if ($lead->assignedEmployee)
                                        <div class="flex items-center gap-2">
                                            <div
                                                class="w-7 h-7 bg-violet-100 rounded-full flex items-center justify-center flex-shrink-0">
                                                <span
                                                    class="text-violet-700 text-xs font-bold">{{ strtoupper(substr($lead->assignedEmployee->name, 0, 1)) }}</span>
                                            </div>
                                            <p class="text-sm font-semibold text-slate-800">
                                                {{ $lead->assignedEmployee->name }}</p>
                                        </div>
                                    @else
                                        <span class="text-sm text-slate-400">— Not assigned</span>
                                    @endif
                                </div>

                                <div class="sm:col-span-2 space-y-1">
                                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Address</p>
                                    <div class="flex items-start gap-1.5">
                                        <svg class="w-4 h-4 text-slate-400 flex-shrink-0 mt-0.5" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        </svg>
                                        <p class="text-sm font-semibold text-slate-800 leading-relaxed">
                                            {{ $lead->address }}</p>
                                    </div>
                                </div>

                                @if ($lead->notes)
                                    <div class="sm:col-span-2 space-y-1">
                                        <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Notes</p>
                                        <p
                                            class="text-sm text-slate-700 leading-relaxed bg-slate-50 rounded-xl px-4 py-3 border border-slate-100">
                                            {{ $lead->notes }}</p>
                                    </div>
                                @endif

                            </div>
                        </div>
                    </div>

                    {{-- Followups Card --}}
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                        <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 bg-blue-50 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                                    </svg>
                                </div>
                                <div>
                                    <h2 class="text-base font-semibold text-slate-900">Followups</h2>
                                    <p class="text-slate-400 text-xs mt-0.5">Recent follow-up activity</p>
                                </div>
                            </div>
                            <a href="{{ route('followups.create', ['lead_id' => $lead->id]) }}"
                                class="inline-flex items-center gap-1.5 px-3 py-2 bg-blue-50 text-blue-700 border border-blue-200 rounded-xl hover:bg-blue-100 transition-all text-xs font-semibold">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                </svg>
                                Add Followup
                            </a>
                        </div>
                        <div class="p-6">
                            <div class="space-y-3">
                                @forelse($lead->followups()->latest()->limit(5)->get() as $followup)
                                    <div
                                        class="flex items-start justify-between py-3 {{ !$loop->last ? 'border-b border-slate-100' : '' }}">
                                        <div class="flex items-start gap-3 min-w-0">
                                            <div
                                                class="w-8 h-8 bg-indigo-50 rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
                                                <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                            </div>
                                            <div class="min-w-0">
                                                <p class="text-sm font-semibold text-slate-900">
                                                    {{ ucfirst($followup->type) }}</p>
                                                <p class="text-xs text-slate-500">
                                                    {{ $followup->followup_date->format('d M Y, H:i') }}</p>
                                                <p class="text-sm text-slate-700 mt-1">{{ $followup->remarks }}</p>
                                            </div>
                                        </div>
                                        <span
                                            class="ml-3 flex-shrink-0 px-2.5 py-1 bg-indigo-50 text-indigo-700 border border-indigo-100 text-xs font-semibold rounded-lg">
                                            {{ ucfirst($followup->status) }}
                                        </span>
                                    </div>
                                @empty
                                    <div class="text-center py-8">
                                        <svg class="w-10 h-10 text-slate-200 mx-auto mb-2" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                                        </svg>
                                        <p class="text-slate-400 text-sm">No followups yet</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    {{-- Tickets Card --}}
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                        <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-9 h-9 bg-violet-50 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <svg class="w-5 h-5 text-violet-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                                    </svg>
                                </div>
                                <div>
                                    <h2 class="text-base font-semibold text-slate-900">Survey Tickets</h2>
                                    <p class="text-slate-400 text-xs mt-0.5">{{ $lead->tickets()->count() }} ticket(s)
                                        created</p>
                                </div>
                            </div>
                            <a href="{{ route('tickets.create', ['lead_id' => $lead->id]) }}"
                                class="inline-flex items-center gap-1.5 px-3 py-2 bg-violet-50 text-violet-700 border border-violet-200 rounded-xl hover:bg-violet-100 transition-all text-xs font-semibold">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                </svg>
                                Create Ticket
                            </a>
                        </div>
                        <div class="p-6">
                            <div class="space-y-3">
                                @forelse($lead->tickets()->latest()->limit(5)->get() as $ticket)
                                    <div
                                        class="flex items-start justify-between py-3 {{ !$loop->last ? 'border-b border-slate-100' : '' }}">
                                        <div class="min-w-0 flex-1">
                                            <p class="text-sm font-semibold text-slate-900">{{ $ticket->ticket_number }}
                                            </p>
                                            <p class="text-xs text-slate-500">{{ $ticket->survey_date->format('d M Y') }}
                                            </p>
                                            <div class="mt-2 flex items-center gap-2">
                                                <div class="flex-1 bg-slate-100 rounded-full h-1.5">
                                                    <div class="bg-indigo-500 h-1.5 rounded-full"
                                                        style="width: {{ $ticket->progress_percentage }}%"></div>
                                                </div>
                                                <span
                                                    class="text-xs text-slate-500 flex-shrink-0">{{ $ticket->progress_percentage }}%</span>
                                            </div>
                                        </div>
                                        <a href="{{ route('tickets.show', $ticket) }}"
                                            class="ml-4 flex-shrink-0 inline-flex items-center gap-1 px-3 py-1.5 bg-slate-50 border border-slate-200 text-slate-600 rounded-lg hover:bg-indigo-50 hover:border-indigo-200 hover:text-indigo-700 transition-all text-xs font-medium">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 5l7 7-7 7" />
                                            </svg>
                                            View
                                        </a>
                                    </div>
                                @empty
                                    <div class="text-center py-8">
                                        <svg class="w-10 h-10 text-slate-200 mx-auto mb-2" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                                        </svg>
                                        <p class="text-slate-400 text-sm">No tickets created yet</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    {{-- Lead Timeline --}}
                    @include('components.lead-timeline')

                </div>

                {{-- Right Sidebar --}}
                <div class="space-y-6">

                    {{-- Quick Stats --}}
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                        <div class="px-6 py-5 border-b border-slate-100">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 bg-amber-50 rounded-lg flex items-center justify-center">
                                    <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                    </svg>
                                </div>
                                <h3 class="text-sm font-semibold text-slate-900">Quick Stats</h3>
                            </div>
                        </div>
                        <div class="p-6 space-y-4">
                            <div class="flex items-center justify-between p-4 bg-blue-50 rounded-xl">
                                <div>
                                    <p class="text-xs text-blue-600 font-medium">Total Followups</p>
                                    <p class="text-2xl font-bold text-blue-700 mt-0.5">{{ $lead->followups()->count() }}
                                    </p>
                                </div>
                                <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center">
                                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                                    </svg>
                                </div>
                            </div>

                            <div class="flex items-center justify-between p-4 bg-violet-50 rounded-xl">
                                <div>
                                    <p class="text-xs text-violet-600 font-medium">Total Tickets</p>
                                    <p class="text-2xl font-bold text-violet-700 mt-0.5">{{ $lead->tickets()->count() }}
                                    </p>
                                </div>
                                <div class="w-10 h-10 bg-violet-100 rounded-xl flex items-center justify-center">
                                    <svg class="w-5 h-5 text-violet-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                                    </svg>
                                </div>
                            </div>

                            <div class="p-4 bg-slate-50 rounded-xl">
                                <p class="text-xs text-slate-500 font-medium">Created On</p>
                                <p class="text-sm font-semibold text-slate-800 mt-1">
                                    {{ $lead->created_at->format('d M Y') }}</p>
                                <p class="text-xs text-slate-400 mt-0.5">{{ $lead->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                    </div>

                    {{-- Financial --}}
                    @if ($lead->account)
                        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                            <div class="px-6 py-5 border-b border-slate-100">
                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-8 bg-emerald-50 rounded-lg flex items-center justify-center">
                                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <h3 class="text-sm font-semibold text-slate-900">Financial</h3>
                                </div>
                            </div>
                            <div class="p-6 space-y-3">
                                <div class="flex justify-between items-center pb-3 border-b border-slate-100">
                                    <p class="text-xs text-slate-500 font-medium">Survey Amount</p>
                                    <p class="text-sm font-bold text-slate-800">
                                        ₹{{ number_format($lead->account->survey_amount, 2) }}</p>
                                </div>
                                <div class="flex justify-between items-center pb-3 border-b border-slate-100">
                                    <p class="text-xs text-slate-500 font-medium">Paid Amount</p>
                                    <p class="text-sm font-bold text-emerald-600">
                                        ₹{{ number_format($lead->account->paid_amount, 2) }}</p>
                                </div>
                                <div class="flex justify-between items-center pb-3 border-b border-slate-100">
                                    <p class="text-xs text-slate-500 font-medium">Remaining</p>
                                    <p class="text-sm font-bold text-red-500">
                                        ₹{{ number_format($lead->account->remaining_amount, 2) }}</p>
                                </div>
                                <div class="flex justify-between items-center">
                                    <p class="text-xs text-slate-500 font-medium">Payment Status</p>
                                    @php
                                        $payColor =
                                            $lead->account->payment_status == 'completed'
                                                ? 'bg-emerald-50 text-emerald-700 border-emerald-200'
                                                : ($lead->account->payment_status == 'paid'
                                                    ? 'bg-indigo-50 text-indigo-700 border-indigo-200'
                                                    : 'bg-amber-50 text-amber-700 border-amber-200');
                                    @endphp
                                    <span class="px-2.5 py-1 rounded-lg text-xs font-semibold border {{ $payColor }}">
                                        {{ ucfirst($lead->account->payment_status) }}
                                    </span>
                                </div>
                                <a href="{{ route('accounts.show', $lead->account) }}"
                                    class="block mt-2 w-full text-center px-3 py-2.5 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 transition-all text-sm font-semibold">
                                    View Account
                                </a>
                            </div>
                        </div>
                    @endif

                    {{-- Confirmations --}}
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                        <div class="px-6 py-5 border-b border-slate-100">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 bg-sky-50 rounded-lg flex items-center justify-center">
                                    <svg class="w-4 h-4 text-sky-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <h3 class="text-sm font-semibold text-slate-900">Confirmations</h3>
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="space-y-2">
                                @forelse($lead->confirmations()->limit(5)->get() as $confirmation)
                                    <div
                                        class="flex items-center justify-between p-3 bg-slate-50 rounded-xl border border-slate-100">
                                        <p class="text-xs text-slate-600 font-medium">
                                            {{ $confirmation->reminder_date->format('d M Y') }}</p>
                                        <span
                                            class="px-2.5 py-1 bg-sky-50 text-sky-700 border border-sky-200 text-xs font-semibold rounded-lg">
                                            {{ ucfirst($confirmation->status) }}
                                        </span>
                                    </div>
                                @empty
                                    <p class="text-slate-400 text-sm text-center py-4">No confirmations yet</p>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    {{-- Quick Actions --}}
                    @can('update', $lead)
                        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                            <div class="px-6 py-5 border-b border-slate-100">
                                <h3 class="text-sm font-semibold text-slate-900">Quick Actions</h3>
                            </div>
                            <div class="p-4 space-y-2">
                                <a href="{{ route('leads.edit', $lead) }}"
                                    class="flex items-center gap-3 px-4 py-3 bg-slate-50 rounded-xl hover:bg-indigo-50 hover:text-indigo-700 transition-all text-sm font-medium text-slate-700 group">
                                    <div
                                        class="w-8 h-8 bg-white border border-slate-200 rounded-lg flex items-center justify-center group-hover:border-indigo-200 group-hover:bg-indigo-50 transition-all">
                                        <svg class="w-4 h-4 text-slate-500 group-hover:text-indigo-600 transition-colors"
                                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </div>
                                    Edit Lead Details
                                </a>
                                <a href="{{ route('followups.create', ['lead_id' => $lead->id]) }}"
                                    class="flex items-center gap-3 px-4 py-3 bg-slate-50 rounded-xl hover:bg-blue-50 hover:text-blue-700 transition-all text-sm font-medium text-slate-700 group">
                                    <div
                                        class="w-8 h-8 bg-white border border-slate-200 rounded-lg flex items-center justify-center group-hover:border-blue-200 group-hover:bg-blue-50 transition-all">
                                        <svg class="w-4 h-4 text-slate-500 group-hover:text-blue-600 transition-colors"
                                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                        </svg>
                                    </div>
                                    Add Followup
                                </a>
                                <a href="{{ route('tickets.create', ['lead_id' => $lead->id]) }}"
                                    class="flex items-center gap-3 px-4 py-3 bg-slate-50 rounded-xl hover:bg-violet-50 hover:text-violet-700 transition-all text-sm font-medium text-slate-700 group">
                                    <div
                                        class="w-8 h-8 bg-white border border-slate-200 rounded-lg flex items-center justify-center group-hover:border-violet-200 group-hover:bg-violet-50 transition-all">
                                        <svg class="w-4 h-4 text-slate-500 group-hover:text-violet-600 transition-colors"
                                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                                        </svg>
                                    </div>
                                    Create Survey Ticket
                                </a>
                            </div>
                        </div>
                    @endcan

                </div>
            </div>

        </div>
    </div>
@endsection
