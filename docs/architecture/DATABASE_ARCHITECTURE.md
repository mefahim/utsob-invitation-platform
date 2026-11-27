# Comprehensive Database Architecture & MariaDB Specification: UTSOB

**Platform Name:** **UTSOB** (উৎসব) — Free Digital Invitation & Celebration Platform  
**Document:** `docs/architecture/DATABASE_ARCHITECTURE.md`  
**Status:** Completed & Approved  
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
        string role "superadmin | admin | approved_user | pending_user"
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

## 3. Data Dictionary & Detailed Table Specifications

### 3.1 Table: `users`
Manages identity, authentication credentials, role-based access, and the multi-state registration approval workflow.

| Column | Type | Nullable | Default | Description & Constraints |
| :--- | :--- | :---: | :---: | :--- |
| `id` | `BIGINT UNSIGNED` | No | Auto | Primary Key. |
| `name` | `VARCHAR(120)` | No | — | Full name of the user. |
| `email` | `VARCHAR(191)` | No | — | Unique email address (`UNIQUE` index). |
| `phone` | `VARCHAR(25)` | Yes | NULL | Optional mobile contact number (`UNIQUE` index). |
| `email_verified_at` | `TIMESTAMP` | Yes | NULL | Timestamp of email verification. |
| `password` | `VARCHAR(255)` | No | — | Bcrypt / Argon2id hashed password. |
| `role` | `ENUM` | No | `pending_user` | Values: `'superadmin'`, `'admin'`, `'approved_user'`, `'pending_user'`. Indexed. |
| `approval_status` | `ENUM` | No | `pending` | Values: `'pending'`, `'approved'`, `'rejected'`, `'suspended'`. Indexed. |
| `rejection_reason` | `TEXT` | Yes | NULL | Administrative explanation provided if rejected or suspended. |
| `approved_at` | `TIMESTAMP` | Yes | NULL | Timestamp when account was transitioned to approved. |
| `approved_by` | `BIGINT UNSIGNED` | Yes | NULL | Foreign Key $\rightarrow$ `users(id)`. Admin who approved. |
| `suspended_at` | `TIMESTAMP` | Yes | NULL | Timestamp when account was suspended. |
| `suspended_by` | `BIGINT UNSIGNED` | Yes | NULL | Foreign Key $\rightarrow$ `users(id)`. Admin who suspended. |
| `avatar_url` | `VARCHAR(255)` | Yes | NULL | Path to user profile thumbnail. |
| `remember_token` | `VARCHAR(100)` | Yes | NULL | Laravel auth remember me token. |
| `created_at` | `TIMESTAMP` | Yes | NULL | Record creation timestamp. |
| `updated_at` | `TIMESTAMP` | Yes | NULL | Record update timestamp. |
| `deleted_at` | `TIMESTAMP` | Yes | NULL | Soft delete timestamp. |

**Indexes & Keys:**
* `PRIMARY KEY (id)`
* `UNIQUE KEY users_email_unique (email)`
* `UNIQUE KEY users_phone_unique (phone)`
* `KEY users_role_approval_status_index (role, approval_status)`
* `CONSTRAINT fk_users_approved_by FOREIGN KEY (approved_by) REFERENCES users(id) ON DELETE SET NULL`
* `CONSTRAINT fk_users_suspended_by FOREIGN KEY (suspended_by) REFERENCES users(id) ON DELETE SET NULL`

---

### 3.2 Table: `categories`
Defines the thematic and celebration categories available across the platform.

| Column | Type | Nullable | Default | Description & Constraints |
| :--- | :--- | :---: | :---: | :--- |
| `id` | `BIGINT UNSIGNED` | No | Auto | Primary Key. |
| `slug` | `VARCHAR(80)` | No | — | Human-readable unique route identifier (`UNIQUE`). |
| `name_en` | `VARCHAR(100)` | No | — | Category name in English (e.g., "Wedding & Nuptials"). |
| `name_bn` | `VARCHAR(150)` | No | — | Category name in Bengali (e.g., "বিবাহ ও শুভ পরিণয়"). |
| `description_en` | `TEXT` | Yes | NULL | Detailed English description. |
| `description_bn` | `TEXT` | Yes | NULL | Detailed Bengali description. |
| `icon_name` | `VARCHAR(50)` | Yes | NULL | Blade Heroicon/Lucide icon identifier. |
| `display_order` | `INTEGER` | No | `0` | Sequence order for navigation display. |
| `is_active` | `BOOLEAN` | No | `TRUE` | Toggle visibility in public catalog. |
| `created_at`, `updated_at` | `TIMESTAMP` | Yes | NULL | Timestamps. |

