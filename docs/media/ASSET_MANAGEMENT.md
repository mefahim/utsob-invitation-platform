# Media & Asset Management Architecture: UTSOB

**Platform Name:** **UTSOB** (উৎসব) — Free Digital Celebration & Invitation Platform  
**Document:** `docs/media/ASSET_MANAGEMENT.md`  
**Status:** Revision 01.2 Complete — Implemented & Verified  
**Date:** 2026-11-27  
**Author:** Principal Infrastructure Engineer & Security Architect  

---

## 1. Architectural Overview: Zero-Cost Media Infrastructure on Shared Hosting

Unlike venture-backed invitation platforms that rely on expensive third-party cloud media suites (Cloudinary, AWS S3, CloudFront), **UTSOB is 100% free forever** and optimized to run entirely on **Hostinger Shared Web Hosting (hPanel)** using local storage and PHP GD.

```
┌────────────────────────────────────────────────────────────────────────┐
│                   UTSOB MEDIA PROCESSING PIPELINE                      │
├────────────────────────────────────────────────────────────────────────┤
│ 1. CLIENT-SIDE CANVAS PRE-PROCESSING                                   │
│    • In-Browser HTML5 Canvas Cropper (1:1, 4:5, 16:9 Aspect Ratios)    │
│    • Pan/Zoom Touch & Pointer Controls                                 │
│    • Client-side WebP compression (target 300KB–800KB)                 │
├────────────────────────────────────────────────────────────────────────┤
│ 2. SERVER-SIDE SECURITY & METADATA STRIPPING                           │
│    • Strict finfo MIME-type verification (JPEG, PNG, WebP)             │
│    • Pixel-by-pixel GD truecolor re-sampling                           │
│    • 100% EXIF, GPS location tags, and device metadata STRIPPED        │
│    • Storage to storage/app/public/media/images/YYYY/MM/               │
├────────────────────────────────────────────────────────────────────────┤
│ 3. AMBIENT AUDIO SUBSYSTEM                                             │
│    • Curated Royalty-Free Cultural Ambient Library (Shehnai, Sitar)   │
│    • In-Studio Audition Audio Player                                   │
│    • Custom MP3/WAV/OGG uploader with Magic Byte validation (<= 5MB)   │
│    • Storage to storage/app/public/media/audio/YYYY/MM/                │
├────────────────────────────────────────────────────────────────────────┤
│ 4. DATABASE ASSET REGISTRY                                             │
│    • media_assets table tracking user_id, event_id, dimensions, bytes  │
│    • Public URL accessor via /storage/ symlink                         │
└────────────────────────────────────────────────────────────────────────┘
```

---

## 2. In-Browser HTML5 Canvas Cropper & WebP Conversion

To minimize creator bandwidth and ensure fast loading on mobile networks (3G/4G/5G in Bangladesh and worldwide):
* An HTML5 `<canvas>` element provides interactive cropping with zoom slider ($1\times$ to $3\times$) and touch pan gestures.
* Creator selects aspect ratios tailored to invitation slots:
  * **1:1 Square:** Honoree couple portraits and avatars.
  * **4:5 Portrait:** Story milestone timeline cards.
  * **16:9 Banner:** Editorial cover hero images.
* Before uploading, the image is encoded in the browser via `canvas.toBlob(blob, 'image/webp', 0.85)`. This reduces a 10MB phone camera JPEG down to **300KB–600KB** before transmission over the network.

---

## 3. Server-Side EXIF & GPS Metadata Stripping

To guarantee creator privacy and prevent geolocation leaks:
1. When an image is received by `MediaService::processAndStoreImage()`, its real MIME type is validated using PHP `finfo` (`FILEINFO_MIME_TYPE`).
2. The image is decoded into a GD image resource (`imagecreatefromjpeg`, `imagecreatefrompng`, `imagecreatefromwebp`).
3. A blank truecolor GD canvas is allocated (`imagecreatetruecolor`), preserving alpha transparency for PNG/WebP.
4. The image is re-sampled onto the clean canvas using `imagecopyresampled()`.
5. **Because GD does not copy file headers or metadata blocks, 100% of EXIF GPS coordinates, camera model info, timestamps, and embedded payloads are irrevocably stripped.**
6. The clean image is saved as WebP via `imagewebp($canvas, $path, 85)`.

---

## 4. Royalty-Free Ambient Audio & Custom MP3 Uploads

Cultural celebrations are deeply acoustic experiences. UTSOB supports subtle background audio that plays when a recipient breaks the envelope wax seal:

### A. Built-in Royalty-Free Catalog (`/api/media/ambient-library`)
* *Shehnai & Sitar Harmony* (Traditional Wedding / বিবাহ উৎসব)
* *Acoustic Morning Flute* (Morning Rituals / গায়ে হলুদ)
* *Royal Celebration Orchestral* (Grand Reception / সংবর্ধনা)
* *Gentle Sarod Sunset* (Anniversary & Milestones)
* *Modern Lo-Fi Celebration* (Birthday & Social Gala)

### B. Custom MP3/WAV/OGG Uploads
* Creators can upload their own audio track ($\le 5\text{MB}$).
* `MediaService` validates magic bytes:
  * ID3v2 tag (`ID3`) or MP3 sync frames (`0xFF 0xFB/0xF3/0xF2`).
  * WAV RIFF headers (`RIFF....WAVE`).
  * Ogg container headers (`OggS`).
* Corrupted, fake, or oversized files are rejected with HTTP 422.

---

## 5. Storage Directory Structure & Symlinks

```
storage/app/public/media/
├── images/
│   └── 2026/
│       └── 11/
│           └── [random_hash_32].webp
└── audio/
    └── 2026/
        └── 11/
            └── [random_hash_32].mp3
```
* Connected to web root via `public/storage -> storage/app/public`.
* Public URL generated via `Storage::disk('public')->url($file_path)`.

---

## 6. Automated Test Coverage (13 Tests, 100% Passing)

* `tests/Unit/MediaAssetModelTest.php`: Model casts, url accessor, `isImage()`, `isAudio()`.
* `tests/Feature/Media/ImageUploadTest.php`: WebP conversion, EXIF GPS stripping verification, size limit enforcement ($> 5\text{MB}$ rejected), spoofed MIME rejection.
* `tests/Feature/Media/AudioUploadTest.php`: Ambient audio catalog API, valid MP3 upload, corrupted file rejection, size boundary tests.
* `tests/Feature/Media/MediaAuthorizationTest.php`: Unauthenticated rejection, cross-creator isolation (403), soft-deletion permissions.
