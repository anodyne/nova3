@php
    $rootAttributes = ['name', 'form', 'required', 'disabled', 'read-only', 'default-value', 'default-visible', 'value', 'visible', 'class'];
    $isLivewire = $attributes->whereStartsWith('wire:model')->isNotEmpty();
@endphp

<ui-password-input
    @if ($isLivewire) wire:ignore @endif
    {{
        $attributes->only($rootAttributes)->class([
            'flex h-10 w-full items-stretch overflow-hidden rounded-lg border',
            'bg-white shadow-xs dark:bg-white/10 dark:shadow-none',
            'border-zinc-200 border-b-zinc-300/80 dark:border-white/10',
            'has-[input:focus-visible]:[outline-style:auto] has-[input:focus-visible]:outline-primary-600',
            'has-data-invalid:border-red-500 dark:has-data-invalid:border-red-500',
            'data-disabled:shadow-none dark:data-disabled:bg-white/[7%]',
        ])
    }}
>
    {{-- ui-sdk writes these onto the input itself; they're here for the first paint and forms without JS --}}
    <input
        type="password"
        @if ($attributes->has('name')) name="{{ $attributes->get('name') }}" @endif
        {{
            $attributes->except($rootAttributes)->class([
                'block h-full min-w-0 flex-1 appearance-none bg-transparent py-2 ps-3 outline-none',
                'text-base leading-[1.375rem] sm:text-sm',
                'text-zinc-700 placeholder-zinc-400 disabled:text-zinc-500 disabled:placeholder-zinc-400/70',
                'dark:text-zinc-300 dark:placeholder-zinc-400 dark:disabled:text-zinc-400 dark:disabled:placeholder-zinc-500',
            ])
        }}
    />

    <ui-password-input-toggle class="flex">
        <button
            type="button"
            aria-label="Show password"
            class="group flex items-center justify-center px-2.5 text-zinc-400 outline-none hover:text-zinc-600 focus-visible:text-zinc-800 dark:text-zinc-500 dark:hover:text-zinc-200 dark:focus-visible:text-white"
        >
            <x-icon :name="Keyline::Eye" size="size-4" class="group-aria-pressed:hidden" />
            <x-icon :name="Keyline::EyeOff" size="size-4" class="hidden group-aria-pressed:block" />
        </button>
    </ui-password-input-toggle>
</ui-password-input>
