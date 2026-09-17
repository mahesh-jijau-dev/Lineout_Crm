@extends('layouts.app')

@section('title', 'Followups')
@section('page-title', 'Lead Followups')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <h2 class="text-2xl font-bold text-slate-900">Followups</h2>
        @can('create', App\Models\Followup::class)
        <a href="{{ route('followups.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-primary-600 text-white rounded-xl hover:bg-primary-700 transition-all shadow-md">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            New Followup
        </a>
        @endcan
    </div>

    <!-- Filter Section -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
        <form method="GET" action="{{ route('followups.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            <div class="sm:col-span-2 lg:col-span-2">
                <select name="lead_id" class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all">
                    <option value="">All Leads</option>
                    @foreach($leads as $lead)
                    <option value="{{ $lead->id }}" {{ request('lead_id') == $lead->id ? 'selected' : '' }}>{{ $lead->lead_number }} - {{ $lead->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <select name="type" class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all">
                    <option value="">All Types</option>
                    <option value="call" {{ request('type') == 'call' ? 'selected' : '' }}>Call</option>
                    <option value="whatsapp" {{ request('type') == 'whatsapp' ? 'selected' : '' }}>WhatsApp</option>
                    <option value="meeting" {{ request('type') == 'meeting' ? 'selected' : '' }}>Meeting</option>
                    <option value="site_visit" {{ request('type') == 'site_visit' ? 'selected' : '' }}>Site Visit</option>
                    <option value="email" {{ request('type') == 'email' ? 'selected' : '' }}>Email</option>
                </select>
            </div>
            <div>
                <select name="status" class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all">
                    <option value="">All Status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="rescheduled" {{ request('status') == 'rescheduled' ? 'selected' : '' }}>Rescheduled</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 px-4 py-3 bg-primary-600 text-white rounded-xl hover:bg-primary-700 transition-all font-medium">
                    Filter
                </button>
                <a href="{{ route('followups.index') }}" class="px-4 py-3 bg-slate-200 text-slate-700 rounded-xl hover:bg-slate-300 transition-all font-medium">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Desktop Table View -->
    <div class="hidden lg:block bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Lead</th>
                        <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Type</th>
                        <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Date</th>
                        <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Status</th>
                        <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Next Followup</th>
                        <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($followups as $followup)
                    <tr class="hover:bg-slate-50 transition-all">
                        <td class="px-6 py-4 text-slate-900 min-w-[200px]">{{ $followup->lead->lead_number }} - {{ $followup->lead->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-primary-100 text-primary-800">{{ ucfirst($followup->type) }}</span>
                        </td>
                        <td class="px-6 py-4 text-slate-900 whitespace-nowrap">{{ $followup->followup_date->format('d M Y, H:i') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold 
                                {{ $followup->status == 'completed' ? 'bg-success-100 text-success-800' : ($followup->status == 'rescheduled' ? 'bg-warning-100 text-warning-800' : 'bg-slate-100 text-slate-800') }}">
                                {{ ucfirst($followup->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-slate-900 whitespace-nowrap">{{ $followup->next_followup_date ? $followup->next_followup_date->format('d M Y') : '-' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap space-x-2">
                            <a href="{{ route('tickets.create', ['lead_id' => $followup->lead_id]) }}" class="text-emerald-600 hover:text-emerald-900 font-medium">Ticket</a>
                            <a href="{{ route('followups.show', $followup) }}" class="text-primary-600 hover:text-primary-900 font-medium">View</a>
                            @can('update', $followup)
                            <a href="{{ route('followups.edit', $followup) }}" class="text-success-600 hover:text-success-900 font-medium">Edit</a>
                            @endcan
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-slate-500">No followups found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Mobile Card View -->
    <div class="lg:hidden space-y-4">
        @forelse($followups as $followup)
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5">
            <div class="flex items-start justify-between mb-4">
                <div class="min-w-0">
                    <h3 class="text-lg font-semibold text-slate-900 truncate">{{ $followup->lead->name }}</h3>
                    <p class="text-sm text-slate-500 mt-1">{{ $followup->lead->lead_number }}</p>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-semibold 
                    {{ $followup->status == 'completed' ? 'bg-success-100 text-success-800' : ($followup->status == 'rescheduled' ? 'bg-warning-100 text-warning-800' : 'bg-slate-100 text-slate-800') }}">
                    {{ ucfirst($followup->status) }}
                </span>
            </div>
            <div class="space-y-3 text-sm mb-4">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-primary-100 text-primary-800">{{ ucfirst($followup->type) }}</span>
                    <span class="text-slate-700">{{ $followup->followup_date->format('d M Y, H:i') }}</span>
                </div>
                @if($followup->next_followup_date)
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span class="text-slate-700">Next: {{ $followup->next_followup_date->format('d M Y') }}</span>
                </div>
                @endif
            </div>
            <div class="flex items-center gap-2 pt-4 border-t border-slate-200">
                <a href="{{ route('tickets.create', ['lead_id' => $followup->lead_id]) }}" class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-3 bg-emerald-50 text-emerald-600 rounded-xl hover:bg-emerald-100 transition-all font-medium text-sm">Ticket</a>
                <a href="{{ route('followups.show', $followup) }}" class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-3 bg-primary-50 text-primary-600 rounded-xl hover:bg-primary-100 transition-all font-medium text-sm">View</a>
                @can('update', $followup)
                <a href="{{ route('followups.edit', $followup) }}" class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-3 bg-success-50 text-success-600 rounded-xl hover:bg-success-100 transition-all font-medium text-sm">Edit</a>
                @endcan
            </div>
        </div>
        @empty
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-12 text-center">
            <svg class="w-16 h-16 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
            <p class="text-lg font-semibold text-slate-700">No followups found</p>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($followups->hasPages())
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-4">
        {{ $followups->appends(request()->query())->links() }}
    </div>
    @endif
</div>
@endsection
