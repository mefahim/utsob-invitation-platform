# Comprehensive User Journeys & Functional Specifications: UTSOB

**Platform Name:** **UTSOB** (উৎসব)  
**Document:** `docs/product/USER_JOURNEYS.md`  
**Status:** Completed & Verified  
**Date:** 2026-11-27  
**Author:** Lead UX Architect & Technical Systems Analyst  

---

## 1. System Architecture & Dual-Actor Overview

The UTSOB interaction model is structured around two distinct actors:
1. **The Host (Creator):** Discovers, personalizes, finances, publishes, distributes, and monitors the event microsite.
2. **The Recipient (Guest):** Opens the shared link, experiences the animated multi-sensory reveal, consumes event details, and submits interactions (RSVP, calendar sync, guestbook wish, digital gift).

```
                      ┌─────────────────────────────────────────┐
                      │              UTSOB PLATFORM             │
                      └────────────────────┬────────────────────┘
                                           │
                ┌──────────────────────────┴──────────────────────────┐
                ▼                                                     ▼
     ┌──────────────────────┐                              ┌──────────────────────┐
     │     HOST JOURNEY     │                              │  RECIPIENT JOURNEY   │
     ├──────────────────────┤                              ├──────────────────────┤
     │ 1. Discovery         │                              │ 1. Receive Link (WA) │
     │ 2. Category Browse   │                              │ 2. Unfurl OG Card    │
     │ 3. Template Explore  │                              │ 3. Tap to Open Reveal│
     │ 4. Interactive Demo  │                              │ 4. Ambient Audio On  │
     │ 5. Select & Studio   │                              │ 5. Consume Timeline  │
     │ 6. Content & Text    │                              │ 6. Map & Calendar    │
     │ 7. Photo Upload      │                              │ 7. RSVP Submission   │
     │ 8. Color/Music Theme │                              │ 8. Guestbook Wish    │
     │ 9. Device Preview    │                              │ 9. Digital Salami    │
     │ 10. Auto-Save Draft  │                              └──────────────────────┘
     │ 11. Publish/Checkout │
     │ 12. Receive Slug URL │
     │ 13. WhatsApp Share   │
     │ 14. RSVP Analytics   │
     └──────────────────────┘
```

---

## 2. Exhaustive Host (Creator) Journey

### Step 1: Discovery
* **Channels:** Viral referral via recipient footer ("Made with UTSOB — Create Yours"), Instagram/TikTok organic video reels showcasing animated mobile invites, Google Search ("Bengali wedding digital invitation", "Online birthday card with bKash").
* **Landing Experience:** User arrives at the high-craft, editorial homepage (`utsob.me`). Immediate visual showcase: real interactive smartphone frame exhibiting an animated wedding invitation with ambient music preview toggle.
* **Call to Action:** "Explore Templates" (No signup required to start designing).

### Step 2: Category Browsing
* **Interaction:** User selects occasion filter tabs (Wedding, 1st Birthday, Milestone Birthday, Anniversary, Eid, Puja, Reunion, Romantic, Corporate).
* **State Behavior:** Filter changes execute without full page reload via URL query parameter updates (`?category=wedding`), maintaining browser back/forward history.

### Step 3: Template Exploration
* **Visual Presentation:** Responsive 2-column (mobile) or 3-column (desktop) masonry grid showing high-resolution template mockups.
* **Card Badges:** "Free", "Premium", "Multi-Event", "Bilingual Bengali/English".
* **Hover / Tap Action:** Quick Peek modal showing theme color swatches and key highlights.

### Step 4: Live Interactive Preview
* **Preview Shell:** Dedicated full-screen modal or isolated viewport simulating real device rendering (iPhone 15 Pro frame / Desktop viewport toggle).
* **Interactive Fidelity:** The user can interact with the demo envelope opening, test the countdown clock, scroll through photo galleries, and test the music player before committing.
* **CTA:** "Personalize This Design".

