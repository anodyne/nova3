@php
    $isModeled = $attributes->whereStartsWith(['wire:model', 'x-model'])->isNotEmpty();
    $modelAttributes = $attributes->whereStartsWith(['wire:model', 'x-model']);
@endphp

{{-- Livewire would strip the state attributes ui-sdk adds, so the group ignores its own attributes on morph --}}
<ui-radio-group
    wire:ignore.self
    @if ($isModeled)
        x-data="{ radioValue: null }"
        x-modelable="radioValue"
        x-effect="const nextValue = radioValue === null || radioValue === undefined ? null : String(radioValue); if ($el.value !== nextValue) $el.value = nextValue"
        x-on:valuechange="radioValue = $event.detail.value"
    @endif
    {{ $modelAttributes }}
    {{ $attributes->except(array_keys($modelAttributes->getAttributes()))->class('flex flex-col gap-3') }}
>
    {{ $slot }}
</ui-radio-group>
