<?php

namespace App\Http\Controllers;

use App\Models\Inhabitant;
use App\Models\Household;
use App\Models\Barangay;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\JsonResponse;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PopulationSummaryExport;
use App\Exports\HouseholdDistributionExport;

/**
 * Report Controller
 * Handles population summary reports with demographic breakdowns
 * All reports are restricted by user's barangay access level
 */
class ReportController extends Controller
{
    /**
     * Display the reports dashboard
     */
    public function index()
    {
        $user = Auth::user();
        
        // Get user's accessible barangays
        $accessibleBarangays = $this->getAccessibleBarangays($user);
        
        // Get basic statistics for the reports dashboard
        $stats = $this->getReportDashboardStats($user, $accessibleBarangays);
        
        return view('reports.index', compact('stats', 'accessibleBarangays'));
    }

    /**
     * Show population summary report
     */
    public function populationSummary(Request $request)
    {
        $user = Auth::user();
        $accessibleBarangays = $this->getAccessibleBarangays($user);
        
        // Get filters from request
        $filters = $this->getFiltersFromRequest($request, $accessibleBarangays);
        
        // Generate population summary data
        $summaryData = $this->generatePopulationSummary($filters, $accessibleBarangays);
        
        // Handle direct export requests
        if ($request->has('export')) {
            $exportType = $request->get('export');
            if ($exportType === 'pdf') {
                return $this->exportPopulationSummaryPdf($request);
            } elseif ($exportType === 'excel') {
                return $this->exportPopulationSummaryExcel($request);
            } elseif ($exportType === 'csv') {
                return $this->exportPopulationSummaryCsv($request);
            }
        }
        
        return view('reports.population-summary', compact('summaryData', 'filters', 'accessibleBarangays'));
    }

    /**
     * Show household distribution report
     */
    public function householdDistribution(Request $request)
    {
        $user = Auth::user();
        $accessibleBarangays = $this->getAccessibleBarangays($user);
        
        // Get filters from request
        $filters = $this->getHouseholdFiltersFromRequest($request, $accessibleBarangays);
        
        // Generate household distribution data
        $distributionData = $this->generateHouseholdDistribution($filters, $accessibleBarangays);
        
        // Handle direct export requests
        if ($request->has('export')) {
            $exportType = $request->get('export');
            if ($exportType === 'pdf') {
                return $this->exportHouseholdDistributionPdf($request);
            } elseif ($exportType === 'excel') {
                return $this->exportHouseholdDistributionExcel($request);
            } elseif ($exportType === 'csv') {
                return $this->exportHouseholdDistributionCsv($request);
            }
        }
        
        return view('reports.household-distribution', compact('distributionData', 'filters', 'accessibleBarangays'));
    }

    /**
     * Export population summary as PDF
     */
    public function exportPopulationSummaryPdf(Request $request)
    {
        $user = Auth::user();
        $accessibleBarangays = $this->getAccessibleBarangays($user);
        $filters = $this->getFiltersFromRequest($request, $accessibleBarangays);
        $summaryData = $this->generatePopulationSummary($filters, $accessibleBarangays);
        
        $pdf = PDF::loadView('reports.pdf.population-summary', compact('summaryData', 'filters'))
            ->setPaper('a4', 'portrait')
            ->setOptions([
                'defaultFont' => 'DejaVu Sans',
                'isRemoteEnabled' => true,
                'isHtml5ParserEnabled' => true,
                'chroot' => public_path(),
                'enable_javascript' => false,
                'isPhpEnabled' => true,
                'enable_css_float' => true,
                'enable_html5_parser' => true,
            ]);
        
        $filename = 'population-summary-' . now()->format('Y-m-d-H-i-s') . '.pdf';
        
        return $pdf->download($filename);
    }

    /**
     * Export population summary as Excel
     */
    public function exportPopulationSummaryExcel(Request $request)
    {
        $user = Auth::user();
        $accessibleBarangays = $this->getAccessibleBarangays($user);
        $filters = $this->getFiltersFromRequest($request, $accessibleBarangays);
        $summaryData = $this->generatePopulationSummary($filters, $accessibleBarangays);
        
        $filename = 'population-summary-' . now()->format('Y-m-d-H-i-s') . '.xlsx';
        
        return Excel::download(new PopulationSummaryExport($summaryData, $filters), $filename);
    }

