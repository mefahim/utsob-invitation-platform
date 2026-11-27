<?php

namespace App\Services\Auth;

use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use InvalidArgumentException;

class TotpService
{
    private const BASE32_ALPHABET = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';

    /**
     * Generate a new cryptographically secure Base32 secret key.
     */
    public function generateSecret(int $length = 16): string
    {
        $alphabet = self::BASE32_ALPHABET;
        $secret = '';
        $max = strlen($alphabet) - 1;

        for ($i = 0; $i < $length; $i++) {
            $secret .= $alphabet[random_int(0, $max)];
        }

        return $secret;
    }

    /**
     * Decode a Base32 string to binary format.
     */
    public function base32Decode(string $b32): string
    {
        $b32 = strtoupper(str_replace(' ', '', trim($b32)));
        $buffer = 0;
        $bitsLeft = 0;
        $output = '';

        for ($i = 0; $i < strlen($b32); $i++) {
            $char = $b32[$i];
            if ($char === '=') {
                break;
            }
            $val = strpos(self::BASE32_ALPHABET, $char);
            if ($val === false) {
                continue;
            }
            $buffer = ($buffer << 5) | $val;
            $bitsLeft += 5;
            if ($bitsLeft >= 8) {
                $bitsLeft -= 8;
                $output .= chr(($buffer >> $bitsLeft) & 0xFF);
            }
        }

        return $output;
    }

    /**
     * Compute the 6-digit TOTP code for a given secret at a timestamp (RFC 6238).
     */
    public function getTotpCode(string $secret, ?int $timestamp = null): string
    {
        $key = $this->base32Decode($secret);
        if (empty($key)) {
            throw new InvalidArgumentException('Invalid Base32 secret provided.');
        }

        $time = $timestamp ?? time();
        $timestep = intdiv($time, 30);

        // Pack 64-bit integer big-endian
        $binaryTime = pack('N*', 0, $timestep);
        $hash = hash_hmac('sha1', $binaryTime, $key, true);

        // Dynamic truncation
        $offset = ord(substr($hash, -1)) & 0x0F;
        $part = substr($hash, $offset, 4);
        $value = unpack('N', $part)[1] & 0x7FFFFFFF;

        return str_pad((string) ($value % 1000000), 6, '0', STR_PAD_LEFT);
    }

    /**
     * Verify a 6-digit code against the secret key with a clock drift window (RFC 6238).
     */
    public function verify(string $secret, string $code, int $discrepancy = 1, ?int $timestamp = null): bool
    {
        $cleanCode = trim($code);
        if (strlen($cleanCode) !== 6 || ! ctype_digit($cleanCode)) {
            return false;
        }

        $currentTime = $timestamp ?? time();

        for ($i = -$discrepancy; $i <= $discrepancy; $i++) {
            $checkTime = $currentTime + ($i * 30);
            try {
                $calculatedCode = $this->getTotpCode($secret, $checkTime);
                if (hash_equals($calculatedCode, $cleanCode)) {
                    return true;
                }
            } catch (\Throwable) {
                return false;
            }
        }

        return false;
    }

    /**
     * Generate the provisioning URI for authenticator apps.
     */
    public function getProvisioningUri(string $email, string $secret, string $issuer = 'UTSOB'): string
    {
        $encodedIssuer = rawurlencode($issuer);
        $encodedEmail = rawurlencode($email);

        return "otpauth://totp/{$encodedIssuer}:{$encodedEmail}?secret={$secret}&issuer={$encodedIssuer}&algorithm=SHA1&digits=6&period=30";
    }

    /**
     * Render a Base64 SVG Data URI for rendering QR code in browser.
     */
    public function getQrCodeSvg(string $provisioningUri): string
    {
        $options = new QROptions([
            'outputBase64' => true,
            'connectPaths' => true,
        ]);

        return (new QRCode($options))->render($provisioningUri);
    }
}
