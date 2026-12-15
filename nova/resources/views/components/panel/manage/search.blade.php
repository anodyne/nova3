@props([
    'search',
    'placeholder' => 'Search...',
])

<x-spacing size="3xs" class="relative">
    <x-input.group>
        <div class="flex shrink-0 items-center ps-3 text-zinc-400" aria-hidden="true">
            <x-icon :name="Tabler::Search" size="size-4" />
        </div>

        <x-input type="search" wire:model.live.debounce="search" :$placeholder :aria-label="$placeholder" />

        <x-input.clear aria-label="Clear search" />
    </x-input.group>

    @if (filled($search))
        <div
            class="absolute isolate z-10 mt-1.5 max-h-60 min-w-60 overflow-y-auto rounded-xl bg-gray-950 p-1 shadow-lg ring-1 ring-black"
        >
            {{ $slot }}
        </div>
    @endif
</x-spacing>
