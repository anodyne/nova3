<ui-autocomplete-item
    wire:ignore.self
    {{
        $attributes->class([
            'flex items-center gap-2 rounded-lg px-2 py-1.5',
            'cursor-default select-none outline-none',
            'data-highlighted:bg-zinc-950/5 dark:data-highlighted:bg-white/10',
            'data-disabled:opacity-50',
        ])
    }}
>
    {{ $slot }}
</ui-autocomplete-item>
