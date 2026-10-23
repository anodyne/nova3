# Nova codebase audit and remediation backlog

Audit date: 2026-10-09 (America/New_York).

Checkout when this document was prepared: `dffa01a573efa49311bb324c982d9c81e56e7efa`.

Status: findings recorded; no remediation implemented by this audit.

## Purpose and execution authority

This document records the repository-wide audit and supplies implementation instructions for future agentic development. **Reading this document does not authorize implementation. Begin remediation only when the user requests specific findings, a batch, or the entire backlog.** Stable IDs correspond to the numbered findings in the original audit.

Example requests:

- “Implement AUD-001 and run its focused regression tests.”
- “Address AUD-003 and AUD-004 together.”
- “Implement the post-persistence batch: AUD-002, AUD-010, and AUD-011.”
- “Revalidate AUD-029 and propose dependency changes for approval.”

After a finding is requested, carry the authorized work through implementation and appropriate verification. Do not ask again for permission to perform ordinary work already within that scope. Ask only when unresolved product behavior, an applicable repository rule, or a change outside that scope requires a decision. Do not silently expand a selected finding into the entire backlog.

## Confirmed product requirements

These answers came directly from the owner during the audit. Preserve them unless the owner changes them:

1. Nova is not yet serving production users. Each game has an individual server installation administered by its game master.
2. Some public-facing functionality is unfinished or broken; other areas are expected to be near completion.
3. Anonymous visitors must not read draft/pending posts, hidden characters, or restricted/unpublished pages by knowing their URLs.
4. Reviewers may submit or edit only their own votes, using the currently authenticated identity.
5. An application may be attached to an existing email address without requiring sign-in or email verification. Do not change this deliberately permitted behavior as an incidental security fix.
6. A new applicant must be able to use the password entered on the join form after acceptance.
7. After application denial, retain an active account if it has active characters. Disable the account if it would have no active characters associated with it. The exact state transition must respect the existing account lifecycle; ask if a remaining distinction between hidden, inactive, and disabled affects user-visible behavior.

No numerical scale target, production infrastructure configuration, or production performance measurement was supplied. Do not invent one.

## Assessment and evidence limits

The audited state is not ready for production. The highest risks are unprotected setup operations, missing authorization and visibility checks, unsafe content/upload handling, and post-save coordination that acknowledges success before persistence completes.

The existing domain organization and substantial feature suite are useful foundations. A wholesale rewrite is not justified. Prefer consistent authorization boundaries, explicit public response contracts, transactional workflow ownership, and request-local editor context within the existing structure.

The review covered application domains, foundation/bootstrap code, installation and legacy import flows, database definitions, frontend integration, configuration, dependencies, and tests. It combined source tracing, route/schema inspection, existing tests, and harmless local probes. This is not a claim that every line or every configuration was dynamically exercised.

- Source-confirmed findings establish the described code path. They do not imply that a live exploit was executed.
- Conditional findings explicitly identify the driver, deployment option, concurrency, or input needed to trigger them.
- No destructive setup operation, production load test, or browser-based exploit was executed.
- Dependency advisory presence is distinct from demonstrated application exploitability.
- The complete test suite and full production database/runtime matrix were not run.

### Validation recorded during the audit

| Check | Recorded outcome |
| --- | --- |
| Selected feature tests, first run | 821 passed; 4 TODO; 1,710 assertions |
| Selected feature tests, second run | 611 passed; 10 TODO; 13 skipped; 2,247 assertions |
| Combined selected tests | 1,432 passed; 14 TODO; 13 skipped; 3,957 assertions |
| PHPStan level 7 | Passed |
| JavaScript bundle | Built successfully to a temporary file outside the repository |
| `composer audit --locked --format=json` | No reported advisories or abandoned packages |
| `bun audit --json` | 11 advisory entries across 7 packages |
| Scheduler inspection | Only the vendor ban-expiration task appeared |
| Reporting probe | One 100-word contribution joined to two logins produced 200 words |
| Markdown probe | An image element with an event-handler attribute survived rendering |
| JavaScript argument probe | A representative unquoted UUID expression failed parsing |
| Application changes | None; working tree was clean before this documentation was added |

The two focused test commands were:

```sh
php artisan test --compact tests/Feature/Auth tests/Feature/Posts tests/Feature/Foundation/VersionCheckTest.php tests/Feature/Account tests/Feature/Pages tests/Feature/PublicSite
php artisan test --compact tests/Feature/Applications tests/Feature/Characters tests/Feature/Forms tests/Feature/Users tests/Feature/Stories tests/Feature/Messages tests/Feature/Roles tests/Feature/Settings
```

These are historical results, not verification of future fixes. Do not rerun both broad groups automatically for a small change; select tests relevant to the implemented behavior.

## Agent implementation workflow

1. Read the current `AGENTS.md`, `.ai/rules/index.md`, all applicable path rules, and relevant domain skills. Search the rules for the subject being changed. This document does not override those instructions.
2. Inspect the working tree and preserve unrelated work. Re-read each requested finding's code and callers; paths and behavior may have changed since the audit. Record a corrected or superseded finding when evidence warrants it instead of implementing an obsolete recommendation.
3. Confirm installed package versions and consult version-matched Boost/package documentation before relying on framework behavior or APIs. Suggested implementations below describe required outcomes, not guessed APIs.
4. Trace both authorized and unauthorized entry points, including HTTP, Livewire actions, jobs, and alternate response formats. Identify related findings without silently implementing them outside the authorized scope.
5. Add meaningful regression coverage for the observed failure and the legitimate workflow. Use existing factories and conventions. Read `testing-best-practices` before writing tests and activate the relevant test/framework skills.
6. Implement the smallest cohesive correction. Keep Nova IDs as UUID strings; retain integer legacy IDs only at Nova 2 boundaries. Do not replace the domain architecture to address a local issue.
7. Follow the current database rules: migrations are forward-only; no model imports, cascading actions, or database defaults. Inspect schema with Boost before schema changes. Do not create or run tests whose purpose is testing migration files; verify those files through formatting/static checks and test application behavior where appropriate.
8. Use isolated test databases, fake storage/mail/HTTP, and disposable import fixtures. Do not reproduce destructive setup findings against a working installation. Do not send real notifications as a verification step.
9. Run the narrowest meaningful tests. For PHP edits, run `vendor/bin/pint --dirty --format agent`. Use Bun for JavaScript tooling and the scripts actually present in `package.json`. Broaden checks only when the change or new evidence warrants it.
10. Dependency changes require approval under the repository rules. First establish concrete proposed versions, compatibility implications, and verification scope; do not use a forced audit fix. No dependency change is authorized merely by this backlog.
11. Update the requested finding's status and append an execution record: code changes, commands/results, acceptance criteria met, and remaining limitations. Mark complete only after implementation and relevant verification. If verification is unavailable, say so and leave that part outstanding.
12. Report the outcome, relevant file links, tests, and remaining risk. After focused feature tests pass, ask the user to run the full `php artisan test --compact` suite as required by the repository instructions.

