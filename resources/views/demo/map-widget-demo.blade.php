@extends('layouts.app')

@section('title', 'Manila Map Widget Demo')

@push('scripts')
    @vite(['resources/js/map-data.js', 'resources/js/manila-map.js', 'resources/js/manila-map-widget.js'])
@endpush

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-4">Manila Map Widget Demo</h1>
        <p class="text-gray-600 text-lg">
            Demonstration of the Manila Map Widget component with various configurations and integration options.
        </p>
    </div>

    <!-- Widget Examples Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        
        <!-- Overview Mode Widget -->
        <div class="bg-gray-50 p-4 rounded-lg">
            <h3 class="text-lg font-semibold mb-4">Overview Mode</h3>
            <div id="widget-overview" style="height: 400px;"></div>
        </div>

        <!-- Compact Mode Widget -->
        <div class="bg-gray-50 p-4 rounded-lg">
            <h3 class="text-lg font-semibold mb-4">Compact Mode</h3>
            <div id="widget-compact" style="height: 300px;"></div>
        </div>

        <!-- Mini Mode Widget -->
        <div class="bg-gray-50 p-4 rounded-lg">
            <h3 class="text-lg font-semibold mb-4">Mini Mode</h3>
            <div id="widget-mini" style="height: 200px;"></div>
        </div>

        <!-- Government Theme Widget -->
        <div class="bg-gray-50 p-4 rounded-lg">
            <h3 class="text-lg font-semibold mb-4">Government Theme</h3>
            <div id="widget-government" style="height: 350px;"></div>
        </div>
    </div>

    <!-- Dashboard Integration Example -->
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-4">Dashboard Integration Example</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            
            <!-- Dashboard Card 1 -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h4 class="text-lg font-semibold mb-4">Population Overview</h4>
                <div id="dashboard-widget-1" style="height: 250px;"></div>
            </div>

            <!-- Dashboard Card 2 -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h4 class="text-lg font-semibold mb-4">District Analysis</h4>
                <div id="dashboard-widget-2" style="height: 250px;"></div>
            </div>

            <!-- Dashboard Card 3 -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h4 class="text-lg font-semibold mb-4">Live Statistics</h4>
                <div id="dashboard-widget-3" style="height: 250px;"></div>
            </div>
        </div>
    </div>

    <!-- Configuration Panel -->
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-4">Widget Configuration</h2>
        <div class="bg-white rounded-lg shadow-lg p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Mode</label>
                    <select id="config-mode" class="w-full border-gray-300 rounded-md">
                        <option value="overview">Overview</option>
                        <option value="compact">Compact</option>
                        <option value="mini">Mini</option>
                        <option value="detailed">Detailed</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Theme</label>
                    <select id="config-theme" class="w-full border-gray-300 rounded-md">
                        <option value="default">Default</option>
                        <option value="dark">Dark</option>
                        <option value="government">Government</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Color Scheme</label>
                    <select id="config-color-scheme" class="w-full border-gray-300 rounded-md">
                        <option value="population_density">Population Density</option>
                        <option value="household_density">Household Density</option>
                        <option value="legislative_district">Legislative District</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Height</label>
                    <input type="range" id="config-height" min="200" max="600" value="400" class="w-full">
                    <span class="text-sm text-gray-500">400px</span>
                </div>
            </div>

            <div class="flex space-x-4 mb-6">
                <label class="flex items-center">
                    <input type="checkbox" id="config-show-title" checked class="mr-2">
                    <span class="text-sm">Show Title</span>
                </label>
                <label class="flex items-center">
                    <input type="checkbox" id="config-show-stats" checked class="mr-2">
                    <span class="text-sm">Show Statistics</span>
                </label>
                <label class="flex items-center">
                    <input type="checkbox" id="config-interactive" checked class="mr-2">
                    <span class="text-sm">Interactive</span>
                </label>
                <label class="flex items-center">
                    <input type="checkbox" id="config-fullscreen" class="mr-2">
                    <span class="text-sm">Fullscreen Button</span>
                </label>
            </div>

            <div class="flex space-x-4">
                <button id="apply-config" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                    Apply Configuration
                </button>
                <button id="reset-config" class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400">
                    Reset to Default
                </button>
            </div>

            <!-- Dynamic Widget Container -->
            <div class="mt-6">
                <h4 class="text-lg font-semibold mb-3">Live Configuration Preview</h4>
                <div id="config-preview" style="height: 400px; border: 2px dashed #e5e7eb;" class="rounded-lg"></div>
            </div>
        </div>
    </div>

    <!-- Code Examples -->
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-4">Integration Code Examples</h2>
        <div class="bg-gray-900 text-gray-100 p-6 rounded-lg">
            <h4 class="text-lg font-semibold mb-4 text-white">JavaScript Integration</h4>
            <pre class="text-sm overflow-x-auto"><code>// Basic widget creation
