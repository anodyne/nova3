@blaze(fold: true)

<div
    {{
        $attributes->class([
            'col-start-3 row-span-full self-center justify-self-end flex items-center gap-2',
            'ms-4',
            'flux-item-stacked:col-[2/-1] flux-item-stacked:row-[4] flux-item-stacked:justify-self-start flux-item-stacked:ms-0 flux-item-stacked:mt-3',
            'flux-item-stacked:flex-wrap',
        ])
    }}
    data-flux-item-actions
>
    {{ $slot }}
</div>
