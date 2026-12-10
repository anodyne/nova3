<ui-input class="block in-data-[slot=input-group]:min-w-0 in-data-[slot=input-group]:flex-1">
    <input
        {{
            $attributes->class([
                'block h-10 w-full appearance-none rounded-lg border py-2 ps-3 pe-3',
                'text-base leading-[1.375rem] sm:text-sm',
                'bg-white dark:bg-white/10 dark:disabled:bg-white/[7%]',
                'text-zinc-700 placeholder-zinc-400 disabled:text-zinc-500 disabled:placeholder-zinc-400/70',
                'dark:text-zinc-300 dark:placeholder-zinc-400 dark:disabled:text-zinc-400 dark:disabled:placeholder-zinc-500',
                'border-zinc-200 border-b-zinc-300/80 shadow-xs disabled:border-b-zinc-200 disabled:shadow-none',
                'dark:border-white/10 dark:shadow-none dark:disabled:border-white/5',
                'data-invalid:border-red-500 data-invalid:shadow-none dark:data-invalid:border-red-500',
                'focus-visible:outline-primary-600',

                // Inside an input group, the group draws the box
                'in-data-[slot=input-group]:h-full in-data-[slot=input-group]:rounded-none in-data-[slot=input-group]:border-0',
                'in-data-[slot=input-group]:bg-transparent in-data-[slot=input-group]:shadow-none',
                'in-data-[slot=input-group]:outline-none dark:in-data-[slot=input-group]:bg-transparent',
            ])
        }}
    />
</ui-input>
