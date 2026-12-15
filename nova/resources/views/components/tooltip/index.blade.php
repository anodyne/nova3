{{-- Livewire would strip the open state ui-sdk adds, so the tooltip ignores its own attributes on morph --}}
<ui-tooltip wire:ignore.self {{ $attributes }}>
    {{ $slot }}
</ui-tooltip>
