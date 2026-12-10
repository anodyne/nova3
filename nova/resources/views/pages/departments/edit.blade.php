@use('Nova\Foundation\Enums\BasicStatus')

<x-admin-layout>
    <x-spacing constrained>
        <x-page-heading>
            @can('viewAny', $department::class)
                <x-slot name="actions">
                    <x-button :href="route('admin.departments.index')" variant="ghost" inset="right">
                        <span aria-hidden="true">←</span>
                        Back
                    </x-button>
                </x-slot>
            @endcan
        </x-page-heading>

        <x-form :action="route('admin.departments.update', $department)" method="PUT">
            <x-fieldset>
                <x-fieldset.group constrained>
                    <x-input label="Name" name="name" :value="old('name', $department->name)" />

                    <x-field name="description">
                        <x-field.label>Description</x-field.label>
                        <x-input.textarea rows="5">
                            {{ old('description', $department->description) }}
                        </x-input.textarea>
                    </x-field>

                    <x-field data-variant="inline">
                        <x-switch name="status" :default-checked="old('status', $department->status === BasicStatus::Active)" />
                        <x-field.label>Active</x-field.label>
                    </x-field>

                    <x-field name="tags">
                        <x-field.label>Tags</x-field.label>
                        <x-field.description>A comma-separated list of tags that can be used for organizing your manifest(s)</x-field.description>
                        <x-input.textarea rows="2">
                            {{ old('tags', $department->tags_as_string) }}
                        </x-input.textarea>
                    </x-field>
                </x-fieldset.group>
            </x-fieldset>

            <x-fieldset>
                <x-fieldset.heading :icon="Tabler::Photo" heading="Header image">
                    <x-description>
                        Header images are used on the public-facing site to give you more control over the look and feel
                        of your manifest. Header images should be 4 times larger than the size you want to display it at
                        (for high resolution displays), but not more than 5MB in size.
                    </x-description>
                </x-fieldset.heading>

                <x-fieldset.group constrained>
                    <livewire:media-upload-image :model="$department" media-collection-name="header" />
                </x-fieldset.group>
            </x-fieldset>

            <x-fieldset.controls>
                <x-button type="submit" variant="primary">Update</x-button>
                <x-button :href="route('admin.departments.index')" variant="ghost">Cancel</x-button>
            </x-fieldset.controls>
        </x-form>
    </x-spacing>
</x-admin-layout>
