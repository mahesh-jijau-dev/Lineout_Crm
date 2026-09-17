@extends('layouts.app')

@section('title', 'Target Details')
@section('page-title', 'Target Details')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 py-8 px-4 sm:px-6 lg:px-8">

    <!-- Header -->
    <div class="max-w-7xl mx-auto mb-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 text-sm text-slate-500 mb-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                    <a href="{{ route('targets.index') }}" class="hover:text-indigo-600 transition-colors">Targets</a>
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                    <span class="text-slate-700 font-medium">Details</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">{{ $target->employee->name }}<span class="text-lg text-slate-500 font-normal ml-2">{{ now()->setMonth((int)$target->month)->setYear((int)$target->year)->format('F Y') }}</span></h1>
                <p class="text-slate-500 mt-1 text-sm sm:text-base">View and manage target performance and incentives</p>
            </div>
            <a href="{{ route('targets.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all text-sm font-medium shadow-sm self-start sm:self-auto">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Back to Targets
            </a>
        </div>
    </div>

    <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Main Content (2 columns) -->
        <div class="lg:col-span-2 space-y-6">

            <!-- Performance Summary -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100 bg-gradient-to-r from-indigo-600 to-blue-600">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-base font-semibold text-white">Target Performance</h2>
                            <p class="text-indigo-200 text-xs mt-0.5">Achievement summary and progress</p>
                        </div>
                    </div>
                </div>

                <div class="p-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-8">
                        <div class="space-y-2">
                            <p class="text-sm text-slate-500 font-semibold uppercase tracking-wide">Target Amount</p>
                            <p class="text-4xl font-bold text-slate-900">₹{{ number_format($target->target_amount, 0) }}</p>
                        </div>
                        <div class="space-y-2">
                            <p class="text-sm text-slate-500 font-semibold uppercase tracking-wide">Achieved Amount</p>
                            <p class="text-4xl font-bold text-indigo-600">₹{{ number_format($target->achievement_amount, 0) }}</p>
                        </div>
                    </div>

                    <!-- Progress Bar -->
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-semibold text-slate-700">Achievement Progress</span>
                            <span class="px-3 py-1 rounded-full text-xs font-bold {{ $target->achievement_percentage >= 100 ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                {{ $target->achievement_percentage }}%
                            </span>
                        </div>
                        <div class="w-full bg-slate-200 rounded-full h-3">
                            @php $progressWidth = min(100, $target->achievement_percentage); @endphp
                            <div class="bg-gradient-to-r from-indigo-600 to-blue-600 h-3 rounded-full transition-all" style="width: {{ $progressWidth }}%"></div>
                        </div>
                        <p class="text-xs text-slate-500 font-medium">
                            @if($target->achievement_percentage >= 100)
                            <span class="text-emerald-600">✓ Target achieved!</span>
                            @else
                            <span>₹{{ number_format(max(0, $target->target_amount - $target->achievement_amount), 0) }} remaining</span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            <!-- Incentive Details -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100 bg-gradient-to-r from-emerald-600 to-teal-600">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-base font-semibold text-white">Incentive Calculation</h2>
                            <p class="text-emerald-200 text-xs mt-0.5">Rate and total incentive amount</p>
                        </div>
                    </div>
                </div>

                <div class="p-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <p class="text-sm text-slate-500 font-semibold uppercase tracking-wide">Incentive Rate</p>
                            <p class="text-3xl font-bold text-slate-900">{{ $target->incentive_percentage }}%</p>
                        </div>
                        <div class="space-y-2">
                            <p class="text-sm text-slate-500 font-semibold uppercase tracking-wide">Total Incentive</p>
                            <p class="text-3xl font-bold text-emerald-600">₹{{ number_format($target->incentive_amount, 0) }}</p>
                        </div>
                    </div>

                    <div class="mt-6 pt-6 border-t border-slate-200">
                        <p class="text-sm text-slate-600 mb-3">Incentive will be applicable if achievement exceeds the target amount.</p>
                        <form method="POST" action="{{ route('targets.calculate-incentives', $target) }}" class="inline-block">
                            @csrf
                            <button type="submit" class="inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-600 text-white rounded-xl hover:bg-emerald-700 transition-all text-sm font-semibold shadow-md hover:shadow-lg">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                </svg>
                                Recalculate Incentive
                            </button>
                        </form>
                    </div>
                </div>
            </div>

        </div>

        <!-- Sidebar (1 column) -->
        <div class="lg:col-span-1 space-y-6">

            <!-- Quick Actions -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100 bg-gradient-to-r from-slate-600 to-slate-700">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-base font-semibold text-white">Quick Actions</h2>
                            <p class="text-slate-300 text-xs mt-0.5">Manage this target</p>
                        </div>
                    </div>
                </div>

                <div class="p-6 space-y-2">
                    @can('update', $target)
                    <a href="{{ route('targets.edit', $target) }}" class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 bg-indigo-50 text-indigo-600 rounded-xl hover:bg-indigo-100 transition-all font-semibold text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        Edit Target
                    </a>
                    @endcan
                </div>
            </div>

            <!-- Employee Information -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100 bg-gradient-to-r from-violet-600 to-purple-600">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-base font-semibold text-white">Employee Details</h2>
                            <p class="text-violet-200 text-xs mt-0.5">Associated staff member</p>
                        </div>
                    </div>
                </div>

                <div class="p-6 space-y-4">
                    <div>
                        <p class="text-xs text-slate-500 font-semibold uppercase tracking-wide">Name</p>
                        <a href="{{ route('employees.show', $target->employee) }}" class="text-base font-semibold text-indigo-600 hover:text-indigo-900 transition-colors mt-1">{{ $target->employee->name }}</a>
                    </div>
                    <div class="border-t border-slate-100 pt-4">
                        <p class="text-xs text-slate-500 font-semibold uppercase tracking-wide">Employee Code</p>
                        <p class="text-slate-900 font-medium mt-1">{{ $target->employee->employee_code ?? 'N/A' }}</p>
                    </div>
                    <div class="border-t border-slate-100 pt-4">
                        <p class="text-xs text-slate-500 font-semibold uppercase tracking-wide">Designation</p>
                        <p class="text-slate-900 font-medium mt-1">{{ $target->employee->designation ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>

            <!-- Target Status Card -->
            <div class="bg-gradient-to-br {{ $target->achievement_percentage >= 100 ? 'from-emerald-50 to-teal-50 border-emerald-200' : 'from-amber-50 to-orange-50 border-amber-200' }} rounded-2xl shadow-sm border p-6">
                <div class="flex items-center gap-3 mb-4">
                    @if($target->achievement_percentage >= 100)
                    <div class="w-10 h-10 rounded-full bg-emerald-100 flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-emerald-900">Target Achieved</p>
                        <p class="text-xs text-emerald-700">Excellent performance!</p>
                    </div>
                    @else
                    <div class="w-10 h-10 rounded-full bg-amber-100 flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-amber-900">In Progress</p>
                        <p class="text-xs text-amber-700">Still working on it</p>
                    </div>
                    @endif
                </div>

                <div class="space-y-3 text-sm">
                    <div class="flex items-center justify-between pt-3 border-t {{ $target->achievement_percentage >= 100 ? 'border-emerald-200' : 'border-amber-200' }}">
                        <span class="text-slate-600 font-medium">Period</span>
                        <span class="font-semibold {{ $target->achievement_percentage >= 100 ? 'text-emerald-900' : 'text-amber-900' }}">{{ now()->setMonth((int)$target->month)->setYear((int)$target->year)->format('F Y') }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-600 font-medium">Remaining</span>
                        <span class="font-semibold {{ $target->achievement_percentage >= 100 ? 'text-emerald-900' : 'text-amber-900' }}">₹{{ number_format(max(0, $target->target_amount - $target->achievement_amount), 0) }}</span>
                    </div>
                </div>
            </div>

        </div>

    </div>
</div>
@endsection