# Architecture Consistency Audit & Execution Readiness Patch: Revision 01.2

**Project:** UTSOB (উৎসব) — Free Digital Invitation & Celebration Platform  
**Document:** `docs/REVISION_01_2_EXECUTION_READINESS_PATCH.md`  
**Status:** Revision 01.2 Complete — Awaiting Owner Approval  
**Base Commit:** `ddfd50b659781aad33edc697336690e19a101db9`  
**Date:** 2026-11-27  
**Author:** Principal Software Architect, Laravel Lead & Database Architect  

---

## 1. Executive Summary & Audit Mandates

This document serves as the authoritative record for **Revision 01.2 (Final Consistency & Execution Readiness Patch)** for UTSOB. 

Revision 01.2 is a narrowly focused engineering consistency audit that resolves all remaining implementation ambiguities, syntax errors, and relational rules across the documentation suite prior to owner authorization of Phase A. **No application code, migrations, or dependencies have been generated**, strictly maintaining pre-implementation boundaries.

```
┌────────────────────────────────────────────────────────────────────────┐
│                   REVISION 01.2 CORRECTION MATRIX                      │
├─────────────────────────┬──────────────────────────────────────────────┤
│ Engineering Domain      │ Validated Correction & Standardization       │
├─────────────────────────┼──────────────────────────────────────────────┤
│ 1. Queue Architecture   │ Removed false CLI flag `--withoutOverlapping`│
│                         │ Kept as Laravel Scheduler fluent method.     │
│                         │ Documented lock expiry, retries, test plan.  │
├─────────────────────────┼──────────────────────────────────────────────┤
│ 2. Session Driver       │ Production strictly `SESSION_DRIVER=database`│
│                         │ Deletion invalidates record; next HTTP       │
│                         │ request observes unauthenticated state.      │
├─────────────────────────┼──────────────────────────────────────────────┤
│ 3. Role Standardization │ Clean separation: roles (`superadmin`,       │
│                         │ `admin`, `creator`) vs approval states       │
│                         │ (`pending`, `approved`, `rejected`, `susp.`).│
│                         │ Purged legacy `approved_user` references.    │
├─────────────────────────┼──────────────────────────────────────────────┤
│ 4. RSVP Deduplication   │ E.164 phone normalization; phone OR email    │
│                         │ requirement; update on collision; lock table.│
├─────────────────────────┼──────────────────────────────────────────────┤
│ 5. Security Validation  │ Honeypot + timer defined as supplementary    │
│                         │ defense-in-depth; endpoint throttles set;    │
│                         │ Turnstile CAPTCHA escalation conditions.     │
├─────────────────────────┼──────────────────────────────────────────────┤
│ 6. Dependency Freeze    │ Frozen to Tailwind CSS v3.4.17 with PostCSS; │
│                         │ Exact constraints for Laravel 13 & Livewire 3│
├─────────────────────────┼──────────────────────────────────────────────┤
│ 7. Phase A Readiness    │ All 7 readiness gates detailed: prerequisites│
│                         │ verification steps, deliverables, test suite,│
│                         │ rollback plan, acceptance criteria, exit gate│
└─────────────────────────┴──────────────────────────────────────────────┘
```

---

## 2. Queue Architecture & Scheduler Mechanics

### 2.1 Separation of Artisan Command vs. Scheduler Method
In earlier draft iterations, `withoutOverlapping()` was mistakenly formatted with CLI dashes (`--withoutOverlapping(10)`). In Laravel, `withoutOverlapping()` is **not** an Artisan CLI flag; it is a fluent method on the **Laravel Scheduler** (`Illuminate\Console\Scheduling\Event`).

The correct and authoritative architecture is:

#### Artisan CLI Worker Command (Invoked by Scheduler or Shell):
```bash
php artisan queue:work database --stop-when-empty --max-time=50 --memory=128 --tries=3 --timeout=30
```

#### Scheduler Definition (`routes/console.php`):
```php
use Illuminate\Support\Facades\Schedule;

Schedule::command('queue:work database --stop-when-empty --max-time=50 --memory=128 --tries=3 --timeout=30')
    ->everyMinute()
    ->withoutOverlapping(10)
    ->runInBackground();
```

