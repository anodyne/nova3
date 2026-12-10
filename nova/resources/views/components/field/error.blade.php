@props([
    'icon' => Tabler::AlertTriangleFilled,
    'bag' => 'default',
    'message' => null,
    'deep' => true,
    'nested' => true,
    'name' => null,
])

@php
    $errorBag = $errors->getBag($bag);
    $message ??= $name ? $errorBag->first($name) : null;

    if ($nested === false) {
        $deep = false;
    }

    if ($name && blank($message) && filter_var($deep, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) !== false) {
        $message = $errorBag->first($name.'.*');
    }
@endphp

@if (filled($message))
    <ui-field-error
        match="true"
        {{ $attributes->class('mt-3 flex items-center gap-1.5 text-sm font-medium text-danger-500 dark:text-danger-400') }}
    >
        @if ($icon)
            <x-icon.micro.warning class="size-4 shrink-0"></x-icon.micro.warning>
        @endif

        {{ $message }}
    </ui-field-error>
@endif
