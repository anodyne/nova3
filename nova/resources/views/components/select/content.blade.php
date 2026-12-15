{{-- keep-mounted leaves the items in the page while closed, so the trigger can show their labels and Livewire can morph them --}}
<ui-select-content
    wire:ignore.self
    keep-mounted
    {{
        $attributes->merge(['side-offset' => 4])->class([
            'isolate flex min-w-(--anchor-width) outline-none max-w-[min(--spacing(96),var(--available-width))] flex-col p-1',
            'max-h-[min(--spacing(80),var(--available-height))] overflow-y-auto overscroll-contain',

            // With a search field, only the list scrolls
            'has-[>ui-select-list]:overflow-hidden',

            'rounded-xl bg-white text-sm text-zinc-800 shadow-sm ring-1 ring-zinc-950/10',
            'dark:bg-zinc-900 dark:text-white dark:ring-white/10',

            // Open and close animation
            'origin-(--transform-origin) transition-[opacity,scale] duration-150',
            'data-starting-style:scale-96 data-starting-style:opacity-0',
            'data-ending-style:scale-96 data-ending-style:opacity-0',
            'motion-reduce:transition-none',
        ])
    }}
>
    {{ $slot }}
</ui-select-content>
