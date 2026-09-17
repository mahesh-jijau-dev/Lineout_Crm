@extends('layouts.app')

@section('title', $ticket->ticket_number)
@section('page-title', 'Ticket: ' . $ticket->ticket_number)

@section('content')
    <div class="py-4 px-3 sm:py-6 sm:px-6 lg:px-8">

        {{-- ── Header ── --}}
        <div class="max-w-7xl mx-auto mb-6">
            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                <div class="min-w-0">
                    <div class="flex items-center gap-2 text-sm text-slate-500 mb-1 overflow-x-auto whitespace-nowrap">
                        <i class="fa-solid fa-ticket text-slate-400 text-xs"></i>
                        <a href="{{ route('tickets.index') }}" class="hover:text-blue-600 transition-colors">Tickets</a>
                        <i class="fa-solid fa-chevron-right text-slate-300 text-xs"></i>
                        <span class="text-slate-700 font-medium">{{ $ticket->ticket_number }}</span>
                    </div>
                    <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight break-words">
                        {{ $ticket->ticket_number }}</h1>
                    <p class="text-slate-500 mt-1 text-sm break-words">{{ $ticket->lead->name }} &bull;
                        {{ $ticket->survey_location }}</p>
                </div>
                <div class="flex flex-wrap items-center gap-2 self-start w-full sm:w-auto">
                    @can('update', $ticket)
                        <a href="{{ route('tickets.edit', $ticket) }}"
                            class="flex-1 sm:flex-none justify-center inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 text-slate-700 rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all text-sm font-medium shadow-sm">
                            <i class="fa-solid fa-pen text-xs"></i>Edit
                        </a>
                    @endcan
                    @if (
                        $ticket->status != 'completed' &&
                            $ticket->status != 'cancelled' &&
                            (auth()->user()->isBranchAdmin() || auth()->user()->isSuperAdmin()))
                        @can('update', $ticket)
                            <a href="{{ route('tickets.close-form', $ticket) }}"
                                class="flex-1 sm:flex-none justify-center inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-black rounded-xl transition-all text-sm font-medium shadow-sm">
                                <i class="fa-solid fa-circle-check text-xs"></i>Close Ticket
                            </a>
                        @endcan
                    @endif

                    @can('create', App\Models\Expense::class)
                        <a href="{{ route('expenses.create', ['ticket_id' => $ticket->id]) }}"
                            class="flex-1 sm:flex-none justify-center inline-flex items-center gap-2 px-4 py-2.5 bg-orange-600 hover:bg-orange-700 text-white rounded-xl transition-all text-sm font-medium shadow-sm">
                            <i class="fa-solid fa-receipt text-xs"></i>Add Expense
                        </a>
                    @endcan

                    @if ($ticket->status === 'completed')
                        @if ($ticket->invoice)
                            <a href="{{ route('invoices.show', $ticket->invoice) }}"
                                class="flex-1 sm:flex-none justify-center inline-flex items-center gap-2 px-4 py-2.5 bg-slate-100 text-slate-700 border border-slate-200 rounded-xl hover:bg-slate-200 transition-all text-sm font-medium shadow-sm">
                                <i class="fa-solid fa-file-invoice text-xs"></i>Invoice Details
                            </a>
                        @else
                            <a href="{{ route('invoices.create', ['ticket_id' => $ticket->id]) }}"
                                class="flex-1 sm:flex-none justify-center inline-flex items-center gap-2 px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl transition-all text-sm font-medium shadow-sm">
                                <i class="fa-solid fa-file-invoice text-xs"></i>Generate Invoice
                            </a>
                        @endif
                    @endif

                    <a href="{{ route('tickets.index') }}"
                        class="flex-1 sm:flex-none justify-center inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 transition-all text-sm font-medium shadow-sm">
                        <i class="fa-solid fa-arrow-left text-xs"></i>Back
                    </a>
                </div>
            </div>
        </div>

        @if ($ticket->invoice)
            <div class="max-w-7xl mx-auto mb-6">
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="px-4 py-5 sm:px-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <div>
                            <p class="text-xs uppercase tracking-wide text-slate-500">Invoice Summary</p>
                            <h2 class="text-lg sm:text-xl font-semibold text-slate-900 break-words">
                                {{ $ticket->invoice->invoice_number }}</h2>
                            <p class="text-sm text-slate-500 mt-1">Status: <span
                                    class="font-semibold text-slate-700">{{ ucfirst($ticket->invoice->status) }}</span></p>
                        </div>
                        <div class="grid grid-cols-3 gap-2 sm:gap-3 w-full sm:w-auto">
                            <div class="rounded-2xl bg-slate-50 p-3 sm:p-4 text-center">
                                <p class="text-xs uppercase tracking-wide text-slate-500">Total</p>
                                <p class="mt-2 text-base sm:text-lg font-semibold text-slate-900">
                                    ₹{{ number_format($ticket->invoice->total_amount, 2) }}</p>
                            </div>
                            <div class="rounded-2xl bg-slate-50 p-3 sm:p-4 text-center">
                                <p class="text-xs uppercase tracking-wide text-slate-500">Paid</p>
                                <p class="mt-2 text-base sm:text-lg font-semibold text-emerald-700">
                                    ₹{{ number_format($ticket->invoice->paid_amount, 2) }}</p>
                            </div>
                            <div class="rounded-2xl bg-slate-50 p-3 sm:p-4 text-center">
                                <p class="text-xs uppercase tracking-wide text-slate-500">Remaining</p>
                                <p class="mt-2 text-base sm:text-lg font-semibold text-red-700">
                                    ₹{{ number_format($ticket->invoice->remaining_amount, 2) }}</p>
                            </div>
                        </div>
                    </div>
                    <div
                        class="px-4 sm:px-6 pb-5 flex flex-wrap items-center gap-2 sm:gap-3 border-t border-slate-100 bg-slate-50 pt-4">
                        <a href="{{ route('invoices.show', $ticket->invoice) }}"
                            class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-100 text-slate-700 hover:bg-slate-200 transition-all text-sm font-semibold">
                            <i class="fa-solid fa-eye text-xs"></i>View Invoice
                        </a>
                        <a href="{{ route('invoices.download', $ticket->invoice) }}"
                            class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-blue-600 text-white hover:bg-blue-700 transition-all text-sm font-semibold">
                            <i class="fa-solid fa-download text-xs"></i>Download PDF
                        </a>
                        <a href="{{ route('invoices.print', $ticket->invoice) }}"
                            class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-600 text-white hover:bg-emerald-700 transition-all text-sm font-semibold">
                            <i class="fa-solid fa-print text-xs"></i>Print Invoice
                        </a>
                    </div>
                </div>
            </div>
        @endif

        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- ── Main Content (2 cols) --}}
            <div class="lg:col-span-2 space-y-6">

                {{-- Ticket Info Card --}}
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="px-4 py-5 sm:px-6 border-b border-slate-100 bg-gradient-to-r from-blue-600 to-indigo-600">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-ticket text-white text-base"></i>
                            </div>
                            <div>
                                <h2 class="text-base font-semibold text-white">Ticket Information</h2>
                                <p class="text-blue-200 text-xs mt-0.5">Assignment and schedule details</p>
                            </div>
                        </div>
                    </div>
                    <div class="p-4 sm:p-6 grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-5">
                        <div>
                            <p class="text-xs text-slate-400 mb-1 flex items-center gap-1">
                                <i class="fa-solid fa-user text-[10px]"></i>Lead
                            </p>
                            <a href="{{ route('leads.show', $ticket->lead) }}"
                                class="text-base font-semibold text-blue-600 hover:underline break-words">
                                {{ $ticket->lead->lead_number }} – {{ $ticket->lead->name }}
                            </a>
                        </div>
                        <div>
                            <p class="text-xs text-slate-400 mb-1 flex items-center gap-1">
                                <i class="fa-solid fa-user-tie text-[10px]"></i>Assigned Employee
                            </p>
                            <p class="text-base font-semibold text-slate-900">{{ $ticket->assignedEmployee->name }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-slate-400 mb-1 flex items-center gap-1">
                                <i class="fa-solid fa-location-dot text-[10px]"></i>Survey Location
                            </p>
                            <p class="text-base font-semibold text-slate-900 break-words">{{ $ticket->survey_location }}
                            </p>
                        </div>
                        <div>
                            <p class="text-xs text-slate-400 mb-1 flex items-center gap-1">
                                <i class="fa-regular fa-calendar text-[10px]"></i>Survey Date
                            </p>
                            <p class="text-base font-semibold text-slate-900">{{ $ticket->survey_date->format('d M Y') }}
                            </p>
                        </div>
                        @if ($ticket->remarks)
                            <div class="sm:col-span-2">
                                <p class="text-xs text-slate-400 mb-1 flex items-center gap-1">
                                    <i class="fa-solid fa-pen-to-square text-[10px]"></i>Remarks
                                </p>
                                <p class="text-sm text-slate-700 break-words">{{ $ticket->remarks }}</p>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Status & Progress Card --}}
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="px-4 py-5 sm:px-6 border-b border-slate-100 bg-gradient-to-r from-violet-600 to-purple-600">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-chart-line text-white text-base"></i>
                            </div>
                            <div>
                                <h2 class="text-base font-semibold text-white">Status & Progress</h2>
                                <p class="text-violet-200 text-xs mt-0.5">Current state of the ticket</p>
                            </div>
                        </div>
                    </div>
                    <div class="p-4 sm:p-6 space-y-5">
                        <div>
                            <p class="text-xs text-slate-400 mb-2">Status</p>
                            @php
                                $statusCls = match ($ticket->status) {
                                    'completed' => 'bg-emerald-100 text-emerald-800',
                                    'cancelled' => 'bg-red-100 text-red-800',
                                    'ready_for_closure' => 'bg-amber-100 text-amber-800',
                                    'verification' => 'bg-purple-100 text-purple-800',
                                    default => 'bg-blue-100 text-blue-800',
                                };
                                $statusIcon = match ($ticket->status) {
                                    'completed' => 'fa-circle-check',
                                    'cancelled' => 'fa-circle-xmark',
                                    'ready_for_closure' => 'fa-clock',
                                    'verification' => 'fa-magnifying-glass',
                                    default => 'fa-circle-dot',
                                };
                            @endphp
                            <span
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-sm font-semibold {{ $statusCls }}">
                                <i class="fa-solid {{ $statusIcon }} text-xs"></i>
                                {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
                            </span>
                        </div>
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <p class="text-xs text-slate-400">Progress</p>
                                <span class="text-sm font-bold text-violet-600">{{ $ticket->progress_percentage }}%</span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-2.5">
                                <div class="bg-violet-600 h-2.5 rounded-full transition-all"
                                    style="width: {{ $ticket->progress_percentage }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ── Previous Survey Reference (moved inside main grid, right place) ── --}}
                @if ($previousFinalizedDocuments->isNotEmpty() || $previousSiteLocation)
                    <div class="bg-white rounded-2xl shadow-sm border border-amber-200 overflow-hidden">
                        <div
                            class="px-4 py-5 sm:px-6 border-b border-slate-100 bg-gradient-to-r from-amber-500 to-orange-500">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center shrink-0">
                                    <i class="fa-solid fa-clock-rotate-left text-white text-base"></i>
                                </div>
                                <div class="min-w-0">
                                    <h2 class="text-base font-semibold text-white">Previous Survey Reference</h2>
                                    <p class="text-amber-100 text-xs mt-0.5">Finalized docs &amp; location from earlier
                                        tickets on this lead</p>
                                </div>
                            </div>
                        </div>

                        <div class="p-4 sm:p-6 space-y-4">

                            {{-- Previous site location --}}
                            @if ($previousSiteLocation)
                                <div class="p-4 bg-amber-50 border border-amber-200 rounded-xl">
                                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                        <div class="min-w-0">
                                            <p class="text-xs text-amber-700 font-semibold uppercase tracking-wide mb-1">
                                                <i class="fa-solid fa-location-dot text-[10px]"></i> Previous Site Location
                                            </p>
                                            <p class="text-sm text-slate-700 break-words">
                                                {{ $previousSiteLocation->latitude }},
                                                {{ $previousSiteLocation->longitude }}
                                                @if ($previousSiteLocation->address)
                                                    &bull; {{ $previousSiteLocation->address }}
                                                @endif
                                            </p>
                                            <p class="text-xs text-slate-400 mt-1 break-words">
                                                Marked by {{ $previousSiteLocation->markedBy->name }} on
                                                {{ $previousSiteLocation->marked_at->format('d M Y') }}
                                                (Ticket {{ $previousSiteLocation->ticket->ticket_number }})
                                            </p>
                                        </div>
                                        <a href="{{ $previousSiteLocation->google_maps_url }}" target="_blank"
                                            class="w-full sm:w-auto justify-center inline-flex items-center gap-2 px-3 py-2 bg-white border border-amber-300 text-amber-700 rounded-xl text-xs font-semibold hover:bg-amber-100 transition-colors shrink-0">
                                            <i class="fa-solid fa-map-location-dot text-xs"></i> View on Map
                                        </a>
                                    </div>
                                </div>
                            @endif

                            {{-- Previous finalized documents --}}
                            @if ($previousFinalizedDocuments->isNotEmpty())
                                <div>
                                    <p class="text-xs text-slate-400 font-semibold uppercase tracking-wide mb-2">
                                        Finalized Documents ({{ $previousFinalizedDocuments->count() }})
                                    </p>
                                    <div class="space-y-2">
                                        @foreach ($previousFinalizedDocuments as $document)
                                            <div
                                                class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 p-3 bg-emerald-50 border border-emerald-200 rounded-xl">
                                                <div class="flex items-center gap-3 min-w-0">
                                                    @php
                                                        $ext = pathinfo($document->file_name, PATHINFO_EXTENSION);
                                                        $iconClass = match (strtolower($ext)) {
                                                            'pdf' => 'fa-file-pdf text-red-500',
                                                            'jpg', 'jpeg', 'png' => 'fa-file-image text-blue-500',
                                                            'dwg', 'dxf' => 'fa-drafting-compass text-orange-500',
                                                            default => 'fa-file text-slate-400',
                                                        };
                                                    @endphp
                                                    <div
                                                        class="w-8 h-8 rounded-lg bg-white border border-slate-200 flex items-center justify-center shrink-0">
                                                        <i class="fa-solid {{ $iconClass }} text-xs"></i>
                                                    </div>
                                                    <div class="min-w-0">
                                                        <p class="text-sm font-medium text-slate-900 truncate">
                                                            {{ $document->file_name }}</p>
                                                        <p class="text-xs text-slate-500 truncate">
                                                            {{ ucfirst(str_replace('_', ' ', $document->type)) }}
                                                            &bull; Ticket {{ $document->ticket->ticket_number }}
                                                        </p>
                                                    </div>
                                                </div>
                                                <a href="{{ route('documents.download', $document) }}"
                                                    class="w-full sm:w-auto justify-center inline-flex items-center gap-1 px-2.5 py-1.5 bg-white text-blue-600 hover:bg-blue-50 border border-blue-200 rounded-lg text-xs font-medium transition-colors shrink-0">
                                                    <i class="fa-solid fa-download text-xs"></i>Download
                                                </a>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                        </div>
                    </div>
                @endif

                {{-- Documents Card --}}
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                    <div
                        class="px-4 py-5 sm:px-6 border-b border-slate-100 flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-folder-open text-slate-400 text-sm"></i>
                            <h2 class="text-sm font-semibold text-slate-700 uppercase tracking-wide">Documents</h2>
                        </div>
                        @can('create', App\Models\SurveyDocument::class)
                            <button onclick="document.getElementById('uploadModal').classList.remove('hidden')"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-blue-50 text-blue-700 hover:bg-blue-100 border border-blue-200 rounded-lg text-xs font-medium transition-colors">
                                <i class="fa-solid fa-upload text-xs"></i>Upload
                            </button>
                        @endcan
                    </div>
                    <div class="p-4 sm:p-5 space-y-2">
                        @forelse($ticket->documents as $document)
                            <div
                                class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 p-3 border rounded-xl transition-all group
        {{ $document->is_finalized
            ? 'bg-emerald-50 border-emerald-300 shadow-sm'
            : 'bg-slate-50 border-slate-200 hover:border-blue-300 hover:bg-blue-50' }}">

                                <div class="flex items-center gap-3 min-w-0">
                                    {{-- File Icon --}}
                                    <div
                                        class="w-9 h-9 rounded-lg bg-white border border-slate-200 flex items-center justify-center shrink-0 relative">
                                        @php
                                            $ext = pathinfo($document->file_name, PATHINFO_EXTENSION);
                                            $iconClass = match (strtolower($ext)) {
                                                'pdf' => 'fa-file-pdf text-red-500',
                                                'jpg', 'jpeg', 'png' => 'fa-file-image text-blue-500',
                                                'dwg', 'dxf' => 'fa-drafting-compass text-orange-500',
                                                default => 'fa-file text-slate-400',
                                            };
                                        @endphp
                                        <i class="fa-solid {{ $iconClass }} text-sm"></i>

                                        {{-- Finalized checkmark on icon --}}
                                        @if ($document->is_finalized)
                                            <span
                                                class="absolute -top-1.5 -right-1.5 w-4 h-4 bg-emerald-500 rounded-full flex items-center justify-center">
                                                <i class="fa-solid fa-check text-white" style="font-size: 8px;"></i>
                                            </span>
                                        @endif
                                    </div>

                                    {{-- File Info --}}
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <p
                                                class="text-sm font-medium text-slate-900 truncate max-w-[180px] sm:max-w-none">
                                                {{ $document->file_name }}</p>

                                            {{-- FINAL BADGE --}}
                                            @if ($document->is_finalized)
                                                <span
                                                    class="inline-flex items-center gap-1 px-2 py-0.5 bg-emerald-500 text-white text-xs font-bold rounded-full">
                                                    <i class="fa-solid fa-certificate text-[9px]"></i> FINAL
                                                </span>
                                            @endif
                                        </div>

                                        <p class="text-xs text-slate-400 mt-0.5">
                                            {{ ucfirst(str_replace('_', ' ', $document->type)) }}
                                            &bull; {{ number_format($document->file_size / 1024, 1) }} KB
                                        </p>

                                        {{-- Finalized by info --}}
                                        @if ($document->is_finalized && $document->finalizedByUser)
                                            <p class="text-xs text-emerald-600 mt-0.5">
                                                <i class="fa-solid fa-user-check text-[10px]"></i>
                                                Finalized by {{ $document->finalizedByUser->name }}
                                                &bull; {{ $document->finalized_at->format('d M Y') }}
                                            </p>
                                        @endif
                                    </div>
                                </div>

                                {{-- Actions --}}
                                <div class="flex items-center gap-2 shrink-0 flex-wrap sm:ml-3">

                                    {{-- Finalize / Unfinalize - फक्त Admin ला --}}
                                    @if (auth()->user()->isBranchAdmin() || auth()->user()->isSuperAdmin())
                                        <form method="POST" action="{{ route('documents.finalize', $document) }}">
                                            @csrf @method('PATCH')
                                            <button type="submit"
                                                class="inline-flex items-center gap-1 px-2.5 py-1.5 border rounded-lg text-xs font-medium transition-colors
                        {{ $document->is_finalized
                            ? 'bg-white text-amber-600 hover:bg-amber-50 border-amber-200'
                            : 'bg-white text-emerald-600 hover:bg-emerald-50 border-emerald-200' }}">
                                                <i
                                                    class="fa-solid {{ $document->is_finalized ? 'fa-rotate-left' : 'fa-certificate' }} text-xs"></i>
                                                {{ $document->is_finalized ? 'Unfinalize' : 'Finalize' }}
                                            </button>
                                        </form>
                                    @endif

                                    <a href="{{ route('documents.download', $document) }}"
                                        class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-white text-blue-600 hover:bg-blue-50 border border-blue-200 rounded-lg text-xs font-medium transition-colors">
                                        <i class="fa-solid fa-download text-xs"></i>Download
                                    </a>

                                    @can('delete', $document)
                                        <form method="POST" action="{{ route('documents.destroy', $document) }}"
                                            class="inline" onsubmit="return confirm('Delete this document?');">
                                            @csrf @method('DELETE')
                                            <button type="submit"
                                                class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-white text-red-600 hover:bg-red-50 border border-red-200 rounded-lg text-xs font-medium transition-colors">
                                                <i class="fa-solid fa-trash text-xs"></i>Delete
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-10">
                                <i class="fa-solid fa-folder-open text-4xl text-slate-200 mb-3 block"></i>
                                <p class="text-sm text-slate-400 font-medium">No documents uploaded yet</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                @include('tickets.partials._document-thread', ['ticket' => $ticket])
                @include('tickets.partials._document-upload-form', ['ticket' => $ticket])

                {{-- Closing Form (if exists) --}}
                @if ($ticket->closingForm)
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                        <div
                            class="px-4 py-5 sm:px-6 border-b border-slate-100 bg-gradient-to-r from-emerald-600 to-teal-600">
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center shrink-0">
                                        <i class="fa-solid fa-circle-check text-white text-base"></i>
                                    </div>
                                    <div>
                                        <h2 class="text-base font-semibold text-white">Closing Form</h2>
                                        <p class="text-emerald-200 text-xs mt-0.5">Details submitted on closure</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2 flex-wrap">
                                    <a href="{{ route('tickets.close-form.print', $ticket) }}" target="_blank"
                                        class="inline-flex items-center gap-2 px-3 py-2 text-xs font-semibold bg-white/10 border border-white/20 text-white rounded-xl hover:bg-white/15 transition">
                                        <i class="fa-solid fa-print text-[10px]"></i> Print
                                    </a>
                                    <a href="{{ route('tickets.close-form.pdf', $ticket) }}"
                                        class="inline-flex items-center gap-2 px-3 py-2 text-xs font-semibold bg-white/10 border border-white/20 text-white rounded-xl hover:bg-white/15 transition">
                                        <i class="fa-solid fa-file-pdf text-[10px]"></i> Download PDF
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="p-4 sm:p-6 space-y-5">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                <div>
                                    <p class="text-xs text-slate-400 mb-1 flex items-center gap-1">
                                        <i class="fa-solid fa-user text-[10px]"></i>Client Name
                                    </p>
                                    <p class="text-base font-semibold text-slate-900">
                                        {{ $ticket->closingForm->client_name }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-slate-400 mb-1 flex items-center gap-1">
                                        <i class="fa-regular fa-calendar-check text-[10px]"></i>Completion Date
                                    </p>
                                    <p class="text-base font-semibold text-slate-900">
                                        {{ $ticket->closingForm->survey_completion_date->format('d M Y') }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-slate-400 mb-1 flex items-center gap-1">
                                        <i class="fa-solid fa-user-gear text-[10px]"></i>Supervisor
                                    </p>
                                    <p class="text-base font-semibold text-slate-900">
                                        {{ $ticket->closingForm->supervisor?->name ?? ($ticket->assignedEmployee->name ?? '-') }}
                                    </p>
                                </div>
                                <div>
                                    <p class="text-xs text-slate-400 mb-1 flex items-center gap-1">
                                        <i class="fa-solid fa-user-group text-[10px]"></i>Assistant
                                    </p>
                                    <p class="text-base font-semibold text-slate-900">
                                        {{ $ticket->closingForm->assistant?->name ?? '-' }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-slate-400 mb-1 flex items-center gap-1">
                                        <i class="fa-solid fa-car-side text-[10px]"></i>Vehicle
                                    </p>
                                    <p class="text-base font-semibold text-slate-900">
                                        {{ $ticket->closingForm->vehicle_name ?: '-' }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-slate-400 mb-1 flex items-center gap-1">
                                        <i class="fa-solid fa-credit-card text-[10px]"></i>Payment Mode
                                    </p>
                                    <p class="text-base font-semibold text-slate-900">
                                        {{ ucfirst($ticket->closingForm->payment_mode ?? 'N/A') }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-slate-400 mb-1 flex items-center gap-1">
                                        <i class="fa-solid fa-indian-rupee-sign text-[10px]"></i>Cash Collected
                                    </p>
                                    <p class="text-base font-semibold text-slate-900">
                                        ₹{{ number_format($ticket->closingForm->cash_amount ?? 0, 2) }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-slate-400 mb-1 flex items-center gap-1">
                                        <i class="fa-solid fa-browser text-[10px]"></i>Online Collected
                                    </p>
                                    <p class="text-base font-semibold text-slate-900">
                                        ₹{{ number_format($ticket->closingForm->online_amount ?? 0, 2) }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-slate-400 mb-1 flex items-center gap-1">
                                        <i class="fa-solid fa-indian-rupee-sign text-[10px]"></i>Final Amount
                                    </p>
                                    <p class="text-base font-semibold text-slate-900">
                                        ₹{{ number_format($ticket->closingForm->final_amount ?? 0, 2) }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-slate-400 mb-1 flex items-center gap-1">
                                        <i class="fa-solid fa-piggy-bank text-[10px]"></i>Collected Amount
                                    </p>
                                    <p class="text-base font-semibold text-slate-900">
                                        ₹{{ number_format($ticket->closingForm->collected_amount ?? 0, 2) }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-slate-400 mb-1 flex items-center gap-1">
                                        <i class="fa-solid fa-handshake text-[10px]"></i>Customer Confirmation
                                    </p>
                                    <span
                                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold {{ $ticket->closingForm->customer_confirmation == 'confirmed' ? 'bg-emerald-100 text-emerald-800' : ($ticket->closingForm->customer_confirmation == 'rejected' ? 'bg-red-100 text-red-800' : 'bg-amber-100 text-amber-800') }}">
                                        <i
                                            class="fa-solid {{ $ticket->closingForm->customer_confirmation == 'confirmed' ? 'fa-check' : ($ticket->closingForm->customer_confirmation == 'rejected' ? 'fa-xmark' : 'fa-clock') }} text-[10px]"></i>
                                        {{ ucfirst($ticket->closingForm->customer_confirmation) }}
                                    </span>
                                </div>
                            </div>

                            <div class="bg-slate-50 border border-slate-200 rounded-2xl p-4">
                                <p class="text-xs text-slate-500 font-semibold uppercase tracking-[0.3em] mb-3">Structural
                                    Milestones</p>
                                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                                    @php
                                        $milestones = [
                                            'excavation' => 'Excavation Points',
                                            'pcc' => 'PCC Points',
                                            'footing' => 'Footing Points',
                                            'plinth' => 'Plinth Points',
                                            'floors' => 'Floors',
                                        ];
                                    @endphp
                                    @foreach ($milestones as $key => $label)
                                        <div class="bg-white rounded-2xl border border-slate-200 p-4">
                                            <p class="text-xs text-slate-400 mb-2 font-semibold">{{ $label }}</p>
                                            <p class="text-sm text-slate-700"><span class="font-semibold">Columns:</span>
                                                {{ $ticket->closingForm->{$key . '_columns'} ?: '-' }}</p>
                                            <p class="text-sm text-slate-700 mt-2"><span
                                                    class="font-semibold">Notes:</span>
                                                {{ $ticket->closingForm->{$key . '_notes'} ?: '-' }}</p>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                                <div class="bg-white rounded-2xl border border-slate-200 p-4">
                                    <p class="text-xs text-slate-400 mb-2 font-semibold uppercase tracking-[0.3em]">
                                        Architect Design</p>
                                    @if ($ticket->closingForm->architect_design_path)
                                        <a href="{{ asset('uploads/' . $ticket->closingForm->architect_design_path) }}"
                                            target="_blank"
                                            class="text-sm text-blue-600 hover:text-blue-700 font-semibold underline">
                                            View uploaded design file
                                        </a>
                                    @else
                                        <p class="text-sm text-slate-500">No design file uploaded.</p>
                                    @endif
                                </div>
                                <div class="bg-white rounded-2xl border border-slate-200 p-4">
                                    <p class="text-xs text-slate-400 mb-2 font-semibold uppercase tracking-[0.3em]">Closing
                                        Remarks</p>
                                    <p class="text-sm text-slate-700 break-words">
                                        {{ $ticket->closingForm->closing_remarks ?: 'No remarks provided.' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Status History --}}
                @include('components.ticket-status-history')

            </div>

            {{-- ── Right Sidebar ── --}}
            <div class="space-y-6">

                {{-- ── SITE LOCATION CARD ── --}}
                @php $siteLocation = $ticket->siteLocation; @endphp

                <div class="rounded-2xl border border-slate-200 bg-white overflow-hidden shadow-sm">

                    {{-- Header --}}
                    <div class="px-4 py-4 sm:px-5 border-b border-rose-700" style="background:#be123c;">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0"
                                style="background:rgba(255,255,255,0.15);">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-amber-400"
                                    viewBox="0 0 24 24" fill="currentColor">
                                    <path
                                        d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5S10.62 6.5 12 6.5s2.5 1.12 2.5 2.5S13.38 11.5 12 11.5z" />
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-sm font-semibold text-white">Site Location</h2>
                                <p class="text-xs mt-0.5" style="color:#fda4af;">GPS location marked on site</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-4 space-y-3">

                        @if ($siteLocation)

                            {{-- Status Badge --}}
                            <div class="flex items-center gap-3 p-3 bg-emerald-50 border border-emerald-200 rounded-xl">
                                <div class="w-8 h-8 bg-emerald-100 rounded-lg flex items-center justify-center shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-emerald-600"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10" />
                                        <path d="m9 12 2 2 4-4" />
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-xs font-semibold text-emerald-800">Location Marked</p>
                                    <p class="text-xs text-emerald-600 break-words">
                                        By {{ $siteLocation->markedBy->name }} &bull;
                                        {{ $siteLocation->marked_at->format('d M Y, h:i A') }}
                                    </p>
                                </div>
                            </div>

                            {{-- Coordinates --}}
                            <div class="grid grid-cols-2 gap-2">
                                <div class="p-3 bg-slate-50 border border-slate-200 rounded-xl">
                                    <p class="text-xs text-slate-400 mb-1">Latitude</p>
                                    <p class="text-sm font-semibold text-slate-900 break-all">
                                        {{ $siteLocation->latitude }}</p>
                                </div>
                                <div class="p-3 bg-slate-50 border border-slate-200 rounded-xl">
                                    <p class="text-xs text-slate-400 mb-1">Longitude</p>
                                    <p class="text-sm font-semibold text-slate-900 break-all">
                                        {{ $siteLocation->longitude }}</p>
                                </div>
                            </div>

                            {{-- Address --}}
                            @if ($siteLocation->address)
                                <div class="p-3 bg-slate-50 border border-slate-200 rounded-xl">
                                    <p class="text-xs text-slate-400 mb-1">Address</p>
                                    <p class="text-sm text-slate-700 leading-relaxed break-words">
                                        {{ $siteLocation->address }}</p>
                                </div>
                            @endif

                            {{-- Mini Map Preview --}}
                            <div class="rounded-xl overflow-hidden border border-slate-200 relative"
                                style="height:160px;">
                                <iframe
                                    src="https://maps.google.com/maps?q={{ $siteLocation->latitude }},{{ $siteLocation->longitude }}&z=16&output=embed"
                                    width="100%" height="160" style="border:0; display:block;" allowfullscreen=""
                                    loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Site Location Map">
                                </iframe>
                                {{-- Overlay label --}}
                                <div
                                    class="absolute bottom-2 left-2 bg-white/90 border border-slate-200 rounded-lg px-2 py-1 text-xs text-slate-500 flex items-center gap-1 pointer-events-none">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <circle cx="11" cy="11" r="8" />
                                        <path d="m21 21-4.3-4.3" />
                                    </svg>
                                    Map Preview
                                </div>
                            </div>

                            {{-- View on Google Maps --}}
                            <a href="{{ $siteLocation->google_maps_url }}" target="_blank"
                                class="flex items-center justify-center gap-2 w-full px-4 py-2.5 bg-blue-50 hover:bg-blue-100 border border-blue-200 text-blue-700 rounded-xl text-sm font-medium transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <polygon points="3 11 22 2 13 21 11 13 3 11" />
                                </svg>
                                View on Google Maps
                            </a>
                        @else
                            {{-- Not marked yet --}}
                            <div class="text-center py-6">
                                <div
                                    class="w-14 h-14 bg-slate-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-slate-300"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
                                        <circle cx="12" cy="10" r="3" />
                                    </svg>
                                </div>
                                <p class="text-sm font-medium text-slate-400">No location marked yet</p>
                                <p class="text-xs text-slate-300 mt-1">Employee will mark on site visit</p>
                            </div>
                        @endif

                        {{-- Mark / Update Button --}}
                        @if (auth()->id() === $ticket->assigned_employee_id || auth()->user()->isBranchAdmin() || auth()->user()->isSuperAdmin())
                            <button id="markLocationBtn"
                                class="flex items-center justify-center gap-2 w-full px-4 py-2.5 text-white rounded-xl text-sm font-semibold transition-opacity hover:opacity-90 active:opacity-75 cursor-pointer"
                                style="background:#be123c; border:none;">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10" />
                                    <line x1="22" y1="12" x2="18" y2="12" />
                                    <line x1="6" y1="12" x2="2" y2="12" />
                                    <line x1="12" y1="6" x2="12" y2="2" />
                                    <line x1="12" y1="22" x2="12" y2="18" />
                                </svg>
                                {{ $siteLocation ? 'Update Site Location' : 'Mark Site Location' }}
                            </button>
                        @endif

                    </div>
                </div>

                {{-- Quick Status Actions --}}
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="px-4 py-4 sm:px-5 border-b border-slate-100 flex items-center gap-2">
                        <i class="fa-solid fa-bolt text-slate-400 text-sm"></i>
                        <h2 class="text-sm font-semibold text-slate-700 uppercase tracking-wide">Quick Actions</h2>
                    </div>
                    <div class="p-4 space-y-2">
                        @php
                            $statusMap = [
                                'assigned' => [
                                    'label' => 'Assigned',
                                    'icon' => 'fa-user-check',
                                    'color' => 'text-slate-600 bg-slate-50 border-slate-200 hover:bg-slate-100',
                                ],
                                'in_progress' => [
                                    'label' => 'In Progress',
                                    'icon' => 'fa-spinner',
                                    'color' => 'text-blue-700 bg-blue-50 border-blue-200 hover:bg-blue-100',
                                ],
                                'survey_running' => [
                                    'label' => 'Survey Running',
                                    'icon' => 'fa-play-circle',
                                    'color' => 'text-indigo-700 bg-indigo-50 border-indigo-200 hover:bg-indigo-100',
                                ],
                                'verification' => [
                                    'label' => 'Verification',
                                    'icon' => 'fa-magnifying-glass',
                                    'color' => 'text-violet-700 bg-violet-50 border-violet-200 hover:bg-violet-100',
                                ],
                                'ready_for_closure' => [
                                    'label' => 'Ready for Closure',
                                    'icon' => 'fa-clock',
                                    'color' => 'text-amber-700 bg-amber-50 border-amber-200 hover:bg-amber-100',
                                ],
                                'completed' => [
                                    'label' => 'Completed',
                                    'icon' => 'fa-circle-check',
                                    'color' => 'text-emerald-700 bg-emerald-50 border-emerald-200 hover:bg-emerald-100',
                                ],
                            ];
                        @endphp
                        @foreach ($statusMap as $status => $meta)
                            @if ($ticket->status != $status)
                                <form method="POST" action="{{ route('tickets.update-status', $ticket) }}">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status" value="{{ $status }}">
                                    <button type="submit"
                                        class="w-full flex items-center gap-2.5 px-3 py-2.5 border rounded-xl text-sm font-medium transition-all {{ $meta['color'] }}">
                                        <i class="fa-solid {{ $meta['icon'] }} text-xs"></i>
                                        {{ $meta['label'] }}
                                        <i class="fa-solid fa-arrow-right text-xs ml-auto opacity-50"></i>
                                    </button>
                                </form>
                            @else
                                <div
                                    class="flex items-center gap-2.5 px-3 py-2.5 bg-slate-100 border border-slate-200 rounded-xl text-sm font-medium text-slate-400 cursor-default">
                                    <i class="fa-solid {{ $meta['icon'] }} text-xs"></i>
                                    {{ $meta['label'] }}
                                    <span
                                        class="ml-auto text-xs bg-slate-200 text-slate-500 px-1.5 py-0.5 rounded-md">Current</span>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>

                {{-- Lead Info --}}
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="px-4 py-4 sm:px-5 border-b border-slate-100 flex items-center gap-2">
                        <i class="fa-solid fa-address-card text-slate-400 text-sm"></i>
                        <h2 class="text-sm font-semibold text-slate-700 uppercase tracking-wide">Lead Information</h2>
                    </div>
                    <div class="p-4 space-y-3">
                        <div class="flex items-start gap-3">
                            <div
                                class="w-8 h-8 rounded-lg bg-blue-50 border border-blue-100 flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-user text-blue-500 text-xs"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="text-xs text-slate-400">Name</p>
                                <a href="{{ route('leads.show', $ticket->lead) }}"
                                    class="text-sm font-semibold text-blue-600 hover:underline break-words">
                                    {{ $ticket->lead->name }}
                                </a>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div
                                class="w-8 h-8 rounded-lg bg-slate-50 border border-slate-100 flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-phone text-slate-400 text-xs"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="text-xs text-slate-400">Mobile</p>
                                <a href="tel:{{ $ticket->lead->mobile_number }}"
                                    class="text-sm font-semibold text-slate-900 hover:text-blue-600 transition-colors">
                                    {{ $ticket->lead->mobile_number }}
                                </a>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div
                                class="w-8 h-8 rounded-lg bg-slate-50 border border-slate-100 flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-location-dot text-slate-400 text-xs"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="text-xs text-slate-400">Address</p>
                                <p class="text-sm font-medium text-slate-700 break-words">{{ $ticket->lead->address }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Collection Summary --}}
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="px-4 py-4 sm:px-5 border-b border-slate-100 flex items-center gap-2">
                        <i class="fa-solid fa-coins text-slate-400 text-sm"></i>
                        <h2 class="text-sm font-semibold text-slate-700 uppercase tracking-wide">Collection Summary</h2>
                    </div>
                    <div class="p-4 space-y-3">
                        @php
                            $expected = $ticket->collection_amount ?? 0;
                            $paid = $ticket->collection_amount_paid ?? 0;
                            $pending = max(0, $expected - $paid);
                        @endphp

                        <div class="p-3 bg-slate-50 border border-slate-200 rounded-xl text-center">
                            <p class="text-xs uppercase tracking-wide text-slate-500">Expected</p>
                            <p class="mt-2 text-lg font-semibold text-slate-900">₹{{ number_format($expected, 2) }}</p>
                        </div>

                        <div class="grid grid-cols-2 gap-2">
                            <div class="p-3 bg-slate-50 border border-slate-200 rounded-xl text-center">
                                <p class="text-xs uppercase tracking-wide text-slate-500">Paid</p>
                                <p class="mt-2 text-lg font-semibold text-emerald-700">₹{{ number_format($paid, 2) }}</p>
                            </div>
                            <div class="p-3 bg-slate-50 border border-slate-200 rounded-xl text-center">
                                <p class="text-xs uppercase tracking-wide text-slate-500">Pending</p>
                                <p class="mt-2 text-lg font-semibold text-red-700">₹{{ number_format($pending, 2) }}</p>
                            </div>
                        </div>

                        <div class="flex flex-col sm:flex-row gap-2">
                            @if ($ticket->lead && $ticket->lead->account)
                                <a href="{{ route('accounts.show', $ticket->lead->account) }}"
                                    class="flex-1 inline-flex items-center justify-center gap-2 px-3 py-2 bg-slate-100 text-slate-700 rounded-xl hover:bg-slate-200 transition-all text-sm font-medium">
                                    <i class="fa-solid fa-landmark text-xs"></i>Branch Account
                                </a>
                            @endif

                            @if ($ticket->invoice)
                                <a href="{{ route('invoices.show', $ticket->invoice) }}"
                                    class="flex-1 inline-flex items-center justify-center gap-2 px-3 py-2 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 transition-all text-sm font-medium">
                                    <i class="fa-solid fa-file-invoice text-xs"></i>View Invoice
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    @php
        $shouldRequireSiteLocationPrompt = !$siteLocation && auth()->check() && (
            auth()->id() === $ticket->assigned_employee_id ||
            auth()->user()->isBranchAdmin() ||
            auth()->user()->isSuperAdmin()
        );
    @endphp

    {{-- ── Site Location Reminder Modal ── --}}
    <div id="siteLocationReminderModal"
        class="hidden fixed inset-0 bg-slate-900/60 flex items-center justify-center z-[60] p-4">
        <div class="bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-md overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-xl flex items-center justify-center bg-rose-100 text-rose-600">
                        <i class="fa-solid fa-location-dot text-lg"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-slate-900">Mark Site Location</h3>
                        <p class="text-sm text-slate-500">Required before continuing</p>
                    </div>
                </div>
            </div>
            <div class="px-6 py-5 space-y-5">
                <p class="text-sm leading-6 text-slate-600">
                    Please mark the site location for this ticket. The GPS location is required so the team can verify the actual site visit.
                </p>
                <div class="flex flex-col sm:flex-row gap-3">
                    <button type="button" id="siteLocationContinueBtn"
                        class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-3 bg-rose-600 text-white rounded-xl hover:bg-rose-700 transition-all text-sm font-semibold">
                        <i class="fa-solid fa-location-crosshairs text-xs"></i>
                        Use Current Location
                    </button>
                    <button type="button" id="siteLocationLaterBtn"
                        class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-3 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 transition-all text-sm font-medium">
                        Later
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Upload Document Modal ── --}}
    <div id="uploadModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-md max-h-[90vh] overflow-y-auto">
            <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between sticky top-0 bg-white">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-upload text-blue-500 text-sm"></i>
                    <h3 class="text-base font-semibold text-slate-900">Upload Document</h3>
                </div>
                <button onclick="document.getElementById('uploadModal').classList.add('hidden')"
                    class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-slate-100 text-slate-400 hover:text-slate-600 transition-colors">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>
            <form method="POST" action="{{ route('documents.store', $ticket) }}" enctype="multipart/form-data"
                class="p-6 space-y-5">
                @csrf
                <input type="hidden" name="ticket_id" value="{{ $ticket->id }}">
                <div class="space-y-1.5">
                    <label class="block text-sm font-semibold text-slate-700">
                        Document Type <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <i class="fa-solid fa-tag text-slate-400 text-sm"></i>
                        </div>
                        <select name="type" required
                            class="w-full pl-10 pr-10 py-3 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent focus:bg-white transition-all text-slate-800 appearance-none cursor-pointer">
                            <option value="photo">Photo</option>
                            <option value="land_document">Land Document</option>
                            <option value="measurement_file">Measurement File</option>
                            <option value="report_pdf">Report PDF</option>
                            <option value="client_document">Client Document</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none">
                            <i class="fa-solid fa-chevron-down text-slate-400 text-xs"></i>
                        </div>
                    </div>
                </div>
                <div class="space-y-1.5">
                    <label class="block text-sm font-semibold text-slate-700">
                        File <span class="text-red-500">*</span>
                    </label>
                    <label
                        class="flex flex-col items-center justify-center w-full h-32 bg-slate-50 border-2 border-dashed border-slate-300 rounded-xl cursor-pointer hover:bg-blue-50 hover:border-blue-400 transition-all">
                        <i class="fa-solid fa-cloud-arrow-up text-3xl text-slate-300 mb-2"></i>
                        <span class="text-sm text-slate-500">Click to select a file</span>
                        <span class="text-xs text-slate-400 mt-0.5">JPG, PNG, PDF &bull; Max 10MB</span>
                        <input type="file" name="file" required accept=".jpg,.jpeg,.png,.pdf" class="hidden">
                    </label>
                </div>
                <div class="flex flex-col sm:flex-row gap-3 pt-2">
                    <button type="submit"
                        class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition-all text-sm font-semibold">
                        <i class="fa-solid fa-upload text-xs"></i>Upload
                    </button>
                    <button type="button" onclick="document.getElementById('uploadModal').classList.add('hidden')"
                        class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-3 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 transition-all text-sm font-medium">
                        <i class="fa-solid fa-xmark text-xs"></i>Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // ── Upload Modal ──
        document.addEventListener('DOMContentLoaded', function() {
            const modal = document.getElementById('uploadModal');
            if (modal) {
                modal.addEventListener('click', function(e) {
                    if (e.target === modal) modal.classList.add('hidden');
                });
            }
            const fileInput = document.querySelector('input[type="file"]');
            if (fileInput) {
                fileInput.addEventListener('change', function() {
                    const label = this.closest('label');
                    const icon = label.querySelector('i');
                    const span = label.querySelectorAll('span')[0];
                    if (this.files.length > 0) {
                        icon.className = 'fa-solid fa-file-circle-check text-3xl text-emerald-400 mb-2';
                        span.textContent = this.files[0].name;
                    }
                });
            }

            const siteLocationReminderModal = document.getElementById('siteLocationReminderModal');
            const continueSiteLocationBtn = document.getElementById('siteLocationContinueBtn');
            const laterSiteLocationBtn = document.getElementById('siteLocationLaterBtn');
            const markBtn = document.getElementById('markLocationBtn');
            const shouldPromptForLocation = {{ $shouldRequireSiteLocationPrompt ? 'true' : 'false' }};

            function promptForSiteLocation() {
                if (!siteLocationReminderModal || !markBtn) return;
                setTimeout(function() {
                    siteLocationReminderModal.classList.remove('hidden');
                    siteLocationReminderModal.classList.add('flex');
                }, 300);
            }

            if (continueSiteLocationBtn) {
                continueSiteLocationBtn.addEventListener('click', function() {
                    if (siteLocationReminderModal) {
                        siteLocationReminderModal.classList.add('hidden');
                    }
                    if (markBtn) {
                        markBtn.click();
                    }
                });
            }

            if (laterSiteLocationBtn) {
                laterSiteLocationBtn.addEventListener('click', function() {
                    if (siteLocationReminderModal) {
                        siteLocationReminderModal.classList.add('hidden');
                    }
                });
            }

            if (shouldPromptForLocation) {
                promptForSiteLocation();
            }

            // ── Mark Site Location ──
            if (markBtn) {
                markBtn.addEventListener('click', function() {
                    const btn = this;
                    btn.disabled = true;
                    btn.innerHTML =
                        '<i class="fa-solid fa-spinner fa-spin text-xs mr-1.5"></i> Getting Location...';

                    if (!navigator.geolocation) {
                        alert('Geolocation is not supported by your browser.');
                        resetBtn(btn);
                        return;
                    }

                    navigator.geolocation.getCurrentPosition(
                        function(position) {
                            const lat = position.coords.latitude;
                            const lng = position.coords.longitude;

                            fetch('{{ route('tickets.markLocation', $ticket) }}', {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    },
                                    body: JSON.stringify({
                                        latitude: lat,
                                        longitude: lng
                                    }),
                                })
                                .then(res => res.json())
                                .then(data => {
                                    if (data.success) {
                                        window.location.reload();
                                    } else {
                                        alert(data.message || 'Failed to save location.');
                                        resetBtn(btn);
                                    }
                                })
                                .catch(() => {
                                    alert('Server error. Please try again.');
                                    resetBtn(btn);
                                });
                        },
                        function(error) {
                            let msg = 'Unable to get location.';
                            if (error.code === 1) msg =
                                'Location permission denied. Please allow location access in your browser.';
                            if (error.code === 2) msg = 'Location unavailable. Check GPS / network.';
                            if (error.code === 3) msg = 'Location request timed out. Try again.';
                            alert(msg);
                            resetBtn(btn);
                        }, {
                            enableHighAccuracy: true,
                            timeout: 10000
                        }
                    );
                });
            }

            function resetBtn(btn) {
                btn.disabled = false;
                btn.innerHTML =
                    '<i class="fa-solid fa-crosshairs text-xs mr-1.5"></i> {{ $siteLocation ? 'Update Site Location' : 'Mark Site Location' }}';
            }
        });
    </script>
@endsection
