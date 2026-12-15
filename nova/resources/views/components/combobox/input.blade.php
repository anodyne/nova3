<ui-combobox-input wire:ignore.self class="block in-data-[slot=combobox-chips]:min-w-24 in-data-[slot=combobox-chips]:flex-1">
    <input
        type="text"
        wire:ignore.self
        {{
            $attributes->class([
                'block h-10 w-full appearance-none rounded-lg border py-2 ps-3 pe-3',
                'text-base leading-[1.375rem] sm:text-sm',
                'bg-white dark:bg-white/10 dark:disabled:bg-white/[7%]',
                'text-zinc-700 placeholder-zinc-400 disabled:text-zinc-500 disabled:placeholder-zinc-400/70',
                'dark:text-zinc-300 dark:placeholder-zinc-400 dark:disabled:text-zinc-400 dark:disabled:placeholder-zinc-500',
                'border-zinc-200 border-b-zinc-300/80 shadow-xs disabled:border-b-zinc-200 disabled:shadow-none',
                'dark:border-white/10 dark:shadow-none dark:disabled:border-white/5',
                'in-data-invalid:border-red-500 in-data-invalid:shadow-none dark:in-data-invalid:border-red-500',
                'focus-visible:outline-primary-600',

                // Room for the trigger and clear buttons over the end of the field
                'in-[ui-combobox:has(>ui-combobox-trigger)]:pe-9',

                // Inside the chips, the chips draw the box
                'in-data-[slot=combobox-chips]:h-7 in-data-[slot=combobox-chips]:rounded-none in-data-[slot=combobox-chips]:border-0',
                'in-data-[slot=combobox-chips]:bg-transparent in-data-[slot=combobox-chips]:px-1 in-data-[slot=combobox-chips]:py-0',
                'in-data-[slot=combobox-chips]:shadow-none in-data-[slot=combobox-chips]:outline-none dark:in-data-[slot=combobox-chips]:bg-transparent',
            ])
        }}
    />
</ui-combobox-input>
