@props([
    'size' => 'md',
])

{{-- Livewire would strip the state attributes ui-sdk adds, so every part ignores its own attributes on morph --}}
<ui-segmented-control
    x-data
    wire:ignore.self
    x-on:valuechange="$dispatch('input', $event.detail.value)"
    {{
        $attributes->class([
            'relative isolate inline-flex rounded-lg',
            'h-8' => $size === 'sm',
            'h-10' => $size === 'md',
            'bg-zinc-900/2 inset-ring inset-ring-zinc-200 dark:inset-ring-zinc-800',
        ])
    }}
>
    <ui-segmented-control-indicator
        wire:ignore.self
        @class([
            'absolute -z-1 not-data-visible:invisible',
            'top-(--segmented-control-indicator-top) left-(--segmented-control-indicator-left) w-(--segmented-control-indicator-width) h-(--segmented-control-indicator-height)',
            'transition-[top,left,width,height] duration-150 data-[activation-direction=none]:transition-none',
            'bg-white dark:bg-zinc-900',
            'rounded-lg shadow-xs inset-ring inset-ring-zinc-300 dark:inset-ring-zinc-700',
        ])
    ></ui-segmented-control-indicator>
    {{ $slot }}
</ui-segmented-control>
