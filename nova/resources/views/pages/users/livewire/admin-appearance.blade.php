@use('Nova\Users\Enums\Appearance')

<x-segmented-control
    @class([
        'w-full' => ! $compact,
    ])
    wire:model.live="appearance"
    :size="$compact ? 'sm' : 'md'"
>
    @foreach (Appearance::cases() as $appearance)
        <x-segmented-control.item
            @class([
                'flex-1' => ! $compact,
            ])
            :value="$appearance->value"
            :icon="$appearance->getIcon()->value"
        >
            @if (! $compact)
                {{ $appearance->getLabel() }}
            @endif
        </x-segmented-control.item>
    @endforeach
</x-segmented-control>
