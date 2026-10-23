# Menus audit

Date: 2026-10-22. Scope: `nova/src/Menus/`, recursively.

Menus is compact and action-oriented. Projection errors and URL/relationship validation cause concrete UI and integrity defects.

## Coverage and structure

29 source files; 29 PHP files; 1,130 PHP lines. Inventory and static analysis cover this directory; manual review focuses on the workflows and boundaries cited below. This is a source audit, not a penetration test or load test. See [method and verification](README.md) and [full inventory](inventory.md).

Largest files (size is a review signal, not a defect):

- `nova/src/Menus/Livewire/MenuItemsList.php`: 150 lines.
- `nova/src/Menus/Models/MenuItem.php`: 118 lines.
- `nova/src/Menus/Policies/MenuPolicy.php`: 72 lines.

## Findings

### MENUS-01 [P2] List omits the URL column required by the link accessor

Evidence: [nova/src/Menus/Livewire/MenuItemsList.php:42](../../nova/src/Menus/Livewire/MenuItemsList.php#L42); [nova/src/Menus/Models/MenuItem.php:106](../../nova/src/Menus/Models/MenuItem.php#L106).

MenuItemsList selects link_type and page_id but not url. For URL menu items, the computed link accessor reads an unselected attribute and the list shows no target (or fails under strict missing-attribute handling). link is also marked sortable although it is an accessor, not a database column.

**Recommendation / cost:** Include url in the projection and define a real-column sort callback or remove sorting for link. Small.

**Regression check:** Render a URL item and sort the link column against the database.

### MENUS-02 [P2] Timeline callbacks still type UUID foreign keys as integers

Evidence: [nova/src/Menus/Livewire/MenuItemsList.php:91](../../nova/src/Menus/Livewire/MenuItemsList.php#L91); [nova/src/Menus/Livewire/MenuItemsList.php:92](../../nova/src/Menus/Livewire/MenuItemsList.php#L92).

The schema/model convention uses UUID strings. A timeline value for page_id/parent_id cannot satisfy ?int and can throw a TypeError when activity is viewed.

**Recommendation / cost:** Use nullable string or a guarded mixed adapter matching the package callback value. Small.

**Regression check:** Open activity for changing a page or parent with UUID identifiers.

### MENUS-03 [P2] Menu URL and hierarchy inputs are insufficiently validated

Evidence: [nova/src/Menus/Requests/StoreMenuItemRequest.php:19](../../nova/src/Menus/Requests/StoreMenuItemRequest.php#L19); [nova/src/Menus/Models/MenuItem.php:105](../../nova/src/Menus/Models/MenuItem.php#L105).

URL is required but not restricted to an allowed scheme; page and parent IDs have no exists/scope/cycle checks. An invalid page can break route generation, self-parenting can corrupt navigation, and dangerous URI schemes can become clickable content. HTML escaping alone does not make a javascript: URL safe.

**Recommendation / cost:** Validate allowed HTTP(S)/approved relative URLs, active public page references, same-menu parents, and acyclic hierarchy. Small to medium.

**Regression check:** Submit javascript: URLs, nonexistent/private pages, self/descendant parents and mismatched menu parents.

### MENUS-04 [P2] Cache refresh occurs inside deletion transaction

Evidence: [nova/src/Menus/Actions/DeleteMenuItem.php:23](../../nova/src/Menus/Actions/DeleteMenuItem.php#L23).

The shared cache is populated from uncommitted database state. A later failure/outer rollback can leave navigation cache describing changes that never committed; concurrent readers can observe stale repopulation.

**Recommendation / cost:** Invalidate/rebuild after successful outer commit, using the same strategy as Pages and Addons. Small.

**Regression check:** Wrap deletion in a transaction that rolls back and verify the resulting navigation cache matches persisted state.

## Domain consistency and maintenance

Menus manually filters bulk deletions while Notes/Roles use per-record authorization helpers. Prefer the established helper once failure/notification semantics are aligned. Controller view arrays are framework presentation adapters; keep domain payloads in MenuItemData.

## Test assessment

CRUD tests exist. Add URL projection/sort, UUID timeline, URL scheme/hierarchy, and rollback/cache consistency cases.
