@aware([
    'value' => null,
    'defaultValue' => null,
])

@php
    $isOpen = filled($value) && in_array((string) $value, explode(',', (string) $defaultValue), true);
@endphp

<ui-accordion-panel
    wire:ignore.self
    @unless ($isOpen) hidden @endunless
    @class([
        'h-(--accordion-panel-height) overflow-hidden transition-[height] duration-150 ease-out',
        'data-starting-style:h-0 data-ending-style:h-0 motion-reduce:transition-none',
    ])
>
    <div {{ $attributes->class('pt-2 text-sm text-zinc-500 dark:text-zinc-300') }}>
        {{ $slot }}
    </div>
</ui-accordion-panel>
