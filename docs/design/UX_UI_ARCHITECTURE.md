# Comprehensive UX/UI Architecture & Original Design System: UTSOB

**Platform Name:** **UTSOB** (উৎসব) — Free Digital Invitation & Celebration Platform  
**Document:** `docs/design/UX_UI_ARCHITECTURE.md`  
**Status:** Pre-Implementation Validation (Revision 01.1) — Awaiting Owner Approval  
**Date:** 2026-11-27  
**Author:** Principal UX Architect & Design Systems Lead  

---

## 1. Design Philosophy & Original Aesthetic Principles

UTSOB rejects generic clip-art invitations and chaotic, flashing web templates in favor of a **Modern Editorial Craft** aesthetic. Inspired by high-end Scandinavian book design, Milanese exhibition typography, and the intricate warmth of South Asian celebratory motifs (such as hand-drawn alpana curves, mughal arches, and artisanal letterpress), UTSOB delivers a visual signature that feels timeless, dignified, and emotionally resonant.

### Core Design Principles:

1. **Editorial Restraint & Typography-First Hierarchy:**
   Typography is the primary emotional vehicle. Large, expressive serif headlines paired with crisp, functional geometric sans-serifs establish immediate dignity.
2. **Tactile Digital Skeuomorphism:**
   Digital elements mimic physical paper craft without kitsch—subtle cotton paper grain, delicate blind debossing shadows, foil-stamped gold accents, and fluid 3D origami envelope folds.
