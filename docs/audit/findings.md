# Findings register

All findings from the individual reports, ordered by priority and then file. Shared causes and remediation overlap; this is a work register, not a count of independent vulnerabilities. See [severity and evidence definitions](README.md).

| Priority | Finding | Report |
| --- | --- | --- |
| P0 | SETUP-01: An unauthenticated installer action can rebuild an installed database | [setup.md](setup.md) |
| P0 | SETUP-02: Migration access setup can reset passwords and grant owner privileges | [setup.md](setup.md) |
| P0 | SETUP-03: Database configuration methods can disclose existing credentials and change configuration | [setup.md](setup.md) |
| P0 | SETUP-04: Initial account creation is not restricted to the first account | [setup.md](setup.md) |
| P1 | FOUNDATION-01: Inactive transitions are recorded as active history | [foundation.md](foundation.md) |
| P1 | FOUNDATION-02: The application cleanup schedule is not registered | [foundation.md](foundation.md) |
| P1 | FOUNDATION-03: External-content synchronization is an unauthenticated mutating GET | [foundation.md](foundation.md) |
| P1 | SETUP-05: Legacy inserts still assume auto-increment IDs after the UUID conversion | [setup.md](setup.md) |
| P1 | SETUP-06: Queued migration steps finish before their jobs complete | [setup.md](setup.md) |
| P1 | SETUP-07: Retrying department and position imports deletes already-migrated records | [setup.md](setup.md) |
| P1 | SETUP-08: Import actions and queued enumeration are not idempotent | [setup.md](setup.md) |
| P1 | ADDONS-01: Uninstalling one rank set deletes the shared rank library | [src-addons.md](src-addons.md) |
| P1 | APPLICATIONS-01: A reviewer can select another reviewer’s identity | [src-applications.md](src-applications.md) |
| P1 | APPLICATIONS-02: Decision authorization is checked before the transaction without locking | [src-applications.md](src-applications.md) |
| P1 | APPLICATIONS-03: Denying a new-character application hides an existing account | [src-applications.md](src-applications.md) |
| P1 | CHARACTERS-01: Ordinary character owners can submit privileged ownership changes | [src-characters.md](src-characters.md) |
| P1 | DISCUSSIONS-01: Authorize discussion reads before loading compose state | [src-discussions.md](src-discussions.md) |
| P1 | FORMS-01: Submission values are not scoped to the submitting form | [src-forms.md](src-forms.md) |
| P1 | FORMS-02: Duplicating a form preserves field UIDs that publishing can reassign | [src-forms.md](src-forms.md) |
| P1 | MEDIA-01: Client-supplied filesystem paths reach media ingestion | [src-media.md](src-media.md) |
| P1 | PAGES-01: Preview endpoint exposes unpublished pages without authorization | [src-pages.md](src-pages.md) |
| P1 | PUBLICSITE-01: Public detail routes do not enforce publication and visibility | [src-publicsite.md](src-publicsite.md) |
| P1 | PUBLICSITE-02: Join-form password is required but discarded | [src-publicsite.md](src-publicsite.md) |
| P1 | PUBLICSITE-03: Join flow trusts an existing email address as account identity | [src-publicsite.md](src-publicsite.md) |
| P1 | REPORTING-01: Join fan-out inflates word totals | [src-reporting.md](src-reporting.md) |
| P1 | SEARCH-01: Global search returns records without viewer authorization filters | [src-search.md](src-search.md) |
| P1 | SETTINGS-01: ThemeBuilder saves global settings without authorization | [src-settings.md](src-settings.md) |
| P1 | STORIES-01: Child editor components can target another post | [src-stories.md](src-stories.md) |
| P1 | STORIES-02: Publishing and participant removal omit policy and required-field checks | [src-stories.md](src-stories.md) |
| P1 | STORIES-03: Save-and-finish redirects before child saves complete | [src-stories.md](src-stories.md) |
| P1 | THEMES-01: Theme settings slide-over writes without a policy check | [src-themes.md](src-themes.md) |
| P1 | USERS-04: Credential creation emails plaintext passwords and is retry-sensitive | [src-users.md](src-users.md) |
| P2 | FOUNDATION-04: Cold version caches couple normal pages to external service availability | [foundation.md](foundation.md) |
| P2 | FOUNDATION-05: Addon providers bypass Laravel registration | [foundation.md](foundation.md) |
| P2 | FOUNDATION-06: Date helpers ignore immutable timezone conversion results | [foundation.md](foundation.md) |
| P2 | FOUNDATION-07: LatestVersion does not round-trip its own Livewire payload | [foundation.md](foundation.md) |
| P2 | FOUNDATION-08: Postgres support is inconsistent with maintenance and connection selection | [foundation.md](foundation.md) |
| P2 | FOUNDATION-09: Notification configuration gaps become delivery failures | [foundation.md](foundation.md) |
| P2 | SETUP-09: Browser state and cache expiration determine migration completion | [setup.md](setup.md) |
| P2 | SETUP-10: Database connection verification can report the wrong success state | [setup.md](setup.md) |
| P2 | SETUP-11: Installer and updater ignore command exit codes and duplicate orchestration | [setup.md](setup.md) |
| P2 | SETUP-12: Imported bans do not resolve the legacy user to the new user | [setup.md](setup.md) |
| P2 | SETUP-13: Private-message import reverses unread status | [setup.md](setup.md) |
| P2 | SETUP-14: Settings import targets a numeric system row and leaks global guard state on failure | [setup.md](setup.md) |
| P2 | SETUP-15: Import scalability and hierarchy resolution need bounded work | [setup.md](setup.md) |
| P2 | ADDONS-02: Scaffolding accepts unsafe identifiers and does not create its install manifest | [src-addons.md](src-addons.md) |
| P2 | ADDONS-03: Repository data objects perform synchronous network calls | [src-addons.md](src-addons.md) |
| P2 | ADDONS-04: Missing addon class prevents metadata cleanup | [src-addons.md](src-addons.md) |
| P2 | ANNOUNCEMENTS-01: Announcement moderation uses the user’s combined moderation flag | [src-announcements.md](src-announcements.md) |
| P2 | ANNOUNCEMENTS-02: Ordinary edits resend publication notifications and reset read state | [src-announcements.md](src-announcements.md) |
| P2 | ANNOUNCEMENTS-03: Notifications run inside the publication transaction | [src-announcements.md](src-announcements.md) |
| P2 | APPLICATIONS-04: Repeated reviews create additional submissions and skip dynamic validation | [src-applications.md](src-applications.md) |
| P2 | CHARACTERS-02: Primary-character uniqueness is not enforced by assignment workflows | [src-characters.md](src-characters.md) |
| P2 | CHARACTERS-03: Avatar handling and dynamic biography boundaries inherit shared defects | [src-characters.md](src-characters.md) |
| P2 | DASHBOARDS-01: Rebuild-search button only clears cache and rebuilds icons | [src-dashboards.md](src-dashboards.md) |
| P2 | DASHBOARDS-02: Administrative component methods lack local policy enforcement | [src-dashboards.md](src-dashboards.md) |
| P2 | DASHBOARDS-03: Log viewer loads every entry in the selected file | [src-dashboards.md](src-dashboards.md) |
| P2 | DEPARTMENTS-01: Department create/update can partially succeed on media failure | [src-departments.md](src-departments.md) |
| P2 | DEPARTMENTS-02: Position duplication silently drops false and zero overrides | [src-departments.md](src-departments.md) |
| P2 | DEPARTMENTS-03: Availability accepts fractions and is not an assignment gate | [src-departments.md](src-departments.md) |
| P2 | DISCUSSIONS-02: Bound and validate recipients, content, and subject | [src-discussions.md](src-discussions.md) |
| P2 | DISCUSSIONS-03: Load message history in bounded pages | [src-discussions.md](src-discussions.md) |
| P2 | DISCUSSIONS-04: Separate durable reply creation from participant notification | [src-discussions.md](src-discussions.md) |
| P2 | FORMS-03: Editing a submission reports success without saving its values | [src-forms.md](src-forms.md) |
| P2 | FORMS-04: Submission workflow lacks a single atomic and authorized boundary | [src-forms.md](src-forms.md) |
| P2 | MEDIA-02: Replacement destroys the old image before accepting the new one | [src-media.md](src-media.md) |
| P2 | MEDIA-03: Crop uploads bypass component-specific image validation | [src-media.md](src-media.md) |
| P2 | MENUS-01: List omits the URL column required by the link accessor | [src-menus.md](src-menus.md) |
| P2 | MENUS-02: Timeline callbacks still type UUID foreign keys as integers | [src-menus.md](src-menus.md) |
| P2 | MENUS-03: Menu URL and hierarchy inputs are insufficiently validated | [src-menus.md](src-menus.md) |
| P2 | MENUS-04: Cache refresh occurs inside deletion transaction | [src-menus.md](src-menus.md) |
| P2 | NOTES-01: Text validation permits values the Bag/database cannot store | [src-notes.md](src-notes.md) |
| P2 | ONBOARDING-01: Completion trusts the client’s timing and checklist state | [src-onboarding.md](src-onboarding.md) |
| P2 | ONBOARDING-02: Starting onboarding is not idempotent | [src-onboarding.md](src-onboarding.md) |
| P2 | PAGES-02: Page designer upload context is global and truncates UUIDs | [src-pages.md](src-pages.md) |
| P2 | PAGES-03: Advanced-page activity filtering and route-cache lifecycle are inconsistent | [src-pages.md](src-pages.md) |
| P2 | PAGES-04: Page keys and URIs lack uniqueness and route-input constraints | [src-pages.md](src-pages.md) |
| P2 | PUBLICSITE-04: Abuse control and validation differ between contact and join | [src-publicsite.md](src-publicsite.md) |
| P2 | RANKS-01: Rank-image discovery throws when a directory is absent | [src-ranks.md](src-ranks.md) |
| P2 | RANKS-02: Rank deletion eagerly loads every affected character | [src-ranks.md](src-ranks.md) |
| P2 | RANKS-03: Image paths are validated only as present | [src-ranks.md](src-ranks.md) |
| P2 | REPORTING-02: Published word totals use update dates and include unpublished posts | [src-reporting.md](src-reporting.md) |
| P2 | REPORTING-03: Report computation eagerly materializes full populations | [src-reporting.md](src-reporting.md) |
| P2 | ROLES-01: Relationship assignments bypass request validation | [src-roles.md](src-roles.md) |
| P2 | ROLES-02: Role user count is labeled active but includes inactive users | [src-roles.md](src-roles.md) |
| P2 | SEARCH-02: Search materializes every match for every selected category | [src-search.md](src-search.md) |
| P2 | SEARCH-03: FlushSearchIndex ignores the requested model | [src-search.md](src-search.md) |
| P2 | SETTINGS-02: General settings controllers rely on Bag construction without input validation | [src-settings.md](src-settings.md) |
| P2 | SETTINGS-03: Environment and mail updates silently succeed when the file is unwritable | [src-settings.md](src-settings.md) |
| P2 | SETTINGS-04: Global reviewer updates are not scoped to global reviewer rows | [src-settings.md](src-settings.md) |
| P2 | STORIES-04: Application-level post locks are check-then-write | [src-stories.md](src-stories.md) |
| P2 | STORIES-05: Story movement accepts cycles and unvalidated action plans | [src-stories.md](src-stories.md) |
| P2 | THEMES-02: Theme string rendering dumps exceptions to the response | [src-themes.md](src-themes.md) |
| P2 | THEMES-03: Scaffolding interpolates unvalidated identifiers and JSON strings | [src-themes.md](src-themes.md) |
| P2 | USERS-01: Empty assignment lists cannot clear roles or characters | [src-users.md](src-users.md) |
| P2 | USERS-02: Detached characters retain stale type | [src-users.md](src-users.md) |
| P2 | USERS-03: Saving account details clears the existing avatar and replaces preferences | [src-users.md](src-users.md) |
| P2 | USERS-05: Account validation is weaker than other credential paths | [src-users.md](src-users.md) |
| P3 | FOUNDATION-10: Render-hook scope sentinel fails static analysis | [foundation.md](foundation.md) |
| P3 | FOUNDATION-11: Shared response and manager abstractions hide contracts | [foundation.md](foundation.md) |
| P3 | FOUNDATION-12: Remove dormant debug output and misleading extension hooks | [foundation.md](foundation.md) |
| P3 | SETUP-16: Legacy relation definitions use reversed keys | [setup.md](setup.md) |
| P3 | SETUP-17: Telemetry has an implicit public and external-data contract | [setup.md](setup.md) |
| P3 | DASHBOARDS-04: Dashboard controller computes and assembles business statistics | [src-dashboards.md](src-dashboards.md) |
| P3 | NOTES-02: Note data resolves its actor from ambient authentication | [src-notes.md](src-notes.md) |
| P3 | ONBOARDING-03: Checklist percentage assumes at least one step | [src-onboarding.md](src-onboarding.md) |
| P3 | ROLES-03: Managers depend on HTTP requests rather than composite Bags | [src-roles.md](src-roles.md) |
