<div data-slot="control">
    {{-- The server searches the icons, so the select keeps every item it is given --}}
    <x-select
        wire:model.live="selected"
        placeholder="Choose an icon"
        filter="false"
        x-init="$el.itemToLabel = (icon) => icon.replace(/^tabler-/, '').split('-').map((word) => word.charAt(0).toUpperCase() + word.slice(1)).join(' ')"
        x-on:querychange.debounce="$wire.set('query', $event.detail.value)"
    >
        <x-select.trigger />
        <x-select.clear aria-label="Clear icon" />

        <x-select.content>
            <x-select.input placeholder="Search for an icon..." />
            <x-select.empty>No icons found</x-select.empty>

            <x-select.list>
                @foreach ($filteredIcons as $icon)
                    <x-select.item :value="$icon" :label="str($icon)->replace('tabler-', '')->headline()">
                        @svg($icon, 'size-6 shrink-0')
                        {{ str($icon)->replace('tabler-', '')->headline() }}
                    </x-select.item>
                @endforeach
            </x-select.list>
        </x-select.content>
    </x-select>

    <input type="hidden" name="{{ $field }}" value="{{ $selected }}" />
</div>