### Step 5: Template Selection & Account Handshake
* **Frictionless Entry:** If the user is unauthenticated, clicking "Personalize This Design" launches an immediate guest studio session stored in `localStorage` + session cache.
* **Social Authentication:** One-tap Google Login or Mobile OTP (via SMS) is prompted only when the user chooses to "Save Draft" or "Publish", ensuring zero drop-off during the creative discovery phase.

### Step 6: Customizing Text & Personal Information
* **Mobile-First Studio Layout:** A clean, bottom-anchored stepper navigation:
  * Tab 1: `Basic Details` (Event Title, Honoree Names, Host Family, Language Toggle).
  * Tab 2: `Dates & Itinerary` (Primary Date, Multi-event sub-schedules: *Holud*, *Biye*, *Reception*).
  * Tab 3: `Venues & Maps` (Venue Name, Detailed Address, Google Maps Pin / URL, Dress Code).
  * Tab 4: `Media & Story` (Photos, Love Story / Milestones, Video Link).
  * Tab 5: `Theming & Music` (Color Palette, Font Preset, Background Track).
  * Tab 6: `Guest Settings` (RSVP Deadline, Max Plus-Ones, Guestbook toggle, Gift Fund).
* **Bilingual Input:** Built-in Bangla phonetic keyboard toggle (or native Unicode input) with instant live typography rendering in Bengali fonts (Hind Siliguri, Noto Serif Bengali).

### Step 7: Photograph Upload & Client-Side Cropping
* **Workflow:** Host taps "Add Photo" -> Native camera or gallery opens -> File selected.
* **Client-Side Optimization:**
  * Interactive circular/rectangular crop viewport (using Canvas/HTML5 API).
  * Automatic browser-side compression converting 12MB raw photos to $\le 300\text{KB}$ WebP before upload.
  * Upload progress bar with retry capability on unstable mobile 4G.

### Step 8: Color Palette, Typography & Music Customization
* **Curated Color Themes:** Host selects from verified high-contrast palettes (e.g., "Royal Maroon & Gold", "Emerald & Champagne", "Pastel Rose & Cream", "Monochrome Slate").
* **Audio Selection:** Host previews and chooses from an integrated library of royalty-free ambient instrumental tracks (Classical Shehnai, Acoustic Piano, Lo-Fi Chill, Orchestral Strings) or uploads a custom MP3 ($\le 5\text{MB}$).

### Step 9: Live Dual-Device Preview
* **Dynamic Synchronized Engine:** Every keystroke and color change updates the adjacent/background live preview in real time (within 50ms) using postMessage / reactive state.
* **Breakpoints:** Instant toggle between Mobile Phone ($390\text{px}$) and Desktop ($1200\text{px}$) viewports.

### Step 10: Automatic Draft Saving
* **Persistence:** Studio automatically saves state to the backend database every 10 seconds of inactivity or immediately upon step transition.
* **Notification:** Non-intrusive status indicator: "Draft saved just now".

### Step 11: Publishing & Checkout
* **Validation Check:** Engine performs an automated pre-flight audit:
  * Are required fields filled? (Event Date, Venue, Host Name).
  * Are dates in the future?
  * Is custom slug available?
* **Pricing Tier Selection:**
  * Free Event Pass: Instant activation.
  * Celebration / Royal Nuptial Pass: Launches integrated payment sheet (bKash direct payment, Nagad, Visa/Mastercard via SSLCommerz, or Stripe).
* **Payment State Transition:** Webhook verifies transaction -> State transitions from `pending_payment` to `published` -> Instant confirmation SMS/Email.

### Step 12: Unique Sharing Link & QR Code Generation
* **Human-Readable Custom Slug:** Host can choose a clean slug (e.g., `utsob.me/e/tania-farhan`).
* **Asset Bundle:** The system automatically generates:
  * A high-resolution downloadable QR code (PNG & SVG) for physical printing.
  * A dynamic OpenGraph social preview image rendered via server-side graphics.

