<x-panel>
    <x-spacing size="3xs" class="relative">
        <x-select wire:model.live="selected" placeholder="Find a position to assign...">
            <x-select.trigger />

            <x-select.content>
                <x-select.input placeholder="Search positions..." />
                <x-select.empty>No positions found</x-select.empty>

                <x-select.list>
                    @foreach ($models as $model)
                        <x-select.item :value="$model->id" :label="$model->name">
                            <div class="flex items-center gap-2.5">
                                <x-status :status="$model->status" />
                                {{ $model->name }}
                                <x-text variant="subtle" size="sm" class="font-normal">
                                    {{ $model->available }} available
                                </x-text>
                            </div>
                        </x-select.item>
                    @endforeach
                </x-select.list>
            </x-select.content>
        </x-select>
    </x-spacing>

    <x-spacing.group divided>
        @forelse ($positions as $position)
            <x-panel.group.row wire:key="position-row-{{ $position->id }}">
                <x-heading>{{ $position->name }}</x-heading>

                <div class="flex items-center">
                    <x-dropdown>
                        <x-dropdown.trigger>
                            <x-button type="button" variant="subtle" inset="right top bottom" square data-danger>
                                <x-icon :name="Tabler::Trash" size="sm" />
                            </x-button>
                        </x-dropdown.trigger>

                        <x-dropdown.menu align="end">
                            <x-dropdown.group>
                                <x-dropdown.text>
                                    Are you sure you want to unassign the
                                    <strong>
                                        {{ $position->name }}
                                    </strong>
                                    position?
                                </x-dropdown.text>
                            </x-dropdown.group>
                            <x-dropdown.group>
                                <x-dropdown.item wire:select="remove({{ $position->id }})" destructive>
                                    <x-dropdown.icon :icon="Tabler::Trash" />
                                    Unassign
                                </x-dropdown.item>
                                <x-dropdown.item>
                                    <x-dropdown.icon :icon="Tabler::Ban" />
                                    Cancel
                                </x-dropdown.item>
                            </x-dropdown.group>
                        </x-dropdown.menu>
                    </x-dropdown>
                </div>
            </x-panel.group.row>
        @empty
            <x-empty>
                <x-illustration :name="Illustration::HandpickResume" />
                <x-empty.heading>No position(s) assigned</x-empty.heading>
                <x-empty.text>Get started by assigning a position to this character</x-empty.text>
            </x-empty>
        @endforelse
    </x-spacing.group>

    <input type="hidden" name="assigned_positions" value="{{ $assignedPositions }}" />
</x-panel>
