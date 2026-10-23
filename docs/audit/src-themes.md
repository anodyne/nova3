# Themes audit

Date: 2026-10-22. Scope: `nova/src/Themes/`, recursively.

Theme CRUD is compact. Rendering error handling, settings authorization, and scaffolding validation need targeted changes.

## Coverage and structure

37 source files; 33 PHP files; 1,376 PHP lines. Inventory and static analysis cover this directory; manual review focuses on the workflows and boundaries cited below. This is a source audit, not a penetration test or load test. See [method and verification](README.md) and [full inventory](inventory.md).

Largest files (size is a review signal, not a defect):

- `nova/src/Themes/Livewire/ThemesList.php`: 158 lines.
- `nova/src/Themes/Actions/SetupThemeDirectory.php`: 136 lines.
- `nova/src/Themes/Models/Theme.php`: 104 lines.

## Findings

### THEMES-01 [P1] Theme settings slide-over writes without a policy check

Evidence: [nova/src/Themes/Livewire/ThemeSettings.php:52](../../nova/src/Themes/Livewire/ThemeSettings.php#L52); [nova/src/Themes/Livewire/ThemeSettings.php:70](../../nova/src/Themes/Livewire/ThemeSettings.php#L70).

The modal accepts a theme location and updates its settings with no authorization in mount/save. Unlike AddonsList.addonSettings, it does not use an authorized Filament action. The base slide-over supplies no policy enforcement. The admin layout mounts elegantly/livewire-modal 2.1.0, whose public components state renders the selected registered component and props without a theme permission gate. Browser-level reproduction remains outstanding.

**Recommendation / cost:** Authorize update for the resolved theme at mount and save and use UpdateThemeSettings with a Bag. Small.

**Regression check:** Open/save as a user lacking theme update permission, and after revocation.

### THEMES-02 [P2] Theme string rendering dumps exceptions to the response

Evidence: [nova/src/Themes/Concerns/RendersTheme.php:20](../../nova/src/Themes/Concerns/RendersTheme.php#L20).

An exception during __toString terminates the request with a debug dump, bypassing the normal exception renderer. This can expose internal paths/context even when normal debug pages are disabled. Reachability depends on use of this rendering path.

**Recommendation / cost:** Remove dd; report and let the application exception handler produce a safe failure. Small.

**Regression check:** Force a theme render failure under production/debug-off settings; assert no diagnostic dump.

### THEMES-03 [P2] Scaffolding interpolates unvalidated identifiers and JSON strings

Evidence: [nova/src/Themes/Actions/SetupThemeDirectory.php:46](../../nova/src/Themes/Actions/SetupThemeDirectory.php#L46); [nova/src/Themes/Requests/StoreThemeRequest.php:18](../../nova/src/Themes/Requests/StoreThemeRequest.php#L18); [nova/src/Themes/Requests/UpdateThemeRequest.php:13](../../nova/src/Themes/Requests/UpdateThemeRequest.php#L13).

Location becomes a filesystem/class namespace and name/preview are inserted into JSON stubs without JSON encoding. Quotes or invalid namespace characters can generate unusable files. Updates also drop location uniqueness. Database rollback does not remove partially created scaffolding.

**Recommendation / cost:** Validate a single safe namespace segment, preserve uniqueness on update, use json_encode for manifests, and clean up staged scaffolding on failure. Medium.

**Regression check:** Create with quotes in display name, invalid namespace/location, duplicate update location, and a simulated write failure.

## Domain consistency and maintenance

Addons and Themes duplicate installer/scaffolder patterns but differ in status defaults, manifest creation and settings update entrypoints. Share only low-level safe manifest/scaffold helpers after fixing behavior; do not force both lifecycle models into a generic installer.

## Test assessment

Theme create/edit tests exist. Add malformed manifest, partial filesystem failure, authorization, and current-theme deletion behavior checks.
