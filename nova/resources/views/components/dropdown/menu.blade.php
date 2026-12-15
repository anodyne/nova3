@props([
    'side' => 'bottom',
    'align' => 'start',
    'sideOffset' => 4,
    'alignOffset' => null,
    'collisionPadding' => null,
    'finalFocus' => null,
])

<ui-menu-content wire:ignore.self
    side="{{ $side }}"
    align="{{ $align }}"
    side-offset="{{ $sideOffset }}"
    @if (filled($alignOffset)) align-offset="{{ $alignOffset }}" @endif
    @if (filled($collisionPadding)) collision-padding="{{ $collisionPadding }}" @endif
    @if (filled($finalFocus)) final-focus="{{ $finalFocus }}" @endif
    {{
        $attributes->class([
            '[--dropdown-menu-padding:--spacing(1)]',
            'isolate w-max min-w-33 max-w-60 p-(--dropdown-menu-padding)',
            'max-h-(--available-height) overflow-y-auto overscroll-contain',
            'rounded-xl',
            'text-[13px]/[20px] font-medium text-start',

            // Open and close animation
            'origin-(--transform-origin) transition-[opacity,scale] duration-150',
            'data-starting-style:scale-96 data-starting-style:opacity-0',
            'data-ending-style:scale-96 data-ending-style:opacity-0',
            'motion-reduce:transition-none',

            // Items without an icon line up with the labels of items that have one
            '[&[data-has-icons]_[data-slot=menu-item]:not([data-has-icon])]:pl-8',

            'bg-white text-zinc-600 ring-1 ring-zinc-950/10 shadow-sm dark:bg-zinc-900 dark:text-zinc-300 dark:ring-white/10' => ! config()->boolean('nova.inverted_menus'),
            'bg-zinc-800 text-white ring-1 ring-zinc-950 shadow-sm' => config()->boolean('nova.inverted_menus'),
        ])
    }}
>
    {{ $slot }}
</ui-menu-content>
