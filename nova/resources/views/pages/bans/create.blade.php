@use('Nova\Users\Models\Ban')

<x-admin-layout>
    <x-spacing constrained>
        <x-page-heading>
            @can('viewAny', Ban::class)
                <x-slot name="actions">
                    <x-button :href="route('admin.bans.index')" variant="ghost" inset="right">
                        <span aria-hidden="true">←</span>
                        Back
                    </x-button>
                </x-slot>
            @endcan
        </x-page-heading>

        <x-form :action="route('admin.bans.store')" x-data="{ type: null }">
            <x-fieldset>
                <x-fieldset.group constrained>
                    <x-radio.group x-model="type" aria-label="Ban type">
                        <x-radio.card value="user">
                            <x-icon :name="Tabler::UserOff" size="lg" />
                            <div class="flex flex-col gap-1">
                                <span class="font-medium text-zinc-800 dark:text-white">Ban user</span>
                                <span class="text-zinc-500 dark:text-zinc-400">Ban an existing user account from accessing the site</span>
                            </div>
                        </x-radio.card>

                        <x-radio.card value="ip">
                            <x-icon :name="Tabler::Network" size="lg" />
                            <div class="flex flex-col gap-1">
                                <span class="font-medium text-zinc-800 dark:text-white">Ban IP address</span>
                                <span class="text-zinc-500 dark:text-zinc-400">Ban an IP address from accessing the site</span>
                            </div>
                        </x-radio.card>
                    </x-radio.group>
                </x-fieldset.group>

                <x-fieldset.group constrained x-show="type === 'user'" x-cloak>
                    <x-field name="bannable_id">
                        <x-field.label>User</x-field.label>

                        <x-select placeholder="Choose a user to ban" :default-value="old('bannable_id')">
                            @foreach ($users as $user)
                                <x-select.item value="{{ $user->id }}">
                                    {{ $user->name }} ({{ $user->email }})
                                </x-select.item>
                            @endforeach
                        </x-select>
                    </x-field>
                </x-fieldset.group>

                <x-fieldset.group constrained x-show="type === 'ip'" x-cloak>
                    <x-input
                        label="IP address"
                        description="IP address bans can be effective as a short-term solution with automated attacks on your site, but you may find that they are not terribly effective as a long-term solution due to rotating IPs and access to VPNs"
                        name="ip"
                        :value="old('ip')"
                    />
                </x-fieldset.group>

                <x-fieldset.group constrained x-show="type !== null" x-cloak>
                    <x-field name="expired_at">
                        <x-field.label>Expires at</x-field.label>
                        <x-field.description>
                            In order to automatically expire bans, you’ll need to setup a cron job to run at regular
                            intervals that will delete expired bans. Otherwise, you’ll need to manually delete bans after
                            they expire.
                        </x-field.description>
                        <x-input.date name="expired_at" :default-value="old('expired_at')" />
                    </x-field>

                    <x-field name="comment">
                        <x-field.label>Comments</x-field.label>
                        <x-input.textarea>{{ old('comment') }}</x-input.textarea>
                    </x-field>
                </x-fieldset.group>
            </x-fieldset>

            <x-fieldset.controls x-show="type !== null" x-cloak>
                <x-button type="submit" variant="primary">Add</x-button>
                <x-button :href="route('admin.bans.index')" variant="ghost">Cancel</x-button>
            </x-fieldset.controls>
        </x-form>
    </x-spacing>
</x-admin-layout>
