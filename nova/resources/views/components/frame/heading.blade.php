<h3
    data-slot="frame-header-heading"
    {{
        $attributes->class([
            'text-sm/6 font-medium',
            'text-zinc-950',
            'in-data-[variant=danger]:text-danger-700',
            'in-data-[variant=info]:text-info-700',
            'in-data-[variant=success]:text-success-700',
            'in-data-[variant=warning]:text-warning-700',
            'dark:text-white',
            'dark:in-data-[variant=danger]:text-danger-300',
            'dark:in-data-[variant=info]:text-info-300',
            'dark:in-data-[variant=success]:text-success-300',
            'dark:in-data-[variant=warning]:text-warning-300',
            'flex items-center gap-2'
        ])
    }}
>
    {{ $slot }}
</h3>
