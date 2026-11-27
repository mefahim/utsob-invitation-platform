# Architecture Revision Record & Decision Ledger: Revision 01

**Project:** UTSOB (উৎসব) — Free Digital Invitation & Celebration Platform  
**Document:** `docs/REVISION_01_FREE_PLATFORM_AND_HOSTINGER.md`  
**Status:** Superseded by Revision 01.2 — Awaiting Owner Approval  
**Date:** 2026-11-27  
**Revision Authority:** Principal Software Architect, Laravel Technical Lead & Database Architect  

---

## 1. Executive Summary of Revisions

Following strategic directives from the project owner, UTSOB’s product and technical architecture has transitioned from a commercial, fee-based service to a **100% Free, Invitation-Only & Admin-Approved Digital Invitation Platform**, deployed in production on **Hostinger Shared Web Hosting (hPanel)** using **MariaDB** and the **latest Laravel major release (Target: Laravel 13 on PHP 8.3+)**.

This document establishes the authoritative record of architectural changes, superseding all previous monetization, payment gateway, cloud container, and Redis infrastructure assumptions.

```
┌────────────────────────────────────────────────────────────────────────┐
│                   UTSOB ARCHITECTURAL PIVOT MATRIX                     │
├─────────────────────────┬────────────────────────┬─────────────────────┤
│ Architectural Domain    │ Previous Specification │ Revised Architecture│
├─────────────────────────┼────────────────────────┼─────────────────────┤
│ Business Model          │ Commercial (Paid passes│ 100% FREE Platform  │
│                         │ & transaction fees)    │ (No fees, no ads)   │
├─────────────────────────┼────────────────────────┼─────────────────────┤
│ User Onboarding         │ Open public signup     │ Registration with   │
│                         │                        │ Admin Approval gate │
├─────────────────────────┼────────────────────────┼─────────────────────┤
│ Target Framework        │ Laravel 11             │ Latest Laravel 13   │
│                         │                        │ (PHP 8.3+)          │
├─────────────────────────┼────────────────────────┼─────────────────────┤
│ Database RDBMS          │ MySQL 8.0+             │ MariaDB 10.5+       │
│                         │                        │ (InnoDB engine)     │
├─────────────────────────┼────────────────────────┼─────────────────────┤
│ Production Hosting      │ Cloud VPS / Containers │ Hostinger Shared    │
│                         │ (Docker)               │ Web Hosting (hPanel)│
├─────────────────────────┼────────────────────────┼─────────────────────┤
│ Caching & Sessions      │ Redis 7.0+ daemon      │ Database / File     │
│                         │                        │ Cache & Sessions    │
├─────────────────────────┼────────────────────────┼─────────────────────┤
│ Task Execution & Queues │ Background Daemons     │ Hostinger Cron Job  │
│                         │ (Supervisor / Horizon) │ (`schedule:run`)    │
├─────────────────────────┼────────────────────────┼─────────────────────┤
│ Payment Gateways        │ bKash, Nagad, Stripe,  │ COMPLETELY REMOVED  │
│                         │ SSLCommerz             │ (Zero payment code) │
└─────────────────────────┴────────────────────────┴─────────────────────┘
```

---

## 2. Architecture Decision Records (ADRs)

### ADR-001: 100% Free Access & Admin Approval-Based Registration
* **Context:** The project owner decided to make UTSOB completely free for all approved creators. Without paywalls, open unverified registration poses significant risks of server resource exhaustion, spam generation, abusive content, and phishing attacks.
* **Decision:** Implement an **Admin Approval Workflow**. Any visitor can submit a registration request. Upon registration, their account is initialized in a `pending` state with restricted permissions. A Super Admin or Admin must inspect and approve the account before creation features are unlocked.
* **Consequences:**
  * Positive: Zero payment processing friction, zero financial compliance overhead, complete protection against automated spam bots, high quality of published celebration pages.
  * Negative: Requires administrative oversight to review registrations; user onboarding is not instantaneous.
  * Mitigation: Administrative email notifications upon new signups, fast single-click approval actions in the Admin Dashboard, and transparent status messaging on the user's pending screen.

