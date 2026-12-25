<?php

/**
 * Response hardening headers for the whole CMS: the public site and the admin panel.
 * Kept generic so any site built on this core reuses it; the public policy lists only
 * the few off-site frames the templates actually embed (Google Maps, YouTube privacy mode).
 */
final class CmsSecurityHeaders
{
    // Headers every response carries, panel and public site alike.
    private const COMMON = [
        'X-Content-Type-Options' => 'nosniff',
        'X-Frame-Options' => 'SAMEORIGIN',
        'Referrer-Policy' => 'strict-origin-when-cross-origin',
        'Cross-Origin-Opener-Policy' => 'same-origin',
        'Permissions-Policy' => 'geolocation=(), microphone=(), camera=(), payment=(), usb=()',
    ];

    private static ?string $nonce = null;

    /** One random value per request, for the single inline bootstrap script in the public layout. */
    public static function nonce(): string
    {
        return self::$nonce ??= base64_encode(random_bytes(16));
    }

    /**
     * Sends the shared headers. On the public site it also sends a content security policy;
     * the panel skips it so the bundled rich text editor keeps working.
     */
    public static function send(bool $publicSite = false): void
    {
        if (headers_sent()) { return; }
        foreach (self::COMMON as $name => $value) {
            header($name . ': ' . $value);
        }
        if ($publicSite) {
            header('Content-Security-Policy: ' . self::policy());
        }
    }

    private static function policy(): string
    {
        return implode('; ', [
            "default-src 'self'",
            "base-uri 'self'",
            "object-src 'none'",
            "img-src 'self' data:",
            "font-src 'self'",
            "style-src 'self' 'unsafe-inline'",
            "script-src 'self' 'nonce-" . self::nonce() . "'",
            "connect-src 'self'",
            "frame-src https://www.youtube-nocookie.com https://www.google.com https://maps.google.com",
            "form-action 'self' https://www.google.com",
            "frame-ancestors 'self'",
        ]);
    }
}
