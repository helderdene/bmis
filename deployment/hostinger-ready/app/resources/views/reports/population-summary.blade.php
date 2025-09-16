<x-app-with-sidebar>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Population Summary Report</h1>
            <p class="text-sm text-gray-600 mt-1">{{ $summaryData['scope'] }} • Generated {{ $summaryData['generated_at']->format('F j, Y g:i A') }}</p>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Report Actions -->
        <div class="flex items-center justify-between bg-gray-50 rounded-lg p-4 border border-gray-200">
            <div class="flex items-center space-x-2">
                <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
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
                <p class="text-sm text-gray-600">Customize the report scope and parameters</p>
            </div>
            <div class="gov-card-body">
                <form method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4">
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
                        <label class="block text-sm font-medium text-gray-700 mb-1">Gender</label>
                        <select name="gender" class="bmis-select">
                            <option value="">All Genders</option>
                            <option value="Male" {{ ($filters['gender'] ?? '') === 'Male' ? 'selected' : '' }}>Male</option>
                            <option value="Female" {{ ($filters['gender'] ?? '') === 'Female' ? 'selected' : '' }}>Female</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Zone</label>
                        <input type="text" name="zone" value="{{ $filters['zone'] ?? '' }}" 
                               placeholder="Enter zone" class="bmis-input">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Age Range</label>
                        <div class="flex space-x-2">
                            <input type="number" name="age_min" value="{{ $filters['age_min'] ?? '' }}" 
                                   placeholder="Min" min="0" max="150" class="bmis-input">
                            <input type="number" name="age_max" value="{{ $filters['age_max'] ?? '' }}" 
                                   placeholder="Max" min="0" max="150" class="bmis-input">
                        </div>
                    </div>
                    
                    <div class="flex items-end">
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
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="gov-card">
                <div class="gov-card-body text-center">
                    <div class="text-3xl font-bold text-gov-primary-600">{{ number_format($summaryData['total_population']) }}</div>
                    <div class="text-sm text-gray-500 mt-1">Total Population</div>
                </div>
            </div>
            <div class="gov-card">
                <div class="gov-card-body text-center">
                    <div class="text-3xl font-bold text-success-600">{{ number_format($summaryData['household_stats']['total_households']) }}</div>
                    <div class="text-sm text-gray-500 mt-1">Total Households</div>
                </div>
            </div>
            <div class="gov-card">
                <div class="gov-card-body text-center">
                    <div class="text-3xl font-bold text-warning-600">{{ $summaryData['household_stats']['average_household_size'] }}</div>
                    <div class="text-sm text-gray-500 mt-1">Avg. Household Size</div>
                </div>
            </div>
            <div class="gov-card">
                <div class="gov-card-body text-center">
                    <div class="text-3xl font-bold text-info-600">{{ number_format($summaryData['special_categories']['registered_voters']) }}</div>
                    <div class="text-sm text-gray-500 mt-1">Registered Voters</div>
                </div>
            </div>
        </div>

        <!-- Demographic Breakdowns -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Age Groups -->
            <div class="gov-card">
                <div class="gov-card-header">
                    <h3 class="text-lg font-medium text-gray-900">Age Group Distribution</h3>
                </div>
                <div class="gov-card-body">
                    @if(!empty($summaryData['age_groups']))
                        <div class="space-y-3">
                            @foreach($summaryData['age_groups'] as $ageGroup)
                                @php
                                    $percentage = $summaryData['total_population'] > 0 ? round(($ageGroup['count'] / $summaryData['total_population']) * 100, 1) : 0;
                                @endphp
                                <div class="flex items-center justify-between">
                                    <div class="flex-1">
                                        <div class="flex items-center justify-between mb-1">
                                            <span class="text-sm font-medium text-gray-900">{{ $ageGroup['age_group'] }}</span>
                                            <span class="text-sm text-gray-600">{{ number_format($ageGroup['count']) }} ({{ $percentage }}%)</span>
                                        </div>
                                        <div class="w-full bg-gray-200 rounded-full h-2">
                                            <div class="bg-gov-primary-600 h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-4">No age group data available</p>
                    @endif
                </div>
            </div>

            <!-- Gender Distribution -->
            <div class="gov-card">
                <div class="gov-card-header">
                    <h3 class="text-lg font-medium text-gray-900">Gender Distribution</h3>
                </div>
                <div class="gov-card-body">
                    @if(!empty($summaryData['gender']))
                        <div class="space-y-3">
                            @foreach($summaryData['gender'] as $gender)
                                @php
                                    $percentage = $summaryData['total_population'] > 0 ? round(($gender['count'] / $summaryData['total_population']) * 100, 1) : 0;
                                    $colorClass = $gender['gender'] === 'Male' ? 'bg-blue-600' : ($gender['gender'] === 'Female' ? 'bg-pink-600' : 'bg-gray-600');
                                @endphp
                                <div class="flex items-center justify-between">
                                    <div class="flex-1">
                                        <div class="flex items-center justify-between mb-1">
                                            <span class="text-sm font-medium text-gray-900">{{ $gender['gender'] }}</span>
                                            <span class="text-sm text-gray-600">{{ number_format($gender['count']) }} ({{ $percentage }}%)</span>
                                        </div>
                                        <div class="w-full bg-gray-200 rounded-full h-2">
                                            <div class="{{ $colorClass }} h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-4">No gender data available</p>
                    @endif
                </div>
            </div>

            <!-- Special Categories -->
            <div class="gov-card">
                <div class="gov-card-header">
                    <h3 class="text-lg font-medium text-gray-900">Special Categories</h3>
                </div>
                <div class="gov-card-body">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="text-center">
                            <div class="text-2xl font-bold text-blue-600">{{ number_format($summaryData['special_categories']['fourps']) }}</div>
                            <div class="text-xs text-gray-500">4Ps Beneficiaries</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-green-600">{{ number_format($summaryData['special_categories']['senior_citizens']) }}</div>
                            <div class="text-xs text-gray-500">Senior Citizens</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-yellow-600">{{ number_format($summaryData['special_categories']['pwd']) }}</div>
                            <div class="text-xs text-gray-500">PWD</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-purple-600">{{ number_format($summaryData['special_categories']['indigenous_people']) }}</div>
                            <div class="text-xs text-gray-500">Indigenous People</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Zone Distribution -->
            <div class="gov-card">
                <div class="gov-card-header">
                    <h3 class="text-lg font-medium text-gray-900">Zone Distribution</h3>
                </div>
                <div class="gov-card-body">
                    @if(!empty($summaryData['zones']))
                        <div class="space-y-2 max-h-64 overflow-y-auto">
                            @foreach(collect($summaryData['zones'])->sortByDesc('count')->take(10) as $zone)
                                @php
                                    $percentage = $summaryData['total_population'] > 0 ? round(($zone['count'] / $summaryData['total_population']) * 100, 1) : 0;
                                @endphp
                                <div class="flex items-center justify-between">
                                    <span class="text-sm font-medium text-gray-900">Zone {{ $zone['zone'] }}</span>
                                    <span class="text-sm text-gray-600">{{ number_format($zone['count']) }} ({{ $percentage }}%)</span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-4">No zone data available</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Additional Demographics -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Religion -->
            <div class="gov-card">
                <div class="gov-card-header">
                    <h3 class="text-lg font-medium text-gray-900">Religion</h3>
                </div>
                <div class="gov-card-body">
                    @if(!empty($summaryData['religion']))
                        <div class="space-y-2 max-h-48 overflow-y-auto">
                            @foreach(collect($summaryData['religion'])->take(8) as $religion)
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-900">{{ $religion['religion'] }}</span>
                                    <span class="text-sm text-gray-600">{{ number_format($religion['count']) }}</span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-4">No religion data available</p>
                    @endif
                </div>
            </div>

            <!-- Ethnicity -->
            <div class="gov-card">
                <div class="gov-card-header">
                    <h3 class="text-lg font-medium text-gray-900">Ethnicity</h3>
                </div>
                <div class="gov-card-body">
                    @if(!empty($summaryData['ethnicity']))
                        <div class="space-y-2 max-h-48 overflow-y-auto">
                            @foreach(collect($summaryData['ethnicity'])->take(8) as $ethnicity)
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-900">{{ $ethnicity['ethnicity'] }}</span>
                                    <span class="text-sm text-gray-600">{{ number_format($ethnicity['count']) }}</span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-4">No ethnicity data available</p>
                    @endif
                </div>
            </div>

            <!-- Education -->
            <div class="gov-card">
                <div class="gov-card-header">
                    <h3 class="text-lg font-medium text-gray-900">Education Level</h3>
                </div>
                <div class="gov-card-body">
                    @if(!empty($summaryData['education']))
                        <div class="space-y-2 max-h-48 overflow-y-auto">
                            @foreach(collect($summaryData['education'])->take(8) as $education)
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-900">{{ $education['education'] }}</span>
                                    <span class="text-sm text-gray-600">{{ number_format($education['count']) }}</span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-4">No education data available</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Top Occupations -->
        @if(!empty($summaryData['occupation']))
            <div class="gov-card">
                <div class="gov-card-header">
                    <h3 class="text-lg font-medium text-gray-900">Top Occupations</h3>
                </div>
                <div class="gov-card-body">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach(collect($summaryData['occupation'])->take(10) as $occupation)
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-900">{{ $occupation['occupation'] }}</span>
                                <span class="text-sm text-gray-600">{{ number_format($occupation['count']) }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    </div>
</x-app-with-sidebar>
