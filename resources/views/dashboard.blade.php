<x-app-with-sidebar>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
    </x-slot>

    <div class="space-y-6">
        <!-- Welcome Section -->
        <div class="gov-card dashboard-welcome">
            <div class="gov-card-body">
                <div class="flex items-center space-x-4">
                    <div class="flex-shrink-0">
                        <div class="manila-logo">
                            <img src="{{ asset('images/Barangay.svg') }}" alt="Barangay Logo" class="w-full h-full object-contain">
                        </div>
                    </div>
                    <div class="flex-1">
                        <h2 class="text-xl font-semibold text-gray-900">
                            Barangay Management Information System
                        </h2>
                        <p class="text-gray-600 mt-1">
                            Manila City Government • Inhabitant Profiling Module
                        </p>
                        <div class="mt-3 flex items-center space-x-4 text-sm text-gray-500">
                            <div class="flex items-center space-x-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                <span>{{ auth()->user()->position ?? 'System User' }}</span>
                            </div>
                            @if(auth()->user()->last_login_at)
                                <div class="flex items-center space-x-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span>Last login: {{ auth()->user()->last_login_at->diffForHumans() }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Dashboard Statistics -->
        <div>
            <h3 class="text-lg font-medium text-gray-900 mb-4">Overview</h3>
            <x-dashboard-stats :stats="$stats" />
        </div>

        <!-- Geographic Overview Section -->
        <div class="space-y-6">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-medium text-gray-900">Geographic Overview</h3>
                <div class="text-sm text-gray-500">
                    <span class="inline-flex items-center space-x-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>{{ $stats['barangay_scope'] ?? 'System Wide' }}</span>
                    </span>
                </div>
            </div>

            <!-- Manila Map Widget -->
            <div class="gov-card">
                <div class="gov-card-header">
                    <h4 class="text-md font-medium text-gray-900">Manila Districts Map</h4>
                    <p class="text-sm text-gray-600">Interactive map showing population and household distribution across Manila districts</p>
                </div>
                <div class="gov-card-body">
                    <div id="dashboard-manila-map" style="height: 600px;" class="rounded-lg overflow-hidden"></div>
                </div>
            </div>
        </div>

        <!-- Demographic Charts Section -->
        <div class="space-y-6">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-medium text-gray-900">Demographic Analytics</h3>
                <div class="text-sm text-gray-500">
                    <span class="inline-flex items-center space-x-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>{{ $stats['barangay_scope'] ?? 'System Wide' }}</span>
                    </span>
                </div>
            </div>

            <!-- Charts Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Age Distribution Chart -->
                <div class="gov-card">
                    <div class="gov-card-header">
                        <h4 class="text-md font-medium text-gray-900">Age Distribution</h4>
                        <p class="text-sm text-gray-600">Population breakdown by age groups</p>
                    </div>
                    <div class="gov-card-body">
                        <div class="chart-container" style="height: 300px;">
                            <canvas id="ageDistributionChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Gender Distribution Chart -->
                <div class="gov-card">
                    <div class="gov-card-header">
                        <h4 class="text-md font-medium text-gray-900">Gender Distribution</h4>
                        <p class="text-sm text-gray-600">Population breakdown by gender</p>
                    </div>
                    <div class="gov-card-body">
                        <div class="chart-container" style="height: 300px;">
                            <canvas id="genderDistributionChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Monthly Registrations Chart -->
                <div class="gov-card lg:col-span-2">
                    <div class="gov-card-header">
                        <h4 class="text-md font-medium text-gray-900">Registration Trends</h4>
                        <p class="text-sm text-gray-600">Monthly new resident registrations over the past year</p>
                    </div>
                    <div class="gov-card-body">
                        <div class="chart-container" style="height: 300px;">
                            <canvas id="monthlyRegistrationsChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Voter Status Chart -->
                <div class="gov-card">
                    <div class="gov-card-header">
                        <h4 class="text-md font-medium text-gray-900">Voter Registration Status</h4>
                        <p class="text-sm text-gray-600">Registered vs non-registered voters</p>
                    </div>
                    <div class="gov-card-body">
                        <div class="chart-container" style="height: 300px;">
                            <canvas id="voterStatusChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Household Types Chart -->
                <div class="gov-card">
                    <div class="gov-card-header">
                        <h4 class="text-md font-medium text-gray-900">Household Types</h4>
                        <p class="text-sm text-gray-600">Distribution by household classification</p>
                    </div>
                    <div class="gov-card-body">
                        <div class="chart-container" style="height: 300px;">
                            <canvas id="householdTypesChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Program Analytics (if user has access) -->
            @can('programs.view')
                <div class="gov-card">
                    <div class="gov-card-header">
                        <h4 class="text-md font-medium text-gray-900">Program Enrollment</h4>
                        <p class="text-sm text-gray-600">Active beneficiaries by program</p>
                    </div>
                    <div class="gov-card-body">
                        <div class="chart-container" style="height: 400px;">
                            <canvas id="programEnrollmentChart"></canvas>
                        </div>
                    </div>
                </div>
            @endcan
        </div>

        <!-- Quick Actions -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Quick Actions Card -->
            <div class="gov-card">
                <div class="gov-card-header">
                    <h3 class="text-lg font-medium text-gray-900">Quick Actions</h3>
                </div>
                <div class="gov-card-body">
                    <div class="grid grid-cols-1 gap-3">
                        @can('inhabitants.create')
                            <a href="{{ route('inhabitants.create') }}" class="action-card">
                                <div class="flex items-center space-x-3">
                                    <div class="action-icon" style="--icon-from: #3B82F6; --icon-to: #1E40AF;">
                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                        </svg>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-sm font-semibold text-gray-900">Register New Resident</p>
                                        <p class="text-xs text-gray-500 mt-1">Add a new resident to the system</p>
                                    </div>
                                </div>
                            </a>
                        @endcan

                        @can('inhabitants.view')
                            <a href="{{ route('inhabitants.index') }}" class="action-card">
                                <div class="flex items-center space-x-3">
                                    <div class="action-icon" style="--icon-from: #10B981; --icon-to: #059669;">
                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                        </svg>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-sm font-semibold text-gray-900">Search Residents</p>
                                        <p class="text-xs text-gray-500 mt-1">Find and manage resident records</p>
                                    </div>
                                </div>
                            </a>
                        @endcan

                        @can('households.view')
                            <a href="{{ route('households.index') }}" class="action-card">
                                <div class="flex items-center space-x-3">
                                    <div class="action-icon" style="--icon-from: #F97316; --icon-to: #EA580C;">
                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                        </svg>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-sm font-semibold text-gray-900">Household Management</p>
                                        <p class="text-xs text-gray-500 mt-1">Manage household records and members</p>
                                    </div>
                                </div>
                            </a>
                        @endcan

                        @can('households.create')
                            <a href="{{ route('households.create') }}" class="action-card">
                                <div class="flex items-center space-x-3">
                                    <div class="action-icon" style="--icon-from: #84CC16; --icon-to: #65A30D;">
                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                                        </svg>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-sm font-semibold text-gray-900">Create Household</p>
                                        <p class="text-xs text-gray-500 mt-1">Register a new household record</p>
                                    </div>
                                </div>
                            </a>
                        @endcan

                        @can('programs.view')
                            <a href="{{ route('programs.index') }}" class="action-card">
                                <div class="flex items-center space-x-3">
                                    <div class="action-icon" style="--icon-from: #8B5CF6; --icon-to: #7C3AED;">
                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2m8 0V6a2 2 0 012 2v6M8 6V4a2 2 0 012-2h4a2 2 0 012 2v2m-8 0V6a2 2 0 00-2 2v6.036c0 .033 0 .084 0 .055l.07 10.933a2 2 0 002 2h12a2 2 0 002-2l.07-10.933c0-.029 0 .022 0-.055V8a2 2 0 00-2-2z" />
                                        </svg>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-sm font-semibold text-gray-900">Benefit Programs</p>
                                        <p class="text-xs text-gray-500 mt-1">Manage assistance programs</p>
                                    </div>
                                </div>
                            </a>
                        @endcan

                        @can('beneficiaries.view')
                            <a href="{{ route('beneficiaries.index') }}" class="action-card">
                                <div class="flex items-center space-x-3">
                                    <div class="action-icon" style="--icon-from: #06B6D4; --icon-to: #0891B2;">
                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                        </svg>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-sm font-semibold text-gray-900">Beneficiaries</p>
                                        <p class="text-xs text-gray-500 mt-1">Manage program beneficiaries</p>
                                    </div>
                                </div>
                            </a>
                        @endcan

                        @can('distributions.view')
                            <a href="{{ route('distributions.index') }}" class="action-card">
                                <div class="flex items-center space-x-3">
                                    <div class="action-icon" style="--icon-from: #EF4444; --icon-to: #DC2626;">
                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                                        </svg>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-sm font-semibold text-gray-900">Distributions</p>
                                        <p class="text-xs text-gray-500 mt-1">Verify benefit distributions</p>
                                    </div>
                                </div>
                            </a>
                        @endcan

                        @can('reports.view')
                            <a href="#" class="action-card">
                                <div class="flex items-center space-x-3">
                                    <div class="action-icon" style="--icon-from: #F59E0B; --icon-to: #D97706;">
                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-sm font-semibold text-gray-900">Generate Reports</p>
                                        <p class="text-xs text-gray-500 mt-1">Create barangay population reports</p>
                                    </div>
                                </div>
                            </a>
                        @endcan
                    </div>
                </div>
            </div>

            <!-- Recent Activity Card -->
            <div class="gov-card">
                <div class="gov-card-header">
                    <h3 class="text-lg font-medium text-gray-900">Recent Activity</h3>
                    <p class="text-sm text-gray-600">Latest system actions and updates</p>
                </div>
                <div class="gov-card-body">
                    <x-recent-activity :activities="$recentActivities" />
                </div>
            </div>
        </div>

        <!-- System Status -->
        @if(auth()->user()->hasRole(['super_admin', 'admin']))
            <div class="gov-card">
                <div class="gov-card-header">
                    <h3 class="text-lg font-medium text-gray-900">System Status</h3>
                </div>
                <div class="gov-card-body">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="text-center">
                            <div class="text-2xl font-semibold text-success-600">98.5%</div>
                            <div class="text-sm text-gray-500">System Uptime</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-semibold text-gov-primary-600">2.3GB</div>
                            <div class="text-sm text-gray-500">Database Size</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-semibold text-warning-600">5</div>
                            <div class="text-sm text-gray-500">Pending Approvals</div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Dashboard Customization Controls -->
    <div class="mt-8 pt-6 border-t border-gray-200">
        <div class="flex items-center justify-center space-x-3">
            <button id="customize-dashboard" 
                    class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gov-primary-500 transition-colors duration-200">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                Customize Dashboard
            </button>
            <button id="reset-dashboard" 
                    class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gov-primary-500 transition-colors duration-200">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
                Reset Layout
            </button>
        </div>
        <div class="text-center mt-3">
            <p class="text-sm text-gray-500">Personalize your dashboard by customizing widgets and layout</p>
        </div>
    </div>
</x-app-with-sidebar>
