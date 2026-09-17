@props([
    'type' => 'info',
    'title' => '',
    'dismissible' => true,
])

@php
$colors = [
    'success' => 'bg-success-50 border-success-200 text-success-800',
    'error' => 'bg-danger-50 border-danger-200 text-danger-800',
    'warning' => 'bg-warning-50 border-warning-200 text-warning-800',
    'info' => 'bg-primary-50 border-primary-200 text-primary-800',
];

$icons = [
    'success' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>',
    'error' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4v.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>',
    'warning' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4v2m0 0v.01M12 3a9 9 0 110 18 9 9 0 010-18z"></path></svg>',
    'info' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>',
];
@endphp

<div x-data="{ open: true }" x-show="open" class="p-4 border rounded-xl {{ $colors[$type] ?? $colors['info'] }}">
    <div class="flex items-start gap-3">
        <div class="flex-shrink-0">
            {!! $icons[$type] ?? $icons['info'] !!}
        </div>
        <div class="flex-1">
            @if($title)
                <h3 class="font-semibold mb-1">{{ $title }}</h3>
            @endif
            <div>{{ $slot }}</div>
        </div>
        @if($dismissible)
            <button @click="open = false" class="flex-shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        @endif
    </div>
</div>
