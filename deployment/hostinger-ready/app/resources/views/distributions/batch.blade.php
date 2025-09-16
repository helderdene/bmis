<x-app-with-sidebar>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Batch Distribution: ') . $batchId }}
            </h2>
            <div class="flex space-x-2">
                @can('distributions.export')
                    <a href="{{ route('distributions.export', ['batch' => $batchId]) }}" 
                       class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                        Export Batch
                    </a>
                @endcan
                <a href="{{ route('distributions.index') }}" 
                   class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Back to All Distributions
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Batch Statistics -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <svg class="h-6 w-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Total Distributions</dt>
                                    <dd class="text-lg font-medium text-gray-900">{{ $stats['total'] }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <svg class="h-6 w-6 text-yellow-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Scheduled</dt>
                                    <dd class="text-lg font-medium text-gray-900">{{ $stats['scheduled'] }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <svg class="h-6 w-6 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Distributed</dt>
                                    <dd class="text-lg font-medium text-gray-900">{{ $stats['distributed'] }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <svg class="h-6 w-6 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Verified</dt>
                                    <dd class="text-lg font-medium text-gray-900">{{ $stats['verified'] }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Progress Bar -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Batch Progress</h3>
                    
                    <div class="w-full bg-gray-200 rounded-full h-4">
                        @php
                            $verifiedPercentage = $stats['total'] > 0 ? ($stats['verified'] / $stats['total']) * 100 : 0;
                            $distributedPercentage = $stats['total'] > 0 ? ($stats['distributed'] / $stats['total']) * 100 : 0;
                        @endphp
                        <div class="bg-blue-600 h-4 rounded-full relative" style="width: {{ $verifiedPercentage }}%">
                            @if($distributedPercentage > $verifiedPercentage)
                                <div class="bg-yellow-400 h-4 rounded-full absolute top-0 left-0" 
                                     style="width: {{ ($distributedPercentage - $verifiedPercentage) / $verifiedPercentage * 100 }}%"></div>
                            @endif
                        </div>
                    </div>
                    
                    <div class="flex justify-between text-sm text-gray-600 mt-2">
                        <span>{{ round($verifiedPercentage, 1) }}% Verified</span>
                        <span>{{ $stats['verified'] }} of {{ $stats['total'] }} distributions</span>
                    </div>
                </div>
            </div>

            <!-- Batch Actions -->
            @if($stats['scheduled'] > 0)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Batch Actions</h3>
                        
                        <div class="flex flex-wrap gap-3">
                            @can('distributions.mark')
                                <form method="POST" action="{{ route('distributions.mark-batch-distributed', $batchId) }}" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" 
                                            class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded"
                                            onclick="return confirm('Are you sure you want to mark all scheduled distributions in this batch as distributed?')">
                                        Mark All as Distributed ({{ $stats['scheduled'] }})
                                    </button>
                                </form>
                            @endcan
                            
                            @can('distributions.verify')
                                @if($stats['distributed'] > 0)
                                    <form method="POST" action="{{ route('distributions.verify-batch', $batchId) }}" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" 
                                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded"
                                                onclick="return confirm('Are you sure you want to verify all distributed benefits in this batch?')">
                                            Verify All Distributed ({{ $stats['distributed'] }})
                                        </button>
                                    </form>
                                @endif
                            @endcan
                        </div>
                    </div>
                </div>
            @endif

            <!-- Distributions List -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white">
                    @if($distributions->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Beneficiary
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Program
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Scheduled Date
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Amount
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Status
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Actions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($distributions as $distribution)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex items-center">
                                                    <div>
                                                        <div class="text-sm font-medium text-gray-900">
                                                            {{ $distribution->beneficiary->inhabitant->full_name }}
                                                        </div>
                                                        <div class="text-sm text-gray-500">
                                                            ID: {{ $distribution->beneficiary->inhabitant->id_number }}
                                                        </div>
                                                        <div class="text-sm text-gray-500">
                                                            Priority: 
                                                            <span class="px-1 inline-flex text-xs leading-4 font-semibold rounded 
                                                                @if($distribution->beneficiary->priority_level === 'high') bg-red-100 text-red-800
                                                                @elseif($distribution->beneficiary->priority_level === 'medium') bg-yellow-100 text-yellow-800
                                                                @else bg-green-100 text-green-800 @endif">
                                                                {{ ucfirst($distribution->beneficiary->priority_level) }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-900">{{ $distribution->beneficiary->program->name }}</div>
                                                <div class="text-sm text-gray-500">{{ $distribution->beneficiary->program->type }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $distribution->scheduled_date->format('M d, Y') }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                @if($distribution->amount)
                                                    ₱{{ number_format($distribution->amount, 2) }}
                                                @else
                                                    <span class="text-gray-400">No amount</span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                    @if($distribution->status === 'verified') bg-green-100 text-green-800
                                                    @elseif($distribution->status === 'distributed') bg-yellow-100 text-yellow-800
                                                    @else bg-gray-100 text-gray-800 @endif">
                                                    {{ ucfirst($distribution->status) }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                <div class="flex space-x-2">
                                                    @can('distributions.view')
                                                        <a href="{{ route('distributions.show', $distribution) }}" 
                                                           class="text-indigo-600 hover:text-indigo-900">View</a>
                                                    @endcan
                                                    
                                                    @can('distributions.mark')
                                                        @if($distribution->status === 'scheduled')
                                                            <form method="POST" action="{{ route('distributions.mark-distributed', $distribution) }}" class="inline">
                                                                @csrf
                                                                @method('PATCH')
                                                                <button type="submit" class="text-green-600 hover:text-green-900"
                                                                        onclick="return confirm('Mark as distributed?')">
                                                                    Distribute
                                                                </button>
                                                            </form>
                                                        @endif
                                                    @endcan

                                                    @can('distributions.verify')
                                                        @if($distribution->status === 'distributed')
                                                            <form method="POST" action="{{ route('distributions.verify', $distribution) }}" class="inline">
                                                                @csrf
                                                                @method('PATCH')
                                                                <button type="submit" class="text-blue-600 hover:text-blue-900"
                                                                        onclick="return confirm('Verify this distribution?')">
                                                                    Verify
                                                                </button>
                                                            </form>
                                                        @endif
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
                            {{ $distributions->appends(request()->query())->links() }}
                        </div>
                    @else
                        <div class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v8a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">No distributions found in this batch</h3>
                            <p class="mt-1 text-sm text-gray-500">This batch appears to be empty or the batch ID doesn't exist.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-with-sidebar>
