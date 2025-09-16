<x-app-with-sidebar>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-gray-900">Benefit Programs</h1>
    </x-slot>

    <!-- Header Actions -->
    <div class="flex justify-end mb-6">
        @can('programs.create')
        <div class="flex gap-2">
            <a href="{{ route('programs.create') }}" 
               class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                <i class="fas fa-plus mr-2"></i>Create Program
            </a>
        </div>
        @endcan
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 mb-6">
        <form method="GET" action="{{ route('programs.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                <input type="text" name="search" id="search" value="{{ request('search') }}"
                       placeholder="Program name, code..."
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            
            <div>
                <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select name="status" id="status" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">All Statuses</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="suspended" {{ request('status') === 'suspended' ? 'selected' : '' }}>Suspended</option>
                </select>
            </div>
            
            <div>
                <label for="type" class="block text-sm font-medium text-gray-700 mb-1">Type</label>
                <select name="type" id="type" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">All Types</option>
                    <option value="cash_assistance" {{ request('type') === 'cash_assistance' ? 'selected' : '' }}>Cash Assistance</option>
                    <option value="food_assistance" {{ request('type') === 'food_assistance' ? 'selected' : '' }}>Food Assistance</option>
                    <option value="medical_assistance" {{ request('type') === 'medical_assistance' ? 'selected' : '' }}>Medical Assistance</option>
                    <option value="educational_assistance" {{ request('type') === 'educational_assistance' ? 'selected' : '' }}>Educational Assistance</option>
                    <option value="senior_citizen" {{ request('type') === 'senior_citizen' ? 'selected' : '' }}>Senior Citizen</option>
                    <option value="pwd_assistance" {{ request('type') === 'pwd_assistance' ? 'selected' : '' }}>PWD Assistance</option>
                </select>
            </div>
            
            <div class="flex items-end gap-2">
                <button type="submit" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-md transition-colors">
                    <i class="fas fa-search mr-2"></i>Filter
                </button>
                <a href="{{ route('programs.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-4 py-2 rounded-md transition-colors">
                    Clear
                </a>
            </div>
        </form>
    </div>

    <!-- Programs List -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        @if($programs->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Program
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Type
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Status
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Beneficiaries
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Budget
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($programs as $program)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">
                                            <a href="{{ route('programs.show', $program) }}" class="hover:text-blue-600">
                                                {{ $program->name }}
                                            </a>
                                        </div>
                                        @if($program->program_code)
                                        <div class="text-sm text-gray-500">{{ $program->program_code }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    {{ $program->type_display }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                    @if($program->status === 'active') bg-green-100 text-green-800
                                    @elseif($program->status === 'inactive') bg-gray-100 text-gray-800
                                    @elseif($program->status === 'completed') bg-blue-100 text-blue-800
                                    @else bg-red-100 text-red-800 @endif">
                                    {{ ucfirst($program->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $program->beneficiary_count }}
                                @if($program->max_beneficiaries)
                                    / {{ number_format($program->max_beneficiaries) }}
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                @if($program->total_budget)
                                    ₱{{ number_format($program->total_budget, 2) }}
                                    <div class="text-xs text-gray-500">
                                        {{ $program->budget_utilization }}% used
                                    </div>
                                @else
                                    <span class="text-gray-400">No budget set</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex items-center space-x-2">
                                    <a href="{{ route('programs.show', $program) }}" 
                                       class="text-blue-600 hover:text-blue-900">View</a>
                                    
                                    @can('programs.edit')
                                    <a href="{{ route('programs.edit', $program) }}" 
                                       class="text-indigo-600 hover:text-indigo-900">Edit</a>
                                    @endcan
                                    
                                    @can('beneficiaries.view')
                                    <a href="{{ route('beneficiaries.index', ['program_id' => $program->id]) }}" 
                                       class="text-green-600 hover:text-green-900">Beneficiaries</a>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
                {{ $programs->appends(request()->query())->links() }}
            </div>
        @else
            <div class="text-center py-12">
                <i class="fas fa-clipboard-list text-4xl text-gray-400 mb-4"></i>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No programs found</h3>
                <p class="text-gray-500 mb-4">
                    @if(request()->hasAny(['search', 'status', 'type']))
                        Try adjusting your filters or 
                        <a href="{{ route('programs.index') }}" class="text-blue-600 hover:text-blue-800">clear all filters</a>.
                    @else
                        Get started by creating your first benefit program.
                    @endif
                </p>
                @can('programs.create')
                <a href="{{ route('programs.create') }}" 
                   class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                    <i class="fas fa-plus mr-2"></i>Create Program
                </a>
                @endcan
            </div>
        @endif
    </div>
</x-app-with-sidebar>
