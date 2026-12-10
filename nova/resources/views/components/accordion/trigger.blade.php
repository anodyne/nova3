@aware([
    'value' => null,
    'defaultValue' => null,
])

@php
    $isOpen = filled($value) && in_array((string) $value, explode(',', (string) $defaultValue), true);
@endphp

<ui-accordion-header wire:ignore.self class="block">
    <h3>
        <ui-accordion-trigger wire:ignore.self>
            <button
                type="button"
                wire:ignore.self
                aria-expanded="{{ $isOpen ? 'true' : 'false' }}"
                {{
                    $attributes->class([
                        'group flex w-full cursor-pointer items-center justify-between gap-6 text-start text-sm font-medium outline-none',
                        'text-zinc-800 dark:text-white',
                        'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600',
                        'data-disabled:cursor-default data-disabled:text-zinc-400',
                    ])
                }}
            >
                <span class="flex-1">{{ $slot }}</span>
                <x-icon
                    :name="Tabler::ChevronDown"
                    size="size-4"
                    class="shrink-0 text-zinc-300 transition-transform group-hover:text-zinc-800 group-aria-expanded:rotate-180 group-aria-expanded:text-zinc-800 motion-reduce:transition-none dark:text-zinc-400 dark:group-hover:text-white dark:group-aria-expanded:text-white"
                />
            </button>
        </ui-accordion-trigger>
    </h3>
</ui-accordion-header>
