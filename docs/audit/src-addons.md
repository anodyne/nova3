# Addons audit

Date: 2026-10-22. Scope: `nova/src/Addons/`, recursively.

The domain separates basic CRUD, but lifecycle operations span database, files, executable extension code, and cache without a consistent failure boundary.

## Coverage and structure

50 source files; 44 PHP files; 2,326 PHP lines. Inventory and static analysis cover this directory; manual review focuses on the workflows and boundaries cited below. This is a source audit, not a penetration test or load test. See [method and verification](README.md) and [full inventory](inventory.md).

Largest files (size is a review signal, not a defect):

- `nova/src/Addons/Livewire/AddonsList.php`: 438 lines.
- `nova/src/Addons/Actions/SetupAddonDirectory.php`: 176 lines.
- `nova/src/Addons/Genre.php`: 155 lines.

## Findings

### ADDONS-01 [P1] Uninstalling one rank set deletes the shared rank library

Evidence: [nova/src/Addons/Concerns/MovesRankImages.php:61](../../nova/src/Addons/Concerns/MovesRankImages.php#L61); [nova/src/Addons/Actions/DeleteAddon.php:16](../../nova/src/Addons/Actions/DeleteAddon.php#L16).

uninstallRankImages deletes every file and directory on the ranks disk. Deleting any rank addon calls its uninstall script regardless of which files it installed. It can erase images from other addons or custom uploads. Genre uninstall also deletes all departments, positions and rank records with foreign-key constraints disabled.

**Recommendation / cost:** Track installed asset ownership or a manifest and delete only owned files; distinguish deleting addon metadata from intentionally resetting the entire game genre. Make the destructive scope explicit in the UI. Medium.

**Regression check:** Install two sets plus a custom image, uninstall/delete one, and verify unrelated assets survive. Test genre failure without corrupting references.

### ADDONS-02 [P2] Scaffolding accepts unsafe identifiers and does not create its install manifest

Evidence: [nova/src/Addons/Actions/SetupAddonDirectory.php:23](../../nova/src/Addons/Actions/SetupAddonDirectory.php#L23); [nova/src/Addons/Actions/SetupAddonDirectory.php:83](../../nova/src/Addons/Actions/SetupAddonDirectory.php#L83); [nova/src/Addons/Requests/StoreAddonRequest.php:22](../../nova/src/Addons/Requests/StoreAddonRequest.php#L22).

Location/name values are inserted into generated PHP namespaces/classes without identifier validation. createAddonInstallFile exists but is never called by handle or the type-specific setup methods, unlike the theme scaffolder. The new addon therefore lacks the manifest used by discovery/install.

**Recommendation / cost:** Validate namespace identifiers, generate manifests with proper serialization, and call manifest creation from the scaffold sequence. Keep database and filesystem rollback/cleanup explicit. Small to medium.

**Regression check:** Scaffold every addon type, parse its generated PHP and JSON, verify discovery after removal of the database record, and simulate partial failure.

### ADDONS-03 [P2] Repository data objects perform synchronous network calls

Evidence: [nova/src/Addons/Data/AddonRepository.php:25](../../nova/src/Addons/Data/AddonRepository.php#L25); [nova/src/Addons/Data/AddonRepository.php:42](../../nova/src/Addons/Data/AddonRepository.php#L42).

A Bag representing repository configuration also fetches release data and returns heterogeneous arrays/mixed values. This hides side effects in a data contract and makes cached version checks harder to fake or recover independently.

**Recommendation / cost:** Move fetch/normalize behavior to a version-fetch action returning a typed release Bag; add timeout, response validation and bounded retry appropriate to read-only requests. Medium.

**Regression check:** Exercise timeout, non-JSON, 404, absent release tag, and successful responses without live network access.

### ADDONS-04 [P2] Missing addon class prevents metadata cleanup

Evidence: [nova/src/Addons/Models/Addon.php:72](../../nova/src/Addons/Models/Addon.php#L72); [nova/src/Addons/Models/Addon.php:99](../../nova/src/Addons/Models/Addon.php#L99).

getAddonClass explicitly returns null for missing/invalid addon code, while runScript dereferences it. DeleteAddon invokes uninstall before deleting metadata, so removing broken or manually deleted addon code can make the database entry undeletable.

**Recommendation / cost:** Handle missing code with an explicit cleanup policy and diagnostic result; do not silently claim the uninstall script ran. Small.

**Regression check:** Remove addon files, then delete the record; verify predictable cleanup and audit feedback.

## Domain consistency and maintenance

CreateAddonManager accepts a FormRequest; InstallAddon accepts a path and builds Bags, while lifecycle behavior remains in BaseAddon subclasses and AddonsList callbacks. Use focused lifecycle actions for application-controlled orchestration while preserving extension hooks. Authorization on nested modal actions should be tested directly rather than assumed from the parent action.

## Test assessment

Addon and genre tests exist. Extend them to asset ownership, malformed manifests, absent classes, and failure recovery; do not execute real extension scripts during audit validation.
