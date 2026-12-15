@props([
    'part' => 'dialog',
])

{{-- The drawer fades its own backdrop as it slides, so only the dialog's gets a transition --}}
<ui-{{ $part }}-backdrop
    wire:ignore.self
    hidden
    @class([
        'fixed inset-0 bg-gray-950/30 backdrop-blur-xs',
        'transition-opacity duration-200 data-starting-style:opacity-0 data-ending-style:opacity-0 motion-reduce:transition-none' => $part === 'dialog',
    ])
></ui-{{ $part }}-backdrop>
