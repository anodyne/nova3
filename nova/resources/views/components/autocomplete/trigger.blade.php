{{-- Opens the suggestions without typing, from the end of the field --}}
<ui-autocomplete-trigger wire:ignore.self class="absolute inset-y-0 end-0 flex">
    <button
        type="button"
        {{
            $attributes->merge(['aria-label' => 'Show suggestions'])->class([
                'flex items-center justify-center px-2.5',
                'text-zinc-400 hover:text-zinc-600 dark:text-zinc-500 dark:hover:text-zinc-200',
                'outline-none focus-visible:text-zinc-800 dark:focus-visible:text-white',
            ])
        }}
    >
        <x-icon :name="Tabler::Selector" size="size-4" />
    </button>
</ui-autocomplete-trigger>
