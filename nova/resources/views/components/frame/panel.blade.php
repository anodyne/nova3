<div
    data-slot="frame-panel"
    {{
        $attributes->class([
            'relative isolate min-w-0 rounded-xl shadow-xs p-(--frame-padding) ring',
            'bg-white ring-zinc-200 [:has(>[data-slot=frame-header],>[data-slot=frame-footer])>&]:ring-zinc-300',
            'in-data-[variant=danger]:ring-red-200 in-data-[variant=danger]:[:has(>[data-slot=frame-header],>[data-slot=frame-footer])>&]:ring-red-300',
            'in-data-[variant=info]:ring-purple-200 in-data-[variant=info]:[:has(>[data-slot=frame-header],>[data-slot=frame-footer])>&]:ring-purple-300',
            'in-data-[variant=success]:ring-lime-300 in-data-[variant=success]:[:has(>[data-slot=frame-header],>[data-slot=frame-footer])>&]:ring-lime-400',
            'in-data-[variant=warning]:ring-amber-200 in-data-[variant=warning]:[:has(>[data-slot=frame-header],>[data-slot=frame-footer])>&]:ring-amber-300',
            'dark:bg-[color-mix(in_oklab,var(--color-zinc-800),var(--color-white)_4%)] dark:ring-white/10 dark:[:has(>[data-slot=frame-header],>[data-slot=frame-footer])>&]:ring-white/15',
            'dark:in-data-[variant=danger]:ring-red-400/20 dark:in-data-[variant=danger]:[:has(>[data-slot=frame-header],>[data-slot=frame-footer])>&]:ring-red-400/30',
            'dark:in-data-[variant=info]:ring-purple-400/20 dark:in-data-[variant=info]:[:has(>[data-slot=frame-header],>[data-slot=frame-footer])>&]:ring-purple-400/30',
            'dark:in-data-[variant=success]:ring-lime-400/20 dark:in-data-[variant=success]:[:has(>[data-slot=frame-header],>[data-slot=frame-footer])>&]:ring-lime-400/30',
            'dark:in-data-[variant=warning]:ring-amber-400/20 dark:in-data-[variant=warning]:[:has(>[data-slot=frame-header],>[data-slot=frame-footer])>&]:ring-amber-400/30',
        ])
    }}
>
    {{ $slot }}
</div>
