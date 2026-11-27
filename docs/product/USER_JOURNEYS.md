# Comprehensive User Journeys & Functional Specifications: UTSOB

**Platform Name:** **UTSOB** (উৎসব) — Free Digital Invitation & Celebration Platform  
**Document:** `docs/product/USER_JOURNEYS.md`  
**Status:** Revision 01.2 Complete — Awaiting Owner Approval  
**Date:** 2026-11-27  
**Author:** Lead UX Architect & Technical Systems Analyst  

---

## 1. System Interaction Model & Triple-Actor Overview

The UTSOB interaction model governs three distinct actors:
1. **The Prospective Creator (Visitor / Pending User):** Discovers the platform, registers an account, verifies email, and awaits administrative approval.
2. **The Approved Creator (Host):** Personalizes, publishes, distributes, and monitors celebration microsites for free.
3. **The Recipient (Guest):** Opens shared invitation links without logging in, experiences the tactile reveal, and submits interactions.

```
                      ┌─────────────────────────────────────────┐
                      │              UTSOB PLATFORM             │
                      └────────────────────┬────────────────────┘
                                           │
         ┌─────────────────────────────────┼─────────────────────────────────┐
         ▼                                 ▼                                 ▼
┌──────────────────┐             ┌──────────────────┐             ┌──────────────────┐
│  PENDING USER    │             │  APPROVED HOST   │             │ GUEST (RECIPIENT)│
├──────────────────┤             ├──────────────────┤             ├──────────────────┤
│ 1. Discovery     │             │ 1. Login         │             │ 1. Receive Link  │
│ 2. Register Form │             │ 2. Browse Studio │             │ 2. Unfurl Card   │
│ 3. Email Verify  │             │ 3. Select Design │             │ 3. Tap to Reveal │
│ 4. Status Pending│             │ 4. Form Stepper  │             │ 4. Ambient Music │
│ 5. Pending Screen│             │ 5. Upload WebP   │             │ 5. View Timeline │
│ 6. Awaits Review │             │ 6. Free Publish  │             │ 6. Map & Cal     │
└────────┬─────────┘             │ 7. Share Link    │             │ 7. Submit RSVP   │
         │ (Admin Approves)      │ 8. Track RSVPs   │             │ 8. Leave Wish    │
         ▼                       └──────────────────┘             └──────────────────┘
┌──────────────────┐
│ SUPER ADMIN /    │
│ ADMIN GOVERNANCE │
├──────────────────┤
│ • Review Queue   │
│ • Approve/Reject │
│ • Suspend Events │
│ • Audit Logs     │
└──────────────────┘
```

---

## 2. User Registration & Admin Approval Journey

```mermaid
sequenceDiagram
    autonumber
    actor Visitor as Prospective Creator
    participant Web as UTSOB Frontend
    participant Auth as Auth Controller
    participant Mail as Hostinger SMTP
    participant DB as MariaDB
    actor Admin as Super Admin / Admin

    Visitor->>Web: Opens Registration Page (/register)
    Visitor->>Web: Submits Name, Email, Phone, Password (Honeypot verified)
    Web->>Auth: POST /register (Verified submission timer > 3s)
    Auth->>DB: INSERT INTO users (role='creator', approval_status='pending', email_verified_at=NULL)
    Auth->>DB: INSERT INTO audit_logs (action='user.registered')
    Auth-)Mail: Dispatches Signed Verification Email
    Auth-->>Web: Redirects to /approval-pending
    Web-->>Visitor: Displays Account Pending Approval Screen
    Note over Visitor,Web: Studio access strictly blocked

    Visitor->>Mail: Clicks Signed Verification Link in Email
    Mail->>Web: GET /email/verify/{id}/{hash}
    Web->>DB: UPDATE users SET email_verified_at=NOW()
    Web-->>Visitor: Confirms Email Verified; Still Awaiting Admin Approval

    Auth-)Admin: Dispatches New Registration Notification
    Admin->>Web: Opens Admin Dashboard (/admin/registrations)
    Admin->>Web: Inspects User Profile (Verified Email status confirmed)
    alt Admin Approves Account
        Admin->>Web: Clicks "Approve Account"
        Web->>DB: UPDATE users SET approval_status='approved', approved_at=NOW()
        Web->>DB: INSERT INTO audit_logs (action='user.approved')
        Web-)Visitor: Sends "Account Approved" Email Notification
        Visitor->>Web: Logs In -> Granted Immediate Access to Creation Studio
    else Admin Rejects Account
        Admin->>Web: Inputs Reason & Clicks "Reject Account"
        Web->>DB: UPDATE users SET approval_status='rejected', rejection_reason=:reason
        Web->>DB: INSERT INTO audit_logs (action='user.rejected')
        Web-)Visitor: Sends "Registration Not Approved" Notification
        Visitor->>Web: Logs In -> Displays Rejection Notice with Support Contact
    end
```

