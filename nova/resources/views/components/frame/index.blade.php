@props([
    'variant' => 'default',
])

<div
    data-slot="frame"
    data-variant="{{ $variant }}"
    {{
        $attributes->class([
            '[--frame-overlap:--spacing(2)] [--frame-padding:--spacing(5)] [--frame-spacing:--spacing(5)]',
        ])
    }}
>
    {{ $slot }}
</div>
