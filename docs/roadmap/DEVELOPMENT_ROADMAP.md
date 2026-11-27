# Phased Engineering Roadmap & Implementation Plan: UTSOB

**Platform Name:** **UTSOB** (উৎসব)  
**Document:** `docs/roadmap/DEVELOPMENT_ROADMAP.md`  
**Status:** Completed & Verified  
**Date:** 2026-11-27  
**Author:** Director of Engineering & Lead Technical Program Manager  

---

## 1. Roadmap Architecture & Execution Strategy

The UTSOB engineering roadmap is structured into 12 logically sequenced phases (Phase A through Phase L). Each phase builds strictly upon its predecessors, enforcing a test-driven, risk-managed progression from foundational scaffolding to high-availability production deployment.

```
┌────────────────────────────────────────────────────────────────────────┐
│                        UTSOB ENGINEERING PHASES                        │
├────────────────────────────────────────────────────────────────────────┤
│ Foundation:    [Phase A: Foundation] ──> [Phase B: Authentication]     │
│ Core Platform: [Phase C: Public Catalog] ──> [Phase D: Template Engine]│
│ Creator Flow:  [Phase E: Creation Studio] ──> [Phase F: Media Pipeline]│
│ Distribution:  [Phase G: Publishing Engine] ──> [Phase H: Recipient UX]│
│ Operations:    [Phase I: Admin Governance] ──> [Phase J: Monetization] │
│ Hardening:     [Phase K: QA, Security & Perf] ──> [Phase L: Deployment]│
└────────────────────────────────────────────────────────────────────────┘
```

---

## 2. Phase-by-Phase Implementation Specifications

### Phase A: Foundation & Project Scaffolding
* **Objectives:** Establish the core codebase, runtime dependencies, environment configuration, database schema, and automated development workflow.
* **Tasks:**
  1. Initialize clean Laravel 11 project with PHP 8.2+/8.3+.
  2. Configure Tailwind CSS v3 with custom design tokens (typography, color palettes, spacing).
  3. Set up MySQL 8.0 database connection, migration tables, and initial seeder scripts.
  4. Configure Redis cache and queue connection (with database/file driver fallback for shared hosting).
  5. Set up PHPUnit / Pest testing harness and Git pre-commit hooks.
* **Dependencies:** None.
* **Deliverables:** Working repository with passing baseline tests, database migrations, and build scripts.
* **Testing Requirements:** Database connection test, migration rollback test, Tailwind compilation test.
* **Acceptance Criteria:** `php artisan migrate:fresh --seed` executes without error; local dev server boots in $< 1\text{s}$.
* **Potential Risks & Mitigation:** Shared hosting PHP extension gaps (e.g., missing Imagick or Redis). *Mitigation:* Built-in runtime fallbacks to GD and database caching.

---

### Phase B: Authentication & User Management
* **Objectives:** Build frictionless creator authentication supporting both traditional credentials and mobile-friendly OTP/social sign-in.
* **Tasks:**
  1. Implement Laravel Breeze / Fortify with custom styled views.
  2. Implement Google Socialite OAuth login.
  3. Implement Mobile Phone OTP authentication (SMS gateway driver interface with mock testing driver).
  4. Build Role-Based Access Control (RBAC): `creator`, `admin`, `superadmin`.
  5. User profile management and password reset flows.
* **Dependencies:** Phase A.
* **Deliverables:** Complete auth views, OAuth handshake, OTP verification endpoints, session management.
* **Testing Requirements:** Feature tests for registration, login, rate limiting, and session persistence.
* **Acceptance Criteria:** Unauthenticated users can explore without logging in; login completes in under 2 clicks.
* **Potential Risks & Mitigation:** SMS gateway delivery delays. *Mitigation:* 60-second cooldown timer, resend button, and fallback to email verification.

---

### Phase C: Public Website & Category Browsing
* **Objectives:** Create the editorial public showcase, category explorer, and live interactive template preview sandbox.
* **Tasks:**
  1. Build Editorial Homepage (`/`) with responsive layout, value cards, and interactive showcase widget.
  2. Build Template Gallery (`/templates`) with category tabs, occasion filters, and masonry card grid.
  3. Build Live Template Preview Sandbox (`/templates/{slug}/preview`) with simulated iPhone frame.
  4. Build Pricing & FAQ page (`/pricing`) with transparent tier comparison.
  5. Implement dual-language navigation toggle (`English` | `বাংলা`) with translation JSON files.
* **Dependencies:** Phase A, Phase B.
* **Deliverables:** Public view templates, category controllers, interactive preview modal.
* **Testing Requirements:** Cross-browser rendering checks (Safari, Chrome, Firefox), responsive layout audit.
* **Acceptance Criteria:** Category filter transitions occur within 100ms; homepage achieves 95+ Google Lighthouse Performance score.
* **Potential Risks & Mitigation:** Large preview mockups slowing page load. *Mitigation:* WebP format with responsive `srcset` and lazy loading.

---

### Phase D: Template Engine & JSON Schema Core
* **Objectives:** Build the decoupled, schema-driven template compilation engine and initial template catalog.
* **Tasks:**
  1. Implement JSON Schema validator (`TemplateSchemaValidator.php`) enforcing Draft-07 contracts.
  2. Implement Theme Token Compiler generating scoped CSS Custom Properties.
  3. Implement Modular Component Registry (`EnvelopeReveal`, `HeroHeader`, `Countdown`, `MultiItinerary`, `RsvpForm`, etc.).
  4. Author and register the first 6 production templates:
     * *Royal Heritage & Golden Arch* (Traditional Wedding)
     * *Pastel Floral Whimsy* (1st Birthday / Annaprashan)
     * *Midnight Noir & Gold* (Adult Milestone 30th/50th)
     * *Emerald Botanical* (Garden Engagement / Sangeet)
     * *Festive Crescent* (Eid Celebration & Salami)
     * *Modern Minimalist Slate* (Social Reunion / Gala)
  5. Implement template versioning locking mechanism.
* **Dependencies:** Phase A.
* **Deliverables:** `TemplateEngine` service, 6 complete template definition packages, component blade files.
* **Testing Requirements:** Unit tests validating valid/invalid schemas; visual regression tests for all 6 templates.
* **Acceptance Criteria:** Engine compiles and renders template HTML with dynamic CSS variables in $< 25\text{ms}$.
* **Potential Risks & Mitigation:** Unknown slot types causing fatal errors. *Mitigation:* Engine gracefully skips unrecognized slots and logs warnings.

---

### Phase E: Creation Studio
* **Objectives:** Build the mobile-first form customizer and real-time synchronized device preview.
* **Tasks:**
  1. Build multi-step stepper UI (Basics, Dates, Venues, Media, Theming, Settings) using Livewire 3 + Alpine.js.
  2. Implement debounced auto-save service persisting state every 8 seconds of inactivity.
  3. Implement bi-directional `window.postMessage` bridge between studio form and preview iframe.
  4. Implement Bengali script input assistance and dynamic font preview.
  5. Build custom slug reservation and live availability checker.
* **Dependencies:** Phase B, Phase D.
* **Deliverables:** Studio controller, Livewire editor component, preview iframe communicator.
* **Testing Requirements:** State persistence test across browser refreshes, debounced input benchmarks.
* **Acceptance Criteria:** Real-time preview updates within 30ms of user input; zero drag-and-drop canvas bugs on mobile screens.
* **Potential Risks & Mitigation:** postMessage cross-origin security vulnerabilities. *Mitigation:* Strict validation of `event.origin` inside the iframe listener.

---

### Phase F: Media Management & Optimization Pipeline
* **Objectives:** Implement client-side image cropping, WebP compression, audio track management, and cloud storage adapters.
* **Tasks:**
  1. Build client-side HTML5 Canvas cropping modal with zoom and pan gestures.
  2. Build in-browser WebP conversion pipeline compressing raw uploads to $\le 350\text{KB}$.
  3. Implement server-side upload receiver with MIME-type header validation and EXIF sanitization.
  4. Integrate royalty-free ambient audio library with play/pause auditioning.
  5. Implement custom MP3 upload handler ($\le 5\text{MB}$) with audio format validation.
  6. Configure storage drivers: Local disk fallback and Cloudflare R2 / AWS S3.
* **Dependencies:** Phase E.
* **Deliverables:** `MediaManager` service, client-side cropper widget, audio auditioning player.
* **Testing Requirements:** File upload size boundary tests, corrupted file handling tests, EXIF stripping verification.
* **Acceptance Criteria:** 10MB raw camera upload reduced to $< 350\text{KB}$ WebP; EXIF metadata completely stripped.
* **Potential Risks & Mitigation:** Memory exhaustion during server-side image processing. *Mitigation:* Client-side pre-compression ensures server only processes already-optimized images.

---

### Phase G: Publishing, OpenGraph & Sharing Engine
* **Objectives:** Implement the event publication lifecycle, custom public routing, dynamic social cards, and sharing hubs.
* **Tasks:**
  1. Implement event state machine transitions (`draft` -> `pending_payment` -> `published` -> `expired`).
  2. Implement public route resolver mapping `utsob.me/e/{slug}` with reserved slug protection.
  3. Build asynchronous OpenGraph card generator using Intervention Image (composing template frame, couple photo, and typography into 1200x630 JPEG).
  4. Build Share Hub modal with one-click WhatsApp share trigger, Messenger link, and native QR code generator.
  5. Implement Redis caching layer for published event pages (`event_cache:{slug}`).
* **Dependencies:** Phase D, Phase E, Phase F.
* **Deliverables:** `PublicEventController`, `OpenGraphGenerator`, `ShareHub` modal component.
* **Testing Requirements:** WhatsApp and Facebook OpenGraph crawler validation tests, slug routing unit tests.
* **Acceptance Criteria:** WhatsApp unfurls high-res preview image and title; public page serves from cache in $< 80\text{ms}$.
* **Potential Risks & Mitigation:** Cache staleness when host edits published event. *Mitigation:* Model observers instantly purge Redis key on event update.

---

### Phase H: Recipient Experiences & Interactive Modules
* **Objectives:** Build the complete recipient-facing microsite with tactile envelope reveal, background audio handling, RSVP form, guestbook wall, and calendar sync.
* **Tasks:**
  1. Build 3D tactile envelope reveal interaction with wax seal click trigger.
  2. Implement `UtsobAudioManager` unlocking HTML5 Web Audio safely on first physical touch.
  3. Build live countdown clock with days/hours/minutes ticker.
  4. Build interactive RSVP submission form with headcount selection and instant celebratory confetti animation.
  5. Build Digital Guestbook wall with message submission and moderation filter.
  6. Build One-Tap Calendar Sync (.ics download and Google Calendar web link).
  7. Build Venue Map Navigator button opening native Google/Apple Maps.
* **Dependencies:** Phase D, Phase G.
* **Deliverables:** Recipient page Blade views, interactive Alpine.js audio and envelope scripts, RSVP controller.
* **Testing Requirements:** Mobile touch testing on iOS Safari and Android Chrome, audio autoplay blocking resilience tests.
* **Acceptance Criteria:** Envelope unfolds smoothly at 60fps; audio fails gracefully without error if blocked; RSVP submits in $< 500\text{ms}$.
* **Potential Risks & Mitigation:** Mobile browser low-power mode blocking audio entirely. *Mitigation:* Friendly manual audio toggle tooltip shown if initial gesture fails.

---

### Phase I: Administration Control Plane & Governance
* **Objectives:** Build the back-office governance portal for monitoring platform health, moderating published content, and managing templates.
* **Tasks:**
  1. Build Superadmin Dashboard with high-level KPI cards (Active Events, Revenue, Total RSVPs, Traffic).
  2. Build Template & Category CRUD manager.
  3. Build Published Events Moderation Feed with search, filter, and single-click "Suspend" action.
  4. Build User directory with account inspection and ban controls.
  5. Implement `audit_logs` tracking every administrative action.
* **Dependencies:** Phase B, Phase G.
* **Deliverables:** Admin routes, controllers, middleware (`EnsureSuperAdmin`), moderation queue views.
* **Testing Requirements:** Access control authorization tests (preventing non-admin access), audit log write tests.
* **Acceptance Criteria:** Superadmins can suspend abusive events in 1 click; suspended events immediately return legal notice.
* **Potential Risks & Mitigation:** Accidental suspension of legitimate events. *Mitigation:* Reversible suspension state with creator appeal notification.

