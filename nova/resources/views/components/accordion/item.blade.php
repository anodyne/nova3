@props([
    'value' => null,
])

<ui-accordion-item
    wire:ignore.self
    @if (filled($value)) value="{{ $value }}" @endif
    {{ $attributes->class(['block pt-4 pb-4 first:pt-0 last:pb-0', 'border-b border-zinc-800/10 last:border-b-0 dark:border-white/10']) }}
>
    {{ $slot }}
</ui-accordion-item>
