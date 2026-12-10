@props([
    'defaultValue' => null,
])

{{-- wire:ignore.self keeps the open state ui-sdk writes when a Livewire parent re-renders --}}
<ui-accordion
    wire:ignore.self
    @if (filled($defaultValue)) default-value="{{ $defaultValue }}" @endif
    {{ $attributes->class('block') }}
>
    {{ $slot }}
</ui-accordion>
