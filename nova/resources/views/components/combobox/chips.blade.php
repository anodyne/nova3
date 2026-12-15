{{-- ui-sdk renders a chip for each value in here, so Livewire leaves all of it alone --}}
<ui-combobox-chips
    wire:ignore
    {{
        $attributes->class([
            'flex min-h-10 w-full flex-wrap items-center gap-1 rounded-lg border p-1.5',
            'bg-white shadow-xs dark:bg-white/10 dark:shadow-none',
            'border-zinc-200 border-b-zinc-300/80 dark:border-white/10',
            'has-[input:focus-visible]:[outline-style:auto] has-[input:focus-visible]:outline-primary-600',
            'in-data-invalid:border-red-500 dark:in-data-invalid:border-red-500',
            'data-disabled:shadow-none dark:data-disabled:bg-white/[7%]',
        ])
    }}
>
    {{ $slot }}
</ui-combobox-chips>
