# Dashboards audit

Date: 2026-10-22. Scope: `nova/src/Dashboards/`, recursively.

The dashboard is a useful integration surface, but administrative operations and report presentation contain copied behavior and implicit authorization assumptions.

## Coverage and structure

28 source files; 28 PHP files; 1,470 PHP lines. Inventory and static analysis cover this directory; manual review focuses on the workflows and boundaries cited below. This is a source audit, not a penetration test or load test. See [method and verification](README.md) and [full inventory](inventory.md).

Largest files (size is a review signal, not a defect):

- `nova/src/Dashboards/Controllers/DashboardController.php`: 141 lines.
- `nova/src/Dashboards/Livewire/PostingLeaderboard.php`: 139 lines.
- `nova/src/Dashboards/Livewire/CopyDiagnosticDataButton.php`: 133 lines.

## Findings

### DASHBOARDS-01 [P2] Rebuild-search button only clears cache and rebuilds icons

Evidence: [nova/src/Dashboards/Livewire/RebuildSearchIndexButton.php:15](../../nova/src/Dashboards/Livewire/RebuildSearchIndexButton.php#L15).

The component duplicates ClearNovaCacheButton and never invokes BuildSearchIndex or a Scout command. The UI promises a search rebuild that does not occur.

**Recommendation / cost:** Call the search indexing action and report its result; use a dedicated method name. Small.

**Regression check:** Invoke the button and assert indexing occurs and unrelated cache is not flushed.

### DASHBOARDS-02 [P2] Administrative component methods lack local policy enforcement

Evidence: [nova/src/Dashboards/Livewire/MaintenanceModeSwitch.php:18](../../nova/src/Dashboards/Livewire/MaintenanceModeSwitch.php#L18); [nova/src/Dashboards/Livewire/ErrorLogViewer.php:70](../../nova/src/Dashboards/Livewire/ErrorLogViewer.php#L70); [nova/src/Dashboards/Livewire/ClearNovaCacheButton.php:15](../../nova/src/Dashboards/Livewire/ClearNovaCacheButton.php#L15).

These methods change maintenance state, delete/download logs, or flush the cache without authorizing the operation. Page/controller access and Livewire persistent middleware may limit reachability, so this is a defense-boundary finding rather than a demonstrated guest exploit. Reuse in another page or stale permissions should not silently grant these powers.

**Recommendation / cost:** Authorize the appropriate dashboard/admin capability at each operation and read boundary. Use focused operational actions and avoid global cache flush on shared stores. Small to medium.

**Regression check:** Exercise direct component calls as an ordinary user and after permission revocation; assert no Artisan/filesystem/cache side effects.

### DASHBOARDS-03 [P2] Log viewer loads every entry in the selected file

Evidence: [nova/src/Dashboards/Livewire/ErrorLogViewer.php:43](../../nova/src/Dashboards/Livewire/ErrorLogViewer.php#L43).

Limiting the file list to 14 does not bound entries in one file. Large logs can consume substantial memory and HTML/Livewire response size.

**Recommendation / cost:** Use the log viewer package’s pagination/streaming facilities and bounded previews. Small to medium.

**Regression check:** Render a large isolated log fixture and verify bounded entries and memory.

### DASHBOARDS-04 [P3] Dashboard controller computes and assembles business statistics

Evidence: [nova/src/Dashboards/Controllers/DashboardController.php:58](../../nova/src/Dashboards/Controllers/DashboardController.php#L58); [nova/src/Dashboards/Controllers/DashboardController.php:91](../../nova/src/Dashboards/Controllers/DashboardController.php#L91).

The controller handles milestone arithmetic, activity statements and array assembly. This is a maintenance/testability issue, not evidence that every calculation requires its own class.

**Recommendation / cost:** Use one focused dashboard-data action returning a Bag; retain private pure helpers unless they gain a separate use case. Small.

**Regression check:** Test milestone boundaries and zero activity through the resulting data contract.

## Domain consistency and maintenance

Dashboard operations should invoke existing Search/Foundation actions rather than copied Artisan callbacks. Presentation calculations currently differ from the typed report objects used in Reporting. Do not split declarative table configuration merely because it is long.

## Test assessment

Dashboard page permission tests exist; add direct operation checks and correct rebuild behavior. Performance findings need measured large-log/large-report fixtures.
