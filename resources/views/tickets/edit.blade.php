@extends('layouts.app')

@section('title', 'Edit Ticket')
@section('page-title', 'Edit Ticket: ' . $ticket->ticket_number)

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
                        <a href="{{ route('tickets.show', $ticket) }}"
                            class="hover:text-blue-600 transition-colors">{{ $ticket->ticket_number }}</a>
                        <i class="fa-solid fa-chevron-right text-slate-300 text-xs"></i>
                        <span class="text-slate-700 font-medium">Edit</span>
                    </div>
                    <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Edit Ticket</h1>
                    <p class="text-slate-500 mt-1 text-sm">Update the details for ticket <span
                            class="font-semibold text-slate-700">{{ $ticket->ticket_number }}</span>.</p>
                </div>
                <a href="{{ route('tickets.show', $ticket) }}"
                    class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all text-sm font-medium shadow-sm self-start sm:self-auto">
                    <i class="fa-solid fa-arrow-left text-xs"></i>
                    Back to Ticket
                </a>
            </div>
        </div>

        <form method="POST" action="{{ route('tickets.update', $ticket) }}" class="max-w-5xl mx-auto space-y-6">
            @csrf
            @method('PUT')

            {{-- ── Ticket Information Card ── --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100 bg-gradient-to-r from-blue-600 to-indigo-600">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-ticket text-white text-base"></i>
                        </div>
                        <div>
                            <h2 class="text-base font-semibold text-white">Ticket Information</h2>
                            <p class="text-blue-200 text-xs mt-0.5">Update assignment and schedule</p>
                        </div>
                    </div>
                </div>

                <div class="p-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                        {{-- Lead (read-only) --}}
                        <div class="space-y-1.5">
                            <label class="block text-sm font-semibold text-slate-700">Lead</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                    <i class="fa-solid fa-user text-slate-300 text-sm"></i>
                                </div>
                                <input type="text" disabled
                                    value="{{ $ticket->lead->lead_number }} – {{ $ticket->lead->name }}"
                                    class="w-full pl-10 pr-4 py-3 text-sm bg-slate-100 border border-slate-200 rounded-xl text-slate-500 cursor-not-allowed">
                            </div>
                            <p class="text-xs text-slate-400 flex items-center gap-1">
                                <i class="fa-solid fa-lock text-[10px]"></i>Lead cannot be changed after creation.
                            </p>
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
                                    class="w-full pl-10 pr-10 py-3 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent focus:bg-white transition-all text-slate-800 appearance-none cursor-pointer">
                                    @foreach ($employees as $employee)
                                        <option value="{{ $employee->id }}"
                                            {{ old('assigned_employee_id', $ticket->assigned_employee_id) == $employee->id ? 'selected' : '' }}>
                                            {{ $employee->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none">
                                    <i class="fa-solid fa-chevron-down text-slate-400 text-xs"></i>
                                </div>
                            </div>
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
                                <input type="text" name="survey_location"
                                    value="{{ old('survey_location', $ticket->survey_location) }}" required
                                    placeholder="e.g. Pune, Maharashtra"
                                    class="w-full pl-10 pr-4 py-3 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent focus:bg-white transition-all placeholder-slate-400 text-slate-800">
                            </div>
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
                                <input type="date" name="survey_date"
                                    value="{{ old('survey_date', $ticket->survey_date->format('Y-m-d')) }}" required
                                    class="w-full pl-10 pr-4 py-3 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent focus:bg-white transition-all text-slate-800">
                            </div>
                        </div>

                        {{-- Collection Amount (expected) --}}
                        <div class="space-y-1.5">
                            <label class="block text-sm font-semibold text-slate-700">Collection Amount</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                    <i class="fa-solid fa-coins text-slate-400 text-sm"></i>
                                </div>
                                @if(auth()->user()->isSuperAdmin() || auth()->user()->isBranchAdmin())
                                    <input type="number" name="collection_amount" step="0.01"
                                        value="{{ old('collection_amount', $ticket->collection_amount) }}"
                                        class="w-full pl-10 pr-4 py-3 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent focus:bg-white transition-all placeholder-slate-400 text-slate-800">
                                @else
                                    <input type="text" disabled
                                        value="{{ number_format($ticket->collection_amount ?? 0, 2) }}"
                                        class="w-full pl-10 pr-4 py-3 text-sm bg-slate-100 border border-slate-200 rounded-xl text-slate-500 cursor-not-allowed">
                                @endif
                            </div>
                            <p class="text-xs text-slate-400">This is the expected collection amount for the ticket.</p>
                        </div>

                        {{-- Remarks --}}
                        <div class="sm:col-span-2 space-y-1.5">
                            <label class="block text-sm font-semibold text-slate-700">Remarks</label>
                            <div class="relative">
                                <div class="absolute top-3.5 left-3.5 pointer-events-none">
                                    <i class="fa-solid fa-pen-to-square text-slate-400 text-sm"></i>
                                </div>
                                <textarea name="remarks" rows="3" placeholder="Any additional notes..."
                                    class="w-full pl-10 pr-4 py-3 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent focus:bg-white transition-all placeholder-slate-400 text-slate-800 resize-none">{{ old('remarks', $ticket->remarks) }}</textarea>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            {{-- ── Status & Progress Card ── --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-100 bg-gradient-to-r from-violet-600 to-purple-600">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-chart-line text-white text-base"></i>
                        </div>
                        <div>
                            <h2 class="text-base font-semibold text-white">Status & Progress</h2>
                            <p class="text-violet-200 text-xs mt-0.5">Current ticket state and completion</p>
                        </div>
                    </div>
                </div>

                <div class="p-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                        {{-- Status --}}
                        <div class="space-y-1.5">
                            <label class="block text-sm font-semibold text-slate-700">
                                Status <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                    <i class="fa-solid fa-circle-half-stroke text-slate-400 text-sm"></i>
                                </div>
                                <select name="status" required
                                    class="w-full pl-10 pr-10 py-3 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-violet-500 focus:border-transparent focus:bg-white transition-all text-slate-800 appearance-none cursor-pointer">
                                    @foreach ([
            'assigned' => 'Assigned',
            'in_progress' => 'In Progress',
            'survey_running' => 'Survey Running',
            'verification' => 'Verification',
            'ready_for_closure' => 'Ready for Closure',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled',
        ] as $val => $label)
                                        <option value="{{ $val }}"
                                            {{ old('status', $ticket->status) == $val ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none">
                                    <i class="fa-solid fa-chevron-down text-slate-400 text-xs"></i>
                                </div>
                            </div>
                        </div>

                        {{-- Progress --}}
                        <div class="space-y-1.5">
                            <label class="block text-sm font-semibold text-slate-700">
                                Progress (%) <span id="progress-display"
                                    class="text-violet-600 font-bold ml-1">{{ old('progress_percentage', $ticket->progress_percentage) }}%</span>
                            </label>
                            <div class="space-y-2">
                                <input type="range" name="progress_percentage" id="progress-range" min="0"
                                    max="100" step="5"
                                    value="{{ old('progress_percentage', $ticket->progress_percentage) }}"
                                    oninput="document.getElementById('progress-display').textContent = this.value + '%'"
                                    class="w-full h-2 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-violet-600">
                                <div class="w-full bg-slate-100 rounded-full h-2">
                                    <div id="progress-bar" class="bg-violet-600 h-2 rounded-full transition-all"
                                        style="width: {{ old('progress_percentage', $ticket->progress_percentage) }}%">
                                    </div>
                                </div>
                                <div class="flex justify-between text-xs text-slate-400">
                                    <span>0%</span><span>25%</span><span>50%</span><span>75%</span><span>100%</span>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            {{-- ── Action Buttons ── --}}
            <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3 pb-8">
                <a href="{{ route('tickets.show', $ticket) }}"
                    class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-white border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all text-sm font-medium shadow-sm">
                    <i class="fa-solid fa-xmark text-xs"></i>
                    Cancel
                </a>
                <button type="submit"
                    class="inline-flex items-center justify-center gap-2 px-8 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 active:bg-blue-800 transition-all text-sm font-semibold shadow-md hover:shadow-lg">
                    <i class="fa-solid fa-floppy-disk text-sm"></i>
                    Update Ticket
                </button>
            </div>

        </form>
    </div>

    <script>
        const range = document.getElementById('progress-range');
        const bar = document.getElementById('progress-bar');
        range.addEventListener('input', () => {
            bar.style.width = range.value + '%';
        });
    </script>
@endsection