    /**
     * Export household distribution as PDF
     */
    public function exportHouseholdDistributionPdf(Request $request)
    {
        $user = Auth::user();
        $accessibleBarangays = $this->getAccessibleBarangays($user);
        $filters = $this->getHouseholdFiltersFromRequest($request, $accessibleBarangays);
        $distributionData = $this->generateHouseholdDistribution($filters, $accessibleBarangays);
        
        $pdf = PDF::loadView('reports.pdf.household-distribution', compact('distributionData', 'filters'))
            ->setPaper('a4', 'portrait')
            ->setOptions([
                'defaultFont' => 'DejaVu Sans',
                'isRemoteEnabled' => true,
                'isHtml5ParserEnabled' => true,
                'chroot' => public_path(),
                'enable_javascript' => false,
                'isPhpEnabled' => true,
                'enable_css_float' => true,
                'enable_html5_parser' => true,
            ]);
        
        $filename = 'household-distribution-' . now()->format('Y-m-d-H-i-s') . '.pdf';
        
        return $pdf->download($filename);
    }

    /**
     * Export household distribution as Excel
     */
    public function exportHouseholdDistributionExcel(Request $request)
    {
        $user = Auth::user();
        $accessibleBarangays = $this->getAccessibleBarangays($user);
        $filters = $this->getHouseholdFiltersFromRequest($request, $accessibleBarangays);
        $distributionData = $this->generateHouseholdDistribution($filters, $accessibleBarangays);
        
        $filename = 'household-distribution-' . now()->format('Y-m-d-H-i-s') . '.xlsx';
        
        return Excel::download(new HouseholdDistributionExport($distributionData, $filters), $filename);
    }

    /**
     * Export population summary as CSV
     */
    public function exportPopulationSummaryCsv(Request $request)
    {
        $user = Auth::user();
        $accessibleBarangays = $this->getAccessibleBarangays($user);
        $filters = $this->getFiltersFromRequest($request, $accessibleBarangays);
        $summaryData = $this->generatePopulationSummary($filters, $accessibleBarangays);
        
        $filename = 'population-summary-' . now()->format('Y-m-d-H-i-s') . '.csv';
        
        return Excel::download(new PopulationSummaryExport($summaryData, $filters), $filename);
    }

    /**
     * Export household distribution as CSV
     */
    public function exportHouseholdDistributionCsv(Request $request)
    {
        $user = Auth::user();
        $accessibleBarangays = $this->getAccessibleBarangays($user);
        $filters = $this->getHouseholdFiltersFromRequest($request, $accessibleBarangays);
        $distributionData = $this->generateHouseholdDistribution($filters, $accessibleBarangays);
        
        $filename = 'household-distribution-' . now()->format('Y-m-d-H-i-s') . '.csv';
        
        return Excel::download(new HouseholdDistributionExport($distributionData, $filters), $filename);
    }

    /**
     * Get demographic breakdown data for AJAX requests
     */
    public function getDemographicData(Request $request): JsonResponse
    {
        $user = Auth::user();
        $accessibleBarangays = $this->getAccessibleBarangays($user);
        $filters = $this->getFiltersFromRequest($request, $accessibleBarangays);
        
        $breakdownType = $request->get('type', 'age');
        
        switch ($breakdownType) {
            case 'age':
                $data = $this->getAgeGroupBreakdown($filters, $accessibleBarangays);
                break;
            case 'gender':
                $data = $this->getGenderBreakdown($filters, $accessibleBarangays);
                break;
            case 'zone':
                $data = $this->getZoneBreakdown($filters, $accessibleBarangays);
                break;
            case 'ethnicity':
                $data = $this->getEthnicityBreakdown($filters, $accessibleBarangays);
                break;
            case 'religion':
                $data = $this->getReligionBreakdown($filters, $accessibleBarangays);
                break;
            case 'education':
                $data = $this->getEducationBreakdown($filters, $accessibleBarangays);
                break;
            case 'occupation':
                $data = $this->getOccupationBreakdown($filters, $accessibleBarangays);
                break;
            default:
                return response()->json(['error' => 'Invalid breakdown type'], 400);
        }
        
        return response()->json([
            'success' => true,
            'data' => $data,
            'total' => collect($data)->sum('count'),
            'type' => $breakdownType
        ]);
    }