---

## 3. Account Suspension vs. Individual Invitation Suspension Semantics

```
┌────────────────────────────────────────────────────────────────────────┐
│               SUSPENSION & LIFECYCLE BEHAVIOR MATRIX                   │
├──────────────────────┬──────────────────────┬──────────────────────────┤
│ Event / Action       │ Creator Account State│ Published Invitations    │
├──────────────────────┼──────────────────────┼──────────────────────────┤
│ 1. Account Pending   │ `pending`            │ None (Cannot create)     │
├──────────────────────┼──────────────────────┼──────────────────────────┤
│ 2. Account Approved  │ `approved`           │ Active (`published`)     │
├──────────────────────┼──────────────────────┼──────────────────────────┤
│ 3. Account Rejected  │ `rejected`           │ None (Cannot create)     │
├──────────────────────┼──────────────────────┼──────────────────────────┤
│ 4. Single Event      │ `approved`           │ ONLY that event becomes  │
│    Suspended by Admin│ (Account intact)     │ `suspended`. Others live.│
├──────────────────────┼──────────────────────┼──────────────────────────┤
│ 5. Creator Account   │ `suspended`          │ ALL events owned by user │
│    Suspended by Admin│ (Session terminated) │ transition to `suspended`│
├──────────────────────┼──────────────────────┼──────────────────────────┤
│ 6. Creator Account   │ `soft_deleted`       │ All events transition to │
│    Deleted (GDPR/Req)│ (deleted_at set)     │ `archived` (410 Gone)    │
└──────────────────────┴──────────────────────┴──────────────────────────┘
```

1. **Creator Account Suspension:**
   * When an admin suspends a user account:
     - `users.approval_status = 'suspended'`.
     - All associated events transition to `events.status = 'suspended'`.
     - Active sessions in `sessions` table are deleted immediately (`DB::table('sessions')->where('user_id', $user->id)->delete()`). When the creator issues their next HTTP request, Laravel's `StartSession` middleware detects no matching session row, invalidating the session and redirecting to `/login` with an informative suspension notice.
     - Public celebration URLs return HTTP `403/410` (*"This celebration page is temporarily unavailable."*).
2. **Individual Invitation Suspension:**
   * If a single celebration violates policy (e.g., copyright issue), only that celebration is suspended (`events.status = 'suspended'`).
   * The creator's account remains `approved`, their other invitations remain live, and the creator receives an administrative explanation in their dashboard.

---

## 4. Approved Creator (Host) Journey

### Step 1: Authentication & Dashboard Entry
* **Pre-condition:** User account has `approval_status = 'approved'` and `role = 'creator'` (or `admin` / `superadmin`).
* **Experience:** User logs in and arrives at the Personal Dashboard (`/dashboard`). Displays active event drafts, published celebrations, and confirmed RSVP totals.

### Step 2: Category & Template Exploration
* **Interaction:** Creator selects occasion filter tabs (Wedding, 1st Birthday, Milestone, Anniversary, Eid, Puja, Reunion).
* **Live Sandbox:** Creator can open any template in the interactive iPhone 15 preview sandbox to test the envelope opening, audio player, and layout before selecting.

### Step 3: Selection & Studio Entry
* **Action:** Creator clicks "Personalize This Design".
* **Studio Launch:** Studio creates a draft record in `events` (`status = 'draft'`) and initializes the mobile form stepper.

### Step 4: Step-by-Step Customization (Mobile Form Stepper)
* **Tab 1: Basic Details:** Event Title, Honoree Names, Host Family Names, Language Toggle (English Only, Bengali Only, or Dual-Language Bilingual).
* **Tab 2: Dates & Itinerary:** Primary Ceremony Date/Time. Sub-Event Repeater: "+ Add Sub-Event" (*Gaye Holud*, *Biye*, *Bou Bhat*), with dates, dress codes, and individual venue locations.
* **Tab 3: Venues & Maps:** Venue Name, Physical Address, Google Maps link.
* **Tab 4: Media & Story Timeline:** Photo upload with client-side cropping.
* **Tab 5: Theming & Ambient Music:** Curated color palette, typography selection, background track selection (Shehnai, Acoustic, Lo-Fi, Romantic Strings) or custom MP3 upload ($\le 5\text{MB}$).
* **Tab 6: Guest Settings:** RSVP toggle, RSVP deadline date, maximum plus-ones (1–5), and guestbook wall toggle.

### Step 5: Photograph Upload & Client-Side Cropping
* **Workflow:** Creator selects photo -> Interactive Canvas cropper opens -> Creator zooms/crops -> Image is compressed in the browser to WebP (target 300KB–800KB) -> Uploads asynchronously via AJAX.

