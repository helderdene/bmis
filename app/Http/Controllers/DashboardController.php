<?php

namespace App\Http\Controllers;

use App\Models\Inhabitant;
use App\Models\Household;
use App\Models\Program;
use App\Models\ProgramBeneficiary;
use App\Models\User;
use App\Models\Barangay;
use App\Services\DashboardWidgetService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Spatie\Activitylog\Models\Activity;

class DashboardController extends Controller
{
    private DashboardWidgetService $widgetService;

    public function __construct(DashboardWidgetService $widgetService)
    {
        $this->widgetService = $widgetService;
    }

    /**
     * Display the dashboard with customizable widgets.
     */
    public function index()
    {
        $user = Auth::user();
        
        // Get user's widget configuration
        $widgets = $this->widgetService->getUserWidgetConfig($user);
        
        // Get data for each enabled widget
        $widgetData = $widgets->mapWithKeys(function ($widget) use ($user) {
            if ($widget['enabled'] ?? true) {
                $data = $this->widgetService->getWidgetData($widget['id'], $user);
                return [$widget['id'] => $data];
            }
            return [];
        });
        
        // Legacy stats for backward compatibility
        $stats = $this->calculateDashboardStats($user);
        $recentActivities = $this->getRecentActivities($user);
        
        return view('dashboard', compact('widgets', 'widgetData', 'stats', 'recentActivities'));
    }

    /**
     * Calculate real dashboard statistics based on user access level.
     */
    private function calculateDashboardStats($user)
    {
        try {
            // Determine accessible barangay codes for filtering
            $accessibleBarangays = $user->getAccessibleBarangayCodes();
            
            // Base queries filtered by user's barangay access
            $inhabitantQuery = Inhabitant::query();
            $householdQuery = Household::query();
            $programQuery = Program::query();
            
            // Check if user has admin roles (with fallback)
            $isAdmin = false;
            try {
                $isAdmin = $user->hasRole(['super_admin', 'admin']);
            } catch (\Exception $e) {
                // If role check fails, assume non-admin
                $isAdmin = false;
            }
            
            if (!$isAdmin && !empty($accessibleBarangays)) {
                $inhabitantQuery->whereIn('barangay_id', function($query) use ($accessibleBarangays) {
                    $query->select('id')->from('barangays')->whereIn('code', $accessibleBarangays);
                });
                $householdQuery->whereIn('barangay_id', function($query) use ($accessibleBarangays) {
                    $query->select('id')->from('barangays')->whereIn('code', $accessibleBarangays);
                });
            }
        } catch (\Exception $e) {
            // Fallback to basic stats if there's an error
            return $this->getFallbackStats();
        }

        // Calculate current period (last 30 days for comparison)
        $thirtyDaysAgo = Carbon::now()->subDays(30);
        $lastMonth = Carbon::now()->subDays(60);

        // Total Active Inhabitants
        $totalInhabitants = $inhabitantQuery->active()->count();
        $inhabitantsLastMonth = $inhabitantQuery->active()
            ->where('created_at', '>=', $thirtyDaysAgo)
            ->count();
        $inhabitantsPreviousMonth = $inhabitantQuery->active()
            ->whereBetween('created_at', [$lastMonth, $thirtyDaysAgo])
            ->count();
        
        $inhabitantsTrend = $this->calculateTrend($inhabitantsLastMonth, $inhabitantsPreviousMonth);

        // Active Households
        $totalHouseholds = $householdQuery->active()->count();
        $householdsLastMonth = $householdQuery->active()
            ->where('created_at', '>=', $thirtyDaysAgo)
            ->count();
        $householdsPreviousMonth = $householdQuery->active()
            ->whereBetween('created_at', [$lastMonth, $thirtyDaysAgo])
            ->count();
        
        $householdsTrend = $this->calculateTrend($householdsLastMonth, $householdsPreviousMonth);

        // Pending Registrations (new inhabitants in last 7 days)
        $pendingRegistrations = $inhabitantQuery
            ->where('created_at', '>=', Carbon::now()->subDays(7))
            ->count();
        $pendingLastWeek = $inhabitantQuery
            ->whereBetween('created_at', [Carbon::now()->subDays(14), Carbon::now()->subDays(7)])
            ->count();
        
        $pendingTrend = $this->calculateTrend($pendingRegistrations, $pendingLastWeek);

        // Active Programs (or can show reports generated)
        $totalPrograms = $programQuery->active()->count();
        $programsLastMonth = $programQuery->active()
            ->where('created_at', '>=', $thirtyDaysAgo)
            ->count();
        $programsPreviousMonth = $programQuery->active()
            ->whereBetween('created_at', [$lastMonth, $thirtyDaysAgo])
            ->count();
        
        $programsTrend = $this->calculateTrend($programsLastMonth, $programsPreviousMonth);

        // Additional demographic stats for more detailed dashboard
        $demographics = $this->calculateDemographicStats($inhabitantQuery);

        return [
            'main_stats' => [
                [
                    'title' => 'Total Residents',
                    'value' => number_format($totalInhabitants),
                    'change' => $inhabitantsTrend['change'],
                    'trend' => $inhabitantsTrend['direction'],
                    'icon' => 'users',
                    'color' => 'gov-primary',
                    'description' => 'Active registered residents'
                ],
                [
                    'title' => 'Active Households',
                    'value' => number_format($totalHouseholds),
                    'change' => $householdsTrend['change'],
                    'trend' => $householdsTrend['direction'],
                    'icon' => 'home',
                    'color' => 'success',
                    'description' => 'Registered households'
                ],
                [
                    'title' => 'New Registrations',
                    'value' => number_format($pendingRegistrations),
                    'change' => $pendingTrend['change'],
                    'trend' => $pendingTrend['direction'],
                    'icon' => 'user-plus',
                    'color' => 'warning',
                    'description' => 'Last 7 days'
                ],
                [
                    'title' => 'Active Programs',
                    'value' => number_format($totalPrograms),
                    'change' => $programsTrend['change'],
                    'trend' => $programsTrend['direction'],
                    'icon' => 'chart',
                    'color' => 'gov-secondary',
                    'description' => 'Available programs'
                ]
            ],
            'demographics' => $demographics,
            'barangay_scope' => $isAdmin ? 'All Barangays' : ($user->barangay ? $user->barangay->name : 'System Wide')
        ];
    }

