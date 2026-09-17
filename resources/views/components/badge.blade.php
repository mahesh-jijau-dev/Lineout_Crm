@props([
    'variant' => 'primary',
    'size' => 'md',
])

@php
$variants = [
    'success' => 'bg-success-100 text-success-800',
    'error' => 'bg-danger-100 text-danger-800',
    'warning' => 'bg-warning-100 text-warning-800',
    'primary' => 'bg-primary-100 text-primary-800',
    'secondary' => 'bg-slate-100 text-slate-800',
    'info' => 'bg-blue-100 text-blue-800',
];

$sizes = [
    'sm' => 'px-2 py-1 text-xs',
    'md' => 'px-3 py-1 text-sm',
    'lg' => 'px-4 py-2 text-base',
];

$class = 'inline-flex items-center font-semibold rounded-full ' . 
         ($variants[$variant] ?? $variants['primary']) . ' ' . 
         ($sizes[$size] ?? $sizes['md']);
@endphp

<span {{ $attributes->merge(['class' => $class]) }}>
    {{ $slot }}
</span>
