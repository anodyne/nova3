@use('Nova\Ranks\Models\RankGroup')
@use('Nova\Ranks\Models\RankItem')
@use('Nova\Ranks\Models\RankName')

<x-admin-layout>
    <x-spacing
        x-data="{
            base: {{ Js::from(old('base_image', '')) }},
            overlay: {{ Js::from(old('overlay_image', '')) }}
        }"
        constrained
    >
        <x-page-heading>
            @can('viewAny', RankItem::class)
                <x-slot name="actions">
                    <x-button :href="route('admin.ranks.items.index')" variant="ghost" inset="right">
                        <span aria-hidden="true">←</span>
                        Back
                    </x-button>
                </x-slot>
            @endcan
        </x-page-heading>

        <x-form :action="route('admin.ranks.items.store')">
            <x-fieldset>
                <x-fieldset.group constrained>
                    <x-field error="group_id">
                        <x-field.label>Rank group</x-field.label>
                        <livewire:rank-groups-dropdown :group="old('group_id')" />
                    </x-field>

                    <x-field error="name_id">
                        <x-field.label>Rank name</x-field.label>
                        <livewire:rank-names-dropdown :name="old('name_id')" />
                    </x-field>

                    <x-field data-variant="inline">
                        <x-switch name="status" :default-checked="old('status')" />
                        <x-field.label>Active</x-field.label>
                    </x-field>

                    <x-field>
                        <x-field.label>Rank preview</x-field.label>

                        <x-text x-show="overlay === '' && base === ''" class="h-10">
                            Make a selection below to see a live preview of your rank item
                        </x-text>

                        <div
                            class="nv-rank-ctn grid h-10 w-36 shrink-0 overflow-hidden [grid-template-areas:'rank']"
                            x-show="overlay !== '' || base !== ''"
                        >
                            <div
                                class="nv-rank-overlay-img h-10 w-36 bg-transparent [background-size:144px_40px] [grid-area:rank]"
                                x-bind:style="`background-image:url(/ranks/base/${base})`"
                            ></div>
                            <div
                                class="nv-rank-base-img h-10 w-36 bg-transparent [background-size:144px_40px] [grid-area:rank]"
                                x-bind:style="`background-image:url(/ranks/overlay/${overlay})`"
                            ></div>
                        </div>
                    </x-field>
                </x-fieldset.group>
            </x-fieldset>

            <x-fieldset>
                <x-fieldset.heading :icon="Tabler::MilitaryRank" heading="Select your rank images">
                    <x-description>
                        Ranks are comprised of a base image and an overlay image. This provides more flexibility with
                        creating ranks that precisely fit your game.
                    </x-description>
                </x-fieldset.heading>

                <div class="mt-8">
                    <x-tabs>
                        <x-tabs.list>
                            <x-tabs.tab value="base">Base images</x-tabs.tab>
                            <x-tabs.tab value="overlay">Overlay images</x-tabs.tab>
                        </x-tabs.list>

                        <x-tabs.panel value="base">
                            <div class="grid grid-cols-2 gap-4 lg:grid-cols-3">
                                @foreach ($baseImages as $baseImage)
                                    <label
                                        for="base_{{ $baseImage }}"
                                        class="has-checked:bg-primary-50 has-checked:text-primary-700 has-checked:ring-primary-200 dark:has-checked:bg-primary-950 dark:has-checked:text-primary-300 dark:has-checked:ring-primary-800 flex flex-col justify-center rounded-lg py-2 text-gray-600 ring-1 ring-transparent ring-inset hover:bg-gray-50 hover:ring-gray-200 has-checked:font-medium dark:text-gray-400 dark:hover:bg-gray-900 dark:hover:text-gray-300 dark:hover:ring-gray-800"
                                    >
                                        <input
                                            type="radio"
                                            name="base_image"
                                            id="base_{{ $baseImage }}"
                                            value="{{ $baseImage }}"
                                            x-model="base"
                                            class="hidden"
                                        />

                                        <img
                                            src="{{ asset('ranks/base/'.$baseImage) }}"
                                            alt=""
                                            class="mx-auto block h-10 w-36"
                                        />

                                        <p class="text-center text-xs">{{ $baseImage }}</p>
                                    </label>
                                @endforeach
                            </div>
                        </x-tabs.panel>

                        <x-tabs.panel value="overlay">
                            <div class="grid grid-cols-2 gap-4 lg:grid-cols-3">
                                @foreach ($overlayImages as $overlayImage)
                                    <label
                                        for="overlay_{{ $overlayImage }}"
                                        class="has-checked:bg-primary-50 has-checked:text-primary-700 has-checked:ring-primary-200 dark:has-checked:bg-primary-950 dark:has-checked:text-primary-300 dark:has-checked:ring-primary-800 flex flex-col justify-center rounded-lg py-2 text-gray-600 ring-1 ring-transparent ring-inset hover:bg-gray-50 hover:ring-gray-200 has-checked:font-medium dark:text-gray-400 dark:hover:bg-gray-900 dark:hover:text-gray-300 dark:hover:ring-gray-800"
                                    >
                                        <input
                                            type="radio"
                                            name="overlay_image"
                                            id="overlay_{{ $overlayImage }}"
                                            value="{{ $overlayImage }}"
                                            x-model="overlay"
                                            class="hidden"
                                        />

                                        <img
                                            src="{{ asset('ranks/overlay/'.$overlayImage) }}"
                                            alt=""
                                            class="mx-auto block h-10 w-36"
                                        />

                                        <p class="text-center text-xs">{{ $overlayImage }}</p>
                                    </label>
                                @endforeach
                            </div>
                        </x-tabs.panel>
                    </x-tabs>
                </div>
            </x-fieldset>

            <x-fieldset.controls>
                <x-button type="submit" variant="primary">Add</x-button>
                <x-button :href="route('admin.ranks.items.index')" variant="ghost">Cancel</x-button>
            </x-fieldset.controls>

            <input type="hidden" name="base_image" x-model="base" />
            <input type="hidden" name="overlay_image" x-model="overlay" />
        </x-form>
    </x-spacing>
</x-admin-layout>
