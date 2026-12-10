<div
    data-slot="frame-header"
    {{
        $attributes->class([
            '-mb-(--frame-overlap) pb-(--frame-overlap) rounded-t-xl ring',
            'bg-zinc-900/2 ring-zinc-200',
            'in-data-[variant=danger]:bg-danger-50/40 in-data-[variant=danger]:text-danger-700 in-data-[variant=danger]:ring-danger-200',
            'in-data-[variant=info]:bg-info-50/50 in-data-[variant=info]:text-info-700 in-data-[variant=info]:ring-info-200',
            'in-data-[variant=success]:bg-success-50 in-data-[variant=success]:text-success-700 in-data-[variant=success]:ring-success-300',
            'in-data-[variant=warning]:bg-warning-50/30 in-data-[variant=warning]:text-warning-700 in-data-[variant=warning]:ring-warning-200',
            'dark:bg-white/2 dark:ring-white/10',
            'dark:in-data-[variant=danger]:bg-danger-500/8 dark:in-data-[variant=danger]:text-danger-300 dark:in-data-[variant=danger]:ring-danger-400/20',
            'dark:in-data-[variant=info]:bg-info-500/8 dark:in-data-[variant=info]:text-info-300 dark:in-data-[variant=info]:ring-info-400/20',
            'dark:in-data-[variant=success]:bg-success-500/8 dark:in-data-[variant=success]:text-success-300 dark:in-data-[variant=success]:ring-success-400/20',
            'dark:in-data-[variant=warning]:bg-warning-500/8 dark:in-data-[variant=warning]:text-warning-300 dark:in-data-[variant=warning]:ring-warning-400/20',
        ])
    }}
>
    <div @class([
        'flex flex-col gap-0.5',
        'py-3 px-(--frame-padding)',
    ])>
        {{ $slot }}
    </div>
</div>
