<?php

use App\Support\Localization;

if (! function_exists('lroute')) {
    /** Localized route URL: lroute('about') → /about or /ar/about. */
    function lroute(string $name, mixed $parameters = []): string
    {
        return Localization::route($name, $parameters);
    }
}

if (! function_exists('tr')) {
    /** Pick the current (or given) locale from a {"en": …, "ar": …} value, falling back to English. */
    function tr(mixed $value, ?string $locale = null): string
    {
        if (! is_array($value)) {
            return (string) $value;
        }
        $locale ??= app()->getLocale();

        return (string) (filled($value[$locale] ?? null) ? $value[$locale] : ($value['en'] ?? ''));
    }
}
