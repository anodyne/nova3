<x-modal.slide-over :size-class="$this->sizeClass()"
    title="Post summary"
    description="If your post contains content intended only for mature audiences or that could be difficult for some people to read, you can provide a summary of the post."
    :icon="Tabler::Blockquote"
>
    <x-form action="">
        <x-fieldset.group>
            <x-field name="summary">
                <x-field.label>Summary</x-field.label>
                <x-input.textarea wire:model.blur="summary" rows="15" />
            </x-field>
        </x-fieldset.group>
    </x-form>

    <x-slot name="footer">
        <x-button wire:click="save" variant="primary">Save</x-button>
        <x-button wire:click="$dispatch('modal-close')" variant="ghost">Cancel</x-button>
    </x-slot>
</x-modal.slide-over>
