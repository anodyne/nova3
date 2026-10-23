# Settings audit

Date: 2026-10-22. Scope: `nova/src/Settings/`, recursively.

Settings uses Bag casts well, but several input and modal boundaries are inconsistent with its authorized controller paths.

## Coverage and structure

69 source files; 69 PHP files; 3,319 PHP lines. Inventory and static analysis cover this directory; manual review focuses on the workflows and boundaries cited below. This is a source audit, not a penetration test or load test. See [method and verification](README.md) and [full inventory](inventory.md).

Largest files (size is a review signal, not a defect):

- `nova/src/Settings/Livewire/ThemeBuilder.php`: 297 lines.
- `nova/src/Settings/Livewire/NotificationTypesList.php`: 193 lines.
- `nova/src/Settings/Livewire/EmailSettingsForm.php`: 119 lines.

## Findings

### SETTINGS-01 [P1] ThemeBuilder saves global settings without authorization

Evidence: [nova/src/Settings/Livewire/ThemeBuilder.php:39](../../nova/src/Settings/Livewire/ThemeBuilder.php#L39); [nova/src/Settings/Controllers/AppearanceSettingsController.php:30](../../nova/src/Settings/Controllers/AppearanceSettingsController.php#L30).

The independently registered slide-over writes global appearance settings without a policy call in mount or save. Its base class has no authorization hook. The corresponding controller does authorize update, so the modal bypasses that local boundary. The admin layout mounts elegantly/livewire-modal 2.1.0; its public components state renders the chosen registered component and props. That host supplies no component-specific settings permission check. A browser-level reproduction remains outstanding.

**Recommendation / cost:** Authorize settings update in mount and save; validate color membership and call a typed settings action. Small.

**Regression check:** Open the modal as an ordinary authenticated user and call save; revoke permission after opening and retry.

### SETTINGS-02 [P2] General settings controllers rely on Bag construction without input validation

Evidence: [nova/src/Settings/Controllers/GeneralSettingsController.php:33](../../nova/src/Settings/Controllers/GeneralSettingsController.php#L33); [nova/src/Settings/Controllers/AppearanceSettingsController.php:38](../../nova/src/Settings/Controllers/AppearanceSettingsController.php#L38); [nova/src/Settings/Livewire/PostingActivitySettingsForm.php:47](../../nova/src/Settings/Livewire/PostingActivitySettingsForm.php#L47).

Several controllers accept generic Request and construct Bags with no explicit validation. Bag shape/casting does not express constraints such as valid active themes, bounded numeric requirements, positive rolling days, or URL syntax. Posting activity allows negative requirements and unconstrained rollingDays.

**Recommendation / cost:** Add focused FormRequests or validated input Bags and a named appearance/application settings orchestrator. Keep controllers as traffic cops. Small to medium.

**Regression check:** Submit unknown themes, missing names, negative requirements, invalid rolling days and malformed URLs; require validation errors.

### SETTINGS-03 [P2] Environment and mail updates silently succeed when the file is unwritable

Evidence: [nova/src/Settings/Actions/UpdateEmail.php:20](../../nova/src/Settings/Actions/UpdateEmail.php#L20); [nova/src/Settings/Actions/UpdateEnvironment.php:18](../../nova/src/Settings/Actions/UpdateEnvironment.php#L18).

Both actions skip all writes when .env is unwritable or absent, then return normally. Callers show success. Email updates can persist database settings while infrastructure configuration remains unchanged.

**Recommendation / cost:** Return a typed failure or throw a specific actionable exception on every nonwrite path; separate environment persistence from database transactions. Small.

**Regression check:** Use an unwritable or missing env file and verify failure feedback and no misleading success.

### SETTINGS-04 [P2] Global reviewer updates are not scoped to global reviewer rows

Evidence: [nova/src/Settings/Actions/UpdateApplicationReviewers.php:25](../../nova/src/Settings/Actions/UpdateApplicationReviewers.php#L25).

The action is named and documented as global-reviewer maintenance, but its delete query has no global type restriction. If other ReviewerType rows exist, saving global reviewers can remove those unrelated definitions. This is conditional on non-global rows being used.

**Recommendation / cost:** Apply the global scope to reconciliation and validate user IDs; preserve other reviewer types. Small.

**Regression check:** Seed global and other-type reviewers, change globals, and assert unrelated definitions survive.

## Domain consistency and maintenance

Appearance and Application controllers orchestrate transactions themselves, unlike domains with Manager actions. Environment writes should not be presented as transactionally coupled to database/media changes. Credentials in public Livewire form properties are visible to the authorized browser; load only the active provider’s needed fields and prefer replacement-only secret inputs.

## Test assessment

Settings feature tests exist. Add direct modal authorization, invalid Bag inputs, unwritable config, and mixed reviewer-type preservation.
