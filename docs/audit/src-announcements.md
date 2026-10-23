# Announcements audit

Date: 2026-10-22. Scope: `nova/src/Announcements/`, recursively.

Announcements uses focused actions and chunked fan-out, but moderation and publication side effects are inconsistent with Stories.

## Coverage and structure

29 source files; 29 PHP files; 1,198 PHP lines. Inventory and static analysis cover this directory; manual review focuses on the workflows and boundaries cited below. This is a source audit, not a penetration test or load test. See [method and verification](README.md) and [full inventory](inventory.md).

Largest files (size is a review signal, not a defect):

- `nova/src/Announcements/Livewire/AnnouncementsList.php`: 180 lines.
- `nova/src/Announcements/Models/Announcement.php`: 114 lines.
- `nova/src/Announcements/Policies/AnnouncementPolicy.php`: 82 lines.

## Findings

### ANNOUNCEMENTS-01 [P2] Announcement moderation uses the user’s combined moderation flag

Evidence: [nova/src/Announcements/Actions/ApplyAnnouncementModeration.php:15](../../nova/src/Announcements/Actions/ApplyAnnouncementModeration.php#L15); [nova/src/Users/Data/UserModerations.php:27](../../nova/src/Users/Data/UserModerations.php#L27).

A user moderated only for posts is treated as moderated for announcements. Stories explicitly checks moderatedOn(posts), so the two resource-specific settings have inconsistent effects.

**Recommendation / cost:** Read moderations.announcements for announcement publication. Small.

**Regression check:** Exercise all four announcement/post moderation flag combinations.

### ANNOUNCEMENTS-02 [P2] Ordinary edits resend publication notifications and reset read state

Evidence: [nova/src/Announcements/Actions/UpdateAnnouncement.php:33](../../nova/src/Announcements/Actions/UpdateAnnouncement.php#L33); [nova/src/Announcements/Actions/NotifyUsers.php:45](../../nova/src/Announcements/Actions/NotifyUsers.php#L45).

Every update that ends in Published redispatches publication and fan-out, even if already published. The upsert resets is_seen for other users. A typo correction can email everyone and mark their announcement unread again. Confirm whether reannouncement is an explicit product requirement.

**Recommendation / cost:** Dispatch first-publication side effects on a real transition; model intentional reannouncement separately. Small.

**Regression check:** Edit a published announcement and verify chosen notification/read-state semantics; verify initial publication still notifies once.

### ANNOUNCEMENTS-03 [P2] Notifications run inside the publication transaction

Evidence: [nova/src/Announcements/Actions/CreateAnnouncement.php:18](../../nova/src/Announcements/Actions/CreateAnnouncement.php#L18); [nova/src/Announcements/Actions/ApproveAnnouncement.php:28](../../nova/src/Announcements/Actions/ApproveAnnouncement.php#L28); [nova/src/Announcements/Listeners/SendAnnouncementPublishedNotificationToDiscord.php:26](../../nova/src/Announcements/Listeners/SendAnnouncementPublishedNotificationToDiscord.php#L26).

Publication performs external notification work before commit. Mail/webhook failure can roll back the announcement after another recipient has already received it, and fan-out extends transaction duration. NotifyUsers also relies on Auth::user, which prevents safe queue/CLI reuse.

**Recommendation / cost:** Pass an explicit actor and dispatch after-commit notification work with retry-safe delivery semantics. Medium.

**Regression check:** Force mail/webhook failure and transaction rollback; ensure recipients are not notified of rolled-back publication and retries do not duplicate delivery.

## Domain consistency and maintenance

The models and CRUD actions are generally focused. AnnouncementData resolves Auth internally; prefer explicit actor input like SavePostDetails. Align per-resource moderation and transition notification semantics with Stories without creating a generic publication framework.

## Test assessment

Approval and notification tests exist; add cross-resource moderation flags, published-to-published edits, and rollback/retry behavior.
