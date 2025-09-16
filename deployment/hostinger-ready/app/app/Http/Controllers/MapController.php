<?php

namespace App\Http\Controllers;

use App\Services\MapDataService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

/**
 * MapController
 * 
 * Controller for handling map-related API endpoints and views.
 * Provides data for the interactive Manila barangay map with 
 * role-based access control and real-time statistics.
 */
class MapController extends Controller
{
    /**
     * MapDataService instance
     */
    protected MapDataService $mapDataService;

    /**
     * Constructor
     */
    public function __construct(MapDataService $mapDataService)
    {
        $this->mapDataService = $mapDataService;
        
        // Apply authentication middleware
        $this->middleware('auth');
        
        // Apply role-based middleware for certain actions
        $this->middleware('role:admin|super_admin')->only(['clearCache', 'getSystemStats']);
    }

    /**
     * Display the main map view
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $user = Auth::user();
        
        // Get basic map data for initial load
        $mapData = $this->mapDataService->getMapData();
        
        return view('map.index', [
            'mapData' => $mapData,
            'userRole' => $user->getRoleNames()->first(),
            'userBarangay' => $user->barangay_id,
            'canViewAllDistricts' => $user->hasRole(['admin', 'super_admin'])
        ]);
    }

    /**
     * Get comprehensive map data for API consumption
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getMapData(Request $request): JsonResponse
    {
        try {
            $options = $request->only(['districts', 'includePrograms', 'dateRange']);
            
            $mapData = $this->mapDataService->getMapData($options);
            
            return response()->json([
                'success' => true,
                'data' => $mapData
            ]);
            
        } catch (\Exception $e) {
            Log::error('Map data retrieval failed', [
                'error' => $e->getMessage(),
                'user_id' => Auth::id(),
                'request_data' => $request->all()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Unable to retrieve map data',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }

    /**
     * Get barangay-specific statistics
     *
     * @param Request $request
     * @param int $barangayId
     * @return JsonResponse
     */
    public function getBarangayStats(Request $request, int $barangayId): JsonResponse
    {
        try {
            $user = Auth::user();
            
            // Check if user has access to this barangay using enhanced role system
            $barangay = \App\Models\Barangay::find($barangayId);
            if ($barangay && !$user->canAccessBarangay($barangay->code)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Access denied to this barangay',
                    'error' => 'Insufficient permissions'
                ], 403);
            }
            
            $stats = $this->mapDataService->getBarangayRealTimeStats($barangayId);
            