### Step 13: Multi-Platform Sharing
* **One-Tap WhatsApp Share:** Pre-formats the complete invitation message with emoji, host names, date, venue, and the direct link.
* **Direct Copy:** Quick copy buttons for Facebook Messenger, Instagram Bio, SMS, and Email.

### Step 14: Host Management Hub & Real-Time Interaction
* **Live Analytics Dashboard:**
  * Total link views (unique visitors vs. total opens).
  * RSVP Breakdown: Attending count, Declines, Pending, Total Adult/Child headcount.
  * Real-time notification feed whenever a guest submits an RSVP or leaves a guestbook wish.
  * Export to CSV button for catering and event planner coordination.

---

## 3. Exhaustive Recipient (Guest) Journey

### Step 1: Receiving the Link via Messaging App
* **Experience:** Guest receives a message on WhatsApp or Messenger. The app unfurls the dynamic OpenGraph card displaying the couple/honoree's photo, elegant typography, event title, and date.
* **Click Action:** Guest taps the link, which opens directly inside the in-app browser or native Safari/Chrome.

### Step 2: The Multi-Sensory "Tap to Open" Reveal
* **Initial State:** Screen displays an elegant, full-viewport digital envelope with a wax seal or embossed ribbon monogram bearing the host's initials.
* **Instructional Cue:** A subtle pulsating prompt: *"Tap to Open"* (or *"খুলুন"*).
* **The Interaction:** Guest taps the seal.
* **Simultaneous Execution:**
  1. The envelope flap smoothly animates open with 3D perspective fold;
  2. The custom invitation card slides upward gracefully;
  3. The browser audio context is unlocked by this physical touch, initiating ambient background music with a gentle 1.5-second volume fade-in.
  4. Subtle confetti or floral petal particles drift across the viewport.

### Step 3: Consuming Content & Interactive Modules
The guest scrolls through the editorial microsite:
1. **Hero Header:** Names, formal invitation statement, primary event date.
2. **Language Toggle:** Floating pill (`English` | `বাংলা`) allowing elders to switch to Bengali text instantly.
3. **Countdown Clock:** Live ticking days, hours, minutes until the main ceremony.
4. **Story / Milestones Gallery:** Touch-friendly swipeable carousel of photographs with captions.
5. **Multi-Event Itinerary:** Vertical timeline showing sub-events (e.g., *Gaye Holud*, *Biye*, *Bou Bhat*), each with its own timing, venue name, address, and dress code recommendations.
6. **Venue Map & Directions:** Embedded map card with an actionable button: "Open in Google Maps" (launches native navigation app directly).
7. **Add to Calendar:** One-tap button generating `.ics` download or Google Calendar link with event details pre-filled.

