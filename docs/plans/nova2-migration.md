# Nova 2 migration requirements

During setup, a user may migrate their Nova 2 game to the Nova 3 database schema. The process MUST retain as much source data as possible, preserve relationships, and remain usable by non-technical users on supported hosting environments.

In this document, **migrations** are the action classes that migrate Nova 2 data into Nova 3. They are not Laravel schema migrations. An **import** is one migration process for a particular Nova 2 source and Nova 3 destination.

This document defines requirements only. It does not authorize an implementation review, architecture design, or implementation plan.

## Source and destination requirements

- Nova 2.7.13 is required to migrate data.
- The Nova 2 source database MUST use MySQL or MariaDB. Nova 2 does not support other database engines.
- When migrating from Nova 2, the Nova 3 destination MUST also use MySQL or MariaDB. Other destination database engines are outside this migration's supported scope.
- Migrations MUST import only the known Nova 2 tables and fields covered by the existing migration actions. User-added tables, columns, and other custom database additions MUST NOT be imported. Changes that make expected source data incompatible MUST follow the record failure requirements.
- The Nova 3 destination MUST be a fresh installation. This requirement is handled earlier in the setup process.
- Nova 2 is the source of truth until the migration is completed. Existing destination data being replaced by the import MUST be truncated before importing its replacement data.
- Destination truncation MUST NOT repeat in a way that removes successfully imported data during a retry or resume.
- Before starting, users MUST be instructed to put their Nova 2 application into maintenance mode. Migration requirements assume that source records remain unchanged from the start of the import through completion, including retries and resumes. Supporting concurrent source edits is outside this scope.

## Data preservation

- Migrations MUST NOT modify the Nova 2 source data.
- Preserve existing field mappings and transformation behavior unless a defect is demonstrated. Targeted refactoring is permitted where necessary to satisfy these requirements, including idempotency, bounded resource usage, DB-only access, and equivalent browser/queue behavior.
- The existing migration actions define acceptable intentional omissions and treatment of missing optional relationships. Preserve those rules unless a defect is demonstrated. An omission or missing optional relationship whose handling is not defined by the existing actions MUST be treated as an error and logged, rather than silently accepted or assigned a new fallback behavior.
- Migrations MUST preserve supported content and relationships. Unsupported data, invalid records, missing relationships, and intentional omissions MUST be accounted for and reported rather than silently discarded.
- Resuming an import MUST NOT delete or recreate successfully migrated data. Users SHOULD defer Nova 3 edits until migration is complete; a retry or resume MUST still skip successfully migrated records rather than overwrite them.

## Idempotency and recovery

- Every migration action MUST be safe to retry, whether invoked directly, through the browser, or by a queue worker.
- If a Nova 2 record has already been successfully migrated, it MUST be skipped. Its existing Nova 3 ID MUST remain stable. Repeated execution MUST NOT duplicate destination records, relationships, form responses, mappings, or other effects.
- A mapping MUST represent a successfully committed migration of the source record and its required related data. A partially processed record MUST NOT be treated as complete.
- Destination writes and their mappings MUST remain consistent after failures or interruptions. Retrying MUST safely complete unfinished work without repeating committed effects.
- Committed progress MUST survive request failures, page refreshes, browser closure, worker restarts, and queue redelivery.
- This process imports data; it does not continually synchronize the databases. Later Nova 2 changes to successfully migrated records MUST NOT be reapplied during a retry or resume.
- Steps without a single source-record identity, such as settings migration or post ordering, MUST also have defined completion and safe retry behavior.

## Ordering and dependencies

- Migration work MUST execute serially within an import, in dependency order. A step MUST finish processing its eligible records before the next step begins. Each dependent record MUST be processed only after its required prerequisite records have successfully committed.
- Multiple browser tabs, duplicate requests, multiple queue workers, or competing imports into the same destination MUST NOT cause overlapping migration writes.
- An unavailable, failed, or deselected prerequisite MUST NOT allow dependent work to proceed as though that prerequisite succeeded. The user MUST receive an explanation of the dependency and any resulting restriction.
- Dispatching work MUST NOT be treated as completing it.

## Record failures and continued processing

- An invalid record or a record that cannot be imported MUST NOT prevent processing of other eligible records. The failure MUST be logged with its source entity type, source ID where available, and reason, and processing MUST continue.
- If a required relationship cannot be resolved because its prerequisite record failed, is missing, or was not selected, the dependent record MUST be reported as unable to import. Other records whose prerequisites are satisfied MUST remain eligible for processing.
- Overall progress and the final result MUST show how many source records could not be imported, including records blocked by missing prerequisites. These records MUST NOT be counted as successfully imported.
- Completing a processing pass with record failures MUST be distinguished from successfully importing all selected data. Failed records MUST remain identifiable for investigation and safe retry.

## Execution modes

