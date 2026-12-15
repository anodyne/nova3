{{-- Opens the list without typing, from the end of the field --}}
<ui-combobox-trigger wire:ignore.self class="absolute end-0 top-0 flex h-10">
    <button
        type="button"
        {{
            $attributes->merge(['aria-label' => 'Show options'])->class([
                'flex items-center justify-center px-2.5',
                'text-zinc-400 hover:text-zinc-600 dark:text-zinc-500 dark:hover:text-zinc-200',
                'outline-none focus-visible:text-zinc-800 dark:focus-visible:text-white',
            ])
        }}
    >
        <x-icon :name="Tabler::Selector" size="size-4" />
    </button>
</ui-combobox-trigger>
