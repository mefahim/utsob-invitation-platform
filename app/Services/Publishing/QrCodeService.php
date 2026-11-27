<?php

namespace App\Services\Publishing;

use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

class QrCodeService
{
    /**
     * Generate an SVG data URI suitable for <img> src or downloads.
     *
     * @param string $url
     * @return string Data URI (data:image/svg+xml;base64,...)
     */
    public function generateDataUri(string $url): string
    {
        $options = new QROptions([
            'connectPaths' => true,
            'outputBase64' => true,
            'svgAddXmlHeader' => true,
        ]);

        return (new QRCode($options))->render($url);
    }

    /**
     * Generate raw SVG markup string.
     *
     * @param string $url
     * @return string Raw SVG markup
     */
    public function generateRawSvg(string $url): string
    {
        $options = new QROptions([
            'connectPaths' => true,
            'outputBase64' => false,
            'svgAddXmlHeader' => true,
        ]);

        return (new QRCode($options))->render($url);
    }
}
