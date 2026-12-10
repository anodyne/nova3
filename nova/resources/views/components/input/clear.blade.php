<ui-input-clear class="flex not-data-filled:hidden">
    <button
        type="button"
        {{
            $attributes->merge(['aria-label' => 'Clear'])->class([
                'flex items-center justify-center px-2.5',
                'text-zinc-400 hover:text-zinc-600 dark:text-zinc-500 dark:hover:text-zinc-200',
                'outline-none focus-visible:text-zinc-800 dark:focus-visible:text-white',
            ])
        }}
    >
        @if ($slot->isEmpty())
            <x-icon :name="Tabler::X" size="size-4" />
        @else
            {{ $slot }}
        @endif
    </button>
</ui-input-clear>
