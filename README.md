# UTSOB (উৎসব) — The Modern Digital Celebration & Invitation Studio

<div align="center">

![UTSOB Banner](https://img.shields.io/badge/UTSOB-%E0%A6%89%E0%A7%8F%E0%A6%B8%E0%A6%AC-4A1521?style=for-the-badge&logoColor=D4AF37)
![Status](https://img.shields.io/badge/Status-Architecture%20%26%20Blueprint%20Complete-success?style=for-the-badge)
![License](https://img.shields.io/badge/License-Proprietary%20%2F%20Original-blue?style=for-the-badge)

**An original, premium, mobile-first web platform for designing and publishing high-craft interactive digital invitations and milestone celebration microsites.**

[Documentation Index](#-documentation-index) • [Core Differentiators](#-core-differentiators) • [Architecture](#-system-architecture) • [Roadmap](#-development-roadmap) • [Getting Started](#-getting-started)

</div>

---

## 🌟 Executive Overview

**UTSOB** (উৎসব, Bengali for *Celebration / Festival*) is an original, production-ready product blueprint for building a next-generation digital invitation and personalized celebration platform.

Combining modern editorial stationery aesthetics, tactile mobile interactions, first-class bilingual typography (Bengali & English), and deep cultural ceremony support, UTSOB transforms ordinary event announcements into unforgettable digital keepsakes.

Unlike legacy platforms that rely on ad-cluttered cards or opaque virtual coin economies, UTSOB delivers a **100% ad-free, luxury experience** with transparent flat-rate pricing, multi-event cultural itineraries, real-time RSVP analytics, and integrated digital gifting (bKash, Nagad, Credit Cards).

---

## ✨ Core Differentiators

| Feature | Legacy Platforms (Evite, Punchbowl) | Design Leaders (Paperless Post) | UTSOB (Our Platform) |
| :--- | :--- | :--- | :--- |
| **Aesthetic Philosophy** | Generic clip-art, dated banners | Luxury stationery imitation | **Modern Editorial Craft & Cultural Opulence** |
| **Monetization Model** | Intrusive ad banners, pop-ups | Opaque "Coin" tokens per recipient | **100% Ad-Free, Transparent Flat-Rate Passes** |
| **Mobile Creation Experience** | Broken canvas drag-and-drop | Mobile app download required | **Form-Driven Mobile Web Studio with Live Sync** |
| **Cultural Multi-Event Support**| Single event date & venue only | Single event date & venue only | **Native Multi-Ritual Sub-Events (Holud, Biye, Walima)** |
| **Typography & Scripts** | Latin alphabet only | Latin alphabet only | **First-Class Dual-Script (Bengali & English)** |
| **Mobile Audio Autoplay** | Blocked / crashes on mobile | Email-centric, muted | **Tactile "Envelope Reveal" safely unlocks Web Audio** |
| **Gifting & Payments** | PayPal / US credit card | Registry links only | **bKash, Nagad, SSLCommerz & Stripe Checkout** |
| **Distribution Channel** | Email broadcasts | Email + SMS tokens | **WhatsApp, Messenger & Dynamic OpenGraph Social Cards** |

---

## 📚 Documentation Index

The complete, evidence-based product and engineering blueprint is comprehensively documented in the `docs/` directory:

```
docs/
├── FINAL_RESEARCH_REPORT.md            # Comprehensive synthesis, audit & next steps
│
├── research/
│   └── MARKET_RESEARCH.md              # Global market data, user pain points, competitor audit
│
├── product/
│   ├── PRODUCT_VISION.md               # Brand definition, value propositions, personas & MVP scope
│   ├── USER_JOURNEYS.md                # 14-step creator journey, recipient flow & state machines
│   └── FEATURE_SPECIFICATION.md        # 17 exhaustive feature specs with inputs & acceptance criteria
│
├── design/
│   └── UX_UI_ARCHITECTURE.md           # Editorial design system, tokens & 4 interface suite blueprints
│
├── architecture/
│   ├── TEMPLATE_ENGINE.md              # Decoupled component registry, theme compiler & media pipeline
│   ├── TEMPLATE_SCHEMA.md              # Formal JSON Schemas (Draft-07) & production JSON samples
│   └── TECHNICAL_ARCHITECTURE.md       # Stack evaluation, ER diagram, caching, security & payments
│
└── roadmap/
    └── DEVELOPMENT_ROADMAP.md          # 12 phased engineering milestones (Phase A to Phase L)
```

### Detailed Document Links:
* **[Final Synthesis & Audit Report](docs/FINAL_RESEARCH_REPORT.md)** — Executive overview, cross-document audit, risk mitigation matrix, and transition steps.
* **[Market Research & Category Blueprint](docs/research/MARKET_RESEARCH.md)** — Global market analysis ($3.8B–$15.3B valuation), user friction points, and verified facts vs. assumptions.
* **[Product Vision & Strategy](docs/product/PRODUCT_VISION.md)** — Brand architecture, target personas (Tania & Farhan, Shahnaz Begum, Ayan), and revenue models.
* **[User Journeys & Functional Flows](docs/product/USER_JOURNEYS.md)** — Step-by-step Creator and Recipient journeys, lifecycle state machine, validation rules, and error recovery.
* **[UX/UI Architecture & Design System](docs/design/UX_UI_ARCHITECTURE.md)** — Typography scales, curated palettes, elevation tokens, motion principles, and full specs for all 4 interface suites.
* **[Template Engine Architecture](docs/architecture/TEMPLATE_ENGINE.md)** — Schema-driven engine, CSS Custom Property compilation, responsive WebP image pipeline, and audio autoplay management.
* **[Template & Event JSON Schema](docs/architecture/TEMPLATE_SCHEMA.md)** — Formal Draft-07 JSON Schema contracts with complete production samples (`royal-heritage-wedding.json` and `tania-farhan-wedding.json`).
* **[Technical Architecture & Stack](docs/architecture/TECHNICAL_ARCHITECTURE.md)** — Hybrid Laravel 11 + Livewire 3 + Blade + Alpine.js stack, database ER diagram, Redis edge caching, and cPanel shared hosting compatibility.
* **[Feature Specification Inventory](docs/product/FEATURE_SPECIFICATION.md)** — 17 feature specifications covering Catalog, Studio, Recipient UX, Payments, and Admin Control Plane.
* **[Development Roadmap](docs/roadmap/DEVELOPMENT_ROADMAP.md)** — 12 engineering phases (Phase A through Phase L) detailing objectives, tasks, deliverables, and test criteria.

---

## 🏗️ System Architecture

UTSOB employs a high-performance **Hybrid Web Architecture** engineered for sub-120ms response times, instant OpenGraph crawler recognition on messaging apps, and zero-downtime scalability:

```
┌────────────────────────────────────────────────────────────────────────┐
│                        UTSOB SYSTEM ARCHITECTURE                       │
├────────────────────────────────────────────────────────────────────────┤
│ Frontend Layer:     Blade Components + Livewire 3 + Alpine.js v3       │
│ Styling Engine:     Tailwind CSS v3 (Compiled CSS Custom Properties)   │
│ Backend Core:       PHP 8.2+ / 8.3+ with Laravel 11                    │
│ Database:           MySQL 8.0+ / MariaDB 10.6+ (Native JSON Storage)   │
│ Caching Layer:      Redis 7.0+ (with Database / File Driver Fallback)  │
│ Image Processing:   Intervention Image v3 (WebP / AVIF Optimization)   │
│ Payment Gateways:   bKash Direct, Nagad PGW, SSLCommerz, Stripe        │
│ Cloud Storage:      Local Disk / Cloudflare R2 / AWS S3 (Flysystem)    │
│ Hosting Platforms:  Docker Containers, Cloud VPS, or Shared cPanel     │
└────────────────────────────────────────────────────────────────────────┘
```

### The Schema-Driven Template Pipeline:
```
[ Template Definition (JSON) ] + [ User Event Data (JSON) ]
                          │
                          ▼
             [ Theme Compiler & Engine ]
                          │
           ┌──────────────┴──────────────┐
           ▼                             ▼
 [ Studio Live Preview ]      [ Production Public Page ]
  • Reactive postMessage       • Server-Side Rendered (Blade)
  • 16ms DOM updates           • Redis Edge-Cached (< 80ms)
  • Device frame simulator     • Dynamic OpenGraph Social Card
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

## 🗺️ Development Roadmap

Engineering execution is organized into 12 rigorous phases:

- [ ] **Phase A — Foundation & Project Setup:** Laravel 11 skeleton, Tailwind tokens, MySQL schema migrations.
- [ ] **Phase B — Authentication & Users:** Google OAuth, Mobile Phone OTP, Role-based access control.
- [ ] **Phase C — Public Website & Catalog:** Editorial homepage, template gallery, interactive preview sandbox.
- [ ] **Phase D — Template Engine Core:** Schema validator, dynamic token compiler, initial 6 core templates.
- [ ] **Phase E — Creation Studio:** Mobile form stepper, postMessage preview bridge, slug checker.
- [ ] **Phase F — Media Management:** Client-side WebP cropper, ambient audio library, custom MP3 uploads.
- [ ] **Phase G — Publishing & Sharing:** State machine, dynamic OpenGraph card generator, WhatsApp one-tap share.
- [ ] **Phase H — Recipient Experiences:** 3D envelope reveal, Web Audio auto-unlock, RSVP form, guestbook wall.
- [ ] **Phase I — Admin Dashboard:** KPI metrics, template CRUD, user governance, content moderation.
- [ ] **Phase J — Monetization & Gateways:** bKash checkout, Nagad, SSLCommerz, Stripe, webhook idempotency.
- [ ] **Phase K — QA, Security & Performance:** WCAG AA audit, OWASP security audit, 2000 concurrent load test.
- [ ] **Phase L — Production Deployment:** Cloudflare CDN, SSL provisioning, automated offsite S3 backups.

---

## 🔒 Intellectual Property & Legal Notice

This repository contains original research, architectural models, user experience designs, and technical specifications developed exclusively for the **UTSOB** platform. All schemas, layouts, naming conventions, and workflows are original creations designed to operate independently of any third-party proprietary designs or templates.

---

<div align="center">

Crafted with care for life's most cherished celebrations.

**UTSOB — Celebrate with Elegance.**

</div>
