@props([
    'position' => 'center',
    'sizeClass' => 'max-w-lg',
])

{{--
    A dialog with no panel of its own, for modals that draw their own, like search. Without a title to name it,
    give it an aria-label.
--}}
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
        {{
            $attributes->class([
                $sizeClass,
                'fixed inset-x-0 mx-auto h-fit max-h-[calc(100dvh-2rem)] w-[calc(100%-2rem)] overflow-auto outline-none',
                'inset-y-0 my-auto' => $position === 'center',
                'top-[10vh]' => $position === 'top',
                'bottom-4' => $position === 'bottom',
                'transition-[opacity,scale] duration-200 data-starting-style:scale-95 data-starting-style:opacity-0',
                'data-ending-style:scale-95 data-ending-style:opacity-0 motion-reduce:transition-none',
            ])
        }}
    >
        {{ $slot }}
    </ui-dialog-content>
</ui-dialog>
