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
            //'relative inline-flex shrink-0 items-center cursor-pointer transition-colors',
            //'h-4.5 w-8 rounded-full ring-1',
            //'data-unchecked:bg-zinc-900/5 data-unchecked:dark:bg-white/5 data-unchecked:ring-zinc-200 data-unchecked:dark:ring-white/10',
            //'data-checked:bg-primary-600 data-checked:ring-primary-600',

            'group/switch peer relative inline-flex shrink-0 items-center overflow-clip',
            'p-(--shape-inset) [--shape-inset:2px]',
            'rounded-(--shape-outer)',
            'outline-2 outline-transparent outline-offset-1',
            'cursor-pointer',
            'transition-colors',
            'disabled:cursor-not-allowed disabled:bg-weak',
            'data-checked:disabled:bg-weak data-checked:disabled:ring-1 data-checked:disabled:ring-inset data-checked:disabled:ring-stroke-medium',
            'data-checked:bg-primary-solid data-checked:hover:bg-primary-solid-hover data-checked:active:bg-primary-solid-active',
            'data-unchecked:ring-1 data-unchecked:ring-inset data-unchecked:ring-stroke-medium',
            'bg-light hover:bg-medium active:bg-medium',
            'focus-visible:outline-focus-ring',
            'h-6 [--shape-outer:var(--radius-track-thick-24)] w-[46px]',
        ])
    }}
>
    <ui-switch-thumb
        @class([
            'pointer-events-none',
            'relative block ring-0',
            'transition-transform motion-reduce:transition-none',
            'bg-white group-disabled/switch:bg-disabled!',
            'data-checked:translate-x-[22px]',
            'rtl:data-checked:-translate-x-[22px]',
            'data-unchecked:translate-x-0',
            'rounded-inner [--shape-inner-max:10px] size-5',

            //'relative block ring-0 flex origin-center rounded-full size-4.5',
            //'transition transform data-checked:translate-x-4',
            //'bg-white ring-1 data-unchecked:ring-zinc-300 data-checked:ring-primary-600',
        ])
    ></ui-switch-thumb>
</ui-switch>