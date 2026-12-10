<ui-field-label
    {{
        $attributes->class([
            'inline-flex items-center text-sm font-medium',
            '[:where(&)]:text-zinc-800 [:where(&)]:dark:text-white',
            'data-disabled:opacity-50',
        ])
    }}
>
    {{ $slot }}
</ui-field-label>
