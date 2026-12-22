<!DOCTYPE html>
<html
    lang="{{ str_replace('_', '-', app()->getLocale()) }}"
    @class([
        'h-full',
        $appearance(),
    ])
    {{ $themeDataAttribute() }}
>
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0"/>
    <meta name="csrf-token" content="{{ csrf_token() }}"/>
    <meta name="theme-color" content="#0091ff" media="(prefers-color-scheme: light)"/>
    <meta name="theme-color" content="#0091ff" media="(prefers-color-scheme: dark)"/>
    {!! SEO::generate() !!}

    {{ NovaView::renderHook('admin::styles.before') }}

    <x-fonts section="admin"/>
    @filamentStyles
    @novaAdminStyles
    @stack('styles')

    {{ NovaView::renderHook('admin::styles.after') }}
    {{ NovaView::renderHook('admin::head-scripts.before') }}

    {{-- Filament's script toggles the dark class from this key, so keep it in step with the user's preference --}}
    <script>
        localStorage.setItem('filament:theme:mode', @js(auth()->user()->preferences->appearance->value));
    </script>

    @stack('headScripts')

    {{ NovaView::renderHook('admin::head-scripts.after') }}
</head>
{{-- An Alpine scope, so x-on and other Alpine attributes work in the sidebar and page outside Livewire components --}}
<body
    x-data
    class="relative min-h-screen lg:flex bg-(--bg-color) font-(family-name:--font-body) text-gray-600 antialiased [--bg-color:var(--color-white)] xl:[--bg-color:var(--color-gray-50)] dark:text-gray-400 dark:[--bg-color:color-mix(in_oklab,var(--color-gray-950),white_10%)]"
>
{{ NovaView::renderHook('admin::body.start') }}
{{ NovaView::renderHook('admin::page.start') }}

<x-sidebar class="max-lg:hidden">
    @include('layouts.partials.admin-sidebar')
</x-sidebar>

{{-- On smaller screens, a bar with the game's name and a button that opens the sidebar in a drawer --}}
<ui-drawer side="start" x-on:modal-open.window="$el.open = false" class="contents lg:hidden">
    <div class="flex items-center gap-2 px-4 pt-4 lg:hidden">
        <ui-drawer-trigger>
            <button
                type="button"
                class="flex size-10 shrink-0 items-center justify-center rounded-lg text-zinc-500 outline-offset-1 hover:bg-zinc-800/5 hover:text-zinc-800 focus-visible:outline-2 focus-visible:outline-primary-600 dark:text-white/80 dark:hover:bg-white/[7%] dark:hover:text-white"
            >
                <x-icon :name="Tabler::Menu2" size="md" />
                <span class="sr-only">Open navigation</span>
            </button>
        </ui-drawer-trigger>

        <x-sidebar.brand
            href="#"
            logo="{{ $logoLightMode() }}"
            logo:dark="{{ $logoDarkMode() }}"
            :name="settings('general.gameName') ?: 'Nova 3'"
        />
    </div>

    <x-modal.backdrop part="drawer" />

    <ui-drawer-content
        hidden
        class="h-dvh w-72 max-w-[calc(100vw-3rem)] overflow-y-auto bg-(--bg-color) shadow-xl outline-none"
    >
        <ui-drawer-title class="sr-only">Navigation</ui-drawer-title>

        <x-sidebar class="min-h-full">
            @include('layouts.partials.admin-sidebar')
        </x-sidebar>
    </ui-drawer-content>
</ui-drawer>

<form id="admin-logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
    @csrf
</form>

<main class="flex flex-1 flex-col pb-2 lg:min-w-0 lg:pt-2 lg:pr-2">
    <div
        class="relative grow lg:rounded-xl lg:bg-white lg:shadow-sm lg:ring-1 lg:ring-gray-950/5 dark:lg:bg-gray-950 dark:lg:ring-white/5"
    >
        <div class="p-6 lg:p-8">
            <div class="relative mx-auto max-w-6xl">
                @if ($errors->has('global'))
                    <div class="mb-8">
                        <x-callout.danger :icon="Tabler::AlertCircle" icon:size="md">
                            {{ $errors->first('global') }}
                        </x-callout.danger>
                    </div>
                @endif

                {{ $slot }}
            </div>
        </div>
    </div>
</main>

{{ NovaView::renderHook('admin::page.end') }}

@stack('modal')
<livewire:modal />
@livewire('livewire-ui-spotlight')
@livewire('notifications')

{{ NovaView::renderHook('admin::scripts.before') }}

@filamentScripts(withCore: true)
@novaAdminScripts
@stack('scripts')

{{ NovaView::renderHook('admin::scripts.after') }}
{{ NovaView::renderHook('admin::body.end') }}
</body>
</html>
