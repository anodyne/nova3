# Roles audit

Date: 2026-10-22. Scope: `nova/src/Roles/`, recursively.

Role CRUD uses small actions and transaction managers. Typed relationship payloads exist, but validation and transport independence lag behind.

## Coverage and structure

40 source files; 40 PHP files; 1,515 PHP lines. Inventory and static analysis cover this directory; manual review focuses on the workflows and boundaries cited below. This is a source audit, not a penetration test or load test. See [method and verification](README.md) and [full inventory](inventory.md).

Largest files (size is a review signal, not a defect):

- `nova/src/Roles/Livewire/RolesList.php`: 166 lines.
- `nova/src/Roles/Livewire/ManageUsers.php`: 88 lines.
- `nova/src/Roles/Models/Role.php`: 82 lines.

## Findings

### ROLES-01 [P2] Relationship assignments bypass request validation

Evidence: [nova/src/Roles/Requests/StoreRoleRequest.php:22](../../nova/src/Roles/Requests/StoreRoleRequest.php#L22); [nova/src/Roles/Data/RolePermissionsData.php:28](../../nova/src/Roles/Data/RolePermissionsData.php#L28); [nova/src/Roles/Data/RoleUsersData.php:28](../../nova/src/Roles/Data/RoleUsersData.php#L28); [nova/src/Roles/Actions/AssignRolePermissions.php:15](../../nova/src/Roles/Actions/AssignRolePermissions.php#L15).

The request validates role attributes but not assigned_permissions or assigned_users. Bags parse raw request fields directly and actions sync them. Invalid IDs, duplicate IDs or malformed arrays can reach persistence; the UI selection list is not validation.

**Recommendation / cost:** Normalize into Bags at the request boundary and validate UUID/existence/distinctness and any privilege-assignment rule. Small to medium.

**Regression check:** Submit missing, duplicate, malformed and unauthorized relationship IDs and ensure no partial role assignment.

### ROLES-02 [P2] Role user count is labeled active but includes inactive users

Evidence: [nova/src/Roles/Livewire/RolesList.php:64](../../nova/src/Roles/Livewire/RolesList.php#L64); [nova/src/Roles/Models/Role.php:68](../../nova/src/Roles/Models/Role.php#L68).

The user relationship has no active-state filter; the old filter is commented out. counts(user) therefore includes inactive/pending users while the table claims to show active users.

**Recommendation / cost:** Either constrain the count explicitly or change the label to match all assigned users. Small.

**Regression check:** Assign active and inactive users and check the displayed count.

### ROLES-03 [P3] Managers depend on HTTP requests rather than composite Bags

Evidence: [nova/src/Roles/Actions/CreateRoleManager.php:14](../../nova/src/Roles/Actions/CreateRoleManager.php#L14); [nova/src/Roles/Actions/UpdateRoleManager.php:14](../../nova/src/Roles/Actions/UpdateRoleManager.php#L14).

Actions are small and named well, but their orchestration cannot be invoked naturally from CLI, jobs or tests without fabricating a request. This directly conflicts with the requested transport-independent data-object boundary.

**Recommendation / cost:** Accept a role-change Bag containing RoleData, RolePermissionsData and RoleUsersData; keep response construction in controllers. Small.

**Regression check:** Invoke the manager with a Bag independently of HTTP and retain endpoint validation tests.

## Domain consistency and maintenance

Role CRUD is a good template once the request boundary is corrected. Roles uses authorizeIndividualRecords for bulk deletion while other domains manually filter and build counts; choose one consistent pattern with equivalent behavior. Locked-role restrictions should remain explicit domain rules rather than scattered UI checks.

## Test assessment

Role/default-role/permission tests exist. Add invalid relation payloads, active-count accuracy, and any intended restriction on assigning higher-privilege roles.
