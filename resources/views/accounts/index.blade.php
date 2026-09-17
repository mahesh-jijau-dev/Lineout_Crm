@extends('layouts.app')

@section('title', 'Accounts')
@section('page-title', 'Financial Accounts')

@section('content')
    <div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-sm text-slate-500 mb-1">
                <i class="fa-solid fa-wallet w-4"></i>
                <span class="text-slate-700 font-medium">Accounts</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">Financial Accounts</h1>
            <p class="text-slate-500 mt-1 text-sm sm:text-base">Track collections, dues and overall profitability.</p>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex items-center gap-4 min-w-0 w-full">
            <div class="w-11 h-11 rounded-xl bg-red-50 flex items-center justify-center flex-shrink-0">
                <i class="fa-solid fa-triangle-exclamation text-red-600"></i>
            </div>
            <div class="min-w-0">
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wide">Outstanding</p>
                <p class="text-xl font-bold text-red-600 truncate">₹{{ number_format($totalOutstanding, 2) }}</p>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex items-center gap-4 min-w-0 w-full">
            <div class="w-11 h-11 rounded-xl bg-emerald-50 flex items-center justify-center flex-shrink-0">
                <i class="fa-solid fa-circle-check text-emerald-600"></i>
            </div>
            <div class="min-w-0">
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wide">Collections</p>
                <p class="text-xl font-bold text-emerald-600 truncate">₹{{ number_format($totalCollections, 2) }}</p>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex items-center gap-4 min-w-0 w-full">
            <div class="w-11 h-11 rounded-xl bg-orange-50 flex items-center justify-center flex-shrink-0">
                <i class="fa-solid fa-receipt text-orange-600"></i>
            </div>
            <div class="min-w-0">
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wide">Expenses</p>
                <p class="text-xl font-bold text-red-600 truncate">₹{{ number_format($totalExpenses, 2) }}</p>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex items-center gap-4 min-w-0 w-full">
            <div class="w-11 h-11 rounded-xl {{ $netProfit >= 0 ? 'bg-emerald-50' : 'bg-red-50' }} flex items-center justify-center flex-shrink-0">
                <i class="fa-solid fa-scale-balanced {{ $netProfit >= 0 ? 'text-emerald-600' : 'text-red-600' }}"></i>
            </div>
            <div class="min-w-0">
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wide">Net Profit</p>
                <p class="text-xl font-bold {{ $netProfit >= 0 ? 'text-emerald-600' : 'text-red-600' }} truncate">₹{{ number_format($netProfit, 2) }}</p>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex items-center gap-4 min-w-0 w-full">
            <div class="w-11 h-11 rounded-xl bg-indigo-50 flex items-center justify-center flex-shrink-0">
                <i class="fa-solid fa-percent text-indigo-600"></i>
            </div>
            <div class="min-w-0">
                <p class="text-xs font-medium text-slate-500 uppercase tracking-wide">Collection Rate</p>
                <p class="text-xl font-bold text-indigo-600 truncate">{{ $collectionRate }}%</p>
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
        <form method="GET" action="{{ route('accounts.index') }}" class="p-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="sm:col-span-2 relative min-w-0">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                    <i class="fa-solid fa-magnifying-glass text-slate-400 text-sm"></i>
                </div>
                <input type="text" name="search" placeholder="Search lead name, mobile..."
                    value="{{ request('search') }}"
                    class="w-full pl-10 pr-4 py-3 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent focus:bg-white transition-all placeholder-slate-400 text-slate-800">
            </div>
            <div class="relative min-w-0">
                <select name="payment_status"
                    class="w-full pl-4 pr-10 py-3 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent focus:bg-white transition-all text-slate-800 appearance-none cursor-pointer">
                    <option value="">All Status</option>
                    <option value="pending" {{ request('payment_status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="partial" {{ request('payment_status') == 'partial' ? 'selected' : '' }}>Partial</option>
                    <option value="paid" {{ request('payment_status') == 'paid' ? 'selected' : '' }}>Paid</option>
                    <option value="completed" {{ request('payment_status') == 'completed' ? 'selected' : '' }}>Completed</option>
                </select>
                <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none">
                    <i class="fa-solid fa-chevron-down text-slate-400 text-xs"></i>
                </div>
            </div>
            @if(auth()->user()->isSuperAdmin())
            <div class="relative min-w-0">
                <select name="branch_id"
                    class="w-full pl-4 pr-10 py-3 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent focus:bg-white transition-all text-slate-800 appearance-none cursor-pointer">
                    <option value="">All Branches</option>
                    @foreach($branches as $branch)
                        <option value="{{ $branch->id }}" {{ request('branch_id') == $branch->id ? 'selected' : '' }}>
                            {{ $branch->name }}
                        </option>
                    @endforeach
                </select>
                <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none">
                    <i class="fa-solid fa-chevron-down text-slate-400 text-xs"></i>
                </div>
            </div>
            @endif
            <div class="flex gap-2 min-w-0">
                <button type="submit"
                    class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-3 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 transition-all font-medium text-sm shadow-sm">
                    <i class="fa-solid fa-filter"></i> Filter
                </button>
                <a href="{{ route('accounts.index') }}"
                    class="inline-flex items-center justify-center gap-2 px-4 py-3 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all font-medium text-sm flex-shrink-0">
                    <i class="fa-solid fa-rotate-left"></i>
                </a>
            </div>
        </form>
    </div>

    {{-- Desktop Table View --}}
    <div class="hidden lg:block bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Lead</th>
                        <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Branch</th>
                        <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Survey Amount</th>
                        <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Paid</th>
                        <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Remaining</th>
                        <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Status</th>
                        <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($accounts as $account)
                    <tr class="hover:bg-slate-50 transition-all">
                        <td class="px-6 py-4 text-slate-900 whitespace-nowrap">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center text-xs font-semibold flex-shrink-0">
                                    {{ strtoupper(substr($account->lead->name, 0, 1)) }}
                                </div>
                                {{ $account->lead->lead_number }} - {{ $account->lead->name }}
                            </div>
                        </td>
                        <td class="px-6 py-4 text-slate-700 whitespace-nowrap">{{ $account->lead->branch->name ?? '-' }}</td>
                        <td class="px-6 py-4 font-medium text-slate-900 whitespace-nowrap">₹{{ number_format($account->survey_amount, 2) }}</td>
                        <td class="px-6 py-4 font-medium text-emerald-600 whitespace-nowrap">₹{{ number_format($account->paid_amount, 2) }}</td>
                        <td class="px-6 py-4 font-medium text-red-600 whitespace-nowrap">₹{{ number_format($account->remaining_amount, 2) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold
                                    {{ $account->payment_status == 'completed' ? 'bg-emerald-100 text-emerald-700' : ($account->payment_status == 'paid' ? 'bg-indigo-100 text-indigo-700' : 'bg-amber-100 text-amber-700') }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $account->payment_status == 'completed' ? 'bg-emerald-500' : ($account->payment_status == 'paid' ? 'bg-indigo-500' : 'bg-amber-500') }}"></span>
                                {{ ucfirst($account->payment_status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap space-x-3">
                            <a href="{{ route('accounts.show', $account) }}" class="text-indigo-600 hover:text-indigo-800 font-medium">
                                <i class="fa-solid fa-eye mr-1"></i>View
                            </a>
                            @if($account->remaining_amount > 0)
                            <a href="{{ route('accounts.add-collection', $account) }}" class="text-emerald-600 hover:text-emerald-800 font-medium">
                                <i class="fa-solid fa-plus mr-1"></i>Add Payment
                            </a>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-slate-500">
                            <i class="fa-solid fa-wallet text-3xl text-slate-300 mb-3 block"></i>
                            No accounts found
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Mobile Card View --}}
    <div class="lg:hidden space-y-4">
        @forelse($accounts as $account)
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5">
            <div class="flex items-start justify-between mb-4 gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-11 h-11 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center text-sm font-semibold flex-shrink-0">
                        {{ strtoupper(substr($account->lead->name, 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                        <h3 class="text-base sm:text-lg font-semibold text-slate-900 truncate">{{ $account->lead->lead_number }} - {{ $account->lead->name }}</h3>
                        <p class="text-sm text-slate-500 mt-0.5 truncate">Branch: {{ $account->lead->branch->name ?? '-' }}</p>
                        <p class="text-sm text-slate-500 mt-0.5 truncate">Survey: ₹{{ number_format($account->survey_amount, 2) }}</p>
                    </div>
                </div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold flex-shrink-0
                        {{ $account->payment_status == 'completed' ? 'bg-emerald-100 text-emerald-700' : ($account->payment_status == 'paid' ? 'bg-indigo-100 text-indigo-700' : 'bg-amber-100 text-amber-700') }}">
                    <span class="w-1.5 h-1.5 rounded-full {{ $account->payment_status == 'completed' ? 'bg-emerald-500' : ($account->payment_status == 'paid' ? 'bg-indigo-500' : 'bg-amber-500') }}"></span>
                    {{ ucfirst($account->payment_status) }}
                </span>
            </div>
            <div class="grid grid-cols-2 gap-4 text-sm mb-4">
                <div class="flex items-center gap-2 min-w-0">
                    <i class="fa-solid fa-circle-check text-emerald-400 flex-shrink-0"></i>
                    <div class="min-w-0">
                        <p class="text-xs text-slate-500">Paid</p>
                        <p class="font-semibold text-emerald-600 truncate">₹{{ number_format($account->paid_amount, 2) }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-2 min-w-0">
                    <i class="fa-solid fa-triangle-exclamation text-red-400 flex-shrink-0"></i>
                    <div class="min-w-0">
                        <p class="text-xs text-slate-500">Remaining</p>
                        <p class="font-semibold text-red-600 truncate">₹{{ number_format($account->remaining_amount, 2) }}</p>
                    </div>
                </div>
            </div>
            <div class="flex items-center gap-2 pt-4 border-t border-slate-200">
                <a href="{{ route('accounts.show', $account) }}"
                    class="flex-1 inline-flex items-center justify-center gap-2 px-3 py-2 bg-indigo-50 text-indigo-600 rounded-xl hover:bg-indigo-100 transition-all font-medium text-sm">
                    <i class="fa-solid fa-eye"></i> View
                </a>
                @if($account->remaining_amount > 0)
                <a href="{{ route('accounts.add-collection', $account) }}"
                    class="flex-1 inline-flex items-center justify-center gap-2 px-3 py-2 bg-emerald-50 text-emerald-600 rounded-xl hover:bg-emerald-100 transition-all font-medium text-sm">
                    <i class="fa-solid fa-plus"></i> Add Payment
                </a>
                @endif
            </div>
        </div>
        @empty
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-10 text-center">
            <i class="fa-solid fa-wallet text-4xl text-slate-300 mb-3 block"></i>
            <p class="text-lg font-semibold text-slate-700">No accounts found</p>
        </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if($accounts->hasPages())
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-4">
        {{ $accounts->appends(request()->query())->links() }}
    </div>
    @endif

    </div>
@endsection