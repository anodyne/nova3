# Pages audit

Date: 2026-10-22. Scope: `nova/src/Pages/`, recursively.

The page designer uses explicit design authorization, but the public preview and shared upload context bypass that care.

## Coverage and structure

86 source files; 86 PHP files; 4,731 PHP lines. Inventory and static analysis cover this directory; manual review focuses on the workflows and boundaries cited below. This is a source audit, not a penetration test or load test. See [method and verification](README.md) and [full inventory](inventory.md).

Largest files (size is a review signal, not a defect):

- `nova/src/Pages/Blocks/Block.php`: 413 lines.
- `nova/src/Pages/Blocks/FormSchema.php`: 376 lines.
- `nova/src/Pages/Livewire/PagesList.php`: 257 lines.

## Findings

### PAGES-01 [P1] Preview endpoint exposes unpublished pages without authorization

Evidence: [nova/src/Pages/Controllers/PreviewBasicPageController.php:14](../../nova/src/Pages/Controllers/PreviewBasicPageController.php#L14); [nova/routes/web.php:33](../../nova/routes/web.php#L33); [nova/src/Pages/Responses/PreviewBasicPageResponse.php:11](../../nova/src/Pages/Responses/PreviewBasicPageResponse.php#L11).

The preview route has ban middleware but no auth or design policy. The controller resolves any page key and renders its preview. Knowing a draft page key is sufficient to request its unpublished layout/content; the base controller supplies no guard.

**Recommendation / cost:** Require authenticated design permission or a short-lived signed preview explicitly issued to authorized users. Small.

**Regression check:** Request a draft preview as a guest and unrelated user; verify denial and no content leak.

### PAGES-02 [P2] Page designer upload context is global and truncates UUIDs

Evidence: [nova/src/Pages/Livewire/PageDesigner.php:92](../../nova/src/Pages/Livewire/PageDesigner.php#L92); [nova/src/Pages/Blocks/Block.php:332](../../nova/src/Pages/Blocks/Block.php#L332); [nova/src/Pages/Blocks/FormSchema.php:44](../../nova/src/Pages/Blocks/FormSchema.php#L44).

Every designer writes one shared cache key. Other sessions/tabs can overwrite it. Block then casts the UUID to int, collapsing many page directories to 0 or a numeric prefix, while FormSchema uses the full value. Upload paths differ between block implementations and can collide.

**Recommendation / cost:** Pass the locked page UUID directly into block/schema construction; remove global per-editor cache state. Keep it a string. Small to medium.

**Regression check:** Open two pages concurrently with nonnumeric UUID prefixes and verify distinct, correct upload paths in every block.

### PAGES-03 [P2] Advanced-page activity filtering and route-cache lifecycle are inconsistent

Evidence: [nova/src/Pages/Actions/RecachePages.php:18](../../nova/src/Pages/Actions/RecachePages.php#L18); [nova/src/Pages/Actions/UpdatePageManager.php:22](../../nova/src/Pages/Actions/UpdatePageManager.php#L22); [nova/routes/web.php:43](../../nova/routes/web.php#L43).

Basic pages are cached only when active, but advanced pages include inactive records and register routes. Page writes refresh application cache but do not rebuild an already compiled Laravel route cache. URI/middleware/status changes can therefore remain stale after deployment route caching.

**Recommendation / cost:** Define active-state semantics consistently and a deployment/runtime routing strategy for database-managed routes. Prefer stable catch-all resolution where feasible over rebuilding global routes on every edit. Medium.

**Regression check:** Deactivate an advanced page and update a URI with and without route caching; assert consistent behavior.

### PAGES-04 [P2] Page keys and URIs lack uniqueness and route-input constraints

Evidence: [nova/src/Pages/Requests/StorePageRequest.php:18](../../nova/src/Pages/Requests/StorePageRequest.php#L18); [nova/src/Pages/Actions/DuplicatePage.php:16](../../nova/src/Pages/Actions/DuplicatePage.php#L16).

Name/key/URI are only required. Duplicate route names or URIs can shadow pages, while a duplicate action can copy a route identity. Page metadata also controls controller resource and middleware through PageData, so allowed fields should align with page type and privilege.

**Recommendation / cost:** Validate unique keys/URIs and allowed verbs/resources by use case; use a duplicate-page Bag that requires new route identity. Small to medium.

**Regression check:** Create/duplicate conflicting routes and attempt to change protected routing fields on restricted pages.

## Domain consistency and maintenance

Page managers still receive Request objects and recache inside transactions, unlike pure Bag-based CRUD actions. SEO image handling also uses null-as-removal; align it with Media.ImageAction. Keep declarative block schemas as schema arrays, but remove shared mutable context.

## Test assessment

Designer/block tests are extensive. Add anonymous preview, UUID upload isolation, route-cache lifecycle, and route collision checks.
