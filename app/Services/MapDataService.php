<?php

namespace App\Services;

use App\Models\Barangay;
use App\Models\Inhabitant;
use App\Models\Household;
use App\Models\Program;
use App\Models\ProgramBeneficiary;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

/**
 * MapDataService
 * 
 * Service for aggregating barangay statistics for map visualization.
 * Provides comprehensive demographic, household, and program data
 * for Manila's administrative districts with role-based access control.
 */
class MapDataService
{
    /**
     * Cache duration for map data (in minutes)
     */
    const CACHE_DURATION = 30;

    /**
     * Get comprehensive map data with barangay statistics
     *
     * @param array $options Configuration options
     * @return array
     */
    public function getMapData(array $options = []): array
    {
        $user = Auth::user();
        $cacheKey = $this->getCacheKey($user, $options);

        return Cache::remember($cacheKey, self::CACHE_DURATION, function () use ($user, $options) {
            // Apply role-based filtering
            $accessibleBarangays = $this->getAccessibleBarangays($user);
            $roleBasedOptions = array_merge($options, [
                'accessible_barangays' => $accessibleBarangays,
                'role_restricted' => !$this->canAccessAllBarangays($user)
            ]);

            return [
                'barangays' => $this->getBarangayStatistics($user, $roleBasedOptions),
                'districts' => $this->getDistrictSummary($user, $roleBasedOptions),
                'userRole' => $user ? $user->getRoleNames()->first() : 'guest',
                'userBarangay' => $user ? $user->barangay_code : null,
                'accessibleBarangays' => $accessibleBarangays,
                'roleRestricted' => !$this->canAccessAllBarangays($user),
                'summary' => $this->getCitySummary($user, $roleBasedOptions),
                'lastUpdated' => now()->toISOString(),
                'metadata' => $this->getMetadata()
            ];
        });
    }

    /**
     * Get accessible barangays for the current user
     */
    private function getAccessibleBarangays($user): array
    {
        if (!$user) {
            return []; // No access for guests
        }

        return $user->getAccessibleBarangayCodes();
    }

    /**
     * Check if user can access all barangays
     */
    private function canAccessAllBarangays($user): bool
    {
        if (!$user) {
            return false;
        }

        // Super admin and admin can access all barangays
        return $user->hasRole(['super_admin', 'admin']);
    }

    /**
     * Get detailed statistics for each barangay
     *
     * @param \App\Models\User|null $user
     * @param array $options
     * @return Collection
     */
    protected function getBarangayStatistics($user, array $options = []): Collection
    {
        $query = Barangay::with(['inhabitants', 'households'])
            ->where('is_active', true);

        // Apply role-based filtering
        if (isset($options['accessible_barangays']) && !empty($options['accessible_barangays'])) {
            $query->whereIn('code', $options['accessible_barangays']);
        } elseif (isset($options['role_restricted']) && $options['role_restricted']) {
            // If role is restricted but no accessible barangays, return empty collection
            return collect();
        }

        $barangays = $query->get();

        return $barangays->map(function ($barangay) use ($user, $options) {
            return $this->calculateBarangayStatistics($barangay, $user, $options);
        });
    }

