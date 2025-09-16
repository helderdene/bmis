<x-app-with-sidebar>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-gray-900">Create New Household</h1>
    </x-slot>

    <div class="p-6">
        <!-- Action Buttons -->
        <div class="flex flex-wrap justify-end gap-4 mb-8">
            <a href="{{ route('households.index') }}" 
               class="gov-btn gov-btn-outline">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back to Households
            </a>
        </div>
        
        <div class="gov-card">
            <div class="gov-form-section">
                <h3 class="gov-form-title">Household Information</h3>
                    <form method="POST" action="{{ route('households.store') }}" class="space-y-6">
                        @csrf

                        <!-- Basic Information -->
                        <div class="border-b border-gray-200 pb-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Basic Information</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Head of Household -->
                                <div>
                                    <x-input-label for="head_id" value="Head of Household" />
                                    
                                    <!-- Alpine.js Searchable Select for Head -->
                                    <div x-data="searchableSelect({
                                        options: @js($availableHeads),
                                        placeholder: 'Select Head of Household (Optional)'
                                    })" class="relative">
                                        
                                        <!-- Hidden input for form submission -->
                                        <input type="hidden" name="head_id" x-model="selectedValue">
                                        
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
                                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 pr-10"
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
                                                    <span x-text="option.name" class="font-medium"></span>
                                                </div>
                                            </template>
                                            
                                            <!-- No results message -->
                                            <div x-show="filteredOptions.length === 0" class="px-3 py-2 text-gray-500 text-sm">
                                                No residents found matching your search.
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <x-input-error :messages="$errors->get('head_id')" class="mt-2" />
                                    <p class="mt-1 text-sm text-gray-500">You can add this later if needed</p>
                                </div>

                                @if(auth()->user()->hasRole(['admin', 'super_admin']))
                                <!-- Barangay -->
                                <div>
                                    <x-input-label for="barangay_id" value="Barangay" />
                                    <select name="barangay_id" id="barangay_id" required
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        <option value="">Select Barangay</option>
                                        @foreach($barangays as $barangay)
                                            <option value="{{ $barangay->id }}" {{ old('barangay_id') == $barangay->id ? 'selected' : '' }}>
                                                {{ $barangay->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <x-input-error :messages="$errors->get('barangay_id')" class="mt-2" />
                                </div>
                                @else
                                <input type="hidden" name="barangay_id" value="{{ auth()->user()->barangay_id }}">
                                @endif
                            </div>

                            <!-- Address -->
                            <div class="mt-4">
                                <x-input-label for="address" value="Full Address" />
                                <textarea name="address" id="address" rows="3" required
                                          placeholder="House No., Street, Subdivision/Village"
                                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('address') }}</textarea>
                                <x-input-error :messages="$errors->get('address')" class="mt-2" />
                            </div>

                            <!-- Zone -->
                            <div class="mt-4">
                                <x-input-label for="zone" value="Zone/Purok" />
                                <x-text-input id="zone" name="zone" type="text" class="mt-1 block w-full" 
                                              value="{{ old('zone') }}" placeholder="e.g., 1, 2A, 3B" />
                                <x-input-error :messages="$errors->get('zone')" class="mt-2" />
                            </div>
                        </div>

                        <!-- Household Classification -->
                        <div class="border-b border-gray-200 pb-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Household Classification</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Household Type -->
                                <div>
                                    <x-input-label for="household_type" value="Household Type" />
                                    <select name="household_type" id="household_type"
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        <option value="">Select Type</option>
                                        @foreach(\App\Models\Household::getHouseholdTypeOptions() as $key => $label)
                                            <option value="{{ $key }}" {{ old('household_type') == $key ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <x-input-error :messages="$errors->get('household_type')" class="mt-2" />
                                </div>

                                <!-- Household Unit -->
                                <div>
                                    <x-input-label for="household_unit" value="Household Unit Type" />
                                    <select name="household_unit" id="household_unit"
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        <option value="">Select Unit Type</option>
                                        @foreach(\App\Models\Household::getHouseholdUnitOptions() as $key => $label)
                                            <option value="{{ $key }}" {{ old('household_unit') == $key ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <x-input-error :messages="$errors->get('household_unit')" class="mt-2" />
                                </div>
                            </div>
                        </div>

                        <!-- Socioeconomic Information -->
                        <div class="border-b border-gray-200 pb-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Socioeconomic Information</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Income Bracket -->
                                <div>
                                    <x-input-label for="income_bracket" value="Income Bracket" />
                                    <select name="income_bracket" id="income_bracket"
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        <option value="">Select Income Level</option>
                                        <option value="low" {{ old('income_bracket') == 'low' ? 'selected' : '' }}>Low (&lt;₱10,000)</option>
                                        <option value="medium" {{ old('income_bracket') == 'medium' ? 'selected' : '' }}>Medium (₱10,000-₱50,000)</option>
                                        <option value="high" {{ old('income_bracket') == 'high' ? 'selected' : '' }}>High (&gt;₱50,000)</option>
                                    </select>
                                    <x-input-error :messages="$errors->get('income_bracket')" class="mt-2" />
                                </div>

                                <!-- Housing Tenure -->
                                <div>
                                    <x-input-label for="housing_tenure" value="Housing Tenure" />
                                    <select name="housing_tenure" id="housing_tenure"
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        <option value="">Select Tenure</option>
                                        <option value="owned" {{ old('housing_tenure') == 'owned' ? 'selected' : '' }}>Owned</option>
                                        <option value="rented" {{ old('housing_tenure') == 'rented' ? 'selected' : '' }}>Rented</option>
                                        <option value="rent_free" {{ old('housing_tenure') == 'rent_free' ? 'selected' : '' }}>Rent-free</option>
                                        <option value="informal_settler" {{ old('housing_tenure') == 'informal_settler' ? 'selected' : '' }}>Informal Settler</option>
                                        <option value="caretaker" {{ old('housing_tenure') == 'caretaker' ? 'selected' : '' }}>Caretaker</option>
                                    </select>
                                    <x-input-error :messages="$errors->get('housing_tenure')" class="mt-2" />
                                </div>
                            </div>
                        </div>

                        <!-- Utilities -->
                        <div class="border-b border-gray-200 pb-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Utilities & Infrastructure</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <!-- Water Source -->
                                <div>
                                    <x-input-label for="water_source" value="Water Source" />
                                    <select name="water_source" id="water_source"
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        <option value="">Select Source</option>
                                        <option value="faucet" {{ old('water_source') == 'faucet' ? 'selected' : '' }}>Faucet/Tap</option>
                                        <option value="deep_well" {{ old('water_source') == 'deep_well' ? 'selected' : '' }}>Deep Well</option>
                                        <option value="shallow_well" {{ old('water_source') == 'shallow_well' ? 'selected' : '' }}>Shallow Well</option>
                                        <option value="public_standpipe" {{ old('water_source') == 'public_standpipe' ? 'selected' : '' }}>Public Standpipe</option>
                                        <option value="spring" {{ old('water_source') == 'spring' ? 'selected' : '' }}>Spring</option>
                                        <option value="rainwater" {{ old('water_source') == 'rainwater' ? 'selected' : '' }}>Rainwater</option>
                                        <option value="water_vendor" {{ old('water_source') == 'water_vendor' ? 'selected' : '' }}>Water Vendor</option>
                                        <option value="other" {{ old('water_source') == 'other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                    <x-input-error :messages="$errors->get('water_source')" class="mt-2" />
                                </div>

                                <!-- Sanitation Type -->
                                <div>
                                    <x-input-label for="sanitation_type" value="Sanitation Type" />
                                    <select name="sanitation_type" id="sanitation_type"
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        <option value="">Select Type</option>
                                        <option value="water_sealed" {{ old('sanitation_type') == 'water_sealed' ? 'selected' : '' }}>Water-sealed</option>
                                        <option value="pit_latrine" {{ old('sanitation_type') == 'pit_latrine' ? 'selected' : '' }}>Pit Latrine</option>
                                        <option value="open_pit" {{ old('sanitation_type') == 'open_pit' ? 'selected' : '' }}>Open Pit</option>
                                        <option value="none" {{ old('sanitation_type') == 'none' ? 'selected' : '' }}>None</option>
                                    </select>
                                    <x-input-error :messages="$errors->get('sanitation_type')" class="mt-2" />
                                </div>

                                <!-- Electricity Source -->
                                <div>
                                    <x-input-label for="electricity_source" value="Electricity Source" />
                                    <select name="electricity_source" id="electricity_source"
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        <option value="">Select Source</option>
                                        <option value="grid" {{ old('electricity_source') == 'grid' ? 'selected' : '' }}>Power Grid</option>
                                        <option value="solar" {{ old('electricity_source') == 'solar' ? 'selected' : '' }}>Solar Panel</option>
                                        <option value="generator" {{ old('electricity_source') == 'generator' ? 'selected' : '' }}>Generator</option>
                                        <option value="none" {{ old('electricity_source') == 'none' ? 'selected' : '' }}>None</option>
                                    </select>
                                    <x-input-error :messages="$errors->get('electricity_source')" class="mt-2" />
                                </div>
                            </div>
                        </div>

                        <!-- Coordinates (Optional) -->
                        <div class="border-b border-gray-200 pb-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Geographic Coordinates (Optional)</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <!-- Latitude -->
                                <div>
                                    <x-input-label for="latitude" value="Latitude" />
                                    <x-text-input id="latitude" name="latitude" type="number" step="0.000001" 
                                                  class="mt-1 block w-full" value="{{ old('latitude') }}" 
                                                  placeholder="14.599512" min="14.3" max="14.8" />
                                    <x-input-error :messages="$errors->get('latitude')" class="mt-2" />
                                    <p class="mt-1 text-sm text-gray-500">Valid range: 14.3 to 14.8</p>
                                </div>

                                <!-- Longitude -->
                                <div>
                                    <x-input-label for="longitude" value="Longitude" />
                                    <x-text-input id="longitude" name="longitude" type="number" step="0.000001" 
                                                  class="mt-1 block w-full" value="{{ old('longitude') }}" 
                                                  placeholder="120.984222" min="120.8" max="121.1" />
                                    <x-input-error :messages="$errors->get('longitude')" class="mt-2" />
                                    <p class="mt-1 text-sm text-gray-500">Valid range: 120.8 to 121.1</p>
                                </div>

                                <!-- Location Accuracy -->
                                <div>
                                    <x-input-label for="location_accuracy" value="Location Accuracy" />
                                    <select name="location_accuracy" id="location_accuracy"
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        <option value="">Select Accuracy</option>
                                        <option value="manual" {{ old('location_accuracy') == 'manual' ? 'selected' : '' }}>Manual Entry</option>
                                        <option value="gps_device" {{ old('location_accuracy') == 'gps_device' ? 'selected' : '' }}>GPS Device</option>
                                        <option value="google_maps" {{ old('location_accuracy') == 'google_maps' ? 'selected' : '' }}>Google Maps Pin</option>
                                        <option value="geocoded" {{ old('location_accuracy') == 'geocoded' ? 'selected' : '' }}>Geocoded Address</option>
                                        <option value="approximate" {{ old('location_accuracy') == 'approximate' ? 'selected' : '' }}>Approximate</option>
                                    </select>
                                    <x-input-error :messages="$errors->get('location_accuracy')" class="mt-2" />
                                </div>
                            </div>

                            <!-- Map Notes -->
                            <div class="mt-4">
                                <x-input-label for="map_notes" value="Location Notes" />
                                <textarea name="map_notes" id="map_notes" rows="2" 
                                          placeholder="Additional location information or landmarks"
                                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('map_notes') }}</textarea>
                                <x-input-error :messages="$errors->get('map_notes')" class="mt-2" />
                            </div>
                        </div>

                        <!-- Additional Notes -->
                        <div>
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Additional Information</h3>
                            
                            <div>
                                <x-input-label for="notes" value="Notes" />
                                <textarea name="notes" id="notes" rows="3" 
                                          placeholder="Any additional information about this household"
                                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('notes') }}</textarea>
                                <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
                            <a href="{{ route('households.index') }}" 
                               class="bg-gray-300 hover:bg-gray-400 text-gray-700 font-bold py-2 px-6 rounded-lg">
                                Cancel
                            </a>
                            <button type="submit" 
                                    class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg">
                                Create Household
                            </button>
                        </div>
                    </form>
                </div>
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
                    this.selectedText = option.name;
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
    </script>
    @endpush
</x-app-with-sidebar>
