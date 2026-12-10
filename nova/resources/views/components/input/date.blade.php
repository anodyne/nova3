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
        'unavailable',
        'today',
        'time-zone',
        'locale',
        'week-starts-on',
        'weekday-format',
        'month-format',
        'fixed-weeks',
        'show-outside-days',
        'default-month',
        'month',
        'close-on-select',
        'presentation',
        'dismissible',
        'class',
    ];
    $modelAttributes = $attributes->whereStartsWith(['wire:model', 'x-model']);
    $isModeled = $modelAttributes->isNotEmpty();
    $isLivewire = $attributes->whereStartsWith('wire:model')->isNotEmpty();
    $iconButtonClasses = 'flex items-center justify-center text-zinc-400 outline-none hover:text-zinc-600 focus-visible:text-zinc-800 data-disabled:pointer-events-none data-disabled:opacity-50 dark:text-zinc-500 dark:hover:text-zinc-200 dark:focus-visible:text-white';
@endphp

<ui-date-picker
    @if ($isModeled)
        x-data="{ dateValue: null }"
        x-modelable="dateValue"
        x-effect="const nextValue = dateValue || null; if ($el.value !== nextValue) $el.value = nextValue"
        x-on:valuechange="dateValue = $event.detail.value"
    @endif
    @if ($isLivewire)
        wire:ignore
        wire:key="date-picker-{{ $attributes->get('disabled') ? 'disabled' : 'enabled' }}"
    @endif
    {{ $modelAttributes }}
    {{ $attributes->only($rootAttributes)->class('block w-full') }}
>
    <div
        @class([
            'flex h-10 w-full items-stretch overflow-hidden rounded-lg border',
            'bg-white shadow-xs dark:bg-white/10 dark:shadow-none',
            'border-zinc-200 border-b-zinc-300/80 dark:border-white/10',
            'has-[input:focus-visible]:[outline-style:auto] has-[input:focus-visible]:outline-primary-600',
            'in-data-invalid:border-red-500 dark:in-data-invalid:border-red-500 has-data-invalid:border-red-500 dark:has-data-invalid:border-red-500',
            'in-data-disabled:shadow-none dark:in-data-disabled:bg-white/[7%]',
        ])
    >
        <ui-date-picker-input class="flex min-w-0 flex-1">
            {{-- ui-sdk formats the date for the locale; the ISO default is here for the first paint --}}
            <input
                @if ($attributes->has('default-value')) value="{{ $attributes->get('default-value') }}" @endif
                {{
                    $attributes->except([...$rootAttributes, ...array_keys($modelAttributes->getAttributes())])->class([
                        'block h-full min-w-0 flex-1 appearance-none bg-transparent py-2 ps-3 outline-none',
                        'text-base leading-[1.375rem] tabular-nums sm:text-sm',
                        'text-zinc-700 placeholder-zinc-400 disabled:text-zinc-500 disabled:placeholder-zinc-400/70',
                        'dark:text-zinc-300 dark:placeholder-zinc-400 dark:disabled:text-zinc-400 dark:disabled:placeholder-zinc-500',
                    ])
                }}
            />
        </ui-date-picker-input>

        <ui-date-picker-trigger class="flex">
            <button type="button" class="{{ $iconButtonClasses }} px-2.5">
                <x-icon :name="Tabler::Calendar" size="size-4" />
            </button>
        </ui-date-picker-trigger>
    </div>

    <ui-date-picker-content
        hidden
        side-offset="4"
        align="start"
        @class([
            'isolate z-50 w-max rounded-xl p-3',
            'bg-white text-zinc-700 shadow-sm ring-1 ring-zinc-950/10 dark:bg-zinc-900 dark:text-zinc-300 dark:ring-white/10',
            'origin-(--transform-origin) transition-[opacity,scale] duration-150',
            'data-starting-style:scale-96 data-starting-style:opacity-0',
            'data-ending-style:scale-96 data-ending-style:opacity-0',
            'motion-reduce:transition-none',
        ])
    >
        <div class="mb-2 flex items-center gap-2">
            <ui-calendar-heading class="flex-1 ps-1 text-sm font-semibold text-zinc-800 dark:text-white"></ui-calendar-heading>

            <ui-calendar-previous>
                <button type="button" class="{{ $iconButtonClasses }} size-8 rounded-md hover:bg-zinc-800/5 dark:hover:bg-white/10">
                    <x-icon :name="Tabler::ChevronLeft" size="size-4" class="rtl:rotate-180" />
                </button>
            </ui-calendar-previous>

            <ui-calendar-next>
                <button type="button" class="{{ $iconButtonClasses }} size-8 rounded-md hover:bg-zinc-800/5 dark:hover:bg-white/10">
                    <x-icon :name="Tabler::ChevronRight" size="size-4" class="rtl:rotate-180" />
                </button>
            </ui-calendar-next>
        </div>

        <ui-calendar-grid class="border-separate border-spacing-0.5">
            <ui-calendar-weekdays>
                <template>
                    <ui-calendar-weekday
                        class="size-9 text-center align-middle text-xs font-medium text-zinc-500 dark:text-zinc-400"
                    ></ui-calendar-weekday>
                </template>
            </ui-calendar-weekdays>
            <ui-calendar-weeks>
                <template>
                    <ui-calendar-day
                        @class([
                            'size-9 cursor-default rounded-lg text-center align-middle text-sm tabular-nums outline-none',
                            'hover:bg-zinc-800/5 dark:hover:bg-white/10',
                            'focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-primary-600',
                            'data-today:font-semibold data-today:text-primary-600 dark:data-today:text-primary-400',
                            'data-outside:text-zinc-400 dark:data-outside:text-zinc-500',
                            'data-unavailable:line-through',
                            'data-disabled:pointer-events-none data-disabled:opacity-40',
                            'data-selected:bg-(--color-accent) data-selected:text-(--color-accent-foreground) data-selected:hover:bg-(--color-accent)',
                        ])
                    ></ui-calendar-day>
                </template>
            </ui-calendar-weeks>
        </ui-calendar-grid>
    </ui-date-picker-content>
</ui-date-picker>
