<x-admin-layout>
    <x-spacing constrained>
        <x-page-heading>
            <x-slot name="actions">
                <x-button.find-setting />
            </x-slot>
        </x-page-heading>

        <x-tabs>
            <x-tabs.list>
                <x-tabs.tab value="language">Language</x-tabs.tab>
                <x-tabs.tab value="sex">Sex</x-tabs.tab>
                <x-tabs.tab value="violence">Violence</x-tabs.tab>
            </x-tabs.list>

            <x-tabs.panel value="language">
                <livewire:settings-content-ratings category="language" />
            </x-tabs.panel>

            <x-tabs.panel value="sex">
                <livewire:settings-content-ratings category="sex" />
            </x-tabs.panel>

            <x-tabs.panel value="violence">
                <livewire:settings-content-ratings category="violence" />
            </x-tabs.panel>
        </x-tabs>
    </x-spacing>
</x-admin-layout>
