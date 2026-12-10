@use('Nova\Characters\Models\Character')

<x-panel>
    <x-spacing.group divided>
        <x-panel.group.row>
            <x-heading>Character type</x-heading>
            <div>
                <x-badge :color="$characterType->getColor()" size="md">
                    {{ $characterType->getLabel() }}
                </x-badge>
            </div>
        </x-panel.group.row>

        <x-panel.group.row class="items-start">
            <div>
                <x-heading>Character status</x-heading>

                @if ($hasReachedCharacterLimit)
                    <x-text color="warning">
                        You’ve reached the maximum allowed number of linked active characters
                        ({{ settings('characters.characterLimit') }}). In order to be activated, this character will
                        require approval by a game master.
                    </x-text>
                @elseif ($characterStatus['label'] === 'Pending')
                    <x-text color="warning">
                        This character will require approval by a game master to be activated
                    </x-text>
                @endif
            </div>
            <div>
                <x-badge :color="$characterStatus['color']" size="md">
                    {{ $characterStatus['label'] }}
                </x-badge>
            </div>
        </x-panel.group.row>

        <x-panel.group.row class="items-start">
            <div class="flex-1 space-y-8">
                <x-field data-variant="inline">
                    <div>
                        <x-field.label>Link this character to me</x-field.label>

                        @cannot('selfAssign', Character::class)
                            <x-field.description data-variant="warning">
                                Contact the game master(s) to have this character assigned to your account
                            </x-field.description>
                        @else
                            <x-field.description>
                                This character will automatically be linked to your account
                            </x-field.description>
                        @endcannot
                    </div>

                    <x-switch
                        name="link_to_user"
                        id="link_to_user"
                        wire:model.live="linkToUser"
                        :disabled="$linkToUserDisabled"
                    />
                </x-field>

                <x-field data-variant="inline">
                    <div>
                        <x-field.label>Set as my primary character</x-field.label>

                        @cannot('assignAsPrimary', Character::class)
                            <x-field.description data-variant="warning">
                                Contact the game master(s) to set this character as your primary character
                            </x-field.description>
                        @endcannot
                    </div>

                    <x-switch
                        name="assign_as_primary"
                        id="assign_as_primary"
                        wire:model.live="assignAsPrimary"
                        :disabled="auth()->user()->cannot(['createSecondary', 'createPrimary'], Character::class)"
                    />
                </x-field>
            </div>
        </x-panel.group.row>
    </x-spacing.group>
</x-panel>
