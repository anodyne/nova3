<ui-menu-group-label wire:ignore.self
    {{
        $attributes->class([
            'flex items-center px-2 h-8 text-xs cursor-default pointer-events-none',
            'text-zinc-500 dark:text-zinc-400' => ! config()->boolean('nova.inverted_menus'),
            'text-zinc-400' => config()->boolean('nova.inverted_menus'),
        ])
    }}
>
    {{ $slot }}
</ui-menu-group-label>
