@props([
    'value',
    'disabled' => false,
])

{{-- A filter pill: the whole label toggles the checkbox inside it, which stays focusable but out of sight --}}
<label
    {{
        $attributes->class([
            'flex cursor-pointer items-center gap-2 whitespace-nowrap rounded-full px-2 py-1 text-xs/4 font-medium',
            'bg-zinc-800/6 text-zinc-800 hover:bg-zinc-800/10 dark:bg-white/10 dark:text-white/70 dark:hover:bg-white/15 dark:hover:text-white',
            'has-data-checked:bg-(--color-accent) has-data-checked:text-(--color-accent-foreground) dark:has-data-checked:text-(--color-accent-foreground)',
            'has-focus-visible:outline-2 has-focus-visible:outline-offset-2 has-focus-visible:outline-primary-600',
            'has-data-disabled:pointer-events-none has-data-disabled:opacity-50',
        ])
    }}
>
    {{ $slot }}

    <x-checkbox :value="$value" :disabled="$disabled" class="sr-only" />
</label>