    /**
     * Calculate demographic breakdown statistics.
     */
    private function calculateDemographicStats($inhabitantQuery)
    {
        return [
            'by_gender' => $inhabitantQuery->select('gender', DB::raw('count(*) as count'))
                ->where('status', 'active')
                ->groupBy('gender')
                ->pluck('count', 'gender')
                ->toArray(),
            
            'by_age_group' => [
                'children' => $inhabitantQuery->where('status', 'active')
                    ->whereRaw('TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) < 18')
                    ->count(),
                'adults' => $inhabitantQuery->where('status', 'active')
                    ->whereRaw('TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) BETWEEN 18 AND 59')
                    ->count(),
                'seniors' => $inhabitantQuery->where('status', 'active')
                    ->whereRaw('TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) >= 60')
                    ->count(),
            ],
            
            'special_populations' => [
                'seniors' => $inhabitantQuery->where('status', 'active')->where('is_senior', true)->count(),
                'pwd' => $inhabitantQuery->where('status', 'active')->where('is_pwd', true)->count(),
                'indigenous' => $inhabitantQuery->where('status', 'active')->where('is_ip', true)->count(),
                '4ps_beneficiaries' => $inhabitantQuery->where('status', 'active')->where('is_4ps', true)->count(),
            ],
            
            'voter_statistics' => [
                'registered_voters' => $inhabitantQuery->where('status', 'active')->where('registered_voter', true)->count(),
                'eligible_not_registered' => $inhabitantQuery->where('status', 'active')
                    ->where('registered_voter', false)
                    ->whereRaw('TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) >= 18')
                    ->count(),
            ]
        ];
    }

    /**
     * Calculate trend percentage and direction.
     */
    private function calculateTrend($current, $previous)
    {
        if ($previous == 0) {
            return [
                'change' => $current > 0 ? '+100%' : '0%',
                'direction' => $current > 0 ? 'up' : 'stable'
            ];
        }

        $percentChange = (($current - $previous) / $previous) * 100;
        $direction = $percentChange > 0 ? 'up' : ($percentChange < 0 ? 'down' : 'stable');
        
        return [
            'change' => ($percentChange >= 0 ? '+' : '') . number_format($percentChange, 1) . '%',
            'direction' => $direction
        ];
    }

    /**
     * Get detailed statistics for AJAX requests.
     */
    public function getDetailedStats(Request $request)
    {
        $user = Auth::user();
        $stats = $this->calculateDashboardStats($user);
        
        return response()->json($stats);
    }

