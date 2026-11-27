<?php

namespace App\Services\Studio;

use App\Models\Event;
use Illuminate\Support\Str;

class SlugService
{
    /**
     * Reserved keywords that cannot be used as event URLs.
     *
     * @var array<string>
     */
    protected array $reservedSlugs = [
        'admin',
        'api',
        'auth',
        'login',
        'logout',
        'register',
        'dashboard',
        'studio',
        'templates',
        'pricing',
        'support',
        'terms',
        'privacy',
        'sitemap',
        'robots',
        'assets',
        'storage',
        'media',
        'approval-pending',
        'account-suspended',
        'account-rejected',
        'e',
        'web',
        'app',
        'system',
        'create',
        'edit',
        'save',
        'publish',
    ];

    /**
     * Check if a given slug is reserved by the system.
     */
    public function isReserved(string $slug): bool
    {
        return in_array(Str::lower(trim($slug)), $this->reservedSlugs, true);
    }

    /**
     * Get the full array of reserved slugs.
     *
     * @return array<string>
     */
    public function getReservedSlugs(): array
    {
        return $this->reservedSlugs;
    }

    /**
     * Check if a proposed slug is valid and available.
     *
     * @param string $slug
     * @param int|null $excludeEventId
     * @return array{valid: bool, available: bool, message: string, normalized: string}
     */
    public function checkSlug(string $slug, ?int $excludeEventId = null): array
    {
        $normalized = Str::lower(trim($slug));

        // Format check: 3 to 60 characters
        if (strlen($normalized) < 3) {
            return [
                'valid' => false,
                'available' => false,
                'message' => __('URL slug must be at least 3 characters long.'),
                'normalized' => $normalized,
            ];
        }

        if (strlen($normalized) > 60) {
            return [
                'valid' => false,
                'available' => false,
                'message' => __('URL slug cannot exceed 60 characters.'),
                'normalized' => $normalized,
            ];
        }

        // Kebab-case regex: lowercase alphanumeric separated by hyphens
        if (! preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $normalized)) {
            return [
                'valid' => false,
                'available' => false,
                'message' => __('URL slug can only contain lowercase letters, numbers, and hyphens.'),
                'normalized' => $normalized,
            ];
        }

        // Reserved blacklist check
        if (in_array($normalized, $this->reservedSlugs, true)) {
            return [
                'valid' => true,
                'available' => false,
                'message' => __('This URL slug is reserved for system use. Please choose another.'),
                'normalized' => $normalized,
            ];
        }

        // Database collision check
        $query = Event::where('slug', $normalized);
        if ($excludeEventId !== null) {
            $query->where('id', '!=', $excludeEventId);
        }

        if ($query->exists()) {
            return [
                'valid' => true,
                'available' => false,
                'message' => __('This URL is already taken by another celebration.'),
                'normalized' => $normalized,
            ];
        }

        return [
            'valid' => true,
            'available' => true,
            'message' => __('This invitation URL is available!'),
            'normalized' => $normalized,
        ];
    }
}
