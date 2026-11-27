# Comprehensive Database Architecture & MariaDB Specification: UTSOB

**Platform Name:** **UTSOB** (উৎসব) — Free Digital Invitation & Celebration Platform  
**Document:** `docs/architecture/DATABASE_ARCHITECTURE.md`  
**Status:** Pre-Implementation Validation (Revision 01.1) — Awaiting Owner Approval  
**Date:** 2026-11-27  
**Author:** Lead Database Architect & Laravel Technical Specialist  

---

## 1. Database Management System & Hostinger Compatibility

UTSOB is architected to run in production on **Hostinger Shared Web Hosting (hPanel)** using **MariaDB** with the **InnoDB storage engine**.

### 1.1 RDBMS Identification & Server Version Verification
Hostinger utilizes MariaDB as its relational database management system. To guarantee complete compatibility between Laravel 13 and the active Hostinger server cluster, the database administrator or deployment engineer must execute:

```sql
SELECT VERSION();
```

* **Expected Output Pattern:** `10.5.x-MariaDB`, `10.6.x-MariaDB`, or `10.11.x-MariaDB`.
* **Laravel 13 Requirements:** Laravel officially supports MariaDB version `10.3+`. The modern MariaDB clusters provisioned by Hostinger (`10.5` through `10.11+`) comfortably exceed this threshold.
* **Storage Engine:** Strictly configured to `ENGINE=InnoDB` across all migration tables to guarantee ACID transactions, row-level locking, and foreign key referential integrity.
* **Character Set & Collation:** `utf8mb4` with `utf8mb4_unicode_ci` (or `utf8mb4_uca1400_ai_ci` on MariaDB 10.10+), ensuring flawless storage and rendering of complex Bengali script glyphs (যুক্তবর্ণ) and emojis.

### 1.2 MariaDB JSON Column Compatibility
* In MariaDB, the `JSON` column type is technically an alias for `LONGTEXT` accompanied by an automated check constraint `CHECK (JSON_VALID(column_name))`.
* MariaDB 10.5+ provides native support for all standard JSON extraction and querying functions (`JSON_EXTRACT`, `JSON_UNQUOTE`, `JSON_CONTAINS`, and arrow syntax `->` / `->>`).
* Laravel's query builder and Eloquent automatically handle attribute casting (`protected $casts = ['payload_data' => 'array']`), ensuring transparent serialization and deserialization without database driver quirks.

---

## 2. Complete Entity-Relationship Model

```mermaid
erDiagram
    USERS ||--o{ EVENTS : owns
    USERS ||--o{ AUDIT_LOGS : performs
    USERS ||--o{ NOTIFICATIONS : receives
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
        timestamp email_verified_at
        string password
        string role "superadmin | admin | creator"
        string approval_status "pending | approved | rejected | suspended"
        text rejection_reason
        timestamp approved_at
        bigint approved_by FK
        timestamp suspended_at
        bigint suspended_by FK
        string avatar_url
        string remember_token
        timestamps created_at_updated_at
        softDeletes deleted_at
    }

    CATEGORIES {
        bigint id PK
        string slug UK
        string name_en
        string name_bn
        text description_en
        text description_bn
        string icon_name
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
        text description
        json manifest_schema
        json default_theme
        string preview_image_url
        boolean is_active
        timestamps created_at_updated_at
        softDeletes deleted_at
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
        softDeletes deleted_at
    }

    EVENT_SCHEDULES {
        bigint id PK
        bigint event_id FK
        string sub_event_key
        string title_en
        string title_bn
        datetime start_time
        datetime end_time
        string venue_name
        text venue_address
        string dress_code_en
        string dress_code_bn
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
        integer width
        integer height
        timestamps created_at_updated_at
    }

    RSVPS {
        bigint id PK
        bigint event_id FK
        string guest_name
        string guest_phone
        string guest_email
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
        softDeletes deleted_at
    }

    NOTIFICATIONS {
        uuid id PK
        string type
        string notifiable_type
        bigint notifiable_id
        text data
        timestamp read_at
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
        text user_agent
        timestamps created_at_updated_at
    }
```

