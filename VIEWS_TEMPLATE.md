<!-- EXAMPLE: Lead Index View Template -->
<!-- File: resources/views/leads/index.blade.php -->

@extends('layouts.app')

@section('title', 'Leads')
@section('page-title', 'Lead Management')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <h2 class="text-2xl font-bold text-gray-900">Leads</h2>
    @can('create', App\Models\Lead::class)
        <a href="{{ route('leads.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
            + New Lead
        </a>
    @endcan
</div>

<!-- Search & Filters -->
<div class="bg-white rounded-lg shadow mb-6 p-4">
    <form method="GET" action="{{ route('leads.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div>
            <input type="text" name="search" placeholder="Search by name, phone, email..." 
                value="{{ request('search') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
        </div>
        <div>
            <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                <option value="">All Status</option>
                <option value="new" {{ request('status') == 'new' ? 'selected' : '' }}>New</option>
                <option value="contacted" {{ request('status') == 'contacted' ? 'selected' : '' }}>Contacted</option>
                <!-- Add other statuses -->
            </select>
        </div>
        <div>
            <select name="priority" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                <option value="">All Priority</option>
                <option value="low" {{ request('priority') == 'low' ? 'selected' : '' }}>Low</option>
                <option value="medium" {{ request('priority') == 'medium' ? 'selected' : '' }}>Medium</option>
                <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>High</option>
            </select>
        </div>
        <button type="submit" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700">
            Filter
        </button>
    </form>
</div>

<!-- Data Table -->
<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Lead #</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Name</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Mobile</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Priority</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Source</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @forelse($leads as $lead)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $lead->lead_number }}</td>
                    <td class="px-6 py-4 text-sm text-gray-900">{{ $lead->name }}</td>
                    <td class="px-6 py-4 text-sm text-gray-900">{{ $lead->mobile_number }}</td>
                    <td class="px-6 py-4 text-sm">
                        <span class="px-2 py-1 rounded-full text-xs font-semibold 
                            {{ $lead->status == 'converted' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                            {{ ucfirst($lead->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm">
                        <span class="px-2 py-1 rounded-full text-xs 
                            {{ $lead->priority == 'high' ? 'bg-red-100' : ($lead->priority == 'medium' ? 'bg-yellow-100' : 'bg-gray-100') }}">
                            {{ ucfirst($lead->priority) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-900">{{ ucfirst($lead->referral_source) }}</td>
                    <td class="px-6 py-4 text-sm space-x-2">
                        <a href="{{ route('leads.show', $lead) }}" class="text-blue-600 hover:text-blue-900">View</a>
                        @can('update', $lead)
                            <a href="{{ route('leads.edit', $lead) }}" class="text-green-600 hover:text-green-900">Edit</a>
                        @endcan
                        @can('delete', $lead)
                            <form method="POST" action="{{ route('leads.destroy', $lead) }}" class="inline" 
                                onsubmit="return confirm('Delete this lead?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                            </form>
                        @endcan
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-6 py-4 text-center text-gray-500">No leads found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Pagination -->
<div class="mt-6">
    {{ $leads->links() }}
</div>
@endsection

<!-- 
NOTES FOR DEVELOPERS:

1. STRUCTURE: All index pages follow this pattern:
   - Title + Create button
   - Search & Filter form
   - Data table with sortable columns
   - Pagination links
   - Action buttons (View, Edit, Delete)

2. AUTHORIZATION:
   - Use @can() directive to check permissions
   - Policies handle access logic
   - Show/hide buttons based on user role

3. STYLING:
   - Use only Tailwind CSS (no Bootstrap)
   - Consistent spacing: mb-6, px-6 py-3, etc.
   - Status badges with color coding
   - Hover effects on table rows

4. FILTERS:
   - Preserve filter values in request('key')
   - Submit form to same route with query params
   - Add search box for text search
   - Add select dropdowns for enum fields

5. PAGINATION:
   - Include pagination links at bottom
   - Use Laravel's paginate() in controller (default 15 per page)

6. DATA TABLE:
   - Add relevant columns from database
   - Include ID/Number field
   - Add Status and Priority with color badges
   - Include action buttons (View, Edit, Delete)

7. FORMS:
   - Use POST with @csrf
   - Use @method('DELETE') for delete
   - Add confirmation on dangerous actions

8. RESPONSIVE:
   - Use grid-cols-1 md:grid-cols-N for filters
   - Table scrolls horizontally on mobile
   - Buttons stack vertically on small screens
-->
