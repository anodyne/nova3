<ui-label
    {{
        $attributes->class([
            'inline-flex items-center text-sm font-medium',
            '[:where(&)]:text-zinc-800 [:where(&)]:dark:text-white',
        ])
    }}
>
    {{ $slot }}
</ui-label>
