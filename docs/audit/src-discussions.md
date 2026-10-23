# Discussions audit

Date: 2026-10-22. Scope: `nova/src/Discussions/`, recursively.

The domain uses focused actions and nested Bag inputs effectively, but authorization on reads, validation, and message delivery boundaries need attention.

## Coverage and structure

39 source files; 39 PHP files; 1,689 PHP lines. Inventory and static analysis cover this directory; manual review focuses on the workflows and boundaries cited below. This is a source audit, not a penetration test or load test. See [method and verification](README.md) and [full inventory](inventory.md).

Largest files (size is a review signal, not a defect):

- `nova/src/Discussions/Livewire/ComposeMessage.php`: 181 lines.
- `nova/src/Discussions/Livewire/MessageHistory.php`: 165 lines.
- `nova/src/Discussions/Models/Discussion.php`: 163 lines.

## Findings

### DISCUSSIONS-01 [P1] Authorize discussion reads before loading compose state

Evidence: [nova/src/Discussions/Livewire/ComposeMessage.php:160](../../nova/src/Discussions/Livewire/ComposeMessage.php#L160); [nova/src/Discussions/Livewire/ComposeMessage.php:50](../../nova/src/Discussions/Livewire/ComposeMessage.php#L50).

A supplied discussionId is looked up globally and mount copies its subject into public state without a view policy check. Reply and subject writes authorize, but those checks do not protect the earlier read. The admin layout mounts elegantly/livewire-modal 2.1.0, which renders a client-selected registered component and props without a discussion-membership gate. Browser-level reproduction remains outstanding; possession of an identifier must not grant access to a private conversation.

**Recommendation / cost:** Authorize membership before resolving or exposing the discussion, and lock the selected identifier. Low cost.

**Regression check:** Open compose with another conversation ID as a nonparticipant; assert denial and no subject disclosure.

### DISCUSSIONS-02 [P2] Bound and validate recipients, content, and subject

Evidence: [nova/src/Discussions/Livewire/ComposeMessage.php:36](../../nova/src/Discussions/Livewire/ComposeMessage.php#L36); [nova/src/Discussions/Livewire/ComposeMessage.php:145](../../nova/src/Discussions/Livewire/ComposeMessage.php#L145).

Recipients and content only have required validation. There are no element existence, active-user, uniqueness, or size constraints, and subject has no validation rule despite validateOnly. Catching all Throwable in submit also converts validation exceptions into generic failure notifications.

**Recommendation / cost:** Use explicit bounded input rules and let validation errors retain their normal Livewire response. Convert validated values into the existing Bags. Low cost.

**Regression check:** Reject missing/inactive recipients, invalid types, oversized messages, and oversized subjects with field errors.

### DISCUSSIONS-03 [P2] Load message history in bounded pages

Evidence: [nova/src/Discussions/Livewire/MessageHistory.php:52](../../nova/src/Discussions/Livewire/MessageHistory.php#L52); [nova/src/Discussions/Livewire/MessageHistory.php:82](../../nova/src/Discussions/Livewire/MessageHistory.php#L82).

The component eager loads every message before slicing the collection. The remainingMessagesLoaded UI flag therefore does not defer database work or memory use. Repeated renders grow with the entire conversation.

**Recommendation / cost:** Query the latest message and cursor/page older messages on demand; eager load authors for the visible page. Medium cost.

**Regression check:** A long conversation initially retrieves only the configured page and subsequent pages preserve ordering without duplicates.

### DISCUSSIONS-04 [P2] Separate durable reply creation from participant notification

Evidence: [nova/src/Discussions/Actions/SendMessage.php:15](../../nova/src/Discussions/Actions/SendMessage.php#L15); [nova/src/Discussions/Actions/StartDiscussion.php:18](../../nova/src/Discussions/Actions/StartDiscussion.php#L18).

SendMessage persists a reply and then notifies participants without its own transaction or delivery retry boundary. Notification failure can leave a durable reply behind a failed UI response, so retrying can duplicate it. StartDiscussion wraps the same operation in a database transaction, which does not make external delivery transactional.

**Recommendation / cost:** Define one orchestrator for durable writes and dispatch notifications after commit with retry-safe delivery. Keep small message/participant actions. Medium cost.

**Regression check:** Inject delivery failure, retry the operation, and assert one message and consistent recipient notification state.

## Domain consistency and maintenance

Nested DiscussionData, DiscussionMessageData, and DiscussionParticipantsData are stronger domain contracts than raw request payloads in Roles and Settings. Preserve them. The write-policy checks are also useful examples, but read authorization is less consistent than the parent discussion selection path. Avoid splitting trivial accessors into additional actions.

## Test assessment

Existing tests are not evidence that nonparticipant modal reads, malformed recipient payloads, notification failure, or bounded history are covered. The checks above are proposed regression tests; no new tests were added in this documentation-only audit.