---

### 3.3 Table: `templates`
Stores schema-driven invitation designs registered in the platform catalog.

| Column | Type | Nullable | Default | Description & Constraints |
| :--- | :--- | :---: | :---: | :--- |
| `id` | `BIGINT UNSIGNED` | No | Auto | Primary Key. |
| `category_id` | `BIGINT UNSIGNED` | No | — | Foreign Key $\rightarrow$ `categories(id)`. |
| `slug` | `VARCHAR(80)` | No | — | Unique template identifier (e.g., `royal-heritage-wedding`). |
| `name` | `VARCHAR(120)` | No | — | Display title of the template. |
| `version` | `VARCHAR(20)` | No | `1.0.0` | Semantic version string for template locking. |
| `description` | `TEXT` | Yes | NULL | Summary of design style and intended occasions. |
| `manifest_schema` | `LONGTEXT (JSON)` | No | — | JSON Schema specifying supported slots and theme constraints. |
| `default_theme` | `LONGTEXT (JSON)` | No | — | Default color palette, typography tokens, and audio presets. |
| `preview_image_url`| `VARCHAR(255)` | No | — | Path to high-resolution preview mockup. |
| `is_active` | `BOOLEAN` | No | `TRUE` | Whether template is selectable in studio. |
| `created_at`, `updated_at` | `TIMESTAMP` | Yes | NULL | Timestamps. |
| `deleted_at` | `TIMESTAMP` | Yes | NULL | Soft delete timestamp. |

**Indexes & Keys:**
* `PRIMARY KEY (id)`
* `UNIQUE KEY templates_slug_unique (slug)`
* `KEY templates_category_id_is_active_index (category_id, is_active)`
* `CONSTRAINT fk_templates_category_id FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE`

---

### 3.4 Table: `events`
Stores user-created invitation instances, customization state, public slugs, and publishing status.

| Column | Type | Nullable | Default | Description & Constraints |
| :--- | :--- | :---: | :---: | :--- |
| `id` | `BIGINT UNSIGNED` | No | Auto | Primary Key. |
| `user_id` | `BIGINT UNSIGNED` | No | — | Foreign Key $\rightarrow$ `users(id)`. Creator account. |
| `template_id` | `BIGINT UNSIGNED` | No | — | Foreign Key $\rightarrow$ `templates(id)`. Design base. |
| `slug` | `VARCHAR(80)` | No | — | Unique public URL identifier (`UNIQUE`). Indexed. |
| `title` | `VARCHAR(150)` | No | — | Title of the event (e.g., "Tania & Farhan's Wedding"). |
| `primary_date` | `DATETIME` | No | — | Primary celebration date and time. Indexed. |
| `timezone` | `VARCHAR(50)` | No | `Asia/Dhaka` | Timezone identifier. |
| `status` | `ENUM` | No | `draft` | Values: `'draft'`, `'published'`, `'expired'`, `'suspended'`. Indexed. |
| `payload_data` | `LONGTEXT (JSON)` | No | — | Full schema-compliant JSON state (text, colors, media, slots). |
| `passcode_hash` | `VARCHAR(255)` | Yes | NULL | Optional bcrypt hash for private passcode protection. |
| `og_image_url` | `VARCHAR(255)` | Yes | NULL | Path to generated 1200x630 OpenGraph social card. |
| `view_count` | `BIGINT UNSIGNED` | No | `0` | Total recipient views counter. |
| `published_at` | `TIMESTAMP` | Yes | NULL | Timestamp of initial publication. |
| `expires_at` | `TIMESTAMP` | Yes | NULL | Hosting validity limit (defaults to 1 year post-event). |
| `created_at`, `updated_at` | `TIMESTAMP` | Yes | NULL | Timestamps. |
| `deleted_at` | `TIMESTAMP` | Yes | NULL | Soft delete timestamp. |

**Indexes & Keys:**
* `PRIMARY KEY (id)`
* `UNIQUE KEY events_slug_unique (slug)`
* `KEY events_user_id_status_index (user_id, status)`
* `KEY events_status_primary_date_index (status, primary_date)`
* `CONSTRAINT fk_events_user_id FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE`
* `CONSTRAINT fk_events_template_id FOREIGN KEY (template_id) REFERENCES templates(id) ON DELETE RESTRICT`