### ADR-002: Framework Version Target (Laravel 13 on PHP 8.3+)
* **Context:** The previous blueprint targeted Laravel 11. To ensure long-term stability, modern security standards, native MariaDB driver support, and clean developer ergonomics, the project must adopt the latest officially available Laravel major release.
* **Decision:** Target **Laravel 13** running on **PHP 8.3+** (or PHP 8.4, depending on Hostinger's latest supported runtime).
* **Consequences:**
  * Positive: Access to Laravel 13's native `mariadb` driver, streamlined application bootstrap (`bootstrap/app.php`), enhanced closure-based console scheduling (`routes/console.php`), and PHP 8.3 typed class constants and performance improvements.
  * Compatibility Verification: All ecosystem dependencies (Livewire 3, Alpine.js, Tailwind CSS, Pest/PHPUnit) are validated for Laravel 13 compatibility before inclusion.

### ADR-003: MariaDB RDBMS with InnoDB Storage Engine
* **Context:** Hostinger Web Hosting uses MariaDB rather than MySQL 8.4 across its regular and cloud hosting servers.
* **Decision:** Adopt **MariaDB 10.5+** using the **InnoDB storage engine** and Laravel’s dedicated `mariadb` database connection driver.
* **Compatibility Verification:**
  * In MariaDB, the `JSON` data type is an alias for `LONGTEXT` with automatic `JSON_VALID()` check constraints. Full JSON functions (`JSON_EXTRACT`, `JSON_UNQUOTE`, etc.) are natively supported in MariaDB 10.5+.
  * The production server version will be confirmed via `SELECT VERSION();` prior to migration execution.
  * Strict avoidance of MySQL-specific non-standard syntax; migrations will use standard Laravel schema builders compatible with MariaDB.

### ADR-004: Hostinger Shared Web Hosting Deployment Architecture
* **Context:** The production environment is Hostinger Shared Web Hosting managed via hPanel, which restricts root access, isolates users by home directories (`/home/uXXXXX`), and defines `/home/uXXXXX/domains/yourdomain.com/public_html` as the web root.
* **Decision:** Deploy using a **Secure Directory Separation Architecture**:
  1. The core Laravel application is located outside the web root at `/home/uXXXXX/domains/yourdomain.com/laravel_app/`.
  2. Only the public distribution assets (and `index.php`, `.htaccess`) reside inside `/home/uXXXXX/domains/yourdomain.com/public_html/`.
  3. `public_html/index.php` is modified to point to `../laravel_app/vendor/autoload.php` and `../laravel_app/bootstrap/app.php`.
* **Consequences:**
  * Positive: Guarantees that `.env`, `storage/`, database migrations, and application source code can **never** be accessed or downloaded publicly over HTTP.
  * Complies 100% with Hostinger’s filesystem permissions and web server routing.

### ADR-005: Zero-Daemon Task Execution & Caching Strategy
* **Context:** Shared hosting environments strictly disallow permanently running background daemon processes (such as Docker containers, Supervisor, or Laravel Horizon). Furthermore, shared hosting does not provide access to Redis daemons.
* **Decision:**
  1. **Caching & Sessions:** Utilize Laravel's native `database` or `file` cache and session drivers (`CACHE_STORE=database`, `SESSION_DRIVER=database`).
  2. **Queues:** Utilize `QUEUE_CONNECTION=sync` for instant low-latency tasks, or `QUEUE_CONNECTION=database` for heavier jobs (such as image thumbnail generation) processed during the scheduled cron run.
  3. **Scheduler:** Implement a single Hostinger Cron Job running every minute:
     ```bash
     * * * * * /usr/bin/php8.3 /home/uXXXXX/domains/yourdomain.com/laravel_app/artisan schedule:run > /dev/null 2>&1
     ```
* **Consequences:**
  * Positive: Zero operational dependency on external daemons; 100% reliability within shared hosting constraints.
  * Negative: Asynchronous tasks are limited to scheduled batches rather than sub-second daemon execution.
  * Mitigation: Critical user-facing actions (such as RSVP submissions) execute synchronously with lightweight database transactions ($< 50\text{ms}$).

### ADR-006: Security & Role-Based Authorization Architecture
* **Context:** With an approval-based registration model, the system must enforce strict role boundaries to prevent unauthorized creation, data tampering, or privilege escalation.
* **Decision:** Implement a deterministic 4-state account lifecycle (`pending`, `approved`, `rejected`, `suspended`) backed by a native Laravel Role & Permission authorization policy:
  * `superadmin`: Complete governance (user approval/rejection/suspension, template management, platform configuration, audit inspection).
  * `admin`: Operational moderation (user approval/rejection, event suspension).
  * `creator` *(Legacy descriptive term: `approved_user`)*: Authenticated creator with `approval_status = 'approved'` who has full access to the Creation Studio, templates, media uploads, and published invitation management.
  * `creator` *(Legacy descriptive term: `pending_user`)*: Registered visitor with `approval_status = 'pending'`, restricted to the Account Pending screen (`/approval-pending`).
* **Consequences:**
  * Authorization is enforced at the route middleware level (`EnsureAccountApproved`, `EnsureAdmin`, `EnsureSuperAdmin`) and model policy level (`EventPolicy`).
  * Users can never self-modify their `approval_status`. All status changes generate immutable records in `audit_logs`.

---

## 3. Scope of Deprecated & Purged Components

The following components and specifications are **permanently removed** from the UTSOB codebase and documentation:

1. **Payment Gateways:**
   * bKash Direct Checkout API driver
   * Nagad PGW driver
   * SSLCommerz multi-channel gateway driver
   * Stripe Checkout driver
   * Payment webhook controllers and IPN verification logic
2. **Commercial Pricing Tiers:**
   * "Celebration Pass" (৳499 / $9)
   * "Royal Nuptial Pass" (৳1,499 / $29)
   * Virtual coin / token wallets
   * Add-on fees and checkout sheets
3. **Daemon Infrastructure:**
   * Redis server configuration
   * Supervisor daemon scripts
   * Docker compose configurations for production hosting

---

*This revision record is superseded by Revision 01.2. Status: Superseded by Revision 01.2 — Awaiting Owner Approval.*
