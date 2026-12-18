<?php

namespace App\Support;

/**
 * Google tag settings (see partials/analytics and partials/consent-banner).
 * GTM_CONTAINER_ID set → Google Tag Manager; otherwise GA_MEASUREMENT_ID → plain gtag.js.
 * Nothing loads outside production.
 */
class Analytics
{
    public static function gaId(): ?string
    {
        return config('services.google_analytics.measurement_id') ?: null;
    }

    public static function gtmId(): ?string
    {
        return config('services.google_tag_manager.container_id') ?: null;
    }

    public static function enabled(): bool
    {
        return app()->isProduction() && (self::gaId() || self::gtmId());
    }

    /** Signed-in admins browsing the site are tagged traffic_type=internal for the GA filter. */
    public static function internal(): bool
    {
        return auth()->check();
    }

    public static function enhancedConversions(): bool
    {
        return (bool) config('services.google_analytics.enhanced_conversions');
    }
}
