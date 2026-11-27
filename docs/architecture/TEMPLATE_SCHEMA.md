# Formal Template & Event Schema Specification: UTSOB

**Platform Name:** **UTSOB** (উৎসব)  
**Document:** `docs/architecture/TEMPLATE_SCHEMA.md`  
**Status:** Completed & Verified  
**Date:** 2026-11-27  
**Author:** Principal Technical Architect & Systems Data Modeler  

---

## 1. Executive Overview

This document specifies the formal JSON Schema contracts governing the UTSOB Template Engine:
1. **The Template Definition Contract (`template-definition.schema.json`):** The schema that every registered UTSOB template must satisfy.
2. **The Event Instance Payload Contract (`event-payload.schema.json`):** The data payload structure created by hosts and consumed by the render engine.
3. **Production Sample 1:** A fully realized template definition for a luxury wedding (`royal-heritage-wedding.json`).
4. **Production Sample 2:** A fully populated event payload instance for a bilingual wedding celebration (`tania-farhan-wedding.json`).

---

## 2. Event Instance JSON Schema (`event-payload.schema.json`)

```json
{
  "$schema": "http://json-schema.org/draft-07/schema#",
  "title": "UtsobEventPayload",
  "description": "Standardized schema for all published and draft events on the UTSOB platform.",
  "type": "object",
  "required": [
    "template_id",
    "template_version",
    "locale_config",
    "theme",
    "event_meta",
    "sections"
  ],
  "properties": {
    "template_id": {
      "type": "string",
      "pattern": "^[a-z0-9]+(?:-[a-z0-9]+)*$"
    },
    "template_version": {
      "type": "string",
      "pattern": "^\\d+\\.\\d+\\.\\d+$"
    },
    "locale_config": {
      "type": "object",
      "required": ["default_locale", "available_locales"],
      "properties": {
        "default_locale": { "type": "string", "enum": ["en", "bn"] },
        "available_locales": {
          "type": "array",
          "items": { "type": "string", "enum": ["en", "bn"] },
          "minItems": 1
        }
      }
    },
    "theme": {
      "type": "object",
      "required": ["colors", "typography"],
      "properties": {
        "palette_id": { "type": "string" },
        "colors": {
          "type": "object",
          "required": ["primary", "secondary", "background", "text_main"],
          "properties": {
            "primary": { "type": "string", "pattern": "^#([A-Fa-f0-9]{6})$" },
            "secondary": { "type": "string", "pattern": "^#([A-Fa-f0-9]{6})$" },
            "accent": { "type": "string", "pattern": "^#([A-Fa-f0-9]{6})$" },
            "background": { "type": "string", "pattern": "^#([A-Fa-f0-9]{6})$" },
            "surface": { "type": "string", "pattern": "^#([A-Fa-f0-9]{6})$" },
            "text_main": { "type": "string", "pattern": "^#([A-Fa-f0-9]{6})$" },
            "text_muted": { "type": "string", "pattern": "^#([A-Fa-f0-9]{6})$" }
          }
        },
        "typography": {
          "type": "object",
          "required": ["display_font_latin", "display_font_bengali", "body_font_latin", "body_font_bengali"],
          "properties": {
            "display_font_latin": { "type": "string" },
            "display_font_bengali": { "type": "string" },
            "body_font_latin": { "type": "string" },
            "body_font_bengali": { "type": "string" }
          }
        },
        "audio": {
          "type": "object",
          "properties": {
            "enabled": { "type": "boolean" },
            "track_title": { "type": "string" },
            "audio_url": { "type": "string", "format": "uri" }
          }
        }
      }
    },
    "event_meta": {
      "type": "object",
      "required": ["title", "slug", "primary_timestamp", "timezone"],
      "properties": {
        "title": { "type": "string", "maxLength": 100 },
        "slug": { "type": "string", "pattern": "^[a-z0-9]+(?:-[a-z0-9]+)*$" },
        "primary_timestamp": { "type": "string", "format": "date-time" },
        "timezone": { "type": "string" },
        "og_image_url": { "type": "string", "format": "uri" },
        "passcode_protected": { "type": "boolean" }
      }
    },
    "sections": {
      "type": "array",
      "items": {
        "type": "object",
        "required": ["id", "type", "order", "enabled", "content"],
        "properties": {
          "id": { "type": "string" },
          "type": {
            "type": "string",
            "enum": [
              "envelope_reveal",
              "hero_header",
              "countdown_timer",
              "story_timeline",
              "multi_itinerary",
              "venue_map",
              "photo_gallery",
              "rsvp_form",
              "guestbook_wall",
              "gifting_hub"
            ]
          },
          "order": { "type": "integer", "minimum": 1 },
          "enabled": { "type": "boolean" },
          "content": { "type": "object" }
        }
      }
    }
  }
}
```

