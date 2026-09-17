@props([
    'type' => 'text',
    'name' => '',
    'value' => '',
    'placeholder' => '',
    'label' => '',
    'error' => '',
    'required' => false,
    'readonly' => false,
    'disabled' => false,
])

<div class="flex flex-col">
    @if($label)
        <label class="text-sm font-semibold text-slate-700 mb-2">
            {{ $label }}
            @if($required)
                <span class="text-danger-600">*</span>
            @endif
        </label>
    @endif
    
    <input 
        type="{{ $type }}"
        name="{{ $name }}"
        value="{{ $value }}"
        placeholder="{{ $placeholder }}"
        {{ $required ? 'required' : '' }}
        {{ $readonly ? 'readonly' : '' }}
        {{ $disabled ? 'disabled' : '' }}
        {{ $attributes->merge([
            'class' => 'px-4 py-3 border rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all ' . 
                       ($error ? 'border-danger-300 bg-danger-50' : 'border-slate-300 bg-white') .
                       ($readonly || $disabled ? ' bg-slate-100 text-slate-500 cursor-not-allowed' : '')
        ]) }}
    />
    
    @if($error)
        <span class="text-sm text-danger-600 mt-1">{{ $error }}</span>
    @endif
</div>
