@php
    $itemClasses = [
        'flex items-center gap-2 h-8 pl-2 pr-3',
        'select-none outline-none cursor-default',
        'rounded-[calc(var(--radius-xl)-var(--dropdown-menu-padding))]',

        // Text color
        'text-zinc-950 dark:text-white',
        'data-destructive:text-red-600 dark:data-destructive:text-red-400',

        // Highlight
        'data-highlighted:bg-zinc-950/5 dark:data-highlighted:bg-white/10',
        'data-destructive:data-highlighted:bg-red-500/10 dark:data-destructive:data-highlighted:bg-red-400/15',

        // Disabled and pending
        'data-disabled:opacity-50',
        'data-pending:opacity-60 data-pending:cursor-progress',
    ];
@endphp

{{-- The check shows on the item that is its group’s value; Livewire leaves the state ui-sdk adds alone --}}
<ui-menu-radio-item wire:ignore.self {{ $attributes->class($itemClasses) }}>
    <ui-menu-item-indicator wire:ignore keep-mounted class="flex shrink-0 not-data-checked:invisible">
        <x-icon :name="Tabler::Check" size="size-4" />
    </ui-menu-item-indicator>

    <span class="flex min-w-0 flex-1 items-center gap-2">{{ $slot }}</span>
</ui-menu-radio-item>
