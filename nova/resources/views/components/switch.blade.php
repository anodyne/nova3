@props([
    'size' => 'md',
])

@php
    $isModeled = $attributes->whereStartsWith(['wire:model', 'x-model'])->isNotEmpty();
    $isLivewire = $attributes->whereStartsWith('wire:model')->isNotEmpty();
@endphp

<ui-switch
    @if ($isModeled)
        x-data="{ switchChecked: @js((bool) $attributes->get('default-checked')) }"
        x-modelable="switchChecked"
        x-effect="$el.checked = switchChecked"
        x-on:change="switchChecked = $el.checked"
    @endif
    @if ($isLivewire)
        wire:ignore
        wire:key="switch-{{ $attributes->get('disabled') ? 'disabled' : 'enabled' }}"
    @endif
    {{
        $attributes->class([
            'relative inline-flex shrink-0 items-center cursor-pointer transition-colors',
            'h-4.5 w-8 rounded-full ring-1',
            'data-unchecked:bg-zinc-900/5 data-unchecked:dark:bg-white/5 data-unchecked:ring-zinc-200 data-unchecked:dark:ring-white/10',
            'data-checked:bg-primary-600 data-checked:ring-primary-600',
        ])
    }}
>
    <ui-switch-thumb
        @class([
            'flex origin-center rounded-full size-4.5',
            'transition transform data-checked:translate-x-4',
            'bg-white ring-1 data-unchecked:ring-zinc-300 data-checked:ring-primary-600',
        ])
    ></ui-switch-thumb>
</ui-switch>
