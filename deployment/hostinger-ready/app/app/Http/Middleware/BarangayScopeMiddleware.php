<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class BarangayScopeMiddleware
{
    /**
     * Handle an incoming request.
     *
     * Ensures users can only access data from their assigned barangay
     * unless they have elevated permissions.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();
        
        if (!$user) {
            return redirect()->route('login');
        }

        // Check if user is accessing barangay-specific data
        $requestedBarangayCode = $this->extractBarangayFromRequest($request);
        
        if ($requestedBarangayCode && !$this->canAccessBarangay($user, $requestedBarangayCode)) {
            Log::warning('Unauthorized barangay access attempt', [
                'user_id' => $user->id,
                'user_email' => $user->email,
                'user_barangay' => $user->barangay_code,
                'requested_barangay' => $requestedBarangayCode,
                'ip' => $request->ip(),
                'url' => $request->fullUrl(),
            ]);

            abort(403, 'You are not authorized to access data from this barangay.');
        }

        // Add user's accessible barangay codes to request for use in controllers
        $request->merge([
            'accessible_barangay_codes' => $user->getAccessibleBarangayCodes(),
            'current_user_barangay' => $user->barangay_code,
        ]);

        return $next($request);
    }

    /**
     * Extract barangay code from the request.
     */
    private function extractBarangayFromRequest(Request $request): ?string
    {
        // Check route parameters
        if ($request->route('barangay_code')) {
            return $request->route('barangay_code');
        }

        if ($request->route('barangay')) {
            return $request->route('barangay');
        }

        // Check query parameters
        if ($request->query('barangay_code')) {
            return $request->query('barangay_code');
        }

        if ($request->query('barangay')) {
            return $request->query('barangay');
        }

        // Check form data
        if ($request->input('barangay_code')) {
            return $request->input('barangay_code');
        }

        return null;
    }

    /**
     * Check if user can access the specified barangay.
     */
    private function canAccessBarangay($user, string $barangayCode): bool
    {
        // Super admin and admin can access all barangays
        if ($user->hasRole(['super_admin', 'admin'])) {
            return true;
        }

        // Check if user can access this specific barangay
        return $user->canAccessBarangay($barangayCode);
    }
}
