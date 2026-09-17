@extends('layouts.app')

@section('title', 'Create Employee')
@section('page-title', 'Create New Employee')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 py-8 px-4 sm:px-6 lg:px-8">

    {{-- Header --}}
    <div class="max-w-5xl mx-auto mb-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 text-sm text-slate-500 mb-1">
                    <i class="fa-solid fa-users w-4"></i>
                    <a href="{{ route('employees.index') }}" class="hover:text-indigo-600 transition-colors">Employees</a>
                    <i class="fa-solid fa-chevron-right text-xs"></i>
                    <span class="text-slate-700 font-medium">Create New</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">Create New Employee</h1>
                <p class="text-slate-500 mt-1 text-sm sm:text-base">Fill in the details below to add a new employee.</p>
            </div>
            <a href="{{ route('employees.index') }}"
                class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all text-sm font-medium shadow-sm self-start sm:self-auto">
                <i class="fa-solid fa-arrow-left"></i>
                Back to Employees
            </a>
        </div>
    </div>

    <form method="POST" action="{{ route('employees.store') }}" class="max-w-5xl mx-auto space-y-6">
        @csrf

        {{-- Personal Information Card --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-100 bg-gradient-to-r from-indigo-600 to-blue-600">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-id-card text-white"></i>
                    </div>
                    <div>
                        <h2 class="text-base font-semibold text-white">Personal Information</h2>
                        <p class="text-indigo-200 text-xs mt-0.5">Basic identity and contact details</p>
                    </div>
                </div>
            </div>

            <div class="p-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                    {{-- Employee Code --}}
                    <div class="space-y-1.5">
                        <label class="block text-sm font-semibold text-slate-700">
                            Employee Code <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <i class="fa-solid fa-hashtag text-slate-400 text-sm"></i>
                            </div>
                            <input type="text" name="employee_code" value="{{ old('employee_code') }}" required
                                placeholder="e.g. EMP-0042"
                                class="w-full pl-10 pr-4 py-3 text-sm bg-slate-50 border {{ $errors->has('employee_code') ? 'border-red-400 bg-red-50' : 'border-slate-200' }} rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent focus:bg-white transition-all placeholder-slate-400 text-slate-800">
                        </div>
                        @error('employee_code')
                        <p class="flex items-center gap-1 text-red-500 text-xs mt-1">
                            <i class="fa-solid fa-circle-exclamation text-xs"></i>
                            {{ $message }}
                        </p>
                        @enderror
                    </div>

                    {{-- Name --}}
                    <div class="space-y-1.5">
                        <label class="block text-sm font-semibold text-slate-700">
                            Full Name <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <i class="fa-solid fa-user text-slate-400 text-sm"></i>
                            </div>
                            <input type="text" name="name" value="{{ old('name') }}" required
                                placeholder="e.g. Rahul Sharma"
                                class="w-full pl-10 pr-4 py-3 text-sm bg-slate-50 border {{ $errors->has('name') ? 'border-red-400 bg-red-50' : 'border-slate-200' }} rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent focus:bg-white transition-all placeholder-slate-400 text-slate-800">
                        </div>
                        @error('name')
                        <p class="flex items-center gap-1 text-red-500 text-xs mt-1">
                            <i class="fa-solid fa-circle-exclamation text-xs"></i>
                            {{ $message }}
                        </p>
                        @enderror
                    </div>

                    {{-- Mobile --}}
                    <div class="space-y-1.5">
                        <label class="block text-sm font-semibold text-slate-700">
                            Mobile Number <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <i class="fa-solid fa-phone text-slate-400 text-sm"></i>
                            </div>
                            <input type="tel" name="mobile" value="{{ old('mobile') }}" required
                                placeholder="e.g. +91 98765 43210"
                                class="w-full pl-10 pr-4 py-3 text-sm bg-slate-50 border {{ $errors->has('mobile') ? 'border-red-400 bg-red-50' : 'border-slate-200' }} rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent focus:bg-white transition-all placeholder-slate-400 text-slate-800">
                        </div>
                        @error('mobile')
                        <p class="flex items-center gap-1 text-red-500 text-xs mt-1">
                            <i class="fa-solid fa-circle-exclamation text-xs"></i>
                            {{ $message }}
                        </p>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div class="space-y-1.5">
                        <label class="block text-sm font-semibold text-slate-700">
                            Email Address <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <i class="fa-solid fa-envelope text-slate-400 text-sm"></i>
                            </div>
                            <input type="email" name="email" value="{{ old('email') }}" required
                                placeholder="e.g. name@example.com"
                                class="w-full pl-10 pr-4 py-3 text-sm bg-slate-50 border {{ $errors->has('email') ? 'border-red-400 bg-red-50' : 'border-slate-200' }} rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent focus:bg-white transition-all placeholder-slate-400 text-slate-800">
                        </div>
                        @error('email')
                        <p class="flex items-center gap-1 text-red-500 text-xs mt-1">
                            <i class="fa-solid fa-circle-exclamation text-xs"></i>
                            {{ $message }}
                        </p>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div class="space-y-1.5">
                        <label class="block text-sm font-semibold text-slate-700">
                            Password <span class="text-red-500">*</span>
                        </label>

                        <div class="relative">
                            {{-- Left Icon --}}
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <i class="fa-solid fa-lock text-slate-400 text-sm"></i>
                            </div>

                            {{-- Password Input --}}
                            <input
                                type="password"
                                id="password"
                                name="password"
                                required
                                placeholder="Enter a secure password"
                                class="w-full pl-10 pr-12 py-3 text-sm bg-slate-50 border {{ $errors->has('password') ? 'border-red-400 bg-red-50' : 'border-slate-200' }} rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent focus:bg-white transition-all placeholder-slate-400 text-slate-800">

                            {{-- Eye Icon --}}
                            <button
                                type="button"
                                onclick="togglePassword()"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600">
                                <i id="passwordIcon" class="fa-solid fa-eye"></i>
                            </button>
                        </div>

                        @error('password')
                        <p class="flex items-center gap-1 text-red-500 text-xs mt-1">
                            <i class="fa-solid fa-circle-exclamation text-xs"></i>
                            {{ $message }}
                        </p>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        {{-- Employment Details Card --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-100 bg-gradient-to-r from-violet-600 to-purple-600">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-briefcase text-white"></i>
                    </div>
                    <div>
                        <h2 class="text-base font-semibold text-white">Employment Details</h2>
                        <p class="text-violet-200 text-xs mt-0.5">Branch, role and joining information</p>
                    </div>
                </div>
            </div>

            <div class="p-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                    {{-- Branch --}}
                    <div class="space-y-1.5">
                        <label class="block text-sm font-semibold text-slate-700">
                            Branch <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <i class="fa-solid fa-building text-slate-400 text-sm"></i>
                            </div>
                            <select name="branch_id" required
                                class="w-full pl-10 pr-10 py-3 text-sm bg-slate-50 border {{ $errors->has('branch_id') ? 'border-red-400 bg-red-50' : 'border-slate-200' }} rounded-xl focus:outline-none focus:ring-2 focus:ring-violet-500 focus:border-transparent focus:bg-white transition-all text-slate-800 appearance-none cursor-pointer">
                                <option value="">Select Branch</option>
                                @foreach ($branches as $branch)
                                <option value="{{ $branch->id }}" {{ old('branch_id') == $branch->id ? 'selected' : '' }}>
                                    {{ $branch->name }}
                                </option>
                                @endforeach
                            </select>
                            <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none">
                                <i class="fa-solid fa-chevron-down text-slate-400 text-xs"></i>
                            </div>
                        </div>
                        @error('branch_id')
                        <p class="flex items-center gap-1 text-red-500 text-xs mt-1">
                            <i class="fa-solid fa-circle-exclamation text-xs"></i>
                            {{ $message }}
                        </p>
                        @enderror
                    </div>

                    {{-- Designation --}}
                    <div class="space-y-1.5">
                        <label class="block text-sm font-semibold text-slate-700">
                            Designation <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <i class="fa-solid fa-user-tie text-slate-400 text-sm"></i>
                            </div>
                            <input type="text" name="designation" value="{{ old('designation') }}" required
                                placeholder="e.g. Senior Survey Technician"
                                class="w-full pl-10 pr-4 py-3 text-sm bg-slate-50 border {{ $errors->has('designation') ? 'border-red-400 bg-red-50' : 'border-slate-200' }} rounded-xl focus:outline-none focus:ring-2 focus:ring-violet-500 focus:border-transparent focus:bg-white transition-all placeholder-slate-400 text-slate-800">
                        </div>
                        @error('designation')
                        <p class="flex items-center gap-1 text-red-500 text-xs mt-1">
                            <i class="fa-solid fa-circle-exclamation text-xs"></i>
                            {{ $message }}
                        </p>
                        @enderror
                    </div>

                    {{-- Joining Date --}}
                    <div class="space-y-1.5">
                        <label class="block text-sm font-semibold text-slate-700">
                            Joining Date <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <i class="fa-solid fa-calendar-days text-slate-400 text-sm"></i>
                            </div>
                            <input type="date" name="joining_date" value="{{ old('joining_date') }}" required
                                class="w-full pl-10 pr-4 py-3 text-sm bg-slate-50 border {{ $errors->has('joining_date') ? 'border-red-400 bg-red-50' : 'border-slate-200' }} rounded-xl focus:outline-none focus:ring-2 focus:ring-violet-500 focus:border-transparent focus:bg-white transition-all text-slate-800">
                        </div>
                        @error('joining_date')
                        <p class="flex items-center gap-1 text-red-500 text-xs mt-1">
                            <i class="fa-solid fa-circle-exclamation text-xs"></i>
                            {{ $message }}
                        </p>
                        @enderror
                    </div>

                    {{-- Status --}}
                    <div class="space-y-1.5">
                        <label class="block text-sm font-semibold text-slate-700">
                            Status <span class="text-red-500">*</span>
                        </label>
                        <input type="hidden" name="status" id="status_value" value="{{ old('status', 'active') }}" required>
                        <div class="flex gap-2">
                            <button type="button" data-value="active" onclick="setStatus(this)"
                                class="status-btn flex-1 flex items-center justify-center gap-2 px-3 py-3 text-sm font-semibold rounded-xl border-2 transition-all
                                    {{ old('status', 'active') == 'active' ? 'border-emerald-500 bg-emerald-50 text-emerald-700' : 'border-slate-200 bg-slate-50 text-slate-500 hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-600' }}">
                                <i class="fa-solid fa-circle-check"></i> Active
                            </button>
                            <button type="button" data-value="inactive" onclick="setStatus(this)"
                                class="status-btn flex-1 flex items-center justify-center gap-2 px-3 py-3 text-sm font-semibold rounded-xl border-2 transition-all
                                    {{ old('status') == 'inactive' ? 'border-red-500 bg-red-50 text-red-700' : 'border-slate-200 bg-slate-50 text-slate-500 hover:border-red-300 hover:bg-red-50 hover:text-red-600' }}">
                                <i class="fa-solid fa-circle-xmark"></i> Inactive
                            </button>
                        </div>
                        @error('status')
                        <p class="flex items-center gap-1 text-red-500 text-xs mt-1">
                            <i class="fa-solid fa-circle-exclamation text-xs"></i>
                            {{ $message }}
                        </p>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        {{-- Action Buttons --}}
        <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3 pb-8">
            <a href="{{ route('employees.index') }}"
                class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all text-sm font-medium shadow-sm">
                <i class="fa-solid fa-xmark"></i>
                Cancel
            </a>
            <button type="submit"
                class="inline-flex items-center justify-center gap-2 px-8 py-3 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 active:bg-indigo-800 transition-all text-sm font-semibold shadow-md hover:shadow-lg">
                <i class="fa-solid fa-plus"></i>
                Create Employee
            </button>
        </div>

    </form>
</div>

<script>
    function setStatus(btn) {
        const value = btn.dataset.value;
        document.getElementById('status_value').value = value;

        document.querySelectorAll('.status-btn').forEach(b => {
            b.classList.remove('border-emerald-500', 'bg-emerald-50', 'text-emerald-700',
                'border-red-500', 'bg-red-50', 'text-red-700');
            b.classList.add('border-slate-200', 'bg-slate-50', 'text-slate-500');
        });

        const colorMap = {
            active: 'emerald',
            inactive: 'red'
        };
        const c = colorMap[value];
        btn.classList.remove('border-slate-200', 'bg-slate-50', 'text-slate-500');
        btn.classList.add(`border-${c}-500`, `bg-${c}-50`, `text-${c}-700`);
    }

    document.addEventListener('DOMContentLoaded', function() {
        const val = document.getElementById('status_value').value;
        if (val) {
            const btn = document.querySelector(`.status-btn[data-value="${val}"]`);
            if (btn) setStatus(btn);
        }
    });


    function togglePassword() {
        const password = document.getElementById('password');
        const icon = document.getElementById('passwordIcon');

        if (password.type === 'password') {
            password.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            password.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
</script>
@endsection