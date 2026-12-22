@props([
    'current' => false,
    'meta' => null,
    'trailing' => null,
    'icon' => null,
    'badge' => null,
])

@php
    $badgeColor = $attributes->pluck('badge:color');
    $isLink = $attributes->has('href');

    // Links that open somewhere else, like a new tab, load normally rather than through Livewire's navigation
    $navigates = $isLink && ! $attributes->has('target');
@endphp

<{{ $isLink ? 'a' : 'button' }}
    @if (! $isLink) type="button" @endif
    @if ($current) aria-current="page" @endif
    @if ($navigates) wire:navigate @endif
    {{
        $attributes->class([
            'flex h-10 w-full items-center gap-3 rounded-lg px-3 text-start text-sm font-medium lg:h-8',
            'outline-offset-1 focus-visible:outline-2 focus-visible:outline-primary-600',
            'bg-white text-zinc-900 shadow-xs ring-1 ring-gray-200 ring-inset dark:bg-white/[7%] dark:text-white dark:shadow dark:ring-white/10' => $current,
            'text-zinc-500 hover:bg-zinc-800/5 hover:text-zinc-800 dark:text-white/80 dark:hover:bg-white/[7%] dark:hover:text-white' => ! $current,
        ])
    }}
>
    @if ($icon)
        <x-icon :name="$icon" size="sm" class="shrink-0" />
    @endif

    <span class="min-w-0 flex-1 truncate">{{ $slot }}</span>

    @if (filled($badge))
        <span
            @class([
                'min-w-5 shrink-0 rounded-sm px-1 py-0.5 text-center text-xs font-medium tabular-nums',
                match ($badgeColor) {
                    'sky' => 'bg-sky-400/15 text-sky-700 dark:bg-sky-400/30 dark:text-sky-200',
                    'amber' => 'bg-amber-400/20 text-amber-700 dark:bg-amber-400/30 dark:text-amber-200',
                    default => 'bg-zinc-400/15 text-zinc-700 dark:bg-zinc-400/40 dark:text-zinc-200',
                },
            ])
        >
            {{ $badge }}
        </span>
    @endif

    @if ($trailing)
        <span class="flex shrink-0">{{ $trailing }}</span>
    @endif
</{{ $isLink ? 'a' : 'button' }}>

@if ($current && $meta?->subnav)
    <div class="pl-5">
        @include($meta?->subnav)
    </div>
@endif
