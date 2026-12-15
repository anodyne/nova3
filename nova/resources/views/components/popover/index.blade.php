{{-- Livewire would strip the open state ui-sdk adds, so the popover ignores its own attributes on morph --}}
<ui-popover wire:ignore.self {{ $attributes }}>
    {{ $slot }}
</ui-popover>
