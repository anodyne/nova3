@use('Nova\Users\Enums\Appearance')

<x-segmented-control class="w-full" wire:model.live="appearance">
    @foreach (Appearance::cases() as $appearance)
        <x-segmented-control.item class="flex-1" :value="$appearance->value" :icon="$appearance->getIcon()->value">
            {{ $appearance->getLabel() }}
        </x-segmented-control.item>
    @endforeach
</x-segmented-control>
