# Phased Engineering Roadmap & Implementation Plan: UTSOB

**Platform Name:** **UTSOB** (উৎসব) — Free Digital Invitation & Celebration Platform  
**Document:** `docs/roadmap/DEVELOPMENT_ROADMAP.md`  
**Status:** Revised & Approved (Revision 01)  
**Date:** 2026-11-27  
**Author:** Director of Engineering & Lead Technical Program Manager  

---

## 1. Roadmap Architecture & Execution Principles

This roadmap provides the authoritative 12-phase engineering plan (Phase A through Phase L) for constructing UTSOB as a **100% Free, Invitation-Only & Admin-Approved Digital Invitation Platform** deployed on **Hostinger Shared Web Hosting with MariaDB**.

### Key Architectural Shifts:
* **Removal of All Payments:** Zero payment gateways, zero coin wallets, zero checkout flows.
* **Account Approval Gate:** Strict registration approval state machine (`pending`, `approved`, `rejected`, `suspended`).
* **Framework Target:** Latest Laravel 13 on PHP 8.3+.
* **Database & Hosting:** MariaDB 10.5+ with InnoDB, Hostinger directory separation, zero persistent daemons.

```
┌────────────────────────────────────────────────────────────────────────┐
│                        UTSOB ENGINEERING PHASES                        │
├────────────────────────────────────────────────────────────────────────┤
│ Foundation:    [Phase A: Foundation] ──> [Phase B: Auth & Approval]    │
│ Catalog & Core:[Phase C: Public Catalog] ──> [Phase D: Template Engine]│
│ Creator Flow:  [Phase E: Creation Studio] ──> [Phase F: Media Pipeline]│
│ Distribution:  [Phase G: Publishing Engine] ──> [Phase H: Recipient UX]│
│ Administration:[Phase I: Admin Dashboard] ──> [Phase J: Analytics & Set│
│ Hardening & Go:[Phase K: QA & Security] ──> [Phase L: Hostinger Deploy]│
└────────────────────────────────────────────────────────────────────────┘
```

---

## 2. Phase-by-Phase Implementation Specifications

### Phase A — Foundation & Environment Setup
* **Objectives:** Establish the clean Laravel 13 project skeleton, configure MariaDB database connection, compile Tailwind CSS design tokens, and verify Hostinger compatibility.
* **Features:** Framework initialization, configuration files, environment variables, base layout.
* **Technical Tasks:**
  1. Initialize clean Laravel 13 project with PHP 8.3+.
  2. Configure `config/database.php` with `mariadb` driver (InnoDB storage engine, `utf8mb4_unicode_ci`).
  3. Configure Tailwind CSS v3 with verified UTSOB design tokens (fonts, colors, elevations).
  4. Configure database cache (`CACHE_STORE=database`) and session driver (`SESSION_DRIVER=database`).
  5. Set up Pest / PHPUnit test harness.
* **Database Changes:** Run initial migrations: `users`, `cache`, `sessions`, `jobs`.
* **Dependencies:** None.
* **Security Considerations:** Ensure `.env` is ignored by Git; enforce strong app key generation.
* **Test Scenarios:** Database connection test against MariaDB, migration execution and rollback tests.
* **Acceptance Criteria:** `php artisan migrate:fresh` executes cleanly; test suite passes with 100% green.
* **Documentation:** `docs/setup/LOCAL_DEVELOPMENT.md`.
* **Commit Strategy:** `chore(setup): initialize Laravel 13 foundation, MariaDB config, and Tailwind tokens`.
* **Completion Conditions:** Clean repository build with passing baseline tests.

---

### Phase B — Authentication & Account Approval System
* **Objectives:** Build the user registration workflow, deterministic approval state machine, role-based authorization, and administrative notification triggers.
* **Features:** User registration, login, logout, password reset, account pending screen (`/approval-pending`), account rejected/suspended notices.
* **Technical Tasks:**
  1. Implement registration controller creating user with `role = 'pending_user'` and `approval_status = 'pending'`.
  2. Build Account Pending Approval view (`/approval-pending`) with status verification.
  3. Implement `EnsureAccountApproved` middleware blocking pending, rejected, or suspended users from accessing studio routes.
  4. Implement `UserRegisteredEvent` and notification dispatch to administrators.
  5. Implement `audit_logs` record creation on registration and status mutation.
