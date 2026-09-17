@extends('layouts.app')

@section('title', 'Close Ticket')
@section('page-title', 'Close Ticket: ' . $ticket->ticket_number)

@section('content')
    <div class="min-h-screen bg-slate-50 py-8 px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mx-auto">

            {{-- Page Header --}}
            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 mb-8">
                <div>
                    <h1 class="text-xl font-bold text-slate-900 tracking-tight">Ticket Closing Form</h1>
                    <p class="text-slate-500 text-sm mt-1">Update branch workflows, logistical milestones, and process
                        sign-offs.</p>
                </div>
                <a href="{{ route('tickets.show', $ticket) }}"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-slate-200 text-slate-600 rounded-xl text-sm font-medium hover:bg-slate-50 transition-colors shrink-0">
                    <i class="fa-solid fa-arrow-left text-xs"></i> Back
                </a>
            </div>

            <form method="POST" action="{{ route('tickets.close', $ticket) }}" enctype="multipart/form-data"
                class="space-y-5" onsubmit="return validateFinalAmount();">
                @csrf

                {{-- ─── 1. Personnel & Transit ─────────────────────────────── --}}
                <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
                    <div class="px-5 py-4 bg-gradient-to-r from-blue-600 to-indigo-600">
                        <h2 class="text-sm font-semibold text-white">Personnel & Transit Tracking</h2>
                        <p class="text-blue-200 text-xs mt-0.5">Assigned execution officers from current branch context</p>
                    </div>

                    <div class="p-5 grid grid-cols-1 sm:grid-cols-3 gap-4">
                        {{-- Supervisor --}}
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">
                                Supervisor <span class="text-red-500">*</span>
                            </label>
                            <input type="hidden" name="supervisor_id" value="{{ $ticket->assigned_employee_id }}">
                            <input type="text" readonly value="{{ $ticket->assignedEmployee->name ?? 'Unassigned' }}"
                                class="w-full px-3 py-2.5 text-sm bg-slate-100 border border-slate-200 rounded-xl text-slate-500 font-medium outline-none cursor-not-allowed">
                        </div>

                        {{-- Assistant --}}
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">
                                Assistance Name <span class="text-slate-400 font-normal">(Optional)</span>
                            </label>
                            <select name="assistant_id"
                                class="w-full px-3 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl text-slate-800 outline-none cursor-pointer focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Select Branch Assistant</option>
                                @foreach ($branchEmployees as $emp)
                                    <option value="{{ $emp->id }}"
                                        {{ old('assistant_id') == $emp->id ? 'selected' : '' }}>
                                        {{ $emp->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Vehicle --}}
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Vehicle Name</label>
                            <input type="text" name="vehicle_name" placeholder="e.g. MH-12-XX-1234 / Activa"
                                value="{{ old('vehicle_name') }}"
                                class="w-full px-3 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl text-slate-800 outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 focus:bg-white transition-colors">
                        </div>
                    </div>
                </div>

                {{-- ─── 2. Structural Milestones ────────────────────────────── --}}
                <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
                    <div class="px-5 py-4 bg-gradient-to-r from-amber-500 to-orange-500">
                        <h2 class="text-sm font-semibold text-white">Structural Milestones Progress</h2>
                        <p class="text-amber-100 text-xs mt-0.5">Map execution pillars/columns checked along with site notes
                        </p>
                    </div>

                    <div class="p-5 space-y-3">
                        @php
                            $milestones = [
                                'excavation' => '1) Excavation Points',
                                'pcc' => '2) PCC Points',
                                'footing' => '3) Footing Points',
                                'plinth' => '4) Plinth Points',
                                'floors' => '5) Floors',
                            ];
                        @endphp

                        @foreach ($milestones as $key => $label)
                            <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                                <h3 class="text-xs font-bold text-slate-700 mb-3">{{ $label }}</h3>
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-500 mb-1">Column No.</label>
                                        <input type="text" name="{{ $key }}_columns" placeholder="e.g. C1 to C5"
                                            value="{{ old($key . '_columns') }}"
                                            class="w-full px-3 py-2 text-sm bg-white border border-slate-200 rounded-lg outline-none focus:ring-2 focus:ring-orange-400 focus:border-orange-400 transition-colors">
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label class="block text-xs font-semibold text-slate-500 mb-1">Notes</label>
                                        <input type="text" name="{{ $key }}_notes"
                                            placeholder="Add observations here..." value="{{ old($key . '_notes') }}"
                                            class="w-full px-3 py-2 text-sm bg-white border border-slate-200 rounded-lg outline-none focus:ring-2 focus:ring-orange-400 focus:border-orange-400 transition-colors">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- ─── 3. Billing & Upload ─────────────────────────────────── --}}
                <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
                    <div class="px-5 py-4 bg-gradient-to-r from-emerald-600 to-teal-500">
                        <h2 class="text-sm font-semibold text-white">Billing, Splits & Layout Upload</h2>
                        <p class="text-emerald-100 text-xs mt-0.5">Organize flexible channel invoicing parameters</p>
                    </div>

                    <div class="p-5 space-y-5">

                        {{-- Client & Date --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1.5">
                                    Client Name <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="client_name" required
                                    value="{{ old('client_name', $ticket->lead->name ?? '') }}"
                                    class="w-full px-3 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl text-slate-800 outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 focus:bg-white transition-colors">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1.5">
                                    Completion Date <span class="text-red-500">*</span>
                                </label>
                                <input type="date" name="survey_completion_date" required
                                    value="{{ old('survey_completion_date', now()->format('Y-m-d')) }}"
                                    class="w-full px-3 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl text-slate-800 outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 focus:bg-white transition-colors">
                            </div>
                        </div>

                        {{-- Payment Section --}}
                        <div class="bg-emerald-50 border border-emerald-100 rounded-xl p-4 space-y-4">

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">
                                        Payment Mode <span class="text-red-500">*</span>
                                    </label>
                                    <select id="payment_mode" name="payment_mode" onchange="togglePaymentInputs()"
                                        class="w-full px-3 py-2.5 text-sm bg-white border border-slate-200 rounded-xl text-slate-800 outline-none font-medium cursor-pointer focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                                        <option value="cash"
                                            {{ old('payment_mode', 'cash') == 'cash' ? 'selected' : '' }}>Full Cash
                                            Payment</option>
                                        <option value="online"
                                            {{ old('payment_mode') == 'online' ? 'selected' : '' }}>Full Online
                                            Transfer</option>
                                        <option value="split"
                                            {{ old('payment_mode') == 'split' ? 'selected' : '' }}>Split Amount
                                            (Cash + Online)</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">
                                        Customer Status <span class="text-red-500">*</span>
                                    </label>
                                    <select name="customer_confirmation"
                                        class="w-full px-3 py-2.5 text-sm bg-white border border-slate-200 rounded-xl text-slate-800 outline-none cursor-pointer focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                                        <option value="confirmed"
                                            {{ old('customer_confirmation', 'confirmed') == 'confirmed' ? 'selected' : '' }}>
                                            Confirmed</option>
                                        <option value="pending"
                                            {{ old('customer_confirmation') == 'pending' ? 'selected' : '' }}>
                                            Pending</option>
                                    </select>
                                </div>
                            </div>

                            {{-- Amount Inputs --}}
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div id="cash_wrapper">
                                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Cash Amount (₹)</label>
                                    <input type="number" id="cash_amount" name="cash_amount"
                                        value="{{ old('cash_amount', 0) }}" step="0.01" min="0"
                                        oninput="calculateTotalAmount()"
                                        class="w-full px-3 py-2.5 text-sm bg-white border border-slate-200 rounded-xl text-slate-800 outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-colors">
                                </div>
                                <div id="online_wrapper" class="hidden">
                                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Online Amount
                                        (₹)</label>
                                    <input type="number" id="online_amount" name="online_amount"
                                        value="{{ old('online_amount', 0) }}" step="0.01" min="0"
                                        oninput="calculateTotalAmount()"
                                        class="w-full px-3 py-2.5 text-sm bg-white border border-slate-200 rounded-xl text-slate-800 outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-colors">
                                </div>
                            </div>

                            {{-- Total --}}
                            <div
                                class="flex items-center justify-between bg-white border border-slate-100 rounded-xl px-4 py-3">
                                <span class="text-sm font-semibold text-slate-600">Calculated Final Amount</span>
                                <span class="text-base font-black text-slate-900">₹ <span
                                        id="final_amount_lbl">0.00</span></span>
                            </div>
                            {{-- Ticket Quotation / Remaining --}}
                            <div class="mt-3 p-3 rounded-lg bg-white border border-slate-100 text-sm">
                                @php
                                    $t_expected = $ticket->collection_amount ?? 0;
                                    $t_paid = $ticket->collection_amount_paid ?? 0;
                                    $t_remaining = max(0, $t_expected - $t_paid);
                                @endphp
                                <div class="flex items-center justify-between text-slate-600">
                                    <div>Ticket Quotation</div>
                                    <div class="font-semibold">₹{{ number_format($t_expected, 2) }}</div>
                                </div>
                                <div class="flex items-center justify-between text-emerald-700 mt-1">
                                    <div>Paid (Ticket)</div>
                                    <div class="font-semibold">₹{{ number_format($t_paid, 2) }}</div>
                                </div>
                                <div class="flex items-center justify-between text-rose-700 mt-1">
                                    <div>Remaining (Ticket)</div>
                                    <div class="font-semibold">₹{{ number_format($t_remaining, 2) }}</div>
                                </div>
                            </div>
                        </div>

                        {{-- File Upload --}}
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">
                                Upload Design Layout
                                <span class="font-normal text-slate-400"></span>
                            </label>
                            <input type="file" name="architect_design"
                                class="w-full text-sm text-slate-500 cursor-pointer
                                   file:mr-3 file:py-2 file:px-4
                                   file:rounded-lg file:border-0
                                   file:text-xs file:font-semibold
                                   file:bg-emerald-50 file:text-emerald-700
                                   hover:file:bg-emerald-100 file:cursor-pointer file:transition-colors">
                        </div>

                        {{-- Remarks --}}
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Remarks</label>
                            <textarea name="closing_remarks" rows="3" placeholder="Closing comments..."
                                class="w-full px-3 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl text-slate-800 outline-none resize-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 focus:bg-white transition-colors">{{ old('closing_remarks') }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- ─── Actions ─────────────────────────────────────────────── --}}
                <div class="flex items-center justify-between gap-3 pt-1 pb-6">
                    <a href="{{ route('tickets.show', $ticket) }}"
                        class="px-5 py-2.5 bg-white border border-slate-200 text-slate-600 rounded-xl text-sm font-medium hover:bg-slate-50 transition-colors">
                        Cancel
                    </a>
                    <button type="submit"
                        class="inline-flex items-center gap-2 px-6 py-2.5 bg-emerald-600 text-white rounded-xl text-sm font-semibold hover:bg-emerald-700 active:scale-95 transition-all shadow-sm">
                        <i class="fa-solid fa-circle-check text-xs"></i>
                        Close Ticket Form
                    </button>
                </div>

            </form>
        </div>
    </div>

    <script>
        function togglePaymentInputs() {
            const mode = document.getElementById('payment_mode').value;
            const cashWrap = document.getElementById('cash_wrapper');
            const onlineWrap = document.getElementById('online_wrapper');
            const cashInput = document.getElementById('cash_amount');
            const onlineInput = document.getElementById('online_amount');

            if (mode === 'cash') {
                cashWrap.classList.remove('hidden');
                onlineWrap.classList.add('hidden');
                onlineInput.value = 0;
            } else if (mode === 'online') {
                cashWrap.classList.add('hidden');
                onlineWrap.classList.remove('hidden');
                cashInput.value = 0;
            } else {
                cashWrap.classList.remove('hidden');
                onlineWrap.classList.remove('hidden');
            }
            calculateTotalAmount();
        }

        function calculateTotalAmount() {
            const cash = parseFloat(document.getElementById('cash_amount').value) || 0;
            const online = parseFloat(document.getElementById('online_amount').value) || 0;
            document.getElementById('final_amount_lbl').innerText = (cash + online).toFixed(2);
        }

        document.addEventListener('DOMContentLoaded', function() {
            togglePaymentInputs();
        });

        function validateFinalAmount() {
            const final = parseFloat(document.getElementById('final_amount_lbl').innerText) || 0;
            const ticketExpected = parseFloat('{{ $ticket->collection_amount ?? 0 }}') || 0;
            if (ticketExpected > 0 && final > ticketExpected) {
                alert('Collected amount (₹' + final.toFixed(2) + ') cannot exceed ticket expected amount (₹' + ticketExpected.toFixed(2) + ').');
                return false;
            }
            return true;
        }
    </script>
@endsection
