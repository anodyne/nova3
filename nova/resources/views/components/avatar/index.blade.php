@props([
    'src' => null,
    'alt' => '',
    'size' => 'md',
    'badge' => null,
    'title' => null,
    'subtitle' => null,
])

@use('Nova\Settings\Enums\AvatarShape')

@php
    $isCircle = settings('appearance.avatarShape') === AvatarShape::Circle;
    $badgeColor = $attributes->pluck('badge:color');

    [$radius, $ringRadius] = $isCircle ? ['rounded-full', 'after:rounded-full'] : match ($size) {
        'xl' => ['rounded-xl', 'after:rounded-xl'],
        'sm' => ['rounded-md', 'after:rounded-md'],
        'xs' => ['rounded-sm', 'after:rounded-sm'],
        default => ['rounded-lg', 'after:rounded-lg'],
    };
@endphp

<div class="flex items-center gap-3" data-slot="avatar">
    <ui-avatar
        data-size="{{ $size }}"
        {{
            $attributes->class([
                'relative isolate flex flex-none items-center justify-center font-medium',
                'bg-zinc-200 text-zinc-800 dark:bg-zinc-600 dark:text-white',
                'after:absolute after:inset-0 after:inset-ring-1 after:inset-ring-black/7 dark:after:inset-ring-white/10',
                $radius,
                $ringRadius,
                match ($size) {
                    'xl' => 'size-16 text-base',
                    'lg' => 'size-12 text-base',
                    'sm' => 'size-8 text-sm',
                    'xs' => 'size-6 text-xs',
                    default => 'size-10 text-sm',
                },
            ])
        }}
    >
        @if (filled($src))
            <img src="{{ $src }}" alt="{{ $alt }}" class="size-full {{ $radius }} object-cover" />
        @endif

        {{-- With an image, the fallback waits so a quick load doesn't flash the icon first --}}
        <ui-avatar-fallback
            @if (filled($src)) hidden delay="600" @endif
            class="flex size-full items-center justify-center"
        >
            <x-icon
                :name="Tabler::UserFilled"
                @class([
                    'opacity-75',
                    match ($size) {
                        'xl', 'lg' => 'size-8',
                        'sm' => 'size-5',
                        'xs' => 'size-4',
                        default => 'size-6',
                    },
                ])
            />
        </ui-avatar-fallback>

        @if ($badge)
            <div
                aria-hidden="true"
                @class([
                    'absolute right-0 bottom-0 z-10 rounded-[3px] ring-2 ring-white dark:ring-zinc-900',
                    in_array($size, ['sm', 'xs']) ? 'h-2 min-w-2' : 'h-3 min-w-3',
                    match ($badgeColor) {
                        'red' => 'bg-red-500 dark:bg-red-400',
                        'orange' => 'bg-orange-500 dark:bg-orange-400',
                        'amber' => 'bg-amber-500 dark:bg-amber-400',
                        'yellow' => 'bg-yellow-500 dark:bg-yellow-400',
                        'lime' => 'bg-lime-500 dark:bg-lime-400',
                        'green' => 'bg-green-500 dark:bg-green-400',
                        'emerald' => 'bg-emerald-500 dark:bg-emerald-400',
                        'teal' => 'bg-teal-500 dark:bg-teal-400',
                        'cyan' => 'bg-cyan-500 dark:bg-cyan-400',
                        'sky' => 'bg-sky-500 dark:bg-sky-400',
                        'blue' => 'bg-blue-500 dark:bg-blue-400',
                        'indigo' => 'bg-indigo-500 dark:bg-indigo-400',
                        'violet' => 'bg-violet-500 dark:bg-violet-400',
                        'purple' => 'bg-purple-500 dark:bg-purple-400',
                        'fuchsia' => 'bg-fuchsia-500 dark:bg-fuchsia-400',
                        'pink' => 'bg-pink-500 dark:bg-pink-400',
                        'rose' => 'bg-rose-500 dark:bg-rose-400',
                        'zinc', 'gray' => 'bg-zinc-400 dark:bg-zinc-300',
                        default => 'bg-white dark:bg-zinc-900',
                    },
                ])
            ></div>
        @endif
    </ui-avatar>

    @if ($title || $subtitle)
        <div class="flex flex-col gap-0.5">
            @if ($title)
                <div
                    @class([
                        'text-sm font-semibold text-gray-950 dark:text-white',
                        is_string($title) ? '' : $title?->attributes->get('class'),
                    ])
                >
                    {{ $title }}
                </div>
            @endif

            @if ($subtitle)
                <div
                    @class([
                        'text-sm text-gray-950/50 dark:text-white/50',
                        is_string($subtitle) ? '' : $subtitle?->attributes->get('class'),
                    ])
                >
                    {{ $subtitle }}
                </div>
            @endif
        </div>
    @endif
</div>
