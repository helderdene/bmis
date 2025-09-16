<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

/**
 * Dashboard Widget Service
 * Manages customizable dashboard widgets with role-based configuration and barangay access controls
 */
class DashboardWidgetService
{
    /**
     * Available widget types with their configurations
     */
    private array $availableWidgets = [
        'statistics' => [
            'id' => 'statistics',
            'name' => 'Overview Statistics',
            'description' => 'Key metrics and performance indicators',
            'component' => 'dashboard-stats',
            'category' => 'overview',
            'roles' => ['super_admin', 'admin', 'approver', 'encoder'],
            'default_enabled' => true,
            'default_position' => 1,
            'size' => 'full-width',
            'data_source' => 'dashboard_stats'
        ],
        'demographic_charts' => [
            'id' => 'demographic_charts',
            'name' => 'Demographic Charts',
            'description' => 'Population analytics and visualizations',
            'component' => 'demographic-charts',
            'category' => 'analytics',
            'roles' => ['super_admin', 'admin', 'approver', 'encoder'],
            'default_enabled' => true,
            'default_position' => 2,
            'size' => 'full-width',
            'data_source' => 'demographic_charts'
        ],
        'quick_actions' => [
            'id' => 'quick_actions',
            'name' => 'Quick Actions',
            'description' => 'Frequently used operations and shortcuts',
            'component' => 'quick-actions',
            'category' => 'navigation',
            'roles' => ['super_admin', 'admin', 'approver', 'encoder'],
            'default_enabled' => true,
            'default_position' => 3,
            'size' => 'half-width',
            'data_source' => 'quick_actions'
        ],
        'recent_activity' => [
            'id' => 'recent_activity',
            'name' => 'Recent Activity',
            'description' => 'Latest system activities and updates',
            'component' => 'recent-activity',
            'category' => 'monitoring',
            'roles' => ['super_admin', 'admin', 'approver', 'encoder'],
            'default_enabled' => true,
            'default_position' => 4,
            'size' => 'half-width',
            'data_source' => 'recent_activities'
        ],
        'system_status' => [
            'id' => 'system_status',
            'name' => 'System Status',
            'description' => 'System health and performance metrics',
            'component' => 'system-status',
            'category' => 'monitoring',
            'roles' => ['super_admin', 'admin'],
            'default_enabled' => true,
            'default_position' => 5,
            'size' => 'full-width',
            'data_source' => 'system_status'
        ],
        'barangay_overview' => [
            'id' => 'barangay_overview',
            'name' => 'Barangay Overview',
            'description' => 'Local barangay information and statistics',
            'component' => 'barangay-overview',
            'category' => 'overview',
            'roles' => ['approver', 'encoder'],
            'default_enabled' => true,
            'default_position' => 1,
            'size' => 'full-width',
            'data_source' => 'barangay_overview'
        ],
        'program_summary' => [
            'id' => 'program_summary',
            'name' => 'Program Summary',
            'description' => 'Benefits and assistance program overview',
            'component' => 'program-summary',
            'category' => 'programs',
            'roles' => ['super_admin', 'admin', 'approver', 'encoder'],
            'default_enabled' => false,
            'default_position' => 6,
            'size' => 'half-width',
            'data_source' => 'program_summary',
            'permissions' => ['programs.view']
        ],
        'pending_approvals' => [
            'id' => 'pending_approvals',
            'name' => 'Pending Approvals',
            'description' => 'Items requiring approval or verification',
            'component' => 'pending-approvals',
            'category' => 'workflow',
            'roles' => ['super_admin', 'admin', 'approver'],
            'default_enabled' => true,
            'default_position' => 7,
            'size' => 'half-width',
            'data_source' => 'pending_approvals'
        ],
        'user_management' => [
            'id' => 'user_management',
            'name' => 'User Management',
            'description' => 'User accounts and access control overview',
            'component' => 'user-management',
            'category' => 'administration',
            'roles' => ['super_admin'],
            'default_enabled' => true,
            'default_position' => 8,
            'size' => 'full-width',
            'data_source' => 'user_management'
        ],
        'data_quality' => [
            'id' => 'data_quality',
            'name' => 'Data Quality',
            'description' => 'Data completeness and validation status',
            'component' => 'data-quality',
            'category' => 'monitoring',
            'roles' => ['super_admin', 'admin', 'approver'],
            'default_enabled' => false,
            'default_position' => 9,
            'size' => 'half-width',
            'data_source' => 'data_quality'
        ]
    ];

