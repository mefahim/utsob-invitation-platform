<?php

namespace App\Services\Publishing;

use App\Models\Event;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class OpenGraphCardGenerator
{
    protected int $width = 1200;
    protected int $height = 630;

    /**
     * Generate an OpenGraph 1200x630 social card for the given event.
     *
     * @param Event $event
     * @return string Public URL of the generated image
     */
    public function generate(Event $event): string
    {
        // Ensure storage directory exists
        if (! Storage::disk('public')->exists('media/og')) {
            Storage::disk('public')->makeDirectory('media/og');
        }

        $image = imagecreatetruecolor($this->width, $this->height);
        imagealphablending($image, true);
        imagesavealpha($image, true);

        // 1. Resolve Theme Colors
        $theme = $event->payload_data['theme']['colors'] ?? [];
        $primaryHex = $theme['primary'] ?? '#4A1521';
        $goldHex = $theme['accent'] ?? '#D4AF37';

        $bgRgb = $this->hexToRgb($primaryHex, [74, 21, 33]);
        $goldRgb = $this->hexToRgb($goldHex, [212, 175, 55]);
        $creamRgb = [255, 253, 249];
        $softGoldRgb = [238, 220, 154];

        $bgColor = imagecolorallocate($image, $bgRgb[0], $bgRgb[1], $bgRgb[2]);
        $goldColor = imagecolorallocate($image, $goldRgb[0], $goldRgb[1], $goldRgb[2]);
        $creamColor = imagecolorallocate($image, $creamRgb[0], $creamRgb[1], $creamRgb[2]);
        $softGoldColor = imagecolorallocate($image, $softGoldRgb[0], $softGoldRgb[1], $softGoldRgb[2]);

        // 2. Fill Background
        imagefilledrectangle($image, 0, 0, $this->width, $this->height, $bgColor);

        // 3. Draw Luxury Double Gold Ornamental Borders
        $this->drawBorders($image, $goldColor, $softGoldColor);

        // 4. Resolve Fonts
        $playfairFont = resource_path('fonts/PlayfairDisplay.ttf');
        $bengaliFont = resource_path('fonts/HindSiliguri.ttf');
        $hasPlayfair = file_exists($playfairFont);
        $hasBengali = file_exists($bengaliFont);

        // 5. Draw Seal / Crest Medallion at Top Center
        $this->drawCrest($image, 600, 115, $goldColor, $softGoldColor, $bgColor, $hasBengali ? $bengaliFont : null);

        // 6. Header Tagline / Kicker
        $kicker = 'YOU ARE CORDIALLY INVITED TO CELEBRATE';
        if ($hasPlayfair) {
            $this->drawCenteredText($image, 13, 195, $softGoldColor, $playfairFont, $kicker);
        } else {
            $this->drawFallbackCenteredText($image, 3, 190, $softGoldColor, $kicker);
        }

        // 7. Event Title (English)
        $title = $event->title ?: 'Celebration Invitation';
        $title = Str::limit($title, 45, '...');
        if ($hasPlayfair) {
            $this->drawCenteredText($image, 36, 265, $creamColor, $playfairFont, $title);
        } else {
            $this->drawFallbackCenteredText($image, 5, 250, $creamColor, $title);
        }

        // 8. Bengali Title (if available)
        $heroContent = $this->getHeroSectionContent($event);
        $titleBn = $heroContent['title_bn'] ?? '';
        $currentY = 270;

        if (! empty($titleBn)) {
            $titleBn = Str::limit($titleBn, 50, '...');
            if ($hasBengali) {
                $this->drawCenteredText($image, 26, 325, $softGoldColor, $bengaliFont, $titleBn);
                $currentY = 335;
            } elseif ($hasPlayfair) {
                $currentY = 280;
            }
        }

        // 9. Honorees / Hosts
        $honorees = $heroContent['honorees'] ?? '';
        if (! empty($honorees)) {
            $honoreesText = 'Honoring: ' . Str::limit($honorees, 55, '...');
            $currentY += 45;
            if ($hasPlayfair) {
                $this->drawCenteredText($image, 18, $currentY, $creamColor, $playfairFont, $honoreesText);
            } else {
                $this->drawFallbackCenteredText($image, 4, $currentY - 10, $creamColor, $honoreesText);
            }
        }

        // 10. Date & Venue Details Bar
        $dateStr = $heroContent['date'] ?? ($event->primary_date ? $event->primary_date->format('l, F j, Y') : '');
        $venueStr = $heroContent['venue'] ?? '';

        $details = [];
        if (! empty($dateStr)) {
            $details[] = $dateStr;
        }
        if (! empty($venueStr)) {
            $details[] = $venueStr;
        }

        if (! empty($details)) {
            $detailsLine = implode('  •  ', $details);
            $detailsLine = Str::limit($detailsLine, 75, '...');
            $currentY += 50;
            if ($hasPlayfair) {
                $this->drawCenteredText($image, 16, $currentY, $softGoldColor, $playfairFont, $detailsLine);
            } else {
                $this->drawFallbackCenteredText($image, 3, $currentY - 10, $softGoldColor, $detailsLine);
            }
        }

        // 11. Footer Divider Flourish & Brand Signature
        $this->drawFooterFlourish($image, $goldColor, $softGoldColor, $hasBengali ? $bengaliFont : null);

        // 12. Write JPEG File to Public Storage
        $filename = "media/og/{$event->slug}.jpg";
        $absolutePath = storage_path("app/public/{$filename}");

        imagejpeg($image, $absolutePath, 92);
        imagedestroy($image);

        return asset("storage/{$filename}");
    }

    /**
     * Draw decorative gold borders and corner ornaments.
     */
    protected function drawBorders($image, int $goldColor, int $softGoldColor): void
    {
        // Outer border
        imagesetthickness($image, 3);
        imagerectangle($image, 32, 32, $this->width - 32, $this->height - 32, $goldColor);

        // Inset fine border
        imagesetthickness($image, 1);
        imagerectangle($image, 44, 44, $this->width - 44, $this->height - 44, $softGoldColor);

        // Corner Diamond Rosettes
        $corners = [
            [38, 38],
            [$this->width - 38, 38],
            [38, $this->height - 38],
            [$this->width - 38, $this->height - 38],
        ];

        foreach ($corners as [$cx, $cy]) {
            $this->drawDiamond($image, $cx, $cy, 6, $goldColor);
        }
    }

    /**
     * Draw the celebratory 'উ' crest seal at top center.
     */
    protected function drawCrest($image, int $cx, int $cy, int $goldColor, int $softGoldColor, int $bgColor, ?string $bengaliFont): void
    {
        // Outer decorative ring
        imagesetthickness($image, 2);
        imagearc($image, $cx, $cy, 76, 76, 0, 360, $goldColor);

        // Inner filled circle
        imagefilledellipse($image, $cx, $cy, 68, 68, $goldColor);
        imagefilledellipse($image, $cx, $cy, 62, 62, $bgColor);

        // Monogram letter
        if ($bengaliFont && file_exists($bengaliFont)) {
            $bbox = imagettfbbox(26, 0, $bengaliFont, 'উ');
            $textWidth = abs($bbox[4] - $bbox[0]);
            $textHeight = abs($bbox[5] - $bbox[1]);
            $tx = (int) ($cx - ($textWidth / 2));
            $ty = (int) ($cy + ($textHeight / 2) - 2);
            imagettftext($image, 26, 0, $tx, $ty, $goldColor, $bengaliFont, 'উ');
        } else {
            $this->drawFallbackCenteredText($image, 5, $cy - 8, $goldColor, 'U');
        }
    }

    /**
     * Draw the footer divider line and UTSOB brand mark.
     */
    protected function drawFooterFlourish($image, int $goldColor, int $softGoldColor, ?string $bengaliFont): void
    {
        $lineY = 540;

        // Divider lines with central diamond
        imagesetthickness($image, 1);
        imageline($image, 280, $lineY, 560, $lineY, $softGoldColor);
        imageline($image, 640, $lineY, 920, $lineY, $softGoldColor);
        $this->drawDiamond($image, 600, $lineY, 5, $goldColor);

        // Footer Brand Signature
        $brandText = 'UTSOB • উৎসব   |   Digital Celebration Studio';
        if ($bengaliFont && file_exists($bengaliFont)) {
            $this->drawCenteredText($image, 12, 575, $softGoldColor, $bengaliFont, $brandText);
        } else {
            $this->drawFallbackCenteredText($image, 2, 565, $softGoldColor, 'UTSOB   |   Digital Celebration Studio');
        }
    }

    /**
     * Helper to draw a centered string using FreeType.
     */
    protected function drawCenteredText($image, float $size, int $y, int $color, string $fontPath, string $text): void
    {
        $bbox = imagettfbbox($size, 0, $fontPath, $text);
        $textWidth = abs($bbox[4] - $bbox[0]);
        $x = (int) (($this->width - $textWidth) / 2);
        imagettftext($image, $size, 0, $x, $y, $color, $fontPath, $text);
    }

    /**
     * Fallback centered text using built-in GD font.
     */
    protected function drawFallbackCenteredText($image, int $font, int $y, int $color, string $text): void
    {
        $fontWidth = imagefontwidth($font);
        $textWidth = $fontWidth * strlen($text);
        $x = (int) (($this->width - $textWidth) / 2);
        imagestring($image, $font, $x, $y, $text, $color);
    }

    /**
     * Draw a filled diamond motif.
     */
    protected function drawDiamond($image, int $cx, int $cy, int $r, int $color): void
    {
        $points = [
            $cx, $cy - $r,
            $cx + $r, $cy,
            $cx, $cy + $r,
            $cx - $r, $cy,
        ];
        imagefilledpolygon($image, $points, $color);
    }

    /**
     * Convert Hex string to RGB triplet.
     *
     * @param string $hex
     * @param array{0: int, 1: int, 2: int} $fallback
     * @return array{0: int, 1: int, 2: int}
     */
    protected function hexToRgb(string $hex, array $fallback): array
    {
        $hex = ltrim($hex, '#');
        if (strlen($hex) === 3) {
            $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
        }

        if (strlen($hex) !== 6 || ! ctype_xdigit($hex)) {
            return $fallback;
        }

        return [
            hexdec(substr($hex, 0, 2)),
            hexdec(substr($hex, 2, 2)),
            hexdec(substr($hex, 4, 2)),
        ];
    }

    /**
     * Extract hero header content safely from payload.
     *
     * @param Event $event
     * @return array<string, mixed>
     */
    protected function getHeroSectionContent(Event $event): array
    {
        $sections = $event->payload_data['sections'] ?? [];
        foreach ($sections as $section) {
            if (($section['type'] ?? '') === 'hero_header') {
                return $section['content'] ?? [];
            }
        }

        return [];
    }
}
