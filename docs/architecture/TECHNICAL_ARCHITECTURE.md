# Comprehensive Technical Architecture & Engineering Blueprint: UTSOB

**Platform Name:** **UTSOB** (উৎসব) — Free Digital Invitation & Celebration Platform  
**Document:** `docs/architecture/TECHNICAL_ARCHITECTURE.md`  
**Status:** Revised & Approved (Revision 01)  
**Date:** 2026-11-27  
**Author:** Chief Technology Officer & Principal Systems Architect  

---

## 1. Executive Summary & Stack Evaluation

UTSOB is architected as an original, high-performance, resilient web application engineered to operate with maximum speed and zero financial friction on **Hostinger Shared Web Hosting (hPanel)**.

Following the strategic transition to a **100% Free Platform with Admin-Approved User Access**, all commercial monetization layers, payment gateways (bKash, Nagad, SSLCommerz, Stripe), and external daemon dependencies (Redis, Supervisor, Docker) have been entirely removed.

### Technology Stack Comparison & Selection:

| Architectural Dimension | Option 1: Headless Jamstack (Laravel REST API + Next.js) | Option 2: Full Inertia.js (Laravel + Vue 3 SPA) | Option 3: Modern Hybrid (Laravel 13 + Livewire 3 + Blade + Alpine.js) [SELECTED] |
| :--- | :--- | :--- | :--- |
| **SEO & OpenGraph Rendering** | Complex; requires separate Node.js SSR daemon. | Requires Node SSR server for WhatsApp crawler tags. | **Native & Instant:** Blade renders pure HTML `<meta>` tags instantly for WhatsApp/Facebook. |
| **Hostinger Shared Hosting Compatibility** | Incompatible with shared hosting (requires Node process). | Difficult on shared hosting; requires custom Node runner. | **100% Compatible:** Runs out of the box on PHP 8.3+ with Apache/LiteSpeed web servers. |
| **Mobile Studio Interactivity** | High (React client-side state). | High (Vue reactive store). | **High & Low Complexity:** Livewire 3 + Alpine.js delivers seamless reactivity without build lock-in. |
| **Recipient Page TTFB & Speed** | Moderate (~400–600ms due to multi-hop API SSR). | Moderate (~500ms initial payload). | **Blazing Fast (< 120ms TTFB):** Pure server-rendered cached Blade + lightweight Alpine.js. |
| **Operational & Maintenance Cost** | High ($50–$150/mo minimum for dual-tier hosting). | Moderate ($30–$80/mo). | **Zero Additional Infrastructure Cost:** Runs directly on standard Hostinger Web Hosting. |

---

## 2. Selected Core Technology Stack

