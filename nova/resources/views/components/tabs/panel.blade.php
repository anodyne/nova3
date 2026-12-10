@aware([
    'defaultValue' => null,
])

@props([
    'value',
])

<ui-tabs-panel
    wire:ignore.self
    value="{{ $value }}"
    {{-- Hidden from the first paint, so the page doesn't show every panel before the script runs --}}
    @if (filled($defaultValue) && $defaultValue !== $value) hidden @endif
    {{ $attributes->class('block focus-visible:outline-none') }}
>
    {{ $slot }}
</ui-tabs-panel>
