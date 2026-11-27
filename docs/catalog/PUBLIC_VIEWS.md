# UTSOB Public Website & Template Catalog Architecture

This document specifies the technical design, frontend interfaces, localization engine, and interactive sandbox components for UTSOB's public discovery layer (**Phase C**).

---

## 1. Architectural Overview

The public website serves as the primary storefront and educational showcase for the UTSOB platform. In alignment with our **100% Free & Curated Platform** philosophy, it provides a high-craft, advertisement-free discovery experience where visitors can explore stationery designs, test interactive animations, and experience dual-script typesetting before applying for creator access.

```
┌────────────────────────────────────────────────────────────────────────┐
│                        PUBLIC DISCOVERY WORKFLOW                       │
├────────────────────────────────────────────────────────────────────────┤
│ 1. Editorial Homepage (/)                                              │
│    • Hero Section with floating interactive 3D phone mockup            │
│    • Category carousel with 10 celebration occasions                   │
│    • Interactive Mini-Customizer with synchronized Alpine.js state     │
│    • Value Proposition Grid (Free, Bengali/English, Admin-Gated, WA)   │
│    • Featured Templates Showcase (Live preview links)                  │
├────────────────────────────────────────────────────────────────────────┤
│ 2. Template Catalog (/templates & /templates/{category})               │
│    • Category filter pills & keyword search (`?q=...`)                 │
│    • Responsive 3-column card grid with theme palette previews         │
│    • Active status verification (`is_active = true`)                   │
├────────────────────────────────────────────────────────────────────────┤
│ 3. Interactive iPhone 15 Sandbox (/templates/{slug}/preview)           │
│    • Device frame (Dynamic Island, bezel, status bar, swipe indicator) │
│    • Virtual wax seal & 3D envelope reveal gesture animation           │
│    • Ambient audio autoplay preview & play/pause toggle                │
│    • Real-time theme token display (Primary, Accent, Paper, Text)      │
│    • "Personalize This Design" CTA leading to creator onboarding       │
├────────────────────────────────────────────────────────────────────────┤
│ 4. Bilingual Localization Engine (/lang/{locale})                      │
│    • Global middleware (`SetLocale`) persisting choice to session      │
│    • JSON translation dictionaries (`lang/en.json`, `lang/bn.json`)    │
│    • Header & footer locale switcher (`EN` | `বাংলা`)                  │
└────────────────────────────────────────────────────────────────────────┘
```

---

## 2. Core Categories & Templates Inventory

### A. The 10 Core Celebration Categories (`categories`)
1. **Wedding & Nuptials (`weddings`):** Biye, Holud, Mehendi, Sangeet & Reception.
2. **Birthday Celebrations (`birthdays`):** 1st Birthday, milestones (18, 21, 50), and family parties.
3. **Milestone & Heritage (`milestones`):** Annaprashan (মুখেভাত), Aqiqah, and sacred life milestones.
4. **Engagements & Roka (`engagements`):** Ring ceremonies and romantic Save the Date announcements.
5. **Anniversaries & Romance (`anniversaries`):** Silver & Golden wedding jubilees.
6. **Religious & Cultural Festivals (`festivals`):** Eid-ul-Fitr feasts, Eid-ul-Adha, Puja, and seasonal galas.
7. **Social Gatherings & Reunions (`gatherings`):** Batch reunions, alumni meets, and housewarmings.
8. **Corporate & Community (`corporate`):** Product launches, executive dinners, and seminars.
9. **Appreciation & Thanks (`appreciation`):** Thank-you stationery and retirement tributes.
10. **Custom Digital Studio (`custom`):** Free-form personalized celebration storytelling.

### B. The 6 Core Production Templates (`templates`)
1. **Royal Heritage & Golden Arch (`royal-heritage-wedding`):** Deep Garnet (`#4A1521`) & Vintage Gold (`#D4AF37`) with shehnai/sitar audio preview.
2. **Pastel Floral Whimsy (`pastel-floral-whimsy`):** Terracotta (`#E07A5F`) & Sage Green (`#81B29A`) with lullaby audio preview.
3. **Midnight Noir & Gold (`midnight-noir-gold`):** Obsidian Slate (`#1A1A24`) & Platinum Gold (`#C5A059`) with jazz piano preview.
4. **Emerald Botanical (`emerald-botanical`):** Forest Emerald (`#0E3B2F`) & Champagne Gold (`#E2C997`) with acoustic guitar preview.
5. **Festive Crescent (`festive-crescent`):** Teal Pine (`#1B3B36`) & Moroccan Gold (`#E8B86D`) with sufi flute preview.
6. **Modern Minimalist Slate (`modern-minimalist-slate`):** Deep Slate (`#2B2D42`) & Cool Steel (`#8D99AE`).

---

## 3. Bilingual Localization Engine

* **Middleware (`App\Http\Middleware\SetLocale`):** Inspects session key `locale`, validates against supported whitelist (`['en', 'bn']`), and invokes `app()->setLocale($locale)` on every incoming HTTP request.
* **Header & Footer Toggle:** Displays an active toggle pill (`EN` | `বাংলা`) allowing users to seamlessly switch languages without losing their browsing position.
* **Translation Files:**
  - `lang/en.json`: English UI strings.
  - `lang/bn.json`: Refined, culturally authentic Bengali UI translations.

---

## 4. Interactive iPhone 15 Device Sandbox

The preview sandbox (`/templates/{slug}/preview`) isolates the template design inside an authentic viewport frame:
* **Chassis & Bezel:** Rounded chassis (`rounded-[52px]`) with gold/titanium edge rings, simulated volume and power buttons.
* **Dynamic Island:** Pill notch at top with status indicator LED and animated pulse on audio playback.
* **Envelope Reveal Gesture:** An interactive wax seal button stamped with the Bengali letter **"উ"**. Clicking the seal unfolds the envelope flap with smooth CSS transitions, exposing the formal invitation card, event itinerary, and simulated RSVP buttons.
* **Ambient Audio:** Simulated audio playback bar displaying track title and animated playing/paused badge.

---

## 5. Automated Test Suite Verification

Phase C introduces 18 new automated tests across 6 dedicated test suites, bringing the total suite to **55 tests and 215 assertions (100% passing)**:

* `tests/Feature/Catalog/HomepageTest.php`: Editorial homepage rendering, category ordering, and branding verification.
* `tests/Feature/Catalog/TemplateCatalogTest.php`: Catalog filtering, category slug routing, search querying, and inactive hiding.
* `tests/Feature/Catalog/TemplatePreviewTest.php`: iPhone 15 sandbox rendering, 404 for missing/inactive templates, and sample theme loading.
* `tests/Feature/Catalog/LocaleToggleTest.php`: Session-based language switching between English and Bengali.
* `tests/Unit/CategoryModelTest.php`: Category model relationships, scopes, and localized accessors.
* `tests/Unit/TemplateModelTest.php`: Template model JSON casting, category relationship, and active scope.

To run the full suite:
```bash
./vendor/bin/phpunit
```
Status: **55 tests, 215 assertions, 0 failures, 100% passing**.
