@props([
    'value',
    'disabled' => false,
])

{{-- The radio holds only its indicator, so Livewire can leave all of it alone --}}
<ui-radio
    wire:ignore
    value="{{ $value }}"
    @if ($disabled) disabled @endif
    {{
        $attributes->class([
            'inline-flex size-[1.125rem] shrink-0 items-center justify-center rounded-full border shadow-xs',
            'border-zinc-300 bg-white dark:border-white/10 dark:bg-white/10',
            'data-checked:border-transparent data-checked:bg-(--color-accent) data-checked:shadow-none',
            'outline-offset-2 focus-visible:outline-2 focus-visible:outline-primary-600',
            'data-disabled:opacity-50 data-disabled:shadow-none',
            '[print-color-adjust:exact]',
        ])
    }}
>
    <ui-radio-indicator keep-mounted class="size-2 rounded-full bg-(--color-accent-foreground) not-data-checked:invisible"></ui-radio-indicator>
</ui-radio>
