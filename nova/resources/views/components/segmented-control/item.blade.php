@props([
    'icon' => null,
])

<ui-segmented-control-item
    {{
        $attributes->class([
            'flex items-center justify-center gap-1.5 px-3 text-sm cursor-default font-medium',
            'data-checked:text-zinc-950 data-checked:dark:text-white',
            'data-unchecked:text-zinc-500 data-unchecked:dark:text-zinc-400',
        ])
    }}
>
    @if (filled($icon))
        <span class="flex shrink-0 *:size-5">{{ svg($icon) }}</span>
    @endif

    <span>{{ $slot }}</span>
</ui-segmented-control-item>
