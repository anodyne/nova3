@use('Nova\Characters\Models\Character')

<x-panel>
    <x-spacing size="3xs" class="relative">
        <x-select wire:model.live="selected" placeholder="Find a character to assign...">
            <x-select.trigger />

            <x-select.content>
                <x-select.input placeholder="Search characters..." />
                <x-select.empty>No characters found</x-select.empty>

                <x-select.list>
                    @foreach ($models as $model)
                        <x-select.item :value="$model->id" :label="$model->display_name">
                            <div class="flex items-center gap-2.5">
                                <x-status :status="$model->status" />
                                {{ $model->display_name }}
                            </div>
                        </x-select.item>
                    @endforeach
                </x-select.list>
            </x-select.content>
        </x-select>
    </x-spacing>

    @if ($characters->count() > 0)
        <x-spacing.group divided>
            @foreach ($characters as $character)
                <x-spacing class="flex items-center justify-between" size="row" wire:key="row-{{ $character->id }}">
                    <div>
                        <x-avatar.character :$character positions />
                    </div>

                    <div class="flex items-center justify-end space-x-3">
                        @if ($primary?->id === $character->id)
                            <x-badge color="primary">Primary</x-badge>
                        @else
                            <x-button
                                size="xs"
                                wire:click="setAsPrimaryCharacter({{ $character->id }})"
                                variant="filled"
                            >
                                Make primary
                            </x-button>
                        @endif

                        <x-dropdown>
                            <x-dropdown.trigger>
                                <x-button type="button" variant="subtle" square>
                                    <x-icon :name="Tabler::Trash" size="sm" />
                                </x-button>
                            </x-dropdown.trigger>

                            <x-dropdown.menu align="end">
                                <x-dropdown.group>
                                    <x-dropdown.text>
                                        Are you sure you want to unassign
                                        <strong>
                                            {{ $character->name }}
                                        </strong>
                                        from this user?
                                    </x-dropdown.text>
                                </x-dropdown.group>
                                <x-dropdown.group>
                                    <x-dropdown.item wire:select="remove({{ $character->id }})" destructive>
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
                </x-spacing>
            @endforeach
        </x-spacing.group>
    @else
        <x-empty>
            <x-illustration :name="Illustration::Vulcan" />
            <x-empty.heading>No characters assigned</x-empty.heading>
            <x-empty.text>Get started by assigning a character to this user</x-empty.text>
        </x-empty>
    @endif

    <input type="hidden" name="assigned_characters" value="{{ $assignedCharacters }}" />
    <input type="hidden" name="primary_character" value="{{ $primaryCharacter }}" />
</x-panel>
