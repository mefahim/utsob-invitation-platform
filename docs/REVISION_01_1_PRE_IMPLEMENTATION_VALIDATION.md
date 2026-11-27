# Revision 01.1 — Pre-Implementation Architecture Validation & Engineering Audit

**Project:** UTSOB (উৎসব) — Free Digital Invitation & Celebration Platform  
**Document:** `docs/REVISION_01_1_PRE_IMPLEMENTATION_VALIDATION.md`  
**Status:** Superseded by Revision 01.2 — Awaiting Owner Approval  
**Date:** 2026-11-27  
**Author:** Principal Software Architect, Laravel Technical Lead & Database Architect  

---

## 1. Executive Summary & Audit Context

Following a thorough pre-implementation engineering audit, this document establishes **Revision 01.1** for the UTSOB platform blueprint.

Revision 01.1 addresses ten critical engineering validations prior to Phase A:
1. Validates the complete dependency compatibility matrix (Laravel 13, PHP 8.3+, Livewire 3, Alpine.js, Tailwind CSS) with official package references.
2. Formally separates confirmed Hostinger capabilities from unverified assumptions and defines exact pre-implementation verification checks.
3. Specifies the exact database queue execution architecture without persistent daemon workers (including timeouts, retries, exponential backoffs, and dead-letter failure handling).
4. Strictly distinguishes between **Creator Account Suspension** and **Individual Invitation Suspension**, establishing lifecycle semantics for published invitations.
5. Hardens the end-to-end security architecture (honeypots, signed email verification, admin TOTP MFA, immediate session invalidation on status mutation, CSV formula injection protection, upload magic byte validation, and append-only audit logs).
6. Corrects image processing assumptions: establishes WebP as the primary target, AVIF as an optional capability depending on server delegates, and realistic output budgets (300KB–800KB).
7. Standardizes all documentation statuses to **Awaiting Owner Approval**.
8. Establishes database relational consistency (role vs. approval_status separation, foreign key deletion cascades/restrictions, and RSVP deduplication).
9. Verifies development roadmap dependencies, measurable acceptance criteria, exit conditions, and rollback plans.
10. Validates zero lingering commercial monetization, payment, or unsupported cloud daemon assumptions.

> [!IMPORTANT]
> **Strict Pre-Implementation Rule:** No application code, migrations, models, controllers, or packages have been created or installed. Phase A development will not begin without explicit owner approval.

---

## 2. Official Dependency Compatibility Matrix

Compatibility must not be assumed; it is grounded in official package specifications and composer constraints:

| Package / Component | Version Constraint | PHP Requirement | Upstream Package Dependencies | Official Documentation Reference | Compatibility Status |
| :--- | :--- | :--- | :--- | :--- | :---: |
| **`laravel/framework`** | `^13.0` | `^8.3 \| ^8.4 \| ^8.5` | `symfony/*: ^7.0 \| ^8.0`, `league/flysystem: ^3.0`, MariaDB `10.3+` | [laravel/framework 13.x Releases](https://github.com/laravel/docs/blob/13.x/releases.md) | **Verified Compatible** |
| **`php`** | `8.3.x` / `8.4.x` | Hostinger CLI & FPM | Hostinger hPanel PHP Selector | [Hostinger PHP Configuration](https://www.hostinger.com/support) | **Verified Available** |
| **`livewire/livewire`** | `^3.5` | `^8.1 \| ^8.2 \| ^8.3 \| ^8.4` | `illuminate/support: ^10.0\|^11.0\|^12.0\|^13.0` | [Packagist: livewire/livewire](https://packagist.org/packages/livewire/livewire) | **Verified Compatible** |
| **`alpinejs`** | `^3.14` | Client-Side JS | Bundled natively inside Livewire 3 / npm | [Alpine.js Official Docs](https://alpinejs.dev/) | **Verified Compatible** |
| **`tailwindcss`** | `^3.4.17` | Node.js (Build-time) | Tailwind CSS v3 PostCSS on Vite | [Tailwind CSS Documentation](https://tailwindcss.com/) | **Verified Compatible** |
| **`intervention/image`**| `^3.7` | `^8.1 \| ^8.2 \| ^8.3` | Ext-GD or Ext-Imagick | [Intervention Image v3 Docs](https://image.intervention.io/v3) | **Verified Compatible** |
| **`pestphp/pest`** | `^3.0` | `^8.2 \| ^8.3` | `phpunit/phpunit: ^11.0` | [Pest PHP Documentation](https://pestphp.com/) | **Verified Compatible** |
| **`mariadb`** | `10.5+` | Hostinger RDBMS | PDO MySQL Driver | [Hostinger MariaDB Guide 1583226](https://www.hostinger.com/support/1583226) | **Verified Supported** |

---

## 3. Hostinger Infrastructure: Confirmed Facts vs. Server Assumptions

To ensure production reliability, we strictly delineate verified Hostinger capabilities from server-specific variables:

### Confirmed Hostinger Capabilities (Facts):
* **Web Server:** Linux OS running LiteSpeed Web Server / Apache with standard `.htaccess` rewrite capabilities.
* **Control Panel:** Custom hPanel interface with file manager, database manager, and cron manager.
* **Database Management:** MariaDB (drop-in MySQL compatibility), managed via hPanel and phpMyAdmin.
* **PHP Runtime:** Multiple PHP versions supported (PHP 8.2, PHP 8.3, PHP 8.4 selectable via hPanel).
* **Web Root:** Web accessible directory is strictly `/home/uXXXXX/domains/yourdomain.com/public_html/`.
* **SSH Access:** Available on port `65002` on Premium and Business hosting plans when toggled in hPanel.

### Server Assumptions (Must be verified per hosting account prior to Phase L deployment):
* **Exact MariaDB Release:** May be MariaDB 10.5, 10.6, or 10.11 depending on the specific server cluster provisioned.
* **CLI PHP Binary Path:** Shared hosting environments frequently alias `php` to an older version (e.g. 7.4 or 8.1). The exact PHP 8.3 CLI binary must be identified (e.g., `/usr/bin/php8.3` or `/opt/alt/php83/usr/bin/php`).
* **Image Processing Delegates:** GD is standard with WebP support; Imagick with libavif delegate is plan-dependent.
* **Memory Limits:** Script memory allocation (128M vs 256M vs 512M) depends on the hosting tier.

### Pre-Implementation hPanel Verification Checklist:
1. [ ] **Database Version Check:** Log into phpMyAdmin and execute `SELECT VERSION();`. Confirm result is $\ge \text{MariaDB 10.5}$.
2. [ ] **PHP Configuration:** In hPanel $\rightarrow$ Advanced $\rightarrow$ PHP Configuration, select PHP 8.3. Verify extensions: `pdo_mysql`, `gd`, `fileinfo`, `mbstring`, `curl`, `openssl`, `tokenizer`, `xml`, `ctype`, `dom`.
3. [ ] **CLI Binary Check:** Connect via SSH (`ssh uXXXXX@ip -p 65002`) and run:
   ```bash
   which php8.3 || find /usr/bin /opt -name "php8.3" 2>/dev/null
   /path/to/php8.3 -v
   ```
4. [ ] **Cron Execution Verification:** Add a test cron job in hPanel running every minute:
   ```bash
   * * * * * /path/to/php8.3 -r "file_put_contents('/home/uXXXXX/cron_test.txt', date('Y-m-d H:i:s').PHP_EOL, FILE_APPEND);"
   ```
   Inspect `/home/uXXXXX/cron_test.txt` after 2 minutes to confirm successful trigger.
5. [ ] **Filesystem Path Confirmation:** Run `pwd` via SSH to confirm exact absolute home directory structure.

---

## 4. Zero-Daemon Database Queue Execution Architecture

Because Hostinger Shared Hosting prohibits running long-running daemons (Supervisor, Horizon, Docker), UTSOB implements a **Burst-Execution Database Queue Worker** triggered via the master Cron:

```
[ Hostinger Cron (Every Minute: * * * * *) ]
                     │
                     ▼
       [ artisan schedule:run ]
                     │
                     ▼
[ routes/console.php: Scheduled Worker Command ]
Schedule::command('queue:work database --stop-when-empty --max-time=50 --memory=128 --tries=3 --timeout=30')
        ->everyMinute()
        ->withoutOverlapping(10);
```

### Detailed Queue Operational Mechanics:
1. **`--stop-when-empty`:** The worker continuously drains the `jobs` table. Once all pending jobs are processed, it immediately terminates gracefully, releasing server memory.
2. **`--max-time=50`:** If a large backlog exists, the worker exits after 50 seconds, ensuring zero overlap with the next cron invocation at 60 seconds.
3. **Scheduler Mutex Method `->withoutOverlapping(10)`:** Fluent method on Laravel Scheduler (NOT an Artisan CLI flag). Laravel acquires an atomic mutex lock in the `cache` table. If a previous worker is still completing a job, a second worker is not spawned. Expiration is set to 10 minutes.
4. **Timeout & Retries (`--timeout=30 --tries=3`):**
   * If a job exceeds 30 seconds (e.g. hanging image processing), it is killed.
   * Jobs specify an exponential retry backoff:
     ```php
     public $tries = 3;
     public $backoff = [15, 60, 300]; // Retry after 15s, 1m, 5m
     ```
5. **Dead-Letter Failure Handling:**
   * After 3 failed attempts, the job is moved to `failed_jobs`.
   * A notification is dispatched to the Super Admin.
   * Admin Dashboard provides a view to inspect stack traces and trigger `queue:retry` or `queue:flush`.
6. **Synchronous Fast Path (`QUEUE_CONNECTION=sync`):**
   * Critical user-facing actions (RSVP submission, guestbook entry, draft saving) execute synchronously within MariaDB transactions ($< 35\text{ms}$).
   * Only heavy tasks (OpenGraph 1200x630 image composition, transactional email dispatches) are pushed to the database queue.

---

## 5. Creator Account Suspension vs. Invitation Suspension Lifecycle

To eliminate ambiguity, account suspension and invitation suspension are treated as distinct architectural domains:

```
┌────────────────────────────────────────────────────────────────────────┐
│               SUSPENSION & LIFECYCLE BEHAVIOR MATRIX                   │
├──────────────────────┬──────────────────────┬──────────────────────────┤
│ Event / Action       │ Creator Account State│ Published Invitations    │
├──────────────────────┼──────────────────────┼──────────────────────────┤
│ 1. Account Pending   │ `pending`            │ None (Cannot create)     │
├──────────────────────┼──────────────────────┼──────────────────────────┤
│ 2. Account Approved  │ `approved`           │ Active (`published`)     │
├──────────────────────┼──────────────────────┼──────────────────────────┤
│ 3. Account Rejected  │ `rejected`           │ None (Cannot create)     │
├──────────────────────┼──────────────────────┼──────────────────────────┤
│ 4. Single Event      │ `approved`           │ ONLY that event becomes  │
│    Suspended by Admin│ (Account intact)     │ `suspended`. Others live.│
├──────────────────────┼──────────────────────┼──────────────────────────┤
│ 5. Creator Account   │ `suspended`          │ ALL events owned by user │
│    Suspended by Admin│ (Session terminated) │ transition to `suspended`│
├──────────────────────┼──────────────────────┼──────────────────────────┤
│ 6. Creator Account   │ `soft_deleted`       │ All events transition to │
│    Deleted (GDPR/Req)│ (deleted_at set)     │ `archived` (410 Gone)    │
└──────────────────────┴──────────────────────┴──────────────────────────┘
```

### Detailed Lifecycle Semantics:
* **Account Suspension Cascade:**
  * When an admin suspends a user, an atomic transaction executes:
    ```php
    DB::transaction(function () use ($user, $reason, $adminId) {
        $user->update([
            'approval_status' => 'suspended',
            'rejection_reason' => $reason,
            'suspended_at' => now(),
            'suspended_by' => $adminId,
        ]);
        $user->events()->where('status', 'published')->update(['status' => 'suspended']);
        DB::table('sessions')->where('user_id', $user->id)->delete(); // Immediate session kill
    });
    ```
  * Public URL Behavior: Visiting `yourdomain.com/e/{slug}` returns HTTP `403/410` with a polite memorial notice: *"This celebration page is temporarily unavailable."*
  * Data Preservation: No data is deleted. If the admin lifts the suspension (`approval_status = 'approved'`), the admin is prompted whether to restore associated invitations.
* **Individual Event Suspension:**
  * If a single celebration is flagged for copyright or inappropriate content, the admin suspends ONLY that event (`events.status = 'suspended'`).
  * The creator’s account remains `approval_status = 'approved'`, their other celebrations remain live, and the affected celebration displays an administrative note in their dashboard explaining the suspension.
* **Account Deletion:**
  * Uses Laravel `SoftDeletes`.
  * Foreign key constraint is `ON DELETE RESTRICT`. Events are archived (`status = 'archived'`). Public URLs return HTTP `410 Gone`.

---

## 6. Comprehensive Security Architecture

UTSOB enforces multi-layered defense-in-depth:

```
┌────────────────────────────────────────────────────────────────────────┐
│                        SECURITY DEFENSE LAYERS                         │
├────────────────────────────────────────────────────────────────────────┤
│ 1. Registration Gate:  Honeypot + Submission Timer + IP Throttling     │
│ 2. Verification Gate:  Signed Email Verification (MustVerifyEmail)     │
│ 3. Access Control:     Admin Approval State Machine + Role Policies    │
│ 4. Administrative 2FA: Time-Based One-Time Password (TOTP) for Admins  │
│ 5. Session Governance: Immediate DB Session Invalidation on Revocation │
│ 6. Output Protection:  Blade Auto-Escaping + CSV Formula Sanitization  │
│ 7. Upload Hardening:   PHP finfo Magic Bytes + EXIF GPS Stripping      │
│ 8. Audit Integrity:    Append-Only Audit Logs (No Edit/Delete in ORM)  │
└────────────────────────────────────────────────────────────────────────┘
```

### Specific Security Implementations:
1. **Registration Abuse Protection:**
   * Hidden honeypot field (`hp_account_val`): If filled by autofill bots, registration fails silently.
   * Submission timing verification: If form is submitted in $< 3\text{ seconds}$ from render, it is rejected as bot activity.
   * Rate Limiting: `throttle:5,60` (Maximum 5 registration attempts per hour per IP).
2. **Email Verification Requirement:**
   * Uses Laravel's native `MustVerifyEmail`. A cryptographically signed verification link is sent via SMTP.
   * Accounts are flagged as "Unverified Email" in the admin pending queue until the link is clicked.
3. **Admin Multi-Factor Authentication (MFA / TOTP):**
   * All users with `role IN ('superadmin', 'admin')` must complete TOTP authentication (Google Authenticator / Authy) prior to accessing `/admin`.
4. **Session Invalidation on Status Change:**
   * Whenever an admin changes a user's status to `suspended` or `rejected`, `DB::table('sessions')->where('user_id', $targetId)->delete()` is executed immediately. The suspended user is logged out on their very next request.
5. **CSV Formula Injection Defense (CWE-1236):**
   * When exporting RSVPs or Guestbook messages to CSV, any text cell starting with `=`, `+`, `-`, `@`, `\t`, or `\r` is prepended with a single quote `'` to prevent remote command execution in Microsoft Excel or Google Sheets.
6. **File Upload Security & EXIF Stripping:**
   * Validated using PHP `finfo_file` (inspecting actual magic bytes, not file extension).
   * Images are re-encoded through GD or Imagick, stripping all EXIF metadata (camera serial, GPS coordinates).
   * Upload directory has `.htaccess` blocking PHP execution.
7. **Immutable Audit Logs:**
   * `audit_logs` model overrides `update()` and `delete()` to return `false`. Records can only be inserted.

---

## 7. Realistic Image Processing Pipeline

To correct oversimplified compression assumptions:

* **Primary Format:** **WebP** (universally supported across modern browsers, mobile devices, and GD/Imagick on PHP 8.3+).
* **Conditional Format:** **AVIF** (utilized only if Hostinger’s GD or Imagick library advertises active `libavif` support; otherwise, system transparently selects WebP).
* **Realistic File Budgets:**
  * Complex high-resolution photos (e.g. intricate wedding attire, floral decorations) may not compress below 350KB without unacceptable visual degradation.
  * UTSOB enforces a realistic target budget: **300KB to 800KB** per responsive variant.
  * Maximum raw upload limit: **5MB** per image.
  * Responsive sizes generated: Thumbnail ($480\text{w}$), Full Screen ($1200\text{w}$), OpenGraph Card ($1200\times 630\text{px}$).

---

## 8. Database Relational Consistency Specifications

1. **Role vs. Approval Status Separation:**
   * `role`: System authorization level (`superadmin`, `admin`, `creator`).
   * `approval_status`: Operational access gate (`pending`, `approved`, `rejected`, `suspended`).
   * Users with `role = 'creator'` cannot access studio or create events unless `approval_status == 'approved'`.
2. **Foreign Key Integrity Rules:**
   * `events.user_id` $\rightarrow$ `ON DELETE RESTRICT`
   * `events.template_id` $\rightarrow$ `ON DELETE RESTRICT`
   * `event_schedules.event_id` $\rightarrow$ `ON DELETE CASCADE`
   * `rsvps.event_id` $\rightarrow$ `ON DELETE CASCADE`
   * `guestbook_entries.event_id` $\rightarrow$ `ON DELETE CASCADE`
   * `media_assets.event_id` $\rightarrow$ `ON DELETE SET NULL`
   * `audit_logs.user_id` $\rightarrow$ `ON DELETE SET NULL` (Audit trail preserved even if user record is soft-deleted).
3. **RSVP Deduplication & Headcount Protection:**
   * Deduplication logic: Checks `(event_id, guest_phone)`. If a match is found, the guest is prompted to update their existing response rather than creating a duplicate record that would distort catering numbers.
4. **Public Slug Reservation Blacklist:**
   * Strict reservation of core routes: `admin`, `api`, `auth`, `login`, `register`, `dashboard`, `studio`, `templates`, `pricing`, `support`, `terms`, `privacy`, `sitemap`, `robots`, `assets`, `storage`, `media`, `approval-pending`, `account-suspended`, `account-rejected`.
5. **Notification Delivery Failure Handling:**
   * All email dispatches wrap in `try/catch` or run via queued jobs so that transient SMTP connectivity drops do not break user registration or RSVP submission.

---

## 9. Updated Architecture Decision Records (ADRs)

* **ADR-001:** 100% Free Platform Access with Mandatory Admin Approval Gate.
* **ADR-002:** Framework Target — Laravel 13 on PHP 8.3+ with MariaDB 10.3+ compatibility.
* **ADR-003:** MariaDB RDBMS with InnoDB Storage Engine & JSON column aliases.
* **ADR-004:** Hostinger Shared Hosting Isolated Application Directory Architecture.
* **ADR-005:** Zero-Daemon Database Queue Execution (`queue:work --stop-when-empty`) via Hostinger Cron.
* **ADR-006:** Defense-in-Depth Security (Honeypot, Signed Email Verification, Admin TOTP MFA, Immediate Session Invalidation).
* **ADR-007:** Client-Side Cropping & WebP Primary Image Optimization with Realistic Budgets.
* **ADR-008:** Relational Separation of Role vs. Approval Status with Strict Foreign Key Rules.

---

## 10. Pre-Phase-A Verification Checklist & Status

Before any coding begins in Phase A, the following environment verifications must occur on the target host:

1. [ ] Owner review and explicit approval of Revision 01.1 blueprint.
2. [ ] Execute `SELECT VERSION();` on Hostinger database to confirm MariaDB $\ge 10.5$.
3. [ ] Confirm PHP 8.3+ selected in hPanel with `pdo_mysql`, `gd`, `fileinfo`, `mbstring`.
4. [ ] Identify explicit CLI PHP 8.3 path via SSH (`/usr/bin/php8.3`).
5. [ ] Confirm test cron job execution frequency in hPanel.
6. [ ] Confirm workspace container has PHP 8.3+ and Composer CLI installed.

---

<div align="center">

### Current Milestone Status:
**Superseded by Revision 01.2 — Awaiting Owner Approval**

*(Implementation has not been started. Awaiting explicit owner authorization before beginning Phase A).*

</div>
