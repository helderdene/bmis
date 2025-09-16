<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeadersMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Government-grade security headers
        $this->addSecurityHeaders($response);

        return $response;
    }

    /**
     * Add security headers appropriate for government applications.
     */
    private function addSecurityHeaders(Response $response): void
    {
        // Content Security Policy - Restrictive for government use
        $csp = implode('; ', [
            "default-src 'self'",
            "script-src 'self' 'unsafe-inline' 'unsafe-eval'", // Allow inline for Laravel/Vite
            "style-src 'self' 'unsafe-inline' fonts.googleapis.com",
            "font-src 'self' fonts.gstatic.com",
            "img-src 'self' data: blob:",
            "connect-src 'self'",
            "frame-src 'none'",
            "object-src 'none'",
            "base-uri 'self'",
            "form-action 'self'",
            "frame-ancestors 'none'",
            "upgrade-insecure-requests"
        ]);

        $headers = [
            // Content Security Policy
            'Content-Security-Policy' => $csp,
            
            // Prevent MIME type sniffing
            'X-Content-Type-Options' => 'nosniff',
            
            // XSS Protection
            'X-XSS-Protection' => '1; mode=block',
            
            // Prevent framing (clickjacking protection)
            'X-Frame-Options' => 'DENY',
            
            // HSTS (HTTP Strict Transport Security) - only in production with HTTPS
            'Strict-Transport-Security' => 'max-age=' . env('HSTS_MAX_AGE', 31536000) . '; includeSubDomains; preload',
            
            // Referrer Policy - limit information leakage
            'Referrer-Policy' => 'strict-origin-when-cross-origin',
            
            // Feature Policy / Permissions Policy - restrict browser features
            'Permissions-Policy' => implode(', ', [
                'geolocation=(self)',
                'camera=()',
                'microphone=()',
                'usb=()',
                'magnetometer=()',
                'gyroscope=()',
                'accelerometer=()',
                'payment=()',
                'interest-cohort=()', // Disable FLoC
            ]),
            
            // Prevent caching of sensitive pages
            'Cache-Control' => 'no-cache, no-store, must-revalidate, private',
            'Pragma' => 'no-cache',
            'Expires' => '0',
            
            // Remove server information
            'Server' => 'BMIS/1.0',
            
            // Government compliance headers
            'X-Government-App' => 'BMIS-Philippines',
            'X-Data-Privacy-Compliant' => 'RA-10173',
        ];

        // Apply headers conditionally
        foreach ($headers as $header => $value) {
            if ($this->shouldApplyHeader($header, $value)) {
                $response->headers->set($header, $value);
            }
        }

        // Remove potentially sensitive headers
        $response->headers->remove('X-Powered-By');
        $response->headers->remove('x-powered-by');
    }

    /**
     * Determine if a header should be applied based on environment and configuration.
     */
    private function shouldApplyHeader(string $header, string $value): bool
    {
        // HSTS only for HTTPS
        if ($header === 'Strict-Transport-Security' && !request()->secure()) {
            return false;
        }

        // CSP can be disabled in development if needed
        if ($header === 'Content-Security-Policy' && 
            !env('CONTENT_SECURITY_POLICY_ENABLED', true)) {
            return false;
        }

        // Cache headers only for authenticated routes
        if (str_starts_with($header, 'Cache-Control') && 
            !auth()->check()) {
            return false;
        }

        return true;
    }
}
