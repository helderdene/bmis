@props(['placeholder' => 'Search residents, households, programs...'])

<div class="relative" x-data="globalSearch()" x-init="init()">
    <!-- Search Input -->
    <div class="relative">
        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
        </div>
        <input 
            type="text" 
            x-model="query"
            x-on:input.debounce.300ms="search()"
            x-on:focus="showResults = true"
            placeholder="{{ $placeholder }}"
            class="block w-full pl-10 pr-12 py-3 border border-gray-300 rounded-lg leading-5 bg-white placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-2 focus:ring-gov-primary-500 focus:border-gov-primary-500 text-sm"
        >
        
        <!-- Clear Button -->
        <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
            <button 
                x-show="query.length > 0"
                x-on:click="clearSearch()"
                type="button"
                class="text-gray-400 hover:text-gray-600 focus:outline-none"
            >
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>

    <!-- Search Results Dropdown -->
    <div 
        x-show="showResults && (results.inhabitants.length > 0 || results.households.length > 0 || results.programs.length > 0 || loading)"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="transform opacity-0 scale-95"
        x-transition:enter-end="transform opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="transform opacity-100 scale-100"
        x-transition:leave-end="transform opacity-0 scale-95"
        x-on:click.away="showResults = false"
        class="absolute z-50 mt-2 w-full bg-white rounded-lg shadow-xl border border-gray-200 max-h-96 overflow-y-auto"
    >
        <!-- Loading State -->
        <div x-show="loading" class="p-4 text-center">
            <div class="inline-flex items-center">
                <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-gov-primary-600" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span class="text-sm text-gray-600">Searching...</span>
            </div>
        </div>

        <!-- Results -->
        <div x-show="!loading">
            <!-- Inhabitants Results -->
            <div x-show="results.inhabitants.length > 0">
                <div class="px-4 py-2 text-xs font-semibold text-gray-500 uppercase bg-gray-50 border-b border-gray-100">
                    <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    Residents (<span x-text="results.inhabitants.length"></span>)
                </div>
                <template x-for="inhabitant in results.inhabitants.slice(0, 5)" :key="inhabitant.id">
                    <a :href="`/inhabitants/${inhabitant.id}`" class="block px-4 py-3 hover:bg-gray-50 border-b border-gray-100 last:border-b-0">
                        <div class="flex items-center space-x-3">
                            <div class="flex-shrink-0">
                                <div class="h-10 w-10 rounded-full bg-gov-primary-100 flex items-center justify-center">
                                    <span class="text-sm font-medium text-gov-primary-600" x-text="inhabitant.initials"></span>
                                </div>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900" x-text="inhabitant.full_name"></p>
                                <p class="text-sm text-gray-500">
                                    <span x-text="inhabitant.age"></span> years old • 
                                    <span x-text="inhabitant.barangay_name"></span>
                                </p>
                            </div>
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </div>
                        </div>
                    </a>
                </template>
            </div>

            <!-- Households Results -->
            <div x-show="results.households.length > 0">
                <div class="px-4 py-2 text-xs font-semibold text-gray-500 uppercase bg-gray-50 border-b border-gray-100">
                    <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    Households (<span x-text="results.households.length"></span>)
                </div>
                <template x-for="household in results.households.slice(0, 3)" :key="household.id">
                    <a :href="`/households/${household.id}`" class="block px-4 py-3 hover:bg-gray-50 border-b border-gray-100 last:border-b-0">
                        <div class="flex items-center space-x-3">
                            <div class="flex-shrink-0">
                                <div class="h-10 w-10 rounded-lg bg-blue-100 flex items-center justify-center">
                                    <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900" x-text="household.household_id"></p>
                                <p class="text-sm text-gray-500">
                                    <span x-text="household.address"></span> • 
                                    <span x-text="household.member_count"></span> members
                                </p>
                            </div>
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </div>
                        </div>
                    </a>
                </template>
            </div>

            <!-- Programs Results -->
            <div x-show="results.programs.length > 0">
                <div class="px-4 py-2 text-xs font-semibold text-gray-500 uppercase bg-gray-50 border-b border-gray-100">
                    <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>
                    Programs (<span x-text="results.programs.length"></span>)
                </div>
                <template x-for="program in results.programs.slice(0, 3)" :key="program.id">
                    <a :href="`/programs/${program.id}`" class="block px-4 py-3 hover:bg-gray-50 border-b border-gray-100 last:border-b-0">
                        <div class="flex items-center space-x-3">
                            <div class="flex-shrink-0">
                                <div class="h-10 w-10 rounded-lg bg-green-100 flex items-center justify-center">
                                    <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900" x-text="program.name"></p>
                                <p class="text-sm text-gray-500" x-text="program.type"></p>
                            </div>
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </div>
                        </div>
                    </a>
                </template>
            </div>

            <!-- No Results -->
            <div x-show="query.length > 0 && results.inhabitants.length === 0 && results.households.length === 0 && results.programs.length === 0" class="p-6 text-center">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">No results found</h3>
                <p class="mt-1 text-sm text-gray-500">Try searching with different keywords.</p>
            </div>

            <!-- View All Results -->
            <div x-show="(results.inhabitants.length > 5 || results.households.length > 3 || results.programs.length > 3) && query.length > 0" class="border-t border-gray-100">
                <a :href="`/search?q=${encodeURIComponent(query)}`" class="block px-4 py-3 text-center text-sm font-medium text-gov-primary-600 hover:text-gov-primary-900 hover:bg-gray-50">
                    View all results for "<span x-text="query"></span>"
                </a>
            </div>
        </div>
    </div>
</div>

<script>
function globalSearch() {
    return {
        query: '',
        results: {
            inhabitants: [],
            households: [],
            programs: []
        },
        loading: false,
        showResults: false,

        init() {
            // Initialize search functionality
        },

        async search() {
            if (this.query.length < 2) {
                this.results = { inhabitants: [], households: [], programs: [] };
                this.showResults = false;
                return;
            }

            this.loading = true;
            this.showResults = true;

            try {
                const response = await fetch(`/api/search?q=${encodeURIComponent(this.query)}`);
                const data = await response.json();
                
                this.results = data;
            } catch (error) {
                console.error('Search error:', error);
                this.results = { inhabitants: [], households: [], programs: [] };
            } finally {
                this.loading = false;
            }
        },

        clearSearch() {
            this.query = '';
            this.results = { inhabitants: [], households: [], programs: [] };
            this.showResults = false;
        }
    }
}
</script>