* **Database Changes:**
  * Add `approval_status`, `rejection_reason`, `approved_at`, `approved_by`, `suspended_at`, `suspended_by` to `users`.
  * Create `audit_logs` table.
* **Dependencies:** Phase A.
* **Security Considerations:** Users cannot self-modify `approval_status` (guarded attributes); rate limit registration (`throttle:5,1`).
* **Test Scenarios:** Pending user blocked from studio; approved user allowed; suspended user session invalidated.
* **Acceptance Criteria:** A newly registered user is immediately stopped at `/approval-pending` and cannot reach any creation endpoints.
* **Documentation:** `docs/auth/APPROVAL_WORKFLOW.md`.
* **Commit Strategy:** `feat(auth): implement user registration, approval state machine, and middleware`.
* **Completion Conditions:** Registration and middleware protection verified via automated feature tests.

---

### Phase C — Public Website & Template Catalog
* **Objectives:** Build the editorial homepage, category explorer, live template preview modal, and dual-language navigation toggle.
* **Features:** Editorial homepage (`/`), template gallery (`/templates`), category filter (`/templates/{category}`), live interactive iPhone 15 sandbox (`/templates/{slug}/preview`), bilingual switcher (`EN` | `বাংলা`).
* **Technical Tasks:**
  1. Build editorial homepage with hero animations, category pills, and value cards.
  2. Build template gallery with masonry grid and category filter controllers.
  3. Build Live Preview Sandbox component rendering sample template data inside an iPhone 15 device frame.
  4. Implement language toggle with JSON translation files (`lang/en.json`, `lang/bn.json`).
* **Database Changes:** Create `categories` table and populate seeder with 10 core celebration categories.
* **Dependencies:** Phase A, Phase B.
* **Security Considerations:** XSS escaping on all public template descriptions.
* **Test Scenarios:** Category filter navigation, responsive viewports (mobile/desktop), translation toggle switching.
* **Acceptance Criteria:** Homepage achieves 95+ Lighthouse Performance; category switches in $< 100\text{ms}$.
* **Documentation:** `docs/catalog/PUBLIC_VIEWS.md`.
* **Commit Strategy:** `feat(catalog): implement editorial homepage, template gallery, and device preview modal`.
* **Completion Conditions:** Public catalog routes operational with responsive UI.

---

### Phase D — Schema-Driven Template Engine
* **Objectives:** Build the decoupled template compiler, dynamic CSS Custom Property injector, modular component registry, and initial 6 core templates.
* **Features:** Template schema validation, theme token compiler, slot component registry, version locking.
* **Technical Tasks:**
  1. Implement `TemplateSchemaValidator` service enforcing Draft-07 contracts.
  2. Implement Theme Compiler generating scoped CSS custom properties.
  3. Author modular Blade slot components (`EnvelopeReveal`, `HeroHeader`, `CountdownClock`, `MultiItinerary`, `RsvpForm`, `GuestbookWall`).
  4. Author and register initial 6 production templates in MariaDB:
     * *Royal Heritage & Golden Arch* (Traditional Wedding)
     * *Pastel Floral Whimsy* (1st Birthday / Annaprashan)
     * *Midnight Noir & Gold* (Adult Milestone 30th/50th)
     * *Emerald Botanical* (Garden Engagement / Sangeet)
     * *Festive Crescent* (Eid Celebration)
     * *Modern Minimalist Slate* (Social Reunion / Gala)
* **Database Changes:** Create `templates` table with `LONGTEXT (JSON)` columns for `manifest_schema` and `default_theme`.
* **Dependencies:** Phase A, Phase C.
* **Security Considerations:** Strict JSON parsing validation; graceful handling of unknown slot types.
* **Test Scenarios:** Valid and invalid template schema tests; CSS variable rendering accuracy.
* **Acceptance Criteria:** Engine compiles and renders template HTML with dynamic CSS variables in $< 25\text{ms}$.
* **Documentation:** `docs/architecture/TEMPLATE_ENGINE.md`.
* **Commit Strategy:** `feat(engine): implement schema-driven template compiler and 6 core templates`.
* **Completion Conditions:** All 6 templates render without visual regression in test suite.

---

### Phase E — Invitation Creation Studio
* **Objectives:** Build the mobile-first form customizer, real-time postMessage preview bridge, debounced auto-save, and slug availability checker for approved creators.
* **Features:** Mobile form stepper (Basics, Dates, Venues, Media, Theming, Settings), real-time synchronized preview iframe, automatic draft saving, custom slug checker.
* **Technical Tasks:**
  1. Build multi-step stepper UI using Livewire 3 + Alpine.js.
  2. Implement debounced auto-save persisting form state to `events.payload_data` in MariaDB.
  3. Implement bi-directional `window.postMessage` bridge between studio form and preview iframe.
  4. Implement real-time slug availability check endpoint (`/api/slugs/check`).
  5. Implement Bengali script typing support and font rendering.
* **Database Changes:** Create `events` table with `status = 'draft'` default and MariaDB JSON payload.
* **Dependencies:** Phase B, Phase D.
* **Security Considerations:** Restrict studio access to `approved_user` role via middleware; origin check on postMessage.
* **Test Scenarios:** State persistence across page reloads; slug collision handling; auto-save timing.
* **Acceptance Criteria:** Real-time preview updates within 30ms of user input; zero drag-and-drop bugs on mobile.
* **Documentation:** `docs/studio/CREATION_STUDIO.md`.
* **Commit Strategy:** `feat(studio): implement mobile-first form stepper, auto-save, and postMessage preview`.
* **Completion Conditions:** Creator can personalize a full event draft smoothly on mobile and desktop viewports.

---

### Phase F — Media & Asset Management
* **Objectives:** Implement client-side image cropping, WebP compression, local file storage, and ambient audio handling.
* **Features:** In-browser Canvas crop & WebP converter, local disk storage receiver, ambient audio audition player, custom MP3 uploader.
* **Technical Tasks:**
  1. Build client-side HTML5 Canvas cropping modal with zoom/pan.
  2. Build in-browser WebP conversion pipeline compressing raw photos to $\le 350\text{KB}$.
  3. Implement server upload receiver with MIME-type header validation and EXIF GPS stripping.
  4. Integrate royalty-free ambient audio library with play/pause auditioning.
  5. Implement custom MP3 upload handler ($\le 5\text{MB}$) with audio format validation.
  6. Store files in `storage/app/public/media/` accessible via symlink.
* **Database Changes:** Create `media_assets` table.
* **Dependencies:** Phase E.
* **Security Considerations:** Server-side `finfo` MIME validation; EXIF location metadata stripping.
* **Test Scenarios:** Upload boundary tests (file size $\le 15\text{MB}$); corrupted audio rejection.
* **Acceptance Criteria:** Raw 10MB photo compressed to $< 350\text{KB}$ WebP before upload; EXIF stripped.
* **Documentation:** `docs/media/ASSET_MANAGEMENT.md`.
* **Commit Strategy:** `feat(media): implement client-side WebP cropper, local storage, and audio manager`.
* **Completion Conditions:** Images crop and save to local disk, displaying immediately in studio.

---

### Phase G — Publishing, OpenGraph & Sharing Engine
* **Objectives:** Implement 100% free instant publishing, public URL routing (`/e/{slug}`), dynamic OpenGraph social cards, and WhatsApp sharing hub.
* **Features:** Instant event activation, unique slug router, automated OpenGraph card generator (1200x630 JPEG), one-tap WhatsApp share trigger, QR code generator.
* **Technical Tasks:**
  1. Implement publishing controller transitioning `event.status` from `'draft'` to `'published'`.
  2. Implement public route resolver mapping `yourdomain.com/e/{slug}` with reserved slug protection.
  3. Build OpenGraph card generator using Intervention Image / GD library.
  4. Build Share Hub modal with one-click WhatsApp share trigger and high-res QR code generator.
  5. Implement MariaDB cache warming for published events.
* **Database Changes:** Update `events` table with `published_at`, `expires_at`, `og_image_url`.
* **Dependencies:** Phase D, Phase E, Phase F.
* **Security Considerations:** Reserved keyword blacklist blocking system routes (`admin`, `api`, `auth`, `login`); public route rate limiting.
* **Test Scenarios:** Slug resolution unit tests, WhatsApp OpenGraph crawler validation.
* **Acceptance Criteria:** Clicking "Publish" activates public URL in $< 1\text{s}$ with zero payment forms; WhatsApp previews rich custom card.
* **Documentation:** `docs/publishing/SHARING_ENGINE.md`.
* **Commit Strategy:** `feat(publishing): implement 100% free instant publish, OpenGraph card generator, and share hub`.
* **Completion Conditions:** Published celebration accessible publicly without requiring recipient login.

