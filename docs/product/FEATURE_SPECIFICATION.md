# Exhaustive Feature Specification Inventory: UTSOB

**Platform Name:** **UTSOB** (উৎসব) — Free Digital Invitation & Celebration Platform  
**Document:** `docs/product/FEATURE_SPECIFICATION.md`  
**Status:** Revision 01.2 Complete — Awaiting Owner Approval  
**Date:** 2026-11-27  
**Author:** Lead Product Architect & Senior Systems Analyst  

---

## 1. Feature Inventory Matrix

```
┌────────────────────────────────────────────────────────────────────────┐
│                        UTSOB FEATURE INVENTORY                         │
├────────────────────────────┬───────────────────────────────────────────┤
│ Catalog & Discovery        │ FEAT-01: Category & Template Explorer     │
│                            │ FEAT-02: Interactive Device Sandbox       │
├────────────────────────────┼───────────────────────────────────────────┤
│ Identity & Governance      │ FEAT-03: User Registration & Approval Gate│
│                            │ FEAT-04: Admin Account Review & Actions   │
├────────────────────────────┼───────────────────────────────────────────┤
│ Creation Studio            │ FEAT-05: Mobile-First Form Stepper Studio │
│                            │ FEAT-06: Client-Side Image Crop & WebP    │
│                            │ FEAT-07: Ambient Audio Selector & Upl.    │
│                            │ FEAT-08: Multi-Event Itinerary Engine     │
│                            │ FEAT-09: Real-Time postMessage Preview    │
│                            │ FEAT-10: Slug Reservation & Checker       │
│                            │ FEAT-11: 100% Free Instant Publishing     │
├────────────────────────────┼───────────────────────────────────────────┤
│ Recipient Experience       │ FEAT-12: Tactile Envelope Reveal Gesture  │
│                            │ FEAT-13: Dynamic OpenGraph Social Card    │
│                            │ FEAT-14: Interactive RSVP Submission      │
│                            │ FEAT-15: Digital Guestbook Wall           │
│                            │ FEAT-16: One-Tap Calendar Sync (.ics)     │
│                            │ FEAT-17: Venue Map Navigator              │
│                            │ FEAT-18: Host RSVP Management & CSV Export│
│                            │ FEAT-19: Superadmin Content Moderation    │
└────────────────────────────┴───────────────────────────────────────────┘
```

---

## 2. Detailed Feature Specifications

### FEAT-01: Category & Template Explorer
* **Purpose:** Enables visitors and creators to filter, browse, and inspect celebration templates tailored to specific cultural and personal occasions.
* **User Type:** Public Visitor / Approved Creator.
* **Expected Behavior:** Responsive masonry grid displaying template cards with hover preview, category tabs, occasion badges, and language support tags.
* **Required Inputs:** `category_slug` (optional filter query), `page` (pagination).
* **Validation Rules:** Category slug must match `categories.slug`.
* **Business Logic:** Queries `templates` table where `is_active = TRUE`. Cached in MariaDB cache table for 1 hour.
* **Database Requirements:** Queries `templates` joined with `categories`.
* **Dependencies:** None.
* **Error States:** Invalid category slug defaults to "All Categories" with a toast notification.
* **Acceptance Criteria:**
  1. Category tab switch updates grid within 100ms without page reload.
  2. Each card displays template name, category tag, and language badge (`বাংলা + EN`).
* **Classification:** **MVP Phase**.

---

### FEAT-02: Interactive Device Sandbox (Live Preview Modal)
* **Purpose:** Allows visitors to test animations, music playback, and section layouts inside a simulated smartphone frame before registering.
* **User Type:** Public Visitor / Approved Creator.
* **Expected Behavior:** Modal overlay loads the template populated with rich sample data inside an iPhone 15 frame, with audio preview and desktop toggle.
* **Required Inputs:** `template_id` (String / Slug).
* **Validation Rules:** `template_id` must match a valid active template.
* **Business Logic:** Loads sample JSON payload (`templates.default_theme`) and mounts preview renderer.
* **Database Requirements:** Reads `templates` row.
* **Dependencies:** FEAT-01.
* **Error States:** Corrupted template data renders polite fallback notice with close button.
* **Acceptance Criteria:**
  1. User can tap the simulated wax seal to see the envelope unfold.
  2. Audio sample plays and pauses on toggle.
* **Classification:** **MVP Phase**.

---

