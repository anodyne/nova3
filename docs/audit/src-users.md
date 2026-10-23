# Users audit

Date: 2026-10-22. Scope: `nova/src/Users/`, recursively.

Users has useful policy coverage and separate lifecycle actions. Relationship clearing, credential handling, and account-form persistence are inconsistent.

## Coverage and structure

125 source files; 125 PHP files; 5,432 PHP lines. Inventory and static analysis cover this directory; manual review focuses on the workflows and boundaries cited below. This is a source audit, not a penetration test or load test. See [method and verification](README.md) and [full inventory](inventory.md).

Largest files (size is a review signal, not a defect):

- `nova/src/Users/Livewire/UsersList.php`: 379 lines.
- `nova/src/Users/Models/User.php`: 264 lines.
- `nova/src/Users/Livewire/BansList.php`: 178 lines.

## Findings

### USERS-01 [P2] Empty assignment lists cannot clear roles or characters

Evidence: [nova/src/Users/Actions/UpdateUserManager.php:21](../../nova/src/Users/Actions/UpdateUserManager.php#L21); [nova/src/Users/Actions/UpdateUserManager.php:25](../../nova/src/Users/Actions/UpdateUserManager.php#L25).

Both syncs run only for nonempty input. Removing the last role/character in the UI submits an empty list and skips synchronization, retaining the old assignment. Omitted fields and intentionally empty collections are conflated.

**Recommendation / cost:** Model presence explicitly in an update Bag and sync an explicitly supplied empty collection. Small.

**Regression check:** Remove the last role and character, then test omitted fields separately; assert empty versus unchanged semantics.

### USERS-02 [P2] Detached characters retain stale type

Evidence: [nova/src/Users/Actions/SyncUserCharacters.php:43](../../nova/src/Users/Actions/SyncUserCharacters.php#L43).

Only the new assignment list gets type recalculation. Detached characters may keep Primary/Secondary status even after their last active owner is removed.

**Recommendation / cost:** Recalculate the union of previous and new IDs, and reconcile position availability where type changes affect it. Small to medium.

**Regression check:** Detach the sole owner and switch primary character; assert both old and new character types and availability.

### USERS-03 [P2] Saving account details clears the existing avatar and replaces preferences

Evidence: [nova/src/Users/Livewire/MyAccountForm.php:145](../../nova/src/Users/Livewire/MyAccountForm.php#L145); [nova/src/Users/Actions/UploadUserAvatar.php:14](../../nova/src/Users/Actions/UploadUserAvatar.php#L14); [nova/src/Users/Livewire/MyAccountForm.php:124](../../nova/src/Users/Livewire/MyAccountForm.php#L124).

An ordinary account save with croppedImage unset calls the avatar action with null, which deletes existing media. The form also replaces the preferences payload with only its visible fields rather than updating the existing preference Bag. Avatar preservation is a concrete defect; loss of additional preferences depends on their current fields.

**Recommendation / cost:** Use explicit ImageAction.Unchanged/Remove and update the existing UserPreferences via with(). Move persistence to a typed account-update action. Small.

**Regression check:** Change only the name with an existing avatar and non-form preferences; verify all unrelated data survives.

### USERS-04 [P1] Credential creation emails plaintext passwords and is retry-sensitive

Evidence: [nova/src/Users/Listeners/GeneratePassword.php:19](../../nova/src/Users/Listeners/GeneratePassword.php#L19); [nova/src/Users/Listeners/GeneratePassword.php:23](../../nova/src/Users/Listeners/GeneratePassword.php#L23).

The queued listener generates and writes a password, then emails it. A mail failure/retry generates another password and can invalidate a credential already delivered. Mail stores a reusable secret outside the authentication system.

**Recommendation / cost:** Send a one-time password setup/reset link using Laravel’s broker. Make invitation delivery retry-safe and avoid changing an established password during retries. Medium.

**Regression check:** Retry after a notification failure and verify the same account remains accessible with a valid setup flow and no plaintext password payload.

### USERS-05 [P2] Account validation is weaker than other credential paths

Evidence: [nova/src/Users/Livewire/MyAccountForm.php:62](../../nova/src/Users/Livewire/MyAccountForm.php#L62).

The account form lacks email uniqueness validation, a password-strength rule, and a timezone rule. An existing email can reach a database constraint as an exception; arbitrary timezone strings can fail later date formatting. The newPassword rule is only sometimes.

**Recommendation / cost:** Reuse the application password rules and validate unique email ignoring the current model and timezone membership. Small.

**Regression check:** Use another account’s email, an invalid timezone, and a weak password; expect field errors and no changes.

## Domain consistency and maintenance

Controllers are generally thin, but MyAccountForm contains its own update workflow and UserModerationList writes directly in column callbacks. Create/Update managers accept Requests. Standardize typed action contracts incrementally, keeping scoped notification preference queries as a good example.

## Test assessment

Account tests passed in the selected run, with two todos in the combined run. Existing edit tests cover adding assignments but not clearing the final assignment or preserving an unchanged avatar.