    /**
     * Generate comprehensive population summary
     */
    private function generatePopulationSummary(array $filters, array $accessibleBarangays): array
    {
        $baseQuery = $this->getBaseInhabitantQuery($filters, $accessibleBarangays);
        
        // Total population
        $totalPopulation = $baseQuery->count();
        
        // Demographics breakdowns
        $ageGroups = $this->getAgeGroupBreakdown($filters, $accessibleBarangays);
        $genderBreakdown = $this->getGenderBreakdown($filters, $accessibleBarangays);
        $zoneBreakdown = $this->getZoneBreakdown($filters, $accessibleBarangays);
        $ethnicityBreakdown = $this->getEthnicityBreakdown($filters, $accessibleBarangays);
        $religionBreakdown = $this->getReligionBreakdown($filters, $accessibleBarangays);
        $educationBreakdown = $this->getEducationBreakdown($filters, $accessibleBarangays);
        $occupationBreakdown = $this->getOccupationBreakdown($filters, $accessibleBarangays);
        
        // Special categories
        $specialCategories = $this->getSpecialCategoriesBreakdown($filters, $accessibleBarangays);
        
        // Household statistics
        $householdStats = $this->getHouseholdStatistics($filters, $accessibleBarangays);
        
        return [
            'total_population' => $totalPopulation,
            'age_groups' => $ageGroups,
            'gender' => $genderBreakdown,
            'zones' => $zoneBreakdown,
            'ethnicity' => $ethnicityBreakdown,
            'religion' => $religionBreakdown,
            'education' => $educationBreakdown,
            'occupation' => $occupationBreakdown,
            'special_categories' => $specialCategories,
            'household_stats' => $householdStats,
            'generated_at' => now(),
            'scope' => $this->getScopeDescription($filters, $accessibleBarangays)
        ];
    }

    /**
     * Generate comprehensive household distribution analysis
     */
    private function generateHouseholdDistribution(array $filters, array $accessibleBarangays): array
    {
        $baseQuery = $this->getBaseHouseholdQuery($filters, $accessibleBarangays);
        
        // Total households
        $totalHouseholds = $baseQuery->count();
        
        // Distribution breakdowns
        $householdTypes = $this->getHouseholdTypeDistribution($filters, $accessibleBarangays);
        $incomeBrackets = $this->getIncomeBracketDistribution($filters, $accessibleBarangays);
        $housingTenure = $this->getHousingTenureDistribution($filters, $accessibleBarangays);
        $zoneDistribution = $this->getHouseholdZoneDistribution($filters, $accessibleBarangays);
        $memberSizeDistribution = $this->getMemberSizeDistribution($filters, $accessibleBarangays);
        $utilityAnalysis = $this->getUtilityAnalysis($filters, $accessibleBarangays);
        
        // Geographic analysis
        $geographicStats = $this->getGeographicStats($filters, $accessibleBarangays);
        
        // Summary statistics
        $summaryStats = $this->getHouseholdSummaryStats($filters, $accessibleBarangays);
        
        return [
            'total_households' => $totalHouseholds,
            'household_types' => $householdTypes,
            'income_brackets' => $incomeBrackets,
            'housing_tenure' => $housingTenure,
            'zone_distribution' => $zoneDistribution,
            'member_size_distribution' => $memberSizeDistribution,
            'utility_analysis' => $utilityAnalysis,
            'geographic_stats' => $geographicStats,
            'summary_stats' => $summaryStats,
            'generated_at' => now(),
            'scope' => $this->getScopeDescription($filters, $accessibleBarangays)
        ];
    }

