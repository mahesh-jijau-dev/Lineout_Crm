@extends('layouts.app')

@section('title', $employee->name)
@section('page-title', 'Employee: ' . $employee->name)

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 py-8 px-4 sm:px-6 lg:px-8">

    {{-- Header --}}
    <div class="max-w-7xl mx-auto mb-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 text-sm text-slate-500 mb-1">
                    <i class="fa-solid fa-users w-4"></i>
                    <a href="{{ route('employees.index') }}" class="hover:text-indigo-600 transition-colors">Employees</a>
                    <i class="fa-solid fa-chevron-right text-xs"></i>
                    <span class="text-slate-700 font-medium">{{ $employee->name }}</span>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center text-lg font-bold flex-shrink-0">
                        {{ strtoupper(substr($employee->name, 0, 1)) }}
                    </div>
                    <div>
                        <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">{{ $employee->name }}</h1>
                        <p class="text-slate-500 text-sm sm:text-base">{{ $employee->designation }}</p>
                    </div>
                </div>
            </div>
            <div class="flex items-center gap-2 self-start sm:self-auto">
                @can('update', $employee)
                <a href="{{ route('employees.edit', $employee) }}"
                    class="inline-flex items-center gap-2 px-4 py-2.5 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 transition-all text-sm font-semibold shadow-md hover:shadow-lg">
                    <i class="fa-solid fa-pen"></i>
                    Edit
                </a>
                @endcan
                <a href="{{ route('employees.index') }}"
                    class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all text-sm font-medium shadow-sm">
                    <i class="fa-solid fa-arrow-left"></i>
                    Back
                </a>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">

            {{-- Employee Information --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100 bg-gradient-to-r from-indigo-600 to-blue-600">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-id-card text-white"></i>
                        </div>
                        <div>
                            <h2 class="text-base font-semibold text-white">Employee Information</h2>
                            <p class="text-indigo-200 text-xs mt-0.5">Personal and employment details</p>
                        </div>
                    </div>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="flex items-start gap-3">
                            <i class="fa-solid fa-hashtag text-slate-400 mt-1"></i>
                            <div>
                                <p class="text-xs text-slate-500 font-medium uppercase tracking-wide">Employee Code</p>
                                <p class="text-base font-semibold text-slate-900 mt-0.5">{{ $employee->employee_code }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <i class="fa-solid fa-user-tie text-slate-400 mt-1"></i>
                            <div>
                                <p class="text-xs text-slate-500 font-medium uppercase tracking-wide">Designation</p>
                                <p class="text-base font-semibold text-slate-900 mt-0.5">{{ $employee->designation }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <i class="fa-solid fa-phone text-slate-400 mt-1"></i>
                            <div>
                                <p class="text-xs text-slate-500 font-medium uppercase tracking-wide">Mobile</p>
                                <a href="tel:{{ $employee->mobile }}" class="text-base font-semibold text-indigo-600 hover:text-indigo-800 hover:underline transition-colors mt-0.5"> {{ $employee->mobile }} </a>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <i class="fa-solid fa-envelope text-slate-400 mt-1"></i>
                            <div>
                                <p class="text-xs text-slate-500 font-medium uppercase tracking-wide">Email</p>
                                <p class="text-base font-semibold text-slate-900 mt-0.5">{{ $employee->email }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <i class="fa-solid fa-calendar-days text-slate-400 mt-1"></i>
                            <div>
                                <p class="text-xs text-slate-500 font-medium uppercase tracking-wide">Joining Date</p>
                                <p class="text-base font-semibold text-slate-900 mt-0.5">{{ $employee->joining_date?->format('d M Y') ?? '-' }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <i class="fa-solid fa-circle-check text-slate-400 mt-1"></i>
                            <div>
                                <p class="text-xs text-slate-500 font-medium uppercase tracking-wide">Status</p>
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 mt-1 rounded-full text-xs font-semibold
                                        {{ $employee->status == 'active' ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $employee->status == 'active' ? 'bg-emerald-500' : 'bg-red-500' }}"></span>
                                    {{ ucfirst($employee->status) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Assigned Leads --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100 bg-gradient-to-r from-violet-600 to-purple-600">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-bullseye text-white"></i>
                        </div>
                        <div>
                            <h2 class="text-base font-semibold text-white">Assigned Leads</h2>
                            <p class="text-violet-200 text-xs mt-0.5">{{ $employee->assignedLeads()->count() }} total</p>
                        </div>
                    </div>
                </div>
                <div class="p-6 space-y-3">
                    @forelse($employee->assignedLeads()->limit(10)->get() as $lead)
                    <div class="p-3 border border-slate-200 rounded-xl hover:border-indigo-200 hover:bg-slate-50 transition-all">
                        <div class="flex justify-between items-center">
                            <div class="flex items-center gap-3 min-w-0">
                                <i class="fa-solid fa-user text-slate-400"></i>
                                <div class="min-w-0">
                                    <p class="font-medium text-slate-900 truncate">{{ $lead->lead_number }} - {{ $lead->name }}</p>
                                    <p class="text-sm text-slate-500">{{ $lead->mobile_number }}</p>
                                </div>
                            </div>
                            <span class="px-3 py-1 rounded-lg text-xs font-semibold bg-indigo-100 text-indigo-700 flex-shrink-0">{{ ucfirst($lead->status) }}</span>
                        </div>
                    </div>
                    @empty
                    <p class="text-slate-500 text-sm text-center py-4">No leads assigned</p>
                    @endforelse
                </div>
            </div>

            {{-- Assigned Tickets --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100 bg-gradient-to-r from-sky-600 to-cyan-600">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-ticket text-white"></i>
                        </div>
                        <div>
                            <h2 class="text-base font-semibold text-white">Assigned Tickets</h2>
                            <p class="text-sky-200 text-xs mt-0.5">{{ $employee->assignedTickets()->count() }} total</p>
                        </div>
                    </div>
                </div>
                <div class="p-6 space-y-3">
                    @forelse($employee->assignedTickets()->limit(10)->get() as $ticket)
                    <div class="p-3 border border-slate-200 rounded-xl hover:border-indigo-200 hover:bg-slate-50 transition-all">
                        <div class="flex justify-between items-center">
                            <div class="flex items-center gap-3 min-w-0">
                                <i class="fa-solid fa-ticket text-slate-400"></i>
                                <div class="min-w-0">
                                    <p class="font-medium text-slate-900 truncate">{{ $ticket->ticket_number }}</p>
                                    <p class="text-sm text-slate-500 truncate">{{ $ticket->lead->name }}</p>
                                </div>
                            </div>
                            <span class="px-3 py-1 rounded-lg text-xs font-semibold bg-sky-100 text-sky-700 flex-shrink-0">{{ $ticket->progress_percentage }}%</span>
                        </div>
                    </div>
                    @empty
                    <p class="text-slate-500 text-sm text-center py-4">No tickets assigned</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Right Sidebar --}}
        <div class="space-y-6">

            {{-- Performance Stats --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100 bg-gradient-to-r from-emerald-600 to-teal-600">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-chart-line text-white"></i>
                        </div>
                        <h2 class="text-base font-semibold text-white">Performance</h2>
                    </div>
                </div>
                <div class="p-6 space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-bullseye text-slate-400"></i>
                            <p class="text-sm text-slate-500">Total Leads</p>
                        </div>
                        <p class="text-2xl font-bold text-slate-900">{{ $employee->assignedLeads()->count() }}</p>
                    </div>
                    <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-ticket text-slate-400"></i>
                            <p class="text-sm text-slate-500">Active Tickets</p>
                        </div>
                        <p class="text-2xl font-bold text-slate-900">{{ $employee->assignedTickets()->whereIn('status', ['assigned', 'in_progress', 'survey_running', 'verification', 'ready_for_closure'])->count() }}</p>
                    </div>
                    <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-circle-check text-slate-400"></i>
                            <p class="text-sm text-slate-500">Completed Tickets</p>
                        </div>
                        <p class="text-2xl font-bold text-slate-900">{{ $employee->assignedTickets()->where('status', 'completed')->count() }}</p>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-list-check text-slate-400"></i>
                            <p class="text-sm text-slate-500">Assigned Tasks</p>
                        </div>
                        <p class="text-2xl font-bold text-slate-900">{{ $employee->assignedTasks()->count() }}</p>
                    </div>
                </div>
            </div>

            {{-- Current Target --}}
            @if($currentTarget = $employee->targets()->where('year', now()->year)->where('month', now()->month)->first())
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100 bg-gradient-to-r from-amber-500 to-orange-500">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-trophy text-white"></i>
                        </div>
                        <h2 class="text-base font-semibold text-white">Current Month Target</h2>
                    </div>
                </div>
                <div class="p-6 space-y-4">
                    <div>
                        <p class="text-xs text-slate-500 font-medium uppercase tracking-wide">Target Amount</p>
                        <p class="text-2xl font-bold text-slate-900 mt-0.5">₹{{ number_format($currentTarget->target_amount, 2) }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 font-medium uppercase tracking-wide">Achievement</p>
                        <p class="text-lg font-bold text-emerald-600 mt-0.5">₹{{ number_format($currentTarget->achievement_amount, 2) }}</p>
                        <div class="w-full bg-slate-100 rounded-full h-2 mt-2">
                            <div class="bg-emerald-500 h-2 rounded-full" style="width: {{ min($currentTarget->achievement_percentage, 100) }}%"></div>

                        </div>
                        <p class="text-sm text-slate-500 mt-1">{{ $currentTarget->achievement_percentage }}%</p>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection