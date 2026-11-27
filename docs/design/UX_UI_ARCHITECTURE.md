# Comprehensive UX/UI Architecture & Original Design System: UTSOB

**Platform Name:** **UTSOB** (উৎসব)  
**Document:** `docs/design/UX_UI_ARCHITECTURE.md`  
**Status:** Completed & Verified  
**Date:** 2026-11-27  
**Author:** Principal UX Architect & Design Systems Lead  

---

## 1. Design Philosophy & Original Aesthetic Principles

UTSOB rejects generic clip-art invitations and chaotic, flashing web templates in favor of a **Modern Editorial Craft** aesthetic. Inspired by high-end Scandinavian book design, Milanese exhibition typography, and the intricate warmth of South Asian celebratory motifs (such as hand-drawn alpana curves, mughal arches, and artisanal letterpress), UTSOB delivers a visual signature that feels timeless, dignified, and emotionally resonant.

### Core Design Principles:

1. **Editorial Restraint & Typography-First Hierarchy:**
   Typography is not just text; it is the primary emotional vehicle. Large, expressive serif headlines paired with crisp, functional geometric sans-serifs establish immediate dignity.
2. **Tactile Digital Skeuomorphism:**
   Digital elements mimic physical paper craft without kitsch—subtle cotton paper grain, delicate blind debossing shadows, foil-stamped gold accents, and fluid 3D origami envelope folds.
3. **Purposeful, 60fps Physics-Based Motion:**
   Animations are never decorative fluff. They guide attention, reveal hidden layers, and evoke the joy of opening a luxurious physical gift (utilizing Spring physics and smooth cubic-bezier timing).
4. **First-Class Dual-Script Harmony:**
   Bengali (বাংলা) script is treated as a first-class aesthetic equal to Latin typography. Font weights, line heights, and glyph proportions are calibrated to eliminate typographic clash.
5. **Absolute Contrast & Accessibility (WCAG 2.1 AA):**
   Every color pairing guarantees a minimum 4.5:1 contrast ratio for body text and 3:1 for large display elements.

---

## 2. Design Tokens & Visual Foundation

```
┌────────────────────────────────────────────────────────────────────────┐
│                        UTSOB GLOBAL DESIGN SYSTEM                      │
├────────────────────────────────────────────────────────────────────────┤
│ TYPOGRAPHY SCALES                                                      │
│ • Display Serif (Latin):   Playfair Display / Cormorant Garamond       │
│ • Display Serif (Bengali): Noto Serif Bengali / Tiro Bangla            │
│ • Body Sans (Latin):       Plus Jakarta Sans / Inter                   │
│ • Body Sans (Bengali):     Hind Siliguri / Kalpurush                   │
├────────────────────────────────────────────────────────────────────────┤
│ COLOR PALETTES (Primary Themes)                                        │
│ • Royal Heritage:    #4A1521 (Deep Garnet)   | #D4AF37 (Vintage Gold)  │
│ • Emerald Botanical: #0E3B2F (Imperial Green)| #E2C997 (Champagne Gold)│
│ • Pastel Bliss:      #FFF8F0 (Alabaster Warm)| #E07A5F (Terracotta)    │
│ • Midnight Elegance: #1B1E28 (Obsidian Slate)| #E5E7EB (Platinum Mist) │
│ • Ivory Warmth (BG): #FDFBF7 (Cotton Paper)  | #2A2A2A (Charcoal Body) │
├────────────────────────────────────────────────────────────────────────┤
│ ELEVATION & SHADOWS                                                    │
│ • Level 0: None                                                        │
│ • Level 1 (Card):    0 2px 8px -2px rgba(28,25,23,0.06), 0 1px 4px rgba(28,25,23,0.04)│
│ • Level 2 (Envelope):0 12px 28px -6px rgba(28,25,23,0.12), 0 4px 12px rgba(28,25,23,0.08)│
│ • Level 3 (Modal):   0 24px 48px -12px rgba(28,25,23,0.22)            │
└────────────────────────────────────────────────────────────────────────┘
```

---

## 3. Interface Suite Specifications

### Interface Suite A: Public Website