---

### Phase H — Recipient Experience, RSVP & Guestbook
* **Objectives:** Build the complete recipient microsite with tactile envelope reveal, background audio auto-unlock, RSVP form, guestbook wall, and calendar sync.
* **Features:** 3D origami envelope reveal, Web Audio auto-unlock gesture, live countdown clock, interactive RSVP form, guestbook stream, Google Maps button, `.ics` calendar sync.
* **Technical Tasks:**
  1. Build 3D tactile envelope reveal interaction with wax seal click trigger.
  2. Implement `UtsobAudioManager` unlocking HTML5 Web Audio safely on first physical touch.
  3. Build live countdown clock with days/hours/minutes ticker.
  4. Build interactive RSVP submission form with headcount selection and instant celebratory confetti animation.
  5. Build Digital Guestbook wall with message submission and profanity filtering.
  6. Build One-Tap Calendar Sync (.ics download and Google Calendar web link).
  7. Build Venue Map Navigator button opening native Google/Apple Maps.
* **Database Changes:** Create `rsvps` and `guestbook_entries` tables.
* **Dependencies:** Phase D, Phase G.
* **Security Considerations:** Rate limit public RSVP submissions (`throttle:10,1`); honeypot spam protection; XSS escaping on guest wishes.
* **Test Scenarios:** iOS Safari and Android Chrome touch events; audio autoplay blocking resilience; RSVP submission.
* **Acceptance Criteria:** Envelope unfolds smoothly at 60fps; audio fails gracefully without crash if blocked; RSVP submits in $< 500\text{ms}$.
* **Documentation:** `docs/recipient/EXPERIENCE.md`.
* **Commit Strategy:** `feat(recipient): implement tactile envelope reveal, Web Audio manager, RSVP form, and guestbook`.
* **Completion Conditions:** Full recipient interaction loop verified on real mobile devices.

---

### Phase I — Admin Dashboard & Governance Suite
* **Objectives:** Build the back-office governance suite for reviewing registration requests, managing user statuses, moderating content, and managing templates.
* **Features:** Admin dashboard overview, pending registration queue, approved/rejected/suspended user management, user inspection modal, invitation moderation feed, template CRUD, category CRUD, audit logs.
* **Technical Tasks:**
  1. Build Admin Dashboard overview with KPI metric cards.
  2. Build Pending Registrations queue with single-click "Approve" and "Reject" action modals.
  3. Build User management views (Approved, Rejected, Suspended) with search and status toggles.
  4. Build Invitation Moderation feed with single-click "Suspend Event" action.
  5. Build Template & Category management CRUD views.
  6. Implement immutable `audit_logs` viewer with filtering by action, admin, and date range.
* **Database Changes:** Verify `audit_logs` indexes and foreign keys.
* **Dependencies:** Phase B, Phase G.
* **Security Considerations:** Restrict all routes to `EnsureAdmin` and `EnsureSuperAdmin` middleware; prevent admin self-demotion or self-suspension.
* **Test Scenarios:** Admin approval changes user role; rejected user blocked; event suspension hides public page; audit logs record actions accurately.
* **Acceptance Criteria:** Admin can review and approve a pending user in under 5 seconds; audit logs record all actions.
* **Documentation:** `docs/admin/GOVERNANCE.md`.
* **Commit Strategy:** `feat(admin): implement registration review queue, user moderation, template CRUD, and audit logs`.
* **Completion Conditions:** Complete admin control plane operational and tested.

---

### Phase J — Analytics, Notifications & Platform Settings
* **Objectives:** Build creator analytics, RSVP headcount reporting, email notification dispatches, and platform settings.
* **Features:** Host RSVP dashboard, CSV headcount export, registration approval email notifications, host RSVP alert emails, platform configuration settings.
* **Technical Tasks:**
  1. Build Host RSVP Manager with summary counters (Confirmed, Regrets, Total Headcount).
  2. Implement UTF-8 CSV stream export for catering lists.
  3. Implement notification classes: `AccountApprovedNotification`, `AccountRejectedNotification`, `NewRsvpReceivedNotification`.
  4. Build platform settings view (site name, registration open/closed toggle, notification emails).