---

### 3.5 Table: `event_schedules`
Normalized table for multi-day, multi-ritual sub-events (*Gaye Holud*, *Mehendi*, *Nikah/Biye*, *Bou Bhat/Reception*).

| Column | Type | Nullable | Default | Description & Constraints |
| :--- | :--- | :---: | :---: | :--- |
| `id` | `BIGINT UNSIGNED` | No | Auto | Primary Key. |
| `event_id` | `BIGINT UNSIGNED` | No | — | Foreign Key $\rightarrow$ `events(id)`. |
| `sub_event_key` | `VARCHAR(50)` | No | — | Key identifier (e.g., `holud`, `reception`). |
| `title_en` | `VARCHAR(100)` | No | — | English title (e.g., "Gaye Holud & Sangeet"). |
| `title_bn` | `VARCHAR(150)` | No | — | Bengali title (e.g., "গায়ে হলুদ ও সঙ্গীত সন্ধ্যা"). |
| `start_time` | `DATETIME` | No | — | Starting timestamp. |
| `end_time` | `DATETIME` | Yes | NULL | Ending timestamp. |
| `venue_name` | `VARCHAR(120)` | No | — | Name of hall / venue. |
| `venue_address` | `TEXT` | No | — | Physical street address. |
| `dress_code_en` | `VARCHAR(100)` | Yes | NULL | Recommended attire in English. |
| `dress_code_bn` | `VARCHAR(150)` | Yes | NULL | Recommended attire in Bengali. |
| `map_url` | `VARCHAR(500)` | Yes | NULL | Google Maps direction link. |
| `display_order` | `INTEGER` | No | `0` | Chronological sorting order. |
| `created_at`, `updated_at` | `TIMESTAMP` | Yes | NULL | Timestamps. |

**Indexes & Keys:**
* `PRIMARY KEY (id)`
* `KEY event_schedules_event_id_display_order_index (event_id, display_order)`
* `CONSTRAINT fk_event_schedules_event_id FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE`

---

### 3.6 Table: `media_assets`
Maintains records of uploaded and cropped images, background audio files, and generated OpenGraph cards.

| Column | Type | Nullable | Default | Description & Constraints |
| :--- | :--- | :---: | :---: | :--- |
| `id` | `BIGINT UNSIGNED` | No | Auto | Primary Key. |
| `event_id` | `BIGINT UNSIGNED` | Yes | NULL | Foreign Key $\rightarrow$ `events(id)`. |
| `user_id` | `BIGINT UNSIGNED` | No | — | Foreign Key $\rightarrow$ `users(id)`. |
| `file_name` | `VARCHAR(191)` | No | — | Sanitized original filename. |
| `disk` | `VARCHAR(30)` | No | `local` | Storage driver (`local` on shared hosting). |
| `file_path` | `VARCHAR(255)` | No | — | Relative path in `storage/app/public/`. |
| `mime_type` | `VARCHAR(80)` | No | — | Validated MIME type (`image/webp`, `audio/mpeg`). |
| `file_size_bytes` | `INTEGER UNSIGNED` | No | — | File size in bytes. |
| `width` | `INTEGER UNSIGNED` | Yes | NULL | Image width in pixels. |
| `height` | `INTEGER UNSIGNED` | Yes | NULL | Image height in pixels. |
| `created_at`, `updated_at` | `TIMESTAMP` | Yes | NULL | Timestamps. |

---

### 3.7 Table: `rsvps`
Stores guest attendance confirmations, headcounts, dietary requirements, and well-wishes.

| Column | Type | Nullable | Default | Description & Constraints |
| :--- | :--- | :---: | :---: | :--- |
| `id` | `BIGINT UNSIGNED` | No | Auto | Primary Key. |
| `event_id` | `BIGINT UNSIGNED` | No | — | Foreign Key $\rightarrow$ `events(id)`. |
| `guest_name` | `VARCHAR(100)` | No | — | Full name of attending guest. |
| `guest_phone` | `VARCHAR(25)` | Yes | NULL | Phone number for verification and deduplication. |
| `guest_email` | `VARCHAR(191)` | Yes | NULL | Email address. |
| `attendance_status` | `ENUM` | No | `attending` | Values: `'attending'`, `'declined'`. Indexed. |
| `total_headcount` | `INTEGER UNSIGNED`| No | `1` | Total attendees in group (1 to 10). |
| `sub_events_selected`| `LONGTEXT (JSON)` | Yes | NULL | JSON array of selected sub-event IDs attending. |
| `dietary_notes` | `VARCHAR(255)` | Yes | NULL | Special dietary preferences or requests. |
| `guest_wish` | `TEXT` | Yes | NULL | Personal message submitted alongside RSVP. |
| `created_at`, `updated_at` | `TIMESTAMP` | Yes | NULL | Timestamps. |