    /**
     * Get available widgets for a user based on their role and permissions
     */
    public function getAvailableWidgets(User $user): Collection
    {
        return collect($this->availableWidgets)->filter(function ($widget) use ($user) {
            // Check role access
            $hasRole = $user->hasAnyRole($widget['roles']);
            
            // Check specific permissions if required
            if (isset($widget['permissions'])) {
                $hasPermissions = collect($widget['permissions'])->every(function ($permission) use ($user) {
                    return $user->can($permission);
                });
                return $hasRole && $hasPermissions;
            }
            
            return $hasRole;
        })->values();
    }

    /**
     * Get user's current widget configuration
     */
    public function getUserWidgetConfig(User $user): Collection
    {
        $cacheKey = "dashboard_widgets_user_{$user->id}";
        
        return Cache::remember($cacheKey, 3600, function () use ($user) {
            // Check if user has custom configuration
            $customConfig = $user->preferences['dashboard_widgets'] ?? null;
            
            if ($customConfig) {
                return collect($customConfig)->map(function ($config, $widgetId) {
                    $widget = $this->availableWidgets[$widgetId] ?? null;
                    if (!$widget) return null;
                    
                    return array_merge($widget, $config);
                })->filter()->values();
            }
            
            // Return default configuration for user's role
            return $this->getDefaultConfiguration($user);
        });
    }

    /**
     * Get default widget configuration for a user's role
     */
    public function getDefaultConfiguration(User $user): Collection
    {
        $availableWidgets = $this->getAvailableWidgets($user);
        
        return $availableWidgets->filter(function ($widget) {
            return $widget['default_enabled'];
        })->map(function ($widget) {
            return array_merge($widget, [
                'enabled' => true,
                'position' => $widget['default_position'],
                'customized' => false
            ]);
        })->sortBy('position')->values();
    }

    /**
     * Update user's widget configuration
     */
    public function updateUserWidgetConfig(User $user, array $config): void
    {
        $preferences = $user->preferences ?? [];
        $preferences['dashboard_widgets'] = $config;
        
        $user->update(['preferences' => $preferences]);
        
        // Clear cache
        $cacheKey = "dashboard_widgets_user_{$user->id}";
        Cache::forget($cacheKey);
    }

    /**
     * Reset user's widget configuration to defaults
     */
    public function resetUserWidgetConfig(User $user): void
    {
        $preferences = $user->preferences ?? [];
        unset($preferences['dashboard_widgets']);
        
        $user->update(['preferences' => $preferences]);
        
        // Clear cache
        $cacheKey = "dashboard_widgets_user_{$user->id}";
        Cache::forget($cacheKey);
    }

    /**
     * Get widget data for rendering
     */
    public function getWidgetData(string $widgetId, User $user): array
    {
        $widget = $this->availableWidgets[$widgetId] ?? null;
        if (!$widget) {
            return [];
        }

        switch ($widget['data_source']) {
            case 'dashboard_stats':
                return $this->getDashboardStats($user);
            
            case 'demographic_charts':
                return $this->getDemographicChartsData($user);
            
            case 'quick_actions':
                return $this->getQuickActionsData($user);
            
            case 'recent_activities':
                return $this->getRecentActivitiesData($user);
            
            case 'system_status':
                return $this->getSystemStatusData($user);
            
            case 'barangay_overview':
                return $this->getBarangayOverviewData($user);
            
            case 'program_summary':
                return $this->getProgramSummaryData($user);
            
            case 'pending_approvals':
                return $this->getPendingApprovalsData($user);
            
            case 'user_management':
                return $this->getUserManagementData($user);
            
            case 'data_quality':
                return $this->getDataQualityData($user);
            
            default:
                return [];
        }
    }

    /**
     * Get dashboard statistics data
     */
    private function getDashboardStats(User $user): array
    {
        // Use the existing DashboardController logic
        $controller = app(\App\Http\Controllers\DashboardController::class);
        $reflection = new \ReflectionClass($controller);
        $method = $reflection->getMethod('calculateDashboardStats');
        $method->setAccessible(true);
        
        return $method->invoke($controller, $user);
    }

    /**
     * Get demographic charts data
     */
    private function getDemographicChartsData(User $user): array
    {
        return [
            'enabled_charts' => ['age_distribution', 'gender_distribution', 'monthly_registrations', 'voter_status', 'household_types'],
            'barangay_scope' => $user->hasRole(['super_admin', 'admin']) ? 'system' : 'barangay'
        ];
    }

