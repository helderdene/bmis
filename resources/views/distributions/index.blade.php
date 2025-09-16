<x-app-with-sidebar>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Benefit Distributions') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Schedule Distribution Button -->
            @can('distributions.create')
                <div class="flex justify-end mb-6">
                    <a href="{{ route('distributions.create') }}" 
                       class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded inline-flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        Schedule Distribution
                    </a>
                </div>
            @endcan

            <!-- Filter Section -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Filter Distributions</h3>
                    
                    <form method="GET" action="{{ route('distributions.index') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4">
                        <!-- Search -->
                        <div>
                            <label for="search" class="block text-sm font-medium text-gray-700">Search</label>
                            <input type="text" name="search" id="search" value="{{ request('search') }}" 
                                   placeholder="Batch ID, notes..." 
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
                                <option value="scheduled" {{ request('status') == 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                                <option value="distributed" {{ request('status') == 'distributed' ? 'selected' : '' }}>Distributed</option>
                                <option value="verified" {{ request('status') == 'verified' ? 'selected' : '' }}>Verified</option>
                            </select>
                        </div>

                        <!-- Batch Filter -->
                        <div>
                            <label for="batch" class="block text-sm font-medium text-gray-700">Batch</label>
                            <select name="batch" id="batch" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">All Batches</option>
                                @foreach($batches as $batch)
                                    <option value="{{ $batch }}" {{ request('batch') == $batch ? 'selected' : '' }}>
                                        Batch {{ $batch }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Actions -->
                        <div class="flex items-end space-x-2">
                            <button type="submit" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                Filter
                            </button>
                            <a href="{{ route('distributions.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                                Clear
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Distributions Table -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white">
                    @if($distributions->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 table-fixed">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="w-32 px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Batch ID
                                        </th>
                                        <th class="w-48 px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Beneficiary
                                        </th>
                                        <th class="w-44 px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Program
                                        </th>
                                        <th class="w-28 px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Scheduled
                                        </th>
                                        <th class="w-24 px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Status
                                        </th>
                                        <th class="w-24 px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Amount
                                        </th>
                                        <th class="w-40 px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Actions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($distributions as $distribution)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-4 text-sm font-medium text-gray-900 truncate">
                                                <span class="block truncate" title="{{ $distribution->distribution_batch ?? 'N/A' }}">
                                                    {{ $distribution->distribution_batch ?? 'N/A' }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-4">
                                                <div class="text-sm font-medium text-gray-900 truncate" title="{{ $distribution->inhabitant?->full_name ?? 'N/A' }}">
                                                    {{ $distribution->inhabitant?->full_name ?? 'N/A' }}
                                                </div>
                                                <div class="text-xs text-gray-500 truncate" title="ID: {{ $distribution->inhabitant?->id_number ?? 'N/A' }}">
                                                    ID: {{ $distribution->inhabitant?->id_number ?? 'N/A' }}
                                                </div>
                                            </td>
                                            <td class="px-4 py-4">
                                                <div class="text-sm text-gray-900 truncate" title="{{ $distribution->program?->name ?? 'N/A' }}">{{ $distribution->program?->name ?? 'N/A' }}</div>
                                                <div class="text-xs text-gray-500 truncate" title="{{ $distribution->program?->type ?? 'N/A' }}">{{ $distribution->program?->type ?? 'N/A' }}</div>
                                            </td>
                                            <td class="px-4 py-4 text-xs text-gray-500">
                                                {{ $distribution->scheduled_date?->format('M d, Y') ?? 'N/A' }}
                                            </td>
                                            <td class="px-4 py-4">
                                                <span class="px-2 inline-flex text-xs leading-4 font-semibold rounded-full 
                                                    @if($distribution->status === 'completed') bg-green-100 text-green-800
                                                    @elseif($distribution->status === 'verified') bg-green-100 text-green-800
                                                    @elseif($distribution->status === 'received') bg-orange-100 text-orange-800
                                                    @elseif($distribution->status === 'distributed') bg-yellow-100 text-yellow-800
                                                    @elseif($distribution->status === 'cancelled') bg-red-100 text-red-800
                                                    @elseif($distribution->status === 'scheduled') bg-blue-100 text-blue-800
                                                    @else bg-gray-100 text-gray-800 @endif">
                                                    {{ ucfirst($distribution->status) }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-4 text-xs text-gray-900">
                                                @if($distribution->distributed_amount)
                                                    ₱{{ number_format($distribution->distributed_amount, 2) }}
                                                @else
                                                    <span class="text-gray-400">No amount</span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-4 text-xs font-medium">
                                                <div class="flex flex-wrap gap-1">
                                                    @can('distributions.view')
                                                        <a href="{{ route('distributions.show', $distribution) }}" 
                                                           class="text-indigo-600 hover:text-indigo-900 text-xs">View</a>
                                                    @endcan

                                                    @can('distributions.mark_distributed')
                                                        @if($distribution->status === 'scheduled')
                                                            <form method="POST" action="{{ route('distributions.mark-distributed', $distribution) }}" class="inline">
                                                                @csrf
                                                                <button type="submit" class="text-green-600 hover:text-green-900 text-xs"
                                                                        onclick="return confirm('Mark as distributed?')">
                                                                    Mark Distributed
                                                                </button>
                                                            </form>
                                                        @endif
                                                    @endcan

                                                    @can('distributions.mark_received')
                                                        @if($distribution->status === 'distributed')
                                                            <form method="POST" action="{{ route('distributions.mark-received', $distribution) }}" class="inline">
                                                                @csrf
                                                                <button type="submit" class="text-orange-600 hover:text-orange-900 text-xs"
                                                                        onclick="return confirm('Mark as received?')">
                                                                    Mark Received
                                                                </button>
                                                            </form>
                                                        @endif
                                                    @endcan

                                                    @can('distributions.verify')
                                                        @if($distribution->canBeVerified())
                                                            <form method="POST" action="{{ route('distributions.verify', $distribution) }}" class="inline">
                                                                @csrf
                                                                <button type="submit" class="text-blue-600 hover:text-blue-900 text-xs"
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
                            <h3 class="mt-2 text-sm font-medium text-gray-900">No distributions found</h3>
                            <p class="mt-1 text-sm text-gray-500">Get started by scheduling a new distribution.</p>
                            @can('distributions.create')
                                <div class="mt-6">
                                    <a href="{{ route('distributions.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                        Schedule Distribution
                                    </a>
                                </div>
                            @endcan
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-with-sidebar>
