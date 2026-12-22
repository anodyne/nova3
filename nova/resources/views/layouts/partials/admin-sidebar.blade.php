@use('Nova\Applications\Models\Application')
@use('Nova\Foundation\Enums\ReleaseSeverity')
@use('Nova\Pages\Models\Page')

{{--
    The admin sidebar's contents. The layout renders it twice: in the column beside the page on large screens, and in
    the navigation drawer on smaller ones. Anything that must appear once, like a form with an id, belongs in the layout.
--}}
<x-sidebar.header>
    <x-sidebar.brand
        href="#"
        logo="{{ $logoLightMode() }}"
        logo:dark="{{ $logoDarkMode() }}"
        :name="settings('general.gameName') ?: 'Nova 3'"
    />
</x-sidebar.header>

<x-sidebar.nav aria-label="Shortcuts">
    <x-sidebar.item
        x-on:click="Livewire.dispatch('modal-open', {modal: 'global-search'})"
        :icon="Tabler::Search"
        data-tour="dashboard-search"
    >
        Search
    </x-sidebar.item>

    @if (Nova::userCount() > 1)
        <x-sidebar.item
            :href="route('admin.messages.index')"
            :current="request()->routeIs('admin.messages.*')"
            :icon="Tabler::Inbox"
            data-tour="dashboard-messages"
            :badge="$unreadMessagesCount() ?: null"
            badge:color="sky"
        >
            Messages
        </x-sidebar.item>
    @endif

    <x-sidebar.item
        x-on:click="Livewire.dispatch('modal-open', {modal: 'users-notifications'})"
        :icon="Tabler::Bell"
        data-tour="dashboard-notifications"
        :badge="$unreadNotificationsCount() ?: null"
        badge:color="sky"
    >
        Notifications
    </x-sidebar.item>

    @if (Nova::userCount() > 1)
        <x-sidebar.item
            :href="route('admin.announcements.index')"
            :current="request()->routeIs('admin.announcements.*')"
            :icon="Tabler::Speakerphone"
            :badge="$unreadAnnouncementsCount() ?: null"
            badge:color="sky"
        >
            Announcements
        </x-sidebar.item>
    @endif

    @if ($pendingApprovalsCount() > 0)
        <x-sidebar.item
            :href="route('admin.pending-approval')"
            :current="request()->routeIs('admin.pending-approval')"
            :icon="Tabler::ProgressAlert"
            :badge="$pendingApprovalsCount()"
            badge:color="amber"
        >
            Pending approval
        </x-sidebar.item>
    @endif
</x-sidebar.nav>

<x-sidebar.nav aria-label="Main">
    <x-sidebar.item
        :href="route('admin.dashboard')"
        :current="request()->routeIs('admin.dashboard')"
        :icon="Tabler::Home"
        data-tour="dashboard"
    >
        Dashboard
    </x-sidebar.item>

    @if (auth()->user()->can_write)
        <x-sidebar.item
            :href="route('admin.writing-overview')"
            :current="$meta->subnavSection === 'writing' || $meta->subnavSection === 'posting'"
            :icon="Tabler::Edit"
            :badge="$draftPostsNeedingAttentionCount() ?: null"
            badge:color="amber"
            data-tour="writing"
        >
            Write
        </x-sidebar.item>
    @endif

    <x-sidebar.item
        :href="route('admin.stories.posts-timeline')"
        :current="request()->routeIs('admin.stories.*-timeline')"
        :icon="Tabler::TimelineEvent"
    >
        Timeline
    </x-sidebar.item>

    <x-sidebar.item
        :href="route('admin.notes.index')"
        :current="request()->routeIs('admin.notes.*')"
        :icon="Tabler::Note"
    >
        Notes
    </x-sidebar.item>

    <x-sidebar.item
        :href="route('admin.characters.index')"
        :current="$meta->subnavSection === 'characters'"
        :icon="Tabler::MasksTheater"
        data-tour="characters"
    >
        Characters
    </x-sidebar.item>

    @if (auth()->user()->can_manage_users)
        <x-sidebar.item
            :href="route('admin.users.index')"
            :current="$meta->subnavSection === 'users'"
            :icon="Tabler::Users"
            data-tour="users"
        >
            Users
        </x-sidebar.item>
    @endif

    @can('viewAny', Application::class)
        <x-sidebar.item
            :href="route('admin.applications.index', ['tableFilters' => ['result' => ['values' => ['pending']]]])"
            :current="request()->routeIs('admin.applications.*')"
            :icon="Tabler::ProgressCheck"
            :badge="$pendingApplicationsCount() ?: null"
            badge:color="amber"
        >
            Applications
        </x-sidebar.item>
    @endcan

    @can('viewAny', Page::class)
        <x-sidebar.item
            :href="route('admin.pages.index', ['pageType' => 0])"
            :current="request()->routeIs('admin.pages.*')"
            :icon="Tabler::WorldWww"
            data-tour="pages"
        >
            Pages
        </x-sidebar.item>
    @endcan

    @if (auth()->user()->can_manage_forms)
        <x-sidebar.item
            :href="route('admin.forms.index')"
            :current="$meta->subnavSection === 'forms'"
            :icon="Tabler::Forms"
            data-tour="forms"
        >
            Forms
        </x-sidebar.item>
    @else
        <x-sidebar.item
            :href="route('admin.form-submissions.index')"
            :current="$meta->subnavSection === 'forms'"
            :icon="Tabler::Forms"
        >
            Forms
        </x-sidebar.item>
    @endif

    @permission('report.view')
    <x-sidebar.item
        :href="route('admin.reporting.game-overview')"
        :current="$meta->subnavSection === 'reporting'"
        :icon="Tabler::ChartDots"
        data-tour="reporting"
    >
        Reporting
    </x-sidebar.item>
    @endpermission

    @can('update', $settings)
        <x-sidebar.item
            :href="route('admin.settings.general.edit')"
            :current="$meta->subnavSection === 'settings'"
            :icon="Tabler::Settings"
            data-tour="settings"
        >
            Settings
        </x-sidebar.item>
    @endcan

    @if (auth()->user()->can_manage_system)
        <x-sidebar.item
            :href="route('admin.system-overview')"
            :current="$meta->subnavSection === 'system'"
            :icon="Tabler::Server"
            data-tour="system"
        >
            System

            @if (! is_null(cache(CacheKeys::UpdateAvailable->value)))
                <x-slot name="trailing">
                    <div
                        @class([
                            'text-warning-500' => cache(CacheKeys::UpdateAvailable->value) !== ReleaseSeverity::Critical,
                            'text-danger-500' => cache(CacheKeys::UpdateAvailable->value) === ReleaseSeverity::Critical,
                        ])
                    >
                        <x-icon
                            :name="cache(CacheKeys::UpdateAvailable->value) === ReleaseSeverity::Critical ? Tabler::RefreshAlert : Tabler::RefreshDot"
                        />
                    </div>
                </x-slot>
            @endif
        </x-sidebar.item>
    @endif