* **Database Changes:** Create `notifications` table.
* **Dependencies:** Phase E, Phase H, Phase I.
* **Security Considerations:** Only event owner can access RSVP analytics (`EventPolicy`).
* **Test Scenarios:** CSV export encoding test; notification dispatch tests via Laravel notification fake.
* **Acceptance Criteria:** Host can download accurate CSV in 1 click; emails dispatch reliably via Hostinger SMTP.
* **Documentation:** `docs/analytics/NOTIFICATIONS_AND_SETTINGS.md`.
* **Commit Strategy:** `feat(analytics): implement host RSVP dashboard, CSV export, and email notifications`.
* **Completion Conditions:** Notifications and reporting fully functional.

---

### Phase K — Security Hardening, QA & Performance
* **Objectives:** Conduct rigorous vulnerability assessments, accessibility audits, MariaDB query optimization, and mobile performance testing.
* **Features:** WCAG 2.1 AA compliance, OWASP Top 10 hardening, query optimization, rate limit tuning.
* **Technical Tasks:**
  1. Conduct full WCAG 2.1 AA accessibility audit (contrast checks, ARIA labels, keyboard tab order).
  2. Run OWASP Top 10 security audit (SQL injection, XSS, CSRF, mass assignment, route protection).
  3. Optimize MariaDB queries with composite indexes and verify slow query logs.
  4. Stress test public routes with k6 / Locust simulating concurrent mobile traffic.
  5. Audit Core Web Vitals on mobile 4G profiles (FCP $< 1.2\text{s}$, LCP $< 1.8\text{s}$).
* **Database Changes:** Add composite indexes if slow queries identified.
* **Dependencies:** Phase A through Phase J.
* **Security Considerations:** Verify no debug data or environment variables leaked on errors (`APP_DEBUG=false`).
* **Test Scenarios:** 100% automated test coverage across authentication, authorization, studio, and recipient flows.
* **Acceptance Criteria:** Zero critical security vulnerabilities; sub-1.2s mobile page load verified.
* **Documentation:** `docs/qa/AUDIT_AND_HARDENING_REPORT.md`.
* **Commit Strategy:** `chore(security): perform OWASP hardening, MariaDB query indexing, and WCAG optimization`.
* **Completion Conditions:** Platform passes all security, accessibility, and performance audits.

---

### Phase L — Hostinger Production Deployment
* **Objectives:** Deploy UTSOB to Hostinger Shared Web Hosting via hPanel with secure directory separation, MariaDB configuration, Hostinger Cron setup, and SSL activation.
* **Features:** Production deployment, directory isolation, storage symlink, cron scheduling, error logging.
* **Technical Tasks:**
  1. Set up `/home/uXXXXX/domains/yourdomain.com/laravel_app/` outside web root via SSH.
  2. Set up `public_html/` with customized `index.php` routing to `laravel_app/`.
  3. Provision MariaDB database via hPanel and verify version with `SELECT VERSION();`.
  4. Execute production database migrations: `/usr/bin/php8.3 artisan migrate --force`.
  5. Create public storage symlink: `/usr/bin/php8.3 artisan storage:link`.
  6. Configure Hostinger Cron Job in hPanel (`* * * * * /usr/bin/php8.3 /path/to/artisan schedule:run > /dev/null 2>&1`).
  7. Enable Let's Encrypt SSL in hPanel.
  8. Perform end-to-end production smoke test (Register $\rightarrow$ Admin Approve $\rightarrow$ Create $\rightarrow$ Publish $\rightarrow$ RSVP).
* **Database Changes:** Production database initialized and seeded with default categories and templates.
* **Dependencies:** Phase K.
* **Security Considerations:** Ensure `.env` is unreadable via web; `APP_DEBUG=false`; secure file permissions (`775` on storage).
* **Test Scenarios:** Production smoke test covering complete user and admin lifecycles.
* **Acceptance Criteria:** Production URL live with valid SSL; sub-120ms TTFB; registration and approval loop operational.
* **Documentation:** `docs/architecture/HOSTINGER_DEPLOYMENT.md`.
* **Commit Strategy:** `chore(deploy): prepare production release for Hostinger shared web hosting`.
* **Completion Conditions:** Production site live, verified, and operational.

---

*This concludes the revised Development Roadmap. Next, review `docs/FINAL_RESEARCH_REPORT.md` for the updated research completion report.*