Use status values `Open`, `In progress`, `Implemented — verification pending`, `Complete`, `Blocked — needs decision`, or `Superseded — with evidence`. Do not mark a finding blocked merely because more investigation is needed.

## Priority and suggested sequencing

| Priority | Meaning |
| --- | --- |
| P0 | Block public exposure until corrected |
| P1 | Correct before production use of the affected feature |
| P2 | Important correctness, reliability, or maintainability work |
| P3 | Lower urgency; address as the feature is completed |

Suggested cohesive batches, to be executed only when requested:

| Batch | Findings | Reason |
| --- | --- | --- |
| Setup protection | AUD-001 | Prevent account compromise and database destruction first |
| Public response security | AUD-003, AUD-004; optionally AUD-031 | Visibility and serialization share endpoints; preview rendering is separate lower-priority work |
| Content and media security | AUD-005, AUD-006, AUD-018 | Server-side trust boundaries and preservation of existing media |
| Post persistence | AUD-002, AUD-010, AUD-011 | Authorization, save completion, and concurrency must agree |
| Application lifecycle | AUD-007, AUD-008, AUD-016, AUD-021 | Reviewer identity, applicant credentials, account state, and review integrity |
| UUID completion | AUD-009, AUD-012, AUD-020, AUD-027 | Correct identifiers at browser, import, database, and designer boundaries |
| Reporting | AUD-014, AUD-015 | Shared fixtures and database parity |
| Operations | AUD-013, AUD-022, AUD-023, AUD-024, AUD-025, AUD-026 | Failure isolation, scheduling, queues, and deployment configuration |
| Remaining quality | AUD-017, AUD-019, AUD-028, AUD-029, AUD-030 | Validation, bounded loading, dependency triage, and CI |

AUD-030 supports all batches, but individual fixes should receive their focused regression tests without waiting for a separate CI project. Batch membership does not create a requirement to implement every member when only one finding is requested.

## Findings and implementation instructions

### AUD-001 — P0 — Unprotected setup operations

Status: Open. Evidence: source tracing and runtime route inspection; destructive operations were not invoked.

**Code:** `nova/setup/routes.php`; `nova/setup/Livewire/UserAccess.php::setAccess`; `nova/setup/Livewire/InstallNova.php::install` and `runInstaller`; `nova/setup/Livewire/SetupAccount.php`; `nova/setup/Livewire/ConfigureDatabase.php`.

**Problem and impact:** Setup/install/migration endpoints lack an enforced authorization and installation-state boundary. `setAccess()` accepts a user ID, resets the password, and grants owner/admin roles. `runInstaller()` calls `migrate:fresh --force`. Installed-state checks hide UI but do not prevent action execution. These paths can compromise or destroy an installation; CSRF protection alone does not authorize administration.

**Implementation:** Enforce setup state and authorization at every sensitive action as well as routes. Close initial-install operations after completion. Use a server-controlled bootstrap credential or equivalent mechanism for first installation, and distinguish authenticated migration/update privileges. Trace Livewire follow-up requests rather than securing only the initial GET. Determine the intended first-install credential delivery mechanism before choosing one; the owner has not specified it.

**Acceptance and tests:** Anonymous and unauthorized users cannot reset credentials, grant roles, write database configuration, rerun installation, or invoke completed setup steps directly. Authorized first installation and migration still work. Test direct component calls and post-install requests with fake command execution/isolated state; never exercise a real database wipe to prove denial. Verify route middleware and action-level rejection.

### AUD-002 — P1 — Post record substitution and missing action authorization

Status: Open. Evidence: source-confirmed mutable identity and missing checks; no live cross-user exploit executed.

**Code:** `nova/src/Stories/Livewire/Concerns/InteractsWithPost.php`; `PostSummary.php`; `PostRatings.php`; `PostAuthors.php`; `PostPosition.php`; `PostDetails.php`; `PostPublish.php`; `nova/src/Stories/Policies/PostPolicy.php`.

**Problem and impact:** `postId` is public and unlocked. Several child actions resolve it and write without authorizing the resulting post. Publication similarly lacks sufficient authorization/validation at the action boundary. Authorization of the originally requested composer does not authorize a substituted record.

**Implementation:** Authorize each resolved target at mutation time, protect component identity, and enforce publication validation on the server. Audit all methods that modify position, participants, authors, ratings, summary, content, or status. Locking a property complements authorization; it does not replace checks of permissions revoked after mounting. Preserve legitimate author and administrator capabilities.

**Acceptance and tests:** An authorized writer can save their allowed post. Changing a component ID or modal argument cannot modify another post. Revoked access is rejected on the next write. Publication cannot bypass required fields or moderation. Assert unchanged database state after rejected requests. Coordinate with AUD-010/AUD-011 when those are also requested.

### AUD-003 — P1 — Public visibility is not enforced on detail/preview endpoints

Status: Open. Evidence: source-confirmed; privacy requirement explicitly confirmed by owner.