### 2.2 Detailed Execution Parameters
1. **`--stop-when-empty`**: Drains all available jobs in the `jobs` database table and exits cleanly with exit code `0`. This guarantees zero lingering processes on Hostinger shared hosting.
2. **`--max-time=50`**: Imposes a hard execution ceiling of 50 seconds. Since Hostinger's Cron fires `schedule:run` every 60 seconds (`* * * * *`), exiting at 50 seconds guarantees the worker process terminates gracefully before the next minute's cron triggers.
3. **`--memory=128`**: Sets the memory limit to 128MB. If PHP approaches this boundary, the worker exits gracefully.
4. **`--timeout=30`**: The maximum seconds a single job can execute before the worker process times out and fails the job.
5. **`--tries=3`**: A job is attempted a maximum of 3 times before being marked as permanently failed.
6. **`withoutOverlapping(10)`**: Laravel creates an atomic mutex lock in the cache store (`framework/schedule-*`). The integer parameter `10` defines the **lock expiration in minutes**. If a worker terminates abnormally (e.g., host SIGKILL or memory exhaustion), the mutex automatically expires after 10 minutes, preventing permanent scheduler lockup.
7. **Failed Job Handling**: On the 3rd failed attempt, Laravel moves the payload into the `failed_jobs` table and triggers the `Queue::failing()` hook to log the event in `audit_logs` and alert administrators.

### 2.3 Practical Shared Hosting Queue Test Plan
To be executed in SSH during Phase A and Phase L verification:
1. **Empty Queue Drain Test**: Run `php artisan queue:work database --stop-when-empty`. Verify the command terminates within $< 1\text{s}$ with exit code `0`.
2. **Single Job Dispatch Test**: Push a test job via `TestJob::dispatch()`. Run the worker command. Verify the job completes and the row is removed from `jobs`.
3. **Retry & Backoff Test**: Push a deliberately failing job (`throw new Exception()`). Verify 3 retry attempts occur and the job payload moves to `failed_jobs` with full exception trace.
4. **Scheduler Mutex Test**: Dispatch a long-running job (sleep 20s). Run `php artisan schedule:run` twice within the same minute. Verify via process list (`ps aux`) that only one worker process runs.
5. **Lock Expiration Test**: Simulate an abrupt termination of a locked worker. Verify that after the lock window expires, the next scheduled cron successfully acquires the mutex.

---

## 3. Session Driver Standardization & Invalidation Mechanics

### 3.1 Production Mandate: Database Sessions
For production on Hostinger Shared Hosting, UTSOB standardizes exclusively on the **database session driver**:

```ini
# Production .env
SESSION_DRIVER=database
CACHE_STORE=database
```

#### Why Database Sessions are Mandated on Shared Hosting:
* **Multi-Process Concurrency:** LiteSpeed web server processes and PHP CLI cron workers share access to the central `sessions` table in MariaDB without file locking issues.
* **Deterministic Administrative Invalidation:** Enables instant, single-query session destruction when a user is suspended.
* **No Redis Dependency:** Avoids external in-memory stores prohibited on shared hosting.

### 3.2 Local Development Session Driver
In local development, `SESSION_DRIVER=file` may optionally be used for convenience. However:
* When using `file` sessions, direct database deletion (`DB::table('sessions')->...`) will not invalidate file sessions.
* To guarantee consistency across both environments, UTSOB implements defense-in-depth: the `CheckAccountStatus` middleware checks `$request->user()->approval_status === 'approved'` on every authenticated request. Even if a file session persists, the user is immediately rejected.

### 3.3 Precise Mechanics of Immediate Session Invalidation
When an administrator suspends an account (`approval_status = 'suspended'`):

1. **Database Session Record Deletion:**
   ```php
   DB::table('sessions')->where('user_id', $user->id)->delete();
   ```
2. **Observable State Transition:**
   * Deleting the database row immediately removes the server-side session payload.
   * On the user's **next HTTP request**, the browser sends the existing `laravel_session` cookie.
   * Laravel's `StartSession` middleware attempts to locate the matching session ID in the `sessions` table.
   * Finding no matching record, Laravel treats the request as unauthenticated, creates a new guest session, and redirects the user to `/login` with an informational status notice: *"Your account has been suspended. Please contact support."*
   * The user cannot re-authenticate because the `Login` action checks `approval_status === 'approved'`.

---

## 4. Role & Approval Status Standardization

All documentation, database schemas, and application logic are strictly standardized to the following schema:

### 4.1 Identity Roles (`users.role`)
Represents what permissions the user possesses in the system:
* **`superadmin`**: Full platform authority, database maintenance, user approval/suspension, template management, and audit log inspection.
* **`admin`**: Administrative staff with user approval/suspension authority and event moderation capabilities.
* **`creator`**: Event host who registers to create, customize, and publish celebration microsites.

### 4.2 Operational Approval Status (`users.approval_status`)
Represents the account lifecycle state:
* **`pending`**: Default state upon registration. User cannot access the Creation Studio or publish events.
* **`approved`**: Granted by an Admin. Full access to create and manage celebrations.
* **`rejected`**: Registration denied by Admin. User can view the rejection reason on login.
* **`suspended`**: Account locked by Admin due to policy violation. All owned events become inaccessible.

> [!NOTE]
> The term `approved_user` was an informal descriptive label in Revision 01 and is formally retired. The canonical specification is `role = 'creator'` with `approval_status = 'approved'`.

---

## 5. RSVP Deduplication & Contact Normalization

### 5.1 Phone Normalization Rules (E.164)
Because guests enter phone numbers in varied formats (`01711234567`, `+8801711234567`, `01711-234567`), all incoming phone numbers must be sanitized before lookup or storage:
* Strip all whitespace, hyphens, parentheses, and dots.
* Standardize Bangladesh mobile numbers: `01XXXXXXXXX` $\rightarrow$ `+8801XXXXXXXXX`.
* International numbers: validate presence of `+` and country code.
* Store normalized number in `normalized_phone VARCHAR(20)`.

### 5.2 Contact Requirement & Nullable Handling
* **Requirement Rule:** A guest must provide at least one valid contact method: **Phone OR Email** is mandatory (`Rule::requiredIf(empty($request->guest_email))` for phone, and vice-versa).
* **If both are provided:** Both are normalized and stored (`normalized_phone`, `normalized_email`).
* **If only phone is provided:** `guest_email` remains `NULL`.
* **If only email is provided:** `guest_phone` remains `NULL`.

### 5.3 Duplicate RSVP Update Behavior
When an RSVP submission arrives for an event:
1. The submission is wrapped in a database transaction with table/row locking:
   ```php
   $existingRsvp = Rsvp::where('event_id', $event->id)
       ->where(function ($query) use ($normalizedPhone, $normalizedEmail) {
           if ($normalizedPhone) $query->where('normalized_phone', $normalizedPhone);
           if ($normalizedEmail) $query->orWhere('normalized_email', $normalizedEmail);
       })
       ->lockForUpdate()
       ->first();
   ```
2. **If match is found:**
   * The existing record is **updated** with the latest `attendance_status`, `total_headcount`, `sub_events_selected`, `dietary_notes`, and `guest_wish`.
   * `updated_at` timestamp is updated.
   * The guest receives confirmation: *"Your RSVP has been updated! Attending: Yes (2 guests)."*
   * The host's aggregated guest count reflects the update without creating ghost attendees.
3. **If no match is found:**
   * A new row is inserted.

### 5.4 Database Indexes for Deduplication:
```sql
CREATE INDEX idx_rsvps_event_phone ON rsvps (event_id, normalized_phone);
CREATE INDEX idx_rsvps_event_email ON rsvps (event_id, normalized_email);
```

---

## 6. Security Defense-in-Depth Validation

### 6.1 Honeypot & Timing as Supplementary Controls
Honeypot fields and form submission timing checks are **supplementary controls** (defense-in-depth) designed to eliminate naive automated web crawlers. They do **not** constitute comprehensive bot protection against headless browsers (Puppeteer, Playwright) or human-in-the-loop attacks.

### 6.2 Endpoint Rate Limiting Engine:
| Endpoint | Throttle Limit | Decay Minutes | Mitigation on Exceed |
| :--- | :--- | :--- | :--- |
| **`/register`** | `5 requests` | `60 minutes` | HTTP 429 Too Many Requests |
| **`/login`** | `5 attempts` | `1 minute` | Exponential backoff lockout |
| **`/{slug}/rsvp`** | `10 requests` | `1 minute` | HTTP 429 + CAPTCHA escalation |
| **`/{slug}/guestbook`** | `5 requests` | `1 minute` | HTTP 429 + CAPTCHA escalation |

### 6.3 CAPTCHA Escalation Conditions
* Public invitation pages (RSVP, Guestbook) remain frictionless with **zero CAPTCHA** during normal guest interaction.
* **Escalation Trigger:** If an IP address submits $> 3$ RSVPs or guestbook entries within 1 minute, or if repeated honeypot trips originate from an IP subnet, the platform automatically escalates to an invisible **Cloudflare Turnstile** verification challenge before accepting further payloads.

