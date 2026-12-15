@php
    $errors = $errors->getBag('default');
@endphp

<x-admin-layout>
    <x-spacing constrained>
        <x-page-heading>
            <x-slot name="actions">
                <x-button :href="route('admin.users.index')" variant="ghost" inset="right">
                    <span aria-hidden="true">←</span>
                    Back
                </x-button>
            </x-slot>
        </x-page-heading>

        <div
            x-data="{
                pronouns: '{{ old('pronouns.value', $user->pronouns->value) }}',
                pronounSubject: '{{ old('pronouns.subject', $user->pronouns->subject) }}',
                pronounObject: '{{ old('pronouns.object', $user->pronouns->object) }}',
            }"
            x-init="
                $watch('pronouns', (value, oldValue) => {
                    if (value !== oldValue) {
                        pronounSubject = ''
                        pronounObject = ''
                    }
                })
            "
        >
            <x-form :action="route('admin.users.update', $user)" method="PUT">
                <x-tabs :default-value="$errors->has('userBio.*') && ! $errors->hasAny(['name', 'email', 'pronouns']) ? 'bio' : 'info'">
                    <x-tabs.list @class(['hidden' => blank($form->published_fields)])>
                        <x-tabs.tab value="info">
                            <x-tabs.tab-icon><x-icon :name="Tabler::InfoCircle" size="sm" /></x-tabs.tab-icon>
                            Basic info
                            @if ($errors->hasAny(['email', 'name', 'pronouns']))
                                <span class="text-danger-500 shrink-0">
                                    <x-icon.micro.alert />
                                </span>
                            @endif
                        </x-tabs.tab>
                        <x-tabs.tab value="bio">
                            <x-tabs.tab-icon><x-icon :name="Tabler::UserCircle" size="sm" /></x-tabs.tab-icon>
                            Bio
                            @if ($errors->has('userBio.*'))
                                <span class="text-danger-500 shrink-0">
                                    <x-icon.micro.alert />
                                </span>
                            @endif
                        </x-tabs.tab>
                    </x-tabs.list>

                    <x-tabs.panel value="info" class="space-y-12">
                        <x-fieldset>
                            <x-fieldset.group constrained>
                                <x-input
                                    label="Name"
                                    description="For privacy reasons, consider using a nickname rather than a user’s real name."
                                    name="name"
                                    :value="old('name', $user->name)"
                                />

                                <x-input.email label="Email address" name="email" :value="old('email', $user->email)" />

                                <x-field>
                                    <x-field.label>Password</x-field.label>
                                    <x-text>
                                        Only users can update their current password. If a user is unable to sign in, they
                                        can use the reset password page or an admin can force a password reset.
                                    </x-text>
                                </x-field>

                                <x-field name="pronouns[value]">
                                    <x-field.label>Pronouns</x-field.label>

                                    <x-select x-model="pronouns" class="max-w-fit">
                                        <x-select.item value="none">Prefer not to share</x-select.item>
                                        <x-select.item value="male">He/Him</x-select.item>
                                        <x-select.item value="female">She/Her</x-select.item>
                                        <x-select.item value="neutral">They/Them</x-select.item>
                                        <x-select.item value="other">Other pronouns not listed (please specify)</x-select.item>
                                    </x-select>
                                </x-field>

                                <div x-show="pronouns === 'other'" class="space-y-6" x-cloak>
                                    <x-input
                                        label="What is your subject pronoun?"
                                        name="pronouns[subject]"
                                        x-model="pronounSubject"
                                        placeholder="He, she, they, ze, etc."
                                    />

                                    <x-input
                                        label="What is your object pronoun?"
                                        name="pronouns[object]"
                                        x-model="pronounObject"
                                        placeholder="Him, her, them, zir, etc."
                                    />
                                </div>

                                <x-field>
                                    <x-field.label>User photo</x-field.label>
                                    <livewire:media-upload-avatar :model="$user" />
                                </x-field>
                            </x-fieldset.group>
                        </x-fieldset>

                        <x-fieldset>
                            <x-fieldset.group constrained>
                                <x-field>
                                    <x-field.label>Role(s) assigned to this user</x-field.label>
                                    <x-field.description>
                                        Roles control what users can do inside of Nova. You can assign as many roles as
                                        needed to users.
                                    </x-field.description>

                                    <livewire:users-manage-roles :$user />
                                </x-field>
                            </x-fieldset.group>
                        </x-fieldset>

                        <x-fieldset>
                            <x-panel variant="well">
                                <x-panel.header
                                    title="Characters assigned to this user"
                                    description="Users can be assigned as many characters as you want."
                                ></x-panel.header>

                                <livewire:users-manage-characters :user="$user" />
                            </x-panel>
                        </x-fieldset>

                        <x-fieldset>
                            <x-panel variant="well">
                                <x-panel.header
                                    title="Moderation"
                                    description="You can require approval for publishing certain pieces of content"
                                ></x-panel.header>

                                <x-panel class="grid grid-cols-[1fr_auto] divide-y divide-gray-950/5 dark:divide-white/10">
                                    <x-spacing class="col-span-2 grid grid-cols-subgrid items-start" size="row">
                                        <div>
                                            <x-h4>Announcements</x-h4>
                                            <x-text>Require approval for this user to publish an announcement</x-text>
                                        </div>
                                        <div class="ml-8 flex shrink-0 justify-end">
                                            <x-switch
                                                name="moderations[announcements]"
                                                :default-checked="old('moderations[announcements]', $user->moderations?->announcements ?? false)"
                                                id="moderations_announcements"
                                            />
                                        </div>
                                    </x-spacing>

                                    <x-spacing class="col-span-2 grid grid-cols-subgrid items-start" size="row">
                                        <div>
                                            <x-h4>Posts</x-h4>
                                            <x-text>
                                                Require approval for this user to publish a post. This approval will be
                                                required whether they are the only author or writing with other players.
                                            </x-text>
                                        </div>
                                        <div class="ml-8 flex shrink-0 justify-end">
                                            <x-switch
                                                name="moderations[posts]"
                                                :default-checked="old('moderations[posts]', $user->moderations?->posts ?? false)"
                                                id="moderations_posts"
                                            />
                                        </div>
                                    </x-spacing>
                                </x-panel>
                            </x-panel>
                        </x-fieldset>

                        @canany(['activate', 'deactivate', 'forcePasswordReset'], $user)
                            <x-fieldset>
                                <x-panel variant="well">
                                    <x-panel.header title="Administrative actions"></x-panel.header>

                                    <x-panel class="divide-y divide-gray-950/5 dark:divide-white/5">
                                        @can('activate', $user)
                                            <x-spacing size="md" class="grid grid-cols-3 gap-6">
                                                <div class="col-span-2">
                                                    <div class="flex items-center gap-2">
                                                        <x-icon
                                                            :name="Tabler::CircleCheck"
                                                            size="md"
                                                            class="text-gray-500"
                                                        />
                                                        <x-h3>Activate character</x-h3>
                                                    </div>
                                                    <x-text class="mt-2">
                                                        When activating the user, their primary character will also be
                                                        activated and their access roles will be set to the default roles
                                                        for new users.
                                                    </x-text>
                                                </div>
                                                <div class="flex items-start justify-end">
                                                    <livewire:users-activate-button :user="$user" />
                                                </div>
                                            </x-spacing>
                                        @endcan

                                        @can('deactivate', $user)
                                            <x-spacing size="md" class="grid grid-cols-3 gap-6">
                                                <div class="col-span-2">
                                                    <div class="flex items-center gap-2">
                                                        <x-icon
                                                            :name="Tabler::CircleMinus"
                                                            size="md"
                                                            class="text-gray-500"
                                                        />
                                                        <x-h3>Deactivate user</x-h3>
                                                    </div>
                                                    <x-text class="mt-2">
                                                        When deactivating this user, all characters associated with their
                                                        account that are not jointly owned with another user will be
                                                        deactivated as well.
                                                    </x-text>
                                                </div>
                                                <div class="flex items-start justify-end">
                                                    <livewire:users-deactivate-button :user="$user" />
                                                </div>
                                            </x-spacing>
                                        @endcan

                                        @can('forcePasswordReset', $user)
                                            <x-spacing size="md" class="grid grid-cols-3 gap-6">
                                                <div class="col-span-2">
                                                    <div class="flex items-center gap-2">
                                                        <x-icon :name="Tabler::Lock" size="md" class="text-gray-500" />
                                                        <x-h3>Force password reset</x-h3>
                                                    </div>
                                                    <x-text class="mt-2">
                                                        If you believe this user should reset their password, you can force
                                                        a password reset that will prompt them to change their password the
                                                        next time they sign in.
                                                    </x-text>
                                                </div>
                                                <div class="flex items-start justify-end">
                                                    <livewire:users-force-password-reset-button :user="$user" />
                                                </div>
                                            </x-spacing>
                                        @endcan
                                    </x-panel>
                                </x-panel>
                            </x-fieldset>
                        @endcanany
                    </x-tabs.panel>

                    <x-tabs.panel value="bio" class="w-full max-w-md">
                        <livewire:dynamic-form
                            :form="$form"
                            :submission="$user->userFormSubmission"
                            :owner="$user"
                            :admin="true"
                        />
                    </x-tabs.panel>
                </x-tabs>

                <x-fieldset.controls>
                    <x-button type="submit" variant="primary">Update</x-button>
                    <x-button :href="route('admin.users.index')" variant="ghost">Cancel</x-button>
                </x-fieldset.controls>
            </x-form>
        </div>
    </x-spacing>
</x-admin-layout>
