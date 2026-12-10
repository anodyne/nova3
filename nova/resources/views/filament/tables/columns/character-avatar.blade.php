@php
    $character = $getRecord();
@endphp

<div class="flex items-center gap-x-4 px-3 py-3.5">
    <x-avatar.character :$character :rank="false">
        <x-slot name="subtitle">
            Captain
        </x-slot>
    </x-avatar.character>
</div>
