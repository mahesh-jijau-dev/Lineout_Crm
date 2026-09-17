@extends('layouts.app')

@section('title', 'Followup Details')
@section('page-title', 'Follow-up Details')

@section('content')
    @php
        $typeMap = [
            'call' => [
                'label' => 'Call',
                'icon' =>
                    'M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z',
            ],
            'whatsapp' => [
                'label' => 'WhatsApp',
                'icon' =>
                    'M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z',
            ],
            'meeting' => [
                'label' => 'Meeting',
                'icon' =>
                    'M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-2.13a4 4 0 10-4-4 4 4 0 004 4zm6 0a4 4 0 10-4-4',
            ],
            'site_visit' => [
                'label' => 'Site Visit',
                'icon' =>
                    'M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z|M15 11a3 3 0 11-6 0 3 3 0 016 0z',
            ],
            'email' => [
                'label' => 'Email',
                'icon' =>
                    'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z',
            ],
        ];
        $statusMap = [
            'completed' => ['label' => 'Completed', 'color' => 'bg-green-100 text-green-700 ring-1 ring-green-200'],
            'rescheduled' => ['label' => 'Rescheduled', 'color' => 'bg-amber-100 text-amber-700 ring-1 ring-amber-200'],
            'pending' => ['label' => 'Pending', 'color' => 'bg-blue-100 text-blue-700 ring-1 ring-blue-200'],
        ];
        $type = $typeMap[$followup->type] ?? [
            'label' => ucfirst($followup->type),
            'icon' =>
                'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z',
        ];
        $status = $statusMap[$followup->status] ?? [
            'label' => ucfirst($followup->status),
            'color' => 'bg-slate-100 text-slate-700',
        ];
    @endphp

    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 py-8 px-4 sm:px-6 lg:px-8">

        {{-- Header --}}
        <div class="max-w-6xl mx-auto mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2 text-sm text-slate-500 mb-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <a href="{{ route('followups.index') }}"
                            class="hover:text-indigo-600 transition-colors">Followups</a>
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                        <span class="text-slate-700 font-medium">Details</span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">Follow-up Details</h1>
                    <p class="text-slate-500 mt-1 text-sm sm:text-base">{{ $type['label'] }} scheduled for
                        {{ \Carbon\Carbon::parse($followup->followup_date)->format('d M Y, h:i A') }}.</p>
                </div>
                <a href="{{ route('followups.index') }}"
                    class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all text-sm font-medium shadow-sm self-start sm:self-auto">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Back to Followups
                </a>
            </div>
        </div>

        <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- Main Info --}}
            <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100 bg-gradient-to-r from-indigo-600 to-blue-600">
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    @foreach (explode('|', $type['icon']) as $d)
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="{{ $d }}" />
                                    @endforeach
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-base font-semibold text-white">{{ $type['label'] }} Follow-up</h2>
                                <p class="text-indigo-200 text-xs mt-0.5">
                                    {{ \Carbon\Carbon::parse($followup->followup_date)->format('d M Y, h:i A') }}</p>
                            </div>
                        </div>
                        <span
                            class="px-3 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap {{ $status['color'] }}">{{ $status['label'] }}</span>
                    </div>
                </div>

                <div class="p-6 space-y-6">
                    <div class="space-y-1.5">
                        <label class="block text-sm font-semibold text-slate-700">Notes</label>
                        @if ($followup->notes)
                            <p
                                class="text-sm text-slate-700 whitespace-pre-wrap bg-slate-50 border border-slate-200 rounded-xl p-4">
                                {{ $followup->notes }}</p>
                        @else
                            <p class="text-sm text-slate-400 italic bg-slate-50 border border-slate-200 rounded-xl p-4">No
                                notes added for this follow-up.</p>
                        @endif
                    </div>

                    @if ($followup->next_followup_date)
                        <div class="flex items-center gap-3 bg-amber-50 border border-amber-100 rounded-xl px-4 py-3">
                            <svg class="w-4 h-4 text-amber-500 flex-shrink-0" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <div>
                                <p class="text-xs font-semibold text-amber-700 uppercase tracking-wide">Next Follow-up</p>
                                <p class="text-sm text-amber-900 font-medium">
                                    {{ \Carbon\Carbon::parse($followup->next_followup_date)->format('d M Y') }}</p>
                            </div>
                        </div>
                    @endif

                    <p class="text-xs text-slate-400">Created on {{ $followup->created_at->format('d M Y \a\t h:i A') }}
                    </p>

                    <div class="flex flex-wrap gap-3 border-t border-slate-100 pt-6">
                        <a href="{{ route('tickets.create', ['lead_id' => $followup->lead_id]) }}"
                            class="inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-600 text-white rounded-xl hover:bg-emerald-700 transition-all font-medium text-sm shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Create Ticket
                        </a>
                        @can('update', $followup)
                            <a href="{{ route('followups.edit', $followup) }}"
                                class="inline-flex items-center gap-2 px-4 py-2.5 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 transition-all font-medium text-sm shadow-sm">Edit</a>
                        @endcan
                        <a href="{{ route('followups.index') }}"
                            class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 transition-all font-medium text-sm">Back
                            to Followups</a>
                    </div>
                </div>
            </div>

            {{-- Lead Sidebar --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100 bg-gradient-to-r from-violet-600 to-purple-600">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-base font-semibold text-white">Lead Information</h2>
                            <p class="text-violet-200 text-xs mt-0.5">{{ $followup->lead->lead_number }}</p>
                        </div>
                    </div>
                </div>

                <div class="p-6 space-y-4">
                    <div>
                        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1">Name</p>
                        <a href="{{ route('leads.show', $followup->lead) }}"
                            class="text-sm font-medium text-slate-900 hover:text-indigo-600 transition-colors">{{ $followup->lead->name }}</a>
                    </div>

                    <div>
                        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1">Mobile</p>
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            <a href="tel:{{ $followup->lead->mobile_number }}"
                                class="text-sm text-indigo-600 hover:text-indigo-700 font-medium">{{ $followup->lead->mobile_number }}</a>
                        </div>
                    </div>

                    <div>
                        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1">Email</p>
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            @if ($followup->lead->email)
                                <a href="mailto:{{ $followup->lead->email }}"
                                    class="text-sm text-indigo-600 hover:text-indigo-700 font-medium truncate">{{ $followup->lead->email }}</a>
                            @else
                                <span class="text-sm text-slate-400">No email on file</span>
                            @endif
                        </div>
                    </div>

                    <div class="pt-3 border-t border-slate-100">
                        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">Lead Status</p>
                        <span
                            class="px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">{{ ucfirst(str_replace('_', ' ', $followup->lead->status)) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
    