const widget = new ManilaMapWidget(document.querySelector('#map-container'), {
    mode: 'overview',
    theme: 'default',
    showControls: true,
    onDistrictSelect: (district) => {
        console.log('Selected district:', district);
    }
});

// Dashboard integration
const dashboardWidget = new ManilaMapWidget(document.querySelector('#dashboard-map'), {
    mode: 'compact',
    theme: 'government',
    showTitle: false,
    compactStats: true,
    dataRefreshInterval: 300000 // 5 minutes
});

// Programmatic updates
widget.updateOptions({
    defaultColorScheme: 'household_density',
    title: 'Updated Map Title'
});

// Get widget state
const state = widget.getState();
console.log('Widget state:', state);</code></pre>
        </div>
    </div>

    <!-- Events Log -->
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-4">Events Log</h2>
        <div class="bg-white rounded-lg shadow-lg p-6">
            <div class="flex justify-between items-center mb-4">
                <h4 class="text-lg font-semibold">Widget Events</h4>
                <button id="clear-log" class="px-3 py-1 bg-red-500 text-white rounded text-sm hover:bg-red-600">
                    Clear Log
                </button>
            </div>
            <div id="events-log" class="bg-gray-50 p-4 rounded-lg h-40 overflow-y-auto text-sm font-mono">
                <div class="text-gray-500">Events will appear here...</div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Wait for all assets to load
    document.addEventListener('DOMContentLoaded', function() {
        // Wait a bit more for Vite assets to be fully loaded
        setTimeout(initializeDemoWidgets, 100);
    });

    // Global variables for widgets
    let widgets = {};
    let configWidget = null;

    // Initialize demo widgets
    function initializeDemoWidgets() {
        // Check if required classes are available
        if (typeof ManilaMapWidget === 'undefined') {
            console.error('ManilaMapWidget is not available. Retrying in 500ms...');
            setTimeout(initializeDemoWidgets, 500);
            return;
        }

        if (typeof L === 'undefined') {
            console.error('Leaflet is not available. Retrying in 500ms...');
            setTimeout(initializeDemoWidgets, 500);
            return;
        }

        console.log('Initializing Manila Map Widgets...');
        
        // First test if basic Leaflet works
        console.log('Testing basic Leaflet...');
        const testContainer = document.querySelector('#widget-overview');
        console.log('Test container:', testContainer);
        
        if (testContainer) {
            try {
                // Create a simple Leaflet map
                const basicMap = L.map(testContainer).setView([14.5995, 120.9842], 11);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap contributors'
                }).addTo(basicMap);
                
                console.log('Basic Leaflet map works!');
                
                // Add marker
                L.marker([14.5995, 120.9842]).addTo(basicMap)
                    .bindPopup('Manila - Basic Test')
                    .openPopup();
                    
            } catch (leafletError) {
                console.error('Basic Leaflet error:', leafletError);
            }
        }
        
        /*
        try {
            // Overview Mode Widget
            console.log('Creating overview widget...');
            const overviewContainer = document.querySelector('#widget-overview');
            console.log('Overview container:', overviewContainer);
            
            widgets.overview = new ManilaMapWidget(overviewContainer, {
                mode: 'overview',
                theme: 'default',
                title: 'Manila Districts - Overview',
                onDistrictSelect: logEvent,
                onDataLoad: logEvent,
                onError: logEvent
            });
            console.log('Overview widget created:', widgets.overview);
        } catch (error) {
            console.error('Error creating overview widget:', error);
        }
        
        try {

        // Compact Mode Widget
        widgets.compact = new ManilaMapWidget(document.querySelector('#widget-compact'), {
            mode: 'compact',
            theme: 'default',
            title: 'Manila Districts - Compact',
            compactStats: true,
            showColorSchemeControl: false,
            onDistrictSelect: logEvent
        });

        // Mini Mode Widget
        widgets.mini = new ManilaMapWidget(document.querySelector('#widget-mini'), {
            mode: 'mini',
            theme: 'default',
            title: 'Manila Districts - Mini',
            showControls: false,
            interactive: false,
            showStats: false,
            onDistrictSelect: logEvent
        });

        // Government Theme Widget
        widgets.government = new ManilaMapWidget(document.querySelector('#widget-government'), {
            mode: 'compact',
            theme: 'government',
            title: 'Official Manila Districts Map',
            defaultColorScheme: 'legislative_district',
            fullscreenEnabled: true,
            exportEnabled: true,
            onDistrictSelect: logEvent
        });

        // Dashboard Widgets
        widgets.dashboard1 = new ManilaMapWidget(document.querySelector('#dashboard-widget-1'), {
            mode: 'compact',
            theme: 'default',
            showTitle: false,
            compactStats: true,
            defaultColorScheme: 'population_density',
            showColorSchemeControl: false,
            onDistrictSelect: logEvent
        });

        widgets.dashboard2 = new ManilaMapWidget(document.querySelector('#dashboard-widget-2'), {
            mode: 'compact',
            theme: 'default',
            showTitle: false,
            compactStats: true,
            defaultColorScheme: 'household_density',
            showColorSchemeControl: false,
            onDistrictSelect: logEvent
        });

        widgets.dashboard3 = new ManilaMapWidget(document.querySelector('#dashboard-widget-3'), {
            mode: 'compact',
            theme: 'default',
            showTitle: false,
            compactStats: true,
            defaultColorScheme: 'legislative_district',
            showColorSchemeControl: false,
            dataRefreshInterval: 10000, // 10 seconds for demo
            onDistrictSelect: logEvent,
            onDataLoad: logEvent
        });
        */
    }

    // Event logging function
    function logEvent(eventType, data, widget) {
        const log = document.getElementById('events-log');
        const timestamp = new Date().toLocaleTimeString();
        const eventDiv = document.createElement('div');
        eventDiv.className = 'mb-2 p-2 bg-white rounded border-l-4 border-blue-500';
        eventDiv.innerHTML = `
            <div class="text-sm">
                <span class="text-blue-600 font-semibold">[${timestamp}]</span>
                <span class="text-gray-800">${eventType}</span>
                ${data ? `<span class="text-gray-600">- ${JSON.stringify(data, null, 2).substring(0, 100)}...</span>` : ''}
            </div>
        `;
        log.insertBefore(eventDiv, log.firstChild);
        
        // Keep only last 20 events
        while (log.children.length > 20) {
            log.removeChild(log.lastChild);
        }
    }

    // Configuration panel handlers
    function setupConfigurationPanel() {
        const configContainer = document.getElementById('config-preview');
        
        function updateConfigWidget() {
            if (configWidget) {
                configWidget.destroy();
            }
            
            const options = {
                mode: document.getElementById('config-mode').value,
                theme: document.getElementById('config-theme').value,
                defaultColorScheme: document.getElementById('config-color-scheme').value,
                height: document.getElementById('config-height').value + 'px',
                showTitle: document.getElementById('config-show-title').checked,
                showStats: document.getElementById('config-show-stats').checked,
                interactive: document.getElementById('config-interactive').checked,
                fullscreenEnabled: document.getElementById('config-fullscreen').checked,
                title: 'Configurable Manila Map Widget',
                onDistrictSelect: (district) => logEvent('District Selected', district.name),
                onDataLoad: (data) => logEvent('Data Loaded', `${Object.keys(data || {}).length} districts`),
                onError: (error) => logEvent('Error', error.message)
            };
            
            configWidget = new ManilaMapWidget(configContainer, options);
        }
        
        // Event listeners for configuration changes
        document.getElementById('apply-config').addEventListener('click', updateConfigWidget);
        
        document.getElementById('reset-config').addEventListener('click', () => {
            document.getElementById('config-mode').value = 'overview';
            document.getElementById('config-theme').value = 'default';
            document.getElementById('config-color-scheme').value = 'population_density';
            document.getElementById('config-height').value = 400;
            document.getElementById('config-show-title').checked = true;
            document.getElementById('config-show-stats').checked = true;
            document.getElementById('config-interactive').checked = true;
            document.getElementById('config-fullscreen').checked = false;
            updateConfigWidget();
        });
        
        // Height slider update
        document.getElementById('config-height').addEventListener('input', (e) => {
            e.target.nextElementSibling.textContent = e.target.value + 'px';
        });
        
        // Initialize default config widget
        updateConfigWidget();
    }

    // Clear events log
    document.getElementById('clear-log').addEventListener('click', () => {
        const log = document.getElementById('events-log');
        log.innerHTML = '<div class="text-gray-500">Events will appear here...</div>';
    });

    // Setup configuration panel when DOM is loaded
    document.addEventListener('DOMContentLoaded', () => {
        setupConfigurationPanel();
    });
</script>
@endpush
