@use('Nova\Departments\Models\Position')

<x-admin-layout>
    <x-spacing constrained>
        <x-page-heading>
            @can('viewAny', Position::class)
                <x-slot name="actions">
                    <x-button
                        :href="$selectedDepartment ? route('admin.positions.index', 'department='.$selectedDepartment?->id) : route('admin.positions.index')"
                        variant="ghost"
                        inset="right"
                    >
                        <span aria-hidden="true">←</span>
                        Back
                    </x-button>
                </x-slot>
            @endcan
        </x-page-heading>

        <x-form :action="route('admin.positions.store')">
            <x-fieldset>
                <x-fieldset.group constrained>
                    <x-input label="Name" name="name" :value="old('name')" />

                    <x-field name="department_id">
                        <x-field.label>Department</x-field.label>

                        <x-select placeholder="Select a department" :default-value="old('department_id', $selectedDepartment?->id)">
                            @foreach ($departments as $department)
                                <x-select.item value="{{ $department->id }}">
                                    {{ $department->name }}
                                </x-select.item>
                            @endforeach
                        </x-select>
                    </x-field>

                    <x-field name="description">
                        <x-field.label>Description</x-field.label>
                        <x-input.textarea rows="5">{{ old('description') }}</x-input.textarea>
                    </x-field>

                    <x-field data-variant="inline">
                        <x-switch name="status" :default-checked="old('status')" />
                        <x-field.label>Active</x-field.label>
                    </x-field>

                    <x-field name="tags">
                        <x-field.label>Tags</x-field.label>
                        <x-field.description>A comma-separated list of tags that can be used for organizing your manifest(s)</x-field.description>
                        <x-input.textarea rows="2">{{ old('tags') }}</x-input.textarea>
                    </x-field>
                </x-fieldset.group>
            </x-fieldset>

            <x-fieldset>
                <x-fieldset.heading :icon="Tabler::DoorEnter" heading="Availability">
                    <x-description>
                        You can allow or prevent players from picking this position by setting the number of available
                        slots.
                    </x-description>

                    @can('update', settings())
                        <x-description>
                            Nova can keep the number of available slots for a position updated for you as characters are
                            assigned and un-assigned to the position. You can update the availability settings for
                            individual character types from Character Settings.
                        </x-description>

                        <x-button :href="route('admin.settings.characters.edit')">
                            Go to character settings
                            <span aria-hidden="true">→</span>
                        </x-button>
                    @endcan
                </x-fieldset.heading>

                <x-fieldset.group constrained>
                    <div class="w-full sm:w-1/2">
                        <x-field name="available">
                            <x-field.label>Available Slots</x-field.label>
                            <x-input.number name="available" min="0" :default-value="old('available', 0)" />
                        </x-field>
                    </div>
                </x-fieldset.group>
            </x-fieldset>

            <x-fieldset.controls>
                <x-button type="submit" variant="primary">Add</x-button>
                <x-button
                    :href="route('admin.positions.index', 'department='.$selectedDepartment?->id)"
                    variant="ghost"
                >
                    Cancel
                </x-button>
            </x-fieldset.controls>
        </x-form>
    </x-spacing>
</x-admin-layout>
