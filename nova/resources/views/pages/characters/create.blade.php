@use('Nova\Characters\Models\Character')

@php
    $errors = $errors->getBag('default');
@endphp

<x-admin-layout>
    <x-spacing constrained>
        <x-page-heading>
            <x-slot name="actions">
                <x-button :href="route('admin.characters.index')" variant="ghost" inset="right">
                    <span aria-hidden="true">←</span>
                    Back
                </x-button>
            </x-slot>
        </x-page-heading>

        <x-form :action="route('admin.characters.store')">
            @if (filled($form->published_fields))
                <x-tabs :default-value="$errors->has('characterBio.*') && ! $errors->has('name') ? 'bio' : 'info'">
                    <x-tabs.list>
                        <x-tabs.tab value="info">
                            <x-tabs.tab-icon><x-icon :name="Tabler::InfoCircle" size="sm" /></x-tabs.tab-icon>
                            Basic info
                            @if ($errors->has('name'))
                                <span class="text-danger-500 shrink-0">
                                    <x-icon.micro.alert />
                                </span>
                            @endif
                        </x-tabs.tab>

                        <x-tabs.tab value="bio">
                            <x-tabs.tab-icon><x-icon :name="Tabler::UserCircle" size="sm" /></x-tabs.tab-icon>
                            Bio
                            @if ($errors->has('characterBio.*'))
                                <span class="text-danger-500 shrink-0">
                                    <x-icon.micro.alert />
                                </span>
                            @endif
                        </x-tabs.tab>
                    </x-tabs.list>

                    <x-tabs.panel value="info" class="space-y-12">
                        <x-fieldset>
                            <x-fieldset.group constrained>
                                <x-field>
                                    <x-field.label>Name</x-field.label>
                                    <x-input name="name" :value="old('name')" />
                                </x-field>

                                <x-field>
                                    <x-field.label>Rank</x-field.label>
                                    <livewire:rank-items-dropdown :rank="old('rank_id')" />
                                </x-field>

                                <x-field>
                                    <x-field.label>Character photo</x-field.label>
                                    <livewire:media-upload-avatar />
                                </x-field>
                            </x-fieldset.group>
                        </x-fieldset>

                        <x-fieldset title="Positions">
                            <x-panel variant="well">
                                <x-panel.header
                                    title="Positions"
                                    description="Characters can be assigned to any number of positions. On the manifest, the character will be displayed for each position they’re assigned to."
                                ></x-panel.header>

                                <livewire:characters-manage-positions />
                            </x-panel>
                        </x-fieldset>

                        <x-fieldset>
                            <x-panel variant="well">
                                <x-panel.header
                                    title="Ownership"
                                    description="Characters can be assigned to any number of users and all assigned users will have the same rights with the character. Additionally, any notifications on behalf of the character will be sent to all users assigned to the character."
                                ></x-panel.header>

                                @can('create', Character::class)
                                    <livewire:characters-manage-users />
                                @else
                                    <livewire:characters-manage-ownership />
                                @endcan
                            </x-panel>
                        </x-fieldset>
                    </x-tabs.panel>

                    <x-tabs.panel value="bio">
                        <livewire:dynamic-form :form="$form" :admin="true" />
                    </x-tabs.panel>
                </x-tabs>
            @endif

            <x-fieldset.controls>
                <x-button type="submit" variant="primary">Add</x-button>
                <x-button :href="route('admin.characters.index')" variant="ghost">Cancel</x-button>
            </x-fieldset.controls>
        </x-form>
    </x-spacing>
</x-admin-layout>
