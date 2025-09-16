<x-app-with-sidebar>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
            <div class="flex items-center space-x-3">
                <button id="customize-dashboard" 
                        class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gov-primary-500">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    Customize
                </button>
                <button id="reset-dashboard" 
                        class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gov-primary-500">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                    Reset Layout
                </button>
            </div>
        </div>
    </x-slot>

    <!-- Dashboard Widgets Container -->
    <div id="dashboard-widgets-container" class="space-y-6 grid grid-cols-1 lg:grid-cols-2 gap-6">
        @if(isset($widgets) && $widgets->isNotEmpty())
            @foreach($widgets->sortBy('position') as $widget)
                @if($widget['enabled'] ?? true)
                    <x-widget-container 
                        :widget="$widget" 
                        :data="$widgetData[$widget['id']] ?? []"
                        :position="$widget['position'] ?? 1"
                        :customizable="true" />
                @endif
            @endforeach
        @else
            <!-- Fallback to setup screen if no widgets configured -->
            <div class="col-span-full">
                <!-- Welcome Section -->
                <div class="gov-card dashboard-welcome mb-6">
                    <div class="gov-card-body">
                        <div class="flex items-center space-x-4">
                            <div class="flex-shrink-0">
                                <div class="manila-logo">
                                    <img src="{{ asset('images/Barangay.svg') }}" alt="Barangay Logo" class="w-full h-full object-contain">
                                </div>
                            </div>
                            <div class="flex-1">
                                <h2 class="text-xl font-semibold text-gray-900">
                                    Barangay Management Information System
                                </h2>
                                <p class="text-gray-600 mt-1">
                                    Manila City Government • Inhabitant Profiling Module
                                </p>
                                <div class="mt-3 flex items-center space-x-4 text-sm text-gray-500">
                                    <div class="flex items-center space-x-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                        <span>{{ auth()->user()->position ?? 'System User' }}</span>
                                    </div>
                                    @if(auth()->user()->last_login_at)
                                        <div class="flex items-center space-x-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            <span>Last login: {{ auth()->user()->last_login_at->diffForHumans() }}</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Dashboard Statistics -->
                <div class="mb-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Overview</h3>
                    <x-dashboard-stats :stats="$stats" />
                </div>

                <div class="text-center py-8 bg-gray-50 rounded-lg border-2 border-dashed border-gray-300">
                    <div class="text-gray-500">
                        <svg class="w-12 h-12 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 9a2 2 0 00-2 2v2a2 2 0 002 2m0 0h14m-14 0v2a2 2 0 002 2h3m-5-6v6m5-6v6m5-6v6" />
                        </svg>
                        <p class="text-lg font-medium text-gray-900">Customize Your Dashboard</p>
                        <p class="text-sm text-gray-600 mt-1">Click "Customize" to add widgets and personalize your dashboard</p>
                        <button id="setup-widgets" class="mt-4 inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-gov-primary-600 hover:bg-gov-primary-700">
                            Setup Widgets
                        </button>
                    </div>
                </div>
            </div>
        @endif
    </div>
</x-app-with-sidebar>
