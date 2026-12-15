{{-- Plain text only: a tooltip can't be focused, so anything interactive belongs in a popover --}}
<ui-tooltip-content
    wire:ignore.self
    {{
        $attributes->merge(['side-offset' => 6])->class([
            'isolate max-w-64 rounded-md px-2 py-1 text-xs/5 font-medium text-pretty',
            'bg-zinc-800 text-white shadow-sm dark:bg-zinc-700',

            // Open and close animation, skipped when moving straight from one tooltip to the next
            'origin-(--transform-origin) transition-[opacity,scale] duration-100',
            'data-starting-style:scale-95 data-starting-style:opacity-0',
            'data-ending-style:scale-95 data-ending-style:opacity-0',
            'data-instant:transition-none motion-reduce:transition-none',
        ])
    }}
>
    {{ $slot }}
</ui-tooltip-content>