**Code:** `nova/src/PublicSite/Controllers/ShowStoryPostController.php`; `ShowCharacterBioController.php`; `nova/src/Pages/Controllers/PreviewBasicPageController.php`; `nova/routes/web.php`.

**Problem and impact:** Current-post lookup does not require publication, character detail does not reject hidden/pending states, and page preview bypasses the page's normal access middleware. Filtering lists or hiding links does not protect a known URL. Story and post route parameters are also not explicitly checked for membership here.

**Implementation:** Centralize the appropriate public visibility scopes/policies and use them for all relevant representations. Authorize page preview as an editorial action. Enforce story/post association. Trace route binding and theme/response filters so checks cannot be bypassed through an alternate path. Do not accidentally grant anonymous preview access while implementing AUD-031.

**Acceptance and tests:** Anonymous requests cannot obtain restricted or unpublished content through HTML or JSON; legitimate published content remains available. Cover draft/pending posts, hidden/pending characters, restricted/unpublished pages, authorized editorial previews, and mismatched story/post IDs. Choose consistent existing 403/404 conventions without revealing private content.

### AUD-004 — P1 — Implicit JSON responses disclose model attributes

Status: Open. Evidence: source-confirmed serialization path.

**Code:** `nova/foundation/Responses/Responsable.php::toResponse`; `nova/src/PublicSite/Controllers/ShowStoryPostController.php`; `nova/src/Users/Models/User.php::$hidden`; `nova/src/Pages/Models/Page.php`.

**Problem and impact:** `expectsJson()` returns the complete response data array. Public post data includes author models whose email/account attributes remain serializable, and page data includes draft blocks. Safe HTML templates do not constrain JSON serialization.

**Implementation:** Identify consumers of these JSON responses before changing the contract. Remove implicit JSON support where unused, or implement explicit allowlisted resources with representation-specific authorization. Audit all subclasses/response payloads using this shared base; adding a few global hidden fields alone is not a complete public response contract.

**Acceptance and tests:** Public JSON exposes only intended public fields, never author account details or unpublished page blocks. Exercise Accept headers and other supported JSON negotiation paths. Authorized consumers retain required behavior. Keep privacy assertions explicit even after AUD-003 is fixed.

### AUD-005 — P1 — Stored content reaches executable HTML

Status: Open. Evidence: source tracing plus an installed-library Markdown probe; no browser exploit executed.

**Code:** `nova/resources/views/pages/public-site/story-post.blade.php`; `nova/resources/views/pages/posts/show.blade.php`; `nova/resources/views/pages/discussions/livewire/message-history.blade.php`; post and discussion write actions.

**Problem and impact:** Post content/summary render unescaped. Discussion Markdown renders unescaped without a safe raw-HTML policy. An image event-handler attribute survived the local Markdown probe. A writer/message sender can supply content that reaches readers, including administrators, as active HTML.

**Implementation:** Define a shared server-side allowlist for supported rich-text markup and safe Markdown rendering. Trace all rendering contexts, including administrative pages and application discussions. Account for previously stored content: cleaning only new writes leaves old unsafe content renderable. Preserve supported formatting and links. If the required sanitizer introduces a dependency, prepare the proposal and obtain dependency approval first.

**Acceptance and tests:** Event-handler attributes, unsafe URL schemes, active SVG, and malformed markup cannot execute when rendered. Supported formatting still works. Cover both content and summary, Markdown and rich text, new writes and existing stored content. A client editor must not be the security boundary.

### AUD-006 — P1 — Upload content and filesystem provenance are not enforced

Status: Open. Evidence: source-confirmed; hosting impact depends on normal public-file serving. No arbitrary-code-execution claim is made.

**Code:** `nova/src/Media/Livewire/AvatarEditor.php`; `UploadImage.php`; `nova/src/Users/Livewire/MyAccountForm.php`; `nova/src/Users/Actions/UploadUserAvatar.php`; `nova/src/Departments/Requests/StoreDepartmentRequest.php`; `nova/src/Media/Actions/UploadImage.php`; media collection definitions.

**Problem and impact:** The final cropped upload is stored directly on the public disk without image validation. Other paths accept unsanitized SVG. Client-controlled path strings reach local-file imports without proof of upload ownership or canonical containment. MIME restrictions constrain accepted files but do not prove the file belongs to the current user; another readable accepted image could be imported or moved.

**Implementation:** Validate the final file at the server boundary; keep intermediate files private. Reject SVG unless there is an explicit safe sanitization strategy. Replace arbitrary path input with server-issued, user-scoped upload references. Resolve canonical paths, enforce containment/ownership, and handle expired or reused references. Trace all consumers of upload-ready events and `image_temp_path`, not only the first UI component. Coordinate media preservation with AUD-018.

**Acceptance and tests:** Non-images and active content are rejected before public storage. Traversal, absolute paths, another user's upload, expired references, and duplicate consumption cannot import unrelated files. Valid image uploads still work. Use fake disks and owned fixtures; verify rejected input leaves original files/media unchanged.

### AUD-007 — P1 — Review identity can be supplied separately from authentication

Status: Open. Evidence: source-confirmed; owner explicitly prohibited editing another reviewer's vote.

**Code:** `nova/src/Applications/Livewire/ApplicationReviewModal.php::mount`, `owner`, and `save`; `ApplicationReviewForm.php`.

**Problem and impact:** Authorization checks the signed-in reviewer's ability to vote while an optional user argument selects the review and form-submission owner. An initially supplied identity remains untrusted even if subsequently locked.

**Implementation:** Derive the owner exclusively from the authenticated user. Resolve the review through that user and application, and recheck permission/ownership when saving. Remove or reject the alternate identity parameter and update modal callers. Preserve administrative decision-making as a separate capability, not impersonation of a reviewer.

**Acceptance and tests:** Reviewer A cannot open, overwrite, or submit reviewer B's vote or custom responses, including by direct modal arguments. Reviewer A can edit their own permitted review. Permission revocation after opening is enforced. Rejected requests leave both reviewers' records unchanged.

### AUD-008 — P1 — Applicant password is discarded

Status: Open. Evidence: source-confirmed DTO/data flow; expected password behavior confirmed by owner.

**Code:** `nova/src/Applications/Actions/CreateApplicationFromJoinFormManager.php::findOrCreateUser`; `nova/src/Users/Data/UserData.php`; `nova/src/Users/Actions/CreateUser.php`; `nova/src/PublicSite/Requests/StoreApplicationRequest.php`; `nova/src/Users/Providers/UserServiceProvider.php`.

**Problem and impact:** The join form requires a password, but the user DTO lacks it and strips extra parameters. The creation path stores no chosen password, and the administrative password-generation listener belongs to a different event. Accepted applicants cannot sign in with their submitted credentials.

**Implementation:** Create an explicit validated applicant-creation contract that preserves the password through the established hashing path. Do not broaden unrelated administrative DTOs or mass assignment without checking their callers. Preserve the intentional existing-email attachment behavior: a new application must not reset an existing user's password using the newly submitted value.

**Acceptance and tests:** A newly accepted applicant authenticates with the chosen password, and the stored value is hashed. Invalid passwords receive validation errors. Existing-user application attachment remains allowed without verification and does not change that account's credentials. Tests must exercise authentication, not just user-row existence.

### AUD-009 — P1 — UUIDs are emitted as JavaScript expressions

Status: Open. Evidence: source occurrences plus a representative JavaScript parse failure.

**Code:** `nova/resources/views/pages/applications/livewire/review.blade.php`; `nova/resources/views/pages/discussions/livewire/message-history.blade.php`; related character, role, reviewer, user, and post component views.

**Problem and impact:** Expressions interpolate UUID values without string serialization, producing invalid JavaScript or subtraction expressions. Important controls fail before their tested PHP actions execute.

**Implementation:** Search all PHP-to-JavaScript boundaries for directly interpolated IDs and structured arguments. Use the framework's context-appropriate JSON/JavaScript serializer, such as `@js` or `Js::from`, after checking installed behavior. Preserve UUIDs as strings. Do not use a blanket text replacement that mishandles HTML quoting or null values.

**Acceptance and tests:** Review, reply, author/participant, character association, and role/reviewer controls send the exact UUID and execute successfully. Include IDs starting with numeric and alphabetic characters, null where supported, and multiple structured arguments. Add browser interaction coverage; direct PHP method calls cannot verify this defect.

### AUD-010 — P1 — Post save completion precedes persistence

Status: Open. Evidence: source-confirmed ordering defect; actual browser data-loss frequency was not measured.

**Code:** `nova/src/Stories/Livewire/PostComposer.php::save`, `saveAndFinish`, `openForPublishing`, and `checkAllSaved`; child post components.

**Problem and impact:** Saving dispatches separate child events, clears dirty state immediately, and can unlock/redirect or open publication before child writes complete. A child failure can leave partial persistence behind a success message. The completion counter is not the gate for finishing the workflow.

**Implementation:** Prefer one authorized transactional operation for the complete post draft, using existing domain actions where appropriate. Define completion as all required data successfully persisted. Unlock, notify, clear dirty state, navigate, or publish only afterward. If independent requests are retained, use explicit operation identity, completion, and failure handling rather than a shared uncorrelated counter. Account for AUD-002/AUD-011 without silently enlarging scope.

**Acceptance and tests:** All edited fields persist before success/navigation. Failure in one required part prevents a false success and preserves recoverable unsaved input. Publishing uses the successfully saved revision. Test delayed/failed child work or the replacement aggregate transaction and a real browser save-and-finish journey. Verify duplicate completion events cannot finish the wrong operation.

### AUD-011 — P1 — Editing locks do not prevent stale overwrites

Status: Open. Evidence: source-confirmed non-atomic lock acquisition and missing revision check; concurrency requires overlapping/stale requests.

**Code:** `nova/src/Stories/Actions/LockPost.php`; `SavePostDetails.php`; `nova/src/Stories/Models/Post.php::lock`; `nova/src/Stories/Livewire/Concerns/InteractsWithPostLocks.php`.

**Problem and impact:** Lock acquisition reads then writes separately. Saves take a database row lock but do not establish that the editor owns the application lock or started from the latest revision. Serializing stale writes still loses content. `checkLock()` also dereferences nullable `lastUpdate` in its locked branch.

**Implementation:** Acquire the application lock atomically, enforce ownership during writes, and detect stale document revisions. Return an actionable conflict without dropping the user's unsaved text. Handle expired locks, renewal, release, and null update timestamps explicitly. Preserve the intended single-author behavior and existing authorized override rules; ask if override semantics are unspecified.

**Acceptance and tests:** Only one competing editor acquires the applicable lock. A stale tab cannot overwrite a newer revision. Another user's lock cannot be renewed/released through ordinary editing. Expiry, save failure, and polling before any edit are handled predictably. Use meaningful competing-request/revision tests rather than merely asserting the lock method was called.

### AUD-012 — P1 — Legacy imports require integer destination IDs

Status: Open. Evidence: source-confirmed type mismatch in synchronous and job signatures.

**Code:** `nova/setup/Actions/Migration/MigratePost.php`; `MigratePersonalLog.php`; `nova/setup/Livewire/Migrations/MigratePosts.php`; `MigratePersonalLogs.php`.

**Problem and impact:** Import actions require integer post-type IDs while callers supply UUID IDs from Nova 3 models. Established-game imports can fail after earlier steps have already completed.

**Implementation:** Keep legacy source IDs as integers only where they represent Nova 2 records. Use string UUIDs for destination IDs throughout action arguments, maps, DTOs, and queued serialization. Trace both immediate and batched call chains and search adjacent imports for the same boundary error. These are application import actions, not schema migration files.

**Acceptance and tests:** Representative legacy posts and personal logs import with correct destination types, stories, and users through supported execution modes. Integer legacy IDs remain distinct from UUID destination IDs. Use disposable import fixtures and focused application tests; do not use an actual game database or add tests for schema migration files.

### AUD-013 — P1 — Page availability depends on upstream version services

Status: Open. Evidence: source tracing and installed cache implementation inspection; outage behavior is conditional on cache misses/upstream failures.

**Code:** `nova/foundation/Http/Middleware/CheckNovaVersion.php`; `nova/bootstrap/app.php`; related addon/theme version middleware.

**Problem and impact:** Web middleware performs external requests on cache misses without a bounded application-specific failure strategy or robust response validation. A null “no next version” value is treated as a miss by the installed `Cache::flexible()`, permitting repeated requests. Upstream failures can delay or fail ordinary pages.

**Implementation:** Decouple refresh work from ordinary rendering, preserve the last known successful data, bound network time, validate status/body shape, and cache absence explicitly with a non-null representation. Define cold-start behavior that lets Nova remain usable. If scheduling is used, ensure the active scheduler registration is correct rather than relying on the obsolete kernel in AUD-023.

**Acceptance and tests:** Cold and warm pages remain usable during connection failures, timeouts, non-success responses, and malformed payloads. “No next version” is cached and does not fetch on every request. Valid updates still appear after refresh. Use configured endpoint URLs, HTTP fakes, and stray-request prevention under repository test rules.

### AUD-014 — P2 — Activity joins multiply word totals

Status: Open. Evidence: source-confirmed join structure and read-only SQL demonstration.

**Code:** `nova/src/Reporting/Repositories/MySQLReportingRepository.php::getActivityQuery`; `PostgresReportingRepository.php::getActivityQuery`.

**Problem and impact:** Status history, logins, and post-author rows are joined before aggregation. Each one-to-many relation multiplies rows from the others. A single 100-word contribution joined to two logins produced a 200-word result in the audit probe. Participation decisions based on these totals are unreliable.

**Implementation:** Aggregate each source independently at the intended user/reporting-period grain, then join those aggregates. Preserve existing post-type and publication/timeframe rules. Do not replace the sum with `SUM(DISTINCT word_count)`, which incorrectly merges separate equal-sized contributions. Inspect execution plans after correcting semantics if query performance remains a concern.

**Acceptance and tests:** Adding logins or additional qualifying status intervals cannot increase a fixed contribution's word total. Two separate 100-word contributions count as 200, not 100. Cover zero activity, multiple authors/posts, out-of-period logins, and boundary dates. Use the same expected results for supported MySQL/PostgreSQL implementations; record any backend not locally exercised.

### AUD-015 — P2 — Historical statistics count intervals and differ by database

Status: Open. Evidence: source-confirmed aggregate and binding differences; PostgreSQL parity was not dynamically tested during the audit.

**Code:** `nova/src/Reporting/Repositories/MySQLReportingRepository.php::getUserStatsQuery` and `getCharacterStatsQuery`; corresponding methods in `PostgresReportingRepository.php`.

**Problem and impact:** Lifetime `COUNT(*)` after joining history counts intervals rather than unique users/characters. PostgreSQL user-stat date bindings reverse the intended overlap endpoints compared with MySQL. Reactivation can inflate totals and identical game data can yield backend-dependent results.

**Implementation:** Define the metric grain explicitly and count distinct entities for entity totals. Share interval-overlap semantics and parameter ordering across database implementations while retaining necessary dialect differences. Do not infer new meanings for status categories; ask if a report label and intended business definition conflict.

**Acceptance and tests:** One entity with multiple history periods contributes one lifetime entity. Mid-period starts, mid-period ends, open-ended periods, exact boundaries, and disjoint periods produce the intended counts. MySQL and PostgreSQL return matching results for a shared behavioral fixture. Coordinate fixtures with AUD-014 if both findings are requested.

### AUD-016 — P2 — Application denial omits the active-character account rule

Status: Open. Evidence: source-confirmed with owner clarification; includes a correction to an intermediate audit hypothesis.

**Code:** `nova/src/Applications/Actions/DenyApplicationManager.php`; `nova/src/Users/Actions/HideUser.php`; `nova/src/Users/Models/States/Status/UserStatus.php`; relevant character state transitions.

**Problem and impact:** Denial always calls `HideUser`, but active-to-hidden is not an allowed transition, so that call does nothing for active accounts. The confirmed defect is not automatic hiding of every active applicant: it is failure to evaluate remaining active characters and disable an active account when none remain.

**Implementation:** Evaluate the user's active-character associations after the denied application's character is processed. Keep the account active when any active character remains; otherwise perform the appropriate disabling transition. Preserve pending-user handling unless it conflicts with the confirmed requirement. Clarify unresolved distinctions between hidden/inactive/disabled before changing those semantics.

**Acceptance and tests:** Denial leaves an existing user active when another active character remains and disables the account when none remain. Cover zero, one, and multiple active characters, shared character associations, and pending applicants where supported. Verify legitimate remaining characters and roles are not inadvertently removed. Existing-email attachment without verification remains permitted.

### AUD-017 — P2 — Account validation permits weak passwords and duplicate emails

Status: Open. Evidence: source-confirmed rules and unique database email constraint.

**Code:** `nova/src/Users/Livewire/MyAccountForm.php::rules` and `save`; existing authentication password rules; `nova/database/migrations/2026_03_00_000000_create_users_table.php` as schema evidence.

**Problem and impact:** A new password has only a `sometimes` rule; the form does not enforce the application's meaningful password requirements. Email syntax is validated but uniqueness is not, so selecting an existing email can yield a database exception rather than a field error.

**Implementation:** Reuse the established password policy for account editing and enforce email uniqueness excluding the current user. Add appropriate field lengths and preserve current-password/confirmation protections. Do not invent an email-verification workflow as part of this task; inspect the current product contract before changing that behavior.

**Acceptance and tests:** Weak passwords fail, valid password changes succeed, and absent password changes preserve the existing hash. Keeping one's current email succeeds; another account's email produces a validation error without partial updates. Oversized input is handled as validation failure. Coordinate password policy with AUD-008 if both are requested.

### AUD-018 — P2 — Profile saves and failed replacement delete existing media

Status: Open. Evidence: source-confirmed control flow; no real media was deleted during the audit.

**Code:** `nova/src/Users/Livewire/MyAccountForm.php::save`; `nova/src/Users/Actions/UploadUserAvatar.php`; `nova/src/Media/Actions/UploadImage.php::handleImageReplacement`.

**Problem and impact:** No new crop becomes a null path, which `UploadUserAvatar` interprets as removal, so unrelated profile edits can delete an avatar. Generic replacement clears existing media before successfully adding the new file. Database rollback does not restore deleted files.

**Implementation:** Represent unchanged/remove/replace as distinct intents, reusing existing media-action conventions. Validate and stage a replacement before deleting the original, then finalize and clean up only after successful persistence. Account for Media Library single-file behavior rather than assuming database transactions make filesystem operations reversible. Coordinate path validation with AUD-006.

**Acceptance and tests:** Editing profile text preserves an existing avatar. Explicit removal deletes it. Valid replacement succeeds. Missing, rejected, or failed replacement leaves the original media and file usable. Use fake storage plus real application media behavior where practical; assert file preservation, not just database rows.

### AUD-019 — P2 — Dynamic form fields are not scoped and fully validated

Status: Open. Evidence: source-confirmed lookup/validation behavior.

**Code:** `nova/src/Forms/Actions/SyncFormSubmissionResponses.php`; `nova/src/Forms/Models/Form.php::validationRules`; `nova/src/Forms/Livewire/DynamicForm.php`; `nova/src/Applications/Livewire/ApplicationReviewModal.php`.

**Problem and impact:** Submitted UIDs are resolved globally rather than against the submission's form. Unknown fields are dereferenced, while another form's known UID can be accepted. Generated rules mainly require presence and omit type/option validation. Custom review values are persisted without consistently applying those generated rules.

**Implementation:** Derive the accepted field set from the correct published schema and validate keys, field types, lengths/ranges, and allowed options before persistence. Reject unknown or foreign fields through controlled validation responses. Use the same contract across dynamic forms, join/application data, and reviews. Define how in-progress submissions handle schema publication changes if existing behavior does not answer that question.

**Acceptance and tests:** Foreign/unknown UIDs, invalid option values, malformed numeric/date/email values, and missing required review responses cannot be saved. Optional supported values remain valid. Rejection does not partially rewrite responses. A field from an unrelated form never becomes associated with the submission.

### AUD-020 — P2 — Database sessions use an integer user reference

Status: Open. Evidence: migration and schema inspection. Conditional: affects the database session driver; the file default avoids this path.

**Code:** `nova/database/migrations/2026_01_03_000000_create_sessions_table.php`; `nova/config/session.php`; UUID user schema.

**Problem and impact:** Session `user_id` is an integer column while user identifiers are UUIDs. Authenticated session persistence becomes incompatible when the database driver is selected.

**Implementation:** Use a forward-only correction with the appropriate explicit UUID reference and current repository constraint rules. Inspect supported engines and existing session data before choosing conversion/cleanup behavior. Do not silently truncate sessions or change the default driver as a workaround. Check intended session behavior when users are deleted before specifying referential behavior.

**Acceptance and tests:** An application request can authenticate, persist, reload, and invalidate a session with a UUID user under the database driver. Anonymous sessions still work. Follow the rule against migration-file tests: format/static-check the migration and test application session behavior against an isolated prepared schema, not the migration itself.

### AUD-021 — P2 — One review per user/application is not a database invariant

Status: Open. Evidence: schema and application assumptions; existing duplicate rows were not demonstrated.

**Code:** `nova/database/migrations/2026_06_00_000000_create_applications_table.php`; `nova/src/Applications/Actions/CreateApplicationManager.php`; reviewer management and review lookup paths.

**Problem and impact:** `(application_id, user_id)` has an ordinary index, while callers assume a single review for that pair. Duplicate assignment or concurrent synchronization can create ambiguity and distorted review counts.

**Implementation:** Add the appropriate unique invariant and make assignment/synchronization idempotent under retries and concurrency. Inspect for existing duplicates before adding the constraint. If conflicting votes exist, ask for a retention decision rather than silently discarding one. Inspect adjacent associations only for documented invariants, not blanket uniqueness assumptions.

**Acceptance and tests:** Repeated or overlapping reviewer assignment results in one logical review per user/application, preserving its vote and responses. Application behavior handles uniqueness conflicts appropriately. Existing valid applications remain usable. Follow forward-only migration rules and do not add automated migration-file tests.

### AUD-022 — P2 — Side effects can precede transaction commit

Status: Open. Evidence: source-confirmed transaction/dispatch ordering. Failure mode differs between synchronous and external queue drivers.

**Code:** `nova/src/Applications/Actions/CreateApplicationManager.php`; `AcceptApplicationManager.php`; other transactional notification workflows; `nova/foundation/Notifications/PreferenceBasedNotification.php`; `nova/src/Users/Listeners/GeneratePassword.php`; `nova/config/queue.php`.

**Problem and impact:** Notifications/listeners run or are dispatched inside transactions while asynchronous connections have `after_commit` disabled. External workers may see missing/uncommitted records. Synchronous email can announce a change that later rolls back.

**Implementation:** Move irreversible side effects after successful commit through the installed framework's supported mechanism. Review nested transactions and event/listener dispatch as well as explicit jobs. Make retries idempotent where duplicate side effects matter. Choose whether to apply per-job or connection-wide policy after inspecting all affected consumers; do not blindly toggle global behavior.

**Acceptance and tests:** Rollback prevents dispatch/delivery, successful commit produces the intended notification once for the normal path, and a worker sees committed records. Cover nested transactions where used and representative synchronous/external-queue behavior with fakes/isolated workers. Never send real email to verify this finding.

### AUD-023 — P2 — Intended cleanup tasks are absent from the active scheduler

Status: Open. Evidence: runtime `schedule:list` showed only vendor ban expiration, plus source inspection.

**Code:** `nova/foundation/Console/Kernel.php`; `nova/bootstrap/app.php`; `nova/routes/console.php`; `nova/src/Stories/Actions/PruneAbandonedPosts.php`; `ReleaseExpiredPostLocks.php`.

**Problem and impact:** The custom kernel containing schedules is not the kernel registered by current bootstrap. Its post-cleanup entries also pass action classes to `command()` although they are not console commands. Correct host cron setup therefore does not run intended Nova cleanup. Expired locks can be logically expired while their metadata remains; this finding does not claim permanent lockout.

**Implementation:** Register intended tasks through the active scheduling configuration and invoke actions as supported callbacks/jobs or real commands. Reconcile vendor ban scheduling to avoid redundant tasks. Verify the intended definition of an abandoned post before enabling destructive cleanup, and preserve unfinished user work. Restoring the old kernel binding alone is insufficient.

**Acceptance and tests:** `php artisan schedule:list` shows each intended task once with the correct cadence. Targeted application tests verify stale metadata cleanup and preservation of active work. Do not run destructive cleanup against the user's real data to validate registration. Document actual host scheduler requirements only as part of an authorized documentation change.

### AUD-024 — P2 — Public GET performs external synchronization

Status: Open. Evidence: runtime route inspection showed only `SubstituteBindings` on `api/sync-external-content`.

**Code:** `nova/routes/api.php`; `nova/foundation/Controllers/Api/SyncExternalContentController.php`; `nova/foundation/Models/ExternalContent.php`; `ExternalChangelog.php`.

**Problem and impact:** Anonymous callers can repeatedly initiate external fetches and database/cache updates. A state-changing GET can also be triggered by link-following clients. Defining a rate limiter elsewhere does not apply it to this route.

**Implementation:** Identify whether the caller is an administrator, a trusted external service, or obsolete code. Use an authorized POST or appropriately authenticated/signed integration endpoint, apply throttling, and deduplicate background execution. Ask for the caller contract if repository evidence is insufficient; do not break an intended integration by guessing.

**Acceptance and tests:** Anonymous/unauthorized calls cannot trigger synchronization; GET no longer mutates state. Authorized requests work, excessive requests are limited, and overlapping refreshes do not create an unbounded job stream. Failure preserves usable previous content. Use HTTP fakes and inspect effective route middleware.

### AUD-025 — P2 — Editable page routing conflicts with route cache and hides failures

Status: Open. Evidence: source-confirmed lifecycle. Stale routes require route caching; bootstrap dependency applies without it.

**Code:** `nova/routes/web.php`; `nova/src/Pages/Actions/RecachePages.php`; `BustPagesCache.php`; page update actions and route lookup helpers.

**Problem and impact:** Routes are compiled from database-backed Page records, but page cache invalidation does not regenerate Laravel's route collection. Cached URLs/middleware can outlive edits. Without route cache, route registration depends on database/cache access. A broad `catch (Throwable)` silently substitutes a welcome route, concealing failures.

**Implementation:** Prefer a stable resolver that reads current page routing/access metadata at request time, or establish an explicit reliable route-regeneration lifecycle. Inspect both basic and advanced pages, reserved routes, middleware, and supported route verbs. Preserve legitimate pre-install fallback while reporting unexpected failures. Ask which production caching modes must be supported if existing deployment contracts are inconclusive.

**Acceptance and tests:** Supported cached/uncached deployments reflect URL, status, and access-rule changes according to the documented lifecycle. Old URLs do not bypass new restrictions. Unexpected database/cache errors are observable, while first-install behavior remains valid. Use the repository's cache-aware isolated test bootstrap; do not alter the user's running route cache during tests.

### AUD-026 — P2 — Environment settings can report success while remaining ineffective

Status: Open. Evidence: source-confirmed. Cached configuration, unwritable files, and long-lived workers are relevant conditions.

**Code:** `nova/src/Settings/Actions/UpdateEmail.php`; `UpdateEnvironment.php`; corresponding Livewire forms; `nova/foundation/EnvWriter.php`.

**Problem and impact:** Writing `.env` does not update cached configuration or already-running workers. Unwritable environment files can cause the action to return without signaling failure. Administrators can believe mail/environment settings changed when old values remain active.

**Implementation:** Define the lifecycle for runtime-editable settings versus deployment configuration. Surface write failures, and report whether a change is applied or pending a required reload. Reconcile database settings, file writes, configuration caching, and workers without claiming a database transaction makes filesystem changes atomic. Keep credentials out of logs and validation output.

**Acceptance and tests:** Unwritable/failed writes produce a clear failure and no false success. Valid changes take effect under each supported cached/uncached mode or explicitly report the remaining reload step. Test worker behavior where supported. Use temporary environment files and restore configuration; never overwrite local mail credentials in verification.

### AUD-027 — P2 — Page designer stores shared context and truncates UUIDs

Status: Open. Evidence: source-confirmed global key and integer cast.

**Code:** `nova/src/Pages/Livewire/PageDesigner.php::mount`; `nova/src/Pages/Blocks/Block.php::getPageDesignerPage`; block upload directory consumers.

**Problem and impact:** One global cache key holds the current editor's page. Tabs/users overwrite that value. Casting its UUID to an integer also produces incorrect/colliding directory names, independently of concurrency.

**Implementation:** Pass the page identity through the component/schema's record context as a UUID string. Remove reliance on shared persistent editor context from all consumers. Inspect existing stored media references before changing directory layout; do not move or delete existing files without a deliberate compatibility strategy.

**Acceptance and tests:** Two concurrent designer instances for different pages retain distinct correct upload contexts. UUIDs remain intact end to end. Existing media still renders. Test isolation between instances and the generated storage paths rather than relying only on a single-user happy path.

### AUD-028 — P2 — Message history fetches the entire conversation

Status: Open. Evidence: source-confirmed unbounded eager loading; no production latency or memory benchmark was recorded.

