@use('Nova\Stories\Enums\ContentRatingValue')

<div class="space-y-12" wire:key="account-info">
    <x-fieldset>
        <x-fieldset.group constrained>
            <x-field>
                <x-field.label>Name</x-field.label>
                <x-input name="name" wire:model.live.debounce="form.name" />
            </x-field>

            <x-field>
                <x-field.label>Email address</x-field.label>
                <x-input.email name="email" wire:model.live.debounce="form.email" />
            </x-field>

            <x-field name="pronouns">
                <x-field.label>Pronouns</x-field.label>

                <x-select class="max-w-fit" wire:model.live="form.pronouns">
                    <x-select.item value="none">Prefer not to share</x-select.item>
                    <x-select.item value="male">He/Him</x-select.item>
                    <x-select.item value="female">She/Her</x-select.item>
                    <x-select.item value="neutral">They/Them</x-select.item>
                    <x-select.item value="other">Other pronouns not listed (please specify)</x-select.item>
                </x-select>
            </x-field>

            @if ($form->pronouns === 'other')
                <div class="space-y-6">
                    <x-input
                        label="What is your subject pronoun?"
                        name="pronouns_subject"
                        wire:model.live="form.pronounSubject"
                        placeholder="He, she, they, ze, etc."
                    />

                    <x-input
                        label="What is your object pronoun?"
                        name="pronouns_object"
                        wire:model.live="form.pronounObject"
                        placeholder="Him, her, them, zir, etc."
                    />
                </div>
            @endif
        </x-fieldset.group>
    </x-fieldset>

    <x-fieldset>
        <x-fieldset.heading :icon="Tabler::Key" heading="Change password">
            <x-description>
                This will be used to sign in to your account and complete high severity actions. We recommend using a
                secure password or passphrase that you don’t use anywhere else.
            </x-description>
        </x-fieldset.heading>

        <x-fieldset.group constrained>
            <x-field error="form.currentPassword">
                <x-field.label>Current password</x-field.label>
                <x-input.password name="current_password" wire:model.live.debounce="form.currentPassword" />
            </x-field>

            <x-field error="form.newPassword">
                <x-field.label>New password</x-field.label>
                <x-input.password name="new_password" wire:model.live.debounce="form.newPassword" />
            </x-field>

            <x-field error="form.newPasswordConfirmation">
                <x-field.label>Confirm new password</x-field.label>
                <x-input.password name="confirm_password" wire:model.live.debounce="form.newPasswordConfirmation" />
            </x-field>
        </x-fieldset.group>
    </x-fieldset>

    <x-fieldset>
        <x-fieldset.heading :icon="Tabler::UserCircle" heading="Profile photo">
            <x-description>
                Your user profile photo should be a square image at least 500 pixels tall by 500 pixels wide, but not
                more than 10MB in size.
            </x-description>

            <x-description>
                <strong>Note:</strong>
                if you don’t upload a user profile photo, a unique placeholder will be generated for your account.
            </x-description>
        </x-fieldset.heading>

        <x-fieldset.group constrained>
            <x-field>
                <livewire:media-upload-avatar :model="auth()->user()" />
            </x-field>
        </x-fieldset.group>
    </x-fieldset>

    <x-fieldset>
        <x-fieldset.heading :icon="Tabler::Adjustments" heading="My preferences">
            <x-description>
                You can update your personal preferences to change the way Nova looks and behaves for your own account.
            </x-description>
        </x-fieldset.heading>

        <x-fieldset.group constrained>
            <x-field>
                <x-field.label>Timezone</x-field.label>

                <x-select wire:model="form.timezone" placeholder="Choose a timezone">
                    <x-select.trigger />

                    <x-select.content>
                        <x-select.input placeholder="Search timezones..." />
                        <x-select.empty>No timezones found</x-select.empty>

                        <x-select.list>
                            @foreach ($timezones as $tz)
                                <x-select.item value="{{ $tz->id }}">{{ $tz->name }}</x-select.item>
                            @endforeach
                        </x-select.list>
                    </x-select.content>
                </x-select>
            </x-field>

            <x-field>
                <x-field.label>Admin appearance mode</x-field.label>
                <div>
                    <livewire:users-admin-appearance />
                </div>
            </x-field>
        </x-fieldset.group>
    </x-fieldset>

    <x-fieldset>
        <x-fieldset.heading :icon="Tabler::AlertTriangle" heading="Content rating warning thresholds">
            <x-description>
                You can choose to be warned about potentially offensive content in a story post if that post meets
                certain thresholds.
                <strong>Note:</strong>
                this only applies when viewing story posts from the admin panel.
            </x-description>
        </x-fieldset.heading>

        <x-fieldset.group constrained>
            <x-field>
                <x-field.label>Warn me when the language rating for a post is at or above</x-field.label>

                @if ($form->languageContentRatingWarningThreshold->value < settings('ratings.language.rating')->value)
                    <x-field.description data-variant="warning">
                        You have chosen to be warned about profane content in posts, but your threshold is set below the
                        default rating for this category. This means that you will have to manually agree to a warning
                        before being allowed to read every story post unless an author specifically sets the category
                        rating lower for their post.
                    </x-field.description>
                @endif

                <x-segmented-control wire:model.live="form.languageContentRatingWarningThreshold">
                    @foreach (ContentRatingValue::casesForUserThreshold() as $rating)
                        <x-segmented-control.item :value="$rating->value">
                            {{ $rating->getLabelForThreshold() }}
                        </x-segmented-control.item>
                    @endforeach
                </x-segmented-control>
            </x-field>

            <x-field>
                <x-field.label>Warn me when the sex rating for a post is at or above</x-field.label>

                @if ($form->sexContentRatingWarningThreshold->value < settings('ratings.sex.rating')->value)
                    <x-field.description data-variant="warning">
                        You have chosen to be warned about sexual content in posts, but your threshold is set below the
                        default rating for this category. This means that you will have to manually agree to a warning
                        before being allowed to read every story post unless an author specifically sets the category
                        rating lower for their post.
                    </x-field.description>
                @endif

                <x-segmented-control wire:model.live="form.sexContentRatingWarningThreshold">
                    @foreach (ContentRatingValue::casesForUserThreshold() as $rating)
                        <x-segmented-control.item :value="$rating->value">
                            {{ $rating->getLabelForThreshold() }}
                        </x-segmented-control.item>
                    @endforeach
                </x-segmented-control>
            </x-field>

            <x-field>
                <x-field.label>Warn me when the violence rating for a post is at or above</x-field.label>

                @if ($form->violenceContentRatingWarningThreshold->value < settings('ratings.violence.rating')->value)
                    <x-field.description data-variant="warning">
                        You have chosen to be warned about violent content in posts, but your threshold is set below the
                        default rating for this category. This means that you will have to manually agree to a warning
                        before being allowed to read every story post unless an author specifically sets the category
                        rating lower for their post.
                    </x-field.description>
                @endif

                <x-segmented-control wire:model.live="form.violenceContentRatingWarningThreshold">
                    @foreach (ContentRatingValue::casesForUserThreshold() as $rating)
                        <x-segmented-control.item :value="$rating->value">
                            {{ $rating->getLabelForThreshold() }}
                        </x-segmented-control.item>
                    @endforeach
                </x-segmented-control>
            </x-field>
        </x-fieldset.group>
    </x-fieldset>

    <x-fieldset>
        <x-fieldset.heading :icon="Tabler::Trash" heading="Delete my account">
            <x-description>
                If you would like to permanently delete your account from the system, you can do so from the page linked
                below.
            </x-description>

            <x-button :href="route('admin.account.delete')">
                Delete my account
                <span aria-hidden="true">→</span>
            </x-button>
        </x-fieldset.heading>
    </x-fieldset>

    <x-fieldset.controls>
        <x-button type="button" wire:click="save" variant="primary">Update</x-button>
    </x-fieldset.controls>
</div>
