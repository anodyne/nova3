{{-- Sits over the end of the trigger, and hides while nothing is selected --}}
<ui-select-clear
    wire:ignore.self
    keep-mounted
    class="absolute inset-y-0 end-8 flex in-[ui-select:has([data-slot=select-trigger][data-placeholder])]:hidden"
>
    <button
        type="button"
        {{
            $attributes->merge(['aria-label' => 'Clear'])->class([
                'flex items-center justify-center px-1.5',
                'text-zinc-400 hover:text-zinc-600 dark:text-zinc-500 dark:hover:text-zinc-200',
                'outline-none focus-visible:text-zinc-800 dark:focus-visible:text-white',
            ])
        }}
    >
        <x-icon :name="Tabler::X" size="size-4" />
    </button>
</ui-select-clear>
