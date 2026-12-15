@props([
    'footer' => null,
    'icon' => null,
    'color' => null,
    'description' => null,
    'sizeClass' => 'max-w-lg',
    'title',
])

{{-- Opens while its component is the modal manager's active one; every way of closing goes back through the manager --}}
<ui-dialog
    wire:ignore.self
    x-effect="if ($el.open !== isModalActive) $el.open = isModalActive"
    x-on:openchange="if ($event.detail.value === false) closeModalById(modalId)"
    x-on:openchangecomplete="if ($event.detail.value === false) forgetModalById(modalId)"
>
    <x-modal.backdrop part="dialog" />

    <ui-dialog-content
        wire:ignore.self
        hidden
        @class([
            $sizeClass,
            'fixed inset-0 m-auto h-fit max-h-[calc(100dvh-2rem)] w-[calc(100%-2rem)] overflow-auto rounded-xl shadow-xl outline-none',
            'transition-[opacity,scale] duration-200 data-starting-style:scale-95 data-starting-style:opacity-0',
            'data-ending-style:scale-95 data-ending-style:opacity-0 motion-reduce:transition-none',
        ])
    >
        <x-modal.layout part="dialog" :$title :$icon :$color :$description :$footer :attributes="$attributes">
            {{ $slot }}
        </x-modal.layout>
    </ui-dialog-content>
</ui-dialog>
