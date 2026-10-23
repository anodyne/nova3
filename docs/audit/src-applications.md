# Applications audit

Date: 2026-10-22. Scope: `nova/src/Applications/`, recursively.

There is substantial action reuse and explicit decision authorization, but reviewer identity, state transitions, and account lifecycle require attention.

## Coverage and structure

46 source files; 46 PHP files; 2,359 PHP lines. Inventory and static analysis cover this directory; manual review focuses on the workflows and boundaries cited below. This is a source audit, not a penetration test or load test. See [method and verification](README.md) and [full inventory](inventory.md).

Largest files (size is a review signal, not a defect):

- `nova/src/Applications/Actions/CreateApplicationFromJoinFormManager.php`: 141 lines.
- `nova/src/Applications/Livewire/ApplicationReviewModal.php`: 132 lines.
- `nova/src/Applications/Models/Application.php`: 125 lines.

## Findings

### APPLICATIONS-01 [P1] A reviewer can select another reviewer’s identity

Evidence: [nova/src/Applications/Livewire/ApplicationReviewModal.php:50](../../nova/src/Applications/Livewire/ApplicationReviewModal.php#L50); [nova/src/Applications/Livewire/ApplicationReviewModal.php:85](../../nova/src/Applications/Livewire/ApplicationReviewModal.php#L85); [nova/src/Applications/Policies/ApplicationPolicy.php:83](../../nova/src/Applications/Policies/ApplicationPolicy.php#L83).

The modal accepts an optional User and resolves the review by that owner. The vote policy checks the authenticated user’s own eligibility for the application, not permission to act as the supplied user. Locked properties preserve the supplied identity after mount; they do not authorize the initial identity. An eligible reviewer opening the modal with another reviewer can target that reviewer’s vote.

**Recommendation / cost:** Use Auth::user as the review owner. If proxy voting is intentional, give it a separate explicit policy and audit actor/subject fields. Small.

**Regression check:** As reviewer A, open with reviewer B and attempt saving; B’s vote and form responses must remain unchanged.

### APPLICATIONS-02 [P1] Decision authorization is checked before the transaction without locking

Evidence: [nova/src/Applications/Actions/AcceptApplicationManager.php:27](../../nova/src/Applications/Actions/AcceptApplicationManager.php#L27); [nova/src/Applications/Actions/DenyApplicationManager.php:22](../../nova/src/Applications/Actions/DenyApplicationManager.php#L22).

Both managers check the pending state on an existing model before opening a transaction. Two requests can both pass, activate/hide records, overwrite the decision, and send contradictory notifications. A transaction alone does not serialize this check.

**Recommendation / cost:** Reload and lock the application inside the transaction, then authorize the fresh pending state. Schedule external notifications after commit and make duplicate decisions harmless. Medium.

**Regression check:** Run competing accept/deny requests and a repeated acceptance; expect exactly one decision and one notification sequence.

### APPLICATIONS-03 [P1] Denying a new-character application hides an existing account

Evidence: [nova/src/Applications/Actions/DenyApplicationManager.php:27](../../nova/src/Applications/Actions/DenyApplicationManager.php#L27); [nova/src/Applications/Actions/CreateApplicationFromJoinFormManager.php:74](../../nova/src/Applications/Actions/CreateApplicationFromJoinFormManager.php#L74).

Applications can be attached to an existing user, including an active user. Denial unconditionally invokes HideUser on that account. The character decision can therefore change the lifecycle of an established account and its other characters.

**Recommendation / cost:** Record whether the application created the account, or only hide an account still pending under this application’s ownership. Medium.

**Regression check:** Deny an existing active user’s additional-character application and verify the account and other characters remain active.

### APPLICATIONS-04 [P2] Repeated reviews create additional submissions and skip dynamic validation

Evidence: [nova/src/Applications/Livewire/ApplicationReviewModal.php:99](../../nova/src/Applications/Livewire/ApplicationReviewModal.php#L99); [nova/src/Applications/Livewire/ApplicationReviewModal.php:108](../../nova/src/Applications/Livewire/ApplicationReviewModal.php#L108).

Mount reads the first matching submission; save always creates a new one after persisting the vote. The modal does not validate values against the review form’s dynamic rules. With vote changing enabled, history accumulates ambiguously and later reads may show old responses. Response failure can leave a saved vote.

**Recommendation / cost:** Use a transactional review orchestrator with validated FormResponses and update-or-create keyed by application, reviewer, and form. Medium.

**Regression check:** Save twice with vote changing enabled; assert one current submission, current values, required-field enforcement, and rollback on failure.

## Domain consistency and maintenance

Decision managers authorize internally, while most CRUD managers rely on their entrypoints. Make that contract explicit. The join manager and CreateApplicationManager combine several workflows and accept Request/array payloads; compose smaller Bag-based actions for account resolution, biography submission, discussion setup, and reviewer assignment.

## Test assessment

Decision tests passed in the selected run. Existing success cases do not prove concurrent decisions or reviewer-identity isolation.
