<x-field>
    <x-field.label>Public site theme</x-field.label>

    <div class="flex items-center gap-2" data-slot="control">
        <x-select name="theme" wire:model.live="selected">
            @foreach ($availableThemes as $theme)
                <x-select.item value="{{ $theme->location }}">
                    {{ $theme->name }}
                </x-select.item>
            @endforeach
        </x-select>

        <div class="flex shrink-0 items-center">
            <x-button
                wire:click="$dispatch('modal-open', {modal: 'theme-settings', props: {'theme': '{{ $selectedTheme->location }}'}})"
                variant="subtle"
                square
            >
                <span class="shrink-0">
                    <x-icon :name="Tabler::Settings" size="md" />
                </span>
            </x-button>
        </div>
    </div>
</x-field>
