# Nimontron Birthday 1 Reference Audit & Reverse Engineering Report

**Target Reference URL:** `https://www.nimontron.net/templates/birthday/birthday_1`  
**Audit Date:** 2026-11-28  
**Audit Methodology:** Deep static code de-obfuscation (Next.js Turbopack client chunks), full asset extraction (all 25 WebP/MP3/MP4 assets), CSS stylesheet extraction, procedural audio synthesis analysis, DOM & animation timeline reconstruction.  
**Target Environment:** UTSOB Platform (`https://wish.profahim.com`)

---

## 1. Executive Summary & Aesthetic Direction

Nimontron's **Birthday 1** (শুভ জন্মদিন — অনলাইন বার্থডে উইশ) is an artisanal, warm vintage epistolary celebration experience designed around the motif of tactile stationery, wax-sealed envelopes, handwritten letters, polaroids pinned with washi tape and clothespins, interactive scratch/peel gift coupons, and procedural sound effects.

Unlike standard static templates, Birthday 1 is an interactive, multi-sensory web experience with:
1. **Physical micro-interactions:** Dragging a ribbon to untie the cover, blowing on a candle (with real microphone input or hold-to-blow meter), breaking a cracked wax seal, dragging/peeling coupon stickers, and watching a realistic fountain pen nib write ink onto parchment with procedural scratching sound.
2. **Procedural Web Audio Engine:** Built-in white noise synthesis generating custom acoustic feedback for ribbon untying, paper rustling, wax cracking, postmark stamping, candle blowing, and pen nib scratching.
3. **Adaptive Day-to-Evening Lighting:** As the user scrolls through the invitation, the background transitions from daylight paper (`bg-paper`) to an intimate warm twilight/evening glow (`bg-evening`) with floating ambient sparkles and falling petals.
4. **Dual Typography & Bilingual Scripting:** Native Bangla typography with specialized typographic tokens (`Galada`, `Atma`, `Hind Siliguri`, `Tiro Bangla`, `Anek Bangla`) and romantic English script (`Great Vibes`, `Cormorant Garamond`).

---

## 2. Complete Section-by-Section Breakdown

### Section 0: Ambient Stage & Shell Architecture
* **Container:** `.b1` with CSS variables:
  * `--paper: #f6eddc`, `--paper-2: #efe3cd`
  * `--ink: #4a1020`, `--ink-2: #6e2433`, `--plum: #2b1838`, `--muted: #6b4c44`
  * `--gold: #a8823a`, `--rose: #8e1f33`
  * `--shadow: 0 10px 24px rgba(60,25,20,.22), 0 2px 5px rgba(60,25,20,.18)`
* **Desktop Presentation (`@media (min-width: 700px)`):**
  * Outer Stage: Full viewport flex container (`.b1-stage`) with radial gradient `radial-gradient(1200px 800px at 50% 20%, #e8dcc8, #cdb99b)`.
  * Mobile Device Card: Centered `440px` width, `min(100dvh, 920px)` height, `28px` border radius, and deep `0 0 80px rgba(60,30,20,.35)` ambient drop shadow.
* **Mobile Presentation:** Full width (`100%`), full dynamic viewport height (`100dvh`), zero border radius.
* **Floating Ambient Elements:**
  * Ambient container `.ambient` with 16 randomized twinkling stars/sparkles (`.spark` SVG).
  * Falling animated rose petals (`.petal-fall` with `petal.webp`), utilizing randomized translation, wobble rotation (`rotateX`, `rotateZ`), and custom cubic bezier easing.

---

### Section 1: The Opening Cover & Ribbon Experience (`scene sc-cover`)
* **Visual State:** Full screen cover presentation displaying:
  * Dedication header: `coverFor` (e.g., "নুসরাত-এর জন্য" / "For Nusrat").
  * Ribbon pull zone (`.pull-zone` / `.pull-arrow`): Center horizontal arrow indicator.
  * Ribbon opening instruction (`.hand-hint`): "ফিতাটা টেনে খোলো" / "Pull the ribbon to open".
  * Direct Tap Fallback (`.soft-link`): "অথবা এখানে ট্যাপ করো" / "or just tap here" (appears after 3 seconds).
