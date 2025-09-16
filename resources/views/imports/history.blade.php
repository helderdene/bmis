<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Import History') }}
            </h2>
            <div class="flex space-x-3">
                <a href="{{ route('imports.index') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition duration-200">
                    <i class="fas fa-upload mr-2"></i>New Import
                </a>
                <a href="{{ route('inhabitants.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg transition duration-200">
                    <i class="fas fa-users mr-2"></i>View Inhabitants
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-xl rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between items-center">
                        <h3 class="text-lg font-medium text-gray-900">Import History</h3>
                        <div class="flex space-x-3">
                            <select class="border-gray-300 rounded-md shadow-sm text-sm">
                                <option value="">All Status</option>
                                <option value="completed">Completed</option>
                                <option value="failed">Failed</option>
                                <option value="processing">Processing</option>
                            </select>
                            <input type="date" class="border-gray-300 rounded-md shadow-sm text-sm">
                        </div>
                    </div>
                </div>

                <div class="p-6">
                    @if($imports->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date & Time</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">File Name</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Results</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Imported By</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($imports as $import)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                {{ $import->created_at->format('M d, Y g:i A') }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                <div class="flex items-center">
                                                    <i class="fas fa-file-excel text-green-500 mr-2"></i>
                                                    {{ $import->file_name }}
                                                </div>
                                                <div class="text-xs text-gray-500">{{ $import->file_size_formatted }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                @if($import->status === 'completed')
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                        <i class="fas fa-check-circle mr-1"></i>Completed
                                                    </span>
                                                @elseif($import->status === 'failed')
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                        <i class="fas fa-exclamation-circle mr-1"></i>Failed
                                                    </span>
                                                @elseif($import->status === 'processing')
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                        <i class="fas fa-spinner fa-spin mr-1"></i>Processing
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                        {{ ucfirst($import->status) }}
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                <div class="flex space-x-4">
                                                    <div class="text-center">
                                                        <div class="text-lg font-bold text-green-600">{{ $import->success_count ?? 0 }}</div>
                                                        <div class="text-xs text-gray-500">Success</div>
                                                    </div>
                                                    <div class="text-center">
                                                        <div class="text-lg font-bold text-red-600">{{ $import->error_count ?? 0 }}</div>
                                                        <div class="text-xs text-gray-500">Errors</div>
                                                    </div>
                                                    <div class="text-center">
                                                        <div class="text-lg font-bold text-blue-600">{{ $import->total_processed ?? 0 }}</div>
                                                        <div class="text-xs text-gray-500">Total</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                {{ $import->user->name ?? 'Unknown' }}
                                                <div class="text-xs text-gray-500">{{ $import->user->barangay->name ?? 'No Barangay' }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                <div class="flex space-x-2">
                                                    @if($import->status === 'completed' && $import->has_errors)
                                                        <button onclick="viewImportDetails({{ $import->id }})" class="text-blue-600 hover:text-blue-900">
                                                            <i class="fas fa-eye"></i>
                                                        </button>
                                                    @endif
                                                    
                                                    @if($import->status === 'completed' && $import->error_count > 0)
                                                        <button onclick="downloadErrorReport({{ $import->id }})" class="text-red-600 hover:text-red-900" title="Download Error Report">
                                                            <i class="fas fa-download"></i>
                                                        </button>
                                                    @endif
                                                    
                                                    @if($import->status === 'failed')
                                                        <button onclick="retryImport({{ $import->id }})" class="text-yellow-600 hover:text-yellow-900" title="Retry Import">
                                                            <i class="fas fa-redo"></i>
                                                        </button>
                                                    @endif
                                                    
                                                    @can('imports.delete')
                                                        <button onclick="deleteImport({{ $import->id }})" class="text-red-600 hover:text-red-900" title="Delete">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    @endcan
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="mt-6">
                            {{ $imports->links() }}
                        </div>
                    @else
                        <div class="text-center py-12">
                            <i class="fas fa-file-import text-6xl text-gray-300 mb-4"></i>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">No Import History</h3>
                            <p class="text-gray-600 mb-6">You haven't performed any imports yet.</p>
                            <a href="{{ route('imports.index') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition duration-200">
                                <i class="fas fa-upload mr-2"></i>Start Your First Import
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Import Details Modal -->
    <div id="importDetailsModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Import Details</h3>
                    <button onclick="closeImportDetailsModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                <div id="importDetailsContent">
                    <!-- Content will be loaded here -->
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function viewImportDetails(importId) {
            // TODO: Implement import details view
            document.getElementById('importDetailsContent').innerHTML = `
                <div class="text-center py-8">
                    <i class="fas fa-spinner fa-spin text-2xl text-gray-400 mb-4"></i>
                    <p class="text-gray-600">Loading import details...</p>
                </div>
            `;
            document.getElementById('importDetailsModal').classList.remove('hidden');
            
            // Simulate loading
            setTimeout(() => {
                document.getElementById('importDetailsContent').innerHTML = `
                    <div class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Import Date</label>
                                <p class="mt-1 text-sm text-gray-900">March 15, 2024 2:30 PM</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Processing Time</label>
                                <p class="mt-1 text-sm text-gray-900">2 minutes 15 seconds</p>
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Summary</label>
                            <div class="mt-2 grid grid-cols-4 gap-4 text-center">
                                <div>
                                    <div class="text-2xl font-bold text-green-600">245</div>
                                    <div class="text-xs text-gray-500">Successful</div>
                                </div>
                                <div>
                                    <div class="text-2xl font-bold text-red-600">12</div>
                                    <div class="text-xs text-gray-500">Errors</div>
                                </div>
                                <div>
                                    <div class="text-2xl font-bold text-yellow-600">3</div>
                                    <div class="text-xs text-gray-500">Skipped</div>
                                </div>
                                <div>
                                    <div class="text-2xl font-bold text-blue-600">260</div>
                                    <div class="text-xs text-gray-500">Total</div>
                                </div>
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Options Used</label>
                            <div class="mt-2 space-y-1">
                                <p class="text-sm text-gray-600">✓ Check for duplicates</p>
                                <p class="text-sm text-gray-600">✗ Update existing records</p>
                                <p class="text-sm text-gray-600">✓ Skip invalid rows</p>
                            </div>
                        </div>
                    </div>
                `;
            }, 1000);
        }

        function closeImportDetailsModal() {
            document.getElementById('importDetailsModal').classList.add('hidden');
        }

        function downloadErrorReport(importId) {
            // TODO: Implement error report download
            alert('Error report download functionality will be implemented soon.');
        }

        function retryImport(importId) {
            if (confirm('Are you sure you want to retry this import?')) {
                // TODO: Implement import retry
                alert('Import retry functionality will be implemented soon.');
            }
        }

        function deleteImport(importId) {
            if (confirm('Are you sure you want to delete this import record? This action cannot be undone.')) {
                // TODO: Implement import deletion
                alert('Import deletion functionality will be implemented soon.');
            }
        }

        // Close modal when clicking outside
        document.getElementById('importDetailsModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeImportDetailsModal();
            }
        });
    </script>
    @endpush
</x-app-layout>
