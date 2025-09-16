<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Resident ID Card Generation
                </h2>
                <p class="text-sm text-gray-600 mt-1">
                    Generate official resident identification cards with QR codes
                </p>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('inhabitants.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg transition duration-200">
                    <i class="fas fa-arrow-left mr-2"></i>Back to Inhabitants
                </a>
                <button onclick="refreshStatistics()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition duration-200">
                    <i class="fas fa-sync-alt mr-2"></i>Refresh Stats
                </button>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                <div class="bg-white overflow-hidden shadow-xl rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-users text-2xl text-blue-600"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Total Residents</dt>
                                    <dd class="text-3xl font-bold text-gray-900" id="stat-total">{{ $statistics['total_inhabitants'] ?? 0 }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-xl rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-camera text-2xl text-green-600"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">With Photos</dt>
                                    <dd class="text-3xl font-bold text-gray-900" id="stat-with-photos">{{ $statistics['with_photos'] ?? 0 }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-xl rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-id-card text-2xl text-purple-600"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Ready for ID Cards</dt>
                                    <dd class="text-3xl font-bold text-gray-900" id="stat-ready">{{ $statistics['ready_for_id_cards'] ?? 0 }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-xl rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-percentage text-2xl text-orange-600"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Photo Completion</dt>
                                    <dd class="text-3xl font-bold text-gray-900" id="stat-completion">{{ $statistics['photo_completion_rate'] ?? 0 }}%</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Batch Actions -->
            <div class="bg-white shadow-xl rounded-lg mb-6">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Batch ID Card Generation</h3>
                </div>
                <div class="p-6">
                    <form id="batchForm" action="{{ route('inhabitants.batch-id-cards') }}" method="POST">
                        @csrf
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center space-x-4">
                                <label class="inline-flex items-center">
                                    <input type="checkbox" id="selectAll" class="form-checkbox h-5 w-5 text-blue-600">
                                    <span class="ml-2 text-gray-700">Select All</span>
                                </label>
                                <span class="text-sm text-gray-600">
                                    <span id="selectedCount">0</span> residents selected
                                </span>
                            </div>
                            <div class="flex space-x-3">
                                <button type="button" onclick="selectReadyOnly()" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition duration-200">
                                    <i class="fas fa-check mr-2"></i>Select Ready Only
                                </button>
                                <button type="submit" id="generateBatchBtn" disabled class="bg-blue-600 hover:bg-blue-700 disabled:bg-gray-400 text-white px-4 py-2 rounded-lg transition duration-200">
                                    <i class="fas fa-id-card mr-2"></i>Generate Selected ID Cards
                                </button>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label class="inline-flex items-center">
                                <input type="checkbox" name="create_combined_pdf" value="1" checked class="form-checkbox h-4 w-4 text-blue-600">
                                <span class="ml-2 text-sm text-gray-700">Create combined PDF for batch printing</span>
                            </label>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Residents List -->
            <div class="bg-white shadow-xl rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Residents ({{ $inhabitants->total() }})</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    <input type="checkbox" id="headerSelectAll" class="form-checkbox h-4 w-4 text-blue-600">
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Photo
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Name
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Age/Gender
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Barangay
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Special Categories
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Status
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($inhabitants as $inhabitant)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <input type="checkbox" 
                                               name="inhabitants[]" 
                                               value="{{ $inhabitant->id }}" 
                                               form="batchForm"
                                               class="form-checkbox h-4 w-4 text-blue-600 inhabitant-checkbox"
                                               data-has-photo="{{ $inhabitant->photo_path ? 'true' : 'false' }}">
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex-shrink-0 h-10 w-10">
                                            @if($inhabitant->photo_path)
                                                <img class="h-10 w-10 rounded-full object-cover" 
                                                     src="{{ asset('storage/photos/' . $inhabitant->photo_path) }}" 
                                                     alt="{{ $inhabitant->full_name }}">
                                            @else
                                                <div class="h-10 w-10 rounded-full bg-gray-300 flex items-center justify-center">
                                                    <i class="fas fa-user text-gray-500"></i>
                                                </div>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $inhabitant->full_name }}</div>
                                        <div class="text-sm text-gray-500">ID: {{ $inhabitant->id }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $inhabitant->age }} years<br>
                                        <span class="text-gray-500">{{ ucfirst($inhabitant->gender) }}</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $inhabitant->barangay?->name ?? 'Not Assigned' }}
                                        @if($inhabitant->zone)
                                            <br><span class="text-gray-500">Zone {{ $inhabitant->zone }}</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex flex-wrap gap-1">
                                            @if($inhabitant->is_senior)
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-orange-800">
                                                    Senior
                                                </span>
                                            @endif
                                            @if($inhabitant->is_pwd)
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                    PWD
                                                </span>
                                            @endif
                                            @if($inhabitant->is_4ps)
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                    4Ps
                                                </span>
                                            @endif
                                            @if($inhabitant->registered_voter)
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                                    Voter
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($inhabitant->photo_path)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                <i class="fas fa-check mr-1"></i>Ready
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                <i class="fas fa-exclamation-triangle mr-1"></i>No Photo
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <div class="flex space-x-2">
                                            <a href="{{ route('inhabitants.show', $inhabitant) }}" 
                                               class="text-blue-600 hover:text-blue-900">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            @if($inhabitant->photo_path)
                                                <a href="{{ route('inhabitants.generate-id-card', $inhabitant) }}" 
                                                   class="text-purple-600 hover:text-purple-900"
                                                   title="Generate ID Card">
                                                    <i class="fas fa-id-card"></i>
                                                </a>
                                            @else
                                                <span class="text-gray-400" title="Photo required for ID card">
                                                    <i class="fas fa-id-card"></i>
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-6 py-12 text-center text-gray-500">
                                        <i class="fas fa-users text-4xl mb-4"></i>
                                        <h3 class="text-lg font-medium mb-2">No residents found</h3>
                                        <p>There are no active residents to generate ID cards for.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                @if($inhabitants->hasPages())
                    <div class="px-6 py-4 border-t border-gray-200">
                        {{ $inhabitants->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const selectAllCheckbox = document.getElementById('selectAll');
            const headerSelectAllCheckbox = document.getElementById('headerSelectAll');
            const inhabitantCheckboxes = document.querySelectorAll('.inhabitant-checkbox');
            const selectedCountSpan = document.getElementById('selectedCount');
            const generateBatchBtn = document.getElementById('generateBatchBtn');

            function updateSelectedCount() {
                const selectedCheckboxes = document.querySelectorAll('.inhabitant-checkbox:checked');
                const count = selectedCheckboxes.length;
                selectedCountSpan.textContent = count;
                generateBatchBtn.disabled = count === 0;
                
                // Update select all checkboxes
                const allChecked = count === inhabitantCheckboxes.length;
                const someChecked = count > 0;
                
                selectAllCheckbox.checked = allChecked;
                selectAllCheckbox.indeterminate = someChecked && !allChecked;
                
                headerSelectAllCheckbox.checked = allChecked;
                headerSelectAllCheckbox.indeterminate = someChecked && !allChecked;
            }

            function toggleAllCheckboxes(checked) {
                inhabitantCheckboxes.forEach(checkbox => {
                    checkbox.checked = checked;
                });
                updateSelectedCount();
            }

            // Event listeners
            selectAllCheckbox.addEventListener('change', function() {
                toggleAllCheckboxes(this.checked);
            });

            headerSelectAllCheckbox.addEventListener('change', function() {
                toggleAllCheckboxes(this.checked);
            });

            inhabitantCheckboxes.forEach(checkbox => {
                checkbox.addEventListener('change', updateSelectedCount);
            });

            // Initialize
            updateSelectedCount();
        });

        function selectReadyOnly() {
            const inhabitantCheckboxes = document.querySelectorAll('.inhabitant-checkbox');
            inhabitantCheckboxes.forEach(checkbox => {
                const hasPhoto = checkbox.dataset.hasPhoto === 'true';
                checkbox.checked = hasPhoto;
            });
            
            // Update count
            const selectedCheckboxes = document.querySelectorAll('.inhabitant-checkbox:checked');
            document.getElementById('selectedCount').textContent = selectedCheckboxes.length;
            document.getElementById('generateBatchBtn').disabled = selectedCheckboxes.length === 0;
        }

        function refreshStatistics() {
            fetch('{{ route("inhabitants.id-card-statistics") }}')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const stats = data.statistics;
                        document.getElementById('stat-total').textContent = stats.total_inhabitants || 0;
                        document.getElementById('stat-with-photos').textContent = stats.with_photos || 0;
                        document.getElementById('stat-ready').textContent = stats.ready_for_id_cards || 0;
                        document.getElementById('stat-completion').textContent = (stats.photo_completion_rate || 0) + '%';
                    }
                })
                .catch(error => {
                    console.error('Error refreshing statistics:', error);
                    alert('Error refreshing statistics');
                });
        }
    </script>
    @endpush
</x-app-layout>