**Indexes & Keys:**
* `PRIMARY KEY (id)`
* `KEY rsvps_event_id_attendance_status_index (event_id, attendance_status)`
* `KEY rsvps_event_id_guest_phone_index (event_id, guest_phone)`
* `CONSTRAINT fk_rsvps_event_id FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE`

---

### 3.8 Table: `guestbook_entries`
Stores public and private messages left on the celebration page.

| Column | Type | Nullable | Default | Description & Constraints |
| :--- | :--- | :---: | :---: | :--- |
| `id` | `BIGINT UNSIGNED` | No | Auto | Primary Key. |
| `event_id` | `BIGINT UNSIGNED` | No | — | Foreign Key $\rightarrow$ `events(id)`. |
| `author_name` | `VARCHAR(100)` | No | — | Name of well-wisher. |
| `message` | `TEXT` | No | — | Congratulatory message content. |
| `status` | `ENUM` | No | `approved` | Values: `'approved'`, `'pending'`, `'hidden'`. |
| `created_at`, `updated_at` | `TIMESTAMP` | Yes | NULL | Timestamps. |
| `deleted_at` | `TIMESTAMP` | Yes | NULL | Soft delete timestamp. |

---

### 3.9 Table: `audit_logs`
Tracks critical administrative actions including user account approvals, rejections, suspensions, and event moderations.

| Column | Type | Nullable | Default | Description & Constraints |
| :--- | :--- | :---: | :---: | :--- |
| `id` | `BIGINT UNSIGNED` | No | Auto | Primary Key. |
| `user_id` | `BIGINT UNSIGNED` | Yes | NULL | Foreign Key $\rightarrow$ `users(id)`. Acting admin. |
| `action` | `VARCHAR(80)` | No | — | Action key (e.g., `user.approved`, `event.suspended`). |
| `target_type` | `VARCHAR(80)` | No | — | Target entity class (e.g., `App\Models\User`). |
| `target_id` | `BIGINT UNSIGNED` | No | — | Target entity primary key ID. |
| `old_values` | `LONGTEXT (JSON)` | Yes | NULL | Previous state before modification. |
| `new_values` | `LONGTEXT (JSON)` | Yes | NULL | New state after modification. |
| `ip_address` | `VARCHAR(45)` | Yes | NULL | IPv4 / IPv6 address of actor. |
| `user_agent` | `TEXT` | Yes | NULL | Browser User-Agent header. |
| `created_at`, `updated_at` | `TIMESTAMP` | Yes | NULL | Timestamps. |

---

### 3.10 Infrastructure Tables (Standard Laravel MariaDB Drivers)
To eliminate Redis and external daemons, standard Laravel database drivers are utilized:

1. **`cache` and `cache_locks`**:
   * Created via `php artisan make:cache-table`.
   * Key-value pair storage with expiration timestamps for application and template caching.
2. **`sessions`**:
   * Created via `php artisan make:session-table`.
   * Stores user session tokens, payload serialization, and last activity timestamps.
3. **`jobs` and `failed_jobs`**:
   * Created via `php artisan make:queue-table`.
   * Powers the `database` queue driver for asynchronous processing via scheduled cron tasks.

---

## 4. Production Database Configuration (`.env`)

For Hostinger Shared Hosting with MariaDB, the `.env` database block is configured as follows:

```ini
DB_CONNECTION=mariadb
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=uXXXXX_utsob_db
DB_USERNAME=uXXXXX_utsob_user
DB_PASSWORD=your_secure_generated_password

# Database Driver for Cache, Sessions, and Queues
CACHE_STORE=database
SESSION_DRIVER=database
QUEUE_CONNECTION=sync
```

*(Note: In Laravel 11/12/13, `DB_CONNECTION=mariadb` utilizes Laravel's optimized dedicated MariaDB driver. If targeting an older driver, `DB_CONNECTION=mysql` with PDO MySQL remains 100% compatible).*

---

*This concludes the Database Architecture specification. Next, review `docs/architecture/HOSTINGER_DEPLOYMENT.md` for production web server configuration.*
