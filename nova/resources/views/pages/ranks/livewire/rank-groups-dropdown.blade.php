@use('Nova\Ranks\Models\RankGroup')

<div>
    <div class="flex w-full items-center gap-2">
        <x-select wire:model.live="group" placeholder="Select a rank group">
            <x-select.trigger />

            <x-select.content>
                <x-select.input placeholder="Search rank groups..." />
                <x-select.empty>No rank groups found</x-select.empty>

                <x-select.list>
                    @foreach ($rankGroups as $rankGroup)
                        <x-select.item :value="$rankGroup->id">{{ $rankGroup->name }}</x-select.item>
                    @endforeach
                </x-select.list>
            </x-select.content>
        </x-select>

        @can('create', RankGroup::class)
            <x-button :href="route('admin.ranks.groups.index')" variant="subtle" square>
                <x-icon :name="Tabler::Settings" size="md" />
            </x-button>
        @endcan
    </div>

    <input type="hidden" name="group_id" value="{{ $group }}" />
</div>