### FEAT-03: User Registration & Pending Approval Gate
* **Purpose:** Allows prospective hosts to register while preventing automated bot accounts and platform abuse through an administrative approval barrier.
* **User Type:** Prospective Creator (Visitor).
* **Expected Behavior:** User submits registration form -> Honeypot verified empty -> Submission timer $\ge 3\text{s}$ -> Account inserted with `role = 'creator'`, `approval_status = 'pending'`, `email_verified_at = NULL` -> Signed verification email dispatched -> User redirected to `/approval-pending`.
* **Required Inputs:** `name` (string), `email` (string), `phone` (optional string), `password` (string), `hp_account_val` (honeypot).
* **Validation Rules:**
  * `name`: 2–120 characters.
  * `email`: Valid email format, unique in `users` table.
  * `password`: Minimum 8 characters.
  * `hp_account_val`: Must be empty (supplementary honeypot control).
  * Submission timing: Form submit timestamp $\ge 3.0\text{s}$ after render (supplementary timer control).
* **Business Logic:** Creates record in `users`. Dispatches signed verification email via Hostinger SMTP. Dispatches notification to administrators. Logs action in append-only `audit_logs`. If IP exceeds 3 attempts in 10 minutes or triggers honeypot, escalates to Cloudflare Turnstile CAPTCHA.
* **Database Requirements:** Inserts into `users` and `audit_logs`.
* **Dependencies:** Laravel Auth, Hostinger SMTP, Rate Limiter (`throttle:5,60`).
* **Error States:** Duplicate email displays "Email is already registered. Please log in."
* **Acceptance Criteria:**
  1. Registered user cannot access `/studio` or any creation endpoints.
  2. User is redirected to `/approval-pending` with an explanatory message.
* **Classification:** **MVP Phase**.

---

### FEAT-04: Admin Account Review & Approval Actions
* **Purpose:** Empowers Super Admins and Admins to review registration requests and approve, reject, or suspend user accounts with multi-factor authentication protection.
* **User Type:** Super Admin / Admin (Requires TOTP MFA).
* **Expected Behavior:** Admin views pending registration queue -> Clicks user details -> Can click "Approve" (activates account immediately), "Reject" (with reason), or "Suspend" (for policy violations).
* **Required Inputs:** `user_id` (bigint), `action` ('approve'|'reject'|'suspend'), `reason` (string, required for reject/suspend).
* **Validation Rules:** Admin must complete TOTP MFA challenge. Target user must exist.
* **Business Logic:**
  * If approved: Updates `users` set `approval_status = 'approved'`, `approved_at = NOW()`, `approved_by = auth()->id()`. Sends email notification to user.
  * If rejected: Updates `approval_status = 'rejected'`, records `rejection_reason`.
  * If suspended: Updates `approval_status = 'suspended'`, records `suspended_at = NOW()`, cascades to set all user's events to `status = 'suspended'`, and executes `DB::table('sessions')->where('user_id', $id)->delete()`. Active session records in MariaDB are purged immediately; the user's next HTTP request observes this unauthenticated state and redirects to `/login`.
  * Appends entry to `audit_logs`.
* **Database Requirements:** Updates `users`, updates `events` (on suspend), inserts `audit_logs`.
* **Dependencies:** FEAT-03, `EnsureAdmin` middleware, TOTP service.
* **Error States:** Unauthorized user receives `403 Forbidden`.
* **Acceptance Criteria:**
  1. Approving a user immediately unlocks their access to the Creation Studio upon next login.
  2. Suspending an account immediately terminates the creator's session and marks their published celebrations as suspended.
* **Classification:** **MVP Phase**.

---

### FEAT-05: Mobile-First Form Stepper Studio
* **Purpose:** Guides approved creators through step-by-step personalization of their celebration microsite on any mobile or desktop screen.
* **User Type:** Approved Creator (`role = 'creator'`, `approval_status = 'approved'`).
* **Expected Behavior:** Structured stepper: Basics -> Itinerary -> Venues -> Media -> Theming -> Settings. Changes trigger automatic background saving.
* **Required Inputs:** `event_title`, `honoree_names`, `primary_date`, `locale_config`.
* **Validation Rules:**
  * `event_title`: 3–100 characters.
  * `honoree_names`: 2–120 characters, Unicode supported.
  * `primary_date`: Valid future ISO 8601 timestamp.
