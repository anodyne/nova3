@use('Nova\Foundation\Enums\ReleaseSeverity')

<ul role="list" class="space-y-6" x-data>
    @forelse ($versionHistory as $version)
        <li class="relative flex gap-x-4">
            <div
                @class([
                    'absolute top-0 left-0 flex w-14 justify-center',
                    '-bottom-6' => ! $loop->last,
                ])
            >
                <div class="w-px bg-gray-200 dark:bg-gray-700"></div>
            </div>

            <div class="relative flex h-6 w-14 flex-none items-center justify-center bg-white dark:bg-gray-950">
                @if (str($version->version)->endsWith('.0'))
                    <div
                        class="rounded-lg bg-gray-950 px-2.5 text-xs/6 font-medium text-white dark:bg-white dark:text-gray-950"
                    >
                        {{ $version->series }}
                    </div>
                @elseif ($loop->first || $loop->last)
                    <div
                        class="rounded-lg bg-gray-100 px-2.5 text-xs/6 font-medium text-gray-600 ring-1 ring-gray-300 dark:bg-gray-700 dark:text-gray-400 dark:ring-gray-500"
                    >
                        {{ $version->version }}
                    </div>
                @else
                    {{-- The dot's only job is to show its version, so tapping it shows the tip on touch screens --}}
                    <x-tooltip toggleable>
                        <x-tooltip.trigger>
                            <button
                                type="button"
                                class="flex size-6 items-center justify-center rounded-full outline-offset-1 focus-visible:outline-2 focus-visible:outline-primary-600"
                            >
                                <span
                                    class="size-1.5 rounded-full bg-gray-100 ring-1 ring-gray-300 dark:bg-gray-700 dark:ring-gray-500"
                                ></span>
                            </button>
                        </x-tooltip.trigger>

                        <x-tooltip.content side="top">{{ $version->version }}</x-tooltip.content>
                    </x-tooltip>
                @endif
            </div>

            <div class="flex-auto space-y-2 py-0.5">
                @if ($version->severity !== ReleaseSeverity::Dependency)
                    <div class="prose prose-sm dark:prose-invert">
                        {!! str($version->description)->markdown() !!}
                    </div>
                @else
                    <div class="text-sm/6 text-gray-500 italic">
                        This is a external dependency update that does not include any changes to Nova.
                    </div>
                @endif

                <div class="flex gap-2">
                    @if (version_compare($version->version, $filesVersion, '==') && version_compare($version->version, $databaseVersion, '=='))
                        <x-badge color="primary">Your installed version</x-badge>
                    @else
                        @if (version_compare($version->version, $filesVersion, '=='))
                            <x-badge color="success">Your files version</x-badge>
                        @endif

                        @if (version_compare($version->version, $databaseVersion, '=='))
                            <x-badge color="info">Your database version</x-badge>
                        @endif
                    @endif

                    @if (count($version->tags) > 0)
                        @foreach ($version->tags as $tag)
                            <x-badge>{{ str($tag)->ucfirst() }}</x-badge>
                        @endforeach
                    @endif
                </div>
            </div>
            <time datetime="{{ $version->release_date }}" class="flex-none py-0.5 text-xs/5 text-gray-500">
                {{ $version->release_date->shortRelativeToNowDiffForHumans() }}
            </time>
        </li>
    @empty
        <li>
            <x-callout.success :icon="Tabler::CircleCheck">No version history found</x-callout.success>
        </li>
    @endforelse
</ul>
