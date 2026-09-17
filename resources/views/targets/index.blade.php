@extends('layouts.app')

@section('title', 'Targets')
@section('page-title', 'Monthly Targets & Incentives')

@section('content')
    <div class="space-y-6">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-sm text-slate-500 mb-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
                <span class="text-slate-700 font-medium">Dashboard</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">Targets & Incentives</h1>
            <p class="text-slate-500 mt-1 text-sm sm:text-base">Monitor monthly targets and employee incentive calculations</p>
        </div>
        @can('create', App\Models\Target::class)
        <a href="{{ route('targets.create') }}" class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-gradient-to-r from-indigo-600 to-blue-600 text-white rounded-xl hover:shadow-lg hover:shadow-indigo-200 transition-all font-semibold shadow-md self-start sm:self-auto">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            New Target
        </a>
        @endcan
    </div>

    <div class="space-y-6">

        <!-- Filter Section -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-100 bg-gradient-to-r from-slate-600 to-slate-700">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-base font-semibold text-white">Filter Targets</h2>
                        <p class="text-slate-300 text-xs mt-0.5">Search by month and year</p>
                    </div>
                </div>
            </div>

            <div class="p-6">
                <form method="GET" action="{{ route('targets.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <!-- Month Filter -->
                    <div class="space-y-1.5">
                        <label class="block text-sm font-semibold text-slate-700">Month</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <select name="month" class="w-full pl-10 pr-10 py-3 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-slate-500 focus:border-transparent focus:bg-white transition-all text-slate-800 appearance-none cursor-pointer">
                                <option value="">All Months</option>
                                @for($m = 1; $m <= 12; $m++)
                                    <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>{{ now()->setMonth($m)->format('F') }}</option>
                                    @endfor
                            </select>
                            <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Year Filter -->
                    <div class="space-y-1.5">
                        <label class="block text-sm font-semibold text-slate-700">Year</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <select name="year" class="w-full pl-10 pr-10 py-3 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-slate-500 focus:border-transparent focus:bg-white transition-all text-slate-800 appearance-none cursor-pointer">
                                <option value="">All Years</option>
                                @for($y = now()->year - 2; $y <= now()->year + 1; $y++)
                                    <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>{{ $y }}</option>
                                    @endfor
                            </select>
                            <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div class="md:col-span-2"></div>

                    <!-- Action Buttons -->
                    <div class="flex gap-2 sm:col-span-2 md:col-span-4 md:justify-end">
                        <button type="submit" class="flex-1 md:flex-initial px-6 py-3 bg-gradient-to-r from-indigo-600 to-blue-600 text-white rounded-xl hover:shadow-lg hover:shadow-indigo-200 transition-all font-semibold shadow-md">
                            <span class="flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                                Filter
                            </span>
                        </button>
                        <a href="{{ route('targets.index') }}" class="flex-1 md:flex-initial px-6 py-3 bg-white border border-slate-300 text-slate-700 rounded-xl hover:bg-slate-50 transition-all font-semibold">
                            Reset
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Desktop Table View -->
        <div class="hidden lg:block bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Employee</th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Period</th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Target Amount</th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Achievement</th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Progress</th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Incentive</th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($targets as $target)
                        <tr class="hover:bg-slate-50 transition-all">
                            <td class="px-6 py-4 text-slate-900 whitespace-nowrap font-medium">{{ $target->employee->name }}</td>
                            <td class="px-6 py-4 text-slate-700 whitespace-nowrap">{{ now()->setMonth((int)$target->month)->setYear((int)$target->year)->format('F Y') }}</td>
                            <td class="px-6 py-4 font-semibold text-slate-900 whitespace-nowrap">₹{{ number_format($target->target_amount, 2) }}</td>
                            <td class="px-6 py-4 text-slate-700 whitespace-nowrap">₹{{ number_format($target->achievement_amount, 2) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="space-y-2">
                                    <div class="w-32 bg-slate-200 rounded-full h-2">
                                        <div class="bg-gradient-to-r from-indigo-600 to-blue-600 h-2 rounded-full" style="width: {{ min(100, $target->achievement_percentage) }}%"></div>
                                    </div>
                                    <span class="text-xs font-semibold text-slate-600">{{ $target->achievement_percentage }}%</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 font-semibold">
                                <span class="px-3 py-1.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">₹{{ number_format($target->incentive_amount, 2) }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap space-x-2">
                                <a href="{{ route('targets.show', $target) }}" class="inline-flex items-center gap-1.5 text-indigo-600 hover:text-indigo-900 font-medium text-sm px-3 py-1.5 rounded-lg hover:bg-indigo-50 transition-all">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    View
                                </a>
                                @can('update', $target)
                                <a href="{{ route('targets.edit', $target) }}" class="inline-flex items-center gap-1.5 text-emerald-600 hover:text-emerald-900 font-medium text-sm px-3 py-1.5 rounded-lg hover:bg-emerald-50 transition-all">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                    Edit
                                </a>
                                @endcan
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <svg class="w-16 h-16 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                </svg>
                                <p class="text-lg font-semibold text-slate-700">No targets found</p>
                                <p class="text-slate-500 text-sm mt-1">Try adjusting your filters or create a new target</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Mobile Card View -->
        <div class="lg:hidden space-y-4">
            @forelse($targets as $target)
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden hover:shadow-md transition-all">
                <div class="px-5 py-4 border-b border-slate-100 bg-gradient-to-r from-indigo-500 to-blue-500">
                    <div class="flex items-start justify-between">
                        <div>
                            <h3 class="text-base font-semibold text-white">{{ $target->employee->name }}</h3>
                            <p class="text-sm text-indigo-100 mt-1">{{ now()->setMonth((int)$target->month)->setYear((int)$target->year)->format('F Y') }}</p>
                        </div>
                        <span class="px-3 py-1.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700 whitespace-nowrap ml-2">
                            ₹{{ number_format($target->incentive_amount, 2) }}
                        </span>
                    </div>
                </div>

                <div class="p-5 space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-xs text-slate-500 font-semibold uppercase tracking-wide">Target</p>
                            <p class="text-lg font-bold text-slate-900 mt-1">₹{{ number_format($target->target_amount, 2) }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-slate-500 font-semibold uppercase tracking-wide">Achieved</p>
                            <p class="text-lg font-bold text-indigo-600 mt-1">₹{{ number_format($target->achievement_amount, 2) }}</p>
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs text-slate-600 font-semibold">Progress</span>
                            <span class="text-sm font-bold text-slate-900">{{ $target->achievement_percentage }}%</span>
                        </div>
                        <div class="w-full bg-slate-200 rounded-full h-2.5">
                            <div class="bg-gradient-to-r from-indigo-600 to-blue-600 h-2.5 rounded-full transition-all" style="width: {{ min(100, $target->achievement_percentage) }}%"></div>
                        </div>
                    </div>

                    <div class="flex gap-2 pt-2">
                        <a href="{{ route('targets.show', $target) }}" class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-indigo-50 text-indigo-600 rounded-xl hover:bg-indigo-100 transition-all font-semibold text-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            View
                        </a>
                        @can('update', $target)
                        <a href="{{ route('targets.edit', $target) }}" class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-emerald-50 text-emerald-600 rounded-xl hover:bg-emerald-100 transition-all font-semibold text-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                            Edit
                        </a>
                        @endcan
                    </div>
                </div>
            </div>
            @empty
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-12 text-center">
                <svg class="w-20 h-20 text-slate-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
                <p class="text-lg font-semibold text-slate-700">No targets found</p>
                <p class="text-slate-500 text-sm mt-2">Try adjusting your filters or create a new target</p>
            </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($targets->hasPages())
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-4">
            {{ $targets->appends(request()->query())->links() }}
        </div>
        @endif

    </div>
    </div>
@endsection