* **Business Logic:** Debounced auto-save persists form state to `events.payload_data` in MariaDB every 8 seconds of inactivity.
* **Database Requirements:** Updates `events` table row.
* **Dependencies:** FEAT-04, `EnsureAccountApproved` middleware.
* **Error States:** Missing required fields highlighted with inline red border and helper text.
* **Acceptance Criteria:**
  1. Creator can navigate across steps without losing typed data.
  2. Indicator transitions from "Saving..." to "Draft saved" automatically.
* **Classification:** **MVP Phase**.

---

### FEAT-06: Client-Side Image Crop & WebP Converter
* **Purpose:** Minimizes network payload and server storage by cropping and compressing photos in the browser before upload.
* **User Type:** Approved Creator.
* **Expected Behavior:** Creator selects photo -> Interactive Canvas cropper opens -> Creator pans/zooms -> Taps "Apply" -> Compressed to WebP (realistic target 300KB–800KB) and uploaded via AJAX.
* **Required Inputs:** File input (JPEG, PNG, WebP), crop coordinates `[x, y, width, height]`.
* **Validation Rules:** Raw file $\le 5\text{MB}$. MIME verified via PHP `finfo` magic bytes.
* **Business Logic:** HTML5 Canvas extracts cropped pixels, converts via `toBlob('image/webp', 0.85)`. Server re-encodes through GD or Imagick, stripping EXIF GPS metadata.
* **Database Requirements:** Inserts into `media_assets` linked to `event_id`.
* **Dependencies:** Canvas API, Flysystem local storage, GD/Imagick.
* **Error States:** Unsupported file type displays "Please select a JPG, PNG, or WebP image."
* **Acceptance Criteria:**
  1. Uploaded image re-encoded cleanly with EXIF metadata stripped.
  2. Thumbnail updates immediately in the studio without page refresh.
* **Classification:** **MVP Phase**.

---

### FEAT-07: Ambient Audio Selector & Custom MP3 Upload
* **Purpose:** Adds atmospheric emotional depth through background music with user-controlled playback.
* **User Type:** Approved Creator.
* **Expected Behavior:** Creator auditions 6 curated royalty-free tracks (Shehnai, Acoustic, Lo-Fi, Romantic Strings) or uploads custom MP3 ($\le 5\text{MB}$).
* **Required Inputs:** `audio_selection_type` ('library'|'custom'), `track_id` or `mp3_file`.
* **Validation Rules:** Custom file must be `audio/mpeg` or `audio/mp3`, size $\le 5\text{MB}$.
* **Business Logic:** Uploaded audio stored in `storage/app/public/media/audio/{event_id}/`. Embedded in `events.payload_data`.
* **Database Requirements:** Updates `events.payload_data`.
* **Dependencies:** Flysystem local disk.
* **Error States:** Corrupted or oversized audio rejected with clear error message.
* **Acceptance Criteria:**
  1. Creator can play and pause library tracks in real time inside the studio.
  2. Selected track URL is saved into the event payload.
* **Classification:** **MVP Phase**.

---

### FEAT-08: Multi-Event Itinerary Engine
* **Purpose:** Accommodates cultural multi-day celebrations (*Gaye Holud*, *Biye*, *Bou Bhat*) within a single invitation.
* **User Type:** Approved Creator.
* **Expected Behavior:** Creator taps "+ Add Sub-Event", entering sub-event title, date, venue, dress code, and map link.
* **Required Inputs:** Array of sub-event objects (title, timestamp, venue_name, address, dress_code, map_url).
* **Validation Rules:** Maximum 5 sub-events per celebration. Sub-event date must be within 14 days of primary date.
* **Business Logic:** Saved in `events.payload_data` and normalized into `event_schedules` table for indexed queries.
* **Database Requirements:** Inserts/updates `event_schedules` rows.
* **Dependencies:** None.
* **Error States:** Date conflicts or missing titles highlighted inline.
* **Acceptance Criteria:**
  1. Sub-events render chronologically on the published invitation timeline.
  2. Each sub-event has its own map button and dress code tags.
* **Classification:** **MVP Phase**.

---

