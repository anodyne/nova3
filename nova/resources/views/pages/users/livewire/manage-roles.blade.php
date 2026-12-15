<div>
    {{-- Always submits an empty entry, so saving with no roles chosen clears them rather than leaving them unchanged --}}
    <input type="hidden" name="assigned_roles[]" value="" />

    <x-combobox name="assigned_roles[]" placeholder="Choose roles" wire:model.live="assigned" multiple>
        @foreach ($roles as $role)
            <x-combobox.item :value="$role->id">{{ $role->display_name }}</x-combobox.item>
        @endforeach
    </x-combobox>
</div>
