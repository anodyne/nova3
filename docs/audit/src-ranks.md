# Ranks audit

Date: 2026-10-22. Scope: `nova/src/Ranks/`, recursively.

Ranks has small persistence actions and sensible deletion orchestrators. The biggest improvements are targeted robustness and bounded work.

## Coverage and structure

66 source files; 66 PHP files; 2,318 PHP lines. Inventory and static analysis cover this directory; manual review focuses on the workflows and boundaries cited below. This is a source audit, not a penetration test or load test. See [method and verification](README.md) and [full inventory](inventory.md).

Largest files (size is a review signal, not a defect):

- `nova/src/Ranks/Livewire/RankGroupsList.php`: 162 lines.
- `nova/src/Ranks/Livewire/RankItemsList.php`: 153 lines.
- `nova/src/Ranks/Livewire/RankNamesList.php`: 152 lines.

## Findings

### RANKS-01 [P2] Rank-image discovery throws when a directory is absent

Evidence: [nova/src/Ranks/Concerns/FindRankImages.php:27](../../nova/src/Ranks/Concerns/FindRankImages.php#L27).

Finder.in requires an existing directory. Fresh installations, manually removed rank folders, or addon uninstall can leave base/overlay absent and break rank forms instead of showing an empty state.

**Recommendation / cost:** Check directory existence and return an empty option set with a useful setup message. Small.

**Regression check:** Render rank creation/edit after base or overlay is removed using an isolated filesystem fake.

### RANKS-02 [P2] Rank deletion eagerly loads every affected character

Evidence: [nova/src/Ranks/Actions/DeleteRankGroupManager.php:17](../../nova/src/Ranks/Actions/DeleteRankGroupManager.php#L17); [nova/src/Ranks/Actions/DeleteRankItemManager.php:19](../../nova/src/Ranks/Actions/DeleteRankItemManager.php#L19).

Deleting a group loads its ranks and each rank’s characters, then updates and refreshes every character individually inside nested transactions. Large groups create high memory use and many queries. This is a scale risk, not a measured latency result.

**Recommendation / cost:** Chunk related records and remove redundant refreshes; retain individual updates where activity events are required. Use a bulk update only after deciding event semantics. Medium.

**Regression check:** Measure query count/memory for a representative large group and verify character rank clearing plus required activity events.

### RANKS-03 [P2] Image paths are validated only as present

Evidence: [nova/src/Ranks/Requests/StoreRankItemRequest.php:21](../../nova/src/Ranks/Requests/StoreRankItemRequest.php#L21).

The form validates rank IDs with exists, but image selections only with required/nullable. A forged or stale filename can be persisted and later render broken assets; selectable options do not enforce the server contract.

**Recommendation / cost:** Validate canonical relative paths against the rank disk and supported extensions, with clear behavior for files removed between validation and rendering. Small.

**Regression check:** Submit an unknown filename, traversal-like path, and removed image; expect validation or a defined fallback.

## Domain consistency and maintenance

Ranks demonstrates the desired atomic-action/manager split better than several other domains. Do not replace this with one generic rank service. Standardize bulk-delete authorization/notification handling with other Filament lists and preserve UUID types in callbacks.

## Test assessment

Group/item/name CRUD tests exist. Add absent-directory and stale-file cases; use a bounded performance check rather than speculative caching.