---

## 3. Relational Consistency & Integrity Specifications

### 3.1 Role vs. Approval Status Separation of Concerns
To eliminate state ambiguity:
* **`role`**: Defines identity tier. Values: `'superadmin'`, `'admin'`, `'creator'`.
* **`approval_status`**: Defines operational access gate. Values: `'pending'`, `'approved'`, `'rejected'`, `'suspended'`.
* A user with `role = 'creator'` cannot access the studio or publish invitations until `approval_status == 'approved'`.
* An `admin` or `superadmin` has elevated administrative authority and is seeded with `approval_status = 'approved'`.

### 3.2 Foreign Key Referential Integrity & Deletion Rules
1. `events.user_id` $\rightarrow$ `ON DELETE RESTRICT`: Prevents accidental hard-deletion of users who have active celebrations. User removal uses `SoftDeletes`.
2. `events.template_id` $\rightarrow$ `ON DELETE RESTRICT`: Active templates cannot be hard-deleted if referenced by any event.
3. `event_schedules.event_id` $\rightarrow$ `ON DELETE CASCADE`: Deleting an event cleanly removes its sub-schedules.
4. `rsvps.event_id` $\rightarrow$ `ON DELETE CASCADE`: Deleting an event cascades to its RSVP records.
5. `guestbook_entries.event_id` $\rightarrow$ `ON DELETE CASCADE`: Deleting an event cascades to guestbook entries.
6. `media_assets.event_id` $\rightarrow$ `ON DELETE SET NULL`: Media records persist for disk audit even if event record is removed.
7. `audit_logs.user_id` $\rightarrow$ `ON DELETE SET NULL`: Audit trails are immutable and remain permanently even if user accounts are soft-deleted.

### 3.3 RSVP Deduplication & Headcount Protection
* Deduplication key: `(event_id, guest_phone)` or `(event_id, guest_email)`.
* When a guest submits an RSVP with an existing phone number for that celebration, the system prompts: *"We found an existing RSVP for this phone number. Would you like to update your response?"*
* Confirming updates the existing `rsvps` record rather than creating a duplicate row that would distort the host's catering and seating numbers.

### 3.4 Public Slug Reservation Blacklist
The `events.slug` column is protected by a strict system blacklist:
`admin`, `api`, `auth`, `login`, `register`, `dashboard`, `studio`, `templates`, `pricing`, `support`, `terms`, `privacy`, `sitemap`, `robots`, `assets`, `storage`, `media`, `approval-pending`, `account-suspended`, `account-rejected`.

### 3.5 CSV Injection Protection (CWE-1236)
When exporting RSVPs or Guestbook messages to CSV:
Any text field beginning with `=`, `+`, `-`, `@`, `\t`, or `\r` is sanitized by prepending a single quote `'` to prevent spreadsheet software (Microsoft Excel, Google Sheets) from executing malicious dynamic formulas.

### 3.6 Audit Log Immutability & Retention
* `audit_logs` is strictly an append-only table.
* The Eloquent model overrides `update()` and `delete()` to disallow modification.
* Retention policy: Retained for a minimum of 1 year. Scheduled artisan task archives records older than 365 days to cold compressed CSV backups.

### 3.7 Notification Delivery Failure Handling
Email notifications wrap inside `try/catch` blocks or run via the database queue. If Hostinger SMTP encounters transient connection timeouts, the error is recorded in `failed_jobs` without aborting the user's registration or RSVP submission transaction.

---

## 4. Production Database Configuration (`.env`)

```ini
DB_CONNECTION=mariadb
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=uXXXXX_utsob_db
DB_USERNAME=uXXXXX_utsob_user
DB_PASSWORD=your_secure_generated_password

# Database Driver for Cache, Sessions, and Queues (No Redis)
CACHE_STORE=database
SESSION_DRIVER=database
QUEUE_CONNECTION=sync
```

---

<div align="center">

### Current Milestone Status:
**Pre-Implementation Validation (Revision 01.1) — Awaiting Owner Approval**

*(Implementation has not been started. Awaiting explicit owner authorization before beginning Phase A).*

</div>
