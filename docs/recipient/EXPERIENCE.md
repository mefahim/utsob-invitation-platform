# UTSOB (উৎসব) — Recipient Experience, RSVP & Guestbook Engine

## 1. Overview & Core Philosophy
The recipient experience is the emotional heart of UTSOB. When an invited guest clicks an invitation link (`/e/{slug}`), they are not greeted with a standard static webpage or sterile form. Instead, they experience a tactile, culturally resonant digital celebration designed with luxury stationery craftsmanship and mobile-first fluidity.

Key pillars of the recipient experience:
1. **Tactile 3D Origami Envelope Reveal:** An authentic digital wax seal click unfolds the envelope in 60fps 3D perspective.
2. **Frictionless Web Audio Auto-Unlock:** Background celebratory music seamlessly starts on the first physical touch without violating browser autoplay policies.
3. **Smart RSVP Deduplication:** Guarantees host catering accuracy by updating existing responses instead of creating duplicate records when a guest submits again with the same phone or email.
4. **Digital Guestbook Wall:** A communal stream where friends and family leave heartfelt blessings.
5. **One-Tap Calendar & Map Integration:** Native sync with Google Calendar, Apple Calendar (.ics), and Google/Apple Maps.

---

## 2. Architecture & Interactive Flow

```
+-----------------------------------------------------------------------------------+
|                         GUEST VISITS INVITATION (/e/{slug})                       |
+----------------------------------------+------------------------------------------+
                                         |
                                         v
                         +-------------------------------+
                         |   3D Origami Envelope Reveal  |
                         | - CSS 3D Perspective (1200px) |
                         | - Gold Rimmed 'উ' Wax Seal    |
                         | - Pulsing Invitation Hint     |
                         +---------------+---------------+
                                         |
                       [Guest Taps Wax Seal to Unfold]
                                         |
        +--------------------------------+--------------------------------+
        |                                                                 |
        v                                                                 v
+-------------------------------+                         +-------------------------------+
|    UtsobAudioManager Unlock   |                         |  3D Flap Rotates & Unfolds    |
| - HTML5 Web Audio init        |                         | - Flap rotates -180deg in 3D  |
| - Plays ambient soundtrack    |                         | - Invitation letter emerges   |
| - Floating audio controller   |                         | - Content sections revealed   |
+-------------------------------+                         +---------------+---------------+
                                                                          |
                                                                          v
     ===================================================================================
                               INTERACTIVE CELEBRATION SECTIONS
     ===================================================================================
     ├── Hero Header (Honorees, Date, Venue, Quote)
     ├── Live Countdown Clock (Days/দিন, Hours/ঘণ্টা, Mins/মিনিট, Secs/সেকেন্ড)
     ├── Multi-Itinerary Rituals (Reception, Holud, Walima, Ceremony)
     ├── Interactive RSVP Form (Joyfully Accepts / Regretfully Declines, Headcount)
     │     └── E.164 Contact Normalizer & Database Row-Level Lock Deduplication
     │     └── Native Confetti Canvas Particle Celebration
     ├── Digital Guestbook Wall (Real-Time Blessings Stream & Submission Form)
     ├── Venue Map Navigator (Google / Apple Maps Native Navigation)
     └── One-Tap Calendar Sync (.ics Download & Google Calendar URL)
```

---

## 3. Detailed Component Specifications

### A. 3D Origami Envelope Reveal (`envelope-reveal.blade.php`)
- **Visual Design:** Constructed with 3D perspective (`perspective: 1200px`), deep luxury garnet/navy gradients (`var(--utsob-color-primary)`), diagonal origami fold lines, and a central gold-rimmed wax seal with 'উ' monogram.
- **Physical Unfolding Animation:**
  - On wax seal click, the wax crest undergoes a 3D fracturing pop (`scale-125 rotate-12 opacity-0`).
  - The top flap rotates upward in 3D (`transform: rotateX(180deg)` with `transform-origin: top`).
  - Unfolding banner smoothly transitions the guest into the main invitation canvas.
- **Accessibility:** Includes a high-contrast "Skip to Invitation / সরাসরি আমন্ত্রণে যান" link for screen readers and users with reduced motion preferences.

