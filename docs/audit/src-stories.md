# Stories audit

Date: 2026-10-22. Scope: `nova/src/Stories/`, recursively.

Stories has the largest domain surface. The locked SavePostDetails transaction is a good foundation, but component authorization and save orchestration are urgent.

## Coverage and structure

202 source files; 202 PHP files; 10,280 PHP lines. Inventory and static analysis cover this directory; manual review focuses on the workflows and boundaries cited below. This is a source audit, not a penetration test or load test. See [method and verification](README.md) and [full inventory](inventory.md).

Largest files (size is a review signal, not a defect):

- `nova/src/Stories/Models/Post.php`: 422 lines.
- `nova/src/Stories/Livewire/PostTypesList.php`: 390 lines.
- `nova/src/Stories/Livewire/PostComposer.php`: 278 lines.

## Findings

### STORIES-01 [P1] Child editor components can target another post

Evidence: [nova/src/Stories/Livewire/Concerns/InteractsWithPost.php:11](../../nova/src/Stories/Livewire/Concerns/InteractsWithPost.php#L11); [nova/src/Stories/Livewire/PostDetails.php:76](../../nova/src/Stories/Livewire/PostDetails.php#L76); [nova/src/Stories/Livewire/PostSummary.php:44](../../nova/src/Stories/Livewire/PostSummary.php#L44); [nova/src/Stories/Livewire/PostAuthors.php:78](../../nova/src/Stories/Livewire/PostAuthors.php#L78).

InteractsWithPost exposes an unlocked scalar ID. Child save handlers resolve that ID and mutate without a target policy check. Author and summary/rating/position writes have the same boundary. A parent controller’s authorization for the originally mounted post does not authorize a different ID in a child request. SavePostDetails’ contributor check only runs for positive word-count changes and is not authorization.

**Recommendation / cost:** Lock the ID and authorize the freshly loaded post in every mutation/read boundary. Validate author IDs and pivot fields server-side. Enforce lock ownership in the write action, inside the existing transaction. Medium.

**Regression check:** Mount for post A, change postId to B, call every save method and forged event, and assert B remains unchanged. Repeat after permissions/authorship are revoked.

### STORIES-02 [P1] Publishing and participant removal omit policy and required-field checks

Evidence: [nova/src/Stories/Livewire/PostPublish.php:110](../../nova/src/Stories/Livewire/PostPublish.php#L110); [nova/src/Stories/Livewire/PostPublish.php:148](../../nova/src/Stories/Livewire/PostPublish.php#L148); [nova/src/Stories/Policies/PostPolicy.php:65](../../nova/src/Stories/Policies/PostPolicy.php#L65).

The publish modal resolves an input postId, then publishes, reorders, and removes participants without invoking the available policy. Required-field validation lives in PostComposer.canPublish for UI feedback, not in publish(). Direct calls can bypass it.

**Recommendation / cost:** Authorize mount/read and each mutation; publish through a transactional action that validates the latest persisted post and permitted state transition. Small to medium.

**Regression check:** Call publish with a nonparticipant, an unauthorized post ID, a pending post, missing required content, and a foreign-story neighbor.

### STORIES-03 [P1] Save-and-finish redirects before child saves complete

Evidence: [nova/src/Stories/Livewire/PostComposer.php:244](../../nova/src/Stories/Livewire/PostComposer.php#L244); [nova/src/Stories/Livewire/PostComposer.php:190](../../nova/src/Stories/Livewire/PostComposer.php#L190); [nova/src/Stories/Livewire/PostComposer.php:88](../../nova/src/Stories/Livewire/PostComposer.php#L88).

save dispatches browser-delivered events to children. saveAndFinish immediately unlocks and redirects, while openForPublishing immediately opens a modal. Child writes occur in subsequent requests and are not awaited. This risks dropped edits, publishing stale content, and another author acquiring the lock before saving completes. A client-controlled completion counter is not a durable success condition.

**Recommendation / cost:** Prefer one SavePost orchestrator accepting a composite Bag. If retaining component saves, wait for identified acknowledgements and handle failures before unlock/navigation/publish; avoid counting anonymous events. Medium.

**Regression check:** Browser-test delayed/failed child requests, duplicate completion events, save-and-finish, and publishing immediately after an edit.

### STORIES-04 [P2] Application-level post locks are check-then-write

Evidence: [nova/src/Stories/Actions/LockPost.php:19](../../nova/src/Stories/Actions/LockPost.php#L19); [nova/src/Stories/Models/Post.php:233](../../nova/src/Stories/Models/Post.php#L233); [nova/src/Stories/Livewire/Concerns/InteractsWithPostLocks.php:23](../../nova/src/Stories/Livewire/Concerns/InteractsWithPostLocks.php#L23).

Two writers can see an unlocked stale model and both claim it. The data-save action serializes updates but does not reject another owner’s lock. checkLock also dereferences lastUpdate although the composer initializes it to null.

**Recommendation / cost:** Acquire/renew/release with conditional updates or a locked row and validate owner at save. Make the initial heartbeat null-safe. Medium.

**Regression check:** Race two lock acquisitions, save as a nonowner, renew an expired lock, and heartbeat before the first edit.

### STORIES-05 [P2] Story movement accepts cycles and unvalidated action plans

Evidence: [nova/src/Stories/Actions/MoveStory.php:15](../../nova/src/Stories/Actions/MoveStory.php#L15); [nova/src/Stories/Actions/DeleteStoriesManager.php:17](../../nova/src/Stories/Actions/DeleteStoriesManager.php#L17).

The deletion manager parses a generic Request into nested arrays and moves stories without rejecting self/descendant parents. Reverse input order is assumed to mean child-before-parent deletion. Malformed or reordered plans are silently skipped or can corrupt the hierarchy.

**Recommendation / cost:** Validate a typed deletion/move plan and reject cycles and contradictory targets; determine dependency order from the graph, not request order. Medium.

**Regression check:** Move a story into itself or a descendant; shuffle a mixed move/delete plan; verify preserved posts/children and consistent deletion counts.

## Domain consistency and maintenance

Extract persistence/orchestration from Post model methods such as participant removal and locking; keep relationships, casts, and small derived attributes. Avoid a wholesale domain rewrite: introduce secure SavePost and PublishPost boundaries first. Compared with Forms/Pages designers, child post editors lack authorization at save. UpdatePost accepts any Bag, weakening the otherwise typed operation contracts.

## Test assessment

Selected PostDetails/PostPublish tests passed, but include unguarded mount and successful publication of empty content. They do not cover hostile IDs, browser save ordering, or lock races. Keep existing tests and add failure-boundary cases.
