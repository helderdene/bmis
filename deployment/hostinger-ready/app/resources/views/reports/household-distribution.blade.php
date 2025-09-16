<x-app-with-sidebar>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Household Distribution Report</h1>
            <p class="text-sm text-gray-600 mt-1">{{ $distributionData['scope'] }} • Generated {{ $distributionData['generated_at']->format('F j, Y g:i A') }}</p>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Report Actions -->
        <div class="flex items-center justify-between bg-gray-50 rounded-lg p-4 border border-gray-200">
            <div class="flex items-center space-x-2">
                <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                <span class="text-sm font-medium text-gray-700">Report Actions</span>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('reports.index') }}" 
                   class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gov-primary-500 transition-colors duration-200">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Back to Reports
                </a>
                <a href="{{ request()->fullUrlWithQuery(['export' => 'pdf']) }}" 
                   class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gov-primary-500 transition-colors duration-200">
                    <svg class="w-4 h-4 mr-2 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Export PDF
                </a>
                <a href="{{ request()->fullUrlWithQuery(['export' => 'excel']) }}" 
                   class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gov-primary-500 transition-colors duration-200">
                    <svg class="w-4 h-4 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Export Excel
                </a>
                <a href="{{ request()->fullUrlWithQuery(['export' => 'csv']) }}" 
                   class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gov-primary-500 transition-colors duration-200">
                    <svg class="w-4 h-4 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Export CSV
                </a>
            </div>
        </div>

        <!-- Report Filters -->
        <div class="gov-card">
            <div class="gov-card-header">
                <h3 class="text-lg font-medium text-gray-900">Report Filters</h3>
                <p class="text-sm text-gray-600">Customize the household analysis scope and parameters</p>
            </div>
            <div class="gov-card-body">
                <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    @if(Auth::user()->hasRole(['super_admin', 'admin']) && count($accessibleBarangays) > 1)
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Barangay</label>
                            <select name="barangay_codes[]" multiple class="bmis-select">
                                @foreach($accessibleBarangays as $code)
                                    @php $barangay = \App\Models\Barangay::where('code', $code)->first(); @endphp
                                    <option value="{{ $code }}" {{ in_array($code, $filters['barangay_codes'] ?? []) ? 'selected' : '' }}>
                                        {{ $barangay->name ?? $code }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Household Type</label>
                        <select name="household_type" class="bmis-select">
                            <option value="">All Types</option>
                            <option value="nuclear" {{ ($filters['household_type'] ?? '') === 'nuclear' ? 'selected' : '' }}>Nuclear Family</option>
                            <option value="single_parent" {{ ($filters['household_type'] ?? '') === 'single_parent' ? 'selected' : '' }}>Single Parent</option>
                            <option value="extended" {{ ($filters['household_type'] ?? '') === 'extended' ? 'selected' : '' }}>Extended Family</option>
                            <option value="childless" {{ ($filters['household_type'] ?? '') === 'childless' ? 'selected' : '' }}>Childless Couple</option>
                            <option value="grandparent_led" {{ ($filters['household_type'] ?? '') === 'grandparent_led' ? 'selected' : '' }}>Grandparent-led</option>
                            <option value="stepfamily" {{ ($filters['household_type'] ?? '') === 'stepfamily' ? 'selected' : '' }}>Stepfamily</option>
                            <option value="other" {{ ($filters['household_type'] ?? '') === 'other' ? 'selected' : '' }}>Other</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Income Bracket</label>
                        <select name="income_bracket" class="bmis-select">
                            <option value="">All Income Levels</option>
                            <option value="low" {{ ($filters['income_bracket'] ?? '') === 'low' ? 'selected' : '' }}>Low (< ₱10,000)</option>
                            <option value="medium" {{ ($filters['income_bracket'] ?? '') === 'medium' ? 'selected' : '' }}>Medium (₱10,000 - ₱50,000)</option>
                            <option value="high" {{ ($filters['income_bracket'] ?? '') === 'high' ? 'selected' : '' }}>High (> ₱50,000)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Housing Tenure</label>
                        <select name="housing_tenure" class="bmis-select">
                            <option value="">All Tenure Types</option>
                            <option value="owned" {{ ($filters['housing_tenure'] ?? '') === 'owned' ? 'selected' : '' }}>Owned</option>
                            <option value="rented" {{ ($filters['housing_tenure'] ?? '') === 'rented' ? 'selected' : '' }}>Rented</option>
                            <option value="rent_free" {{ ($filters['housing_tenure'] ?? '') === 'rent_free' ? 'selected' : '' }}>Rent-free</option>
                            <option value="informal_settler" {{ ($filters['housing_tenure'] ?? '') === 'informal_settler' ? 'selected' : '' }}>Informal Settler</option>
                            <option value="caretaker" {{ ($filters['housing_tenure'] ?? '') === 'caretaker' ? 'selected' : '' }}>Caretaker</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Zone</label>
                        <input type="text" name="zone" value="{{ $filters['zone'] ?? '' }}" 
                               placeholder="Enter zone" class="bmis-input">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Member Count Range</label>
                        <div class="flex space-x-2">
                            <input type="number" name="member_count_min" value="{{ $filters['member_count_min'] ?? '' }}" 
                                   placeholder="Min" min="1" max="20" class="bmis-input">
                            <input type="number" name="member_count_max" value="{{ $filters['member_count_max'] ?? '' }}" 
                                   placeholder="Max" min="1" max="20" class="bmis-input">
                        </div>
                    </div>
                    
                    <div class="flex items-end md:col-span-2">
                        <button type="submit" class="w-full bmis-btn-primary">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                            Update Report
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Summary Statistics -->
        <div class="grid grid-cols-1 md:grid-cols-5 gap-6">
            <div class="gov-card">
                <div class="gov-card-body text-center">
                    <div class="text-3xl font-bold text-gov-primary-600">{{ number_format($distributionData['total_households']) }}</div>
                    <div class="text-sm text-gray-500 mt-1">Total Households</div>
                </div>
            </div>
            <div class="gov-card">
                <div class="gov-card-body text-center">
                    <div class="text-3xl font-bold text-success-600">{{ number_format($distributionData['summary_stats']['total_population']) }}</div>
                    <div class="text-sm text-gray-500 mt-1">Total Population</div>
                </div>
            </div>
            <div class="gov-card">
                <div class="gov-card-body text-center">
                    <div class="text-3xl font-bold text-warning-600">{{ $distributionData['summary_stats']['average_household_size'] }}</div>
                    <div class="text-sm text-gray-500 mt-1">Avg. Household Size</div>
                </div>
            </div>
            <div class="gov-card">
                <div class="gov-card-body text-center">
                    <div class="text-3xl font-bold text-info-600">{{ $distributionData['summary_stats']['max_household_size'] }}</div>
                    <div class="text-sm text-gray-500 mt-1">Largest Household</div>
                </div>
            </div>
            <div class="gov-card">
                <div class="gov-card-body text-center">
                    <div class="text-3xl font-bold text-purple-600">{{ $distributionData['geographic_stats']['coordinates_percentage'] }}%</div>
                    <div class="text-sm text-gray-500 mt-1">Geo-located</div>
                </div>
            </div>
        </div>

        <!-- Distribution Analysis -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Household Types -->
            <div class="gov-card">
                <div class="gov-card-header">
                    <h3 class="text-lg font-medium text-gray-900">Household Types</h3>
                </div>
                <div class="gov-card-body">
                    @if(!empty($distributionData['household_types']))
                        <div class="space-y-3">
                            @foreach($distributionData['household_types'] as $type)
                                @php
                                    $percentage = $distributionData['total_households'] > 0 ? round(($type['count'] / $distributionData['total_households']) * 100, 1) : 0;
                                @endphp
                                <div class="flex items-center justify-between">
                                    <div class="flex-1">
                                        <div class="flex items-center justify-between mb-1">
                                            <span class="text-sm font-medium text-gray-900">{{ $type['type_display'] }}</span>
                                            <span class="text-sm text-gray-600">{{ number_format($type['count']) }} ({{ $percentage }}%)</span>
                                        </div>
                                        <div class="w-full bg-gray-200 rounded-full h-2">
                                            <div class="bg-gov-primary-600 h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-4">No household type data available</p>
                    @endif
                </div>
            </div>

            <!-- Income Distribution -->
            <div class="gov-card">
                <div class="gov-card-header">
                    <h3 class="text-lg font-medium text-gray-900">Income Distribution</h3>
                </div>
                <div class="gov-card-body">
                    @if(!empty($distributionData['income_brackets']))
                        <div class="space-y-3">
                            @foreach($distributionData['income_brackets'] as $bracket)
                                @php
                                    $percentage = $distributionData['total_households'] > 0 ? round(($bracket['count'] / $distributionData['total_households']) * 100, 1) : 0;
                                    $colorClass = match($bracket['bracket']) {
                                        'low' => 'bg-red-500',
                                        'medium' => 'bg-yellow-500',
                                        'high' => 'bg-green-500',
                                        default => 'bg-gray-500'
                                    };
                                @endphp
                                <div class="flex items-center justify-between">
                                    <div class="flex-1">
                                        <div class="flex items-center justify-between mb-1">
                                            <span class="text-sm font-medium text-gray-900">{{ $bracket['bracket_display'] }}</span>
                                            <span class="text-sm text-gray-600">{{ number_format($bracket['count']) }} ({{ $percentage }}%)</span>
                                        </div>
                                        <div class="w-full bg-gray-200 rounded-full h-2">
                                            <div class="{{ $colorClass }} h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-4">No income data available</p>
                    @endif
                </div>
            </div>

            <!-- Housing Tenure -->
            <div class="gov-card">
                <div class="gov-card-header">
                    <h3 class="text-lg font-medium text-gray-900">Housing Tenure</h3>
                </div>
                <div class="gov-card-body">
                    @if(!empty($distributionData['housing_tenure']))
                        <div class="space-y-3">
                            @foreach($distributionData['housing_tenure'] as $tenure)
                                @php
                                    $percentage = $distributionData['total_households'] > 0 ? round(($tenure['count'] / $distributionData['total_households']) * 100, 1) : 0;
                                @endphp
                                <div class="flex items-center justify-between">
                                    <div class="flex-1">
                                        <div class="flex items-center justify-between mb-1">
                                            <span class="text-sm font-medium text-gray-900">{{ $tenure['tenure_display'] }}</span>
                                            <span class="text-sm text-gray-600">{{ number_format($tenure['count']) }} ({{ $percentage }}%)</span>
                                        </div>
                                        <div class="w-full bg-gray-200 rounded-full h-2">
                                            <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-4">No housing tenure data available</p>
                    @endif
                </div>
            </div>

            <!-- Member Size Distribution -->
            <div class="gov-card">
                <div class="gov-card-header">
                    <h3 class="text-lg font-medium text-gray-900">Household Size Distribution</h3>
                </div>
                <div class="gov-card-body">
                    @if(!empty($distributionData['member_size_distribution']))
                        <div class="space-y-3">
                            @foreach($distributionData['member_size_distribution'] as $size)
                                @php
                                    $percentage = $distributionData['total_households'] > 0 ? round(($size['count'] / $distributionData['total_households']) * 100, 1) : 0;
                                @endphp
                                <div class="flex items-center justify-between">
                                    <div class="flex-1">
                                        <div class="flex items-center justify-between mb-1">
                                            <span class="text-sm font-medium text-gray-900">{{ $size['size_group'] }}</span>
                                            <span class="text-sm text-gray-600">{{ number_format($size['count']) }} ({{ $percentage }}%)</span>
                                        </div>
                                        <div class="w-full bg-gray-200 rounded-full h-2">
                                            <div class="bg-purple-600 h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-4">No household size data available</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Zone Distribution -->
        @if(!empty($distributionData['zone_distribution']))
            <div class="gov-card">
                <div class="gov-card-header">
                    <h3 class="text-lg font-medium text-gray-900">Zone Distribution</h3>
                </div>
                <div class="gov-card-body">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach(collect($distributionData['zone_distribution'])->sortBy('zone') as $zone)
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <span class="text-sm font-medium text-gray-900">Zone {{ $zone['zone'] }}</span>
                                <span class="text-sm text-gray-600">{{ number_format($zone['count']) }} households</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        <!-- Utilities Analysis -->
        @if(!empty($distributionData['utility_analysis']))
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Water Sources -->
                <div class="gov-card">
                    <div class="gov-card-header">
                        <h3 class="text-lg font-medium text-gray-900">Water Sources</h3>
                    </div>
                    <div class="gov-card-body">
                        <div class="space-y-2">
                            @foreach(collect($distributionData['utility_analysis']['water_sources'])->take(6) as $source)
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-900">{{ ucwords(str_replace('_', ' ', $source['water_source'])) }}</span>
                                    <span class="text-sm text-gray-600">{{ number_format($source['count']) }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Electricity Sources -->
                <div class="gov-card">
                    <div class="gov-card-header">
                        <h3 class="text-lg font-medium text-gray-900">Electricity Sources</h3>
                    </div>
                    <div class="gov-card-body">
                        <div class="space-y-2">
                            @foreach(collect($distributionData['utility_analysis']['electricity_sources'])->take(6) as $source)
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-900">{{ ucwords(str_replace('_', ' ', $source['electricity_source'])) }}</span>
                                    <span class="text-sm text-gray-600">{{ number_format($source['count']) }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Sanitation Types -->
                <div class="gov-card">
                    <div class="gov-card-header">
                        <h3 class="text-lg font-medium text-gray-900">Sanitation Types</h3>
                    </div>
                    <div class="gov-card-body">
                        <div class="space-y-2">
                            @foreach(collect($distributionData['utility_analysis']['sanitation_types'])->take(6) as $type)
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-900">{{ ucwords(str_replace('_', ' ', $type['sanitation_type'])) }}</span>
                                    <span class="text-sm text-gray-600">{{ number_format($type['count']) }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</x-app-with-sidebar>
