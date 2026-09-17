@extends('layouts.app')

@section('title', $invoice->invoice_number)
@section('page-title', 'Invoice ' . $invoice->invoice_number)

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 py-8 px-4 sm:px-6 lg:px-8">
        <div class="max-w-6xl mx-auto space-y-6">

            {{-- Header --}}
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2 text-sm text-slate-500 mb-1">
                        <a href="{{ route('invoices.index') }}" class="hover:text-indigo-600 transition-colors">Invoices</a>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                        <span class="text-slate-700 font-medium">{{ $invoice->invoice_number }}</span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">{{ $invoice->invoice_number }}
                    </h1>
                    <p class="text-slate-500 mt-1 text-sm">Invoice for ticket {{ $invoice->ticket->ticket_number }}</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('invoices.preview', $invoice) }}"
                        class="inline-flex items-center gap-2 h-11 px-4 bg-slate-100 text-slate-700 rounded-xl hover:bg-slate-200 active:bg-slate-300 transition-all text-sm font-semibold leading-none">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                            </path>
                        </svg>
                        Preview
                    </a>
                    <a href="{{ route('invoices.download', $invoice) }}"
                        class="inline-flex items-center gap-2 h-11 px-4 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 active:bg-indigo-800 transition-all text-sm font-semibold shadow-md hover:shadow-lg leading-none">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H8a2 2 0 01-2-2V5a2 2 0 012-2h6l6 6v11a2 2 0 01-2 2z" />
                        </svg>
                        Download PDF
                    </a>
                    <a href="{{ route('invoices.print', $invoice) }}"
                        class="inline-flex items-center gap-2 h-11 px-4 bg-emerald-600 text-white rounded-xl hover:bg-emerald-700 active:bg-emerald-800 transition-all text-sm font-semibold shadow-md hover:shadow-lg leading-none">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a1 1 0 001-1v-4a1 1 0 00-1-1H9a1 1 0 00-1 1v4a1 1 0 001 1zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                        </svg>
                        Print
                    </a>
                    <form action="{{ route('invoices.destroy', $invoice) }}" method="POST"
                        onsubmit="return confirm('Delete this invoice?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="inline-flex items-center gap-2 h-11 px-4 bg-white border border-red-200 text-red-600 rounded-xl hover:bg-red-50 active:bg-red-100 transition-all text-sm font-semibold leading-none">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                            Delete
                        </button>
                    </form>
                </div>
            </div>

            {{-- Detail Cards --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <h2 class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Invoice Details</h2>
                    </div>
                    <div class="space-y-3 text-sm">
                        <div>
                            <p class="text-slate-500">Invoice Number</p>
                            <p class="font-semibold text-slate-900">{{ $invoice->invoice_number }}</p>
                        </div>
                        <div>
                            <p class="text-slate-500">Invoice Date</p>
                            <p class="font-semibold text-slate-900">{{ $invoice->invoice_date->format('d M Y') }}</p>
                        </div>
                        <div>
                            <p class="text-slate-500">Status</p>
                            <span
                                class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold leading-none mt-1 {{ $invoice->status === 'paid' ? 'bg-emerald-100 text-emerald-700' : ($invoice->status === 'partial' ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-red-700') }}">
                                {{ ucfirst($invoice->status) }}
                            </span>
                        </div>
                        <div>
                            <p class="text-slate-500">Generated By</p>
                            <p class="font-semibold text-slate-900">{{ $invoice->generatedBy->name ?? 'System' }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <h2 class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Lead</h2>
                    </div>
                    <div class="space-y-1.5 text-sm">
                        <p class="font-semibold text-slate-900">{{ $invoice->lead->name }}</p>
                        <p class="text-slate-700">{{ $invoice->lead->mobile_number }}</p>
                        <p class="text-slate-700">{{ $invoice->lead->email }}</p>
                        <p class="text-slate-500">{{ $invoice->lead->address }}</p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-8 h-8 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 012 2h2a2 2 0 012-2M9 5a2 2 0 012-2h2a2 2 0 012-2m-6 9l2 2 4-4" />
                            </svg>
                        </div>
                        <h2 class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Ticket</h2>
                    </div>
                    <div class="space-y-1.5 text-sm">
                        <p class="font-semibold text-slate-900">{{ $invoice->ticket->ticket_number }}</p>
                        <p class="text-slate-700">{{ $invoice->ticket->survey_location }}</p>
                        <p class="text-slate-500">Survey Date:
                            {{ $invoice->ticket->survey_date?->format('d M Y') ?? 'N/A' }}</p>
                        <p class="text-slate-500">Supervisor: {{ $invoice->ticket->assignedEmployee->name ?? 'N/A' }}</p>
                        @php
                            $t_expected = $invoice->ticket->collection_amount ?? 0;
                            $t_paid = $invoice->ticket->collection_amount_paid ?? 0;
                            $t_remaining = max(0, $t_expected - $t_paid);
                        @endphp
                        <div class="mt-3 text-sm">
                            <div class="flex items-center justify-between text-slate-600">
                                <div>Ticket Expected</div>
                                <div class="font-semibold">₹{{ number_format($t_expected, 2) }}</div>
                            </div>
                            <div class="flex items-center justify-between text-emerald-700 mt-1">
                                <div>Paid (Ticket)</div>
                                <div class="font-semibold">₹{{ number_format($t_paid, 2) }}</div>
                            </div>
                            <div class="flex items-center justify-between text-rose-700 mt-1">
                                <div>Remaining (Ticket)</div>
                                <div class="font-semibold">₹{{ number_format($t_remaining, 2) }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Payment Summary --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100 bg-gradient-to-r from-indigo-600 to-blue-600">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V6m0 2v8m0 0v2m0-2c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-base font-semibold text-white">Payment Summary</h2>
                            <p class="text-indigo-200 text-xs mt-0.5">Subtotal, tax and balance breakdown</p>
                        </div>
                    </div>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
                        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Subtotal</p>
                            <p class="mt-2 text-xl font-bold text-slate-900">₹{{ number_format($invoice->subtotal, 2) }}
                            </p>
                        </div>
                        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">GST</p>
                            <p class="mt-2 text-xl font-bold text-slate-900">₹{{ number_format($invoice->gst_amount, 2) }}
                            </p>
                        </div>
                        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-5">
                            <p class="text-xs font-semibold text-emerald-600 uppercase tracking-wide">Paid</p>
                            <p class="mt-2 text-xl font-bold text-emerald-700">
                                ₹{{ number_format($invoice->paid_amount, 2) }}</p>
                        </div>
                        <div class="rounded-2xl border border-rose-200 bg-rose-50 p-5">
                            <p class="text-xs font-semibold text-rose-600 uppercase tracking-wide">Remaining</p>
                            <p class="mt-2 text-xl font-bold text-rose-700">
                                ₹{{ number_format($invoice->remaining_amount, 2) }}</p>
                        </div>
                    </div>

                    <div class="mt-5 rounded-2xl border border-slate-200 bg-slate-50 p-5">
                        <div class="flex items-center justify-between text-sm">
                            <p class="text-slate-500">Discount</p>
                            <p class="text-slate-900 font-semibold">₹{{ number_format($invoice->discount, 2) }}</p>
                        </div>
                        <div class="mt-3 pt-3 border-t border-slate-200 flex items-center justify-between">
                            <p class="text-sm font-semibold text-slate-700">Total Amount</p>
                            <p class="text-lg font-bold text-indigo-700">₹{{ number_format($invoice->total_amount, 2) }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
