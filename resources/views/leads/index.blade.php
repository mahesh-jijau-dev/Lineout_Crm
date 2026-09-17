@extends('layouts.app')

@section('title', 'Leads')
@section('page-title', 'Lead Management')

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <h2 class="text-2xl font-bold text-slate-900">Leads</h2>
            @can('create', App\Models\Lead::class)
                <a href="{{ route('leads.create') }}"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-primary-600 text-white rounded-xl hover:bg-primary-700 transition-all shadow-md">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    New Lead
                </a>
            @endcan
        </div>

        @if ($errors->any())
            <div class="mb-6 p-4 bg-danger-50 border border-danger-200 text-danger-700 rounded-xl">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Filter Section -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
            <form method="GET" action="{{ route('leads.index') }}"
                class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4">
                <div class="sm:col-span-2 lg:col-span-2">
                    <input type="text" name="search" placeholder="Search name, phone, email..."
                        value="{{ request('search') }}"
                        class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all">
                </div>
                <div>
                    <select name="status"
                        class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all">
                        <option value="">All Status</option>
                        <option value="new" {{ request('status') == 'new' ? 'selected' : '' }}>New</option>
                        <option value="contacted" {{ request('status') == 'contacted' ? 'selected' : '' }}>Contacted
                        </option>
                        <option value="followup" {{ request('status') == 'followup' ? 'selected' : '' }}>Follow-up</option>
                        <option value="interested" {{ request('status') == 'interested' ? 'selected' : '' }}>Interested
                        </option>
                        <option value="finalized" {{ request('status') == 'finalized' ? 'selected' : '' }}>Finalized
                        </option>
                        <option value="converted" {{ request('status') == 'converted' ? 'selected' : '' }}>Converted
                        </option>
                        <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>Closed</option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled
                        </option>
                    </select>
                </div>
                <div>
                    <select name="priority"
                        class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all">
                        <option value="">All Priority</option>
                        <option value="low" {{ request('priority') == 'low' ? 'selected' : '' }}>Low</option>
                        <option value="medium" {{ request('priority') == 'medium' ? 'selected' : '' }}>Medium</option>
                        <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>High</option>
                    </select>
                </div>
                <div class="flex gap-2">
                    <button type="submit"
                        class="flex-1 px-4 py-3 bg-primary-600 text-white rounded-xl hover:bg-primary-700 transition-all font-medium">
                        Filter
                    </button>
                    <a href="{{ route('leads.index') }}"
                        class="px-4 py-3 bg-slate-200 text-slate-700 rounded-xl hover:bg-slate-300 transition-all font-medium">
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
                            <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Lead #</th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Name</th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Mobile</th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Status</th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Priority</th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Follow-up</th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($leads as $lead)
                            <tr class="hover:bg-slate-50 transition-all">
                                <td class="px-6 py-4 font-medium text-slate-900 whitespace-nowrap">{{ $lead->lead_number }}
                                </td>
                                <td class="px-6 py-4 text-slate-900 min-w-[180px]">{{ $lead->name }}</td>
                                <td class="px-6 py-4 text-slate-900 whitespace-nowrap">{{ $lead->mobile_number }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        class="px-3 py-1 rounded-full text-xs font-semibold {{ $lead->status == 'converted'
                                            ? 'bg-success-100 text-success-800'
                                            : ($lead->status == 'cancelled'
                                                ? 'bg-danger-100 text-danger-800'
                                                : ($lead->status == 'finalized'
                                                    ? 'bg-primary-100 text-primary-800'
                                                    : 'bg-warning-100 text-warning-800')) }}">
                                        {{ ucfirst(str_replace('_', ' ', $lead->status)) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        class="px-3 py-1 rounded-full text-xs font-semibold {{ $lead->priority == 'high'
                                            ? 'bg-danger-100 text-danger-800'
                                            : ($lead->priority == 'medium'
                                                ? 'bg-warning-100 text-warning-800'
                                                : 'bg-slate-100 text-slate-800') }}">
                                        {{ ucfirst($lead->priority) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                        $status = $lead->followup_status;
                                        $statusMap = [
                                            'no_followup' => [
                                                'text' => 'No Follow-up',
                                                'class' => 'bg-slate-100 text-slate-600',
                                            ],
                                            'pending' => [
                                                'text' => 'Pending',
                                                'class' => 'bg-yellow-100 text-yellow-800',
                                            ],
                                            'today' => ['text' => 'Today', 'class' => 'bg-blue-100 text-blue-800'],
                                            'completed' => [
                                                'text' => 'Completed',
                                                'class' => 'bg-green-100 text-green-800',
                                            ],
                                            'missed' => ['text' => 'Missed', 'class' => 'bg-red-100 text-red-800'],
                                            'rescheduled' => [
                                                'text' => 'Rescheduled',
                                                'class' => 'bg-orange-100 text-orange-800',
                                            ],
                                        ];
                                        $badge = $statusMap[$status];
                                    @endphp
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $badge['class'] }}">
                                        {{ $badge['text'] }}
                                    </span>
                                    @if ($lead->latestFollowup && $lead->latestFollowup->next_followup_date)
                                        <p class="text-xs text-slate-500 mt-1">Next:
                                            {{ $lead->latestFollowup->next_followup_date->format('d M Y') }}</p>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap space-x-2">
                                    <button type="button" onclick="showFollowupHistory({{ $lead->id }})"
                                        class="text-indigo-600 hover:text-indigo-900 font-medium text-sm">History</button>
                                    <button type="button" onclick="showAddFollowup({{ $lead->id }})"
                                        class="text-success-600 hover:text-success-900 font-medium text-sm">Add</button>
                                    <a href="{{ route('leads.show', $lead) }}"
                                        class="text-primary-600 hover:text-primary-900 font-medium text-sm">View</a>
                                    @can('update', $lead)
                                        <a href="{{ route('leads.edit', $lead) }}"
                                            class="text-success-600 hover:text-success-900 font-medium text-sm">Edit</a>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-8 text-center text-slate-500">
                                    <p>No leads found</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Mobile Card View -->
        <div class="lg:hidden space-y-4">
            @forelse($leads as $lead)
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5">
                    @php
                        $status = $lead->followup_status;
                        $statusMap = [
                            'no_followup' => ['text' => 'No Follow-up', 'class' => 'bg-slate-100 text-slate-600'],
                            'pending' => ['text' => 'Pending', 'class' => 'bg-yellow-100 text-yellow-800'],
                            'today' => ['text' => 'Today', 'class' => 'bg-blue-100 text-blue-800'],
                            'completed' => ['text' => 'Completed', 'class' => 'bg-green-100 text-green-800'],
                            'missed' => ['text' => 'Missed', 'class' => 'bg-red-100 text-red-800'],
                            'rescheduled' => ['text' => 'Rescheduled', 'class' => 'bg-orange-100 text-orange-800'],
                        ];
                        $badge = $statusMap[$status];
                    @endphp
                    <div class="flex items-start justify-between mb-4">
                        <div class="min-w-0">
                            <h3 class="text-lg font-semibold text-slate-900 truncate">{{ $lead->name }}</h3>
                            <p class="text-sm text-slate-500 mt-1">{{ $lead->lead_number }}</p>
                        </div>
                        <div class="flex flex-col items-end gap-1">
                            <span
                                class="px-3 py-1 rounded-full text-xs font-semibold {{ $lead->status == 'converted'
                                    ? 'bg-success-100 text-success-800'
                                    : ($lead->status == 'cancelled'
                                        ? 'bg-danger-100 text-danger-800'
                                        : ($lead->status == 'finalized'
                                            ? 'bg-primary-100 text-primary-800'
                                            : 'bg-warning-100 text-warning-800')) }}">
                                {{ ucfirst(str_replace('_', ' ', $lead->status)) }}
                            </span>
                            <span
                                class="px-3 py-1 rounded-full text-xs font-semibold {{ $lead->priority == 'high'
                                    ? 'bg-danger-100 text-danger-800'
                                    : ($lead->priority == 'medium'
                                        ? 'bg-warning-100 text-warning-800'
                                        : 'bg-slate-100 text-slate-800') }}">
                                {{ ucfirst($lead->priority) }}
                            </span>
                        </div>
                    </div>
                    <div class="space-y-3 text-sm mb-4">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                                </path>
                            </svg>
                            <span class="text-slate-700">{{ $lead->mobile_number }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $badge['class'] }}">
                                {{ $badge['text'] }}
                            </span>
                            @if ($lead->latestFollowup && $lead->latestFollowup->next_followup_date)
                                <span class="text-slate-500 text-xs">Next:
                                    {{ $lead->latestFollowup->next_followup_date->format('d M Y') }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="flex items-center gap-2 pt-4 border-t border-slate-200">
                        <button type="button" onclick="showFollowupHistory({{ $lead->id }})"
                            class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-3 bg-indigo-50 text-indigo-600 rounded-xl hover:bg-indigo-100 transition-all font-medium text-sm">
                            History
                        </button>
                        <button type="button" onclick="showAddFollowup({{ $lead->id }})"
                            class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-3 bg-success-50 text-success-600 rounded-xl hover:bg-success-100 transition-all font-medium text-sm">
                            Add
                        </button>
                        <a href="{{ route('leads.show', $lead) }}"
                            class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-3 bg-primary-50 text-primary-600 rounded-xl hover:bg-primary-100 transition-all font-medium text-sm">
                            View
                        </a>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-12 text-center">
                    <svg class="w-16 h-16 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    <p class="text-lg font-semibold text-slate-700">No leads found</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if ($leads->hasPages())
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-4">
                {{ $leads->appends(request()->query())->links() }}
            </div>
        @endif

        <!-- Follow-up History Modal -->
        <div id="followupHistoryModal"
            class="hidden fixed inset-0 bg-black/40 backdrop-blur-sm flex items-center justify-center z-50 p-4">
            <div
                class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-3xl max-h-[90vh] overflow-y-auto">
                <div class="p-6 border-b border-slate-200 flex justify-between items-center">
                    <h3 class="text-xl font-semibold text-slate-900">Follow-up History</h3>
                    <button type="button" onclick="closeFollowupHistoryModal()"
                        class="text-slate-500 hover:text-slate-700 text-2xl">&times;</button>
                </div>
                <div class="p-6" id="followupHistoryContent">
                    <!-- Content will be loaded here -->
                </div>
            </div>
        </div>

        <!-- Add Follow-up Modal -->
        <div id="addFollowupModal"
            class="hidden fixed inset-0 bg-black/40 backdrop-blur-sm flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-2xl shadow-xl border border-slate-200 w-full max-w-xl">
                <div class="p-6 border-b border-slate-200 flex justify-between items-center">
                    <h3 class="text-xl font-semibold text-slate-900">Add Follow-up</h3>
                    <button type="button" onclick="closeAddFollowupModal()"
                        class="text-slate-500 hover:text-slate-700 text-2xl">&times;</button>
                </div>
                <form method="POST" id="addFollowupForm" class="p-6 space-y-6">
                    @csrf
                    <input type="hidden" name="lead_id" id="addFollowupLeadId">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Follow-up Date *</label>
                            <input type="date" name="followup_date"
                                value="{{ old('followup_date', now()->format('Y-m-d')) }}" required
                                class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Follow-up Time *</label>
                            <input type="time" name="followup_time" value="{{ old('followup_time', '10:00') }}"
                                required
                                class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Type *</label>
                            <select name="type" required
                                class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all">
                                <option value="call">Call</option>
                                <option value="whatsapp">WhatsApp</option>
                                <option value="meeting">Meeting</option>
                                <option value="site_visit">Site Visit</option>
                                <option value="email">Email</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Status *</label>
                            <select name="status" required
                                class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all">
                                <option value="pending">Pending</option>
                                <option value="completed">Completed</option>
                                <option value="rescheduled">Rescheduled</option>
                            </select>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-slate-700 mb-2">Notes</label>
                            <textarea name="notes" rows="3"
                                class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all"></textarea>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-slate-700 mb-2">Next Follow-up Date</label>
                            <input type="date" name="next_followup_date"
                                class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all">
                        </div>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-4 pt-4">
                        <button type="button" onclick="closeAddFollowupModal()"
                            class="px-6 py-3 bg-slate-200 text-slate-700 rounded-xl hover:bg-slate-300 transition-all font-medium order-2 sm:order-1">
                            Cancel
                        </button>
                        <button type="submit"
                            class="px-6 py-3 bg-primary-600 text-white rounded-xl hover:bg-primary-700 transition-all font-medium shadow-md order-1 sm:order-2">
                            Add Follow-up
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script>
        const leads = @json($leadsArray);

        function showFollowupHistory(leadId) {
            const lead = leads[leadId];
            const contentDiv = document.getElementById('followupHistoryContent');

            if (!lead || !lead.followups || lead.followups.length === 0) {
                contentDiv.innerHTML =
                    '<p class="text-slate-500 text-center py-8">No follow-up history found for this lead.</p>';
            } else {
                const sortedFollowups = [...lead.followups].sort((a, b) => new Date(b.created_at) - new Date(a.created_at));
                contentDiv.innerHTML = sortedFollowups.map(followup => `
            <div class="border border-slate-200 rounded-xl p-4 mb-4">
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <h4 class="font-medium text-slate-900">${followup.type.charAt(0).toUpperCase() + followup.type.slice(1).replace('_', ' ')}</h4>
                        <p class="text-sm text-slate-500">${new Date(followup.followup_date).toLocaleDateString('en-IN', { day: '2-digit', month: 'short', year: 'numeric' })} ${followup.followup_time ? followup.followup_time.substring(0, 5) : ''}</p>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-semibold ${
                        followup.status === 'completed' ? 'bg-green-100 text-green-800' :
                        followup.status === 'rescheduled' ? 'bg-orange-100 text-orange-800' :
                        'bg-yellow-100 text-yellow-800'
                    }">
                        ${followup.status.charAt(0).toUpperCase() + followup.status.slice(1)}
                    </span>
                </div>
                ${followup.notes ? `<p class="text-slate-700 text-sm mb-2">${followup.notes}</p>` : ''}
                ${followup.next_followup_date ? `<p class="text-slate-500 text-xs">Next follow-up: ${new Date(followup.next_followup_date).toLocaleDateString('en-IN', { day: '2-digit', month: 'short', year: 'numeric' })}</p>` : ''}
                <p class="text-xs text-slate-400 mt-2">Created at ${new Date(followup.created_at).toLocaleString('en-IN')}</p>
            </div>
        `).join('');
            }

            document.getElementById('followupHistoryModal').classList.remove('hidden');
        }

        function closeFollowupHistoryModal() {
            document.getElementById('followupHistoryModal').classList.add('hidden');
        }

        function showAddFollowup(leadId) {
            document.getElementById('addFollowupLeadId').value = leadId;
            document.getElementById('addFollowupForm').action = '/followups';
            document.getElementById('addFollowupModal').classList.remove('hidden');
        }

        function closeAddFollowupModal() {
            document.getElementById('addFollowupModal').classList.add('hidden');
        }

        // Close modals on background click
        document.getElementById('followupHistoryModal').addEventListener('click', function(e) {
            if (e.target === this) closeFollowupHistoryModal();
        });

        document.getElementById('addFollowupModal').addEventListener('click', function(e) {
            if (e.target === this) closeAddFollowupModal();
        });
    </script>
@endsection
