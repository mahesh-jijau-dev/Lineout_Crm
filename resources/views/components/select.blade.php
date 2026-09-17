@props([
    'name' => '',
    'value' => '',
    'label' => '',
    'error' => '',
    'required' => false,
    'options' => [],
    'placeholder' => 'Select an option',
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
    
    <select 
        name="{{ $name }}"
        {{ $required ? 'required' : '' }}
        {{ $attributes->merge([
            'class' => 'px-4 py-3 border rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all ' . 
                       ($error ? 'border-danger-300 bg-danger-50' : 'border-slate-300 bg-white')
        ]) }}
    >
        @if($placeholder)
            <option value="">{{ $placeholder }}</option>
        @endif
        
        {{ $slot }}
        
        @foreach($options as $key => $text)
            <option value="{{ $key }}" {{ $value == $key ? 'selected' : '' }}>{{ $text }}</option>
        @endforeach
    </select>
    
    @if($error)
        <span class="text-sm text-danger-600 mt-1">{{ $error }}</span>
    @endif
</div>