### FEAT-09: Real-Time postMessage Studio Preview
* **Purpose:** Provides instantaneous visual feedback as the creator types or adjusts colors without iframe reload latency.
* **User Type:** Approved Creator.
* **Expected Behavior:** An embedded iframe hosts the preview renderer. Changes in studio state send a `window.postMessage`, updating the preview DOM in $< 30\text{ms}$.
* **Required Inputs:** Reactive payload diff.
* **Validation Rules:** Verified via origin checking (`event.origin === window.location.origin`).
* **Business Logic:** JavaScript listener inside iframe updates CSS custom properties and text nodes in real time.
* **Database Requirements:** None (client-side bridge).
* **Dependencies:** FEAT-05.
* **Error States:** If postMessage fails, falls back to periodic iframe refresh.
* **Acceptance Criteria:**
  1. Switching color palette swatch updates preview iframe immediately.
  2. Typing in title field reflects in the headline within 30ms.
* **Classification:** **MVP Phase**.

---

### FEAT-10: Slug Reservation & Availability Checker
* **Purpose:** Provides each celebration with a clean, human-readable public URL (e.g., `yourdomain.com/e/tania-farhan`).
* **User Type:** Approved Creator.
* **Expected Behavior:** Creator inputs desired slug -> System debounces 400ms -> Displays green checkmark ("Available") or warning ("Already taken").
* **Required Inputs:** `slug` (string).
* **Validation Rules:** Regex: `^[a-z0-9]+(?:-[a-z0-9]+)*$`, length 4–50 characters. Must not match system reserved blacklist (`admin`, `api`, `auth`, `login`, `register`, `dashboard`, `studio`, `templates`, `pricing`, `support`, `terms`, `privacy`, `sitemap`, `robots`, `assets`, `storage`, `media`, `approval-pending`, `account-suspended`, `account-rejected`).
* **Business Logic:** Queries `events` table where `slug = :slug AND id != :current_event_id`.
* **Database Requirements:** Indexed `slug` column with `UNIQUE` constraint in MariaDB.
* **Dependencies:** None.
* **Error States:** Blacklisted word displays "This URL is reserved."
* **Acceptance Criteria:**
  1. Real-time feedback provided within 300ms of typing.
  2. Slug uniqueness strictly enforced at database insert/update time.
* **Classification:** **MVP Phase**.

---

### FEAT-11: 100% Free Instant Publishing
* **Purpose:** Allows approved creators to publish their invitation to a public URL instantly without payment gateways or checkout friction.
* **User Type:** Approved Creator.
* **Expected Behavior:** Creator reviews pre-flight checklist -> Clicks "Publish Event" -> State updates to `published` -> Public URL goes live immediately.
* **Required Inputs:** `event_id` (bigint).
* **Validation Rules:** Required fields (Title, Primary Date, Venue) must be valid. Creator must have `approval_status = 'approved'`.
* **Business Logic:** Updates `events.status = 'published'`, sets `published_at = NOW()`, `expires_at = NOW() + 1 year`. Composes OpenGraph image.
* **Database Requirements:** Updates `events` row in MariaDB.
* **Dependencies:** FEAT-05, FEAT-10.
* **Error States:** Incomplete fields prevent publishing with a checklist modal.
* **Acceptance Criteria:**
  1. Celebration page becomes publicly accessible within 1 second of clicking "Publish".
  2. Zero payment or checkout forms presented.
* **Classification:** **MVP Phase**.

---

### FEAT-12: Tactile Envelope Reveal Interaction
* **Purpose:** Creates an enchanting tactile unboxing moment for recipients while safely unblocking mobile Web Audio autoplay.
* **User Type:** Recipient (Guest, no login required).
* **Expected Behavior:** Recipient views digital envelope with monogram wax seal. Tapping seal unfolds the flap with 3D animation, slides card up, and begins background music with a gentle fade-in.
* **Required Inputs:** Touch/Click gesture on wax seal element.
* **Validation Rules:** None.
* **Business Logic:** Click handler invokes `audioElement.play()`. On success, fades volume from 0 to 0.45 over 1.5s. CSS classes trigger 3D perspective fold.
* **Database Requirements:** None.
* **Dependencies:** Web Audio API, CSS 3D Transforms.
* **Error States:** If audio is rejected by browser power-saver, envelope unfolds normally and music toggle displays paused state with tap tooltip.
* **Acceptance Criteria:**
  1. Envelope unfolds smoothly at 60fps on modern mobile browsers.
  2. Audio starts without throwing unhandled console exceptions.
* **Classification:** **MVP Phase**.

---

