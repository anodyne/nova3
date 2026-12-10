@props([
    'value',
    'disabled' => false,
])

<ui-tabs-tab wire:ignore.self value="{{ $value }}" @if ($disabled) disabled @endif class="flex">
    <button
        type="button"
        wire:ignore.self
        {{
            $attributes->class([
                'z-10 flex h-max cursor-pointer items-center justify-center gap-2 rounded-lg px-3 py-2 text-sm font-semibold whitespace-nowrap transition duration-100 ease-linear',
                'text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300',
                'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600',
                'data-disabled:cursor-default data-disabled:opacity-50',

                // Selected (light mode)
                'data-selected:bg-white data-selected:text-gray-700 data-selected:shadow-xs data-selected:ring-1 data-selected:ring-gray-300 data-selected:ring-inset',

                // Selected (dark mode)
                'dark:data-selected:bg-gray-900 dark:data-selected:text-gray-300 dark:data-selected:ring-gray-700',
            ])
        }}
    >
        {{ $slot }}
    </button>
</ui-tabs-tab>