* **Interactions:**
  * **Pointer Drag:** `onPointerDown`, `onPointerMove`, `onPointerUp` with `setPointerCapture`. Dragging rightward by more than `55px` initiates opening.
  * **Click / Enter / Space:** Directly triggers opening.
* **Audio-Visual Transition (`Q()`):**
  1. Procedural sound `p("ribbon")` plays immediately.
  2. Background music begins with exponential volume fade-in (`playWithFadeIn`).
  3. Video transition `cover-open.mp4` plays (or image sequence).
  4. At 650ms: sound `p("paper")` triggers.
  5. The cover pushes back and reveals the Wish scene.

---

### Section 2: The Polaroid Candle & Wish Scene (`scene sc-wish`)
* **Visual Presentation:**
  * Centered large Polaroid frame (`polaroid.webp`) framing a birthday cake candle.
  * Introductory instruction: "তোমার জন্য একটা মোমবাতি" ("A candle, just for you").
  * Hint button: "ছবিটা ছুঁয়ে দেখো" ("Touch the photo").
* **States & Interactions:**
  1. **Candle Intro (`v-intro`):** Candle is shown unlit.
  2. **Touch Interaction (`J()`):** Touching the photo triggers `v-reveal` (lighting the candle) with sound effect and transitions to wish prompt.
  3. **Make a Wish Prompt:** "চোখ বন্ধ করে একটা ইচ্ছে করো… তারপর ফুঁ দাও" ("Close your eyes, make a wish… then blow").
  4. **Dual Blow Mechanisms:**
     * **Interactive Hold-to-Blow Button (`.hold`):** Circular progress ring SVG (`cx=50, cy=50, r=44`) with `strokeDashoffset` animating from `276.5` to `0` based on duration hold. Includes puff wind SVG icon.
     * **Live Microphone Detection (`micBlow` / `micLive`):** Requests `navigator.mediaDevices.getUserMedia({ audio: true })`. An `AudioContext.createAnalyser()` measures RMS audio energy (`i > 0.09`) to detect real blowing onto the microphone!
  5. **Candle Extinguish Event:**
     * When progress reaches 100% or audio threshold holds:
     * Candle blows out (`candle-blow.mp4` / `v-blow`).
     * Sound `p("blow")` triggers with haptic vibration `navigator.vibrate?.(20)`.
     * Burst of 9 rising animated floating heart SVGs (`ea()`).
     * 20 falling rose petals shower down (`M.current`).
     * Sound `p("paper")` plays and smoothly transitions to the invitation scroll!

---

### Section 3: The Festive Hero / Title Section (`sec s-title`)
* **Layout:** Centered ceremonial card adorned with vintage stationery accents.
* **Sequential Reveal Sequence (`L` timeline):**
  * `t=250ms`: Golden Bow (`bow.webp`) drops into place (`t-bow`).
  * `t=650ms`: Dedication note `t-for` ("{from}-এর পক্ষ থেকে" / "from {from}").
  * `t=900ms`: Ceremonial heading `t-happy` ("শুভ জন্মদিন" / "Happy Birthday") in display font.
  * `t=900ms`: Paper border `title-box` fades in.
  * `t=2500ms`: Dedication line `t-ded` ("আমার প্রিয় মানুষটাকে").
  * `t=3200ms`: Decorative animated SVG calligraphic underline flourishes (`t-under`).
  * `t=3500ms`: Recipient's name `t-name` ("নুসরাত").
  * `t=3850ms`: Milestone metadata `t-meta` ("২৫-এ পা দিলে · ২ নভেম্বর ২০২৬").
  * `t=4150ms`: Bangla calendar date `t-bn` ("সোমবার · ১৭ কার্তিক ১৪৩৩ বঙ্গাব্দ").
  * `t=4600ms`: Wax seal stamp (`stamp.webp` & `seal.webp`) firmly stamps onto the card with sound `p("stamp")`.
