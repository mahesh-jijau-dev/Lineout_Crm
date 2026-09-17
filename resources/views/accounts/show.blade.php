@extends('layouts.app')

@section('title', 'Account Details')
@section('page-title', 'Account: ' . $account->lead->name)

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 py-8 px-4 sm:px-6 lg:px-8">

    @php
    $statusColor = $account->payment_status == 'completed' ? 'bg-emerald-100 text-emerald-700' : ($account->payment_status == 'paid' ? 'bg-indigo-100 text-indigo-700' : 'bg-amber-100 text-amber-700');
    $progress = $account->survey_amount > 0 ? round(($account->paid_amount / $account->survey_amount) * 100) : 0;
    @endphp

    {{-- Header --}}
    <div class="max-w-6xl mx-auto mb-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 text-sm text-slate-500 mb-1">
                    <i class="fa-solid fa-wallet w-4"></i>
                    <a href="{{ route('accounts.index') }}" class="hover:text-indigo-600 transition-colors">Accounts</a>
                    <i class="fa-solid fa-chevron-right text-xs"></i>
                    <span class="text-slate-700 font-medium">{{ $account->lead->name }}</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">Account — {{ $account->lead->name }}</h1>
                <p class="text-slate-500 mt-1 text-sm sm:text-base">Financial details and collection history.</p>
            </div>
            <div class="flex items-center gap-2 self-start sm:self-auto">
                @if($account->remaining_amount > 0)
                <a href="{{ route('accounts.add-collection', $account) }}"
                    class="inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-600 text-white rounded-xl hover:bg-emerald-700 transition-all text-sm font-semibold shadow-md hover:shadow-lg">
                    <i class="fa-solid fa-plus"></i>
                    Add Payment
                </a>
                @endif
                <a href="{{ route('accounts.index') }}"
                    class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all text-sm font-medium shadow-sm">
                    <i class="fa-solid fa-arrow-left"></i>
                    Back
                </a>
            </div>
        </div>
    </div>

    <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">

            {{-- Financial Summary --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100 bg-gradient-to-r from-indigo-600 to-blue-600">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-coins text-white"></i>
                        </div>
                        <div>
                            <h2 class="text-base font-semibold text-white">Financial Summary</h2>
                            <p class="text-indigo-200 text-xs mt-0.5">Survey, advance, and payment breakdown</p>
                        </div>
                    </div>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="bg-slate-50 rounded-xl p-4">
                            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1 flex items-center gap-1.5">
                                <i class="fa-solid fa-file-invoice"></i>Survey Amount
                            </p>
                            <p class="text-2xl font-bold text-slate-900">₹{{ number_format($account->survey_amount, 2) }}</p>
                        </div>
                        <div class="bg-indigo-50 rounded-xl p-4">
                            <p class="text-xs font-semibold text-indigo-500 uppercase tracking-wide mb-1 flex items-center gap-1.5">
                                <i class="fa-solid fa-hand-holding-dollar"></i>Advance Amount
                            </p>
                            <p class="text-2xl font-bold text-indigo-700">₹{{ number_format($account->advance_amount, 2) }}</p>
                        </div>
                        <div class="bg-emerald-50 rounded-xl p-4">
                            <p class="text-xs font-semibold text-emerald-500 uppercase tracking-wide mb-1 flex items-center gap-1.5">
                                <i class="fa-solid fa-circle-check"></i>Paid Amount
                            </p>
                            <p class="text-2xl font-bold text-emerald-700">₹{{ number_format($account->paid_amount, 2) }}</p>
                        </div>
                        <div class="bg-red-50 rounded-xl p-4">
                            <p class="text-xs font-semibold text-red-500 uppercase tracking-wide mb-1 flex items-center gap-1.5">
                                <i class="fa-solid fa-triangle-exclamation"></i>Remaining Amount
                            </p>
                            <p class="text-2xl font-bold text-red-700">₹{{ number_format($account->remaining_amount, 2) }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Payment Status --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100 bg-gradient-to-r from-violet-600 to-purple-600">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-chart-pie text-white"></i>
                        </div>
                        <h2 class="text-base font-semibold text-white">Payment Status</h2>
                    </div>
                </div>
                <div class="p-6 space-y-4">
                    <div>
                        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">Status</p>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-sm font-semibold {{ $statusColor }}">
                            <i class="fa-solid fa-circle text-[8px]"></i>
                            {{ ucfirst($account->payment_status) }}
                        </span>
                    </div>
                    <div>
                        <div class="w-full bg-slate-100 rounded-full h-4 mb-2 overflow-hidden">
                            <div class="bg-emerald-500 h-4 rounded-full transition-all" style="width: {{ min($progress, 100) }}%"></div>
                        </div>
                        <p class="text-sm text-slate-500">{{ $progress }}% Complete</p>
                    </div>
                </div>
            </div>

            {{-- Collections History --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100 bg-gradient-to-r from-sky-600 to-cyan-600">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-clock-rotate-left text-white"></i>
                        </div>
                        <div>
                            <h2 class="text-base font-semibold text-white">Collections History</h2>
                            <p class="text-sky-200 text-xs mt-0.5">{{ $account->collections->count() }} payment(s) recorded</p>
                        </div>
                    </div>
                </div>
                <div class="p-6 space-y-3">
                    @forelse($account->collections as $collection)
                    <div class="p-4 border border-slate-200 rounded-xl hover:border-indigo-200 hover:bg-slate-50 transition-all">
                        <div class="flex justify-between items-start">
                            <div class="flex items-start gap-3">
                                <div class="w-9 h-9 rounded-lg bg-emerald-100 text-emerald-600 flex items-center justify-center flex-shrink-0">
                                    <i class="fa-solid fa-money-bill-wave text-sm"></i>
                                </div>
                                <div>
                                    <p class="font-semibold text-slate-900">₹{{ number_format($collection->amount, 2) }}</p>
                                    <p class="text-sm text-slate-500">{{ ucfirst(str_replace('_', ' ', $collection->payment_method)) }}</p>
                                    @if($collection->transaction_id)
                                    <p class="text-xs text-slate-400 mt-0.5">ID: {{ $collection->transaction_id }}</p>
                                    @endif
                                </div>
                            </div>
                            <p class="text-sm text-slate-500 whitespace-nowrap">{{ $collection->payment_date->format('d M Y') }}</p>
                        </div>
                    </div>
                    @empty
                    <p class="text-slate-500 text-sm text-center py-4">No collections yet</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Right Sidebar --}}
        <div class="space-y-6">

            {{-- Lead Information --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100 bg-gradient-to-r from-amber-500 to-orange-500">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-user text-white"></i>
                        </div>
                        <h2 class="text-base font-semibold text-white">Lead Information</h2>
                    </div>
                </div>
                <div class="p-6 space-y-4">
                    <div class="flex items-start gap-3">
                        <i class="fa-solid fa-hashtag text-slate-400 mt-1"></i>
                        <div>
                            <p class="text-xs text-slate-500 font-medium uppercase tracking-wide">Lead #</p>
                            <a href="{{ route('leads.show', $account->lead) }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-700 transition-colors">{{ $account->lead->lead_number }}</a>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <i class="fa-solid fa-id-badge text-slate-400 mt-1"></i>
                        <div>
                            <p class="text-xs text-slate-500 font-medium uppercase tracking-wide">Name</p>
                            <p class="text-sm font-semibold text-slate-900">{{ $account->lead->name }}</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <i class="fa-solid fa-phone text-slate-400 mt-1"></i>
                        <div>
                            <p class="text-xs text-slate-500 font-medium uppercase tracking-wide">Mobile</p>
                            <p class="text-sm font-semibold text-slate-900">{{ $account->lead->mobile_number }}</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <i class="fa-solid fa-location-dot text-slate-400 mt-1"></i>
                        <div>
                            <p class="text-xs text-slate-500 font-medium uppercase tracking-wide">Address</p>
                            <p class="text-sm font-semibold text-slate-900">{{ $account->lead->address }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Quick Stats --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100 bg-gradient-to-r from-emerald-600 to-teal-600">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-chart-line text-white"></i>
                        </div>
                        <h2 class="text-base font-semibold text-white">Quick Stats</h2>
                    </div>
                </div>
                <div class="p-6 space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-receipt text-slate-400"></i>
                            <p class="text-sm text-slate-500">Total Collections</p>
                        </div>
                        <p class="text-2xl font-bold text-slate-900">{{ $account->collections->count() }}</p>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-calendar-plus text-slate-400"></i>
                            <p class="text-sm text-slate-500">Created</p>
                        </div>
                        <p class="text-sm font-semibold text-slate-900">{{ $account->created_at->format('d M Y') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection