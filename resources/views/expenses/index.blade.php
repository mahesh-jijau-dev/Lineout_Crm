@extends('layouts.app')

@section('title', 'Expenses')
@section('page-title', 'Expense Management')

@section('content')
    <div class="space-y-6">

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
    @endphp

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-sm text-slate-500 mb-1">
                <i class="fa-solid fa-receipt w-4"></i>
                <span class="text-slate-700 font-medium">Expenses</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">Expense Management</h1>
            <p class="text-slate-500 mt-1 text-sm sm:text-base">Track and manage all branch expenses.</p>
        </div>
        @can('create', App\Models\Expense::class)
        <a href="{{ route('expenses.create') }}"
            class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 active:bg-indigo-800 transition-all text-sm font-semibold shadow-md hover:shadow-lg self-start sm:self-auto">
            <i class="fa-solid fa-plus"></i>
            New Expense
        </a>
        @endcan
    </div>

    <div class="space-y-6">

        {{-- Stats Cards --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white rounded-2xl border border-slate-200 p-5 flex items-center gap-4 shadow-sm">
                <div class="w-11 h-11 rounded-xl bg-indigo-50 flex items-center justify-center flex-shrink-0">
                    <i class="fa-solid fa-sack-dollar text-indigo-600"></i>
                </div>
                <div>
                    <p class="text-xs font-medium text-slate-500 uppercase tracking-wide">Total Amount</p>
                    <p class="text-xl font-bold text-slate-900">₹{{ number_format($totalExpenses, 2) }}</p>
                </div>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-5 flex items-center gap-4 shadow-sm">
                <div class="w-11 h-11 rounded-xl bg-emerald-50 flex items-center justify-center flex-shrink-0">
                    <i class="fa-solid fa-receipt text-emerald-600"></i>
                </div>
                <div>
                    <p class="text-xs font-medium text-slate-500 uppercase tracking-wide">Total Count</p>
                    <p class="text-xl font-bold text-slate-900">{{ $expenseCount }}</p>
                </div>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-5 flex items-center gap-4 shadow-sm">
                <div class="w-11 h-11 rounded-xl bg-amber-50 flex items-center justify-center flex-shrink-0">
                    <i class="fa-solid fa-chart-line text-amber-600"></i>
                </div>
                <div>
                    <p class="text-xs font-medium text-slate-500 uppercase tracking-wide">Average</p>
                    <p class="text-xl font-bold text-slate-900">₹{{ number_format($avgExpense, 2) }}</p>
                </div>
            </div>
        </div>

        {{-- Filter Card --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 bg-gradient-to-r from-indigo-600 to-blue-600">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-filter text-white text-sm"></i>
                    </div>
                    <h2 class="text-sm font-semibold text-white">Search &amp; Filter</h2>
                </div>
            </div>
            <form method="GET" action="{{ route('expenses.index') }}" class="p-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="relative">
                    <select name="type"
                        class="w-full pl-4 pr-10 py-3 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent focus:bg-white transition-all text-slate-800 appearance-none cursor-pointer">
                        <option value="">All Types</option>
                        @foreach (['travel', 'fuel', 'food', 'water', 'equipment', 'office', 'miscellaneous'] as $type)
                        <option value="{{ $type }}" {{ request('type') == $type ? 'selected' : '' }}>
                            {{ ucfirst($type) }}
                        </option>
                        @endforeach
                    </select>
                    <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none">
                        <i class="fa-solid fa-chevron-down text-slate-400 text-xs"></i>
                    </div>
                </div>
                @if(auth()->user()->isSuperAdmin())
                <div class="relative">
                    <select name="branch_id"
                        class="w-full pl-4 pr-10 py-3 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent focus:bg-white transition-all text-slate-800 appearance-none cursor-pointer">
                        <option value="">All Branches</option>
                        @foreach($branches ?? [] as $branch)
                        <option value="{{ $branch->id }}" {{ request('branch_id') == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
                        @endforeach
                    </select>
                    <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none">
                        <i class="fa-solid fa-chevron-down text-slate-400 text-xs"></i>
                    </div>
                </div>
                @endif
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                        <i class="fa-solid fa-calendar-days text-slate-400 text-sm"></i>
                    </div>
                    <input type="date" name="from_date" value="{{ request('from_date') }}"
                        class="w-full pl-10 pr-4 py-3 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent focus:bg-white transition-all text-slate-800">
                </div>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                        <i class="fa-solid fa-calendar-days text-slate-400 text-sm"></i>
                    </div>
                    <input type="date" name="to_date" value="{{ request('to_date') }}"
                        class="w-full pl-10 pr-4 py-3 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent focus:bg-white transition-all text-slate-800">
                </div>
                <div class="flex gap-2 sm:col-span-2 lg:col-span-1">
                    <button type="submit"
                        class="flex-1 inline-flex items-center justify-center gap-2 px-5 py-3 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700 transition-all shadow-sm">
                        <i class="fa-solid fa-filter"></i> Filter
                    </button>
                    <a href="{{ route('expenses.index') }}"
                        class="inline-flex items-center justify-center gap-2 px-4 py-3 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all font-medium text-sm">
                        <i class="fa-solid fa-rotate-left"></i>
                    </a>
                </div>
            </form>
        </div>

        {{-- Desktop Table --}}
        <div class="hidden lg:block bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Date</th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Type</th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Amount</th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Branch</th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Employee</th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Notes</th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($expenses as $expense)
                        <tr class="hover:bg-slate-50 transition-all">
                            <td class="px-6 py-4 font-medium text-slate-900 whitespace-nowrap">
                                {{ $expense->date->format('d M Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php $color = $typeColors[$expense->type] ?? 'bg-slate-100 text-slate-700'; @endphp
                                <span class="px-3 py-1 rounded-lg text-xs font-semibold {{ $color }}">
                                    {{ ucfirst(str_replace('_', ' ', $expense->type)) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 font-semibold text-slate-900 whitespace-nowrap">₹{{ number_format($expense->amount, 2) }}</td>
                            <td class="px-6 py-4 text-slate-700 whitespace-nowrap">{{ $expense->branch->name }}</td>
                            <td class="px-6 py-4 text-slate-700 whitespace-nowrap">{{ $expense->employee->name ?? '—' }}</td>
                            <td class="px-6 py-4 text-slate-600 max-w-[200px] truncate">{{ $expense->notes ?? '—' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <a href="{{ route('expenses.show', $expense) }}"
                                        class="text-slate-500 hover:text-indigo-600 transition-colors text-xs font-medium">
                                        <i class="fa-solid fa-eye mr-1"></i>View
                                    </a>
                                    @can('update', $expense)
                                    <a href="{{ route('expenses.edit', $expense) }}"
                                        class="text-indigo-600 hover:text-indigo-800 transition-colors text-xs font-medium">
                                        <i class="fa-solid fa-pen mr-1"></i>Edit
                                    </a>
                                    @endcan
                                    @can('delete', $expense)
                                    <form method="POST" action="{{ route('expenses.destroy', $expense) }}" class="inline"
                                        onsubmit="return confirm('Delete this expense?')">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                            class="text-red-500 hover:text-red-700 transition-colors text-xs font-medium">
                                            <i class="fa-solid fa-trash mr-1"></i>Delete
                                        </button>
                                    </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-slate-500">
                                <i class="fa-solid fa-receipt text-3xl text-slate-300 mb-3 block"></i>
                                No expenses found
                                <p class="text-slate-400 text-xs mt-1">Try adjusting your filters</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Mobile Cards --}}
        <div class="lg:hidden space-y-4">
            @forelse($expenses as $expense)
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5">
                <div class="flex items-start justify-between mb-4">
                    <div>
                        @php $color = $typeColors[$expense->type] ?? 'bg-slate-100 text-slate-700'; @endphp
                        <span class="px-2.5 py-1 rounded-lg text-xs font-semibold {{ $color }}">{{ ucfirst($expense->type) }}</span>
                        <p class="text-xs text-slate-400 mt-1.5">{{ $expense->date->format('d M Y') }}</p>
                    </div>
                    <p class="text-lg font-bold text-slate-900">₹{{ number_format($expense->amount, 2) }}</p>
                </div>

                <div class="space-y-2.5 text-sm text-slate-600">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-building text-slate-400 w-4 flex-shrink-0"></i>
                        <span>{{ $expense->branch->name }}</span>
                    </div>
                    @if ($expense->employee)
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-user text-slate-400 w-4 flex-shrink-0"></i>
                        <span>{{ $expense->employee->name }}</span>
                    </div>
                    @endif
                    @if ($expense->notes)
                    <p class="text-xs text-slate-500 line-clamp-2 pl-6">{{ $expense->notes }}</p>
                    @endif
                </div>

                <div class="flex items-center gap-2 mt-4 pt-4 border-t border-slate-200">
                    <a href="{{ route('expenses.show', $expense) }}"
                        class="flex-1 inline-flex items-center justify-center gap-2 px-3 py-2 bg-indigo-50 text-indigo-600 rounded-xl hover:bg-indigo-100 transition-all font-medium text-sm">
                        <i class="fa-solid fa-eye"></i> View
                    </a>
                    @can('update', $expense)
                    <a href="{{ route('expenses.edit', $expense) }}"
                        class="flex-1 inline-flex items-center justify-center gap-2 px-3 py-2 bg-emerald-50 text-emerald-600 rounded-xl hover:bg-emerald-100 transition-all font-medium text-sm">
                        <i class="fa-solid fa-pen"></i> Edit
                    </a>
                    @endcan
                    @can('delete', $expense)
                    <form method="POST" action="{{ route('expenses.destroy', $expense) }}" class="flex-1"
                        onsubmit="return confirm('Delete this expense?')">
                        @csrf @method('DELETE')
                        <button type="submit"
                            class="w-full inline-flex items-center justify-center gap-2 px-3 py-2 bg-red-50 text-red-600 rounded-xl hover:bg-red-100 transition-all font-medium text-sm">
                            <i class="fa-solid fa-trash"></i> Delete
                        </button>
                    </form>
                    @endcan
                </div>
            </div>
            @empty
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-10 text-center">
                <i class="fa-solid fa-receipt text-4xl text-slate-300 mb-3 block"></i>
                <p class="text-lg font-semibold text-slate-700">No expenses found</p>
                <p class="text-slate-400 text-xs mt-1">Try adjusting your filters</p>
            </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        @if ($expenses->hasPages())
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-4">
            {{ $expenses->appends(request()->query())->links() }}
        </div>
        @endif

    </div>
    </div>
@endsection