---

### Phase J: Payments & Monetization Gateways
* **Objectives:** Integrate local mobile financial services (bKash, Nagad) and international credit card gateways (SSLCommerz, Stripe) with webhook protection.
* **Tasks:**
  1. Implement `PaymentGatewayInterface` contract and factory pattern.
  2. Build bKash Direct Checkout API driver (tokenized payment, execute, query).
  3. Build SSLCommerz gateway driver (multi-channel cards, internet banking, MFS).
  4. Build Stripe Checkout driver for international diaspora transactions.
  5. Implement cryptographic webhook verification and idempotent database transaction handlers.
  6. Implement automatic invoice generation and creator email confirmation.
* **Dependencies:** Phase B, Phase G.
* **Deliverables:** Payment gateway drivers, checkout sheet modal, webhook controller.
* **Testing Requirements:** Mock payment flow tests (successful payment, cancelled payment, duplicate webhook delivery).
* **Acceptance Criteria:** Successful transaction activates event within 2 seconds; duplicate webhooks do not duplicate charges.
* **Potential Risks & Mitigation:** Webhook dropouts due to gateway network outages. *Mitigation:* Background reconciliation cron job checking pending transactions every 15 minutes.

---

### Phase K: QA, Performance, Accessibility & Security Hardening
* **Objectives:** Subject the entire platform to end-to-end stress testing, security auditing, and performance optimization.
* **Tasks:**
  1. Conduct full WCAG 2.1 AA accessibility audit (contrast checks, screen reader labels, keyboard tab navigation).
  2. Run OWASP Top 10 security audit (SQL injection, XSS escaping, CSRF protection, rate limiting).
  3. Load test public routes with Locust / k6 simulating 2,000 concurrent mobile guests.
  4. Optimize Core Web Vitals (FCP $< 1.2\text{s}$, LCP $< 2.0\text{s}$, CLS $< 0.05$).
  5. Conduct cross-device QA testing across iOS Safari (iPhone 11–16), Android Chrome (Samsung, Xiaomi, Pixel), and desktop browsers.
* **Dependencies:** Phase A through Phase J.
* **Deliverables:** QA audit report, security test suite, load testing report.
* **Testing Requirements:** 100% feature test pass rate, zero critical vulnerabilities, verified sub-1.5s load time on 4G.
* **Acceptance Criteria:** Platform handles 2,000 concurrent connections without error; zero unescaped XSS vectors.
* **Potential Risks & Mitigation:** Database connection pool exhaustion under load. *Mitigation:* Edge caching eliminates 92% of database hits for public pages.

---

### Phase L: Production Deployment & Observability
* **Objectives:** Deploy UTSOB to production infrastructure, configure SSL, domain routing, automated backups, and uptime monitoring.
* **Tasks:**
  1. Provision production environment (VPS / Cloud server running Nginx/LiteSpeed, PHP 8.3, MySQL 8.0, Redis).
  2. Configure Cloudflare DNS, CDN edge caching rules, and DDoS protection.
  3. Set up SSL certificates via Let’s Encrypt / Cloudflare Edge SSL.
  4. Configure automated hourly database backups and S3 dispatch via `spatie/laravel-backup`.
  5. Configure application monitoring (Sentry for error tracking, UptimeRobot for health checks).
  6. Final end-to-end smoke test in production environment.
* **Dependencies:** Phase K.
* **Deliverables:** Live production web application, automated backup schedule, monitoring dashboards.
* **Testing Requirements:** Production smoke test covering template creation, payment processing, WhatsApp sharing, and RSVP submission.
* **Acceptance Criteria:** Production URL `utsob.me` live with valid SSL; monitoring alerts operational.
* **Potential Risks & Mitigation:** Production DNS propagation delay. *Mitigation:* Low TTL settings prior to cutover.

---

*This concludes Phase 8. With all engineering phases specified, we proceed to Phase 9: Final Research Audit & Report.*
