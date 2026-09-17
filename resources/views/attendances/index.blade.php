@extends('layouts.app')

@section('title', 'Attendances')
@section('page-title', 'Attendance Management')

@section('content')
<div x-data="attendanceTracking()" x-init="init()" class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto space-y-6">
        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 text-sm text-slate-500 mb-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                        </path>
                    </svg>
                    <span class="text-slate-700 font-medium">Attendances</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">Attendances</h1>
                <p class="text-slate-500 mt-1 text-sm">Manage employee attendance records</p>
            </div>
            <div class="flex gap-3">
                @auth
                    @if(Auth::user()->role === 'employee')
                        <a href="{{ route('attendances.dashboard') }}"
                            class="inline-flex items-center justify-center gap-2 h-11 px-5 bg-emerald-600 text-white rounded-xl hover:bg-emerald-700 active:bg-emerald-800 transition-all text-sm font-semibold shadow-md hover:shadow-lg leading-none">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z">
                                </path>
                            </svg>
                            <span>Dashboard</span>
                        </a>
                    @endif
                @endauth
                @can('create', App\Models\Attendance::class)
                {{-- <a href="{{ route('attendance.dashboard') }}"
                    class="inline-flex items-center justify-center gap-2 h-11 px-5 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 active:bg-indigo-800 transition-all text-sm font-semibold shadow-md hover:shadow-lg leading-none">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                        </path>
                    </svg>
                    <span>New Attendance</span>
                </a> --}}
                @endcan
            </div>
        </div>

        {{-- Filter Section --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-100 bg-gradient-to-r from-indigo-600 to-blue-600">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0a7 7 0 0114 0z">
                            </path>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-base font-semibold text-white">Filter Attendances</h2>
                        <p class="text-indigo-200 text-xs mt-0.5">Search and filter attendance records</p>
                    </div>
                </div>
            </div>
            <div class="p-6">
                <form method="GET" action="{{ route('attendances.index') }}"
                    class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-5 items-end">
                    <div class="lg:col-span-3 space-y-1.5">
                        <label class="block text-sm font-semibold text-slate-700">From Date</label>
                        <input type="date" name="from_date" value="{{ request('from_date') }}"
                            class="w-full h-11 px-4 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent focus:bg-white transition-all text-slate-800">
                    </div>
                    <div class="lg:col-span-3 space-y-1.5">
                        <label class="block text-sm font-semibold text-slate-700">To Date</label>
                        <input type="date" name="to_date" value="{{ request('to_date') }}"
                            class="w-full h-11 px-4 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent focus:bg-white transition-all text-slate-800">
                    </div>
                    <div class="lg:col-span-4 space-y-1.5">
                        <label class="block text-sm font-semibold text-slate-700">Status</label>
                        <select name="status"
                            class="w-full h-11 px-4 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent focus:bg-white transition-all text-slate-800 appearance-none cursor-pointer">
                            <option value="">All Status</option>
                            <option value="not_checked_in" {{ request('status') == 'not_checked_in' ? 'selected' : '' }}>Not Checked In</option>
                            <option value="checked_in" {{ request('status') == 'checked_in' ? 'selected' : '' }}>Checked In</option>
                            <option value="on_break" {{ request('status') == 'on_break' ? 'selected' : '' }}>On Break</option>
                            <option value="checked_out" {{ request('status') == 'checked_out' ? 'selected' : '' }}>Checked Out</option>
                            <option value="absent" {{ request('status') == 'absent' ? 'selected' : '' }}>Absent</option>
                        </select>
                    </div>
                    <div class="lg:col-span-2 flex gap-2">
                        <button type="submit"
                            class="flex-1 inline-flex items-center justify-center gap-2 h-11 px-4 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 active:bg-indigo-800 transition-all text-sm font-semibold shadow-md hover:shadow-lg leading-none">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0a7 7 0 0114 0z">
                                </path>
                            </svg>
                            <span>Filter</span>
                        </button>
                        <a href="{{ route('attendances.index') }}"
                            title="Reset filters"
                            class="inline-flex items-center justify-center h-11 w-11 flex-shrink-0 bg-slate-100 text-slate-600 rounded-xl hover:bg-slate-200 active:bg-slate-300 transition-all border border-slate-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                    d="M6 18L18 6M6 6l12 12">
                                </path>
                            </svg>
                        </a>
                    </div>
                </form>
            </div>
        </div>

        {{-- Desktop Table View --}}
        <div class="hidden lg:block bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Date</th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Employee</th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Branch</th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Check In</th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Check Out</th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Working Hours</th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700 whitespace-nowrap">Status</th>
                            <th class="px-6 py-4 text-right font-semibold text-slate-700 whitespace-nowrap">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($attendances as $attendance)
                        <tr class="hover:bg-slate-50 transition-all">
                            <td class="px-6 py-4 text-slate-700 whitespace-nowrap">{{ $attendance->date->format('d M Y') }}</td>
                            <td class="px-6 py-4 text-slate-800 whitespace-nowrap">
                                @if ($attendance->user)
                                <div class="flex items-center gap-2">
                                    <div
                                        class="w-7 h-7 bg-violet-100 rounded-full flex items-center justify-center flex-shrink-0">
                                        <span
                                            class="text-violet-700 text-xs font-bold">{{ strtoupper(substr($attendance->user->name, 0, 1)) }}</span>
                                    </div>
                                    {{ $attendance->user->name }}
                                </div>
                                @else
                                —
                                @endif
                            </td>
                            <td class="px-6 py-4 text-slate-700 whitespace-nowrap">{{ $attendance->branch?->name ?? '-' }}</td>
                            <td class="px-6 py-4 text-slate-700 whitespace-nowrap">
                                @if($attendance->check_in_time)
                                    <span class="inline-flex items-center gap-1">
                                        <span class="w-2 h-2 bg-emerald-500 rounded-full"></span>
                                        {{ $attendance->check_in_time->format('h:i A') }}
                                    </span>
                                @else
                                    —
                                @endif
                            </td>
                            <td class="px-6 py-4 text-slate-700 whitespace-nowrap">
                                @if($attendance->check_out_time)
                                    <span class="inline-flex items-center gap-1">
                                        <span class="w-2 h-2 bg-amber-500 rounded-full"></span>
                                        {{ $attendance->check_out_time->format('h:i A') }}
                                    </span>
                                @else
                                    —
                                @endif
                            </td>
                            <td class="px-6 py-4 text-slate-700 whitespace-nowrap">{{ floor($attendance->working_minutes / 60) }}h {{ $attendance->working_minutes % 60 }}m</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span
                                    class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold leading-none 
                                        {{ $attendance->status == 'checked_in' ? 'bg-emerald-100 text-emerald-700' : 
                                          ($attendance->status == 'on_break' ? 'bg-amber-100 text-amber-700' : 
                                          ($attendance->status == 'checked_out' ? 'bg-blue-100 text-blue-700' : 
                                          ($attendance->status == 'absent' ? 'bg-red-100 text-red-700' : 'bg-slate-100 text-slate-700'))) }}">
                                    {{ ucwords(str_replace('_', ' ', $attendance->status)) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                <div class="inline-flex items-center gap-2">
                                    <button type="button"
                                        @click="openTracking($event)"
                                        data-attendance-id="{{ $attendance->id }}"
                                        data-employee-name="{{ $attendance->user?->name ?? 'Employee' }}"
                                        data-attendance-date="{{ $attendance->date->format('d M Y') }}"
                                        class="inline-flex items-center gap-1.5 h-8 px-3 rounded-lg bg-sky-50 text-sky-700 hover:bg-sky-100 active:bg-sky-200 transition-all font-semibold text-xs leading-none">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V6m0 2v8m0 0v2m0-2c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        Track
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="px-6 py-8 text-center text-slate-500">
                                <div class="flex flex-col items-center">
                                    <svg class="w-16 h-16 text-slate-300 mx-auto mb-3" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                        </path>
                                    </svg>
                                    <p class="text-lg font-semibold text-slate-700">No attendances found</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Mobile Card View --}}
        <div class="lg:hidden space-y-4">
            @forelse($attendances as $attendance)
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5">
                <div class="flex items-start justify-between mb-4">
                    <div class="min-w-0">
                        <h3 class="text-lg font-semibold text-slate-900 truncate">{{ $attendance->date->format('d M Y') }}</h3>
                        <p class="text-sm text-slate-500 mt-1">{{ $attendance->user?->name ?? '-' }}</p>
                    </div>
                    <span
                        class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold leading-none 
                            {{ $attendance->status == 'checked_in' ? 'bg-emerald-100 text-emerald-700' : 
                              ($attendance->status == 'on_break' ? 'bg-amber-100 text-amber-700' : 
                              ($attendance->status == 'checked_out' ? 'bg-blue-100 text-blue-700' : 
                              ($attendance->status == 'absent' ? 'bg-red-100 text-red-700' : 'bg-slate-100 text-slate-700'))) }}">
                        {{ ucwords(str_replace('_', ' ', $attendance->status)) }}
                    </span>
                </div>
                <div class="space-y-3 text-sm mb-4">
                    <div class="flex justify-between">
                        <span class="text-slate-500">Check In:</span>
                        <span class="text-slate-700 font-medium">{{ $attendance->check_in_time?->format('h:i A') ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Check Out:</span>
                        <span class="text-slate-700 font-medium">{{ $attendance->check_out_time?->format('h:i A') ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Working Hours:</span>
                        <span class="text-slate-700 font-medium">{{ floor($attendance->working_minutes / 60) }}h {{ $attendance->working_minutes % 60 }}m</span>
                    </div>
                </div>
                <div class="pt-4 border-t border-slate-200">
                    <button type="button"
                        @click="openTracking($event)"
                        data-attendance-id="{{ $attendance->id }}"
                        data-employee-name="{{ $attendance->user?->name ?? 'Employee' }}"
                        data-attendance-date="{{ $attendance->date->format('d M Y') }}"
                        class="w-full inline-flex items-center justify-center gap-2 h-10 px-3 bg-sky-50 text-sky-700 rounded-xl hover:bg-sky-100 active:bg-sky-200 transition-all font-semibold text-sm leading-none">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V6m0 2v8m0 0v2m0-2c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Track
                    </button>
                </div>
            </div>
            @empty
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-10 text-center">
                <svg class="w-16 h-16 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                    </path>
                </svg>
                <p class="text-lg font-semibold text-slate-700">No attendances found</p>
            </div>
            @endforelse
        </div>

        {{-- Tracking Modal --}}
        <div x-show="modalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4">
            <div @click.away="closeModal()" class="relative w-full max-w-6xl overflow-hidden rounded-[32px] bg-white shadow-2xl">
                <div class="flex items-center justify-between border-b border-slate-200 bg-slate-100 px-6 py-4">
                    <div>
                        <p class="text-sm text-slate-500">Tracking</p>
                        <h3 class="text-xl font-semibold text-slate-900" x-text="modalTitle"></h3>
                        <p class="text-sm text-slate-500" x-text="modalSubtitle"></p>
                    </div>
                    <button type="button" @click="closeModal()" class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-slate-200 text-slate-600 hover:bg-slate-300 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <div class="grid grid-cols-1 lg:grid-cols-[1.2fr_0.8fr] gap-6 p-6">
                    <div class="space-y-4">
                        <div class="overflow-hidden rounded-3xl border border-slate-200 bg-slate-50">
                            <div id="attendanceTrackMap" class="h-[420px] w-full"></div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="rounded-3xl border border-slate-200 bg-white p-4">
                                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Current Status</p>
                                <p class="mt-2 text-lg font-semibold text-slate-900" x-text="modalStatus"></p>
                            </div>
                            <div class="rounded-3xl border border-slate-200 bg-white p-4">
                                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Distance</p>
                                <p class="mt-2 text-lg font-semibold text-slate-900" x-text="modalDistance"></p>
                            </div>
                        </div>
                    </div>
                    <div class="space-y-4">
                        <div class="rounded-3xl border border-slate-200 bg-white p-5">
                            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Employee</p>
                            <p class="mt-2 text-lg font-semibold text-slate-900" x-text="modalEmployee"></p>
                        </div>
                        <div class="rounded-3xl border border-slate-200 bg-white p-5">
                            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Check In</p>
                            <p class="mt-2 text-lg font-semibold text-slate-900" x-text="modalCheckIn"></p>
                        </div>
                        <div class="rounded-3xl border border-slate-200 bg-white p-5">
                            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Check Out</p>
                            <p class="mt-2 text-lg font-semibold text-slate-900" x-text="modalCheckOut"></p>
                        </div>
                        <div class="rounded-3xl border border-slate-200 bg-white p-5">
                            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Route Points</p>
                            <p class="mt-2 text-lg font-semibold text-slate-900" x-text="modalPoints"></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Pagination --}}
        @if ($attendances->hasPages())
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
            {{ $attendances->appends(request()->query())->links() }}
        </div>
        @endif
    </div>
</div>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
          integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
@endpush

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
            integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script>
        function attendanceTracking() {
            return {
                modalOpen: false,
                loading: false,
                currentAttendanceId: null,
                modalTitle: '',
                modalSubtitle: '',
                modalEmployee: '',
                modalStatus: '',
                modalDistance: '0.00 km',
                modalCheckIn: '--:-- --',
                modalCheckOut: '--:-- --',
                modalPoints: '0',
                map: null,
                marker: null,
                polyline: null,
                apiBaseUrl: '{{ url('/api/attendance') }}',

                init() {
                    // no-op for now
                },

                async openTracking(event) {
                    const target = event.currentTarget;
                    this.currentAttendanceId = target.dataset.attendanceId;
                    this.modalEmployee = target.dataset.employeeName || 'Employee';
                    this.modalTitle = `Tracking – ${this.modalEmployee}`;
                    this.modalSubtitle = target.dataset.attendanceDate || '';
                    this.modalStatus = 'Loading...';
                    this.modalDistance = '0.00 km';
                    this.modalCheckIn = '--:-- --';
                    this.modalCheckOut = '--:-- --';
                    this.modalPoints = '0';
                    this.modalOpen = true;

                    this.$nextTick(() => {
                        this.initMap();
                        this.fetchRoute();
                    });
                },

                closeModal() {
                    this.modalOpen = false;
                    if (this.map) {
                        this.map.remove();
                        this.map = null;
                        this.marker = null;
                        this.polyline = null;
                    }
                },

                initMap() {
                    if (this.map) {
                        this.map.invalidateSize();
                        return;
                    }

                    this.map = L.map('attendanceTrackMap').setView([20.5937, 78.9629], 5);
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '&copy; OpenStreetMap contributors'
                    }).addTo(this.map);
                    this.polyline = L.polyline([], { color: '#2563eb', weight: 5, opacity: 0.8 }).addTo(this.map);
                },

                async fetchRoute() {
                    if (!this.currentAttendanceId) {
                        return;
                    }

                    try {
                        const response = await fetch(`${this.apiBaseUrl}/${this.currentAttendanceId}/route`);
                        const data = await response.json();
                        if (!data.success) {
                            this.modalStatus = 'Route unavailable';
                            return;
                        }

                        const locations = data.locations || [];
                        this.modalPoints = locations.length;
                        if (locations.length === 0) {
                            this.modalStatus = 'No location points recorded';
                            return;
                        }

                        const coords = locations.map(loc => [parseFloat(loc.latitude), parseFloat(loc.longitude)]);
                        this.polyline.setLatLngs(coords);
                        const bounds = L.latLngBounds(coords);
                        this.map.fitBounds(bounds.pad(0.2));

                        const last = coords[coords.length - 1];
                        if (this.marker) {
                            this.marker.setLatLng(last);
                        } else {
                            this.marker = L.marker(last).addTo(this.map);
                        }

                        this.modalStatus = 'Live route loaded';
                        this.modalDistance = (data.distance_travelled ?? 0).toFixed(2) + ' km';
                        this.modalCheckIn = data.check_in_time ? new Date(data.check_in_time).toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit' }) : '--:-- --';
                        this.modalCheckOut = data.check_out_time ? new Date(data.check_out_time).toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit' }) : '--:-- --';
                    } catch (error) {
                        this.modalStatus = 'Failed to load route';
                        console.error(error);
                    }
                }
            }
        }
    </script>
@endpush
