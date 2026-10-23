# PublicSite audit

Date: 2026-10-22. Scope: `nova/src/PublicSite/`, recursively.

Public entrypoints are small, but visibility rules and account creation must be enforced independently of the UI.

## Coverage and structure

20 source files; 20 PHP files; 635 PHP lines. Inventory and static analysis cover this directory; manual review focuses on the workflows and boundaries cited below. This is a source audit, not a penetration test or load test. See [method and verification](README.md) and [full inventory](inventory.md).

Largest files (size is a review signal, not a defect):

- `nova/src/PublicSite/Requests/StoreApplicationRequest.php`: 98 lines.
- `nova/src/PublicSite/Controllers/ProcessContactFormController.php`: 50 lines.
- `nova/src/PublicSite/Livewire/PostsTimeline.php`: 49 lines.

## Findings

### PUBLICSITE-01 [P1] Public detail routes do not enforce publication and visibility

Evidence: [nova/src/PublicSite/Controllers/ShowStoryPostController.php:17](../../nova/src/PublicSite/Controllers/ShowStoryPostController.php#L17); [nova/src/PublicSite/Controllers/ShowCharacterBioController.php:15](../../nova/src/PublicSite/Controllers/ShowCharacterBioController.php#L15); [nova/src/PublicSite/Controllers/ShowStoryController.php:14](../../nova/src/PublicSite/Controllers/ShowStoryController.php#L14).

These controllers render route-bound models without checking published/current/visible status. The post controller also does not verify post.story_id equals the route story. Filtering the timeline or next/previous posts does not protect a direct detail request. The dynamic route registrar does not add scoped bindings.

**Recommendation / cost:** Use explicit public visibility scopes/policies and scope the post to its story. Return 404 for unpublished, hidden, or mismatched records. Small to medium.

**Regression check:** Request known draft/pending post IDs, hidden character IDs, and a post under a different story; assert 404 and no private body/biography.

### PUBLICSITE-02 [P1] Join-form password is required but discarded

Evidence: [nova/src/PublicSite/Requests/StoreApplicationRequest.php:23](../../nova/src/PublicSite/Requests/StoreApplicationRequest.php#L23); [nova/src/Applications/Actions/CreateApplicationFromJoinFormManager.php:78](../../nova/src/Applications/Actions/CreateApplicationFromJoinFormManager.php#L78); [nova/src/Users/Data/UserData.php:17](../../nova/src/Users/Data/UserData.php#L17).

The join manager passes userInfo into UserData, but UserData has no password field and strips extra parameters. CreateUser only persists the resulting Bag. The admin-password listener is registered for UserCreatedByAdmin, which the join flow does not dispatch. New applicants’ chosen passwords are therefore not installed.

**Recommendation / cost:** Use a dedicated registration Bag/action including a validated password and the existing hashed cast. Keep profile-edit data separate from credentials. Small to medium.

**Regression check:** Submit a new application, then verify Hash::check on the submitted password and sign in after acceptance.

### PUBLICSITE-03 [P1] Join flow trusts an existing email address as account identity

Evidence: [nova/src/Applications/Actions/CreateApplicationFromJoinFormManager.php:72](../../nova/src/Applications/Actions/CreateApplicationFromJoinFormManager.php#L72); [nova/src/PublicSite/Controllers/ProcessJoinFormController.php:17](../../nova/src/PublicSite/Controllers/ProcessJoinFormController.php#L17).

An unauthenticated submission can provide an existing email; the manager reuses that account without checking a password or authenticated ownership. This permits unsolicited character/application association and combines dangerously with unconditional account hiding on denial. It does not by itself establish login takeover.

**Recommendation / cost:** Require sign-in or a verified email challenge before associating an application with an existing account. Preserve generic responses to avoid enumeration. Medium.

**Regression check:** Submit using another user’s email without authentication and verify no application/character is linked to that user.

### PUBLICSITE-04 [P2] Abuse control and validation differ between contact and join

Evidence: [nova/src/PublicSite/Controllers/ProcessJoinFormController.php:23](../../nova/src/PublicSite/Controllers/ProcessJoinFormController.php#L23); [nova/src/PublicSite/Controllers/ProcessContactFormController.php:22](../../nova/src/PublicSite/Controllers/ProcessContactFormController.php#L22); [nova/src/PublicSite/Requests/StoreApplicationRequest.php:18](../../nova/src/PublicSite/Requests/StoreApplicationRequest.php#L18).

The controller adds a one-per-15-minute throttle keyed by raw submitted email, while the seeded route also has throttle:join, defined as 15 per minute per IP. Read-only route inspection confirmed that IP middleware is present. Varying email bypasses only the stricter controller limit, not all throttling; normalizing the key and adding a longer-window IP budget would tighten this boundary. Contact additionally uses a honeypot. Assigned positions and payload sizes are not adequately constrained, and the required password has no shared password-strength rule.

**Recommendation / cost:** Preserve the existing route IP throttle, normalize email keys, and consider a longer-window IP budget. Validate position existence/availability, size/type limits, and shared password rules. Convert the accepted request into a registration/application Bag. Small to medium.

**Regression check:** Vary emails from one client, use unavailable position IDs, and submit oversized/malformed nested fields.

## Domain consistency and maintenance

HandleContactForm takes a generic Request rather than a ContactData Bag. Keep HTTP handling in the controller and fan-out in an action. Public detail authorization should be explicit even when database-managed page middleware exists.

## Test assessment

Contact/join tests exist. Add direct hidden-resource requests, credential persistence, existing-account ownership, and rate-limit bypass coverage.
