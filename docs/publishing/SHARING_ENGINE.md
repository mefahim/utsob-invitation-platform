# UTSOB (উৎসব) — Publishing, OpenGraph & Sharing Engine

## 1. Overview & Core Philosophy
The UTSOB Publishing & Sharing Engine provides creators with an instant, frictionless, and **100% free** distribution workflow for their digital celebrations. Designed to respect the host's excitement, invitations are activated in sub-second time without fee gates, payment forms, or artificial upgrade barriers.

Social invitations are distributed primarily via WhatsApp and social messaging apps. UTSOB automatically crafts and attaches dynamic, theme-matched **1200×630 OpenGraph social cards**, high-resolution **QR codes**, and dual-script preview metadata.

---

## 2. Architecture & Components

```
+-----------------------------------------------------------------------------------+
|                            CREATOR STUDIO (Step 7)                                |
|  - One-Tap "Publish Celebration" (Zero Payment Form, <1s SLA)                     |
|  - Revert to Draft ("Unpublish")                                                  |
+----------------------------------------+------------------------------------------+
                                         |
                                         v
                         +-------------------------------+
                         | PublishingController::publish |
                         +---------------+---------------+
                                         |
        +--------------------------------+--------------------------------+
        |                                                                 |
        v                                                                 v
+-----------------------------+                           +-------------------------------+
| OpenGraphCardGenerator (GD) |                           | Cache & MariaDB Event Record  |
| - 1200x630 JPEG Canvas      |                           | - status = 'published'        |
| - Event Theme Palette       |                           | - published_at = now()        |
| - Dual-Script Typography    |                           | - expires_at = +6mo / +1yr    |
| - Double Gold Borders       |                           | - og_image_url set            |
| - 'উ' Medallion Seal        |                           +---------------+---------------+
+--------------+--------------+                                           |
               |                                                          |
               +-------------------------+--------------------------------+
                                         |
                                         v
                         +-------------------------------+
                         |       ShareHub Modal          |
                         | - One-Tap WhatsApp Share      |
                         | - High-Res QR Code (SVG)      |
                         | - 1-Click Copy Link + Toast   |
                         | - Social Preview Card Display |
                         +-------------------------------+
                                         |
                                         v
     =========================================================================
                                PUBLIC MICROSITE
                                    /e/{slug}
     =========================================================================
     - PublicEventController::show
     - Reserved Keyword Blacklist Enforcement
     - View Count Tracking (event.view_count)
     - MariaDB / Cache Warming (Cache::remember)
     - Full Social Metadata (<meta property="og:*">, <meta name="twitter:*">)
     - Host Draft Preview Mode Barrier
```

---

## 3. Component Reference

### A. Instant Publishing Controller (`PublishingController.php`)
- **Route:** `POST /studio/{event:slug}/publish`
- **Guarantees:**
  - Transitions `event.status` from `'draft'` to `'published'`.
  - Sets `published_at = now()`.
  - Auto-calculates `expires_at` (6 months after `primary_date` or 1 year default).
  - Triggers automated `OpenGraphCardGenerator` to create and link social card.
  - Zero payment gateways or forms.
  - Under 1-second response time SLA.
- **Unpublish Route:** `POST /studio/{event:slug}/unpublish`
  - Reverts `event.status` to `'draft'`, immediately closing public access and clearing cache.
- **Share Data Route:** `GET /studio/{event:slug}/share-data`
  - Returns complete sharing payload (URLs, WhatsApp share text, QR code data URI).

### B. Automated OpenGraph Card Generator (`OpenGraphCardGenerator.php`)
- **Canvas Specifications:** Exactly `1200 × 630` pixels at 92% JPEG quality.
- **Visual Design Elements:**
  - **Dynamic Theme Palette:** Colors resolved directly from `$event->payload_data['theme']['colors']` (Primary deep garnet/navy/emerald, Gold accent `#D4AF37`, Cream background `#FFFDF9`).
  - **Double Gold Ornamental Borders:** Outer 3px gold border, inset 1px fine border, with 4 corner diamond rosettes.
  - **'উ' Crest Seal:** Central ornamental gold medallion with Bengali 'উ' monogram.
  - **Dual-Script Typographic Hierarchy:** English titles in luxury serif (*Playfair Display*), Bengali titles in *Hind Siliguri*, date & venue badge, and UTSOB signature brand mark.
  - **Storage:** Persisted deterministically to `storage/app/public/media/og/{slug}.jpg` and accessible via symlinked public storage.

### C. High-Resolution QR Code Engine (`QrCodeService.php`)
- **Engine:** Powered by `chillerlan/php-qrcode` configured with `connectPaths => true`.
- **Output:** Outputs crisp vector SVG embedded directly as Base64 Data URI (`data:image/svg+xml;base64,...`).
- **Use Cases:**
  - In-browser mobile camera scanning.
  - One-click SVG download for physical invitation printing.

### D. Public Route Resolver (`PublicEventController.php`)
- **Route:** `GET /e/{slug}`
- **Security & Access Control:**
  - **Reserved Slug Blacklist:** Rejects system keywords (`admin`, `api`, `auth`, `login`, `studio`, `templates`, etc.) with `404 Not Found`.
  - **Draft Gate:** Unauthenticated visitors or non-owner users accessing a draft event receive `404 Not Found`.
  - **Host Draft Preview:** Event owner and platform administrators can view unpublished drafts with an amber notice banner directing them to publish.
- **Performance & Analytics:**
  - Increments `view_count` on every public visit.
  - Cache-warms compiled template output with `Cache::remember("public_event_html_{slug}_{timestamp}")`.
  - Dual-script Google Fonts and full OpenGraph / Twitter Card headers.

---

## 4. WhatsApp One-Tap Share Specification
The Share Hub composes an invitation message encoded for WhatsApp:
```
✨ *Tahmid & Anika Wedding*
_তাহমিদ ও অনিকার শুভ বিবাহ_
Honoring: Tahmid & Anika
📅 Date: Friday, December 18, 2026
📍 Venue: Grand Ballroom, Dhaka

View your personalized invitation & RSVP here:
https://yourdomain.com/e/tahmid-anika-wedding
```
Encoded trigger URL:
`https://api.whatsapp.com/send?text={encoded_message}`

---

## 5. Verification & Test Coverage
Phase G is verified by 19 dedicated automated feature tests with 100% pass rate:
- `tests/Feature/Publishing/EventPublishingTest.php` (6 tests):
  - Creator can publish draft event.
  - Sub-second execution SLA with zero payment forms.
  - Unauthorized user cannot publish others' events (403).
  - Admin can publish any event.
  - Creator can unpublish event back to draft.
  - Unauthenticated access blocked (401).
- `tests/Feature/Publishing/PublicEventRouteTest.php` (9 tests):
  - Public access without authentication (200 OK).
  - Full OpenGraph & Twitter tags present.
  - View count increment on each visit.
  - 404 for unauthenticated access to draft event.
  - 404 for unrelated user access to draft event.
  - Event owner preview access with draft banner.
  - Admin preview access with draft banner.
  - Reserved slugs return 404.
  - Nonexistent slugs return 404.
- `tests/Feature/Publishing/OpenGraphCardTest.php` (2 tests):
  - Exact 1200x630 JPEG dimensions and file generation.
  - Graceful handling of empty or minimal payload data.
- `tests/Feature/Publishing/ShareHubTest.php` (2 tests):
  - Complete sharing payload with encoded WhatsApp trigger and QR Data URI.
  - Unauthorized access to draft share data blocked.
