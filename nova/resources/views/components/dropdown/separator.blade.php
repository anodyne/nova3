<ui-menu-separator wire:ignore.self
    {{
        $attributes->class([
            '-mx-1 my-1 h-px',
            'bg-zinc-950/10 dark:bg-white/10' => ! config()->boolean('nova.inverted_menus'),
            'bg-white/10' => config()->boolean('nova.inverted_menus'),
        ])
    }}
></ui-menu-separator>
