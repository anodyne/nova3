@php
    /**
     * The trigger wraps the page's own button or link. ui-sdk names it with the tooltip and sets its open state,
     * which Livewire would otherwise strip on morph.
     */
    $control = new Illuminate\Support\HtmlString(
        preg_replace('/^(\s*<(?:button|a)\b)/', '$1 wire:ignore.self', (string) $slot, 1)
    );
@endphp

<ui-tooltip-trigger wire:ignore.self {{ $attributes->class('inline-flex') }}>
    {{ $control }}
</ui-tooltip-trigger>
