<x-app-with-sidebar>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-gray-900">Residents</h1>
    </x-slot>

    <div class="p-6">
        <!-- Action Buttons -->
        <div class="flex flex-wrap justify-end gap-4 mb-8">
            @can('create', App\Models\Inhabitant::class)
                <a href="{{ route('inhabitants.create') }}" 
                   class="gov-btn gov-btn-primary gov-btn-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Add New Resident
                </a>
            @endcan
            
            <div class="gov-btn-group">
                @can('inhabitants.export')
                    <!-- Export Dropdown -->
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" 
                                class="gov-btn gov-btn-success">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            Export
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        
                        <div x-show="open" @click.away="open = false" 
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="transform opacity-0 scale-95"
                             x-transition:enter-end="transform opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="transform opacity-100 scale-100"
                             x-transition:leave-end="transform opacity-0 scale-95"
                             class="absolute right-0 z-10 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200">
                            <div class="py-1">
                                <a href="{{ route('inhabitants.export', request()->query() + ['format' => 'excel']) }}" 
                                   class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                    <svg class="w-4 h-4 mr-3 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                    Export to Excel
                                </a>
                                <a href="{{ route('inhabitants.export', request()->query() + ['format' => 'csv']) }}" 
                                   class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                    <svg class="w-4 h-4 mr-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                    Export to CSV
                                </a>
                                <hr class="my-1">
                                <a href="#" onclick="exportFiltered()" 
                                   class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                    <svg class="w-4 h-4 mr-3 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.414A1 1 0 013 6.707V4z"></path>
                                    </svg>
                                    Export Filtered Results
                                </a>
                            </div>
                        </div>
                    </div>
                @endcan
                @if(Auth::user()->hasRole(['admin', 'super_admin']))
                    <a href="{{ route('inhabitants.trashed') }}" 
                       class="gov-btn gov-btn-outline">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                        Archived
                    </a>
                @endif
            </div>
        </div>

        <!-- Search and Filters -->
        <div class="gov-card mb-6">
            <div class="gov-form-section border-b border-gray-200">
                <h3 class="gov-form-title">Search & Filters</h3>
                <form method="GET" action="{{ route('inhabitants.index') }}" class="space-y-6" x-data="{ showAdvanced: {{ request()->hasAny(['ethnicity', 'religion', 'civil_status', 'voter_status_filter', 'education', 'occupation', 'birth_year_min', 'birth_year_max']) ? 'true' : 'false' }} }">
                    
                    <!-- Basic Search and Filters -->
                    <div class="gov-form-grid">
                    <!-- Advanced Search -->
                    <div class="gov-form-full">
                        <label for="search" class="gov-label">Advanced Search</label>
                        <input type="text" name="search" id="search" 
                               value="{{ request('search') }}"
                               placeholder="Search by name, ID, phone, email, address..."
                               class="gov-input">
                        <p class="text-xs text-gray-500 mt-1">Search across name, inhabitant ID, phone, email, and address fields</p>
                    </div>

                    <!-- Barangay Filter (for admin/super_admin) -->
                    @if(Auth::user()->hasRole(['admin', 'super_admin']) && $barangays->count() > 0)
                    <div>
                        <label for="barangay_id" class="gov-label">Barangay</label>
                        <select name="barangay_id" id="barangay_id" class="gov-input">
                            <option value="">All Barangays</option>
                            @foreach($barangays as $barangay)
                                <option value="{{ $barangay->id }}" 
                                        {{ request('barangay_id') == $barangay->id ? 'selected' : '' }}>
                                    {{ $barangay->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @endif

                    <!-- Status Filter -->
                    <div>
                        <label for="status" class="gov-label">Status</label>
                        <select name="status" id="status" class="gov-input">
                            <option value="">All Status</option>
                            @foreach(App\Models\Inhabitant::getStatusOptions() as $key => $label)
                                <option value="{{ $key }}" 
                                        {{ request('status') == $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Gender Filter -->
                    <div>
                        <label for="gender" class="gov-label">Gender</label>
                        <select name="gender" id="gender" class="gov-input">
                            <option value="">All Genders</option>
                            @foreach(App\Models\Inhabitant::getGenderOptions() as $key => $label)
                                <option value="{{ $key }}" 
                                        {{ request('gender') == $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Zone Filter -->
                    <div>
                        <label for="zone" class="gov-label">Zone</label>
                        <select name="zone" id="zone" class="gov-input">
                            <option value="">All Zones</option>
                            @foreach($zones as $zone)
                                <option value="{{ $zone }}" 
                                        {{ request('zone') == $zone ? 'selected' : '' }}>
                                    Zone {{ $zone }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Age Range -->
                    <div>
                        <label for="age_min" class="gov-label">Min Age</label>
                        <input type="number" name="age_min" id="age_min" 
                               value="{{ request('age_min') }}" min="0" max="150"
                               class="gov-input">
                    </div>

                    <div>
                        <label for="age_max" class="gov-label">Max Age</label>
                        <input type="number" name="age_max" id="age_max" 
                               value="{{ request('age_max') }}" min="0" max="150"
                               class="gov-input">
                    </div>

                    </div>

                    <!-- Advanced Filters Toggle -->
                    <div class="flex justify-between items-center py-4 border-t border-gray-100">
                        <button type="button" @click="showAdvanced = !showAdvanced" 
                                class="flex items-center text-sm font-medium text-gov-primary-600 hover:text-gov-primary-700">
                            <svg class="w-4 h-4 mr-2 transform transition-transform duration-200" 
                                 :class="{ 'rotate-180': showAdvanced }" 
                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                            <span x-text="showAdvanced ? 'Hide Advanced Filters' : 'Show Advanced Filters'"></span>
                        </button>
                        <div class="text-xs text-gray-500">
                            {{ $inhabitants->total() }} residents found
                        </div>
                    </div>

                    <!-- Advanced Filters Section -->
                    <div x-show="showAdvanced" 
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 transform -translate-y-2"
                         x-transition:enter-end="opacity-100 transform translate-y-0"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 transform translate-y-0"
                         x-transition:leave-end="opacity-0 transform -translate-y-2">
                        
                        <div class="bg-gray-50 rounded-lg p-4">
                            <h4 class="text-sm font-medium text-gray-900 mb-4">Advanced Filters</h4>
                            <div class="gov-form-grid">
                                
                                <!-- Ethnicity Filter -->
                                <div>
                                    <label for="ethnicity" class="gov-label">Ethnicity</label>
                                    <select name="ethnicity" id="ethnicity" class="gov-input">
                                        <option value="">All Ethnicities</option>
                                        @foreach(App\Models\Inhabitant::getEthnicityOptions() as $key => $label)
                                            <option value="{{ $key }}" 
                                                    {{ request('ethnicity') == $key ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                    <!-- Religion Filter -->
                    <div>
                        <label for="religion" class="gov-label">Religion</label>
                        <select name="religion" id="religion" class="gov-input">
                            <option value="">All Religions</option>
                            @foreach(App\Models\Inhabitant::getReligionOptions() as $key => $label)
                                <option value="{{ $key }}" 
                                        {{ request('religion') == $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Civil Status Filter -->
                    <div>
                        <label for="civil_status" class="gov-label">Civil Status</label>
                        <select name="civil_status" id="civil_status" class="gov-input">
                            <option value="">All Civil Status</option>
                            @foreach(App\Models\Inhabitant::getCivilStatusOptions() as $key => $label)
                                <option value="{{ $key }}" 
                                        {{ request('civil_status') == $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Voter Status Filter -->
                    <div>
                        <label for="voter_status_filter" class="gov-label">Voter Status</label>
                        <select name="voter_status_filter" id="voter_status_filter" class="gov-input">
                            <option value="">All Voter Status</option>
                            @foreach(App\Models\Inhabitant::getVoterStatusOptions() as $key => $label)
                                <option value="{{ $key }}" 
                                        {{ request('voter_status_filter') == $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Education Filter -->
                    <div>
                        <label for="education" class="gov-label">Education</label>
                        <select name="education" id="education" class="gov-input">
                            <option value="">All Education Levels</option>
                            @foreach(App\Models\Inhabitant::getEducationOptions() as $key => $label)
                                <option value="{{ $key }}" 
                                        {{ request('education') == $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Occupation Filter -->
                    <div>
                        <label for="occupation" class="gov-label">Occupation</label>
                        <input type="text" name="occupation" id="occupation" 
                               value="{{ request('occupation') }}"
                               placeholder="Search by occupation..."
                               class="gov-input">
                    </div>

                    <!-- Birth Year Range -->
                    <div>
                        <label for="birth_year_min" class="gov-label">Birth Year (From)</label>
                        <input type="number" name="birth_year_min" id="birth_year_min" 
                               value="{{ request('birth_year_min') }}" 
                               min="1900" max="{{ date('Y') }}"
                               class="gov-input">
                    </div>

                    <div>
                        <label for="birth_year_max" class="gov-label">Birth Year (To)</label>
                        <input type="number" name="birth_year_max" id="birth_year_max" 
                               value="{{ request('birth_year_max') }}" 
                               min="1900" max="{{ date('Y') }}"
                               class="gov-input">
                    </div>

                                <!-- Special Filters -->
                                <div class="gov-form-full flex items-center space-x-6">
                                    <label class="flex items-center">
                                        <input type="checkbox" name="senior" value="1" 
                                               {{ request('senior') ? 'checked' : '' }}
                                               class="rounded border-gov-primary-300 text-gov-primary-600 shadow-sm focus:border-gov-primary-500 focus:ring-gov-primary-500">
                                        <span class="ml-2 text-sm text-gray-700">Senior Citizens</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" name="4ps" value="1" 
                                               {{ request('4ps') ? 'checked' : '' }}
                                               class="rounded border-gov-primary-300 text-gov-primary-600 shadow-sm focus:border-gov-primary-500 focus:ring-gov-primary-500">
                                        <span class="ml-2 text-sm text-gray-700">4Ps</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" name="pwd" value="1" 
                                               {{ request('pwd') ? 'checked' : '' }}
                                               class="rounded border-gov-primary-300 text-gov-primary-600 shadow-sm focus:border-gov-primary-500 focus:ring-gov-primary-500">
                                        <span class="ml-2 text-sm text-gray-700">PWD</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="gov-form-full flex justify-between items-center mt-8 pt-6 border-t border-gray-100">
                        <div class="gov-btn-group">
                            <button type="submit" class="gov-btn gov-btn-primary">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                                Apply Filters
                            </button>
                            <a href="{{ route('inhabitants.index') }}" class="gov-btn gov-btn-ghost">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                </svg>
                                Clear Filters
                            </a>
                        </div>
                        <div class="text-sm text-gray-500">
                            Use filters to narrow down the resident list
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Results -->
        <div class="gov-card">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="gov-heading text-lg">
                        Residents ({{ $inhabitants->total() }} total)
                    </h3>
                    
                    <!-- Sorting -->
                    <div class="flex items-center space-x-2">
                        <label for="sort_by" class="gov-label">Sort by:</label>
                        <select name="sort_by" id="sort_by" onchange="updateSort()" class="gov-input">
                            <option value="last_name" {{ request('sort_by') == 'last_name' ? 'selected' : '' }}>Last Name</option>
                            <option value="first_name" {{ request('sort_by') == 'first_name' ? 'selected' : '' }}>First Name</option>
                            <option value="calculated_age" {{ request('sort_by') == 'calculated_age' ? 'selected' : '' }}>Age</option>
                            <option value="birth_date" {{ request('sort_by') == 'birth_date' ? 'selected' : '' }}>Birth Date</option>
                            <option value="created_at" {{ request('sort_by') == 'created_at' ? 'selected' : '' }}>Date Added</option>
                        </select>
                        <select name="sort_order" id="sort_order" onchange="updateSort()" class="gov-input">
                            <option value="asc" {{ request('sort_order') == 'asc' ? 'selected' : '' }}>Ascending</option>
                            <option value="desc" {{ request('sort_order') == 'desc' ? 'selected' : '' }}>Descending</option>
                        </select>
                    </div>
                </div>

                @if($inhabitants->count() > 0)
                    <!-- Modern Card-based Table -->
                    <div class="space-y-4">
                        @foreach($inhabitants as $inhabitant)
                            <div class="bg-white rounded-xl border border-gray-200 hover:border-gov-primary-300 hover:shadow-lg transition-all duration-200 overflow-hidden">
                                <div class="p-6">
                                    <div class="flex items-start justify-between">
                                        <!-- Left: Photo and Basic Info -->
                                        <div class="flex items-start space-x-4">
                                            <!-- Profile Photo -->
                                            <div class="flex-shrink-0">
                                                @if($inhabitant->photo_path)
                                                    <img src="{{ asset('storage/photos/' . $inhabitant->photo_path) }}" 
                                                         alt="{{ $inhabitant->full_name }}"
                                                         class="h-16 w-16 rounded-xl object-cover ring-2 ring-gray-100">
                                                @else
                                                    <div class="h-16 w-16 rounded-xl bg-gradient-to-br from-gov-primary-500 to-gov-primary-600 flex items-center justify-center ring-2 ring-gray-100">
                                                        <span class="text-lg font-bold text-white">
                                                            {{ strtoupper(substr($inhabitant->first_name, 0, 1)) }}{{ strtoupper(substr($inhabitant->last_name, 0, 1)) }}
                                                        </span>
                                                    </div>
                                                @endif
                                            </div>

                                            <!-- Basic Information -->
                                            <div class="flex-1 min-w-0">
                                                <h3 class="text-lg font-semibold text-gray-900 truncate">
                                                    {{ $inhabitant->full_name }}
                                                </h3>
                                                
                                                <!-- Demographics Row -->
                                                <div class="flex items-center space-x-4 mt-1 text-sm text-gray-600">
                                                    <span class="flex items-center">
                                                        <svg class="w-4 h-4 mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                        </svg>
                                                        {{ $inhabitant->age ?? 'N/A' }} years old
                                                    </span>
                                                    <span class="flex items-center">
                                                        <svg class="w-4 h-4 mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                                        </svg>
                                                        {{ ucfirst($inhabitant->gender) }}
                                                    </span>
                                                    @if($inhabitant->mobile)
                                                        <span class="flex items-center">
                                                            <svg class="w-4 h-4 mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                                            </svg>
                                                            {{ $inhabitant->formatted_mobile }}
                                                        </span>
                                                    @endif
                                                </div>

                                                <!-- Address Row -->
                                                <div class="flex items-center mt-2 text-sm text-gray-600">
                                                    <svg class="w-4 h-4 mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                    </svg>
                                                    <span class="truncate">{{ $inhabitant->address }}</span>
                                                    @if($inhabitant->zone)
                                                        <span class="ml-2 px-2 py-1 bg-gray-100 text-gray-700 rounded-md text-xs font-medium">
                                                            Zone {{ $inhabitant->zone }}
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Right: Status and Actions -->
                                        <div class="flex flex-col items-end space-y-3">
                                            <!-- Status Badges -->
                                            <div class="flex flex-wrap justify-end gap-2">
                                                @php $statusDisplay = $inhabitant->status_display @endphp
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-{{ $statusDisplay['color'] }}-100 text-{{ $statusDisplay['color'] }}-800 border border-{{ $statusDisplay['color'] }}-200">
                                                    <div class="w-2 h-2 bg-{{ $statusDisplay['color'] }}-400 rounded-full mr-2"></div>
                                                    {{ $statusDisplay['text'] }}
                                                </span>
                                                
                                                @if($inhabitant->is_senior)
                                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800 border border-blue-200">
                                                        Senior
                                                    </span>
                                                @endif
                                                @if($inhabitant->is_4ps)
                                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 border border-green-200">
                                                        4Ps
                                                    </span>
                                                @endif
                                                @if($inhabitant->is_pwd)
                                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800 border border-purple-200">
                                                        PWD
                                                    </span>
                                                @endif
                                            </div>

                                            <!-- Barangay Info -->
                                            <div class="text-sm text-gray-500 text-right">
                                                <span class="font-medium">{{ $inhabitant->barangay?->name }}</span>
                                            </div>

                                            <!-- Action Buttons -->
                                            <div class="flex items-center space-x-2">
                                                <a href="{{ route('inhabitants.show', $inhabitant) }}" 
                                                   class="inline-flex items-center px-3 py-2 text-sm font-medium text-gov-primary-700 bg-gov-primary-50 border border-gov-primary-200 rounded-lg hover:bg-gov-primary-100 transition-colors duration-150">
                                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                    </svg>
                                                    View
                                                </a>
                                                
                                                @can('update', $inhabitant)
                                                    <a href="{{ route('inhabitants.edit', $inhabitant) }}" 
                                                       class="inline-flex items-center px-3 py-2 text-sm font-medium text-amber-700 bg-amber-50 border border-amber-200 rounded-lg hover:bg-amber-100 transition-colors duration-150">
                                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                        </svg>
                                                        Edit
                                                    </a>
                                                @endcan
                                                
                                                <!-- More Actions Dropdown -->
                                                <div class="relative" x-data="{ open: false }">
                                                    <button @click="open = !open" 
                                                            class="inline-flex items-center px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors duration-150">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"/>
                                                        </svg>
                                                    </button>
                                                    
                                                    <div x-show="open" @click.away="open = false" 
                                                         x-transition:enter="transition ease-out duration-200"
                                                         x-transition:enter-start="transform opacity-0 scale-95"
                                                         x-transition:enter-end="transform opacity-100 scale-100"
                                                         x-transition:leave="transition ease-in duration-75"
                                                         x-transition:leave-start="transform opacity-100 scale-100"
                                                         x-transition:leave-end="transform opacity-0 scale-95"
                                                         class="absolute right-0 z-10 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200">
                                                        <div class="py-1">
                                                            <a href="{{ route('inhabitants.qr-code', $inhabitant) }}" 
                                                               class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                                                <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                                                                </svg>
                                                                Generate QR Code
                                                            </a>
                                                            @can('delete', $inhabitant)
                                                                <form method="POST" action="{{ route('inhabitants.destroy', $inhabitant) }}" 
                                                                      class="block" onsubmit="return confirm('Are you sure you want to delete this resident?')">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit" class="flex items-center w-full px-4 py-2 text-sm text-red-700 hover:bg-red-50">
                                                                        <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                                        </svg>
                                                                        Delete Resident
                                                                    </button>
                                                                </form>
                                                            @endcan
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="mt-6">
                        {{ $inhabitants->links() }}
                    </div>
                @else
                    <div class="text-center py-12">
                        <div class="text-gray-500 text-lg mb-4">No residents found.</div>
                        @can('create', App\Models\Inhabitant::class)
                            <a href="{{ route('inhabitants.create') }}" 
                               class="gov-btn gov-btn-primary">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                                Add First Resident
                            </a>
                        @endcan
                    </div>
                @endif
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function updateSort() {
            const sortBy = document.getElementById('sort_by').value;
            const sortOrder = document.getElementById('sort_order').value;
            
            const url = new URL(window.location);
            url.searchParams.set('sort_by', sortBy);
            url.searchParams.set('sort_order', sortOrder);
            
            window.location = url;
        }
    </script>
    @endpush
</x-app-with-sidebar>