* **Scroll Cue:** Animated mouse icon with bounce animation ("নিচে স্ক্রল করো" / "Scroll down").

---

### Section 4: Memory Gallery & Milestone Card (`sec s-memories`)
* **Header:** "স্মৃতির পাতা" ("Our pages") • "ছবিতে ট্যাপ করে কাছ থেকে দেখো" ("Tap a photo to look closer").
* **Gallery Spread (`.spread`):**
  * Up to 8 Polaroid memory cards (`A`).
  * Alternating attachments: First photo has metallic paperclip (`clip.webp`), subsequent photos have washi tape (`washi1.webp` and `washi2.webp`).
  * Asymmetric rotations and offsets:
    * `--r`: `[-3deg, 2.5deg, -1.5deg, 3deg, -2.5deg, 2deg, -3.5deg, 1.5deg]`
    * `--y`: `[0px, 26px, 0px, 26px...]`
    * `--tr`: `[-6deg, 7deg, -6deg...]`
  * Caption box: Custom handwritten photo caption and date.
  * IntersectionObserver triggered entrance: Each card slides up with paper sound `p("paper")`.
  * **Interactive Lightbox:** Clicking any photo opens a full-screen overlay dialog with focus trap, paper sound, and click-anywhere-to-close behavior.
* **Milestone Counter Card (`.stamp-card`):**
  * Displays days together (e.g. `৮৬৪ দিন একসাথে` / `864 days together`).
  * Postmark SVG animation (`.postmark`) with concentric circles and wavy cancellation bars.
  * Triggers postmark stamp audio `p("stamp")` and haptic feedback when scrolled into view.

---

### Section 5: The Letter Reveal & Fountain Pen Writing (`sec s-letters`)
* **Structure:**
  * Letter page parchment (`letter-page.webp`).
  * Heading: "তোমার জন্য চিঠি" / "A letter for you".
  * Sealed envelope overlay (`env-wrap` with `envelope.webp` and wax seal `seal.webp`).
* **Interactive Wax Seal Breaking (`W()`):**
  * Button with wax seal pieces: `s-whole` splits into left half `s-l` and right half `s-r`.
  * Clicking seal:
    1. Sound `p("seal")` + haptics `navigator.vibrate?.(30)`.
    2. Envelope state changes to `cracked` (seal splits and fractures).
    3. State changes to `away` with paper sound `p("paper")`.
    4. State changes to `gone`, revealing the blank parchment sheet.
* **Realistic Fountain Pen Writing Effect (`q()`):**
  * Dynamic line wrapping: Text is split by whitespace into measured lines (`.ln`).
  * Fountain pen nib (`pen-nib.png`) appears on paper (`.nib`).
  * **Live Clip-Path Stroke:** `clipPath: inset(-20% ...% -20% 0)` dynamically expands from 0% to 100% line width as the nib glides across each character!
  * **Synthesized Pen Scratching Sound:** Creates Web Audio bandpass filter at `3300 Hz` (Q=1.3) modulated by randomized gain pulses (`0.012 + 0.03 * Math.random()`) matching natural hand scratching!
  * Small wobble physics: `1.5 * Math.sin(time / 45)`.
  * Pause between paragraphs (900ms gap).
  * Skip button (`.soft-link.skip`): Allows immediate skip to complete text without waiting.

---

### Section 6: Open-When Envelopes (`.ow`)
* **Header:** "আরও কয়েকটা খাম…" ("A few more envelopes…")
* **Interactive Elements:**
  * Row of 3 sealed miniature envelopes with wax seals and rotated angles (`-4deg, 2deg, 5deg`).
  * Options:
    1. "খুলো যখন মন খারাপ" ("Open when you're sad")
    2. "খুলো যখন আমাকে মিস করো" ("Open when you miss me")
    3. "খুলো পরের জন্মদিনে" ("Open on your next birthday")
* **Interaction:** Clicking an envelope plays `p("seal")`, marks envelope as `.read`, and opens an intimate lightbox note dialog with the secret advice/message.

---