3. **Purposeful, 60fps Physics-Based Motion:**
   Animations guide attention, reveal hidden layers, and evoke the joy of opening a luxurious physical gift (utilizing Spring physics and smooth cubic-bezier timing).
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
│ COLOR PALETTES (Curated Celebration Themes)                            │
│ • Royal Heritage:    #4A1521 (Deep Garnet)   | #D4AF37 (Vintage Gold)  │
│ • Imperial Emerald:  #0E3B2F (Forest Green)  | #E2C997 (Champagne Gold)│
│ • Pastel Whimsy:     #FFF8F0 (Alabaster Warm)| #E07A5F (Terracotta)    │
│ • Midnight Noir:     #1A1A24 (Obsidian Slate)| #C5A059 (Platinum Gold) │
│ • Cotton Paper (BG): #FDFBF7 (Paper Base)    | #2A2A2A (Charcoal Body) │
├────────────────────────────────────────────────────────────────────────┤
│ ELEVATION & SHADOWS                                                    │
│ • Level 0: None                                                        │
│ • Level 1 (Card):    0 2px 8px -2px rgba(28,25,23,0.06)                │
│ • Level 2 (Envelope):0 12px 28px -6px rgba(28,25,23,0.12)              │
│ • Level 3 (Modal):   0 24px 48px -12px rgba(28,25,23,0.22)            │
└────────────────────────────────────────────────────────────────────────┘
```

---

## 3. Interface Suite Specifications

### Interface Suite A: Public Website & Discovery

#### A1. Editorial Homepage (`/`)
* **Purpose:** Educates visitors, showcases live interactive invitation demos, communicates emotional and cultural value, and encourages prospective creators to register.
* **Component Inventory:**
  * `Hero Section`: Headline ("Life’s Greatest Moments Deserve More Than a Text Message"), dual-CTA ("Explore Templates" & "Register for Creator Access"), and a real-time floating 3D phone mockup running an interactive invitation.
  * `Category Carousel`: Horizontal scrolling pill selectors (Weddings, 1st Birthdays, Anniversaries, Eid, Galas).
  * `Interactive Showcase Studio`: A live mini-customizer directly on the homepage letting users type names and test styles.
  * `Value Proposition Grid`: 4 cards highlighting (1) 100% Free & Ad-Free, (2) Dual-Language Bengali & English, (3) Safe Admin-Approved Community, (4) Instant WhatsApp Sharing.
  * `Curated Template Showcase`: 6 featured templates with live preview hover states.
  * `Footer`: Language toggle (`EN` | `বাংলা`), copyright, terms, privacy.

#### A2. Template Gallery (`/templates`, `/templates/{category}`)
* **Purpose:** Allows visitors and approved creators to filter, sort, and inspect templates.
* **Component Inventory:**
  * `Filter Toolbar`: Category tabs, Occasion multi-select dropdown, and Aesthetic style filters.
  * `Template Grid`: 2-column (mobile) or 3-column (desktop) responsive card grid showing mockups, template name, category tag, language badge (`বাংলা + EN`), and "Quick Peek" button.

#### A3. Live Template Preview Modal (`/templates/{slug}/preview`)
* **Purpose:** High-fidelity, device-accurate interactive sandbox simulating an iPhone 15 frame.
* **Component Inventory:** Device frame, interactive canvas (unfolding envelope, audio preview), color swatches, "Personalize This Design" CTA.

---

### Interface Suite B: Account Onboarding & Approval Screens

#### B1. User Registration Interface (`/register`)
* **Purpose:** Collects applicant identity credentials with bot-prevention defenses.
* **Component Inventory:**
  * Clean form: Full Name, Email, Mobile Phone, Password, Password Confirmation.
  * Hidden honeypot field (`hp_account_val`) and 3-second submission timing verification.
  * Notice box: *"UTSOB is an exclusive, free celebration platform. To maintain a spam-free environment, accounts are reviewed by our administration team prior to studio access."*
  * Submit button: *"Submit Application for Approval"*.

#### B2. Account Pending Approval Screen (`/approval-pending`)
* **Purpose:** Informs pending users of their review status and email verification requirement.
* **Component Inventory:**
  * Warm, reassuring illustration (an envelope being stamped with a wax seal).
  * Headline: *"Your Account Application is Under Review"*.
  * Email verification status badge: `Email: Verified` (Green) or `Email: Pending Verification — Check Inbox` (Amber).
  * Body text: *"Our administration team reviews every creator account to maintain high platform standards. You will receive an email notification as soon as your account is approved (typically within 12 hours)."*
  * Status badge: `Status: Pending Review` (Amber badge).
  * Action items: "Refresh Status" button and "Log Out" link.

#### B3. Account Rejected Screen (`/account-rejected`)
* **Purpose:** Displays rejection notice with administrative reason and support contact link.

#### B4. Account Suspended Screen (`/account-suspended`)
* **Purpose:** Informs suspended users that access has been revoked due to policy violations, displaying the reason and an appeal button. Session is terminated immediately upon status change.

---

### Interface Suite C: Approved User Dashboard (`/dashboard`)

Available strictly to users with `role = 'creator'` and `approval_status = 'approved'` (or administrative roles).

```
┌────────────────────────────────────────────────────────────────────────┐
│                        APPROVED USER DASHBOARD                         │
├────────────────────────────────────────────────────────────────────────┤
│ TOP NAV: [UTSOB Logo]    [Browse Templates] [Create +]    [User Avatar]│
├────────────────────────────────────────────────────────────────────────┤
│ WELCOME BANNER: "Welcome back, Farhan! You have 2 active celebrations."│
├───────────────────────────────────┬────────────────────────────────────┤
│ QUICK STATS:                      │ RECENT ACTIVITY:                   │
│ • Active Invitations: 2           │ • Sarah confirmed RSVP (Holud)     │
│ • Total Confirmed RSVPs: 142      │ • Rafiq left a wish in guestbook   │
│ • Total Page Views: 1,840         │ • Link shared 24 times on WhatsApp │
├───────────────────────────────────┴────────────────────────────────────┤
│ MY CELEBRATIONS (Cards Grid)                                           │
│ ┌───────────────────────────────┐ ┌──────────────────────────────────┐ │
│ │ Tania & Farhan's Royal Wedding│ │ Farah's 1st Birthday Party       │ │
│ │ Status: [PUBLISHED]           │ │ Status: [DRAFT]                  │ │
│ │ Date: Dec 18, 2026            │ │ Date: Jan 10, 2027               │ │
│ │ Headcount: 142 Confirmed      │ │ Progress: Step 3 of 6            │ │
│ │ [Edit in Studio] [View Page]  │ │ [Continue Editing] [Preview]     │ │
│ │ [Share Link & QR] [Export CSV]│ │ [Delete Draft]                   │ │
│ └───────────────────────────────┘ └──────────────────────────────────┘ │
└────────────────────────────────────────────────────────────────────────┘
```

#### Detailed User Dashboard Components:
1. **Personal Dashboard Overview:** Central command center displaying stats, recent RSVPs, and event cards.
2. **Individual Event Status Badges:**
   * `PUBLISHED` (Green): Live and accepting RSVPs.
   * `DRAFT` (Blue): Private and editable in studio.
   * `SUSPENDED` (Red): Suspended by admin for moderation. Creator sees explanation tooltip and appeal link, while other events remain live.
   * `EXPIRED` (Gray): Celebration concluded (archived).
3. **Browse Invitation Categories (`/categories`):** Browse by event types.
4. **Explore Templates (`/templates`):** View all templates with instant creation access.
5. **Create Invitation (`/studio/create`):** Initiates a fresh draft.
6. **Share Invitation Links:** Modal with WhatsApp trigger, copyable clean URL, and downloadable high-res QR code.
7. **View Invitation Analytics & RSVPs (`/dashboard/events/{id}/rsvps`):** Headcount counters, dietary preferences, and one-click "Export to CSV" with formula injection defense.
8. **Manage Account Settings (`/settings`):** Profile details, password update, notification preferences.

---

### Interface Suite D: The Creation Studio (`/studio/{event_id}`)

A structured, mobile-first form customizer with real-time synchronized device preview:

```
┌────────────────────────────────────────────────────────────────────────┐
│                        UTSOB CREATION STUDIO                           │
├────────────────────────────────────────┬───────────────────────────────┤
│ LEFT: FORM-BASED STEPPER EDITOR        │ RIGHT: REAL-TIME DEVICE VIEW  │
│                                        │                               │
│ [1. Basics] [2. Dates] [3. Venues]     │ ┌───────────────────────────┐ │
│ [4. Photos] [5. Music] [6. Settings]   │ │                           │ │
│                                        │ │   LIVE PREVIEW IFRAME     │ │
│ Event Title: [ Tania & Farhan Wedding] │ │                           │ │
│ Honoree:     [ Tania & Farhan        ] │ │   • Synchronized via      │ │
│ Language:    (•) Dual ( ) EN  ( ) বাংলা │ │     postMessage           │ │
│                                        │ │   • Real-time CSS tokens  │ │
│ Primary Date:[ 2026-12-18 19:00      ] │ │   • Interactive Envelope  │ │
│ Venue Name:  [ Radisson Grand Ballroom│ │                           │ │
│                                        │ └───────────────────────────┘ │
│ Upload Photos: [ [+] Add Photo ]       │ [📱 Mobile] [💻 Desktop]       │
├────────────────────────────────────────┴───────────────────────────────┤
│ BOTTOM BAR: [Status: Draft Saved]      [Save Draft]    [Publish Event] │
└────────────────────────────────────────────────────────────────────────┘
```

#### Detailed Stepper Sections:
* **Step 1: Basic Information:** Event Title, Honoree Names, Host Family, Language Mode (English, Bengali, or Dual-Language Toggle).
* **Step 2: Dates & Multi-Event Itinerary:** Primary Ceremony Date/Time. Multi-Event sub-schedule builder (*Holud*, *Biye*, *Reception*) with distinct dates, dress codes, and individual venues.
* **Step 3: Venues & Maps:** Venue Name, Physical Street Address, Google Maps link.
* **Step 4: Image Management:** Multi-photo uploader with in-browser Canvas crop & WebP converter (target 300KB–800KB).
* **Step 5: Theming & Music:** Curated color palettes, font pairings, ambient track selector or custom MP3 upload ($\le 5\text{MB}$).
* **Step 6: Guest Settings:** RSVP toggle, RSVP deadline date, maximum plus-ones (1–5), guestbook wall toggle.
* **Publishing Action:** 100% Free instant publishing without checkout forms or paywalls.

---

### Interface Suite E: Recipient Experience (`/e/{slug}`)

The public invitation page—accessible to all guests without registration or login:

```
┌────────────────────────────────────────────────────────┐
│ 1. TACTILE ENVELOPE REVEAL SCREEN                     │
│    • Realistic cotton paper texture with wax seal      │
│    • Pulsating "Tap to Open / খুলুন" prompt             │
│    • Touch safely unlocks Web Audio & triggers unfold  │
├────────────────────────────────────────────────────────┤
│ 2. HERO HEADER SECTION                                 │
│    • Floating audio toggle (Mute / Unmute disc)       │
│    • Language Switcher (EN | বাংলা)                   │
│    • Monogram / Floral crest                           │
│    • Formal Invitation Announcement & Honoree Names    │
│    • Primary Event Date & Day                          │
├────────────────────────────────────────────────────────┤
│ 3. LIVE COUNTDOWN CLOCK                                │
│    • Days | Hours | Minutes | Seconds                  │
├────────────────────────────────────────────────────────┤
│ 4. STORY / MEMORY CAROUSEL                             │
│    • Touch-swipe photo gallery with captions           │
├────────────────────────────────────────────────────────┤
│ 5. MULTI-EVENT ITINERARY (Vertical Timeline)           │
│    • Sub-Event 1 (Gaye Holud: Dec 16, 6:30 PM)         │
│    • Sub-Event 2 (Nikah / Biye: Dec 18, 7:00 PM)       │
│    • Sub-Event 3 (Reception: Dec 20, 7:30 PM)          │
│    • Venue details & Dress Code tags                   │
├────────────────────────────────────────────────────────┤
│ 6. VENUE LOCATOR & CALENDAR SYNC                       │
│    • [📍 Open in Google Maps]                          │
│    • [📅 Add to Google / Apple Calendar (.ics)]        │
├────────────────────────────────────────────────────────┤
│ 7. INTERACTIVE RSVP CARD                               │
│    • Attending / Declining radio cards                 │
│    • Guest Name, Phone/Email, Headcount                │
│    • Sub-event checkboxes & Dietary selection          │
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

### Interface Suite F: Administration Control Plane (`/admin`)

Available exclusively to users with `role IN ('superadmin', 'admin')` who have completed TOTP MFA authentication.

```
┌────────────────────────────────────────────────────────────────────────┐
│                        UTSOB ADMINISTRATION PLANE                      │
├────────────────────────────────────────────────────────────────────────┤
│ SIDEBAR:                                                               │
│ • [📊 Dashboard Overview]                                              │
│ • [⏳ Pending Registrations (4)]                                        │
│ • [👥 Approved Users (128)]                                            │
│ • [🚫 Rejected Users (12)]                                             │
│ • [⛔ Suspended Users (3)]                                              │
│ • [💌 Invitation Moderation]                                           │
│ • [🎨 Template Management]                                             │
│ • [📂 Category Management]                                             │
│ • [⚙️ Platform Settings]                                               │
│ • [📜 Audit Logs]                                                      │
├────────────────────────────────────────────────────────────────────────┤
│ MAIN CONTENT: PENDING REGISTRATION REQUESTS                            │
│ ┌────────────────────────────────────────────────────────────────────┐ │
│ │ Name          Email             Phone          Date         Action │ │
│ ├────────────────────────────────────────────────────────────────────┤ │
│ │ Tanvir Ahmed  tanvir@email.com  01711-223344   Today 10:14  [Review]│ │
│ │ Nabila Karim  nabila@email.com  01819-556677   Today 08:30  [Review]│ │
│ └────────────────────────────────────────────────────────────────────┘ │
│ REVIEW MODAL:                                                          │
│ User: Tanvir Ahmed (tanvir@email.com, Verified: YES, IP: 103.205.x.x)  │
│ Registered: 2026-11-27 10:14:02                                        │
│ [ Approve Account ]   [ Reject with Reason ]   [ Close ]               │
└────────────────────────────────────────────────────────────────────────┘
```

#### Detailed Administration Views:
1. **MFA Challenge Gate (`/admin/mfa`):** Admin enters 6-digit TOTP code from authenticator app before dashboard renders.
2. **Dashboard Overview (`/admin`):** KPI metric cards (Total Users, Pending Requests, Approved Users, Suspended Users, Published Events, Total RSVPs, System Health).
3. **Pending Registration Requests (`/admin/registrations/pending`):** Queue of applicants with email verification indicators, quick "Approve" button, and "Reject with Reason" modal.
4. **Approved Users Management (`/admin/users/approved`):** Searchable table of active creators, event counts, and "Suspend" action.
5. **Rejected Users Archive (`/admin/users/rejected`):** Archive of rejected applicants with recorded reason and "Re-evaluate" option.
6. **Suspended Users Archive (`/admin/users/suspended`):** Archive of suspended accounts with reason and single-click "Restore Account" action.
7. **Invitation Moderation (`/admin/events`):** Master feed of celebrations with single-click "Suspend Event" action (preserving creator account for other events).
8. **Template Management (`/admin/templates`):** CRUD interface for template manifests and preview mockups.
9. **Category Management (`/admin/categories`):** Manage celebration categories, display orders, and Bengali translations.
10. **Platform Settings (`/admin/settings`):** Platform name, registration open/closed toggle, notification emails, and cache clear trigger.
11. **Audit Logs (`/admin/audit-logs`):** Searchable, immutable record of every administrative action (timestamp, admin ID, action, target entity, IP address).

---

<div align="center">

### Current Milestone Status:
**Pre-Implementation Validation (Revision 01.1) — Awaiting Owner Approval**

*(Implementation has not been started. Awaiting explicit owner authorization before beginning Phase A).*

</div>
