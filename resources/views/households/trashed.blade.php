<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Deleted Households') }}
            </h2>
            <div class="flex space-x-3">
                <a href="{{ route('households.index') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition duration-200">
                    <i class="fas fa-home mr-2"></i>Active Households
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Alerts -->
            @if (session('success'))
                <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            <!-- Info Box -->
            <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-exclamation-triangle text-yellow-400"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-yellow-700">
                            These are households that have been moved to trash. They can be restored or permanently deleted.
                            <strong>Warning:</strong> Permanent deletion cannot be undone and will remove all household member relationships.
                        </p>
                    </div>
                </div>
            </div>

            <div class="bg-white shadow-xl rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between items-center">
                        <h3 class="text-lg font-medium text-gray-900">Deleted Households ({{ $households->total() }})</h3>
                        
                        <!-- Search Bar -->
                        <div class="flex space-x-3">
                            <form method="GET" class="flex space-x-2">
                                <input 
                                    type="text" 
                                    name="search" 
                                    value="{{ request('search') }}"
                                    placeholder="Search deleted households..." 
                                    class="border-gray-300 rounded-md shadow-sm"
                                >
                                <button type="submit" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg transition duration-200">
                                    <i class="fas fa-search"></i>
                                </button>
                                @if(request('search'))
                                    <a href="{{ route('households.trashed') }}" class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded-lg transition duration-200">
                                        <i class="fas fa-times"></i>
                                    </a>
                                @endif
                            </form>
                        </div>
                    </div>
                </div>

                <div class="p-6">
                    @if($households->count() > 0)
                        <!-- Bulk Actions -->
                        <div class="mb-4 flex justify-between items-center">
                            <div class="flex space-x-2">
                                <button onclick="selectAll()" class="text-sm bg-gray-200 hover:bg-gray-300 px-3 py-1 rounded">
                                    Select All
                                </button>
                                <button onclick="selectNone()" class="text-sm bg-gray-200 hover:bg-gray-300 px-3 py-1 rounded">
                                    Select None
                                </button>
                            </div>
                            <div class="flex space-x-2">
                                <button onclick="bulkRestore()" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition duration-200 disabled:opacity-50" id="bulkRestoreBtn" disabled>
                                    <i class="fas fa-undo mr-2"></i>Restore Selected
                                </button>
                                @can('households.delete')
                                <button onclick="bulkForceDelete()" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition duration-200 disabled:opacity-50" id="bulkDeleteBtn" disabled>
                                    <i class="fas fa-trash mr-2"></i>Permanently Delete
                                </button>
                                @endcan
                            </div>
                        </div>

                        <!-- Households Table -->
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            <input type="checkbox" id="selectAllCheckbox" onchange="toggleAll()">
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Household</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Head</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Address</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Members</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Deleted At</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Deleted By</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($households as $household)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <input type="checkbox" name="selected_households[]" value="{{ $household->id }}" class="household-checkbox" onchange="updateBulkButtons()">
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900">{{ $household->household_number }}</div>
                                                <div class="text-sm text-gray-500">ID: {{ $household->id }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-900">
                                                    {{ $household->head?->full_name ?? 'No Head Assigned' }}
                                                </div>
                                                @if($household->head)
                                                    <div class="text-sm text-gray-500">ID: {{ $household->head->id }}</div>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="text-sm text-gray-900">{{ $household->address ?? 'No address' }}</div>
                                                @if($household->zone)
                                                    <div class="text-sm text-gray-500">Zone {{ $household->zone }}</div>
                                                @endif
                                                <div class="text-sm text-gray-500">{{ $household->barangay?->name ?? 'No Barangay' }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-900">{{ $household->member_count ?? 0 }} members</div>
                                                @if($household->member_count > 0)
                                                    <div class="text-sm text-gray-500">{{ $household->household_type ?? 'Unknown type' }}</div>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                <div>{{ $household->deleted_at->format('M d, Y') }}</div>
                                                <div class="text-xs text-gray-500">{{ $household->deleted_at->format('g:i A') }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                {{ $household->activities()->where('description', 'Household moved to trash')->latest()->first()?->causer?->name ?? 'System' }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                                <form method="POST" action="{{ route('households.restore', $household->id) }}" class="inline">
                                                    @csrf
                                                    <button type="submit" class="text-green-600 hover:text-green-900" onclick="return confirm('Are you sure you want to restore this household?')">
                                                        <i class="fas fa-undo mr-1"></i>Restore
                                                    </button>
                                                </form>
                                                
                                                @can('households.delete')
                                                <form method="POST" action="{{ route('households.force-delete', $household->id) }}" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Are you sure you want to permanently delete this household? This will remove all member relationships and cannot be undone!')">
                                                        <i class="fas fa-trash mr-1"></i>Delete Forever
                                                    </button>
                                                </form>
                                                @endcan
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="mt-6">
                            {{ $households->appends(request()->query())->links() }}
                        </div>
                    @else
                        <div class="text-center py-12">
                            <i class="fas fa-home text-6xl text-gray-300 mb-4"></i>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">No Deleted Households</h3>
                            <p class="text-gray-600">
                                @if(request('search'))
                                    No deleted households match your search criteria.
                                @else
                                    There are no deleted households to show.
                                @endif
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function toggleAll() {
            const selectAllCheckbox = document.getElementById('selectAllCheckbox');
            const checkboxes = document.querySelectorAll('.household-checkbox');
            
            checkboxes.forEach(checkbox => {
                checkbox.checked = selectAllCheckbox.checked;
            });
            
            updateBulkButtons();
        }

        function selectAll() {
            const checkboxes = document.querySelectorAll('.household-checkbox');
            checkboxes.forEach(checkbox => checkbox.checked = true);
            document.getElementById('selectAllCheckbox').checked = true;
            updateBulkButtons();
        }

        function selectNone() {
            const checkboxes = document.querySelectorAll('.household-checkbox');
            checkboxes.forEach(checkbox => checkbox.checked = false);
            document.getElementById('selectAllCheckbox').checked = false;
            updateBulkButtons();
        }

        function updateBulkButtons() {
            const checkboxes = document.querySelectorAll('.household-checkbox');
            const selectedCount = Array.from(checkboxes).filter(cb => cb.checked).length;
            
            const bulkRestoreBtn = document.getElementById('bulkRestoreBtn');
            const bulkDeleteBtn = document.getElementById('bulkDeleteBtn');
            
            if (selectedCount > 0) {
                bulkRestoreBtn.disabled = false;
                if (bulkDeleteBtn) bulkDeleteBtn.disabled = false;
            } else {
                bulkRestoreBtn.disabled = true;
                if (bulkDeleteBtn) bulkDeleteBtn.disabled = true;
            }
        }

        function bulkRestore() {
            const selectedIds = getSelectedIds();
            if (selectedIds.length === 0) {
                alert('Please select households to restore.');
                return;
            }

            if (confirm(`Are you sure you want to restore ${selectedIds.length} households?`)) {
                performBulkAction('{{ route("households.bulk-restore") }}', selectedIds);
            }
        }

        function bulkForceDelete() {
            const selectedIds = getSelectedIds();
            if (selectedIds.length === 0) {
                alert('Please select households to delete.');
                return;
            }

            if (confirm(`Are you sure you want to permanently delete ${selectedIds.length} households? This will remove all member relationships and cannot be undone!`)) {
                performBulkAction('{{ route("households.bulk-force-delete") }}', selectedIds);
            }
        }

        function getSelectedIds() {
            const checkboxes = document.querySelectorAll('.household-checkbox:checked');
            return Array.from(checkboxes).map(cb => cb.value);
        }

        function performBulkAction(url, ids) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = url;
            
            const csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = '{{ csrf_token() }}';
            form.appendChild(csrfToken);
            
            ids.forEach(id => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'household_ids[]';
                input.value = id;
                form.appendChild(input);
            });
            
            document.body.appendChild(form);
            form.submit();
        }
    </script>
    @endpush
</x-app-layout>
