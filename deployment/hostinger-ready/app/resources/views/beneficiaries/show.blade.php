<x-app-with-sidebar>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Beneficiary Details') }}
            </h2>
            <div class="flex space-x-2">
                @can('beneficiaries.edit')
                    <a href="{{ route('beneficiaries.edit', $beneficiary) }}" 
                       class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        Edit
                    </a>
                @endcan
                <a href="{{ route('beneficiaries.index') }}" 
                   class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Back to List
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Status Alert -->
            <div class="mb-6">
                @if($beneficiary->status === 'verified')
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                        <strong>Verified:</strong> This beneficiary has been verified and confirmed to have received benefits.
                    </div>
                @elseif($beneficiary->status === 'received')
                    <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded">
                        <strong>Received:</strong> Benefits have been marked as received but not yet verified.
                    </div>
                @else
                    <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded">
                        <strong>Registered:</strong> Beneficiary is registered and waiting for benefit distribution.
                    </div>
                @endif
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Beneficiary Information -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Beneficiary Information</h3>
                        
                        <dl class="grid grid-cols-1 gap-4">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Full Name</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $beneficiary->inhabitant->full_name }}</dd>
                            </div>
                            
                            <div>
                                <dt class="text-sm font-medium text-gray-500">ID Number</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $beneficiary->inhabitant->id_number }}</dd>
                            </div>
                            
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Age</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $beneficiary->inhabitant->age }} years old</dd>
                            </div>
                            
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Address</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $beneficiary->inhabitant->address }}</dd>
                            </div>
                            
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Contact</dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    @if($beneficiary->inhabitant->phone_number)
                                        {{ $beneficiary->inhabitant->phone_number }}
                                    @else
                                        <span class="text-gray-400">No phone number provided</span>
                                    @endif
                                </dd>
                            </div>
                        </dl>
                    </div>
                </div>

                <!-- Program Information -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Program Information</h3>
                        
                        <dl class="grid grid-cols-1 gap-4">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Program Name</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $beneficiary->program->name }}</dd>
                            </div>
                            
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Program Type</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $beneficiary->program->type }}</dd>
                            </div>
                            
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Benefit Amount</dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    @if($beneficiary->program->benefit_amount)
                                        ₱{{ number_format($beneficiary->program->benefit_amount, 2) }}
                                    @else
                                        <span class="text-gray-400">No monetary benefit</span>
                                    @endif
                                </dd>
                            </div>
                            
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Program Description</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $beneficiary->program->description ?? 'No description available' }}</dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </div>

            <!-- Registration Details -->
            <div class="mt-6 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Registration Details</h3>
                    
                    <dl class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Registration Date</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $beneficiary->registered_date->format('F d, Y') }}</dd>
                        </div>
                        
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Priority Level</dt>
                            <dd class="mt-1">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    @if($beneficiary->priority_level === 'high') bg-red-100 text-red-800
                                    @elseif($beneficiary->priority_level === 'medium') bg-yellow-100 text-yellow-800
                                    @else bg-green-100 text-green-800 @endif">
                                    {{ ucfirst($beneficiary->priority_level) }} Priority
                                </span>
                            </dd>
                        </div>
                        
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Current Status</dt>
                            <dd class="mt-1">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    @if($beneficiary->status === 'verified') bg-green-100 text-green-800
                                    @elseif($beneficiary->status === 'received') bg-yellow-100 text-yellow-800
                                    @else bg-gray-100 text-gray-800 @endif">
                                    {{ ucfirst($beneficiary->status) }}
                                </span>
                            </dd>
                        </div>
                    </dl>
                    
                    @if($beneficiary->notes)
                        <div class="mt-6">
                            <dt class="text-sm font-medium text-gray-500">Notes</dt>
                            <dd class="mt-1 text-sm text-gray-900 bg-gray-50 p-3 rounded">{{ $beneficiary->notes }}</dd>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Benefit Distribution History -->
            @if($beneficiary->distributions()->whereNotNull('received_date')->exists() || $beneficiary->status !== 'registered')
                <div class="mt-6 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Benefit Distribution History</h3>
                        
                        <div class="space-y-4">
                            @php
                                $lastReceived = $beneficiary->distributions()
                                    ->whereNotNull('received_date')
                                    ->orderBy('received_date', 'desc')
                                    ->first();
                            @endphp
                            @if($lastReceived && $lastReceived->received_date)
                                <div class="flex items-center space-x-3">
                                    <div class="flex-shrink-0">
                                        <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-900">
                                            <strong>Benefit Received:</strong> {{ $lastReceived->received_date->format('F d, Y \a\t g:i A') }}
                                        </p>
                                        @if($lastReceived->received_confirmed)
                                            <p class="text-sm text-gray-500">Received and confirmed</p>
                                        @endif
                                    </div>
                                </div>
                            @endif
                            
                            @if($beneficiary->verified_at)
                                <div class="flex items-center space-x-3">
                                    <div class="flex-shrink-0">
                                        <div class="w-3 h-3 bg-blue-500 rounded-full"></div>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-900">
                                            <strong>Verified:</strong> {{ $beneficiary->verified_at->format('F d, Y \a\t g:i A') }}
                                        </p>
                                        @if($beneficiary->verified_by)
                                            <p class="text-sm text-gray-500">Verified by: {{ $beneficiary->verified_by }}</p>
                                        @endif
                                    </div>
                                </div>
                            @endif
                            
                            <div class="flex items-center space-x-3">
                                <div class="flex-shrink-0">
                                    <div class="w-3 h-3 bg-gray-500 rounded-full"></div>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-900">
                                        <strong>Registered:</strong> {{ $beneficiary->registered_date->format('F d, Y \a\t g:i A') }}
                                    </p>
                                    @if($beneficiary->registered_by)
                                        <p class="text-sm text-gray-500">Registered by: {{ $beneficiary->registered_by }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Actions -->
            <div class="mt-6 flex flex-wrap gap-3">
                @can('distributions.mark')
                    @if($beneficiary->status === 'registered' && !$beneficiary->distributions()->whereNotNull('received_date')->exists())
                        <form method="POST" action="{{ route('beneficiaries.mark-received', $beneficiary) }}" class="inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" 
                                    class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded"
                                    onclick="return confirm('Are you sure you want to mark this benefit as received?')">
                                Mark as Received
                            </button>
                        </form>
                    @endif
                @endcan

                @can('distributions.verify')
                    @if($beneficiary->status === 'received' && !$beneficiary->verified_at)
                        <form method="POST" action="{{ route('distributions.verify', $beneficiary) }}" class="inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" 
                                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded"
                                    onclick="return confirm('Are you sure you want to verify this benefit distribution?')">
                                Verify Distribution
                            </button>
                        </form>
                    @endif
                @endcan

                @can('beneficiaries.approve')
                    @if($beneficiary->status === 'registered')
                        <form method="POST" action="{{ route('beneficiaries.approve', $beneficiary) }}" class="inline">
                            @csrf
                            <div class="inline-flex items-center space-x-3">
                                <button type="submit" 
                                        class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded"
                                        onclick="return confirm('Are you sure you want to approve this beneficiary?')">
                                    ✓ Approve Beneficiary
                                </button>
                                <input type="text" name="approval_notes" placeholder="Optional approval notes..." 
                                       class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>
                        </form>
                    @endif
                @endcan

                @can('beneficiaries.reject')
                    @if($beneficiary->status === 'registered')
                        <form method="POST" action="{{ route('beneficiaries.reject', $beneficiary) }}" class="inline">
                            @csrf
                            <div class="inline-flex items-center space-x-3">
                                <button type="submit" 
                                        class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded"
                                        onclick="return confirm('Are you sure you want to reject this beneficiary?')">
                                    ✗ Reject Beneficiary
                                </button>
                                <input type="text" name="rejection_reason" placeholder="Rejection reason (required)..." 
                                       class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                            </div>
                        </form>
                    @endif
                @endcan

                @can('beneficiaries.edit')
                    <a href="{{ route('beneficiaries.edit', $beneficiary) }}" 
                       class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
                        Edit Registration
                    </a>
                @endcan
            </div>
        </div>
    </div>
</x-app-with-sidebar>
