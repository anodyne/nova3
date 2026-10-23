# Departments audit

Date: 2026-10-22. Scope: `nova/src/Departments/`, recursively.

CRUD action boundaries are clear. Image handling, capacity invariants, and small validation mismatches are the main concerns.

## Coverage and structure

52 source files; 52 PHP files; 2,347 PHP lines. Inventory and static analysis cover this directory; manual review focuses on the workflows and boundaries cited below. This is a source audit, not a penetration test or load test. See [method and verification](README.md) and [full inventory](inventory.md).

Largest files (size is a review signal, not a defect):

- `nova/src/Departments/Livewire/PositionsList.php`: 216 lines.
- `nova/src/Departments/Livewire/DepartmentsList.php`: 192 lines.
- `nova/src/Departments/Models/Position.php`: 142 lines.

## Findings

### DEPARTMENTS-01 [P2] Department create/update can partially succeed on media failure

Evidence: [nova/src/Departments/Actions/CreateDepartmentManager.php:16](../../nova/src/Departments/Actions/CreateDepartmentManager.php#L16); [nova/src/Departments/Actions/UpdateDepartmentManager.php:16](../../nova/src/Departments/Actions/UpdateDepartmentManager.php#L16); [nova/src/Departments/Requests/StoreDepartmentRequest.php:37](../../nova/src/Departments/Requests/StoreDepartmentRequest.php#L37).

The managers write the department before calling media ingestion without a transaction or compensation. A file failure leaves a changed record despite a failed response. The input path also inherits the Media trust-boundary finding.

**Recommendation / cost:** Use a typed department-change Bag and the secure upload boundary, staging media before committing changes. Do not assume a DB transaction can undo filesystem deletion. Medium.

**Regression check:** Simulate failed upload on create/update; verify intended rollback and existing header preservation.

### DEPARTMENTS-02 [P2] Position duplication silently drops false and zero overrides

Evidence: [nova/src/Departments/Actions/DuplicatePosition.php:22](../../nova/src/Departments/Actions/DuplicatePosition.php#L22).

The default Collection.filter removes all false-like values. A requested available=0 or empty description is removed before forceFill, leaving the original value on the clone.

**Recommendation / cost:** Filter only deliberately absent values, or represent optional changes explicitly in a duplication Bag. Small.

**Regression check:** Duplicate with zero availability, empty description and inactive status; verify each explicit value.

### DEPARTMENTS-03 [P2] Availability accepts fractions and is not an assignment gate

Evidence: [nova/src/Departments/Requests/StorePositionRequest.php:19](../../nova/src/Departments/Requests/StorePositionRequest.php#L19); [nova/src/Departments/Actions/UpdatePositionAvailability.php:79](../../nova/src/Departments/Actions/UpdatePositionAvailability.php#L79); [nova/src/Characters/Actions/AssignCharacterPositions.php:17](../../nova/src/Characters/Actions/AssignCharacterPositions.php#L17).

The request uses numeric rather than integer for a slot count. Assignment occurs independently of decrement; the decrement silently does nothing at zero, so it cannot enforce capacity if availability is intended as a hard limit. Whether overbooking is prohibited is a product invariant to confirm.

**Recommendation / cost:** Use integer validation. If capacity is strict, reserve slots atomically before assignment; if advisory, document that semantic and test reconciliation. Small for validation, medium for capacity.

**Regression check:** Submit fractional availability and race assignments to the final slot; test increment/decrement across type and status transitions.

## Domain consistency and maintenance

Department managers lack the transactions used by Characters/Roles. DeletePosition combines pivot cleanup and deletion while its parent deletion wraps a transaction; standalone entrypoints should preserve the same invariant. Keep existing builders and avoid replacing them with a generic repository.

## Test assessment

Position availability tests provide a useful base. Add fractional input, concurrency if capacity is strict, explicit zero duplication, and media failure cases.