### Section 7: Hanging Wishes Clothesline (`sec s-notes`)
* **Header:** "ছোট্ট চিরকুট" ("Little notes") • "এই বছরের জন্য কয়েকটা ইচ্ছে — ছুঁলে দুলে ওঠে" ("A few wishes for this year — touch one").
* **Physical Layout:**
  * Two horizontal red ribbons (`ribbon.webp`) strung across the invitation.
  * Four colorful hanging gift tags (`tag1.webp`, `tag2.webp`, `tag3.webp`) fastened to the ribbon with vintage wooden clothespins (`clothespin.webp`).
* **Interaction:**
  * Scroll entrance with pendulum sway keyframes.
  * Clicking any tag triggers an interactive physics swing (`.again` keyframe animation) and paper sound `p("paper")`!

---

### Section 8: Interactive Peel-Off Gift Coupons (`sec s-gifts`)
* **Header:** "উপহার" ("Gifts") • "স্টিকারটা টেনে তুলে দেখো" ("Peel the sticker to see").
* **Visual Elements:**
  * 3 perforated gift tickets (`ticket.webp`).
  * Each ticket conceals a reward (e.g. "একটা লম্বা রিকশা রাইড", "আনলিমিটেড ফুচকা", "পুরো একটা দিন তোমার").
  * Concealed by a metallic peelable foil sticker (`sticker.webp` with "টেনে তোলো →" / "peel →").
* **Interaction:**
  * **Pointer Drag / Peel:** Dragging the sticker horizontally peels it back with dynamic rotation (`0.05 * x deg`) and realistic cast shadow offset (`rgba(40,15,10,.35)`).
  * Releasing past 32% width completes the peel with paper sound `p("paper")` and haptic feedback.
  * Tap fallback: Tapping also peels the sticker if drag is unperformed.

---

### Section 9: Interactive Reply & Note Folding (`sec s-reply`)
* **Header:** "এবার তোমার পালা" ("Your turn")
* **Form Structure:**
  * Vintage stationery notecard (`notecard.webp`).
  * Multiline textarea (`maxLength: 600`, placeholder: "লেখো যা মনে আসে…").
  * "Seal & send" button ("খামে ভরে পাঠাও").
* **Multi-Stage Physical Envelope Folding Animation:**
  1. User types reply and clicks send.
  2. State `folding`: Notecard folds inwards with paper sound `p("paper")`.
  3. State `sealed`: Envelope closes and wax seal stamps down with `p("stamp")` and haptics.
  4. State `flying`: Envelope glides upwards into the distance with ribbon sound `p("ribbon")`.
  5. State `sent`: Envelope is replaced by a gorgeous floral bouquet (`bouquet.webp`), celebration petals shower down, and confirmation displays: "তোমার চিরকুট পৌঁছে গেছে {from}-এর কাছে".
  6. Option to write another note ("আরেকটা লেখো").

---

### Section 10: Closing Scene & Footer (`sec s-end`)
* **Visual Elements:**
  * Golden bow accent (`end-bow`).
  * Warm parting message: "আবারও শুভ জন্মদিন, {to}" ("Happy birthday again, {to}").
  * Signoff: "— ভালোবাসা নিয়ে, {from}" ("— with love, {from}").
  * Restart button: "আবার শুরু থেকে" ("Start again") — reloads experience from the beginning.
  * Template credit watermark.

---

### Section 11: Music Player & Background Audio
* **Music Selection:** Romantic acoustic acoustic/lo-fi track (`music.mp3`, 4.5 MB).
* **Autoplay Compliance:** Starts muted on initial load; begins playing with volume fade-in (`playWithFadeIn`) upon user ribbon pull.
* **Floating Controller (`MusicPlayer6`):**
  * Positioned in bottom corner.
  * Vinyl record/notes icon toggle.
  * Expands to show play/pause button, track title, artist, and copyright credits.
  * Page visibility listener: Automatically pauses when browser tab is hidden and resumes when visible.

---

## 3. Complete Asset Inventory

All 25 core reference assets have been reverse-engineered and retrieved directly from the template source:

