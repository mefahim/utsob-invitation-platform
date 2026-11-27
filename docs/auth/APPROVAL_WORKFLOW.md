# UTSOB Authentication & Account Approval Workflow

This document specifies the technical implementation, security controls, and operational state machine for UTSOB's user registration and administrative approval system (**Phase B**).

---

## 1. Architectural Overview

To eliminate platform abuse, spam accounts, and commercial scraping on a **100% free celebration platform**, UTSOB gates creator studio access through a deterministic **Admin Approval Workflow**:

```
                       ┌────────────────────────────────┐
                       │       Visitor Registration      │
                       │   (/register with Honeypot)    │
                       └───────────────┬────────────────┘
                                       │ (Timer >= 3.0s & Honeypot Empty)
                                       ▼
                       ┌────────────────────────────────┐
                       │ Account Created as 'pending'   │
                       │  - Signed verification email   │
                       │  - Audit log 'user.registered' │
                       │  - Redirect: /approval-pending │
                       └───────────────┬────────────────┘
                                       │
            ┌──────────────────────────┴──────────────────────────┐
            ▼                                                     ▼
┌──────────────────────────────┐              ┌──────────────────────────────┐
│       Admin Approves         │              │        Admin Rejects         │
├──────────────────────────────┤              ├──────────────────────────────┤
│ • Status: 'approved'         │              │ • Status: 'rejected'         │
│ • approved_at = now()        │              │ • rejection_reason recorded  │
│ • approved_by = admin.id     │              │ • Redirect: /account-rejected│
│ • Audit log 'user.approved'  │              │ • Audit log 'user.rejected'  │
│ • Studio unlocked (/studio)  │              └──────────────────────────────┘
└──────────────┬───────────────┘
               │ (If Terms Violated)
               ▼
┌──────────────────────────────┐
│       Admin Suspends         │
├──────────────────────────────┤
│ • Status: 'suspended'        │
│ • Sessions terminated in DB  │
│ • Active cookie invalidated  │
│ • Audit log 'user.suspended' │
│ • Redirect: /account-suspended│
└──────────────────────────────┘
```

---

## 2. Bot Prevention & Defensive Controls

### A. Honeypot Field (`hp_account_val`)
* The registration form injects a visually hidden input: `<input type="text" name="hp_account_val" ...>` positioned off-screen.
* Human users cannot see or tab into this field.
* Automated spambots parse and populate every form input, immediately trapping themselves. Submissions with a populated honeypot are rejected with validation errors.

### B. Supplementary Submission Timing Verification ($\ge 3.0$ seconds)
* When the registration form is rendered, the server generates an encrypted timestamp token: `Crypt::encryptString((string) microtime(true))`.
* Upon form submission, the server decrypts the token and computes elapsed time.
* If elapsed time is $< 3.0$ seconds, the submission is rejected as automated script activity.

---

## 3. Account Approval State Machine (`UserApprovalService`)

The `App\Services\UserApprovalService` manages state transitions:

1. **`approve(User $user, ?User $admin)`**:
   - Transitions `approval_status` to `'approved'`.
   - Records `approved_at` and `approved_by`.
   - Clears any previous `rejection_reason` or suspension flags.
   - Writes an immutable record to `audit_logs` (`user.approved`).

2. **`reject(User $user, string $reason, ?User $admin)`**:
   - Transitions `approval_status` to `'rejected'`.
   - Records mandatory `rejection_reason`.
   - Writes an immutable record to `audit_logs` (`user.rejected`).

3. **`suspend(User $user, string $reason, ?User $admin)`**:
   - Transitions `approval_status` to `'suspended'`.
   - Records mandatory `rejection_reason` and `suspended_at`.
   - **Immediate Session Invalidation:** Executes `DB::table('sessions')->where('user_id', $user->id)->delete()` to purge active session tokens from the MariaDB session store across all user devices.
   - Writes an immutable record to `audit_logs` (`user.suspended`).

---

## 4. Middleware Enforcement

### `EnsureAccountApproved` Middleware (`account.approved`)
* Intercepts incoming requests to creator studio and dashboard routes (`/dashboard`, `/studio`, `/studio/*`).
* **Unauthenticated User:** Redirects to `/login`.
* **Suspended User:** Immediately logs out user, invalidates session, regenerates CSRF token, and redirects to `/account-suspended` with the administrative reason.
* **Rejected User:** Redirects to `/account-rejected`.
* **Pending User:** Redirects to `/approval-pending`.
* **Approved User:** Passes request through to the creation studio.

### `EnsureAdmin` Middleware (`admin`)
* Restricts access to `/admin/*` routes (`/admin/registrations`).
* Users must possess `role == 'admin'` or `role == 'superadmin'`, otherwise aborts with `403 Forbidden`.

---

## 5. Append-Only Audit Trail (`audit_logs`)

* **Immutability:** The `AuditLog` Eloquent model overrides `update()` and `delete()` to return `false`, preventing any modification or erasure.
* **Referential Integrity:** `audit_logs.user_id` uses `ON DELETE SET NULL`, ensuring the audit trail remains intact even if a user account is deleted.
* **Monitored Events:**
  - `user.registered`: New creator account submitted.
  - `user.approved`: Administrator approved creator account.
  - `user.rejected`: Administrator rejected registration.
  - `user.suspended`: Administrator suspended creator and purged sessions.
  - `user.login`: Successful authentication.
  - `user.logout`: Session termination.
  - `user.email_verified`: Signed email verification confirmation.

---

## 6. Automated Test Verification

Phase B is verified by 37 automated tests across 6 dedicated test suites:
- `tests/Feature/Auth/RegistrationTest.php`: Honeypot traps, submission timing, creator registration.
- `tests/Feature/Auth/AuthenticationTest.php`: Login status routing, session destruction.
- `tests/Feature/Auth/EnsureAccountApprovedMiddlewareTest.php`: Access control and session termination.
- `tests/Feature/Auth/EmailVerificationTest.php`: Signed URL confirmation and hash tampering defense.
- `tests/Feature/Admin/RegistrationReviewTest.php`: Admin queue, approval, rejection, and suspension with session purging.
- `tests/Unit/AuditLogModelTest.php`: Immutability enforcement.

To execute tests:
```bash
./vendor/bin/phpunit
```
Result: **37 tests, 158 assertions, 0 failures, 100% passing**.