```
┌────────────────────────────────────────────────────────────────────────┐
│                        UTSOB SYSTEM STACK MATRIX                       │
├────────────────────────────────────────────────────────────────────────┤
│ Core Backend:       PHP 8.3+ with Latest Laravel 13                    │
│ Database:           MariaDB 10.5+ (InnoDB Storage Engine)              │
│ Cache & Sessions:   Laravel Native Database / File Drivers             │
│ Frontend Framework: Blade Templates + Livewire 3 + Alpine.js v3        │
│ Styling Engine:     Tailwind CSS v3 (Compiled CSS custom properties)   │
│ Image Processing:   Intervention Image v3 (WebP / AVIF via GD library) │
│ Task Scheduler:     Laravel Scheduler via Hostinger Cron (`* * * * *`) │
│ Queue Driver:       `sync` (Synchronous) / `database` queue fallback   │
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
        string role "superadmin | admin | approved_user | pending_user"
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

To protect the platform against automated abuse while maintaining free access, all user registrations follow a deterministic state machine:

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
| **`pending_user`** | `pending` | No | No | No | View Account Pending Approval screen (`/approval-pending`). |
| **`pending_user`** | `rejected`| No | No | No | View Rejection notice and contact support. |
| **`approved_user`**| `approved`| **Yes** | **Yes** | No | Browse templates, create drafts, upload photos, publish events, view RSVPs. |
| **`approved_user`**| `suspended`| No | No | No | View Suspension notice with administrative reasoning. |
| **`admin`** | `approved`| **Yes** | **Yes** | **Yes** | Approve/reject registrations, moderate events, view activity logs. |
| **`superadmin`** | `approved`| **Yes** | **Yes** | **Yes** | Full platform governance, user management, template CRUD, system settings. |

---

## 5. Domain Modules & Boundary Isolation

The backend architecture is structured into modular domains within Laravel:

```
app/
├── Modules/
│   ├── Auth/                 # Registration, Login, Pending Approval Screen
│   │   ├── Controllers/RegisteredUserController.php
│   │   ├── Middleware/EnsureAccountApproved.php
│   │   └── Events/UserRegisteredEvent.php
│   ├── Catalog/              # Categories, Template Registry, Schema Validator
│   │   ├── Models/Template.php
│   │   └── Services/TemplateSchemaValidator.php
│   ├── Studio/               # Event Customizer, Livewire Stepper, Auto-Save
│   │   ├── Livewire/StudioEditor.php
│   │   └── Services/EventPayloadCompiler.php
│   ├── Publishing/           # Slug Resolution, OpenGraph Generator, Cache Warmer
│   │   ├── Controllers/PublicEventController.php
│   │   ├── Services/OpenGraphGenerator.php
│   │   └── Middleware/ResolveEventSlug.php
│   ├── Engagement/           # RSVP Handler, Guestbook Moderation, Calendar ICS
│   │   ├── Controllers/RsvpController.php
│   │   └── Services/CalendarIcsGenerator.php
│   ├── Media/                # Client-Side Crop Receiver, WebP Resizer, Local Disk
│   │   └── Services/MediaOptimizer.php
│   └── Admin/                # Back-Office Governance, User Approval, Moderation
│       ├── Controllers/AdminDashboardController.php
│       ├── Controllers/UserApprovalController.php
│       └── Middleware/EnsureSuperAdmin.php
```

---

## 6. Publishing Lifecycle on Free Platform

When an approved creator clicks "Publish":

```
[ Approved Host Taps "Publish" ]
                │
                ▼
[ 1. Pre-Flight Validation ]
     • Ensures required fields (Date, Venue, Title) are valid
     • Checks custom slug availability in MariaDB
                │
                ▼
[ 2. Atomic Database Transaction ]
     • Updates event.status = 'published'
     • Sets published_at = now(), expires_at = now() + 1 year
                │
                ▼
[ 3. OpenGraph Social Card Generation ]
     • Composes 1200x630 JPEG with couple portrait and template frame
     • Saves to `storage/app/public/media/og/{slug}.jpg`
                │
                ▼
[ 4. Instant URL Activation & Sharing ]
     • Direct URL `yourdomain.com/e/{slug}` goes live immediately
     • Accessible to public guests without requiring recipient registration
     • WhatsApp & Messenger share sheet populated with pre-formatted invite
```

---

## 7. Security Architecture & Threat Mitigation

1. **Self-Modification Defense:**
   * Users can never alter their own `role` or `approval_status`. The `approval_status` field is protected in Eloquent via mass-assignment guards (`$guarded = ['id', 'role', 'approval_status']`).
2. **Directory Isolation on Hostinger:**
   * All PHP application source files, `.env`, and private storage live outside `public_html/`. The web server physically cannot serve source files or credentials.
3. **CSRF & XSS Protection:**
   * Standard Laravel CSRF tokens on all POST/PUT/DELETE routes.
   * Template content is escaped via Blade (`{{ $content }}`). Raw HTML is strictly disallowed in guest inputs.
4. **Rate Limiting:**
   * Public RSVP submissions throttled to 10 per minute per IP (`throttle:10,1`).
   * Registration requests throttled to 5 per hour per IP.

---

*This concludes the revised Technical Architecture. Refer to `docs/architecture/DATABASE_ARCHITECTURE.md` and `docs/architecture/HOSTINGER_DEPLOYMENT.md` for specific implementation guidelines.*
