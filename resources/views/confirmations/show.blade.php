@extends('layouts.app')

@section('title', 'Confirmation Details')
@section('page-title', 'Confirmation: ' . $confirmation->lead->name)

@section('content')

@php
$statusMeta = [
'pending' => ['label' => 'Pending', 'icon' => 'fa-hourglass-half', 'ring' => 'ring-slate-200', 'bg' => 'bg-slate-100', 'text' => 'text-slate-600', 'chip' => 'bg-slate-100 text-slate-700'],
'completed' => ['label' => 'Completed', 'icon' => 'fa-circle-check', 'ring' => 'ring-success-200', 'bg' => 'bg-success-500', 'text' => 'text-success-700', 'chip' => 'bg-success-50 text-success-800 border border-success-200'],
'postponed' => ['label' => 'Postponed', 'icon' => 'fa-clock-rotate-left', 'ring' => 'ring-warning-200', 'bg' => 'bg-warning-500', 'text' => 'text-warning-700', 'chip' => 'bg-warning-50 text-warning-800 border border-warning-200'],
'cancelled' => ['label' => 'Cancelled', 'icon' => 'fa-circle-xmark', 'ring' => 'ring-danger-200', 'bg' => 'bg-danger-500', 'text' => 'text-danger-700', 'chip' => 'bg-danger-50 text-danger-800 border border-danger-200'],
];
$current = $statusMeta[$confirmation->status] ?? $statusMeta['pending'];
$daysUntil = max(0, now()->diffInDays($confirmation->reminder_date, false));
$isOpen = !in_array($confirmation->status, ['completed', 'cancelled']);
@endphp

