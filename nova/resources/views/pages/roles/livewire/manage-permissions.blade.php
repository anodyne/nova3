<x-combobox name="assigned_permissions[]" placeholder="Choose permissions" wire:model.live="assigned" multiple>
    @foreach ($permissions as $permission)
        <x-combobox.item :value="$permission->id">
            {{ $permission->display_name }}
        </x-combobox.item>
    @endforeach
</x-combobox>
