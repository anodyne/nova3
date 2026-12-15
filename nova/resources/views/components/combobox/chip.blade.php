{{-- The template ui-sdk copies for each chip; it adds the value's label before the remove button --}}
<template>
    <ui-combobox-chip
        {{
            $attributes->class([
                'inline-flex items-center gap-0.5 rounded-md py-0.5 ps-2 pe-0.5 text-sm font-medium',
                'bg-zinc-800/6 text-zinc-800 dark:bg-white/10 dark:text-white',
                'outline-offset-1 focus-visible:outline-2 focus-visible:outline-primary-600',
            ])
        }}
    >
        <ui-combobox-chip-remove class="flex data-disabled:hidden">
            <button
                type="button"
                aria-label="Remove"
                class="flex size-5 items-center justify-center rounded text-zinc-400 hover:bg-zinc-800/10 hover:text-zinc-800 dark:hover:bg-white/15 dark:hover:text-white"
            >
                <x-icon :name="Tabler::X" size="size-3.5" />
            </button>
        </ui-combobox-chip-remove>
    </ui-combobox-chip>
</template>
