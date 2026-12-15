<x-modal.slide-over :size-class="$this->sizeClass()">
    <x-slot name="title">Admin theme builder</x-slot>

    <x-form action="">
        <x-fieldset.group>
            @foreach (['primary', 'danger', 'info', 'success', 'warning'] as $semanticColor)
                <div data-slot="control">
                    <x-field>
                        <x-field.label>{{ ucfirst($semanticColor) }}</x-field.label>

                        <x-select wire:model.live="{{ $semanticColor }}">
                            @foreach ($colors as $color)
                                <x-select.item value="{{ $color }}">
                                    <div class="flex items-center gap-2">
                                        <div class="bg-{{ strtolower($color) }}-500 size-5 rounded-full"></div>

                                        {{ $color }}
                                    </div>
                                </x-select.item>
                            @endforeach
                        </x-select>
                    </x-field>

                    @if ($this->isOutOfBounds($semanticColor))
                        <x-description.warning class="mt-4">
                            You’ve selected a {{ $semanticColor }} color that deviates from established user experience
                            conventions and can potentially cause confusion for users. It’s highly recommended to use a
                            color that users will expect for this type of action
                            ({{ collect($this->getInBoundsColorsFor($semanticColor))->map('strtolower')->join(', ', ', or ') }}).
                        </x-description.warning>
                    @endif
                </div>
            @endforeach

            <x-field>
                <x-field.label>Gray shade</x-field.label>

                <x-select wire:model.live="gray">
                    @foreach ($grays as $grayShade)
                        <x-select.item value="{{ $grayShade }}">
                            <div class="flex items-center gap-2">
                                <div class="bg-{{ strtolower($grayShade) }}-400 size-5 rounded-full"></div>

                                {{ $grayShade }}
                            </div>
                        </x-select.item>
                    @endforeach
                </x-select>
            </x-field>
        </x-fieldset.group>
    </x-form>

    <x-slot name="footer">
        <x-button type="button" wire:click="save" variant="primary">Save</x-button>
        <x-button type="button" wire:click="close" variant="ghost">Cancel</x-button>
    </x-slot>
</x-modal.slide-over>
