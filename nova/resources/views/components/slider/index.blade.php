@props([
    'min' => 0,
    'max' => 100,
])

@php
    $rootAttributes = [
        'name',
        'form',
        'required',
        'disabled',
        'read-only',
        'default-value',
        'value',
        'step',
        'large-step',
        'min-steps-between-thumbs',
        'locale',
        'class',
    ];
    $isModeled = $attributes->whereStartsWith(['wire:model', 'x-model'])->isNotEmpty();
    $isLivewire = $attributes->whereStartsWith('wire:model')->isNotEmpty();
    $modelAttributes = $attributes->whereStartsWith(['wire:model', 'x-model']);
@endphp

<ui-slider
    @if ($isModeled)
        x-data="{ sliderValue: null }"
        x-modelable="sliderValue"
        x-effect="if (sliderValue !== null && $el.value !== Number(sliderValue)) $el.value = Number(sliderValue)"
        x-on:valuechange="sliderValue = $event.detail.value"
    @endif
    @if ($isLivewire)
        wire:ignore
        wire:key="slider-{{ $attributes->get('disabled') ? 'disabled' : 'enabled' }}"
    @endif
    min="{{ $min }}"
    max="{{ $max }}"
    {{ $modelAttributes }}
    {{ $attributes->only($rootAttributes)->class('block w-full touch-none select-none data-disabled:opacity-50') }}
>
    <ui-slider-control class="flex h-5 w-full items-center">
        <ui-slider-track class="relative block h-1.5 w-full rounded-full bg-zinc-200 dark:bg-white/10">
            <ui-slider-indicator class="h-full rounded-full bg-(--color-accent)"></ui-slider-indicator>
            <ui-slider-thumb
                {{
                    $attributes->except([...$rootAttributes, ...array_keys($modelAttributes->getAttributes())])->class([
                        'block size-4 rounded-full bg-white shadow-[0px_1px_2px_0px_rgba(0,0,0,.05),0px_2px_4px_0px_rgba(0,0,0,.1)]',
                        'ring ring-black/15 dark:ring-black/30',
                        'has-focus-visible:outline-2 has-focus-visible:outline-offset-2 has-focus-visible:outline-primary-600',
                    ])
                }}
            ></ui-slider-thumb>
        </ui-slider-track>
    </ui-slider-control>

    @if ($slot->isNotEmpty())
        <div aria-hidden="true" class="relative mt-2 h-4 select-none">
            {{ $slot }}
        </div>
    @endif
</ui-slider>
