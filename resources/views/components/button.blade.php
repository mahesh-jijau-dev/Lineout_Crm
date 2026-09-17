@props([
    'variant' => 'primary',
    'size' => 'md',
    'type' => 'button',
    'class' => '',
    'disabled' => false
])

@php
$baseClass = 'inline-flex items-center justify-center gap-2 font-semibold rounded-xl transition-all';

$variants = [
    'primary' => 'bg-primary-600 text-white hover:bg-primary-700 disabled:bg-primary-400',
    'secondary' => 'bg-slate-600 text-white hover:bg-slate-700 disabled:bg-slate-400',
    'danger' => 'bg-danger-600 text-white hover:bg-danger-700 disabled:bg-danger-400',
    'success' => 'bg-success-600 text-white hover:bg-success-700 disabled:bg-success-400',
    'warning' => 'bg-warning-600 text-white hover:bg-warning-700 disabled:bg-warning-400',
    'outline' => 'border-2 border-slate-300 text-slate-700 hover:bg-slate-50 disabled:opacity-50',
    'ghost' => 'text-slate-700 hover:bg-slate-100 disabled:opacity-50',
];

$sizes = [
    'sm' => 'px-3 py-1 text-sm',
    'md' => 'px-4 py-2 text-base',
    'lg' => 'px-6 py-3 text-lg',
];

$buttonClass = $baseClass . ' ' . ($variants[$variant] ?? $variants['primary']) . ' ' . ($sizes[$size] ?? $sizes['md']) . ' ' . $class;
@endphp

<button type="{{ $type }}" {{ $attributes->merge(['class' => $buttonClass]) }} {{ $disabled ? 'disabled' : '' }}>
    {{ $slot }}
</button>
