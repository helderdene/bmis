@props(['user'])

<div class="flex lg:flex w-64 lg:w-64 flex-col fixed inset-y-0 z-50"  style="background: linear-gradient(180deg, #003366 0%, #0038A8 100%);">
    {{-- Fixed: Now visible on all screens, was hidden lg:flex --}}
    <!-- Sidebar component -->
    <div class="flex-1 flex flex-col min-h-0 gov-sidebar">
        <!-- Logo and system name -->
        <div class="flex items-center h-16 flex-shrink-0 px-4 manila-header-gradient">
            <div class="flex items-center space-x-3">
                <div class="manila-logo-sm">
                    <img src="{{ asset('images/Barangay.svg') }}" alt="Barangay Logo" class="w-full h-full object-contain">
                </div>
                <div class="flex flex-col">
                    <span class="text-white font-bold text-sm">BMIS</span>
                    <span class="text-gov-accent-300 text-xs">Manila City</span>
                </div>
            </div>
        </div>

        <!-- User info section -->
        <div class="px-4 py-4 bg-black bg-opacity-20 border-b border-white border-opacity-10">
            <div class="flex items-center space-x-3">
                <div class="w-12 h-12 bg-gradient-to-br from-gov-accent-400 to-gov-accent-600 rounded-full flex items-center justify-center shadow-lg">
                    <span class="text-gov-primary-800 font-bold text-base">
                        {{ strtoupper(substr($user->display_name, 0, 2)) }}
                    </span>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-white truncate">
                        {{ $user->display_name }}
                    </p>
                    <p class="text-xs text-gov-accent-200 truncate font-medium">
                        @if($user->barangay)
                            📍 {{ $user->barangay->name }}
                        @else
                            {{ $user->position ?? 'System User' }}
                        @endif
                    </p>
                    @if($user->roles->isNotEmpty())
                        <p class="text-xs text-white bg-white bg-opacity-20 px-2 py-0.5 rounded-full mt-1 inline-block">
                            {{ $user->roles->first()->name }}
                        </p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 px-2 py-4 space-y-1 overflow-y-auto" x-data="{ 
            activeDropdown: '{{ request()->routeIs('inhabitants.*') ? 'inhabitants' : (request()->routeIs('programs.*', 'beneficiaries.*', 'distributions.*') ? 'programs' : (request()->routeIs('households.*') ? 'households' : (request()->routeIs('reports.*') ? 'reports' : ''))) }}',
            toggleDropdown(dropdown) {
                this.activeDropdown = this.activeDropdown === dropdown ? '' : dropdown;
            }
        }">
            <!-- Dashboard -->
            <a href="{{ route('dashboard') }}" 
               class="sidebar-nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                          d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                          d="m8 5 4-4 4 4" />
                </svg>
                Dashboard
            </a>

            @can('inhabitants.view')
            <!-- Inhabitants Module -->
            <div>
                <button @click="toggleDropdown('inhabitants')" 
                        class="sidebar-nav-item w-full text-left {{ request()->routeIs('inhabitants.*') ? 'active' : '' }}">
                    <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                              d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    <span class="flex-1">Inhabitants</span>
                    <svg class="ml-auto h-4 w-4 transform transition-transform duration-200" 
                         :class="{ 'rotate-180': activeDropdown === 'inhabitants' }" 
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                
                <div x-show="activeDropdown === 'inhabitants'" 
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 transform -translate-y-2"
                     x-transition:enter-end="opacity-100 transform translate-y-0"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100 transform translate-y-0"
                     x-transition:leave-end="opacity-0 transform -translate-y-2"
                     class="mt-1 space-y-1">
                    
                    <!-- View All Inhabitants -->
                    <a href="{{ route('inhabitants.index') }}" 
                       class="sidebar-nav-item ml-6 text-sm {{ request()->routeIs('inhabitants.index') ? 'active' : '' }}">
                        <svg class="mr-3 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                        </svg>
                        View All
                    </a>
                    
                    @can('inhabitants.create')
                    <!-- Register New Inhabitant -->
                    <a href="{{ route('inhabitants.create') }}" 
                       class="sidebar-nav-item ml-6 text-sm {{ request()->routeIs('inhabitants.create') ? 'active' : '' }}">
                        <svg class="mr-3 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                        Register New
                    </a>
                    @endcan
                    
                    @can('inhabitants.export')
                    <!-- Export/Reports -->
                    <a href="{{ route('inhabitants.export') }}" 
                       class="sidebar-nav-item ml-6 text-sm {{ request()->routeIs('inhabitants.export') ? 'active' : '' }}">
                        <svg class="mr-3 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Export Data
                    </a>
                    @endcan

                    @can('inhabitants.import')
                    <!-- Import Data -->
                    <a href="{{ route('imports.index') }}" 
                       class="sidebar-nav-item ml-6 text-sm {{ request()->routeIs('imports.*') ? 'active' : '' }}">
                        <svg class="mr-3 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10" />
                        </svg>
                        Import Data
                    </a>
                    @endcan
                    
                    @can('inhabitants.delete')
                    <!-- Trashed Records (Admin only) -->
                    <a href="{{ route('inhabitants.trashed') }}" 
                       class="sidebar-nav-item ml-6 text-sm {{ request()->routeIs('inhabitants.trashed') ? 'active' : '' }}">
                        <svg class="mr-3 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                        Archived
                    </a>
                    @endcan
                </div>
            </div>
            @endcan

            @can('programs.view')
            <!-- Programs/Benefits Module -->
            <div>
                <button @click="toggleDropdown('programs')" 
                        class="sidebar-nav-item w-full text-left {{ request()->routeIs('programs.*', 'beneficiaries.*', 'distributions.*') ? 'active' : '' }}">
                    <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                              d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2m8 0V6a2 2 0 012 2v6M8 6V4a2 2 0 012-2h4a2 2 0 012 2v2m-8 0V6a2 2 0 00-2 2v6.036c0 .033 0 .084 0 .055l.07 10.933a2 2 0 002 2h12a2 2 0 002-2l.07-10.933c0-.029 0 .022 0-.055V8a2 2 0 00-2-2z" />
                    </svg>
                    <span class="flex-1">Programs & Benefits</span>
                    <svg class="ml-auto h-4 w-4 transform transition-transform duration-200" 
                         :class="{ 'rotate-180': activeDropdown === 'programs' }" 
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                
                <div x-show="activeDropdown === 'programs'" 
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 transform -translate-y-2"
                     x-transition:enter-end="opacity-100 transform translate-y-0"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100 transform translate-y-0"
                     x-transition:leave-end="opacity-0 transform -translate-y-2"
                     class="mt-1 space-y-1">
                    
                    <!-- View All Programs -->
                    <a href="{{ route('programs.index') }}" 
                       class="sidebar-nav-item ml-6 text-sm {{ request()->routeIs('programs.index') ? 'active' : '' }}">
                        <svg class="mr-3 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                        </svg>
                        View Programs
                    </a>
                    
                    @can('programs.create')
                    <!-- Create New Program -->
                    <a href="{{ route('programs.create') }}" 
                       class="sidebar-nav-item ml-6 text-sm {{ request()->routeIs('programs.create') ? 'active' : '' }}">
                        <svg class="mr-3 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                        Create Program
                    </a>
                    @endcan
                    
                    @can('beneficiaries.view')
                    <!-- Beneficiaries -->
                    <a href="{{ route('beneficiaries.index') }}" 
                       class="sidebar-nav-item ml-6 text-sm {{ request()->routeIs('beneficiaries.*') ? 'active' : '' }}">
                        <svg class="mr-3 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        Beneficiaries
                    </a>
                    @endcan
                    
                    @can('beneficiaries.register')
                    <!-- Register Beneficiary -->
                    <a href="{{ route('beneficiaries.create') }}" 
                       class="sidebar-nav-item ml-6 text-sm {{ request()->routeIs('beneficiaries.create') ? 'active' : '' }}">
                        <svg class="mr-3 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                        </svg>
                        Register Beneficiary
                    </a>
                    @endcan
                    
                    @can('distributions.view')
                    <!-- Distribution Management -->
                    <a href="{{ route('distributions.index') }}" 
                       class="sidebar-nav-item ml-6 text-sm {{ request()->routeIs('distributions.*') ? 'active' : '' }}">
                        <svg class="mr-3 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                        </svg>
                        Distributions
                    </a>
                    @endcan
                    
                    @can('distributions.create')
                    <!-- Create Distribution -->
                    <a href="{{ route('distributions.create') }}" 
                       class="sidebar-nav-item ml-6 text-sm {{ request()->routeIs('distributions.create') ? 'active' : '' }}">
                        <svg class="mr-3 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Schedule Distribution
                    </a>
                    @endcan
                    
                    @can('beneficiaries.export')
                    <!-- Reports & Export -->
                    <a href="{{ route('beneficiaries.export') }}" 
                       class="sidebar-nav-item ml-6 text-sm {{ request()->routeIs('*.export') ? 'active' : '' }}">
                        <svg class="mr-3 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Export Reports
                    </a>
                    @endcan
                </div>
            </div>
            @endcan

            @can('households.view')
            <!-- Households Module -->
            <div>
                <button @click="toggleDropdown('households')" 
                        class="sidebar-nav-item w-full text-left {{ request()->routeIs('households.*') ? 'active' : '' }}">
                    <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                              d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    <span class="flex-1">Households</span>
                    <svg class="ml-auto h-4 w-4 transform transition-transform duration-200" 
                         :class="{ 'rotate-180': activeDropdown === 'households' }" 
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                
                <div x-show="activeDropdown === 'households'" 
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 transform -translate-y-2"
                     x-transition:enter-end="opacity-100 transform translate-y-0"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100 transform translate-y-0"
                     x-transition:leave-end="opacity-0 transform -translate-y-2"
                     class="mt-1 space-y-1">
                    
                    <!-- View All Households -->
                    <a href="{{ route('households.index') }}" 
                       class="sidebar-nav-item ml-6 text-sm {{ request()->routeIs('households.index') ? 'active' : '' }}">
                        <svg class="mr-3 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                        </svg>
                        View All
                    </a>
                    
                    @can('households.create')
                    <!-- Create New Household -->
                    <a href="{{ route('households.create') }}" 
                       class="sidebar-nav-item ml-6 text-sm {{ request()->routeIs('households.create') ? 'active' : '' }}">
                        <svg class="mr-3 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                        Create New
                    </a>
                    @endcan
                    
                </div>
            </div>
            @endcan


            @can('users.view')
            <!-- Divider -->
            <div class="border-t border-white border-opacity-20 my-3"></div>
            
            <!-- User Management -->
            <a href="#" class="sidebar-nav-item">
                <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                          d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z" />
                </svg>
                User Management
            </a>
            @endcan

            @can('system.settings')
            <!-- System Settings -->
            <a href="#" class="sidebar-nav-item">
                <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                          d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                          d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                System Settings
            </a>
            @endcan

            @can('reports.view')
            <!-- Reports Module -->
            <div>
                <button @click="toggleDropdown('reports')" 
                        class="sidebar-nav-item w-full text-left {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                    <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                              d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span class="flex-1">Reports</span>
                    <svg class="ml-auto h-4 w-4 transform transition-transform duration-200" 
                         :class="{ 'rotate-180': activeDropdown === 'reports' }" 
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                
                <div x-show="activeDropdown === 'reports'" 
                     x-transition:enter="transition ease-out duration-100"
                     x-transition:enter-start="transform opacity-0 scale-95"
                     x-transition:enter-end="transform opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-75"
                     x-transition:leave-start="transform opacity-100 scale-100"
                     x-transition:leave-end="transform opacity-0 scale-95"
                     class="mt-1 space-y-1">
                    
                    <a href="{{ route('reports.index') }}" 
                       class="sidebar-nav-item ml-6 text-sm {{ request()->routeIs('reports.index') ? 'active' : '' }}">
                        <svg class="mr-3 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8 5 4-4 4 4" />
                        </svg>
                        Report Dashboard
                    </a>

                    <a href="{{ route('reports.population-summary') }}" 
                       class="sidebar-nav-item ml-6 text-sm {{ request()->routeIs('reports.population-summary') ? 'active' : '' }}">
                        <svg class="mr-3 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        Population Summary
                    </a>

                        <a href="{{ route('reports.household-distribution') }}"
                           class="sidebar-nav-item ml-6 text-sm {{ request()->routeIs('reports.household-distribution') ? 'active' : '' }}">
                            <svg class="mr-3 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            Household Distribution
                        </a>

                        <a href="{{ route('reports.custom.builder') }}"
                           class="sidebar-nav-item ml-6 text-sm {{ request()->routeIs('reports.custom.*') ? 'active' : '' }}">
                            <svg class="mr-3 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                            </svg>
                            Custom Report Builder
                        </a>

                    <a href="#" class="sidebar-nav-item ml-6 text-sm opacity-50 cursor-not-allowed">
                        <svg class="mr-3 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                        </svg>
                        Special Categories
                    </a>

                    <a href="#" class="sidebar-nav-item ml-6 text-sm opacity-50 cursor-not-allowed">
                        <svg class="mr-3 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                        Voter Participation
                    </a>
                </div>
            </div>
            @endcan

        </nav>

        <!-- Bottom section with logout -->
        <div class="border-t border-white border-opacity-20 px-2 py-3 bg-black bg-opacity-10">
            <a href="{{ route('profile.edit') }}" class="sidebar-nav-item">
                <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                          d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                Profile
            </a>
            
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full sidebar-nav-item text-left">
                    <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                              d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    Sign out
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Mobile sidebar -->
<div x-data="{ sidebarOpen: false }" class="lg:hidden">
    <!-- Mobile menu button -->
    <div class="flex items-center justify-between h-16 px-4 manila-header-gradient">
        <div class="flex items-center space-x-3">
            <div class="manila-logo-sm">
                <img src="{{ asset('images/Barangay.svg') }}" alt="Barangay Logo" class="w-full h-full object-contain">
            </div>
            <div class="flex flex-col">
                <span class="text-white font-bold text-sm">BMIS</span>
                <span class="text-gov-accent-300 text-xs">Manila City</span>
            </div>
        </div>
        
        <button @click="sidebarOpen = !sidebarOpen" 
                class="text-white hover:text-gov-accent-500 transition-colors duration-150">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>
    </div>

    <!-- Mobile sidebar overlay -->
    <div x-show="sidebarOpen" 
         x-transition:enter="transition-opacity ease-linear duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-linear duration-300"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-40 lg:hidden">
        
        <div class="fixed inset-0 bg-gray-600 bg-opacity-75" @click="sidebarOpen = false"></div>
        
        <!-- Mobile sidebar -->
        <div x-show="sidebarOpen"
             x-transition:enter="transition ease-in-out duration-300 transform"
             x-transition:enter-start="-translate-x-full"
             x-transition:enter-end="translate-x-0"
             x-transition:leave="transition ease-in-out duration-300 transform"
             x-transition:leave-start="translate-x-0"
             x-transition:leave-end="-translate-x-full"
             class="relative flex-1 flex flex-col max-w-xs w-full bg-gov-primary-700">
            
            <!-- Close button -->
            <div class="absolute top-0 right-0 -mr-12 pt-2">
                <button @click="sidebarOpen = false" 
                        class="ml-1 flex items-center justify-center h-10 w-10 rounded-full focus:outline-none focus:ring-2 focus:ring-inset focus:ring-white">
                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Same navigation content as desktop but mobile optimized -->
            <div class="flex-1 h-0 pt-5 pb-4 overflow-y-auto">
                <!-- User info section -->
                <div class="px-4 pb-4">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-gov-accent-500 rounded-full flex items-center justify-center">
                            <span class="text-gov-primary-800 font-semibold text-sm">
                                {{ strtoupper(substr($user->display_name, 0, 2)) }}
                            </span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-white truncate">
                                {{ $user->display_name }}
                            </p>
                            <p class="text-xs text-gov-primary-200 truncate">
                                @if($user->barangay)
                                    {{ $user->barangay->name }}
                                @else
                                    {{ $user->position ?? 'System User' }}
                                @endif
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Navigation items (same as desktop) -->
                <nav class="px-2 space-y-1">
                    <!-- Same navigation links as desktop version -->
                </nav>
            </div>
        </div>
    </div>
</div>
