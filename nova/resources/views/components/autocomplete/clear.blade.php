{{-- Sits at the end of the field, before the trigger when there is one, and hides while the field is empty --}}
<ui-autocomplete-clear
    wire:ignore.self
    keep-mounted
    class="absolute inset-y-0 end-0 flex in-[ui-autocomplete:has(>ui-autocomplete-trigger)]:end-8 in-[ui-autocomplete:has(input:placeholder-shown)]:hidden"
>
    <button
        type="button"
        {{
            $attributes->merge(['aria-label' => 'Clear'])->class([
                'flex items-center justify-center px-2.5',
                'text-zinc-400 hover:text-zinc-600 dark:text-zinc-500 dark:hover:text-zinc-200',
                'outline-none focus-visible:text-zinc-800 dark:focus-visible:text-white',
            ])
        }}
    >
        <x-icon :name="Tabler::X" size="size-4" />
    </button>
</ui-autocomplete-clear>
