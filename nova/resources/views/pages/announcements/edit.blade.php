@use('Nova\Announcements\Models\Announcement')
@use('Nova\Foundation\Enums\PublishStatus')

<x-admin-layout>
    <x-spacing constrained>
        <x-page-heading>
            @can('viewAny', Announcement::class)
                <x-slot name="actions">
                    <x-button :href="route('admin.announcements.index')" variant="ghost" inset="right">
                        <span aria-hidden="true">←</span>
                        Back
                    </x-button>
                </x-slot>
            @endcan
        </x-page-heading>

        <x-form :action="route('admin.announcements.update', $announcement)" method="PUT">
            <x-fieldset>
                <x-fieldset.group constrained>
                    <x-input label="Title" name="title" :value="old('title', $announcement->title)" />

                    <x-field name="category">
                        <x-field.label>Category</x-field.label>
                        <x-field.description>You can select any existing category that you’ve used in the past, or you can create a new category.</x-field.description>

                        <x-autocomplete :default-value="old('category', $announcement->category)" open-on-focus>
                            @foreach ($categories as $category)
                                <x-autocomplete.item :value="$category">{{ $category }}</x-autocomplete.item>
                            @endforeach
                        </x-autocomplete>
                    </x-field>

                    <x-field>
                        <x-field.label>Status</x-field.label>
                        <div>
                            <x-segmented-control name="status" :default-value="old('status', $announcement->status->value)">
                                @foreach (PublishStatus::options(withPending: $announcement->status === PublishStatus::Pending) as $status)
                                    <x-segmented-control.item :value="$status->value">{{ $status->getLabel() }}</x-segmented-control.item>
                                @endforeach
                            </x-segmented-control>
                        </div>
                    </x-field>
                </x-fieldset.group>
            </x-fieldset>

            <x-fieldset>
                <x-editor name="content" :value="old('content', $announcement->content)"></x-editor>
            </x-fieldset>

            <x-fieldset.controls>
                <x-button type="submit" variant="primary">Update</x-button>
                <x-button :href="route('admin.announcements.index')" variant="ghost">Cancel</x-button>
            </x-fieldset.controls>
        </x-form>
    </x-spacing>
</x-admin-layout>
