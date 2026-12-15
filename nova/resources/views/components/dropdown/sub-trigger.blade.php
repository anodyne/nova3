@php
    $isInverted = config()->boolean('nova.inverted_menus');

    $itemClasses = [
        'flex items-center gap-2 h-8 pl-2 pr-3',
        'select-none outline-none cursor-default',
        'rounded-[calc(var(--radius-xl)-var(--dropdown-menu-padding))]',

        // Text color
        'text-white' => $isInverted,
        'text-zinc-950 dark:text-white' => ! $isInverted,
        'data-destructive:text-red-400' => $isInverted,
        'data-destructive:text-red-600 dark:data-destructive:text-red-400' => ! $isInverted,

        // Highlight
        'data-highlighted:bg-white/10 data-destructive:data-highlighted:bg-red-400/15' => $isInverted,
        'data-highlighted:bg-zinc-950/5 dark:data-highlighted:bg-white/10' => ! $isInverted,
        'data-destructive:data-highlighted:bg-red-500/10 dark:data-destructive:data-highlighted:bg-red-400/15' => ! $isInverted,

        // Disabled and pending
        'data-disabled:opacity-50',
        'data-pending:opacity-60 data-pending:cursor-progress',
    ];
@endphp

<ui-menu-sub-trigger wire:ignore.self {{ $attributes->class([...$itemClasses, 'data-open:bg-zinc-950/5 dark:data-open:bg-white/10' => ! $isInverted, 'data-open:bg-white/10' => $isInverted]) }}>
    <span class="flex min-w-0 flex-1 items-center gap-2">{{ $slot }}</span>

    <x-icon :name="Tabler::ChevronRight" size="size-4" class="ms-auto shrink-0 opacity-60 rtl:-scale-x-100" />
</ui-menu-sub-trigger>
