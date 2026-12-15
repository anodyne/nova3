<ui-combobox-item
    wire:ignore.self
    {{
        $attributes->class([
            'flex items-center gap-2 rounded-lg py-1.5 ps-2 pe-3',
            'cursor-default select-none outline-none',
            'data-highlighted:bg-zinc-950/5 dark:data-highlighted:bg-white/10',
            'data-disabled:opacity-50',
        ])
    }}
>
    <ui-combobox-item-indicator wire:ignore keep-mounted class="flex shrink-0 not-data-selected:invisible">
        <x-icon :name="Tabler::Check" size="size-4" />
    </ui-combobox-item-indicator>

    <span class="flex min-w-0 flex-1 items-center gap-2">{{ $slot }}</span>
</ui-combobox-item>
