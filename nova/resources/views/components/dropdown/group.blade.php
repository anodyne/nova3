@php
    $modelAttributes = $attributes->whereStartsWith(['wire:model', 'x-model']);
    $isModeled = $modelAttributes->isNotEmpty();
@endphp

{{--
    Bound to a model, the group holds the values of its checked checkbox items as a list. The items'
    events don't bubble, so the group listens for them on the way down. It writes each item's checked
    attribute rather than the property: clearing the property removes the attribute, and the item then
    falls back to the state its last click left.
--}}
<ui-menu-group wire:ignore.self
    @if ($isModeled)
        x-data="{ checkedValues: [] }"
        x-modelable="checkedValues"
        x-effect="const values = Array.from(checkedValues ?? [], String); $el.querySelectorAll('ui-menu-checkbox-item').forEach((item) => { const isChecked = String(values.includes(item.getAttribute('value'))); if (item.getAttribute('checked') !== isChecked) item.setAttribute('checked', isChecked) })"
        x-on:checkedchange.capture="const value = $event.target.getAttribute('value'); const otherValues = Array.from(checkedValues ?? [], String).filter((checkedValue) => checkedValue !== value); checkedValues = $event.detail.value === true ? [...otherValues, value] : otherValues"
    @endif
    {{ $modelAttributes }}
    {{ $attributes->except(array_keys($modelAttributes->getAttributes())) }}
>
    {{ $slot }}
</ui-menu-group>
