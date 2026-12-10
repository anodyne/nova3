@props([
    'label',
    'copyable' => false,
])

<x-field>
    <x-field.label>{{ $label }}</x-field.label>

    <div @class([
        'relative flex items-center gap-1' => $copyable,
    ])>
        {{ $slot }}

        @if ($copyable)
            <x-button.copy size="sm" inset="top bottom" />
        @endif
    </div>
</x-field>