            return response()->json([
                'success' => true,
                'data' => $stats
            ]);
            
        } catch (\Exception $e) {
            Log::error('Barangay stats retrieval failed', [
                'error' => $e->getMessage(),
                'barangay_id' => $barangayId,
                'user_id' => Auth::id()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Unable to retrieve barangay statistics'
            ], 500);
        }
    }

    /**
     * Get comparative statistics between multiple barangays
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getComparativeStats(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'barangay_ids' => 'required|array|min:2|max:10',
            'barangay_ids.*' => 'integer|exists:barangays,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid request parameters',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $user = Auth::user();
            $barangayIds = $request->input('barangay_ids');
            
            // Filter barangays based on user access
            if ($user->hasRole(['encoder', 'approver']) && $user->barangay_id) {
                $barangayIds = array_filter($barangayIds, function ($id) use ($user) {
                    return $id === $user->barangay_id;
                });
                
                if (empty($barangayIds)) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Access denied to requested barangays'
                    ], 403);
                }
            }
            
            $comparison = $this->mapDataService->getComparativeStats($barangayIds);
            
            return response()->json([
                'success' => true,
                'data' => $comparison
            ]);
            
        } catch (\Exception $e) {
            Log::error('Comparative stats retrieval failed', [
                'error' => $e->getMessage(),
                'barangay_ids' => $request->input('barangay_ids'),
                'user_id' => Auth::id()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Unable to retrieve comparative statistics'
            ], 500);
        }
    }

    /**
     * Get district summary data
     *
     * @param Request $request
     * @param string $district
     * @return JsonResponse
     */
    public function getDistrictSummary(Request $request, string $district): JsonResponse
    {
        try {
            $user = Auth::user();
            
            // Check district access based on user role
            if ($user->hasRole(['encoder', 'approver']) && $user->barangay_id) {
                $userBarangay = $user->barangay;
                if ($userBarangay && $userBarangay->district !== $district) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Access denied to this district'
                    ], 403);
                }
            }
            
            $mapData = $this->mapDataService->getMapData(['district' => $district]);
            $districtData = $mapData['districts'][$district] ?? null;
            
            if (!$districtData) {
                return response()->json([
                    'success' => false,
                    'message' => 'District not found'
                ], 404);
            }
            
            // Get barangays in this district
            $barangaysInDistrict = collect($mapData['barangays'])
                ->where('district', $district)
                ->values();
            
            return response()->json([
                'success' => true,
                'data' => [
                    'district' => $districtData,
                    'barangays' => $barangaysInDistrict,
                    'summary' => [
                        'barangay_count' => $barangaysInDistrict->count(),
                        'total_population' => $barangaysInDistrict->sum('population.total'),
                        'total_households' => $barangaysInDistrict->sum('households.total'),
                        'average_density' => $barangaysInDistrict->avg('population.density_per_hectare')
                    ]
                ]
            ]);
            
        } catch (\Exception $e) {
            Log::error('District summary retrieval failed', [
                'error' => $e->getMessage(),
                'district' => $district,
                'user_id' => Auth::id()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Unable to retrieve district summary'
            ], 500);
        }
    }


    /**
     * Clear map data cache (admin only)
     *
     * @param Request $request
     * @return JsonResponse
     */
    /**
     * Get progressive data for viewport optimization
     */
    public function getProgressiveData(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'bounds.north' => 'required|numeric',
                'bounds.south' => 'required|numeric',
                'bounds.east' => 'required|numeric',
                'bounds.west' => 'required|numeric',
                'zoom' => 'required|integer|min:1|max:18',
                'granularity' => 'required|string|in:district,barangay,detailed,full',
                'maxItems' => 'integer|min:10|max:2000'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid request parameters',
                    'errors' => $validator->errors()
                ], 422);
            }

            $bounds = $request->input('bounds');
            $zoom = $request->input('zoom');
            $granularity = $request->input('granularity');
            $maxItems = $request->input('maxItems', 500);

            // Get progressive data based on parameters
            $data = $this->mapDataService->getProgressiveMapData([
                'bounds' => $bounds,
                'zoom' => $zoom,
                'granularity' => $granularity,
                'maxItems' => $maxItems
            ]);

            return response()->json([
                'success' => true,
                'data' => $data,
                'metadata' => [
                    'bounds' => $bounds,
                    'zoom' => $zoom,
                    'granularity' => $granularity,
                    'itemCount' => count($data['districts'] ?? []),
                    'timestamp' => now()->toISOString()
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Progressive data loading failed', [
                'error' => $e->getMessage(),
                'bounds' => $request->input('bounds'),
                'user_id' => Auth::id()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to load progressive data',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }

    public function clearCache(Request $request): JsonResponse
    {
        try {
            $this->mapDataService->clearCache();
            
            Log::info('Map data cache cleared', [
                'user_id' => Auth::id(),
                'timestamp' => now()
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Map data cache cleared successfully'
            ]);
            
        } catch (\Exception $e) {
            Log::error('Cache clearing failed', [
                'error' => $e->getMessage(),
                'user_id' => Auth::id()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to clear cache'
            ], 500);
        }
    }

    /**
     * Get system statistics (admin only)
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getSystemStats(Request $request): JsonResponse
    {
        try {
            $mapData = $this->mapDataService->getMapData();
            
            // Calculate system-wide statistics
            $systemStats = [
                'data_coverage' => $mapData['summary']['data_coverage'],
                'total_barangays' => $mapData['summary']['total_barangays'],
                'total_population' => $mapData['summary']['total_population'],
                'total_households' => $mapData['summary']['total_households'],
                'districts' => count($mapData['districts']),
                'last_updated' => $mapData['lastUpdated'],
                'cache_status' => 'active',
                'api_version' => '1.0'
            ];
            
            return response()->json([
                'success' => true,
                'data' => $systemStats
            ]);
            
        } catch (\Exception $e) {
            Log::error('System stats retrieval failed', [
                'error' => $e->getMessage(),
                'user_id' => Auth::id()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Unable to retrieve system statistics'
            ], 500);
        }
    }

    /**
     * Export map data in various formats
     *
     * @param Request $request
     * @return mixed
     */
    public function exportMapData(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'format' => 'required|in:json,csv,kml,geojson',
            'districts' => 'array',
            'include_demographics' => 'boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid export parameters',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $format = $request->input('format');
            $options = $request->only(['districts', 'include_demographics']);
            
            $mapData = $this->mapDataService->getMapData($options);
            
            switch ($format) {
                case 'json':
                    return response()->json($mapData)
                        ->header('Content-Disposition', 'attachment; filename="manila_map_data.json"');
                    
                case 'csv':
                    return $this->exportToCsv($mapData);
                    
                case 'kml':
                    return $this->exportToKml($mapData);
                    
                case 'geojson':
                    return $this->exportToGeoJson($mapData);
                    
                default:
                    return response()->json([
                        'success' => false,
                        'message' => 'Unsupported export format'
                    ], 400);
            }
            
        } catch (\Exception $e) {
            Log::error('Map data export failed', [
                'error' => $e->getMessage(),
                'format' => $request->input('format'),
                'user_id' => Auth::id()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Export operation failed'
            ], 500);
        }
    }

    /**
     * Export map data to CSV format
     *
     * @param array $mapData
     * @return \Illuminate\Http\Response
     */
    protected function exportToCsv(array $mapData)
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="manila_barangays.csv"',
        ];

        $callback = function () use ($mapData) {
            $file = fopen('php://output', 'w');
            
            // CSV headers
            fputcsv($file, [
                'Barangay Name', 'Code', 'District', 'Legislative District',
                'Population', 'Households', 'Area (hectares)', 'Density',
                'Latitude', 'Longitude', 'Contact Number', 'Email'
            ]);
            
            // Data rows
            foreach ($mapData['barangays'] as $barangay) {
                fputcsv($file, [
                    $barangay['name'],
                    $barangay['code'],
                    $barangay['district'],
                    $barangay['legislative_district'],
                    $barangay['population']['total'],
                    $barangay['households']['total'],
                    $barangay['area_hectares'],
                    $barangay['population']['density_per_hectare'],
                    $barangay['coordinates']['latitude'],
                    $barangay['coordinates']['longitude'],
                    $barangay['contact']['phone'] ?? '',
                    $barangay['contact']['email'] ?? ''
                ]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export map data to KML format
     *
     * @param array $mapData
     * @return \Illuminate\Http\Response
     */
    protected function exportToKml(array $mapData)
    {
        // This would use the KMLService if available
        // For now, return a simple response
        return response()->json([
            'success' => false,
            'message' => 'KML export not yet implemented'
        ], 501);
    }

    /**
     * Export map data to GeoJSON format
     *
     * @param array $mapData
     * @return \Illuminate\Http\JsonResponse
     */
    protected function exportToGeoJson(array $mapData)
    {
        $features = [];
        
        foreach ($mapData['barangays'] as $barangay) {
            $features[] = [
                'type' => 'Feature',
                'geometry' => [
                    'type' => 'Point',
                    'coordinates' => [
                        $barangay['coordinates']['longitude'],
                        $barangay['coordinates']['latitude']
                    ]
                ],
                'properties' => [
                    'name' => $barangay['name'],
                    'code' => $barangay['code'],
                    'district' => $barangay['district'],
                    'population' => $barangay['population']['total'],
                    'households' => $barangay['households']['total']
                ]
            ];
        }
        
        $geoJson = [
            'type' => 'FeatureCollection',
            'features' => $features
        ];
        
        return response()->json($geoJson)
            ->header('Content-Disposition', 'attachment; filename="manila_barangays.geojson"');
    }

    /**
     * Search barangays and districts
     */
    public function searchBarangays(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'query' => 'required|string|min:2|max:100',
                'types' => 'array',
                'types.*' => 'string|in:barangay,district,population,household',
                'limit' => 'integer|min:1|max:50'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid search parameters',
                    'errors' => $validator->errors()
                ], 422);
            }

            $query = $request->input('query');
            $types = $request->input('types', ['barangay', 'district']);
            $limit = $request->input('limit', 20);

            // Perform search using MapDataService
            $results = $this->mapDataService->searchMapData([
                'query' => $query,
                'types' => $types,
                'limit' => $limit,
                'user' => Auth::user()
            ]);

            return response()->json([
                'success' => true,
                'results' => $results,
                'query' => $query,
                'total_results' => count($results)
            ]);

        } catch (\Exception $e) {
            Log::error('Map search failed', [
                'error' => $e->getMessage(),
                'query' => $request->input('query'),
                'user_id' => Auth::id()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Search failed. Please try again.',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }

    /**
     * Get search suggestions
     */
    public function getSearchSuggestions(): JsonResponse
    {
        try {
            $suggestions = $this->mapDataService->getSearchSuggestions(Auth::user());

            return response()->json([
                'success' => true,
                'suggestions' => $suggestions
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to load search suggestions', [
                'error' => $e->getMessage(),
                'user_id' => Auth::id()
            ]);

            return response()->json([
                'success' => false,
                'suggestions' => []
            ]);
        }
    }
}
