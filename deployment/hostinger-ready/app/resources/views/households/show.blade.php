<x-app-with-sidebar>
    <x-slot name="header">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Household Management
                </h2>
                <p class="text-sm text-gray-600 mt-1">
                View and manage household information
                </p>
            </div>
    </x-slot>

    <div class="space-y-6">
        
        <!-- Action Buttons -->
        <div class="flex justify-end">
            <div class="flex space-x-3">
                <a href="{{ route('households.index') }}" class="bmis-btn-secondary">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to Households
                </a>
                @can('households.edit')
                    <a href="{{ route('households.edit', $household) }}" class="bmis-btn-primary">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        Edit Household
                    </a>
                @endcan
            </div>
        </div>
        
        <!-- Welcome Section -->
        <div class="bmis-card dashboard-welcome">
            <div class="bmis-card-body">
                <div class="flex items-center space-x-4">
                    <div class="flex-shrink-0">
                        <div class="manila-logo">
                            <img src="{{ asset('images/Barangay.svg') }}" alt="Barangay Logo" class="w-full h-full object-contain">
                        </div>
                    </div>
                    <div class="flex-1">
                        <h2 class="text-xl font-semibold text-gray-900">
                            Household: {{ $household->household_id }}
                        </h2>
                        <p class="text-gray-600 mt-1">
                            Manila City Government • Barangay {{ $household->barangay->name }}
                        </p>
                        <div class="mt-3 flex items-center space-x-4 text-sm text-gray-500">
                            <div class="flex items-center space-x-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a2 2 0 012-2h4a2 2 0 012 2v4m-6 0V7a2 2 0 012-2h4a2 2 0 012 2v0M8 7v8a2 2 0 002 2h4a2 2 0 002-2V7M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V9a2 2 0 00-2-2h-2" />
                                </svg>
                                <span>Created {{ $household->created_at->format('F j, Y') }}</span>
                            </div>
                            @if($household->creator)
                                <div class="flex items-center space-x-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                    <span>by {{ $household->creator->name }}</span>
                                </div>
                            @endif
                            <div class="flex items-center space-x-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                                <span>{{ $household->member_count }} {{ Str::plural('member', $household->member_count) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Household Statistics -->
        <div>
            <h3 class="text-lg font-medium text-gray-900 mb-4">Household Overview</h3>
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                <!-- Total Members -->
                <div class="bmis-stat-card">
                    <div class="bmis-stat-header">
                        <div class="bmis-stat-icon" style="--icon-from: #3b82f6; --icon-to: #1d4ed8;">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                        <div class="bmis-status-{{ $household->status }}">
                            <div class="bmis-status-dot"></div>
                            {{ ucfirst($household->status) }}
                        </div>
                    </div>
                    <div class="bmis-stat-number">{{ $household->member_count }}</div>
                    <div class="bmis-stat-label">Total Members</div>
                </div>

                <!-- Household Type -->
                <div class="bmis-stat-card">
                    <div class="bmis-stat-header">
                        <div class="bmis-stat-icon" style="--icon-from: #10b981; --icon-to: #059669;">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                        </div>
                    </div>
                    <div class="bmis-stat-number text-lg">{{ $household->household_unit ? ucfirst(str_replace('_', ' ', $household->household_unit)) : 'N/A' }}</div>
                    <div class="bmis-stat-label">Unit Type</div>
                </div>

                <!-- Income Level -->
                <div class="bmis-stat-card">
                    <div class="bmis-stat-header">
                        <div class="bmis-stat-icon" style="--icon-from: #f59e0b; --icon-to: #d97706;">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                    <div class="bmis-stat-number text-lg">{{ $household->income_bracket ? ucfirst($household->income_bracket) : 'N/A' }}</div>
                    <div class="bmis-stat-label">Income Bracket</div>
                </div>

                <!-- Head of Household -->
                <div class="bmis-stat-card">
                    <div class="bmis-stat-header">
                        <div class="bmis-stat-icon" style="--icon-from: #8b5cf6; --icon-to: #7c3aed;">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                    </div>
                    <div class="bmis-stat-number text-sm leading-tight">
                        {{ $household->head ? $household->head->full_name : 'Unassigned' }}
                    </div>
                    <div class="bmis-stat-label">Household Head</div>
                </div>
            </div>
        </div>
            
        <!-- Household Information Card -->
        <div class="bmis-card">
            <div class="bmis-card-header">
                <h3 class="bmis-card-title">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    Household Information
                </h3>
                <p class="bmis-card-subtitle">Complete household details and information</p>
            </div>
            <div class="bmis-card-body">
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        
                        <!-- Basic Info -->
                        <div class="space-y-4">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Household ID</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $household->household_id }}</dd>
                            </div>
                            
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Address</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $household->address }}</dd>
                            </div>
                            
                            @if($household->zone)
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Zone/Purok</dt>
                                <dd class="mt-1 text-sm text-gray-900">Zone {{ $household->zone }}</dd>
                            </div>
                            @endif

                            <div>
                                <dt class="text-sm font-medium text-gray-500">Barangay</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $household->barangay->name }}</dd>
                            </div>
                        </div>

                        <!-- Head of Household -->
                        <div class="space-y-4">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Head of Household</dt>
                                <dd class="mt-1">
                                    @if($household->head)
                                        <div class="flex items-center">
                                            <div>
                                                <p class="text-sm font-medium text-gray-900">{{ $household->head->full_name }}</p>
                                                <p class="text-sm text-gray-500">{{ $household->head->age }} years old</p>
                                            </div>
                                        </div>
                                    @else
                                        <span class="text-sm text-gray-400 italic">No head assigned</span>
                                    @endif
                                </dd>
                            </div>

                            <div>
                                <dt class="text-sm font-medium text-gray-500">Total Members</dt>
                                <dd class="mt-1">
                                    <span class="bmis-badge-primary">
                                        {{ $household->member_count }} {{ Str::plural('member', $household->member_count) }}
                                    </span>
                                </dd>
                            </div>

                            <div>
                                <dt class="text-sm font-medium text-gray-500">Status</dt>
                                <dd class="mt-1">
                                    <span class="bmis-status-{{ $household->status }}">
                                        <div class="bmis-status-dot"></div>
                                        {{ ucfirst($household->status) }}
                                    </span>
                                </dd>
                            </div>
                        </div>

                        <!-- Classification -->
                        <div class="space-y-4">
                            @if($household->household_type)
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Household Type</dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    {{ \App\Models\Household::getHouseholdTypeOptions()[$household->household_type] ?? ucfirst($household->household_type) }}
                                </dd>
                            </div>
                            @endif

                            @if($household->household_unit)
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Unit Type</dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    {{ \App\Models\Household::getHouseholdUnitOptions()[$household->household_unit] ?? ucfirst(str_replace('_', ' ', $household->household_unit)) }}
                                </dd>
                            </div>
                            @endif

                            @if($household->income_bracket)
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Income Bracket</dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    {{ ucfirst($household->income_bracket) }}
                                    @if($household->income_bracket === 'low')
                                        (&lt;₱10k)
                                    @elseif($household->income_bracket === 'medium')
                                        (₱10k-₱50k)
                                    @elseif($household->income_bracket === 'high')
                                        (&gt;₱50k)
                                    @endif
                                </dd>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Utilities Section -->
                    @if($household->housing_tenure || $household->water_source || $household->sanitation_type || $household->electricity_source)
                    <div class="mt-6 pt-6 border-t border-gray-200">
                        <h4 class="text-md font-medium text-gray-900 mb-4 flex items-center gap-2">
                            <svg class="w-5 h-5 text-gov-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                            Utilities & Infrastructure
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                            @if($household->housing_tenure)
                            <div class="bg-gray-50 rounded-lg p-3">
                                <dt class="text-sm font-medium text-gray-500 mb-1">Housing Tenure</dt>
                                <dd class="text-sm text-gray-900 font-semibold">{{ ucfirst(str_replace('_', ' ', $household->housing_tenure)) }}</dd>
                            </div>
                            @endif

                            @if($household->water_source)
                            <div class="bg-gray-50 rounded-lg p-3">
                                <dt class="text-sm font-medium text-gray-500 mb-1">Water Source</dt>
                                <dd class="text-sm text-gray-900 font-semibold">{{ ucfirst(str_replace('_', ' ', $household->water_source)) }}</dd>
                            </div>
                            @endif

                            @if($household->sanitation_type)
                            <div class="bg-gray-50 rounded-lg p-3">
                                <dt class="text-sm font-medium text-gray-500 mb-1">Sanitation</dt>
                                <dd class="text-sm text-gray-900 font-semibold">{{ ucfirst(str_replace('_', ' ', $household->sanitation_type)) }}</dd>
                            </div>
                            @endif

                            @if($household->electricity_source)
                            <div class="bg-gray-50 rounded-lg p-3">
                                <dt class="text-sm font-medium text-gray-500 mb-1">Electricity</dt>
                                <dd class="text-sm text-gray-900 font-semibold">{{ ucfirst(str_replace('_', ' ', $household->electricity_source)) }}</dd>
                            </div>
                            @endif
                        </div>
                    </div>
                    @endif

                    <!-- Coordinates Section -->
                    @if($household->latitude || $household->longitude)
                    <div class="mt-6 pt-6 border-t border-gray-200">
                        <h4 class="text-md font-medium text-gray-900 mb-4">Geographic Location</h4>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            @if($household->latitude)
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Latitude</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $household->latitude }}</dd>
                            </div>
                            @endif

                            @if($household->longitude)
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Longitude</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $household->longitude }}</dd>
                            </div>
                            @endif

                            @if($household->location_accuracy)
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Accuracy</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ ucfirst(str_replace('_', ' ', $household->location_accuracy)) }}</dd>
                            </div>
                            @endif
                        </div>

                        @if($household->map_notes)
                        <div class="mt-4">
                            <dt class="text-sm font-medium text-gray-500">Location Notes</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $household->map_notes }}</dd>
                        </div>
                        @endif
                    </div>
                    @endif

                    @if($household->notes)
                    <div class="mt-6 pt-6 border-t border-gray-200">
                        <h4 class="text-md font-medium text-gray-900 mb-2">Additional Notes</h4>
                        <p class="text-sm text-gray-700">{{ $household->notes }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Household Members -->
        <div class="bmis-card">
            <div class="bmis-card-header">
                <div class="flex justify-between items-center">
                    <div>
                        <h3 class="bmis-card-title">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                            Household Members
                        </h3>
                        <p class="bmis-card-subtitle">Family members and their relationships</p>
                    </div>
                    @can('households.edit')
                        <button onclick="toggleAddMemberForm()" class="bmis-btn-success bmis-btn-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                                Add Member
                            </button>
                        @endcan
                    </div>
            </div>
            <div class="bmis-card-body">

                    <!-- Add Member Form (Hidden by default) -->
                @can('households.edit')
                <div id="addMemberForm" class="hidden bmis-form-section mb-6">
                    <div class="bmis-form-header">
                        <h4 class="bmis-form-title">Add New Member</h4>
                        <p class="bmis-form-description">Add an existing resident to this household</p>
                    </div>
                    <div class="bmis-form-body">
                        <form method="POST" action="{{ route('households.add-member', $household) }}">
                            @csrf
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div class="bmis-input-group">
                                    <label for="inhabitant_id" class="bmis-label bmis-label-required">Select Person</label>
                                    
                                    <!-- Alpine.js Searchable Select -->
                                    <div x-data="searchableSelect({
                                        options: @js($availableMembers),
                                        placeholder: 'Choose a person...'
                                    })" class="relative">
                                        
                                        <!-- Hidden input for form submission -->
                                        <input type="hidden" name="inhabitant_id" x-model="selectedValue">
                                        
                                        <!-- Search input field -->
                                        <div class="relative">
                                            <input
                                                type="text"
                                                x-model="search"
                                                x-on:focus="open = true"
                                                x-on:click.away="open = false"
                                                x-on:keydown.escape="open = false"
                                                x-on:keydown.arrow-down.prevent="highlightNext()"
                                                x-on:keydown.arrow-up.prevent="highlightPrev()"
                                                x-on:keydown.enter.prevent="selectHighlighted()"
                                                :placeholder="selectedText || placeholder"
                                                class="bmis-select pr-10"
                                                autocomplete="off"
                                            >
                                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                                </svg>
                                            </div>
                                        </div>
                                        
                                        <!-- Dropdown options -->
                                        <div x-show="open" 
                                             x-transition:enter="transition ease-out duration-100"
                                             x-transition:enter-start="transform opacity-0 scale-95"
                                             x-transition:enter-end="transform opacity-100 scale-100"
                                             x-transition:leave="transition ease-in duration-75"
                                             x-transition:leave-start="transform opacity-100 scale-100"
                                             x-transition:leave-end="transform opacity-0 scale-95"
                                             class="absolute z-50 w-full mt-1 bg-white border border-gray-300 rounded-md shadow-lg max-h-60 overflow-auto">
                                            
                                            <template x-for="(option, index) in filteredOptions" :key="option.id">
                                                <div x-on:click="selectOption(option)"
                                                     x-on:mouseenter="highlightedIndex = index"
                                                     :class="{
                                                         'bg-blue-100 text-blue-900': highlightedIndex === index,
                                                         'text-gray-900': highlightedIndex !== index
                                                     }"
                                                     class="px-3 py-2 cursor-pointer hover:bg-gray-100">
                                                    <div class="flex justify-between items-center">
                                                        <span x-text="option.name" class="font-medium"></span>
                                                        <span x-text="option.age + ' years'" class="text-sm text-gray-500"></span>
                                                    </div>
                                                </div>
                                            </template>
                                            
                                            <!-- No results message -->
                                            <div x-show="filteredOptions.length === 0" class="px-3 py-2 text-gray-500 text-sm">
                                                No residents found matching your search.
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="bmis-input-group">
                                    <label for="relationship_to_head" class="bmis-label bmis-label-required">Relationship to Head</label>
                                    <select name="relationship_to_head" id="relationship_to_head" required class="bmis-select">
                                        <option value="">Select relationship...</option>
                                        <option value="spouse">Spouse</option>
                                        <option value="child">Child</option>
                                        <option value="parent">Parent</option>
                                        <option value="sibling">Sibling</option>
                                        <option value="grandparent">Grandparent</option>
                                        <option value="grandchild">Grandchild</option>
                                        <option value="other_relative">Other Relative</option>
                                        <option value="boarder">Boarder</option>
                                        <option value="domestic_helper">Domestic Helper</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                                <div class="flex items-end">
                                    <label class="flex items-center">
                                        <input type="checkbox" name="is_primary_residence" value="1"
                                               class="rounded border-gray-300 text-gov-primary-600 shadow-sm focus:border-gov-primary-500 focus:ring-gov-primary-500">
                                        <span class="ml-2 text-sm text-gray-700">Primary residence</span>
                                    </label>
                                </div>
                            </div>
                            <div class="mt-4 flex justify-end space-x-3">
                                <button type="button" onclick="toggleAddMemberForm()" class="bmis-btn-secondary">
                                    Cancel
                                </button>
                                <button type="submit" class="bmis-btn-success">
                                    Add Member
                                </button>
                            </div>
                        </form>
                    </div>
                    </div>
                    @endcan

                    <!-- Household Structure Visualization -->
                    @if($household->members->count() > 0)
                    <div class="mb-6">
                        <h4 class="text-md font-medium text-gray-900 mb-4">Household Structure</h4>
                        <div class="bg-gray-50 rounded-lg p-4">
                            <div class="household-tree">
                                @if($household->head)
                                    <!-- Head of Household -->
                                    <div class="flex justify-center mb-4">
                                        <div class="bg-blue-100 border-2 border-blue-300 rounded-lg p-3 text-center">
                                            <div class="text-sm font-semibold text-blue-800">Head of Household</div>
                                            <div class="text-lg font-bold text-blue-900">{{ $household->head->full_name }}</div>
                                            <div class="text-sm text-blue-700">{{ $household->head->age }} years old</div>
                                        </div>
                                    </div>

                                    <!-- Family Members by Relationship -->
                                    @php
                                        // Create a mapping of inhabitant ID to household member record
                                        $householdMemberMap = $household->householdMembers->keyBy('inhabitant_id');
                                        
                                        $membersByRelationship = $household->members->where('id', '!=', $household->head_id)->groupBy(function($member) use ($householdMemberMap) {
                                            $householdMember = $householdMemberMap->get($member->id);
                                            return $householdMember ? $householdMember->relationship_to_head : 'unknown';
                                        });
                                    @endphp

                                    @if($membersByRelationship->count() > 0)
                                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                            @foreach($membersByRelationship as $relationship => $members)
                                                <div class="bg-white rounded-lg p-3 border border-gray-200">
                                                    <div class="text-sm font-medium text-gray-700 mb-2 capitalize">
                                                        {{ str_replace('_', ' ', $relationship) }}
                                                        ({{ $members->count() }})
                                                    </div>
                                                    @foreach($members as $member)
                                                        <div class="flex justify-between items-center py-1">
                                                            <div>
                                                                <div class="text-sm font-medium text-gray-900">{{ $member->full_name }}</div>
                                                                <div class="text-xs text-gray-500">{{ $member->age }} years old</div>
                                                            </div>
                                                            @can('households.edit')
                                                                @php
                                                                    $householdMember = $householdMemberMap->get($member->id);
                                                                @endphp
                                                                @if($householdMember)
                                                                    <form method="POST" action="{{ route('households.remove-member', ['household' => $household, 'householdMember' => $householdMember->id]) }}" 
                                                                      onsubmit="return confirm('Are you sure you want to remove this member?')" class="inline">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit" class="text-red-600 hover:text-red-800 text-xs">
                                                                        Remove
                                                                    </button>
                                                                </form>
                                                                @endif
                                                            @endcan
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                @else
                                    <div class="text-center text-gray-500">
                                        <p>No head of household assigned.</p>
                                        @if($household->members->count() > 0)
                                            <p class="mt-2">Current members are listed below.</p>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Members Table -->
                <div class="bmis-table mt-6">
                    <div class="bmis-table-header">
                        <h4 class="bmis-table-title">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            Member Details
                        </h4>
                        <p class="bmis-table-subtitle">Complete list of household members</p>
                    </div>
                    <table class="bmis-table">
                        <thead>
                            <tr>
                                <th>Member</th>
                                <th>Relationship</th>
                                <th>Age</th>
                                <th>Date Joined</th>
                                <th>Status</th>
                                @can('households.edit')
                                <th>Actions</th>
                                    @endcan
                                </tr>
                            </thead>
                        <tbody>
                                @forelse ($household->members as $member)
                                @php
                                    $householdMember = $householdMemberMap->get($member->id);
                                @endphp
                                @if($householdMember)
                                <tr>
                                    <td>
                                            <div class="flex items-center">
                                                <div>
                                                    <div class="text-sm font-medium text-gray-900">
                                                        {{ $member->full_name }}
                                                        @if($member->id === $household->head_id)
                                                        <span class="ml-2 bmis-badge-primary">Head</span>
                                                        @endif
                                                    </div>
                                                    <div class="text-sm text-gray-500">{{ $member->gender }} • ID: {{ $member->inhabitant_id }}</div>
                                                </div>
                                            </div>
                                        </td>
                                    <td>
                                            <span class="text-sm text-gray-900 capitalize">
                                            {{ str_replace('_', ' ', $householdMember->relationship_to_head) }}
                                            </span>
                                        </td>
                                    <td>
                                            <span class="text-sm text-gray-900">{{ $member->age }} years</span>
                                        </td>
                                    <td>
                                            <span class="text-sm text-gray-500">
                                            {{ $householdMember->date_joined ? \Carbon\Carbon::parse($householdMember->date_joined)->format('M j, Y') : 'N/A' }}
                                            </span>
                                        </td>
                                    <td>
                                        <span class="bmis-status-{{ $householdMember->status }}">
                                            <div class="bmis-status-dot"></div>
                                            {{ ucfirst($householdMember->status) }}
                                            </span>
                                        @if($householdMember->is_primary_residence)
                                            <span class="ml-2 bmis-badge-warning bmis-badge-sm">Primary</span>
                                            @endif
                                        </td>
                                    @can('households.edit')
                                    <td>
                                        <div class="flex items-center space-x-2">
                                            <a href="{{ route('inhabitants.show', $member) }}" class="bmis-btn-ghost bmis-btn-sm">
                                                View
                                            </a>
                                            @if($householdMember && $householdMember->status === 'active')
                                                <form method="POST" action="{{ route('households.remove-member', ['household' => $household, 'householdMember' => $householdMember->id]) }}" 
                                                          onsubmit="return confirm('Are you sure you want to remove this member from the household?')" class="inline">
                                                        @csrf
                                                        @method('DELETE')
                                                    <button type="submit" class="bmis-btn-ghost bmis-btn-sm text-danger-600 hover:text-danger-800">
                                                            Remove
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                        @endcan
                                    </tr>
                                @endif
                                @empty
                                    <tr>
                                    <td colspan="6" class="text-center text-gray-500 py-8">
                                        <div class="flex flex-col items-center">
                                            <svg class="w-12 h-12 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                            </svg>
                                            <p>No members found in this household.</p>
                                        </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        // Alpine.js Searchable Select Component
        function searchableSelect(config) {
            return {
                options: config.options || [],
                placeholder: config.placeholder || 'Select an option...',
                selectedValue: '',
                selectedText: '',
                search: '',
                open: false,
                highlightedIndex: 0,
                
                init() {
                    // Watch for changes in search to reset highlighted index
                    this.$watch('search', () => {
                        this.highlightedIndex = 0;
                    });
                },
                
                get filteredOptions() {
                    if (!this.search) {
                        return this.options;
                    }
                    
                    return this.options.filter(option => {
                        return option.name.toLowerCase().includes(this.search.toLowerCase());
                    });
                },
                
                selectOption(option) {
                    this.selectedValue = option.id;
                    this.selectedText = `${option.name} (${option.age} years)`;
                    this.search = this.selectedText;
                    this.open = false;
                    this.highlightedIndex = 0;
                },
                
                highlightNext() {
                    if (this.highlightedIndex < this.filteredOptions.length - 1) {
                        this.highlightedIndex++;
                    }
                },
                
                highlightPrev() {
                    if (this.highlightedIndex > 0) {
                        this.highlightedIndex--;
                    }
                },
                
                selectHighlighted() {
                    if (this.filteredOptions.length > 0) {
                        this.selectOption(this.filteredOptions[this.highlightedIndex]);
                    }
                },
                
                clearSelection() {
                    this.selectedValue = '';
                    this.selectedText = '';
                    this.search = '';
                    this.open = false;
                }
            }
        }
        
        function toggleAddMemberForm() {
            const form = document.getElementById('addMemberForm');
            form.classList.toggle('hidden');
            
            // Clear form when hiding
            if (form.classList.contains('hidden')) {
                form.querySelector('form').reset();
                // Also reset the searchable select
                const searchableSelectDiv = form.querySelector('[x-data*="searchableSelect"]');
                if (searchableSelectDiv && searchableSelectDiv._x_dataStack && searchableSelectDiv._x_dataStack[0]) {
                    searchableSelectDiv._x_dataStack[0].clearSelection();
                }
            }
        }
        
        // Add form validation for the add member form
        document.addEventListener('DOMContentLoaded', function() {
            const addMemberForm = document.querySelector('#addMemberForm form');
            if (addMemberForm) {
                addMemberForm.addEventListener('submit', function(e) {
                    const inhabitantIdInput = this.querySelector('input[name="inhabitant_id"]');
                    const relationshipSelect = this.querySelector('select[name="relationship_to_head"]');
                    
                    if (!inhabitantIdInput.value) {
                        e.preventDefault();
                        alert('Please select a person to add to the household.');
                        return false;
                    }
                    
                    if (!relationshipSelect.value) {
                        e.preventDefault();
                        alert('Please select the relationship to head of household.');
                        return false;
                    }
                    
                    console.log('Form submission data:', {
                        inhabitant_id: inhabitantIdInput.value,
                        relationship_to_head: relationshipSelect.value
                    });
                });
            }
        });
    </script>
    @endpush
</x-app-with-sidebar>
