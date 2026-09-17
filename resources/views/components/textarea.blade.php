@props([
    'name' => '',
    'value' => '',
    'placeholder' => '',
    'label' => '',
    'error' => '',
    'required' => false,
    'rows' => 5,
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
    
    <textarea 
        name="{{ $name }}"
        rows="{{ $rows }}"
        placeholder="{{ $placeholder }}"
        {{ $required ? 'required' : '' }}
        {{ $attributes->merge([
            'class' => 'px-4 py-3 border rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all resize-vertical ' . 
                       ($error ? 'border-danger-300 bg-danger-50' : 'border-slate-300 bg-white')
        ]) }}
    >{{ $value }}</textarea>
    
    @if($error)
        <span class="text-sm text-danger-600 mt-1">{{ $error }}</span>
    @endif
</div>
