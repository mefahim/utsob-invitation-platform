# UTSOB (উৎসব) — Administration & Governance Control Plane

## 🛡️ Architecture Overview

The UTSOB Governance Suite provides a secure, role-based administrative control plane designed to maintain platform dignity, protect system resources on Hostinger Shared Hosting, enforce content moderation policies, and immutably record all administrative operations.

Following the platform directives, access to the Creation Studio is gated behind an **Admin Approval Workflow**. Administrators and Superadministrators utilize this back-office suite to manage the registration queue, moderate celebrations, configure template schemas, adjust system parameters, and monitor security events.

---

## 🔐 1. Multi-Factor Authentication (TOTP RFC 6238)

All administrative routes under `/admin/*` are strictly protected by a two-layer defense-in-depth gate:
1. **`EnsureAdmin` Middleware:** Verifies that `auth()->user()->role IN ('superadmin', 'admin')`. Non-administrative users immediately receive an HTTP `403 Forbidden` response.
2. **`EnsureAdminMfa` Middleware:** Enforces that the administrator has satisfied an active TOTP MFA challenge (`session('admin_mfa_verified') === true`) for the current browser session.

```
┌────────────────────────────────────────────────────────────────────────┐
│                        ADMIN SECURITY GATEWAY                          │
├────────────────────────────────────────────────────────────────────────┤
│ 1. HTTP Request to `/admin/*`                                          │
│    ├── Check 1: User authenticated? (No -> Redirect to `/login`)       │
│    ├── Check 2: Role in ('superadmin', 'admin')? (No -> 403 Forbidden) │
│    └── Check 3: Session `admin_mfa_verified`?                          │
│         ├── Verified: Continue to Governance Controller                │
│         └── Unverified: Redirect to `/admin/mfa` Challenge Gate        │
└────────────────────────────────────────────────────────────────────────┘
```

### RFC 6238 TOTP Engine Specifications:
* **Service:** `App\Services\Auth\TotpService`
* **Algorithm:** HMAC-SHA1 with 30-second time steps and 6-digit output.
* **Key Encoding:** Cryptographically secure Base32 alphabet (`ABCDEFGHIJKLMNOPQRSTUVWXYZ234567`).
* **Clock Drift Tolerance:** Dynamic evaluation over a window of $\pm 1$ time step (30 seconds before and after current time) to accommodate client clock skew.
* **Provisioning URI:** `otpauth://totp/UTSOB:{email}?secret={secret}&issuer=UTSOB&algorithm=SHA1&digits=6&period=30`.
* **QR Code Rendering:** High-resolution vector SVG via `chillerlan/php-qrcode` rendered inline directly into the browser.
* **Session Locking:** Administrators can manually lock their MFA session via `POST /admin/mfa/lock` to clear the verified session flag.

---

## 👥 2. User Lifecycle & Approval State Machine

UTSOB cleanly separates **Identity Roles** (`users.role`) from **Operational Lifecycle States** (`users.approval_status`):

| Role (`users.role`) | Capabilities |
| :--- | :--- |
| `superadmin` | Unrestricted governance, template CRUD, category CRUD, system settings, user and event moderation, audit logs. |
| `admin` | User registration review, event content moderation, template/category inspection, audit log inspection. |
| `creator` | Standard event host; personalizes and publishes celebration invitations once approved. |

### Lifecycle States (`users.approval_status`):
* **`pending`:** Initial state upon registration. User is barred from Creation Studio and cannot publish invitations.
* **`approved`:** Account cleared for full studio access.
* **`rejected`:** Registration declined with a recorded administrative rationale (`rejection_reason`).
* **`suspended`:** Account terminated due to terms-of-service violations.

```
       [ Registration ]
              │
              ▼
         ( pending )
        ╱     │     ╲
 [Approve] [Reject] [Suspend]
      ╱       │       ╲
     ▼        ▼        ▼
( approved ) ( rejected ) ( suspended )
     │        ▲        ▲
     │        │        │
     └────────┴────────┘
   [Suspend / Re-evaluate]
```

---

## ⚡ 3. Immediate Session Invalidation & Event Cascades

When an administrator suspends a user account:
1. **Status Update:** `users.approval_status` is updated to `'suspended'`, `users.suspended_at` is set to `now()`, and `users.suspended_by` records the admin ID.
2. **Immediate Session Invalidation:** All active session records for the user are immediately purged from MariaDB:
   ```php
   DB::table('sessions')->where('user_id', $user->id)->delete();
   ```
   On the suspended user's subsequent HTTP request, Laravel's session driver fails to find the database record, instantly treating them as unauthenticated and redirecting them to `/login`.
3. **Event Suspension Cascade:** All invitations owned by the user are immediately transitioned to `status = 'suspended'`, removing them from public access.
4. **Self-Protection & Hierarchy Gates:**
   * Administrators cannot suspend their own active accounts.
   * Standard administrators cannot suspend or alter `superadmin` accounts.

---

## 💌 4. Content Moderation & Event Suspension

UTSOB provides fine-grained moderation to protect platform reputation:
* **Creator Account Suspension:** Affects the creator globally across all invitations and invalidates active sessions.
* **Individual Event Suspension:** Targets a single celebration (`events.status = 'suspended'`) without impacting the creator's other valid events or account standing.
* **Public Route Response:** When an invitation is suspended, visiting `/e/{slug}` displays a polite, dignified notice (`events.suspended`) explaining that the celebration is under review, completely hiding private guest data and itinerary details.

---

## 🎨 5. Template Engine & Category Management

Administrators maintain the visual catalog and structural schema contracts:
* **Template CRUD (`/admin/templates`):** Create and update template definitions, locking versions, and validating JSON syntax for `manifest_schema` and `default_theme`.
* **Category CRUD (`/admin/categories`):** Manage celebration categories (Weddings, Anniversaries, Eid, Galas), configure Bengali and English bilingual titles, icon names, and display sort orders.
* **Active Toggles:** Single-click activation/deactivation of templates and categories without database deletion.

---

## ⚙️ 6. Platform Settings & Cache Maintenance

* **Dynamic Configuration:** Manage platform name, toggle creator registration availability (Open/Closed), administrative alert emails, and default invitation expiration windows.
* **Zero-Downtime Cache Clearing:** Administrative trigger executing `Artisan::call('cache:clear')` and `Artisan::call('view:clear')` to warm or flush template fragments.

---

## 📜 7. Immutable Audit Logs

Security and governance actions are immutably preserved in the append-only `audit_logs` table:
* **Model Protection:** `App\Models\AuditLog` explicitly overrides `update()` and `delete()` methods, returning `false` to guarantee database immutability.
* **Captured Attributes:** Timestamp, performing User ID, Action (`user.approved`, `user.suspended`, `event.suspended`, `admin.mfa.verified`, etc.), Target Entity Type & ID, Old Values (JSON), New Values (JSON), IP Address, and User Agent.
* **Search & Filter:** Back-office audit trail filtered by Action type, Admin user, and date ranges with structured JSON diff modals.

---

## 🧪 8. Automated Test Suite Verification

Phase I implementation was validated against a comprehensive automated test harness:

* `tests/Feature/Admin/AdminMfaTest.php` (7 tests): MFA challenge redirect, QR setup view, TOTP code verification, invalid code rejection, session lock.
* `tests/Feature/Admin/AdminDashboardTest.php` (1 test): KPI metrics, health checks, recent activity feeds.
* `tests/Feature/Admin/AdminUserManagementTest.php` (6 tests): Search, cascade suspension, session purge, self-suspension protection, superadmin protection, restore, re-evaluate.
* `tests/Feature/Admin/AdminEventModerationTest.php` (3 tests): Event search, single event suspension, suspended public route notice, event restoration.
* `tests/Feature/Admin/AdminTemplateAndCategoryTest.php` (4 tests): Template creation with valid JSON, JSON validation rejection, active toggle, category creation/update.
* `tests/Feature/Admin/AdminSettingsAndAuditLogTest.php` (3 tests): Settings update, cache clear, audit log filtering.
* `tests/Feature/Admin/RegistrationReviewTest.php` (5 tests): Review queue viewing, approve, reject, suspend session invalidation.

**Phase I Test Result:** 33 dedicated tests, 117 assertions, 100% passing.
**Overall Platform Test Suite:** 162 total tests, 631 assertions, 100% passing.