    /**
     * Calculate comprehensive statistics for a single barangay
     *
     * @param \App\Models\Barangay $barangay
     * @return array
     */
    protected function calculateBarangayStatistics(Barangay $barangay, $user = null, array $options = []): array
    {
        // Population demographics
        $inhabitants = $barangay->inhabitants()->where('status', 'active');
        $totalPopulation = $inhabitants->count();
        
        // Age groups
        $ageGroups = $this->calculateAgeGroups($inhabitants);
        
        // Gender distribution
        $genderStats = $inhabitants->selectRaw('gender, COUNT(*) as count')
            ->groupBy('gender')
            ->pluck('count', 'gender')
            ->toArray();

        // Household statistics
        $households = $barangay->households()->where('status', 'active');
        $totalHouseholds = $households->count();
        
        // Household types
        $householdTypes = $households->selectRaw('household_type, COUNT(*) as count')
            ->groupBy('household_type')
            ->pluck('count', 'household_type')
            ->toArray();

        // Income brackets
        $incomeStats = $households->selectRaw('income_bracket, COUNT(*) as count')
            ->groupBy('income_bracket')
            ->pluck('count', 'income_bracket')
            ->toArray();

        // Special populations
        $specialPopulations = $this->calculateSpecialPopulations($inhabitants);

        // Program beneficiaries
        $programStats = $this->calculateProgramStatistics($barangay);

        // Voter statistics
        $voterStats = $this->calculateVoterStatistics($inhabitants);

        return [
            'id' => $barangay->id,
            'name' => $barangay->name,
            'code' => $barangay->code,
            'district' => $barangay->district,
            'legislative_district' => $barangay->legislative_district,
            'zone' => $barangay->zone,
            
            // Geographic data
            'coordinates' => [
                'latitude' => $barangay->latitude,
                'longitude' => $barangay->longitude
            ],
            'area_hectares' => $barangay->area_hectares,
            
            // Population statistics
            'population' => [
                'total' => $totalPopulation,
                'male' => $genderStats['male'] ?? 0,
                'female' => $genderStats['female'] ?? 0,
                'density_per_hectare' => $barangay->area_hectares > 0 
                    ? round($totalPopulation / $barangay->area_hectares, 2) 
                    : 0,
                'age_groups' => $ageGroups,
                'special_populations' => $specialPopulations
            ],
            
            // Household statistics
            'households' => [
                'total' => $totalHouseholds,
                'average_size' => $totalHouseholds > 0 
                    ? round($totalPopulation / $totalHouseholds, 2) 
                    : 0,
                'types' => $householdTypes,
                'income_distribution' => $incomeStats
            ],
            
            // Civic participation
            'civic' => [
                'voters' => $voterStats,
                'programs' => $programStats
            ],
            
            // Administrative info
            'contact' => [
                'address' => $barangay->barangay_hall_address,
                'phone' => $barangay->contact_number,
                'email' => $barangay->email
            ],
            
            'last_updated' => $barangay->updated_at->toISOString()
        ];
    }