    /**
     * Get chart data for dashboard charts.
     */
    public function getChartData(Request $request, $type)
    {
        $user = Auth::user();
        
        switch ($type) {
            case 'monthly_registrations':
                return $this->getMonthlyRegistrationData($user);
            case 'age_distribution':
                return $this->getAgeDistributionData($user);
            case 'gender_distribution':
                return $this->getGenderDistributionData($user);
            case 'program_enrollment':
                return $this->getProgramEnrollmentData($user);
            case 'household_types':
                return $this->getHouseholdTypesData($user);
            case 'voter_status':
                return $this->getVoterStatusData($user);
            default:
                return response()->json(['error' => 'Unknown chart type'], 400);
        }
    }

    /**
     * Get monthly registration data for charts.
     */
    private function getMonthlyRegistrationData($user)
    {
        $accessibleBarangays = $user->getAccessibleBarangayCodes();
        
        $query = Inhabitant::select(
            DB::raw('YEAR(created_at) as year'),
            DB::raw('MONTH(created_at) as month'),
            DB::raw('COUNT(*) as count')
        )->where('status', 'active');
        
        if (!$user->hasRole(['super_admin', 'admin'])) {
            $query->whereIn('barangay_id', function($subquery) use ($accessibleBarangays) {
                $subquery->select('id')->from('barangays')->whereIn('code', $accessibleBarangays);
            });
        }
        
        $data = $query->where('created_at', '>=', Carbon::now()->subMonths(12))
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();
            
        return response()->json($data);
    }

