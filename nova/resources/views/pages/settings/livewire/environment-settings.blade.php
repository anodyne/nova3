@use('Nova\Settings\Enums\ServerEnvironment')

<x-modal.slide-over :size-class="$this->sizeClass()" title="Environment settings" color="success" :icon="Tabler::Leaf">
    <x-form action="">
        <x-fieldset.group>
            <x-field>
                <x-field.label>Environment</x-field.label>
                <div>
                    <x-segmented-control wire:model.live="form.environment">
                        @foreach (ServerEnvironment::cases() as $environment)
                            <x-segmented-control.item :value="$environment->value">
                                {{ $environment->getLabel() }}
                            </x-segmented-control.item>
                        @endforeach
                    </x-segmented-control>
                </div>
            </x-field>

            @if ($form->environment === ServerEnvironment::Local)
                <x-callout.warning>
                    The local environment is intended only for development purposes. Some features may not work as
                    expected when operating in this mode.
                </x-callout.warning>
            @endif

            <x-field data-variant="inline">
                <div>
                    <x-field.label>Debug mode</x-field.label>
                    <x-field.description>Enabling debug mode will allow informational messages, warnings, and errors to be displayed on screen</x-field.description>
                </div>
                <x-switch wire:model.live="form.debugMode" />
            </x-field>

            @if ($form->debugMode === true && $form->environment === ServerEnvironment::Production)
                <x-callout.danger>
                    In a production environment, debug mode should always be off. If debug mode is on in production, you
                    risk exposing sensitive configuration values to your end users.
                </x-callout.danger>
            @endif

            <x-input
                label="Site URL"
                description="Use caution when changing your site’s URL as it could have unintended side effects"
                wire:model.blur="form.url"
                placeholder="Update your site URL"
            />
        </x-fieldset.group>
    </x-form>

    <x-slot name="footer">
        <x-button wire:click="save" variant="primary">Update</x-button>
        <x-button wire:click="close" variant="ghost" :loading="false">Cancel</x-button>
    </x-slot>
</x-modal.slide-over>
