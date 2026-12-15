@use('Nova\Settings\Enums\PostingTarget')
@use('Nova\Settings\Enums\PostingTimeframe')

<x-form action="" wire:submit="save">
    <x-fieldset>
        <x-fieldset.heading :icon="Tabler::Gavel" heading="Activity requirements">
            <x-description>Set the game’s activity requirements for players.</x-description>
        </x-fieldset.heading>

        <x-fieldset.group constrained>
            <x-field error="form.requirement">
                <x-field.label>Posting requirements</x-field.label>

                <x-field.description>
                    Players will be expected to meet these posting requirements at the activity timeframe specified
                    below
                </x-field.description>

                <div class="grid grid-cols-2 gap-4">
                    <x-input.number min="0" aria-label="Number of posts" wire:model.numeric="form.requirement" />

                    <x-select wire:model="form.target" aria-label="Measured in">
                        @foreach (PostingTarget::cases() as $target)
                            <x-select.item value="{{ $target->value }}">
                                {{ $target->getLabel() }}
                            </x-select.item>
                        @endforeach
                    </x-select>
                </div>
            </x-field>

            <x-field>
                <x-field.label>Activity timeframe</x-field.label>
                <x-field.description>Players will be required to meet the above posting requirements at this interval</x-field.description>

                <x-radio.group wire:model.live="form.timeframe">
                    @foreach (PostingTimeframe::cases() as $timeframe)
                        <x-field data-variant="inline">
                            <x-radio :value="$timeframe->value" />
                            <div>
                                <x-field.label>{{ $timeframe->getLabel() }}</x-field.label>
                                <x-field.description>{{ $timeframe->getDescription() }}</x-field.description>
                            </div>
                        </x-field>
                    @endforeach
                </x-radio.group>
            </x-field>

            @if ($form->timeframe === PostingTimeframe::Rolling)
                <x-field error="form.rollingDays" class="w-full sm:w-1/2">
                    <x-field.label>Number of days</x-field.label>
                    <x-input.number min="0" wire:model.numeric="form.rollingDays" />
                </x-field>
            @endif
        </x-fieldset.group>
    </x-fieldset>

    <x-fieldset.controls>
        <x-button type="submit" variant="primary">Update</x-button>
    </x-fieldset.controls>
</x-form>
