{{-- A column beside the page on large screens; on smaller ones it sits above the page --}}
<aside
    {{
        $attributes->class([
            'flex flex-col gap-4 p-4',
            'lg:sticky lg:top-0 lg:h-dvh lg:w-64 lg:shrink-0 lg:overflow-y-auto lg:overscroll-contain',
        ])
    }}
>
    {{ $slot }}
</aside>
