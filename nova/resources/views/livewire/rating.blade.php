@use('Nova\Stories\Enums\ContentRatingValue')

<div data-slot="control">
    {{-- The slider ignores Livewire updates, so the colour for the level lives on this wrapper --}}
    <div
        @class([
            '**:data-[slot=slider-track]:h-5 **:data-[slot=slider-thumb]:size-5',
            '**:data-[slot=slider-indicator]:bg-gray-300 dark:**:data-[slot=slider-indicator]:bg-white/15' => $value === ContentRatingValue::Level0,
            '**:data-[slot=slider-indicator]:bg-yellow-300' => $value === ContentRatingValue::Level1,
            '**:data-[slot=slider-indicator]:bg-orange-400' => $value === ContentRatingValue::Level2,
            '**:data-[slot=slider-indicator]:bg-red-500' => $value === ContentRatingValue::Level3,
        ])
    >
        <x-slider wire:model.live="value" min="0" max="3" :default-value="$value->value">
            @foreach (range(0, 3) as $i)
                <x-slider.tick :value="$i">{{ $i }}</x-slider.tick>
            @endforeach
        </x-slider>
    </div>

    <x-field.description class="mt-3">
        {{ settings("ratings.{$area}.description{$value->value}") }}
    </x-field.description>

    <div class="hidden flex items-center gap-x-[3px] overflow-hidden rounded-full">
        @foreach (ContentRatingValue::casesForRatings() as $rating)
            <button
                type="button"
                wire:click="$set('value', {{ $rating }})"
                @class([
                    'm-0 flex-1 py-1 text-center text-base font-semibold transition md:py-0.5 md:text-sm',
                    'bg-gray-200 hover:bg-gray-300 dark:bg-gray-600 dark:hover:bg-gray-700' => $value->value < $rating->value,
                    'bg-green-500 text-white hover:bg-green-500' => $value->value >= $rating->value && $value === ContentRatingValue::Level0,
                    'bg-yellow-300 text-yellow-700 hover:bg-yellow-300' => $value->value >= $rating->value && $value === ContentRatingValue::Level1,
                    'bg-orange-400 text-white hover:bg-orange-400' => $value->value >= $rating->value && $value === ContentRatingValue::Level2,
                    'bg-red-500 text-white hover:bg-red-500' => $value->value >= $rating->value && $value === ContentRatingValue::Level3,
                ])
            >
                @if ($value === $rating)
                    <span>{{ $value->value }}</span>
                @else
                    <span>&nbsp;</span>
                @endif
            </button>
        @endforeach
    </div>

    <x-text class="hidden mt-2">
        {{ settings("ratings.{$area}.description{$value->value}") }}
    </x-text>

    <input type="hidden" name="{{ $area }}[rating]" value="{{ $value->value }}"/>
</div>
