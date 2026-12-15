@use('Nova\Foundation\Enums\BasicStatus')
@use('Nova\Stories\Enums\PostTypeField')
@use('Nova\Stories\Enums\PostTypeVisibility')

<x-admin-layout>
    <x-spacing constrained>
        <x-page-heading>
            @can('viewAny', $postType::class)
                <x-slot name="actions">
                    <x-button :href="route('admin.post-types.index')" variant="ghost" inset="right">
                        <span aria-hidden="true">←</span>
                        Back
                    </x-button>
                </x-slot>
            @endcan
        </x-page-heading>

        @if ($errors->any())
            <pre>{{ print_r($errors->toArray(), true) }}</pre>
        @endif

        <x-form :action="route('admin.post-types.update', $postType)" method="PUT" :space="false" class="mt-8">
            <x-tabs>
                <x-tabs.list>
                    <x-tabs.tab value="details">Details</x-tabs.tab>
                    <x-tabs.tab value="fields">Fields</x-tabs.tab>
                    <x-tabs.tab value="options">Options</x-tabs.tab>
                </x-tabs.list>

                <x-tabs.panel value="details" class="space-y-12">
                    <x-fieldset>
                        <x-fieldset.group constrained>
                            <x-input label="Name" name="name" :value="old('name', $postType->name)" />

                            <x-input label="Key" name="key" :value="old('key', $postType->key)" />

                            <x-field name="description">
                                <x-field.label>Description</x-field.label>
                                <x-input.textarea rows="3">
                                    {{ old('description', $postType->description) }}
                                </x-input.textarea>
                            </x-field>

                            <x-input
                                label="Accent color"
                                description="When setting the accent color for your post type icon, keep in mind that it could be displayed on either a light or dark background"
                                type="color"
                                name="color"
                                :value="old('color', $postType->color)"
                            />

                            <x-field>
                                <x-field.label>Icon</x-field.label>
                                <livewire:icon-picker :selected="old('icon', $postType->icon->value)" />
                            </x-field>
                        </x-fieldset.group>
                    </x-fieldset>

                    <x-fieldset>
                        <x-fieldset.heading :icon="Tabler::Eye" heading="Visibility">
                            <x-description>
                                When displayed on the public site, only in character posts will be visible. Out of
                                character posts will still be visible in the admin panel.
                            </x-description>
                        </x-fieldset.heading>

                        <div>
                            <x-segmented-control name="visibility" :default-value="old('visibility', $postType->visibility->value)" aria-label="Visibility">
                                @foreach (PostTypeVisibility::cases() as $visibility)
                                    <x-segmented-control.item :value="$visibility->value">{{ $visibility->getLabel() }}</x-segmented-control.item>
                                @endforeach
                            </x-segmented-control>
                        </div>
                    </x-fieldset>

                    <x-field data-variant="inline">
                        <x-switch name="status" :default-checked="old('status', $postType->status === BasicStatus::Active)" />
                        <x-field.label>Active</x-field.label>
                    </x-field>
                </x-tabs.panel>

                <x-tabs.panel value="fields" class="space-y-12">
                    <x-fieldset>
                        <x-fieldset.heading :icon="Tabler::Forms" heading="Fields">
                            <x-description>
                                Post types control which fields are available when creating a post of that type. You can
                                turn any of these fields on/off to suit your game’s needs.
                            </x-description>
                        </x-fieldset.heading>

                        <x-fieldset.group constrained>
                            @foreach (PostTypeField::cases() as $field)
                                <x-panel
                                    variant="well"
                                    x-data="{
                                        expanded: false,
                                        enabled: {{ Js::from(old('fields.' . $field->value . '.enabled', $postType->fields->{$field->value}->enabled)) }},
                                        required: {{ Js::from(old('fields.' . $field->value . '.required', $postType->fields->{$field->value}->required)) }}
                                    }"
                                >
                                    <x-panel.header class="cursor-pointer" x-on:click="expanded = !expanded">
                                        <x-slot name="title">
                                            <div class="flex items-center gap-x-1">
                                                <p>
                                                    {{ $field->getLabel() }}
                                                    field
                                                </p>
                                                <p class="text-danger-500 font-medium" x-show="required">*</p>
                                            </div>
                                        </x-slot>

                                        <x-slot name="badge">
                                            <x-badge color="success" x-show="enabled">Enabled</x-badge>
                                            <x-badge color="gray" x-show="!enabled">Disabled</x-badge>
                                        </x-slot>

                                        <x-slot name="actions">
                                            <div
                                                class="shrink-0 text-gray-400 transition-transform duration-200 dark:text-gray-500"
                                                x-bind:class="{
                                                    'rotate-90': expanded,
                                                }"
                                            >
                                                <x-icon :name="Tabler::ChevronRight" size="md" />
                                            </div>
                                        </x-slot>
                                    </x-panel.header>

                                    <x-panel x-show="expanded" x-collapse x-cloak>
                                        <x-spacing.group divided>
                                            <x-panel.group.row class="*:w-full">
                                                @php
                                                    $enabledId = "field_enabled_{$field->value}";
                                                    $description = $field->canBeDisabled()
                                                        ? "Use the {$field->value} field for this post type"
                                                        : 'This field cannot be disabled';
                                                @endphp

                                                <x-field data-variant="inline">
                                                    <div>
                                                        <x-field.label>Enabled</x-field.label>
                                                        @if (filled($description))
                                                            <x-field.description>{{ $description }}</x-field.description>
                                                        @endif
                                                    </div>
                                                    <x-switch
                                                        name="fields[{{ $field->value }}][enabled]"
                                                        x-model="enabled"
                                                        :disabled="! $field->canBeDisabled()"
                                                    />
                                                </x-field>
                                            </x-panel.group.row>

                                            <x-panel.group.row class="*:w-full">
                                                @php
                                                    $requiredId = "field_required_{$field->value}";
                                                    $description = $field->canBeRequired()
                                                        ? 'The field must have a value'
                                                        : 'The field cannot be required';
                                                @endphp

                                                <x-field data-variant="inline">
                                                    <div>
                                                        <x-field.label>Required</x-field.label>
                                                        @if (filled($description))
                                                            <x-field.description>{{ $description }}</x-field.description>
                                                        @endif
                                                    </div>
                                                    <x-switch
                                                        name="fields[{{ $field->value }}][required]"
                                                        x-model="required"
                                                        :disabled="! $field->canBeRequired()"
                                                    />
                                                </x-field>
                                            </x-panel.group.row>
                                        </x-spacing.group>
                                    </x-panel>
                                </x-panel>
                            @endforeach
                        </x-fieldset.group>
                    </x-fieldset>
                </x-tabs.panel>

                <x-tabs.panel value="options" class="space-y-12">
                    <x-fieldset>
                        <x-fieldset.heading :icon="Tabler::Adjustments" heading="Options">
                            <x-description>
                                Post types control the behavior of a post of that type with a wide range of options. You
                                can turn any of these options on/off to suit your game’s needs.
                            </x-description>
                        </x-fieldset.heading>

                        <x-fieldset.group constrained>
                            <x-field data-variant="inline">
                                <x-field.label>Send notification to users when published</x-field.label>
                                <x-switch
                                    name="options[notifiesUsers]"
                                    :default-checked="old('options[notifiesUsers]', $postType->options->notifiesUsers)"
                                />
                            </x-field>

                            <x-field data-variant="inline">
                                <x-field.label>Include in post tracking stats</x-field.label>
                                <x-switch
                                    name="options[includedInPostTracking]"
                                    :default-checked="old('options[includedInPostTracking]', $postType->options->includedInPostTracking)"
                                />
                            </x-field>

                            <x-field data-variant="inline">
                                <x-field.label>Allow multiple authors</x-field.label>
                                <x-switch
                                    name="options[allowsMultipleAuthors]"
                                    :default-checked="old('options[allowsMultipleAuthors]', $postType->options->allowsMultipleAuthors)"
                                />
                            </x-field>

                            <x-field data-variant="inline">
                                <x-field.label>Allow characters as authors</x-field.label>
                                <x-switch
                                    name="options[allowsCharacterAuthors]"
                                    :default-checked="old('options[allowsCharacterAuthors]', $postType->options->allowsCharacterAuthors)"
                                />
                            </x-field>

                            <x-field data-variant="inline">
                                <x-field.label>Allow users as authors</x-field.label>
                                <x-switch
                                    name="options[allowsUserAuthors]"
                                    :default-checked="old('options[allowsUserAuthors]', $postType->options->allowsUserAuthors)"
                                />
                            </x-field>

                            <x-field data-variant="inline">
                                <div>
                                    <x-field.label>Show content in timeline view</x-field.label>
                                    <x-field.description>Use caution when enabling this for post types that have large amounts of content as there could be a negative impact on page performance. This works best for post types with small amounts of content.</x-field.description>
                                </div>
                                <x-switch
                                    name="options[showContentInTimelineView]"
                                    :default-checked="old('options[showContentInTimelineView]', $postType->options->showContentInTimelineView)"
                                />
                            </x-field>

                            <x-field name="role_id" class="w-full md:w-2/3">
                                <x-field.label>Restrict posting</x-field.label>
                                <x-field.description>You can set a specific role a user must have in order to use certain post types</x-field.description>

                                <x-select placeholder="No role restrictions" :default-value="old('role_id', $postType->role_id)">
                                    <x-select.item value="">No role restrictions</x-select.item>
                                    @foreach ($roles as $role)
                                        <x-select.item value="{{ $role->id }}">
                                            {{ $role->display_name }}
                                        </x-select.item>
                                    @endforeach
                                </x-select>
                            </x-field>

                            <x-field name="options[editTimeframe]" class="w-full md:w-2/3">
                                <x-field.label>Published post editing timeframe</x-field.label>
                                <x-field.description>You can set how long after publishing authors can edit the post</x-field.description>

                                <x-select :default-value="old('options.editTimeframe', $postType->options->editTimeframe->value)">
                                    @foreach ($editTimeframes as $timeframe => $text)
                                        <x-select.item value="{{ $timeframe }}">
                                            {{ $text }}
                                        </x-select.item>
                                    @endforeach
                                </x-select>
                            </x-field>
                        </x-fieldset.group>
                    </x-fieldset>
                </x-tabs.panel>
            </x-tabs>

            <x-fieldset.controls class="mt-12">
                <x-button type="submit" variant="primary">Update</x-button>
                <x-button :href="route('admin.post-types.index')" variant="ghost">Cancel</x-button>
            </x-fieldset.controls>
        </x-form>
    </x-spacing>
</x-admin-layout>
