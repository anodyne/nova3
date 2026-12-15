@use('Nova\Menus\Enums\LinkTarget')
@use('Nova\Menus\Enums\LinkType')
@use('Nova\Menus\Models\MenuItem')

<x-admin-layout>
    <x-spacing constrained>
        <x-page-heading>
            @can('viewAny', MenuItem::class)
                <x-slot name="actions">
                    <x-button :href="route('admin.menu-items.index')" variant="ghost" inset="right">
                        <span aria-hidden="true">←</span>
                        Back
                    </x-button>
                </x-slot>
            @endcan
        </x-page-heading>

        <x-form :action="route('admin.menu-items.store')">
            <x-fieldset x-data="{ linkType: {{ Js::from(old('link_type')) }} }">
                <x-fieldset.group constrained>
                    <x-radio.group x-model="linkType" name="link_type" aria-label="Link type">
                        <x-field data-variant="inline">
                            <x-radio :value="LinkType::Page->value" />
                            <div>
                                <x-field.label>Link to a Nova page</x-field.label>
                                <x-field.description>Choose a Nova page to link to</x-field.description>
                            </div>
                        </x-field>

                        <x-field data-variant="inline">
                            <x-radio :value="LinkType::Url->value" />
                            <div>
                                <x-field.label>Link to a URL</x-field.label>
                                <x-field.description>Create a link directly to a URL</x-field.description>
                            </div>
                        </x-field>
                    </x-radio.group>
                </x-fieldset.group>

                <x-fieldset.group x-show="linkType !== null" x-cloak constrained>
                    <x-input label="Label" name="label" :value="old('label')"/>

                    <x-field name="page_id" x-show="linkType === 'page'" x-cloak>
                        <x-field.label>Page</x-field.label>
                        <x-field.description>You can only choose pages intended for the public site to link to</x-field.description>

                        <x-select placeholder="Do not use a page">
                            <x-select.item value="">Do not use a page</x-select.item>
                            @foreach ($pages as $page)
                                <x-select.item value="{{ $page->id }}">{{ $page->name }}</x-select.item>
                            @endforeach
                        </x-select>
                    </x-field>

                    <x-field x-show="linkType === 'url'" x-cloak>
                        <x-field.label>URL</x-field.label>
                        <x-field.input name="url" :value="old('url')"/>
                    </x-field>

                    <x-field name="target">
                        <x-field.label>Open in</x-field.label>

                        <x-select :default-value="old('target', LinkTarget::Self->value)">
                            @foreach (LinkTarget::toOptions() as $value => $target)
                                <x-select.item value="{{ $value }}">{{ $target }}</x-select.item>
                            @endforeach
                        </x-select>
                    </x-field>

                    <x-field>
                        <x-field.label>Icon</x-field.label>
                        <livewire:icon-picker :selected="old('icon')"/>
                    </x-field>

                    <x-field name="parent_id">
                        <x-field.label>Parent menu item</x-field.label>
                        <x-field.description>You can nest menu items and create a simple dropdown menu (one level deep only) by selecting a parent menu item</x-field.description>

                        <x-select placeholder="No parent menu item">
                            <x-select.item value="">No parent menu item</x-select.item>
                            @foreach ($parentMenuItems as $parentItem)
                                <x-select.item value="{{ $parentItem->id }}">{{ $parentItem->label }}</x-select.item>
                            @endforeach
                        </x-select>
                    </x-field>

                    <x-field data-variant="inline">
                        <x-switch name="status" :default-checked="old('status')" />
                        <x-field.label>Active</x-field.label>
                    </x-field>
                </x-fieldset.group>
            </x-fieldset>

            <x-fieldset.controls>
                <x-button type="submit" variant="primary">Add</x-button>
                <x-button :href="route('admin.menu-items.index')" variant="ghost">Cancel</x-button>
            </x-fieldset.controls>
        </x-form>
    </x-spacing>
</x-admin-layout>
