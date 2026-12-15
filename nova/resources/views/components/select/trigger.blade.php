<ui-select-trigger wire:ignore.self class="block">
    <button
        type="button"
        wire:ignore.self
        {{
            $attributes->class([
                'flex h-10 w-full items-center gap-2 rounded-lg border ps-3 pe-2 text-start',
                'text-base leading-[1.375rem] sm:text-sm',
                'bg-white text-zinc-700 dark:bg-white/10 dark:text-zinc-300',
                'border-zinc-200 border-b-zinc-300/80 shadow-xs dark:border-white/10 dark:shadow-none',
                'focus-visible:outline-primary-600',

                // Invalid and disabled
                'in-data-invalid:border-red-500 in-data-invalid:shadow-none dark:in-data-invalid:border-red-500',
                'in-data-disabled:border-b-zinc-200 in-data-disabled:text-zinc-500 in-data-disabled:shadow-none',
                'dark:in-data-disabled:border-white/5 dark:in-data-disabled:bg-white/[7%] dark:in-data-disabled:text-zinc-400',
            ])
        }}
    >
        {{-- ui-sdk writes the chosen label into the value, so Livewire leaves it alone --}}
        <ui-select-value
            wire:ignore
            class="min-w-0 flex-1 truncate in-[ui-select:has(>ui-select-clear)]:me-7 data-placeholder:text-zinc-400 dark:data-placeholder:text-zinc-400"
        ></ui-select-value>

        <x-icon :name="Tabler::Selector" size="size-4" class="shrink-0 text-zinc-400" />
    </button>
</ui-select-trigger>
