# Nova 2 migration implementation plan

## Scope and review basis

This plan implements [the migration requirements](nova2-migration.md). The user has now authorized the code review and this plan; the requirements document's earlier scope statement does not authorize implementation. No application code, database contents, or tests were changed or executed during this review.

The review covered all actions in `nova/setup/Actions/Migration`, the migration Livewire components and concerns, setup entry and completion integration, migration views, relevant destination schema definitions, called model-based helpers, and existing migration tests. Findings below are based on source inspection, not a completed migration or performance benchmark. In particular, the 128 MB, 25-second request, and three-second progress targets remain to be demonstrated.

Installed versions checked: Laravel 13.35.0, Livewire 4.4.7, DirectoryTree Runnable 1.0.2, and Pest 5.3.1. The existing importer also uses Laravel Actions 2.12.0; that is legacy code to replace, not part of the proposed design. Every migration action MUST use the simple `Nova\Foundation\Actions\Action` wrapper, which uses Runnable. The migration implementation MUST NOT use the Laravel Actions package.

Boost tools were unavailable during this review. Framework behavior was checked against installed source and official documentation. Future implementation must follow `.ai/rules`, activate the relevant skills, and use Boost documentation/schema tools when available. No package dependency changes are proposed; removing Laravel Actions from unrelated application code or uninstalling the package is outside this plan.

## Review findings

| Priority | Requirement gap and evidence | Consequence |
| --- | --- | --- |
| Critical | `Livewire/Migrations/MigrationStep.php::migrate()` dispatches a batch and immediately marks the step finished. `HandlesBatching::updateBatchProgress()` can dispatch completion again on subsequent polls. | Dependent steps can start before data commits; duplicate events can skip steps or finish the import early. |
| Critical | `MigrateDepartments` and `MigratePositions` truncate their tables on each invocation, then exclude IDs already in `upgrade`. | A retry can erase imported rows while keeping mappings that prevent their recreation. |
| Critical | Many actions use `insertGetId()` without an explicit ID, including users, positions, characters, stories, posts, applications, announcements, bans, and discussions. Their destination schema declares UUID primary keys. Related inserts also omit required UUIDs, including status history, character pivots, post authors, discussion rows, and legacy user form responses. | The current actions do not match the current destination schema. Query-builder inserts do not invoke Eloquent UUID generation. |
| High | Actions insert destination rows before `Upgrade::firstOrCreate()`, and its lookup includes the newly created `new_id`. The `upgrade` schema has no unique source-identity constraint. | Direct calls and queue retries are not idempotent. Filtering source IDs only in browser components cannot enforce action-level safety. |
| High | Browser handlers iterate through every chunk in one request. Posts, private messages, and ordering alter PHP time limits; `MigrateForm` has a 300-second job timeout. | Database chunking does not meet the 25-second request limit or provide progress every three seconds. |
| High | Most `getBatchJobs()` methods call `get()` for the complete source dataset. Browser steps preload entire mapping collections and exclusion ID lists. Form actions load all users or all responses for a field. | Memory grows with source size, mappings, and job preparation despite some chunked reads. |
| High | `HandlesBatching` uses a flat batch, selects queue mode solely from `queue.default != sync`, and allows failures without integrating record outcomes into the import. | Serial execution is not enforced across workers; a configured but unworked queue looks usable. |
| High | Step positions, errors, and batch IDs live in Livewire state. `MigrateNovaData::finishMigration()` writes a one-hour completion cache entry; `MigrateNova` and `Steps/MigrateNovaData` rely on it. | Refresh, session loss, and cache expiry do not have authoritative durable recovery state. Queued progression depends on browser events. |
| High | `MigrationStep` catches errors around an entire step, not an individual record. | One bad record stops remaining records; failures lack durable source IDs and retry status. |
| High | Completion commonly compares source counts with all destination rows. Settings report zero pending and zero completed; form steps count field definitions rather than imported responses. | Unrelated or seeded records can imply success. Data failures and unfinished form responses can be hidden. |
| High | `MigrateUser`, `MigratePost`, `MigratePersonalLog`, both form actions, settings, mapping helpers, and migration components use Eloquent. Called preference/form helpers also require models. | A DB-only execution path requires targeted action/helper changes, not just a new runner. |
| High | `MigratePost` and `MigratePersonalLog` type post-type IDs as integers; personal logs also accept a `Story` model. | UUID arguments and the no-model contract are incompatible with the current signatures. |
| High | `MigrateBan` looks up a Nova 2 user and writes `$existingUser?->id` into `bannable_id`; the source key is `userid`, and the destination requires the mapped UUID. | User bans cannot reliably attach to the imported user. |
| High | `MigrateMissionGroups` reads in source-ID order, while `MigrateMissionGroup` immediately resolves the parent mapping. | A child with an earlier ID than its parent can lose its hierarchy. Serial execution alone does not establish parent-first ordering. |
| High | `MigrateForm` and `MigrateLegacyUserData` delete existing form contents and recreate everything in one transaction. Field UIDs change; field definitions and user responses lack complete migration mappings. | Retry stability, progress, bounded work, and traceability are missing. |
| High | Source queries for applications, positions, news, posts, and private messages use inner joins; most select all columns. | Rows can disappear before counting or reporting. Custom columns are fetched and may be serialized into jobs even though they are not supported import data. |
| Medium | `MigratePrivateMessage` loads all recipient mappings and recipients, selects recipient fields with `ANY_VALUE`, and sets `is_seen` when `pmto_unread === 'y'`. | Large recipient sets are unbounded. Deduplication is nondeterministic; the unread-to-seen conversion is a likely defect requiring a focused fixture to confirm intended source semantics. SQL must also work on supported MariaDB versions. |
| Medium | `UpdatePostOrder` updates the entire posts table, has no tie-breaker for equal timestamps, and branches only on `mysql` and `pgsql`. | Work is unbounded; ties are unstable; Laravel's separately configured `mariadb` driver takes neither branch. |
| Medium | `MigrateGameSettings` writes `.env` inside a database transaction and has no durable effect checkpoints. | Database rollback cannot undo filesystem changes. A retry may repeat already completed effects. |
| Medium | `MigrateNova` checks versions only on mount and accepts versions at or above 2.7.13. `ConfigureDatabase` does not constrain migration drivers; its compatibility helper inspects the default connection rather than independently validating the source. | Entry UI is not sufficient enforcement of the migration preconditions. The requirement names 2.7.13; later versions must not be silently accepted without compatibility evidence. |
| Medium | `nova/config/database.php` gives `nova2` the shared `DB_URL`; same-database migration is supported through prefixes. | Source identity must be resolved and checked explicitly before any destination cleanup; accidental aliasing must not permit source tables to be truncated. |
| Medium | Migration progress polls at 3.5 seconds only in queue mode, and can dereference a null batch. The overview starts subsequent work through client events. | The three-second target and refresh-safe server-owned progression are not met. |
| Coverage | `LegacyMigrationActionsTest` covers a department, submission-ID reuse, and mapping lookup. `MigrateUsersTest` is `todo` and calls `run()` on a Livewire component. `RuntimeCompatibilityTest` checks construction of user batch jobs, not execution. | Existing tests are useful but do not establish full migration correctness, retries, concurrency, serial dependencies, or scale. |