### FEAT-13: Dynamic OpenGraph Social Card Generator
* **Purpose:** Ensures invitation links shared on WhatsApp, Messenger, and Facebook display stunning customized preview cards.
* **User Type:** Recipient / Social Crawlers.
* **Expected Behavior:** Social crawler requests `yourdomain.com/e/{slug}` -> Server returns 1200x630 JPEG with couple portrait, names, event title, and date in `<head>` meta tags.
* **Required Inputs:** Published event data, honoree photo.
* **Validation Rules:** Image dimensions strictly 1200x630px, file size $< 300\text{KB}$.
* **Business Logic:** On publish, Intervention Image composes the graphic and saves to `storage/app/public/media/og/{slug}.jpg`.
* **Database Requirements:** Updates `events.og_image_url`.
* **Dependencies:** Intervention Image / GD library.
* **Error States:** Missing photo falls back to template's default preview card.
* **Acceptance Criteria:**
  1. Pasting link into WhatsApp shows rich custom image, title, and description.
* **Classification:** **MVP Phase**.

---

### FEAT-14: Interactive RSVP Submission with Deduplication
* **Purpose:** Enables guests to confirm attendance and allows hosts to manage guest counts accurately without duplicate records.
* **User Type:** Recipient (Guest, no login required).
* **Expected Behavior:** Guest enters name, phone and/or email, selects "Attending" / "Declined", selects total headcount, chooses sub-events, and submits. If contact already exists for this celebration, the system prompts and updates the existing response rather than creating a duplicate headcount. Micro-animation confirms submission.
* **Required Inputs:** `guest_name` (string), `guest_phone` (optional string), `guest_email` (optional string), `attendance_status` ('attending'|'declined'), `total_headcount` (integer 1-10), `sub_events_selected` (array), `hp_rsvp_val` (honeypot).
* **Validation Rules:**
  * Name required (2-100 characters).
  * Contact requirement: Phone OR Email is mandatory (`Rule::requiredIf`).
  * Total headcount $\le 10$.
  * Phone normalized to E.164 standard (`+8801XXXXXXXXX` for Bangladesh).
  * Honeypot empty (`hp_rsvp_val`) and submission timing $\ge 3.0\text{s}$ (supplementary controls).
* **Business Logic:** Executes inside a transaction with `lockForUpdate()`. Checks `(event_id, normalized_phone)` and `(event_id, normalized_email)`. If existing record is matched, updates headcount, attendance, sub-events, dietary notes, and guest wish, and updates `updated_at`. If no match, inserts new record. Updates host aggregated headcount cache. If IP exceeds 3 submissions in 1 minute, escalates to invisible Cloudflare Turnstile CAPTCHA.
* **Database Requirements:** Inserts/updates `rsvps` in MariaDB.
* **Dependencies:** Rate limiter (`throttle:10,1`).
* **Error States:** Validation failure highlights fields inline.
* **Acceptance Criteria:**
  1. Guest receives instant visual confirmation of RSVP submission or update.
  2. Duplicate submissions matching normalized phone or email update existing record without inflating total guest headcount.
* **Classification:** **MVP Phase**.

---

### FEAT-15: Digital Guestbook Wall & Wishes
* **Purpose:** Allows guests to leave public or private blessings and congratulatory messages for the hosts.
* **User Type:** Recipient (Guest, no login required).
* **Expected Behavior:** Form with Author Name and Message. Submitted wishes appear in a scrollable card wall on the invitation page.
* **Required Inputs:** `author_name` (string, max 80 chars), `message` (text, max 500 chars), `hp_guestbook_val` (honeypot).
* **Validation Rules:**
  * Author Name: 2-80 characters.
  * Message: 1-500 characters, HTML tags stripped, profanity filter applied.
  * Honeypot empty and submission timing $\ge 3.0\text{s}$ (supplementary controls).
* **Business Logic:** Inserts into `guestbook_entries` with status `approved` (or `pending` if host enabled moderation). If IP exceeds 3 submissions in 1 minute, escalates to invisible Cloudflare Turnstile CAPTCHA.
* **Database Requirements:** Inserts into `guestbook_entries`.
* **Dependencies:** Rate limiter (`throttle:5,1`).
* **Error States:** Empty message rejected with error notice.
* **Acceptance Criteria:**
  1. Clean, sanitized text displays in guestbook stream.
  2. Host can delete or hide unwanted messages from dashboard.
* **Classification:** **MVP Phase**.

---