    /**
     * Calculate age group distributions
     *
     * @param \Illuminate\Database\Eloquent\Builder $inhabitants
     * @return array
     */
    protected function calculateAgeGroups($inhabitants): array
    {
        $ageGroups = [
            'infants' => 0,      // 0-2 years
            'toddlers' => 0,     // 3-5 years
            'children' => 0,     // 6-12 years
            'teens' => 0,        // 13-17 years
            'young_adults' => 0, // 18-30 years
            'adults' => 0,       // 31-59 years
            'seniors' => 0       // 60+ years
        ];

        $ageCounts = $inhabitants->selectRaw('
            CASE 
                WHEN TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) BETWEEN 0 AND 2 THEN "infants"
                WHEN TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) BETWEEN 3 AND 5 THEN "toddlers"
                WHEN TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) BETWEEN 6 AND 12 THEN "children"
                WHEN TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) BETWEEN 13 AND 17 THEN "teens"
                WHEN TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) BETWEEN 18 AND 30 THEN "young_adults"
                WHEN TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) BETWEEN 31 AND 59 THEN "adults"
                WHEN TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) >= 60 THEN "seniors"
                ELSE "unknown"
            END as age_group,
            COUNT(*) as count
        ')
        ->whereNotNull('birth_date')
        ->groupByRaw('CASE 
                WHEN TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) BETWEEN 0 AND 2 THEN "infants"
                WHEN TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) BETWEEN 3 AND 5 THEN "toddlers"
                WHEN TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) BETWEEN 6 AND 12 THEN "children"
                WHEN TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) BETWEEN 13 AND 17 THEN "teens"
                WHEN TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) BETWEEN 18 AND 30 THEN "young_adults"
                WHEN TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) BETWEEN 31 AND 59 THEN "adults"
                WHEN TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) >= 60 THEN "seniors"
                ELSE "unknown"
            END')
        ->pluck('count', 'age_group')
        ->toArray();

        return array_merge($ageGroups, $ageCounts);
    }

    /**
     * Calculate special population statistics
     *
     * @param \Illuminate\Database\Eloquent\Builder $inhabitants
     * @return array
     */
    protected function calculateSpecialPopulations($inhabitants): array
    {
        return [
            'seniors' => $inhabitants->where('is_senior', true)->count(),
            'children' => $inhabitants->whereRaw('TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) < 18')->count(),
            'pwd' => $inhabitants->where('is_pwd', true)->count(),
            'indigenous' => $inhabitants->where('is_ip', true)->count(),
            'fourps_beneficiary' => $inhabitants->where('is_4ps', true)->count(),
            'voters' => $inhabitants->where('registered_voter', true)->count()
        ];
    }

    /**
     * Calculate voter statistics
     *
     * @param \Illuminate\Database\Eloquent\Builder $inhabitants
     * @return array
     */
    protected function calculateVoterStatistics($inhabitants): array
    {
        $totalEligible = $inhabitants->whereRaw('TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) >= 18')->count();
        $registered = $inhabitants->where('registered_voter', true)->count();
        $activeVoters = $inhabitants->where('resident_voter', true)->count();

        return [
            'eligible' => $totalEligible,
            'registered' => $registered,
            'active' => $activeVoters,
            'registration_rate' => $totalEligible > 0 ? round(($registered / $totalEligible) * 100, 2) : 0,
            'participation_rate' => $registered > 0 ? round(($activeVoters / $registered) * 100, 2) : 0
        ];
    }

    /**
     * Calculate program beneficiary statistics
     *
     * @param \App\Models\Barangay $barangay
     * @return array
     */
    protected function calculateProgramStatistics(Barangay $barangay): array
    {
        $beneficiaries = ProgramBeneficiary::whereHas('inhabitant', function ($query) use ($barangay) {
            $query->where('barangay_id', $barangay->id);
        });

        $totalBeneficiaries = $beneficiaries->distinct('inhabitant_id')->count();
        
        $programTypes = $beneficiaries->join('programs', 'program_beneficiaries.program_id', '=', 'programs.id')
            ->selectRaw('programs.type, COUNT(DISTINCT program_beneficiaries.inhabitant_id) as count')
            ->groupBy('programs.type')
            ->pluck('count', 'type')
            ->toArray();

        $activePrograms = $beneficiaries->whereHas('program', function ($query) {
            $query->where('status', 'active');
        })->distinct('program_id')->count();

        return [
            'total_beneficiaries' => $totalBeneficiaries,
            'active_programs' => $activePrograms,
            'program_types' => $programTypes,
            'coverage_rate' => $barangay->inhabitants()->where('status', 'active')->count() > 0 
                ? round(($totalBeneficiaries / $barangay->inhabitants()->where('status', 'active')->count()) * 100, 2)
                : 0
        ];
    }

    /**
     * Get district-level summary statistics
     *
     * @param \App\Models\User|null $user
     * @param array $options
     * @return array
     */
    protected function getDistrictSummary($user, array $options = []): array
    {
        $query = Barangay::where('is_active', true);

        // Apply user scope
        if ($user && $user->hasRole(['encoder', 'approver']) && $user->barangay_id) {
            $query->where('id', $user->barangay_id);
        }

        $barangays = $query->get();

        $districtSummary = [];
        
        foreach ($barangays->groupBy('district') as $district => $barangayGroup) {
            $totalPopulation = $barangayGroup->sum('population');
            $totalHouseholds = $barangayGroup->sum('households');
            $totalArea = $barangayGroup->sum('area_hectares');

            $districtSummary[$district] = [
                'name' => $district,
                'barangay_count' => $barangayGroup->count(),
                'population' => $totalPopulation,
                'households' => $totalHouseholds,
                'area_hectares' => $totalArea,
                'density' => $totalArea > 0 ? round($totalPopulation / $totalArea, 2) : 0,
                'legislative_district' => $barangayGroup->first()->legislative_district
            ];
        }

        return $districtSummary;
    }

    /**
     * Get city-wide summary statistics
     *
     * @param \App\Models\User|null $user
     * @param array $options
     * @return array
     */
    protected function getCitySummary($user, array $options = []): array
    {
        $query = Barangay::where('is_active', true);

        // Apply user scope
        if ($user && $user->hasRole(['encoder', 'approver']) && $user->barangay_id) {
            $query->where('id', $user->barangay_id);
        }

        $totalBarangays = $query->count();
        $totalPopulation = Inhabitant::whereHas('barangay', function ($q) use ($query) {
            $q->whereIn('id', $query->pluck('id'));
        })->where('status', 'active')->count();

        $totalHouseholds = Household::whereHas('barangay', function ($q) use ($query) {
            $q->whereIn('id', $query->pluck('id'));
        })->where('status', 'active')->count();

        return [
            'total_barangays' => $totalBarangays,
            'total_population' => $totalPopulation,
            'total_households' => $totalHouseholds,
            'average_household_size' => $totalHouseholds > 0 ? round($totalPopulation / $totalHouseholds, 2) : 0,
            'data_coverage' => $this->calculateDataCoverage($query->pluck('id')->toArray())
        ];
    }

    /**
     * Calculate data coverage statistics
     *
     * @param array $barangayIds
     * @return array
     */
    protected function calculateDataCoverage(array $barangayIds): array
    {
        $totalBarangays = count($barangayIds);
        
        if ($totalBarangays === 0) {
            return [
                'population_data' => 0,
                'household_data' => 0,
                'coordinate_data' => 0,
                'contact_data' => 0
            ];
        }

        $populationData = Barangay::whereIn('id', $barangayIds)
            ->whereNotNull('population')
            ->where('population', '>', 0)
            ->count();

        $householdData = Barangay::whereIn('id', $barangayIds)
            ->whereNotNull('households')
            ->where('households', '>', 0)
            ->count();

        $coordinateData = Barangay::whereIn('id', $barangayIds)
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->count();

        $contactData = Barangay::whereIn('id', $barangayIds)
            ->where(function ($query) {
                $query->whereNotNull('contact_number')
                      ->orWhereNotNull('email');
            })
            ->count();

        return [
            'population_data' => round(($populationData / $totalBarangays) * 100, 2),
            'household_data' => round(($householdData / $totalBarangays) * 100, 2),
            'coordinate_data' => round(($coordinateData / $totalBarangays) * 100, 2),
            'contact_data' => round(($contactData / $totalBarangays) * 100, 2)
        ];
    }

    /**
     * Get metadata about the data collection
     *
     * @return array
     */
    protected function getMetadata(): array
    {
        return [
            'data_sources' => [
                'inhabitant_profiles' => 'BMIS Resident Database',
                'household_registry' => 'BMIS Household Management',
                'program_enrollment' => 'BMIS Benefits System',
                'barangay_boundaries' => 'Manila City Planning Office'
            ],
            'last_census_update' => '2025-09-15',
            'coordinate_system' => 'WGS84',
            'accuracy_notes' => 'Population estimates based on registered residents. Actual population may vary.',
            'update_frequency' => 'Real-time for BMIS data, quarterly for administrative boundaries',
            'coverage_area' => 'Manila City - 16 Administrative Districts'
        ];
    }

    /**
     * Generate cache key for map data
     *
     * @param \App\Models\User|null $user
     * @param array $options
     * @return string
     */
    protected function getCacheKey($user, array $options): string
    {
        $userKey = $user 
            ? $user->id . '_' . ($user->barangay_id ?? 'all') . '_' . $user->getRoleNames()->first()
            : 'guest';
        
        $optionsKey = md5(serialize($options));
        
        return "map_data_{$userKey}_{$optionsKey}";
    }

    /**
     * Get progressive map data for viewport optimization
     */
    public function getProgressiveMapData(array $options): array
    {
        $bounds = $options['bounds'];
        $zoom = $options['zoom'];
        $granularity = $options['granularity'];
        $maxItems = $options['maxItems'] ?? 500;
        
        $user = Auth::user();
        $cacheKey = $this->getProgressiveCacheKey($bounds, $zoom, $granularity, $user);
        
        return Cache::remember($cacheKey, self::CACHE_DURATION, function () use ($bounds, $zoom, $granularity, $maxItems, $user, $cacheKey) {
            // Apply role-based filtering
            $accessibleBarangays = $this->getAccessibleBarangays($user);
            
            // Get districts within bounds
            $districts = $this->getDistrictsInBounds($bounds, $accessibleBarangays);
            
            // Apply granularity-based filtering
            $processedDistricts = $this->applyGranularityFilter($districts, $granularity, $zoom);
            
            // Limit results based on performance constraints
            if (count($processedDistricts) > $maxItems) {
                $processedDistricts = $this->prioritizeDistricts($processedDistricts, $maxItems, $zoom);
            }
            
            return [
                'districts' => $processedDistricts,
                'bounds' => $bounds,
                'granularity' => $granularity,
                'totalCount' => count($districts),
                'returnedCount' => count($processedDistricts),
                'cacheKey' => $cacheKey
            ];
        });
    }

    /**
     * Get districts within specified bounds
     */
    private function getDistrictsInBounds(array $bounds, array $accessibleBarangays): Collection
    {
        $query = Barangay::with(['inhabitants', 'households'])
            ->where('is_active', true);
            
        // Apply role-based filtering
        if (!empty($accessibleBarangays)) {
            $query->whereIn('code', $accessibleBarangays);
        }
        
        // Note: For simplicity, we're returning all districts since we don't have 
        // spatial data in the database yet. In production, you would filter by geographic bounds.
        
        return $query->get();
    }

    /**
     * Apply granularity filter based on zoom level
     */
    private function applyGranularityFilter(Collection $districts, string $granularity, int $zoom): array
    {
        return $districts->map(function ($district) use ($granularity, $zoom) {
            $data = $this->calculateBarangayStatistics($district, Auth::user(), []);
            
            // Adjust detail level based on granularity
            switch ($granularity) {
                case 'district':
                    return $this->getDistrictLevelData($data);
                case 'barangay':
                    return $this->getBarangayLevelData($data);
                case 'detailed':
                    return $this->getDetailedLevelData($data);
                case 'full':
                    return $data;
                default:
                    return $data;
            }
        })->toArray();
    }

    /**
     * Prioritize districts for performance optimization
     */
    private function prioritizeDistricts(array $districts, int $maxItems, int $zoom): array
    {
        // Sort by population size (larger districts first)
        usort($districts, function ($a, $b) {
            $popA = $a['population']['total'] ?? 0;
            $popB = $b['population']['total'] ?? 0;
            return $popB <=> $popA;
        });
        
        return array_slice($districts, 0, $maxItems);
    }

    /**
     * Get district-level data (minimal)
     */
    private function getDistrictLevelData(array $fullData): array
    {
        return [
            'id' => $fullData['id'],
            'name' => $fullData['name'],
            'code' => $fullData['code'],
            'population' => [
                'total' => $fullData['population']['total'] ?? 0
            ],
            'households' => [
                'total' => $fullData['households']['total'] ?? 0
            ],
            'coordinates' => $fullData['coordinates'] ?? null
        ];
    }

    /**
     * Get barangay-level data (medium detail)
     */
    private function getBarangayLevelData(array $fullData): array
    {
        return [
            'id' => $fullData['id'],
            'name' => $fullData['name'],
            'code' => $fullData['code'],
            'population' => $fullData['population'] ?? [],
            'households' => $fullData['households'] ?? [],
            'demographics' => $fullData['demographics']['age_groups'] ?? [],
            'coordinates' => $fullData['coordinates'] ?? null
        ];
    }

    /**
     * Get detailed-level data (high detail)
     */
    private function getDetailedLevelData(array $fullData): array
    {
        // Return most data but exclude some heavy fields
        $data = $fullData;
        unset($data['raw_sql_data']); // Remove heavy debugging data
        return $data;
    }

    /**
     * Generate cache key for progressive data
     */
    private function getProgressiveCacheKey(array $bounds, int $zoom, string $granularity, $user): string
    {
        $userRole = $user ? $user->getRoleNames()->first() : 'guest';
        $userBarangay = $user ? $user->barangay_code : 'none';
        
        return sprintf(
            'progressive_map_%s_%d_%s_%s_%s_%s_%s_%s',
            $granularity,
            $zoom,
            number_format($bounds['north'], 6),
            number_format($bounds['south'], 6), 
            number_format($bounds['east'], 6),
            number_format($bounds['west'], 6),
            $userRole,
            $userBarangay
        );
    }

    /**
     * Search map data (barangays, districts, etc.)
     */
    public function searchMapData(array $options): array
    {
        $query = $options['query'];
        $types = $options['types'] ?? ['barangay', 'district'];
        $limit = $options['limit'] ?? 20;
        $user = $options['user'];
        
        $results = [];
        
        // Apply role-based filtering
        $accessibleBarangays = $this->getAccessibleBarangays($user);
        $canAccessAll = $this->canAccessAllBarangays($user);
        
        foreach ($types as $type) {
            switch ($type) {
                case 'barangay':
                    $results = array_merge($results, $this->searchBarangays($query, $accessibleBarangays, $canAccessAll));
                    break;
                case 'district':
                    $results = array_merge($results, $this->searchDistricts($query, $accessibleBarangays, $canAccessAll));
                    break;
                case 'population':
                    $results = array_merge($results, $this->searchByPopulation($query, $accessibleBarangays, $canAccessAll));
                    break;
                case 'household':
                    $results = array_merge($results, $this->searchByHouseholds($query, $accessibleBarangays, $canAccessAll));
                    break;
            }
        }
        
        // Sort by relevance and limit results
        usort($results, function($a, $b) use ($query) {
            return $this->calculateSearchRelevance($b, $query) <=> $this->calculateSearchRelevance($a, $query);
        });
        
        return array_slice($results, 0, $limit);
    }

    /**
     * Search barangays by name
     */
    private function searchBarangays(string $query, array $accessibleBarangays, bool $canAccessAll): array
    {
        $barangayQuery = Barangay::with(['inhabitants', 'households'])
            ->where('is_active', true)
            ->where('name', 'LIKE', "%{$query}%");
            
        if (!$canAccessAll && !empty($accessibleBarangays)) {
            $barangayQuery->whereIn('code', $accessibleBarangays);
        }
        
        $barangays = $barangayQuery->get();
        
        return $barangays->map(function ($barangay) {
            $stats = $this->calculateBarangayStatistics($barangay, Auth::user(), []);
            
            return [
                'id' => $barangay->id,
                'type' => 'barangay',
                'name' => $barangay->name,
                'district' => $barangay->district,
                'population' => $stats['population']['total'] ?? 0,
                'households' => $stats['households']['total'] ?? 0,
                'area' => $barangay->area ?? null,
                'coordinates' => $barangay->coordinates ? [
                    'lat' => $barangay->coordinates['lat'],
                    'lng' => $barangay->coordinates['lng']
                ] : null,
                'bounds' => $barangay->bounds ?? null
            ];
        })->toArray();
    }

    /**
     * Search districts
     */
    private function searchDistricts(string $query, array $accessibleBarangays, bool $canAccessAll): array
    {
        // Search for district numbers or names
        $districtResults = [];
        
        // Extract district number if query contains "district"
        if (preg_match('/district\s*(\d+)/i', $query, $matches)) {
            $districtNumber = $matches[1];
            $districts = Barangay::where('district', $districtNumber)
                ->where('is_active', true);
                
            if (!$canAccessAll && !empty($accessibleBarangays)) {
                $districts->whereIn('code', $accessibleBarangays);
            }
            
            $districts = $districts->get();
            
            if ($districts->isNotEmpty()) {
                $totalPopulation = 0;
                $totalHouseholds = 0;
                $barangayCount = $districts->count();
                
                foreach ($districts as $barangay) {
                    $stats = $this->calculateBarangayStatistics($barangay, Auth::user(), []);
                    $totalPopulation += $stats['population']['total'] ?? 0;
                    $totalHouseholds += $stats['households']['total'] ?? 0;
                }
                
                $districtResults[] = [
                    'id' => $districtNumber,
                    'type' => 'district',
                    'name' => "District {$districtNumber}",
                    'district' => $districtNumber,
                    'population' => $totalPopulation,
                    'households' => $totalHouseholds,
                    'barangay_count' => $barangayCount,
                    'bounds' => null // Would calculate from all barangays in district
                ];
            }
        }
        
        return $districtResults;
    }

    /**
     * Search by population range
     */
    private function searchByPopulation(string $query, array $accessibleBarangays, bool $canAccessAll): array
    {
        $results = [];
        
        // Parse population queries like "high population", "over 10000", etc.
        if (preg_match('/(\d+)/', $query, $matches)) {
            $targetPopulation = (int)$matches[1];
            $tolerance = $targetPopulation * 0.1; // 10% tolerance
            
            $barangays = Barangay::with(['inhabitants', 'households'])
                ->where('is_active', true);
                
            if (!$canAccessAll && !empty($accessibleBarangays)) {
                $barangays->whereIn('code', $accessibleBarangays);
            }
            
            $barangays = $barangays->get();
            
            foreach ($barangays as $barangay) {
                $stats = $this->calculateBarangayStatistics($barangay, Auth::user(), []);
                $population = $stats['population']['total'] ?? 0;
                
                if (abs($population - $targetPopulation) <= $tolerance) {
                    $results[] = [
                        'id' => $barangay->id,
                        'type' => 'population',
                        'name' => $barangay->name,
                        'district' => $barangay->district,
                        'population' => $population,
                        'households' => $stats['households']['total'] ?? 0,
                        'coordinates' => $barangay->coordinates ? [
                            'lat' => $barangay->coordinates['lat'],
                            'lng' => $barangay->coordinates['lng']
                        ] : null
                    ];
                }
            }
        } elseif (stripos($query, 'high') !== false || stripos($query, 'large') !== false) {
            // High population areas
            $results = $this->getBarangaysByPopulationRange('high', $accessibleBarangays, $canAccessAll);
        } elseif (stripos($query, 'low') !== false || stripos($query, 'small') !== false) {
            // Low population areas
            $results = $this->getBarangaysByPopulationRange('low', $accessibleBarangays, $canAccessAll);
        }
        
        return $results;
    }

    /**
     * Search by household range
     */
    private function searchByHouseholds(string $query, array $accessibleBarangays, bool $canAccessAll): array
    {
        $results = [];
        
        // Similar logic to population search but for households
        if (preg_match('/(\d+)/', $query, $matches)) {
            $targetHouseholds = (int)$matches[1];
            $tolerance = max($targetHouseholds * 0.1, 10); // 10% tolerance, minimum 10
            
            $barangays = Barangay::with(['inhabitants', 'households'])
                ->where('is_active', true);
                
            if (!$canAccessAll && !empty($accessibleBarangays)) {
                $barangays->whereIn('code', $accessibleBarangays);
            }
            
            $barangays = $barangays->get();
            
            foreach ($barangays as $barangay) {
                $stats = $this->calculateBarangayStatistics($barangay, Auth::user(), []);
                $households = $stats['households']['total'] ?? 0;
                
                if (abs($households - $targetHouseholds) <= $tolerance) {
                    $results[] = [
                        'id' => $barangay->id,
                        'type' => 'household',
                        'name' => $barangay->name,
                        'district' => $barangay->district,
                        'population' => $stats['population']['total'] ?? 0,
                        'households' => $households,
                        'coordinates' => $barangay->coordinates ? [
                            'lat' => $barangay->coordinates['lat'],
                            'lng' => $barangay->coordinates['lng']
                        ] : null
                    ];
                }
            }
        }
        
        return $results;
    }

    /**
     * Get barangays by population range
     */
    private function getBarangaysByPopulationRange(string $range, array $accessibleBarangays, bool $canAccessAll): array
    {
        $barangays = Barangay::with(['inhabitants', 'households'])
            ->where('is_active', true);
            
        if (!$canAccessAll && !empty($accessibleBarangays)) {
            $barangays->whereIn('code', $accessibleBarangays);
        }
        
        $barangays = $barangays->get();
        $allStats = [];
        
        // Calculate all statistics first
        foreach ($barangays as $barangay) {
            $stats = $this->calculateBarangayStatistics($barangay, Auth::user(), []);
            $allStats[] = [
                'barangay' => $barangay,
                'population' => $stats['population']['total'] ?? 0,
                'households' => $stats['households']['total'] ?? 0,
                'stats' => $stats
            ];
        }
        
        // Sort by population
        usort($allStats, function($a, $b) {
            return $b['population'] <=> $a['population'];
        });
        
        // Get top/bottom third based on range
        $count = count($allStats);
        $thirdSize = max(1, floor($count / 3));
        
        if ($range === 'high') {
            $selectedStats = array_slice($allStats, 0, $thirdSize);
        } else {
            $selectedStats = array_slice($allStats, -$thirdSize);
        }
        
        return array_map(function($item) {
            return [
                'id' => $item['barangay']->id,
                'type' => 'population',
                'name' => $item['barangay']->name,
                'district' => $item['barangay']->district,
                'population' => $item['population'],
                'households' => $item['households'],
                'coordinates' => $item['barangay']->coordinates ? [
                    'lat' => $item['barangay']->coordinates['lat'],
                    'lng' => $item['barangay']->coordinates['lng']
                ] : null
            ];
        }, $selectedStats);
    }

    /**
     * Calculate search relevance score
     */
    private function calculateSearchRelevance(array $result, string $query): float
    {
        $score = 0;
        $queryLower = strtolower($query);
        $nameLower = strtolower($result['name']);
        
        // Exact match gets highest score
        if ($nameLower === $queryLower) {
            $score += 100;
        }
        
        // Starts with query gets high score
        if (strpos($nameLower, $queryLower) === 0) {
            $score += 50;
        }
        
        // Contains query gets medium score
        if (strpos($nameLower, $queryLower) !== false) {
            $score += 25;
        }
        
        // Boost score for certain types
        switch ($result['type']) {
            case 'barangay':
                $score += 10;
                break;
            case 'district':
                $score += 8;
                break;
        }
        
        // Boost based on population (more populated areas are more likely to be searched)
        if (isset($result['population']) && $result['population'] > 0) {
            $score += min(log($result['population']) * 2, 20);
        }
        
        return $score;
    }

    /**
     * Get search suggestions
     */
    public function getSearchSuggestions($user): array
    {
        $suggestions = [];
        
        // Get accessible barangays for the user
        $accessibleBarangays = $this->getAccessibleBarangays($user);
        $canAccessAll = $this->canAccessAllBarangays($user);
        
        // Get popular barangay names
        $barangayQuery = Barangay::where('is_active', true)
            ->orderBy('name');
            
        if (!$canAccessAll && !empty($accessibleBarangays)) {
            $barangayQuery->whereIn('code', $accessibleBarangays);
        }
        
        $popularBarangays = $barangayQuery->take(10)->pluck('name')->toArray();
        
        // Add district suggestions
        $districts = Barangay::where('is_active', true)
            ->distinct()
            ->pluck('district')
            ->filter()
            ->sort()
            ->take(6)
            ->map(function($district) {
                return "District {$district}";
            })->toArray();
        
        // Add general search terms
        $generalTerms = [
            'high population',
            'low population',
            'many households',
            'few households'
        ];
        
        $suggestions = array_merge($popularBarangays, $districts, $generalTerms);
        
        return array_values(array_unique($suggestions));
    }

    /**
     * Clear map data cache
     *
     * @param \App\Models\User|null $user
     * @return void
     */
    public function clearCache($user = null): void
    {
        if ($user) {
            $cacheKey = $this->getCacheKey($user, []);
            Cache::forget($cacheKey);
        } else {
            // Clear all map data cache
            Cache::flush();
        }
    }

    /**
     * Get real-time statistics for a specific barangay
     *
     * @param int $barangayId
     * @return array
     */
    public function getBarangayRealTimeStats(int $barangayId): array
    {
        $user = Auth::user();
        $barangay = Barangay::with(['inhabitants', 'households'])->findOrFail($barangayId);
        
        // Check if user has access to this barangay
        if ($user && !$user->canAccessBarangay($barangay->code)) {
            throw new \Illuminate\Auth\Access\AuthorizationException('Access denied to this barangay.');
        }
        
        return $this->calculateBarangayStatistics($barangay, $user);
    }

    /**
     * Get comparative statistics between barangays
     *
     * @param array $barangayIds
     * @return array
     */
    public function getComparativeStats(array $barangayIds): array
    {
        $barangays = Barangay::whereIn('id', $barangayIds)->get();
        
        $comparison = [];
        foreach ($barangays as $barangay) {
            $comparison[] = $this->calculateBarangayStatistics($barangay, Auth::user());
        }
        
        return [
            'barangays' => $comparison,
            'summary' => $this->calculateComparisonSummary($comparison)
        ];
    }

    /**
     * Calculate summary for comparative statistics
     *
     * @param array $barangayStats
     * @return array
     */
    protected function calculateComparisonSummary(array $barangayStats): array
    {
        if (empty($barangayStats)) {
            return [];
        }

        $populations = array_column($barangayStats, 'population.total');
        $households = array_column($barangayStats, 'households.total');
        
        return [
            'total_population' => array_sum($populations),
            'total_households' => array_sum($households),
            'highest_population' => max($populations),
            'lowest_population' => min($populations),
            'average_population' => round(array_sum($populations) / count($populations), 2),
            'population_variance' => $this->calculateVariance($populations)
        ];
    }

    /**
     * Calculate variance for statistical analysis
     *
     * @param array $values
     * @return float
     */
    protected function calculateVariance(array $values): float
    {
        if (count($values) < 2) {
            return 0;
        }

        $mean = array_sum($values) / count($values);
        $variance = array_sum(array_map(function ($value) use ($mean) {
            return pow($value - $mean, 2);
        }, $values)) / count($values);

        return round($variance, 2);
    }
}
