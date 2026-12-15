@use('Nova\Users\Models\User')

<x-panel>
    <x-spacing size="3xs" class="relative">
        <x-select wire:model.live="selected" placeholder="Find a user to assign...">
            <x-select.trigger />

            <x-select.content>
                <x-select.input placeholder="Search users..." />
                <x-select.empty>No users found</x-select.empty>

                <x-select.list>
                    @foreach ($models as $model)
                        <x-select.item :value="$model->id" :label="$model->name">
                            <div class="flex items-center gap-2.5">
                                <x-status :status="$model->status" />
                                {{ $model->name }}
                            </div>
                        </x-select.item>
                    @endforeach
                </x-select.list>
            </x-select.content>
        </x-select>
    </x-spacing>

    <x-spacing.group divided>
        @forelse ($users as $user)
            <x-panel.group.row wire:key="user-row-{{ $user->id }}">
                <x-avatar.user :$user status />

                <div class="flex items-center leading-0">
                    <x-dropdown>
                        <x-dropdown.trigger>
                            <x-button type="button" variant="subtle" inset="right top bottom" square data-danger>
                                <x-icon :name="Tabler::Trash" size="sm" />
                            </x-button>
                        </x-dropdown.trigger>

                        <x-dropdown.menu align="end">
                            <x-dropdown.group>
                                <x-dropdown.text>
                                    Are you sure you want to remove the
                                    <strong>
                                        {{ $role->display_name ?? '' }}
                                    </strong>
                                    role from {{ $user->name }}?
                                </x-dropdown.text>
                            </x-dropdown.group>
                            <x-dropdown.group>
                                <x-dropdown.item wire:select="remove({{ $user->id }})" destructive>
                                    <x-dropdown.icon :icon="Tabler::Trash" />
                                    Remove
                                </x-dropdown.item>
                                <x-dropdown.item>
                                    <x-dropdown.icon :icon="Tabler::Ban" />
                                    Cancel
                                </x-dropdown.item>
                            </x-dropdown.group>
                        </x-dropdown.menu>
                    </x-dropdown>
                </div>
            </x-panel.group.row>
        @empty
            <x-empty variant="compact">
                <x-illustration :name="Illustration::Users" />
                <x-empty.heading>No users assigned</x-empty.heading>
                <x-empty.text>Get started by assigning a user this role</x-empty.text>
            </x-empty>
        @endforelse
    </x-spacing.group>

    <input type="hidden" name="assigned_users" value="{{ $assignedUsers }}" />
</x-panel>
