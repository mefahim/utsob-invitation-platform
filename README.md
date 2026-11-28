# UTSOB (উৎসব) — The Free Digital Celebration & Invitation Studio

<div align="center">

![UTSOB Banner](https://img.shields.io/badge/UTSOB-%E0%A6%89%E0%A7%8F%E0%A6%B8%E0%A6%AC-4A1521?style=for-the-badge&logoColor=D4AF37)
![Status](https://img.shields.io/badge/Status-Phase%20L%20Completed%20(Production%20Live)-success?style=for-the-badge)
[![Live Production](https://img.shields.io/badge/Production-wish.profahim.com-0E3B2F?style=for-the-badge&logo=googlechrome&logoColor=D4AF37)](https://wish.profahim.com)
![Hosting](https://img.shields.io/badge/Hosting-Hostinger%20Shared%20Hosting-blue?style=for-the-badge)
![Database](https://img.shields.io/badge/Database-MariaDB%20(InnoDB)-003545?style=for-the-badge)
![Framework](https://img.shields.io/badge/Framework-Laravel%2013-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)

**An original, 100% free, mobile-first web platform for designing and publishing high-craft interactive digital invitations and milestone celebration microsites.**

🌐 **Live Production:** [wish.profahim.com](https://wish.profahim.com) • [Templates](https://wish.profahim.com/templates) • [Studio](https://wish.profahim.com/studio)

[Documentation Index](#-documentation-index) • [Core Differentiators](#-core-differentiators) • [Architecture](#-system-architecture) • [Roadmap](#-development-roadmap) • [Getting Started](#-getting-started)

</div>

---

## 🌟 Executive Overview

**UTSOB** (উৎসব, Bengali for *Celebration / Festival*) is an original, production-ready product blueprint for building a next-generation digital invitation and personalized celebration platform.

Following strategic directives, UTSOB is **100% free of charge**. All commercial monetization models, paid subscriptions, and payment gateways have been completely eliminated. Access to the Creation Studio is safeguarded by an **Admin Approval Workflow**, ensuring a dignified, high-quality, and spam-free community environment.

The platform is specifically architected to run with exceptional performance, enterprise security, and zero downtime on **Hostinger Shared Web Hosting (hPanel)** using **MariaDB** and **Laravel 13 on PHP 8.3+**.

---

## ✨ Core Differentiators

| Feature | Legacy Platforms (Evite, Punchbowl) | Commercial Design Leaders (Paperless Post) | UTSOB (Our Platform) |
| :--- | :--- | :--- | :--- |
| **Monetization** | Intrusive ad banners, pop-ups | Opaque "Coin" tokens per recipient | **100% FREE Platform (Zero fees, zero ads)** |
| **Creator Access** | Open, ad-monetized signup | Paywalls at creation & checkout | **Admin-Approved Registration Gate** |
| **Aesthetic Philosophy** | Generic clip-art, dated banners | Luxury stationery imitation | **Modern Editorial Craft & Cultural Opulence** |
| **Mobile Creation Experience** | Broken canvas drag-and-drop | Mobile app download required | **Form-Driven Mobile Web Studio with Live Sync** |
| **Cultural Multi-Event Support**| Single event date & venue only | Single event date & venue only | **Native Multi-Ritual Sub-Events (Holud, Biye, Walima)** |
| **Typography & Scripts** | Latin alphabet only | Latin alphabet only | **First-Class Dual-Script (Bengali & English)** |
| **Mobile Audio Autoplay** | Blocked / crashes on mobile | Email-centric, muted | **Tactile "Envelope Reveal" safely unlocks Web Audio** |
| **Hosting Infrastructure** | Expensive cloud clusters | Enterprise container clusters | **Optimized for Hostinger Shared Web Hosting** |
| **Distribution Channel** | Email broadcasts | Email + SMS tokens | **WhatsApp, Messenger & Dynamic OpenGraph Social Cards** |

---

## 📚 Documentation Index

The complete, evidence-based product and engineering blueprint is comprehensively documented in the `docs/` directory:

```
docs/
├── REVISION_01_2_EXECUTION_READINESS_PATCH.md     # Authoritative consistency audit & readiness patch (Revision 01.2)
├── REVISION_01_1_PRE_IMPLEMENTATION_VALIDATION.md # Architecture validation (Superseded by 01.2)
├── REVISION_01_FREE_PLATFORM_AND_HOSTINGER.md     # Master revision record & 6 ADRs (Superseded)
├── FINAL_RESEARCH_REPORT.md                       # Comprehensive synthesis & audit report
│
├── research/
│   └── MARKET_RESEARCH.md                         # Global market data, user pain points & free strategy
│
├── product/
│   ├── PRODUCT_VISION.md                          # Brand definition, free model, personas & MVP scope
│   ├── USER_JOURNEYS.md                           # Registration approval flow, creator & recipient journeys
│   └── FEATURE_SPECIFICATION.md                   # 19 detailed feature specs with acceptance criteria
│
├── design/
│   └── UX_UI_ARCHITECTURE.md                      # Editorial design system, Admin & User dashboard suites
│
├── architecture/
│   ├── TECHNICAL_ARCHITECTURE.md                  # System stack, module boundaries, security & caching
│   ├── DATABASE_ARCHITECTURE.md                   # MariaDB DDL, InnoDB schema, ER diagram & JSON types
│   ├── HOSTINGER_DEPLOYMENT.md                    # hPanel setup, public_html separation, cron & SSL
│   ├── TEMPLATE_ENGINE.md                         # Decoupled component registry, theme compiler & media
│   └── TEMPLATE_SCHEMA.md                         # Formal JSON Schemas (Draft-07) & production JSON samples
│
└── roadmap/
    └── DEVELOPMENT_ROADMAP.md                     # 12 phased engineering milestones (Phase A to Phase L)
```

### Direct Document Links:
* **[Revision 01.2 Consistency Audit & Readiness Patch](docs/REVISION_01_2_EXECUTION_READINESS_PATCH.md)** — Authoritative consistency audit resolving queue syntax, database session mechanics, role standardization, E.164 RSVP normalization, supplementary security controls, and Phase A readiness gates.
* **[Revision 01.1 Pre-Implementation Validation](docs/REVISION_01_1_PRE_IMPLEMENTATION_VALIDATION.md)** — Engineering audit record (superseded by Revision 01.2).
* **[Revision 01 Record & ADRs](docs/REVISION_01_FREE_PLATFORM_AND_HOSTINGER.md)** — Initial architectural change record (superseded).
* **[Final Synthesis & Audit Report](docs/FINAL_RESEARCH_REPORT.md)** — Executive summary, cross-document audit, risk mitigation matrix, and transition steps.
* **[Database Architecture & MariaDB Specification](docs/architecture/DATABASE_ARCHITECTURE.md)** — Comprehensive MariaDB DDL, InnoDB schema, role/approval separation, foreign key deletion rules, and JSON handling.
* **[Hostinger Deployment & Operations Manual](docs/architecture/HOSTINGER_DEPLOYMENT.md)** — hPanel guide, directory separation (`public_html`), cron queue worker, and environment verification.
* **[Technical Architecture & Stack](docs/architecture/TECHNICAL_ARCHITECTURE.md)** — Hybrid Laravel 13 + Livewire 3 + Alpine.js stack, official compatibility matrix, and module boundaries.
* **[Market Research & Category Blueprint](docs/research/MARKET_RESEARCH.md)** — Global market analysis ($3.8B–$15.3B valuation), user friction points, and verified category strategy.
* **[Product Vision & Strategy](docs/product/PRODUCT_VISION.md)** — Brand architecture, 100% free model, target personas, and community governance.
* **[User Journeys & Functional Flows](docs/product/USER_JOURNEYS.md)** — Registration approval flow, signed email verification, account suspension cascade, and recipient journey.
* **[UX/UI Architecture & Design System](docs/design/UX_UI_ARCHITECTURE.md)** — Typography scales, curated palettes, Admin TOTP challenge gate, and dashboard suites.
* **[Template Engine Architecture](docs/architecture/TEMPLATE_ENGINE.md)** — Schema-driven engine, CSS Custom Property compilation, realistic WebP image pipeline, and audio autoplay management.
* **[Template & Event JSON Schema](docs/architecture/TEMPLATE_SCHEMA.md)** — Formal Draft-07 JSON Schema contracts with complete production samples (`royal-heritage-wedding.json` and `tania-farhan-wedding.json`).
* **[Feature Specification Inventory](docs/product/FEATURE_SPECIFICATION.md)** — 19 feature specifications including honeypot + 3s timer, CSV injection escaping, and TOTP MFA.
* **[Publishing & Sharing Engine Architecture](docs/publishing/SHARING_ENGINE.md)** — Instant free publishing, OpenGraph social cards, vector QR generator, and WhatsApp share hub.
* **[Recipient Experience & RSVP Architecture](docs/recipient/EXPERIENCE.md)** — 3D origami envelope reveal, Web Audio auto-unlock, live countdown, interactive RSVP deduplication, and guestbook wall.
* **[Administration & Governance Architecture](docs/admin/GOVERNANCE.md)** — TOTP MFA gate, user review queue, session invalidation, event moderation, template CRUD, and immutable audit logs.
* **[Analytics, Notifications & Platform Settings](docs/analytics/NOTIFICATIONS_AND_SETTINGS.md)** — Host RSVP manager, CSV streaming with formula injection protection (CWE-1236), email alerts, and live creator metrics.
* **[Security Hardening, QA & Performance](docs/qa/AUDIT_AND_HARDENING_REPORT.md)** — OWASP Top 10 hardening, security headers, custom error pages, WCAG 2.1 AA accessibility, and MariaDB composite indexing.
* **[Development Roadmap](docs/roadmap/DEVELOPMENT_ROADMAP.md)** — 12 engineering phases (Phase A through Phase L) detailing objectives, prerequisites, acceptance criteria, rollback plans, and exit criteria.

---

## 🏗️ System Architecture

UTSOB employs a high-performance **Hybrid Web Architecture** specifically tailored to run on **Hostinger Shared Web Hosting**:

```
┌────────────────────────────────────────────────────────────────────────┐
│                        UTSOB SYSTEM ARCHITECTURE                       │
├────────────────────────────────────────────────────────────────────────┤
│ Frontend Layer:     Blade Components + Livewire 3 + Alpine.js v3       │
│ Styling Engine:     Tailwind CSS v3.4.17 (PostCSS + Vite Engine)       │
│ Backend Core:       PHP 8.3+ with Latest Laravel 13                    │
│ Database:           MariaDB 10.5+ (InnoDB Storage Engine)              │
│ Caching & Sessions: Laravel Native Database / File Drivers             │
│ Task Scheduling:    Laravel Scheduler via Hostinger Cron (`* * * * *`) │
│ Queue Execution:    Synchronous (`sync`) / Database Queue Bursts       │
│ Image Processing:   Intervention Image v3 (WebP via GD library)        │
│ File Storage:       Flysystem Local Disk (`storage/app/public/`)       │
│ Production Server:  Hostinger Shared Hosting (LiteSpeed / Apache)      │
│ Access Control:     Admin Approval Workflow & Role-Based Policies      │
└────────────────────────────────────────────────────────────────────────┘
```

### Security Directory Layout on Hostinger:
```
/home/uXXXXX/domains/yourdomain.com/
├── laravel_app/                  <-- [PRIVATE] Core Application (Outside Web Root)
│   ├── app/
│   ├── storage/
│   ├── vendor/
│   └── .env                      <-- UNEXPOSED TO WEB
│
└── public_html/                  <-- [PUBLIC] Web Server Root
    ├── build/                    <-- Compiled Vite JS & CSS
    ├── storage/                  <-- Symlink to ../laravel_app/storage/app/public/
    └── index.php                 <-- Modified application entry point
```

---

## 🎨 Design System Tokens

UTSOB's aesthetic foundation balances timeless editorial book craft with celebratory opulence:

* **Display Serif (Latin):** `Playfair Display`, `Cormorant Garamond`
* **Display Serif (Bengali):** `Noto Serif Bengali`, `Tiro Bangla`
* **Body Sans (Latin):** `Plus Jakarta Sans`, `Inter`
* **Body Sans (Bengali):** `Hind Siliguri`, `Kalpurush`
* **Primary Color Palettes:**
  * *Royal Heritage:* Garnet `#4A1521` & Vintage Gold `#D4AF37`
  * *Imperial Emerald:* Deep Forest `#0E3B2F` & Champagne `#E2C997`
  * *Pastel Whimsy:* Alabaster Warm `#FFF8F0` & Terracotta `#E07A5F`
  * *Midnight Noir:* Obsidian Slate `#1A1A24` & Platinum Gold `#C5A059`

---

## 🗺️ Revised Development Roadmap

Engineering execution is organized into 12 rigorous, dependency-aware phases:

- [x] **Phase A — Foundation & Environment:** Laravel skeleton, Tailwind CSS tokens, MariaDB/SQLite config, baseline test harness (10 tests, 56 assertions passing).
- [x] **Phase B — Authentication & Account Approval:** Registration flow, honeypot & 3s timer defenses, pending approval screen (`/approval-pending`), approval state machine, RBAC middleware, immutable `audit_logs` (37 tests, 158 assertions passing).
- [x] **Phase C — Public Website & Template Catalog:** Editorial homepage, category explorer, live iPhone 15 sandbox, bilingual switcher EN/বাংলা (55 tests, 215 assertions passing).
- [x] **Phase D — Schema-Driven Template Engine:** Template validator (Draft-07), dynamic theme compiler, modular slot registry (9 Blade slot components), and 6 core production templates in MariaDB/SQLite (73 tests, 286 assertions passing).
- [x] **Phase E — Invitation Creation Studio:** Mobile-first 6-step form stepper, real-time postMessage preview bridge (< 30ms updates), debounced auto-save to MariaDB, and slug availability checker (91 tests, 352 assertions passing).
- [x] **Phase F — Media & Asset Management:** Client-side HTML5 canvas cropper, WebP conversion, server-side EXIF GPS stripping, royalty-free ambient audio library, and custom MP3 uploader (104 tests, 414 assertions passing).
- [x] **Phase G — Publishing & Sharing:** 100% Free instant publishing (SLA < 1s), dynamic 1200x630 OpenGraph card generator (GD with dual-script fonts), public route resolver (`/e/{slug}`), one-tap WhatsApp share trigger, and vector SVG QR code engine (123 tests, 476 assertions passing).
- [x] **Phase H — Recipient Experience, RSVP & Guestbook:** 3D origami envelope reveal, Web Audio auto-unlock on wax seal break, live dual-script countdown clock, interactive RSVP form with E.164 deduplication, celebratory confetti, XSS-sanitized guestbook wall, and one-tap calendar sync (138 tests, 544 assertions passing).
- [x] **Phase I — Admin Dashboard & Governance:** TOTP MFA gate, KPI overview dashboard, registration review queue, user moderation with session purge, celebration moderation, template/category CRUD, platform settings, and immutable audit logs (162 tests, 631 assertions passing).
- [x] **Phase J — Analytics, Notifications & Platform Settings:** Host RSVP dashboard, CSV export with formula injection defense (CWE-1236), registration & RSVP email notifications, live creator metrics (179 tests, 722 assertions passing).
- [x] **Phase K — Security Hardening, QA & Performance:** OWASP Top 10 hardening, security headers, custom error pages, WCAG 2.1 AA accessibility, MariaDB composite indexing (196 tests, 805 assertions passing).
- [x] **Phase L — Hostinger Production Deployment:** Directory isolation outside web root (`wish_app`), document root (`public_html/wish`), MariaDB 11.8 migration & seeding, master cron scheduling, SSL verification live on https://wish.profahim.com (196 tests passing).

---

## 🚀 Getting Started & Local Development

### Prerequisites:
* PHP >= 8.2 (PHP 8.3+ recommended) with `pdo`, `mbstring`, `xml`, `curl`, `zip`, `gd`, `intl`
* Composer >= 2.6
* Node.js >= 18 and npm >= 9

### Quick Setup:
```bash
# 1. Clone the repository
git clone https://github.com/mefahim/utsob-invitation-platform.git
cd utsob-invitation-platform

# 2. Install PHP and JavaScript dependencies
composer install
npm install

# 3. Environment configuration
cp .env.example .env
php artisan key:generate

# 4. Run database migrations
touch database/database.sqlite
php artisan migrate

# 5. Compile Vite assets
npm run build

# 6. Run automated test suite
./vendor/bin/phpunit

# 7. Start local development server
php artisan serve
```

---

## 🔒 Intellectual Property & Legal Notice

This repository contains original research, architectural models, user experience designs, and technical specifications developed exclusively for the **UTSOB** platform. All schemas, layouts, naming conventions, and workflows are original creations designed to operate independently of any third-party proprietary designs or templates.

---

<div align="center">

Crafted with care for life's most cherished celebrations.

**UTSOB — Celebrate with Elegance.**

</div>
