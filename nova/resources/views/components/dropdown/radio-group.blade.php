@php
    $modelAttributes = $attributes->whereStartsWith(['wire:model', 'x-model']);
    $isModeled = $modelAttributes->isNotEmpty();
@endphp

{{-- Livewire would strip the state attributes ui-sdk adds, so the group ignores its own attributes on morph --}}
<ui-menu-radio-group
    wire:ignore.self
    @if ($isModeled)
        x-data="{ radioValue: null }"
        x-modelable="radioValue"
        x-effect="const nextValue = radioValue === null || radioValue === undefined || radioValue === '' ? null : String(radioValue); if ($el.value !== nextValue) $el.value = nextValue"
        x-on:valuechange="radioValue = $event.detail.value"
    @endif
    {{ $modelAttributes }}
    {{ $attributes->except(array_keys($modelAttributes->getAttributes())) }}
>
    {{ $slot }}
</ui-menu-radio-group>