    /**
     * Get age group breakdown
     */
    private function getAgeGroupBreakdown(array $filters, array $accessibleBarangays): array
    {
        $query = $this->getBaseInhabitantQuery($filters, $accessibleBarangays);
        
        $results = $query->select(
            DB::raw('CASE 
                WHEN TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) < 1 THEN "Infant (0)"
                WHEN TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) BETWEEN 1 AND 4 THEN "Toddler (1-4)"
                WHEN TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) BETWEEN 5 AND 12 THEN "Child (5-12)"
                WHEN TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) BETWEEN 13 AND 17 THEN "Teen (13-17)"
                WHEN TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) BETWEEN 18 AND 35 THEN "Young Adult (18-35)"
                WHEN TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) BETWEEN 36 AND 59 THEN "Adult (36-59)"
                WHEN TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) >= 60 THEN "Senior (60+)"
                ELSE "Unknown"
            END as age_group'),
            DB::raw('COUNT(*) as count')
        )->whereNotNull('birth_date')
        ->groupBy('age_group')
        ->orderByRaw('MIN(TIMESTAMPDIFF(YEAR, birth_date, CURDATE()))')
        ->get()
        ->toArray();
        
        return $results;
    }

    /**
     * Get gender breakdown
     */
    private function getGenderBreakdown(array $filters, array $accessibleBarangays): array
    {
        $query = $this->getBaseInhabitantQuery($filters, $accessibleBarangays);
        
        return $query->select('gender', DB::raw('COUNT(*) as count'))
            ->whereNotNull('gender')
            ->groupBy('gender')
            ->orderBy('gender')
            ->get()
            ->toArray();
    }

    /**
     * Get zone breakdown
     */
    private function getZoneBreakdown(array $filters, array $accessibleBarangays): array
    {
        $query = $this->getBaseInhabitantQuery($filters, $accessibleBarangays);
        
        return $query->select('zone', DB::raw('COUNT(*) as count'))
            ->whereNotNull('zone')
            ->groupBy('zone')
            ->orderBy('zone')
            ->get()
            ->toArray();
    }

    /**
     * Get ethnicity breakdown
     */
    private function getEthnicityBreakdown(array $filters, array $accessibleBarangays): array
    {
        $query = $this->getBaseInhabitantQuery($filters, $accessibleBarangays);
        
        return $query->select('ethnicity', DB::raw('COUNT(*) as count'))
            ->whereNotNull('ethnicity')
            ->groupBy('ethnicity')
            ->orderByDesc('count')
            ->get()
            ->toArray();
    }

    /**
     * Get religion breakdown
     */
    private function getReligionBreakdown(array $filters, array $accessibleBarangays): array
    {
        $query = $this->getBaseInhabitantQuery($filters, $accessibleBarangays);
        
        return $query->select('religion', DB::raw('COUNT(*) as count'))
            ->whereNotNull('religion')
            ->groupBy('religion')
            ->orderByDesc('count')
            ->get()
            ->toArray();
    }

    /**
     * Get education breakdown
     */
    private function getEducationBreakdown(array $filters, array $accessibleBarangays): array
    {
        $query = $this->getBaseInhabitantQuery($filters, $accessibleBarangays);
        
        return $query->select('education', DB::raw('COUNT(*) as count'))
            ->whereNotNull('education')
            ->groupBy('education')
            ->orderByDesc('count')
            ->get()
            ->toArray();
    }

    /**
     * Get occupation breakdown
     */
    private function getOccupationBreakdown(array $filters, array $accessibleBarangays): array
    {
        $query = $this->getBaseInhabitantQuery($filters, $accessibleBarangays);
        
        return $query->select('occupation', DB::raw('COUNT(*) as count'))
            ->whereNotNull('occupation')
            ->where('occupation', '!=', '')
            ->groupBy('occupation')
            ->orderByDesc('count')
            ->limit(20) // Top 20 occupations
            ->get()
            ->toArray();
    }

    /**
     * Get special categories breakdown (4Ps, Senior, PWD, IP)
     */
    private function getSpecialCategoriesBreakdown(array $filters, array $accessibleBarangays): array
    {
        $query = $this->getBaseInhabitantQuery($filters, $accessibleBarangays);
        
        return [
            'fourps' => $query->clone()->where('is_4ps', true)->count(),
            'senior_citizens' => $query->clone()->where('is_senior', true)->count(),
            'pwd' => $query->clone()->where('is_pwd', true)->count(),
            'indigenous_people' => $query->clone()->where('is_ip', true)->count(),
            'registered_voters' => $query->clone()->where('registered_voter', true)->count(),
            'resident_voters' => $query->clone()->where('resident_voter', true)->count(),
        ];
    }

    /**
     * Get household statistics
     */
    private function getHouseholdStatistics(array $filters, array $accessibleBarangays): array
    {
        $householdQuery = Household::query();
        
        // Apply barangay restrictions
        if (!Auth::user()->hasRole(['super_admin', 'admin'])) {
            $householdQuery->whereIn('barangay_id', function($query) use ($accessibleBarangays) {
                $query->select('id')->from('barangays')->whereIn('code', $accessibleBarangays);
            });
        }
        
        // Apply barangay filter if specified
        if (!empty($filters['barangay_codes'])) {
            $householdQuery->whereIn('barangay_id', function($query) use ($filters) {
                $query->select('id')->from('barangays')->whereIn('code', $filters['barangay_codes']);
            });
        }
        
        $totalHouseholds = $householdQuery->count();
        $householdTypes = $householdQuery->select('household_type', DB::raw('COUNT(*) as count'))
            ->whereNotNull('household_type')
            ->groupBy('household_type')
            ->orderByDesc('count')
            ->get()
            ->toArray();
        
        // Average household size
        $avgHouseholdSize = DB::table('household_members')
            ->join('households', 'household_members.household_id', '=', 'households.id')
            ->when(!Auth::user()->hasRole(['super_admin', 'admin']), function($query) use ($accessibleBarangays) {
                return $query->whereIn('households.barangay_id', function($subquery) use ($accessibleBarangays) {
                    $subquery->select('id')->from('barangays')->whereIn('code', $accessibleBarangays);
                });
            })
            ->when(!empty($filters['barangay_codes']), function($query) use ($filters) {
                return $query->whereIn('households.barangay_id', function($subquery) use ($filters) {
                    $subquery->select('id')->from('barangays')->whereIn('code', $filters['barangay_codes']);
                });
            })
            ->avg(DB::raw('(SELECT COUNT(*) FROM household_members hm WHERE hm.household_id = households.id)'));
        
        return [
            'total_households' => $totalHouseholds,
            'household_types' => $householdTypes,
            'average_household_size' => round($avgHouseholdSize ?? 0, 2)
        ];
    }

    /**
     * Get base inhabitant query with filters and restrictions
     */
    private function getBaseInhabitantQuery(array $filters, array $accessibleBarangays)
    {
        $query = Inhabitant::where('status', 'active');
        
        // Apply barangay access restrictions
        if (!Auth::user()->hasRole(['super_admin', 'admin'])) {
            $query->whereIn('barangay_id', function($subquery) use ($accessibleBarangays) {
                $subquery->select('id')->from('barangays')->whereIn('code', $accessibleBarangays);
            });
        }
        
        // Apply filters
        if (!empty($filters['barangay_codes'])) {
            $query->whereIn('barangay_id', function($subquery) use ($filters) {
                $subquery->select('id')->from('barangays')->whereIn('code', $filters['barangay_codes']);
            });
        }
        
        if (!empty($filters['gender'])) {
            $query->where('gender', $filters['gender']);
        }
        
        if (!empty($filters['zone'])) {
            $query->where('zone', $filters['zone']);
        }
        
        if (!empty($filters['age_min'])) {
            $query->whereRaw('TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) >= ?', [$filters['age_min']]);
        }
        
        if (!empty($filters['age_max'])) {
            $query->whereRaw('TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) <= ?', [$filters['age_max']]);
        }
        
        return $query;
    }

    /**
     * Get accessible barangays for the current user
     */
    private function getAccessibleBarangays(User $user): array
    {
        if ($user->hasRole(['super_admin', 'admin'])) {
            return Barangay::pluck('code')->toArray();
        }
        
        return $user->barangay_code ? [$user->barangay_code] : [];
    }

    /**
     * Get filters from request
     */
    private function getFiltersFromRequest(Request $request, array $accessibleBarangays): array
    {
        $filters = [];
        
        // Barangay filter
        if ($request->has('barangay_codes')) {
            $requestedBarangays = (array) $request->get('barangay_codes');
            $filters['barangay_codes'] = array_intersect($requestedBarangays, $accessibleBarangays);
        }
        
        // Other filters
        if ($request->filled('gender')) {
            $filters['gender'] = $request->get('gender');
        }
        
        if ($request->filled('zone')) {
            $filters['zone'] = $request->get('zone');
        }
        
        if ($request->filled('age_min')) {
            $filters['age_min'] = (int) $request->get('age_min');
        }
        
        if ($request->filled('age_max')) {
            $filters['age_max'] = (int) $request->get('age_max');
        }
        
        return $filters;
    }

    /**
     * Get report dashboard statistics
     */
    private function getReportDashboardStats(User $user, array $accessibleBarangays): array
    {
        $baseQuery = $this->getBaseInhabitantQuery([], $accessibleBarangays);
        
        return [
            'total_population' => $baseQuery->count(),
            'total_barangays' => count($accessibleBarangays),
            'available_reports' => 8, // Number of available report types
            'last_generated' => null // TODO: Track last report generation
        ];
    }

    /**
     * Get scope description for reports
     */
    private function getScopeDescription(array $filters, array $accessibleBarangays): string
    {
        if (!empty($filters['barangay_codes'])) {
            $barangayNames = Barangay::whereIn('code', $filters['barangay_codes'])->pluck('name')->toArray();
            return 'Barangay: ' . implode(', ', $barangayNames);
        }
        
        if (count($accessibleBarangays) === 1) {
            $barangayName = Barangay::where('code', $accessibleBarangays[0])->value('name');
            return 'Barangay: ' . $barangayName;
        }
        
        return Auth::user()->hasRole(['super_admin', 'admin']) ? 'All Barangays' : 'User Assigned Barangays';
    }

    // ==================== HOUSEHOLD DISTRIBUTION METHODS ====================

    /**
     * Get base household query with filters and restrictions
     */
    private function getBaseHouseholdQuery(array $filters, array $accessibleBarangays)
    {
        $query = Household::where('status', 'active');
        
        // Apply barangay access restrictions
        if (!Auth::user()->hasRole(['super_admin', 'admin'])) {
            $query->whereIn('barangay_id', function($subquery) use ($accessibleBarangays) {
                $subquery->select('id')->from('barangays')->whereIn('code', $accessibleBarangays);
            });
        }
        
        // Apply filters
        if (!empty($filters['barangay_codes'])) {
            $query->whereIn('barangay_id', function($subquery) use ($filters) {
                $subquery->select('id')->from('barangays')->whereIn('code', $filters['barangay_codes']);
            });
        }
        
        if (!empty($filters['household_type'])) {
            $query->where('household_type', $filters['household_type']);
        }
        
        if (!empty($filters['income_bracket'])) {
            $query->where('income_bracket', $filters['income_bracket']);
        }
        
        if (!empty($filters['housing_tenure'])) {
            $query->where('housing_tenure', $filters['housing_tenure']);
        }
        
        if (!empty($filters['zone'])) {
            $query->where('zone', $filters['zone']);
        }
        
        if (!empty($filters['member_count_min'])) {
            $query->where('member_count', '>=', $filters['member_count_min']);
        }
        
        if (!empty($filters['member_count_max'])) {
            $query->where('member_count', '<=', $filters['member_count_max']);
        }
        
        return $query;
    }

    /**
     * Get household type distribution
     */
    private function getHouseholdTypeDistribution(array $filters, array $accessibleBarangays): array
    {
        $query = $this->getBaseHouseholdQuery($filters, $accessibleBarangays);
        
        return $query->select('household_type', DB::raw('COUNT(*) as count'))
            ->whereNotNull('household_type')
            ->groupBy('household_type')
            ->orderByDesc('count')
            ->get()
            ->map(function ($item) {
                return [
                    'type' => $item->household_type,
                    'type_display' => $this->getHouseholdTypeDisplay($item->household_type),
                    'count' => $item->count
                ];
            })
            ->toArray();
    }

    /**
     * Get income bracket distribution
     */
    private function getIncomeBracketDistribution(array $filters, array $accessibleBarangays): array
    {
        $query = $this->getBaseHouseholdQuery($filters, $accessibleBarangays);
        
        return $query->select('income_bracket', DB::raw('COUNT(*) as count'))
            ->whereNotNull('income_bracket')
            ->groupBy('income_bracket')
            ->orderByRaw("FIELD(income_bracket, 'low', 'medium', 'high')")
            ->get()
            ->map(function ($item) {
                return [
                    'bracket' => $item->income_bracket,
                    'bracket_display' => $this->getIncomeBracketDisplay($item->income_bracket),
                    'count' => $item->count
                ];
            })
            ->toArray();
    }

    /**
     * Get housing tenure distribution
     */
    private function getHousingTenureDistribution(array $filters, array $accessibleBarangays): array
    {
        $query = $this->getBaseHouseholdQuery($filters, $accessibleBarangays);
        
        return $query->select('housing_tenure', DB::raw('COUNT(*) as count'))
            ->whereNotNull('housing_tenure')
            ->groupBy('housing_tenure')
            ->orderByDesc('count')
            ->get()
            ->map(function ($item) {
                return [
                    'tenure' => $item->housing_tenure,
                    'tenure_display' => $this->getHousingTenureDisplay($item->housing_tenure),
                    'count' => $item->count
                ];
            })
            ->toArray();
    }

    /**
     * Get household zone distribution
     */
    private function getHouseholdZoneDistribution(array $filters, array $accessibleBarangays): array
    {
        $query = $this->getBaseHouseholdQuery($filters, $accessibleBarangays);
        
        return $query->select('zone', DB::raw('COUNT(*) as count'))
            ->whereNotNull('zone')
            ->groupBy('zone')
            ->orderBy('zone')
            ->get()
            ->toArray();
    }

    /**
     * Get member size distribution
     */
    private function getMemberSizeDistribution(array $filters, array $accessibleBarangays): array
    {
        $query = $this->getBaseHouseholdQuery($filters, $accessibleBarangays);
        
        return $query->select(
            DB::raw('CASE 
                WHEN member_count = 1 THEN "1 member"
                WHEN member_count = 2 THEN "2 members"
                WHEN member_count BETWEEN 3 AND 4 THEN "3-4 members"
                WHEN member_count BETWEEN 5 AND 6 THEN "5-6 members"
                WHEN member_count BETWEEN 7 AND 10 THEN "7-10 members"
                WHEN member_count > 10 THEN "10+ members"
                ELSE "Unknown"
            END as size_group'),
            DB::raw('COUNT(*) as count'),
            DB::raw('AVG(member_count) as avg_size')
        )->groupBy('size_group')
        ->orderByRaw('MIN(member_count)')
        ->get()
        ->toArray();
    }

    /**
     * Get utility analysis
     */
    private function getUtilityAnalysis(array $filters, array $accessibleBarangays): array
    {
        $query = $this->getBaseHouseholdQuery($filters, $accessibleBarangays);
        
        $waterSources = $query->clone()->select('water_source', DB::raw('COUNT(*) as count'))
            ->whereNotNull('water_source')
            ->groupBy('water_source')
            ->orderByDesc('count')
            ->get()
            ->toArray();
            
        $electricitySources = $query->clone()->select('electricity_source', DB::raw('COUNT(*) as count'))
            ->whereNotNull('electricity_source')
            ->groupBy('electricity_source')
            ->orderByDesc('count')
            ->get()
            ->toArray();
            
        $sanitationTypes = $query->clone()->select('sanitation_type', DB::raw('COUNT(*) as count'))
            ->whereNotNull('sanitation_type')
            ->groupBy('sanitation_type')
            ->orderByDesc('count')
            ->get()
            ->toArray();
        
        return [
            'water_sources' => $waterSources,
            'electricity_sources' => $electricitySources,
            'sanitation_types' => $sanitationTypes
        ];
    }

    /**
     * Get geographic statistics
     */
    private function getGeographicStats(array $filters, array $accessibleBarangays): array
    {
        $query = $this->getBaseHouseholdQuery($filters, $accessibleBarangays);
        
        $withCoordinates = $query->clone()->whereNotNull('latitude')->whereNotNull('longitude')->count();
        $withoutCoordinates = $query->clone()->where(function($q) {
            $q->whereNull('latitude')->orWhereNull('longitude');
        })->count();
        
        return [
            'with_coordinates' => $withCoordinates,
            'without_coordinates' => $withoutCoordinates,
            'coordinates_percentage' => $withCoordinates > 0 ? round(($withCoordinates / ($withCoordinates + $withoutCoordinates)) * 100, 1) : 0
        ];
    }

    /**
     * Get household summary statistics
     */
    private function getHouseholdSummaryStats(array $filters, array $accessibleBarangays): array
    {
        $query = $this->getBaseHouseholdQuery($filters, $accessibleBarangays);
        
        $stats = $query->selectRaw('
            COUNT(*) as total_households,
            AVG(member_count) as avg_household_size,
            MIN(member_count) as min_household_size,
            MAX(member_count) as max_household_size,
            SUM(member_count) as total_population
        ')->first();
        
        return [
            'total_households' => $stats->total_households,
            'average_household_size' => round($stats->avg_household_size, 2),
            'min_household_size' => $stats->min_household_size,
            'max_household_size' => $stats->max_household_size,
            'total_population' => $stats->total_population,
        ];
    }

    /**
     * Get household filters from request
     */
    private function getHouseholdFiltersFromRequest(Request $request, array $accessibleBarangays): array
    {
        $filters = [];
        
        // Barangay filter
        if ($request->has('barangay_codes')) {
            $requestedBarangays = (array) $request->get('barangay_codes');
            $filters['barangay_codes'] = array_intersect($requestedBarangays, $accessibleBarangays);
        }
        
        // Household-specific filters
        if ($request->filled('household_type')) {
            $filters['household_type'] = $request->get('household_type');
        }
        
        if ($request->filled('income_bracket')) {
            $filters['income_bracket'] = $request->get('income_bracket');
        }
        
        if ($request->filled('housing_tenure')) {
            $filters['housing_tenure'] = $request->get('housing_tenure');
        }
        
        if ($request->filled('zone')) {
            $filters['zone'] = $request->get('zone');
        }
        
        if ($request->filled('member_count_min')) {
            $filters['member_count_min'] = (int) $request->get('member_count_min');
        }
        
        if ($request->filled('member_count_max')) {
            $filters['member_count_max'] = (int) $request->get('member_count_max');
        }
        
        return $filters;
    }

    /**
     * Get household type display name
     */
    private function getHouseholdTypeDisplay(string $type): string
    {
        return match($type) {
            'nuclear' => 'Nuclear Family',
            'single_parent' => 'Single Parent',
            'extended' => 'Extended Family',
            'childless' => 'Childless Couple',
            'grandparent_led' => 'Grandparent-led',
            'stepfamily' => 'Stepfamily',
            'other' => 'Other',
            default => ucfirst($type),
        };
    }

    /**
     * Get income bracket display name
     */
    private function getIncomeBracketDisplay(string $bracket): string
    {
        return match($bracket) {
            'low' => 'Low (< ₱10,000)',
            'medium' => 'Medium (₱10,000 - ₱50,000)',
            'high' => 'High (> ₱50,000)',
            default => ucfirst($bracket),
        };
    }

    /**
     * Get housing tenure display name
     */
    private function getHousingTenureDisplay(string $tenure): string
    {
        return match($tenure) {
            'owned' => 'Owned',
            'rented' => 'Rented',
            'rent_free' => 'Rent-free',
            'informal_settler' => 'Informal Settler',
            'caretaker' => 'Caretaker',
            default => ucfirst($tenure),
        };
    }
}
