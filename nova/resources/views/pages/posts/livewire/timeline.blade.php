<x-spacing>
    <div class="flex items-center gap-4">
        <x-select class="max-w-fit" wire:model.live="storyId" placeholder="Choose a story" aria-label="Story">
            @foreach ($stories as $story)
                <x-select.item value="{{ $story->id }}">
                    {{ $story->title }}
                </x-select.item>
            @endforeach
        </x-select>

        <div class="flex gap-2">
            <x-select wire:model.live="sortField" aria-label="Sort by">
                <x-select.item value="order_column">Sort by timeline order</x-select.item>
                <x-select.item value="published_at">Sort by published date</x-select.item>
            </x-select>

            <x-select wire:model.live="sortDirection" aria-label="Sort direction">
                <x-select.item value="desc">Newest first</x-select.item>
                <x-select.item value="asc">Oldest first</x-select.item>
            </x-select>
        </div>

        @can('viewAny', $postClass)
            <x-button :href="route('admin.posts.index')" variant="filled">
                <x-icon :name="Tabler::Settings" size="sm" />
                Manage posts
            </x-button>
        @endcan
    </div>

    @if ($posts->count() > 0)
        <x-feed class="mt-12">
            @foreach ($posts as $post)
                @php
                    $showMetaFields = $post->postType->fields->location->enabled || $post->postType->fields->day->enabled || $post->postType->fields->time->enabled;

                    $showContent = $post->postType->options->showContentInTimelineView;

                    $post->loadMissing('characterAuthors', 'userAuthors');
                @endphp

                <x-feed.item :dot-color="$post->postType->color">
                    <div class="flex items-center gap-x-6">
                        <x-h2>{{ $post->title }}</x-h2>
                        <x-badge>{{ $post->postType->name }}</x-badge>
                    </div>

                    <div class="mt-1.5">
                        <x-feed.post-meta-fields :post="$post"></x-feed.post-meta-fields>

                        @if ($showContent)
                            <div
                                @class([
                                    'prose prose-lg dark:prose-invert relative max-w-4xl',
                                    'mt-4' => $showMetaFields,
                                ])
                            >
                                {!! $post->content !!}
                            </div>
                        @endif

                        <div class="relative mt-4">
                            <div class="flex -space-x-2 overflow-hidden">
                                @foreach ($post->authors_avatars as $url)
                                    <img
                                        class="inline-block h-10 w-10 rounded-full bg-white ring-2 ring-white"
                                        src="{{ $url }}"
                                        alt=""
                                    />
                                @endforeach
                            </div>
                        </div>

                        <div class="mt-4">
                            <x-feed.post-meta-data :post="$post"></x-feed.post-meta-data>
                        </div>

                        <div class="mt-8">
                            <x-button :href="route('admin.posts.show', ['story' => $post->story, 'post' => $post])">
                                Read {{ str($post->postType->name)->lower() }}
                                <span aria-hidden="true">→</span>
                            </x-button>
                        </div>
                    </div>
                </x-feed.item>
            @endforeach
        </x-feed>
    @else
        <x-empty variant="jumbo">
            <x-illustration :name="Illustration::Book" />
            <x-empty.heading>No posts found</x-empty.heading>

            @if (blank($storyId))
                <x-empty.text>Select a story to view the posts timeline</x-empty.text>
            @else
                <x-empty.text>There are no posts in this story</x-empty.text>
            @endif
        </x-empty>
    @endif
</x-spacing>
