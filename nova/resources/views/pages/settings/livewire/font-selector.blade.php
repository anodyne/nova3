<div>
    {{-- A popover rather than a menu, since a menu takes the keys the font name fields need --}}
    <x-popover>
        <x-popover.trigger
            unstyled
            class="h-10 appearance-none rounded-lg border border-gray-200 border-b-gray-300/80 bg-white px-3 py-2 text-base leading-[1.375rem] shadow-xs sm:text-sm dark:border-white/10 dark:bg-white/10"
        >
            <x-metadata.group class="leading-none">
                <x-metadata label="Family" :value="$family"></x-metadata>
                <x-metadata label="Provider" :value="ucfirst($provider)"></x-metadata>
            </x-metadata.group>
        </x-popover.trigger>

        <x-popover.content class="max-h-96 w-96" aria-label="Font">
            <div>
                <x-segmented-control wire:model.live="provider" aria-label="Font provider" class="m-4 mb-0">
                    <x-segmented-control.item value="local">Local</x-segmented-control.item>
                    <x-segmented-control.item value="bunny">Bunny Fonts</x-segmented-control.item>
                    <x-segmented-control.item value="google">Google Fonts</x-segmented-control.item>
                </x-segmented-control>

                @if ($provider === 'local')
                    <div class="px-4 pt-4 pb-3">
                        <x-fieldset.heading :icon="Tabler::Server" heading="Local fonts">
                            <x-description>Use a font that’s stored on your server</x-description>
                        </x-fieldset.heading>
                    </div>

                    <x-radio.group wire:model.live="family" aria-label="Local font" class="px-4 pb-4">
                        @foreach ($localFonts as $font)
                            <x-field data-variant="inline">
                                <x-radio :value="$font" />
                                <x-field.label>{{ $font }}</x-field.label>
                            </x-field>
                        @endforeach
                    </x-radio.group>
                @endif

                @if ($provider === 'bunny')
                    <x-fieldset class="p-4">
                        <x-fieldset.heading heading="Bunny Fonts">
                            <x-slot name="icon">
                                <x-logos.bunny-fonts-color class="size-7" data-slot="icon"/>
                            </x-slot>

                            <x-description>
                                <x-link href="https://bunny.net/fonts/" target="_blank" underline>Bunny Fonts</x-link>
                                is a privacy-focused, GDPR-compliant font service. In most cases, it’s a drop-in replacement
                                for Google Fonts.
                            </x-description>
                        </x-fieldset.heading>

                        <x-fieldset.group>
                            <x-field>
                                <x-field.label>Font family</x-field.label>
                                <x-field.description>Enter the name of the font from Bunny Fonts</x-field.description>
                                <x-field.input name="button_font_bunny" wire:model.live.debounce="family"/>
                            </x-field>
                        </x-fieldset.group>
                    </x-fieldset>
                @endif

                @if ($provider === 'google')
                    <x-fieldset class="p-4">
                        <x-fieldset.heading heading="Google Fonts">
                            <x-slot name="icon">
                                <x-logos.google-color class="size-7" data-slot="icon"/>
                            </x-slot>

                            <x-description>
                                <x-link href="https://google.com/fonts" target="_blank" underline>Google Fonts</x-link>
                                is a library of open source font families for convenient use on the web.
                            </x-description>
                        </x-fieldset.heading>

                        <x-fieldset.group>
                            <x-field>
                                <x-field.label>Font family</x-field.label>
                                <x-field.description>Enter the name of the font from Google Fonts</x-field.description>
                                <x-field.input name="button_font_google" wire:model.live.debounce="family"/>
                            </x-field>
                        </x-fieldset.group>
                    </x-fieldset>
                @endif
            </div>
        </x-popover.content>
    </x-popover>

    <input type="hidden" name="{{ $fontProviderInputName }}" value="{{ $provider }}"/>
    <input type="hidden" name="{{ $fontFamilyInputName }}" value="{{ $family }}"/>
</div>
