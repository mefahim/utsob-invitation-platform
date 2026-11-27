# Schema-Driven Template Engine Architecture: UTSOB

**Platform Name:** **UTSOB** (উৎসব) — Free Digital Invitation & Celebration Platform  
**Document:** `docs/architecture/TEMPLATE_ENGINE.md`  
**Status:** Pre-Implementation Validation (Revision 01.1) — Awaiting Owner Approval  
**Date:** 2026-11-27  
**Author:** Principal Technical Architect & Core Systems Engineer  

---

## 1. Architectural Philosophy & Engine Evaluation

A major technical failure of early invitation platforms was hardcoding monolithic templates directly into HTML/Blade files. This resulted in extreme code duplication, fragile updates, and the inability to introduce new designs without refactoring the application core.

To achieve infinite scalability on **Hostinger Shared Web Hosting with MariaDB**, UTSOB implements a **Decoupled, Schema-Driven Modular Template Engine**. All templates are 100% free and accessible to all approved creators.

```
┌────────────────────────────────────────────────────────────────────────┐
│                   UTSOB TEMPLATE ENGINE BLUEPRINT                      │
├────────────────────────────────────────────────────────────────────────┤
│ 1. TEMPLATE CONTRACT (JSON Schema)                                     │
│    • Declares supported slots, default themes, tokens, layout variants │
├────────────────────────────────────────────────────────────────────────┤
│ 2. EVENT INSTANCE PAYLOAD (MariaDB JSON Data Store)                    │
│    • Stores creator text, uploaded media paths, enabled modules, themes│
├────────────────────────────────────────────────────────────────────────┤
│ 3. THEME TOKEN COMPILER                                                │
│    • Dynamically compiles user colors, typography, and spacing into   │
│      scoped CSS Custom Properties (`:root` or `.utsob-theme-scope`)    │
├────────────────────────────────────────────────────────────────────────┤
│ 4. MODULAR COMPONENT REGISTRY                                          │
│    • Independent, reusable UI components (Envelope, Hero, Countdown,   │
│      Timeline, Gallery, RSVP, Map, Guestbook)                          │
├────────────────────────────────────────────────────────────────────────┤
│ 5. DUAL-MODE RENDER PIPELINE                                           │
│    ├── Studio Preview: Client-side reactive postMessage bridge         │
│    └── Production Edge: Server-rendered cached Blade with MariaDB Cache│
└────────────────────────────────────────────────────────────────────────┘
```

### Why a Schema-Driven Engine Is Essential:
1. **Zero-Downtime Template Publishing:** New templates can be created as JSON configuration files and registered into MariaDB without touching core business logic or redeploying backend code.
2. **Backward-Compatible Versioning:** Old events remain visually and functionally intact even when a template is upgraded to version 2.0.
3. **Multi-Platform Rendering:** The exact same JSON payload can be rendered by web browsers, server-side PDF generators, and headless mobile views.
4. **Strict Safety & Isolation:** User-generated content is sanitized and bound to strict data types, eliminating script injection or visual layout breaking.

---

## 2. Template Structure & Anatomy

Every template package in UTSOB consists of four standardized elements:

```
resources/templates/
└── royal-heritage/
    ├── template.json         # Manifest, Schema & Component Slot Bindings
    ├── assets/               # Decorative SVG borders, motifs, floral crests
    │   ├── border-corner.svg
    │   └── wax-seal-crest.svg
    └── styles/               # Scoped CSS overrides (optional)
        └── theme-overrides.css
```

### Core Anatomy:
* **`manifest`**: Metadata including unique identifier, semantic version, author, category, supported languages, and tags.
* **`theme_schema`**: Definable aesthetic tokens (color palettes, font pairings, container borders, animation styles).
* **`slots`**: Declarations of supported sections (Envelope Reveal, Hero, Countdown, Timeline, Gallery, RSVP, Map, Guestbook).
* **`default_content`**: Rich sample data enabling instant live preview before any user customization.

