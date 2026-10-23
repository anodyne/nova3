# Search audit

Date: 2026-10-22. Scope: `nova/src/Search/`, recursively.

Search has only four files, making its scope easy to understand. Visibility filtering and the flush action contract need correction.

## Coverage and structure

4 source files; 4 PHP files; 185 PHP lines. Inventory and static analysis cover this directory; manual review focuses on the workflows and boundaries cited below. This is a source audit, not a penetration test or load test. See [method and verification](README.md) and [full inventory](inventory.md).

Largest files (size is a review signal, not a defect):

- `nova/src/Search/Livewire/GlobalSearch.php`: 89 lines.
- `nova/src/Search/Actions/BuildSearchIndex.php`: 39 lines.
- `nova/src/Search/Actions/FlushSearchIndex.php`: 39 lines.

## Findings

### SEARCH-01 [P1] Global search returns records without viewer authorization filters

Evidence: [nova/src/Search/Livewire/GlobalSearch.php:48](../../nova/src/Search/Livewire/GlobalSearch.php#L48); [nova/src/Announcements/Models/Announcement.php:104](../../nova/src/Announcements/Models/Announcement.php#L104).

GlobalSearch queries categories directly without a viewer policy or visibility scope. Announcement lacks shouldBeSearchable and indexes content regardless of draft/pending status. Result templates can expose titles/snippets even where a destination page is protected. Post does filter indexing to published status, demonstrating inconsistent domain behavior.

**Recommendation / cost:** Define searchable visibility per model and apply viewer authorization before returning any result/snippet. Rebuild existing indexes after correcting eligibility. Medium.

**Regression check:** Search as a low-privilege user for a draft announcement and inaccessible categories; assert no title/content leakage with the configured engine.

### SEARCH-02 [P2] Search materializes every match for every selected category

Evidence: [nova/src/Search/Livewire/GlobalSearch.php:39](../../nova/src/Search/Livewire/GlobalSearch.php#L39).

All four categories use get with no result limit or pagination. Short/common queries can allocate large collections and load related models on every search update.

**Recommendation / cost:** Enforce a query length/rate policy and bounded per-category results, with pagination or a “view more” path. Small.

**Regression check:** Search a common term in a large fixture and verify bounded result count/query work.

### SEARCH-03 [P2] FlushSearchIndex ignores the requested model

Evidence: [nova/src/Search/Actions/FlushSearchIndex.php:17](../../nova/src/Search/Actions/FlushSearchIndex.php#L17); [nova/src/Search/Actions/FlushSearchIndex.php:19](../../nova/src/Search/Actions/FlushSearchIndex.php#L19).

The argument is shadowed by the loop, so asking to flush one model flushes all four. No current caller was established in this audit; the action contract is nevertheless destructive and misleading.

**Recommendation / cost:** Either honor the single-model argument with an allowlist or remove it and name the action FlushAllSearchIndexes. Check Artisan exit statuses. Small.

**Regression check:** Fake Artisan and assert exactly the intended indexes are flushed, including failed command handling.

## Domain consistency and maintenance

Build and flush duplicate the searchable model registry; a single small registry is justified. Keep queueing/chunking in Scout’s existing facilities instead of building a new indexing framework. See Dashboards for the rebuild button that currently calls the wrong operation.

## Test assessment

No dedicated Search feature-test directory was found. Test the configured engine’s eligibility/filter behavior; null Scout in most existing tests cannot establish production search privacy.
