<?php

namespace App\Http\Controllers;

use App\Services\FaviconSettings;

class FaviconController extends Controller
{
    public function show(string $slot, string $version, FaviconSettings $favicons)
    {
        $value = $favicons->values()[$slot] ?? abort(404);
        abort_unless(hash_equals($value['checksum'], $version), 404);
        return response($favicons->bytes($slot), 200, ['Content-Type' => $value['mime'], 'Cache-Control' => 'public, max-age=31536000, immutable', 'X-Content-Type-Options' => 'nosniff']);
    }

    public function ico(FaviconSettings $favicons)
    {
        return response($favicons->bytes('ico'), 200, ['Content-Type' => 'image/x-icon', 'Cache-Control' => 'no-cache, max-age=0, must-revalidate', 'X-Content-Type-Options' => 'nosniff']);
    }

    /** Stable discovery URL for search engines; it always serves the active 512px icon. */
    public function siteIcon(FaviconSettings $favicons)
    {
        return response($favicons->bytes('android_512'), 200, ['Content-Type' => 'image/png', 'Cache-Control' => 'no-cache, max-age=0, must-revalidate', 'X-Content-Type-Options' => 'nosniff']);
    }

    public function manifest(FaviconSettings $favicons)
    {
        $icons = collect(['android_192', 'android_512'])->map(fn (string $slot) => ['src' => $favicons->url($slot), 'sizes' => FaviconSettings::SLOTS[$slot]['width'].'x'.FaviconSettings::SLOTS[$slot]['height'], 'type' => 'image/png', 'purpose' => 'any'])->all();
        return response(json_encode(['name' => 'Top Halal', 'short_name' => 'Top Halal', 'icons' => $icons], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE), 200, ['Content-Type' => 'application/manifest+json; charset=UTF-8', 'Cache-Control' => 'no-cache, max-age=0, must-revalidate', 'X-Content-Type-Options' => 'nosniff']);
    }
}