</x-sidebar.nav>

<x-sidebar.spacer/>

<x-sidebar.nav aria-label="Help">
    @if (request()->routeIs('admin.dashboard'))
        <x-sidebar.item onclick="window.TourManager.start('dashboard-tour')" :icon="Tabler::Directions">
            Take a tour
        </x-sidebar.item>
    @endif

    <x-sidebar.item
        :href="external_content('discord')"
        target="_blank"
        :icon="Tabler::HelpCircle"
        data-tour="dashboard-help"
    >
        Get help

        <x-slot name="trailing">
            <x-icon :name="Tabler::ExternalLink" size="xs" />
            <span class="sr-only">(opens in a new tab)</span>
        </x-slot>
    </x-sidebar.item>
</x-sidebar.nav>

<x-dropdown>
    <x-dropdown.trigger
        unstyled
        class="group flex w-full items-center rounded-lg p-1 outline-none hover:bg-zinc-800/5 focus-visible:outline-2 focus-visible:outline-zinc-950 data-open:bg-zinc-800/5 dark:hover:bg-white/10 dark:focus-visible:outline-white dark:data-open:bg-white/10"
    >
        <x-avatar :src="auth()->user()->avatar_url" size="sm" class="shrink-0" />

        <span
            class="mx-2 truncate text-sm font-medium text-zinc-500 group-hover:text-zinc-800 dark:text-white/80 dark:group-hover:text-white"
        >
            {{ auth()->user()->name }}
        </span>

        <span class="ms-auto flex size-8 shrink-0 items-center justify-center">
            <x-icon
                :name="Tabler::Selector"
                size="size-4"
                class="text-zinc-400 group-hover:text-zinc-800 dark:text-white/80 dark:group-hover:text-white"
            />
        </span>
    </x-dropdown.trigger>

    <x-dropdown.menu side="top" align="start">
        <x-dropdown.item :href="route('admin.account.edit')">
            <x-dropdown.icon :icon="Tabler::User" />
            My account
        </x-dropdown.item>
        <x-dropdown.item :href="route('admin.account.notifications')">
            <x-dropdown.icon :icon="Tabler::Bell" />
            My notifications
        </x-dropdown.item>

        <x-dropdown.separator />

        <livewire:users-admin-appearance :compact="true" />

        <x-dropdown.separator />

        <x-dropdown.item :href="route('admin.characters.index', ['only_my_characters' => true])">
            <x-dropdown.icon :icon="Tabler::MasksTheater" />
            My characters
        </x-dropdown.item>

        <x-dropdown.separator />

        <x-dropdown.item form="admin-logout-form">
            <x-dropdown.icon :icon="Tabler::Logout" />
            Sign out
        </x-dropdown.item>
    </x-dropdown.menu>
</x-dropdown>
