@props([
    'name' => null,
    'error' => null,
])

@php
    $errorKey = $error === false ? null : ($error ?? $name);
    $isInvalid = $errorKey && isset($errors) && ($errors->has($errorKey) || $errors->has($errorKey.'.*'));
    $hasOwnError = str_contains((string) $slot, '<ui-field-error');
    $isInline = $attributes->get('data-variant') === 'inline';
@endphp

<ui-field
    @if ($name) name="{{ $name }}" @endif
    @if ($isInvalid) invalid @endif
    {{
        $attributes->class($isInline ? [
            'flex min-w-0 flex-wrap items-center gap-x-3 has-[>div]:items-start',

            // A stack of label and description fills the row, so a control after it sits at the end
            '[&>div]:flex [&>div]:min-w-0 [&>div]:flex-1 [&>div]:flex-col [&>div]:gap-1',
            '[&>ui-field-label:first-child]:flex-1',

            // The error drops onto its own line
            '[&>ui-field-error]:mt-2 [&>ui-field-error]:basis-full',

            // Dim the label when the control is disabled
            '[&:has(>[disabled])_ui-field-label]:opacity-50',
        ] : [
            'block min-w-0',

            // Spacing around the label
            '*:data-[slot=label]:mb-3 *:data-[slot=field-label]:mb-3',
            '[&>:is([data-slot=label],[data-slot=field-label]):has(+[data-slot=field-description])]:mb-2',

            // Spacing around the description
            '[&>:is([data-slot=label],[data-slot=field-label])+[data-slot=field-description]]:mt-0',
            '[&>:is([data-slot=label],[data-slot=field-label])+[data-slot=field-description]]:mb-3',
            '[&>[data-slot=field-description]:first-child:has(+*)]:mb-3',
            '[&>*:not([data-slot=label],[data-slot=field-label])+[data-slot=field-description]]:mt-3',

            // Dim the label when the field or its control is disabled
            'data-disabled:*:data-[slot=label]:opacity-50',
            '[&:has(:is(input,select,textarea)[disabled])>[data-slot=label]]:opacity-50',
        ])
    }}
>
    {{ $slot }}

    @if ($errorKey && isset($errors) && ! $hasOwnError)
        <x-field.error :name="$errorKey" />
    @endif
</ui-field>