#### A1. Editorial Homepage (`/`)
* **Purpose:** Educates visitors, showcases live interactive invitation demos, communicates emotional and cultural value, and converts visitors into creators without mandatory upfront registration.
* **Component Inventory:**
  * `Hero Section`: Headline ("Life’s Greatest Moments Deserve More Than a Text Message"), dual-CTA ("Explore Templates" & "See Live Wedding Demo"), and a real-time floating 3D phone mockup running an interactive invitation.
  * `Category Carousel`: Horizontal scrolling pill selectors (Weddings, 1st Birthdays, Anniversaries, Eid, Galas).
  * `Interactive Showcase Studio`: A live mini-customizer directly on the homepage letting users type their own names and instantly see 3 different template styles transform.
  * `Value Proposition Grid`: 4 cards highlighting (1) Mobile-First Studio, (2) Dual-Language Bengali & English, (3) 100% Ad-Free Dignity, (4) Instant WhatsApp & bKash Integration.
  * `Curated Template Showcase`: 6 featured templates with live preview hover states.
  * `Testimonials & Love Stories`: Real couple/family stories with photos of their celebrations.
  * `Footer`: Language toggle (`EN` | `বাংলা`), copyright, terms, privacy, and creator badge.
* **States:** Default, Scrolled (Sticky blurred navigation header), Active Category filter.
* **Responsive Behavior:**
  * Mobile: Single-column linear layout, sticky bottom "Create Invitation" bar.
  * Desktop: Multi-column editorial grid with parallax depth and subtle cursor effects.

#### A2. Category & Template Gallery (`/templates`, `/templates/{category}`)
* **Purpose:** Allows users to filter, sort, and inspect templates across all celebratory occasions.
* **Component Inventory:**
  * `Filter Toolbar`: Category tabs, Occasion multi-select dropdown, Aesthetic style (Minimalist, Traditional Heritage, Floral, Modern Pop), and Tier badge filter (Free / Premium).
  * `Template Grid`: 2-column (mobile) or 3-column (desktop) responsive card grid. Each card displays:
    * High-resolution rendered mockup.
    * Interactive "Quick Peek" button.
    * Template Name, Occasion Tag, Language badge (`বাংলা + EN`).
    * Price indicator (`Free` or `Celebration Pass`).
* **States:** Loading skeleton shimmer, Empty state ("No templates found in this category"), Filtered state.

#### A3. Live Template Preview Modal (`/templates/{slug}/preview`)
* **Purpose:** Provides a high-fidelity, device-accurate interactive sandbox before the user selects the design.
* **Component Inventory:**
  * `Device Shell Frame`: Realistic iPhone 15 Pro frame with subtle hardware bezels, toggleable to desktop fullscreen.
  * `Interactive Canvas`: Fully interactive running template (user can tap the envelope, play audio sample, scroll sections).
  * `Theme Variant Swatches`: Circles showing alternative color palettes available for this template.
  * `Action Bar`: "Personalize This Design" (Primary CTA) and "Close Preview".
* **Interactions:** Sound toggle, device rotate simulator, scroll spy progress bar.

#### A4. Pricing & Pass Transparency (`/pricing`)
* **Purpose:** Eliminates customer anxiety with clear, flat-rate pricing.
* **Component Inventory:**
  * 3 Comparison Columns: `Free Experience`, `Celebration Pass` (৳499 / $9), `Royal Nuptial Pass` (৳1,499 / $29).
  * Feature checklist with green checkmarks and tooltip explanations.
  * FAQ accordion addressing common questions (hosting duration, audio policies, payment methods).

#### A5. Authentication Modal (`/auth/login`, `/auth/register`)
* **Purpose:** Low-friction account access for saving drafts and managing published events.
* **Component Inventory:**
  * One-tap Social Login (Google Sign-In).
  * Mobile Phone OTP Login (Bangladesh & Global SMS).
  * Email + Magic Link passwordless login.
* **Interactions:** Instant inline validation, 60-second OTP countdown timer with auto-resend.

#### A6. User Management Dashboard (`/dashboard`)
* **Purpose:** Centralized command center where hosts view all created events, draft statuses, and analytics.
* **Component Inventory:**
  * `Event Cards Grid`: Active events, Drafts, and Past events.
  * `Quick Stats Bar`: Total Guests Invited, Total Confirmed RSVPs, Total Unique Views.
  * `Action Menu`: Edit in Studio, View Live Page, Share Link & QR, Download RSVP CSV, Duplicate Event, Delete.

---

