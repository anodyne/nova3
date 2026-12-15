@php
    $modelAttributes = $attributes->whereStartsWith(['wire:model', 'x-model']);
    $isModeled = $modelAttributes->isNotEmpty();

    // An autocomplete that brings its own content is fully composed; a bare list of items gets the standard input and content
    $isComposed = str_contains((string) $slot, '<ui-autocomplete-content');

    /**
     * Native attributes that belong on the text field rather than the autocomplete, for the standard input.
     *
     * @var list<string> $inputAttributes
     */
    $inputAttributes = ['placeholder', 'autofocus', 'inputmode', 'maxlength', 'minlength', 'spellcheck', 'enterkeyhint'];
@endphp

{{-- Livewire would strip the state attributes ui-sdk adds, so the autocomplete ignores its own attributes on morph --}}
<ui-autocomplete
    wire:ignore.self
    @if ($isModeled)
        x-data="{ autocompleteValue: '' }"
        x-modelable="autocompleteValue"
        x-effect="const nextValue = autocompleteValue === null || autocompleteValue === undefined ? '' : String(autocompleteValue); if ($el.value !== nextValue) $el.value = nextValue"
        x-on:valuechange="autocompleteValue = $event.detail.value"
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
        <x-autocomplete.input :attributes="$attributes->only($inputAttributes)" />

        <x-autocomplete.content>
            <x-autocomplete.list>
                {{ $slot }}
            </x-autocomplete.list>
        </x-autocomplete.content>
    @endif
</ui-autocomplete>
