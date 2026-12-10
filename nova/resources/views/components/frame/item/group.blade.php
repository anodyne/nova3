@blaze(fold: true)

@props([
    'divided' => true,
])

<div
    data-slot="frame-row-group"
    {{
        $attributes->class([
            'space-y-(--frame-spacing)' => ! $divided,
            '' => $divided,
        ])
    }}
>
    {{ $slot }}
</div>
