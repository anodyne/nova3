<div>
    <x-dropdown>
        <x-dropdown.trigger>
            @if ($selectedRank)
                <x-rank :rank="$selectedRank" />
            @endif

            <span>{{ $selectedRank->name?->name ?? 'Choose a rank' }}</span>

            <x-icon :name="Tabler::ChevronDown" size="sm" class="text-zinc-400" />
        </x-dropdown.trigger>

        <x-dropdown.menu>
            @foreach ($rankGroups as $group)
                <x-dropdown.sub>
                    <x-dropdown.sub-trigger>{{ $group->name }}</x-dropdown.sub-trigger>

                    <x-dropdown.sub-content>
                        {{-- Each group shares the model, so a rank chosen in one group clears the others --}}
                        <x-dropdown.radio-group wire:model.live="selected">
                            @foreach ($group->ranks as $rank)
                                <x-dropdown.radio-item :value="$rank->id" :label="$rank->name?->name">
                                    <x-rank :$rank />
                                    <span>{{ $rank->name?->name }}</span>
                                </x-dropdown.radio-item>
                            @endforeach
                        </x-dropdown.radio-group>
                    </x-dropdown.sub-content>
                </x-dropdown.sub>
            @endforeach
        </x-dropdown.menu>
    </x-dropdown>

    <input type="hidden" name="rank_id" value="{{ $selected }}" />
</div>
