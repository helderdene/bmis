<x-app-with-sidebar>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-gray-900">Household Management</h1>
    </x-slot>

    <div class="p-6">
        <!-- Action Buttons -->
        <div class="flex flex-wrap justify-end gap-4 mb-8">
            @can('households.create')
                <a href="{{ route('households.create') }}" 
                   class="gov-btn gov-btn-primary gov-btn-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Add New Household
                </a>
            @endcan
            
            <div class="gov-btn-group">
                @can('households.export')
                    <a href="#" class="gov-btn gov-btn-success">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Export
                    </a>
                @endcan
            </div>
        </div>
            
        <!-- Search and Filters -->
        <div class="gov-card mb-6">
            <div class="gov-form-section border-b border-gray-200">
                <h3 class="gov-form-title">Search & Filters</h3>
                <form method="GET" action="{{ route('households.index') }}" class="gov-form-grid">
                    
                    <!-- Search -->
                    <div class="gov-form-full">
                        <label for="search" class="gov-label">Search Households</label>
                        <input type="text" name="search" id="search" 
                               value="{{ request('search') }}"
                               placeholder="Search by Household ID, address, zone, or head name..."
                               class="gov-input">
                    </div>

                    @if(auth()->user()->hasRole(['admin', 'super_admin']))
                    <!-- Barangay Filter -->
                    <div>
                        <label for="barangay_id" class="gov-label">Barangay</label>
                        <select name="barangay_id" id="barangay_id" class="gov-input">
                            <option value="">All Barangays</option>
                            @foreach($barangays as $barangay)
                                <option value="{{ $barangay->id }}" {{ request('barangay_id') == $barangay->id ? 'selected' : '' }}>
                                    {{ $barangay->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @endif

                    <!-- Zone Filter -->
                    <div>
                        <label for="zone" class="gov-label">Zone</label>
                        <select name="zone" id="zone" class="gov-input">
                            <option value="">All Zones</option>
                            @foreach($zones as $zone)
                                <option value="{{ $zone }}" {{ request('zone') == $zone ? 'selected' : '' }}>
                                    Zone {{ $zone }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Income Bracket Filter -->
                    <div>
                        <label for="income_bracket" class="gov-label">Income Bracket</label>
                        <select name="income_bracket" id="income_bracket" class="gov-input">
                            <option value="">All Income Levels</option>
                            <option value="low" {{ request('income_bracket') == 'low' ? 'selected' : '' }}>Low (&lt;₱10k)</option>
                            <option value="medium" {{ request('income_bracket') == 'medium' ? 'selected' : '' }}>Medium (₱10k-₱50k)</option>
                            <option value="high" {{ request('income_bracket') == 'high' ? 'selected' : '' }}>High (&gt;₱50k)</option>
                        </select>
                    </div>

                    <!-- Min Members -->
                    <div>
                        <label for="min_members" class="gov-label">Min Members</label>
                        <input type="number" name="min_members" id="min_members"
                               value="{{ request('min_members') }}" min="0"
                               class="gov-input">
                    </div>

                    <!-- Max Members -->
                    <div>
                        <label for="max_members" class="gov-label">Max Members</label>
                        <input type="number" name="max_members" id="max_members"
                               value="{{ request('max_members') }}" min="0"
                               class="gov-input">
                    </div>

                    <div class="gov-form-full flex justify-between items-center mt-8 pt-6 border-t border-gray-100">
                        <div class="gov-btn-group">
                            <button type="submit" class="gov-btn gov-btn-primary">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                                Apply Filters
                            </button>
                            <a href="{{ route('households.index') }}" class="gov-btn gov-btn-ghost">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                </svg>
                                Clear Filters
                            </a>
                        </div>
                        <div class="text-sm text-gray-500">
                            Use filters to narrow down the household list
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
                        Households ({{ $households->total() }} total)
                    </h3>
                    
                    <!-- Sorting -->
                    <div class="flex items-center space-x-2">
                        <label for="sort_by" class="gov-label">Sort by:</label>
                        <select name="sort_by" id="sort_by" onchange="updateSort()" class="gov-input">
                            <option value="created_at" {{ request('sort_by') == 'created_at' ? 'selected' : '' }}>Date Created</option>
                            <option value="household_id" {{ request('sort_by') == 'household_id' ? 'selected' : '' }}>Household ID</option>
                            <option value="address" {{ request('sort_by') == 'address' ? 'selected' : '' }}>Address</option>
                            <option value="zone" {{ request('sort_by') == 'zone' ? 'selected' : '' }}>Zone</option>
                            <option value="member_count" {{ request('sort_by') == 'member_count' ? 'selected' : '' }}>Member Count</option>
                        </select>
                        <select name="sort_direction" id="sort_direction" onchange="updateSort()" class="gov-input">
                            <option value="desc" {{ request('sort_direction') == 'desc' ? 'selected' : '' }}>Descending</option>
                            <option value="asc" {{ request('sort_direction') == 'asc' ? 'selected' : '' }}>Ascending</option>
                        </select>
                    </div>
                </div>
                <div class="gov-table-container">
                    <table class="gov-table">
                        <thead class="gov-table-header">
                            <tr>
                                <th class="gov-table-th">Household Details</th>
                                <th class="gov-table-th">Head of Household</th>
                                <th class="gov-table-th">Location</th>
                                <th class="gov-table-th">Members</th>
                                @if(auth()->user()->hasRole(['admin', 'super_admin']))
                                <th class="gov-table-th">Barangay</th>
                                @endif
                                <th class="gov-table-th">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="gov-table-body">
                            @forelse ($households as $household)
                                <tr class="gov-table-row">
                                    <td class="gov-table-td">
                                        <div class="flex flex-col">
                                            <div class="text-sm font-medium text-gray-900">
                                                {{ $household->household_id ?? 'N/A' }}
                                            </div>
                                            <div class="text-sm text-gray-500">
                                                Created {{ $household->created_at->format('M j, Y') }}
                                            </div>
                                            @if($household->monthly_income)
                                                <div class="text-xs text-green-600">
                                                    ₱{{ number_format($household->monthly_income, 2) }}/month
                                                </div>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="gov-table-td">
                                        @if($household->head)
                                            <div class="flex flex-col">
                                                <div class="text-sm font-medium text-gray-900">
                                                    {{ $household->head->full_name ?? 'N/A' }}
                                                </div>
                                                <div class="text-sm text-gray-500">
                                                    {{ $household->head->age ?? 'N/A' }} years old
                                                </div>
                                                @if($household->head->gender)
                                                    <div class="text-xs text-gray-400 capitalize">
                                                        {{ $household->head->gender }}
                                                    </div>
                                                @endif
                                            </div>
                                        @else
                                            <span class="text-sm text-gray-400 italic">No head assigned</span>
                                        @endif
                                    </td>
                                    <td class="gov-table-td">
                                        <div class="text-sm font-medium text-gray-900 max-w-xs">
                                            {{ $household->address ?? 'N/A' }}
                                        </div>
                                        @if($household->zone)
                                            <div class="text-sm text-gray-500">
                                                Zone {{ $household->zone }}
                                            </div>
                                        @endif
                                        @if($household->sitio)
                                            <div class="text-xs text-gray-400">
                                                Sitio {{ $household->sitio }}
                                            </div>
                                        @endif
                                    </td>
                                    <td class="gov-table-td">
                                        <div class="flex flex-col items-start">
                                            <span class="gov-badge gov-badge-primary">
                                                {{ $household->members_count }} {{ Str::plural('member', $household->members_count) }}
                                            </span>
                                            @if($household->members_count > 0)
                                                <div class="text-xs text-gray-500 mt-1">
                                                    @php
                                                        // Load members to calculate ages in PHP instead of database
                                                        $members = $household->members;
                                                        $adults = 0;
                                                        $children = 0;
                                                        $unknownAge = 0;
                                                        
                                                        foreach ($members as $member) {
                                                            if ($member->birth_date) {
                                                                $age = \Carbon\Carbon::parse($member->birth_date)->age;
                                                                if ($age >= 18) {
                                                                    $adults++;
                                                                } else {
                                                                    $children++;
                                                                }
                                                            } else {
                                                                $unknownAge++;
                                                            }
                                                        }
                                                    @endphp
                                                    @if($adults > 0 || $children > 0)
                                                        {{ $adults }} adults, {{ $children }} children
                                                        @if($unknownAge > 0)
                                                            <br><span class="text-gray-400">{{ $unknownAge }} unknown age</span>
                                                        @endif
                                                    @else
                                                        <span class="text-gray-400">Age data unavailable</span>
                                                    @endif
                                                </div>
                                            @endif
                                        </div>
                                    </td>
                                    @if(auth()->user()->hasRole(['admin', 'super_admin']))
                                    <td class="gov-table-td">
                                        <span class="text-sm text-gray-600">
                                            {{ $household->barangay->name ?? 'N/A' }}
                                        </span>
                                    </td>
                                    @endif
                                    <td class="gov-table-td">
                                        <div class="flex flex-col space-y-2 w-full">
                                            <a href="{{ route('households.show', $household) }}" 
                                               class="gov-btn gov-btn-outline gov-btn-sm w-full">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                </svg>
                                                View
                                            </a>
                                            @can('households.edit')
                                                <a href="{{ route('households.edit', $household) }}" 
                                                   class="gov-btn gov-btn-primary gov-btn-sm w-full">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                    </svg>
                                                    Edit
                                                </a>
                                            @endcan
                                            @can('households.delete')
                                                @if($household->members_count === 0)
                                                    <button onclick="confirmDelete('{{ $household->id }}')" 
                                                            class="gov-btn gov-btn-secondary gov-btn-sm w-full">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                        </svg>
                                                        Delete
                                                    </button>
                                                @endif
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ auth()->user()->hasRole(['admin', 'super_admin']) ? '6' : '5' }}" class="gov-table-td text-center text-gray-500">
                                        <div class="py-8">
                                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                                            </svg>
                                            <h3 class="mt-2 text-sm font-medium text-gray-900">No households found</h3>
                                            <p class="mt-1 text-sm text-gray-500">No households match your current search criteria.</p>
                                            @can('households.create')
                                                <div class="mt-6">
                                                    <a href="{{ route('households.create') }}" class="gov-btn gov-btn-primary">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                                        </svg>
                                                        Add New Household
                                                    </a>
                                                </div>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($households->hasPages())
                    <div class="gov-pagination">
                        {{ $households->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function updateSort() {
            const form = document.createElement('form');
            form.method = 'GET';
            form.action = '{{ route("households.index") }}';
            
            // Preserve existing query parameters
            const params = new URLSearchParams(window.location.search);
            
            // Update sort parameters
            params.set('sort_by', document.getElementById('sort_by').value);
            params.set('sort_direction', document.getElementById('sort_direction').value);
            
            // Add all parameters as hidden inputs
            for (const [key, value] of params) {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = key;
                input.value = value;
                form.appendChild(input);
            }
            
            document.body.appendChild(form);
            form.submit();
        }

        function confirmDelete(householdId) {
            if (confirm('Are you sure you want to delete this household? This action cannot be undone.')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/households/${householdId}`;
                
                const csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = '{{ csrf_token() }}';
                form.appendChild(csrfToken);
                
                const methodField = document.createElement('input');
                methodField.type = 'hidden';
                methodField.name = '_method';
                methodField.value = 'DELETE';
                form.appendChild(methodField);
                
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
    @endpush
</x-app-with-sidebar>
