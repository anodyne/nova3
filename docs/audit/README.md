# Nova codebase audit

Audit dates: 2026-10-22–23. Source baseline: `dffa01a573efa49311bb324c982d9c81e56e7efa` plus the working tree inspected during review. Deliverables are documentation only; application code, dependencies, migrations and tests were not changed. Unrelated `docs/codebase-audit.md` and `docs/plans/` were left untouched.

**Start with the setup findings.** The configured setup routes expose public Livewire operations that can rebuild the database, grant owner privileges, disclose stored database credentials, and create additional privileged accounts. The route middleware and missing method guards were verified from source and `route:list`; these destructive/security-sensitive methods were not executed.

## Deliverables and coverage

There is one report for each of the **22 immediate directories in `nova/src`**, followed by Foundation and Setup reports. Nested directories are included recursively in their parent domain report. The two root src provider files are covered in Foundation. The inventory includes **1,397 files, 1,383 PHP files and 66,068 PHP lines** across the requested areas.

- [Prioritized findings register](findings.md): **107 findings** — 4 P0, 28 P1, 66 P2, 9 P3. Shared causes and overlapping fixes mean these are not 107 independent vulnerabilities.
- [Cross-domain inconsistencies and remediation plan](cross-domain.md): behavior differences, action/Bag conventions, maintenance and agentic-development recommendations.
- [Full source inventory and area metrics](inventory.md): every file in the requested directories, with counts and review coverage limitations.

| Review order | Area | Report |
| --- | --- | --- |
| src | `Addons` | [Addons audit](src-addons.md) |
| src | `Announcements` | [Announcements audit](src-announcements.md) |
| src | `Applications` | [Applications audit](src-applications.md) |
| src | `Characters` | [Characters audit](src-characters.md) |
| src | `Dashboards` | [Dashboards audit](src-dashboards.md) |
| src | `Departments` | [Departments audit](src-departments.md) |
| src | `Discussions` | [Discussions audit](src-discussions.md) |
| src | `Forms` | [Forms audit](src-forms.md) |
| src | `Media` | [Media audit](src-media.md) |
| src | `Menus` | [Menus audit](src-menus.md) |
| src | `Notes` | [Notes audit](src-notes.md) |
| src | `Onboarding` | [Onboarding audit](src-onboarding.md) |
| src | `Pages` | [Pages audit](src-pages.md) |
| src | `PublicSite` | [PublicSite audit](src-publicsite.md) |
| src | `Ranks` | [Ranks audit](src-ranks.md) |
| src | `Reporting` | [Reporting audit](src-reporting.md) |
| src | `Roles` | [Roles audit](src-roles.md) |
| src | `Search` | [Search audit](src-search.md) |
| src | `Settings` | [Settings audit](src-settings.md) |
| src | `Stories` | [Stories audit](src-stories.md) |
| src | `Themes` | [Themes audit](src-themes.md) |
| src | `Users` | [Users audit](src-users.md) |
| After src | `nova/foundation` | [Foundation audit](foundation.md) |
| After foundation | `nova/setup` | [Setup audit](setup.md) |

## Highest-priority outcomes

| Priority | Finding groups | Why they come first |
| --- | --- | --- |
| P0 | SETUP-01–04 | Unauthenticated privileged/destructive setup operations and credential disclosure. |
| P1 | STORIES-01–02; APPLICATIONS-01; CHARACTERS-01; SETTINGS-01; THEMES-01; DISCUSSIONS-01 | Resource/actor/field authorization is missing or weaker in callable components than in the surrounding UI. |
| P1 | PUBLICSITE-01; PAGES-01; SEARCH-01 | Direct requests, previews or search can expose records outside the intended visibility boundary. |
| P1 | PUBLICSITE-02–03; USERS-04; MEDIA-01 | Credential persistence, account ownership and file-ingestion trust boundaries need correction. |
| P1 | FORMS-01–02; ADDONS-01; SETUP-05–08 | Cross-form corruption, broad file deletion, UUID import failures and unsafe retry/queue sequencing. |
| P1 | REPORTING-01; FOUNDATION-01–02; STORIES-03 | Incorrect totals/history, missing scheduled cleanup and saves that are not coordinated before completion. |

Every finding gives source locations, the triggering condition, impact, a practical correction with relative cost, and a proposed regression check. Those proposed checks are implementation acceptance criteria, not claims of tests already written or executed.

## Method and evidence

The audit combined recursive inventory, searches across all requested areas, installed-version/source checks, targeted manual tracing through actions, controllers, requests, policies, models, Livewire components and supporting routes/templates/schema, configured PHPStan analysis, selected existing tests, route/schedule inspection and Composer advisory checking. Review proceeded through src domains, then Foundation, then Setup; supporting callers outside an area were read to verify its behavior.

This is comprehensive **area coverage with targeted manual workflow review**, not a claim that every line was manually read or every vulnerability was dynamically reproduced. The inventory makes that distinction explicit. Production traffic, actual deployment restrictions, external accounts, filesystem permissions, browser-level exploit reproduction, race/load testing and every theme/resource template were not exercised. Product-dependent concerns and uncertain reachability are identified in the individual findings.

Evidence levels are expressed in the finding text:

- **Tool-confirmed:** actual command results below, including route middleware, schedule registration, passing existing tests and the static-analysis error.
- **Source-confirmed defect:** directly visible mismatched contract, omitted guard, incorrect query, unsafe ordering or state transition. These still need regression tests and runtime reproduction during remediation.
- **Conditional concern:** impact depends on product intent, data shape, use of a currently dormant path, or deployment conditions; the relevant condition is stated rather than presented as a proven exploit.

