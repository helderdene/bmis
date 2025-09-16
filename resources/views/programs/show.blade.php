<x-app-with-sidebar>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ $program->name }}</h1>
            <p class="text-gray-600 mt-1">{{ $program->type_display }} • {{ ucfirst($program->scope) }} Program</p>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Program Status Banner -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                        @if($program->status === 'active') bg-green-100 text-green-800
                        @elseif($program->status === 'inactive') bg-gray-100 text-gray-800
                        @elseif($program->status === 'completed') bg-blue-100 text-blue-800
                        @else bg-red-100 text-red-800 @endif">
                        {{ ucfirst($program->status) }}
                    </span>
                    @if($program->program_code)
                    <span class="text-sm text-gray-500">Code: {{ $program->program_code }}</span>
                    @endif
                    @if($program->is_accepting_registrations)
                    <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-green-100 text-green-800">
                        <i class="fas fa-check-circle mr-1"></i>Accepting Registrations
                    </span>
                    @endif
                </div>
                
                <div class="flex items-center space-x-3">
                    @can('beneficiaries.register')
                    <a href="{{ route('beneficiaries.create', ['program_id' => $program->id]) }}" 
                       class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                        <i class="fas fa-user-plus mr-2"></i>Register Beneficiary
                    </a>
                    @endcan
                    
                    @can('programs.edit')
                    <a href="{{ route('programs.edit', $program) }}" 
                       class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                        <i class="fas fa-edit mr-2"></i>Edit Program
                    </a>
                    @endcan
                    
                    <a href="{{ route('programs.index') }}" 
                       class="bg-gray-100 hover:bg-gray-200 text-gray-700 hover:text-gray-900 px-4 py-2 rounded-lg font-medium transition-colors border border-gray-300">
                        <i class="fas fa-arrow-left mr-2"></i>Back to Programs
                    </a>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Total Beneficiaries -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-users text-blue-600"></i>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Total Beneficiaries</p>
                        <p class="text-2xl font-bold text-gray-900">{{ number_format($stats['total_beneficiaries']) }}</p>
                        @if($program->max_beneficiaries)
                        <p class="text-xs text-gray-500">of {{ number_format($program->max_beneficiaries) }} max</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Approved Beneficiaries -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-check-circle text-green-600"></i>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Approved</p>
                        <p class="text-2xl font-bold text-gray-900">{{ number_format($stats['approved_beneficiaries']) }}</p>
                        <p class="text-xs text-gray-500">{{ number_format($stats['pending_beneficiaries']) }} pending</p>
                    </div>
                </div>
            </div>

            <!-- Total Distributed -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-money-bill-wave text-purple-600"></i>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Total Distributed</p>
                        <p class="text-2xl font-bold text-gray-900">₱{{ number_format($stats['total_distributed'], 2) }}</p>
                        @if($program->total_budget)
                        <p class="text-xs text-gray-500">{{ $program->budget_utilization }}% of budget</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Verified Distributions -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-orange-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-clipboard-check text-orange-600"></i>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Verified Distributions</p>
                        <p class="text-2xl font-bold text-gray-900">{{ number_format($stats['verified_distributions']) }}</p>
                        <p class="text-xs text-gray-500">{{ number_format($stats['pending_distributions']) }} pending</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Program Details and Recent Activity -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Program Details -->
            <div class="lg:col-span-2 bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Program Details</h3>
                
                <div class="space-y-4">
                    <div>
                        <h4 class="text-sm font-medium text-gray-500 mb-1">Description</h4>
                        <p class="text-gray-900">{{ $program->description }}</p>
                    </div>

                    @if($program->benefit_description)
                    <div>
                        <h4 class="text-sm font-medium text-gray-500 mb-1">Benefit Description</h4>
                        <p class="text-gray-900">{{ $program->benefit_description }}</p>
                    </div>
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @if($program->benefit_amount)
                        <div>
                            <h4 class="text-sm font-medium text-gray-500 mb-1">Benefit Amount</h4>
                            <p class="text-gray-900">₱{{ number_format($program->benefit_amount, 2) }}</p>
                        </div>
                        @endif

                        <div>
                            <h4 class="text-sm font-medium text-gray-500 mb-1">Benefit Type</h4>
                            <p class="text-gray-900">{{ ucfirst(str_replace('_', ' ', $program->benefit_type)) }}</p>
                        </div>

                        <div>
                            <h4 class="text-sm font-medium text-gray-500 mb-1">Start Date</h4>
                            <p class="text-gray-900">{{ $program->start_date->format('F j, Y') }}</p>
                        </div>

                        @if($program->end_date)
                        <div>
                            <h4 class="text-sm font-medium text-gray-500 mb-1">End Date</h4>
                            <p class="text-gray-900">{{ $program->end_date->format('F j, Y') }}</p>
                        </div>
                        @endif

                        @if($program->registration_deadline)
                        <div>
                            <h4 class="text-sm font-medium text-gray-500 mb-1">Registration Deadline</h4>
                            <p class="text-gray-900">{{ $program->registration_deadline->format('F j, Y') }}</p>
                        </div>
                        @endif

                        @if($program->implementing_agency)
                        <div>
                            <h4 class="text-sm font-medium text-gray-500 mb-1">Implementing Agency</h4>
                            <p class="text-gray-900">{{ $program->implementing_agency }}</p>
                        </div>
                        @endif

                        @if($program->funding_source)
                        <div>
                            <h4 class="text-sm font-medium text-gray-500 mb-1">Funding Source</h4>
                            <p class="text-gray-900">{{ $program->funding_source }}</p>
                        </div>
                        @endif
                    </div>

                    @if($program->notes)
                    <div>
                        <h4 class="text-sm font-medium text-gray-500 mb-1">Additional Notes</h4>
                        <p class="text-gray-900">{{ $program->notes }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Budget Information -->
            <div class="space-y-6">
                @if($program->total_budget)
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">Budget Information</h3>
                        @if($program->is_over_budget)
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                Over Budget
                            </span>
                        @elseif($program->has_budget_warning)
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                Budget Warning
                            </span>
                        @else
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                Within Budget
                            </span>
                        @endif
                    </div>
                    
                    <div class="space-y-4">
                        <div>
                            <div class="flex justify-between items-center mb-1">
                                <span class="text-sm font-medium text-gray-500">Total Budget</span>
                                <span class="text-sm font-bold text-gray-900">₱{{ number_format($program->total_budget, 2) }}</span>
                            </div>
                        </div>

                        <div>
                            <div class="flex justify-between items-center mb-1">
                                <span class="text-sm font-medium text-gray-500">
                                    Allocated 
                                    <span class="text-xs text-gray-400">(Scheduled + Distributed)</span>
                                </span>
                                <span class="text-sm font-bold {{ $program->is_over_budget ? 'text-red-600' : 'text-gray-900' }}">
                                    ₱{{ number_format($program->allocated_budget ?? 0, 2) }}
                                </span>
                            </div>
                        </div>

                        <div>
                            <div class="flex justify-between items-center mb-1">
                                <span class="text-sm font-medium text-gray-500">Scheduled Only</span>
                                <span class="text-sm font-bold text-blue-600">₱{{ number_format($program->total_scheduled_amount, 2) }}</span>
                            </div>
                        </div>

                        <div>
                            <div class="flex justify-between items-center mb-1">
                                <span class="text-sm font-medium text-gray-500">Distributed</span>
                                <span class="text-sm font-bold text-green-600">₱{{ number_format($program->total_distributed_amount, 2) }}</span>
                            </div>
                        </div>

                        <div>
                            <div class="flex justify-between items-center mb-1">
                                <span class="text-sm font-medium text-gray-500">Remaining</span>
                                <span class="text-sm font-bold {{ $program->remaining_budget < 0 ? 'text-red-600' : 'text-green-600' }}">
                                    ₱{{ number_format($program->remaining_budget ?? $program->total_budget, 2) }}
                                </span>
                            </div>
                        </div>

                        <!-- Budget Progress Bar -->
                        <div class="mt-4">
                            <div class="flex justify-between items-center mb-1">
                                <span class="text-xs text-gray-500">Budget Utilization</span>
                                <span class="text-xs {{ $program->is_over_budget ? 'text-red-600' : ($program->has_budget_warning ? 'text-yellow-600' : 'text-gray-500') }}">
                                    {{ $program->budget_utilization }}%
                                </span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                @php
                                    $utilization = min($program->budget_utilization, 100);
                                    $barColor = $program->is_over_budget ? 'bg-red-600' : ($program->has_budget_warning ? 'bg-yellow-500' : 'bg-blue-600');
                                @endphp
                                <div class="{{ $barColor }} h-2 rounded-full" style="width: {{ $utilization }}%"></div>
                            </div>
                            
                            @if($program->is_over_budget)
                                <p class="text-xs text-red-600 mt-1">⚠️ This program has exceeded its total budget allocation.</p>
                            @elseif($program->has_budget_warning)
                                <p class="text-xs text-yellow-600 mt-1">⚠️ This program is approaching its budget limit.</p>
                            @endif
                        </div>
                    </div>
                </div>
                @endif

                <!-- Quick Actions -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
                    
                    <div class="space-y-3">
                        @can('beneficiaries.view')
                        <a href="{{ route('beneficiaries.index', ['program_id' => $program->id]) }}" 
                           class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 rounded-md transition-colors">
                            <i class="fas fa-users mr-2 text-gray-400"></i>View Beneficiaries
                        </a>
                        @endcan

                        @can('distributions.view')
                        <a href="{{ route('distributions.index', ['program_id' => $program->id]) }}" 
                           class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 rounded-md transition-colors">
                            <i class="fas fa-clipboard-list mr-2 text-gray-400"></i>View Distributions
                        </a>
                        @endcan

                        @can('programs.view')
                        <a href="{{ route('programs.analytics', $program) }}" 
                           class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 rounded-md transition-colors">
                            <i class="fas fa-chart-bar mr-2 text-gray-400"></i>View Analytics
                        </a>
                        @endcan

                        @can('programs.create')
                        <a href="{{ route('programs.duplicate', $program) }}" 
                           class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 rounded-md transition-colors">
                            <i class="fas fa-copy mr-2 text-gray-400"></i>Duplicate Program
                        </a>
                        @endcan
                    </div>
                </div>

                <!-- Program Timeline -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Timeline</h3>
                    
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-500">Created</span>
                            <span class="text-gray-900">{{ $program->created_at->format('M j, Y') }}</span>
                        </div>
                        
                        @if($program->creator)
                        <div class="flex justify-between">
                            <span class="text-gray-500">Created by</span>
                            <span class="text-gray-900">{{ $program->creator->name }}</span>
                        </div>
                        @endif

                        @if($program->updated_at->ne($program->created_at))
                        <div class="flex justify-between">
                            <span class="text-gray-500">Last updated</span>
                            <span class="text-gray-900">{{ $program->updated_at->format('M j, Y') }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Beneficiaries -->
        @if($program->beneficiaries->count() > 0)
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-gray-900">Recent Beneficiaries</h3>
                @can('beneficiaries.view')
                <a href="{{ route('beneficiaries.index', ['program_id' => $program->id]) }}" 
                   class="text-blue-600 hover:text-blue-800 font-medium">View All</a>
                @endcan
            </div>
            
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Beneficiary
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Status
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Registered
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Benefit Amount
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($program->beneficiaries->take(5) as $beneficiary)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">
                                    {{ $beneficiary->inhabitant->first_name }} {{ $beneficiary->inhabitant->last_name }}
                                </div>
                                <div class="text-sm text-gray-500">{{ $beneficiary->barangay->name }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $beneficiary->status_color === 'green' ? 'bg-green-100 text-green-800' : ($beneficiary->status_color === 'yellow' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                    {{ $beneficiary->status_display }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $beneficiary->registered_date->format('M j, Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                @if($beneficiary->calculated_benefit_amount)
                                ₱{{ number_format($beneficiary->calculated_benefit_amount, 2) }}
                                @else
                                <span class="text-gray-400">Not calculated</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif
    </div>
</x-app-with-sidebar>
