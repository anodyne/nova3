@props([
    'value',
    'disabled' => false,
])

{{-- A choice card: the whole label picks the radio inside it, which stays focusable but out of sight --}}
<label
    {{
        $attributes->class([
            'relative flex flex-1 cursor-pointer items-start gap-3 rounded-lg border p-4 text-sm shadow-xs',
            'border-zinc-800/15 bg-white hover:bg-zinc-50 dark:border-white/10 dark:bg-white/10 dark:hover:bg-white/15',
            'has-data-checked:border-zinc-800 has-data-checked:bg-zinc-50 dark:has-data-checked:border-white dark:has-data-checked:bg-white/15',
            'has-focus-visible:outline-2 has-focus-visible:outline-offset-2 has-focus-visible:outline-primary-600',
            'has-data-disabled:pointer-events-none has-data-disabled:opacity-50',
            '*:data-[slot=icon]:mt-0.5 *:data-[slot=icon]:shrink-0 *:data-[slot=icon]:text-zinc-400 has-data-checked:*:data-[slot=icon]:text-zinc-800 dark:has-data-checked:*:data-[slot=icon]:text-white',
        ])
    }}
>
    {{ $slot }}

    <x-radio :value="$value" :disabled="$disabled" class="sr-only" />
</label>
