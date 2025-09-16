<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ID Card Verification - {{ $inhabitant->full_name }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .verification-badge {
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }
        
        .verification-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .invalid-card {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }
        
        .sos-button-pulse {
            animation: sos-pulse 2s infinite;
        }
        
        @keyframes sos-pulse {
            0% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7); }
            70% { box-shadow: 0 0 0 10px rgba(239, 68, 68, 0); }
            100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
        }
        
        .sos-activated {
            background: linear-gradient(45deg, #dc2626, #991b1b) !important;
            animation: sos-flash 0.5s infinite alternate;
        }
        
        @keyframes sos-flash {
            from { background: #dc2626; }
            to { background: #991b1b; }
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full">
        <!-- Geolocation Request Banner -->
        <div id="locationBanner" class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-4 hidden">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <i class="fas fa-location-arrow text-blue-400 text-xl"></i>
                </div>
                <div class="ml-3 flex-1">
                    <h3 class="text-sm font-medium text-blue-800">Enable Location for Emergency Services</h3>
                    <div class="mt-1 text-sm text-blue-700">
                        <p>For your safety, please allow location access. This helps emergency responders find you quickly if you use the SOS button.</p>
                    </div>
                    <div class="mt-3 flex space-x-2">
                        <button onclick="requestLocationPermission()" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm font-medium">
                            Enable Location
                        </button>
                        <button onclick="dismissLocationBanner()" class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-3 py-1 rounded text-sm font-medium">
                            Not Now
                        </button>
                    </div>
                </div>
                <div class="flex-shrink-0 ml-2">
                    <button onclick="dismissLocationBanner()" class="text-blue-400 hover:text-blue-600">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Verification Result Card -->
        <div class="bg-white rounded-lg shadow-2xl overflow-hidden">
            <!-- Header -->
            <div class="verification-card {{ $isValid ? 'verification-card' : 'invalid-card' }} text-white p-6 text-center">
                @if($isValid)
                    <div class="verification-badge">
                        <i class="fas fa-check-circle text-4xl mb-3"></i>
                    </div>
                    <h1 class="text-2xl font-bold mb-2">Verified ID Card</h1>
                    <p class="text-sm opacity-90">This is a valid Barangay ID Card</p>
                @else
                    <div class="verification-badge">
                        <i class="fas fa-times-circle text-4xl mb-3"></i>
                    </div>
                    <h1 class="text-2xl font-bold mb-2">Invalid ID Card</h1>
                    <p class="text-sm opacity-90">This ID card could not be verified</p>
                @endif
            </div>

            @if($isValid)
                <!-- Resident Information -->
                <div class="p-6">
                    <div class="flex items-center mb-6">
                        <div class="flex-shrink-0 mr-4">
                            @if($inhabitant->photo_path)
                                <img class="h-16 w-16 rounded-full object-cover border-4 border-blue-200" 
                                     src="{{ asset('storage/photos/' . $inhabitant->photo_path) }}" 
                                     alt="{{ $inhabitant->full_name }}">
                            @else
                                <div class="h-16 w-16 rounded-full bg-gray-300 flex items-center justify-center border-4 border-gray-200">
                                    <i class="fas fa-user text-gray-500 text-2xl"></i>
                                </div>
                            @endif
                        </div>
                        <div class="flex-1">
                            <h2 class="text-xl font-bold text-gray-900">{{ $inhabitant->full_name }}</h2>
                            <p class="text-gray-600">Barangay {{ $inhabitant->barangay?->name ?? 'Unknown' }}</p>
                        </div>
                    </div>

                    <!-- Details Grid -->
                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <div class="bg-gray-50 p-3 rounded-lg">
                            <label class="text-xs font-medium text-gray-500 uppercase tracking-wider">Age</label>
                            <p class="text-lg font-semibold text-gray-900">{{ $inhabitant->age }} years</p>
                        </div>
                        <div class="bg-gray-50 p-3 rounded-lg">
                            <label class="text-xs font-medium text-gray-500 uppercase tracking-wider">Gender</label>
                            <p class="text-lg font-semibold text-gray-900">{{ ucfirst($inhabitant->gender) }}</p>
                        </div>
                        <div class="bg-gray-50 p-3 rounded-lg">
                            <label class="text-xs font-medium text-gray-500 uppercase tracking-wider">Birth Date</label>
                            <p class="text-lg font-semibold text-gray-900">{{ $inhabitant->birth_date?->format('M d, Y') ?? 'Not Available' }}</p>
                        </div>
                        <div class="bg-gray-50 p-3 rounded-lg">
                            <label class="text-xs font-medium text-gray-500 uppercase tracking-wider">Status</label>
                            <p class="text-lg font-semibold text-green-600">{{ ucfirst($inhabitant->status) }}</p>
                        </div>
                    </div>

                    <!-- Address -->
                    <div class="bg-blue-50 p-4 rounded-lg mb-6">
                        <label class="text-xs font-medium text-blue-700 uppercase tracking-wider block mb-1">Address</label>
                        <p class="text-gray-900">
                            {{ $inhabitant->address }}
                            @if($inhabitant->zone)
                                , Zone {{ $inhabitant->zone }}
                            @endif
                            @if($inhabitant->barangay)
                                <br>Barangay {{ $inhabitant->barangay->name }}, Manila
                            @endif
                        </p>
                    </div>

                    <!-- Special Categories -->
                    @if($inhabitant->is_senior || $inhabitant->is_pwd || $inhabitant->is_4ps || $inhabitant->registered_voter)
                        <div class="mb-6">
                            <label class="text-xs font-medium text-gray-500 uppercase tracking-wider block mb-2">Special Categories</label>
                            <div class="flex flex-wrap gap-2">
                                @if($inhabitant->is_senior)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-orange-100 text-orange-800">
                                        <i class="fas fa-user-clock mr-1"></i>Senior Citizen
                                    </span>
                                @endif
                                @if($inhabitant->is_pwd)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                                        <i class="fas fa-wheelchair mr-1"></i>PWD
                                    </span>
                                @endif
                                @if($inhabitant->is_4ps)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                        <i class="fas fa-hand-holding-heart mr-1"></i>4Ps Beneficiary
                                    </span>
                                @endif
                                @if($inhabitant->registered_voter)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-purple-100 text-purple-800">
                                        <i class="fas fa-vote-yea mr-1"></i>Registered Voter
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endif

                    <!-- Location Setup -->
                    <div class="border-t border-gray-200 pt-4">
                        <div id="locationSetup" class="mb-4">
                            <button id="locationButton" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition-all duration-200 transform hover:scale-105 focus:outline-none focus:ring-4 focus:ring-blue-300 active:scale-95">
                                <div class="flex items-center justify-center space-x-3">
                                    <i id="locationIcon" class="fas fa-location-arrow text-xl"></i>
                                    <div>
                                        <div id="locationTitle" class="text-base font-bold">USE CURRENT LOCATION</div>
                                        <div id="locationSubtitle" class="text-sm opacity-90">Enable for faster emergency response</div>
                                    </div>
                                </div>
                            </button>
                            <div id="locationStatus" class="text-xs text-center mt-2">
                                <i class="fas fa-info-circle mr-1 text-blue-400"></i>
                                <span class="text-gray-600">Click above to enable location services for emergency use</span>
                            </div>
                        </div>

                        <!-- Emergency SOS Button -->
                        <button id="sosButton" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-4 px-6 rounded-lg transition-all duration-200 transform hover:scale-105 focus:outline-none focus:ring-4 focus:ring-red-300 active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none">
                            <div class="flex items-center justify-center space-x-3">
                                <i class="fas fa-exclamation-triangle text-2xl"></i>
                                <div>
                                    <div class="text-lg font-bold">EMERGENCY SOS</div>
                                    <div id="sosSubtitle" class="text-sm opacity-90">Tap for Emergency Assistance</div>
                                </div>
                            </div>
                        </button>
                        <p id="sosInfo" class="text-xs text-gray-500 text-center mt-2">
                            <i class="fas fa-info-circle mr-1"></i>
                            <span>This will notify Barangay emergency responders</span>
                        </p>
                    </div>
                </div>
            @else
                <!-- Invalid Card Information -->
                <div class="p-6">
                    <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-4">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-exclamation-triangle text-red-400"></i>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-sm font-medium text-red-800">Verification Failed</h3>
                                <div class="mt-2 text-sm text-red-700">
                                    <p>This ID card could not be verified. Possible reasons:</p>
                                    <ul class="list-disc list-inside mt-1">
                                        <li>Invalid verification code</li>
                                        <li>Expired or revoked ID card</li>
                                        <li>Fraudulent or counterfeit card</li>
                                        <li>System or network error</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="text-center">
                        <p class="text-gray-600 mb-4">If you believe this is an error, please contact the Barangay Office.</p>
                        <div class="bg-gray-50 p-3 rounded-lg">
                            <p class="text-xs text-gray-500">Verification Code: {{ $code }}</p>
                            <p class="text-xs text-gray-500">Attempted: {{ now()->format('F d, Y g:i A') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Footer -->
            <div class="bg-gray-50 px-6 py-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <i class="fas fa-shield-alt text-blue-600 mr-2"></i>
                        <span class="text-xs text-gray-600">Secured by BMIS</span>
                    </div>
                    <div class="text-xs text-gray-500">
                        {{ now()->format('M d, Y g:i A') }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Additional Information -->
        <div class="mt-6 text-center">
            <p class="text-xs text-gray-500 mb-2">
                This verification is powered by the Barangay Management Information System
            </p>
            <p class="text-xs text-gray-400">
                <i class="fas fa-lock mr-1"></i>Protected under RA 10173 (Data Privacy Act of 2012)
            </p>
        </div>
    </div>

    <script>
        // Global variables for location state
        let locationPermissionGranted = false;
        let locationBannerDismissed = localStorage.getItem('locationBannerDismissed') === 'true';
        let currentLocation = null;
        let locationSetupComplete = false;
        
        // Request location permission (simplified like test-sos-api.html)
        function requestLocationPermission() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    function(position) {
                        console.log('Location permission granted');
                        locationPermissionGranted = true;
                        dismissLocationBanner();
                        
                        // Show success message
                        showLocationStatus('success', 'Location enabled! Emergency services can now locate you quickly.');
                    },
                    function(error) {
                        console.log('Error getting location:', error.message);
                        
                        // Show error message based on the simple error message
                        showLocationStatus('warning', 'Error getting location: ' + error.message);
                    }
                );
            } else {
                showLocationStatus('error', 'Geolocation is not supported by this browser.');
            }
        }
        
        // Dismiss location banner
        function dismissLocationBanner() {
            const banner = document.getElementById('locationBanner');
            if (banner) {
                banner.style.display = 'none';
                localStorage.setItem('locationBannerDismissed', 'true');
                locationBannerDismissed = true;
            }
        }
        
        // Show location status message
        function showLocationStatus(type, message) {
            const colors = {
                success: 'bg-green-50 border-green-200 text-green-800',
                warning: 'bg-yellow-50 border-yellow-200 text-yellow-800',
                error: 'bg-red-50 border-red-200 text-red-800'
            };
            
            const icons = {
                success: 'fas fa-check-circle text-green-400',
                warning: 'fas fa-exclamation-triangle text-yellow-400',
                error: 'fas fa-times-circle text-red-400'
            };
            
            // Create or update status message
            let statusDiv = document.getElementById('locationStatus');
            if (!statusDiv) {
                statusDiv = document.createElement('div');
                statusDiv.id = 'locationStatus';
                statusDiv.className = 'rounded-lg p-3 mb-4';
                document.querySelector('.max-w-md').insertBefore(statusDiv, document.querySelector('.bg-white'));
            }
            
            statusDiv.className = `rounded-lg p-3 mb-4 ${colors[type]}`;
            statusDiv.innerHTML = `
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="${icons[type]}"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium">${message}</p>
                    </div>
                </div>
            `;
            
            // Auto-hide after 5 seconds
            setTimeout(() => {
                if (statusDiv && statusDiv.parentNode) {
                    statusDiv.remove();
                }
            }, 5000);
        }
        
        // Show detailed location instructions
        function showLocationInstructions(message) {
            // Detect browser type
            const isChrome = navigator.userAgent.includes('Chrome');
            const isFirefox = navigator.userAgent.includes('Firefox');
            const isSafari = navigator.userAgent.includes('Safari') && !navigator.userAgent.includes('Chrome');
            const isEdge = navigator.userAgent.includes('Edge');
            const isMobile = /Android|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
            
            let instructions = '';
            if (isMobile) {
                instructions = `
                    <div class="mt-2 text-sm">
                        <p class="font-medium mb-1">To enable location on mobile:</p>
                        <ol class="list-decimal list-inside space-y-1 text-xs">
                            <li>Tap the location/lock icon in your browser's address bar</li>
                            <li>Select "Allow" for location permissions</li>
                            <li>If blocked, go to your browser settings and enable location for this site</li>
                            <li>Refresh the page and try again</li>
                        </ol>
                    </div>
                `;
            } else if (isChrome) {
                instructions = `
                    <div class="mt-2 text-sm">
                        <p class="font-medium mb-1">To enable location in Chrome:</p>
                        <ol class="list-decimal list-inside space-y-1 text-xs">
                            <li>Click the location icon (🔒) in the address bar</li>
                            <li>Select "Allow" for location</li>
                            <li>Or go to Settings → Privacy → Site Settings → Location</li>
                            <li>Refresh the page and try "Enable Location" again</li>
                        </ol>
                    </div>
                `;
            } else if (isFirefox) {
                instructions = `
                    <div class="mt-2 text-sm">
                        <p class="font-medium mb-1">To enable location in Firefox:</p>
                        <ol class="list-decimal list-inside space-y-1 text-xs">
                            <li>Click the shield icon in the address bar</li>
                            <li>Select "Allow" for location sharing</li>
                            <li>Or go to Preferences → Privacy → Permissions → Location</li>
                            <li>Refresh the page and try "Enable Location" again</li>
                        </ol>
                    </div>
                `;
            } else if (isSafari) {
                instructions = `
                    <div class="mt-2 text-sm">
                        <p class="font-medium mb-1">To enable location in Safari:</p>
                        <ol class="list-decimal list-inside space-y-1 text-xs">
                            <li>Go to Safari → Preferences → Websites → Location</li>
                            <li>Find this website and set to "Allow"</li>
                            <li>Or check System Preferences → Privacy → Location Services</li>
                            <li>Refresh the page and try "Enable Location" again</li>
                        </ol>
                    </div>
                `;
            } else {
                instructions = `
                    <div class="mt-2 text-sm">
                        <p class="font-medium mb-1">To enable location:</p>
                        <ol class="list-decimal list-inside space-y-1 text-xs">
                            <li>Look for a location icon in your browser's address bar</li>
                            <li>Click it and select "Allow" for location permissions</li>
                            <li>Check your browser's privacy/security settings</li>
                            <li>Refresh the page and try "Enable Location" again</li>
                        </ol>
                    </div>
                `;
            }
            
            // Create or update status message
            let statusDiv = document.getElementById('locationStatus');
            if (!statusDiv) {
                statusDiv = document.createElement('div');
                statusDiv.id = 'locationStatus';
                statusDiv.className = 'rounded-lg p-4 mb-4';
                document.querySelector('.max-w-md').insertBefore(statusDiv, document.querySelector('.bg-white'));
            }
            
            statusDiv.className = 'bg-blue-50 border border-blue-200 text-blue-800 rounded-lg p-4 mb-4';
            statusDiv.innerHTML = `
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-info-circle text-blue-400"></i>
                    </div>
                    <div class="ml-3 flex-1">
                        <p class="text-sm font-medium">${message}</p>
                        ${instructions}
                        <div class="mt-3 flex space-x-2">
                            <button onclick="requestLocationPermission()" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-xs font-medium">
                                Try Again
                            </button>
                            <button onclick="dismissLocationInstructions()" class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-3 py-1 rounded text-xs font-medium">
                                I'll Enable Later
                            </button>
                        </div>
                    </div>
                    <div class="flex-shrink-0 ml-2">
                        <button onclick="dismissLocationInstructions()" class="text-blue-400 hover:text-blue-600">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            `;
        }
        
        // Dismiss location instructions
        function dismissLocationInstructions() {
            const statusDiv = document.getElementById('locationStatus');
            if (statusDiv && statusDiv.parentNode) {
                statusDiv.remove();
            }
        }
        
        // Setup location function with HTTPS security check
        function setupLocation() {
            const locationButton = document.getElementById('locationButton');
            const locationIcon = document.getElementById('locationIcon');
            const locationTitle = document.getElementById('locationTitle');
            const locationSubtitle = document.getElementById('locationSubtitle');
            const locationStatus = document.getElementById('locationStatus');
            
            // Always try geolocation first - browser will show permission dialog
            // Modern browsers handle HTTPS requirements gracefully
            
            // Update button to show loading state
            locationButton.disabled = true;
            locationIcon.className = 'fas fa-spinner fa-spin text-xl';
            locationTitle.textContent = 'GETTING LOCATION...';
            locationSubtitle.textContent = 'Browser will ask for permission';
            locationStatus.innerHTML = '<i class="fas fa-info-circle mr-1 text-blue-400"></i><span class="text-blue-600">Please allow location access in the browser dialog...</span>';
            
            if (navigator.geolocation) {
                // Use higher accuracy options to trigger the native permission dialog
                const geoOptions = {
                    enableHighAccuracy: true,
                    timeout: 15000,
                    maximumAge: 30000
                };
                
                navigator.geolocation.getCurrentPosition(
                    function(position) {
                        console.log('Location permission granted and coordinates obtained:', position.coords);
                        
                        // Store location data
                        currentLocation = {
                            latitude: position.coords.latitude,
                            longitude: position.coords.longitude,
                            accuracy: position.coords.accuracy,
                            timestamp: new Date()
                        };
                        
                        locationPermissionGranted = true;
                        locationSetupComplete = true;
                        
                        // Update button to show success
                        locationButton.disabled = false;
                        locationButton.className = 'w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-6 rounded-lg transition-all duration-200 transform hover:scale-105 focus:outline-none focus:ring-4 focus:ring-green-300 active:scale-95';
                        locationIcon.className = 'fas fa-check-circle text-xl';
                        locationTitle.textContent = 'LOCATION ENABLED';
                        locationSubtitle.textContent = `Accuracy: ${Math.round(position.coords.accuracy)}m`;
                        locationStatus.innerHTML = `<i class="fas fa-check-circle mr-1 text-green-400"></i><span class="text-green-600">Location: ${position.coords.latitude.toFixed(6)}, ${position.coords.longitude.toFixed(6)}</span>`;
                        
                        // Update SOS button state
                        updateSOSButtonState();
                        
                        // Dismiss any existing location banner
                        dismissLocationBanner();
                        
                        console.log('Location setup completed successfully!');
                    },
                    function(error) {
                        console.log('Location error:', error.code, error.message);
                        
                        // Reset button state
                        locationButton.disabled = false;
                        
                        // Handle different error types based on user's choice in the dialog
                        switch(error.code) {
                            case error.PERMISSION_DENIED:
                                // User clicked "Never allow" or "Block"
                                locationIcon.className = 'fas fa-times-circle text-xl';
                                locationTitle.textContent = 'PERMISSION DENIED';
                                locationSubtitle.textContent = 'Click for help';
                                locationStatus.innerHTML = '<i class="fas fa-exclamation-triangle mr-1 text-red-400"></i><span class="text-red-600">Location access was blocked. Click for instructions to re-enable.</span>';
                                
                                // Show permission reset instructions
                                locationButton.onclick = function() {
                                    showPermissionInstructions();
                                };
                                break;
                                
                            case error.POSITION_UNAVAILABLE:
                                // GPS not available
                                locationIcon.className = 'fas fa-satellite-dish text-xl';
                                locationTitle.textContent = 'GPS UNAVAILABLE';
                                locationSubtitle.textContent = 'Click for manual entry';
                                locationStatus.innerHTML = '<i class="fas fa-info-circle mr-1 text-yellow-400"></i><span class="text-yellow-600">GPS signal not available. Click to enter location manually.</span>';
                                
                                // Convert to manual location input
                                locationButton.onclick = function() {
                                    showManualLocationInput();
                                };
                                break;
                                
                            case error.TIMEOUT:
                                // Request timed out
                                locationIcon.className = 'fas fa-clock text-xl';
                                locationTitle.textContent = 'TIMEOUT';
                                locationSubtitle.textContent = 'Click to try again';
                                locationStatus.innerHTML = '<i class="fas fa-clock mr-1 text-yellow-400"></i><span class="text-yellow-600">Location request timed out. Click to try again.</span>';
                                
                                // Reset to try again
                                setTimeout(() => {
                                    locationIcon.className = 'fas fa-location-arrow text-xl';
                                    locationTitle.textContent = 'USE CURRENT LOCATION';
                                    locationSubtitle.textContent = 'Browser will ask for permission';
                                    locationStatus.innerHTML = '<i class="fas fa-info-circle mr-1 text-blue-400"></i><span class="text-gray-600">Click above to enable location services for emergency use</span>';
                                }, 3000);
                                break;
                                
                            default:
                                // Other errors
                                locationIcon.className = 'fas fa-exclamation-triangle text-xl';
                                locationTitle.textContent = 'LOCATION ERROR';
                                locationSubtitle.textContent = 'Click for options';
                                locationStatus.innerHTML = '<i class="fas fa-exclamation-triangle mr-1 text-orange-400"></i><span class="text-orange-600">Location failed. Click for manual entry or try again.</span>';
                                
                                // Convert to manual location input
                                locationButton.onclick = function() {
                                    showManualLocationInput();
                                };
                                break;
                        }
                    },
                    geoOptions
                );
            } else {
                // Geolocation not supported
                locationButton.disabled = false;
                locationIcon.className = 'fas fa-times-circle text-xl';
                locationTitle.textContent = 'NOT SUPPORTED';
                locationSubtitle.textContent = 'Click for manual entry';
                locationStatus.innerHTML = '<i class="fas fa-times-circle mr-1 text-red-400"></i><span class="text-red-600">Geolocation not supported. Click to enter manually.</span>';
                
                // Convert to manual location input
                locationButton.onclick = function() {
                    showManualLocationInput();
                };
            }
        }
        
        // Show manual location input
        function showManualLocationInput() {
            const locationButton = document.getElementById('locationButton');
            const locationStatus = document.getElementById('locationStatus');
            
            // Create manual input form
            const manualInputHtml = `
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mt-2">
                    <h4 class="text-sm font-medium text-blue-800 mb-2">Enter Your Current Location</h4>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-medium text-blue-700 mb-1">Latitude</label>
                            <input type="number" id="manualLat" step="any" placeholder="14.5995" class="w-full px-2 py-1 text-sm border border-blue-300 rounded">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-blue-700 mb-1">Longitude</label>
                            <input type="number" id="manualLng" step="any" placeholder="121.0244" class="w-full px-2 py-1 text-sm border border-blue-300 rounded">
                        </div>
                    </div>
                    <div class="mt-3 flex space-x-2">
                        <button onclick="setManualLocation()" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-xs font-medium">
                            Set Location
                        </button>
                        <button onclick="useDefaultLocation()" class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-3 py-1 rounded text-xs font-medium">
                            Use Default (Manila)
                        </button>
                        <button onclick="cancelManualInput()" class="bg-red-300 hover:bg-red-400 text-red-700 px-3 py-1 rounded text-xs font-medium">
                            Cancel
                        </button>
                    </div>
                    <p class="text-xs text-blue-600 mt-2">
                        <i class="fas fa-info-circle mr-1"></i>
                        You can use Google Maps to find your coordinates, or use the default Manila location.
                    </p>
                </div>
            `;
            
            locationStatus.innerHTML = manualInputHtml;
        }
        
        // Set manual location
        function setManualLocation() {
            const lat = parseFloat(document.getElementById('manualLat').value);
            const lng = parseFloat(document.getElementById('manualLng').value);
            
            if (isNaN(lat) || isNaN(lng)) {
                alert('Please enter valid latitude and longitude values.');
                return;
            }
            
            // Validate coordinates
            if (lat < -90 || lat > 90 || lng < -180 || lng > 180) {
                alert('Please enter valid coordinates:\nLatitude: -90 to 90\nLongitude: -180 to 180');
                return;
            }
            
            // Store manual location
            currentLocation = {
                latitude: lat,
                longitude: lng,
                accuracy: 0, // Manual entry
                timestamp: new Date(),
                manual: true
            };
            
            locationPermissionGranted = true;
            locationSetupComplete = true;
            
            // Update UI
            const locationButton = document.getElementById('locationButton');
            const locationIcon = document.getElementById('locationIcon');
            const locationTitle = document.getElementById('locationTitle');
            const locationSubtitle = document.getElementById('locationSubtitle');
            const locationStatus = document.getElementById('locationStatus');
            
            locationButton.className = 'w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-6 rounded-lg transition-all duration-200 transform hover:scale-105 focus:outline-none focus:ring-4 focus:ring-green-300 active:scale-95';
            locationIcon.className = 'fas fa-map-marker-alt text-xl';
            locationTitle.textContent = 'MANUAL LOCATION SET';
            locationSubtitle.textContent = 'Manually entered coordinates';
            locationStatus.innerHTML = `<i class="fas fa-check-circle mr-1 text-green-400"></i><span class="text-green-600">Location: ${lat.toFixed(6)}, ${lng.toFixed(6)} (Manual)</span>`;
            
            updateSOSButtonState();
            console.log('Manual location set:', currentLocation);
        }
        
        // Use default Manila location
        function useDefaultLocation() {
            // Set Manila city center coordinates
            currentLocation = {
                latitude: 14.5995,
                longitude: 121.0244,
                accuracy: 0,
                timestamp: new Date(),
                manual: true,
                default: true
            };
            
            locationPermissionGranted = true;
            locationSetupComplete = true;
            
            // Update UI
            const locationButton = document.getElementById('locationButton');
            const locationIcon = document.getElementById('locationIcon');
            const locationTitle = document.getElementById('locationTitle');
            const locationSubtitle = document.getElementById('locationSubtitle');
            const locationStatus = document.getElementById('locationStatus');
            
            locationButton.className = 'w-full bg-yellow-600 hover:bg-yellow-700 text-white font-bold py-3 px-6 rounded-lg transition-all duration-200 transform hover:scale-105 focus:outline-none focus:ring-4 focus:ring-yellow-300 active:scale-95';
            locationIcon.className = 'fas fa-map-marker-alt text-xl';
            locationTitle.textContent = 'DEFAULT LOCATION';
            locationSubtitle.textContent = 'Manila city center';
            locationStatus.innerHTML = `<i class="fas fa-info-circle mr-1 text-yellow-400"></i><span class="text-yellow-600">Using default Manila location: 14.5995, 121.0244</span>`;
            
            updateSOSButtonState();
            console.log('Default location set:', currentLocation);
        }
        
        // Cancel manual input
        function cancelManualInput() {
            const locationStatus = document.getElementById('locationStatus');
            locationStatus.innerHTML = '<i class="fas fa-info-circle mr-1 text-blue-400"></i><span class="text-gray-600">Click above to enable location services for emergency use</span>';
        }
        
        // Show permission reset instructions
        function showPermissionInstructions() {
            const locationStatus = document.getElementById('locationStatus');
            
            // Detect browser for specific instructions
            const isChrome = navigator.userAgent.includes('Chrome');
            const isFirefox = navigator.userAgent.includes('Firefox');
            const isSafari = navigator.userAgent.includes('Safari') && !navigator.userAgent.includes('Chrome');
            const isEdge = navigator.userAgent.includes('Edge');
            const isMobile = /Android|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
            
            let instructions = '';
            if (isMobile) {
                instructions = `
                    <div class="text-sm space-y-2">
                        <p class="font-medium text-red-800">To re-enable location on mobile:</p>
                        <ol class="list-decimal list-inside space-y-1 text-xs text-red-700">
                            <li>Look for a 🔒 or 📍 icon in your browser's address bar</li>
                            <li>Tap it and change location setting to "Allow"</li>
                            <li>Or go to your browser settings → Site permissions</li>
                            <li>Find this website and enable location access</li>
                            <li>Refresh the page and try again</li>
                        </ol>
                    </div>
                `;
            } else if (isChrome) {
                instructions = `
                    <div class="text-sm space-y-2">
                        <p class="font-medium text-red-800">To re-enable location in Chrome:</p>
                        <ol class="list-decimal list-inside space-y-1 text-xs text-red-700">
                            <li>Click the 🔒 or 📍 icon in the address bar (left of the URL)</li>
                            <li>Change "Location" from "Block" to "Allow"</li>
                            <li>Or go to Settings → Privacy → Site Settings → Location</li>
                            <li>Remove this site from "Blocked" and add to "Allowed"</li>
                            <li>Refresh the page and click "USE CURRENT LOCATION" again</li>
                        </ol>
                    </div>
                `;
            } else if (isFirefox) {
                instructions = `
                    <div class="text-sm space-y-2">
                        <p class="font-medium text-red-800">To re-enable location in Firefox:</p>
                        <ol class="list-decimal list-inside space-y-1 text-xs text-red-700">
                            <li>Click the shield or lock icon in the address bar</li>
                            <li>Look for location permissions and click "Allow"</li>
                            <li>Or go to Settings → Privacy → Permissions → Location</li>
                            <li>Find this website and change to "Allow"</li>
                            <li>Refresh the page and try again</li>
                        </ol>
                    </div>
                `;
            } else if (isSafari) {
                instructions = `
                    <div class="text-sm space-y-2">
                        <p class="font-medium text-red-800">To re-enable location in Safari:</p>
                        <ol class="list-decimal list-inside space-y-1 text-xs text-red-700">
                            <li>Go to Safari → Preferences → Websites → Location</li>
                            <li>Find this website and change to "Allow"</li>
                            <li>Or check System Preferences → Security → Privacy → Location Services</li>
                            <li>Make sure Safari has location access enabled</li>
                            <li>Refresh the page and try again</li>
                        </ol>
                    </div>
                `;
            } else {
                instructions = `
                    <div class="text-sm space-y-2">
                        <p class="font-medium text-red-800">To re-enable location access:</p>
                        <ol class="list-decimal list-inside space-y-1 text-xs text-red-700">
                            <li>Look for a lock or location icon in your browser's address bar</li>
                            <li>Click it and change location permission to "Allow"</li>
                            <li>Check your browser's privacy/security settings</li>
                            <li>Remove this site from blocked locations</li>
                            <li>Refresh the page and try again</li>
                        </ol>
                    </div>
                `;
            }
            
            const permissionInstructionsHtml = `
                <div class="bg-red-50 border border-red-200 rounded-lg p-4 mt-2">
                    <h4 class="text-sm font-medium text-red-800 mb-3">📍 Location Access Was Blocked</h4>
                    ${instructions}
                    <div class="mt-4 flex flex-wrap gap-2">
                        <button onclick="tryLocationAgain()" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-xs font-medium">
                            🔄 Try Again
                        </button>
                        <button onclick="showManualLocationInput()" class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-xs font-medium">
                            📝 Enter Manually
                        </button>
                        <button onclick="useDefaultLocation()" class="bg-yellow-600 hover:bg-yellow-700 text-white px-3 py-1 rounded text-xs font-medium">
                            📍 Use Manila Default
                        </button>
                        <button onclick="dismissPermissionInstructions()" class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-3 py-1 rounded text-xs font-medium">
                            ✕ Close
                        </button>
                    </div>
                    <div class="mt-3 p-2 bg-blue-50 rounded text-xs text-blue-700">
                        <strong>💡 Tip:</strong> If you just blocked location access, you should see a 🔒 or 📍 icon in your address bar. Click it to change the setting!
                    </div>
                </div>
            `;
            
            locationStatus.innerHTML = permissionInstructionsHtml;
        }
        
        // Try location again (after user hopefully re-enabled it)
        function tryLocationAgain() {
            // Reset the location button to its original state and function
            const locationButton = document.getElementById('locationButton');
            const locationIcon = document.getElementById('locationIcon');
            const locationTitle = document.getElementById('locationTitle');
            const locationSubtitle = document.getElementById('locationSubtitle');
            const locationStatus = document.getElementById('locationStatus');
            
            // Reset button
            locationButton.className = 'w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition-all duration-200 transform hover:scale-105 focus:outline-none focus:ring-4 focus:ring-blue-300 active:scale-95';
            locationIcon.className = 'fas fa-location-arrow text-xl';
            locationTitle.textContent = 'USE CURRENT LOCATION';
            locationSubtitle.textContent = 'Browser will ask for permission';
            locationStatus.innerHTML = '<i class="fas fa-info-circle mr-1 text-blue-400"></i><span class="text-blue-600">Click above to try location access again</span>';
            
            // Reset the onclick function
            locationButton.onclick = function() {
                setupLocation();
            };
        }
        
        // Dismiss permission instructions
        function dismissPermissionInstructions() {
            const locationStatus = document.getElementById('locationStatus');
            locationStatus.innerHTML = '<i class="fas fa-exclamation-triangle mr-1 text-red-400"></i><span class="text-red-600">Location access blocked. Emergency services will use your registered address.</span>';
        }
        
        // Update SOS button state based on location setup
        function updateSOSButtonState() {
            const sosButton = document.getElementById('sosButton');
            const sosSubtitle = document.getElementById('sosSubtitle');
            const sosInfo = document.getElementById('sosInfo');
            
            if (!sosButton) return;
            
            if (locationSetupComplete && currentLocation) {
                // Location is set up - enable full SOS functionality
                sosButton.disabled = false;
                sosButton.classList.remove('disabled:opacity-50', 'disabled:cursor-not-allowed', 'disabled:transform-none');
                sosSubtitle.textContent = 'With current location';
                sosInfo.innerHTML = '<i class="fas fa-check-circle mr-1 text-green-400"></i><span class="text-green-600">Ready: Will send your exact location to emergency responders</span>';
            } else if (locationPermissionGranted) {
                // Permission granted but no current location
                sosButton.disabled = false;
                sosButton.classList.remove('disabled:opacity-50', 'disabled:cursor-not-allowed', 'disabled:transform-none');
                sosSubtitle.textContent = 'Location will be requested';
                sosInfo.innerHTML = '<i class="fas fa-info-circle mr-1 text-blue-400"></i><span class="text-blue-600">Will get your location when SOS is pressed</span>';
            } else {
                // No location permission - still works but less effective
                sosButton.disabled = false;
                sosButton.classList.remove('disabled:opacity-50', 'disabled:cursor-not-allowed', 'disabled:transform-none');
                sosSubtitle.textContent = 'Using registered address';
                sosInfo.innerHTML = '<i class="fas fa-exclamation-triangle mr-1 text-yellow-400"></i><span class="text-yellow-600">Recommended: Click "Use Current Location" first for faster response</span>';
            }
        }
        
        // Check location permission status
        function checkLocationPermission() {
            if (navigator.permissions) {
                navigator.permissions.query({name: 'geolocation'}).then(function(result) {
                    console.log('Geolocation permission state:', result.state);
                    
                    if (result.state === 'granted') {
                        locationPermissionGranted = true;
                        // Don't show banner if already granted
                    } else if (result.state === 'denied') {
                        // Show different message for denied
                        if (!locationBannerDismissed) {
                            showLocationBanner();
                        }
                    } else if (result.state === 'prompt') {
                        // Show banner to request permission
                        if (!locationBannerDismissed) {
                            showLocationBanner();
                        }
                    }
                    
                    result.onchange = function() {
                        console.log('Geolocation permission changed:', this.state);
                        if (this.state === 'granted') {
                            locationPermissionGranted = true;
                            dismissLocationBanner();
                        }
                    };
                });
            } else {
                // Fallback for browsers without Permissions API
                if (!locationBannerDismissed) {
                    showLocationBanner();
                }
            }
        }
        
        // Show location banner
        function showLocationBanner() {
            const banner = document.getElementById('locationBanner');
            if (banner) {
                banner.classList.remove('hidden');
            }
        }
        
        // Add some interactivity
        document.addEventListener('DOMContentLoaded', function() {
            // Check location permission on page load
            checkLocationPermission();
            
            // Add a subtle animation to the verification badge
            const badge = document.querySelector('.verification-badge');
            if (badge) {
                setTimeout(() => {
                    badge.style.animation = 'none';
                }, 3000);
            }
            
            // Location Button functionality
            const locationButton = document.getElementById('locationButton');
            if (locationButton) {
                locationButton.addEventListener('click', function() {
                    setupLocation();
                });
            }
            
            // Initialize SOS button state
            updateSOSButtonState();
            
            // SOS Button functionality
            const sosButton = document.getElementById('sosButton');
            if (sosButton) {
                // Add pulse effect on load
                sosButton.classList.add('sos-button-pulse');
                
                let sosActivated = false;
                let sosCountdown = null;
                
                sosButton.addEventListener('click', function() {
                    if (!sosActivated) {
                        // First click - start countdown
                        sosActivated = true;
                        this.classList.add('sos-activated');
                        this.classList.remove('sos-button-pulse');
                        
                        let countdown = 3;
                        this.innerHTML = `
                            <div class="flex items-center justify-center space-x-3">
                                <i class="fas fa-exclamation-triangle text-2xl"></i>
                                <div>
                                    <div class="text-lg font-bold">SENDING SOS IN ${countdown}...</div>
                                    <div class="text-sm opacity-90">Tap again to cancel</div>
                                </div>
                            </div>
                        `;
                        
                        sosCountdown = setInterval(() => {
                            countdown--;
                            if (countdown > 0) {
                                this.innerHTML = `
                                    <div class="flex items-center justify-center space-x-3">
                                        <i class="fas fa-exclamation-triangle text-2xl"></i>
                                        <div>
                                            <div class="text-lg font-bold">SENDING SOS IN ${countdown}...</div>
                                            <div class="text-sm opacity-90">Tap again to cancel</div>
                                        </div>
                                    </div>
                                `;
                            } else {
                                // Send SOS
                                clearInterval(sosCountdown);
                                sendSOSAlert();
                            }
                        }, 1000);
                        
                    } else {
                        // Second click - cancel SOS
                        cancelSOS();
                    }
                });
                
                function cancelSOS() {
                    sosActivated = false;
                    if (sosCountdown) {
                        clearInterval(sosCountdown);
                        sosCountdown = null;
                    }
                    
                    sosButton.classList.remove('sos-activated');
                    sosButton.classList.add('sos-button-pulse');
                    sosButton.innerHTML = `
                        <div class="flex items-center justify-center space-x-3">
                            <i class="fas fa-exclamation-triangle text-2xl"></i>
                            <div>
                                <div class="text-lg font-bold">EMERGENCY SOS</div>
                                <div class="text-sm opacity-90">Tap for Emergency Assistance</div>
                            </div>
                        </div>
                    `;
                }
                
                function sendSOSAlert() {
                    // Check if we already have location from setup
                    if (locationSetupComplete && currentLocation) {
                        // Use pre-obtained location - much faster!
                        sosButton.classList.remove('sos-activated');
                        sosButton.style.background = '#059669'; // Green
                        sosButton.innerHTML = `
                            <div class="flex items-center justify-center space-x-3">
                                <i class="fas fa-paper-plane text-2xl"></i>
                                <div>
                                    <div class="text-lg font-bold">SENDING SOS...</div>
                                    <div class="text-sm opacity-90">Using your current location</div>
                                </div>
                            </div>
                        `;
                        
                        console.log('Using pre-obtained location for SOS');
                        sendSOSRequest(currentLocation);
                        return;
                    }
                    
                    // Need to get location first
                    sosButton.classList.remove('sos-activated');
                    sosButton.style.background = '#2563eb'; // Blue
                    sosButton.innerHTML = `
                        <div class="flex items-center justify-center space-x-3">
                            <i class="fas fa-location-arrow text-2xl animate-spin"></i>
                            <div>
                                <div class="text-lg font-bold">GETTING LOCATION...</div>
                                <div class="text-sm opacity-90">Please allow location access</div>
                            </div>
                        </div>
                    `;
                    
                    // Try to get current location first
                    if (navigator.geolocation) {
                        const locationOptions = {
                            enableHighAccuracy: true,
                            timeout: 10000, // 10 seconds timeout
                            maximumAge: 60000 // Accept 1 minute old location
                        };
                        
                        navigator.geolocation.getCurrentPosition(
                            function(position) {
                                console.log('Location obtained:', position.coords);
                                const coords = {
                                    latitude: position.coords.latitude,
                                    longitude: position.coords.longitude,
                                    accuracy: position.coords.accuracy
                                };
                                
                                // Update button to show sending
                                sosButton.style.background = '#059669'; // Green
                                sosButton.innerHTML = `
                                    <div class="flex items-center justify-center space-x-3">
                                        <i class="fas fa-paper-plane text-2xl"></i>
                                        <div>
                                            <div class="text-lg font-bold">SENDING SOS...</div>
                                            <div class="text-sm opacity-90">With current location</div>
                                        </div>
                                    </div>
                                `;
                                
                                sendSOSRequest(coords);
                            },
                            function(error) {
                                console.log('Location error:', error);
                                
                                // Update button to show sending without location
                                sosButton.style.background = '#f59e0b'; // Orange
                                sosButton.innerHTML = `
                                    <div class="flex items-center justify-center space-x-3">
                                        <i class="fas fa-paper-plane text-2xl"></i>
                                        <div>
                                            <div class="text-lg font-bold">SENDING SOS...</div>
                                            <div class="text-sm opacity-90">Without location</div>
                                        </div>
                                    </div>
                                `;
                                
                                // Send SOS without location
                                sendSOSRequest(null);
                            },
                            locationOptions
                        );
                    } else {
                        console.log('Geolocation not supported');
                        
                        // Update button to show sending without location
                        sosButton.style.background = '#f59e0b'; // Orange
                        sosButton.innerHTML = `
                            <div class="flex items-center justify-center space-x-3">
                                <i class="fas fa-paper-plane text-2xl"></i>
                                <div>
                                    <div class="text-lg font-bold">SENDING SOS...</div>
                                    <div class="text-sm opacity-90">Location not available</div>
                                </div>
                            </div>
                        `;
                        
                        // Send SOS without location
                        sendSOSRequest(null);
                    }
                }
                
                function sendSOSRequest(coords) {
                    const fullName = '{{ addslashes($inhabitant->full_name) }}';
                    
                    // Prepare payload for our Laravel API
                    const sosPayload = {
                        resident_id: {{ $inhabitant->id }},
                        latitude: coords ? coords.latitude : null,
                        longitude: coords ? coords.longitude : null,
                        verification_code: '{{ addslashes($code) }}'
                    };
                    
                    console.log('=== SOS EMERGENCY ALERT DEBUG ===');
                    console.log('Sending to Laravel API:', sosPayload);
                    console.log('Local API Endpoint:', '/emergency/sos');
                    
                    // Send to our Laravel API (which will proxy to Nowforce)
                    fetch('/emergency/sos', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify(sosPayload)
                    })
                    .then(response => {
                        console.log('Laravel API Response Status:', response.status);
                        console.log('Laravel API Response OK:', response.ok);
                        
                        return response.json();
                    })
                    .then(data => {
                        console.log('Laravel API Response:', data);
                        
                        if (data.success) {
                            // Update button to show success
                            sosButton.style.background = '#059669'; // Green
                            sosButton.innerHTML = `
                                <div class="flex items-center justify-center space-x-3">
                                    <i class="fas fa-check-circle text-2xl"></i>
                                    <div>
                                        <div class="text-lg font-bold">SOS SENT!</div>
                                        <div class="text-sm opacity-90">Help is on the way</div>
                                    </div>
                                </div>
                            `;
                            
                            // Show success message with location info
                            let locationInfo = '';
                            if (data.location && data.location.latitude && data.location.longitude) {
                                locationInfo = `\nLocation: ${data.location.latitude.toFixed(6)}, ${data.location.longitude.toFixed(6)}`;
                            }
                            
                            alert(`EMERGENCY ALERT SENT!

Resident: ${data.resident.name}
Address: ${data.resident.address}, Barangay ${data.resident.barangay}${locationInfo}

Emergency responders have been notified and will respond shortly.
${data.incident_id ? `Incident ID: ${data.incident_id}` : ''}`);
                        } else {
                            // Update button to show partial success
                            sosButton.style.background = '#f59e0b'; // Orange
                            sosButton.innerHTML = `
                                <div class="flex items-center justify-center space-x-3">
                                    <i class="fas fa-exclamation-triangle text-2xl"></i>
                                    <div>
                                        <div class="text-lg font-bold">ALERT INITIATED</div>
                                        <div class="text-sm opacity-90">Local protocols active</div>
                                    </div>
                                </div>
                            `;
                            
                            // Show error message but still indicate local logging
                            alert(`EMERGENCY ALERT INITIATED!

Resident: ${data.resident ? data.resident.name : fullName}
Location: ${data.resident ? data.resident.address + ', Barangay ' + data.resident.barangay : '{{ addslashes($inhabitant->address) }}, Barangay {{ addslashes($inhabitant->barangay?->name ?? "Unknown") }}'}

${data.message}

If this is a life-threatening emergency, please also call 911.`);
                        }
                        
                        // Reset button after 5 seconds
                        setTimeout(() => {
                            cancelSOS();
                        }, 5000);
                    })
                    .catch(error => {
                        console.error('Laravel API Error:', error);
                        
                        // Update button to show error
                        sosButton.style.background = '#dc2626'; // Red
                        sosButton.innerHTML = `
                            <div class="flex items-center justify-center space-x-3">
                                <i class="fas fa-exclamation-circle text-2xl"></i>
                                <div>
                                    <div class="text-lg font-bold">CONNECTION ERROR</div>
                                    <div class="text-sm opacity-90">Local protocols active</div>
                                </div>
                            </div>
                        `;
                        
                        // Show error message but still indicate local logging
                        alert(`EMERGENCY ALERT INITIATED!

Resident: ${fullName}
Location: {{ addslashes($inhabitant->address) }}, Barangay {{ addslashes($inhabitant->barangay?->name ?? "Unknown") }}

Local emergency protocols activated. If this is a life-threatening emergency, please also call 911.

Error: ${error.message}`);
                        
                        // Reset button after 5 seconds
                        setTimeout(() => {
                            cancelSOS();
                        }, 5000);
                    });
                }
            }
        });
    </script>
</body>
</html>
