@php
    $modelAttributes = $attributes->whereStartsWith(['wire:model', 'x-model']);
    $isModeled = $modelAttributes->isNotEmpty();
    $isMultiple = filled($attributes->get('multiple')) && $attributes->get('multiple') !== 'false';

    // A select that brings its own content is fully composed; a bare list of items gets the standard trigger and content
    $isComposed = str_contains((string) $slot, '<ui-select-content');
@endphp

{{-- Livewire would strip the state attributes ui-sdk adds, so the select ignores its own attributes on morph --}}
<ui-select
    wire:ignore.self
    @if ($isModeled)
        x-data="{ selectValue: null }"
        x-modelable="selectValue"
        @if ($isMultiple)
            x-effect="const nextValue = Array.from(selectValue ?? [], String); if (Array.from($el.value ?? []).join() !== nextValue.join()) $el.value = nextValue"
        @else
            x-effect="const nextValue = selectValue === null || selectValue === undefined || selectValue === '' ? null : String(selectValue); if ($el.value !== nextValue) $el.value = nextValue"
        @endif
        x-on:valuechange="selectValue = $event.detail.value"
    @endif
    {{ $modelAttributes }}
    {{ $attributes->except(array_keys($modelAttributes->getAttributes()))->class('relative block w-full') }}
>
    @if ($isComposed)
        {{ $slot }}
    @else
        <x-select.trigger />

        <x-select.content>
            {{ $slot }}
        </x-select.content>
    @endif
</ui-select>
