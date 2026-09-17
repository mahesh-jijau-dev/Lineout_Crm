@php
    $companyName = config('app.name', 'Lineout Wala');
    $companyAddress = '123 Survey Street, City, State, ZIP';
    $companyPhone = '8600702712';
    $companyEmail = 'lineoutpoint712@gmail.com';
@endphp

<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">

    {{-- Letterhead --}}
    <div class="px-8 py-7 border-b-2 border-indigo-600 bg-gradient-to-r from-slate-50 to-indigo-50/40">
        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-5">
            <div class="flex items-center gap-3">

                {{-- Company Logo --}}
                <div class="w-14 h-14 flex items-center justify-center flex-shrink-0">
                    <img src="{{ asset('logo.png') }}" alt="{{ $companyName }}"
                        class="w-full h-full object-contain">
                </div>

                <div>
                    <p class="text-lg font-bold text-slate-900">{{ $companyName }}</p>
                    <p class="text-xs text-slate-500 mt-0.5">{{ $companyAddress }}</p>
                    <p class="text-xs text-slate-500">{{ $companyPhone }} &middot; {{ $companyEmail }}</p>
                </div>
            </div>

            <div class="text-left sm:text-right">
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Invoice</p>
                <p class="text-xl font-bold text-slate-900 mt-0.5">{{ $invoice->invoice_number }}</p>
                <p class="text-xs text-slate-500 mt-1">{{ $invoice->invoice_date->format('d M Y') }}</p>

                <span
                    class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold leading-none mt-2 {{ $invoice->status === 'paid' ? 'bg-emerald-100 text-emerald-700' : ($invoice->status === 'partial' ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-red-700') }}">
                    {{ ucfirst($invoice->status) }}
                </span>
            </div>
        </div>
    </div>

    {{-- Details --}}
    <div class="p-8 grid grid-cols-1 xl:grid-cols-3 gap-8">
        <div>
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide mb-3">Client Details</p>
            <div class="text-sm text-slate-700 space-y-1">
                <p class="font-semibold text-slate-900">{{ $invoice->lead->name }}</p>
                <p>{{ $invoice->lead->email ?? 'No email provided' }}</p>
                <p>{{ $invoice->lead->mobile_number }}</p>
                <p class="text-slate-500">{{ $invoice->lead->address }}</p>
            </div>
        </div>

        <div>
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide mb-3">Ticket Details</p>
            <div class="text-sm text-slate-700 space-y-1.5">
                <p><span class="text-slate-500">Ticket:</span> <span
                        class="font-semibold">{{ $invoice->ticket->ticket_number }}</span></p>
                <p><span class="text-slate-500">Location:</span> {{ $invoice->ticket->survey_location }}</p>
                <p><span class="text-slate-500">Survey Date:</span>
                    {{ $invoice->ticket->survey_date?->format('d M Y') ?: 'N/A' }}</p>
                <p><span class="text-slate-500">Supervisor:</span>
                    {{ $invoice->ticket->assignedEmployee->name ?? 'N/A' }}</p>
            </div>
        </div>

        <div>
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide mb-3">Payment Summary</p>
            <div class="text-sm space-y-1.5">
                <div class="flex justify-between"><span class="text-slate-500">Subtotal</span><span
                        class="font-semibold text-slate-900">₹{{ number_format($invoice->subtotal, 2) }}</span></div>
                <div class="flex justify-between"><span class="text-slate-500">GST
                        ({{ number_format($invoice->gst_percentage, 2) }}%)</span><span
                        class="font-semibold text-slate-900">₹{{ number_format($invoice->gst_amount, 2) }}</span></div>
                <div class="flex justify-between"><span class="text-slate-500">Discount</span><span
                        class="font-semibold text-slate-900">₹{{ number_format($invoice->discount, 2) }}</span></div>
                <div class="flex justify-between pt-1.5 mt-1.5 border-t border-slate-200"><span
                        class="font-semibold text-slate-700">Total</span><span
                        class="font-bold text-indigo-700">₹{{ number_format($invoice->total_amount, 2) }}</span></div>
                <div class="flex justify-between"><span class="text-slate-500">Paid</span><span
                        class="font-semibold text-emerald-700">₹{{ number_format($invoice->paid_amount, 2) }}</span>
                </div>
                <div class="flex justify-between"><span class="text-slate-500">Remaining</span><span
                        class="font-semibold text-rose-700">₹{{ number_format($invoice->remaining_amount, 2) }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Terms --}}
    <div class="px-8 pb-8">
        <div class="bg-slate-50 rounded-2xl p-5 border border-slate-200">
            <p class="text-sm font-semibold text-slate-900 mb-1.5">Terms &amp; Conditions</p>
            <p class="text-sm text-slate-600 leading-6">Payment is due within 15 days of invoice date. Kindly make
                payments to the account details shared by the branch. Late payments may attract additional charges.</p>
        </div>
    </div>
</div>
