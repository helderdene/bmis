<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-gray-50">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'BMIS') }} - @yield('title', 'Dashboard')</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Leaflet CSS for interactive maps -->
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
              integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
              crossorigin=""/>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <!-- Alpine.js for interactive components -->
        <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    </head>
    <body class="h-full font-sans antialiased">
        <div class="min-h-full">
            <!-- Sidebar Navigation -->
            <x-sidebar-navigation :user="auth()->user()" />

            <!-- Main content area -->
            <div class="lg:pl-64 flex flex-col flex-1">
                <!-- Top bar for all screens (Fixed: was hidden lg:block) -->
                <div class="block sticky top-0 z-10 bg-white shadow-lg border-b border-gray-100 dashboard-header">
                    <div class="px-4 sm:px-6 lg:px-8">
                        <div class="flex justify-between h-16">
                            <div class="flex items-center">
                                @isset($header)
                                    {{ $header }}
                                @else
                                    <h1 class="text-lg font-semibold text-gray-900">
                                        @yield('title', 'Dashboard')
                                    </h1>
                                @endisset
                            </div>
                            
                            <!-- Top right area for search, notifications, etc -->
                            <div class="flex items-center space-x-4">
                                <!-- Global Search -->
                                <div class="hidden md:block w-80">
                                    <x-global-search placeholder="Search residents, households..." />
                                </div>
                                
                                <!-- User role badge -->
                                @if(auth()->user()->roles->isNotEmpty())
                                    <span class="gov-badge-primary">
                                        {{ auth()->user()->roles->first()->name }}
                                    </span>
                                @endif
                                
                                <!-- Notifications button -->
                                <button class="p-2 text-gray-400 hover:text-gov-primary-600 hover:bg-gov-primary-50 rounded-lg transition-all duration-200">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                              d="M15 17h5l-3.828-3.828a7.965 7.965 0 01-.172-6.344 8 8 0 00-11-11 8 8 0 006.344.172L15 17z" />
                                    </svg>
                                </button>
                                
                                <!-- Mobile search button -->
                                <button class="md:hidden p-2 text-gray-400 hover:text-gov-primary-600 hover:bg-gov-primary-50 rounded-lg transition-all duration-200" onclick="toggleMobileSearch()">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main content -->
                <main class="flex-1">
                    @if(session('success'))
                        <div class="mx-4 mt-4 sm:mx-6 lg:mx-8">
                            <div class="gov-alert-success">
                                <div class="flex">
                                    <div class="flex-shrink-0">
                                        <svg class="h-5 w-5 text-success-500" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-medium">{{ session('success') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="mx-4 mt-4 sm:mx-6 lg:mx-8">
                            <div class="gov-alert-danger">
                                <div class="flex">
                                    <div class="flex-shrink-0">
                                        <svg class="h-5 w-5 text-danger-500" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-medium">{{ session('error') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="py-6">
                        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                            {{ $slot }}
                        </div>
                    </div>
                </main>
            </div>
        </div>

        @stack('scripts')
    </body>
</html>
