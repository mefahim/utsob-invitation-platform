# Comprehensive Technical Architecture & Engineering Blueprint: UTSOB

**Platform Name:** **UTSOB** (উৎসব)  
**Document:** `docs/architecture/TECHNICAL_ARCHITECTURE.md`  
**Status:** Completed & Verified  
**Date:** 2026-11-27  
**Author:** Chief Technology Officer & Principal Systems Architect  

---

## 1. Executive Summary & Technology Stack Evaluation

UTSOB is designed as a resilient, high-performance, cost-efficient web platform capable of serving millions of mobile page impressions during viral wedding and festival seasons.

A critical engineering mandate is versatility: the system must operate seamlessly on modern cloud containers (Docker, AWS ECS, DigitalOcean App Platform) while retaining **100% native compatibility with standard LAMP shared hosting environments (cPanel, LiteSpeed Web Server, MySQL)**—a vital operational requirement for regional cost optimization and accessibility.

### Technology Stack Comparison:

| Architectural Dimension | Option 1: Headless Jamstack (Laravel REST API + Next.js) | Option 2: Full Inertia.js (Laravel + Vue 3 SPA) | Option 3: Modern Hybrid (Laravel 11 + Livewire 3 + Blade + Alpine.js) [SELECTED] |
| :--- | :--- | :--- | :--- |
| **SEO & OpenGraph Rendering** | Complex; requires separate Node.js SSR daemon. | Requires Node SSR server for WhatsApp crawler tags. | **Native & Instant:** Blade renders pure HTML `<meta>` tags instantly for WhatsApp/Facebook. |
| **Hosting Compatibility** | Incompatible with shared hosting (requires Node process). | Difficult on shared hosting; requires custom Node runner. | **100% Shared Hosting Compatible:** Runs out of the box on PHP 8.2+ with Apache/LiteSpeed. |
| **Mobile Studio Interactivity** | High (React client-side state). | High (Vue reactive store). | **High & Low Complexity:** Livewire 3 + Alpine.js delivers seamless reactivity without build lock-in. |
| **Recipient Page TTFB & Speed** | Moderate (~400–600ms due to multi-hop API SSR). | Moderate (~500ms initial payload). | **Blazing Fast (< 120ms TTFB):** Pure server-rendered cached Blade + lightweight Alpine.js. |
| **Maintenance & DevOps Cost** | High ($50–$150/mo minimum for dual-tier hosting). | Moderate ($30–$80/mo). | **Ultra-Low ($5–$25/mo on VPS or shared cPanel).** |

---

## 2. Selected Core Technology Stack

```
┌────────────────────────────────────────────────────────────────────────┐
│                        UTSOB SYSTEM STACK MATRIX                       │
├────────────────────────────────────────────────────────────────────────┤
│ Core Backend:       PHP 8.2+ / 8.3+ with Laravel 11                    │
│ Database:           MySQL 8.0+ / MariaDB 10.6+ (Native JSON support)   │
│ In-Memory Cache:    Redis 7.0+ (Fallback: File / Database Cache driver)│
│ Frontend Framework: Blade Templates + Livewire 3 + Alpine.js v3        │
│ Styling Engine:     Tailwind CSS v3 (Compiled CSS custom properties)   │
│ Image Processing:   Intervention Image v3 (WebP / AVIF via GD / Imagick│
│ Async Queue Worker: Laravel Horizon / Database Queue fallback          │
│ Payment Gateways:   Modular Gateway Driver:                            │
│                     • bKash Direct Checkout API                        │
│                     • Nagad PGW API                                    │
│                     • SSLCommerz (Visa, Mastercard, Amex, MFS)         │
│                     • Stripe Checkout (International USD/EUR)          │
│ File Storage:       Flysystem Abstraction:                             │
│                     • Local Disk (`storage/app/public`)                │
│                     • Cloudflare R2 / AWS S3 (S3-compatible API)       │
└────────────────────────────────────────────────────────────────────────┘
```

---

## 3. Database Architecture & Entity-Relationship Schema

The database schema utilizes an optimal blend of strongly typed relational tables for transactions and indexed `JSON` columns for flexible, schema-driven template customization.

