@props([
    'rows' => 4,
    'resize' => 'vertical',
    'autoResize' => false,
])

<ui-textarea class="block" @if ($autoResize) auto-resize @endif>
    <textarea
        rows="{{ $rows }}"
        {{
            $attributes->class([
                'block w-full rounded-lg border p-3',
                'text-base sm:text-sm',
                'bg-white dark:bg-white/10 dark:disabled:bg-white/[7%]',
                'text-zinc-700 placeholder-zinc-400 disabled:text-zinc-500 disabled:placeholder-zinc-400/70',
                'dark:text-zinc-300 dark:placeholder-zinc-400 dark:disabled:text-zinc-400 dark:disabled:placeholder-zinc-500',
                'border-zinc-200 border-b-zinc-300/80 shadow-xs disabled:shadow-none',
                'dark:border-white/10',
                'data-invalid:border-red-500 data-invalid:shadow-none dark:data-invalid:border-red-500',
                'focus-visible:outline-primary-600',
                'min-h-20 field-sizing-content' => $autoResize,
                match ($resize) {
                    'none' => 'resize-none',
                    'both' => 'resize',
                    'horizontal' => 'resize-x',
                    default => 'resize-y',
                },
            ])
        }}
    >{{ $slot }}</textarea>
</ui-textarea>
