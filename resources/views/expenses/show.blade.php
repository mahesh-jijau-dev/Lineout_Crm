@extends('layouts.app')

@section('title', 'Expense Details')
@section('page-title', 'Expense Details')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 py-8 px-4 sm:px-6 lg:px-8">

    @php
    $typeColors = [
    'travel' => 'bg-blue-100 text-blue-700',
    'fuel' => 'bg-orange-100 text-orange-700',
    'food' => 'bg-green-100 text-green-700',
    'water' => 'bg-cyan-100 text-cyan-700',
    'equipment' => 'bg-purple-100 text-purple-700',
    'office' => 'bg-indigo-100 text-indigo-700',
    'miscellaneous' => 'bg-slate-100 text-slate-700',
    ];
    $typeIcons = [
    'travel' => 'fa-plane',
    'fuel' => 'fa-gas-pump',
    'food' => 'fa-utensils',
    'water' => 'fa-droplet',
    'equipment' => 'fa-toolbox',
    'office' => 'fa-building',
    'miscellaneous' => 'fa-ellipsis',
    ];
    $color = $typeColors[$expense->type] ?? 'bg-slate-100 text-slate-700';
    $icon = $typeIcons[$expense->type] ?? 'fa-receipt';
    @endphp

    {{-- Header --}}
    <div class="max-w-6xl mx-auto mb-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 text-sm text-slate-500 mb-1">
                    <i class="fa-solid fa-receipt w-4"></i>
                    <a href="{{ route('expenses.index') }}" class="hover:text-indigo-600 transition-colors">Expenses</a>
                    <i class="fa-solid fa-chevron-right text-xs"></i>
                    <span class="text-slate-700 font-medium">Details</span>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-xl {{ $color }} flex items-center justify-center text-lg flex-shrink-0">
                        <i class="fa-solid {{ $icon }}"></i>
                    </div>
                    <div>
                        <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">₹{{ number_format($expense->amount, 2) }}</h1>
                        <p class="text-slate-500 text-sm sm:text-base">{{ ucfirst(str_replace('_', ' ', $expense->type)) }} expense</p>
                    </div>
                </div>
            </div>
            <div class="flex items-center gap-2 self-start sm:self-auto">
                @can('update', $expense)
                <a href="{{ route('expenses.edit', $expense) }}"
                    class="inline-flex items-center gap-2 px-4 py-2.5 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 transition-all text-sm font-semibold shadow-md hover:shadow-lg">
                    <i class="fa-solid fa-pen"></i>
                    Edit
                </a>
                @endcan
                <a href="{{ route('expenses.index') }}"
                    class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all text-sm font-medium shadow-sm">
                    <i class="fa-solid fa-arrow-left"></i>
                    Back
                </a>
            </div>
        </div>
    </div>

    <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Main Info --}}
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-100 bg-gradient-to-r from-indigo-600 to-blue-600 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-receipt text-white"></i>
                    </div>
                    <div>
                        <h2 class="text-base font-semibold text-white">Expense Information</h2>
                        <p class="text-indigo-200 text-xs mt-0.5">Created {{ $expense->created_at->format('d M Y, h:i A') }}</p>
                    </div>
                </div>
                <span class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-white/20 text-white">
                    {{ ucfirst(str_replace('_', ' ', $expense->type)) }}
                </span>
            </div>

            <div class="p-6 space-y-6">
                {{-- Amount + Date --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div class="bg-indigo-50 rounded-xl p-4">
                        <p class="text-xs font-semibold text-indigo-500 uppercase tracking-wide mb-1 flex items-center gap-1.5">
                            <i class="fa-solid fa-indian-rupee-sign"></i>Amount
                        </p>
                        <p class="text-3xl font-bold text-indigo-700">₹{{ number_format($expense->amount, 2) }}</p>
                    </div>
                    <div class="bg-slate-50 rounded-xl p-4">
                        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1 flex items-center gap-1.5">
                            <i class="fa-solid fa-calendar-days"></i>Date
                        </p>
                        <p class="text-lg font-semibold text-slate-900">{{ \Carbon\Carbon::parse($expense->date)->format('d M Y') }}</p>
                        <p class="text-xs text-slate-400 mt-0.5">{{ \Carbon\Carbon::parse($expense->date)->format('l') }}</p>
                    </div>
                </div>

                {{-- Branch + Employee --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div class="flex items-start gap-3">
                        <i class="fa-solid fa-building text-slate-400 mt-1"></i>
                        <div>
                            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1">Branch</p>
                            <a href="{{ route('branches.show', $expense->branch) }}"
                                class="text-sm font-semibold text-indigo-600 hover:text-indigo-700 transition-colors">
                                {{ $expense->branch->name }}
                            </a>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <i class="fa-solid fa-user text-slate-400 mt-1"></i>
                        <div>
                            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1">Employee</p>
                            @if ($expense->employee)
                            <a href="{{ route('employees.show', $expense->employee) }}"
                                class="text-sm font-semibold text-indigo-600 hover:text-indigo-700 transition-colors">
                                {{ $expense->employee->name }}
                            </a>
                            @else
                            <p class="text-sm text-slate-400">Not assigned</p>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Notes --}}
                @if ($expense->notes)
                <div>
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2 flex items-center gap-1.5">
                        <i class="fa-solid fa-note-sticky"></i>Notes
                    </p>
                    <div class="bg-slate-50 rounded-xl p-4 text-sm text-slate-700 whitespace-pre-wrap leading-relaxed border border-slate-100">
                        {{ $expense->notes }}
                    </div>
                </div>
                @endif

                {{-- Actions --}}
                <div class="flex items-center gap-3 pt-2 border-t border-slate-100">
                    @can('update', $expense)
                    <a href="{{ route('expenses.edit', $expense) }}"
                        class="inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 transition-all shadow-sm">
                        <i class="fa-solid fa-pen"></i>Edit Expense
                    </a>
                    @endcan
                    <a href="{{ route('expenses.index') }}"
                        class="inline-flex items-center gap-2 px-5 py-2.5 bg-slate-100 text-slate-700 text-sm font-semibold rounded-xl hover:bg-slate-200 transition-all">
                        <i class="fa-solid fa-arrow-left"></i>Back
                    </a>
                </div>
            </div>
        </div>

        {{-- Sidebar --}}
        <div class="space-y-6">

            {{-- Summary Card --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100 bg-gradient-to-r from-violet-600 to-purple-600">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-list-check text-white"></i>
                        </div>
                        <h2 class="text-base font-semibold text-white">Summary</h2>
                    </div>
                </div>
                <div class="p-6 space-y-2">
                    <div class="flex justify-between items-center py-2.5 px-3 bg-slate-50 rounded-lg">
                        <span class="text-xs text-slate-600 font-medium">Amount</span>
                        <span class="text-sm font-bold text-slate-900">₹{{ number_format($expense->amount, 2) }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2.5 px-3 bg-slate-50 rounded-lg">
                        <span class="text-xs text-slate-600 font-medium">Type</span>
                        <span class="text-xs font-semibold {{ $color }} px-2 py-0.5 rounded-md">
                            {{ ucfirst(str_replace('_', ' ', $expense->type)) }}
                        </span>
                    </div>
                    <div class="flex justify-between items-center py-2.5 px-3 bg-slate-50 rounded-lg">
                        <span class="text-xs text-slate-600 font-medium">Date</span>
                        <span class="text-xs font-semibold text-slate-700">{{ $expense->date->format('d M Y') }}</span>
                    </div>
                </div>
            </div>

            {{-- Created By Card --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100 bg-gradient-to-r from-emerald-600 to-teal-600">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-user-pen text-white"></i>
                        </div>
                        <h2 class="text-base font-semibold text-white">Created By</h2>
                    </div>
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-emerald-100 flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-user text-emerald-600"></i>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-slate-800">{{ $expense->createdBy?->name ?? 'N/A' }}</p>
                            <p class="text-xs text-slate-400">{{ $expense->created_at->format('d M Y') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection