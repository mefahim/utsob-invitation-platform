# Exhaustive Feature Specification Inventory: UTSOB

**Platform Name:** **UTSOB** (উৎসব)  
**Document:** `docs/product/FEATURE_SPECIFICATION.md`  
**Status:** Completed & Verified  
**Date:** 2026-11-27  
**Author:** Lead Product Architect & Senior Business Systems Analyst  

---

## 1. Feature Inventory Overview

This document provides the definitive, production-grade specification for every functional component of UTSOB. Each entry is completely defined with inputs, validation rules, business logic, database relationships, error handling, and testable acceptance criteria.

```
┌────────────────────────────────────────────────────────────────────────┐
│                        UTSOB FEATURE INVENTORY                         │
├────────────────────────────┬───────────────────────────────────────────┤
│ Catalog & Discovery        │ FEAT-01: Category & Template Explorer     │
│                            │ FEAT-02: Interactive Device Sandbox       │
├────────────────────────────┼───────────────────────────────────────────┤
│ Creation Studio            │ FEAT-03: Mobile-First Form Stepper Studio │
│                            │ FEAT-04: Client-Side Image Crop & WebP    │
│                            │ FEAT-05: Ambient Audio Selector & Upl.    │
│                            │ FEAT-06: Multi-Event Itinerary Engine     │
│                            │ FEAT-07: Real-Time postMessage Preview    │
│                            │ FEAT-08: Slug Reservation & Checker       │
├────────────────────────────┼───────────────────────────────────────────┤
│ Recipient Experience       │ FEAT-09: Tactile Envelope Reveal Gesture  │
│                            │ FEAT-10: Dynamic OpenGraph Social Card    │
│                            │ FEAT-11: Interactive RSVP Submission      │
│                            │ FEAT-12: Digital Guestbook Wall           │
│                            │ FEAT-13: One-Tap Calendar Sync (.ics)     │
│                            │ FEAT-14: Venue Map Navigator              │
├────────────────────────────┼───────────────────────────────────────────┤
│ Monetization & Dashboard   │ FEAT-15: Multi-Gateway Payment Checkout   │
│                            │ FEAT-16: Host RSVP Management & CSV Export│
│                            │ FEAT-17: Superadmin Moderation & Suspend  │
└────────────────────────────┴───────────────────────────────────────────┘
```

---

## 2. Detailed Feature Specifications

### FEAT-01: Category & Template Explorer
* **Purpose:** Enables prospective hosts to filter, browse, and discover templates tailored to their specific event type.
* **User Type:** Public Guest / Prospective Creator.
* **Expected Behavior:** Fast, responsive masonry grid displaying template cards with hover preview, category tabs, and language tags.
* **Required Inputs:** `category_slug` (optional filter), `aesthetic_tag` (optional), `page` (pagination).
* **Validation Rules:** Category slug must exist in `categories` table.
* **Business Logic:** Active templates (`is_active = true`) are loaded with category relationships and cached in Redis for 1 hour.
* **Database Requirements:** Queries `templates` joined with `categories`.
* **Dependencies:** None.
* **Error States:** Invalid category slug falls back to "All Templates" with a toast notification.
* **Acceptance Criteria:**
  1. Selecting a category tab updates the grid within 100ms without full page reload.
  2. Each card clearly displays name, tier badge (Free / Celebration), and language support.
* **Classification:** **MVP Phase**.

---

### FEAT-02: Interactive Device Sandbox (Live Preview Modal)
* **Purpose:** Allows creators to test the actual animations, music playback, and layout of a template inside a simulated mobile or desktop shell before customizing.
* **User Type:** Prospective Creator.
* **Expected Behavior:** A modal overlay loads the template populated with rich sample data inside an iPhone 15 frame, with toggles for desktop fullscreen and audio play.
* **Required Inputs:** `template_id` (String).
* **Validation Rules:** `template_id` must match a valid registered template.
* **Business Logic:** Loads sample JSON payload (`default_content`) and passes it to the isolated preview renderer.
* **Database Requirements:** Reads `templates.manifest_schema` and `templates.default_theme`.
* **Dependencies:** FEAT-01.
* **Error States:** If template data is corrupted, displays a friendly "Preview unavailable" message with a close button.
* **Acceptance Criteria:**
  1. User can tap the simulated envelope to see it animate open.
  2. Audio sample plays and pauses on toggle.
* **Classification:** **MVP Phase**.

---

### FEAT-03: Mobile-First Form Stepper Studio
* **Purpose:** Guides creators through the step-by-step personalization of their event details on any mobile or desktop screen.
* **User Type:** Registered Creator.
* **Expected Behavior:** Tabbed bottom/side stepper: Basics -> Itinerary -> Venues -> Media -> Theming -> Settings. Changes trigger automatic background saving.
* **Required Inputs:** `event_title`, `honoree_names`, `primary_date`, `locale_config`.
* **Validation Rules:**
  * `event_title`: 3–100 characters.
  * `honoree_names`: 2–120 characters, Unicode supported.
  * `primary_date`: Valid future ISO 8601 timestamp.
* **Business Logic:** Debounced auto-save writes updated form state to `events.payload_data` every 8 seconds of inactivity.
* **Database Requirements:** Updates `events` table row.
* **Dependencies:** Auth system, Template Engine.
* **Error States:** Inline red border and explanatory text for empty or invalid fields.
* **Acceptance Criteria:**
  1. Creator can navigate back and forth across steps without losing typed data.
  2. Unsaved indicator transitions to "Draft saved" automatically.
* **Classification:** **MVP Phase**.

---

### FEAT-04: Client-Side Image Crop & WebP Converter
* **Purpose:** Minimizes network payload and ensures photos fit template frames perfectly by cropping and compressing in the browser before upload.
* **User Type:** Creator.
* **Expected Behavior:** User selects photo from camera roll -> Crop viewport opens -> User adjusts zoom/pan -> Taps "Apply" -> Image is compressed to WebP and uploaded.
* **Required Inputs:** File input (JPEG, PNG, HEIC, WebP), crop coordinates `[x, y, width, height]`.
* **Validation Rules:** File size $\le 15\text{MB}$ raw, output dimensions standard (e.g., 1200x800 for landscape, 800x800 for portraits). Output WebP file $\le 400\text{KB}$.
* **Business Logic:** HTML5 Canvas API extracts cropped pixels and calls `toBlob('image/webp', 0.85)`. Uploads via AJAX to `/api/media/upload`.
* **Database Requirements:** Inserts record into `media_assets` linked to `event_id`.
* **Dependencies:** Canvas API, Flysystem storage.
* **Error States:** Unsupported file type displays "Please select a JPG or PNG image". Network timeout offers "Retry".
* **Acceptance Criteria:**
  1. Raw 10MB mobile camera photo is reduced to under 350KB before upload.
  2. Thumbnail updates immediately in the studio without page refresh.
* **Classification:** **MVP Phase**.

---

### FEAT-05: Ambient Audio Selector & Custom MP3 Upload
* **Purpose:** Adds atmospheric emotional depth through background music.
* **User Type:** Creator.
* **Expected Behavior:** Creator can preview 6 curated royalty-free tracks (e.g., Shehnai, Acoustic Guitar, Lo-Fi, Romantic Strings) or upload a custom MP3.
* **Required Inputs:** `audio_selection_type` ('library' or 'custom'), `track_id` or `mp3_file`.
* **Validation Rules:** Custom file must be `audio/mpeg` or `audio/mp3`, size $\le 5\text{MB}$.
* **Business Logic:** Uploaded audio is stored in `media/audio/{event_id}/` and sanitized.
* **Database Requirements:** Stored in `events.payload_data->theme->audio`.
* **Dependencies:** Flysystem storage.
* **Error States:** Corrupted MP3 or non-audio file rejected with "Invalid audio format".
* **Acceptance Criteria:**
  1. Creator can audition library tracks with instant play/pause in the studio.
  2. Selected track URL is embedded into event JSON payload.
* **Classification:** **MVP Phase**.

---

### FEAT-06: Multi-Event Itinerary Engine
* **Purpose:** Accommodates cultural and multi-day celebrations by enabling distinct sub-events within a single invitation.
* **User Type:** Creator.
* **Expected Behavior:** Creator taps "+ Add Sub-Event", entering sub-event title (*Gaye Holud*, *Biye*, *Reception*), date, venue, dress code, and map link.
* **Required Inputs:** Array of sub-event objects (title, timestamp, venue_name, address, dress_code, map_url).
* **Validation Rules:** Maximum 5 sub-events per event. Sub-event date must be within 14 days of `primary_date`.
* **Business Logic:** Stored in `sections` where `type = 'multi_itinerary'`.
* **Database Requirements:** Part of `events.payload_data` JSON.
* **Dependencies:** None.
* **Error States:** Date conflicts or invalid URLs highlighted inline.
* **Acceptance Criteria:**
  1. Sub-events render chronologically on the published timeline.
  2. Each sub-event has its own independent map and calendar links.
* **Classification:** **MVP Phase**.

---

### FEAT-07: Real-Time postMessage Studio Preview
* **Purpose:** Provides immediate visual feedback as the creator types or adjusts colors without lag or full iframe reloads.
* **User Type:** Creator.
* **Expected Behavior:** An embedded iframe hosts the preview renderer. Whenever studio state changes, a `window.postMessage` transmits the diff, updating the DOM in under 30ms.
* **Required Inputs:** Full reactive payload state.
* **Validation Rules:** Messages verified via origin checking (`event.origin === window.location.origin`).
* **Business Logic:** JavaScript listener inside iframe merges state and updates CSS custom properties and text nodes.
* **Database Requirements:** None (client-side bridge).
* **Dependencies:** FEAT-03.
* **Error States:** If iframe fails to communicate, falls back to standard periodic reload.
* **Acceptance Criteria:**
  1. Changing a color theme swatch transforms the preview iframe instantly.
  2. Typing in the title input field updates the headline in the preview in real-time.
* **Classification:** **MVP Phase**.

---

### FEAT-08: Slug Reservation & Availability Checker
* **Purpose:** Gives each event a clean, human-readable public URL (e.g., `utsob.me/e/tania-farhan`).
* **User Type:** Creator.
* **Expected Behavior:** Creator inputs desired slug -> System debounces 400ms -> Displays green checkmark ("Available") or red warning ("Already taken, try tania-farhan-2026").
* **Required Inputs:** `slug` (String).
* **Validation Rules:** Regex: `^[a-z0-9]+(?:-[a-z0-9]+)*$`, length 4–50 characters. Must not match blacklist.
* **Business Logic:** Queries `events` table where `slug = :slug AND id != :current_event_id`.
* **Database Requirements:** Indexed `slug` column with `UNIQUE` constraint.
* **Dependencies:** API endpoint `/api/slugs/check`.
* **Error States:** Blacklisted word (e.g., `admin`) displays "This URL is reserved for system use."
* **Acceptance Criteria:**
  1. Real-time feedback provided within 300ms of typing.
  2. Slug uniqueness strictly enforced at database insert/update time.
* **Classification:** **MVP Phase**.

---

### FEAT-09: Tactile Envelope Reveal Interaction
* **Purpose:** Creates a memorable, tactile "unboxing" moment for recipients while safely unblocking mobile browser audio autoplay.
* **User Type:** Recipient (Guest).
* **Expected Behavior:** Recipient views realistic envelope with monogram wax seal. Tapping seal unfolds the flap, slides the invitation up, and begins background music with a gentle fade-in.
* **Required Inputs:** Touch/Click gesture on wax seal element.
* **Validation Rules:** None.
* **Business Logic:** Click event handler invokes `audioElement.play()`. If promise resolves, sets `volume = 0` and fades to `0.45` over 1.5s. CSS classes trigger 3D flap rotation and vertical translation.
* **Database Requirements:** None.
* **Dependencies:** Web Audio API, CSS 3D Transforms.
* **Error States:** If audio is rejected by browser power-saver, envelope unfolds normally and music disc shows paused state with a tap tooltip.
* **Acceptance Criteria:**
  1. Envelope unfolds smoothly at 60fps on modern mobile browsers.
  2. Audio starts without throwing unhandled console exceptions.
* **Classification:** **MVP Phase**.

---