### B. Safe Web Audio Manager (`UtsobAudioManager.js`)
- **Autoplay Policy Compliance:** Web browsers (iOS Safari, Android Chrome) block programmatic audio playback without prior physical user interaction. `UtsobAudioManager` leverages the physical envelope click/touch gesture to safely call `Audio.play()`.
- **Error Handling:** Autoplay policy rejections are caught gracefully with `catch()`, guaranteeing zero console exceptions or broken UI states.
- **Floating Audio Controller:** Renders a floating pill at the top-right of the invitation with animated gold sound waves and play/pause controls.

### C. Live Dual-Script Countdown Clock (`countdown-clock.blade.php`)
- **Precision:** Reactive ticker calculates remaining days, hours, minutes, and seconds every 1000ms.
- **Dual-Script Typographic Badges:** Displays bilingual labels:
  - Days / দিন
  - Hours / ঘণ্টা
  - Mins / মিনিট
  - Secs / সেকেন্ড

### D. RSVP Deduplication & Headcount Protection (`RsvpController.php`)
- **Phone Normalization (E.164 Standard):**
  - All non-digits stripped.
  - Bangladesh formats (`01712345678`, `01712-345 678`, `8801712345678`) normalized to `+8801712345678`.
  - Stored in `rsvps.normalized_phone`.
- **Database Transaction & Row-Level Locking:**
  ```php
  $existing = Rsvp::where('event_id', $event->id)
      ->where(function ($query) use ($normalizedPhone, $normalizedEmail) {
          if ($normalizedPhone) $query->where('normalized_phone', $normalizedPhone);
          if ($normalizedEmail) $query->orWhere('normalized_email', $normalizedEmail);
      })
      ->lockForUpdate()
      ->first();
  ```
- **Update vs. Insert:** If a guest resubmits with updated attendance or party size, the existing record is updated in place (`is_update => true`). This prevents duplicate entries from inflating host catering estimates.
- **Honeypot Bot Defense:** Rejects spam submissions containing values in the hidden `hp_guest_val` field.
- **Automated Wish Mirroring:** Heartfelt wishes submitted via the RSVP form automatically post to the celebration guestbook wall.
- **Confetti Particle Animation:** Native HTML5 canvas confetti bursts across the screen upon positive attendance confirmation.

### E. Digital Guestbook Wall (`GuestbookController.php`)
- **Submission:** Allows guests to post blessings and memories via `POST /e/{slug}/guestbook`.
- **Sanitization:** All inputs pass through `strip_tags()` to eliminate XSS vectors.
- **Live Stream:** Real-time wish stream with author name, relative timestamp, and luxury gold styling.

### F. Venue Map Navigator & Calendar Sync (`CalendarController.php`)
- **One-Tap Map Button:** Generates direct Google/Apple Maps search links for one-tap navigation.
- **iCalendar (.ics) Generation:** Standard RFC 5545 iCalendar format containing UTC timestamps, formatted location, summary, and public URL.
- **Google Calendar URL Generator:** Pre-fills event title, start/end dates, location, and celebration link.

---

## 4. Test Coverage & Verification
Phase H is verified by 15 dedicated automated feature tests with 100% pass rate:
- `tests/Feature/Recipient/RsvpSubmissionTest.php` (7 tests):
  - Attending submission with headcount.
  - Declined submission with zero headcount.
  - Phone normalization to E.164 format.
  - Requirement of either phone or email.
  - Deduplication: updates existing record without inflating headcount.
  - RSVP wish auto-creates guestbook entry.
  - Honeypot bot protection.
- `tests/Feature/Recipient/GuestbookTest.php` (4 tests):
  - Message submission to celebration wall.
  - HTML tag sanitization & XSS prevention.
  - Honeypot spam rejection.
  - Retrieval of approved guestbook entries.
- `tests/Feature/Recipient/CalendarSyncTest.php` (2 tests):
  - `.ics` file generation with standard MIME and headers.
  - Google Calendar web redirect generator.
- `tests/Feature/Recipient/RecipientExperienceViewTest.php` (2 tests):
  - Full interactive microsite rendering with envelope, countdown, RSVP, and guestbook.
  - Audio manager initialization and floating widget rendering.
