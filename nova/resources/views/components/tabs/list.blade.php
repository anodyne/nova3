<ui-tabs-list
    wire:ignore.self
    {{ $attributes->class('mb-8 inline-flex h-auto gap-0.5 rounded-lg bg-gray-50 ring-1 ring-gray-200 ring-inset dark:bg-gray-950 dark:ring-gray-800') }}
>
    {{ $slot }}
</ui-tabs-list>
