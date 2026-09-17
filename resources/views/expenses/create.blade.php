@extends('layouts.app')

@section('title', 'Create Expense')
@section('page-title', 'Create New Expense')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 py-8 px-4 sm:px-6 lg:px-8">

        {{-- Header --}}
        <div class="max-w-5xl mx-auto mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2 text-sm text-slate-500 mb-1">
                        <i class="fa-solid fa-receipt w-4"></i>
                        <a href="{{ route('expenses.index') }}" class="hover:text-indigo-600 transition-colors">Expenses</a>
                        <i class="fa-solid fa-chevron-right text-xs"></i>
                        <span class="text-slate-700 font-medium">Create New</span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">Create New Expense</h1>
                    <p class="text-slate-500 mt-1 text-sm sm:text-base">Fill in the details below to log a new expense.</p>
                </div>
                <a href="{{ route('expenses.index') }}"
                    class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all text-sm font-medium shadow-sm self-start sm:self-auto">
                    <i class="fa-solid fa-arrow-left"></i>
                    Back to Expenses
                </a>
            </div>
        </div>

        <form method="POST" action="{{ route('expenses.store') }}" class="max-w-5xl mx-auto space-y-6">
            @csrf

            {{-- Expense Details Card --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100 bg-gradient-to-r from-indigo-600 to-blue-600">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-receipt text-white"></i>
                        </div>
                        <div>
                            <h2 class="text-base font-semibold text-white">Expense Details</h2>
                            <p class="text-indigo-200 text-xs mt-0.5">Core information about the expense</p>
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
                                <select name="branch_id" required {{ !Auth::user()->isSuperAdmin() ? 'disabled' : '' }}
                                    class="w-full pl-10 pr-10 py-3 text-sm bg-slate-50 border {{ $errors->has('branch_id') ? 'border-red-400 bg-red-50' : 'border-slate-200' }} rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent focus:bg-white transition-all text-slate-800 appearance-none cursor-pointer disabled:bg-slate-100 disabled:text-slate-500 disabled:cursor-not-allowed">
                                    <option value="">Select Branch</option>
                                    @foreach ($branches as $branch)
                                        <option value="{{ $branch->id }}"
                                            {{ old('branch_id', !Auth::user()->isSuperAdmin() ? Auth::user()->branch_id : '') == $branch->id ? 'selected' : '' }}>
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
                                    <i class="fa-solid fa-circle-exclamation text-xs"></i>{{ $message }}
                                </p>
                            @enderror
                            @if (!Auth::user()->isSuperAdmin())
                                <input type="hidden" name="branch_id"
                                    value="{{ old('branch_id', Auth::user()->branch_id) }}">
                            @endif
                        </div>

                        {{-- Type --}}
                        <div class="space-y-1.5">
                            <label class="block text-sm font-semibold text-slate-700">
                                Type <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                    <i class="fa-solid fa-tags text-slate-400 text-sm"></i>
                                </div>
                                <select name="type" required
                                    class="w-full pl-10 pr-10 py-3 text-sm bg-slate-50 border {{ $errors->has('type') ? 'border-red-400 bg-red-50' : 'border-slate-200' }} rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent focus:bg-white transition-all text-slate-800 appearance-none cursor-pointer">
                                    <option value="">Select Type</option>
                                    @foreach (['travel', 'fuel', 'food', 'water', 'equipment', 'office', 'miscellaneous'] as $type)
                                        <option value="{{ $type }}" {{ old('type') == $type ? 'selected' : '' }}>
                                            {{ ucfirst($type) }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none">
                                    <i class="fa-solid fa-chevron-down text-slate-400 text-xs"></i>
                                </div>
                            </div>
                            @error('type')
                                <p class="flex items-center gap-1 text-red-500 text-xs mt-1">
                                    <i class="fa-solid fa-circle-exclamation text-xs"></i>{{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Amount --}}
                        <div class="space-y-1.5">
                            <label class="block text-sm font-semibold text-slate-700">
                                Amount (₹) <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                    <i class="fa-solid fa-indian-rupee-sign text-slate-400 text-sm"></i>
                                </div>
                                <input type="number" name="amount" value="{{ old('amount') }}" step="0.01"
                                    min="0" required placeholder="0.00"
                                    class="w-full pl-10 pr-4 py-3 text-sm bg-slate-50 border {{ $errors->has('amount') ? 'border-red-400 bg-red-50' : 'border-slate-200' }} rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent focus:bg-white transition-all placeholder-slate-400 text-slate-800">
                            </div>
                            @error('amount')
                                <p class="flex items-center gap-1 text-red-500 text-xs mt-1">
                                    <i class="fa-solid fa-circle-exclamation text-xs"></i>{{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Date --}}
                        <div class="space-y-1.5">
                            <label class="block text-sm font-semibold text-slate-700">
                                Date <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                    <i class="fa-solid fa-calendar-days text-slate-400 text-sm"></i>
                                </div>
                                <input type="date" name="date" value="{{ old('date', date('Y-m-d')) }}" required
                                    class="w-full pl-10 pr-4 py-3 text-sm bg-slate-50 border {{ $errors->has('date') ? 'border-red-400 bg-red-50' : 'border-slate-200' }} rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent focus:bg-white transition-all text-slate-800">
                            </div>
                            @error('date')
                                <p class="flex items-center gap-1 text-red-500 text-xs mt-1">
                                    <i class="fa-solid fa-circle-exclamation text-xs"></i>{{ $message }}
                                </p>
                            @enderror
                        </div>

                    </div>
                </div>
            </div>

            {{-- Linking Card --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100 bg-gradient-to-r from-violet-600 to-purple-600">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-link text-white"></i>
                        </div>
                        <div>
                            <h2 class="text-base font-semibold text-white">Linking &amp; Notes</h2>
                            <p class="text-violet-200 text-xs mt-0.5">Optional employee, ticket and notes</p>
                        </div>
                    </div>
                </div>

                <div class="p-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                        {{-- Employee --}}
                        <div class="space-y-1.5">
                            <label class="block text-sm font-semibold text-slate-700">Employee</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                    <i class="fa-solid fa-user text-slate-400 text-sm"></i>
                                </div>
                                <select name="employee_id"
                                    class="w-full pl-10 pr-10 py-3 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-violet-500 focus:border-transparent focus:bg-white transition-all text-slate-800 appearance-none cursor-pointer">
                                    <option value="">— None —</option>
                                    @foreach ($employees as $employee)
                                        <option value="{{ $employee->id }}"
                                            {{ old('employee_id') == $employee->id ? 'selected' : '' }}>
                                            {{ $employee->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none">
                                    <i class="fa-solid fa-chevron-down text-slate-400 text-xs"></i>
                                </div>
                            </div>
                        </div>

                        {{-- Ticket --}}
                        <div class="space-y-1.5">
                            <label class="block text-sm font-semibold text-slate-700">Linked Ticket</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                    <i class="fa-solid fa-ticket text-slate-400 text-sm"></i>
                                </div>
                                <select name="ticket_id"
                                    class="w-full pl-10 pr-10 py-3 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-violet-500 focus:border-transparent focus:bg-white transition-all text-slate-800 appearance-none cursor-pointer">
                                    <option value="">— No ticket —</option>
                                    @foreach ($tickets as $ticket)
                                        <option value="{{ $ticket->id }}"
                                            {{ old('ticket_id', $selectedTicket->id ?? '') == $ticket->id ? 'selected' : '' }}>
                                            {{ $ticket->ticket_number }} — {{ $ticket->lead->name ?? '' }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none">
                                    <i class="fa-solid fa-chevron-down text-slate-400 text-xs"></i>
                                </div>
                            </div>
                            <p class="flex items-center gap-1 text-xs text-slate-400 mt-1">
                                <i class="fa-solid fa-circle-info"></i>
                                Notes are required if no ticket is selected
                            </p>
                        </div>

                        {{-- Notes --}}
                        <div class="sm:col-span-2 space-y-1.5">
                            <label class="block text-sm font-semibold text-slate-700">Notes</label>
                            <div class="relative">
                                <div class="absolute top-3.5 left-3.5 pointer-events-none">
                                    <i class="fa-solid fa-pen-to-square text-slate-400 text-sm"></i>
                                </div>
                                <textarea name="notes" rows="3" placeholder="Add any relevant details about this expense..."
                                    class="w-full pl-10 pr-4 py-3 text-sm bg-slate-50 border {{ $errors->has('notes') ? 'border-red-400 bg-red-50' : 'border-slate-200' }} rounded-xl focus:outline-none focus:ring-2 focus:ring-violet-500 focus:border-transparent focus:bg-white transition-all placeholder-slate-400 text-slate-800 resize-none">{{ old('notes') }}</textarea>
                            </div>
                            @error('notes')
                                <p class="flex items-center gap-1 text-red-500 text-xs mt-1">
                                    <i class="fa-solid fa-circle-exclamation text-xs"></i>{{ $message }}
                                </p>
                            @enderror
                        </div>

                    </div>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3 pb-8">
                <a href="{{ route('expenses.index') }}"
                    class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all text-sm font-medium shadow-sm">
                    <i class="fa-solid fa-xmark"></i>
                    Cancel
                </a>
                <button type="submit"
                    class="inline-flex items-center justify-center gap-2 px-8 py-3 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 active:bg-indigo-800 transition-all text-sm font-semibold shadow-md hover:shadow-lg">
                    <i class="fa-solid fa-plus"></i>
                    Create Expense
                </button>
            </div>

        </form>
    </div>
@endsection