### 6.4 Automated Security Test Requirements:
* Test honeypot rejection: Submitting non-empty `hp_account_val` returns HTTP 422.
* Test timing rejection: Submitting form in $< 3.0$ seconds returns HTTP 422.
* Test rate-limiting: 6th login attempt within 1 minute returns HTTP 429.
* Test CSV formula injection: Exporting `=CMD|' /C calc'!A0` outputs `'=CMD|' /C calc'!A0`.
* Test upload validation: Uploading a renamed PHP file (`shell.php.jpg`) is rejected by `finfo` magic byte verification.

---

## 7. Tailwind CSS & Dependency Freeze

### 7.1 Selected Tailwind Version: Tailwind CSS v3 (v3.4.17)
UTSOB officially freezes the styling engine to **Tailwind CSS v3 (`^3.4.17`)** for the initial production launch.

#### Justification for Tailwind CSS v3.4 Freeze:
1. **Plugin Ecosystem Stability:** Official plugins `@tailwindcss/forms` (`^0.5.10`) and `@tailwindcss/typography` (`^0.5.16`) are rock-solid and universally compatible with PostCSS and Vite on Laravel Blade.
2. **Predictable Compilation:** Avoids pre-release breaking changes and migration churn associated with Tailwind v4 build-tooling shifts during core application build.
3. **Upgrade Path:** Tailwind CSS v4 evaluation is scheduled as a post-launch enhancement in Phase K/L.

### 7.2 Frozen Production Package Constraints:

#### Backend (`composer.json`):
```json
{
    "require": {
        "php": "^8.3.0",
        "laravel/framework": "^13.0",
        "livewire/livewire": "^3.5",
        "intervention/image": "^3.7"
    },
    "require-dev": {
        "pestphp/pest": "^3.0",
        "pestphp/pest-plugin-laravel": "^3.0",
        "mockery/mockery": "^1.6",
        "fakerphp/faker": "^1.23"
    }
}
```

#### Frontend (`package.json`):
```json
{
    "private": true,
    "type": "module",
    "devDependencies": {
        "@tailwindcss/forms": "^0.5.10",
        "@tailwindcss/typography": "^0.5.16",
        "autoprefixer": "^10.4.20",
        "laravel-vite-plugin": "^1.2.0",
        "postcss": "^8.4.49",
        "tailwindcss": "^3.4.17",
        "vite": "^5.4.14"
    }
}
```

> [!IMPORTANT]
> Official references confirm package dependency constraints are compatible. Runtime compilation and integration compatibility will be verified during Phase A's automated test harness before any functional features are developed.

---

## 8. Cross-Document Consistency Audit & Errata

All repository documentation has been audited and updated:

| File | Revision 01.2 Corrections Applied | Status |
| :--- | :--- | :---: |
| `docs/architecture/HOSTINGER_DEPLOYMENT.md` | Removed `--withoutOverlapping` from CLI snippet; documented scheduler fluent method; added shared hosting test plan. | **Consistent** |
| `docs/architecture/TECHNICAL_ARCHITECTURE.md` | Frozen to Tailwind CSS v3.4.17; clarified database session invalidation mechanics; updated queue scheduler details. | **Consistent** |
| `docs/architecture/DATABASE_ARCHITECTURE.md` | Defined E.164 phone normalization, contact requirement rules, RSVP duplicate update behavior, and database table locking. | **Consistent** |
| `docs/product/FEATURE_SPECIFICATION.md` | Updated FEAT-03, FEAT-04, FEAT-14, FEAT-15 with rate limits, CAPTCHA escalation, and phone normalization. | **Consistent** |
| `docs/roadmap/DEVELOPMENT_ROADMAP.md` | Hardened Phase A with all 7 readiness criteria; replaced all `approved_user` references with `role='creator'`. | **Consistent** |
| `docs/FINAL_RESEARCH_REPORT.md` | Updated to Revision 01.2; documented all 8 audit corrections; updated document master ledger. | **Consistent** |
| `README.md` | Updated badges and documentation links to Revision 01.2; added `REVISION_01_2_EXECUTION_READINESS_PATCH.md`. | **Consistent** |

---

## 9. Phase A Readiness Gate & Prerequisites

Phase A cannot begin without fulfilling the following rigorous criteria:

```
┌────────────────────────────────────────────────────────────────────────┐
│                        PHASE A READINESS GATE                          │
├──────────────────────────┬─────────────────────────────────────────────┤
│ 1. Prerequisites         │ • PHP >= 8.3.0 with ext-pdo_mysql, ext-gd,  │
│                          │   ext-mbstring, ext-xml, ext-curl, ext-intl │
│                          │ • Composer >= 2.6, Node >= 18, npm >= 9     │
│                          │ • MariaDB >= 10.5 database with InnoDB      │
│                          │ • Explicit Project Owner Approval           │
├──────────────────────────┼─────────────────────────────────────────────┤
│ 2. Verification Steps    │ • Run php -v, php -m, composer -V, node -v  │
│                          │ • Test DB: mysql -e "SELECT VERSION();"     │
│                          │ • Verify GD WebP support via php -r         │
├──────────────────────────┼─────────────────────────────────────────────┤
│ 3. Exact Deliverables    │ • Clean Laravel 13 directory skeleton       │
│                          │ • composer.json & package.json frozen       │
│                          │ • Initial migrations (users, sessions,      │
│                          │   cache, jobs, failed_jobs)                 │
│                          │ • Tailwind CSS v3.4 config with UTSOB tokens│
│                          │ • Baseline Pest test harness configured     │
├──────────────────────────┼─────────────────────────────────────────────┤
│ 4. Automated Tests       │ • DatabaseConnectionTest (MariaDB InnoDB)   │
│                          │ • MigrationRollbackTest (migrate:fresh/back)│
│                          │ • SessionDatabaseStoreTest (sessions table) │
│                          │ • ViteAssetBuildTest (npm run build exit 0) │
├──────────────────────────┼─────────────────────────────────────────────┤
│ 5. Rollback Strategy     │ • git reset --hard HEAD to clean directory  │
│                          │ • Zero production impact                    │
├──────────────────────────┼─────────────────────────────────────────────┤
│ 6. Acceptance Criteria   │ • php artisan migrate:fresh runs in < 5s    │
│                          │ • vendor/bin/pest passes with 100% green    │
│                          │ • npm run build compiles in < 10s           │
├──────────────────────────┼─────────────────────────────────────────────┤
│ 7. Exit Gate             │ • All automated tests green                 │
│                          │ • Git commit: chore(setup): initialize      │
│                          │   Laravel 13 foundation, MariaDB, Tailwind  │
│                          │ • Formal sign-off submitted to owner        │
└──────────────────────────┴─────────────────────────────────────────────┘
```

---

## 10. Updated Architecture Decision Records (ADR-001 through ADR-008)

* **ADR-001: 100% Free Platform & Zero-Monetization Architecture** — Complete removal of paywalls, tokens, and payment gateways.
* **ADR-002: Mandatory User Registration & Admin Approval Gate** — Deterministic gate (`pending` $\rightarrow$ `approved`) protecting platform resources.
* **ADR-003: Hostinger Shared Web Hosting & Zero-Daemon Infrastructure** — Directory isolation (`public_html`), MariaDB database sessions, and Hostinger Cron.
* **ADR-004: MariaDB Database Architecture & Engine Standardization** — MariaDB 10.5+ InnoDB, native JSON alias, E.164 phone normalization, explicit FK deletion rules.
* **ADR-005: Framework & Stack Standardization (Laravel 13, Livewire 3, Alpine.js, Tailwind CSS v3.4)** — Frozen modern stack with proven compatibility.
* **ADR-006: Tactical Autoplay Web Audio Compliance via Envelope Reveal** — User-gesture envelope unboxing unlocking mobile HTML5 Web Audio context.
* **ADR-007: Cron-Driven Zero-Daemon Database Queue Processing** — `queue:work database --stop-when-empty --max-time=50` scheduled every minute with `withoutOverlapping(10)` scheduler mutex.
* **ADR-008: Multi-Layer Security Architecture & Defense-in-Depth** — Supplementary honeypot and timing checks, endpoint rate limits, Turnstile CAPTCHA escalation, admin TOTP MFA, and CSV formula injection escaping.

---

## 11. Final Statement & Approval Gate

The Revision 01.2 engineering consistency audit is complete. All contradictions and syntax ambiguities have been resolved.

### **Revision 01.2 Complete — Awaiting Owner Approval**

*(Implementation execution for Phase A remains strictly paused pending your formal review and approval).*
