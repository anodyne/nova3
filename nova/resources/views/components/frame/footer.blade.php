<div
    data-slot="frame-footer"
    {{
        $attributes->class([
            '-mt-(--frame-overlap) pt-(--frame-overlap) rounded-b-xl text-sm w-full',
            'bg-zinc-50 text-zinc-600 ring ring-zinc-200',
            'in-data-[variant=danger]:bg-danger-50/40 in-data-[variant=danger]:text-danger-700/75 in-data-[variant=danger]:ring-danger-200',
            'in-data-[variant=info]:bg-info-50/50 in-data-[variant=info]:text-info-700/75 in-data-[variant=info]:ring-info-200',
            'in-data-[variant=success]:bg-success-50 in-data-[variant=success]:text-success-700/75 in-data-[variant=success]:ring-success-300',
            'in-data-[variant=warning]:bg-warning-50/30 in-data-[variant=warning]:text-warning-700/75 in-data-[variant=warning]:ring-warning-200',
            'dark:bg-white/2 dark:text-zinc-400 dark:ring-white/10',
            'dark:in-data-[variant=danger]:bg-danger-500/8 dark:in-data-[variant=danger]:text-danger-300/75 dark:in-data-[variant=danger]:ring-danger-400/20',
            'dark:in-data-[variant=info]:bg-info-500/8 dark:in-data-[variant=info]:text-info-300/75 dark:in-data-[variant=info]:ring-info-400/20',
            'dark:in-data-[variant=success]:bg-success-500/8 dark:in-data-[variant=success]:text-success-300/75 dark:in-data-[variant=success]:ring-success-400/20',
            'dark:in-data-[variant=warning]:bg-warning-500/8 dark:in-data-[variant=warning]:text-warning-300/75 dark:in-data-[variant=warning]:ring-warning-400/20',
        ])
    }}
>
    <div class="py-3 px-(--frame-padding)">
        {{ $slot }}
    </div>
</div>