Paths in the findings table are relative to `nova/setup` unless otherwise stated. The UUID findings were checked against the current files in `nova/database/migrations`, not inferred solely from model conventions.

## Recommended design

### 1. One durable import, one runner, two execution adapters

Keep the existing migration actions as the transformation entry points. Move source enumeration, dependency scheduling, progress, retries, and completion out of the individual Livewire components into setup actions under the existing `nova/setup/Actions/Migration` directory. Use explicit result data containing outcomes and scalar IDs; never Eloquent instances.

Standardize every existing and new migration action on `Nova\Foundation\Actions\Action`. Transformation actions may extend the existing `Nova\Setup\Actions\Migration\Migration`, which already extends that base and adds only `HandlesDates`; orchestration actions may extend the base directly. Keep both wrappers simple: behavior belongs in explicit `handle()` methods and is invoked with `::run()`. Do not add queue dispatch, scheduling, or lifecycle machinery to either base class.

Remove `AsAction` traits, Laravel Actions imports, `asJob()` entry points, `makeJob()` calls, `JobDecorator` use, and package-specific job properties from the migration path. This applies to every transformation, including forms, settings, and post ordering, as well as newly introduced migration actions. Queue behavior belongs in a separate native Laravel job, not in the action wrapper.

Proposed responsibilities, with final class names following neighboring conventions:

- Start or resume an import: validate preconditions, persist the source identity and selections, and return the existing import when already started.
- Prepare the destination: run the one-time cleanup phase before any imported writes.
- Process the next bounded unit: read durable state, select eligible work, call the appropriate action, and commit outcomes and checkpoints.
- Retry failed records: schedule a dependency-ordered retry pass without resetting successes or preparation.
- Read progress: return a compact summary and a paginated failure list, without mutating migration state.
- Queue adapter: a native Laravel job implementing `ShouldQueue` invokes the unit processor through `::run()`, with only import ID and execution revision in the job payload. The job is a transport adapter, not a migration action.

