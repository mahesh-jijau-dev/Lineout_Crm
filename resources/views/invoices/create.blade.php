@extends('layouts.app')

@section('title', 'Generate Invoice')
@section('page-title', 'Generate Invoice')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 py-8 px-4 sm:px-6 lg:px-8">
        <div class="max-w-5xl mx-auto space-y-6">

            {{-- Header --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2 text-sm text-slate-500 mb-1">
                        <a href="{{ route('invoices.index') }}" class="hover:text-indigo-600 transition-colors">Invoices</a>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                        <span class="text-slate-700 font-medium">Generate</span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">Generate Invoice</h1>
                    <p class="text-slate-500 mt-1 text-sm">Invoice will be generated from the account balance for the
                        completed ticket</p>
                </div>
                <a href="{{ route('tickets.show', $ticket) }}"
                    class="inline-flex items-center gap-2 h-11 px-5 bg-white border border-slate-200 text-slate-700 rounded-xl hover:bg-slate-50 active:bg-slate-100 transition-all text-sm font-semibold leading-none">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Back to Ticket
                </a>
            </div>

            {{-- Source Info --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5">
                    <div class="flex items-center gap-2 mb-3">
                        <div class="w-8 h-8 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 012 2h2a2 2 0 012-2M9 5a2 2 0 012-2h2a2 2 0 012-2m-6 9l2 2 4-4" />
                            </svg>
                        </div>
                        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Ticket</p>
                    </div>
                    <p class="text-base font-bold text-slate-900">{{ $ticket->ticket_number }}</p>
                    <p class="text-sm text-slate-600 mt-1">{{ $ticket->survey_location }}</p>
                    <p class="text-sm text-slate-500 mt-1">Survey Date:
                        {{ $ticket->survey_date?->format('d M Y') ?? 'N/A' }}</p>
                    @php
                        $t_expected = $ticket->collection_amount ?? 0;
                        $t_paid = $ticket->collection_amount_paid ?? 0;
                        $t_remaining = max(0, $t_expected - $t_paid);
                    @endphp
                    <div class="mt-3 p-3 rounded-lg bg-slate-50 border border-slate-100 text-sm">
                        <div class="flex items-center justify-between">
                            <div class="text-slate-500">Ticket Expected</div>
                            <div class="font-semibold">₹{{ number_format($t_expected, 2) }}</div>
                        </div>
                        <div class="flex items-center justify-between mt-2">
                            <div class="text-emerald-600">Paid (Ticket)</div>
                            <div class="font-semibold text-emerald-700">₹{{ number_format($t_paid, 2) }}</div>
                        </div>
                        <div class="flex items-center justify-between mt-2">
                            <div class="text-rose-600">Remaining (Ticket)</div>
                            <div class="font-semibold text-rose-700">₹{{ number_format($t_remaining, 2) }}</div>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5">
                    <div class="flex items-center gap-2 mb-3">
                        <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Lead</p>
                    </div>
                    <p class="text-base font-bold text-slate-900">{{ $ticket->lead->name }}</p>
                    <p class="text-sm text-slate-600 mt-1">{{ $ticket->lead->mobile_number }}</p>
                    <p class="text-sm text-slate-500 mt-1">{{ $ticket->lead->address }}</p>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5">
                    <div class="flex items-center gap-2 mb-3">
                        <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V6m0 2v8m0 0v2m0-2c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Account Balance</p>
                    </div>
                    @php
                        $accountSurvey = optional($account)->survey_amount ?? ($ticket->survey_amount ?? $ticket->collection_amount ?? 0);
                        $accountPaid = optional($account)->paid_amount ?? ($ticket->paid_amount ?? $ticket->collection_amount_paid ?? 0);
                        $accountRemaining = optional($account)->remaining_amount ?? max(0, $accountSurvey - $accountPaid);
                    @endphp
                    <p class="text-base font-bold text-slate-900">₹{{ number_format($accountSurvey, 2) }}</p>
                    <p class="text-sm text-emerald-600 mt-1">Paid: ₹{{ number_format($accountPaid, 2) }}</p>
                    <p class="text-sm text-rose-600 mt-1">Remaining: ₹{{ number_format($accountRemaining, 2) }}
                    </p>
                </div>
            </div>

            {{-- Invoice Summary --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100 bg-gradient-to-r from-indigo-600 to-blue-600">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-base font-semibold text-white">Invoice Summary</h2>
                            <p class="text-indigo-200 text-xs mt-0.5">Calculated from account balance</p>
                        </div>
                    </div>
                </div>

                <div class="p-6">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-6">
                        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Subtotal</p>
                            <p class="mt-2 text-2xl font-bold text-slate-900">
                                ₹{{ number_format($invoiceData['subtotal'], 2) }}</p>
                        </div>
                        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">GST
                                ({{ number_format($invoiceData['gst_percentage'], 2) }}%)</p>
                            <p class="mt-2 text-2xl font-bold text-slate-900">
                                ₹{{ number_format($invoiceData['gst_amount'], 2) }}</p>
                        </div>
                        <div class="rounded-2xl border border-indigo-200 bg-indigo-50 p-5">
                            <p class="text-xs font-semibold text-indigo-600 uppercase tracking-wide">Total</p>
                            <p class="mt-2 text-2xl font-bold text-indigo-700">
                                ₹{{ number_format($invoiceData['total_amount'], 2) }}</p>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 text-sm">
                            <div>
                                <p class="text-slate-500">Discount</p>
                                <p class="mt-1 font-semibold text-slate-900">
                                    ₹{{ number_format($invoiceData['discount'], 2) }}</p>
                            </div>
                            <div>
                                <p class="text-slate-500">Paid Amount</p>
                                <p class="mt-1 font-semibold text-emerald-700">
                                    ₹{{ number_format($invoiceData['paid_amount'], 2) }}</p>
                            </div>
                            <div>
                                <p class="text-slate-500">Remaining Amount</p>
                                <p class="mt-1 font-semibold text-rose-700">
                                    ₹{{ number_format($invoiceData['remaining_amount'], 2) }}</p>
                            </div>
                            <div>
                                <p class="text-slate-500">Status</p>
                                <p class="mt-1">
                                    <span
                                        class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold leading-none {{ $invoiceData['status'] === 'paid' ? 'bg-emerald-100 text-emerald-700' : ($invoiceData['status'] === 'partial' ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-red-700') }}">
                                        {{ ucfirst($invoiceData['status']) }}
                                    </span>
                                </p>
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('invoices.store') }}" method="POST" class="mt-6">
                        @csrf
                        <input type="hidden" name="ticket_id" value="{{ $ticket->id }}" />
                        <div class="flex flex-col sm:flex-row items-center gap-3">
                            <button type="submit"
                                class="inline-flex items-center justify-center gap-2 h-12 px-6 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 active:bg-indigo-800 transition-all text-sm font-semibold shadow-md hover:shadow-lg leading-none w-full sm:w-auto">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                Generate Invoice
                            </button>
                            <a href="{{ route('tickets.show', $ticket) }}"
                                class="inline-flex items-center justify-center gap-2 h-12 px-6 bg-white border border-slate-200 text-slate-700 rounded-xl hover:bg-slate-50 active:bg-slate-100 transition-all text-sm font-semibold leading-none w-full sm:w-auto">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
