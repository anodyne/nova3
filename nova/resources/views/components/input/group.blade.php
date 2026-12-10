<ui-input-group
    {{
        $attributes->class([
            'flex h-10 w-full items-stretch overflow-hidden rounded-lg border',
            'bg-white shadow-xs dark:bg-white/10 dark:shadow-none',
            'border-zinc-200 border-b-zinc-300/80 dark:border-white/10',

            // Focus, invalid and disabled
            'has-[input:focus-visible]:[outline-style:auto] has-[input:focus-visible]:outline-primary-600',
            'has-data-invalid:border-red-500 dark:has-data-invalid:border-red-500',
            'data-disabled:shadow-none dark:data-disabled:bg-white/[7%]',

            // Text before or after the input
            '*:[span]:flex *:[span]:items-center *:[span]:px-3 *:[span]:whitespace-nowrap',
            '*:[span]:text-base *:[span]:text-zinc-500 sm:*:[span]:text-sm dark:*:[span]:text-zinc-400',
            '*:[span]:bg-zinc-900/2 dark:*:[span]:bg-white/5',
            '[&>span:not(:last-child)]:border-e [&>span:not(:first-child)]:border-s',
            '*:[span]:border-zinc-200 dark:*:[span]:border-white/10',

            // Buttons inside the group
            '*:[button]:rounded-none *:[button]:border-0 *:[button]:shadow-none',
        ])
    }}
>
    {{ $slot }}
</ui-input-group>
