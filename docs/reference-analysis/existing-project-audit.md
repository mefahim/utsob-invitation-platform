# Existing Project Audit & Implementation Plan for Nimontron Birthday 1

**Platform:** UTSOB (উৎসব) — Free Digital Celebration & Invitation Platform  
**Live Production URL:** `https://wish.profahim.com`  
**Repository Branch:** `feature/nimontron-birthday-1` (branched from `main`)  
**Audit Date:** 2026-11-28  

---

## 1. Current Application Architecture Audit

### 1.1 Backend & Database
* **Framework:** Laravel 13 (PHP 8.4+).
* **Database:** MariaDB 11.8 (InnoDB) on Hostinger Production (`u263467780_wish686`).
* **Core Models:**
  * `App\Models\Template`: Stores template metadata, `manifest_schema` (JSON), `default_theme` (JSON), `slug`, `category_id`, and `preview_image_url`.
  * `App\Models\Event`: Stores published celebration microsites, `slug`, `user_id`, `template_id`, `payload_data` (JSON), status (`draft`, `published`, `suspended`), `primary_date`, and `view_count`.
  * `App\Models\Category`: Categorizes templates (`weddings`, `birthdays`, `milestones`, `anniversaries`, etc.).

### 1.2 Rendering & Template Pipeline
* **TemplateEngine Service (`app/Services/TemplateEngine/`):**
  * `TemplateEngine.php`: Master compiler coordinating schema validation, theme token compilation, and slot rendering.
  * `ThemeCompiler.php`: Transforms color, typography, and spacing tokens into scoped CSS variables (`--utsob-color-*`, `--utsob-font-*`).
  * `SlotComponentRegistry.php`: Maps slot identifiers (`hero_header`, `countdown_timer`, `rsvp_form`, `guestbook_wall`, `multi_itinerary`, `photo_gallery`, `envelope_reveal`, etc.) to Blade component views.
* **Public Invitee Delivery (`/e/{slug}`):**
  * Handled by `App\Http\Controllers\PublicEventController@show`.
  * Verifies reservation keywords, suspension gate, draft authorization gate.
  * Checks 1-hour cache `public_event_html_{slug}_{timestamp}` and returns `resources/views/events/public.blade.php`.
* **Template Catalog & Preview (`/templates` and `/templates/{slug}/preview`):**
  * `TemplateCatalogController@index`: Displays categorized catalog with category filtering.
  * `TemplatePreviewController@show`: Renders an interactive preview sandbox displaying curated theme tokens, sample event copy, and device viewport controls.

### 1.3 Existing Birthday Template State
* Currently seeded templates in `TemplateSeeder`:
  1. `royal-heritage-wedding` (Weddings)
  2. `pastel-floral-whimsy` (Weddings)
  3. `midnight-noir-gold` (Birthdays & Milestones) — Classic dark gold grid layout with countdown clock and guestbook.
  4. `emerald-botanical` (Anniversaries)
  5. `festive-crescent` (Cultural & Religious)
  6. `modern-minimalist-slate` (Gatherings)
* **Finding:** The existing birthday template (`midnight-noir-gold`) is a conventional event landing page. It does not provide the rich, physical stationery storytelling experience of Nimontron's Birthday 1 (ribbon drag reveal, Polaroid candle blowing, fountain pen handwriting on parchment, hanging clothespin tags, peel-off gift tickets, and procedural audio synthesis).

---

## 2. Non-Disruptive Integration Strategy

To faithfully recreate Nimontron Birthday 1 without altering or breaking existing templates:

1. **Dual-Mode Rendering in `TemplateEngine`:**
   * Extend `TemplateEngine::render()`:
     * Check if a dedicated custom experiential template view exists (`resources/views/templates/custom/{$slug}.blade.php` or `resources/views/templates/{$slug}.blade.php`).
     * If present, render the dedicated custom view directly, passing `$template`, `$payload`, `$theme`, and `$data`.
     * If not present, gracefully maintain the standard modular slot-based canvas (`SlotComponentRegistry`).
   * **Zero Breaking Changes:** All 6 existing templates continue running on their slot components without modification.

