# Forms audit

Date: 2026-10-22. Scope: `nova/src/Forms/`, recursively.

Form definition and publication already use focused actions. Submission persistence and dynamic input boundaries need correction.

## Coverage and structure

71 source files; 71 PHP files; 3,106 PHP lines. Inventory and static analysis cover this directory; manual review focuses on the workflows and boundaries cited below. This is a source audit, not a penetration test or load test. See [method and verification](README.md) and [full inventory](inventory.md).

Largest files (size is a review signal, not a defect):

- `nova/src/Forms/Livewire/DynamicForm.php`: 223 lines.
- `nova/src/Forms/Models/Form.php`: 193 lines.
- `nova/src/Forms/Livewire/FormsList.php`: 176 lines.

## Findings

### FORMS-01 [P1] Submission values are not scoped to the submitting form

Evidence: [nova/src/Forms/Actions/SyncFormSubmissionResponses.php:20](../../nova/src/Forms/Actions/SyncFormSubmissionResponses.php#L20); [nova/src/Forms/Livewire/DynamicForm.php:107](../../nova/src/Forms/Livewire/DynamicForm.php#L107).

SyncFormSubmissionResponses processes the entire mutable values array, looks up each UID globally, and dereferences the result. An unknown UID causes an error; a UID belonging to another form is accepted as a response field. Validation of known fields does not remove extra keys because the validated result is not used.

**Recommendation / cost:** Resolve all fields once through the submission’s form, reject unknown keys, and pass a typed FormResponses Bag. Medium.

**Regression check:** Submit an unknown UID and a UID from another form; assert 422-style validation and no partial submission. Measure query count with many fields.

### FORMS-02 [P1] Duplicating a form preserves field UIDs that publishing can reassign

Evidence: [nova/src/Forms/Actions/DuplicateForm.php:16](../../nova/src/Forms/Actions/DuplicateForm.php#L16); [nova/src/Forms/Actions/SyncDatabaseFormFields.php:19](../../nova/src/Forms/Actions/SyncDatabaseFormFields.php#L19).

DuplicateForm copies the JSON field definitions. SyncDatabaseFormFields matches only uid, then updates form_id. Publishing the duplicate can therefore move the original form’s field rows to the copy. This also compromises historical response-to-field associations.

**Recommendation / cost:** Generate fresh UIDs for duplicated fields and scope reconciliation by form_id. Decide explicitly how historical submissions survive field deletion. Medium.

**Regression check:** Duplicate a populated form, publish both, and assert their field rows and historical labels remain independent.

### FORMS-03 [P2] Editing a submission reports success without saving its values

Evidence: [nova/src/Forms/Livewire/DynamicForm.php:142](../../nova/src/Forms/Livewire/DynamicForm.php#L142); [nova/src/Forms/Actions/UpdateFormSubmission.php:15](../../nova/src/Forms/Actions/UpdateFormSubmission.php#L15).

DynamicForm passes values to an action whose handle method accepts only the submission and performs an empty update. It never calls SyncFormSubmissionResponses on the update path. The success notification and queued email can describe data that was not persisted.

**Recommendation / cost:** Create a transactional update-submission orchestrator that saves typed responses and schedules email after commit. Small.

**Regression check:** Edit an existing response and reload from the database; verify the email and persisted values agree.

### FORMS-04 [P2] Submission workflow lacks a single atomic and authorized boundary

Evidence: [nova/src/Forms/Livewire/DynamicForm.php:97](../../nova/src/Forms/Livewire/DynamicForm.php#L97); [nova/src/Forms/Livewire/DynamicForm.php:134](../../nova/src/Forms/Livewire/DynamicForm.php#L134); [nova/src/Forms/Policies/FormSubmissionPolicy.php:44](../../nova/src/Forms/Policies/FormSubmissionPolicy.php#L44).

DynamicForm performs collection, response syncing, and email orchestration itself. CreateFormSubmission commits before response syncing in this path. No submit-time status/eligibility check or update policy call appears; the policy currently denies updates, yet the component contains a separate edit workflow. Model identity protections should not be confused with permission checks.

**Recommendation / cost:** Choose the intended edit policy and enforce it in the component; recheck active/published/submissible state on submit. Move multi-step work to Bag-based orchestrators. Medium.

**Regression check:** Deactivate/unpublish between mount and submit; force response failure; revoke access before update; assert no orphan submission or email.

## Domain consistency and maintenance

Compared with Notes and Roles, Forms still passes associative business arrays through actions and mail. Dynamic field definitions can remain schema arrays at the Filament adapter, but submitted values should have a named Bag boundary. Keep the existing PublishFormManager pattern.

## Test assessment

Creation/designer tests exist; the selected creation suite passed. Add edit persistence, duplicate UID isolation, cross-form input, rollback, and permission-revocation cases.