```mermaid
erDiagram
    USERS ||--o{ EVENTS : creates
    CATEGORIES ||--o{ TEMPLATES : contains
    TEMPLATES ||--o{ EVENTS : styles
    EVENTS ||--o{ RSVPS : receives
    EVENTS ||--o{ GUESTBOOK_ENTRIES : collects
    EVENTS ||--o{ PAYMENTS : generates
    EVENTS ||--o{ MEDIA_ASSETS : owns
    USERS ||--o{ AUDIT_LOGS : performs

    USERS {
        bigint id PK
        string name
        string email UK
        string phone UK
        timestamp email_verified_at
        string password
        string role "creator | admin | superadmin"
        string avatar_url
        timestamps created_at
    }

    CATEGORIES {
        bigint id PK
        string slug UK
        string name_en
        string name_bn
        integer display_order
        boolean is_active
        timestamps created_at
    }

    TEMPLATES {
        bigint id PK
        bigint category_id FK
        string slug UK
        string name
        string version
        string tier "free | celebration | royal"
        json manifest_schema
        json default_theme
        string preview_image_url
        boolean is_active
        timestamps created_at
    }

    EVENTS {
        bigint id PK
        bigint user_id FK
        bigint template_id FK
        string slug UK
        string title
        datetime primary_date
        string timezone
        string status "draft | pending_payment | published | expired | suspended"
        string tier "free | celebration | royal"
        json payload_data
        string passcode_hash
        string og_image_url
        integer view_count
        timestamp published_at
        timestamp expires_at
        timestamps created_at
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
        timestamps created_at
    }

    GUESTBOOK_ENTRIES {
        bigint id PK
        bigint event_id FK
        string author_name
        text message
        string status "approved | pending | hidden"
        timestamps created_at
    }

    PAYMENTS {
        bigint id PK
        bigint event_id FK
        bigint user_id FK
        string transaction_ref UK
        string gateway "bkash | nagad | sslcommerz | stripe"
        string gateway_tx_id
        decimal amount 10,2
        string currency "BDT | USD"
        string status "pending | completed | failed | refunded"
        json gateway_response
        timestamps created_at
    }

    MEDIA_ASSETS {
        bigint id PK
        bigint event_id FK
        string file_name
        string disk "local | r2 | s3"
        string file_path
        string mime_type
        integer file_size_bytes
        integer width
        integer height
        timestamps created_at
    }

    AUDIT_LOGS {
        bigint id PK
        bigint user_id FK
        string action
        string target_type
        bigint target_id
        string ip_address
        text user_agent
        timestamps created_at
    }
```

---

## 4. Application Modules & Boundary Isolation

The codebase is organized into domain-driven modules inside the Laravel framework:

```
app/
├── Modules/
│   ├── Catalog/              # Categories, Template Registry, Schema Validators
│   │   ├── Models/
│   │   ├── Services/TemplateSchemaValidator.php
│   │   └── Repositories/
│   ├── Studio/               # Event Customizer, Livewire Components, Auto-save
│   │   ├── Livewire/StudioEditor.php
│   │   ├── Services/EventPayloadCompiler.php
│   │   └── Actions/SaveDraftAction.php
│   ├── Publishing/           # Slug Resolution, OpenGraph Engine, Cache Warmer
│   │   ├── Controllers/PublicEventController.php
│   │   ├── Services/OpenGraphGenerator.php
│   │   └── Middleware/ResolveEventSlug.php
│   ├── Engagement/           # RSVP Handler, Guestbook Moderation, Calendar ICS
│   │   ├── Controllers/RsvpController.php
│   │   ├── Services/CalendarIcsGenerator.php
│   │   └── Events/RsvpSubmittedEvent.php
│   ├── Media/                # Client-Side Crop Receiver, WebP Resizer, Storage
│   │   ├── Services/MediaOptimizer.php
│   │   └── Actions/GenerateResponsiveVariantsAction.php
│   ├── Billing/              # bKash, Nagad, SSLCommerz, Stripe Gateways
│   │   ├── Contracts/PaymentGatewayInterface.php
│   │   ├── Drivers/BkashGateway.php
│   │   ├── Drivers/SslCommerzGateway.php
│   │   └── Controllers/PaymentWebhookController.php
│   └── Admin/                # Back-Office Governance, Moderation, Analytics
│       ├── Controllers/AdminDashboardController.php
│       └── Middleware/EnsureSuperAdmin.php
```

---

## 5. Publishing Pipeline & High-Performance Caching

When an event transitions to `published`, UTSOB initiates a high-efficiency publishing sequence:

