<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'BMIS') }} - Barangay Management Information System</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <!-- Government Background with Manila-inspired gradient -->
        <div class="min-h-screen bmis-gradient-primary flex flex-col justify-center items-center p-4">
            <!-- Background Pattern -->
            <div class="absolute inset-0 opacity-10">
                <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width=\"60\" height=\"60\" viewBox=\"0 0 60 60\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cg fill=\"none\" fill-rule=\"evenodd\"%3E%3Cg fill=\"%23ffffff\" fill-opacity=\"0.1\"%3E%3Cpath d=\"M30 30c0-16.569 13.431-30 30-30v60c-16.569 0-30-13.431-30-30z\"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
            </div>

            <!-- Manila Government Header -->
            <div class="text-center mb-8 relative z-10">
                <div class="manila-logo-sm mx-auto mb-4 w-20 h-20">
                    <img src="{{ asset('images/Barangay.svg') }}" alt="Barangay Logo" class="w-full h-full object-contain">
                </div>
                <div class="text-white text-center">
                    <h1 class="text-3xl md:text-4xl font-bold mb-2">Barangay Management Information System</h1>
                    <p class="text-blue-100 text-lg">Manila City Government</p>
                    <div class="mt-2 flex items-center justify-center space-x-2">
                        <div class="w-2 h-2 bg-gov-accent-400 rounded-full"></div>
                        <span class="text-sm text-blue-200">Inhabitant Profiling Module</span>
                        <div class="w-2 h-2 bg-gov-accent-400 rounded-full"></div>
                    </div>
                </div>
            </div>

            <!-- Login Card -->
            <div class="bmis-card w-full max-w-md relative z-10">
                <div class="bmis-card-header">
                    <h2 class="bmis-card-title text-center">
                        <svg class="w-6 h-6 text-gov-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        System Login
                    </h2>
                    <p class="bmis-card-subtitle">Enter your credentials to access the system</p>
                </div>
                <div class="bmis-card-body">
                    {{ $slot }}
                </div>
                <div class="bmis-card-footer">
                    <div class="text-center">
                        <p class="text-xs text-gray-500">
                            © {{ date('Y') }} Manila City Government. All rights reserved.
                        </p>
                        <p class="text-xs text-gray-400 mt-1">
                            Secure government portal - For authorized personnel only
                        </p>
                    </div>
                </div>
            </div>

            <!-- Government Footer -->
            <div class="mt-8 text-center text-blue-200 text-sm relative z-10">
                <div class="flex items-center justify-center space-x-1 mb-2">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                    </svg>
                    <span>Secured by SSL encryption</span>
                </div>
                <p class="text-xs opacity-75">
                    For technical support, contact your system administrator
                </p>
            </div>
        </div>
    </body>
</html>
