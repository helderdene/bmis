<x-app-with-sidebar>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-gray-900">Population Reports</h1>
    </x-slot>

    <div class="space-y-6">
        <!-- Reports Dashboard -->
        <div class="gov-card">
            <div class="gov-card-header">
                <h2 class="text-xl font-semibold text-gray-900">Report Dashboard</h2>
                <p class="text-sm text-gray-600">Generate population summary and demographic reports</p>
            </div>
            <div class="gov-card-body">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <div class="text-center">
                        <div class="text-3xl font-bold text-gov-primary-600">{{ number_format($stats['total_population']) }}</div>
                        <div class="text-sm text-gray-500">Total Population</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-success-600">{{ $stats['total_barangays'] }}</div>
                        <div class="text-sm text-gray-500">{{ Auth::user()->hasRole(['super_admin', 'admin']) ? 'Total Barangays' : 'Accessible Barangays' }}</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-warning-600">{{ $stats['available_reports'] }}</div>
                        <div class="text-sm text-gray-500">Available Reports</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-gray-600">
                            {{ $stats['last_generated'] ? $stats['last_generated']->diffForHumans() : 'None' }}
                        </div>
                        <div class="text-sm text-gray-500">Last Generated</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Available Reports -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Population Summary Report -->
            <div class="gov-card">
                <div class="gov-card-header">
                    <h3 class="text-lg font-medium text-gray-900">Population Summary Report</h3>
                    <p class="text-sm text-gray-600">Comprehensive demographic breakdown and statistics</p>
                </div>
                <div class="gov-card-body">
                    <div class="space-y-4">
                        <div class="text-sm text-gray-700">
                            <strong>Includes:</strong>
                            <ul class="mt-2 space-y-1 list-disc list-inside">
                                <li>Age group distribution</li>
                                <li>Gender breakdown</li>
                                <li>Zone/area analysis</li>
                                <li>Ethnicity and religion data</li>
                                <li>Education and occupation levels</li>
                                <li>Special categories (4Ps, Senior, PWD, IP)</li>
                                <li>Household statistics</li>
                            </ul>
                        </div>
                        <div class="flex space-x-3">
                            <a href="{{ route('reports.population-summary') }}" 
                               class="flex-1 inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-gov-primary-600 hover:bg-gov-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gov-primary-500">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                </svg>
                                View Report
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Household Distribution Report -->
            <div class="gov-card">
                <div class="gov-card-header">
                    <h3 class="text-lg font-medium text-gray-900">Household Distribution Report</h3>
                    <p class="text-sm text-gray-600">Household analysis and family structure data</p>
                </div>
                <div class="gov-card-body">
                    <div class="space-y-4">
                        <div class="text-sm text-gray-700">
                            <strong>Includes:</strong>
                            <ul class="mt-2 space-y-1 list-disc list-inside">
                                <li>Household type distribution</li>
                                <li>Income level analysis</li>
                                <li>Housing tenure patterns</li>
                                <li>Member size distribution</li>
                                <li>Zone distribution</li>
                                <li>Utilities and infrastructure</li>
                                <li>Geographic analysis</li>
                            </ul>
                        </div>
                        <div class="flex space-x-3">
                            <a href="{{ route('reports.household-distribution') }}" 
                               class="flex-1 inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-gov-primary-600 hover:bg-gov-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gov-primary-500">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                </svg>
                                View Report
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Custom Report Builder -->
            <div class="gov-card">
                <div class="gov-card-header">
                    <h3 class="text-lg font-medium text-gray-900">Custom Report Builder</h3>
                    <p class="text-sm text-gray-600">Create custom reports with drag-and-drop field selection</p>
                </div>
                <div class="gov-card-body">
                    <div class="text-sm text-gray-700">
                        <strong>Features:</strong>
                        <ul class="mt-2 space-y-1 list-disc list-inside">
                            <li>Drag & drop field selection</li>
                            <li>Advanced filtering system</li>
                            <li>Multiple export formats (PDF, Excel, CSV)</li>
                            <li>Save and reuse report templates</li>
                            <li>Real-time preview functionality</li>
                            <li>Barangay-scoped data access</li>
                            <li>Custom sorting and grouping</li>
                        </ul>
                    </div>
                    <div class="flex space-x-3">
                        <a href="{{ route('reports.custom.builder') }}" 
                           class="flex-1 inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                            </svg>
                            Build Custom Report
                        </a>
                    </div>
                </div>
            </div>

            <!-- Special Categories Report -->
            <div class="gov-card">
                <div class="gov-card-header">
                    <h3 class="text-lg font-medium text-gray-900">Special Categories Report</h3>
                    <p class="text-sm text-gray-600">4Ps, Senior Citizens, PWD, and Indigenous People</p>
                </div>
                <div class="gov-card-body">
                    <div class="space-y-4">
                        <div class="text-sm text-gray-700">
                            <strong>Includes:</strong>
                            <ul class="mt-2 space-y-1 list-disc list-inside">
                                <li>4Ps beneficiaries list</li>
                                <li>Senior citizens registry</li>
                                <li>Persons with disabilities</li>
                                <li>Indigenous people records</li>
                                <li>Overlap analysis</li>
                                <li>Zone distribution</li>
                            </ul>
                        </div>
                        <div class="flex space-x-3">
                            <button class="flex-1 inline-flex items-center justify-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gov-primary-500" disabled>
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Coming Soon
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Voter Participation Report -->
            <div class="gov-card">
                <div class="gov-card-header">
                    <h3 class="text-lg font-medium text-gray-900">Voter Participation Report</h3>
                    <p class="text-sm text-gray-600">Electoral participation and registration analysis</p>
                </div>
                <div class="gov-card-body">
                    <div class="space-y-4">
                        <div class="text-sm text-gray-700">
                            <strong>Includes:</strong>
                            <ul class="mt-2 space-y-1 list-disc list-inside">
                                <li>Voter registration rates</li>
                                <li>Age group participation</li>
                                <li>Gender participation</li>
                                <li>Zone analysis</li>
                                <li>Historical voting patterns</li>
                                <li>Registration trends</li>
                            </ul>
                        </div>
                        <div class="flex space-x-3">
                            <button class="flex-1 inline-flex items-center justify-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gov-primary-500" disabled>
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Coming Soon
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="gov-card">
            <div class="gov-card-header">
                <h3 class="text-lg font-medium text-gray-900">Quick Actions</h3>
                <p class="text-sm text-gray-600">Common reporting tasks and shortcuts</p>
            </div>
            <div class="gov-card-body">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <a href="{{ route('reports.population-summary') }}?export=pdf" 
                       class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                        <svg class="w-4 h-4 mr-2 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Export Summary (PDF)
                    </a>
                    <a href="{{ route('reports.population-summary') }}?export=excel" 
                       class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                        <svg class="w-4 h-4 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Export Summary (Excel)
                    </a>
                    <button class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50" disabled>
                        <svg class="w-4 h-4 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a2 2 0 012-2h6l2 2h6a2 2 0 012 2v6a2 2 0 01-2 2H4a2 2 0 01-2-2V7a2 2 0 012-2h4z" />
                        </svg>
                        Schedule Reports
                    </button>
                </div>
            </div>
        </div>

        <!-- Access Information -->
        <div class="bg-blue-50 border border-blue-200 rounded-md p-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-blue-800">Access Information</h3>
                    <div class="mt-2 text-sm text-blue-700">
                        <p>
                            @if(Auth::user()->hasRole(['super_admin', 'admin']))
                                You have system-wide access to all barangay data. Reports will include data from all {{ count($accessibleBarangays) }} barangays.
                            @else
                                Your reports are restricted to your assigned barangay. You can access data from {{ count($accessibleBarangays) }} barangay(s).
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-with-sidebar>