- Migrations MUST support browser-driven execution without a queue worker, scheduler, or command-line access.
- Each browser request MUST perform bounded work within supported hosting limits. The process MUST NOT depend on completing the entire import or an entire large migration step in one request.
- Browser-driven work may pause when the browser closes. Reopening the migration interface MUST allow the user to recover committed progress and safely resume unfinished work.
- Migrations MUST also support asynchronous execution by a queue worker. Once started, queued work MUST be able to continue without the browser remaining open.
- Queue configuration alone MUST NOT be presented as evidence that a worker is processing the import. The interface MUST distinguish waiting for processing from active progress and make stalled work visible.
- Both modes MUST apply the same transformations, dependency rules, idempotency guarantees, and completion criteria, and produce equivalent migrated data.
- Neither mode may promise that infrastructure never fails or times out. Both MUST recover safely from interruptions without losing committed progress.

## Resource limits and database access

- Browser-driven migration MUST work on shared hosting without a queue worker, with a 128 MB PHP memory limit and a 30-second request timeout. This is the hosting baseline for acceptance testing.
- Memory usage MUST remain within the 128 MB PHP limit, including application overhead. Memory consumption SHOULD be kept as low as practical; there is no separate numeric memory target below that limit.
- Each browser request MUST complete within 25 seconds under the supported hosting baseline, leaving headroom below the 30-second timeout. This is a per-request limit, not a limit on total migration duration or a target to keep every request running for 25 seconds.
- Migrations MUST support datasets ranging from 10 to at least 100,000 source rows with bounded memory usage and responsive progress reporting. Larger datasets may take longer, but MUST NOT require loading the entire dataset into memory.
- Resource limits MUST cover source reads, related records, ID mappings, job preparation, progress reporting, and destination writes. Large text fields and records with many relationships MUST be included in scale validation.
- Migration database reads and writes MUST use the `DB` facade and query builder. Migration execution, including helpers it invokes, MUST NOT instantiate or hydrate Eloquent models.
- Plain query-result objects, arrays, and non-Eloquent value objects are permitted. The prohibition concerns Eloquent model instances, not PHP objects generally.
- Required IDs, timestamps, serialized values, and related data MUST remain correct without relying on Eloquent model behavior.

## Mapping and progress tracking

- Source-to-destination mappings MUST be recorded in the `upgrade` table, identifying the entity type, original Nova 2 ID, and resulting Nova 3 ID. Legacy numeric IDs and destination UUID strings MUST retain their correct types.
- Source identities MUST be unambiguous within the supported import scope. Repeated execution MUST NOT create duplicate or conflicting mappings.
- Where one source record creates multiple destination entities, the required correspondence MUST remain traceable. Completion tracking MUST also account for steps without a simple old-ID/new-ID mapping.
- Execution status and recoverable progress MUST persist independently of the browser session. Whether this state also belongs in `upgrade` is an implementation decision, not a requirement of this document.
- Both execution modes MUST target a visible progress update once every three seconds while work is running and the migration interface is open, including the current step, committed successes, already migrated records, intentional skips, and failures. Updates MUST reflect actual committed progress; unchanged counts MUST NOT be inflated to suggest activity.
- The three-second progress-update target applies independently of the 25-second browser request limit. Requests remaining within their duration limit MUST NOT be treated as sufficient evidence that the progress-update target is met.
- Progress MUST reflect the selected source data and committed migration outcomes. Unrelated destination records and merely dispatched jobs MUST NOT count as completed migration work.
- The interface MUST distinguish successful completion, completion with reported omissions, failure, and work awaiting processing. Unresolved failures MUST NOT appear as full success.
- A final result MUST account for the selected source records and explain any data that was not migrated, with enough context to investigate or retry failures.

## Testing requirements

- Tests MUST support supplying individual Nova 2 records and verifying their resulting Nova 3 data, relationships, and `upgrade` mappings against the current destination schema.
- Coverage MUST include representative legacy variations, null or malformed values, missing dependencies, and records that produce multiple related destination records.
- Tests MUST verify that omissions and missing optional relationships follow the rules defined by the existing migration actions, and that cases without defined handling produce logged errors and appear in failure reporting.
- Tests MUST verify repeated action execution, stable destination IDs, duplicate prevention, interruption and retry, and preservation of already committed data.
- Tests MUST verify that initial destination truncation does not remove committed imports on retry or resume, and that record failures allow other eligible records to continue while accurately reporting records that could not be imported.
- Tests MUST verify dependency ordering, prevention of overlapping execution, accurate progress and completion reporting, and equivalent behavior in browser-driven and queued modes.
- Representative multi-step tests MUST verify relationships across migrations. Scale validation MUST cover bounded resource usage and large or relationship-heavy records; single-record tests alone are insufficient.
- Acceptance testing MUST exercise browser-driven migration under the shared-hosting baseline with no queue worker, a 128 MB PHP memory limit, and a 30-second request timeout. It MUST verify that requests complete within 25 seconds and record peak PHP memory usage for representative datasets up to at least 100,000 source rows.
- Acceptance testing MUST verify the three-second visible progress-update target in both browser-driven and queued modes. Total migration duration may vary with dataset size and hosting performance.
- Tests MUST verify that custom database additions are excluded and that incompatible changes to expected source data follow the defined failure-reporting behavior.
- Existing tests are evidence to preserve and extend, not an exemption from these requirements. This testing requirement concerns data migration actions and their execution, not Laravel schema migration files.
