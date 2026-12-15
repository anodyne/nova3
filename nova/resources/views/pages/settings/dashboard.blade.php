@use('Nova\Settings\Enums\LeaderboardTimeframe')
@use('Nova\Settings\Enums\PostingTarget')

<x-admin-layout>
    <x-spacing constrained>
        <x-page-heading>
            <x-slot name="actions">
                <x-button.find-setting />
            </x-slot>
        </x-page-heading>

        <x-form :action="route('admin.settings.dashboard.update')" method="PUT">
            <x-fieldset>
                <x-fieldset.group constrained>
                    <div>
                        <x-button :href="route('admin.dashboard')">
                            Visit dashboard
                            <span aria-hidden="true">→</span>
                        </x-button>
                    </div>

                    <x-field name="milestonesTarget">
                        <x-field.label>Calculate milestones based on</x-field.label>
                        <x-field.description>Choose whether you’d like to have the posting milestones widget calculate based on posts or post words.</x-field.description>

                        <x-select :default-value="$settings->milestonesTarget->value">
                            @foreach (PostingTarget::cases() as $target)
                                <x-select.item value="{{ $target->value }}">
                                    {{ $target->getLabel() }}
                                </x-select.item>
                            @endforeach
                        </x-select>
                    </x-field>
                </x-fieldset.group>
            </x-fieldset>

            <x-fieldset>
                <x-fieldset.heading :icon="Tabler::Award" heading="Contributions list">
                    <x-description>
                        Update how you’d like the contributions list to be calculated and displayed.
                    </x-description>
                </x-fieldset.heading>

                <x-fieldset.group constrained>
                    <x-field data-variant="inline">
                        <div>
                            <x-field.label>Enabled</x-field.label>
                            <x-field.description>Enable a listing for posting contributions that can be customized to what you want to highlight</x-field.description>
                        </div>
                        <x-switch
                            name="leaderboard[enabled]"
                            :default-checked="old('leaderboard[enabled]', $settings->leaderboard->enabled)"
                        />
                    </x-field>

                    <x-input
                        label="Title"
                        name="leaderboard[title]"
                        :value="old('leaderboard[title]', $settings->leaderboard->title)"
                    />

                    <x-field>
                        <x-field.label>Icon</x-field.label>
                        <div>
                            <livewire:icon-picker
                                field="leaderboard[icon]"
                                :selected="old('leaderboard[icon]', $settings->leaderboard->icon->value)"
                            />
                        </div>
                    </x-field>

                    <x-field data-variant="inline">
                        <div>
                            <x-field.label>Only show active users</x-field.label>
                            <x-field.description>Only calculate contributions based on users who are currently active</x-field.description>
                        </div>
                        <x-switch
                            name="leaderboard[onlyActiveUsers]"
                            :default-checked="old('leaderboard[onlyActiveUsers]', $settings->leaderboard->onlyActiveUsers)"
                        />
                    </x-field>

                    <x-field name="leaderboard[target]">
                        <x-field.label>Calculate contributions based on</x-field.label>
                        <x-field.description>Choose whether you’d like to have the contributions widget calculate based on posts or post words.</x-field.description>

                        <x-select :default-value="$settings->leaderboard->target->value">
                            @foreach (PostingTarget::cases() as $target)
                                <x-select.item value="{{ $target->value }}">
                                    {{ $target->getLabel() }}
                                </x-select.item>
                            @endforeach
                        </x-select>
                    </x-field>

                    <x-field data-variant="inline">
                        <div>
                            <x-field.label>Allow users to change the timeframe</x-field.label>
                            <x-field.description>Give users the ability to change the timeframe used for measuring contribution stats</x-field.description>
                        </div>
                        <x-switch
                            name="leaderboard[userSelectableTimeframe]"
                            :default-checked="old('leaderboard[userSelectableTimeframe]', $settings->leaderboard->userSelectableTimeframe)"
                        />
                    </x-field>

                    <x-field name="leaderboard[timeframe]">
                        <x-field.label>Timeframe</x-field.label>
                        <x-field.description>Choose what timeframe you’d like to use for contribution stats</x-field.description>

                        <x-select :default-value="$settings->leaderboard->timeframe->value">
                            @foreach (LeaderboardTimeframe::cases() as $timeframe)
                                <x-select.item value="{{ $timeframe->value }}">
                                    {{ $timeframe->getLabel() }}
                                </x-select.item>
                            @endforeach
                        </x-select>
                    </x-field>

                    <div class="w-full sm:w-1/2">
                        <x-field error="leaderboard.numberOfSpotsToShow">
                            <x-field.label>Number of spots to show</x-field.label>
                            <x-field.description>To show all users, set the number to zero</x-field.description>
                            <x-input.number
                                name="leaderboard[numberOfSpotsToShow]"
                                min="0"
                                :default-value="old('leaderboard.numberOfSpotsToShow', $settings->leaderboard->numberOfSpotsToShow)"
                            />
                        </x-field>
                    </div>

                    <x-field data-variant="inline">
                        <div>
                            <x-field.label>Show rank numbers</x-field.label>
                            <x-field.description>Show numbers next to users that correspond to their placement on the list</x-field.description>
                        </div>
                        <x-switch
                            name="leaderboard[showRankNumbers]"
                            :default-checked="old('leaderboard[showRankNumbers]', $settings->leaderboard->showRankNumbers)"
                        />
                    </x-field>

                    <x-field data-variant="inline">
                        <div>
                            <x-field.label>Hide users with no data</x-field.label>
                            <x-field.description>Don’t show users with no available data</x-field.description>
                        </div>
                        <x-switch
                            name="leaderboard[hideUsersWithZero]"
                            :default-checked="old('leaderboard[hideUsersWithZero]', $settings->leaderboard->hideUsersWithZero)"
                        />
                    </x-field>

                    <x-field data-variant="inline">
                        <div>
                            <x-field.label>Show podium</x-field.label>
                            <x-field.description>Show a podium representation for the top 3 posting contributors</x-field.description>
                        </div>
                        <x-switch
                            name="leaderboard[showPodium]"
                            :default-checked="old('leaderboard[showPodium]', $settings->leaderboard->showPodium)"
                        />
                    </x-field>
                </x-fieldset.group>
            </x-fieldset>

            <x-fieldset.controls>
                <x-button type="submit" variant="primary">Update</x-button>
            </x-fieldset.controls>
        </x-form>
    </x-spacing>
</x-admin-layout>
