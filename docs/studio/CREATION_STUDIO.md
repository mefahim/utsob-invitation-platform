# Invitation Creation Studio Architecture & UX Specification: UTSOB

**Platform Name:** **UTSOB** (উৎসব) — Free Digital Celebration & Invitation Platform  
**Document:** `docs/studio/CREATION_STUDIO.md`  
**Status:** Revision 01.2 Complete — Implemented & Verified  
**Date:** 2026-11-27  
**Author:** Principal Frontend Architect & Lead UX Engineer  

---

## 1. Architectural Philosophy: Mobile-First Form vs. Broken Canvas Drag-and-Drop

A fundamental flaw of legacy invitation platforms (such as Evite, Punchbowl, or generic DIY editors) is attempting to replicate desktop desktop-publishing canvas software (Canva, Photoshop) inside a mobile browser. On 390px mobile screens, touch-based dragging, multi-touch pinch-to-zoom, and floating text boxes inevitably suffer from pointer jitter, accidental element misalignment, and catastrophic layout breakage.

**UTSOB fundamentally rejects the freeform mobile canvas model.** Instead, UTSOB implements a **Form-Driven Mobile Web Studio with Live Synchronized Preview**:

```
┌────────────────────────────────────────────────────────────────────────┐
│                   CREATION STUDIO ORCHESTRATION PIPELINE               │
├────────────────────────────────────────────────────────────────────────┤
│ 1. CREATOR INPUT LAYER (Alpine.js State Machine)                       │
│    • 6-Step Stepper: Basics, Dates, Rituals, RSVP, Theme, Review       │
│    • Debounced Input Listeners (< 16ms reaction time)                  │
├────────────────────────────────────────────────────────────────────────┤
│ 2. BI-DIRECTIONAL postMessage SYNCHRONIZATION BRIDGE                   │
│    • Parent Window ──[UTSOB_STUDIO_UPDATE]──> Sandboxed Preview Iframe │
│    • Preview Iframe ──[UTSOB_STUDIO_ACK]────> Parent Latency Monitor   │
│    • CSS Variable Hot-Swapping & Targeted DOM updates (< 30ms SLA)     │
├────────────────────────────────────────────────────────────────────────┤
│ 3. PERSISTENCE & RESERVATION SUBSYSTEM                                 │
│    • Live Slug Validator: /api/slugs/check (blacklist & collision)     │
│    • Debounced Background Auto-Save (1500ms): /studio/{event}/autosave │
│    • MariaDB InnoDB Store: events.payload_data (JSON cast)             │
└────────────────────────────────────────────────────────────────────────┘
```

---

## 2. Multi-Step Stepper Specification

The creation experience is divided into 6 intuitive, focused stages:

### Step 1: Basic Event Details (মৌলিক তথ্য)
* **Event Title (English):** Standard celebration name (e.g. `Tahmid & Anika Wedding`).
* **Event Title (Bengali):** Optional localized title (e.g. `তাহমিদ ও অনিকার শুভ বিবাহ`) rendered in *Noto Serif Bengali*.
* **Honorees / Hosts:** Names of the bride, groom, host, or birthday honoree.
* **Custom URL Slug:** Creator-chosen URL slug (e.g. `utsob.me/e/tahmid-anika`). Live validated with debounced server feedback against reserved keywords and database collisions.
* **Blessings / Header Quote:** Cultural invitation blessing or welcoming quote.

### Step 2: Date, Time & Countdown (তারিখ ও সময়)
* **Primary Date:** The main celebratory date (`primary_date`).
* **Display Time:** User-friendly time string (e.g. `7:00 PM onwards`).
* **Main Venue:** Primary banquet hall, community center, or home address.
* **Live Countdown Clock:** Toggleable live ticking countdown timer targeting event start.

### Step 3: Multi-Ritual Sub-Events & Itinerary (অনুষ্ঠানসূচি)
* Traditional South Asian / Bengali celebrations span multiple days and ceremonies.
* Dynamic repeater allows adding arbitrary sub-events:
  * `Gaye Holud (গায়ে হলুদ)`
  * `Biye / Nikkah (বিয়ে / নিকাহ)`
  * `Walima / Reception (বৌভাত / রিসেপশন)`
  * `Sangeet / Mehendi (সংগীত ও মেহেদী)`
* Each sub-event records date, time, venue address, and cultural dress code (e.g. *Yellow & Marigold Festive*).

### Step 4: RSVP & Guestbook Management (আরএসভিপি ও গেস্টবুক)
* **RSVP Form:** Enable/disable guest attendance confirmations directly on the invitation. Configurable deadline date and party size limits (1 to 10 guests).
* **Guestbook Wall:** Enable/disable community wishing wall for heartfelt notes and blessings.

### Step 5: Theme & Palette Customization (থিম ও রং)
* Real-time color pickers targeting scoped CSS Custom Properties:
  * `--utsob-color-primary`: Rich brand hue (default Garnet `#4A1521`).
  * `--utsob-color-secondary`: Accent tone (default Gold `#D4AF37`).
  * `--utsob-color-background`: Paper background tone (default Ivory `#FFFDF9`).
  * `--utsob-color-text-main`: High-contrast body text (default Noir `#1A1A24`).
* *Reset to Template Default* action restores the designer-crafted default theme.

### Step 6: Review & Readiness (পর্যালোচনা)
* Read-only summary card of all entered data.
* Direct link preview and confirmation of auto-saved status.

---

## 3. Real-Time postMessage Bridge Protocol

To guarantee sub-30ms preview updates without triggering expensive full-page reloads:

1. **Parent Dispatch (`studio/editor.blade.php`):**
   ```javascript
   const message = {
       type: 'UTSOB_STUDIO_UPDATE',
       payload: {
           hero: { title, honorees, date, time, venue, quote },
           theme: { colors: themeColors }
       }
   };
   iframe.contentWindow.postMessage(message, '*');
   ```

2. **Iframe Receiver (`studio/preview-frame.blade.php`):**
   * Listens for `message` events matching `UTSOB_STUDIO_UPDATE`.
   * Hot-swaps CSS variables on `.utsob-theme-scope` in $< 1\text{ms}$.
   * Updates targeted DOM nodes (`[data-field="title"]`, `[data-field="honorees"]`, etc.) without reflowing the parent page.
   * Sends `UTSOB_STUDIO_ACK` with elapsed execution time back to the parent.

---

## 4. Debounced Auto-Save & Database Schema

* Changes to form fields set `saveStatus = 'dirty'`.
* A 1500ms debounce timer triggers a background `fetch` to `POST /studio/{event:slug}/autosave`.
* Payload is validated and written to `events.payload_data` in MariaDB.
* On successful save, `saveStatus` transitions to `saved` with an animated visual checkmark.

---

## 5. Automated Verification & Test Coverage

The Studio subsystem is covered by 18 targeted unit and feature tests:
* `tests/Unit/EventModelTest.php`: Model casts, relations, and unique slug generator.
* `tests/Feature/Studio/SlugAvailabilityTest.php`: Regex validation, reserved keyword rejection, and collision avoidance.
* `tests/Feature/Studio/StudioAccessTest.php`: Role & account approval authorization gates.
* `tests/Feature/Studio/StudioSaveTest.php`: Auto-save persistence and validation.
* `tests/Feature/Studio/StudioPreviewTest.php`: Preview iframe rendering and script injection.
