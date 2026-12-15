@props([
    'icon' => null,
])

<ui-segmented-control-item
    wire:ignore.self
    {{
        $attributes->class([
            'flex items-center justify-center gap-1.5 px-3 text-sm cursor-default font-medium',
            'data-checked:text-zinc-950 data-checked:dark:text-white',
            'data-unchecked:text-zinc-500 data-unchecked:dark:text-zinc-400',
        ])
    }}
>
    @if ($icon instanceof BackedEnum)
        <x-icon :name="$icon" size="sm" class="shrink-0" />
    @elseif (filled($icon))
        <span class="flex shrink-0 *:size-5">{{ svg($icon) }}</span>
    @endif

    <span>{{ $slot }}</span>
</ui-segmented-control-item>
