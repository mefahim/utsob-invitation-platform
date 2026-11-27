# Comprehensive Research & Product Architecture Audit: UTSOB

**Project:** Original Digital Invitation & Greeting Platform  
**Document:** `docs/FINAL_RESEARCH_REPORT.md`  
**Status:** Revision 01.2 Complete — Awaiting Owner Approval  
**Date:** 2026-11-27  
**Author:** Senior Product Researcher, Technical Architect & Lead Strategist  

---

## 1. Executive Summary

This report delivers the comprehensive, revised Phase 0 Product & Technical Architecture Audit for **UTSOB** (উৎসব) — an original, high-craft, mobile-first digital invitation and interactive celebration web platform.

Following strategic directives from the project owner and a comprehensive engineering audit (Revision 01.1), UTSOB has been architecturally validated as a **100% Free, Invitation-Only & Admin-Approved Celebration Studio**, deployed in production on **Hostinger Shared Web Hosting (hPanel)** using **MariaDB (InnoDB)** and the **latest Laravel major release (Target: Laravel 13 on PHP 8.3+)**.

All commercial monetization models, paid subscriptions, paid event passes, virtual coins, and payment gateways (bKash, Nagad, SSLCommerz, Stripe) have been **completely eliminated**. Instead, high community standards and server stability are safeguarded by a deterministic **User Registration & Admin Approval Workflow**.

### Core Strategic Mandates Fulfilled & Validated:
1. **100% Free Platform:** Zero fees, zero coin wallets, zero checkout friction. Every approved creator enjoys unrestricted access to all templates and features.
2. **Admin-Approved Creator Access:** Prospective hosts register an account which initializes in a `pending` state. A Super Admin or Admin reviews, verifies, and approves the account before creation features are unlocked, preventing spam and platform abuse.
3. **Hostinger Shared Hosting Compatibility:** Engineered to operate within Hostinger’s exact capabilities (MariaDB, LiteSpeed/Apache, isolated application directory outside `public_html/`, Hostinger Cron scheduling for `artisan schedule:run`, zero Redis, zero Docker).
4. **Latest Framework Standards:** Targeted to **Laravel 13** with **PHP 8.3+**, Livewire 3, Alpine.js, Tailwind CSS v3, and native MariaDB driver support.
5. **Absolute Intellectual Property Independence:** Fully original branding, original design tokens, original JSON schemas, and original component suite. No proprietary code, artwork, or reverse-engineered assets were extracted or reused from any third-party reference website.
6. **Bilingual Typographic Harmony:** First-class Unicode support for Bengali (বাংলা) and English with curated font pairings and a one-tap language toggle.
7. **Mobile Audio Autoplay Compliance:** The tactile "Envelope Reveal" tap gesture naturally unlocks the mobile Web Audio context on iOS Safari and Android Chrome, preventing browser audio playback rejections.

---

## 2. Research Deliverables Master Ledger

The complete architecture spans fifteen comprehensive documents stored within the repository:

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

---

## 3. Synthesis of Key Architectural Decisions

### A. Business Model & Access Policy
* **100% Free Platform:** UTSOB operates as a community gift platform for life’s most cherished celebrations. No commercial paywalls, no paid passes, no payment gateway fees.
* **Admin Approval Gate:** Protects the platform from spam, phishing, and server resource abuse.
  * State Machine: `pending` $\rightarrow$ `approved` (or `rejected` / `suspended`).
  * Role Boundaries: `superadmin`, `admin`, `creator` (with `approval_status`: `pending`, `approved`, `rejected`, `suspended`).
  * Pending users view a reassuring status screen (`/approval-pending`) while awaiting review.
  * Suspended accounts cascade suspension to all owned events and immediately invalidate active sessions via database deletion, observable on the user's next HTTP request.

### B. Database & Infrastructure Architecture
* **MariaDB with InnoDB Engine:** Configured on Hostinger shared servers, verified via `SELECT VERSION();`.
* **JSON Columns Compatibility:** Utilizes MariaDB’s native JSON alias (`LONGTEXT` with `JSON_VALID()` check constraints) and MariaDB 10.5+ JSON functions.
* **Directory Separation:** `/laravel_app/` resides outside the web root; only `public_html/` is exposed over HTTP, completely preventing `.env` or source code leakage.
* **Zero Daemon Dependencies:** Replaces Redis and Supervisor with native MariaDB database cache, database sessions, and Hostinger Cron scheduling (`* * * * *`). Database queue worker runs via `php artisan queue:work database --stop-when-empty --max-time=50 --memory=128 --tries=3 --timeout=30` scheduled with `->withoutOverlapping(10)` scheduler mutex.

### C. UX/UI & Template Engine
* **Modern Editorial Craft:** Editorial book craft aesthetics with curated Bengali/English typography (Noto Serif Bengali, Playfair Display, Hind Siliguri, Plus Jakarta Sans).
* **Tactile Envelope Reveal:** Smooth 3D origami unboxing animation that safely unblocks the mobile HTML5 Web Audio context.
* **Decoupled JSON Schemas:** Templates are defined as reusable JSON manifests. New designs can be added to MariaDB without application redeployment.
* **Realistic Image Budgets:** Hero/Cover: 300KB–800KB; Gallery: 150KB–400KB; Avatars: 50KB–150KB. WebP primary with conditional AVIF.

---

