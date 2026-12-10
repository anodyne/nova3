<ui-field-description
    {{
        $attributes->class([
            'text-sm',
            match ($attributes->get('data-variant')) {
                'warning' => 'text-warning-600 dark:text-warning-400',
                'danger' => 'text-danger-500 dark:text-danger-400',
                default => 'text-zinc-500 dark:text-white/60',
            },
        ])
    }}
>
    {{ $slot }}
</ui-field-description>
