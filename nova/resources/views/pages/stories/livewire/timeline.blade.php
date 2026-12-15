@use('Nova\Stories\Models\Story')

<div>
    @if ($stories->count() > 0)
        <x-spacing>
            <div class="flex items-center gap-8">
                <div class="flex max-w-fit gap-2">
                    <x-select wire:model.live="sortField" class="max-w-fit" aria-label="Sort by">
                        <x-select.item value="order_column">Sort by timeline order</x-select.item>
                        <x-select.item value="started_at">Sort by start date</x-select.item>
                        <x-select.item value="ended_at">Sort by end date</x-select.item>
                    </x-select>

                    <x-select wire:model.live="sortDirection" class="max-w-fit" aria-label="Sort direction">
                        <x-select.item value="desc">Newest first</x-select.item>
                        <x-select.item value="asc">Oldest first</x-select.item>
                    </x-select>
                </div>

                @can('viewAny', Story::class)
                    <x-button :href="route('admin.stories.index')">
                        <x-icon :name="Tabler::Settings" size="sm" />
                        Manage stories
                    </x-button>
                @endcan
            </div>

            <div class="mt-12">
                <x-stories.timeline :stories="$stories" wire:key="{{ $sortDirection }}" />
            </div>
        </x-spacing>
    @else
        <x-empty variant="jumbo">
            <x-illustration :name="Illustration::Book" />
            <x-empty.heading>No stories found</x-empty.heading>

            @can('create', Story::class)
                <x-button :href="route('admin.stories.create')" variant="primary">Add your first story</x-button>
            @endcan
        </x-empty>
    @endif
</div>
