@props([
    'avatars' => [],
    'size' => 'md',
    'max' => null,
])

@use('Illuminate\Support\Str')
@use('Nova\Settings\Enums\AvatarShape')

@php
    /**
     * Every avatar after the first has the one before it cut out of its edge, with a small gap,
     * instead of a ring painted in the page's background color. The overlap then reads cleanly
     * on any background, hover states included. Geometry is in a 64-unit box scaled to the size.
     */
    $pixels = match ($size) {
        'xl' => 64,
        'lg' => 48,
        'sm' => 32,
        'xs' => 24,
        default => 40,
    };

    $isCircle = settings('appearance.avatarShape') === AvatarShape::Circle;
    $overlap = 16;
    $gap = 4;
    $radius = $isCircle ? 32 : 12;

    $avatars = collect($avatars)->filter()->values();
    $overflow = filled($max) && $avatars->count() > $max ? $avatars->count() - ($max - 1) : 0;
    $visible = $overflow ? $avatars->take($max - 1) : $avatars;

    $items = $visible->map(fn (string $src): array => ['src' => $src, 'label' => null]);

    if ($overflow) {
        $items->push(['src' => null, 'label' => "+{$overflow}"]);
    }

    /** A rounded rectangle grown by $grow on every side, $offset units along x. */
    $shape = fn (float $grow = 0, float $offset = 0, array $attributes = []): string => sprintf(
        '<rect x="%s" y="%s" width="%s" height="%s" rx="%s" %s />',
        $offset - $grow,
        0 - $grow,
        64 + ($grow * 2),
        64 + ($grow * 2),
        $radius + $grow,
        collect($attributes)->map(fn ($value, $key) => $key.'="'.e($value).'"')->implode(' '),
    );

    $previous = -(64 - $overlap);
    $groupId = 'avatar-group-'.Str::random(8);
@endphp

<div {{ $attributes->class('relative flex items-center') }} data-slot="avatar-group">
    @foreach ($items as $item)
        @php
            $id = "{$groupId}-{$loop->index}";
            $isCut = ! $loop->first;
        @endphp

        <svg
            width="{{ $pixels }}"
            height="{{ $pixels }}"
            viewBox="0 0 64 64"
            aria-hidden="true"
            class="shrink-0 select-none"
            @unless ($loop->first) style="margin-left: -{{ $pixels * ($overlap / 64) }}px" @endunless
        >
            <defs>
                <mask id="{{ $id }}-body">
                    <rect width="100%" height="100%" fill="black" />
                    {!! $shape(attributes: ['fill' => 'white']) !!}
                    @if ($isCut)
                        {!! $shape($gap, $previous, ['fill' => 'black']) !!}
                    @endif
                </mask>

                @if ($isCut)
                    <mask id="{{ $id }}-ring">
                        <rect width="100%" height="100%" fill="white" />
                        {!! $shape($gap + 0.5, $previous, ['fill' => 'black']) !!}
                    </mask>
                    <clipPath id="{{ $id }}-clip">
                        {!! $shape(-0.5) !!}
                    </clipPath>
                @endif
            </defs>

            <g mask="url(#{{ $id }}-body)">
                {!! $shape(attributes: ['class' => 'fill-zinc-200 dark:fill-zinc-600']) !!}

                @if ($item['src'])
                    <image
                        href="{{ $item['src'] }}"
                        width="64"
                        height="64"
                        preserveAspectRatio="xMidYMid slice"
                    />
                @else
                    <text
                        x="{{ $isCut ? 32 + ($gap + $overlap) / 4 : 32 }}"
                        y="32"
                        text-anchor="middle"
                        dominant-baseline="central"
                        font-size="20"
                        font-weight="600"
                        class="fill-zinc-700 tabular-nums dark:fill-white"
                    >
                        {{ $item['label'] }}
                    </text>
                @endif
            </g>

            <g fill="none" stroke-width="1" class="stroke-black/10 dark:stroke-white/15">
                {!! $shape(-0.5, attributes: $isCut ? ['mask' => "url(#{$id}-ring)"] : []) !!}
                @if ($isCut)
                    {!! $shape($gap + 0.5, $previous, ['clip-path' => "url(#{$id}-clip)"]) !!}
                @endif
            </g>
        </svg>
    @endforeach
</div>
