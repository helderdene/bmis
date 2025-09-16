<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class RateLimitMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $key = 'global'): Response
    {
        $this->checkRateLimit($request, $key);

        return $next($request);
    }

    /**
     * Check rate limit and handle violations.
     */
    private function checkRateLimit(Request $request, string $key): void
    {
        $identifier = $this->getRateLimitKey($request, $key);
        $maxAttempts = $this->getMaxAttempts($key);
        $decayMinutes = $this->getDecayMinutes($key);

        if (RateLimiter::tooManyAttempts($identifier, $maxAttempts)) {
            $this->handleRateLimitExceeded($request, $identifier, $key);
            
            $seconds = RateLimiter::availableIn($identifier);
            
            Log::warning('Rate limit exceeded', [
                'ip' => $request->ip(),
                'route' => $request->route()?->getName(),
                'key' => $key,
                'identifier' => $identifier,
                'retry_after' => $seconds,
                'user_agent' => $request->userAgent(),
            ]);

            abort(429, "Too many requests. Try again in {$seconds} seconds.");
        }

        RateLimiter::hit($identifier, $decayMinutes * 60);
    }

    /**
     * Generate rate limit key based on request and context.
     */
    private function getRateLimitKey(Request $request, string $key): string
    {
        $base = $request->ip();
        
        // Add user ID if authenticated for more specific limiting
        if (auth()->check()) {
            $base .= ':user:' . auth()->id();
        }

        // Add route-specific limiting
        if ($route = $request->route()) {
            $base .= ':route:' . $route->getName();
        }

        return "rate_limit:{$key}:{$base}";
    }

    /**
     * Get maximum attempts based on limit type.
     */
    private function getMaxAttempts(string $key): int
    {
        return match($key) {
            'login' => env('RATE_LIMIT_LOGIN_ATTEMPTS', 5),
            'api' => env('RATE_LIMIT_API_ATTEMPTS', 60),
            'import' => env('RATE_LIMIT_IMPORT_ATTEMPTS', 3),
            'report' => env('RATE_LIMIT_REPORT_ATTEMPTS', 10),
            'upload' => env('RATE_LIMIT_UPLOAD_ATTEMPTS', 20),
            default => env('RATE_LIMIT_PER_MINUTE', 60),
        };
    }

    /**
     * Get decay time in minutes based on limit type.
     */
    private function getDecayMinutes(string $key): int
    {
        return match($key) {
            'login' => 15, // 15 minutes for failed logins
            'api' => 1, // 1 minute for API calls
            'import' => 60, // 1 hour for imports
            'report' => 10, // 10 minutes for reports
            'upload' => 5, // 5 minutes for uploads
            default => 1, // 1 minute default
        };
    }

    /**
     * Handle rate limit exceeded scenarios.
     */
    private function handleRateLimitExceeded(Request $request, string $identifier, string $key): void
    {
        // Log security event for monitoring
        Log::channel('security')->warning('Rate limit exceeded - potential attack', [
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'route' => $request->route()?->getName(),
            'key' => $key,
            'identifier' => $identifier,
            'timestamp' => now(),
            'headers' => $request->headers->all(),
        ]);

        // Check for suspicious patterns
        $this->detectSuspiciousActivity($request, $key);
    }

    /**
     * Detect suspicious activity patterns.
     */
    private function detectSuspiciousActivity(Request $request, string $key): void
    {
        $suspiciousPatterns = [
            'login' => 'Potential brute force attack',
            'api' => 'Potential API abuse',
            'import' => 'Potential bulk import abuse',
            'upload' => 'Potential file upload abuse',
        ];

        if (isset($suspiciousPatterns[$key])) {
            // Count violations in the last hour
            $violationKey = "violations:{$request->ip()}:" . now()->format('Y-m-d-H');
            $violations = RateLimiter::attempts($violationKey);
            
            RateLimiter::hit($violationKey, 3600); // 1 hour decay

            $threshold = env('SUSPICIOUS_ACTIVITY_THRESHOLD', 10);
            
            if ($violations >= $threshold) {
                Log::channel('security')->critical('Suspicious activity detected', [
                    'ip' => $request->ip(),
                    'pattern' => $suspiciousPatterns[$key],
                    'violations_last_hour' => $violations,
                    'user_agent' => $request->userAgent(),
                    'recommendation' => 'Consider IP blocking',
                ]);

                // Could trigger additional security measures here:
                // - IP blocking
                // - Email alerts
                // - CAPTCHA requirements
                // - Account lockouts
            }
        }
    }
}
