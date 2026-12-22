@props([
    'href' => null,
    'logo' => null,
    'name' => null,
])

@php
    $darkLogo = $attributes->pluck('logo:dark') ?? $logo;
@endphp

<a
    href="{{ $href }}"
    {{ $attributes->class('flex h-10 min-w-0 items-center gap-2 rounded-lg px-2 outline-offset-2 focus-visible:outline-2 focus-visible:outline-primary-600') }}
>
    @if (filled($logo))
        <img src="{{ $logo }}" alt="" @class(['h-6 min-w-6 shrink-0', 'dark:hidden' => $darkLogo !== $logo]) />

        @if ($darkLogo !== $logo)
            <img src="{{ $darkLogo }}" alt="" class="hidden h-6 min-w-6 shrink-0 dark:block" />
        @endif
    @endif

    <span class="min-w-0 truncate text-sm font-medium text-zinc-800 dark:text-zinc-100">{{ $name }}</span>
</a>
