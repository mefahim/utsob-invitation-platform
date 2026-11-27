<?php

namespace App\Services\Recipient;

class ContactNormalizer
{
    /**
     * Normalize a phone number to E.164 international standard.
     */
    public function normalizePhone(?string $phone): ?string
    {
        if ($phone === null || trim($phone) === '') {
            return null;
        }

        $cleaned = trim($phone);

        // Strip everything except digits and leading '+'
        $hasPlus = str_starts_with($cleaned, '+');
        $digitsOnly = preg_replace('/[^\d]/', '', $cleaned);

        if (empty($digitsOnly)) {
            return null;
        }

        // Handle Bangladesh standard format (11 digits starting with '01')
        if (str_starts_with($digitsOnly, '01') && strlen($digitsOnly) === 11) {
            return '+88' . $digitsOnly;
        }

        // Handle Bangladesh standard format starting with '8801' (13 digits)
        if (str_starts_with($digitsOnly, '8801') && strlen($digitsOnly) === 13) {
            return '+' . $digitsOnly;
        }

        // Handle double-zero international prefix '00'
        if (str_starts_with($digitsOnly, '00')) {
            return '+' . substr($digitsOnly, 2);
        }

        if ($hasPlus) {
            return '+' . $digitsOnly;
        }

        // Default to plus prefixed digits if at least 7 digits
        if (strlen($digitsOnly) >= 7) {
            return '+' . $digitsOnly;
        }

        return $digitsOnly;
    }

    /**
     * Normalize an email address.
     */
    public function normalizeEmail(?string $email): ?string
    {
        if ($email === null || trim($email) === '') {
            return null;
        }

        $normalized = strtolower(trim($email));

        return filter_var($normalized, FILTER_VALIDATE_EMAIL) ? $normalized : null;
    }
}
