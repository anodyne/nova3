# Notes audit

Date: 2026-10-22. Scope: `nova/src/Notes/`, recursively.

Notes is one of the leanest domains: small Bag-based actions, ownership policies, and current-user query scoping. Preserve that simplicity.

## Coverage and structure

25 source files; 25 PHP files; 870 PHP lines. Inventory and static analysis cover this directory; manual review focuses on the workflows and boundaries cited below. This is a source audit, not a penetration test or load test. See [method and verification](README.md) and [full inventory](inventory.md).

Largest files (size is a review signal, not a defect):

- `nova/src/Notes/Livewire/NotesList.php`: 122 lines.
- `nova/src/Notes/Controllers/NoteController.php`: 73 lines.
- `nova/src/Notes/Policies/NotePolicy.php`: 68 lines.

## Findings

### NOTES-01 [P2] Text validation permits values the Bag/database cannot store

Evidence: [nova/src/Notes/Requests/StoreNoteRequest.php:19](../../nova/src/Notes/Requests/StoreNoteRequest.php#L19); [nova/src/Notes/Data/NoteData.php:21](../../nova/src/Notes/Data/NoteData.php#L21).

Title is only required and content only nullable. Arrays can pass required and then fail Bag casting; oversized titles can fail database limits rather than return a useful validation error.

**Recommendation / cost:** Add string and schema-aligned max rules. Small.

**Regression check:** Submit array and oversized titles plus non-string content; expect field errors without a server exception.

### NOTES-02 [P3] Note data resolves its actor from ambient authentication

Evidence: [nova/src/Notes/Data/NoteData.php:25](../../nova/src/Notes/Data/NoteData.php#L25); [nova/src/Notes/Actions/CreateNote.php:15](../../nova/src/Notes/Actions/CreateNote.php#L15).

The nominal data object queries Auth and declares a nonnullable User return even in CLI/queue contexts. This hides an operational precondition from the action signature and makes automated callers harder to reason about.

**Recommendation / cost:** Pass User explicitly to CreateNote or include an explicitly constructed actor in a command Bag. Small; change when extending this workflow.

**Regression check:** Invoke creation without ambient Auth using an explicit user; keep ownership endpoint tests.

## Domain consistency and maintenance

Notes is a better example of small use-case boundaries than request-taking managers. Do not add managers for one-step operations solely for symmetry. Existing explicit ownership policy and scoped listing are strengths; arrays passed to Laravel views are adapter concerns, not a reason for wholesale DTO proliferation.

## Test assessment

Notes has CRUD and duplication tests. Retain ownership tests and add input shape/length cases; no performance rewrite is warranted without measurement.
