<x-app-with-sidebar>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Program Beneficiaries') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Filter Section -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Filter Beneficiaries</h3>
                    
                    <form method="GET" action="{{ route('beneficiaries.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <!-- Search -->
                        <div>
                            <label for="search" class="block text-sm font-medium text-gray-700">Search</label>
                            <input type="text" name="search" id="search" value="{{ request('search') }}" 
                                   placeholder="Name, ID number..." 
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <!-- Program Filter -->
                        <div>
                            <label for="program" class="block text-sm font-medium text-gray-700">Program</label>
                            <select name="program" id="program" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">All Programs</option>
                                @foreach($programs as $program)
                                    <option value="{{ $program->id }}" {{ request('program') == $program->id ? 'selected' : '' }}>
                                        {{ $program->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Status Filter -->
                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                            <select name="status" id="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">All Statuses</option>
                                <option value="registered" {{ request('status') == 'registered' ? 'selected' : '' }}>Registered</option>
                                <option value="received" {{ request('status') == 'received' ? 'selected' : '' }}>Received</option>
                                <option value="verified" {{ request('status') == 'verified' ? 'selected' : '' }}>Verified</option>
                            </select>
                        </div>

                        <!-- Actions -->
                        <div class="flex items-end space-x-2">
                            <button type="submit" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                Filter
                            </button>
                            <a href="{{ route('beneficiaries.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                                Clear
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Beneficiaries Table -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white">
                    <!-- Beneficiaries Section Header -->
                    <div class="flex justify-between items-center mb-6">
                        <div>
                            <h3 class="text-lg font-medium text-gray-900">Beneficiaries List</h3>
                            <p class="text-sm text-gray-600">Manage and approve program beneficiaries</p>
                        </div>
                        <div class="flex space-x-3">
                            @can('beneficiaries.register')
                                <a href="{{ route('beneficiaries.create') }}" 
                                   class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                    Register New Beneficiary
                                </a>
                            @endcan

                            @can('beneficiaries.approve')
                                <button id="bulk-approve-btn" 
                                        class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded disabled:bg-gray-300" 
                                        disabled>
                                    Bulk Approve (<span id="selected-count">0</span>)
                                </button>
                            @endcan
                        </div>
                    </div>

                    @if($beneficiaries->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-12">
                                            <input type="checkbox" id="select-all" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Beneficiary Details
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Program
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Registration Date
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Status
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Benefit Received
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Actions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($beneficiaries as $beneficiary)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                @if($beneficiary->status === 'registered')
                                                    <input type="checkbox" name="beneficiary_ids[]" value="{{ $beneficiary->id }}" 
                                                           class="beneficiary-checkbox rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                                @endif
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="flex items-center">
                                                    <div class="flex-1">
                                                        <div class="text-sm font-medium text-gray-900">
                                                            {{ $beneficiary->inhabitant->full_name ?? 'N/A' }}
                                                        </div>
                                                        <div class="text-sm text-gray-500">
                                                            ID: {{ $beneficiary->inhabitant->id_number ?? 'N/A' }}
                                                        </div>
                                                        <div class="text-xs text-gray-400">
                                                            {{ $beneficiary->inhabitant->barangay->name ?? 'N/A' }}
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="text-sm font-medium text-gray-900">{{ $beneficiary->program->name }}</div>
                                                <div class="text-xs text-gray-500 capitalize">{{ str_replace('_', ' ', $beneficiary->program->type) }}</div>
                                                @if($beneficiary->program->benefit_amount)
                                                    <div class="text-xs text-green-600">₱{{ number_format($beneficiary->program->benefit_amount, 2) }}</div>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $beneficiary->registered_date->format('M d, Y') }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                    @if($beneficiary->status === 'approved') bg-green-100 text-green-800
                                                    @elseif($beneficiary->status === 'registered') bg-yellow-100 text-yellow-800
                                                    @elseif($beneficiary->status === 'rejected') bg-red-100 text-red-800
                                                    @elseif($beneficiary->status === 'completed') bg-blue-100 text-blue-800
                                                    @elseif($beneficiary->status === 'suspended') bg-orange-100 text-orange-800
                                                    @else bg-gray-100 text-gray-800 @endif">
                                                    {{ ucfirst($beneficiary->status) }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                @php
                                                    $lastReceived = $beneficiary->distributions()
                                                        ->whereNotNull('received_date')
                                                        ->orderBy('received_date', 'desc')
                                                        ->first();
                                                @endphp
                                                @if($lastReceived && $lastReceived->received_date)
                                                    {{ $lastReceived->received_date->format('M d, Y') }}
                                                @else
                                                    <span class="text-gray-400">Not received</span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                <div class="flex flex-col space-y-1">
                                                    @can('beneficiaries.view')
                                                        <a href="{{ route('beneficiaries.show', $beneficiary) }}" 
                                                           class="text-indigo-600 hover:text-indigo-900 text-xs">View Details</a>
                                                    @endcan
                                                    
                                                    @can('beneficiaries.approve')
                                                        @if($beneficiary->status === 'registered')
                                                            <form method="POST" action="{{ route('beneficiaries.approve', $beneficiary) }}" class="inline">
                                                                @csrf
                                                                <button type="submit" class="text-green-600 hover:text-green-900 text-xs"
                                                                        onclick="return confirm('Approve this beneficiary?')">
                                                                    Approve
                                                                </button>
                                                            </form>
                                                        @endif
                                                    @endcan

                                                    @can('beneficiaries.edit')
                                                        <a href="{{ route('beneficiaries.edit', $beneficiary) }}" 
                                                           class="text-blue-600 hover:text-blue-900 text-xs">Edit</a>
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
                            {{ $beneficiaries->appends(request()->query())->links() }}
                        </div>
                    @else
                        <div class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">No beneficiaries found</h3>
                            <p class="mt-1 text-sm text-gray-500">Get started by registering a new beneficiary.</p>
                            @can('beneficiaries.register')
                                <div class="mt-6">
                                    <a href="{{ route('beneficiaries.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                        Register New Beneficiary
                                    </a>
                                </div>
                            @endcan
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Bulk Approve Form (Hidden) -->
    @can('beneficiaries.approve')
        <form id="bulk-approve-form" method="POST" action="{{ route('beneficiaries.bulk-approve') }}" style="display: none;">
            @csrf
            <input type="hidden" name="approval_notes" value="Bulk approved">
        </form>
    @endcan

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const selectAllCheckbox = document.getElementById('select-all');
            const beneficiaryCheckboxes = document.querySelectorAll('.beneficiary-checkbox');
            const bulkApproveBtn = document.getElementById('bulk-approve-btn');
            const selectedCountSpan = document.getElementById('selected-count');
            const bulkApproveForm = document.getElementById('bulk-approve-form');

            // Function to update selected count and button state
            function updateBulkActions() {
                const selectedCheckboxes = document.querySelectorAll('.beneficiary-checkbox:checked');
                const selectedCount = selectedCheckboxes.length;
                
                if (selectedCountSpan) {
                    selectedCountSpan.textContent = selectedCount;
                }
                
                if (bulkApproveBtn) {
                    bulkApproveBtn.disabled = selectedCount === 0;
                }
            }

            // Select all functionality
            if (selectAllCheckbox) {
                selectAllCheckbox.addEventListener('change', function() {
                    beneficiaryCheckboxes.forEach(checkbox => {
                        checkbox.checked = this.checked;
                    });
                    updateBulkActions();
                });
            }

            // Individual checkbox functionality
            beneficiaryCheckboxes.forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    updateBulkActions();
                    
                    // Update select-all checkbox state
                    if (selectAllCheckbox) {
                        const allChecked = Array.from(beneficiaryCheckboxes).every(cb => cb.checked);
                        const someChecked = Array.from(beneficiaryCheckboxes).some(cb => cb.checked);
                        
                        selectAllCheckbox.checked = allChecked;
                        selectAllCheckbox.indeterminate = someChecked && !allChecked;
                    }
                });
            });

            // Bulk approve functionality
            if (bulkApproveBtn && bulkApproveForm) {
                bulkApproveBtn.addEventListener('click', function() {
                    const selectedCheckboxes = document.querySelectorAll('.beneficiary-checkbox:checked');
                    
                    if (selectedCheckboxes.length === 0) {
                        alert('Please select at least one beneficiary to approve.');
                        return;
                    }

                    if (confirm(`Are you sure you want to approve ${selectedCheckboxes.length} beneficiaries?`)) {
                        // Add selected IDs to form
                        selectedCheckboxes.forEach(checkbox => {
                            const input = document.createElement('input');
                            input.type = 'hidden';
                            input.name = 'beneficiary_ids[]';
                            input.value = checkbox.value;
                            bulkApproveForm.appendChild(input);
                        });

                        // Submit form
                        bulkApproveForm.submit();
                    }
                });
            }

            // Initialize
            updateBulkActions();
        });
    </script>
</x-app-with-sidebar>