| Asset Name | Format | Dimensions / Size | Purpose in Experience |
|---|---|---|---|
| `envelope.webp` | WebP | 15.1 KB | Wax-sealed letter envelope & mini open-when envelopes |
| `seal.webp` | WebP | 11.6 KB | Intact wax seal with monogram / emblem |
| `seal-l.webp` | WebP | 12.7 KB | Left half of fractured wax seal upon crack |
| `seal-r.webp` | WebP | 11.4 KB | Right half of fractured wax seal upon crack |
| `ribbon.webp` | WebP | 14.0 KB | Horizontal clothesline ribbon & gift decoration |
| `bow.webp` | WebP | 15.8 KB | Ceremonial golden top and bottom bow decorations |
| `stamp.webp` | WebP | 24.5 KB | Postal stamp graphic with custom date |
| `clip.webp` | WebP | 7.7 KB | Metallic stationery paperclip for Polaroid photo |
| `clothespin.webp` | WebP | 3.9 KB | Wooden clothespin pinning hanging tags to ribbon |
| `washi1.webp` | WebP | 8.9 KB | Floral vintage washi tape strip (pattern 1) |
| `washi2.webp` | WebP | 5.0 KB | Warm patterned washi tape strip (pattern 2) |
| `polaroid.webp` | WebP | 33.7 KB | Realistic Polaroid frame with photographic grain |
| `notecard.webp` | WebP | 48.2 KB | Parchment reply stationery notecard |
| `pen-nib.png` | PNG | 9.7 KB | Antique gold fountain pen nib with ink point |
| `letter-page.webp` | WebP | 90.7 KB | Full-bleed vintage stationery letter sheet |
| `bouquet.webp` | WebP | 45.2 KB | Handcrafted watercolor floral celebration bouquet |
| `ticket.webp` | WebP | 30.1 KB | Vintage perforated coupon ticket |
| `tag1.webp` | WebP | 14.3 KB | Hanging luggage tag (cream) |
| `tag2.webp` | WebP | 11.0 KB | Hanging luggage tag (olive/sage) |
| `tag3.webp` | WebP | 13.1 KB | Hanging luggage tag (terracotta) |
| `sticker.webp` | WebP | 3.0 KB | Peelable metallic coupon seal sticker |
| `petal.webp` | WebP | 2.8 KB | Floating organic flower petal particle |
| `memory-1.jpg`..`4` | JPEG | ~90-140 KB | High-craft demonstration couple / milestone portraits |
| `cover.jpg` | JPEG | 85.8 KB | Initial unopened box cover poster |
| `cover-end.jpg` | JPEG | 35.7 KB | Unfolded open box cover state |
| `candle-intro-poster.jpg` | JPEG | 11.5 KB | Unlit candle Polaroid display |
| `candle-reveal-poster.jpg` | JPEG | 26.1 KB | Candle lighting moment |
| `candle-reveal-end.jpg` | JPEG | 55.4 KB | Glowing birthday candle loop frame |
| `candle-blow-end.jpg` | JPEG | 74.7 KB | Smoke trail after candle blow-out |
| `bg-paper-poster.jpg` | JPEG | 104.8 KB | Daylight handmade paper background texture |
| `bg-evening-poster.jpg` | JPEG | 124.0 KB | Warm evening ambient twilight background texture |
| `music.mp3` | MP3 | 4.5 MB | High-bitrate acoustic guitar & piano soundtrack |

---

## 4. Typography & Font Hierarchy

The template relies on an expressive bilingual typography system loaded via Google Fonts:

```html
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Anek+Bangla:wght@400;500&family=Atma:wght@400;500&family=Cormorant+Garamond:ital,wght@0,500;1,500&family=Galada&family=Great+Vibes&family=Hind+Siliguri:wght@400;500&family=Tiro+Bangla:ital@0;1&display=swap">
```

