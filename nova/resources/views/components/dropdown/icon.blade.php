@props([
    'icon' => null,
])

<ui-menu-item-icon {{ $attributes->class('flex shrink-0 *:size-4') }}>
    @if (filled($icon))
        {{ svg($icon instanceof BackedEnum ? $icon->value : $icon) }}
    @else
        {{ $slot }}
    @endif
</ui-menu-item-icon>
