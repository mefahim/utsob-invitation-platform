# Comprehensive User Journeys & Functional Specifications: UTSOB

**Platform Name:** **UTSOB** (উৎসব) — Free Digital Invitation & Celebration Platform  
**Document:** `docs/product/USER_JOURNEYS.md`  
**Status:** Revised & Approved (Revision 01)  
**Date:** 2026-11-27  
**Author:** Lead UX Architect & Technical Systems Analyst  

---

## 1. System Interaction Model & Triple-Actor Overview

The UTSOB interaction model governs three distinct actors:
1. **The Prospective Creator (Visitor / Pending User):** Discovers the platform, registers an account, and awaits administrative approval.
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
│ 3. Status Pending│             │ 3. Select Design │             │ 3. Tap to Reveal │
│ 4. Pending Screen│             │ 4. Form Stepper  │             │ 4. Ambient Music │
│ 5. Awaits Review │             │ 5. Upload WebP   │             │ 5. View Timeline │
│ 6. Notified      │             │ 6. Free Publish  │             │ 6. Map & Cal     │
└────────┬─────────┘             │ 7. Share Link    │             │ 7. Submit RSVP   │
         │ (Admin Approves)      │ 8. Track RSVPs   │             │ 8. Leave Wish    │
         ▼                       └──────────────────┘             └──────────────────┘
┌──────────────────┐
│ SUPER ADMIN /    │
│ ADMIN GOVERNANCE │
├──────────────────┤
│ • Review Queue   │
│ • Approve/Reject │
│ • Suspend Abusive│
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
    participant DB as MariaDB
    actor Admin as Super Admin / Admin

    Visitor->>Web: Opens Registration Page (/register)
    Visitor->>Web: Submits Name, Email, Phone, Password
    Web->>Auth: POST /register
    Auth->>DB: INSERT INTO users (role='pending_user', approval_status='pending')
    Auth->>DB: INSERT INTO audit_logs (action='user.registered')
    Auth-->>Web: Redirects to /approval-pending
    Web-->>Visitor: Displays Account Pending Approval Screen
    Note over Visitor,Web: Studio access strictly blocked

    Auth-)Admin: Dispatches New Registration Notification (Email / Dashboard)
    Admin->>Web: Opens Admin Dashboard (/admin/registrations)
    Admin->>Web: Inspects User Profile & Registration Details
    alt Admin Approves Account
        Admin->>Web: Clicks "Approve Account"
        Web->>DB: UPDATE users SET role='approved_user', approval_status='approved', approved_at=NOW()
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

## 3. Approved Host (Creator) Journey

### Step 1: Authentication & Dashboard Entry
* **Pre-condition:** User account has `approval_status = 'approved'` and `role = 'approved_user'` (or `admin` / `superadmin`).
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
* **Workflow:** Creator selects photo -> Interactive Canvas cropper opens -> Creator zooms/crops -> Image is compressed in the browser to WebP ($\le 350\text{KB}$) -> Uploads asynchronously via AJAX.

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
* **Export:** One-click "Export to CSV" generates an instant UTF-8 spreadsheet for caterers and event planners.

---

## 4. Recipient (Guest) Journey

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
* **Fields:** Guest Full Name, Attendance Status ("Joyfully Accepts" / "Regretfully Declines"), Total Headcount (1 to 5), Sub-Events Attending checkboxes, Dietary Preferences, and Personal Wish.
* **Action:** Guest taps "Confirm RSVP".
* **Feedback:** Instant micro-animation (confetti burst) with confirmation message. Headcount updates immediately on host dashboard.

### Step 5: Guestbook Congratulatory Wall
* **Action:** Guest leaves a heartfelt blessing or message. Appears in the public celebratory stream.

---

## 5. Account Lifecycle State Machine

```mermaid
stateDiagram-v2
    [*] --> Pending : Registration form submitted
    Pending --> PendingScreen : User attempts login
    Pending --> Approved : Admin approves registration
    Pending --> Rejected : Admin rejects registration
    Approved --> Suspended : Admin suspends for policy breach
    Suspended --> Approved : Admin restores account
    Rejected --> Pending : Admin allows re-application
    Approved --> CreationStudio : Full access to design, customize & publish
    Suspended --> SuspendedScreen : Access blocked
    Rejected --> RejectedScreen : Access blocked
```

### Account State Permission Matrix:

| State | Studio Access | Can Save Drafts | Can Publish Events | Public Can View Their Events |
| :--- | :---: | :---: | :---: | :---: |
| **`pending`** | No | No | No | N/A (Cannot create) |
| **`approved`** | **Yes** | **Yes** | **Yes** | **Yes** |
| **`rejected`** | No | No | No | N/A |
| **`suspended`**| No | No | No | **No** (All active events hidden) |

---

## 6. Comprehensive Edge Cases & Error Handling

### Edge Case 1: Visitor Attempts to Access Studio Directly via URL
* **Scenario:** An unauthenticated visitor or pending user navigates directly to `yourdomain.com/studio/create`.
* **System Handling:** `EnsureAccountApproved` middleware intercepts the request.
  * If unauthenticated: Redirects to `/login` with an informational notice: *"Please log in with an approved account to access the Creation Studio."*
  * If user status is `pending`: Redirects to `/approval-pending`.
  * If user status is `suspended` or `rejected`: Redirects to account status notice.

### Edge Case 2: Creator Account Suspended After Publishing Live Events
* **Scenario:** An approved user publishes an invitation, but later engages in platform abuse and is suspended by the Super Admin.
* **System Handling:**
  1. Admin sets user status to `suspended` and enters administrative reasoning.
  2. Database transaction cascades status update: all events owned by this user transition to `status = 'suspended'`.
  3. Public invitation URL immediately displays a polite notice: *"This celebration page is temporarily unavailable."*
  4. Creator's active login session is revoked immediately by the `EnsureAccountApproved` middleware.

### Edge Case 3: Mobile Audio Autoplay Blocked by Device Power-Saver
* **Scenario:** Recipient opens the link on iOS Safari low-power mode, which ignores programmatic audio playback even after user touch.
* **System Handling:** Audio engine catches the rejected Promise. Envelope animation proceeds smoothly without throwing errors. The floating music disc remains visible in a paused state with an encouraging tooltip: *"Tap to play music 🎵"*.

### Edge Case 4: Slug Collision During Draft Finalization
* **Scenario:** Two creators simultaneously attempt to claim the custom slug `tania-farhan`.
* **System Handling:** MariaDB enforces a `UNIQUE` index constraint on `slug`. If a collision occurs at the moment of publishing, the database transaction rolls back cleanly, and the creator is prompted: *"The slug 'tania-farhan' was just reserved. How about 'tania-farhan-2026'?"*

---

*This concludes the revised User Journeys specification. Next, review `docs/product/FEATURE_SPECIFICATION.md` for updated feature definitions.*
