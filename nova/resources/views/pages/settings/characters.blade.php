<x-admin-layout>
    <x-spacing constrained>
        <x-page-heading>
            <x-slot name="actions">
                <x-button.find-setting />
            </x-slot>
        </x-page-heading>

        <x-form :action="route('admin.settings.characters.update')" method="PUT">
            <x-fieldset>
                <x-callout.primary heading="Looking for character manifest settings?" :icon="Tabler::MasksTheater">
                    Character manifest settings can be found by going to the Design Page screen for the page the
                    character manifest block is on.
                </x-callout.primary>
            </x-fieldset>

            <x-fieldset>
                <x-fieldset.heading :icon="Tabler::CircleCheck" heading="Character creation approvals">
                    <x-description>
                        Set whether characters of certain types require approval before being activated.
                    </x-description>
                </x-fieldset.heading>

                <x-fieldset.group constrained>
                    <x-field data-variant="inline">
                        <div>
                            <x-field.label>Primary characters</x-field.label>
                            <x-field.description>Require approval for creating primary characters for users with the Create Primary Characters permission in one of their roles</x-field.description>
                        </div>
                        <x-switch name="approve_primary" :default-checked="old('approve_primary', $settings->approvePrimary)" />
                    </x-field>

                    <x-field data-variant="inline">
                        <div>
                            <x-field.label>Secondary characters</x-field.label>
                            <x-field.description>Require approval for creating secondary characters for users with the Create Secondary Characters permission in one of their roles</x-field.description>
                        </div>
                        <x-switch
                            name="approve_secondary"
                            :default-checked="old('approve_secondary', $settings->approveSecondary)"
                        />
                    </x-field>

                    <x-field data-variant="inline">
                        <div>
                            <x-field.label>Support characters</x-field.label>
                            <x-field.description>Require approval for creating support characters for users with the Create Support Characters permission in one of their roles</x-field.description>
                        </div>
                        <x-switch name="approve_support" :default-checked="old('approve_support', $settings->approveSupport)" />
                    </x-field>
                </x-fieldset.group>
            </x-fieldset>

            <x-fieldset>
                <x-fieldset.heading :icon="Tabler::Forbid2" heading="Character limits">
                    <x-description>
                        Define how many active characters a user can have linked to their account. Additional characters
                        beyond the limit can still be created, but will require approval to be activated.
                    </x-description>
                </x-fieldset.heading>

                <x-fieldset.group constrained>
                    <x-field data-variant="inline">
                        <x-switch
                            name="enforce_character_limits"
                            :default-checked="old('enforce_character_limits', $settings->enforceCharacterLimits)"
                        />
                        <x-field.label>Enforce character limits</x-field.label>
                    </x-field>

                    <div class="w-full sm:w-1/2">
                        <x-field name="character_limit">
                            <x-field.label>Character limit</x-field.label>
                            <x-input.number
                                name="character_limit"
                                min="0"
                                :default-value="old('character_limit', $settings->characterLimit)"
                            />
                        </x-field>
                    </div>
                </x-fieldset.group>
            </x-fieldset>

            <x-fieldset>
                <x-fieldset.heading :icon="Tabler::PlusMinus" heading="Automatic position availability">
                    <x-description>
                        You can pick which character statuses will trigger Nova to automatically update position
                        availability. If none are selected, you will need to manage the availability of positions
                        manually.
                    </x-description>
                </x-fieldset.heading>

                <x-fieldset.group constrained>
                    <x-field data-variant="inline">
                        <x-switch
                            name="auto_availability_primary"
                            :default-checked="old('auto_availability_primary', $settings->autoAvailabilityForPrimary)"
                        />
                        <x-field.label>Primary characters</x-field.label>
                    </x-field>

                    <x-field data-variant="inline">
                        <x-switch
                            name="auto_availability_secondary"
                            :default-checked="old('auto_availability_secondary', $settings->autoAvailabilityForSecondary)"
                        />
                        <x-field.label>Secondary characters</x-field.label>
                    </x-field>

                    <x-field data-variant="inline">
                        <x-switch
                            name="auto_availability_support"
                            :default-checked="old('auto_availability_support', $settings->autoAvailabilityForSupport)"
                        />
                        <x-field.label>Support characters</x-field.label>
                    </x-field>
                </x-fieldset.group>
            </x-fieldset>

            <x-fieldset.controls>
                <x-button type="submit" variant="primary">Update</x-button>
            </x-fieldset.controls>
        </x-form>
    </x-spacing>
</x-admin-layout>
