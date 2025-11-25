<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Add security headers
        $response->headers->set('X-Frame-Options', 'DENY');
    // X-XSS-Protection is obsolete in modern browsers; remove to avoid false sense of security
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'geolocation=(), microphone=(), camera=()');
    // Cross-Origin Isolation hardening (without breaking existing app)
    $response->headers->set('Cross-Origin-Opener-Policy', 'same-origin');
    $response->headers->set('Cross-Origin-Resource-Policy', 'same-origin');

        // Enforce HTTPS for clients (only when HTTPS or production)
        if ($request->isSecure() || app()->environment('production')) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains; preload');
        }

        // Content Security Policy for additional XSS protection
        $csp = "default-src 'self'; " .
            // Disallow legacy plugins explicitly
            "object-src 'none'; " .
            // Scripts: self, inline (for small in-page bootstraps), allowed CDNs used
            "script-src 'self' 'unsafe-inline' https://unpkg.com https://cdn.tailwindcss.com; " .
            // Styles: self + inline + Google Fonts
            "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; " .
            // Fonts: self + Google Fonts static
            "font-src 'self' https://fonts.gstatic.com; " .
            // Images: self, data URIs (for previews), and common placeholder/CDNs used in UI
            "img-src 'self' data: https://images.unsplash.com https://placehold.co; " .
            // Explicitly allow same-origin fetch/XHR
            "connect-src 'self'; " .
            // Form posts restricted to same-origin
            "form-action 'self'; " .
            // Restrict framing to none
            "frame-ancestors 'none'; " .
            // Media (video/audio)
            "media-src 'self'; " .
            // Mitigate mixed content
            "upgrade-insecure-requests; block-all-mixed-content; " .
            // Constrain base URI
            "base-uri 'self'";

        $response->headers->set('Content-Security-Policy', $csp);

        return $response;
    }
}
