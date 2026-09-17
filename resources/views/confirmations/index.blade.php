@extends('layouts.app')

@section('title', 'Confirmations')
@section('page-title', 'Lead Confirmations')

@section('content')

{{-- Font Awesome CDN (add in layouts/app.blade.php if not already there) --}}
{{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"> --}}

<div class="space-y-5">

    {{-- ─── Header ─────────────────────────────────────────────── --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-blue-100 flex items-center justify-center">
                <i class="fa-solid fa-calendar-check text-blue-600 text-base"></i>
            </div>
            <div>
                <h1 class="text-xl font-semibold text-gray-900">Confirmations</h1>
                <p class="text-xs text-gray-500">Track and manage lead confirmations</p>
            </div>
        </div>
        <a href="{{ route('confirmations.download-pdf', request()->query()) }}"
            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-xl transition-colors shadow-sm">
            <i class="fa-solid fa-download text-sm"></i>
            Download PDF
        </a>
    </div>

    {{-- ─── Filter ──────────────────────────────────────────────── --}}
    <div class="bg-white border border-gray-200 rounded-2xl p-5 shadow-sm">
        <form method="GET" action="{{ route('confirmations.index') }}">
            <div class="flex flex-col sm:flex-row gap-3 items-stretch sm:items-end">

                <div class="flex-1 min-w-0">
                    <label class="block text-xs font-medium text-gray-600 mb-1.5">
                        <i class="fa-solid fa-circle-dot mr-1 text-gray-400"></i>Status
                    </label>
                    <select name="status"
                        class="w-full px-3 py-2.5 text-sm border border-gray-300 rounded-xl text-gray-700 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                        <option value="">All Status</option>
                        <option value="pending" {{ request('status') == 'pending'    ? 'selected' : '' }}>Pending</option>
                        <option value="postponed" {{ request('status') == 'postponed'  ? 'selected' : '' }}>Postponed</option>
                        <option value="completed" {{ request('status') == 'completed'  ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ request('status') == 'cancelled'  ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>

                <div class="flex-1 min-w-0">
                    <label class="block text-xs font-medium text-gray-600 mb-1.5">
                        <i class="fa-solid fa-calendar-days mr-1 text-gray-400"></i>Date Filter
                    </label>
                    <select name="today"
                        class="w-full px-3 py-2.5 text-sm border border-gray-300 rounded-xl text-gray-700 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                        <option value="">All Dates</option>
                        <option value="1" {{ request('today', '1') == '1' ? 'selected' : '' }}>Today &amp; Tomorrow</option>
                    </select>
                </div>

                {{-- Buttons now stack full-width on mobile, inline from sm and up --}}
                <div class="flex gap-2 w-full sm:w-auto shrink-0">
                    <button type="submit"
                        class="flex-1 sm:flex-none justify-center px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-xl transition-colors flex items-center gap-2">
                        <i class="fa-solid fa-filter text-xs"></i>Filter
                    </button>
                    <a href="{{ route('confirmations.index') }}"
                        class="flex-1 sm:flex-none justify-center px-3 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-600 text-sm font-medium rounded-xl transition-colors flex items-center gap-1.5">
                        <i class="fa-solid fa-rotate-left text-xs"></i>Reset
                    </a>
                </div>

            </div>
        </form>
    </div>

    {{-- ─── Desktop Table ───────────────────────────────────────── --}}
    <div class="hidden lg:block bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide w-[22%]">
                            <i class="fa-solid fa-user mr-1.5"></i>Lead
                        </th>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide w-[16%]">
                            <i class="fa-solid fa-clock mr-1.5"></i>Reminder Date
                        </th>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide w-[11%]">
                            <i class="fa-solid fa-circle-half-stroke mr-1.5"></i>Status
                        </th>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide w-[13%]">
                            <i class="fa-solid fa-bolt mr-1.5"></i>Last Action
                        </th>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">
                            <i class="fa-solid fa-ellipsis mr-1.5"></i>Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($confirmations as $confirmation)

                    {{-- Main Row --}}
                    <tr class="hover:bg-gray-50 transition-colors {{ $confirmation->reminder_date->isToday() ? 'bg-blue-50 hover:bg-blue-100' : '' }}">

                        {{-- Lead --}}
                        <td class="px-5 py-3.5">
                            <p class="font-semibold text-gray-900 truncate">{{ $confirmation->lead->name }}</p>
                            <p class="text-xs text-gray-400 mt-0.5">
                                <i class="fa-solid fa-hashtag text-[10px] mr-0.5"></i>{{ $confirmation->lead->lead_number }}
                            </p>
                        </td>

                        {{-- Reminder Date --}}
                        <td class="px-5 py-3.5">
                            <p class="font-medium text-gray-900">
                                @if($confirmation->reminder_date->isToday())
                                <span class="text-blue-600">
                                    <i class="fa-solid fa-calendar-day mr-1 text-xs"></i>Today
                                </span>
                                @elseif($confirmation->reminder_date->isTomorrow())
                                <span class="text-amber-600">
                                    <i class="fa-solid fa-calendar-plus mr-1 text-xs"></i>Tomorrow
                                </span>
                                @else
                                {{ $confirmation->reminder_date->format('d M Y') }}
                                @endif
                            </p>
                            <p class="text-xs text-gray-400 mt-0.5">
                                <i class="fa-regular fa-clock text-[10px] mr-0.5"></i>{{ $confirmation->reminder_date->format('h:i A') }}
                            </p>
                        </td>

                        {{-- Status --}}
                        <td class="px-5 py-3.5">
                            @php
                            $statusClasses = [
                            'completed' => 'bg-green-100 text-green-800',
                            'postponed' => 'bg-amber-100 text-amber-800',
                            'cancelled' => 'bg-red-100 text-red-800',
                            'pending' => 'bg-gray-100 text-gray-700',
                            ];
                            $statusIcons = [
                            'completed' => 'fa-circle-check',
                            'postponed' => 'fa-clock-rotate-left',
                            'cancelled' => 'fa-circle-xmark',
                            'pending' => 'fa-circle-dot',
                            ];
                            $cls = $statusClasses[$confirmation->status] ?? 'bg-gray-100 text-gray-700';
                            $icon = $statusIcons[$confirmation->status] ?? 'fa-circle-dot';
                            @endphp
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold {{ $cls }}">
                                <i class="fa-solid {{ $icon }} text-[10px]"></i>
                                {{ ucfirst($confirmation->status) }}
                            </span>
                        </td>

                        {{-- Last Action --}}
                        <td class="px-5 py-3.5">
                            @if($confirmation->action)
                            @php
                            $actionIcons = [
                            'call' => ['icon' => 'fa-phone', 'color' => 'text-blue-500'],
                            'whatsapp' => ['icon' => 'fa-whatsapp', 'color' => 'text-green-500', 'brand' => true],
                            'confirmed' => ['icon' => 'fa-check-circle', 'color' => 'text-green-600'],
                            'postponed' => ['icon' => 'fa-clock-rotate-left', 'color' => 'text-amber-500'],
                            'cancelled' => ['icon' => 'fa-circle-xmark', 'color' => 'text-red-500'],
                            ];
                            $ai = $actionIcons[strtolower($confirmation->action)] ?? ['icon' => 'fa-circle-dot', 'color' => 'text-gray-400'];
                            $brand = $ai['brand'] ?? false;
                            @endphp
                            <span class="flex items-center gap-1.5 text-gray-700 text-sm">
                                <i class="{{ $brand ? 'fa-brands' : 'fa-solid' }} {{ $ai['icon'] }} {{ $ai['color'] }} text-xs"></i>
                                {{ ucfirst($confirmation->action) }}
                            </span>
                            @else
                            <span class="text-gray-300 text-lg leading-none">—</span>
                            @endif
                        </td>

                        {{-- Actions --}}
                        <td class="px-5 py-3.5">
                            <div class="flex flex-wrap items-center gap-1.5">
                                @if($confirmation->status !== 'completed' && $confirmation->status !== 'cancelled')

                                <a href="tel:{{ $confirmation->lead->mobile_number }}"
                                    onclick="markConfirmationAction(event, {{ $confirmation->id }}, 'call')"
                                    class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-blue-50 text-blue-700 hover:bg-blue-100 border border-blue-200 rounded-lg text-xs font-medium transition-colors">
                                    <i class="fa-solid fa-phone text-[10px]"></i>Call
                                </a>

                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $confirmation->lead->mobile_number) }}?text={{ urlencode('Hi ' . $confirmation->lead->name . ', this is a reminder about your survey.') }}"
                                    target="_blank"
                                    onclick="markConfirmationAction(event, {{ $confirmation->id }}, 'whatsapp')"
                                    class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-green-50 text-green-700 hover:bg-green-100 border border-green-200 rounded-lg text-xs font-medium transition-colors">
                                    <i class="fa-brands fa-whatsapp text-xs"></i>WhatsApp
                                </a>

                                <form method="POST" action="{{ route('confirmations.mark-action', $confirmation) }}" class="inline"
                                    onsubmit="return confirm('Confirm this lead?');">
                                    @csrf
                                    <input type="hidden" name="action" value="confirmed">
                                    <button type="submit"
                                        class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border border-emerald-200 rounded-lg text-xs font-medium transition-colors">
                                        <i class="fa-solid fa-check text-[10px]"></i>Confirm
                                    </button>
                                </form>

                                <button type="button"
                                    onclick="togglePostponeForm('{{ $confirmation->id }}')"
                                    class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-amber-50 text-amber-700 hover:bg-amber-100 border border-amber-200 rounded-lg text-xs font-medium transition-colors">
                                    <i class="fa-solid fa-clock-rotate-left text-[10px]"></i>Postpone
                                </button>

                                <form method="POST" action="{{ route('confirmations.mark-action', $confirmation) }}" class="inline"
                                    onsubmit="return confirm('Cancel this confirmation?');">
                                    @csrf
                                    <input type="hidden" name="action" value="cancelled">
                                    <button type="submit"
                                        class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-red-50 text-red-700 hover:bg-red-100 border border-red-200 rounded-lg text-xs font-medium transition-colors">
                                        <i class="fa-solid fa-xmark text-[10px]"></i>Cancel
                                    </button>
                                </form>

                                @endif

                                <a href="{{ route('confirmations.show', $confirmation) }}"
                                    class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-gray-100 text-gray-600 hover:bg-gray-200 border border-gray-200 rounded-lg text-xs font-medium transition-colors">
                                    <i class="fa-solid fa-eye text-[10px]"></i>View
                                </a>
                            </div>
                        </td>
                    </tr>

                    {{-- Postpone Inline Form Row --}}
                    <tr id="postpone-form-{{ $confirmation->id }}" class="hidden">
                        <td colspan="5" class="px-5 py-4 bg-amber-50 border-t border-amber-200">
                            <form method="POST" action="{{ route('confirmations.mark-action', $confirmation) }}"
                                class="flex flex-col sm:flex-row items-start sm:items-end gap-3">
                                @csrf
                                <input type="hidden" name="action" value="postponed">
                                <div>
                                    <label class="block text-xs font-medium text-amber-800 mb-1.5">
                                        <i class="fa-solid fa-calendar-plus mr-1"></i>Postpone to (date &amp; time)
                                    </label>
                                    <input type="datetime-local" name="postponed_date"
                                        value="{{ now()->addDay()->format('Y-m-d\TH:i') }}" required
                                        class="px-3 py-2 text-sm border border-amber-300 rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-amber-400 text-gray-800">
                                </div>
                                <button type="submit"
                                    class="px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white text-sm font-medium rounded-xl transition-colors flex items-center gap-1.5">
                                    <i class="fa-solid fa-floppy-disk text-xs"></i>Save Postpone
                                </button>
                                <button type="button"
                                    onclick="togglePostponeForm('{{ $confirmation->id }}')"
                                    class="px-4 py-2 bg-white hover:bg-gray-50 text-gray-600 text-sm font-medium rounded-xl border border-gray-300 transition-colors">
                                    Cancel
                                </button>
                            </form>
                        </td>
                    </tr>

                    @empty
                    <tr>
                        <td colspan="5" class="px-5 py-16 text-center">
                            <i class="fa-regular fa-calendar-xmark text-5xl text-gray-200 mb-3 block"></i>
                            <p class="text-gray-400 font-medium">No confirmations found</p>
                            <p class="text-gray-300 text-xs mt-1">Try changing your filters</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- ─── Mobile Card View ────────────────────────────────────── --}}
    <div class="lg:hidden space-y-3">
        @forelse($confirmations as $confirmation)
        <div class="bg-white border rounded-2xl shadow-sm overflow-hidden
            {{ $confirmation->reminder_date->isToday() ? 'border-blue-200 bg-blue-50' : 'border-gray-200' }}">

            {{-- Card Header --}}
            <div class="px-4 py-4 flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <p class="font-semibold text-gray-900 truncate text-base">{{ $confirmation->lead->name }}</p>
                    <p class="text-xs text-gray-400 mt-0.5">
                        <i class="fa-solid fa-hashtag text-[10px] mr-0.5"></i>{{ $confirmation->lead->lead_number }}
                    </p>
                    <p class="text-xs text-gray-500 mt-1.5 flex items-center gap-1">
                        <i class="fa-regular fa-clock text-[10px]"></i>
                        @if($confirmation->reminder_date->isToday())
                        <span class="text-blue-600 font-medium">Today</span>
                        @elseif($confirmation->reminder_date->isTomorrow())
                        <span class="text-amber-600 font-medium">Tomorrow</span>
                        @else
                        {{ $confirmation->reminder_date->format('d M Y') }}
                        @endif
                        &bull; {{ $confirmation->reminder_date->format('h:i A') }}
                    </p>
                </div>
                @php
                $statusClasses = [
                'completed' => 'bg-green-100 text-green-800',
                'postponed' => 'bg-amber-100 text-amber-800',
                'cancelled' => 'bg-red-100 text-red-800',
                'pending' => 'bg-gray-100 text-gray-700',
                ];
                $statusIcons = [
                'completed' => 'fa-circle-check',
                'postponed' => 'fa-clock-rotate-left',
                'cancelled' => 'fa-circle-xmark',
                'pending' => 'fa-circle-dot',
                ];
                $cls = $statusClasses[$confirmation->status] ?? 'bg-gray-100 text-gray-700';
                $icon = $statusIcons[$confirmation->status] ?? 'fa-circle-dot';
                @endphp
                <span class="shrink-0 inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold {{ $cls }}">
                    <i class="fa-solid {{ $icon }} text-[10px]"></i>
                    {{ ucfirst($confirmation->status) }}
                </span>
            </div>

            {{-- Last Action --}}
            @if($confirmation->action)
            <div class="px-4 pb-3 flex items-center gap-1.5 text-xs text-gray-500">
                <i class="fa-solid fa-bolt text-gray-300"></i>
                Last action: <span class="font-medium text-gray-700">{{ ucfirst($confirmation->action) }}</span>
            </div>
            @endif

            {{-- Action Buttons --}}
            @if($confirmation->status !== 'completed' && $confirmation->status !== 'cancelled')
            <div class="px-4 pb-3 grid grid-cols-2 gap-2">
                <a href="tel:{{ $confirmation->lead->mobile_number }}"
                    onclick="markConfirmationAction(event, {{ $confirmation->id }}, 'call')"
                    class="flex items-center justify-center gap-1.5 px-3 py-2.5 bg-blue-50 text-blue-700 hover:bg-blue-100 border border-blue-200 rounded-xl text-sm font-medium transition-colors">
                    <i class="fa-solid fa-phone text-xs"></i>Call
                </a>

                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $confirmation->lead->mobile_number) }}?text={{ urlencode('Hi ' . $confirmation->lead->name . ', this is a reminder about your survey.') }}"
                    target="_blank"
                    onclick="markConfirmationAction(event, {{ $confirmation->id }}, 'whatsapp')"
                    class="flex items-center justify-center gap-1.5 px-3 py-2.5 bg-green-50 text-green-700 hover:bg-green-100 border border-green-200 rounded-xl text-sm font-medium transition-colors">
                    <i class="fa-brands fa-whatsapp text-sm"></i>WhatsApp
                </a>

                <form method="POST" action="{{ route('confirmations.mark-action', $confirmation) }}"
                    onsubmit="return confirm('Confirm this lead?');">
                    @csrf
                    <input type="hidden" name="action" value="confirmed">
                    <button type="submit"
                        class="w-full flex items-center justify-center gap-1.5 px-3 py-2.5 bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border border-emerald-200 rounded-xl text-sm font-medium transition-colors">
                        <i class="fa-solid fa-check text-xs"></i>Confirm
                    </button>
                </form>

                <button type="button"
                    onclick="togglePostponeFormMobile('{{ $confirmation->id }}')"
                    class="flex items-center justify-center gap-1.5 px-3 py-2.5 bg-amber-50 text-amber-700 hover:bg-amber-100 border border-amber-200 rounded-xl text-sm font-medium transition-colors">
                    <i class="fa-solid fa-clock-rotate-left text-xs"></i>Postpone
                </button>

                <form method="POST" action="{{ route('confirmations.mark-action', $confirmation) }}"
                    onsubmit="return confirm('Cancel this confirmation?');"
                    class="col-span-2">
                    @csrf
                    <input type="hidden" name="action" value="cancelled">
                    <button type="submit"
                        class="w-full flex items-center justify-center gap-1.5 px-3 py-2.5 bg-red-50 text-red-700 hover:bg-red-100 border border-red-200 rounded-xl text-sm font-medium transition-colors">
                        <i class="fa-solid fa-xmark text-xs"></i>Cancel
                    </button>
                </form>
            </div>

            {{-- Mobile Postpone Form --}}
            <div id="postpone-form-mobile-{{ $confirmation->id }}" class="hidden px-4 pb-4">
                <div class="p-4 bg-amber-50 rounded-xl border border-amber-200">
                    <form method="POST" action="{{ route('confirmations.mark-action', $confirmation) }}" class="space-y-3">
                        @csrf
                        <input type="hidden" name="action" value="postponed">
                        <div>
                            <label class="block text-xs font-medium text-amber-800 mb-1.5">
                                <i class="fa-solid fa-calendar-plus mr-1"></i>Postpone to (date &amp; time)
                            </label>
                            <input type="datetime-local" name="postponed_date"
                                value="{{ now()->addDay()->format('Y-m-d\TH:i') }}" required
                                class="w-full px-3 py-2 text-sm border border-amber-300 rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-amber-400 text-gray-800">
                        </div>
                        <div class="flex gap-2">
                            <button type="submit"
                                class="flex-1 flex items-center justify-center gap-1.5 px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white text-sm font-medium rounded-xl transition-colors">
                                <i class="fa-solid fa-floppy-disk text-xs"></i>Save Postpone
                            </button>
                            <button type="button"
                                onclick="togglePostponeFormMobile('{{ $confirmation->id }}')"
                                class="flex-1 px-4 py-2 bg-white hover:bg-gray-50 text-gray-600 text-sm font-medium rounded-xl border border-gray-300 transition-colors">
                                Cancel
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            @endif

            {{-- View Button --}}
            <div class="px-4 pb-4">
                <a href="{{ route('confirmations.show', $confirmation) }}"
                    class="w-full flex items-center justify-center gap-1.5 px-3 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-600 border border-gray-200 rounded-xl text-sm font-medium transition-colors">
                    <i class="fa-solid fa-eye text-xs"></i>View Details
                </a>
            </div>

        </div>
        @empty
        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-12 text-center">
            <i class="fa-regular fa-calendar-xmark text-5xl text-gray-200 mb-4 block"></i>
            <p class="text-gray-400 font-medium">No confirmations found</p>
            <p class="text-gray-300 text-xs mt-1">Try changing your filters</p>
        </div>
        @endforelse
    </div>

    {{-- ─── Pagination ──────────────────────────────────────────── --}}
    @if($confirmations->hasPages())
    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm px-5 py-3">
        {{ $confirmations->appends(request()->query())->links() }}
    </div>
    @endif

</div>

<script>
    function togglePostponeForm(id) {
        const row = document.getElementById('postpone-form-' + id);
        if (row) row.classList.toggle('hidden');
    }

    function togglePostponeFormMobile(id) {
        const div = document.getElementById('postpone-form-mobile-' + id);
        if (div) div.classList.toggle('hidden');
    }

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