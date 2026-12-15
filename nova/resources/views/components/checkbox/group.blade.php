@php
    $modelAttributes = $attributes->whereStartsWith(['wire:model', 'x-model']);
    $isModeled = $modelAttributes->isNotEmpty();
@endphp

{{-- Livewire would strip the state attributes ui-sdk adds, so the group ignores its own attributes on morph --}}
<ui-checkbox-group
    wire:ignore.self
    @if ($isModeled)
        x-data="{ checkboxValue: [] }"
        x-modelable="checkboxValue"
        x-effect="const nextValue = Array.from(checkboxValue ?? [], String); if ($el.value.join() !== nextValue.join()) $el.value = nextValue"
        x-on:valuechange="checkboxValue = $event.detail.value"
    @endif
    {{ $modelAttributes }}
    {{ $attributes->except(array_keys($modelAttributes->getAttributes()))->class('flex flex-col gap-3') }}
>
    {{ $slot }}
</ui-checkbox-group>