Preserve the present user-facing migration order initially. Internal substeps may split forms, related rows, or finalization without changing their field transformations. Browser and queue modes must never have separate business rules.

### 2. Durable state and source mappings

Use the destination database as the authority. Propose new `upgrade_imports`, `upgrade_steps`, and `upgrade_records` tables, plus a forward-only extension of `upgrade`. Access all of them through `DB`; no new Eloquent models are needed.

| Storage | Purpose and key data |
| --- | --- |
| `upgrade_imports` | UUID; non-secret source/destination identity including table prefixes; source version; selected steps; execution mode/queue; lifecycle status; execution revision; preparation status; start/update/heartbeat/completion timestamps; integration status for the setup handoff. |
| `upgrade_steps` | Import and step identity; phase; keyset/substep cursor; source upper bound and total; pending/success/already-imported/omitted/failed/blocked counts; retry pass; finalization state. |
| `upgrade_records` | Unique import/step/source identity; current outcome; attempts; last error category and safe message; prerequisite identity when blocked; bounded checkpoint/allocated IDs for multi-part records. No copies of full message or post bodies. |
| `upgrade` | Successful source-to-destination mappings with import scope, entity/output type, integer legacy ID, string UUID destination ID, and uniqueness on import/type/old ID. Distinct output types identify multiple destinations created from one source record. |

Create ledger rows incrementally; do not materialize 100,000 records in PHP before work can start. Index source mapping lookup, next eligible record, unresolved failures, and import/step identity. Keep aggregate progress bounded and update it transactionally with record outcome transitions. A retry changes the current outcome rather than incrementing failure totals repeatedly.

Retain `upgrade` as the successful mapping ledger. In-progress allocated IDs and partial child checkpoints belong in execution state until the source record's required output is complete. Do not expose incomplete mappings to dependent actions. If a successful mapping points to a missing destination, report inconsistent state rather than silently allocating a replacement UUID.

For an installation with existing unscoped mappings from the old importer, do not silently adopt or delete them. Detect that condition and require a deliberate recovery/fresh-install path; automatic repair of previously corrupted imports is outside this plan. New imports use a single durable source identity and resume the same import. A second import into the same destination cannot reset the first.

### 3. Serialization and transaction boundaries

