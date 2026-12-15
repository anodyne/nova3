@use('Nova\Stories\Enums\PositionDirection')

<x-modal.slide-over :size-class="$this->sizeClass()"
    title="Update post position"
    description="Posts live on a timeline which allows you to set exactly where this post should appear in the story’s timeline."
    :icon="Tabler::TimelineEvent"
>
    <x-radio.group wire:model.live="direction" aria-label="Post position">
        <x-field data-variant="inline">
            <x-radio value="after" />
            <div>
                <x-field.label>Custom position</x-field.label>
                <x-field.description>Choose which post your post will appear near in the story</x-field.description>
            </div>
        </x-field>

        <x-field data-variant="inline">
            <x-radio value="start" />
            <div>
                <x-field.label>Start of the story</x-field.label>
                <x-field.description>Your post will appear as the first post in the story</x-field.description>
            </div>
        </x-field>

        <x-field data-variant="inline">
            <x-radio value="end" />
            <div>
                <x-field.label>End of the story</x-field.label>
                <x-field.description>Your post will appear as the last post in the story</x-field.description>
            </div>
        </x-field>
    </x-radio.group>

    @if ($direction === PositionDirection::After)
        <x-panel.manage.search :$search placeholder="Find a post in the current story">
            @if ($searchResults->count() === 0)
                <x-empty variant="compact">
                    <x-icon :name="Tabler::Book2" />
                    <x-empty.heading>No posts found</x-empty.heading>
                </x-empty>
            @else
                <div class="flex flex-col">
                    @foreach ($searchResults as $post)
                        <x-panel.manage.result-item
                            :value="$post->id"
                            :text="$post->title"
                        ></x-panel.manage.result-item>
                    @endforeach
                </div>
            @endif
        </x-panel.manage.search>

        @if ($neighbor)
            <div class="space-y-3">
                <div>
                    <x-h2>{{ $neighbor?->title }}</x-h2>
                    <x-text><em>{{ $neighbor?->location_day_time }}</em></x-text>
                </div>

                <x-text size="lg">{{ $neighbor?->authors_string }}</x-text>

                <x-field>
                    <x-field.label>Move this post</x-field.label>

                    <div>

                        <x-segmented-control wire:model.live="direction">

                            <x-segmented-control.item :value="PositionDirection::Before->value">Before this post</x-segmented-control.item>

                            <x-segmented-control.item :value="PositionDirection::After->value">After this post</x-segmented-control.item>

                        </x-segmented-control>

                    </div>
                </x-field>
            </div>
        @endif
    @endif

    <x-slot name="footer">
        <x-button type="button" wire:click="save" variant="primary">Update</x-button>
        <x-button type="button" wire:click="$dispatch('modal-close')" variant="ghost">Cancel</x-button>
    </x-slot>
</x-modal.slide-over>
