<div class="space-y-8">
    <x-field name="parent_id">
        <x-field.label>Parent story</x-field.label>

        <x-select wire:model.number.live="parentId" placeholder="No parent story">
            <x-select.item value="">No parent story</x-select.item>
            @foreach ($parentStories as $pStory)
                <x-select.item value="{{ $pStory->id }}">{{ $pStory->title }}</x-select.item>
            @endforeach
        </x-select>
    </x-field>

    @if ($storiesForOrdering->count() > 0)
        @if ($storiesForOrdering->count() === 1 && $storiesForOrdering->first()->is($story))
            <x-input.display label="Display order">
                <x-text>This is the only story in {{ $parentStory?->title }}.</x-text>
            </x-input.display>
        @else
            <x-field>
                <x-field.label>Position</x-field.label>

                <div class="flex gap-2">
                    <x-select name="display_direction" wire:model.live="direction" class="max-w-fit" aria-label="Before or after">
                        <x-select.item value="before">Before</x-select.item>
                        <x-select.item value="after">After</x-select.item>
                    </x-select>

                    <x-select name="display_neighbor" wire:model.live="neighborId" aria-label="Neighboring story">
                        @foreach ($storiesForOrdering as $orderStory)
                            <x-select.item value="{{ $orderStory->id }}">{{ $orderStory->title }}</x-select.item>
                        @endforeach
                    </x-select>
                </div>
            </x-field>
        @endif
    @else
        <x-input.display label="Display order">
            <x-text>This will be the first story nested within {{ $parentStory?->title }}.</x-text>
        </x-input.display>
    @endif

    <input type="hidden" name="has_position_change" value="{{ $hasPositionChange ? '1' : '0' }}" />
</div>
