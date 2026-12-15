@props([
    'footer' => null,
    'icon' => null,
    'color' => null,
    'badge' => null,
    'description' => null,
    'sizeClass' => 'max-w-lg',
    'title',
])

@php
    $badgeColor = $attributes->pluck('badge:color');
@endphp

{{-- Opens while its component is the modal manager's active one; every way of closing goes back through the manager --}}
<ui-drawer
    wire:ignore.self
    side="end"
    x-effect="if ($el.open !== isModalActive) $el.open = isModalActive"
    x-on:openchange="if ($event.detail.value === false) closeModalById(modalId)"
    x-on:openchangecomplete="if ($event.detail.value === false) forgetModalById(modalId)"
>
    <x-modal.backdrop part="drawer" />

    {{-- The drawer places and slides the content itself, so it only gets a size and a surface --}}
    <ui-drawer-content wire:ignore.self hidden @class([$sizeClass, 'h-dvh w-full overflow-auto shadow-xl outline-none'])>
        <x-modal.layout
            part="drawer"
            :$title
            :$icon
            :$color
            :$badge
            :$badgeColor
            :$description
            :$footer
            :attributes="$attributes"
        >
            {{ $slot }}
        </x-modal.layout>
    </ui-drawer-content>
</ui-drawer>