---

## 3. Production Sample 1: Template Definition (`royal-heritage-wedding.json`)

```json
{
  "id": "royal-heritage-wedding",
  "name": "Royal Heritage & Golden Arch",
  "version": "1.0.0",
  "author": "UTSOB Design Studios",
  "category": "wedding",
  "description": "An opulent, traditional celebration design featuring Mughal-inspired arches, gold foil accents, and rich jewel-tone palettes. Built for multi-day weddings.",
  "supported_locales": ["en", "bn"],
  "preview_image_url": "https://assets.utsob.me/templates/royal-heritage/preview.webp",
  "default_theme": {
    "palette_id": "royal-garnet-gold",
    "colors": {
      "primary": "#4A1521",
      "secondary": "#D4AF37",
      "accent": "#8E2800",
      "background": "#FDFBF7",
      "surface": "#FFFFFF",
      "text_main": "#2A2A2A",
      "text_muted": "#6B7280"
    },
    "typography": {
      "display_font_latin": "Playfair Display",
      "display_font_bengali": "Noto Serif Bengali",
      "body_font_latin": "Plus Jakarta Sans",
      "body_font_bengali": "Hind Siliguri"
    }
  },
  "available_palettes": [
    {
      "id": "royal-garnet-gold",
      "name": "Royal Garnet & Vintage Gold",
      "primary": "#4A1521",
      "secondary": "#D4AF37",
      "background": "#FDFBF7"
    },
    {
      "id": "imperial-emerald-champagne",
      "name": "Imperial Emerald & Champagne",
      "primary": "#0E3B2F",
      "secondary": "#E2C997",
      "background": "#F8FAF8"
    },
    {
      "id": "midnight-obsidian-pearl",
      "name": "Midnight Obsidian & Pearl",
      "primary": "#1A1A24",
      "secondary": "#C5A059",
      "background": "#FAFAFA"
    }
  ],
  "supported_slots": [
    { "type": "envelope_reveal", "required": true, "max_occurrences": 1 },
    { "type": "hero_header", "required": true, "max_occurrences": 1 },
    { "type": "countdown_timer", "required": false, "max_occurrences": 1 },
    { "type": "story_timeline", "required": false, "max_occurrences": 1 },
    { "type": "multi_itinerary", "required": true, "max_occurrences": 1 },
    { "type": "venue_map", "required": false, "max_occurrences": 3 },
    { "type": "photo_gallery", "required": false, "max_occurrences": 1 },
    { "type": "rsvp_form", "required": false, "max_occurrences": 1 },
    { "type": "guestbook_wall", "required": false, "max_occurrences": 1 },
    { "type": "gifting_hub", "required": false, "max_occurrences": 1 }
  ]
}
```

---

## 4. Production Sample 2: Event Instance Payload (`tania-farhan-wedding.json`)

