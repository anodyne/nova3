@aware([
    'min' => 0,
    'max' => 100,
])

@props([
    'value',
])

@php
    $position = $max > $min ? (($value - $min) / ($max - $min)) * 100 : 0;
@endphp

{{-- Thumbs are centred on their value, so each tick is centred on the same spot --}}
<div
    style="inset-inline-start: {{ $position }}%"
    {{
        $attributes->class([
            'absolute top-0 flex -translate-x-1/2 justify-center text-xs font-medium whitespace-nowrap rtl:translate-x-1/2',
            'text-zinc-400 dark:text-white/70',
        ])
    }}
>
    @if ($slot->isNotEmpty())
        {{ $slot }}
    @else
        <span class="h-1 w-px bg-black/25 dark:bg-white/25"></span>
    @endif
</div>
