<x-app-with-sidebar>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Distribution Details') }}
            </h2>
            <div class="flex space-x-2">
                @can('distributions.edit')
                    <a href="{{ route('distributions.edit', $distribution) }}" 
                       class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        Edit
                    </a>
                @endcan
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Back to List Button -->
            <div class="flex justify-end mb-4">
                <a href="{{ route('distributions.index') }}" 
                   class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded inline-flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to List
                </a>
            </div>

            <!-- Status Alert -->
            <div class="mb-6">
                @if($distribution->status === 'completed')
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                        <strong>Completed:</strong> This distribution has been completed successfully.
                    </div>
                @elseif($distribution->status === 'verified')
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                        <strong>Verified:</strong> This distribution has been verified and is ready for completion.
                    </div>
                @elseif($distribution->status === 'received')
                    <div class="bg-orange-100 border border-orange-400 text-orange-700 px-4 py-3 rounded">
                        <strong>Received:</strong> Benefits have been received by the beneficiary.
                    </div>
                @elseif($distribution->status === 'distributed')
                    <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded">
                        <strong>Distributed:</strong> Benefits have been distributed but not yet received.
                    </div>
                @elseif($distribution->status === 'cancelled')
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                        <strong>Cancelled:</strong> This distribution has been cancelled.
                    </div>
                @elseif($distribution->status === 'scheduled')
                    <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded">
                        <strong>Scheduled:</strong> Distribution is scheduled and waiting to be executed.
                    </div>
                @else
                    <div class="bg-gray-100 border border-gray-400 text-gray-700 px-4 py-3 rounded">
                        <strong>{{ ucfirst($distribution->status) }}:</strong> Current status of this distribution.
                    </div>
                @endif
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Distribution Information -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Distribution Information</h3>
                        
                        <dl class="grid grid-cols-1 gap-4">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Batch ID</dt>
                                <dd class="mt-1 text-sm text-gray-900 font-mono">{{ $distribution->batch_id }}</dd>
                            </div>
                            
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Scheduled Date</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $distribution->scheduled_date->format('F d, Y') }}</dd>
                            </div>
                            
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Distribution Amount</dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    @if($distribution->amount)
                                        ₱{{ number_format($distribution->amount, 2) }}
                                    @else
                                        <span class="text-gray-400">No amount specified</span>
                                    @endif
                                </dd>
                            </div>
                            
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Distribution Method</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ ucfirst(str_replace('_', ' ', $distribution->distribution_method ?? 'Not specified')) }}</dd>
                            </div>
                            
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Location</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $distribution->location ?? 'Not specified' }}</dd>
                            </div>
                            
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Current Status</dt>
                                <dd class="mt-1">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                        @if($distribution->status === 'completed') bg-green-100 text-green-800
                                        @elseif($distribution->status === 'verified') bg-green-100 text-green-800
                                        @elseif($distribution->status === 'received') bg-orange-100 text-orange-800
                                        @elseif($distribution->status === 'distributed') bg-yellow-100 text-yellow-800
                                        @elseif($distribution->status === 'cancelled') bg-red-100 text-red-800
                                        @elseif($distribution->status === 'scheduled') bg-blue-100 text-blue-800
                                        @else bg-gray-100 text-gray-800 @endif">
                                        {{ ucfirst($distribution->status) }}
                                    </span>
                                </dd>
                            </div>
                        </dl>
                    </div>
                </div>

                <!-- Beneficiary Information -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Beneficiary Information</h3>
                        
                        <dl class="grid grid-cols-1 gap-4">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Full Name</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $distribution->inhabitant?->full_name ?? 'N/A' }}</dd>
                            </div>
                            
                            <div>
                                <dt class="text-sm font-medium text-gray-500">ID Number</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $distribution->inhabitant?->id_number ?? 'N/A' }}</dd>
                            </div>
                            
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Address</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $distribution->inhabitant?->address ?? 'N/A' }}</dd>
                            </div>
                            
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Contact</dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    @if($distribution->inhabitant?->phone_number)
                                        {{ $distribution->inhabitant->phone_number }}
                                    @else
                                        <span class="text-gray-400">No phone number provided</span>
                                    @endif
                                </dd>
                            </div>
                            
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Priority Level</dt>
                                <dd class="mt-1">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                        @if($distribution->programBeneficiary?->priority_level === 'high') bg-red-100 text-red-800
                                        @elseif($distribution->programBeneficiary?->priority_level === 'medium') bg-yellow-100 text-yellow-800
                                        @else bg-green-100 text-green-800 @endif">
                                        {{ ucfirst($distribution->programBeneficiary?->priority_level ?? 'unknown') }} Priority
                                    </span>
                                </dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </div>

            <!-- Program Information -->
            <div class="mt-6 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Program Information</h3>
                    
                    <dl class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Program Name</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $distribution->program?->name ?? 'N/A' }}</dd>
                        </div>
                        
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Program Type</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $distribution->program?->type ?? 'N/A' }}</dd>
                        </div>
                        
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Standard Benefit Amount</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                @if($distribution->program?->benefit_amount)
                    ₱{{ number_format($distribution->program->benefit_amount, 2) }}
                                @else
                                    <span class="text-gray-400">No standard amount</span>
                                @endif
                            </dd>
                        </div>
                    </dl>
                    
                    @if($distribution->program?->description)
                        <div class="mt-6">
                            <dt class="text-sm font-medium text-gray-500">Program Description</dt>
                            <dd class="mt-1 text-sm text-gray-900 bg-gray-50 p-3 rounded">{{ $distribution->program->description }}</dd>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Distribution History -->
            <div class="mt-6 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Distribution Timeline</h3>
                    
                    <div class="space-y-4">
                        @if($distribution->verified_date)
                            <div class="flex items-center space-x-3">
                                <div class="flex-shrink-0">
                                    <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-900">
                                        <strong>Verified:</strong> {{ $distribution->verified_date?->format('F d, Y') ?? 'N/A' }}
                                    </p>
                                    @if($distribution->verifiedBy)
                                        <p class="text-sm text-gray-500">Verified by: {{ $distribution->verifiedBy->name }}</p>
                                    @endif
                                </div>
                            </div>
                        @endif
                        
                        @if($distribution->distributed_date)
                            <div class="flex items-center space-x-3">
                                <div class="flex-shrink-0">
                                    <div class="w-3 h-3 bg-yellow-500 rounded-full"></div>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-900">
                                        <strong>Distributed:</strong> {{ $distribution->distributed_date?->format('F d, Y') ?? 'N/A' }}
                                    </p>
                                    @if($distribution->distributedBy)
                                        <p class="text-sm text-gray-500">Distributed by: {{ $distribution->distributedBy->name }}</p>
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
                                    <strong>Scheduled:</strong> {{ $distribution->created_at->format('F d, Y \a\t g:i A') }}
                                </p>
                                @if($distribution->scheduled_by)
                                    <p class="text-sm text-gray-500">Scheduled by: {{ $distribution->scheduled_by }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Notes -->
            @if($distribution->notes)
                <div class="mt-6 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Distribution Notes</h3>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <p class="text-sm text-gray-900">{{ $distribution->notes }}</p>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Actions -->
            <div class="mt-6 flex flex-wrap gap-3">
                @can('distributions.view')
                    @if($distribution->status === 'scheduled')
                        <a href="{{ route('distributions.calendar-export', $distribution) }}"
                           class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded inline-flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            Export to Calendar
                        </a>
                    @endif
                @endcan

                @can('distributions.mark_distributed')
                    @if($distribution->status === 'scheduled')
                        <form method="POST" action="{{ route('distributions.mark-distributed', $distribution) }}" class="inline">
                            @csrf
                            <button type="submit"
                                    class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded"
                                    onclick="return confirm('Are you sure you want to mark this distribution as distributed?')">
                                Mark as Distributed
                            </button>
                        </form>
                    @endif
                @endcan

                @can('distributions.mark_received')
                    @if($distribution->status === 'distributed')
                        <form method="POST" action="{{ route('distributions.mark-received', $distribution) }}" class="inline">
                            @csrf
                            <button type="submit" 
                                    class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded"
                                    onclick="return confirm('Are you sure you want to mark this distribution as received?')">
                                Mark as Received
                            </button>
                        </form>
                    @endif
                @endcan

                @can('distributions.verify')
                    @if($distribution->canBeVerified())
                        <form method="POST" action="{{ route('distributions.verify', $distribution) }}" class="inline">
                            @csrf
                            <button type="submit" 
                                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded"
                                    onclick="return confirm('Are you sure you want to verify this distribution?')">
                                Verify Distribution
                            </button>
                        </form>
                    @endif

                    @if($distribution->canBeCompleted())
                        <form method="POST" action="{{ route('distributions.complete', $distribution) }}" class="inline">
                            @csrf
                            <button type="submit" 
                                    class="bg-purple-500 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded"
                                    onclick="return confirm('Are you sure you want to complete this distribution?')">
                                Complete Distribution
                            </button>
                        </form>
                    @endif
                @endcan

                @can('distributions.create')
                    @if(in_array($distribution->status, ['scheduled', 'distributed']))
                        <form method="POST" action="{{ route('distributions.cancel', $distribution) }}" class="inline">
                            @csrf
                            <button type="submit" 
                                    class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded"
                                    onclick="return confirm('Are you sure you want to cancel this distribution? This action cannot be undone.')">
                                Cancel Distribution
                            </button>
                        </form>
                    @endif
                @endcan

                @can('distributions.edit')
                    @if($distribution->status !== 'verified' && $distribution->status !== 'completed' && $distribution->status !== 'cancelled')
                        <a href="{{ route('distributions.edit', $distribution) }}" 
                           class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
                            Edit Distribution
                        </a>
                    @endif
                @endcan

                <!-- View Beneficiary -->
                @can('beneficiaries.view')
                    @if($distribution->programBeneficiary)
                        <a href="{{ route('beneficiaries.show', $distribution->programBeneficiary) }}" 
                           class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                            View Beneficiary Details
                        </a>
                    @endif
                @endcan
            </div>
        </div>
    </div>
</x-app-with-sidebar>
