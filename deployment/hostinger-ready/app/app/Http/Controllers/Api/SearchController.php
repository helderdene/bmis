<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\Inhabitant;
use App\Models\Household;
use App\Models\Program;
use Illuminate\Support\Facades\Auth;

class SearchController extends Controller
{
    /**
     * Global search across inhabitants, households, and programs.
     */
    public function globalSearch(Request $request): JsonResponse
    {
        $query = $request->get('q', '');
        
        if (strlen($query) < 2) {
            return response()->json([
                'inhabitants' => [],
                'households' => [],
                'programs' => []
            ]);
        }

        $user = Auth::user();
        $isAdmin = $user->hasRole(['admin', 'super_admin']);

        // Search Inhabitants
        $inhabitantsQuery = Inhabitant::query()
            ->with('barangay:id,name')
            ->where(function ($q) use ($query) {
                $q->where('first_name', 'LIKE', "%{$query}%")
                  ->orWhere('last_name', 'LIKE', "%{$query}%")
                  ->orWhere('middle_name', 'LIKE', "%{$query}%")
                  ->orWhere('inhabitant_id', 'LIKE', "%{$query}%")
                  ->orWhere('mobile', 'LIKE', "%{$query}%")
                  ->orWhere('email', 'LIKE', "%{$query}%")
                  ->orWhere('address', 'LIKE', "%{$query}%");
            });

        // Apply barangay scope if not admin
        if (!$isAdmin) {
            $inhabitantsQuery->where('barangay_id', $user->barangay_id);
        }

        $inhabitants = $inhabitantsQuery
            ->select(['id', 'first_name', 'middle_name', 'last_name', 'birth_date', 'barangay_id'])
            ->limit(10)
            ->get()
            ->map(function ($inhabitant) {
                return [
                    'id' => $inhabitant->id,
                    'full_name' => $inhabitant->full_name,
                    'initials' => strtoupper(substr($inhabitant->first_name, 0, 1) . substr($inhabitant->last_name, 0, 1)),
                    'age' => $inhabitant->age ? $inhabitant->age . '' : 'N/A',
                    'barangay_name' => $inhabitant->barangay->name ?? 'Unknown'
                ];
            });

        // Search Households
        $householdsQuery = Household::query()
            ->with('barangay:id,name')
            ->where(function ($q) use ($query) {
                $q->where('household_id', 'LIKE', "%{$query}%")
                  ->orWhere('address', 'LIKE', "%{$query}%")
                  ->orWhere('zone', 'LIKE', "%{$query}%");
            });

        // Apply barangay scope if not admin
        if (!$isAdmin) {
            $householdsQuery->where('barangay_id', $user->barangay_id);
        }

        $households = $householdsQuery
            ->select(['id', 'household_id', 'address', 'zone', 'member_count', 'barangay_id'])
            ->limit(8)
            ->get()
            ->map(function ($household) {
                return [
                    'id' => $household->id,
                    'household_id' => $household->household_id,
                    'address' => $household->address,
                    'zone' => $household->zone ? 'Zone ' . $household->zone : null,
                    'member_count' => $household->member_count,
                    'barangay_name' => $household->barangay->name ?? 'Unknown'
                ];
            });

        // Search Programs (if user has access)
        $programs = collect();
        if ($user->can('programs.view')) {
            $programsQuery = Program::query()
                ->where(function ($q) use ($query) {
                    $q->where('name', 'LIKE', "%{$query}%")
                      ->orWhere('description', 'LIKE', "%{$query}%")
                      ->orWhere('type', 'LIKE', "%{$query}%");
                });

            // Apply barangay scope if not admin
            if (!$isAdmin) {
                $programsQuery->where('barangay_id', $user->barangay_id);
            }

            $programs = $programsQuery
                ->select(['id', 'name', 'type', 'description', 'status'])
                ->where('status', 'active')
                ->limit(6)
                ->get()
                ->map(function ($program) {
                    return [
                        'id' => $program->id,
                        'name' => $program->name,
                        'type' => ucfirst($program->type),
                        'description' => substr($program->description, 0, 100) . '...'
                    ];
                });
        }

        return response()->json([
            'inhabitants' => $inhabitants,
            'households' => $households,
            'programs' => $programs
        ]);
    }

    /**
     * Get search suggestions based on query.
     */
    public function suggestions(Request $request): JsonResponse
    {
        $query = $request->get('q', '');
        
        if (strlen($query) < 2) {
            return response()->json([]);
        }

        $user = Auth::user();
        $isAdmin = $user->hasRole(['admin', 'super_admin']);

        $suggestions = [];

        // Get common search terms
        $inhabitantQuery = Inhabitant::query();
        if (!$isAdmin) {
            $inhabitantQuery->where('barangay_id', $user->barangay_id);
        }

        // First names
        $firstNames = $inhabitantQuery
            ->where('first_name', 'LIKE', "%{$query}%")
            ->distinct()
            ->pluck('first_name')
            ->take(5);

        // Last names
        $lastNames = $inhabitantQuery
            ->where('last_name', 'LIKE', "%{$query}%")
            ->distinct()
            ->pluck('last_name')
            ->take(5);

        // Zones
        $zones = Household::query()
            ->when(!$isAdmin, fn($q) => $q->where('barangay_id', $user->barangay_id))
            ->where('zone', 'LIKE', "%{$query}%")
            ->distinct()
            ->pluck('zone')
            ->take(5);

        $suggestions = $firstNames
            ->concat($lastNames)
            ->concat($zones->map(fn($zone) => "Zone {$zone}"))
            ->unique()
            ->take(10)
            ->values();

        return response()->json($suggestions);
    }
}