### Step 4: Submitting an RSVP
* **Form Accessibility:** Prominently positioned at the bottom or accessible via a sticky floating "RSVP" button.
* **Fields:**
  * Guest Full Name (Text, required).
  * Attendance Status (Radio: "Joyfully Accepts" / "Regretfully Declines").
  * Total Guests Attending (Dropdown: 1 to 5, based on host's plus-one settings).
  * Sub-Event Checkboxes (if host enabled multi-event RSVP: e.g., "Attending Holud", "Attending Reception").
  * Dietary / Special Requests (Optional textarea: "Vegetarian", "Halal", "Wheelchair access").
  * Personal Wish for the Host (Textarea, optional).
* **Submission Action:** Guest taps "Confirm RSVP".
* **Success State:** Micro-animation (check mark with confetti) + instant confirmation message: *"Thank you, Sarah! The hosts have been notified."*

### Step 5: Guestbook & Congratulatory Wall
* **Display:** If enabled by the host, guests can browse heartfelt notes left by other attendees.
* **Moderation:** Host can set guestbook to "Public" (instant display) or "Private / Host Review".

### Step 6: Digital Gifting / Salami (If Enabled)
* **Experience:** For weddings, Eid, or baby milestones, an optional "Blessing & Gift Fund" card is present.
* **Action:** Displays the host's verified bKash/Nagad merchant or personal send-money number (with one-tap copy button) or launches an online card payment gateway to contribute directly to the couple's honeymoon or education fund.

---

## 4. Lifecycle State Machine & System State Diagrams

An event instance traverses a strictly governed finite state machine:

```mermaid
stateDiagram-v2
    [*] --> Draft : Creator initiates customization
    Draft --> Draft : Auto-save changes / edits
    Draft --> Preview : Launches live device preview
    Preview --> Draft : Returns to studio editor
    Draft --> PendingPayment : Premium tier selected
    PendingPayment --> Published : Webhook confirms payment
    PendingPayment --> Draft : Payment cancelled / timed out
    Draft --> Published : Free tier selected
    Published --> Published : Host updates content / edits
    Published --> Expired : Reaches hosting duration limit (e.g. 90/365 days)
    Expired --> Archived : 30 days post-expiration
    Published --> Suspended : Admin flagged (TOS violation)
    Archived --> [*]
```

### State Definitions & Access Policies:

| State | Creator Permissions | Public Recipient Access | System Behaviors |
| :--- | :--- | :--- | :--- |
| **`Draft`** | Full read/write | Access Denied (`404` or secret preview token only) | Periodic auto-save active; unindexed by search engines. |
| **`PendingPayment`** | Read-only studio; checkout active | Access Denied (`404`) | Payment session locked for 30 minutes; reservation held. |
| **`Published`** | Full edit (updates reflect immediately); view analytics | Publicly accessible via `utsob.me/e/{slug}` | Caching active; RSVP accepting; OpenGraph card generated. |
| **`Expired`** | Read-only analytics; option to purchase renewal | Displays dignified memorial banner: *"This celebration has concluded."* | RSVPs closed; guestbook locked; media archived. |
| **`Suspended`** | Locked; support appeal link | Displays `451 Unavailable For Legal Reasons` | Removed from public routing; escalated to admin queue. |
| **`Archived`** | Download full data export (ZIP of photos + CSV) | Access Denied (`410 Gone`) | Images transitioned to cold storage; database records retained. |

---

## 5. Input Validation Rules & Technical Constraints

To guarantee system stability, prevent cross-site scripting (XSS), and ensure database integrity, every field adheres to strict validation schemas:

```
┌─────────────────────────┬──────────────┬───────────────┬──────────────────────────────────────────────┐
│ Field Name              │ Data Type    │ Size Limit    │ Strict Validation Rules                      │
├─────────────────────────┼──────────────┼───────────────┼──────────────────────────────────────────────┤
│ event_title             │ String       │ Max 100 chars │ Required, regex: ^[\p{L}\p{N}\s\-',.()]+$    │
│ honoree_names           │ String       │ Max 120 chars │ Required, supports Bengali & Latin Unicode   │
│ custom_slug             │ String       │ 4 - 50 chars  │ Required, regex: ^[a-z0-9]+(?:-[a-z0-9]+)*$  │
│                         │              │               │ Reserved slugs blocked (admin, api, app, etc)│
│ primary_date            │ DateTime     │ UTC ISO 8601  │ Required, must be >= current_date            │
│ multi_events.*.title    │ String       │ Max 60 chars  │ Required per sub-event                       │
│ multi_events.*.date     │ DateTime     │ UTC ISO 8601  │ Must be within 14 days of primary_date       │
│ venue_name              │ String       │ Max 120 chars │ Required                                     │
│ venue_address           │ String       │ Max 255 chars │ Required                                     │
│ google_maps_url         │ URL String   │ Max 500 chars │ Valid URL schema (http/https), optional      │
│ photos.*.file           │ Image File   │ Max 5MB raw   │ MIME: image/jpeg, image/png, image/webp      │
│ audio_track_url         │ URL String   │ Max 5MB       │ Valid audio/mpeg (MP3), optional             │
│ rsvp_deadline           │ Date         │ Date ISO      │ Must be <= primary_date                      │
│ rsvp_max_guests         │ Integer      │ Min 1, Max 10 │ Required if RSVP enabled                     │
│ guest_name (RSVP)       │ String       │ Max 80 chars  │ Required, sanitized against HTML/JS injection│
│ guest_phone (RSVP)      │ String       │ Max 20 chars  │ Regex: ^\+?[0-9\s\-]{8,20}$                  │
│ guest_wish (RSVP)       │ Text         │ Max 500 chars │ Sanitized plain text, profanity filter       │
└─────────────────────────┴──────────────┴───────────────┴──────────────────────────────────────────────┘
```

---

## 6. Comprehensive Edge Cases & Error Handling Flows

A resilient application anticipates failures at every intersection:

### Edge Case 1: Browser Audio Autoplay Strictly Blocked
* **Scenario:** The guest opens the link on iOS Safari low-power mode, which blocks programmatic audio even after a user touch.
* **System Handling:** The audio initialization code wraps `.play()` in a native Promise `.catch()` block. If playback is rejected, the UI does NOT crash or alert an error; instead, it gracefully keeps the floating music toggle icon in a paused state with a subtle tooltip: *"Tap to play music 🎵"*.

### Edge Case 2: Host Updates Date/Venue After RSVPs Are Already Submitted
* **Scenario:** Host alters the wedding date or venue location 2 weeks before the event, after 100 guests have already RSVPed.
* **System Handling:**
  1. System detects mutation of critical fields (`primary_date`, `venue_address`).
  2. Studio displays a confirmation dialog: *"You have modified critical event details. 104 guests have already RSVPed. Would you like UTSOB to send an automated update broadcast?"*
  3. A log entry is recorded in `event_audit_logs`.
  4. RSVP dashboard flags: *"Event details modified since last guest response."*

### Edge Case 3: Network Interruption During Image Upload
* **Scenario:** Creator is uploading five 4MB photos over a patchy 3G/4G cellular connection in transit, and the connection drops midway.
* **System Handling:**
  1. Image upload employs chunked uploads via Axios / Fetch API.
  2. When an upload fails, the UI displays a clear "Retry Upload" button on the affected thumbnail.
  3. The studio blocks the "Publish" button with a helpful message: *"Please resolve failed photo uploads before publishing."*

### Edge Case 4: Duplicate RSVP Submissions from the Same Guest
* **Scenario:** Guest submits an RSVP as "Attending", then later re-opens the link and submits "Not Attending" due to a schedule conflict.
* **System Handling:**
  * If the guest enters the same phone number or email address, the system prompts: *"We found an existing RSVP for Sarah Khan. Would you like to update your response?"*
  * Updating updates the existing record rather than inflating the headcount tally with duplicate records.

### Edge Case 5: Slug Collision / Race Condition
* **Scenario:** Two couples simultaneously attempt to claim the custom slug `tania-farhan`.
* **System Handling:**
  * Studio performs an asynchronous debounced check while typing (`/api/slugs/check?slug=tania-farhan`).
  * Database enforces a strict `UNIQUE` index constraint on `custom_slug`.
  * If a race condition occurs at checkout, database transaction rolls back safely, and the user is prompted: *"The slug 'tania-farhan' was just reserved. How about 'tania-farhan-2026'?"*

### Edge Case 6: Malicious Content or Abuse
* **Scenario:** A user attempts to publish defamatory, hateful, or phishing content using a public invitation template.
* **System Handling:**
  * Automated regex and keyword filters scan for suspicious phishing phrases ("enter bank password", "verify account").
  * Every public page includes a subtle, discreet footer link: *"Report this page"*.
  * Admin dashboard flags reported pages for instant single-click suspension.

---

*This concludes Phase 3. The user journey state models and validation logic established here form the operational backbone for Phase 4: Original UX/UI Architecture.*