## 4. Final Consistency & Engineering Cross-Audit (Revision 01.1)

| Audit Check | Status | Verification & Resolution Notes |
| :--- | :---: | :--- |
| **1. Official Dependency Compatibility Matrix** | **Verified** | Laravel 13 requires PHP 8.3–8.5, MariaDB 10.3+. Livewire 3 supports Laravel 10–13. Alpine.js v3 is bundled. Tailwind CSS frozen to v3.4.17 with PostCSS on Vite. |
| **2. Hostinger Facts vs. Assumptions Separation** | **Verified** | Standard facts separated from environment-specific assumptions with step-by-step hPanel verification commands. |
| **3. Database Queue Execution Safety** | **Verified** | CLI command `queue:work database --stop-when-empty --max-time=50` with `--timeout=30 --tries=3`. Scheduler method `->withoutOverlapping(10)` handles mutex locking. |
| **4. Account & Event Suspension Distinction** | **Verified** | Account suspension cascades to all events and purges database sessions (observable on user's next request). Event suspension isolates single event. |
| **5. Multi-Layer Security Architecture** | **Verified** | Honeypot + 3s timer as supplementary controls, endpoint rate limits, Turnstile CAPTCHA escalation, signed email verification, admin TOTP MFA, CSV injection escaping (CWE-1236). |
| **6. Realistic Image Pipeline Budgets** | **Verified** | Formats: WebP primary (AVIF conditional). Realistic budgets: 300KB–800KB (Hero), 150KB–400KB (Gallery), 50KB–150KB (Avatar). |
| **7. Database Schema & Data Integrity** | **Verified** | `role` vs `approval_status` cleanly separated. Foreign key cascade/restrict rules explicit. RSVP deduplication on E.164 normalized phone / email with transaction locking. |
| **8. Development Roadmap Phase Gates** | **Verified** | Phases A through L detailed with prerequisites, environment verification steps, exact deliverables, test suites, rollback plans, and clear exit gates. |
| **9. Intellectual Property Independence** | **Verified** | Original branding, original schemas, original layouts, and standard web technologies. |
| **10. Status String Governance** | **Verified** | All documents strictly labeled as `Revision 01.2 Complete — Awaiting Owner Approval`. Zero self-granted approvals. |

---

## 5. Strategic Risks & Mitigations

```
┌────────────────────────────────────────────────────────────────────────┐
│                      RISKS & MITIGATION MATRIX                         │
├─────────────────────────┬──────────────┬───────────────────────────────┤
│ Identified Risk         │ Severity     │ Architectural Mitigation      │
├─────────────────────────┼──────────────┼───────────────────────────────┤
│ 1. Mobile Audio Autoplay│ High         │ Tactile "Envelope Reveal" tap │
│    Policy Block         │ (UX impact)  │ safely unlocks Web Audio.     │
│                         │              │ Manual toggle fallback.       │
├─────────────────────────┼──────────────┼───────────────────────────────┤
│ 2. Shared Hosting Memory│ Medium       │ Browser HTML5 Canvas crops    │
│    Limits on Uploads    │ (DevOps)     │ and compresses raw photos to  │
│                         │              │ <= 800KB WebP prior to upload.│
├─────────────────────────┼──────────────┼───────────────────────────────┤
│ 3. Spam & Bot Signups   │ High         │ Mandatory Admin Approval gate,│
│    on Free Platform     │ (Abuse)      │ signed email verification, and│
│                         │              │ honeypot + 3s timer.          │
├─────────────────────────┼──────────────┼───────────────────────────────┤
│ 4. Shared Hosting Cron  │ Medium       │ Single cron running           │
│    Execution Delays     │ (Scheduler)  │ `schedule:run` every minute;  │
│                         │              │ worker stops when empty.      │
├─────────────────────────┼──────────────┼───────────────────────────────┤
│ 5. Duplicate Guest RSVP │ Low          │ Indexed deduplication on      │
│    Headcount Inflation  │ (Data)       │ (event_id, guest_phone) with  │
│                         │              │ update prompt on re-entry.    │
└─────────────────────────┴──────────────┴───────────────────────────────┘
```

---

## 6. Open Decisions for Owner Approval

Prior to commencing engineering execution (Phase A), the following operational items should be confirmed:

1. **Production Hostinger Account Provisioning:**
   * Hostinger Web Hosting plan active with domain mapped (e.g., `utsob.me`).
   * SSH access enabled in hPanel on port 65002.
2. **Initial Super Admin Provisioning:**
   * Establish initial Super Admin email and master credentials for the database seeder.
3. **Transactional Email Configuration:**
   * Hostinger SMTP credentials (or external provider like Brevo/Mailgun) configured for approval notifications.

---

## 7. Recommended Next Step: Handover & Approval Gate

The comprehensive architecture validation is **100% complete and fully audited**.

### Strict Handover Protocol:
* **DO NOT BEGIN IMPLEMENTATION AUTOMATICALLY.**
* Present this revised engineering blueprint to the project owner for final review and approval.
* Upon receiving formal approval, begin **Phase A: Foundation & Environment Setup** following the [Development Roadmap](file:///workspace/curious-tesla/docs/roadmap/DEVELOPMENT_ROADMAP.md).

---

*Revision 01.2 concludes successfully. UTSOB is ready for owner review.*  
**Revision 01.2 Complete — Awaiting Owner Approval**
