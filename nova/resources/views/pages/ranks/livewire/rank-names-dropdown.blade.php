@use('Nova\Ranks\Models\RankName')

<div>
    <div class="flex w-full items-center gap-2">
        <x-select wire:model.live="name" placeholder="Select a rank name">
            <x-select.trigger />

            <x-select.content>
                <x-select.input placeholder="Search rank names..." />
                <x-select.empty>No rank names found</x-select.empty>

                <x-select.list>
                    @foreach ($rankNames as $rankName)
                        <x-select.item :value="$rankName->id">{{ $rankName->name }}</x-select.item>
                    @endforeach
                </x-select.list>
            </x-select.content>
        </x-select>

        @can('create', RankName::class)
            <x-button :href="route('admin.ranks.names.index')" variant="subtle" square>
                <x-icon :name="Tabler::Settings" size="md" />
            </x-button>
        @endcan
    </div>

    <input type="hidden" name="name_id" value="{{ $name }}" />
</div>
