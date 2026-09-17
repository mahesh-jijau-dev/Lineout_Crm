@extends('layouts.app')

@section('title', 'Attendance Dashboard')
@section('page-title', 'Attendance Dashboard')

@section('content')
    <div class="min-h-screen bg-slate-50 py-8 px-4 sm:px-6 lg:px-8" x-data="attendanceApp()">
        <div class="max-w-7xl mx-auto">
            <!-- Header -->
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between mb-8 gap-4">
                <div>
                    <div class="inline-flex items-center gap-2 rounded-full border border-indigo-200 bg-white/80 px-3 py-1 text-sm font-medium text-indigo-700 shadow-sm backdrop-blur">
                        <span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                        Live Attendance Workspace
                    </div>
                    <h1 class="mt-3 text-3xl sm:text-4xl font-bold tracking-tight text-slate-900 flex items-center gap-3">
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-900 text-white shadow-lg">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </span>
                        Attendance Dashboard
                    </h1>
                    <p class="mt-2 text-base text-slate-600" x-text="`${currentDate} • ${currentTime}`"></p>
                </div>
                <div class="flex items-center gap-3 rounded-3xl border border-slate-200 bg-white/90 px-4 py-3 shadow-sm backdrop-blur">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-900 text-lg font-semibold text-white shadow-lg">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div>
                        <p class="font-semibold text-slate-900">{{ Auth::user()->name }}</p>
                        <p class="text-sm text-slate-500">{{ Auth::user()->email }}</p>
                    </div>
                </div>
            </div>

            <!-- Main Content Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Left Column: Controls & Status -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Today's Status Card -->
                    <div class="overflow-hidden rounded-[28px] border border-slate-200 bg-white shadow-sm">
                        <div class="px-6 py-5 sm:px-8">
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <div>
                                    <h2 class="text-xl font-semibold text-slate-900">Today's Attendance</h2>
                                    <p class="mt-1 text-sm text-slate-500">Track your working hours and live status</p>
                                </div>
                                <div class="rounded-full border border-slate-200 bg-slate-100 px-3 py-1 text-sm font-medium text-slate-700">
                                    <span x-text="statusText"></span>
                                </div>
                            </div>
                        </div>
                        <div class="p-6 sm:p-8">
                            <!-- Status Badge -->
                            <div class="flex justify-center mb-6">
                                <span
                                    :class="[
                                        'inline-flex items-center gap-2 rounded-full border px-6 py-3 text-lg font-semibold shadow-sm',
                                        statusClass
                                    ]">
                                    <span class="h-3.5 w-3.5 rounded-full animate-pulse" :class="statusDotClass"></span>
                                    <span x-text="statusText"></span>
                                </span>
                            </div>

                            <!-- Big Check In/Out Button -->
                            <div class="flex justify-center mb-8">
                                <template x-if="!checkedIn">
                                    <button @click="handleCheckIn()" :disabled="isLoading"
                                        class="group relative inline-flex h-20 items-center gap-3 rounded-3xl bg-emerald-600 px-8 text-xl font-semibold text-white shadow-lg transition-all hover:-translate-y-0.5 hover:bg-emerald-700 disabled:cursor-not-allowed disabled:opacity-50 sm:px-12">
                                        <svg class="w-10 h-10 group-hover:scale-110 transition-transform" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                            </path>
                                        </svg>
                                        <span x-text="isLoading ? 'Checking In...' : 'CHECK IN'"></span>
                                    </button>
                                </template>
                                <template x-if="checkedIn && !checkedOut">
                                    <div class="flex flex-col items-center gap-4">
                                        <button @click="handleCheckOut()" :disabled="isLoading"
                                            class="group inline-flex h-20 items-center gap-3 rounded-3xl bg-rose-600 px-8 text-xl font-semibold text-white shadow-lg transition-all hover:-translate-y-0.5 hover:bg-rose-700 disabled:cursor-not-allowed disabled:opacity-50 sm:px-12">
                                            <svg class="w-10 h-10 group-hover:scale-110 transition-transform" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                                                </path>
                                            </svg>
                                            <span x-text="isLoading ? 'Checking Out...' : 'CHECK OUT'"></span>
                                        </button>
                                        <!-- Break Button -->
                                        <div class="flex gap-3">
                                            <template x-if="!onBreak">
                                                <button @click="handleStartBreak()" :disabled="isLoading"
                                                    class="inline-flex items-center gap-2 rounded-2xl bg-amber-100 px-6 py-3 font-semibold text-amber-800 transition-all hover:bg-amber-200 disabled:opacity-50">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M10 9v6m4-6v6m7-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                    </svg>
                                                    Start Break
                                                </button>
                                            </template>
                                            <template x-if="onBreak">
                                                <button @click="handleEndBreak()" :disabled="isLoading"
                                                    class="inline-flex items-center gap-2 rounded-2xl bg-blue-100 px-6 py-3 font-semibold text-blue-700 transition-all hover:bg-blue-200 disabled:opacity-50">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z">
                                                        </path>
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                    </svg>
                                                    End Break
                                                </button>
                                            </template>
                                        </div>
                                    </div>
                                </template>
                                <template x-if="checkedOut">
                                    <div class="flex flex-col items-center gap-4">
                                        <div
                                            class="inline-flex h-20 items-center gap-3 rounded-3xl bg-slate-100 px-8 text-xl font-semibold text-slate-600 shadow-inner sm:px-12">
                                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M5 13l4 4L19 7"></path>
                                            </svg>
                                            Workday Complete
                                        </div>
                                    </div>
                                </template>
                            </div>

                            <!-- Stats Grid -->
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                                <div class="rounded-2xl border border-slate-200 bg-slate-50/80 p-5 text-center shadow-sm">
                                    <p class="mb-2 text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Check In</p>
                                    <p class="text-xl font-bold text-slate-900" x-text="checkInTime || '--:-- --'"></p>
                                </div>
                                <div class="rounded-2xl border border-slate-200 bg-slate-50/80 p-5 text-center shadow-sm">
                                    <p class="mb-2 text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Check Out</p>
                                    <p class="text-xl font-bold text-slate-900" x-text="checkOutTime || '--:-- --'"></p>
                                </div>
                                <div class="rounded-2xl border border-emerald-200 bg-white p-5 text-center shadow-sm">
                                    <p class="mb-2 text-xs font-semibold uppercase tracking-[0.2em] text-emerald-600">Working</p>
                                    <p class="text-xl font-bold text-emerald-700" x-text="workingDuration || '0h 0m'"></p>
                                </div>
                                <div class="rounded-2xl border border-amber-200 bg-white p-5 text-center shadow-sm">
                                    <p class="mb-2 text-xs font-semibold uppercase tracking-[0.2em] text-amber-600">Break</p>
                                    <p class="text-xl font-bold text-amber-700" x-text="breakDuration || '0h 0m'"></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Timeline -->
                    <div class="overflow-hidden rounded-[28px] border border-slate-200 bg-white shadow-[0_20px_60px_-20px_rgba(15,23,42,0.2)]">
                        <div class="border-b border-slate-100 bg-gradient-to-r from-slate-50 to-slate-100 px-6 py-5">
                            <h2 class="flex items-center gap-2 text-lg font-semibold text-slate-800">
                                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                                    </path>
                                </svg>
                                Today's Timeline
                            </h2>
                        </div>
                        <div class="p-6">
                            <div class="space-y-6">
                                <template x-for="event in timeline" :key="event.time">
                                    <div class="flex gap-4">
                                        <div class="flex flex-col items-center">
                                            <div class="w-10 h-10 rounded-full flex items-center justify-center"
                                                :class="event.bgColor">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24" :class="event.iconColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        :d="event.icon"></path>
                                                </svg>
                                            </div>
                                            <div class="w-0.5 flex-1 bg-slate-200 mt-2"></div>
                                        </div>
                                        <div class="flex-1 pb-6">
                                            <div class="flex justify-between items-start">
                                                <p class="font-semibold text-slate-900" x-text="event.title"></p>
                                                <span class="text-sm text-slate-500 font-medium"
                                                    x-text="event.time"></span>
                                            </div>
                                            <p class="text-slate-500 text-sm mt-1" x-text="event.description"></p>
                                        </div>
                                    </div>
                                </template>
                                <template x-if="timeline.length === 0">
                                    <div class="text-center py-12 text-slate-500">
                                        <p>No activity yet today.</p>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Map -->
                <div class="space-y-6">
                    <!-- Live Map -->
                    <div class="overflow-hidden rounded-[28px] border border-slate-200 bg-white shadow-[0_20px_60px_-20px_rgba(15,23,42,0.2)]">
                        <div class="border-b border-slate-100 bg-gradient-to-r from-slate-50 to-slate-100 px-6 py-5">
                            <h2 class="flex items-center gap-2 text-lg font-semibold text-slate-800">
                                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                    </path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                Location Tracking
                            </h2>
                        </div>
                        <div class="p-6">
                            <div id="map" class="h-80 w-full rounded-2xl border border-slate-200 shadow-inner"></div>
                            <div class="mt-4 flex flex-wrap items-center justify-between gap-2 text-sm">
                                <div class="flex items-center gap-2 text-slate-500">
                                    <span class="h-2.5 w-2.5 rounded-full"
                                        :class="isTracking ? 'bg-emerald-500 animate-pulse' : 'bg-slate-400'"></span>
                                    <span x-text="isTracking ? 'Tracking live' : 'Tracking stopped'"></span>
                                </div>
                                <div class="rounded-full bg-slate-100 px-3 py-1 font-medium text-slate-600" x-text="`Distance: ${totalDistance} km`"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Info -->
                    <div class="overflow-hidden rounded-[28px] border border-slate-200 bg-white shadow-[0_20px_60px_-20px_rgba(15,23,42,0.2)]">
                        <div class="p-6">
                            <h3 class="mb-4 text-lg font-semibold text-slate-900">Today's Details</h3>
                            <div class="space-y-3">
                                <div class="flex justify-between gap-4 border-b border-slate-100 py-3">
                                    <span class="text-sm text-slate-500">Current Address</span>
                                    <span class="max-w-56 text-right text-sm font-medium text-slate-700"
                                        x-text="currentAddress || 'Location not available'"></span>
                                </div>
                                <div class="flex justify-between gap-4 border-b border-slate-100 py-3">
                                    <span class="text-sm text-slate-500">Accuracy</span>
                                    <span class="text-sm font-medium text-slate-700"
                                        x-text="locationAccuracy ? `${locationAccuracy}m` : '—'"></span>
                                </div>
                                <div class="flex justify-between gap-4 py-3">
                                    <span class="text-sm text-slate-500">Battery</span>
                                    <span class="text-sm font-medium text-slate-700" x-text="batteryLevel ? `${batteryLevel}%` : '—'"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <style>
        #map {
            z-index: 1;
            border-radius: 1rem;
        }

        .leaflet-control-attribution {
            font-size: 10px;
        }
    </style>