<div class="max-w-6xl mx-auto space-y-6 pb-24 md:pb-6">

    {{-- ─── Header ──────────────────────────────────────────────── --}}
    <div class="rounded-2xl bg-gradient-to-br from-primary-600 to-primary-700 px-5 py-6 sm:px-7 sm:py-7 text-white shadow-lg shadow-primary-900/10 relative overflow-hidden">
        <div class="absolute -right-10 -top-10 w-40 h-40 rounded-full bg-white/10"></div>
        <div class="absolute -right-4 bottom-0 w-24 h-24 rounded-full bg-white/5"></div>

        <div class="relative flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-4 min-w-0">
                <div class="w-14 h-14 rounded-2xl bg-white/15 backdrop-blur flex items-center justify-center shrink-0 text-2xl font-bold">
                    {{ strtoupper(substr($confirmation->lead->name, 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <p class="text-primary-100 text-xs font-medium uppercase tracking-wider flex items-center gap-1.5">
                        <i class="fa-solid fa-hashtag text-[10px]"></i>{{ $confirmation->lead->lead_number }}
                    </p>
                    <h1 class="text-xl sm:text-2xl font-bold truncate mt-0.5">{{ $confirmation->lead->name }}</h1>
                    <p class="text-primary-100 text-sm mt-0.5">Confirmation Details</p>
                </div>
            </div>
            <a href="{{ route('confirmations.index') }}"
                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-white/15 hover:bg-white/25 text-white text-sm font-medium rounded-xl transition-colors backdrop-blur shrink-0">
                <i class="fa-solid fa-arrow-left text-xs"></i>Back to List
            </a>
        </div>
    </div>

    {{-- ─── Status Journey Stepper ─────────────────────────────── --}}
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-5 sm:p-6">
        <div class="flex items-center justify-between gap-2 sm:gap-4">
            @php
            $steps = [
            ['key' => 'pending', 'label' => 'Scheduled', 'icon' => 'fa-calendar-days'],
            ['key' => 'reminded', 'label' => 'Reminder Due', 'icon' => 'fa-bell'],
            ['key' => $confirmation->status === 'cancelled' ? 'cancelled' : ($confirmation->status === 'postponed' ? 'postponed' : 'completed'), 'label' => $current['label'], 'icon' => $current['icon']],
            ];
            $stepDone = $confirmation->status !== 'pending' ? 2 : ($daysUntil == 0 ? 1 : 0);
            @endphp
            @foreach ($steps as $i => $step)
            <div class="flex items-center flex-1 min-w-0 {{ $i === count($steps) - 1 ? 'flex-none sm:flex-1' : '' }}">
                <div class="flex flex-col items-center gap-1.5 shrink-0">
                    <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-full flex items-center justify-center text-sm
                                {{ $i <= $stepDone ? ($i === 2 ? $current['bg'] . ' text-white' : 'bg-primary-600 text-white') : 'bg-slate-100 text-slate-400' }}">
                        <i class="fa-solid {{ $step['icon'] }}"></i>
                    </div>
                    <span class="text-[11px] font-medium text-center leading-tight {{ $i <= $stepDone ? 'text-slate-700' : 'text-slate-400' }} hidden sm:block">
                        {{ $step['label'] }}
                    </span>
                </div>
                @if ($i < count($steps) - 1)
                    <div class="flex-1 h-0.5 mx-1.5 sm:mx-2 rounded {{ $i < $stepDone ? 'bg-primary-500' : 'bg-slate-100' }}">
            </div>
            @endif
        </div>
        @endforeach
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- ─── Main Content ─────────────────────────────────────── --}}
    <div class="lg:col-span-2 space-y-6">

        {{-- Lead Information --}}
        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
            <div class="px-5 sm:px-6 py-4 border-b border-slate-100 flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-primary-50 flex items-center justify-center">
                    <i class="fa-solid fa-user text-primary-600 text-sm"></i>
                </div>
                <h2 class="text-sm font-semibold text-slate-700 uppercase tracking-wide">Lead Information</h2>
            </div>
            <div class="p-5 sm:p-6 grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-5">
                <div>
                    <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Lead Number</p>
                    <p class="text-base font-semibold text-slate-900">{{ $confirmation->lead->lead_number }}</p>
                </div>
                <div>
                    <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Name</p>
                    <p class="text-base font-semibold text-slate-900">{{ $confirmation->lead->name }}</p>
                </div>
                <div>
                    <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Mobile</p>
                    <a href="tel:{{ $confirmation->lead->mobile_number }}"
                        class="text-base font-semibold text-primary-600 hover:text-primary-700 hover:underline inline-flex items-center gap-1.5">
                        <i class="fa-solid fa-phone text-xs"></i>{{ $confirmation->lead->mobile_number }}
                    </a>
                </div>
                <div>
                    <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Lead Status</p>
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">
                        {{ ucfirst($confirmation->lead->status) }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Confirmation Status --}}
        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
            <div class="px-5 sm:px-6 py-4 border-b border-slate-100 flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-primary-50 flex items-center justify-center">
                    <i class="fa-solid fa-circle-half-stroke text-primary-600 text-sm"></i>
                </div>
                <h2 class="text-sm font-semibold text-slate-700 uppercase tracking-wide">Confirmation Status</h2>
            </div>
            <div class="p-5 sm:p-6 grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-5">
                <div>
                    <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Reminder Date</p>
                    <p class="text-base font-semibold text-slate-900">{{ $confirmation->reminder_date->format('d M Y') }}</p>
                    <p class="text-xs text-slate-400 mt-0.5">{{ $confirmation->reminder_date->format('h:i A') }}</p>
                </div>
                <div>
                    <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Status</p>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-sm font-semibold {{ $current['chip'] }}">
                        <i class="fa-solid {{ $current['icon'] }} text-xs"></i>
                        {{ $current['label'] }}
                    </span>
                </div>
                <div>
                    <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Last Action</p>
                    @if ($confirmation->action)
                    <p class="text-base font-semibold text-slate-900">{{ ucfirst($confirmation->action) }}</p>
                    @else
                    <p class="text-slate-300 text-lg leading-none">—</p>
                    @endif
                </div>
                <div>
                    <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Last Updated</p>
                    <p class="text-base font-semibold text-slate-900">{{ $confirmation->updated_at->format('d M Y') }}</p>
                    <p class="text-xs text-slate-400 mt-0.5">{{ $confirmation->updated_at->format('h:i A') }}</p>
                </div>
            </div>
        </div>

        {{-- Actions (desktop / tablet inline; mobile primary actions move to sticky bar) --}}
        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
            <div class="px-5 sm:px-6 py-4 border-b border-slate-100 flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-primary-50 flex items-center justify-center">
                    <i class="fa-solid fa-hand-pointer text-primary-600 text-sm"></i>
                </div>
                <h2 class="text-sm font-semibold text-slate-700 uppercase tracking-wide">Actions</h2>
            </div>
            <div class="p-5 sm:p-6">
                @if ($isOpen)
                <div class="grid grid-cols-2 gap-3 mb-5">
                    <a href="tel:{{ $confirmation->lead->mobile_number }}"
                        onclick="markConfirmationAction(event, {{ $confirmation->id }}, 'call')"
                        class="flex items-center justify-center gap-2 px-4 py-3.5 bg-primary-50 text-primary-700 hover:bg-primary-100 active:scale-[0.97] border border-primary-200 rounded-xl text-sm font-semibold transition-all">
                        <i class="fa-solid fa-phone"></i>Call
                    </a>

                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $confirmation->lead->mobile_number) }}?text={{ urlencode('Hi ' . $confirmation->lead->name . ', this is a reminder about your survey.') }}"
                        target="_blank"
                        onclick="markConfirmationAction(event, {{ $confirmation->id }}, 'whatsapp')"
                        class="flex items-center justify-center gap-2 px-4 py-3.5 bg-success-50 text-success-700 hover:bg-success-100 active:scale-[0.97] border border-success-200 rounded-xl text-sm font-semibold transition-all">
                        <i class="fa-brands fa-whatsapp text-base"></i>WhatsApp
                    </a>

                    <form method="POST" action="{{ route('confirmations.mark-action', $confirmation) }}"
                        onsubmit="return confirm('Confirm this lead?');">
                        @csrf
                        <input type="hidden" name="action" value="confirmed">
                        <button type="submit"
                            class="w-full flex items-center justify-center gap-2 px-4 py-3.5 bg-success-500 text-white hover:bg-success-600 active:scale-[0.97] rounded-xl text-sm font-semibold transition-all shadow-sm shadow-success-500/30">
                            <i class="fa-solid fa-check"></i>Confirm
                        </button>
                    </form>

                    <form method="POST" action="{{ route('confirmations.mark-action', $confirmation) }}"
                        onsubmit="return confirm('Cancel this confirmation?');">
                        @csrf
                        <input type="hidden" name="action" value="cancelled">
                        <button type="submit"
                            class="w-full flex items-center justify-center gap-2 px-4 py-3.5 bg-white text-danger-600 hover:bg-danger-50 active:scale-[0.97] border border-danger-200 rounded-xl text-sm font-semibold transition-all">
                            <i class="fa-solid fa-xmark"></i>Cancel
                        </button>
                    </form>
                </div>

                {{-- Postpone Form --}}
                <div class="border border-warning-200 bg-warning-50/60 rounded-xl p-4">
                    <p class="text-xs font-semibold text-warning-800 mb-3 flex items-center gap-1.5">
                        <i class="fa-solid fa-clock-rotate-left"></i>Postpone to a new date
                    </p>
                    <form method="POST" action="{{ route('confirmations.mark-action', $confirmation) }}"
                        class="flex flex-col sm:flex-row gap-3">
                        @csrf
                        <input type="hidden" name="action" value="postponed">
                        <input type="datetime-local" name="postponed_date"
                            value="{{ now()->addDay()->format('Y-m-d\TH:i') }}" required
                            class="flex-1 w-full px-3.5 py-2.5 text-sm border border-warning-300 rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-warning-400 text-slate-800">
                        <button type="submit"
                            class="w-full sm:w-auto px-5 py-2.5 bg-warning-500 hover:bg-warning-600 active:scale-[0.97] text-white text-sm font-semibold rounded-xl transition-all flex items-center justify-center gap-2 shrink-0">
                            <i class="fa-solid fa-floppy-disk"></i>Save Postpone
                        </button>
                    </form>
                </div>
                @else
                <div class="flex items-center gap-3 p-4 bg-slate-50 rounded-xl border border-slate-200">
                    <div class="w-10 h-10 rounded-full {{ $current['bg'] }} flex items-center justify-center shrink-0 text-white">
                        <i class="fa-solid {{ $current['icon'] }}"></i>
                    </div>
                    <p class="text-sm text-slate-600">
                        This confirmation is already
                        <span class="font-semibold text-slate-800">{{ $confirmation->status }}</span>.
                        No further actions available.
                    </p>
                </div>
                @endif
            </div>
        </div>

    </div>

    {{-- ─── Right Sidebar ────────────────────────────────────── --}}
    <div class="space-y-6">

        {{-- Countdown --}}
        <!-- <div class="rounded-2xl bg-gradient-to-br from-slate-900 to-slate-800 p-6 text-center shadow-sm relative overflow-hidden">
            <div class="absolute -right-6 -top-6 w-28 h-28 rounded-full bg-primary-500/10"></div>
            <p class="text-slate-400 text-[11px] font-semibold uppercase tracking-wider relative">Reminder In</p>
            <p class="text-5xl font-bold text-white mt-2 relative">{{ $daysUntil }}</p>
            <p class="text-slate-300 text-xs mt-1 font-medium relative">{{ $daysUntil == 1 ? 'Day' : 'Days' }} Remaining</p>
        </div> -->

        {{-- Quick Info Timeline --}}
        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
            <div class="px-5 sm:px-6 py-4 border-b border-slate-100 flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-primary-50 flex items-center justify-center">
                    <i class="fa-solid fa-timeline text-primary-600 text-sm"></i>
                </div>
                <h2 class="text-sm font-semibold text-slate-700 uppercase tracking-wide">Timeline</h2>
            </div>
            <div class="p-5 sm:p-6">
                <div class="relative pl-7 space-y-6">
                    <div class="absolute left-[11px] top-1 bottom-1 w-px bg-slate-200"></div>

                    <div class="relative">
                        <div class="absolute -left-7 top-0.5 w-6 h-6 rounded-full bg-primary-100 border-2 border-white ring-1 ring-primary-200 flex items-center justify-center">
                            <i class="fa-solid fa-calendar-plus text-primary-600 text-[10px]"></i>
                        </div>
                        <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Created</p>
                        <p class="text-sm font-semibold text-slate-900">{{ $confirmation->created_at->format('d M Y, h:i A') }}</p>
                    </div>

                    <div class="relative">
                        <div class="absolute -left-7 top-0.5 w-6 h-6 rounded-full bg-primary-100 border-2 border-white ring-1 ring-primary-200 flex items-center justify-center">
                            <i class="fa-solid fa-pen-to-square text-primary-600 text-[10px]"></i>
                        </div>
                        <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Last Updated</p>
                        <p class="text-sm font-semibold text-slate-900">{{ $confirmation->updated_at->format('d M Y, h:i A') }}</p>
                    </div>

                    <div class="relative">
                        <div class="absolute -left-7 top-0.5 w-6 h-6 rounded-full {{ $current['bg'] }} border-2 border-white flex items-center justify-center">
                            <i class="fa-solid fa-flag-checkered text-white text-[10px]"></i>
                        </div>
                        <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Reminder Set For</p>
                        <p class="text-sm font-semibold text-slate-900">{{ $confirmation->reminder_date->format('d M Y, h:i A') }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Quick Contact --}}
        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
            <div class="px-5 sm:px-6 py-4 border-b border-slate-100 flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-primary-50 flex items-center justify-center">
                    <i class="fa-solid fa-address-book text-primary-600 text-sm"></i>
                </div>
                <h2 class="text-sm font-semibold text-slate-700 uppercase tracking-wide">Quick Contact</h2>
            </div>
            <div class="p-4 space-y-2">
                <a href="tel:{{ $confirmation->lead->mobile_number }}"
                    class="flex items-center gap-3 p-3 rounded-xl bg-primary-50 hover:bg-primary-100 border border-primary-200 transition-colors">
                    <div class="w-9 h-9 rounded-lg bg-primary-600 flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-phone text-white text-xs"></i>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs text-primary-500 font-medium">Call</p>
                        <p class="text-sm font-semibold text-primary-800 truncate">{{ $confirmation->lead->mobile_number }}</p>
                    </div>
                    <i class="fa-solid fa-arrow-right text-primary-400 text-xs ml-auto shrink-0"></i>
                </a>

                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $confirmation->lead->mobile_number) }}?text={{ urlencode('Hi ' . $confirmation->lead->name . ', this is a reminder about your survey.') }}"
                    target="_blank"
                    class="flex items-center gap-3 p-3 rounded-xl bg-success-50 hover:bg-success-100 border border-success-200 transition-colors">
                    <div class="w-9 h-9 rounded-lg bg-success-500 flex items-center justify-center shrink-0">
                        <i class="fa-brands fa-whatsapp text-white text-sm"></i>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs text-success-600 font-medium">WhatsApp</p>
                        <p class="text-sm font-semibold text-success-800">Send Message</p>
                    </div>
                    <i class="fa-solid fa-arrow-right text-success-500 text-xs ml-auto shrink-0"></i>
                </a>
            </div>
        </div>

    </div>