**Code:** `nova/src/Discussions/Livewire/MessageHistory.php::discussion`, `latestMessage`, and `remainingMessages`; `nova/resources/views/pages/discussions/livewire/message-history.blade.php`.

**Problem and impact:** All messages are loaded before the UI offers older-message loading, then sliced in PHP. Query data and memory grow with total history rather than the visible page. Long-lived games encounter this even with small membership.

**Implementation:** Load a bounded recent page and retrieve older pages using stable cursor ordering with a tie-breaker. Eager-load only relationships required for the visible page and preserve discussion authorization/read-state behavior. Verify ordering explicitly rather than relying on incidental database order.

**Acceptance and tests:** Initial retrieval is bounded independently of total conversation length. Older pages have no gaps/duplicates for equal timestamps, and new messages do not corrupt pagination. Participants, read state, and authorization remain correct. Record query/result-size or memory evidence with a representative large fixture; do not invent performance targets.

### AUD-029 — P2 — JavaScript dependency advisories need triage

Status: Open. Evidence: audit-time advisory results; application exploitability is not established for every package.

**Code:** `package.json`; `bun.lock`; frontend imports and build/test tooling.

**Problem and impact:** `bun audit` reported 11 advisory entries across 7 packages: `@tiptap/core`, `braces`, `deepmerge-ts`, `extract-zip`, `postcss-selector-parser`, `qs`, and `uuid`. Composer reported no advisories. Development tooling and browser runtime have different exposure. Tiptap's audited installed version fell within GHSA-cp6q-959q-f8rh, whose preconditions require examining untrusted attribute handling.

**Implementation:** Rerun current audits; identify dependency paths, runtime reachability, patched versions, and compatibility requirements. Separate confirmed exploitable usage from advisory presence. Prepare a concrete dependency proposal for approval under repository rules before changing dependencies. Use Bun, preserve the lockfile, and avoid forced major upgrades. A documented mitigation or non-applicability decision requires evidence, not a blanket ignore.

**Acceptance and tests:** Each current advisory has a recorded resolution, approved mitigation, or evidence-backed applicability decision. Approved upgrades pass affected editor/browser/build tests and produce a consistent lockfile. Capture audit date and remaining advisories because the database changes over time. Do not represent audit silence as proof that application-level XSS is fixed.

### AUD-030 — P2 — Tests and CI miss critical execution boundaries

Status: Open. Evidence: CI/test inventory and concrete defects that coexist with passing focused tests.

**Code:** `.github/workflows/ci.yml`; `.github/workflows/code-style.yml`; `phpunit.xml`; `tests/Browser`; selected skipped/TODO media and settings tests.

**Problem and impact:** The useful PHP/database matrix lacks frontend builds, implemented browser journeys, PHPStan, and dependency auditing. Direct component tests miss invalid rendered JavaScript. Array sessions and synchronous queues cannot expose every real-driver issue. Some media/settings behavior remains untested.

**Implementation:** Add a small high-value browser suite for join/accept/login, reviewing, post save/publish, and media changes. Add negative authorization/privacy cases and shared reporting fixtures in the relevant fixes. Integrate static analysis, actual frontend build scripts, and dependency-audit reporting/gating with an explicit handling policy. Use a small representative driver matrix where it adds coverage; avoid multiplying every test across every infrastructure option. Inspect existing licensed dependency and secret requirements when changing CI.

**Acceptance and tests:** CI exercises actual browser clicks and detects unquoted UUID arguments. It catches unauthorized record substitution, private JSON exposure, stale save conflicts, and report aggregation errors through focused tests. Build/static-analysis checks run using installed versions. Remaining skips/TODOs are explained rather than silently counted as coverage. Demonstrate new gates on the relevant changes; do not add tests that merely mirror implementation.

### AUD-031 — P3 — Preview uses published blocks instead of draft blocks

Status: Open. Evidence: source-confirmed renderer selection; public site is acknowledged as unfinished.

**Code:** `nova/resources/views/pages/pages/basic-page-preview.blade.php`; `nova/src/Pages/Models/Page.php::renderedBlockContent` and `generateBlockContent`; `nova/src/Pages/Controllers/PreviewBasicPageController.php`.

**Problem and impact:** Preview invokes the normal renderer, which reads `published_blocks`. Editors cannot reliably inspect draft changes before publication. This functional issue is lower priority than preview access control.

**Implementation:** Add an explicit authorized draft-rendering context while reusing safe block rendering. Do not change the public renderer to read draft blocks. Implement alongside or after AUD-003's preview authorization if the existing preview remains public; do not expose additional draft content while fixing preview functionality.

**Acceptance and tests:** Authorized preview displays current draft edits, the public page continues to show the previous published version, and publication promotes the draft as intended. Anonymous preview requests remain denied. Cover a never-published page and a published page with later draft edits.

## Completion record

No findings have been implemented as part of preparing this document. When requested work is finished, append one record per finding or cohesive batch and update each affected status above.

```text
Requested scope:
Finding IDs:
Date:
Commit or changed paths:
Observed behavior before the change:
Implementation and important decisions:
Regression coverage:
Commands and exact outcomes:
Acceptance criteria met:
Remaining verification or limitations:
Follow-up decision needed, if any:
Final status:
```

Do not copy historical audit test results into a completion record as if they verified the fix. If a finding is superseded or cannot be reproduced in newer code, record the evidence and relevant code change instead of marking it fixed without explanation.

## Reference material

- [Livewire 4 security: action parameters and public properties](https://livewire.laravel.com/docs/4.x/security)
- [Laravel 13 queues and database transactions](https://laravel.com/docs/13.x/queues#jobs-and-database-transactions)
- [Laravel 13 route caching](https://laravel.com/docs/13.x/routing#route-caching)
- [Tiptap advisory GHSA-cp6q-959q-f8rh](https://github.com/advisories/GHSA-cp6q-959q-f8rh)

Consult installed-version documentation again when implementing. These links record audit context; they do not pin future dependencies or replace local rules.
