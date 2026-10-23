# Onboarding audit

Date: 2026-10-22. Scope: `nova/src/Onboarding/`, recursively.

Onboarding is small and readable. Ownership, completion invariants, and repeated initialization need explicit semantics.

## Coverage and structure

33 source files; 33 PHP files; 1,035 PHP lines. Inventory and static analysis cover this directory; manual review focuses on the workflows and boundaries cited below. This is a source audit, not a penetration test or load test. See [method and verification](README.md) and [full inventory](inventory.md).

Largest files (size is a review signal, not a defect):

- `nova/src/Onboarding/Livewire/OnboardingDetail.php`: 77 lines.
- `nova/src/Onboarding/Enums/OnboardingProcess.php`: 69 lines.
- `nova/src/Onboarding/Onboarding/OnboardingChecklist.php`: 65 lines.

## Findings

### ONBOARDING-01 [P2] Completion trusts the client’s timing and checklist state

Evidence: [nova/src/Onboarding/Livewire/OnboardingDetail.php:30](../../nova/src/Onboarding/Livewire/OnboardingDetail.php#L30); [nova/src/Onboarding/Livewire/OnboardingDetail.php:41](../../nova/src/Onboarding/Livewire/OnboardingDetail.php#L41); [nova/src/Onboarding/Actions/FinishOnboarding.php:13](../../nova/src/Onboarding/Actions/FinishOnboarding.php#L13).

finish marks the record complete without validating required steps; updatedStepsData writes arbitrary keys/values from the public array. The locked model protects identity after mount but neither method checks current ownership. This may be acceptable if every checklist is intentionally self-attested; that intent should be explicit.

**Recommendation / cost:** Authorize ownership, validate the permitted checklist keys/boolean values, and enforce required server-derived steps where applicable. Small.

**Regression check:** Call finish before required steps, submit unknown keys, and invoke as another user; verify the intended policy.

### ONBOARDING-02 [P2] Starting onboarding is not idempotent

Evidence: [nova/src/Onboarding/Actions/StartOnboarding.php:19](../../nova/src/Onboarding/Actions/StartOnboarding.php#L19).

Every call creates another process row for the same user. Retried setup/application orchestration can duplicate the checklist and dashboard prompts unless a database constraint rejects it. A transaction does not deduplicate repeated calls.

**Recommendation / cost:** Use a deliberate user/process identity and firstOrCreate/upsert backed by an appropriate uniqueness rule if only one process is intended. Small to medium.

**Regression check:** Start the same process twice and concurrently; verify one checklist or explicitly supported multiple runs.

### ONBOARDING-03 [P3] Checklist percentage assumes at least one step

Evidence: [nova/src/Onboarding/Onboarding/OnboardingChecklist.php:37](../../nova/src/Onboarding/Onboarding/OnboardingChecklist.php#L37).

The abstract checklist accepts any steps list but divides by total without handling zero. Current concrete checklists may all be nonempty; an empty extension/configuration will fail.

**Recommendation / cost:** Define empty-checklist completion semantics and guard the denominator. Small.

**Regression check:** Use an empty checklist and assert the documented result.

## Domain consistency and maintenance

StartOnboarding already accepts a typed enum and User rather than a Request. Keep the checklist hierarchy; avoid extracting each trivial step into another action. Use a Bag for persisted checklist state at the boundary if adopting the user’s strict no-business-array rule.

## Test assessment

Start/finish tests exist. Add ownership, retry/idempotency and empty-list behavior; distinguish self-attested steps from enforced prerequisites.
