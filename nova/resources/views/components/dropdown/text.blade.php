@props([
    'icon' => false,
])

<div
    {{
        $attributes->class([
            'block px-2 py-1.5 text-sm',
            'text-zinc-600 dark:text-zinc-300' => ! config()->boolean('nova.inverted_menus'),
            'text-white' => config()->boolean('nova.inverted_menus'),
        ])
    }}
>
    @if ($icon)
        <x-icon :name="$icon" size="sm" class="mr-3 text-gray-400" />
    @endif

    {{ $slot }}
</div>