    /**
     * Get age distribution data for charts.
     */
    private function getAgeDistributionData($user)
    {
        $accessibleBarangays = $user->getAccessibleBarangayCodes();
        
        $query = Inhabitant::select(
            DB::raw('CASE 
                WHEN TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) < 18 THEN "0-17"
                WHEN TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) BETWEEN 18 AND 35 THEN "18-35"
                WHEN TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) BETWEEN 36 AND 59 THEN "36-59"
                ELSE "60+" 
            END as age_group'),
            DB::raw('COUNT(*) as count')
        )->where('status', 'active');
        
        if (!$user->hasRole(['super_admin', 'admin'])) {
            $query->whereIn('barangay_id', function($subquery) use ($accessibleBarangays) {
                $subquery->select('id')->from('barangays')->whereIn('code', $accessibleBarangays);
            });
        }
        
        $data = $query->groupBy('age_group')->get();
        
        return response()->json($data);
    }

    /**
     * Get program enrollment data for charts.
     */
    private function getProgramEnrollmentData($user)
    {
        $accessibleBarangays = $user->getAccessibleBarangayCodes();
        
        // Get accessible barangay IDs
        $accessibleBarangayIds = [];
        if (!$user->hasRole(['super_admin', 'admin']) && !empty($accessibleBarangays)) {
            $accessibleBarangayIds = \App\Models\Barangay::whereIn('code', $accessibleBarangays)
                ->pluck('id')
                ->toArray();
        }
        
        $data = Program::withCount(['beneficiaries' => function ($query) use ($user, $accessibleBarangayIds) {
            if (!$user->hasRole(['super_admin', 'admin']) && !empty($accessibleBarangayIds)) {
                $query->whereIn('barangay_id', $accessibleBarangayIds);
            }
        }])
        ->where('status', 'active')
        ->orderBy('beneficiaries_count', 'desc')
        ->limit(10)
        ->get();
        
        return response()->json($data->map(function ($item) {
            return [
                'program_name' => $item->name,
                'beneficiary_count' => (int) $item->beneficiaries_count
            ];
        }));
    }

    /**
     * Get gender distribution data for charts.
     */
    private function getGenderDistributionData($user)
    {
        $accessibleBarangays = $user->getAccessibleBarangayCodes();
        
        $query = Inhabitant::select(
            'gender',
            DB::raw('COUNT(*) as count')
        )->where('status', 'active');
        
        if (!$user->hasRole(['super_admin', 'admin'])) {
            $query->whereIn('barangay_id', function($subquery) use ($accessibleBarangays) {
                $subquery->select('id')->from('barangays')->whereIn('code', $accessibleBarangays);
            });
        }
        
        $data = $query->groupBy('gender')->get();
        
        return response()->json($data);
    }

    /**
     * Get household types distribution data for charts.
     */
    private function getHouseholdTypesData($user)
    {
        $accessibleBarangays = $user->getAccessibleBarangayCodes();
        
        $query = Household::select(
            'household_type',
            DB::raw('COUNT(*) as count')
        );
        
        if (!$user->hasRole(['super_admin', 'admin'])) {
            $query->whereIn('barangay_id', function($subquery) use ($accessibleBarangays) {
                $subquery->select('id')->from('barangays')->whereIn('code', $accessibleBarangays);
            });
        }
        
        $data = $query->groupBy('household_type')
            ->orderBy('count', 'desc')
            ->get();
        
        return response()->json($data);
    }

    /**
     * Get voter registration status data for charts.
     */
    private function getVoterStatusData($user)
    {
        $accessibleBarangays = $user->getAccessibleBarangayCodes();
        
        $baseQuery = Inhabitant::where('status', 'active')
            ->whereNotNull('birth_date')
            ->where(DB::raw('TIMESTAMPDIFF(YEAR, birth_date, CURDATE())'), '>=', 18); // Only count eligible voters
        
        if (!$user->hasRole(['super_admin', 'admin'])) {
            $baseQuery->whereIn('barangay_id', function($subquery) use ($accessibleBarangays) {
                $subquery->select('id')->from('barangays')->whereIn('code', $accessibleBarangays);
            });
        }
        
        // Count registered voters
        $registeredCount = $baseQuery->clone()->where('registered_voter', true)->count();
        
        // Count non-registered voters
        $notRegisteredCount = $baseQuery->clone()->where('registered_voter', false)->count();
        
        $data = [
            [
                'voter_status' => '1',
                'count' => $registeredCount
            ],
            [
                'voter_status' => '0', 
                'count' => $notRegisteredCount
            ]
        ];
        
        return response()->json($data);
    }

    /**
     * Get all activities for a dedicated activities page.
     */
    public function getAllActivities(Request $request)
    {
        $user = Auth::user();
        $perPage = $request->get('per_page', 20);
        
        $activities = $this->getRecentActivities($user, $perPage * 3); // Get more for pagination
        
        return response()->json([
            'activities' => $activities,
            'total' => $activities->count(),
            'user_scope' => $user->hasRole(['super_admin', 'admin']) ? 'system' : 'barangay'
        ]);
    }

    /**
     * Get recent activities for the dashboard.
     */
    private function getRecentActivities($user, $limit = 10)
    {
        try {
            // Get accessible barangay codes for filtering
            $accessibleBarangays = $user->getAccessibleBarangayCodes();
            $isAdmin = false;
            
            try {
                $isAdmin = $user->hasRole(['super_admin', 'admin']);
            } catch (\Exception $e) {
                $isAdmin = false;
            }

            $query = Activity::with(['causer', 'subject'])
                ->latest()
                ->limit($limit);

            // If not admin, filter activities but include general system activities
            if (!$isAdmin && !empty($accessibleBarangays)) {
                $query->where(function ($q) use ($accessibleBarangays, $user) {
                    // Include activities by this user
                    $q->where('causer_id', $user->id)
                    // Or general system activities (user management, etc.)
                      ->orWhereIn('log_name', ['user_management', 'default'])
                    // Or activities on subjects from accessible barangays
                      ->orWhereHasMorph('subject', [Inhabitant::class], function ($subQuery) use ($accessibleBarangays) {
                          $subQuery->whereIn('barangay_id', function($barangayQuery) use ($accessibleBarangays) {
                              $barangayQuery->select('id')->from('barangays')->whereIn('code', $accessibleBarangays);
                          });
                      })
                      ->orWhereHasMorph('subject', [Household::class], function ($subQuery) use ($accessibleBarangays) {
                          $subQuery->whereIn('barangay_id', function($barangayQuery) use ($accessibleBarangays) {
                              $barangayQuery->select('id')->from('barangays')->whereIn('code', $accessibleBarangays);
                          });
                      });
                });
            }

            $activities = $query->get();

            return $activities->map(function ($activity) {
                return [
                    'id' => $activity->id,
                    'description' => $this->formatActivityDescription($activity),
                    'causer_name' => $activity->causer ? $activity->causer->name : 'System',
                    'time_ago' => $activity->created_at->diffForHumans(),
                    'created_at' => $activity->created_at,
                    'icon' => $this->getActivityIcon($activity),
                    'color' => $this->getActivityColor($activity),
                    'subject_type' => $activity->subject_type,
                    'log_name' => $activity->log_name
                ];
            });

        } catch (\Exception $e) {
            // Return empty activities if there's an error
            return collect([]);
        }
    }

    /**
     * Format activity description for display.
     */
    private function formatActivityDescription($activity)
    {
        $subject = $activity->subject;
        $description = $activity->description;
        
        // Format different types of activities
        switch ($activity->log_name) {
            case 'inhabitant':
                if ($subject && $subject instanceof Inhabitant) {
                    switch ($description) {
                        case 'created':
                            return "New resident registered: {$subject->full_name}";
                        case 'updated':
                            return "Resident profile updated: {$subject->full_name}";
                        case 'soft_deleted':
                            return "Resident moved to trash: {$subject->full_name}";
                        case 'restored':
                            return "Resident restored: {$subject->full_name}";
                        default:
                            return "Resident {$description}: {$subject->full_name}";
                    }
                }
                break;
                
            case 'household':
                if ($subject && $subject instanceof Household) {
                    switch ($description) {
                        case 'created':
                            return "New household created: {$subject->household_id}";
                        case 'updated':
                            return "Household data updated: {$subject->household_id}";
                        case 'soft_deleted':
                            return "Household moved to trash: {$subject->household_id}";
                        case 'restored':
                            return "Household restored: {$subject->household_id}";
                        default:
                            return "Household {$description}: {$subject->household_id}";
                    }
                }
                break;
                
            case 'user_management':
                if ($subject && $subject instanceof User) {
                    switch ($description) {
                        case 'User account created':
                            return "New user account created: {$subject->name}";
                        case 'User account updated':
                            return "User account updated: {$subject->name}";
                        default:
                            return "{$description}: {$subject->name}";
                    }
                }
                break;
                
            default:
                return $description;
        }
        
        return $description;
    }

    /**
     * Get appropriate icon for activity type.
     */
    private function getActivityIcon($activity)
    {
        switch ($activity->log_name) {
            case 'inhabitant':
                switch ($activity->description) {
                    case 'created':
                        return 'user-plus';
                    case 'updated':
                        return 'user-edit';
                    case 'soft_deleted':
                        return 'user-remove';
                    case 'restored':
                        return 'user-check';
                    default:
                        return 'user';
                }
                
            case 'household':
                switch ($activity->description) {
                    case 'created':
                        return 'home-plus';
                    case 'updated':
                        return 'home-edit';
                    default:
                        return 'home';
                }
                
            case 'user_management':
                return 'users';
                
            default:
                return 'activity';
        }
    }

    /**
     * Get appropriate color for activity type.
     */
    private function getActivityColor($activity)
    {
        switch ($activity->log_name) {
            case 'inhabitant':
                switch ($activity->description) {
                    case 'created':
                        return 'success';
                    case 'updated':
                        return 'primary';
                    case 'soft_deleted':
                        return 'warning';
                    case 'restored':
                        return 'success';
                    default:
                        return 'primary';
                }
                
            case 'household':
                switch ($activity->description) {
                    case 'created':
                        return 'success';
                    case 'updated':
                        return 'primary';
                    default:
                        return 'primary';
                }
                
            case 'user_management':
                return 'info';
                
            default:
                return 'gray';
        }
    }

    /**
     * Fallback stats when there's an error calculating real stats.
     */
    private function getFallbackStats()
    {
        return [
            'main_stats' => [
                [
                    'title' => 'Total Residents',
                    'value' => '0',
                    'change' => '0%',
                    'trend' => 'stable',
                    'icon' => 'users',
                    'color' => 'gov-primary',
                    'description' => 'No data available'
                ],
                [
                    'title' => 'Active Households',
                    'value' => '0',
                    'change' => '0%',
                    'trend' => 'stable',
                    'icon' => 'home',
                    'color' => 'success',
                    'description' => 'No data available'
                ],
                [
                    'title' => 'New Registrations',
                    'value' => '0',
                    'change' => '0%',
                    'trend' => 'stable',
                    'icon' => 'user-plus',
                    'color' => 'warning',
                    'description' => 'No data available'
                ],
                [
                    'title' => 'Active Programs',
                    'value' => '0',
                    'change' => '0%',
                    'trend' => 'stable',
                    'icon' => 'chart',
                    'color' => 'gov-secondary',
                    'description' => 'No data available'
                ]
            ],
            'demographics' => [
                'by_gender' => [],
                'by_age_group' => [
                    'children' => 0,
                    'adults' => 0,
                    'seniors' => 0,
                ],
                'special_populations' => [
                    'seniors' => 0,
                    'pwd' => 0,
                    'indigenous' => 0,
                    '4ps_beneficiaries' => 0,
                ],
                'voter_statistics' => [
                    'registered_voters' => 0,
                    'eligible_not_registered' => 0,
                ]
            ],
            'barangay_scope' => 'System Wide'
        ];
    }
}