```json
{
  "template_id": "royal-heritage-wedding",
  "template_version": "1.0.0",
  "locale_config": {
    "default_locale": "bn",
    "available_locales": ["bn", "en"]
  },
  "theme": {
    "palette_id": "royal-garnet-gold",
    "colors": {
      "primary": "#4A1521",
      "secondary": "#D4AF37",
      "accent": "#8E2800",
      "background": "#FDFBF7",
      "surface": "#FFFFFF",
      "text_main": "#2A2A2A",
      "text_muted": "#6B7280"
    },
    "typography": {
      "display_font_latin": "Playfair Display",
      "display_font_bengali": "Noto Serif Bengali",
      "body_font_latin": "Plus Jakarta Sans",
      "body_font_bengali": "Hind Siliguri"
    },
    "audio": {
      "enabled": true,
      "track_title": "Classical Festive Shehnai & Sitar",
      "audio_url": "https://assets.utsob.me/audio/festive-shehnai.mp3"
    }
  },
  "event_meta": {
    "title": "Tania & Farhan's Royal Wedding Celebration",
    "slug": "tania-farhan-2026",
    "primary_timestamp": "2026-12-18T19:00:00+06:00",
    "timezone": "Asia/Dhaka",
    "og_image_url": "https://assets.utsob.me/media/events/tania-farhan/og-card.jpg",
    "passcode_protected": false
  },
  "sections": [
    {
      "id": "sec-envelope",
      "type": "envelope_reveal",
      "order": 1,
      "enabled": true,
      "content": {
        "monogram": "T & F",
        "wax_seal_color": "#D4AF37",
        "prompt_text": {
          "en": "Tap to Open Invitation",
          "bn": "আমন্ত্রণপত্রটি খুলুন"
        }
      }
    },
    {
      "id": "sec-hero",
      "type": "hero_header",
      "order": 2,
      "enabled": true,
      "content": {
        "announcement_text": {
          "en": "In the Name of Allah, the Most Gracious, the Most Merciful",
          "bn": "পরম করুণাময় সর্বশক্তিমান আল্লাহর নামে"
        },
        "formal_invitation": {
          "en": "We request the honour of your presence at the wedding ceremony of",
          "bn": "আমাদের শুভ বিবাহ অনুষ্ঠানে আপনার সানন্দ উপস্থিতি ও আশীর্বাদ কামনা করছি"
        },
        "bride_name": {
          "en": "Tania Rahman",
          "bn": "তানিয়া রহমান"
        },
        "groom_name": {
          "en": "Farhan Chowdhury",
          "bn": "ফারহান চৌধুরী"
        },
        "hero_portrait_url": "https://assets.utsob.me/media/events/tania-farhan/portrait.webp"
      }
    },
    {
      "id": "sec-countdown",
      "type": "countdown_timer",
      "order": 3,
      "enabled": true,
      "content": {
        "headline": {
          "en": "Counting Down to the Blessed Beginning",
          "bn": "শুভলগ্নের প্রতীক্ষায়"
        },
        "target_timestamp": "2026-12-18T19:00:00+06:00"
      }
    },
    {
      "id": "sec-itinerary",
      "type": "multi_itinerary",
      "order": 4,
      "enabled": true,
      "content": {
        "headline": {
          "en": "Celebration Itinerary",
          "bn": "মাঙ্গলিক অনুষ্ঠানের নির্ঘণ্ট"
        },
        "sub_events": [
          {
            "id": "ev-holud",
            "title": { "en": "Gaye Holud & Sangeet", "bn": "গায়ে হলুদ ও সঙ্গীত সন্ধ্যা" },
            "timestamp": "2026-12-16T18:30:00+06:00",
            "venue_name": "Sena Kunja Banquet Hall",
            "address": "Dhaka Cantonment, Dhaka",
            "dress_code": { "en": "Shades of Mustard & Turmeric Yellow", "bn": "হলুদ ও বাসন্তী রঙ" },
            "map_url": "https://maps.google.com/?q=Sena+Kunja+Dhaka"
          },
          {
            "id": "ev-biye",
            "title": { "en": "Wedding Ceremony (Nikah)", "bn": "শুভ বিবাহ (নিকাহ)" },
            "timestamp": "2026-12-18T19:00:00+06:00",
            "venue_name": "Radisson Blu Water Garden, Grand Ballroom",
            "address": "Airport Road, Dhaka",
            "dress_code": { "en": "Royal Traditional & Formal", "bn": "ঐতিহ্যবাহী জমকালো পোশাক" },
            "map_url": "https://maps.google.com/?q=Radisson+Blu+Dhaka"
          },
          {
            "id": "ev-reception",
            "title": { "en": "Walima (Bou Bhat) Reception", "bn": "ওয়ালিমাহ্ ও প্রীতিভোজ" },
            "timestamp": "2026-12-20T19:30:00+06:00",
            "venue_name": "The Westin Grand Ballroom",
            "address": "Gulshan-2, Dhaka",
            "dress_code": { "en": "Pastel Elegance", "bn": "মার্জিত পেস্টেল পোশাক" },
            "map_url": "https://maps.google.com/?q=The+Westin+Dhaka"
          }
        ]
      }
    },
    {
      "id": "sec-rsvp",
      "type": "rsvp_form",
      "order": 5,
      "enabled": true,
      "content": {
        "headline": {
          "en": "Kindly Respond (RSVP)",
          "bn": "আপনার আগমন নিশ্চিত করুন"
        },
        "deadline_date": "2026-12-10",
        "allow_plus_ones": true,
        "max_plus_ones": 4,
        "enable_sub_event_selection": true,
        "success_message": {
          "en": "Thank you! We eagerly look forward to celebrating with you.",
          "bn": "ধন্যবাদ! আমরা সানন্দে আপনার আগমনের অপেক্ষায় রইলাম।"
        }
      }
    },
    {
      "id": "sec-gifting",
      "type": "gifting_hub",
      "order": 6,
      "enabled": true,
      "content": {
        "headline": {
          "en": "Wedding Blessings & Gift Fund",
          "bn": "আশীর্বাদ ও শুভেচ্ছা উপহার"
        },
        "note": {
          "en": "Your presence and prayers are our greatest gift. Should you wish to honor us with a gesture:",
          "bn": "আপনাদের আন্তরিক দোয়া ও উপস্থিতিই আমাদের সেরা উপহার। তবুই কেউ স্নেহাশীর্বাদ পাঠাতে চাইলে:"
        },
        "bkash_number": "01711-XXXXXX (Personal / Send Money)",
        "nagad_number": "01811-XXXXXX (Personal)"
      }
    }
  ]
}
```

---

*This concludes Phase 5. With the Template Engine and JSON contracts established, we proceed to Phase 6: Technical Architecture.*