| Token | Bangla Font Stack | English Font Stack | Application |
|---|---|---|---|
| `--f-display` | `"Galada", "Tiro Bangla", serif` | `"Great Vibes", cursive` | Hero headlines, "শুভ জন্মদিন", celebratory titles |
| `--f-hand` | `"Atma", "Galada", cursive` | `"Great Vibes", cursive` | Handwritten instructions, pull cues, sticker text |
| `--f-body` | `"Hind Siliguri", "Anek Bangla", sans-serif` | `"Cormorant Garamond", serif` | Body copy, paragraphs, dates, UI labels |
| `--f-label` | `"Anek Bangla", "Hind Siliguri", sans-serif` | `"Cormorant Garamond", serif` | Microcopy, button actions, language selector |
| `--f-serif` | `"Tiro Bangla", serif` | `"Cormorant Garamond", serif` | Formal ceremonial titles, Bangla calendar dates |
| `--f-letter` | `"Atma", "Hind Siliguri", cursive` | `"Cormorant Garamond", serif` | Letter greeting, heartfelt letter text, signature |

---

## 5. Procedural Sound Synthesizer Specifications

The reference template does NOT load external sound effect MP3 files for interactions. Instead, it embeds a **zero-latency procedural Web Audio synthesizer**:

```javascript
// White noise buffer source modulated by BiquadFilter (bandpass / lowpass / highpass)
function playSynthesizedSound(action) {
  switch(action) {
    case "light":   // Candle lighting whoosh
      return synth({ type: "bandpass", f: 300, f2: 1400, q: 0.8, peak: 0.16, dur: 0.45 });
    case "ribbon":  // Ribbon untying rustle
      return synth({ f: 700, f2: 2600, q: 0.9, peak: 0.12, dur: 0.7 });
    case "paper":   // Paper handling / page slide
      synth({ f: 1900, q: 0.8, peak: 0.1, dur: 0.22 });
      synth({ f: 1200, q: 0.8, peak: 0.07, dur: 0.18, delay: 0.12 });
      break;
    case "blow":    // Candle blow breath
      return synth({ f: 650, q: 0.5, peak: 0.32, dur: 1.0 });
    case "seal":    // Wax seal crack & snap
      synth({ type: "highpass", f: 2600, q: 0.7, peak: 0.28, dur: 0.07 });
      synth({ type: "lowpass", f: 320, q: 1.0, peak: 0.25, dur: 0.14, delay: 0.02 });
      break;
    case "stamp":   // Postmark ink thud
      synth({ type: "lowpass", f: 170, q: 1.2, peak: 0.55, dur: 0.22 });
      synth({ type: "bandpass", f: 900, q: 1.0, peak: 0.08, dur: 0.06 });
      break;
  }
}
```

---

## 6. Technical Implementation Recommendations for UTSOB

1. **Asset Hosting in UTSOB:**
   * Store all 25 optimized WebP, PNG, JPG, and MP3 assets in `public/templates/birthday_1/`.
   * Never hotlink to Nimontron; serve all media locally from `wish.profahim.com` with aggressive cache headers.
2. **Dedicated Modular Engine:**
   * Recreate the template cleanly using modern ES6 modules + Tailwind / scoped CSS without depending on Turbopack or Next.js internals.
   * Integrate seamlessly into UTSOB's existing Blade/Alpine or vanilla template engine (`resources/views/templates/birthday_1.blade.php` and `public/js/templates/birthday_1.js`).
3. **Dynamic Customization Integration:**
   * Bind to UTSOB's event configuration model (`event.custom_data`):
     * `to`: Recipient's name
     * `from`: Sender's name
     * `birthday`: Date string (`YYYY-MM-DD`)
     * `age`: Age number/string
     * `dedication`: Custom headline dedication
     * `memories`: Array of photo objects `{ src, caption, date }`
     * `letter`: `{ greeting, paragraphs: [], signoff, signature }`
     * `notes`: Hanging wishes array `[{ title, text }]`
     * `openWhen`: Secret envelopes array `[{ title, text }]`
     * `coupons`: Gift coupons array `[{ title, text }]`
     * `music`: Custom MP3 URL, artist, and track title
     * `lang`: Default language (`bn` or `en`) with user switcher
4. **Zero Proprietary Branding:**
   * Replace any Nimontron trademarks or external links with UTSOB branding and creator links (`wish.profahim.com`).
