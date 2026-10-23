# Media audit

Date: 2026-10-22. Scope: `nova/src/Media/`, recursively.

The shared image action has useful explicit operation states, but its trust boundary is the highest-risk issue in this domain.

## Coverage and structure

10 source files; 10 PHP files; 454 PHP lines. Inventory and static analysis cover this directory; manual review focuses on the workflows and boundaries cited below. This is a source audit, not a penetration test or load test. See [method and verification](README.md) and [full inventory](inventory.md).

Largest files (size is a review signal, not a defect):

- `nova/src/Media/Livewire/UploadImage.php`: 154 lines.
- `nova/src/Media/Actions/UploadImage.php`: 82 lines.
- `nova/src/Media/Livewire/UploadAvatar.php`: 62 lines.

## Findings

### MEDIA-01 [P1] Client-supplied filesystem paths reach media ingestion

Evidence: [nova/src/Media/Actions/UploadImage.php:37](../../nova/src/Media/Actions/UploadImage.php#L37); [nova/src/Departments/Requests/StoreDepartmentRequest.php:37](../../nova/src/Departments/Requests/StoreDepartmentRequest.php#L37); [nova/src/Users/Actions/UploadUserAvatar.php:22](../../nova/src/Users/Actions/UploadUserAvatar.php#L22).

HTTP form fields are converted directly into local paths and passed to Media Library. No upload ownership, canonical-root, or expiry check is visible in these call paths. Collection MIME restrictions reduce which files can be copied, but do not establish that the caller uploaded the file. Avatar and SEO actions repeat this boundary. This is a confirmed missing boundary; exposure of any particular sensitive file depends on MIME acceptance and disk configuration.

**Recommendation / cost:** Use a validated temporary-upload token resolved server-side to a file owned by the current user. Carry token and operation in a Bag. Validate MIME/size at the consuming boundary; do not rely on the earlier Livewire upload request. Medium, shared fix.

**Regression check:** Attempt another user’s upload token, a traversal path, an absolute path, an expired token, and a valid upload; ensure rejected files are neither copied nor deleted.

### MEDIA-02 [P2] Replacement destroys the old image before accepting the new one

Evidence: [nova/src/Media/Actions/UploadImage.php:63](../../nova/src/Media/Actions/UploadImage.php#L63).

clearMediaCollection precedes addMedia. An invalid file, conversion error, or storage failure loses the existing image; a surrounding database transaction cannot restore filesystem bytes.

**Recommendation / cost:** Stage and validate replacement before deleting old media; use the package single-file behavior where it provides the desired failure semantics. Small to medium.

**Regression check:** Force storage/MIME failure and verify the existing image remains available.

### MEDIA-03 [P2] Crop uploads bypass component-specific image validation

Evidence: [nova/src/Media/Livewire/AvatarEditor.php:20](../../nova/src/Media/Livewire/AvatarEditor.php#L20); [nova/src/Media/Livewire/UploadImage.php:37](../../nova/src/Media/Livewire/UploadImage.php#L37).

AvatarEditor writes any TemporaryUploadedFile to the public disk without its own image/size validation. UploadImage explicitly allows SVG while its support text only lists raster formats. Global temporary-upload limits are not an image policy. Unsanitized SVG served on the application origin needs a deliberate content-security decision.

**Recommendation / cost:** Validate cropped output as an approved raster format before public storage; either reject SVG or sanitize and serve it safely. Small.

**Regression check:** Submit non-image and oversized crop output; check SVG behavior and cleanup of abandoned cropped files.

## Domain consistency and maintenance

Reuse the explicit ImageAction contract in Users, Characters, Pages, Settings, and Departments. Remove the competing “null path means delete” convention. Keep raw arrays only in package adapters, not upload use-case contracts.

## Test assessment

No dedicated Media feature-test directory was found. Existing avatar tests exercise valid paths and removal but do not establish upload ownership.