2. **Asset Pipeline Isolation:**
   * Place all 25 reference assets (WebP graphics, JPEGs, MP3 audio, and poster frames) into `public/templates/birthday_1/`.
   * Keep assets local and fast; no external CDN dependencies or hotlinking to Nimontron.

3. **Client-Side Engine (`public/js/templates/birthday-1.js` or Alpine.js / Vanilla ES6):**
   * Recreate the entire micro-interaction flow in modern vanilla ES6 modules:
     * Procedural Web Audio white noise synthesizer (`p("ribbon")`, `p("paper")`, `p("blow")`, `p("seal")`, `p("stamp")`).
     * Ribbon pointer drag gesture with pointer capture.
     * Candle touch, hold-to-blow SVG progress ring, and optional microphone audio detection.
     * Wax seal crack and tear physics.
     * Fountain pen writing animation with dynamic clip-path stroke and audio scratching.
     * Ticket foil sticker peeling physics.
     * Hanging clothespin tag pendulum swing.
     * Multi-stage reply folding, sealing, and flying animation.
     * Floating ambient particles and twilight background transition.

4. **Database & Seeder Integration:**
   * Add `birthday-1` ("Vintage Birthday Epistle" / "স্মৃতির চিরকুট — বার্থডে উইশ") to `database/seeders/TemplateSeeder.php` under the `birthdays` category.
   * Store default customizable fields in `default_theme.sample_event`:
     * `to`, `from`, `birthday`, `age`, `dedication`, `memories`, `letter`, `notes`, `openWhen`, `coupons`, `music`.

---

## 3. Detailed Implementation Plan & File Checklist

| Component / File | Action | Purpose & Scope |
|---|---|---|
| `public/templates/birthday_1/*` | **Create (Assets)** | Copy all 25 downloaded WebP, PNG, JPG, and MP3 assets into the public directory for instant local serving. |
| `resources/views/templates/birthday_1.blade.php` | **Create (View)** | 1:1 Blade recreation of the complete Birthday 1 DOM hierarchy, embedded CSS design tokens, Google Fonts, and semantic sections. |
| `public/js/templates/birthday_1.js` | **Create (Engine)** | Standalone vanilla ES6 client engine containing Web Audio synthesizer, drag/pointer physics, microphone analyzer, pen clip-path animator, and particle engine. |
| `app/Services/TemplateEngine/TemplateEngine.php` | **Update** | Add custom view detection: if `View::exists("templates.{$template->slug}")`, render the dedicated view cleanly. |
| `database/seeders/TemplateSeeder.php` | **Update** | Register `birthday-1` under the `birthdays` category with full manifest and default Bengali/English content. |
| `resources/views/events/public.blade.php` | **Update** | Ensure full-bleed experiential templates can bypass standard wrapping borders when appropriate. |
| `tests/Feature/TemplateEngine/Birthday1TemplateTest.php` | **Create (Tests)** | Automated feature tests verifying template registration, data binding, sub-25ms render performance, and asset availability. |

---

## 4. Verification & Safety Protocol

1. **Visual Fidelity Verification:**
   * Test side-by-side with reference at 4 viewports:
     * Desktop: `1440 × 900` (framed 440px phone card inside radial stage)
     * Tablet: `768 × 1024`
     * Mobile: `390 × 844`
     * Narrow mobile: `360 × 800`
2. **Interaction Testing:**
   * Ribbon pull drag vs tap fallback.
   * Candle touch and hold-to-blow vs microphone detection.
   * Envelope wax crack and letter fountain pen stroke with scratching audio.
   * Memory lightbox popup.
   * Coupon sticker drag/peel.
   * Tag sway on click.
   * Letter reply submission and envelope fold/fly.
   * Music autoplay restrictions and toggle.
3. **Regression Safety:**
   * Run complete project test suite: `./vendor/bin/phpunit`.
   * Ensure 100% of existing tests continue to pass.