    /**
     * Get quick actions data
     */
    private function getQuickActionsData(User $user): array
    {
        $actions = [];
        
        if ($user->can('inhabitants.create')) {
            $actions[] = [
                'title' => 'Register New Resident',
                'description' => 'Add a new resident to the system',
                'url' => route('inhabitants.create'),
                'icon' => 'user-plus',
                'color' => 'primary'
            ];
        }
        
        if ($user->can('inhabitants.view')) {
            $actions[] = [
                'title' => 'Search Residents',
                'description' => 'Find and manage resident records',
                'url' => route('inhabitants.index'),
                'icon' => 'search',
                'color' => 'success'
            ];
        }
        
        if ($user->can('households.view')) {
            $actions[] = [
                'title' => 'Household Management',
                'description' => 'Manage household records and members',
                'url' => route('households.index'),
                'icon' => 'home',
                'color' => 'warning'
            ];
        }
        
        if ($user->can('households.create')) {
            $actions[] = [
                'title' => 'Create Household',
                'description' => 'Register a new household record',
                'url' => route('households.create'),
                'icon' => 'home-plus',
                'color' => 'info'
            ];
        }
        
        if ($user->can('programs.view')) {
            $actions[] = [
                'title' => 'Benefit Programs',
                'description' => 'Manage assistance programs',
                'url' => route('programs.index'),
                'icon' => 'chart',
                'color' => 'secondary'
            ];
        }

        return ['actions' => $actions];
    }

    /**
     * Get recent activities data
     */
    private function getRecentActivitiesData(User $user): array
    {
        // This would typically fetch recent activities with barangay filtering
        // For now, return a placeholder structure
        return [
            'activities' => [],
            'total_count' => 0,
            'view_all_url' => route('dashboard.activities')
        ];
    }

    /**
     * Get system status data
     */
    private function getSystemStatusData(User $user): array
    {
        if (!$user->hasRole(['super_admin', 'admin'])) {
            return [];
        }

        return [
            'uptime' => '98.5%',
            'database_size' => '2.3GB',
            'pending_approvals' => 5,
            'active_users' => 125,
            'system_health' => 'good'
        ];
    }

    /**
     * Get barangay overview data
     */
    private function getBarangayOverviewData(User $user): array
    {
        $barangay = $user->barangay;
        
        if (!$barangay) {
            return [];
        }

        return [
            'barangay' => $barangay,
            'population' => 0, // Would be calculated from inhabitants
            'households' => 0, // Would be calculated from households
            'active_programs' => 0, // Would be calculated from programs
            'recent_registrations' => 0 // Last 30 days
        ];
    }

    /**
     * Get program summary data
     */
    private function getProgramSummaryData(User $user): array
    {
        if (!$user->can('programs.view')) {
            return [];
        }

        return [
            'active_programs' => 0,
            'total_beneficiaries' => 0,
            'pending_applications' => 0,
            'distributions_today' => 0
        ];
    }

    /**
     * Get pending approvals data
     */
    private function getPendingApprovalsData(User $user): array
    {
        if (!$user->hasRole(['super_admin', 'admin', 'approver'])) {
            return [];
        }

        return [
            'pending_inhabitants' => 0,
            'pending_programs' => 0,
            'pending_distributions' => 0,
            'pending_users' => 0
        ];
    }

    /**
     * Get user management data
     */
    private function getUserManagementData(User $user): array
    {
        if (!$user->hasRole('super_admin')) {
            return [];
        }

        return [
            'total_users' => 0,
            'active_users' => 0,
            'pending_approvals' => 0,
            'locked_accounts' => 0
        ];
    }

    /**
     * Get data quality data
     */
    private function getDataQualityData(User $user): array
    {
        if (!$user->hasRole(['super_admin', 'admin', 'approver'])) {
            return [];
        }

        return [
            'completeness_score' => 85,
            'validation_errors' => 12,
            'duplicate_records' => 3,
            'missing_photos' => 45
        ];
    }

    /**
     * Get widget categories
     */
    public function getWidgetCategories(): array
    {
        return [
            'overview' => [
                'name' => 'Overview',
                'description' => 'Summary and key metrics',
                'icon' => 'chart-bar'
            ],
            'analytics' => [
                'name' => 'Analytics',
                'description' => 'Data visualization and insights',
                'icon' => 'chart-pie'
            ],
            'navigation' => [
                'name' => 'Navigation',
                'description' => 'Quick access and shortcuts',
                'icon' => 'cursor-click'
            ],
            'monitoring' => [
                'name' => 'Monitoring',
                'description' => 'System and activity monitoring',
                'icon' => 'eye'
            ],
            'programs' => [
                'name' => 'Programs',
                'description' => 'Benefits and assistance programs',
                'icon' => 'gift'
            ],
            'workflow' => [
                'name' => 'Workflow',
                'description' => 'Approval and verification processes',
                'icon' => 'clipboard-check'
            ],
            'administration' => [
                'name' => 'Administration',
                'description' => 'System administration and management',
                'icon' => 'cog'
            ]
        ];
    }
}
