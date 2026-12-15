<ui-select-input
    wire:ignore.self
    class="-mx-1 -mt-1 mb-1 flex shrink-0 items-center gap-2 border-b border-zinc-950/10 px-3 dark:border-white/10"
>
    <x-icon :name="Tabler::Search" size="size-4" class="shrink-0 text-zinc-400" />

    <input
        type="text"
        {{
            $attributes->merge(['aria-label' => $attributes->get('placeholder', 'Search')])->class([
                'h-10 w-full min-w-0 bg-transparent text-base outline-none sm:text-sm',
                'text-zinc-800 placeholder-zinc-400 dark:text-white',
            ])
        }}
    />
</ui-select-input>
