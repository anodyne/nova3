<x-admin-layout>
    <x-spacing constrained>
        <x-page-heading>
            <x-slot name="actions">
                <x-button.find-setting />
            </x-slot>
        </x-page-heading>

        <x-form :action="route('admin.settings.applications.update')" method="PUT">
            <x-fieldset>
                <x-fieldset.group constrained>
                    <x-field data-variant="inline">
                        <div>
                            <x-field.label>Applications enabled</x-field.label>
                            <x-field.description>Allow new players to apply to join the game</x-field.description>
                        </div>
                        <x-switch name="enabled" :default-checked="old('enabled', $settings->enabled)" />
                    </x-field>

                    <x-field data-variant="inline">
                        <div>
                            <x-field.label>Always show voting results</x-field.label>
                            <x-field.description>Show the results of voting prior to a reviewer submitting their own vote</x-field.description>
                        </div>
                        <x-switch
                            name="alwaysShowResults"
                            :default-checked="old('alwaysShowResults', $settings->alwaysShowResults ?? false)"
                        />
                    </x-field>

                    <x-field data-variant="inline">
                        <div>
                            <x-field.label>Allow vote changes</x-field.label>
                            <x-field.description>Allow reviewers to update their vote after submitting</x-field.description>
                        </div>
                        <x-switch
                            name="allowVoteChanging"
                            :default-checked="old('allowVoteChanging', $settings->allowVoteChanging ?? false)"
                        />
                    </x-field>

                    <x-field data-variant="inline">
                        <div>
                            <x-field.label>Show decision message</x-field.label>
                            <x-field.description>Allow all reviewers to see the final decision message sent to the applicant</x-field.description>
                        </div>
                        <x-switch
                            name="showDecisionMessage"
                            :default-checked="old('showDecisionMessage', $settings->showDecisionMessage ?? false)"
                        />
                    </x-field>
                </x-fieldset.group>

                <x-fieldset.group>
                    <x-field name="disabled_message">
                        <x-field.label>Disabled message</x-field.label>
                        <x-field.description>This is the message users will see when applications are disabled</x-field.description>
                        <x-input.textarea id="disabled_message" rows="3">{{ $settings->disabledMessage }}</x-input.textarea>
                    </x-field>
                </x-fieldset.group>
            </x-fieldset>

            <x-fieldset>
                <x-fieldset.heading :icon="Tabler::Users" heading="Reviewers">
                    <x-description>
                        Control the users who are involved in reviewing new users and characters to join the game.
                    </x-description>
                </x-fieldset.heading>

                <x-fieldset.group>
                    <x-panel variant="well">
                        <x-panel.header
                            title="Global reviewers"
                            description="Reviewers that are added to every new application (in addition to users with the Approve Applications permission)"
                        ></x-panel.header>

                        <livewire:settings-manage-global-reviewers />

                        @if ($usersWithApprovePermissionsCount === 0)
                            <x-panel.footer>
                                <x-description.danger>
                                    None of the global reviewers have permission to approve applications. Please make
                                    sure that at least one global reviewer has the
                                    <code class="font-semibold">application.approve</code>
                                    permission.
                                </x-description.danger>
                            </x-panel.footer>
                        @endif
                    </x-panel>
                </x-fieldset.group>
            </x-fieldset>

            <x-fieldset.controls>
                <x-button type="submit" variant="primary">Update</x-button>
            </x-fieldset.controls>
        </x-form>
    </x-spacing>
</x-admin-layout>
