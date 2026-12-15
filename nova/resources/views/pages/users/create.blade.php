@php
    $errors = $errors->getBag('default');
@endphp

<x-admin-layout>
    <x-spacing constrained>
        <x-page-heading>
            <x-slot name="actions">
                <x-button :href="route('admin.users.index')" variant="ghost" inset="right">
                    <span aria-hidden="true">←</span>
                    Back
                </x-button>
            </x-slot>
        </x-page-heading>

        <div
            x-data="{
                pronouns: '{{ old('pronouns.value', 'none') }}',
                pronounSubject: '{{ old('pronouns.subject', '') }}',
                pronounObject: '{{ old('pronouns.object', '') }}',
            }"
            x-init="
                $watch('pronouns', (value, oldValue) => {
                    if (value !== oldValue) {
                        pronounSubject = ''
                        pronounObject = ''
                    }
                })
            "
        >
            <x-form :action="route('admin.users.store')">
                <x-tabs :default-value="$errors->has('userBio.*') && ! $errors->hasAny(['name', 'email', 'pronouns']) ? 'bio' : 'info'">
                    <x-tabs.list @class(['hidden' => blank($form->published_fields)])>
                        <x-tabs.tab value="info">
                            <x-tabs.tab-icon><x-icon :name="Tabler::InfoCircle" size="sm" /></x-tabs.tab-icon>
                            Basic info
                            @if ($errors->hasAny(['email', 'name', 'pronouns']))
                                <span class="text-danger-500 shrink-0">
                                    <x-icon.micro.alert />
                                </span>
                            @endif
                        </x-tabs.tab>
                        <x-tabs.tab value="bio">
                            <x-tabs.tab-icon><x-icon :name="Tabler::UserCircle" size="sm" /></x-tabs.tab-icon>
                            Bio
                            @if ($errors->has('userBio.*'))
                                <span class="text-danger-500 shrink-0">
                                    <x-icon.micro.alert />
                                </span>
                            @endif
                        </x-tabs.tab>
                    </x-tabs.list>

                    <x-tabs.panel value="info" class="space-y-12">
                        <x-fieldset>
                            <x-fieldset.group constrained>
                                <x-input
                                    label="Name"
                                    description="For privacy reasons, consider using a nickname rather than a user’s real name"
                                    name="name"
                                    :value="old('name')"
                                />

                                <x-input.email label="Email address" name="email" :value="old('email')" />

                                <x-field>
                                    <x-field.label>Password</x-field.label>
                                    <x-text>
                                        After the account is created, a password will be generated and emailed to the user
                                    </x-text>
                                </x-field>

                                <x-field name="pronouns[value]">
                                    <x-field.label>Pronouns</x-field.label>

                                    <x-select x-model="pronouns" class="max-w-fit">
                                        <x-select.item value="none">Prefer not to share</x-select.item>
                                        <x-select.item value="male">He/Him</x-select.item>
                                        <x-select.item value="female">She/Her</x-select.item>
                                        <x-select.item value="neutral">They/Them</x-select.item>
                                        <x-select.item value="other">Other pronouns not listed (please specify)</x-select.item>
                                    </x-select>
                                </x-field>

                                <div x-show="pronouns === 'other'" class="space-y-6" x-cloak>
                                    <x-input
                                        label="What is your subject pronoun?"
                                        name="pronouns[subject]"
                                        x-model="pronounSubject"
                                        placeholder="He, she, they, ze, etc."
                                    />

                                    <x-input
                                        label="What is your object pronoun?"
                                        name="pronouns[object]"
                                        x-model="pronounObject"
                                        placeholder="Him, her, them, zir, etc."
                                    />
                                </div>

                                <x-field>
                                    <x-field.label>User photo</x-field.label>
                                    <livewire:media-upload-avatar />
                                </x-field>
                            </x-fieldset.group>
                        </x-fieldset>

                        <x-fieldset>
                            <x-fieldset.group constrained>
                                <x-field>
                                    <x-field.label>Role(s) assigned to this user</x-field.label>
                                    <x-field.description>
                                        Roles control what users can do inside of Nova. You can assign as many roles as
                                        needed to users.
                                    </x-field.description>

                                    <livewire:users-manage-roles />
                                </x-field>
                            </x-fieldset.group>
                        </x-fieldset>

                        <x-fieldset>
                            <x-panel variant="well">
                                <x-panel.header
                                    title="Characters assigned to this user"
                                    description="Users can be assigned as many characters as you want"
                                ></x-panel.header>

                                <livewire:users-manage-characters />
                            </x-panel>
                        </x-fieldset>
                    </x-tabs.panel>

                    <x-tabs.panel value="bio" class="w-full max-w-md">
                        <livewire:dynamic-form :form="$form" :admin="true" />
                    </x-tabs.panel>
                </x-tabs>

                <x-fieldset.controls>
                    <x-button type="submit" variant="primary">Add</x-button>
                    <x-button :href="route('admin.users.index')" variant="ghost">Cancel</x-button>
                </x-fieldset.controls>
            </x-form>
        </div>
    </x-spacing>
</x-admin-layout>
