@php
    $isModeled = $attributes->whereStartsWith(['wire:model', 'x-model'])->isNotEmpty();
@endphp

{{-- The checkbox holds only its indicator, so Livewire can leave all of it alone --}}
<ui-checkbox
    wire:ignore
    @if ($isModeled)
        x-data="{ checkboxChecked: false }"
        x-modelable="checkboxChecked"
        x-effect="const nextChecked = Boolean(checkboxChecked); if ($el.checked !== nextChecked) $el.checked = nextChecked"
        x-on:checkedchange="checkboxChecked = $event.detail.value === true"
    @endif
    {{
        $attributes->class([
            'group/checkbox inline-flex size-[1.125rem] shrink-0 cursor-default items-center justify-center rounded-[.3rem] border shadow-xs',
            'border-zinc-300 bg-white dark:border-white/10 dark:bg-white/10',
            'data-checked:border-transparent data-checked:bg-(--color-accent) data-checked:shadow-none',
            'data-indeterminate:border-transparent data-indeterminate:bg-(--color-accent) data-indeterminate:shadow-none',
            'outline-offset-2 focus-visible:outline-2 focus-visible:outline-primary-600',
            'data-disabled:opacity-50 data-disabled:shadow-none',
            '[print-color-adjust:exact]',
        ])
    }}
>
    <ui-checkbox-indicator class="flex text-(--color-accent-foreground)">
        <x-icon :name="Tabler::Check" size="size-3.5" class="stroke-3 group-data-indeterminate/checkbox:hidden" />
        <x-icon :name="Tabler::Minus" size="size-3.5" class="hidden stroke-3 group-data-indeterminate/checkbox:block" />
    </ui-checkbox-indicator>
</ui-checkbox>
