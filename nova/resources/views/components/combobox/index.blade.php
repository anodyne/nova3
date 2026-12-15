@php
    $modelAttributes = $attributes->whereStartsWith(['wire:model', 'x-model']);
    $isModeled = $modelAttributes->isNotEmpty();
    $isMultiple = filled($attributes->get('multiple')) && $attributes->get('multiple') !== 'false';

    // A combobox that brings its own content is fully composed; a bare list of items gets the standard input and content
    $isComposed = str_contains((string) $slot, '<ui-combobox-content');

    /**
     * Native attributes that belong on the text field rather than the combobox, for the standard input.
     *
     * @var list<string> $inputAttributes
     */
    $inputAttributes = ['placeholder', 'autofocus', 'inputmode', 'spellcheck', 'enterkeyhint'];
@endphp

{{-- Livewire would strip the state attributes ui-sdk adds, so the combobox ignores its own attributes on morph --}}
<ui-combobox
    wire:ignore.self
    @if ($isModeled)
        x-data="{ comboboxValue: null }"
        x-modelable="comboboxValue"
        @if ($isMultiple)
            x-effect="const nextValue = Array.from(comboboxValue ?? [], String); if (Array.from($el.value ?? []).join() !== nextValue.join()) $el.value = nextValue"
        @else
            x-effect="const nextValue = comboboxValue === null || comboboxValue === undefined || comboboxValue === '' ? null : String(comboboxValue); if ($el.value !== nextValue) $el.value = nextValue"
        @endif
        x-on:valuechange="comboboxValue = $event.detail.value"
    @endif
    {{ $modelAttributes }}
    {{
        $attributes
            ->except([...array_keys($modelAttributes->getAttributes()), ...($isComposed ? [] : $inputAttributes)])
            ->class('relative block w-full')
    }}
>
    @if ($isComposed)
        {{ $slot }}
    @else
        @if ($isMultiple)
            <x-combobox.chips>
                <x-combobox.input :attributes="$attributes->only($inputAttributes)" />
            </x-combobox.chips>

            <x-combobox.chip />
        @else
            <x-combobox.input :attributes="$attributes->only($inputAttributes)" />
        @endif

        <x-combobox.content>
            <x-combobox.list>
                {{ $slot }}
            </x-combobox.list>
        </x-combobox.content>
    @endif
</ui-combobox>