### Interface Suite B: The Creation Studio (`/studio/{event_id}`)

The Studio is UTSOB’s crown jewel—engineered specifically to solve the mobile customizer problem without fragile drag-and-drop canvas bugs.

```
┌────────────────────────────────────────────────────────────────────────┐
│                        UTSOB CREATION STUDIO                           │
├────────────────────────────────────────┬───────────────────────────────┤
│ LEFT: FORM-BASED STEPPER EDITOR        │ RIGHT: REAL-TIME DEVICE VIEW  │
│                                        │                               │
│ [1. Basics] [2. Dates] [3. Venues]     │ ┌───────────────────────────┐ │
│ [4. Photos] [5. Music] [6. Settings]   │ │                           │ │
│                                        │ │   LIVE PREVIEW IFRAME     │ │
│ Event Title: [ Farah's 1st Birthday  ] │ │                           │ │
│ Honoree:     [ Farah Jahan           ] │ │   • Synchronized via      │ │
│ Language:    (•) English  ( ) বাংলা    │ │     postMessage           │ │
│                                        │ │   • Real-time font &      │ │
│ Primary Date:[ 2026-12-15 17:00      ] │ │     color application     │ │
│ Venue Name:  [ The Glasshouse Hall   ] │ │   • Interactive Envelope  │ │
│                                        │ │                           │ │
│ Upload Photos: [ [+] Add Photo ]       │ │                           │ │
│ Selected: baby1.webp, baby2.webp       │ └───────────────────────────┘ │
│                                        │ [📱 Mobile] [💻 Desktop]       │
├────────────────────────────────────────┴───────────────────────────────┤
│ BOTTOM BAR: [Status: Draft Saved]      [Save Draft]  [Review & Publish]│
└────────────────────────────────────────────────────────────────────────┘
```

#### Detailed Studio Sections:

1. **Step 1: Basic Information & Language Selection:**
   * Event Title, Honoree Names, Host Family Names.
   * Language Mode: English Only, Bengali Only, or Dual-Language Bilingual Toggle.
   * Event Sub-headline / Welcome invitation text.
2. **Step 2: Dates & Multi-Event Itinerary:**
   * Primary Ceremony Date & Time picker.
   * Sub-Event Repeater: "Add Another Event" (*Gaye Holud*, *Mehendi*, *Reception*).
   * Per sub-event fields: Sub-event title, Date/Time, Venue, Description, Dress Code tag.
3. **Step 3: Venues & Navigation Links:**
   * Venue Name, Physical Street Address, City.
   * Google Maps Pin search / custom URL input.
   * Special parking or landmark instructions.
4. **Step 4: Image Management & Story Timeline:**
   * Multi-file uploader with drag-and-drop.
   * In-browser thumbnail viewer with drag-to-reorder cards.
   * Client-side crop tool: Circular avatar crop or 16:9 hero photo crop.
   * Optional Story timeline: Year / Milestone title + caption per photo.
5. **Step 5: Theming, Typography & Music:**
   * Color Palette selector (5 curated presets + custom hex picker with contrast warning).
   * Typography selector (4 curated dual-script pairings).
   * Ambient Audio selector: Built-in library (Shehnai, Romantic Strings, Lo-Fi, Acoustic) with instant audio preview play button, or custom MP3 file upload ($\le 5\text{MB}$).
6. **Step 6: Guest Interaction & RSVP Configuration:**
   * RSVP toggle (Enable/Disable).
   * RSVP Deadline date picker.
   * Maximum allowed plus-ones per response (1–5).
   * Custom questions (Meal choice, dietary needs).
   * Guestbook Wall toggle (Public / Private).
   * Gift Fund / Digital Salami toggle (bKash/Nagad/Cards).
7. **Step 7: Review, Publish & Share Modal:**
   * Automated Pre-flight Validation Checklist.
   * Custom Slug picker (`utsob.me/e/your-name`).
   * One-click checkout & instant URL activation.

---

### Interface Suite C: The Recipient Experience (`/e/{slug}`)

The Recipient Experience is the public face of the platform—optimized for sub-1.5s mobile loading, emotional delight, and smooth interaction.

#### Section Architecture:

```
┌────────────────────────────────────────────────────────┐
│ 1. TACTILE ENVELOPE / GATEFOLD REVEAL SCREEN          │
│    • Realistic paper texture with wax monogram seal    │
│    • Pulsating "Tap to Open / খুলুন" prompt             │
│    • Touch unlocks Web Audio & triggers smooth unfold  │
├────────────────────────────────────────────────────────┤
│ 2. HERO HEADER SECTION                                 │
│    • Floating audio toggle (Mute / Unmute disc)       │
│    • Language Switcher (EN | বাংলা)                   │
│    • Monogram / Floral crest                           │
│    • Formal Invitation Announcement                    │
│    • Honoree Names in grand display serif              │
│    • Primary Event Date & Day                          │
├────────────────────────────────────────────────────────┤
│ 3. LIVE COUNTDOWN CLOCK                                │
│    • Elegant glassmorphic countdown cards              │
│    • Days | Hours | Minutes | Seconds                  │
├────────────────────────────────────────────────────────┤
│ 4. STORY / MEMORY CAROUSEL                             │
│    • Touch-swipe photo gallery with captions           │
│    • Then-and-Now comparison or milestones             │
├────────────────────────────────────────────────────────┤
│ 5. MULTI-EVENT ITINERARY (Vertical Timeline)           │
│    • Sub-Event 1 (e.g., Gaye Holud: Dec 12, 6:00 PM)   │
│    • Sub-Event 2 (e.g., Wedding/Biye: Dec 14, 7:00 PM) │
│    • Sub-Event 3 (e.g., Reception: Dec 16, 8:00 PM)    │
│    • Venue details & Dress Code tags                   │
├────────────────────────────────────────────────────────┤
│ 6. VENUE LOCATOR & CALENDAR SYNC                       │
│    • Interactive map preview snapshot                  │
│    • [📍 Open in Google Maps]                          │
│    • [📅 Add to Google / Apple Calendar (.ics)]        │
├────────────────────────────────────────────────────────┤
│ 7. INTERACTIVE RSVP CARD                               │
│    • Attending / Declining radio cards                 │
│    • Guest Name, Phone/Email, Headcount                │
│    • Dietary selection & Personal note                 │
│    • [ Confirm RSVP ] with celebratory confetti burst  │
├────────────────────────────────────────────────────────┤
│ 8. GUESTBOOK & WISHES STREAM                           │
│    • Heartfelt messages from friends & family          │
│    • [ Leave a Blessing / শুভেচ্ছা জানান ]              │
├────────────────────────────────────────────────────────┤
│ 9. RECIPIENT FOOTER                                    │
│    • Subtle "Crafted with UTSOB — Create Yours"        │
└────────────────────────────────────────────────────────┘
```

---

### Interface Suite D: Administration Control Plane (`/admin`)

The internal back-office suite provides superadmins with end-to-end governance:

1. **Executive Dashboard (`/admin/dashboard`):**
   * High-level telemetry: Total Users, Total Published Events, Monthly Recurring / Pass Revenue, Active Traffic.
   * Real-time transaction chart (SSLCommerz & Stripe volume).
   * Server health indicators (CPU, disk storage, Redis cache hit ratio).
2. **Template Management (`/admin/templates`):**
   * CRUD interface for templates: Create new template, edit JSON schema, upload preview mockups, activate/retire versions.
   * Category and tag associations.
3. **Category Management (`/admin/categories`):**
   * Manage categories, slug routes, display orders, and localized Bengali translations.
4. **User & Creator Management (`/admin/users`):**
   * User directory, search by email/phone, view created events, ban/suspend malicious actors.
5. **Published Content Moderation (`/admin/events`):**
   * Real-time feed of newly published events.
   * Automated flagged content queue (flagged for profanity, copyright complaints, or phishing terms).
   * Single-click suspend / unpublish with email notification to creator.
6. **Finance & Payment Ledger (`/admin/payments`):**
   * Detailed transaction log with gateway transaction IDs, payment method (bKash, Nagad, Card), fee deductions, and refund triggers.
7. **System Configuration (`/admin/settings`):**
   * Gateway API credentials (bKash, SSLCommerz, Stripe, Twilio SMS).
   * Storage driver configuration (Local, AWS S3, Cloudflare R2).
   * Cache purging tools (Clear Redis template cache).

---

*This concludes Phase 4. The complete design systems and interface blueprints established here provide the UI contracts for Phase 5: Template Engine & Schema.*
