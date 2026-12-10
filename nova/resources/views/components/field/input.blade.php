<ui-input class="block">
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
            ])
        }}
    />
</ui-input>