@endpush

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script defer>
        function attendanceApp() {
            return {
                isLoading: false,
                checkedIn: false,
                checkedOut: false,
                onBreak: false,
                isTracking: false,
                attendanceId: null,
                attendance: null,
                checkInTime: null,
                checkOutTime: null,
                workingDuration: null,
                breakDuration: null,
                totalDistance: '0.00',
                currentAddress: null,
                locationAccuracy: null,
                batteryLevel: null,
                currentDate: '',
                currentTime: '',
                timeline: [],
                map: null,
                locationMarker: null,
                routePolyline: null,
                routeLayer: null,
                routePoints: [],
                watchId: null,
                lastSavedPosition: null,
                routeUpdateTimeout: null,
                durationInterval: null,
                routeRenderTimer: null,
                routeRenderInFlight: false,
                routeRenderCooldownMs: 2000,
                maxRoutePoints: 120,
                approximateAccuracyThreshold: 50,
                maxAccuracyThreshold: 100,
                routeUnavailableNotified: false,

                init() {
                    this.updateDateTime();
                    setInterval(() => this.updateDateTime(), 1000);
                    this.fetchStatus();
                    this.initMap();
                    if ('getBattery' in navigator) {
                        navigator.getBattery().then(battery => {
                            this.batteryLevel = Math.round(battery.level * 100);
                            battery.addEventListener('levelchange', () => {
                                this.batteryLevel = Math.round(battery.level * 100);
                            });
                        });
                    }
                },

                get statusText() {
                    if (this.checkedOut) return 'Checked Out';
                    if (this.onBreak) return 'On Break';
                    if (this.checkedIn) return 'Checked In';
                    return 'Not Checked In';
                },

                get statusClass() {
                    if (this.checkedOut) return 'bg-slate-100 text-slate-700';
                    if (this.onBreak) return 'bg-amber-100 text-amber-700';
                    if (this.checkedIn) return 'bg-emerald-100 text-emerald-700';
                    return 'bg-slate-100 text-slate-600';
                },

                get statusDotClass() {
                    if (this.checkedOut) return 'bg-slate-500';
                    if (this.onBreak) return 'bg-amber-500';
                    if (this.checkedIn) return 'bg-emerald-500';
                    return 'bg-slate-400';
                },

                updateDateTime() {
                    const now = new Date();
                    this.currentDate = now.toLocaleDateString('en-US', {
                        weekday: 'long',
                        year: 'numeric',
                        month: 'long',
                        day: 'numeric'
                    });
                    this.currentTime = now.toLocaleTimeString('en-US', {
                        hour: '2-digit',
                        minute: '2-digit',
                        second: '2-digit'
                    });
                },

                initMap() {
                    this.map = L.map('map').setView([20.5937, 78.9629], 5);
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '&copy; OpenStreetMap contributors'
                    }).addTo(this.map);
                    this.routePolyline = L.polyline([], {
                        color: '#4f46e5',
                        weight: 5,
                        opacity: 0.8,
                        smoothFactor: 1
                    }).addTo(this.map);
                },

                async fetchStatus() {
                    try {
                        const res = await fetch('{{ route('api.attendances.status') }}');
                        const data = await res.json();
                        if (data.success) {
                            this.updateFromStatus(data);
                        }
                    } catch (e) {
                        console.error('Status fetch failed', e);
                    }
                },

                updateFromStatus(data) {
                    const att = data.attendance;
                    this.checkedIn = data.checked_in;
                    this.checkedOut = data.checked_out;
                    this.onBreak = data.on_break;
                    this.attendanceId = att.id;

                    // Combine date and time for proper parsing
                    const todayDate = new Date().toISOString().split('T')[0];
                    if (att.check_in_time) {
                        const timePart = typeof att.check_in_time === 'string' ?
                            att.check_in_time.split('T')[1] || att.check_in_time :
                            new Date(att.check_in_time).toTimeString().split(' ')[0];
                        const dt = new Date(`${todayDate}T${timePart}`);
                        this.checkInTime = dt.toLocaleTimeString('en-US', {
                            hour: 'numeric',
                            minute: '2-digit'
                        });
                    }
                    if (att.check_out_time) {
                        const timePart = typeof att.check_out_time === 'string' ?
                            att.check_out_time.split('T')[1] || att.check_out_time :
                            new Date(att.check_out_time).toTimeString().split(' ')[0];
                        const dt = new Date(`${todayDate}T${timePart}`);
                        this.checkOutTime = dt.toLocaleTimeString('en-US', {
                            hour: 'numeric',
                            minute: '2-digit'
                        });
                    }
                    this.attendance = att;
                    this.workingDuration = this.formatDuration(att.working_minutes || 0);
                    this.breakDuration = this.formatDuration(att.break_minutes || 0);
                    this.totalDistance = (att.distance_travelled || 0).toFixed(2);
                    this.currentAddress = att.locations && att.locations.length > 0
                        ? att.locations[att.locations.length - 1].address || att.check_in_address || null
                        : att.check_in_address || null;
                    this.locationAccuracy = att.locations && att.locations.length > 0
                        ? att.locations[att.locations.length - 1].accuracy
                        : null;
                    this.buildTimeline(att);
                    if (att.locations && att.locations.length > 0) {
                        this.routePoints = att.locations.map(l => [l.latitude, l.longitude]);
                        this.renderRoute();
                        const lastLoc = att.locations[att.locations.length - 1];
                        this.map.setView([lastLoc.latitude, lastLoc.longitude], 16);
                        this.updateMarker([lastLoc.latitude, lastLoc.longitude]);
                        this.lastSavedPosition = {
                            coords: [lastLoc.latitude, lastLoc.longitude],
                            timestamp: Date.now()
                        };
                    }
                    if (this.checkedIn && !this.checkedOut && !this.watchId) {
                        this.startTracking();
                    }
                    if (this.checkedIn && !this.checkedOut) {
                        this.stopDurationTimer();
                        this.startDurationTimer(att);
                    } else {
                        this.stopDurationTimer();
                    }
                },

                buildTimeline(att) {
                    const timeline = [];
                    if (att.check_in_time) {
                        timeline.push({
                            title: 'Checked In',
                            time: this.formatTime(att.check_in_time),
                            description: att.check_in_address || 'Location recorded',
                            icon: 'M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z',
                            bgColor: 'bg-emerald-100',
                            iconColor: 'text-emerald-600'
                        });
                    }
                    if (att.breaks) {
                        att.breaks.forEach(b => {
                            timeline.push({
                                title: 'Break Started',
                                time: this.formatTime(b.break_start),
                                description: 'Taking a break',
                                icon: 'M10 9v6m4-6v6m7-3a9 9 0 11-18 0 9 9 0 0118 0z',
                                bgColor: 'bg-amber-100',
                                iconColor: 'text-amber-600'
                            });
                            if (b.break_end) {
                                timeline.push({
                                    title: 'Break Ended',
                                    time: this.formatTime(b.break_end),
                                    description: `Break duration: ${this.formatDuration(b.duration)}`,
                                    icon: 'M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z',
                                    bgColor: 'bg-blue-100',
                                    iconColor: 'text-blue-600'
                                });
                            }
                        });
                    }
                    if (att.check_out_time) {
                        timeline.push({
                            title: 'Checked Out',
                            time: this.formatTime(att.check_out_time),
                            description: 'Workday complete',
                            icon: 'M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1',
                            bgColor: 'bg-rose-100',
                            iconColor: 'text-rose-600'
                        });
                    }
                    this.timeline = timeline;
                },

                formatTime(timeStr) {
                    if (!timeStr) return '--:-- --';
                    let dt;
                    if (typeof timeStr === 'string') {
                        // Handle both ISO strings and time-only strings
                        if (timeStr.includes('T')) {
                            dt = new Date(timeStr);
                        } else {
                            const today = new Date().toISOString().split('T')[0];
                            dt = new Date(`${today}T${timeStr}`);
                        }
                    } else {
                        dt = new Date(timeStr);
                    }
                    return dt.toLocaleTimeString('en-US', {
                        hour: 'numeric',
                        minute: '2-digit'
                    });
                },

                formatDuration(totalMinutes) {
                    const hours = Math.floor(totalMinutes / 60);
                    const mins = totalMinutes % 60;
                    return `${hours}h ${mins}m`;
                },

                getCurrentPosition() {
                    return new Promise((resolve, reject) => {
                        if (!navigator.geolocation) {
                            reject(new Error('Geolocation not supported'));
                            return;
                        }
                        navigator.geolocation.getCurrentPosition(resolve, reject, {
                            enableHighAccuracy: true,
                            timeout: 15000,
                            maximumAge: 0
                        });
                    });
                },

                async handleCheckIn() {
                    this.isLoading = true;
                    try {
                        const pos = await this.getCurrentPosition();
                        const payload = {
                            latitude: pos.coords.latitude,
                            longitude: pos.coords.longitude,
                            accuracy: pos.coords.accuracy,
                            speed: pos.coords.speed,
                            heading: pos.coords.heading
                        };
                        const res = await fetch('{{ route('api.attendances.check-in') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify(payload)
                        });
                        const data = await res.json();
                        if (data.success) {
                            await this.fetchStatus();
                            this.startTracking();
                        } else {
                            alert(data.message);
                        }
                    } catch (e) {
                        alert('Failed to check in: ' + e.message);
                    } finally {
                        this.isLoading = false;
                    }
                },

                async handleCheckOut() {
                    this.isLoading = true;
                    try {
                        let payload = {};
                        try {
                            const pos = await this.getCurrentPosition();
                            payload = {
                                latitude: pos.coords.latitude,
                                longitude: pos.coords.longitude,
                                accuracy: pos.coords.accuracy
                            };
                        } catch (e) {
                            /* Continue without location */
                        }

                        const res = await fetch('{{ route('api.attendances.check-out') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify(payload)
                        });
                        const data = await res.json();
                        if (data.success) {
                            this.stopTracking();
                            this.stopDurationTimer();
                            await this.fetchStatus();
                        } else {
                            alert(data.message);
                        }
                    } catch (e) {
                        alert('Failed to check out: ' + e.message);
                    } finally {
                        this.isLoading = false;
                    }
                },

                async handleStartBreak() {
                    this.isLoading = true;
                    try {
                        const res = await fetch('{{ route('api.attendances.start-break') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            }
                        });
                        const data = await res.json();
                        if (data.success) {
                            await this.fetchStatus();
                        } else {
                            alert(data.message);
                        }
                    } catch (e) {
                        alert('Failed to start break');
                    } finally {
                        this.isLoading = false;
                    }
                },

                async handleEndBreak() {
                    this.isLoading = true;
                    try {
                        const res = await fetch('{{ route('api.attendances.end-break') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            }
                        });
                        const data = await res.json();
                        if (data.success) {
                            await this.fetchStatus();
                        } else {
                            alert(data.message);
                        }
                    } catch (e) {
                        alert('Failed to end break');
                    } finally {
                        this.isLoading = false;
                    }
                },

                startTracking() {
                    if (this.watchId) return;
                    this.isTracking = true;
                    this.routeUnavailableNotified = false;

                    if (!navigator.geolocation) {
                        console.error('Geolocation is not available');
                        return;
                    }

                    this.watchId = navigator.geolocation.watchPosition(
                        position => this.handlePositionUpdate(position),
                        error => this.handleGeolocationError(error),
                        {
                            enableHighAccuracy: true,
                            timeout: 15000,
                            maximumAge: 0
                        }
                    );
                },

                stopTracking() {
                    this.isTracking = false;
                    this.clearRouteRenderTimer();
                    if (this.watchId !== null) {
                        navigator.geolocation.clearWatch(this.watchId);
                        this.watchId = null;
                    }
                },

                async handlePositionUpdate(position) {
                    if (!this.checkedIn || this.checkedOut) return;

                    const latitude = position.coords.latitude;
                    const longitude = position.coords.longitude;
                    const accuracy = position.coords.accuracy;
                    const speed = position.coords.speed;
                    const heading = position.coords.heading;
                    const coords = [latitude, longitude];

                    const validation = this.validatePosition(coords, accuracy);
                    if (!validation.valid) {
                        console.warn('Position rejected:', validation.reason, { coords, accuracy, speed });
                        showToast('GPS Rejected', validation.reason, 'warning');
                        return;
                    }

                    if (validation.approximate) {
                        showToast('Approximate GPS', 'Using approximate location; accuracy is ' + Math.round(accuracy) + ' meters.', 'info');
                    }

                    this.locationAccuracy = Math.round(accuracy);
                    this.map.setView(coords, 17);

                    const payload = {
                        latitude,
                        longitude,
                        accuracy,
                        speed,
                        heading,
                        battery: this.batteryLevel
                    };

                    try {
                        const res = await fetch('{{ route('api.attendances.record-location') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify(payload)
                        });
                        const data = await res.json();
                        if (data.success) {
                            this.totalDistance = parseFloat(data.distance_travelled).toFixed(2);
                            this.lastSavedPosition = { coords, timestamp: Date.now() };
                            this.routePoints.push(coords);
                            if (this.routePoints.length > this.maxRoutePoints) {
                                this.routePoints = this.routePoints.slice(-this.maxRoutePoints);
                            }
                            this.updateMarker(coords);
                            this.routePolyline.setLatLngs(this.routePoints);
                            this.scheduleRouteRender();
                        } else {
                            console.warn('Location rejected by server:', data.message);
                            showToast('GPS Rejected', data.message, 'warning');
                        }
                    } catch (error) {
                        console.error('Track location failed', error);
                        showToast('Tracking Error', 'Unable to save location. Please check your network.', 'error');
                    }
                },

                handleGeolocationError(error) {
                    console.error('Geolocation error', error);
                    if (error.code === 1) {
                        showToast('Permission Denied', 'Please enable location access for tracking.', 'error');
                        this.stopTracking();
                    } else if (error.code === 2) {
                        showToast('Location Unavailable', 'GPS signal unavailable. Try moving to an open area.', 'warning');
                    } else if (error.code === 3) {
                        showToast('Location Timeout', 'Location request timed out. Retrying...', 'warning');
                    }
                },

                validatePosition(coords, accuracy) {
                    if (accuracy === null || accuracy > this.maxAccuracyThreshold) {
                        return { valid: false, reason: 'Poor GPS accuracy. Wait for a stronger signal.', approximate: false };
                    }

                    if (!this.lastSavedPosition) {
                        return { valid: true, reason: null, approximate: accuracy > this.approximateAccuracyThreshold };
                    }

                    const distance = this.calculateDistanceBetweenCoords(this.lastSavedPosition.coords, coords);
                    if (distance < 0.015) {
                        return { valid: false, reason: 'No significant movement detected.' };
                    }

                    const elapsedSeconds = Math.max(1, (Date.now() - this.lastSavedPosition.timestamp) / 1000);
                    const speedKmh = (distance / elapsedSeconds) * 3600;
                    if (speedKmh > 220) {
                        return { valid: false, reason: 'GPS jump detected. Waiting for stable location.' };
                    }

                    return { valid: true, reason: null };
                },

                calculateDistanceBetweenCoords([lat1, lon1], [lat2, lon2]) {
                    const toRad = value => value * Math.PI / 180;
                    const earthRadius = 6371;
                    const dLat = toRad(lat2 - lat1);
                    const dLon = toRad(lon2 - lon1);
                    const a = Math.sin(dLat / 2) ** 2 +
                        Math.cos(toRad(lat1)) * Math.cos(toRad(lat2)) *
                        Math.sin(dLon / 2) ** 2;
                    const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
                    return earthRadius * c;
                },

                updateMarker(coords) {
                    if (this.locationMarker) {
                        this.locationMarker.setLatLng(coords);
                    } else {
                        this.locationMarker = L.marker(coords, {
                            icon: L.divIcon({
                                className: 'custom-marker',
                                html: '<div class="w-4 h-4 bg-indigo-600 rounded-full border-2 border-white shadow-lg"></div>',
                                iconSize: [16, 16],
                                iconAnchor: [8, 8]
                            })
                        }).addTo(this.map);
                    }
                },

                scheduleRouteRender() {
                    if (this.routeRenderTimer) {
                        clearTimeout(this.routeRenderTimer);
                    }

                    this.routeRenderTimer = setTimeout(() => {
                        this.renderRoute();
                    }, this.routeRenderCooldownMs);
                },

                clearRouteRenderTimer() {
                    if (this.routeRenderTimer) {
                        clearTimeout(this.routeRenderTimer);
                        this.routeRenderTimer = null;
                    }
                },

                async renderRoute() {
                    this.routeRenderTimer = null;

                    if (this.routeRenderInFlight) {
                        return;
                    }

                    if (this.routePoints.length < 2) {
                        this.routePolyline.setLatLngs(this.routePoints);
                        return;
                    }

                    if (this.routeLayer && this.routeLayer !== this.routePolyline) {
                        this.map.removeLayer(this.routeLayer);
                        this.routeLayer = null;
                    }

                    this.routeRenderInFlight = true;
                    this.routePolyline.setLatLngs(this.routePoints);

                    const pointsToUse = this.routePoints.length > 40 ? this.routePoints.slice(-40) : this.routePoints;
                    const coordinates = pointsToUse.map(p => `${p[1]},${p[0]}`).join(';');

                    try {
                        const url = `https://router.project-osrm.org/route/v1/driving/${coordinates}?overview=full&geometries=geojson`;
                        const response = await fetch(url);
                        const result = await response.json();

                        if (result.code === 'Ok' && result.routes && result.routes.length) {
                            this.routePolyline.setLatLngs([]);
                            const routeGeoJson = {
                                type: 'Feature',
                                geometry: result.routes[0].geometry
                            };
                            this.routeLayer = L.geoJSON(routeGeoJson, {
                                style: {
                                    color: '#4f46e5',
                                    weight: 6,
                                    opacity: 0.85
                                }
                            }).addTo(this.map);
                            return;
                        }

                        throw new Error('OSRM returned invalid route');
                    } catch (error) {
                        console.warn('OSRM route fallback:', error);
                        if (!this.routeUnavailableNotified) {
                            showToast('Route unavailable', 'Unable to fetch driving route now. Showing available location points only.', 'warning');
                            this.routeUnavailableNotified = true;
                        }
                        if (!this.routeLayer || this.routeLayer === this.routePolyline) {
                            this.routePolyline.setLatLngs([]);
                            this.routeLayer = null;
                        }
                        // Keep the last successful rendered route if available, rather than drawing a straight line.
                    } finally {
                        this.routeRenderInFlight = false;
                    }
                },

                updateRoute() {
                    this.routePolyline.setLatLngs(this.routePoints);
                },

                startDurationTimer(att) {
                    this.durationInterval = setInterval(() => {
                        if (this.checkedIn && !this.checkedOut) {
                            const currentAttendance = this.attendance || att;
                            const now = new Date();
                            // Parse check in time properly
                            let checkInDt;
                            if (typeof currentAttendance.check_in_time === 'string') {
                                if (currentAttendance.check_in_time.includes('T')) {
                                    checkInDt = new Date(currentAttendance.check_in_time);
                                } else {
                                    const today = now.toISOString().split('T')[0];
                                    checkInDt = new Date(`${today}T${currentAttendance.check_in_time}`);
                                }
                            } else {
                                checkInDt = new Date(currentAttendance.check_in_time);
                            }
                            const todayCheckIn = new Date(now.getFullYear(), now.getMonth(), now.getDate(),
                                checkInDt.getHours(), checkInDt.getMinutes(), checkInDt.getSeconds());
                            let diffMs = now - todayCheckIn;
                            let breakAdjustmentMs = (currentAttendance.break_minutes || 0) * 60000;
                            if (this.onBreak && currentAttendance.breaks && currentAttendance.breaks.length > 0) {
                                const activeBreak = currentAttendance.breaks.find(b => !b.break_end);
                                if (activeBreak) {
                                    let breakStartDt;
                                    if (typeof activeBreak.break_start === 'string') {
                                        if (activeBreak.break_start.includes('T')) {
                                            breakStartDt = new Date(activeBreak.break_start);
                                        } else {
                                            const today = now.toISOString().split('T')[0];
                                            breakStartDt = new Date(`${today}T${activeBreak.break_start}`);
                                        }
                                    } else {
                                        breakStartDt = new Date(activeBreak.break_start);
                                    }
                                    breakAdjustmentMs += (now - breakStartDt);
                                }
                            }
                            const totalMinutes = Math.floor((diffMs - breakAdjustmentMs) / 60000);
                            this.workingDuration = this.formatDuration(Math.max(0, totalMinutes));
                        }
                    }, 1000);
                },

                stopDurationTimer() {
                    if (this.durationInterval) {
                        clearInterval(this.durationInterval);
                        this.durationInterval = null;
                    }
                }
            }
        }
    </script>
@endpush
