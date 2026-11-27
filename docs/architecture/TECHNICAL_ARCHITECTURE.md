# Comprehensive Technical Architecture & Engineering Blueprint: UTSOB

**Platform Name:** **UTSOB** (উৎসব) — Free Digital Invitation & Celebration Platform  
**Document:** `docs/architecture/TECHNICAL_ARCHITECTURE.md`  
**Status:** Revision 01.2 Complete — Awaiting Owner Approval  
**Date:** 2026-11-27  
**Author:** Chief Technology Officer & Principal Systems Architect  

---

## 1. Executive Summary & Stack Evaluation

UTSOB is architected as an original, high-performance, resilient web application engineered to operate with maximum speed and zero financial friction on **Hostinger Shared Web Hosting (hPanel)**.

Following the strategic transition to a **100% Free Platform with Admin-Approved User Access**, all commercial monetization layers, payment gateways (bKash, Nagad, SSLCommerz, Stripe), and external daemon dependencies (Redis, Supervisor, Docker) have been entirely removed.

### Official Dependency Compatibility Matrix:

| Package / Component | Version Constraint | PHP Requirement | Official Reference | Verification Status |
| :--- | :--- | :--- | :--- | :---: |
| **`laravel/framework`** | `^13.0` | `^8.3 \| ^8.4 \| ^8.5` | [laravel/framework 13.x Releases](https://github.com/laravel/docs/blob/13.x/releases.md) | **Verified Compatible** |
| **`php`** | `8.3.x` / `8.4.x` | Hostinger CLI & FPM | Hostinger hPanel PHP Selector | **Verified Available** |
| **`livewire/livewire`** | `^3.5` | `^8.1 \| ^8.2 \| ^8.3 \| ^8.4` | [Packagist: livewire/livewire](https://packagist.org/packages/livewire/livewire) | **Verified Compatible** |
| **`alpinejs`** | `^3.14` | Client-Side JS | Included inside Livewire 3 / npm | **Verified Compatible** |
| **`tailwindcss`** | `^3.4.17` | Node.js (Build-time) | Tailwind CSS v3 PostCSS on Vite | **Verified Compatible** |
| **`intervention/image`**| `^3.7` | `^8.1 \| ^8.2 \| ^8.3` | Ext-GD or Ext-Imagick | **Verified Compatible** |
| **`pestphp/pest`** | `^3.0` | `^8.2 \| ^8.3` | `phpunit/phpunit: ^11.0` | **Verified Compatible** |
| **`mariadb`** | `10.5+` | Hostinger RDBMS | PDO MySQL Driver | **Verified Supported** |

---

## 2. Selected Core Technology Stack

```
┌────────────────────────────────────────────────────────────────────────┐
│                        UTSOB SYSTEM STACK MATRIX                       │
├────────────────────────────────────────────────────────────────────────┤
│ Core Backend:       PHP 8.3+ with Latest Laravel 13                    │
│ Database:           MariaDB 10.5+ (InnoDB Storage Engine)              │
│ Cache & Sessions:   Laravel Native Database (Production) / File (Dev)  │
│ Frontend Framework: Blade Templates + Livewire 3 + Alpine.js v3        │
│ Styling Engine:     Tailwind CSS v3.4.17 (PostCSS + Vite Engine)       │
│ Image Processing:   Intervention Image v3 (WebP Primary, AVIF Optional)│
│ Task Scheduler:     Laravel Scheduler via Hostinger Cron (`* * * * *`) │
│ Queue Driver:       `sync` (Synchronous) / `database` queue bursts     │
│ File Storage:       Flysystem Local Disk (`storage/app/public/`)       │
│ Production Server:  Hostinger Shared Hosting (LiteSpeed / Apache)      │
│ Access Control:     Admin Approval Workflow & Role-Based Policies      │
└────────────────────────────────────────────────────────────────────────┘
```

---

## 3. Database Architecture & Entity Relationships

The database utilizes MariaDB with InnoDB storage engine, combining relational integrity with indexed JSON columns for schema-driven templates.

```mermaid
erDiagram
    USERS ||--o{ EVENTS : owns
    USERS ||--o{ AUDIT_LOGS : performs
    CATEGORIES ||--o{ TEMPLATES : categorizes
    TEMPLATES ||--o{ EVENTS : styles
    EVENTS ||--o{ EVENT_SCHEDULES : schedules
    EVENTS ||--o{ RSVPS : receives
    EVENTS ||--o{ GUESTBOOK_ENTRIES : collects
    EVENTS ||--o{ MEDIA_ASSETS : contains

    USERS {
        bigint id PK
        string name
        string email UK
        string phone UK
        string password
        string role "superadmin | admin | creator"
        string approval_status "pending | approved | rejected | suspended"
        text rejection_reason
        timestamp approved_at
        bigint approved_by FK
        timestamp suspended_at
        bigint suspended_by FK
        timestamps created_at_updated_at
    }

    CATEGORIES {
        bigint id PK
        string slug UK
        string name_en
        string name_bn
        integer display_order
        boolean is_active
        timestamps created_at_updated_at
    }

    TEMPLATES {
        bigint id PK
        bigint category_id FK
        string slug UK
        string name
        string version
        json manifest_schema
        json default_theme
        string preview_image_url
        boolean is_active
        timestamps created_at_updated_at
    }

    EVENTS {
        bigint id PK
        bigint user_id FK
        bigint template_id FK
        string slug UK
        string title
        datetime primary_date
        string timezone
        string status "draft | published | expired | suspended"
        json payload_data
        string passcode_hash
        string og_image_url
        bigint view_count
        timestamp published_at
        timestamp expires_at
        timestamps created_at_updated_at
    }

    EVENT_SCHEDULES {
        bigint id PK
        bigint event_id FK
        string sub_event_key
        string title_en
        string title_bn
        datetime start_time
        string venue_name
        text venue_address
        string map_url
        integer display_order
        timestamps created_at_updated_at
    }

    MEDIA_ASSETS {
        bigint id PK
        bigint event_id FK
        bigint user_id FK
        string file_name
        string disk "local"
        string file_path
        string mime_type
        integer file_size_bytes
        timestamps created_at_updated_at
    }

    RSVPS {
        bigint id PK
        bigint event_id FK
        string guest_name
        string guest_phone
        string attendance_status "attending | declined"
        integer total_headcount
        json sub_events_selected
        string dietary_notes
        text guest_wish
        timestamps created_at_updated_at
    }

    GUESTBOOK_ENTRIES {
        bigint id PK
        bigint event_id FK
        string author_name
        text message
        string status "approved | pending | hidden"
        timestamps created_at_updated_at
    }

    AUDIT_LOGS {
        bigint id PK
        bigint user_id FK
        string action
        string target_type
        bigint target_id
        json old_values
        json new_values
        string ip_address
        timestamps created_at_updated_at
    }
```

---

## 4. User Registration & Admin Approval State Machine

All user registrations follow a deterministic state machine:

```mermaid
stateDiagram-v2
    [*] --> Pending : Visitor completes registration form
    Pending --> PendingScreen : User logs in before approval
    Pending --> Approved : Super Admin / Admin approves account
    Pending --> Rejected : Super Admin / Admin rejects account
    Approved --> Suspended : Admin suspends for policy breach
    Suspended --> Approved : Admin lifts suspension
    Rejected --> Pending : Admin allows re-application
    Approved --> CreationStudio : Full access to design, customize & publish
```

### Authorization & Permission Policies:

| User Role | Status | Can Access Studio | Can Publish | Can Access Admin | Permitted Actions |
| :--- | :---: | :---: | :---: | :---: | :--- |
| **`creator`** | `pending` | No | No | No | View Account Pending Approval screen (`/approval-pending`). |
| **`creator`** | `rejected`| No | No | No | View Rejection notice and contact support. |
| **`creator`** | `approved`| **Yes** | **Yes** | No | Browse templates, create drafts, upload photos, publish events, view RSVPs. |
| **`creator`** | `suspended`| No | No | No | View Suspension notice with administrative reasoning. |
| **`admin`** | `approved`| **Yes** | **Yes** | **Yes** | Approve/reject registrations, moderate events, view activity logs. |
| **`superadmin`** | `approved`| **Yes** | **Yes** | **Yes** | Full platform governance, user management, template CRUD, system settings. |

---

## 5. Zero-Daemon Database Queue Execution Architecture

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

* **Execution:** Artisan worker runs `php artisan queue:work database --stop-when-empty --max-time=50 --memory=128 --tries=3 --timeout=30`. Drains pending jobs and immediately terminates once empty.
* **Scheduler Mutex (`->withoutOverlapping(10)`):** Fluent scheduler method (NOT an Artisan CLI flag). Acquires an atomic lock in the `cache` table for up to 10 minutes, preventing overlapping worker processes.
* **Timeout & Retries:** Individual jobs timeout at 30s. Failed jobs retry up to 3 times with exponential backoff (`[15, 60, 300]`).
* **Dead-Letter Handling:** After 3 failures, job moves to `failed_jobs` and triggers an admin alert.

---

## 6. Comprehensive Security Architecture

1. **Defense-in-Depth Form Protection:** Hidden honeypot fields (`hp_account_val`) and 3-second minimum submission timing verification act as supplementary controls against naive automated bots.
2. **Endpoint Rate Limiting:**
   * `/register`: 5 req / 60 min / IP (`throttle:5,60`).
   * `/login`: 5 attempts / 1 min / IP (`throttle:5,1`) with exponential backoff.
   * `/{slug}/rsvp`: 10 req / 1 min / IP (`throttle:10,1`).
   * `/{slug}/guestbook`: 5 req / 1 min / IP (`throttle:5,1`).
3. **Progressive CAPTCHA Escalation:** Public invitation pages are frictionless by default. If an IP exceeds 3 submissions per minute or repeatedly triggers timing anomalies, subsequent submissions require Cloudflare Turnstile verification.
4. **Signed Email Verification:** Uses Laravel `MustVerifyEmail`. Accounts flagged as unverified in the admin queue until the link is confirmed.
5. **Admin MFA / TOTP Protection:** Time-Based One-Time Password (TOTP) two-factor authentication required for all `admin` and `superadmin` logins before accessing `/admin`.
6. **Immediate Session Invalidation:** When an admin suspends a user, `DB::table('sessions')->where('user_id', $user->id)->delete()` purges the active session record from the database. On the user's next HTTP request, Laravel's `StartSession` middleware fails to find the session record, treating them as unauthenticated and redirecting to `/login` with a suspension alert.
7. **CSV Injection Defense (CWE-1236):** Prepends single quote `'` to text cells starting with `=`, `+`, `-`, `@`, `\t`, `\r` during CSV exports.
8. **Upload Magic Byte Verification:** Verifies file headers via PHP `finfo`, re-encodes images through GD/Imagick to strip EXIF GPS data, and disables PHP execution in storage directories.
9. **Immutable Audit Logs:** Model overrides `update()` and `delete()` to disallow modification.

---

## 7. Realistic Image Processing Pipeline

* **Primary Format:** **WebP** (universal mobile and browser support).
* **Conditional Format:** **AVIF** (utilized only if Hostinger's GD or Imagick library advertises active `libavif` support; otherwise transparently falls back to WebP).
* **Realistic File Budgets:**
  * Target: **300KB to 800KB** per responsive variant.
  * Maximum raw upload limit: **5MB** per image.
  * Responsive sizes generated: Thumbnail ($480\text{w}$), Full Screen ($1200\text{w}$), OpenGraph Card ($1200\times 630\text{px}$).

---

<div align="center">

### Current Milestone Status:
**Revision 01.2 Complete — Awaiting Owner Approval**

*(Implementation has not been started. Awaiting explicit owner authorization before beginning Phase A).*

</div>
