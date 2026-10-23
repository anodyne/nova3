# Foundation audit

Date: 2026-10-23. Scope: `nova/foundation/`, recursively.

Foundation provides useful small Eloquent, Livewire, Filament, and Laravel adapters. Its main risks are lifecycle wiring, history correctness, request-time external dependencies, and abstractions whose behavior differs between contexts. The src root provider files are included here as supporting architecture.

## Findings

### FOUNDATION-01 [P1] Inactive transitions are recorded as active history

Evidence: [nova/foundation/Actions/TrackStatusUpdate.php:21](../../nova/foundation/Actions/TrackStatusUpdate.php#L21); [nova/src/Users/Models/States/Status/ActiveToInactive.php:34](../../nova/src/Users/Models/States/Status/ActiveToInactive.php#L34); [nova/foundation/Models/Builders/Concerns/ActiveBetween.php:14](../../nova/foundation/Models/Builders/Concerns/ActiveBetween.php#L14).

TrackStatusUpdate closes the previous interval and always opens an active interval, including calls after users and characters become inactive. ActiveBetween does not filter status and compares the start boundary with endOfDay. Historical participation can therefore include inactive periods and omit activity ending earlier on the first day.

**Recommendation / cost:** Define whether history stores all states or active intervals only, then make writers and every reporting query follow it. Use actual interval overlap boundaries. Medium cost; repair historical rows only with recoverable evidence.

**Regression check:** Transition active to inactive and query a later period; the entity must not count as active. Include an interval ending at noon on the first report day.

### FOUNDATION-02 [P1] The application cleanup schedule is not registered

Evidence: [nova/foundation/Console/Kernel.php:18](../../nova/foundation/Console/Kernel.php#L18); [nova/bootstrap/app.php:16](../../nova/bootstrap/app.php#L16).

The legacy Nova console kernel defines pruning and post-lock cleanup, but the current bootstrap uses Laravel configuration without binding that kernel or registering these schedules. Read-only php artisan schedule:list returned only banhammer:unban. Abandoned posts and expired post lock cleanup are not scheduled by this checkout.

**Recommendation / cost:** Register the intended tasks through the active Laravel scheduling configuration. Preserve the package ban schedule and avoid duplicates. Low cost.

**Regression check:** Assert the resolved Schedule contains prune and lock-release events, and inspect schedule:list after the change.

### FOUNDATION-03 [P1] External-content synchronization is an unauthenticated mutating GET

Evidence: [nova/foundation/Controllers/Api/SyncExternalContentController.php:12](../../nova/foundation/Controllers/Api/SyncExternalContentController.php#L12); [nova/routes/api.php:27](../../nova/routes/api.php#L27); [nova/foundation/Models/ExternalContent.php:22](../../nova/foundation/Models/ExternalContent.php#L22).

The API route is outside auth:api and triggers external HTTP calls, database writes, and cache invalidation. A caller cannot choose the upstream URL here, but can repeatedly trigger work. This mixes safe GET semantics with mutation and exposes an operational endpoint without an explicit gate.

**Recommendation / cost:** Prefer a scheduled/job or authenticated signed operational endpoint with POST and bounded rate limits. Move sync orchestration out of models into actions. Low to medium cost.

**Regression check:** Guests cannot trigger synchronization; authorized requests schedule at most one in-flight sync and GET has no side effects.

### FOUNDATION-04 [P2] Cold version caches couple normal pages to external service availability

Evidence: [nova/foundation/Http/Middleware/CheckNovaVersion.php:29](../../nova/foundation/Http/Middleware/CheckNovaVersion.php#L29); [nova/foundation/Http/Middleware/CheckAddonAndThemeVersions.php:30](../../nova/foundation/Http/Middleware/CheckAddonAndThemeVersions.php#L30); [nova/bootstrap/app.php:39](../../nova/bootstrap/app.php#L39).

Global web middleware fills caches using external requests. On a cold or expired cache, failures, malformed responses, or a long series of addon lookups can delay or fail ordinary pages. flexible caching helps the stale window but does not remove cold-cache work. Response status and schema are not consistently checked before typed construction.

**Recommendation / cost:** Refresh in a scheduled queued action, retain last known good values, and use explicit connect/request timeouts plus bounded retry. Return an unavailable state safely. Medium cost.

**Regression check:** Simulate timeout, HTTP 500, empty release lists, and malformed enum values; a normal page still renders.

### FOUNDATION-05 [P2] Addon providers bypass Laravel registration

Evidence: [nova/foundation/Providers/AppServiceProvider.php:393](../../nova/foundation/Providers/AppServiceProvider.php#L393); [nova/src/AddonServiceProvider.php:16](../../nova/src/AddonServiceProvider.php#L16).

configureAddonProviders constructs each provider and invokes boot directly. register bindings and Laravel provider lifecycle behavior are skipped. An addon using the advertised register method can fail even though boot is called.

**Recommendation / cost:** Register providers through the application container during the correct lifecycle. Keep trusted executable addons as an explicit administrative trust boundary. Low to medium cost.

**Regression check:** A fixture addon binds a service in register and consumes it in boot; each phase runs once.

### FOUNDATION-06 [P2] Date helpers ignore immutable timezone conversion results

Evidence: [nova/foundation/Helpers/DateHelper.php:30](../../nova/foundation/Helpers/DateHelper.php#L30); [nova/foundation/Providers/AppServiceProvider.php:124](../../nova/foundation/Providers/AppServiceProvider.php#L124).

Several format helpers call setTimezone and discard its returned object, then format the original date. This works by mutation with mutable Carbon but fails for the immutable dates configured by the application. formatDateWithTime and local already return/use the converted instance, so adjacent helpers behave differently.

**Recommendation / cost:** Format the returned converted date consistently. Low cost; no additional service layer needed.

**Regression check:** Format an immutable UTC timestamp near midnight in a timezone on the previous day and compare all date helpers.

### FOUNDATION-07 [P2] LatestVersion does not round-trip its own Livewire payload

Evidence: [nova/foundation/Values/LatestVersion.php:26](../../nova/foundation/Values/LatestVersion.php#L26); [nova/foundation/Values/LatestVersion.php:70](../../nova/foundation/Values/LatestVersion.php#L70).

Serialization writes version while hydration reads name. The required string then receives null for a normal round trip. Severity/date also need a defined serialized primitive representation and invalid-input handling. Current call-site reachability must be checked before treating this as a user-facing outage.

**Recommendation / cost:** Use one explicit payload contract, preferably a Bag with the project wireable adapter, and validate external release data before construction. Low cost.

**Regression check:** A toLivewire/fromLivewire round trip preserves all fields, including nullable dates; invalid severity fails predictably.

### FOUNDATION-08 [P2] Postgres support is inconsistent with maintenance and connection selection

Evidence: [nova/foundation/Actions/OptimizeOrRepairDatabase.php:14](../../nova/foundation/Actions/OptimizeOrRepairDatabase.php#L14); [nova/foundation/Providers/AppServiceProvider.php:403](../../nova/foundation/Providers/AppServiceProvider.php#L403); [nova/foundation/Environment/Database.php:89](../../nova/foundation/Environment/Database.php#L89).

Environment accepts Postgres, but maintenance executes MySQL-only SHOW/REPAIR/OPTIMIZE statements and the updater invokes it unconditionally. Reporting implementation selection also tests the connection name instead of its driver, so a custom-named Postgres connection selects MySQL SQL.

**Recommendation / cost:** Select behavior from DB connection driver. Skip unsupported optional maintenance or use a small driver-specific implementation. Low to medium cost.

**Regression check:** Run repository selection with a custom-named pgsql connection and ensure update never executes MySQL maintenance against it.

### FOUNDATION-09 [P2] Notification configuration gaps become delivery failures

Evidence: [nova/foundation/Notifications/PreferenceBasedNotification.php:51](../../nova/foundation/Notifications/PreferenceBasedNotification.php#L51); [nova/foundation/Models/NotificationType.php:86](../../nova/foundation/Models/NotificationType.php#L86); [nova/foundation/Notifications/Discord/DiscordAlert.php:31](../../nova/foundation/Notifications/Discord/DiscordAlert.php#L31).

Missing notification type returns null from a nonnullable method; missing user preference throws. DiscordAlert can hold an uninitialized/missing type and ignores non-success HTTP status. A newly added notification or incompletely initialized account can fail delivery, while an upstream rejected Discord payload can look successful.

**Recommendation / cost:** Define fallback preferences and explicit missing-type behavior, enforce initialization invariants, and make delivery failures observable/retryable. Medium cost.

**Regression check:** Exercise missing preference/type and Discord 429/500; record failure without crashing unrelated durable application work.

### FOUNDATION-10 [P3] Render-hook scope sentinel fails static analysis

Evidence: [nova/foundation/View/ViewManager.php:56](../../nova/foundation/View/ViewManager.php#L56).

PHPStan reports offsetAccess.invalidOffset at this access. Null implicitly becomes an empty-string array key, conflicting with the declared string-key contract and making global versus empty scope ambiguous. This is the sole error reported by the configured static analysis run.

**Recommendation / cost:** Use a documented string sentinel or separate global-hook collection. Low cost.

**Regression check:** Global and scoped hooks render once in deterministic order and PHPStan passes.

### FOUNDATION-11 [P3] Shared response and manager abstractions hide contracts

Evidence: [nova/foundation/Responses/Responsable.php:52](../../nova/foundation/Responses/Responsable.php#L52); [nova/foundation/Responses/Responsable.php:85](../../nova/foundation/Responses/Responsable.php#L85); [nova/foundation/NovaManager.php:26](../../nova/foundation/NovaManager.php#L26); [nova/foundation/Actions/Action.php:16](../../nova/foundation/Actions/Action.php#L16).

Dynamic withX calls, mixed arrays, and recursive merging obscure response shape; duplicate scalar keys become arrays. JSON responses bypass prepareData filters. NovaManager combines installation state, assets, fonts, counts, and view data. Conditional actions return Fluent rather than their normal result type when skipped. These patterns increase reasoning costs for maintainers and agents; a concrete disclosure from the JSON path was not established.

**Recommendation / cost:** Introduce explicit Bag contracts first at changing business boundaries; define filter semantics for both representations. Extract cohesive asset/environment responsibilities only when touched. Prefer an explicit nullable/result contract for conditional actions. Medium incremental cost; avoid rewriting all wrappers.

**Regression check:** Colliding response keys and JSON/HTML representations have intentional behavior; skipped actions cannot be mistaken for a persisted model.

### FOUNDATION-12 [P3] Remove dormant debug output and misleading extension hooks

Evidence: [nova/foundation/Livewire/Editor.php:25](../../nova/foundation/Livewire/Editor.php#L25); [nova/src/DomainServiceProvider.php:107](../../nova/src/DomainServiceProvider.php#L107); [nova/src/DomainServiceProvider.php:86](../../nova/src/DomainServiceProvider.php#L86).

Editor emits raw content through dump on updates if used. DomainServiceProvider advertises before/after registration hooks but register never invokes them. These are maintenance traps even where current callers are absent.

**Recommendation / cost:** Remove debugging output and either invoke or remove the unsupported hooks after checking addon usage. Low cost.

**Regression check:** Editor output contains only its expected update response; a provider fixture demonstrates the documented hook order.

## Coverage, consistency, and maintenance

Coverage includes Actions/Fortify; Application and providers; HTTP requests/middleware and API controllers; models/builders; notifications/Discord; helpers/casts; Livewire bases/modals; response filters; environment/value objects; Blade compiler/views; console scheduling; macros; Filament wrappers; and the inventory of remaining enums, colors, fonts, facades, icons, support adapters and word-frequency data. Word JSON files are data, not treated as executable application code. Static analysis covers configured paths; targeted manual review is deepest at cited boundaries.

Preserve the lean base model, UUID convention, policy-aware framework integrations, existing Bag adapters, bounded IconPicker results, and scoped request services. Framework-required arrays in Fortify, Eloquent, Filament configuration, Laravel registration, and wire serialization remain adapters; application-owned commands should use Bags. Raw library extension contracts cannot be changed to Bags without violating their interfaces.

The custom Blade compiler copies an internal Laravel algorithm. Keep a small compatibility suite around Alpine directive syntax and ordinary Blade directives when updating Laravel; no present compiler failure was established. Existing EnvWriter delegates escaping to Laravel Env::writeVariables, so this review does not claim the old naive dotenv interpolation bug there. Caller handling of its false result is covered under Settings and Setup. No production scheduler, external delivery, or destructive operation was executed.

See [method and verification](README.md), [inventory](inventory.md), and [cross-domain comparison](cross-domain.md).