```
[ Host Taps "Publish" & Completes Checkout ]
                     │
                     ▼
[ 1. Atomic Database Transaction ]
     • Updates event.status = 'published'
     • Sets published_at = now(), expires_at = now() + tier_duration
                     │
                     ▼
[ 2. Asynchronous Queue Job: GenerateOpenGraphCard ]
     • Merges template frame, couple photo, and typography into 1200x630 JPEG
     • Stores to `media/og/{slug}.jpg`
                     │
                     ▼
[ 3. Cache Warming & Redis Compilation ]
     • Renders complete Blade HTML with dynamic CSS variables
     • Stores pre-compiled payload in Redis Key: `event_cache:{slug}` (TTL: 24h)
                     │
                     ▼
[ 4. Recipient Access (`utsob.me/e/{slug}`) ]
     • Request hits Cloudflare / LiteSpeed Cache: Sub-80ms edge delivery
     • If cache miss: Laravel reads Redis in 2ms, returns compiled Blade in < 30ms
```

### Cache Invalidation Strategy:
Whenever the host edits any content in the Creation Studio and saves, a Laravel Model Observer instantly purges `event_cache:{slug}` and instructs the CDN to purge the edge URL, ensuring guests always see real-time updates without stale data.

---

## 6. Payment Gateway Abstraction & Transaction Safety

To support both local mobile wallets (bKash, Nagad) and international credit cards without spaghetti code, UTSOB employs the **Strategy Pattern**:

```php
interface PaymentGatewayInterface
{
    public function initiatePayment(Payment $payment): GatewayRedirectResponse;
    public function verifyPayment(Request $request): PaymentVerificationResult;
    public function processWebhook(Request $request): WebhookResult;
    public function initiateRefund(Payment $payment, float $amount): RefundResult;
}
```

### Idempotency & Webhook Protection:
* All incoming webhooks (`/webhooks/payment/{gateway}`) require cryptographic signature validation (e.g., HMAC-SHA256).
* All transactions are processed inside database transactions using pessimistic row locking (`Payment::where(...)->lockForUpdate()->first()`).
* Duplicate webhook deliveries are rejected safely through unique constraint checks on `gateway_tx_id`.

---

## 7. Security Architecture & Threat Mitigation

UTSOB implements enterprise-grade application security:

1. **XSS Prevention (Cross-Site Scripting):**
   * All user text rendered on public templates passes through strict Blade escaping (`{{ $text }}`).
   * JSON payloads injected into JavaScript contexts are encoded via `@json($payload, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP)`.
2. **Slug Reservation & Route Hijacking Defense:**
   * Slugs are restricted to lowercase alphanumeric and dashes (`^[a-z0-9]+(?:-[a-z0-9]+)*$`).
   * A reserved keyword blacklist blocks system paths: `admin`, `api`, `auth`, `login`, `register`, `dashboard`, `studio`, `templates`, `pricing`, `support`, `terms`, `privacy`, `sitemap`, `robots`.
3. **Rate Limiting & Anti-Spam:**
   * Public RSVP submission endpoint is throttled: `throttle:10,1` (Max 10 submissions per minute per IP).
   * Hidden honeypot fields (`<input type="text" name="website_url_hp" class="hidden">`) trap automated spam bots.
4. **Media Upload Hardening:**
   * MIME-type validation verifies file headers via PHP `finfo` (not file extensions).
   * Stripping of EXIF GPS coordinates to protect host and family physical location privacy.

---

## 8. Backup, Disaster Recovery & High-Availability Plan

1. **Database Backups:**
   * Automated hourly incremental backups and daily full snapshots compressed and dispatched to an off-site S3 bucket via `spatie/laravel-backup`.
   * Point-in-time recovery (PITR) enabled via MySQL binary logs.
2. **Media Storage Redundancy:**
   * Media assets uploaded to Cloudflare R2 are replicated across geographically distributed storage clusters.
   * If running on shared cPanel hosting, media is stored in `storage/app/public` with nightly rsync synchronization to a secondary storage host.
3. **Recovery Time Objective (RTO) & Recovery Point Objective (RPO):**
   * Target **RTO:** $< 15\text{ minutes}$ (Fast container rebuild or cPanel restore).
   * Target **RPO:** $< 1\text{ hour}$ of transaction and RSVP data.

---

*This concludes Phase 6. The technical architecture established here forms the engineering blueprint for Phase 7: Feature Specification.*