---

## 3. Dynamic Theming & Token Injection

Rather than writing custom CSS per template, UTSOB compiles theme configurations into standard **CSS Custom Properties** applied directly to the document root or template wrapper:

```css
:root {
  /* Dynamic Color Tokens */
  --utsob-color-primary: #4A1521;
  --utsob-color-secondary: #D4AF37;
  --utsob-color-accent: #8E2800;
  --utsob-color-background: #FDFBF7;
  --utsob-color-surface: #FFFFFF;
  --utsob-color-text-main: #2A2A2A;
  --utsob-color-text-muted: #6B7280;

  /* Dynamic Typography Tokens */
  --utsob-font-display-latin: 'Playfair Display', Georgia, serif;
  --utsob-font-display-bengali: 'Noto Serif Bengali', 'Tiro Bangla', serif;
  --utsob-font-body-latin: 'Plus Jakarta Sans', system-ui, sans-serif;
  --utsob-font-body-bengali: 'Hind Siliguri', 'Kalpurush', sans-serif;

  /* Spatial & Decorative Tokens */
  --utsob-border-radius: 12px;
  --utsob-container-max-width: 680px;
  --utsob-shadow-elevation: 0 12px 28px -6px rgba(74, 21, 33, 0.12);
}
```

When an approved user switches color palettes in the Creation Studio, a lightweight JSON payload updates these CSS variables, achieving **sub-16ms visual re-rendering** with zero layout thrashing.

---

## 4. Component Registry & Dynamic Slot System

The render engine maintains a centralized **Component Registry**. Each section type maps to a standalone, isolated Blade component:

```
┌────────────────────────────────────────────────────────┐
│                   COMPONENT REGISTRY                   │
├──────────────────────┬─────────────────────────────────┤
│ Slot Type            │ Responsible Blade Component     │
├──────────────────────┼─────────────────────────────────┤
│ `envelope_reveal`    │ EnvelopeReveal.blade.php        │
│ `hero_header`        │ HeroHeader.blade.php            │
│ `countdown_timer`    │ CountdownClock.blade.php        │
│ `story_timeline`     │ StoryTimeline.blade.php         │
│ `multi_itinerary`    │ MultiItinerary.blade.php        │
│ `venue_map`          │ VenueMap.blade.php              │
│ `photo_gallery`      │ PhotoGallery.blade.php          │
│ `rsvp_form`          │ RsvpForm.blade.php              │
│ `guestbook_wall`     │ GuestbookWall.blade.php         │
└──────────────────────┴─────────────────────────────────┘
```

### Dynamic Execution Pipeline:
1. Engine reads `events.payload_data->sections`.
2. Filters out sections where `enabled == false`.
3. Sorts active sections by the integer `order`.
4. Dynamically invokes the corresponding component from the registry, injecting its isolated `content` slice.
5. If an unknown section type is encountered, it gracefully skips without crashing the remaining page.

---

## 5. Media Pipeline & Realistic Image Optimization on Hostinger

