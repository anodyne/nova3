@props([
    'defaultValue' => null,
])

{{-- Livewire would strip the state attributes ui-sdk adds, so every part ignores its own attributes on morph --}}
<ui-tabs
    wire:ignore.self
    @if (filled($defaultValue)) default-value="{{ $defaultValue }}" @endif
    {{
        $attributes->class([
            'block',

            // Until the script runs, show only the first panel, which is the one ui-sdk selects without a default
            '[&:not(:defined)>ui-tabs-panel~ui-tabs-panel]:hidden' => blank($defaultValue),
        ])
    }}
>
    {{ $slot }}
</ui-tabs>
