@php
    $rootAttributes = [
        'name',
        'form',
        'required',
        'disabled',
        'read-only',
        'default-value',
        'value',
        'min',
        'max',
        'step',
        'large-step',
        'small-step',
        'locale',
        'wheel',
        'class',
    ];
    $isModeled = $attributes->whereStartsWith(['wire:model', 'x-model'])->isNotEmpty();
    $isLivewire = $attributes->whereStartsWith('wire:model')->isNotEmpty();
    $modelAttributes = $attributes->whereStartsWith(['wire:model', 'x-model']);
    $buttonClasses = 'flex items-center justify-center px-2.5 text-zinc-400 outline-none hover:text-zinc-600 data-disabled:pointer-events-none data-disabled:opacity-50 dark:text-zinc-500 dark:hover:text-zinc-200';
@endphp

<ui-number-input
    @if ($isModeled)
        x-data="{ numberValue: null }"
        x-modelable="numberValue"
        x-effect="if ($el.value !== numberValue) $el.value = numberValue"
        x-on:input.self="numberValue = $el.value"
        x-on:change.self="numberValue = $el.value"
    @endif
    @if ($isLivewire)
        wire:ignore
        wire:key="number-input-{{ $attributes->get('disabled') ? 'disabled' : 'enabled' }}"
    @endif
    {{ $modelAttributes }}
    {{ $attributes->only($rootAttributes)->class('block w-full') }}
>
    <ui-number-input-group
        @class([
            'flex h-10 w-full items-stretch overflow-hidden rounded-lg border',
            'bg-white shadow-xs dark:bg-white/10 dark:shadow-none',
            'border-zinc-200 border-b-zinc-300/80 dark:border-white/10',
            'has-[input:focus-visible]:[outline-style:auto] has-[input:focus-visible]:outline-primary-600',
            'has-data-invalid:border-red-500 dark:has-data-invalid:border-red-500',
            'data-disabled:shadow-none dark:data-disabled:bg-white/[7%]',
        ])
    >
        <ui-number-input-decrement>
            <button type="button" aria-label="Decrease" class="{{ $buttonClasses }}">
                <x-icon :name="Tabler::Minus" size="size-4" />
            </button>
        </ui-number-input-decrement>

        <ui-number-input-control>
            {{-- ui-sdk writes the formatted value here; the default is here for the first paint --}}
            <input
                @if ($attributes->has('default-value')) value="{{ $attributes->get('default-value') }}" @endif
                {{
                    $attributes->except([...$rootAttributes, ...array_keys($modelAttributes->getAttributes())])->class([
                        'block h-full min-w-0 flex-1 appearance-none bg-transparent px-1 text-center outline-none',
                        'text-base leading-[1.375rem] tabular-nums sm:text-sm',
                        'text-zinc-700 placeholder-zinc-400 disabled:text-zinc-500 disabled:placeholder-zinc-400/70',
                        'dark:text-zinc-300 dark:placeholder-zinc-400 dark:disabled:text-zinc-400 dark:disabled:placeholder-zinc-500',
                    ])
                }}
            />
        </ui-number-input-control>

        <ui-number-input-increment>
            <button type="button" aria-label="Increase" class="{{ $buttonClasses }}">
                <x-icon :name="Tabler::Plus" size="size-4" />
            </button>
        </ui-number-input-increment>
    </ui-number-input-group>
</ui-number-input>