</div>
</div>

{{-- ─── Sticky Mobile Action Bar ───────────────────────────────── --}}
@if ($isOpen)
<div class="fixed bottom-0 inset-x-0 z-40 md:hidden bg-white border-t border-slate-200 px-4 py-3 flex gap-3 shadow-[0_-4px_16px_rgba(0,0,0,0.06)]">
    <a href="tel:{{ $confirmation->lead->mobile_number }}"
        onclick="markConfirmationAction(event, {{ $confirmation->id }}, 'call')"
        class="flex-1 flex items-center justify-center gap-2 py-3 bg-primary-600 text-white rounded-xl text-sm font-semibold active:scale-[0.97] transition-all">
        <i class="fa-solid fa-phone"></i>Call
    </a>
    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $confirmation->lead->mobile_number) }}?text={{ urlencode('Hi ' . $confirmation->lead->name . ', this is a reminder about your survey.') }}"
        target="_blank"
        onclick="markConfirmationAction(event, {{ $confirmation->id }}, 'whatsapp')"
        class="flex-1 flex items-center justify-center gap-2 py-3 bg-success-500 text-white rounded-xl text-sm font-semibold active:scale-[0.97] transition-all">
        <i class="fa-brands fa-whatsapp"></i>WhatsApp
    </a>
</div>
@endif

<script>
    async function markConfirmationAction(event, confirmationId, action) {
        event.preventDefault();
        const href = event.currentTarget.getAttribute('href');
        try {
            const response = await fetch('/confirmations/' + confirmationId + '/action', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: 'action=' + encodeURIComponent(action)
            });
            if (response.ok) {
                window.location.href = href;
                setTimeout(() => window.location.reload(), 500);
            }
        } catch (error) {
            console.error('Error marking confirmation action:', error);
            alert('Error recording action. Please try again.');
        }
    }
</script>

@endsection