{{-- keep-mounted leaves the content in the page while closed, so Livewire can morph it and its fields keep their state --}}
<ui-popover-content
    wire:ignore.self
    keep-mounted
    {{
        $attributes->merge(['side-offset' => 4, 'align' => 'start'])->class([
            'isolate max-w-(--available-width) max-h-(--available-height) overflow-y-auto overscroll-contain',
            'rounded-xl bg-white text-sm text-zinc-800 shadow-sm ring-1 ring-zinc-950/10 outline-none',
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
</ui-popover-content>
