# Characters audit

Date: 2026-10-22. Scope: `nova/src/Characters/`, recursively.

Character creation uses useful small actions, but edit authorization is broader than ownership/assignment authorization.

## Coverage and structure

72 source files; 72 PHP files; 3,636 PHP lines. Inventory and static analysis cover this directory; manual review focuses on the workflows and boundaries cited below. This is a source audit, not a penetration test or load test. See [method and verification](README.md) and [full inventory](inventory.md).

Largest files (size is a review signal, not a defect):

- `nova/src/Characters/Models/Character.php`: 311 lines.
- `nova/src/Characters/Livewire/CharactersList.php`: 294 lines.
- `nova/src/Characters/Policies/CharacterPolicy.php`: 226 lines.

## Findings

### CHARACTERS-01 [P1] Ordinary character owners can submit privileged ownership changes

Evidence: [nova/src/Characters/Policies/CharacterPolicy.php:70](../../nova/src/Characters/Policies/CharacterPolicy.php#L70); [nova/src/Characters/Actions/UpdateCharacterManager.php:36](../../nova/src/Characters/Actions/UpdateCharacterManager.php#L36); [nova/src/Characters/Requests/UpdateCharacterRequest.php:19](../../nova/src/Characters/Requests/UpdateCharacterRequest.php#L19).

The update policy allows an active owner to edit their character. UpdateCharacterManager then unconditionally trusts assigned_users and primary_users, while the request only validates name/rank and biography. UI visibility does not limit these fields. An owner can submit additional users or primary flags without a distinct assignment authorization.

**Recommendation / cost:** Separate biography edits from administrative ownership/rank/position changes. Authorize assignment capabilities and validate every related UUID. Small to medium.

**Regression check:** As a nonadmin owner, submit another user’s ID and primary flag; assert no ownership escalation or reassignment.

### CHARACTERS-02 [P2] Primary-character uniqueness is not enforced by assignment workflows

Evidence: [nova/src/Characters/Actions/AssignCharacterOwners.php:20](../../nova/src/Characters/Actions/AssignCharacterOwners.php#L20); [nova/src/Characters/Actions/ResetPrimaryCharacter.php:14](../../nova/src/Characters/Actions/ResetPrimaryCharacter.php#L14); [nova/src/Characters/Actions/UpdateCharacterManager.php:36](../../nova/src/Characters/Actions/UpdateCharacterManager.php#L36).

AssignCharacterOwners sets primary flags directly. ResetPrimaryCharacter exists, but the reviewed create/update managers do not invoke it. Multiple primary characters per user can result, making first()-based consumers ambiguous.

**Recommendation / cost:** Make primary reassignment an atomic operation that clears prior flags, recalculates affected types, and locks per user. Medium.

**Regression check:** Assign a second primary character and race two assignments; assert the intended single-primary invariant.

### CHARACTERS-03 [P2] Avatar handling and dynamic biography boundaries inherit shared defects

Evidence: [nova/src/Characters/Actions/UpdateCharacterManager.php:53](../../nova/src/Characters/Actions/UpdateCharacterManager.php#L53); [nova/src/Characters/Actions/UpdateCharacterManager.php:66](../../nova/src/Characters/Actions/UpdateCharacterManager.php#L66).

Unvalidated image_path reaches the avatar action and the biography array reaches global UID lookup. Missing image input is interpreted as deletion. The manager also assumes characterFormSubmission exists, so imported or incomplete records can fail during ordinary edits.

**Recommendation / cost:** Reuse the secure upload Bag and form-response orchestrator; create a missing biography submission when valid. Medium, shared fixes.

**Regression check:** Edit an imported character without a submission, preserve an unchanged avatar, and reject foreign file paths/form-field UIDs.

## Domain consistency and maintenance

Unlike User update, Character update always syncs assignments, so missing fields detach owners while Users ignores empty fields. Define patch versus replacement semantics explicitly. Status and position-availability orchestration crosses models/actions; preserve a single authoritative path for each transition.

## Test assessment

There is broad creation/permission coverage. Extend it to owner-level field authorization, primary uniqueness, missing biographies, and assignment omission semantics.
