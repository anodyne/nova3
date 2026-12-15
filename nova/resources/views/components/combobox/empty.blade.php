<ui-combobox-empty wire:ignore.self {{ $attributes->class('block px-2 py-1.5 text-zinc-500 not-data-empty:not-data-loading:hidden dark:text-zinc-400') }}>
    {{ $slot }}
</ui-combobox-empty>
