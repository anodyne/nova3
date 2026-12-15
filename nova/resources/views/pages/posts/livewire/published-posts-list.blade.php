@use('Nova\Stories\Enums\PostSorting')

<x-spacing width="sm" class="flex flex-col gap-8">
    <div class="flex items-center gap-4">
        <x-input placeholder="Find a story post" wire:model.live.debounce="search" clearable>
            <x-slot name="icon">
                <x-icon :name="Tabler::Search" size="sm"/>
            </x-slot>
        </x-input>

        <x-dropdown>
            <x-dropdown.trigger>
                <x-icon :name="Tabler::ArrowsSort" size="sm"/>
                Sort by
            </x-dropdown.trigger>

            <x-dropdown.menu>
                <x-dropdown.radio-group wire:model.live="sort">
                    @foreach (PostSorting::cases() as $sorting)
                        <x-dropdown.radio-item :value="$sorting->value">{{ $sorting->getLabel() }}</x-dropdown.radio-item>
                    @endforeach
                </x-dropdown.radio-group>
            </x-dropdown.menu>
        </x-dropdown>

        <x-dropdown>
            <x-dropdown.trigger>
                <x-icon :name="Tabler::PencilCog" size="sm"/>
                Post types
                <x-badge>{{ count($types) }}</x-badge>
            </x-dropdown.trigger>

            <x-dropdown.menu>
                <x-dropdown.group wire:model.live="types">
                    @foreach ($postTypes as $types)
                        <x-dropdown.checkbox-item :value="$types->id">{{ $types->name }}</x-dropdown.checkbox-item>
                    @endforeach
                </x-dropdown.group>
            </x-dropdown.menu>
        </x-dropdown>

        @if ($multiStory)
            <x-dropdown>
                <x-dropdown.trigger>
                    <x-icon :name="Tabler::Book2" size="sm"/>
                    Story

                    @if (filled($selected))
                        <x-icon :name="Tabler::CircleCheckFilled" size="sm" class="text-primary-500" />
                    @endif
                </x-dropdown.trigger>

                <x-dropdown.menu>
                    <x-dropdown.radio-group wire:model.live="selected">
                        @foreach ($stories as $filterStory)
                            <x-dropdown.radio-item :value="$filterStory->id">{{ $filterStory->title }}</x-dropdown.radio-item>
                        @endforeach
                    </x-dropdown.radio-group>
                </x-dropdown.menu>
            </x-dropdown>
        @endif

        <x-button type="button" wire:click="resetFilters" variant="subtle" inset="right">Reset</x-button>
    </div>

    <div class="flex flex-col gap-12">
        @forelse ($posts as $post)
            <div class="group relative flex flex-col items-start gap-3">
                <div class="z-10">
                    <x-badge type="pill" size="md">
                        <x-slot name="leading">
                            <x-badge type="pill" size="md" variant="inset" style="color:{{ $post->postType->color }}">
                                {{ $post->postType->name }}
                            </x-badge>
                        </x-slot>

                        {{ $post->reading_time }} read
                    </x-badge>
                </div>

                <x-heading size="lg" level="2">
                    <div
                        class="absolute -inset-x-4 -inset-y-4 z-0 scale-95 bg-gray-50 opacity-0 transition group-hover:scale-100 group-hover:opacity-100 sm:rounded-xl dark:bg-gray-900"
                    ></div>

                    <a href="{{ route('admin.posts.show', ['story' => $post->story, 'post' => $post]) }}">
                        <span class="absolute -inset-x-4 -inset-y-4 z-20 sm:rounded-xl"></span>
                        <span class="relative z-10">{{ $post->title }}</span>
                    </a>
                </x-heading>

                <x-feed.post-meta-fields :$post class="z-10">
                    @if ($multiStory)
                        <x-slot name="leading">
                            <x-metadata :icon="Tabler::Book2" :value="$post->story->title"/>
                        </x-slot>
                    @endif

                    @if ($post->is_published)
                        <x-slot name="trailing">
                            <x-metadata
                                :icon="Tabler::CalendarClock"
                                :value="$post->published_at->formatDate()"
                            />
                        </x-slot>
                    @endif
                </x-feed.post-meta-fields>

                @if ($post->postType->options->showContentInTimelineView)
                    <div class="prose dark:prose-invert relative z-10 max-w-4xl">
                        {!! $post->content !!}
                    </div>
                @endif

                <div class="z-10 flex items-center gap-4">
                    <x-avatar.group :avatars="$post->authors_avatars" size="md" max="4" />

                    <x-text class="truncate">{{ $post->authors_string }}</x-text>
                </div>
            </div>
        @empty
            <x-empty>
                <x-illustration :name="Illustration::Book"/>
                <x-empty.heading>No published posts found</x-empty.heading>
            </x-empty>
        @endforelse

        {{ $posts->links() }}
    </div>
</x-spacing>
