@extends('layouts.app')

@section('title', 'Edit Lead')
@section('page-title', 'Edit Lead: ' . $lead->name)

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 py-8 px-4 sm:px-6 lg:px-8" x-data="leadForm()">

        {{-- Header --}}
        <div class="max-w-5xl mx-auto mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2 text-sm text-slate-500 mb-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <a href="{{ route('leads.index') }}" class="hover:text-indigo-600 transition-colors">Leads</a>
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                        <a href="{{ route('leads.show', $lead) }}"
                            class="hover:text-indigo-600 transition-colors truncate max-w-[120px] sm:max-w-none">{{ $lead->name }}</a>
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                        <span class="text-slate-700 font-medium">Edit</span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">Edit Lead</h1>
                    <p class="text-slate-500 mt-1 text-sm">
                        <span
                            class="font-mono text-xs bg-indigo-50 text-indigo-600 px-2 py-0.5 rounded font-semibold">{{ $lead->lead_number }}</span>
                        <span class="ml-2">· Last updated {{ $lead->updated_at->format('d M Y') }}</span>
                    </p>
                </div>
                <a href="{{ route('leads.show', $lead) }}"
                    class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all text-sm font-medium shadow-sm self-start sm:self-auto">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Back to Lead
                </a>
            </div>
        </div>

        <form method="POST" action="{{ route('leads.update', $lead) }}" class="max-w-5xl mx-auto space-y-6">
            @csrf @method('PUT')

            {{-- Contact Information Card --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100 bg-gradient-to-r from-indigo-600 to-blue-600">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-base font-semibold text-white">Contact Information</h2>
                            <p class="text-indigo-200 text-xs mt-0.5">Basic details about the lead</p>
                        </div>
                    </div>
                </div>

                <div class="p-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                        {{-- Name --}}
                        <div class="space-y-1.5">
                            <label class="block text-sm font-semibold text-slate-700">
                                Full Name <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                </div>
                                <input type="text" name="name" value="{{ old('name', $lead->name) }}" required
                                    placeholder="e.g. Rahul Sharma"
                                    class="w-full pl-10 pr-4 py-3 text-sm bg-slate-50 border {{ $errors->has('name') ? 'border-red-400 bg-red-50' : 'border-slate-200' }} rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent focus:bg-white transition-all placeholder-slate-400 text-slate-800">
                            </div>
                            @error('name')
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

                        {{-- Mobile Number --}}
                        <div class="space-y-1.5">
                            <label class="block text-sm font-semibold text-slate-700">
                                Mobile Number <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                    </svg>
                                </div>
                                <input type="tel" name="mobile_number"
                                    value="{{ old('mobile_number', $lead->mobile_number) }}" required
                                    placeholder="e.g. +91 98765 43210"
                                    class="w-full pl-10 pr-4 py-3 text-sm bg-slate-50 border {{ $errors->has('mobile_number') ? 'border-red-400 bg-red-50' : 'border-slate-200' }} rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent focus:bg-white transition-all placeholder-slate-400 text-slate-800">
                            </div>
                            @error('mobile_number')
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

                        {{-- Alternate Mobile --}}
                        <div class="space-y-1.5">
                            <label class="block text-sm font-semibold text-slate-700">Alternate Mobile</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                    </svg>
                                </div>
                                <input type="tel" name="alternate_number"
                                    value="{{ old('alternate_number', $lead->alternate_number) }}"
                                    placeholder="e.g. +91 98765 43210"
                                    class="w-full pl-10 pr-4 py-3 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent focus:bg-white transition-all placeholder-slate-400 text-slate-800">
                            </div>
                        </div>

                        {{-- Email --}}
                        <div class="space-y-1.5">
                            <label class="block text-sm font-semibold text-slate-700">Email Address</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <input type="email" name="email" value="{{ old('email', $lead->email) }}"
                                    placeholder="e.g. name@example.com"
                                    class="w-full pl-10 pr-4 py-3 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent focus:bg-white transition-all placeholder-slate-400 text-slate-800">
                            </div>
                        </div>

                        {{-- Address --}}
                        <div class="sm:col-span-2 space-y-1.5">
                            <label class="block text-sm font-semibold text-slate-700">
                                Address <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute top-3.5 left-3.5 pointer-events-none">
                                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    </svg>
                                </div>
                                <textarea name="address" rows="3" required placeholder="Enter full address..."
                                    class="w-full pl-10 pr-4 py-3 text-sm bg-slate-50 border {{ $errors->has('address') ? 'border-red-400 bg-red-50' : 'border-slate-200' }} rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent focus:bg-white transition-all placeholder-slate-400 text-slate-800 resize-none">{{ old('address', $lead->address) }}</textarea>
                            </div>
                            @error('address')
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

                    </div>
                </div>
            </div>

            {{-- Lead Details Card --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100 bg-gradient-to-r from-violet-600 to-purple-600">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-base font-semibold text-white">Lead Details</h2>
                            <p class="text-violet-200 text-xs mt-0.5">Status, source, priority and assignment</p>
                        </div>
                    </div>
                </div>

                <div class="p-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                        {{-- Referral Source --}}
                        <div class="space-y-1.5">
                            <label class="block text-sm font-semibold text-slate-700">
                                Referral Source <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                                    </svg>
                                </div>
                                <select name="referral_source" required
                                    class="w-full pl-10 pr-10 py-3 text-sm bg-slate-50 border {{ $errors->has('referral_source') ? 'border-red-400 bg-red-50' : 'border-slate-200' }} rounded-xl focus:outline-none focus:ring-2 focus:ring-violet-500 focus:border-transparent focus:bg-white transition-all text-slate-800 appearance-none cursor-pointer">
                                    <option value="">Select source</option>
                                    <option value="reference"
                                        {{ old('referral_source', $lead->referral_source) == 'reference' ? 'selected' : '' }}>
                                        Reference</option>
                                    <option value="website"
                                        {{ old('referral_source', $lead->referral_source) == 'website' ? 'selected' : '' }}>
                                        Website</option>
                                    <option value="google_ads"
                                        {{ old('referral_source', $lead->referral_source) == 'google_ads' ? 'selected' : '' }}>
                                        Google Ads</option>
                                    <option value="facebook"
                                        {{ old('referral_source', $lead->referral_source) == 'facebook' ? 'selected' : '' }}>
                                        Facebook</option>
                                    <option value="instagram"
                                        {{ old('referral_source', $lead->referral_source) == 'instagram' ? 'selected' : '' }}>
                                        Instagram</option>
                                    <option value="walk_in"
                                        {{ old('referral_source', $lead->referral_source) == 'walk_in' ? 'selected' : '' }}>
                                        Walk-in</option>
                                    <option value="other"
                                        {{ old('referral_source', $lead->referral_source) == 'other' ? 'selected' : '' }}>
                                        Other</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none">
                                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7" />
                                    </svg>
                                </div>
                            </div>
                            @error('referral_source')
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
                            <label class="block text-sm font-semibold text-slate-700">
                                Status <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <select name="status" required
                                    class="w-full pl-10 pr-10 py-3 text-sm bg-slate-50 border {{ $errors->has('status') ? 'border-red-400 bg-red-50' : 'border-slate-200' }} rounded-xl focus:outline-none focus:ring-2 focus:ring-violet-500 focus:border-transparent focus:bg-white transition-all text-slate-800 appearance-none cursor-pointer">
                                    <option value="new"
                                        {{ old('status', $lead->status) == 'new' ? 'selected' : '' }}>New</option>
                                    <option value="contacted"
                                        {{ old('status', $lead->status) == 'contacted' ? 'selected' : '' }}>Contacted
                                    </option>
                                    <option value="followup"
                                        {{ old('status', $lead->status) == 'followup' ? 'selected' : '' }}>Follow-up
                                    </option>
                                    <option
                                        value="interested"{{ old('status', $lead->status) == 'interested' ? 'selected' : '' }}>
                                        Interested</option>
                                    <option value="finalized"
                                        {{ old('status', $lead->status) == 'finalized' ? 'selected' : '' }}>Finalized
                                    </option>
                                    <option value="converted"
                                        {{ old('status', $lead->status) == 'converted' ? 'selected' : '' }}>Converted
                                    </option>
                                    <option value="closed"
                                        {{ old('status', $lead->status) == 'closed' ? 'selected' : '' }}>Closed</option>
                                    <option value="cancelled"
                                        {{ old('status', $lead->status) == 'cancelled' ? 'selected' : '' }}>Cancelled
                                    </option>
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none">
                                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7" />
                                    </svg>
                                </div>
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

                        {{-- Priority --}}
                        <div class="space-y-1.5">
                            <label class="block text-sm font-semibold text-slate-700">
                                Priority <span class="text-red-500">*</span>
                            </label>
                            <input type="hidden" name="priority" id="priority_value"
                                value="{{ old('priority', $lead->priority) }}" required>
                            <div class="flex gap-2">
                                @php $currentPriority = old('priority', $lead->priority); @endphp
                                <button type="button" data-value="low" onclick="setPriority(this)"
                                    class="priority-btn flex-1 flex items-center justify-center gap-2 px-3 py-3 text-sm font-semibold rounded-xl border-2 transition-all
                                    {{ $currentPriority == 'low' ? 'border-emerald-500 bg-emerald-50 text-emerald-700' : 'border-slate-200 bg-slate-50 text-slate-500 hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-600' }}">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Low
                                </button>
                                <button type="button" data-value="medium" onclick="setPriority(this)"
                                    class="priority-btn flex-1 flex items-center justify-center gap-2 px-3 py-3 text-sm font-semibold rounded-xl border-2 transition-all
                                    {{ $currentPriority == 'medium' ? 'border-amber-500 bg-amber-50 text-amber-700' : 'border-slate-200 bg-slate-50 text-slate-500 hover:border-amber-300 hover:bg-amber-50 hover:text-amber-600' }}">
                                    <span class="w-2 h-2 rounded-full bg-amber-500"></span> Medium
                                </button>
                                <button type="button" data-value="high" onclick="setPriority(this)"
                                    class="priority-btn flex-1 flex items-center justify-center gap-2 px-3 py-3 text-sm font-semibold rounded-xl border-2 transition-all
                                    {{ $currentPriority == 'high' ? 'border-red-500 bg-red-50 text-red-700' : 'border-slate-200 bg-slate-50 text-slate-500 hover:border-red-300 hover:bg-red-50 hover:text-red-600' }}">
                                    <span class="w-2 h-2 rounded-full bg-red-500"></span> High
                                </button>
                            </div>
                            @error('priority')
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

                        {{-- Branch (Super Admin Only) --}}
                        @if (auth()->user()->isSuperAdmin())
                            <div class="space-y-1.5">
                                <label class="block text-sm font-semibold text-slate-700">
                                    Branch <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                        </svg>
                                    </div>
                                    <select name="branch_id" x-model="branchId" @change="loadEmployees()" required
                                        class="w-full pl-10 pr-10 py-3 text-sm bg-slate-50 border {{ $errors->has('branch_id') ? 'border-red-400 bg-red-50' : 'border-slate-200' }} rounded-xl focus:outline-none focus:ring-2 focus:ring-violet-500 focus:border-transparent focus:bg-white transition-all text-slate-800 appearance-none cursor-pointer">
                                        <option value="">Select branch</option>
                                        @foreach ($branches as $branch)
                                            <option value="{{ $branch->id }}"
                                                {{ old('branch_id', $lead->branch_id) == $branch->id ? 'selected' : '' }}>
                                                {{ $branch->name }}</option>
                                        @endforeach
                                    </select>
                                    <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none">
                                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </div>
                                </div>
                                @error('branch_id')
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
                        @endif

                        {{-- Assigned Employee --}}
                        {{-- <div class="space-y-1.5">
                            <label class="block text-sm font-semibold text-slate-700">Assigned Employee</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <select name="assigned_employee_id" x-model="selectedEmployeeId"
                                    class="w-full pl-10 pr-10 py-3 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-violet-500 focus:border-transparent focus:bg-white transition-all text-slate-800 appearance-none cursor-pointer">
                                    <option value="">-- Not Assigned --</option>
                                    <template x-for="employee in employees" :key="employee.id">
                                        <option :value="employee.id" x-text="employee.name"
                                            :selected="employee.id == selectedEmployeeId">
                                        </option>
                                    </template>
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none">
                                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7" />
                                    </svg>
                                </div>
                            </div>
                        </div> --}}

                        {{-- Notes --}}
                        <div class="sm:col-span-2 space-y-1.5">
                            <label class="block text-sm font-semibold text-slate-700">Notes</label>
                            <div class="relative">
                                <div class="absolute top-3.5 left-3.5 pointer-events-none">
                                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </div>
                                <textarea name="notes" rows="3" placeholder="Any additional notes or context..."
                                    class="w-full pl-10 pr-4 py-3 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-violet-500 focus:border-transparent focus:bg-white transition-all placeholder-slate-400 text-slate-800 resize-none">{{ old('notes', $lead->notes) }}</textarea>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3 pb-8">
                <a href="{{ route('leads.show', $lead) }}"
                    class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all text-sm font-medium shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    Cancel
                </a>
                <button type="submit"
                    class="inline-flex items-center justify-center gap-2 px-8 py-3 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 active:bg-indigo-800 transition-all text-sm font-semibold shadow-md hover:shadow-lg">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Update Lead
                </button>
            </div>

        </form>
    </div>

    <script>
        function setPriority(btn) {
            const value = btn.dataset.value;
            document.getElementById('priority_value').value = value;

            document.querySelectorAll('.priority-btn').forEach(b => {
                b.classList.remove('border-emerald-500', 'bg-emerald-50', 'text-emerald-700',
                    'border-amber-500', 'bg-amber-50', 'text-amber-700',
                    'border-red-500', 'bg-red-50', 'text-red-700');
                b.classList.add('border-slate-200', 'bg-slate-50', 'text-slate-500');
            });

            const colorMap = {
                low: 'emerald',
                medium: 'amber',
                high: 'red'
            };
            const c = colorMap[value];
            btn.classList.remove('border-slate-200', 'bg-slate-50', 'text-slate-500');
            btn.classList.add(`border-${c}-500`, `bg-${c}-50`, `text-${c}-700`);
        }

        document.addEventListener('DOMContentLoaded', function() {
            const val = document.getElementById('priority_value').value;
            if (val) {
                const btn = document.querySelector(`.priority-btn[data-value="${val}"]`);
                if (btn) setPriority(btn);
            }
        });

        // Alpine.js component for lead form
        document.addEventListener('alpine:init', () => {
            Alpine.data('leadForm', () => ({
                branchId: '{{ old('branch_id', $lead->branch_id) }}',
                selectedEmployeeId: '{{ old('assigned_employee_id', $lead->assigned_employee_id) }}',
                employees: @json($employees),
                
                async loadEmployees() {
                    if (!this.branchId) {
                        this.employees = @json($employees);
                        this.selectedEmployeeId = '';
                        return;
                    }
                    
                    try {
                        const response = await fetch(`/api/branches/${this.branchId}/employees`);
                        const data = await response.json();
                        this.employees = data;
                        this.selectedEmployeeId = '';
                    } catch (error) {
                        console.error('Error loading employees:', error);
                    }
                },
                
                init() {
                    if (this.branchId) {
                        this.loadEmployees();
                    }
                }
            }));
        });
    </script>
@endsection
