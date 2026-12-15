@props([
    'unstyled' => false,
])

@php
    /**
     * Options the SDK reads from the <ui-popover-trigger> element rather than from its button.
     *
     * @var list<string> $triggerOptions
     */
    $triggerOptions = ['disabled', 'focusable-when-disabled', 'open-on-hover', 'delay', 'close-delay', 'for', 'payload'];
@endphp

<ui-popover-trigger wire:ignore.self {{ $attributes->only($triggerOptions) }}>
    <button
        type="button"
        wire:ignore.self
        {{
            $attributes->except($triggerOptions)->class($unstyled ? [] : [
                'inline-flex items-center gap-2 h-9 px-3 rounded-lg text-sm font-semibold',
                'bg-white text-zinc-950 shadow-xs inset-ring inset-ring-zinc-300',
                'dark:bg-zinc-900 dark:text-white dark:inset-ring-zinc-700',
                'hover:bg-zinc-50 dark:hover:bg-zinc-800',
                'data-open:bg-zinc-100 dark:data-open:bg-zinc-800',
                'outline-none focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-zinc-950 dark:focus-visible:outline-white',
                'disabled:opacity-50 aria-disabled:opacity-50',
                '[&_svg]:size-4 [&_svg]:shrink-0',
            ])
        }}
    >
        {{ $slot }}
    </button>
</ui-popover-trigger>
