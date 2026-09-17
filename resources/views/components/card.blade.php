@props([
    'title' => '',
    'subtitle' => '',
    'icon' => '',
    'action' => '',
])

<div class="bg-white rounded-2xl shadow-xl border border-slate-200 p-6 {{ $attributes->get('class') }}">
    @if($title || $subtitle || $action)
        <div class="flex items-start justify-between mb-4">
            <div class="flex items-start gap-4">
                @if($icon)
                    <div class="p-3 bg-primary-100 text-primary-600 rounded-xl">
                        {!! $icon !!}
                    </div>
                @endif
                <div>
                    @if($title)
                        <h3 class="text-lg font-semibold text-slate-900">{{ $title }}</h3>
                    @endif
                    @if($subtitle)
                        <p class="text-sm text-slate-600 mt-1">{{ $subtitle }}</p>
                    @endif
                </div>
            </div>
            @if($action)
                <div>{{ $action }}</div>
            @endif
        </div>
    @endif
    
    {{ $slot }}
</div>