Use a destination-scoped database advisory lock for each mutation unit, including preparation, direct action invocation, browser execution, queued execution, and mode changes. MySQL and MariaDB support connection-owned named locks that persist across transaction commits. Use a nonblocking acquisition and a bounded, stable lock name based on the actual destination database and prefix—not the import ID alone, which would allow competing imports to overlap. Verify support in preflight. [MySQL named locks](https://dev.mysql.com/doc/refman/8.0/en/locking-functions.html), [MariaDB GET_LOCK](https://mariadb.com/docs/server/reference/sql-functions/secondary-functions/miscellaneous-functions/get_lock).

Release in `finally`; use the same nonpersistent destination connection for ownership and writes. Handle nested calls without accidentally retaining extra acquisitions. Abort the unit if the connection or ownership is lost; do not allow automatic reconnection to continue writes without reacquiring and revalidating durable state. Test this explicitly. Status reads must not wait on the execution lock.

For normal records, commit destination rows, related rows, successful mappings, outcome, and cursor advancement in one short destination transaction. After rollback, record a permanent row failure in a separate short transaction and continue. Unknown database outages or lost ownership are infrastructure failures: preserve the cursor, stop that execution attempt, and expose a resumable/stalled state rather than incorrectly classifying every remaining row as invalid.

Do not use a long transaction covering a whole import, a whole form response collection, or source reads across databases. No source writes or source schema changes are allowed. Database constraints provide a second defense for source mapping uniqueness; a queue uniqueness flag alone is not the serialization mechanism.

### 4. Crash-safe destination preparation

Build an explicit cleanup inventory from the selected migrations and the fresh install's seed data. Include related destination tables in dependency order. Preserve required lookup/configuration records—post types, notification types, roles, and the user/character form containers—while clearing the data that the selected import replaces. Settings remain allowlisted updates. Never truncate all application tables indiscriminately or erase an unselected domain merely to simplify preparation.

Move all destructive preparation before imported writes, including the current department/position truncations and form-content resets. Persist `preparing` before cleanup and `prepared` only after all cleanup succeeds. During `preparing`, repeating an unfinished cleanup operation is safe because no migration record may yet be written. After `prepared`, cleanup is permanently prohibited for that import. Restore foreign-key checks in `finally` if disabling them is necessary.

Do not claim that wrapping truncation in `DB::transaction()` makes preparation atomic. MySQL DDL can commit implicitly; preparation needs its own durable phase and replay rules. [Laravel implicit-commit guidance](https://laravel.com/framework/docs/13.x/database#implicit-commits).

Check actual source/destination endpoints and table names before cleanup, including shared-database, different-prefix installations and URL overrides. Reject any overlapping source and destination table namespace.

### 5. Bounded execution and progress

Use stable keyset cursors over source primary keys, with explicit column lists and bounded row/byte budgets. Fetch mappings only for IDs in the current unit; remove full-table `pluck()` exclusions and all-source job collections. Keep source and destination queries separate so different servers and prefixes work.

Aim for approximately one to two seconds of normal processing per browser unit, leaving rendering/network overhead for the three-second progress target. Treat 25 seconds as the outer request budget, not the batch duration. Use a monotonic clock, an elapsed-time budget, a record/byte ceiling, and memory headroom. Stop admitting more records before the remaining budget is exhausted. Do not raise PHP's hosting limits.

A time check between records cannot interrupt a slow query or a large atomic record. Apply bounded lock/query waits compatible with each supported engine, measure expensive hashing and form operations, and split large related-data work into persistent substeps. A single oversized body or unusually slow operation is a release risk until measured; do not assert that a loop deadline proves the time/memory requirements. Detect resource failures with source context where possible and report them without truncating content. Never hide unsupported large records as successes.

In browser mode, issue one mutation request at a time and render its durable result before requesting more work. Closing or refreshing the browser stops dispatching new units; a committed unit remains recoverable. Remove client-owned step advancement. In queue mode, the browser only reads progress.

Use one compact progress component, targeting updates every three seconds. Avoid polling every nested step or recounting source/destination tables per render. Keep reads separate from long mutation requests so Livewire request bundling or session behavior cannot block updates. Account for Livewire's background polling throttle; use its keep-alive behavior where needed and document unavoidable browser suspension. [Livewire polling documentation](https://livewire.laravel.com/docs/4.x/wire-poll).

### 6. Queue operation without browser-driven progression

Offer browser mode by default and queue mode explicitly. Require an actual asynchronous configured connection; do not treat `sync`, `null`, or mere presence of a queue configuration as evidence of processing. Persist queue destination, dispatch time, worker-start time, heartbeat, and last committed work time. Show waiting, running, stalled, and terminal error states distinctly.

Dispatch a small native Laravel continuation job for the current import revision, not one job per source row and not a flat batch. Its `handle()` invokes the shared unit-processing action with `::run()`; that action owns the destination lock, bounded processing, and committed state. The job ensures the next revision is queued before acknowledging the current job. If enqueueing fails, fail/retry the current job; do not report successful completion. On redelivery after a commit, the old job must reconcile the durable pending continuation without repeating the completed unit. Duplicate continuation messages are harmless because revision checks and the execution lock reject stale work.

If a valid continuation encounters an occupied lock, release it with bounded backoff rather than acknowledge and lose the only pending work. After acquiring ownership, reread the revision and lifecycle state. Stale messages may reconcile a missing continuation only for the same active queue-mode generation; they must never revive completed work or a run switched to browser mode.

Test both crash windows: after committing a unit but before dispatching its continuation, and after dispatch but before queue acknowledgement. Do not use an after-commit callback alone as a durable delivery guarantee. Initial dispatch failure leaves a visible waiting/retryable import; the UI can retry dispatch. Normal queued progress and recovery of reserved jobs must work with the browser closed and without a new scheduler requirement.

Configure timeout, attempts, backoff, queue selection, and terminal failure handling on the native job using Laravel's job APIs. Do not retain Laravel Actions properties such as `jobTimeout` or `jobTries` on migration actions. Keep job timeout comfortably below the queue's reservation/visibility timeout; bound retry/backoff for transient failures. Record terminal job failure without deleting import state. The current 300-second form timeout and default 90-second reservation are incompatible. [Laravel queue timeout guidance](https://laravel.com/framework/docs/13.x/queues#job-expirations-and-timeouts).

A switch from queued to browser execution increments the execution revision under the destination lock so already queued messages cannot start obsolete work. No automatic competing fallback runner should start merely because a heartbeat is delayed.

## Action and dependency work

All action changes share the following contract: extend the simple base `Action` directly or through the thin `Migration` base; implement `handle()`; validate the source shape; accept plain records/scalars; resolve mappings through bounded DB queries; check successful source identity before allocating IDs; write explicit UUIDs and required values; preserve transformations; return a structured outcome. Both direct calls and the native queue adapter invoke actions through `::run()`. The idempotency guard belongs in each callable action path, not solely in the UI runner. Direct calls require an explicit import context and use the same guard/transaction contract.

| Step/action | Transformation to preserve | Required targeted work |
| --- | --- | --- |
| Users / `MigrateUser` | Name/email/status, random reset-required password, pronouns, moderation flags, dates, preference defaults, notification preferences, user bio submission | Explicit user/status/preference/submission UUIDs; DB equivalents of model helpers; preserve password and IDs on repeat; duplicate email becomes a row error, not an invented merge. Verify status-history semantics with fixtures before changing them. |
| User form / `MigrateLegacyUserData` | Five fixed fields and their source values | Prepare field definitions once with stable UIDs, then process one user's responses at a time. Map submission/responses using distinct output types and user ID. No destructive rebuild on retry. |
| Departments / `MigrateDepartment` | Name, description, display/status, order | Replace model-based UUID allocation and mapping writes; remove action-time truncation; guarantee direct retry safety. |
| Positions / `MigratePosition` | Department mapping, availability, status, order | Explicit UUID; successful department prerequisite; classify existing source-filter omissions; include unmappable records in outcomes. |
| Characters / `MigrateCharacter` | Name assembly, status, primary/secondary/support logic, user/position links, dates | Explicit IDs for entity, status history, and pivots; normalize legacy numeric IDs; retain documented optional-link behavior; prevent duplicate links if positions repeat. |
| Character form / `MigrateForm` | Tabs/sections/headings, field types/options/order, response values | Split definition preparation, stable field mappings, response migration, and publication. Keyset responses by `data_id`; map fields and responses separately. Preserve form containers and stable UIDs. Persist definition assembly progress; avoid loading all responses for a field. Verify existing `field-*` database values against the actual form consumers before treating them as an intended convention. |
| Applications / `MigrateApplication` | Accepted/rejected/pending selection, dates, decision message, IP | User prerequisite and current character-selection rules; explicit UUID; account for filtered/orphaned source rows. |
| Mission groups / `MigrateMissionGroup` | Titles/descriptions/order and parent hierarchy | Process roots then children with completed parents using bounded passes. Handle later-ID parents, missing parents, self-parenting, and cycles; never silently flatten an unresolved non-root parent. |
| Missions / `MigrateMission` | Group mapping, status, dates, summary | Explicit UUID; retain established root/no-group behavior; distinguish absent optional group from failed required mapping. Existing image TODO is an existing omission to report, not authorization to add a media migration. |
| Posts / `MigratePost` | Draft/pending/published mapping, content, word count, dates, authors, last editor | String post-type ID; explicit UUIDs for posts/authors; DB equivalent of `activeUsers`; bounded author resolution and deduplication; resolve mission and author dependencies without hydration. |
| Personal logs / `MigratePersonalLog` | Content/date/status conversion and temporary migration story | Scalar story UUID and post-type UUID; create/map the temporary story once, not per log; bounded authors and explicit IDs. Preserve initial story placement without repeatedly reordering all stories. |
| Post ordering / `UpdatePostOrder` | Per-story chronological order with unpublished posts last | Bounded keyset ordering work with stable tie-breaker and persisted ordinal; index-supported traversal across story/date/ID. Support a single story with 100,000 posts; merely splitting by story is insufficient. Process newly imported retry records during a final reconciliation pass without reimporting post content. |
| News / `MigrateNewsItem` | Category, content, status, author/date conversion | Explicit UUID; account for existing category/user join exclusions; preserve allowed null behavior and classify undefined cases as errors. |
| Private messages / `MigratePrivateMessage` | One discussion/message with visible participants, sender/recipient state | Explicit UUIDs throughout; map discussion, message, participants, and notifications with distinct output identities. Replace global recipient exclusions and nondeterministic aggregation with bounded deterministic recipient processing. Confirm and correct unread/seen polarity through a source fixture. Keep private messages disabled by default. |
| Settings / `MigrateGameSettings` | Four allowlisted settings and legacy system information | DB writes to settings/system info, explicit JSON serialization, required cache invalidation; durable substeps for nontransactional `.env` effects. Check write success, read back, and retry the same intended values safely; do not repeat completed steps. Preserve a stable migrated timestamp rather than generating new values on each retry. |
| Bans / `MigrateBan` | Email/IP selection, reason, metadata, dates | Resolve legacy `userid` to the imported user UUID; explicit ban UUID; distinguish absent legacy user (existing IP fallback) from a legacy user whose migration failed. |

Known optional behavior must be captured in tests before refactoring: characters without users become support characters; absent optional links may remain absent; logs use a temporary story; private-message visibility and author-recipient deduplication are intentional; existing application status selection is explicit. Inner-join exclusions must be enumerated and reported under those rules rather than silently expanded into newly supported imports. A missing mapping caused by an import failure must not be confused with a legitimately absent optional source relationship.

For unusually large compound records (especially message recipients and post authors), store internal substep checkpoints and allocated IDs, then publish successful mappings only when all required related work commits. Partial output cannot be treated as a completed record or exposed to dependent steps. Retrying reuses those IDs; a permanent failure triggers bounded cleanup of its incomplete outputs before the failure is settled. This is a targeted exception to one-record/one-transaction processing, necessary to keep both resource bounds and recovery guarantees.

User-configured character form definitions stored in known Nova 2 tables remain supported existing data. The prohibition on custom database additions excludes extra tables/columns, not legitimate form configuration rows already handled by `MigrateForm`.

## Failure accounting and retries

Use distinct current outcomes: pending, processing, succeeded, already imported, intentionally omitted, failed, and blocked by a prerequisite. Failure details include import/step, source entity and ID, error category, and enough safe context to reproduce the issue. Do not put credentials, full personal messages, or SQL bindings into the browser error list. Paginate detail records.

Count each source identity once per logical step, regardless of attempts. Overall unresolved count includes failed and blocked records; record completion, successful import percentage, and finalization progress are separate. Forms need field/response substep counts, not just field counts; settings and ordering need explicit completion markers. Empty steps finish without dividing by zero or implying unrelated work succeeded.

Continue after permanent row failures. A source schema problem that prevents enumerating a whole table is a step-level failure; retain an unknown/unavailable count rather than fabricate per-record success. Let independent later steps run where safe and block dependencies explicitly. Infrastructure failure pauses the attempt until recovery, without a busy retry loop.

Retry failed records in the same dependency order. Reevaluate blocked descendants after prerequisites recover, including hierarchy passes and final ordering. Successful records and destination preparation remain untouched. A pass with unresolved failures ends as completed-with-errors, not successful. Show a durable review summary before setup handoff; acknowledging omissions may allow proceeding but must not relabel the result as fully successful.

## Setup integration and file scope

| Area | Planned changes |
| --- | --- |
| `nova/setup/Actions/Migration/*.php` | Standardize every action on the simple base `Action`, directly or through the existing thin `Migration` base. Add shared runner/preparation/retry/progress actions and the targeted refactors described above; remove all Laravel Actions integration. |
| `nova/setup/ProcessMigrationJob.php` (proposed) | Native Laravel `ShouldQueue` continuation adapter with scalar payload, framework job settings, and calls to the shared actions through `::run()`. Keep it outside the migration action directory and leave the base action wrapper unchanged. |
| `nova/setup/Livewire/Concerns/HandlesNewIds.php`, `HandlesBatching.php` | Replace model mappings and global collections; retire migration dependence on flat batch progress and package-based job construction. Check other references before removing any shared concern. |
| `nova/setup/Livewire/MigrateNovaData.php`, `Migrations/*.php` | Server-owned import ID and selections, one-unit browser driver, explicit queue choice, compact persisted status, no client event authority over step completion. Keep presentation components where useful. |
| `nova/setup/Livewire/MigrateNova.php`, `ConfigureDatabase.php`, relevant concerns | Enforce source version and both engine restrictions when starting/resuming, validate source identity, display maintenance guidance, validate prepared destination and required lookup data. Do not change general fresh-install support for other engines. |
| `nova/setup/routes.php`, provider registration | Protect new mutation/status entry points with setup-session ownership and server-side state checks; reject arbitrary class names, cursor changes, or import IDs from Livewire input. Reuse the existing setup integration rather than introduce public worker endpoints. |
| `nova/resources/views/setup/migrate-nova/*`, setup translations | Start/resume and retry controls, waiting/stalled/error summaries, selected-step dependency messages, three-second progress, paginated failure details. Reuse current components; no visual redesign. |
| `nova/setup/Steps/MigrateNovaData.php`, `UserAccess.php` | Replace completion-cache authority with durable import and handoff state. Keep subsequent access/onboarding behavior separate from migration transformations; do not broadly refactor account setup. |
| `nova/database/migrations` | Forward-only state/mapping schema additions and measured indexes. Follow project rules: no `down()`, cascading constraints, model imports, or database defaults. Use explicit application values. |
| `tests/Feature/Setup/Migration`, existing legacy/runtime tests, `tests/Concerns`, `tests/fixtures/nova2` | Row-level and orchestration coverage, safe source fixtures, crash/concurrency integration, updated coverage for the new adapter contract. Preserve existing test value; no test deletion. |

The main setup installer currently uses `migrate:fresh`. This plan does not redesign that installer or invoke it. The data-import path must never rerun it on resume. Enforce source/destination separation before any new preparation writes, including the supported same-database/different-prefix path.

Do not treat UUID columns as proof that all model behavior has been reproduced. Review the called helpers and model attributes for required default values, prefixed IDs, JSON data, timestamps, and cache effects; implement only the DB equivalents needed by import. Do not fire normal application notifications, search indexing, or activity events as a side effect of replacing model calls.

## Implementation sequence and exit criteria

1. **Characterize the transformations and establish fixtures.** Add focused action tests for existing behavior and confirmed schema defects, with known plain Nova 2 row data and explicit destination prerequisites. Inventory intentional filters/fallbacks and required-versus-optional relationships for every step. Preserve existing defaults unless a failing test demonstrates a defect. Exit: a reviewed behavior/dependency matrix and reproducible regressions for UUID writes, ban mapping, hierarchy order, and direct retries.
2. **Add durable state and safe preparation.** Add forward-only schema changes, source-scoped mapping uniqueness, run lifecycle and outcome persistence, the destination mutex, and the resumable cleanup phase. Exit: duplicate start, two connections, crash during cleanup, and crash after preparation cannot erase imports or overlap writes; source tables remain untouched.
3. **Standardize actions and correct ordinary records.** Make every migration action inherit the simple base `Action`, directly or through `Migration`, and remove Laravel Actions traits, methods, decorators, and job properties. Fix UUID/scalar signatures, DB-only mappings and helper equivalents, explicit columns, and per-action idempotency. Cover users, departments/positions, characters, applications, mission groups/missions, news, and bans first. Exit: all migration actions use the new wrapper, and direct action repeat and rollback tests pass against current MySQL/MariaDB destination schemas.
4. **Split compound and finalization work.** Implement resumable forms, posts/log authors, private-message recipients, settings effects, and deterministic bounded ordering. Exit: interrupted compound records resume with stable IDs/UIDs, no stale success mappings, and no form resets or duplicated participants.
5. **Introduce the shared bounded runner.** Persist source cursors, outcomes, counters, and retry passes; integrate dependency-aware selection and classification of filtered records. Exit: zero/small/multi-page inputs, mixed good/bad rows, same-step hierarchy dependencies, and dependency recovery produce correct reconciled results.
6. **Wire browser execution and progress.** Make the Livewire page a driver/view of durable state; remove whole-step loops, PHP limit overrides, and event-controlled completion. Exit: refresh, close/reopen, duplicate tabs, and direct endpoint calls cannot corrupt progress; no queue worker or scheduler is needed.
7. **Wire queue continuation and setup handoff.** Add the revision-aware native Laravel job, bounded retry policy, liveness status, failure reporting, and durable completion integration. Replace remaining `getBatchJobs()`/`JobDecorator` wiring with this adapter. Exit: serial execution with multiple workers, redelivery around commit/dispatch/acknowledgement, worker restart, and a closed browser all behave correctly without any Laravel Actions dependency in the migration path.
8. **Run acceptance validation and targeted tuning.** Measure the baseline and scale cases below; tune bounded work and query plans without changing transformations or adding dependencies. Exit: all functional and performance acceptance criteria have evidence, with any environmental limitation stated rather than hidden.

## Verification plan

### Functional coverage

- Use Pest feature tests with real destination writes; do not mock the DB query builder. Plain source-record datasets are appropriate for Nova 2 input, while existing factories may supply Nova 3 prerequisites outside migration execution.
- Add representative source schema fixtures for tables not covered by current SQL fixtures, including mission groups, form definitions/data, private messages/recipients, settings/system info, and bans.
- Give source fixtures their own disposable test connection and lifecycle. `Tests/TestCase` refreshes the destination; it does not by itself isolate every `nova2` connection. Replace reliance on production-like source configuration with explicit test configuration, and make fixture cleanup refuse non-test databases.
- Cover direct invocation twice, same source ID across different entity types, missing destination behind a mapping, duplicate source email, nullable dates, malformed values, Unicode/large content, custom columns/tables, known optional relationships, missing required mappings, later-ID parents and cycles.
- Compare both execution modes by complete normalized output and mappings, controlling generated UUIDs/time where necessary. Fake queue dispatch for adapter tests, but use real workers/connections for serialization and redelivery tests.
- Verify that every migration action inherits `Nova\Foundation\Actions\Action`, directly or through `Migration`, and that the migration path has no dependency on `Lorisleiva\Actions`. Exercise actions through `::run()` in behavior tests. When isolating an action call, use the base wrapper's Runnable-backed `::fake()` rather than Laravel Actions testing helpers.
- Update the existing user-migration runtime compatibility test to verify native job dispatch and invocation of the shared action. Preserve its integration coverage while replacing assertions about `JobDecorator` and package-generated job parameters. Do not delete the test.
- Test failures between destination writes and mapping commit, after commit before response, between cleanup statements, after preparation, during form/recipient substeps, before and after continuation enqueue, and before queue acknowledgement.
- Verify skipped or failed prerequisite records do not block unrelated eligible records; retrying a parent re-enables dependent records without resetting successful work.
- Verify counters reconcile to source identities, remain stable across duplicate deliveries, and distinguish intentional omissions from failures and dispatch from completion.
- Add an architecture/runtime guard preventing Eloquent use in the import execution path, including indirectly called helpers. Avoid a regex-only check that misses helper hydration. Keep normal post-import account/onboarding code outside this boundary.
- Use a small browser test for actual request sequencing, refresh/resume, stalled status, and rendered progress; follow `tests/Browser/AGENTS.md` signal-based waits. The installed browser test tooling is Pest 5 even though that file's heading still names v4; do not copy unrelated school-domain fixture guidance.

### Performance and compatibility acceptance

Run on both MySQL and MariaDB using supported application server versions and strict SQL settings. Exercise separate databases/servers and shared-database installations with different prefixes. Do not introduce source indexes or mutate source tables to make benchmarks pass.

Use 0, 10, 1,000, and 100,000-record inputs, including 100,000 posts in one story, many users requiring password hashing, large bodies, many form responses, and high recipient/author fan-out. Add a failure-heavy dataset to prove the error ledger and UI do not retain every failure in memory. Record fixture sizes and related-row counts, not just primary-row counts.

For browser mode, impose PHP's 128 MB limit and a 30-second HTTP timeout; run without a queue worker or scheduler. Measure full request wall time (including application boot/render), peak PHP memory, and actual visible update timestamps. Every request must meet the 25-second bound; verify the three-second target separately. Use production-equivalent hashing, not the test suite's reduced bcrypt cost, for performance measurements. Do not use frozen test clocks for wall-time measurements.

For queued mode, measure worker memory across repeated units, not only the first job. Stop and restart a worker, run two workers, delay dispatch, and leave the browser closed through completion. With the UI open, measure visible updates and waiting/stalled messages without requiring WebSockets or Redis.

Normal database fixture setup is distinct from testing Laravel schema migration files: follow the repository's prohibition on tests dedicated to those files. Run the narrowest changed behavior tests with `php artisan test --compact <file-or-filter>` after implementation changes, and run `vendor/bin/pint --dirty --format agent` for PHP edits. After affected feature tests pass, ask the user to run `php artisan test --compact` for the full suite. Rebuild frontend assets with Bun only if the implementation changes bundled assets.

### Release gates and remaining implementation risks

- Do not claim compliance with the hosting baseline until application bootstrap plus migration work actually fits within 128 MB. The entire request—not a helper in isolation—is the measurement boundary.
- Advisory-lock loss/reconnection, preparation interruption, and queue continuation delivery require real-process tests. A successful single-threaded feature test is insufficient.
- The requirement specifies Nova 2.7.13. Use that version as the supported contract and fixture source; later-version acceptance needs explicit compatibility evidence rather than inheriting the current `>=` check unexamined.
- Confirm private-message unread semantics and form field type compatibility before changing transformations. These are targeted review findings, not permission to redesign imported data.
- Large single-record payloads and complete form-definition publication can still challenge the memory/time limits after outer loops are bounded. Measure these cases and complete a bounded strategy before release; do not silently cap or drop valid content.
- Old partially completed imports may already contain inconsistent UUIDs or mappings. Keep automatic legacy-state repair separate from the new fresh-install import path.

The implementation is complete only when both execution modes meet the same data-preservation, serial execution, retry, reporting, and resource contracts, and the setup completion state remains correct after browser closure, worker restart, and cache expiry.