### FEAT-10: Dynamic OpenGraph Social Card Generator
* **Purpose:** Ensures invitation links shared on WhatsApp, Messenger, and Facebook look stunning with customized preview cards.
* **User Type:** Recipient / Social Crawlers.
* **Expected Behavior:** When a crawler requests `utsob.me/e/{slug}`, the HTML `<head>` returns a pre-generated 1200x630 JPEG featuring couple photo, names, event title, and date.
* **Required Inputs:** Published event data, portrait photo.
* **Validation Rules:** Image dimensions strictly 1200x630px, file size $< 300\text{KB}$.
* **Business Logic:** On publish, an asynchronous queue job uses Intervention Image to compose the graphic and saves to `media/og/{slug}.jpg`.
* **Database Requirements:** Updates `events.og_image_url`.
* **Dependencies:** Intervention Image / GD library, Laravel Queue.
* **Error States:** If generation fails, falls back to the template’s default preview card.
* **Acceptance Criteria:**
  1. Pasting link into WhatsApp shows rich custom image, title, and description.
* **Classification:** **MVP Phase**.

---

### FEAT-11: Interactive RSVP Submission & Headcount Tracker
* **Purpose:** Enables guests to confirm attendance and allows hosts to manage guest counts accurately.
* **User Type:** Recipient (Guest).
* **Expected Behavior:** Guest enters name, phone, selects "Attending" / "Declined", chooses number of guests, checks sub-events attending, and submits. Success message and confetti display.
* **Required Inputs:** `guest_name` (string), `guest_phone` (string), `attendance_status` ('attending'|'declined'), `total_headcount` (integer 1-5), `sub_events_selected` (array).
* **Validation Rules:** Name required, phone must be valid digits (8–20 chars). Total headcount $\le$ host’s allowed max plus-ones.
* **Business Logic:** Inserts into `rsvps` table. If phone already exists for this event, updates existing record. Increments host’s confirmed headcount cache. Sends email/SMS alert to host if enabled.
* **Database Requirements:** Inserts into `rsvps`.
* **Dependencies:** Rate limiter (10 per min per IP).
* **Error States:** Validation failure highlights fields; network failure shows "Could not submit, please tap to retry."
* **Acceptance Criteria:**
  1. Guest receives instant visual confirmation.
  2. Host dashboard updates confirmed headcount immediately.
* **Classification:** **MVP Phase**.

---

### FEAT-12: Digital Guestbook Wall & Wishes
* **Purpose:** Allows guests to leave public or private blessings and congratulatory messages for the hosts.
* **User Type:** Recipient (Guest).
* **Expected Behavior:** Form with Author Name and Message. Submitted wishes appear in a scrollable card wall on the invitation page.
* **Required Inputs:** `author_name` (string, max 80 chars), `message` (text, max 500 chars).
* **Validation Rules:** Profanity filter applied; HTML tags stripped.
* **Business Logic:** If host enabled "Direct Publishing", status is `approved`. If "Moderation Required", status is `pending`.
* **Database Requirements:** Inserts into `guestbook_entries`.
* **Dependencies:** None.
* **Error States:** Empty message or spam pattern rejected with explanatory message.
* **Acceptance Criteria:**
  1. Clean, sanitized text displays in guestbook stream.
  2. Host can delete or hide unwanted messages from dashboard.
* **Classification:** **MVP Phase**.

---

### FEAT-13: One-Tap Calendar Sync (.ics & Google Calendar)
* **Purpose:** Prevents guests from forgetting event dates by adding details directly to their personal mobile calendar.
* **User Type:** Recipient (Guest).
* **Expected Behavior:** Guest taps "Add to Calendar" -> Dropdown offers "Google Calendar" (opens pre-filled browser link) and "Apple / Outlook (.ics)" (downloads `.ics` calendar file).
* **Required Inputs:** `event_id`.
* **Validation Rules:** None.
* **Business Logic:** Dynamically formats RFC 5545 iCalendar format containing UID, Summary, Location, Start UTC, End UTC, Description, and Link.
* **Database Requirements:** Reads `events` record.
* **Dependencies:** None.
* **Error States:** Missing venue or date falls back to primary event date.
* **Acceptance Criteria:**
  1. Opening `.ics` on iOS Safari launches Apple Calendar with all details pre-populated.
  2. Google Calendar web link opens pre-filled event creation view.
* **Classification:** **MVP Phase**.

---