* **Primary Target:** **WebP** (universally supported across modern browsers, mobile devices, and GD/Imagick on PHP 8.3+).
* **Conditional Target:** **AVIF** (utilized only if Hostinger's GD or Imagick library advertises active `libavif` support; otherwise transparently falls back to WebP).
* **Realistic File Budgets:**
  * Complex high-resolution photos target **300KB to 800KB** per responsive variant.
  * Maximum raw upload limit: **5MB** per image.
  * Responsive sizes generated: Thumbnail ($480\text{w}$), Full Screen ($1200\text{w}$), OpenGraph Card ($1200\times 630\text{px}$).
* **Pipeline Execution:**
  ```
  [ Creator Uploads Photo (e.g. 5MB) ]
                      │
                      ▼
  [ Client-Side Crop & WebP Compress ] (Canvas API converts to WebP target 300KB-800KB)
                      │
                      ▼
  [ Secure Upload to Hostinger Storage ] (Flysystem Local Disk: `storage/app/public/media/`)
                      │
                      ▼
  [ Server-Side Validation & Symlink Access ]
      ├── Stored in: `laravel_app/storage/app/public/media/`
      ├── Public Access: `public_html/storage/media/` (via symlink)
      └── OpenGraph Social Card: 1200x630 JPEG (Optimized for WhatsApp/FB crawlers)
  ```

---

## 6. Motion & Audio Orchestration Architecture

The engine manages two high-delight features: **Envelope Reveal Physics** and **Browser Audio Autoplay Handling**.

### Audio Context Unlocking State Machine:
```javascript
// Ambient Audio Manager Lifecycle
class UtsobAudioManager {
  constructor(audioUrl) {
    this.audioUrl = audioUrl;
    this.audio = new Audio(audioUrl);
    this.audio.loop = true;
    this.audio.volume = 0; // Starts silent for fade-in
    this.isPlaying = false;
    this.isUnlocked = false;
  }

  // Bound to the physical touch on the "Envelope Reveal" button
  unlockAndPlay() {
    if (!this.audioUrl) return;

    const playPromise = this.audio.play();
    if (playPromise !== undefined) {
      playPromise
        .then(() => {
          this.isUnlocked = true;
          this.isPlaying = true;
          this.fadeIn(1500, 0.45); // Fade in over 1.5s to 45% volume
          this.updateUiControls(true);
        })
        .catch((err) => {
          // Autoplay blocked by OS power-saver or browser policy
          console.warn("Autoplay gesture blocked; readying manual toggle.", err);
          this.updateUiControls(false); // Keeps toggle in 'paused' state
        });
    }
  }

  fadeIn(durationMs, targetVolume) {
    const step = 0.05;
    const intervalTime = durationMs / (targetVolume / step);
    const fadeTimer = setInterval(() => {
      if (this.audio.volume < targetVolume - step) {
        this.audio.volume += step;
      } else {
        this.audio.volume = targetVolume;
        clearInterval(fadeTimer);
      }
    }, intervalTime);
  }

  toggle() {
    if (this.isPlaying) {
      this.audio.pause();
      this.isPlaying = false;
    } else {
      this.audio.play();
      this.isPlaying = true;
    }
    this.updateUiControls(this.isPlaying);
  }
}
```

---

## 7. Dual-Mode Rendering Pipeline

```
                               ┌─────────────────────────────┐
                               │     USER EVENT PAYLOAD      │
                               │      (MariaDB Storage)      │
                               └──────────────┬──────────────┘
                                              │
                    ┌─────────────────────────┴─────────────────────────┐
                    ▼                                                   ▼
       [ STUDIO PREVIEW MODE ]                              [ PRODUCTION PUBLISHED MODE ]
  • Lives inside an isolated <iframe>                  • Direct URL: `yourdomain.com/e/{slug}`
  • Parent Studio window sends payload updates         • Server-Side Rendered (Blade)
    via window.postMessage()                           • Cached in MariaDB / File Cache
  • No network reload; updates DOM in 16ms             • Dynamic OpenGraph meta tags in <head>
  • Simulated device dimension borders                 • Sub-120ms Time to First Byte (TTFB)
```

---

## 8. Template Versioning & Extension Strategy

To guarantee that published events never break when design improvements are rolled out:
1. Every template defines a semantic version: `version: "1.0.0"`.
2. When an approved creator publishes an event, the current template ID and active version are immutable locks stored in `events.template_id` and payload metadata.
3. If version `2.0.0` introduces a breaking schema change, the template engine routes legacy events through a backwards-compatibility transformer.

---

<div align="center">

### Current Milestone Status:
**Pre-Implementation Validation (Revision 01.1) — Awaiting Owner Approval**

*(Implementation has not been started. Awaiting explicit owner authorization before beginning Phase A).*

</div>
