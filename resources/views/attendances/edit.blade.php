@extends('layouts.app')

@section('title', 'Edit Attendance')
@section('page-title', 'Edit Attendance')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 py-8 px-4 sm:px-6 lg:px-8">
        {{-- Header --}}
        <div class="max-w-5xl mx-auto mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2 text-sm text-slate-500 mb-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 0 002 2z">
                            </path>
                        </svg>
                        <a href="{{ route('attendances.index') }}" class="hover:text-indigo-600 transition-colors">Attendances</a>
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                        <span class="text-slate-700 font-medium">Edit</span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">Edit Attendance</h1>
                    <p class="text-slate-500 mt-1 text-sm">Update the attendance details</p>
                </div>
                <a href="{{ route('attendances.index') }}"
                    class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all text-sm font-medium shadow-sm self-start sm:self-auto">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to Attendances
                </a>
            </div>
        </div>

        <form method="POST" action="{{ route('attendances.update', $attendance) }}" class="max-w-5xl mx-auto space-y-6">
            @csrf
            @method('PUT')

            {{-- Attendance Details Card --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100 bg-gradient-to-r from-indigo-600 to-blue-600">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                </path>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-base font-semibold text-white">Attendance Information</h2>
                            <p class="text-indigo-200 text-xs mt-0.5">Update attendance details</p>
                        </div>
                    </div>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        {{-- User --}}
                        <div class="space-y-1.5">
                            <label class="block text-sm font-semibold text-slate-700">Employee <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                        </path>
                                    </svg>
                                </div>
                                <select name="user_id" required
                                    class="w-full pl-10 pr-10 py-3 text-sm bg-slate-50 border {{ $errors->has('user_id') ? 'border-red-400 bg-red-50' : 'border-slate-200' }} rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent focus:bg-white transition-all text-slate-800 appearance-none cursor-pointer">
                                    <option value="">Select Employee</option>
                                    @foreach ($employees as $employee)
                                        <option value="{{ $employee->id }}" {{ old('user_id', $attendance->user_id) == $employee->id ? 'selected' : '' }}>
                                            {{ $employee->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none">
                                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7 7"></path>
                                    </svg>
                                </div>
                            </div>
                            @error('user_id')
                                <p class="flex items-center gap-1 text-red-500 text-xs mt-1">
                                    <svg class="w-3.5 h-3.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Date --}}
                        <div class="space-y-1.5">
                            <label class="block text-sm font-semibold text-slate-700">Date <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 0 002 2z">
                                        </path>
                                    </svg>
                                </div>
                                <input type="date" name="date" value="{{ old('date', $attendance->date->format('Y-m-d')) }}" required
                                    class="w-full pl-10 pr-4 py-3 text-sm bg-slate-50 border {{ $errors->has('date') ? 'border-red-400 bg-red-50' : 'border-slate-200' }} rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent focus:bg-white transition-all placeholder-slate-400 text-slate-800">
                            </div>
                            @error('date')
                                <p class="flex items-center gap-1 text-red-500 text-xs mt-1">
                                    <svg class="w-3.5 h-3.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Status --}}
                        <div class="space-y-1.5">
                            <label class="block text-sm font-semibold text-slate-700">Status <span class="text-red-500">*</span></label>
                            <input type="hidden" name="status" id="status_value" value="{{ old('status', $attendance->status) }}" required>
                            <div class="grid grid-cols-2 gap-2">
                                <button type="button" data-value="not_checked_in" onclick="setStatus(this)"
                                    class="status-btn flex items-center justify-center gap-2 px-3 py-3 text-sm font-semibold rounded-xl border-2 transition-all {{ old('status', $attendance->status) == 'not_checked_in' ? 'border-gray-500 bg-gray-50 text-gray-700' : 'border-slate-200 bg-slate-50 text-slate-500 hover:border-gray-300 hover:bg-gray-50 hover:text-gray-600' }}">
                                    Not Checked In
                                </button>
                                <button type="button" data-value="checked_in" onclick="setStatus(this)"
                                    class="status-btn flex items-center justify-center gap-2 px-3 py-3 text-sm font-semibold rounded-xl border-2 transition-all {{ old('status', $attendance->status) == 'checked_in' ? 'border-emerald-500 bg-emerald-50 text-emerald-700' : 'border-slate-200 bg-slate-50 text-slate-500 hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-600' }}">
                                    Checked In
                                </button>
                                <button type="button" data-value="on_break" onclick="setStatus(this)"
                                    class="status-btn flex items-center justify-center gap-2 px-3 py-3 text-sm font-semibold rounded-xl border-2 transition-all {{ old('status', $attendance->status) == 'on_break' ? 'border-amber-500 bg-amber-50 text-amber-700' : 'border-slate-200 bg-slate-50 text-slate-500 hover:border-amber-300 hover:bg-amber-50 hover:text-amber-600' }}">
                                    On Break
                                </button>
                                <button type="button" data-value="checked_out" onclick="setStatus(this)"
                                    class="status-btn flex items-center justify-center gap-2 px-3 py-3 text-sm font-semibold rounded-xl border-2 transition-all {{ old('status', $attendance->status) == 'checked_out' ? 'border-blue-500 bg-blue-50 text-blue-700' : 'border-slate-200 bg-slate-50 text-slate-500 hover:border-blue-300 hover:bg-blue-50 hover:text-blue-600' }}">
                                    Checked Out
                                </button>
                                <button type="button" data-value="absent" onclick="setStatus(this)"
                                    class="status-btn col-span-2 flex items-center justify-center gap-2 px-3 py-3 text-sm font-semibold rounded-xl border-2 transition-all {{ old('status', $attendance->status) == 'absent' ? 'border-red-500 bg-red-50 text-red-700' : 'border-slate-200 bg-slate-50 text-slate-500 hover:border-red-300 hover:bg-red-50 hover:text-red-600' }}">
                                    Absent
                                </button>
                            </div>
                            @error('status')
                                <p class="flex items-center gap-1 text-red-500 text-xs mt-1">
                                    <svg class="w-3.5 h-3.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Check In Time --}}
                        <div class="space-y-1.5">
                            <label class="block text-sm font-semibold text-slate-700">Check In Time</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z">
                                        </path>
                                    </svg>
                                </div>
                                <input type="time" name="check_in_time" value="{{ old('check_in_time', $attendance->check_in_time?->format('H:i')) }}"
                                    class="w-full pl-10 pr-4 py-3 text-sm bg-slate-50 border {{ $errors->has('check_in_time') ? 'border-red-400 bg-red-50' : 'border-slate-200' }} rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent focus:bg-white transition-all placeholder-slate-400 text-slate-800">
                            </div>
                            @error('check_in_time')
                                <p class="flex items-center gap-1 text-red-500 text-xs mt-1">
                                    <svg class="w-3.5 h-3.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Check Out Time --}}
                        <div class="space-y-1.5">
                            <label class="block text-sm font-semibold text-slate-700">Check Out Time</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z">
                                        </path>
                                    </svg>
                                </div>
                                <input type="time" name="check_out_time" value="{{ old('check_out_time', $attendance->check_out_time?->format('H:i')) }}"
                                    class="w-full pl-10 pr-4 py-3 text-sm bg-slate-50 border {{ $errors->has('check_out_time') ? 'border-red-400 bg-red-50' : 'border-slate-200' }} rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent focus:bg-white transition-all placeholder-slate-400 text-slate-800">
                            </div>
                            @error('check_out_time')
                                <p class="flex items-center gap-1 text-red-500 text-xs mt-1">
                                    <svg class="w-3.5 h-3.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Check In Location --}}
                        <div class="space-y-1.5">
                            <label class="block text-sm font-semibold text-slate-700">Check In Location</label>
                            <div class="relative">
                                <div class="absolute top-3.5 left-3.5 pointer-events-none">
                                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                        </path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z">
                                        </path>
                                    </svg>
                                </div>
                                <input type="text" name="check_in_location" value="{{ old('check_in_location', $attendance->check_in_location) }}"
                                    placeholder="Enter check in location"
                                    class="w-full pl-10 pr-4 py-3 text-sm bg-slate-50 border {{ $errors->has('check_in_location') ? 'border-red-400 bg-red-50' : 'border-slate-200' }} rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent focus:bg-white transition-all placeholder-slate-400 text-slate-800">
                            </div>
                            @error('check_in_location')
                                <p class="flex items-center gap-1 text-red-500 text-xs mt-1">
                                    <svg class="w-3.5 h-3.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Check Out Location --}}
                        <div class="space-y-1.5">
                            <label class="block text-sm font-semibold text-slate-700">Check Out Location</label>
                            <div class="relative">
                                <div class="absolute top-3.5 left-3.5 pointer-events-none">
                                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                        </path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z">
                                        </path>
                                    </svg>
                                </div>
                                <input type="text" name="check_out_location" value="{{ old('check_out_location', $attendance->check_out_location) }}"
                                    placeholder="Enter check out location"
                                    class="w-full pl-10 pr-4 py-3 text-sm bg-slate-50 border {{ $errors->has('check_out_location') ? 'border-red-400 bg-red-50' : 'border-slate-200' }} rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent focus:bg-white transition-all placeholder-slate-400 text-slate-800">
                            </div>
                            @error('check_out_location')
                                <p class="flex items-center gap-1 text-red-500 text-xs mt-1">
                                    <svg class="w-3.5 h-3.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Notes --}}
                        <div class="sm:col-span-2 space-y-1.5">
                            <label class="block text-sm font-semibold text-slate-700">Notes</label>
                            <div class="relative">
                                <div class="absolute top-3.5 left-3.5 pointer-events-none">
                                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 6h16M4 12h16m-7 6h7">
                                        </path>
                                    </svg>
                                </div>
                                <textarea name="notes" rows="3" placeholder="Enter notes"
                                    class="w-full pl-10 pr-4 py-3 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent focus:bg-white transition-all placeholder-slate-400 text-slate-800 resize-none">{{ old('notes', $attendance->notes) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3 pb-8">
                <a href="{{ route('attendances.index') }}"
                    class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all text-sm font-medium shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                    Cancel
                </a>
                <button type="submit"
                    class="inline-flex items-center justify-center gap-2 px-8 py-3 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 active:bg-indigo-800 transition-all text-sm font-semibold shadow-md hover:shadow-lg">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                        </path>
                    </svg>
                    Update Attendance
                </button>
            </div>
        </form>
    </div>

    <script>
        function setStatus(btn) {
            const value = btn.dataset.value;
            document.getElementById('status_value').value = value;

            const colorMap = {
                not_checked_in: 'gray',
                checked_in: 'emerald',
                on_break: 'amber',
                checked_out: 'blue',
                absent: 'red'
            };

            document.querySelectorAll('.status-btn').forEach(b => {
                b.classList.remove('border-emerald-500', 'bg-emerald-50', 'text-emerald-700',
                    'border-red-500', 'bg-red-50', 'text-red-700',
                    'border-blue-500', 'bg-blue-50', 'text-blue-700',
                    'border-amber-500', 'bg-amber-50', 'text-amber-700',
                    'border-gray-500', 'bg-gray-50', 'text-gray-700');
                b.classList.add('border-slate-200', 'bg-slate-50', 'text-slate-500');
            });

            const c = colorMap[value];
            btn.classList.remove('border-slate-200', 'bg-slate-50', 'text-slate-500');
            btn.classList.add(`border-${c}-500`, `bg-${c}-50`, `text-${c}-700`);
        }

        // restore on page reload with old value
        document.addEventListener('DOMContentLoaded', function() {
            const val = document.getElementById('status_value').value;
            if (val) {
                const btn = document.querySelector(`.status-btn[data-value="${val}"]`);
                if (btn) setStatus(btn);
            }
        });
    </script>
@endsection
