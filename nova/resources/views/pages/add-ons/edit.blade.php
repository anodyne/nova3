@use('Nova\Addons\Enums\AddonType')
@use('Nova\Foundation\Enums\BasicStatus')

<x-admin-layout>
    <x-spacing constrained>
        <x-page-heading>
            <x-slot name="actions">
                @can('viewAny', $addon::class)
                    <x-button :href="route('admin.addons.index')" variant="ghost" inset="right">
                        <span aria-hidden="true">←</span>
                        Back
                    </x-button>
                @endcan
            </x-slot>
        </x-page-heading>

        <x-form :action="route('admin.addons.update', $addon)" method="PUT">
            <x-fieldset>
                <x-fieldset.group constrained>
                    <x-field error="name">
                        <x-field.label>Name</x-field.label>
                        <x-input name="name" :value="old('name', $addon->name)" />
                    </x-field>

                    <x-field error="location">
                        <x-field.label>Location</x-field.label>
                        <x-input.group>
                            <span>addons/</span>
                            <x-input name="location" :value="old('location', $addon->location)" />
                        </x-input.group>
                    </x-field>

                    <x-field>
                        <x-field.label>Version</x-field.label>
                        <x-field.description>Be careful when updating the version number for existing add-ons as this could cause issues with any version checking</x-field.description>
                        <x-input name="version" :value="old('version', $addon->version)" />
                    </x-field>

                    <x-field>
                        <x-field.label>Preview image filename</x-field.label>
                        <x-input name="preview" :value="old('preview', $addon->preview)" />
                    </x-field>

                    <x-field>
                        <x-field.label>Type</x-field.label>
                        <div>
                            <x-segmented-control name="type" default-value="{{ $addon->type->value }}">
                                @foreach (AddonType::cases() as $addonType)
                                    <x-segmented-control.item :value="$addonType->value">
                                        {{ $addonType->getLabel() }}
                                    </x-segmented-control.item>
                                @endforeach
                            </x-segmented-control>
                        </div>
                    </x-field>

                    <x-field>
                        <x-field.label>Credits</x-field.label>
                        <x-field.description>
                            We strongly encourage providing detailed credits for your add-on. If you used an icon set or borrowed code from someone or even got inspiration from another site, this is the place to provide the appropriate credit.
                        </x-field.description>
                        <x-input.textarea name="credits">{{ old('credits', $addon->credits) }}</x-input.textarea>
                    </x-field>

                    <x-field data-variant="inline">
                        <x-switch name="status" :default-checked="old('status', $addon->status === BasicStatus::Active)" />
                        <x-field.label>Active</x-field.label>
                    </x-field>
                </x-fieldset.group>
            </x-fieldset>

            <x-fieldset.controls>
                <x-button type="submit" variant="primary">Update</x-button>
                <x-button :href="route('admin.addons.index')" variant="ghost">Cancel</x-button>
            </x-fieldset.controls>
        </x-form>
    </x-spacing>
</x-admin-layout>
