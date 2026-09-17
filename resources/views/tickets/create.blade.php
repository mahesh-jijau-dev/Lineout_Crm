@extends('layouts.app')

@section('title', 'Create Ticket')
@section('page-title', 'Create New Survey Ticket')

@section('content')
    <div class="py-6 px-4 sm:px-6 lg:px-8">

        {{-- ── Header ── --}}
        <div class="max-w-5xl mx-auto mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2 text-sm text-slate-500 mb-1">
                        <i class="fa-solid fa-ticket text-slate-400 text-xs"></i>
                        <a href="{{ route('tickets.index') }}" class="hover:text-blue-600 transition-colors">Tickets</a>
                        <i class="fa-solid fa-chevron-right text-slate-300 text-xs"></i>
                        <span class="text-slate-700 font-medium">Create New</span>
                    </div>
                    <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Create Survey Ticket</h1>
                    <p class="text-slate-500 mt-1 text-sm">Fill in the details below to create a new survey ticket.</p>
                </div>
                <a href="{{ route('tickets.index') }}"
                    class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all text-sm font-medium shadow-sm self-start sm:self-auto">
                    <i class="fa-solid fa-arrow-left text-xs"></i>
                    Back to Tickets
                </a>
            </div>
        </div>

        <form method="POST" action="{{ route('tickets.store') }}" class="max-w-5xl mx-auto space-y-6">
            @csrf

            {{-- ── Ticket Information Card ── --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100 bg-gradient-to-r from-blue-600 to-indigo-600">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-ticket text-white text-base"></i>
                        </div>
                        <div>
                            <h2 class="text-base font-semibold text-white">Ticket Information</h2>
                            <p class="text-blue-200 text-xs mt-0.5">Lead and assignment details</p>
                        </div>
                    </div>
                </div>

                <div class="p-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                        {{-- Lead --}}
                        <div class="space-y-1.5">
                            <label class="block text-sm font-semibold text-slate-700">
                                Lead <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                    <i class="fa-solid fa-user text-slate-400 text-sm"></i>
                                </div>
                                <select name="lead_id" required
                                    class="w-full pl-10 pr-10 py-3 text-sm bg-slate-50 border {{ $errors->has('lead_id') ? 'border-red-400 bg-red-50' : 'border-slate-200' }} rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent focus:bg-white transition-all text-slate-800 appearance-none cursor-pointer">
                                    <option value="">Select Lead</option>
                                    @foreach ($leads as $leadOption)
                                        <option value="{{ $leadOption->id }}"
                                            {{ old('lead_id', $lead?->id) == $leadOption->id ? 'selected' : '' }}>
                                            {{ $leadOption->lead_number }} – {{ $leadOption->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none">
                                    <i class="fa-solid fa-chevron-down text-slate-400 text-xs"></i>
                                </div>
                            </div>
                            @error('lead_id')
                                <p class="flex items-center gap-1 text-red-500 text-xs mt-1">
                                    <i class="fa-solid fa-circle-exclamation text-xs shrink-0"></i>{{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Assigned Employee --}}
                        <div class="space-y-1.5">
                            <label class="block text-sm font-semibold text-slate-700">
                                Assigned Employee <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                    <i class="fa-solid fa-user-tie text-slate-400 text-sm"></i>
                                </div>
                                <select name="assigned_employee_id" required
                                    class="w-full pl-10 pr-10 py-3 text-sm bg-slate-50 border {{ $errors->has('assigned_employee_id') ? 'border-red-400 bg-red-50' : 'border-slate-200' }} rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent focus:bg-white transition-all text-slate-800 appearance-none cursor-pointer">
                                    <option value="">Select Employee</option>
                                    @foreach ($employees as $employee)
                                        <option value="{{ $employee->id }}"
                                            {{ old('assigned_employee_id') == $employee->id ? 'selected' : '' }}>
                                            {{ $employee->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none">
                                    <i class="fa-solid fa-chevron-down text-slate-400 text-xs"></i>
                                </div>
                            </div>
                            @error('assigned_employee_id')
                                <p class="flex items-center gap-1 text-red-500 text-xs mt-1">
                                    <i class="fa-solid fa-circle-exclamation text-xs shrink-0"></i>{{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Survey Location --}}
                        <div class="space-y-1.5">
                            <label class="block text-sm font-semibold text-slate-700">
                                Survey Location <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                    <i class="fa-solid fa-location-dot text-slate-400 text-sm"></i>
                                </div>
                                <input type="text" name="survey_location" value="{{ old('survey_location') }}" required
                                    placeholder="e.g. Pune, Maharashtra"
                                    class="w-full pl-10 pr-4 py-3 text-sm bg-slate-50 border {{ $errors->has('survey_location') ? 'border-red-400 bg-red-50' : 'border-slate-200' }} rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent focus:bg-white transition-all placeholder-slate-400 text-slate-800">
                            </div>
                            @error('survey_location')
                                <p class="flex items-center gap-1 text-red-500 text-xs mt-1">
                                    <i class="fa-solid fa-circle-exclamation text-xs shrink-0"></i>{{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Survey Date --}}
                        <div class="space-y-1.5">
                            <label class="block text-sm font-semibold text-slate-700">
                                Survey Date <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                    <i class="fa-regular fa-calendar text-slate-400 text-sm"></i>
                                </div>
                                <input type="date" name="survey_date" value="{{ old('survey_date') }}" required
                                    class="w-full pl-10 pr-4 py-3 text-sm bg-slate-50 border {{ $errors->has('survey_date') ? 'border-red-400 bg-red-50' : 'border-slate-200' }} rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent focus:bg-white transition-all text-slate-800">
                            </div>
                            @error('survey_date')
                                <p class="flex items-center gap-1 text-red-500 text-xs mt-1">
                                    <i class="fa-solid fa-circle-exclamation text-xs shrink-0"></i>{{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Remarks --}}
                        <div class="sm:col-span-2 space-y-1.5">
                            <label class="block text-sm font-semibold text-slate-700">Remarks</label>
                            <div class="relative">
                                <div class="absolute top-3.5 left-3.5 pointer-events-none">
                                    <i class="fa-solid fa-pen-to-square text-slate-400 text-sm"></i>
                                </div>
                                <textarea name="remarks" rows="3" placeholder="Any additional notes or instructions..."
                                    class="w-full pl-10 pr-4 py-3 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent focus:bg-white transition-all placeholder-slate-400 text-slate-800 resize-none">{{ old('remarks') }}</textarea>
                            </div>
                        </div>

                        {{-- Collection Amount --}}
                        <div class="sm:col-span-2 space-y-1.5">
                            <label class="block text-sm font-semibold text-slate-700">Collection Amount (₹)</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                    <i class="fa-solid fa-money-bill text-slate-400 text-sm"></i>
                                </div>
                                <input type="number" step="0.01" min="0" name="collection_amount" value="{{ old('collection_amount') }}"
                                    placeholder="e.g. 15000.00"
                                    class="w-full pl-10 pr-4 py-3 text-sm bg-slate-50 border {{ $errors->has('collection_amount') ? 'border-red-400 bg-red-50' : 'border-slate-200' }} rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent focus:bg-white transition-all placeholder-slate-400 text-slate-800">
                            </div>
                            @error('collection_amount')
                                <p class="flex items-center gap-1 text-red-500 text-xs mt-1">
                                    <i class="fa-solid fa-circle-exclamation text-xs shrink-0"></i>{{ $message }}
                                </p>
                            @enderror
                        </div>

                    </div>
                </div>
            </div>

            {{-- ── Action Buttons ── --}}
            <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3 pb-8">
                <a href="{{ route('tickets.index') }}"
                    class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all text-sm font-medium shadow-sm">
                    <i class="fa-solid fa-xmark text-xs"></i>
                    Cancel
                </a>
                <button type="submit"
                    class="inline-flex items-center justify-center gap-2 px-8 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 active:bg-blue-800 transition-all text-sm font-semibold shadow-md hover:shadow-lg">
                    <i class="fa-solid fa-plus text-sm"></i>
                    Create Ticket
                </button>
            </div>

        </form>
    </div>
@endsection