### Step 6: Real-Time postMessage Synchronized Preview
* **Fidelity:** As the creator types names or switches color palettes, state updates stream instantly to the adjacent preview iframe via `window.postMessage`, updating CSS custom properties and DOM elements in $< 30\text{ms}$.

### Step 7: Automatic Draft Saving
* **Persistence:** Studio debounces and auto-saves changes to `events.payload_data` every 8 seconds of inactivity. Status indicator confirms: "Draft saved".

### Step 8: 100% Free Instant Publishing
* **Validation Pre-Flight:** System verifies required fields (Date, Venue, Title) and slug uniqueness.
* **Zero Payment Friction:** Creator clicks "Publish Event".
* **Execution:** System transitions `event.status` from `'draft'` to `'published'`, records `published_at = NOW()`, sets `expires_at = NOW() + 1 year`, and renders the 1200x630 OpenGraph social card.

### Step 9: Unique Sharing Link & WhatsApp Distribution
* **Asset Generation:**
  * Clean custom URL: `yourdomain.com/e/tania-farhan`.
  * Downloadable high-resolution QR code (PNG & SVG).
  * Dynamic OpenGraph card for WhatsApp and Messenger link previews.
* **Action:** Host clicks "Share via WhatsApp" -> Launches WhatsApp with pre-composed invitation text, honoree names, date, and link.

### Step 10: Host RSVP Management Hub & CSV Export
* **Real-Time Analytics:** Host dashboard displays live headcount totals: Confirmed Attending, Regrets, Total Guests, and Dietary Notes.
* **Export:** One-click "Export to CSV" generates an instant UTF-8 spreadsheet with CSV formula injection protection (CWE-1236).

---

## 5. Recipient (Guest) Journey

### Step 1: Receiving Link via Messaging App
* **Frictionless:** Recipient does NOT need an account or login. The published invitation is completely public and accessible regardless of whether the creator is online or logged out.
* **Link Unfurling:** WhatsApp / Messenger unfurls the dynamic OpenGraph card displaying the couple/honoree's photo, elegant typography, event title, and date.

### Step 2: The Multi-Sensory "Tap to Open" Reveal
* **Initial Viewport:** Screen displays an elegant, textured digital envelope with a wax seal bearing the host's monogram.
* **Instructional Cue:** Subtle pulsating prompt: *"Tap to Open / খুলুন"*.
* **Physical Touch:** Guest taps the seal.
* **Simultaneous Execution:**
  1. Envelope flap animates open with smooth 3D origami perspective.
  2. Invitation card slides upward into reading position.
  3. Browser Web Audio context is unlocked by the physical touch; ambient background music begins with a gentle 1.5-second volume fade-in.
  4. Subtle celebratory particle burst drifts across the screen.

### Step 3: Consuming Content & Interactive Modules
* **Hero Section:** Monogram crest, formal invitation text, honoree names in grand display serif, event date.
* **Language Switcher:** Floating pill (`English` | `বাংলা`) allowing elder family members to toggle to Bengali text instantly.
* **Countdown Clock:** Live ticking days, hours, minutes until the ceremony.
* **Multi-Event Timeline:** Vertical chronological cards (*Gaye Holud*, *Biye*, *Reception*) with timings, venues, dress codes, and individual map buttons.
* **Venue Navigation:** "Open in Google Maps" button directly launches native Google/Apple Maps app.
* **Add to Calendar:** One-tap button generating `.ics` download or Google Calendar link.

### Step 4: Submitting an RSVP
* **Fields:** Guest Full Name, Contact (Phone and/or Email; at least one mandatory), Attendance Status ("Joyfully Accepts" / "Regretfully Declines"), Total Headcount (1 to 5), Sub-Events Attending checkboxes, Dietary Preferences, and Personal Wish.
* **Deduplication:** Phone numbers are normalized to E.164 (`+8801XXXXXXXXX`). If a matching normalized phone or email already exists for this celebration, the submission updates the existing response rather than creating a duplicate row, keeping host catering numbers accurate.
* **Security Controls:** Supplementary honeypot and 3s submission timer prevent automated spam; Cloudflare Turnstile CAPTCHA escalates if suspicious submission bursts occur.
* **Action:** Guest taps "Confirm RSVP".
* **Feedback:** Instant micro-animation (confetti burst) with confirmation message. Headcount updates immediately on host dashboard.

### Step 5: Guestbook Congratulatory Wall
* **Action:** Guest leaves a heartfelt blessing or message. Appears in the public celebratory stream.

---

<div align="center">

### Current Milestone Status:
**Revision 01.2 Complete — Awaiting Owner Approval**

*(Implementation has not been started. Awaiting explicit owner authorization before beginning Phase A).*

</div>
