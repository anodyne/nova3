@props([
    'href' => null,
    'form' => null,
])

@php
    $isInverted = config()->boolean('nova.inverted_menus');

    /**
     * Options the SDK reads from the <ui-menu-item> element itself, even when it renders as its child link.
     *
     * @var list<string> $itemOptions
     */
    $itemOptions = ['value', 'label', 'disabled', 'destructive', 'shortcut', 'close-on-select'];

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

@if ($href)
    <ui-menu-item wire:ignore.self as-child {{ $attributes->only($itemOptions) }}>
        <a href="{{ $href }}" wire:ignore.self {{ $attributes->except($itemOptions)->class($itemClasses) }}>
            {{ $slot }}
        </a>
    </ui-menu-item>
@elseif ($form)
    <ui-menu-item wire:ignore.self as-child {{ $attributes->only($itemOptions) }}>
        <button type="submit" form="{{ $form }}" wire:ignore.self {{ $attributes->except($itemOptions)->class(['w-full', ...$itemClasses]) }}>
            {{ $slot }}
        </button>
    </ui-menu-item>
@else
    <ui-menu-item wire:ignore.self {{ $attributes->class($itemClasses) }}>
        {{ $slot }}
    </ui-menu-item>
@endif