### FEAT-16: One-Tap Calendar Sync (.ics & Google Calendar)
* **Purpose:** Prevents guests from forgetting event dates by adding details directly to their personal mobile calendar.
* **User Type:** Recipient (Guest, no login required).
* **Expected Behavior:** Tapping "Add to Calendar" displays options for "Google Calendar" (pre-filled browser link) and "Apple / Outlook (.ics)" (downloads calendar file).
* **Required Inputs:** `event_id`.
* **Validation Rules:** None.
* **Business Logic:** Generates RFC 5545 iCalendar format containing UID, Summary, Location, Timestamps, and Link.
* **Database Requirements:** Reads `events` and `event_schedules`.
* **Dependencies:** None.
* **Error States:** Missing venue falls back to primary event date.
* **Acceptance Criteria:**
  1. Opening `.ics` on iOS Safari launches Apple Calendar with all details pre-populated.
* **Classification:** **MVP Phase**.

---

### FEAT-17: Venue Map Navigator
* **Purpose:** Provides frictionless directions to the celebration venue.
* **User Type:** Recipient (Guest, no login required).
* **Expected Behavior:** Map card displays venue name and address with a prominent button: "Open in Google Maps". Tapping button opens Google Maps app with destination set.
* **Required Inputs:** `venue_name`, `venue_address`, `map_url`.
* **Validation Rules:** Valid URL or address string.
* **Business Logic:** If custom Google Maps URL provided, links directly; otherwise generates `https://www.google.com/maps/search/?api=1&query={encoded_address}`.
* **Database Requirements:** Stored in `events.payload_data` or `event_schedules`.
* **Dependencies:** None.
* **Error States:** If address is empty, map button remains hidden.
* **Acceptance Criteria:**
  1. Tapping button on smartphone directly triggers native Google Maps or Apple Maps app.
* **Classification:** **MVP Phase**.

---

### FEAT-18: Host RSVP Management & CSV Export (Formula Protected)
* **Purpose:** Gives event hosts complete operational visibility over attendance and catering numbers with CSV formula injection defense.
* **User Type:** Approved Creator (`role = 'creator'`, `approval_status = 'approved'`).
* **Expected Behavior:** Dashboard displays summary cards (Total Confirmed, Declined, Total Headcount, Sub-Event breakdown) and a searchable table of responses with "Export to CSV" button. Text cells starting with `=`, `+`, `-`, `@` are prepended with `'` to prevent spreadsheet formula injection.
* **Required Inputs:** None.
* **Validation Rules:** Accessible only by the authenticated creator who owns the event (`EventPolicy`).
* **Business Logic:** Queries `rsvps` for `event_id`. CSV stream generator exports guest names, phones, headcount, dietary notes, and timestamps with CWE-1236 protection.
* **Database Requirements:** Queries `rsvps` table in MariaDB.
* **Dependencies:** Laravel authentication, `EventPolicy`.
* **Error States:** Unauthorized user receives `403 Forbidden`.
* **Acceptance Criteria:**
  1. Real-time updates reflected when new guests submit RSVPs.
  2. CSV file downloads instantly with UTF-8 encoding and formula elements escaped.
* **Classification:** **MVP Phase**.

---

### FEAT-19: Superadmin Content Moderation & Event Suspension
* **Purpose:** Protects platform reputation and legal compliance by empowering administrators to inspect, moderate, and suspend abusive celebrations independently of creator accounts.
* **User Type:** Super Admin / Admin (Requires TOTP MFA).
* **Expected Behavior:** Admin views published events feed, can search by title or slug, and click "Suspend Event" with a reason. Creator's account remains approved for other celebrations unless explicitly suspended.
* **Required Inputs:** `event_id` (bigint), `action` ('suspend'|'restore'), `reason` (string).
* **Validation Rules:** Restricted to users where `role IN ('superadmin', 'admin')`.
* **Business Logic:** Updates `events.status = 'suspended'`. Purges cache. Public URL immediately displays a polite notice instead of celebration content.
* **Database Requirements:** Updates `events.status`, inserts into append-only `audit_logs`.
* **Dependencies:** `EnsureAdmin` middleware.
* **Error States:** Non-admin receives `403 Forbidden`.
* **Acceptance Criteria:**
  1. Suspended event immediately becomes inaccessible to the public.
  2. Creator’s other events remain unaffected unless the account itself is suspended.
* **Classification:** **MVP Phase**.

---

<div align="center">

### Current Milestone Status:
**Revision 01.2 Complete — Awaiting Owner Approval**

*(Implementation has not been started. Awaiting explicit owner authorization before beginning Phase A).*

</div>
