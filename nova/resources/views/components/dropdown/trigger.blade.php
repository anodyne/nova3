@props([
    'unstyled' => false,
])

@php
    /**
     * Options the SDK reads from the <ui-menu-trigger> element rather than from its button.
     *
     * @var list<string> $triggerOptions
     */
    $triggerOptions = ['disabled', 'focusable-when-disabled', 'shortcut', 'for', 'payload'];

    // A trigger given its own button, like an <x-button>, uses that button rather than wrapping it in another
    $isComposed = str_starts_with(trim((string) $slot), '<button');

    // ui-sdk sets the button's state attributes, which Livewire would otherwise strip on morph
    $composedButton = $isComposed
        ? new Illuminate\Support\HtmlString(preg_replace('/^\s*<button/', '<button wire:ignore.self', (string) $slot, 1))
        : null;
@endphp

@if ($isComposed)
    <ui-menu-trigger wire:ignore.self {{ $attributes->only($triggerOptions) }}>
        {{ $composedButton }}
    </ui-menu-trigger>
@else
    <ui-menu-trigger wire:ignore.self {{ $attributes->only($triggerOptions) }}>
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
    </ui-menu-trigger>
@endif