### FEAT-14: Venue Map Navigator
* **Purpose:** Provides frictionless directions to the celebration venue.
* **User Type:** Recipient (Guest).
* **Expected Behavior:** Map card displays venue name and address with a prominent button: "Open in Google Maps". Tapping button opens Google Maps app with destination set.
* **Required Inputs:** `venue_name`, `venue_address`, `google_maps_url`.
* **Validation Rules:** Valid URL or address string.
* **Business Logic:** If custom Google Maps URL provided, links directly; otherwise generates `https://www.google.com/maps/search/?api=1&query={encoded_address}`.
* **Database Requirements:** Stored in `events.payload_data`.
* **Dependencies:** None.
* **Error States:** If address is empty, map button remains hidden.
* **Acceptance Criteria:**
  1. Tapping button on smartphone directly triggers native Google Maps or Apple Maps app.
* **Classification:** **MVP Phase**.

---

### FEAT-15: Multi-Gateway Payment Checkout
* **Purpose:** Securely processes purchases for Celebration and Royal Nuptial Event Passes.
* **User Type:** Creator.
* **Expected Behavior:** Creator selects pass -> Chooses bKash, Nagad, Card (SSLCommerz) or Stripe -> Completes payment -> Returned to success screen with published event link.
* **Required Inputs:** `event_id`, `tier`, `gateway_name`.
* **Validation Rules:** Event must be in `draft` or `pending_payment` state.
* **Business Logic:** Creates row in `payments` table with status `pending`. Redirects to payment gateway. On callback/webhook verification, sets payment `completed`, transitions event to `published`, and triggers invoice email.
* **Database Requirements:** Inserts/updates `payments`, updates `events.status`.
* **Dependencies:** Payment gateway SDKs / APIs.
* **Error States:** Payment failure or cancellation redirects back to checkout sheet with "Payment was not completed. Please try again."
* **Acceptance Criteria:**
  1. Successful payment automatically activates event without manual admin approval.
  2. Transaction ID and gateway response stored in audit logs.
* **Classification:** **MVP Phase**.

---

### FEAT-16: Host RSVP Management & CSV Export
* **Purpose:** Gives event hosts complete operational visibility over attendance and catering numbers.
* **User Type:** Creator.
* **Expected Behavior:** Dashboard displays summary metric cards (Total Confirmed, Declined, Total Headcount, Adult/Child breakdown) and searchable table of responses with "Export to CSV" button.
* **Required Inputs:** None.
* **Validation Rules:** Only accessible by the authenticated creator of the event.
* **Business Logic:** Queries `rsvps` for `event_id`. CSV generator exports guest name, phone, attendance status, headcount, dietary needs, and timestamp.
* **Database Requirements:** Queries `rsvps` table.
* **Dependencies:** Laravel authentication.
* **Error States:** Unauthorized user receives `403 Forbidden`.
* **Acceptance Criteria:**
  1. Real-time updates reflected when new guests submit RSVPs.
  2. CSV file downloads instantly with UTF-8 encoding.
* **Classification:** **MVP Phase**.

---

### FEAT-17: Superadmin Moderation & Content Suspension
* **Purpose:** Protects platform reputation and legal compliance by empowering administrators to inspect, moderate, and suspend abusive content.
* **User Type:** Superadmin.
* **Expected Behavior:** Admin can view feed of published events, search by title or slug, view reports, and click "Suspend Event" with a reason.
* **Required Inputs:** `event_id`, `action` ('suspend'|'restore'), `reason` (string).
* **Validation Rules:** Restricted to users where `role = 'superadmin'`.
* **Business Logic:** Sets `events.status = 'suspended'`. Purges cache. Public URL immediately displays legal notice instead of event content.
* **Database Requirements:** Updates `events.status`, inserts `audit_logs`.
* **Dependencies:** `EnsureSuperAdmin` middleware.
* **Error States:** Non-admin receives `403 Forbidden`.
* **Acceptance Criteria:**
  1. Suspended event immediately becomes inaccessible to the public.
  2. Creator receives notification explaining suspension reason.
* **Classification:** **MVP Phase**.

---

*This concludes Phase 7. The detailed specifications established here provide the concrete task breakdown for Phase 8: Development Roadmap.*
