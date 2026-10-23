# Setup audit

Date: 2026-10-23. Scope: `nova/setup/`, recursively.

Setup is the highest-risk area in this audit. Its route protections cover the overview and updater but not sibling installer, database configuration, account bootstrap, and migration pages. Several public Livewire methods perform privileged operations without server-side lifecycle checks. The findings below are based on source and read-only route inspection; destructive methods were not invoked.

## Findings

### SETUP-01 [P0] An unauthenticated installer action can rebuild an installed database

Evidence: [nova/setup/routes.php:21](../../nova/setup/routes.php#L21); [nova/setup/Livewire/InstallNova.php:52](../../nova/setup/Livewire/InstallNova.php#L52); [nova/setup/Livewire/InstallNova.php:148](../../nova/setup/Livewire/InstallNova.php#L148); [nova/setup/Livewire/InstallNova.php:126](../../nova/setup/Livewire/InstallNova.php#L126).

The route resolves with web middleware only. mount sets AlreadyInstalled, which hides the form, but install never enforces that state and calls migrate:fresh with force=true. Livewire public methods remain callable when their buttons are hidden. A valid guest component session can therefore reach a database-destructive operation on an installed site. CSRF/session requirements are not authorization. The protected setup overview does not protect this independent route.

**Recommendation / cost:** Immediately close installed-site access to installer/configuration/account/migration routes and independently guard every mutation. Require a server-controlled, single-use setup capability for first installation and serialize installation. Keep reset/reinstall as an explicit offline administrative operation. Medium cost; highest priority.

**Regression check:** On an installed site, guest and ordinary-user Livewire calls to install are denied before any Artisan command. Test a forged status and a stale pre-install snapshot without executing destructive commands.

### SETUP-02 [P0] Migration access setup can reset passwords and grant owner privileges

Evidence: [nova/setup/routes.php:28](../../nova/setup/routes.php#L28); [nova/setup/Livewire/UserAccess.php:32](../../nova/setup/Livewire/UserAccess.php#L32); [nova/setup/Livewire/UserAccess.php:41](../../nova/setup/Livewire/UserAccess.php#L41).

UserAccess is reachable with web middleware only. It exposes active users and accepts a selected userId/password, resets that account, grants owner/admin and other roles, and updates global reviewers. There is no policy, completed-migration prerequisite, one-time claim, or password validation. A guest can select an existing account without demonstrating ownership. This is a direct privilege/account takeover path when the route is exposed as configured.

**Recommendation / cost:** Enforce an authenticated operator or a single-use migration bootstrap capability tied to durable migration state. Consume the capability atomically; require password rules. Move the multi-write operation into an authorized transactional orchestrator. Medium cost.

**Regression check:** Guest calls on an installed site cannot read the user picker or reset/grant roles. A valid bootstrap capability works once and cannot be replayed.

### SETUP-03 [P0] Database configuration methods can disclose existing credentials and change configuration

Evidence: [nova/setup/routes.php:20](../../nova/setup/routes.php#L20); [nova/setup/Livewire/Concerns/HandlesMigration.php:32](../../nova/setup/Livewire/Concerns/HandlesMigration.php#L32); [nova/setup/Livewire/Concerns/HandlesMigration.php:38](../../nova/setup/Livewire/Concerns/HandlesMigration.php#L38); [nova/setup/Livewire/ConfigureDatabase.php:74](../../nova/setup/Livewire/ConfigureDatabase.php#L74).

Both configuration pages lack an authorization/lifecycle gate. The public useSameDatabaseForMigration and useDifferentDatabaseForMigration methods copy configured MySQL username/password into public Livewire properties, which are serialized to the browser. connectToDatabase can make server-side connections to client-supplied hosts and write environment credentials after a successful connection. AlreadyConfigured only controls rendering. Credential disclosure does not depend on a successful new database connection.

**Recommendation / cost:** Apply the same strict setup gate and action-level check. Keep existing secrets server-side; represent reuse with an opaque server-side choice. Validate driver, host/port/socket policy, and prefix before connecting. Medium cost.

**Regression check:** Guest and post-install direct method calls fail; public component state never contains stored credentials. An authorized reuse operation does not echo the password.

### SETUP-04 [P0] Initial account creation is not restricted to the first account

Evidence: [nova/setup/Livewire/SetupAccount.php:42](../../nova/setup/Livewire/SetupAccount.php#L42); [nova/setup/Livewire/SetupAccount.php:94](../../nova/setup/Livewire/SetupAccount.php#L94); [nova/setup/routes.php:22](../../nova/setup/routes.php#L22).

mount hides the form when User::count is nonzero, but createUserAccount has no guard or validation and grants owner/admin before logging the new user in. The route has only web middleware. A direct Livewire action can create another privileged account despite the finished UI, subject to ordinary database constraints. Concurrent first-install requests are also not serialized.

**Recommendation / cost:** Require the bootstrap capability and atomically enforce an unclaimed initial-owner state inside a dedicated orchestrator. Use normal name/email/password validation and transactional preference/reviewer setup. Medium cost.

**Regression check:** With an owner already present, direct method calls and modified isFinished state cannot create accounts. Concurrent initial requests produce at most one owner.

### SETUP-05 [P1] Legacy inserts still assume auto-increment IDs after the UUID conversion

Evidence: [nova/setup/Actions/Migration/MigrateUser.php:41](../../nova/setup/Actions/Migration/MigrateUser.php#L41); [nova/setup/Actions/Migration/MigrateCharacter.php:64](../../nova/setup/Actions/Migration/MigrateCharacter.php#L64); [nova/setup/Actions/Migration/MigratePost.php:41](../../nova/setup/Actions/Migration/MigratePost.php#L41); [nova/database/migrations/2026_03_00_000000_create_users_table.php:14](../../nova/database/migrations/2026_03_00_000000_create_users_table.php#L14); [nova/setup/Actions/Migration/MigrateDepartment.php:32](../../nova/setup/Actions/Migration/MigrateDepartment.php#L32).

Users, characters, stories, positions, applications, news, messages and posts use query-builder inserts without UUID ids. Eloquent HasUuids does not run for DB::table inserts; required IDs and some related-row IDs therefore remain absent. Post/personal-log actions also type current post-type UUIDs as int. MigrateDepartment already demonstrates explicit UUID generation, while Upgrade and HandlesNewIds correctly use string new IDs. This is a partial migration of the code, not a reason to change legacy source IDs to strings.

**Recommendation / cost:** Generate each target UUID explicitly or use suitable Eloquent create actions; give current IDs string types. Audit related inserts for IDs and required default-free fields. Use small Bag legacy-record adapters. Medium to high cost across import paths.

**Regression check:** On an isolated disposable database with the current schema, representative records import with UUID primary/foreign keys and preserved old integer mappings. Do not add migration-file tests; test import application actions instead.

### SETUP-06 [P1] Queued migration steps finish before their jobs complete

Evidence: [nova/setup/Livewire/Migrations/MigrationStep.php:72](../../nova/setup/Livewire/Migrations/MigrationStep.php#L72); [nova/setup/Livewire/Concerns/HandlesBatching.php:50](../../nova/setup/Livewire/Concerns/HandlesBatching.php#L50); [nova/setup/Livewire/MigrateNovaData.php:119](../../nova/setup/Livewire/MigrateNovaData.php#L119).

MigrationStep dispatches a batch then immediately sets isFinished and emits migrationStepFinished. The parent advances dependent steps while users/characters/maps may still be absent. Progress polling can emit another completion later. allowFailures does not implement a data-integrity policy, and progress alone is not a sufficient success check.

**Recommendation / cost:** Move sequencing to a durable server-side orchestrator. Advance once on successful batch completion, halt dependent steps on failure, and make browser polling display-only. Medium cost; Laravel batches/chains are sufficient.

**Regression check:** With a real asynchronous test queue and delayed first step, dependent steps wait. A failed job prevents successful completion, and duplicate callbacks cannot advance twice.

### SETUP-07 [P1] Retrying department and position imports deletes already-migrated records

Evidence: [nova/setup/Livewire/Migrations/MigrateDepartments.php:27](../../nova/setup/Livewire/Migrations/MigrateDepartments.php#L27); [nova/setup/Livewire/Migrations/MigratePositions.php:32](../../nova/setup/Livewire/Migrations/MigratePositions.php#L32); [nova/setup/Livewire/Migrations/MigrateDepartments.php:66](../../nova/setup/Livewire/Migrations/MigrateDepartments.php#L66).

Both steps truncate their destination tables before excluding source IDs already in Upgrade. After a partial run, retry deletes successful rows and then skips recreating them, leaving mappings and dependent records pointing at missing IDs. FK checks are disabled without finally, so an exception may leave the connection unguarded.

**Recommendation / cost:** Separate one-time initial cleanup from resumable import and store completion durably. Avoid truncation on retry; reconcile only records owned by this import. Restore FK state in finally if disabling remains necessary. Medium cost.

**Regression check:** Interrupt after one imported record, resume, and verify all prior mappings still resolve and existing unrelated records survive. Inject cleanup failure and verify FK enforcement restoration.

### SETUP-08 [P1] Import actions and queued enumeration are not idempotent

Evidence: [nova/setup/Livewire/Migrations/MigrateUsers.php:53](../../nova/setup/Livewire/Migrations/MigrateUsers.php#L53); [nova/setup/Actions/Migration/MigrateDepartment.php:47](../../nova/setup/Actions/Migration/MigrateDepartment.php#L47); [nova/database/migrations/2026_14_00_000000_create_nova2_upgrade_table.php:16](../../nova/database/migrations/2026_14_00_000000_create_nova2_upgrade_table.php#L16).

Synchronous enumeration excludes Upgrade mappings, but queued enumeration loads all source rows. Actions create destination records before firstOrCreate, whose lookup includes the freshly generated new_id. Repeating an action can create duplicates or hit uniqueness errors; the mapping table has no unique type/old_id constraint. Queue retries and concurrent imports amplify this.

**Recommendation / cost:** Use an import-run/source/type/old-ID identity with a unique constraint and atomic lookup/create. Filter both execution modes consistently and make actions safe under at-least-once delivery. Medium cost.

**Regression check:** Run the same record twice and concurrently; exactly one destination record and mapping exist. Resume sync and queued modes from the same partial run.

### SETUP-09 [P2] Browser state and cache expiration determine migration completion

Evidence: [nova/setup/Livewire/MigrateNovaData.php:108](../../nova/setup/Livewire/MigrateNovaData.php#L108); [nova/setup/Livewire/MigrateNovaData.php:69](../../nova/setup/Livewire/MigrateNovaData.php#L69); [nova/setup/Livewire/Migrations/MigrationStep.php:125](../../nova/setup/Livewire/Migrations/MigrationStep.php#L125); [nova/setup/Steps/MigrateNovaData.php:25](../../nova/setup/Steps/MigrateNovaData.php#L25).

Public events/state can advance or finish the workflow independently of database verification. Success lives in global one-hour cache keys; cache clearing/expiry loses the completion signal. Several completed counts use all destination records, so seeded or unrelated records can make an incomplete import appear finished.

**Recommendation / cost:** Persist import-run state and per-step success/failure counts using the existing mapping concept. Derive progress from that record; lock identifiers and treat browser events as requests, not proof. Medium cost.

**Regression check:** Cache clearing, page reload, duplicate events, unrelated destination rows, and forged currentStep never change authoritative completion.

### SETUP-10 [P2] Database connection verification can report the wrong success state

Evidence: [nova/setup/Livewire/ConfigureDatabase.php:81](../../nova/setup/Livewire/ConfigureDatabase.php#L81); [nova/setup/Livewire/Concerns/InteractsWithEnvFile.php:53](../../nova/setup/Livewire/Concerns/InteractsWithEnvFile.php#L53); [nova/setup/Livewire/ConfigureDatabase.php:244](../../nova/setup/Livewire/ConfigureDatabase.php#L244).

A failed env write returns to connectToDatabase, which continues checking the old connection and may overwrite failure with Success. Version checks instantiate Database for the default connection rather than the exact selected/test/legacy connection. Changing drivers updates connection values but does not consistently switch the live default used by this check. The manual dotenv snippet also interpolates raw values, unlike EnvWriter escaping.

**Recommendation / cost:** Return a typed success/failure result from the configure action and stop on failure. Verify the exact tested connection and render manual configuration using correct dotenv quoting. Low to medium cost.

**Regression check:** Unwritable .env, driver changes, quoted/hash/newline-containing passwords, and an incompatible legacy DB cannot produce false success.

### SETUP-11 [P2] Installer and updater ignore command exit codes and duplicate orchestration

Evidence: [nova/setup/Livewire/InstallNova.php:146](../../nova/setup/Livewire/InstallNova.php#L146); [nova/setup/Livewire/UpdateNova.php:93](../../nova/setup/Livewire/UpdateNova.php#L93); [nova/setup/Actions/UpdateNova.php:13](../../nova/setup/Actions/UpdateNova.php#L13).

Artisan::call results are ignored. A command returning nonzero without throwing can be followed by cache rebuilds, version updates, and Success. Install/update logic lives in large Livewire components while a separate UpdateNova action implements a different subset. Errors expose raw exception text and post-update optional maintenance can mark an otherwise applied update failed.

**Recommendation / cost:** Extract one install and one update orchestrator using focused existing actions, check every command result, record progress and distinguish mandatory steps from optional external sync/maintenance. Do not pretend a DB transaction rolls back schema or filesystem operations. Medium cost.

**Regression check:** A mocked nonzero command exit stops dependent steps and preserves an accurate failure/retry state; action and UI entry points use the same sequence.

### SETUP-12 [P2] Imported bans do not resolve the legacy user to the new user

Evidence: [nova/setup/Actions/Migration/MigrateBan.php:37](../../nova/setup/Actions/Migration/MigrateBan.php#L37); [nova/setup/Models/Legacy/User.php:17](../../nova/setup/Models/Legacy/User.php#L17).

The legacy lookup returns a users row keyed by userid, but bannable_id reads id and never resolves the Upgrade user mapping. Existing-user bans can become null or wrong-target bans; in this branch the IP fallback is also cleared.

**Recommendation / cost:** Resolve the source userid through the typed mapping and explicitly handle missing users and IP-only bans. Low cost after UUID fixes.

**Regression check:** Import a user ban and an IP-only ban; the intended new user or IP is actually blocked.

### SETUP-13 [P2] Private-message import reverses unread status

Evidence: [nova/setup/Actions/Migration/MigratePrivateMessage.php:110](../../nova/setup/Actions/Migration/MigratePrivateMessage.php#L110).

A source unread flag of y becomes is_seen=true. Read messages become unseen and unread messages appear seen. This is independent of the UUID insert failures.

**Recommendation / cost:** Invert the flag according to the legacy schema and verify recipient visibility/deleted-message rules. Low cost.

**Regression check:** Source unread y/n produce unseen/seen destination notifications respectively.

### SETUP-14 [P2] Settings import targets a numeric system row and leaks global guard state on failure

Evidence: [nova/setup/Actions/Migration/MigrateGameSettings.php:85](../../nova/setup/Actions/Migration/MigrateGameSettings.php#L85); [nova/setup/Actions/Migration/MigrateGameSettings.php:22](../../nova/setup/Actions/Migration/MigrateGameSettings.php#L22).

SystemInfo now has a UUID key, so id=1 does not identify the current installation and may error on Postgres. unguard/reguard is not exception-safe; an import failure can leave model mass-assignment protection disabled within the worker process. Environment writes inside the DB transaction also ignore failure and cannot be rolled back.

**Recommendation / cost:** Resolve the actual system record, use scoped unguarded callbacks only if needed, and handle EnvWriter results outside the DB atomic boundary with an explicit recovery result. Low to medium cost.

**Regression check:** System metadata updates on UUID installations; injected errors restore guard state and env failures are reported accurately.

### SETUP-15 [P2] Import scalability and hierarchy resolution need bounded work

Evidence: [nova/setup/Livewire/Migrations/MigratePosts.php:70](../../nova/setup/Livewire/Migrations/MigratePosts.php#L70); [nova/setup/Actions/Migration/MigrateForm.php:138](../../nova/setup/Actions/Migration/MigrateForm.php#L138); [nova/setup/Actions/Migration/MigrateMissionGroup.php:31](../../nova/setup/Actions/Migration/MigrateMissionGroup.php#L31); [nova/setup/Livewire/Migrations/MigratePersonalLogs.php:81](../../nova/setup/Livewire/Migrations/MigratePersonalLogs.php#L81).

Queued paths build all jobs from get(), while forms repeatedly load per-field datasets inside one long transaction. Mission groups resolve parents in ID order or concurrent jobs, so a later parent mapping can be missing permanently. Personal log migration resolves and reorders the same temporary story for every log. Source query inner joins can also silently omit orphaned records rather than report them.

**Recommendation / cost:** Chunk job production and response inserts, resolve hierarchy references in a second pass, cache the temporary story per run, and report skipped/orphaned rows. Medium cost; measure representative large imports before optimizing further.

**Regression check:** A child preceding its parent retains hierarchy; a large fixture stays within a defined memory budget; orphan counts and skipped data are visible.

### SETUP-16 [P3] Legacy relation definitions use reversed keys

Evidence: [nova/setup/Models/Legacy/Mission.php:24](../../nova/setup/Models/Legacy/Mission.php#L24); [nova/setup/Models/Legacy/Post.php:23](../../nova/setup/Models/Legacy/Post.php#L23); [nova/setup/Models/Legacy/MissionGroup.php:29](../../nova/setup/Models/Legacy/MissionGroup.php#L29).

Mission::missionGroup and Post::mission reverse belongsTo foreign/owner key roles. MissionGroup::posts directly links post_mission to post_id despite posts belonging to missions. Current import queries often bypass these models, so the defect may remain dormant until reused.

**Recommendation / cost:** Correct belongsTo key order and use the appropriate through relation for group posts, or remove unused misleading relations after verifying callers. Low cost.

**Regression check:** A small legacy fixture resolves post to mission, mission to group, and group posts without accidental same-number matches.

### SETUP-17 [P3] Telemetry has an implicit public and external-data contract

Evidence: [nova/setup/Telemetry.php:20](../../nova/setup/Telemetry.php#L20); [nova/setup/Telemetry.php:87](../../nova/setup/Telemetry.php#L87); [nova/routes/api.php:24](../../nova/routes/api.php#L24).

The public heartbeat exposes game/version/install date and aggregate counts; the constructor assumes a SystemInfo row exists and can fail before installation. Outbound send methods do not check success before updating game_id. Setup send calls are currently commented out, so this audit does not claim that installation presently transmits full telemetry.

**Recommendation / cost:** Document whether public heartbeat metadata is intentional, bound/cache repeated aggregate work, tolerate uninstalled state, and use a Bag payload plus checked HTTP response for enabled outbound delivery. Low cost.

**Regression check:** Heartbeat before setup returns an intentional status, and failed outbound delivery cannot clear a previously stored game ID.

## Coverage, consistency, and maintenance

All immediate areas are represented: Actions (including every migration action), Controllers, Enums, Livewire and its migration/concern classes, Middleware, Models/Legacy, Providers, Steps, View, routes, Randomize, and Telemetry. Enums, presentation-only steps, Randomize and the layout adapter have no separate actionable defect identified in this pass; they do not provide security enforcement.

Cross-domain differences are substantial: regular domain actions commonly use Bags and UUID-aware Eloquent, while imports use object shapes, raw inserts, integer destination parameters and a mix of Runnable and Laravel Actions. Two execution mechanisms are reasonable when queued decoration is needed; standardize input and outcome contracts, not inheritance for its own sake. Setup controllers are thin, but InstallNova, ConfigureDatabase and SetupAccount put orchestration in components. Import actions depend on traits under Livewire/Concerns; move genuinely shared mapping/date adapters to a neutral location when repairing them.

Existing tests include focused legacy department/submission-ID/mapping checks, but MigrateUsersTest is a todo and even calls MigrateUsers::run on a Livewire component. That is not end-to-end assurance. Migration-file tests were neither created nor run, respecting repository rules. Proposed checks target application import behavior and must use isolated disposable fixtures, mocked destructive commands, and no live setup execution.

Further data-fidelity acceptance criteria: compare source and destination record counts, missing author/parent references, HTML sanitization of legacy rich text, timezone handling, moderation/publication status, notification visibility, and attachment/image migration (MigrateMission has an explicit images TODO). Do not declare an import successful solely from visible green counts.

See [method and verification](README.md), [inventory](inventory.md), and [cross-domain comparison](cross-domain.md).