Severity reflects priority and potential impact, not proof level: **P0** critical exposed takeover/destructive operation; **P1** high-risk security, corruption or major workflow correctness; **P2** normal actionable correctness/reliability/performance; **P3** incremental maintainability or lower-impact issue. No numerical quality score was invented.

Livewire public properties/actions are a server trust boundary and need validation/authorization at execution; a hidden button or previously authorized parent does not authorize another selected resource. The audit checked this against the installed package and [Livewire 4 security guidance](https://livewire.laravel.com/docs/4.x/security). Laravel's [validation](https://laravel.com/framework/docs/13.x/validation), [database transaction](https://laravel.com/framework/docs/13.x/database), and [queue after-commit](https://laravel.com/framework/docs/13.x/queues) guidance inform the recommended boundaries. Source-specific findings rely on the linked local code, not a generic best-practices checklist.

Laravel Boost tools were not available in the enabled tool inventory, so installed source, CLI inspection and official documentation were used. The shared modal path was also traced from `nova/resources/views/app.blade.php` through installed `elegantly/livewire-modal` 2.1.0: public component/props state is rendered with `@livewire`, so individual modal classes need their own resource permissions. Version-incompatible skill examples were not used to claim API defects. In particular, the available Activitylog Pro skill points to v2 docs while the installed package is v3 beta; no speculative package API incompatibility finding is included.

## Verification performed

| Check | Result | Scope/interpretation |
| --- | --- | --- |
| `vendor/bin/phpstan analyse --no-progress --error-format=json` | **1 error** | Level 7, configured `nova/` path: `nova/foundation/View/ViewManager.php:56`, `offsetAccess.invalidOffset`, invalid null array key. FOUNDATION-10. Static analysis did not detect the authorization/workflow issues. |
| Selected post detail/publication, application decision, form submission and account tests | **73 passed, 2 todos; 216 assertions** | Existing test files listed below. These are baseline checks, not exploit regressions. |
| Existing architecture, status-history and version-check tests | **8 passed; 15 assertions** | Passing history tests assert creation/closure of active rows but do not test exclusion after inactive transitions. |
| `php artisan route:list --path=setup -v --except-vendor` | **10 routes inspected** | Overview and updater have auth/permission gates; configuration, installer, bootstrap account and migration pages have web middleware only. |
| `php artisan route:list --name=public.join.process -v` | **IP throttle confirmed** | `throttle:join` is present. PUBLICSITE-04 does not claim all IP limiting is absent. |
| `php artisan schedule:list` | **Only `banhammer:unban` listed** | Nova's legacy-kernel cleanup schedule is not active. FOUNDATION-02. |
| `composer audit --locked --format=json` | **No advisories or abandoned packages reported** | Composer's configured advisory data on the audit date; PHP lockfile only. This does not assess application logic or JavaScript packages. |

The two test runs total **81 passed, 2 todos, 231 assertions**. Selected existing files:

```text
tests/Feature/Posts/Components/PostDetailsTest.php
tests/Feature/Posts/Components/PostPublishTest.php
tests/Feature/Applications/DecideApplicationTest.php
tests/Feature/Forms/Submissions/CreateFormSubmissionTest.php
tests/Feature/Account/EditAccountInfoTest.php
tests/Arch/ActionsTest.php
tests/Arch/ArchitectureTest.php
tests/Feature/Foundation/TrackStatusUpdate/UserStatusTrackingTest.php
tests/Feature/Foundation/TrackStatusUpdate/CharacterStatusTrackingTest.php
tests/Feature/Foundation/VersionCheckTest.php
```

No installer, importer, updater, destructive Artisan operation or migration-file test was run. No new tests or ad hoc runtime verification scripts were added. Pint was not needed because PHP files were unchanged. Please run the broader application test suite before remediation is merged; preserve the repository prohibition on migration-file tests (the existing `tests/Arch/MigrationsTest.php` conflicts with that prohibition and was deliberately excluded here). The audit does not report a full-suite pass.

## Installed version reference

| Package | Installed version |
| --- | --- |
| Laravel framework | 13.35.0 |
| Livewire | 4.4.7 |
| Filament | 5.10.1 |
| Bag (`beacon-hq/bag`) | 2.6.3 |
| Laravel Actions | 2.12.0 |
| Runnable | 1.0.2 |
| Fortify | 1.41.0 |
| Scout | 11.9.0 |
| Spatie Media Library | 11.23.9 |
| Spatie Activitylog | 5.1.1 |
| Filament Activitylog Pro | 3.0.0-beta2 |
| Elegantly Livewire Modal | 2.1.0 |
| Larastan | 3.13.0 |
| Pest | 5.3.1 |

The project requires PHP 8.4 and declares Bun 1.4.2. JavaScript manifests were inspected for context; declared dependency ranges are not presented as resolved installed versions. Package scripts are `css:build`, `js:build`, `js:build-dev`, `dev` and `prod`; there is no `build` script. No dependency update was performed.

## Follow-through

Use the [work packages](cross-domain.md) to fix the highest-risk invariants first. Preserve the good architecture already present: focused actions, Bag casts, lean base models, policies, domain separation and framework adapters. Standardize behavior where inconsistency causes bugs; avoid new generic layers and wholesale rewrites. As fixes land, keep the finding ID, link the regression evidence and record the resolved commit rather than deleting the original evidence.
