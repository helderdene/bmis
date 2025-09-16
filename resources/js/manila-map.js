/**
 * Manila Barangay Interactive Map
 * 
 * Interactive Leaflet.js map for Manila barangays with hover statistics,
 * drill-down capabilities, and responsive design for the BMIS system.
 */

import L from 'leaflet';
import { 
    manilaDistrictBoundaries, 
    districtColorMap, 
    legislativeDistrictColors,
    mapStyles,
    getDistrictByName,
    getDistrictsByLegislative 
} from './map-data.js';

// Make Leaflet available globally
window.L = L;

// Fix for default marker icons in Leaflet with Vite/webpack
delete L.Icon.Default.prototype._getIconUrl;
L.Icon.Default.mergeOptions({
    iconRetinaUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/images/marker-icon-2x.png',
    iconUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/images/marker-icon.png',
    shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/images/marker-shadow.png',
});

class ManilaMap {
    constructor(containerId, options = {}) {
        this.containerId = containerId;
        this.options = {
            center: [14.5995, 120.9842], // Manila coordinates
            zoom: 11,
            minZoom: 10,
            maxZoom: 16,
            maxBounds: [
                [14.3, 120.8], // Southwest corner of Manila bounds
                [14.8, 121.1]  // Northeast corner of Manila bounds
            ],
            ...options
        };
        
        this.map = null;
        this.barangayLayer = null;
        this.currentTooltip = null;
        this.barangayData = [];
        this.userRole = null;
        this.userBarangay = null;
        this.selectedDistrict = null;
        this.accessibleBarangays = [];
        this.roleRestricted = false;
        this.mobileMode = false;
        this.currentBreakpoint = 'desktop';
        this.orientationMode = 'landscape';
        this.touchDevice = 'ontouchstart' in window;
        
        // Performance optimization properties
        this.performanceMode = options.performanceMode || 'adaptive';
        this.enableClustering = options.enableClustering !== false;
        this.enableProgressiveLoading = options.enableProgressiveLoading !== false;
        this.maxMarkersPerView = options.maxMarkersPerView || 500;
        this.clusterRadius = options.clusterRadius || 80;
        this.loadingStrategy = options.loadingStrategy || 'viewport';
        this.cacheTimeout = options.cacheTimeout || 300000; // 5 minutes
        
        // Performance tracking
        this.loadedDataBounds = new Map();
        this.dataCache = new Map();
        this.renderQueue = [];
        this.isRendering = false;
        this.lastRenderTime = 0;
        this.frameSkipThreshold = 16; // 60fps target
        
        // Export functionality properties
        this.enableExport = options.enableExport !== false;
        this.exportFormats = options.exportFormats || ['png', 'pdf'];
        this.exportQuality = options.exportQuality || 'high';
        this.exportTemplates = options.exportTemplates || ['standard', 'presentation', 'report'];
        this.currentExportSettings = {
            format: 'png',
            quality: 'high',
            template: 'standard',
            includeMetadata: true,
            includeLegend: true,
            includeScale: true,
            paperSize: 'a4',
            orientation: 'landscape'
        };
        
        // Search functionality properties
        this.enableSearch = options.enableSearch !== false;
        this.searchTypes = options.searchTypes || ['barangay', 'district', 'population', 'household'];
        this.searchMinLength = options.searchMinLength || 2;
        this.searchDelay = options.searchDelay || 300;
        this.maxSearchResults = options.maxSearchResults || 20;
        this.searchHistory = [];
        this.searchCache = new Map();
        this.currentSearchQuery = '';
        this.searchResults = [];
        this.selectedSearchResult = null;
        this.searchDebounceTimer = null;
        this.contextMenu = null;
        this.coordinatesDisplay = null;
        this.mouseCoordinatesDisplay = null;
        this.currentColorScheme = 'population_density';
        this.colorSchemeControl = null;
        this.detailsPanel = null;
        this.detailsPanelVisible = false;
        this.legendControl = null;
        this.legendVisible = options.showLegend !== false;
        
        this.init();
    }

    /**
     * Initialize the map with base configuration
     */
    init() {
        this.createMap();
        this.addBaseLayers();
        this.setupEventListeners();
        this.setupResponsiveHandling();
        this.createDetailsPanel();
        
        // Only create legend if enabled
        if (this.options.showLegend !== false) {
            this.createLegendControl();
        }
        
        // Initialize performance optimizations
        this.initializePerformanceOptimizations();
        
        // Initialize export functionality
        if (this.enableExport) {
            this.initializeExportFunctionality();
        }
        
        // Initialize search functionality
        if (this.enableSearch) {
            this.initializeSearchFunctionality();
        }
    }

    /**
     * Create the Leaflet map instance
     */
    createMap() {
        this.map = L.map(this.containerId, {
            center: this.options.center,
            zoom: this.options.zoom,
            minZoom: this.options.minZoom,
            maxZoom: this.options.maxZoom,
            maxBounds: this.options.maxBounds,
            maxBoundsViscosity: 1.0,
            zoomControl: false, // We'll add custom zoom controls
            attributionControl: true
        });

        // Add custom zoom control in top-right
        L.control.zoom({
            position: 'topright'
        }).addTo(this.map);

        // Custom attribution
        this.map.attributionControl.setPrefix(
            '<a href="https://leafletjs.com" title="A JS library for interactive maps">Leaflet</a> | BMIS Manila'
        );
    }

    /**
     * Add base tile layers
     */
    addBaseLayers() {
        // OpenStreetMap base layer
        const osmLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
            maxZoom: 19
        });

        // Satellite imagery layer (using Esri World Imagery)
        const satelliteLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
            attribution: '&copy; <a href="https://www.esri.com/">Esri</a> &mdash; Source: Esri, Maxar, Earthstar Geographics',
            maxZoom: 19
        });

        // Set OSM as default
        osmLayer.addTo(this.map);

        // Layer control
        const baseLayers = {
            "Street Map": osmLayer,
            "Satellite": satelliteLayer
        };

        L.control.layers(baseLayers, null, {
            position: 'topleft'
        }).addTo(this.map);

        // Add color scheme control
        this.addColorSchemeControl();
    }

    /**
     * Add color scheme control for choropleth mapping
     */
    addColorSchemeControl() {
        this.colorSchemeControl = L.control({ position: 'topright' });
        
        this.colorSchemeControl.onAdd = (map) => {
            const div = L.DomUtil.create('div', 'color-scheme-control');
            div.innerHTML = `
                <div class="control-header">
                    <h4 class="control-title">Color Scheme</h4>
                </div>
                <div class="control-body">
                    <select class="scheme-selector" id="colorSchemeSelect">
                        <option value="population_density">Population Density</option>
                        <option value="household_density">Household Density</option>
                        <option value="population_total">Total Population</option>
                        <option value="household_total">Total Households</option>
                        <option value="legislative_district">Legislative District</option>
                        <option value="demographic_seniors">Senior Citizens</option>
                        <option value="demographic_children">Children (0-17)</option>
                        <option value="demographic_pwd">PWDs</option>
                        <option value="demographic_4ps">4Ps Beneficiaries</option>
                        <option value="civic_voters">Registered Voters</option>
                    </select>
                </div>
            `;
            
            // Prevent map events when interacting with control
            L.DomEvent.disableClickPropagation(div);
            L.DomEvent.disableScrollPropagation(div);
            
            // Add change event listener
            const selector = div.querySelector('#colorSchemeSelect');
            selector.addEventListener('change', (e) => {
                this.changeColorScheme(e.target.value);
            });
            
            return div;
        };
        
        this.colorSchemeControl.addTo(this.map);
    }

    /**
     * Setup comprehensive map event listeners
     */
    setupEventListeners() {
        // Map load event
        this.map.on('load', () => {
            console.log('Manila map loaded successfully');
            this.loadBarangayData();
        });

        // Zoom events
        this.map.on('zoomstart', (e) => {
            this.onZoomStart(e);
        });

        this.map.on('zoom', (e) => {
            this.onZoom(e);
        });

        this.map.on('zoomend', (e) => {
            this.onZoomEnd(e);
        });

        // Pan/move events
        this.map.on('movestart', (e) => {
            this.onMoveStart(e);
        });

        this.map.on('move', (e) => {
            this.onMove(e);
        });

        this.map.on('moveend', (e) => {
            this.onMoveEnd(e);
        });

        // Click events
        this.map.on('click', (e) => {
            this.onMapClick(e);
        });

        this.map.on('dblclick', (e) => {
            this.onMapDoubleClick(e);
        });

        // Context menu (right-click)
        this.map.on('contextmenu', (e) => {
            this.onMapContextMenu(e);
        });

        // Mouse events for general map interaction
        this.map.on('mousemove', (e) => {
            this.onMapMouseMove(e);
        });

        // Responsive resize handling
        this.map.on('resize', () => {
            this.map.invalidateSize();
        });

        // Viewport change events
        this.map.on('viewreset', () => {
            this.onViewReset();
        });

        // Base layer change events
        this.map.on('baselayerchange', (e) => {
            this.onBaseLayerChange(e);
        });
    }

    /**
     * Setup responsive design handling
     */
    setupResponsiveHandling() {
        // Handle window resize with debouncing
        let resizeTimeout;
        window.addEventListener('resize', () => {
            clearTimeout(resizeTimeout);
            resizeTimeout = setTimeout(() => {
                this.handleResponsiveResize();
            }, 100);
        });

        // Handle mobile orientation change
        window.addEventListener('orientationchange', () => {
            setTimeout(() => {
                this.handleOrientationChange();
            }, 500);
        });

        // Handle viewport changes for mobile browsers
        window.addEventListener('visualViewport', () => {
            if (window.visualViewport) {
                this.handleViewportChange();
            }
        });

        // Setup keyboard navigation
        this.setupKeyboardNavigation();

        // Setup touch gestures for mobile
        this.setupTouchGestures();
    }

    /**
     * Create details panel for drill-down functionality
     */
    createDetailsPanel() {
        // Create the details panel container
        this.detailsPanel = document.createElement('div');
        this.detailsPanel.className = 'details-panel';
        this.detailsPanel.innerHTML = `
            <div class="details-header">
                <h3 class="details-title">District Information</h3>
                <button class="details-close" title="Close details panel">
                    <span class="close-icon">&times;</span>
                </button>
            </div>
            <div class="details-content">
                <div class="loading-state">
                    <div class="loading-spinner"></div>
                    <p>Loading district information...</p>
                </div>
            </div>
        `;

        // Add to page
        document.body.appendChild(this.detailsPanel);

        // Add event listeners
        const closeButton = this.detailsPanel.querySelector('.details-close');
        closeButton.addEventListener('click', () => {
            this.hideDetailsPanel();
        });

        // Close panel when clicking outside
        this.detailsPanel.addEventListener('click', (e) => {
            if (e.target === this.detailsPanel) {
                this.hideDetailsPanel();
            }
        });

        // Escape key to close
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && this.detailsPanelVisible) {
                this.hideDetailsPanel();
            }
        });
    }

    /**
     * Create legend control for the map
     */
    createLegendControl() {
        // Create custom Leaflet control for legend
        const LegendControl = L.Control.extend({
            options: {
                position: 'bottomright'
            },

            onAdd: function(map) {
                const container = L.DomUtil.create('div', 'legend-control');
                container.innerHTML = `
                    <div class="legend-header">
                        <h4 class="legend-title">Map Legend</h4>
                        <button class="legend-toggle" title="Toggle Legend">
                            <span class="toggle-icon">−</span>
                        </button>
                    </div>
                    <div class="legend-content">
                        <div class="legend-loading">
                            <div class="loading-spinner-small"></div>
                            <span>Loading legend...</span>
                        </div>
                    </div>
                `;

                // Prevent map interactions when clicking on legend
                L.DomEvent.disableClickPropagation(container);
                L.DomEvent.disableScrollPropagation(container);

                return container;
            }
        });

        // Add legend control to map
        this.legendControl = new LegendControl();
        this.map.addControl(this.legendControl);

        // Setup legend event handlers
        this.setupLegendEventHandlers();

        // Initial legend update
        this.updateLegend();
    }

    /**
     * Setup legend event handlers
     */
    setupLegendEventHandlers() {
        const legendContainer = document.querySelector('.legend-control');
        if (!legendContainer) return;

        // Toggle legend visibility
        const toggleButton = legendContainer.querySelector('.legend-toggle');
        const legendContent = legendContainer.querySelector('.legend-content');
        
        if (toggleButton && legendContent) {
            toggleButton.addEventListener('click', () => {
                this.legendVisible = !this.legendVisible;
                const toggleIcon = toggleButton.querySelector('.toggle-icon');
                
                if (this.legendVisible) {
                    legendContent.style.display = 'block';
                    toggleIcon.textContent = '−';
                    legendContainer.classList.remove('collapsed');
                } else {
                    legendContent.style.display = 'none';
                    toggleIcon.textContent = '+';
                    legendContainer.classList.add('collapsed');
                }
            });
        }
    }

    /**
     * Update legend based on current color scheme
     */
    updateLegend() {
        const legendContent = document.querySelector('.legend-control .legend-content');
        if (!legendContent) return;

        try {
            const legendHTML = this.generateLegendContent();
            legendContent.innerHTML = legendHTML;
        } catch (error) {
            console.error('Failed to update legend:', error);
            legendContent.innerHTML = `
                <div class="legend-error">
                    <span class="error-icon">⚠️</span>
                    <span>Failed to load legend</span>
                </div>
            `;
        }
    }

    /**
     * Generate legend content based on current color scheme
     */
    generateLegendContent() {
        switch (this.currentColorScheme) {
            case 'population_density':
                return this.generateDensityLegend('Population Density', 'people/km²', this.getPopulationDensityRanges());
            
            case 'household_density':
                return this.generateDensityLegend('Household Density', 'households/km²', this.getHouseholdDensityRanges());
            
            case 'total_population':
                return this.generateDensityLegend('Total Population', 'residents', this.getTotalPopulationRanges());
            
            case 'total_households':
                return this.generateDensityLegend('Total Households', 'households', this.getTotalHouseholdRanges());
            
            case 'legislative_district':
                return this.generateLegislativeLegend();
            
            case 'demographic_seniors':
                return this.generateDemographicLegend('Senior Citizens (60+)', 'seniors');
            
            case 'demographic_children':
                return this.generateDemographicLegend('Children (0-17)', 'children');
            
            case 'demographic_pwd':
                return this.generateDemographicLegend('Persons with Disabilities', 'PWDs');
            
            case 'demographic_fourps':
                return this.generateDemographicLegend('4Ps Beneficiaries', 'beneficiaries');
            
            case 'demographic_ofw':
                return this.generateDemographicLegend('Overseas Filipino Workers', 'OFWs');
            
            case 'demographic_indigenous':
                return this.generateDemographicLegend('Indigenous Population', 'residents');
            
            case 'civic_voters':
                return this.generateCivicLegend('Registered Voters', 'voters');
            
            default:
                return this.generateDefaultLegend();
        }
    }

    /**
     * Generate density-based legend (choropleth)
     */
    generateDensityLegend(title, unit, ranges) {
        const items = ranges.map(range => {
            const color = range.color;
            const label = range.max === Infinity ? 
                `${range.min.toLocaleString()}+ ${unit}` : 
                `${range.min.toLocaleString()} - ${range.max.toLocaleString()} ${unit}`;
            
            return `
                <div class="legend-item">
                    <div class="legend-color" style="background-color: ${color};"></div>
                    <span class="legend-label">${label}</span>
                </div>
            `;
        }).join('');

        return `
            <div class="legend-section">
                <h5 class="legend-section-title">${title}</h5>
                <div class="legend-items">
                    ${items}
                </div>
            </div>
            ${this.generateAdditionalInfo()}
        `;
    }

    /**
     * Generate legislative district legend
     */
    generateLegislativeLegend() {
        const districts = [
            { number: 1, color: '#e74c3c', description: 'Districts 1-2' },
            { number: 2, color: '#3498db', description: 'Districts 3-4' },
            { number: 3, color: '#2ecc71', description: 'Districts 5-6' },
            { number: 4, color: '#f39c12', description: 'Administrative' },
            { number: 5, color: '#9b59b6', description: 'Special Areas' },
            { number: 6, color: '#1abc9c', description: 'Economic Zones' }
        ];

        const items = districts.map(district => `
            <div class="legend-item">
                <div class="legend-color" style="background-color: ${district.color};"></div>
                <span class="legend-label">Legislative ${district.description}</span>
            </div>
        `).join('');

        return `
            <div class="legend-section">
                <h5 class="legend-section-title">Legislative Districts</h5>
                <div class="legend-items">
                    ${items}
                </div>
                <div class="legend-note">
                    <small>Manila is divided into 6 legislative districts with 16 administrative districts</small>
                </div>
            </div>
            ${this.generateAdditionalInfo()}
        `;
    }

    /**
     * Generate demographic legend
     */
    generateDemographicLegend(title, unit) {
        const ranges = this.getDemographicRanges();
        return this.generateDensityLegend(title, unit, ranges);
    }

    /**
     * Generate civic participation legend
     */
    generateCivicLegend(title, unit) {
        const ranges = this.getCivicRanges();
        return this.generateDensityLegend(title, unit, ranges);
    }

    /**
     * Generate default legend
     */
    generateDefaultLegend() {
        return `
            <div class="legend-section">
                <h5 class="legend-section-title">Manila Administrative Districts</h5>
                <div class="legend-items">
                    <div class="legend-item">
                        <div class="legend-color" style="background-color: #3498db;"></div>
                        <span class="legend-label">Administrative Districts</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-color district-boundary"></div>
                        <span class="legend-label">District Boundaries</span>
                    </div>
                </div>
            </div>
            ${this.generateAdditionalInfo()}
        `;
    }

    /**
     * Generate additional information section
     */
    generateAdditionalInfo() {
        return `
            <div class="legend-info">
                <div class="legend-stats">
                    <div class="stat-row">
                        <span class="stat-label">Total Districts:</span>
                        <span class="stat-value">16</span>
                    </div>
                    <div class="stat-row">
                        <span class="stat-label">Legislative Districts:</span>
                        <span class="stat-value">6</span>
                    </div>
                    <div class="stat-row">
                        <span class="stat-label">Data Source:</span>
                        <span class="stat-value">BMIS 2024</span>
                    </div>
                    ${this.roleRestricted ? `
                    <div class="stat-row">
                        <span class="stat-label">Access Level:</span>
                        <span class="stat-value">${this.getUserRoleDisplay()}</span>
                    </div>
                    ` : ''}
                </div>
                <div class="legend-interactions">
                    <div class="interaction-hint">
                        <span class="hint-icon">👆</span>
                        <span>Click districts for details</span>
                    </div>
                    <div class="interaction-hint">
                        <span class="hint-icon">🖱️</span>
                        <span>Hover for statistics</span>
                    </div>
                </div>
            </div>
        `;
    }

    /**
     * Get population density ranges with colors
     */
    getPopulationDensityRanges() {
        return [
            { min: 0, max: 5000, color: '#ffffcc' },
            { min: 5000, max: 10000, color: '#c7e9b4' },
            { min: 10000, max: 20000, color: '#7fcdbb' },
            { min: 20000, max: 40000, color: '#41b6c4' },
            { min: 40000, max: 80000, color: '#2c7fb8' },
            { min: 80000, max: Infinity, color: '#253494' }
        ];
    }

    /**
     * Get household density ranges with colors
     */
    getHouseholdDensityRanges() {
        return [
            { min: 0, max: 1000, color: '#fff5f0' },
            { min: 1000, max: 2000, color: '#fee0d2' },
            { min: 2000, max: 4000, color: '#fcbba1' },
            { min: 4000, max: 8000, color: '#fc9272' },
            { min: 8000, max: 16000, color: '#fb6a4a' },
            { min: 16000, max: Infinity, color: '#de2d26' }
        ];
    }

    /**
     * Get total population ranges with colors
     */
    getTotalPopulationRanges() {
        return [
            { min: 0, max: 20000, color: '#f7fcf0' },
            { min: 20000, max: 40000, color: '#e0f3db' },
            { min: 40000, max: 80000, color: '#ccebc5' },
            { min: 80000, max: 120000, color: '#a8ddb5' },
            { min: 120000, max: 200000, color: '#7bccc4' },
            { min: 200000, max: Infinity, color: '#2b8cbe' }
        ];
    }

    /**
     * Get total household ranges with colors
     */
    getTotalHouseholdRanges() {
        return [
            { min: 0, max: 5000, color: '#f7fcfd' },
            { min: 5000, max: 10000, color: '#e0ecf4' },
            { min: 10000, max: 20000, color: '#bfd3e6' },
            { min: 20000, max: 30000, color: '#9ebcda' },
            { min: 30000, max: 50000, color: '#8c96c6' },
            { min: 50000, max: Infinity, color: '#88419d' }
        ];
    }

    /**
     * Get demographic ranges with colors
     */
    getDemographicRanges() {
        return [
            { min: 0, max: 1000, color: '#f1eef6' },
            { min: 1000, max: 3000, color: '#d7b5d8' },
            { min: 3000, max: 5000, color: '#df65b0' },
            { min: 5000, max: 10000, color: '#dd1c77' },
            { min: 10000, max: 20000, color: '#980043' },
            { min: 20000, max: Infinity, color: '#67001f' }
        ];
    }

    /**
     * Get civic participation ranges with colors
     */
    getCivicRanges() {
        return [
            { min: 0, max: 5000, color: '#f7f4f9' },
            { min: 5000, max: 15000, color: '#e7e1ef' },
            { min: 15000, max: 30000, color: '#d4b9da' },
            { min: 30000, max: 50000, color: '#c994c7' },
            { min: 50000, max: 80000, color: '#df65b0' },
            { min: 80000, max: Infinity, color: '#e7298a' }
        ];
    }

    /**
     * Get user role display name
     */
    getUserRoleDisplay() {
        switch (this.userRole) {
            case 'super_admin':
                return 'Super Admin';
            case 'admin':
                return 'Administrator';
            case 'encoder':
                return 'Encoder (Restricted)';
            case 'approver':
                return 'Approver';
            default:
                return 'Limited Access';
        }
    }

    /**
     * Handle responsive resize with intelligent sizing
     */
    handleResponsiveResize() {
        this.map.invalidateSize();
        
        const mapContainer = this.map.getContainer();
        const screenWidth = window.innerWidth;
        const screenHeight = window.innerHeight;
        
        // Detect current breakpoint
        const newBreakpoint = this.detectBreakpoint(screenWidth);
        const orientationChanged = this.detectOrientation();
        
        // Only update if breakpoint or orientation changed
        if (newBreakpoint !== this.currentBreakpoint || orientationChanged) {
            this.updateBreakpoint(newBreakpoint, mapContainer);
            this.currentBreakpoint = newBreakpoint;
        }
        
        // Handle specific responsive adjustments
        this.adjustMapForScreen(screenWidth, screenHeight);
        
        // Update UI elements for current screen size
        this.updateUIForBreakpoint();
    }

    /**
     * Detect current breakpoint based on screen width
     */
    detectBreakpoint(width) {
        if (width < 480) return 'mobile-small';
        if (width < 768) return 'mobile';
        if (width < 1024) return 'tablet';
        if (width < 1200) return 'tablet-large';
        if (width < 1920) return 'desktop';
        return 'desktop-large';
    }

    /**
     * Detect orientation changes
     */
    detectOrientation() {
        const newOrientation = window.innerWidth > window.innerHeight ? 'landscape' : 'portrait';
        const changed = newOrientation !== this.orientationMode;
        this.orientationMode = newOrientation;
        return changed;
    }

    /**
     * Update breakpoint classes and adaptations
     */
    updateBreakpoint(breakpoint, mapContainer) {
        // Remove all breakpoint classes
        const breakpointClasses = ['mobile-small-map', 'mobile-map', 'tablet-map', 'tablet-large-map', 'desktop-map', 'desktop-large-map'];
        mapContainer.classList.remove(...breakpointClasses);
        
        // Add current breakpoint class
        mapContainer.classList.add(`${breakpoint.replace('_', '-')}-map`);
        
        // Apply breakpoint-specific adaptations
        switch (breakpoint) {
            case 'mobile-small':
                this.adaptForMobileSmall();
                break;
            case 'mobile':
                this.adaptForMobile();
                break;
            case 'tablet':
                this.adaptForTablet();
                break;
            case 'tablet-large':
                this.adaptForTabletLarge();
                break;
            case 'desktop':
                this.adaptForDesktop();
                break;
            case 'desktop-large':
                this.adaptForDesktopLarge();
                break;
        }
    }

    /**
     * Adjust map properties for current screen dimensions
     */
    adjustMapForScreen(width, height) {
        // Adjust zoom constraints based on screen size
        if (width < 480) {
            this.map.setMinZoom(10);
            this.map.setMaxZoom(16);
        } else if (width < 768) {
            this.map.setMinZoom(9);
            this.map.setMaxZoom(17);
        } else {
            this.map.setMinZoom(8);
            this.map.setMaxZoom(18);
        }
        
        // Adjust pan boundaries for small screens
        if (width < 768) {
            const bounds = this.map.getBounds();
            const center = bounds.getCenter();
            this.map.setView(center, Math.min(this.map.getZoom(), 15));
        }
        
        // Handle very small screens
        if (height < 400) {
            this.adaptForVerySmallScreen();
        }
    }

    /**
     * Update UI elements for current breakpoint
     */
    updateUIForBreakpoint() {
        // Update legend positioning
        this.updateLegend();
        
        // Update color scheme control
        this.updateColorSchemeControlForBreakpoint();
        
        // Update tooltips
        this.updateTooltipsForBreakpoint();
        
        // Update details panel
        this.updateDetailsPanelForBreakpoint();
    }

    /**
     * Handle orientation change
     */
    handleOrientationChange() {
        this.map.invalidateSize();
        
        // Adjust map view for new orientation
        const isLandscape = window.innerWidth > window.innerHeight;
        
        if (isLandscape) {
            this.adaptForLandscape();
        } else {
            this.adaptForPortrait();
        }
    }

    /**
     * Handle viewport changes (mobile address bar hiding)
     */
    handleViewportChange() {
        if (window.visualViewport) {
            this.map.invalidateSize();
        }
    }

    /**
     * Setup keyboard navigation for accessibility
     */
    setupKeyboardNavigation() {
        const mapContainer = this.map.getContainer();
        mapContainer.setAttribute('tabindex', '0');
        
        mapContainer.addEventListener('keydown', (e) => {
            this.handleKeyboardNavigation(e);
        });
    }

    /**
     * Setup touch gestures for mobile interaction
     */
    setupTouchGestures() {
        if (!('ontouchstart' in window)) return;
        
        const mapContainer = this.map.getContainer();
        let touchStartTime = 0;
        let touchStartPos = null;
        
        mapContainer.addEventListener('touchstart', (e) => {
            touchStartTime = Date.now();
            touchStartPos = {
                x: e.touches[0].clientX,
                y: e.touches[0].clientY
            };
        });
        
        mapContainer.addEventListener('touchend', (e) => {
            const touchEndTime = Date.now();
            const touchDuration = touchEndTime - touchStartTime;
            
            // Handle long press for context menu
            if (touchDuration > 800 && touchStartPos) {
                const touchEndPos = {
                    x: e.changedTouches[0].clientX,
                    y: e.changedTouches[0].clientY
                };
                
                const distance = Math.sqrt(
                    Math.pow(touchEndPos.x - touchStartPos.x, 2) +
                    Math.pow(touchEndPos.y - touchStartPos.y, 2)
                );
                
                if (distance < 10) {
                    this.handleLongPress(e);
                }
            }
        });
    }

    /**
     * Map interaction event handlers
     */
    onZoomStart(e) {
        console.log('Zoom started', e);
        this.hideDistrictTooltip();
        
        // Add zoom animation class
        this.map.getContainer().classList.add('zooming');
    }

    onZoom(e) {
        // Update UI elements based on zoom level
        const zoomLevel = this.map.getZoom();
        this.updateUIForZoomLevel(zoomLevel);
    }

    onZoomEnd(e) {
        console.log('Zoom ended', e);
        
        // Remove zoom animation class
        this.map.getContainer().classList.remove('zooming');
        
        // Trigger zoom end event
        this.triggerCustomEvent('zoomEnd', {
            zoom: this.map.getZoom(),
            center: this.map.getCenter()
        });
    }

    onMoveStart(e) {
        console.log('Move started', e);
        this.hideDistrictTooltip();
        
        // Add moving class for animations
        this.map.getContainer().classList.add('moving');
    }

    onMove(e) {
        // Update coordinates display if enabled
        this.updateCoordinatesDisplay();
    }

    onMoveEnd(e) {
        console.log('Move ended', e);
        
        // Remove moving class
        this.map.getContainer().classList.remove('moving');
        
        // Trigger custom event
        this.triggerCustomEvent('moveEnd', {
            bounds: this.map.getBounds(),
            center: this.map.getCenter()
        });
    }

    onMapClick(e) {
        console.log('Map clicked', e);
        
        // Clear any selected district
        this.clearSelection();
        
        // Hide tooltips
        this.hideDistrictTooltip();
        
        // Trigger click event
        this.triggerCustomEvent('mapClick', {
            latlng: e.latlng,
            layerPoint: e.layerPoint
        });
    }

    onMapDoubleClick(e) {
        console.log('Map double-clicked', e);
        
        // Zoom to clicked location
        this.map.setView(e.latlng, Math.min(this.map.getZoom() + 2, this.options.maxZoom));
        
        // Trigger custom event
        this.triggerCustomEvent('mapDoubleClick', {
            latlng: e.latlng
        });
    }

    onMapContextMenu(e) {
        console.log('Map right-clicked', e);
        
        // Show context menu
        this.showContextMenu(e);
        
        // Prevent browser context menu
        e.originalEvent.preventDefault();
    }

    onMapMouseMove(e) {
        // Update coordinates in real-time if enabled
        this.updateMouseCoordinates(e.latlng);
    }

    onViewReset() {
        console.log('View reset');
        
        // Refresh district boundaries if needed
        if (this.barangayLayer) {
            this.barangayLayer.redraw();
        }
    }

    onBaseLayerChange(e) {
        console.log('Base layer changed', e);
        
        // Adapt district styling for new base layer
        this.adaptDistrictStyling(e.name);
        
        // Trigger custom event
        this.triggerCustomEvent('baseLayerChange', {
            layer: e.name
        });
    }

    /**
     * Responsive adaptation methods
     */
    adaptForMobileSmall() {
        // Extra small mobile screens (< 480px)
        this.mobileMode = true;
        
        const zoomControl = this.map.zoomControl;
        if (zoomControl) {
            zoomControl.getContainer().classList.add('mobile-small-zoom-control');
        }
        
        // Disable interactions that don't work well on tiny screens
        this.map.doubleClickZoom.disable();
        this.map.scrollWheelZoom.disable();
        
        // Simplify UI for tiny screens
        this.simplifyUIForTinyScreen();
    }

    adaptForMobile() {
        // Mobile screens (480px - 768px)
        this.mobileMode = true;
        
        const zoomControl = this.map.zoomControl;
        if (zoomControl) {
            zoomControl.getContainer().classList.add('mobile-zoom-control');
        }
        
        // Disable double-click zoom on mobile to prevent conflicts
        this.map.doubleClickZoom.disable();
        
        // Enable touch-friendly interactions
        this.enableTouchInteractions();
        
        // Adjust UI elements for mobile
        this.adjustUIForMobile();
    }

    adaptForTablet() {
        // Tablet screens (768px - 1024px)
        this.mobileMode = false;
        
        const zoomControl = this.map.zoomControl;
        if (zoomControl) {
            zoomControl.getContainer().classList.add('tablet-zoom-control');
        }
        
        // Enable tablet-optimized interactions
        this.enableTabletInteractions();
        
        // Adjust UI for tablet
        this.adjustUIForTablet();
    }

    adaptForTabletLarge() {
        // Large tablet screens (1024px - 1200px)
        this.mobileMode = false;
        
        const zoomControl = this.map.zoomControl;
        if (zoomControl) {
            zoomControl.getContainer().classList.add('tablet-large-zoom-control');
        }
        
        // Enable enhanced tablet features
        this.enableLargeTabletFeatures();
    }

    adaptForDesktop() {
        // Desktop screens (1200px - 1920px)
        this.mobileMode = false;
        
        const zoomControl = this.map.zoomControl;
        if (zoomControl) {
            zoomControl.getContainer().classList.remove('mobile-zoom-control', 'tablet-zoom-control', 'mobile-small-zoom-control');
        }
        
        // Re-enable desktop interactions
        this.map.doubleClickZoom.enable();
        this.map.scrollWheelZoom.enable();
        
        // Enable desktop features
        this.enableDesktopFeatures();
        
        // Adjust UI for desktop
        this.adjustUIForDesktop();
    }

    adaptForDesktopLarge() {
        // Large desktop screens (> 1920px)
        this.mobileMode = false;
        
        // Enable enhanced desktop features
        this.enableLargeDesktopFeatures();
        
        // Optimize for large screens
        this.optimizeForLargeScreen();
    }

    adaptForLandscape() {
        // Adjust for landscape orientation
        this.map.getContainer().classList.add('landscape-mode');
    }

    adaptForPortrait() {
        // Adjust for portrait orientation
        this.map.getContainer().classList.remove('landscape-mode');
        this.map.getContainer().classList.add('portrait-mode');
    }

    /**
     * Specialized responsive helper methods
     */
    simplifyUIForTinyScreen() {
        // Hide non-essential UI elements on very small screens
        const colorSchemeControl = document.querySelector('.color-scheme-control');
        if (colorSchemeControl) {
            colorSchemeControl.style.display = 'none';
        }
        
        // Simplify legend
        const legend = document.querySelector('.legend-control');
        if (legend) {
            legend.classList.add('ultra-compact');
        }
    }

    enableTouchInteractions() {
        // Enable touch-specific interactions
        this.map.touchZoom.enable();
        this.map.tap.enable();
        
        // Adjust touch sensitivity
        if (this.map.touchZoom) {
            this.map.touchZoom.options.bounceAtZoomLimits = false;
        }
    }

    adjustUIForMobile() {
        // Mobile-specific UI adjustments
        this.adjustTooltipsForMobile();
        this.adjustLegendForMobile();
        this.adjustColorSchemeControlForMobile();
    }

    enableTabletInteractions() {
        // Tablet-optimized interactions
        this.map.doubleClickZoom.enable();
        this.map.scrollWheelZoom.enable();
        
        // Enable tablet gestures if available
        if (this.touchDevice) {
            this.map.touchZoom.enable();
        }
    }

    adjustUIForTablet() {
        // Tablet-specific UI adjustments
        this.adjustTooltipsForTablet();
        this.adjustLegendForTablet();
    }

    enableLargeTabletFeatures() {
        // Enhanced features for large tablets
        this.enableAdvancedInteractions();
    }

    enableDesktopFeatures() {
        // Desktop-specific features
        this.enableKeyboardShortcuts();
        this.enableAdvancedInteractions();
        this.enableContextMenus();
    }

    adjustUIForDesktop() {
        // Desktop UI optimizations
        this.resetUIToDefaults();
        this.enableDesktopTooltips();
    }

    enableLargeDesktopFeatures() {
        // Features for large desktop screens
        this.enableEnhancedVisualization();
        this.enableMultiPanelLayout();
    }

    optimizeForLargeScreen() {
        // Large screen optimizations
        this.adjustForHighDPI();
        this.enableDetailedViews();
    }

    adaptForVerySmallScreen() {
        // Special handling for screens < 400px height
        const mapContainer = this.map.getContainer();
        mapContainer.classList.add('very-small-screen');
        
        // Minimize UI elements
        this.minimizeUIElements();
    }

    /**
     * Helper methods for responsive UI adjustments
     */
    adjustTooltipsForMobile() {
        this.tooltipDelay = 0;
        this.tooltipDuration = 3000;
    }

    adjustTooltipsForTablet() {
        this.tooltipDelay = 100;
        this.tooltipDuration = 5000;
    }

    adjustLegendForMobile() {
        const legend = document.querySelector('.legend-control');
        if (legend) {
            legend.classList.add('mobile-optimized');
        }
    }

    adjustLegendForTablet() {
        const legend = document.querySelector('.legend-control');
        if (legend) {
            legend.classList.add('tablet-optimized');
        }
    }

    adjustColorSchemeControlForMobile() {
        const control = document.querySelector('.color-scheme-control');
        if (control) {
            control.classList.add('mobile-control');
        }
    }

    enableAdvancedInteractions() {
        this.map.boxZoom.enable();
    }

    enableKeyboardShortcuts() {
        // Desktop keyboard shortcuts - placeholder
    }

    enableContextMenus() {
        if (this.contextMenu) {
            this.contextMenu.enable();
        }
    }

    resetUIToDefaults() {
        const elements = document.querySelectorAll('.mobile-optimized, .tablet-optimized, .mobile-control');
        elements.forEach(el => {
            el.classList.remove('mobile-optimized', 'tablet-optimized', 'mobile-control');
        });
    }

    enableDesktopTooltips() {
        this.tooltipDelay = 300;
        this.tooltipDuration = 0; // No auto-hide
    }

    enableEnhancedVisualization() {
        // Enhanced visualizations for large screens - placeholder
    }

    enableMultiPanelLayout() {
        // Multi-panel layout for large screens - placeholder
    }

    adjustForHighDPI() {
        if (window.devicePixelRatio > 1) {
            this.enableHighResolution();
        }
    }

    enableDetailedViews() {
        // Detailed views for large screens - placeholder
    }

    minimizeUIElements() {
        const controls = document.querySelectorAll('.leaflet-control');
        controls.forEach(control => {
            control.classList.add('minimized');
        });
    }

    enableHighResolution() {
        // High resolution optimizations - placeholder
    }

    /**
     * Performance Optimization Methods
     */
    
    /**
     * Initialize performance optimizations
     */
    initializePerformanceOptimizations() {
        // Setup viewport-based loading
        this.setupViewportBasedLoading();
        
        // Initialize data clustering if enabled
        if (this.enableClustering) {
            this.initializeDataClustering();
        }
        
        // Setup progressive loading if enabled
        if (this.enableProgressiveLoading) {
            this.initializeProgressiveLoading();
        }
        
        // Setup performance monitoring
        this.setupPerformanceMonitoring();
        
        // Initialize render queue management
        this.initializeRenderQueue();
    }

    /**
     * Setup viewport-based data loading
     */
    setupViewportBasedLoading() {
        // Load data only for visible viewport
        this.map.on('moveend', () => {
            this.throttledLoadViewportData();
        });
        
        this.map.on('zoomend', () => {
            this.throttledLoadViewportData();
            this.updateRenderingStrategy();
        });
        
        // Throttle viewport data loading
        this.throttledLoadViewportData = this.throttle(() => {
            this.loadViewportData();
        }, 300);
    }

    /**
     * Load data for current viewport
     */
    async loadViewportData() {
        const bounds = this.map.getBounds();
        const zoom = this.map.getZoom();
        
        // Check if we already have data for this viewport
        const boundsKey = this.getBoundsKey(bounds, zoom);
        if (this.loadedDataBounds.has(boundsKey)) {
            return;
        }
        
        try {
            const startTime = performance.now();
            
            // Determine data granularity based on zoom level
            const dataGranularity = this.getDataGranularity(zoom);
            
            // Load data with progressive strategy
            const data = await this.loadDataProgressive(bounds, dataGranularity);
            
            // Cache the loaded data
            this.cacheViewportData(boundsKey, data);
            
            // Mark bounds as loaded
            this.loadedDataBounds.set(boundsKey, Date.now());
            
            // Update rendering with new data
            this.scheduleRender(() => {
                this.updateMapWithData(data, bounds);
            });
            
            const loadTime = performance.now() - startTime;
            this.trackPerformanceMetric('viewport_load_time', loadTime);
            
        } catch (error) {
            console.error('Failed to load viewport data:', error);
        }
    }

    /**
     * Initialize data clustering system
     */
    initializeDataClustering() {
        this.clusterGroups = new Map();
        this.clusterMarkers = new Map();
        
        // Setup zoom-based cluster management
        this.map.on('zoomend', () => {
            this.updateClusters();
        });
    }

    /**
     * Initialize progressive loading system
     */
    initializeProgressiveLoading() {
        this.loadingPriorities = {
            critical: [],
            high: [],
            medium: [],
            low: []
        };
        
        // Start progressive loading worker
        this.startProgressiveLoader();
    }

    /**
     * Setup performance monitoring
     */
    setupPerformanceMonitoring() {
        this.performanceMetrics = {
            renderTime: [],
            loadTime: [],
            memoryUsage: [],
            frameRate: []
        };
        
        // Monitor render performance
        this.startRenderMonitoring();
        
        // Monitor memory usage
        this.startMemoryMonitoring();
    }

    /**
     * Initialize render queue management
     */
    initializeRenderQueue() {
        this.renderQueue = [];
        this.isRendering = false;
        
        // Start render loop
        this.startRenderLoop();
    }

    /**
     * Get data granularity based on zoom level
     */
    getDataGranularity(zoom) {
        if (zoom <= 10) return 'district';
        if (zoom <= 13) return 'barangay';
        if (zoom <= 15) return 'detailed';
        return 'full';
    }

    /**
     * Load data with progressive strategy
     */
    async loadDataProgressive(bounds, granularity) {
        const cacheKey = `${this.getBoundsKey(bounds)}_${granularity}`;
        
        // Check cache first
        if (this.dataCache.has(cacheKey)) {
            const cached = this.dataCache.get(cacheKey);
            if (Date.now() - cached.timestamp < this.cacheTimeout) {
                return cached.data;
            }
        }
        
        // Load data from API
        const response = await fetch('/map/data', {
            method: 'GET',
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
            }
        });
        
        if (!response.ok) {
            throw new Error(`Failed to load progressive data: ${response.status}`);
        }
        
        const data = await response.json();
        
        // Cache the data
        this.dataCache.set(cacheKey, {
            data: data,
            timestamp: Date.now()
        });
        
        return data;
    }

    /**
     * Update map with new data
     */
    updateMapWithData(data, bounds) {
        const startTime = performance.now();
        
        // Clear existing data outside viewport
        this.clearOutOfViewportData(bounds);
        
        // Apply clustering if enabled
        if (this.enableClustering && data.markers && data.markers.length > this.maxMarkersPerView) {
            this.renderClustered(data.markers, bounds);
        } else {
            this.renderDirect(data, bounds);
        }
        
        const renderTime = performance.now() - startTime;
        this.trackPerformanceMetric('render_time', renderTime);
    }

    /**
     * Render data with clustering
     */
    renderClustered(markers, bounds) {
        const zoom = this.map.getZoom();
        const clusters = this.createClusters(markers, zoom);
        
        // Render clusters
        clusters.forEach(cluster => {
            if (cluster.markers.length === 1) {
                this.renderSingleMarker(cluster.markers[0]);
            } else {
                this.renderClusterMarker(cluster);
            }
        });
    }

    /**
     * Create clusters from markers
     */
    createClusters(markers, zoom) {
        const clusters = [];
        const processed = new Set();
        const radius = this.clusterRadius / Math.pow(2, zoom - 10);
        
        markers.forEach((marker, index) => {
            if (processed.has(index)) return;
            
            const cluster = {
                center: marker.position,
                markers: [marker],
                bounds: L.latLngBounds([marker.position])
            };
            
            // Find nearby markers
            markers.forEach((otherMarker, otherIndex) => {
                if (otherIndex === index || processed.has(otherIndex)) return;
                
                const distance = this.calculateDistance(marker.position, otherMarker.position);
                if (distance <= radius) {
                    cluster.markers.push(otherMarker);
                    cluster.bounds.extend(otherMarker.position);
                    processed.add(otherIndex);
                }
            });
            
            processed.add(index);
            clusters.push(cluster);
        });
        
        return clusters;
    }

    /**
     * Schedule render operation
     */
    scheduleRender(renderFunction) {
        this.renderQueue.push({
            function: renderFunction,
            timestamp: Date.now(),
            priority: 'normal'
        });
        
        if (!this.isRendering) {
            this.processRenderQueue();
        }
    }

    /**
     * Process render queue
     */
    processRenderQueue() {
        if (this.renderQueue.length === 0) {
            this.isRendering = false;
            return;
        }
        
        this.isRendering = true;
        const now = Date.now();
        
        // Skip frame if too soon since last render
        if (now - this.lastRenderTime < this.frameSkipThreshold) {
            requestAnimationFrame(() => this.processRenderQueue());
            return;
        }
        
        // Process one render operation per frame
        const renderOp = this.renderQueue.shift();
        if (renderOp) {
            try {
                renderOp.function();
            } catch (error) {
                console.error('Render operation failed:', error);
            }
        }
        
        this.lastRenderTime = now;
        
        // Continue processing queue
        if (this.renderQueue.length > 0) {
            requestAnimationFrame(() => this.processRenderQueue());
        } else {
            this.isRendering = false;
        }
    }

    /**
     * Clear data outside viewport
     */
    clearOutOfViewportData(currentBounds) {
        const expandedBounds = this.expandBounds(currentBounds, 1.5);
        
        // Clear cached data outside expanded bounds
        for (const [key, timestamp] of this.loadedDataBounds.entries()) {
            const bounds = this.parseBoundsKey(key);
            if (!this.boundsIntersect(bounds, expandedBounds)) {
                this.loadedDataBounds.delete(key);
                this.clearMarkersInBounds(bounds);
            }
        }
        
        // Clean old cache entries
        const maxAge = this.cacheTimeout;
        const now = Date.now();
        for (const [key, cached] of this.dataCache.entries()) {
            if (now - cached.timestamp > maxAge) {
                this.dataCache.delete(key);
            }
        }
    }

    /**
     * Start progressive loader
     */
    startProgressiveLoader() {
        const processNext = () => {
            // Process priority queues in order
            const priorities = ['critical', 'high', 'medium', 'low'];
            
            for (const priority of priorities) {
                if (this.loadingPriorities[priority].length > 0) {
                    const task = this.loadingPriorities[priority].shift();
                    this.executeLoadingTask(task);
                    break;
                }
            }
            
            // Continue processing
            setTimeout(processNext, 50);
        };
        
        processNext();
    }

    /**
     * Execute loading task
     */
    async executeLoadingTask(task) {
        try {
            await task.execute();
        } catch (error) {
            console.error('Loading task failed:', error);
            if (task.retry && task.retryCount < 3) {
                task.retryCount = (task.retryCount || 0) + 1;
                this.loadingPriorities.medium.push(task);
            }
        }
    }

    /**
     * Track performance metrics
     */
    trackPerformanceMetric(metric, value) {
        if (!this.performanceMetrics[metric]) {
            this.performanceMetrics[metric] = [];
        }
        
        this.performanceMetrics[metric].push({
            value: value,
            timestamp: Date.now()
        });
        
        // Keep only recent metrics (last 100 entries)
        if (this.performanceMetrics[metric].length > 100) {
            this.performanceMetrics[metric] = this.performanceMetrics[metric].slice(-100);
        }
        
        // Log performance warnings
        this.checkPerformanceThresholds(metric, value);
    }

    /**
     * Check performance thresholds
     */
    checkPerformanceThresholds(metric, value) {
        const thresholds = {
            render_time: 50, // 50ms
            viewport_load_time: 1000, // 1 second
            memory_usage: 100 * 1024 * 1024 // 100MB
        };
        
        if (thresholds[metric] && value > thresholds[metric]) {
            console.warn(`Performance threshold exceeded for ${metric}: ${value}`);
            this.optimizePerformance(metric);
        }
    }

    /**
     * Optimize performance based on metrics
     */
    optimizePerformance(metric) {
        switch (metric) {
            case 'render_time':
                this.reduceRenderComplexity();
                break;
            case 'viewport_load_time':
                this.optimizeDataLoading();
                break;
            case 'memory_usage':
                this.clearExcessiveCache();
                break;
        }
    }

    /**
     * Reduce render complexity
     */
    reduceRenderComplexity() {
        // Increase cluster radius
        this.clusterRadius = Math.min(this.clusterRadius * 1.2, 150);
        
        // Reduce max markers per view
        this.maxMarkersPerView = Math.max(this.maxMarkersPerView * 0.8, 100);
        
        console.log('Reduced render complexity for better performance');
    }

    /**
     * Optimize data loading
     */
    optimizeDataLoading() {
        // Increase cache timeout
        this.cacheTimeout = Math.min(this.cacheTimeout * 1.5, 900000); // Max 15 minutes
        
        // Switch to lower granularity at current zoom
        const currentZoom = this.map.getZoom();
        if (currentZoom > 13) {
            this.map.setZoom(Math.max(currentZoom - 1, 10));
        }
        
        console.log('Optimized data loading for better performance');
    }

    /**
     * Clear excessive cache
     */
    clearExcessiveCache() {
        // Clear oldest half of cache entries
        const entries = Array.from(this.dataCache.entries());
        entries.sort((a, b) => a[1].timestamp - b[1].timestamp);
        
        const halfPoint = Math.floor(entries.length / 2);
        for (let i = 0; i < halfPoint; i++) {
            this.dataCache.delete(entries[i][0]);
        }
        
        // Clear old viewport bounds
        const now = Date.now();
        for (const [key, timestamp] of this.loadedDataBounds.entries()) {
            if (now - timestamp > this.cacheTimeout / 2) {
                this.loadedDataBounds.delete(key);
            }
        }
        
        console.log('Cleared excessive cache for memory optimization');
    }

    /**
     * Utility methods for performance optimization
     */
    getBoundsKey(bounds, zoom = null) {
        const z = zoom || this.map.getZoom();
        return `${bounds.getNorth().toFixed(6)}_${bounds.getSouth().toFixed(6)}_${bounds.getEast().toFixed(6)}_${bounds.getWest().toFixed(6)}_${z}`;
    }

    parseBoundsKey(key) {
        const [north, south, east, west] = key.split('_').map(Number);
        return L.latLngBounds([[south, west], [north, east]]);
    }

    expandBounds(bounds, factor) {
        const center = bounds.getCenter();
        const ne = bounds.getNorthEast();
        const sw = bounds.getSouthWest();
        
        const latDiff = (ne.lat - sw.lat) * (factor - 1) / 2;
        const lngDiff = (ne.lng - sw.lng) * (factor - 1) / 2;
        
        return L.latLngBounds([
            [sw.lat - latDiff, sw.lng - lngDiff],
            [ne.lat + latDiff, ne.lng + lngDiff]
        ]);
    }

    boundsIntersect(bounds1, bounds2) {
        return bounds1.intersects(bounds2);
    }

    calculateDistance(latlng1, latlng2) {
        return L.latLng(latlng1).distanceTo(L.latLng(latlng2));
    }

    throttle(func, delay) {
        let timeoutId;
        let lastExecTime = 0;
        return function (...args) {
            const currentTime = Date.now();
            
            if (currentTime - lastExecTime > delay) {
                func.apply(this, args);
                lastExecTime = currentTime;
            } else {
                clearTimeout(timeoutId);
                timeoutId = setTimeout(() => {
                    func.apply(this, args);
                    lastExecTime = Date.now();
                }, delay - (currentTime - lastExecTime));
            }
        };
    }

    /**
     * Additional performance-related methods
     */
    
    updateRenderingStrategy() {
        const zoom = this.map.getZoom();
        
        // Adjust rendering strategy based on zoom level
        if (zoom <= 10) {
            this.performanceMode = 'low';
            this.maxMarkersPerView = 200;
        } else if (zoom <= 13) {
            this.performanceMode = 'medium';
            this.maxMarkersPerView = 500;
        } else {
            this.performanceMode = 'high';
            this.maxMarkersPerView = 1000;
        }
    }

    cacheViewportData(key, data) {
        this.dataCache.set(key, {
            data: data,
            timestamp: Date.now()
        });
    }

    updateClusters() {
        // Update existing clusters based on new zoom level
        const zoom = this.map.getZoom();
        
        this.clusterGroups.forEach((group, key) => {
            if (zoom > 15) {
                // High zoom - show individual markers
                this.expandCluster(group);
            } else if (zoom < 12) {
                // Low zoom - increase clustering
                this.compactCluster(group);
            }
        });
    }

    expandCluster(clusterGroup) {
        // Expand cluster to show individual markers
        clusterGroup.markers.forEach(marker => {
            this.renderSingleMarker(marker);
        });
    }

    compactCluster(clusterGroup) {
        // Compact individual markers into cluster
        if (clusterGroup.markers.length > 1) {
            this.renderClusterMarker(clusterGroup);
        }
    }

    renderSingleMarker(marker) {
        // Implementation for rendering single marker
        console.log('Rendering single marker:', marker);
    }

    renderClusterMarker(cluster) {
        // Implementation for rendering cluster marker
        console.log('Rendering cluster with', cluster.markers.length, 'markers');
    }

    renderDirect(data, bounds) {
        // Direct rendering without clustering
        if (data.districts) {
            data.districts.forEach(district => {
                this.renderDistrictDirect(district);
            });
        }
    }

    renderDistrictDirect(district) {
        // Render district data directly
        console.log('Rendering district:', district.name);
    }

    clearMarkersInBounds(bounds) {
        // Clear markers within specified bounds
        console.log('Clearing markers in bounds:', bounds);
    }

    startRenderMonitoring() {
        // Monitor rendering performance
        const observer = new PerformanceObserver((list) => {
            for (const entry of list.getEntries()) {
                if (entry.name.includes('render')) {
                    this.trackPerformanceMetric('renderTime', entry.duration);
                }
            }
        });
        
        if (typeof PerformanceObserver !== 'undefined') {
            try {
                observer.observe({ entryTypes: ['measure'] });
            } catch (e) {
                console.log('Performance monitoring not available');
            }
        }
    }

    startMemoryMonitoring() {
        // Monitor memory usage if available
        if (performance.memory) {
            setInterval(() => {
                const memoryUsage = performance.memory.usedJSHeapSize;
                this.trackPerformanceMetric('memory_usage', memoryUsage);
            }, 10000); // Check every 10 seconds
        }
    }

    startRenderLoop() {
        // Start the main render loop for queued operations
        const processRenderLoop = () => {
            if (this.renderQueue.length > 0 && !this.isRendering) {
                this.processRenderQueue();
            }
            requestAnimationFrame(processRenderLoop);
        };
        
        processRenderLoop();
    }

    /**
     * Export Functionality Methods
     */
    
    /**
     * Initialize export functionality
     */
    initializeExportFunctionality() {
        // Create export control if enabled
        this.createExportControl();
        
        // Load required libraries for export
        this.loadExportLibraries();
        
        // Setup export event handlers
        this.setupExportEventHandlers();
    }

    /**
     * Create export control UI
     */
    createExportControl() {
        const ExportControl = L.Control.extend({
            onAdd: (map) => {
                const container = L.DomUtil.create('div', 'export-control leaflet-bar leaflet-control');
                container.innerHTML = `
                    <div class="export-header">
                        <button class="export-toggle" title="Export Map">
                            <svg class="export-icon" width="16" height="16" viewBox="0 0 24 24">
                                <path fill="currentColor" d="M14,2H6A2,2 0 0,0 4,4V20A2,2 0 0,0 6,22H18A2,2 0 0,0 20,20V8L14,2M18,20H6V4H13V9H18V20Z"/>
                            </svg>
                        </button>
                    </div>
                    <div class="export-content" style="display: none;">
                        <div class="export-section">
                            <label class="export-label">Format</label>
                            <select class="export-format">
                                <option value="png">PNG Image</option>
                                <option value="pdf">PDF Document</option>
                                <option value="jpeg">JPEG Image</option>
                                <option value="svg">SVG Vector</option>
                            </select>
                        </div>
                        <div class="export-section">
                            <label class="export-label">Quality</label>
                            <select class="export-quality">
                                <option value="high">High (300 DPI)</option>
                                <option value="medium">Medium (150 DPI)</option>
                                <option value="low">Low (72 DPI)</option>
                            </select>
                        </div>
                        <div class="export-section">
                            <label class="export-label">Template</label>
                            <select class="export-template">
                                <option value="standard">Standard Map</option>
                                <option value="presentation">Presentation</option>
                                <option value="report">Government Report</option>
                                <option value="poster">Large Format Poster</option>
                            </select>
                        </div>
                        <div class="export-section">
                            <label class="export-label">Paper Size (PDF)</label>
                            <select class="export-paper-size">
                                <option value="a4">A4</option>
                                <option value="a3">A3</option>
                                <option value="letter">Letter</option>
                                <option value="legal">Legal</option>
                                <option value="tabloid">Tabloid</option>
                            </select>
                        </div>
                        <div class="export-section">
                            <label class="export-label">Orientation (PDF)</label>
                            <select class="export-orientation">
                                <option value="landscape">Landscape</option>
                                <option value="portrait">Portrait</option>
                            </select>
                        </div>
                        <div class="export-section">
                            <div class="export-options">
                                <label class="export-checkbox">
                                    <input type="checkbox" class="include-legend" checked>
                                    Include Legend
                                </label>
                                <label class="export-checkbox">
                                    <input type="checkbox" class="include-scale" checked>
                                    Include Scale
                                </label>
                                <label class="export-checkbox">
                                    <input type="checkbox" class="include-metadata" checked>
                                    Include Metadata
                                </label>
                                <label class="export-checkbox">
                                    <input type="checkbox" class="include-timestamp">
                                    Include Timestamp
                                </label>
                            </div>
                        </div>
                        <div class="export-section">
                            <button class="export-preview-btn">Preview</button>
                            <button class="export-download-btn primary">Export</button>
                        </div>
                        <div class="export-progress" style="display: none;">
                            <div class="export-progress-bar"></div>
                            <div class="export-progress-text">Preparing export...</div>
                        </div>
                    </div>
                `;
                
                return container;
            },

            onRemove: () => {
                // Cleanup
            }
        });

        this.exportControl = new ExportControl({ position: 'topright' });
        this.exportControl.addTo(this.map);
    }

    /**
     * Setup export event handlers
     */
    setupExportEventHandlers() {
        const exportControl = document.querySelector('.export-control');
        if (!exportControl) return;

        // Toggle export panel
        const toggleBtn = exportControl.querySelector('.export-toggle');
        const content = exportControl.querySelector('.export-content');
        
        toggleBtn.addEventListener('click', (e) => {
            e.preventDefault();
            const isVisible = content.style.display !== 'none';
            content.style.display = isVisible ? 'none' : 'block';
            toggleBtn.classList.toggle('active', !isVisible);
        });

        // Handle export settings changes
        this.setupExportSettingsHandlers(exportControl);

        // Handle export actions
        this.setupExportActionHandlers(exportControl);
    }

    /**
     * Setup export settings handlers
     */
    setupExportSettingsHandlers(exportControl) {
        const formatSelect = exportControl.querySelector('.export-format');
        const qualitySelect = exportControl.querySelector('.export-quality');
        const templateSelect = exportControl.querySelector('.export-template');
        const paperSizeSelect = exportControl.querySelector('.export-paper-size');
        const orientationSelect = exportControl.querySelector('.export-orientation');

        formatSelect.addEventListener('change', (e) => {
            this.currentExportSettings.format = e.target.value;
            this.updateExportUIVisibility();
        });

        qualitySelect.addEventListener('change', (e) => {
            this.currentExportSettings.quality = e.target.value;
        });

        templateSelect.addEventListener('change', (e) => {
            this.currentExportSettings.template = e.target.value;
        });

        paperSizeSelect.addEventListener('change', (e) => {
            this.currentExportSettings.paperSize = e.target.value;
        });

        orientationSelect.addEventListener('change', (e) => {
            this.currentExportSettings.orientation = e.target.value;
        });

        // Handle checkboxes
        const checkboxes = exportControl.querySelectorAll('input[type="checkbox"]');
        checkboxes.forEach(checkbox => {
            checkbox.addEventListener('change', (e) => {
                const setting = e.target.className.replace('-', '');
                this.currentExportSettings[setting] = e.target.checked;
            });
        });
    }

    /**
     * Setup export action handlers
     */
    setupExportActionHandlers(exportControl) {
        const previewBtn = exportControl.querySelector('.export-preview-btn');
        const downloadBtn = exportControl.querySelector('.export-download-btn');

        previewBtn.addEventListener('click', (e) => {
            e.preventDefault();
            this.showExportPreview();
        });

        downloadBtn.addEventListener('click', (e) => {
            e.preventDefault();
            this.exportMap();
        });
    }

    /**
     * Update export UI visibility based on format
     */
    updateExportUIVisibility() {
        const exportControl = document.querySelector('.export-control');
        const paperSizeSection = exportControl.querySelector('.export-paper-size').closest('.export-section');
        const orientationSection = exportControl.querySelector('.export-orientation').closest('.export-section');

        const isPDF = this.currentExportSettings.format === 'pdf';
        paperSizeSection.style.display = isPDF ? 'block' : 'none';
        orientationSection.style.display = isPDF ? 'block' : 'none';
    }

    /**
     * Load required export libraries
     */
    async loadExportLibraries() {
        // Load html2canvas for raster exports
        if (!window.html2canvas) {
            await this.loadScript('https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js');
        }

        // Load jsPDF for PDF exports
        if (!window.jsPDF) {
            await this.loadScript('https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js');
        }

        // Load dom-to-image as backup for complex exports
        if (!window.domtoimage) {
            await this.loadScript('https://cdnjs.cloudflare.com/ajax/libs/dom-to-image/0.5.2/dom-to-image.min.js');
        }
    }

    /**
     * Load external script
     */
    loadScript(src) {
        return new Promise((resolve, reject) => {
            const script = document.createElement('script');
            script.src = src;
            script.onload = resolve;
            script.onerror = reject;
            document.head.appendChild(script);
        });
    }

    /**
     * Show export preview
     */
    async showExportPreview() {
        try {
            this.showExportProgress('Generating preview...');
            
            // Create preview canvas
            const previewCanvas = await this.generateMapCanvas(true);
            
            // Show preview modal
            this.showPreviewModal(previewCanvas);
            
            this.hideExportProgress();
        } catch (error) {
            console.error('Preview generation failed:', error);
            this.showExportError('Failed to generate preview');
        }
    }

    /**
     * Export map with current settings
     */
    async exportMap() {
        try {
            this.showExportProgress('Preparing export...');
            
            const format = this.currentExportSettings.format;
            const template = this.currentExportSettings.template;
            
            let exportData;
            
            switch (format) {
                case 'png':
                case 'jpeg':
                    exportData = await this.exportAsImage(format);
                    break;
                case 'pdf':
                    exportData = await this.exportAsPDF();
                    break;
                case 'svg':
                    exportData = await this.exportAsSVG();
                    break;
                default:
                    throw new Error(`Unsupported export format: ${format}`);
            }
            
            // Download the file
            this.downloadExportFile(exportData, format);
            
            this.hideExportProgress();
            this.showExportSuccess();
            
        } catch (error) {
            console.error('Export failed:', error);
            this.showExportError(`Export failed: ${error.message}`);
        }
    }

    /**
     * Export as image (PNG/JPEG)
     */
    async exportAsImage(format) {
        this.showExportProgress('Generating image...');
        
        // Prepare map for export
        const exportContainer = await this.prepareMapForExport();
        
        // Generate high-quality canvas
        const canvas = await html2canvas(exportContainer, {
            useCORS: true,
            allowTaint: true,
            scale: this.getExportScale(),
            width: this.getExportWidth(),
            height: this.getExportHeight(),
            backgroundColor: '#ffffff'
        });
        
        // Convert to desired format
        const mimeType = format === 'jpeg' ? 'image/jpeg' : 'image/png';
        const quality = this.getImageQuality();
        
        return canvas.toDataURL(mimeType, quality);
    }

    /**
     * Export as PDF
     */
    async exportAsPDF() {
        this.showExportProgress('Generating PDF...');
        
        const { jsPDF } = window.jsPDF;
        const orientation = this.currentExportSettings.orientation;
        const paperSize = this.currentExportSettings.paperSize.toUpperCase();
        
        // Create PDF document
        const pdf = new jsPDF({
            orientation: orientation,
            unit: 'mm',
            format: paperSize
        });
        
        // Get PDF dimensions
        const pdfWidth = pdf.internal.pageSize.getWidth();
        const pdfHeight = pdf.internal.pageSize.getHeight();
        
        // Generate map canvas
        const mapCanvas = await this.generateMapCanvas(false);
        const mapImage = mapCanvas.toDataURL('image/jpeg', 0.95);
        
        // Apply template
        await this.applyPDFTemplate(pdf, mapImage, pdfWidth, pdfHeight);
        
        return pdf.output('datauristring');
    }

    /**
     * Export as SVG
     */
    async exportAsSVG() {
        this.showExportProgress('Generating SVG...');
        
        // Create SVG container
        const svgContainer = this.createSVGContainer();
        
        // Convert map elements to SVG
        await this.convertMapToSVG(svgContainer);
        
        // Add metadata and styling
        this.addSVGMetadata(svgContainer);
        
        return 'data:image/svg+xml;base64,' + btoa(svgContainer.outerHTML);
    }

    /**
     * Apply PDF template
     */
    async applyPDFTemplate(pdf, mapImage, pdfWidth, pdfHeight) {
        const template = this.currentExportSettings.template;
        
        switch (template) {
            case 'standard':
                await this.applyStandardTemplate(pdf, mapImage, pdfWidth, pdfHeight);
                break;
            case 'presentation':
                await this.applyPresentationTemplate(pdf, mapImage, pdfWidth, pdfHeight);
                break;
            case 'report':
                await this.applyReportTemplate(pdf, mapImage, pdfWidth, pdfHeight);
                break;
            case 'poster':
                await this.applyPosterTemplate(pdf, mapImage, pdfWidth, pdfHeight);
                break;
        }
    }

    /**
     * Apply standard template
     */
    async applyStandardTemplate(pdf, mapImage, pdfWidth, pdfHeight) {
        const margin = 10;
        const headerHeight = 15;
        const footerHeight = 10;
        
        // Add header
        if (this.currentExportSettings.includeMetadata) {
            pdf.setFontSize(14);
            pdf.setFont(undefined, 'bold');
            pdf.text('Manila Barangay Information System - District Map', margin, margin + 10);
            
            pdf.setFontSize(10);
            pdf.setFont(undefined, 'normal');
            pdf.text(`Generated: ${new Date().toLocaleString()}`, margin, margin + 20);
        }
        
        // Calculate map area
        const mapY = margin + headerHeight + 5;
        const mapHeight = pdfHeight - margin - headerHeight - footerHeight - 10;
        const mapWidth = pdfWidth - (margin * 2);
        
        // Add map image
        pdf.addImage(mapImage, 'JPEG', margin, mapY, mapWidth, mapHeight);
        
        // Add legend if enabled
        if (this.currentExportSettings.includeLegend) {
            await this.addPDFLegend(pdf, pdfWidth - 60, mapY + 10);
        }
        
        // Add scale if enabled
        if (this.currentExportSettings.includeScale) {
            this.addPDFScale(pdf, margin, pdfHeight - margin - 5);
        }
        
        // Add footer
        pdf.setFontSize(8);
        pdf.text('Manila City Government - Barangay Management Information System', 
                 margin, pdfHeight - margin);
    }

    /**
     * Apply presentation template
     */
    async applyPresentationTemplate(pdf, mapImage, pdfWidth, pdfHeight) {
        // Clean, minimal design for presentations
        const margin = 5;
        
        // Add title
        pdf.setFontSize(18);
        pdf.setFont(undefined, 'bold');
        pdf.text('Manila District Overview', pdfWidth / 2, margin + 12, { align: 'center' });
        
        // Full-width map
        const mapY = margin + 20;
        const mapHeight = pdfHeight - margin - 30;
        const mapWidth = pdfWidth - (margin * 2);
        
        pdf.addImage(mapImage, 'JPEG', margin, mapY, mapWidth, mapHeight);
        
        // Minimal legend in corner
        if (this.currentExportSettings.includeLegend) {
            await this.addCompactPDFLegend(pdf, pdfWidth - 50, mapY + 5);
        }
    }

    /**
     * Apply government report template
     */
    async applyReportTemplate(pdf, mapImage, pdfWidth, pdfHeight) {
        const margin = 15;
        const headerHeight = 40;
        const footerHeight = 20;
        
        // Official header
        pdf.setFillColor(0, 51, 102); // Manila blue
        pdf.rect(0, 0, pdfWidth, headerHeight, 'F');
        
        pdf.setTextColor(255, 255, 255);
        pdf.setFontSize(16);
        pdf.setFont(undefined, 'bold');
        pdf.text('CITY OF MANILA', pdfWidth / 2, 15, { align: 'center' });
        
        pdf.setFontSize(12);
        pdf.text('Barangay Management Information System', pdfWidth / 2, 25, { align: 'center' });
        
        pdf.setFontSize(10);
        pdf.text('District Population and Household Distribution Map', pdfWidth / 2, 35, { align: 'center' });
        
        // Reset text color
        pdf.setTextColor(0, 0, 0);
        
        // Map area
        const mapY = headerHeight + 10;
        const mapHeight = pdfHeight - headerHeight - footerHeight - 20;
        const mapWidth = pdfWidth - (margin * 2);
        
        pdf.addImage(mapImage, 'JPEG', margin, mapY, mapWidth, mapHeight);
        
        // Detailed legend
        if (this.currentExportSettings.includeLegend) {
            await this.addDetailedPDFLegend(pdf, margin, mapY + mapHeight + 5);
        }
        
        // Official footer
        const footerY = pdfHeight - footerHeight;
        pdf.setFillColor(240, 240, 240);
        pdf.rect(0, footerY, pdfWidth, footerHeight, 'F');
        
        pdf.setFontSize(8);
        pdf.text(`Report Generated: ${new Date().toLocaleString()}`, margin, footerY + 8);
        pdf.text('Manila City Government - Office of the City Mayor', margin, footerY + 14);
        
        // Page number
        pdf.text('Page 1', pdfWidth - margin, footerY + 8, { align: 'right' });
    }

    /**
     * Show export progress
     */
    showExportProgress(message) {
        const progressDiv = document.querySelector('.export-progress');
        const progressText = document.querySelector('.export-progress-text');
        
        if (progressDiv && progressText) {
            progressText.textContent = message;
            progressDiv.style.display = 'block';
        }
    }

    /**
     * Hide export progress
     */
    hideExportProgress() {
        const progressDiv = document.querySelector('.export-progress');
        if (progressDiv) {
            progressDiv.style.display = 'none';
        }
    }

    /**
     * Show export success message
     */
    showExportSuccess() {
        // Show success notification
        this.showNotification('Map exported successfully!', 'success');
    }

    /**
     * Show export error
     */
    showExportError(message) {
        this.hideExportProgress();
        this.showNotification(message, 'error');
    }

    /**
     * Download export file
     */
    downloadExportFile(dataUri, format) {
        const link = document.createElement('a');
        const timestamp = new Date().toISOString().slice(0, 19).replace(/:/g, '-');
        const filename = `manila-map-${timestamp}.${format}`;
        
        link.download = filename;
        link.href = dataUri;
        link.click();
    }

    /**
     * Helper methods for export functionality
     */
    getExportScale() {
        const quality = this.currentExportSettings.quality;
        switch (quality) {
            case 'high': return 3;
            case 'medium': return 2;
            case 'low': return 1;
            default: return 2;
        }
    }

    getExportWidth() {
        const quality = this.currentExportSettings.quality;
        switch (quality) {
            case 'high': return 3000;
            case 'medium': return 1920;
            case 'low': return 1280;
            default: return 1920;
        }
    }

    getExportHeight() {
        const quality = this.currentExportSettings.quality;
        switch (quality) {
            case 'high': return 2000;
            case 'medium': return 1080;
            case 'low': return 720;
            default: return 1080;
        }
    }

    getImageQuality() {
        const quality = this.currentExportSettings.quality;
        switch (quality) {
            case 'high': return 0.95;
            case 'medium': return 0.8;
            case 'low': return 0.6;
            default: return 0.8;
        }
    }

    /**
     * Show notification
     */
    showNotification(message, type = 'info') {
        // Create notification element
        const notification = document.createElement('div');
        notification.className = `map-notification ${type}`;
        notification.textContent = message;
        
        // Add to map container
        const mapContainer = this.map.getContainer();
        mapContainer.appendChild(notification);
        
        // Auto-hide after 3 seconds
        setTimeout(() => {
            if (notification.parentNode) {
                notification.parentNode.removeChild(notification);
            }
        }, 3000);
    }

    /**
     * Additional export helper methods
     */
    
    async prepareMapForExport() {
        // Clone the map container for export preparation
        const mapContainer = this.map.getContainer();
        const exportContainer = mapContainer.cloneNode(true);
        
        // Hide UI elements that shouldn't be in export
        const uiElements = exportContainer.querySelectorAll('.leaflet-control, .export-control, .performance-indicator');
        uiElements.forEach(el => el.style.display = 'none');
        
        // Apply export-specific styling
        exportContainer.classList.add('export-mode');
        
        return exportContainer;
    }

    async generateMapCanvas(isPreview = false) {
        const mapContainer = this.map.getContainer();
        const scale = isPreview ? 1 : this.getExportScale();
        const width = isPreview ? 800 : this.getExportWidth();
        const height = isPreview ? 600 : this.getExportHeight();
        
        return await html2canvas(mapContainer, {
            useCORS: true,
            allowTaint: true,
            scale: scale,
            width: width,
            height: height,
            backgroundColor: '#ffffff',
            logging: false,
            removeContainer: true
        });
    }

    showPreviewModal(canvas) {
        // Create modal overlay
        const modal = document.createElement('div');
        modal.className = 'export-preview-modal';
        modal.innerHTML = `
            <div class="export-preview-content">
                <div class="export-preview-header">
                    <h3>Export Preview</h3>
                    <button class="export-preview-close">&times;</button>
                </div>
                <div class="export-preview-body">
                    <div class="export-preview-image"></div>
                </div>
                <div class="export-preview-footer">
                    <button class="export-preview-cancel">Cancel</button>
                    <button class="export-preview-proceed primary">Proceed with Export</button>
                </div>
            </div>
        `;
        
        // Add canvas to preview
        const previewBody = modal.querySelector('.export-preview-image');
        previewBody.appendChild(canvas);
        
        // Add event handlers
        const closeBtn = modal.querySelector('.export-preview-close');
        const cancelBtn = modal.querySelector('.export-preview-cancel');
        const proceedBtn = modal.querySelector('.export-preview-proceed');
        
        closeBtn.onclick = cancelBtn.onclick = () => {
            document.body.removeChild(modal);
        };
        
        proceedBtn.onclick = () => {
            document.body.removeChild(modal);
            this.exportMap();
        };
        
        // Show modal
        document.body.appendChild(modal);
    }

    createSVGContainer() {
        const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
        svg.setAttribute('width', this.getExportWidth());
        svg.setAttribute('height', this.getExportHeight());
        svg.setAttribute('viewBox', `0 0 ${this.getExportWidth()} ${this.getExportHeight()}`);
        return svg;
    }

    async convertMapToSVG(svgContainer) {
        // This is a simplified SVG conversion
        // In a full implementation, you'd convert each map layer to SVG elements
        const mapBounds = this.map.getBounds();
        const centerPoint = this.map.getCenter();
        
        // Add a placeholder rect for now
        const rect = document.createElementNS('http://www.w3.org/2000/svg', 'rect');
        rect.setAttribute('width', '100%');
        rect.setAttribute('height', '100%');
        rect.setAttribute('fill', '#f0f8ff');
        rect.setAttribute('stroke', '#333');
        rect.setAttribute('stroke-width', '2');
        
        svgContainer.appendChild(rect);
        
        // Add map title
        const title = document.createElementNS('http://www.w3.org/2000/svg', 'text');
        title.setAttribute('x', '50%');
        title.setAttribute('y', '30');
        title.setAttribute('text-anchor', 'middle');
        title.setAttribute('font-family', 'Arial, sans-serif');
        title.setAttribute('font-size', '24');
        title.setAttribute('font-weight', 'bold');
        title.textContent = 'Manila Barangay Map (SVG Export)';
        
        svgContainer.appendChild(title);
    }

    addSVGMetadata(svgContainer) {
        // Add metadata to SVG
        const metadata = document.createElementNS('http://www.w3.org/2000/svg', 'metadata');
        metadata.innerHTML = `
            <rdf:RDF xmlns:rdf="http://www.w3.org/1999/02/22-rdf-syntax-ns#">
                <rdf:Description>
                    <dc:title>Manila Barangay Information System Map</dc:title>
                    <dc:creator>Manila City Government</dc:creator>
                    <dc:date>${new Date().toISOString()}</dc:date>
                    <dc:description>District population and household distribution map</dc:description>
                </rdf:Description>
            </rdf:RDF>
        `;
        svgContainer.appendChild(metadata);
    }

    async addPDFLegend(pdf, x, y) {
        // Add compact legend to PDF
        pdf.setFontSize(10);
        pdf.setFont(undefined, 'bold');
        pdf.text('Legend', x, y);
        
        // Add color squares and labels
        const legendItems = this.getLegendItems();
        let currentY = y + 5;
        
        legendItems.forEach((item, index) => {
            // Add color square
            pdf.setFillColor(item.color.r, item.color.g, item.color.b);
            pdf.rect(x, currentY, 3, 3, 'F');
            
            // Add label
            pdf.setFont(undefined, 'normal');
            pdf.setFontSize(8);
            pdf.text(item.label, x + 5, currentY + 2);
            
            currentY += 5;
        });
    }

    async addCompactPDFLegend(pdf, x, y) {
        // Very compact legend for presentations
        pdf.setFontSize(8);
        pdf.setFont(undefined, 'bold');
        pdf.text('Legend', x, y);
        
        // Add only key items
        const keyItems = this.getLegendItems().slice(0, 3);
        let currentY = y + 3;
        
        keyItems.forEach(item => {
            pdf.setFillColor(item.color.r, item.color.g, item.color.b);
            pdf.rect(x, currentY, 2, 2, 'F');
            pdf.setFont(undefined, 'normal');
            pdf.setFontSize(6);
            pdf.text(item.label, x + 3, currentY + 1);
            currentY += 3;
        });
    }

    async addDetailedPDFLegend(pdf, x, y) {
        // Detailed legend for reports
        pdf.setFontSize(12);
        pdf.setFont(undefined, 'bold');
        pdf.text('Map Legend and Data Sources', x, y);
        
        pdf.setFontSize(9);
        pdf.setFont(undefined, 'normal');
        pdf.text('Population density shown by color intensity', x, y + 8);
        pdf.text('Household distribution indicated by district shading', x, y + 15);
        pdf.text(`Data as of: ${new Date().toLocaleDateString()}`, x, y + 22);
    }

    addPDFScale(pdf, x, y) {
        // Add scale bar to PDF
        pdf.setFontSize(8);
        pdf.text('Scale: Approximate', x, y);
        
        // Draw scale bar
        pdf.setLineWidth(1);
        pdf.line(x, y + 2, x + 20, y + 2);
        pdf.line(x, y + 1, x, y + 3);
        pdf.line(x + 20, y + 1, x + 20, y + 3);
        pdf.text('1 km', x + 22, y + 1);
    }

    async applyPosterTemplate(pdf, mapImage, pdfWidth, pdfHeight) {
        // Large format poster template
        const margin = 20;
        
        // Large title
        pdf.setFontSize(24);
        pdf.setFont(undefined, 'bold');
        pdf.text('MANILA CITY', pdfWidth / 2, margin + 15, { align: 'center' });
        
        pdf.setFontSize(18);
        pdf.text('Barangay Population Distribution', pdfWidth / 2, margin + 25, { align: 'center' });
        
        // Full-size map
        const mapY = margin + 35;
        const mapHeight = pdfHeight - margin - 60;
        const mapWidth = pdfWidth - (margin * 2);
        
        pdf.addImage(mapImage, 'JPEG', margin, mapY, mapWidth, mapHeight);
        
        // Large legend
        if (this.currentExportSettings.includeLegend) {
            await this.addDetailedPDFLegend(pdf, margin, mapY + mapHeight + 10);
        }
    }

    getLegendItems() {
        // Get legend items based on current color scheme
        const colorScheme = this.currentColorScheme;
        
        switch (colorScheme) {
            case 'population_density':
                return [
                    { label: 'Low Density', color: { r: 255, g: 245, b: 235 } },
                    { label: 'Medium Density', color: { r: 254, g: 230, b: 206 } },
                    { label: 'High Density', color: { r: 253, g: 174, b: 107 } },
                    { label: 'Very High Density', color: { r: 230, g: 85, b: 13 } }
                ];
            case 'household_density':
                return [
                    { label: 'Few Households', color: { r: 247, g: 252, b: 245 } },
                    { label: 'Some Households', color: { r: 199, g: 233, b: 192 } },
                    { label: 'Many Households', color: { r: 116, g: 196, b: 118 } },
                    { label: 'Dense Households', color: { r: 35, g: 139, b: 69 } }
                ];
            default:
                return [
                    { label: 'District 1', color: { r: 255, g: 99, b: 132 } },
                    { label: 'District 2', color: { r: 54, g: 162, b: 235 } },
                    { label: 'District 3', color: { r: 255, g: 205, b: 86 } },
                    { label: 'Others', color: { r: 75, g: 192, b: 192 } }
                ];
        }
    }

    /**
     * Search Functionality Methods
     */
    
    /**
     * Initialize search functionality
     */
    initializeSearchFunctionality() {
        // Create search control
        this.createSearchControl();
        
        // Setup search event handlers
        this.setupSearchEventHandlers();
        
        // Load search data cache
        this.loadSearchData();
    }

    /**
     * Create search control UI
     */
    createSearchControl() {
        const SearchControl = L.Control.extend({
            onAdd: (map) => {
                const container = L.DomUtil.create('div', 'search-control leaflet-bar leaflet-control');
                container.innerHTML = `
                    <div class="search-header">
                        <div class="search-input-container">
                            <input type="text" 
                                   class="search-input" 
                                   placeholder="Search barangays, districts..."
                                   autocomplete="off">
                            <button class="search-button" title="Search">
                                <svg class="search-icon" width="16" height="16" viewBox="0 0 24 24">
                                    <path fill="currentColor" d="M9.5,3A6.5,6.5 0 0,1 16,9.5C16,11.11 15.41,12.59 14.44,13.73L14.71,14H15.5L20.5,19L19,20.5L14,15.5V14.71L13.73,14.44C12.59,15.41 11.11,16 9.5,16A6.5,6.5 0 0,1 3,9.5A6.5,6.5 0 0,1 9.5,3M9.5,5C7,5 5,7 5,9.5C5,12 7,14 9.5,14C12,14 14,12 14,9.5C14,7 12,5 9.5,5Z"/>
                                </svg>
                            </button>
                            <button class="search-clear" title="Clear" style="display: none;">
                                <svg class="clear-icon" width="14" height="14" viewBox="0 0 24 24">
                                    <path fill="currentColor" d="M19,6.41L17.59,5L12,10.59L6.41,5L5,6.41L10.59,12L5,17.59L6.41,19L12,13.41L17.59,19L19,17.59L13.41,12L19,6.41Z"/>
                                </svg>
                            </button>
                        </div>
                        <div class="search-filters" style="display: none;">
                            <div class="search-filter-group">
                                <label class="search-filter-label">Search in:</label>
                                <div class="search-filter-options">
                                    <label class="search-filter-option">
                                        <input type="checkbox" value="barangay" checked> Barangays
                                    </label>
                                    <label class="search-filter-option">
                                        <input type="checkbox" value="district" checked> Districts
                                    </label>
                                    <label class="search-filter-option">
                                        <input type="checkbox" value="population"> Population Range
                                    </label>
                                    <label class="search-filter-option">
                                        <input type="checkbox" value="household"> Household Range
                                    </label>
                                </div>
                            </div>
                        </div>
                        <button class="search-filter-toggle" title="Search Filters">
                            <svg class="filter-icon" width="14" height="14" viewBox="0 0 24 24">
                                <path fill="currentColor" d="M6,13H18V11H6M3,6V8H21V6M10,18H14V16H10V18Z"/>
                            </svg>
                        </button>
                    </div>
                    <div class="search-results" style="display: none;">
                        <div class="search-results-header">
                            <span class="search-results-count">0 results</span>
                            <div class="search-results-actions">
                                <button class="search-sort-btn" title="Sort results">
                                    <svg width="12" height="12" viewBox="0 0 24 24">
                                        <path fill="currentColor" d="M3,13H15V11H3M3,6V8H21V6M3,18H9V16H3V18Z"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <div class="search-results-list"></div>
                        <div class="search-results-footer" style="display: none;">
                            <button class="search-load-more">Load More Results</button>
                        </div>
                    </div>
                    <div class="search-suggestions" style="display: none;">
                        <div class="search-suggestions-header">Recent Searches</div>
                        <div class="search-suggestions-list"></div>
                    </div>
                `;
                
                return container;
            },

            onRemove: () => {
                // Cleanup
            }
        });

        this.searchControl = new SearchControl({ position: 'topleft' });
        this.searchControl.addTo(this.map);
    }

    /**
     * Setup search event handlers
     */
    setupSearchEventHandlers() {
        const searchControl = document.querySelector('.search-control');
        if (!searchControl) return;

        const searchInput = searchControl.querySelector('.search-input');
        const searchButton = searchControl.querySelector('.search-button');
        const clearButton = searchControl.querySelector('.search-clear');
        const filterToggle = searchControl.querySelector('.search-filter-toggle');
        const searchFilters = searchControl.querySelector('.search-filters');
        const searchResults = searchControl.querySelector('.search-results');

        // Search input events
        searchInput.addEventListener('input', (e) => {
            this.handleSearchInput(e.target.value);
        });

        searchInput.addEventListener('keydown', (e) => {
            this.handleSearchKeydown(e);
        });

        searchInput.addEventListener('focus', () => {
            this.showSearchSuggestions();
        });

        searchInput.addEventListener('blur', (e) => {
            // Delay hiding to allow clicks on results
            setTimeout(() => {
                if (!searchControl.contains(document.activeElement)) {
                    this.hideSearchSuggestions();
                }
            }, 150);
        });

        // Search button
        searchButton.addEventListener('click', () => {
            this.performSearch(searchInput.value);
        });

        // Clear button
        clearButton.addEventListener('click', () => {
            this.clearSearch();
        });

        // Filter toggle
        filterToggle.addEventListener('click', () => {
            const isVisible = searchFilters.style.display !== 'none';
            searchFilters.style.display = isVisible ? 'none' : 'block';
            filterToggle.classList.toggle('active', !isVisible);
        });

        // Filter checkboxes
        const filterCheckboxes = searchControl.querySelectorAll('.search-filter-option input');
        filterCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', () => {
                if (this.currentSearchQuery) {
                    this.performSearch(this.currentSearchQuery);
                }
            });
        });

        // Sort button
        const sortButton = searchControl.querySelector('.search-sort-btn');
        if (sortButton) {
            sortButton.addEventListener('click', () => {
                this.showSearchSortOptions();
            });
        }

        // Load more button
        const loadMoreButton = searchControl.querySelector('.search-load-more');
        if (loadMoreButton) {
            loadMoreButton.addEventListener('click', () => {
                this.loadMoreSearchResults();
            });
        }
    }

    /**
     * Handle search input with debouncing
     */
    handleSearchInput(query) {
        this.currentSearchQuery = query;
        
        // Show/hide clear button
        const clearButton = document.querySelector('.search-clear');
        if (clearButton) {
            clearButton.style.display = query ? 'block' : 'none';
        }

        // Clear previous timer
        if (this.searchDebounceTimer) {
            clearTimeout(this.searchDebounceTimer);
        }

        // Hide results if query is too short
        if (query.length < this.searchMinLength) {
            this.hideSearchResults();
            this.showSearchSuggestions();
            return;
        }

        // Debounce search
        this.searchDebounceTimer = setTimeout(() => {
            this.performSearch(query);
        }, this.searchDelay);
    }

    /**
     * Handle keyboard navigation in search
     */
    handleSearchKeydown(e) {
        const resultsList = document.querySelector('.search-results-list');
        const suggestions = document.querySelector('.search-suggestions-list');
        const activeList = resultsList?.style.display !== 'none' ? resultsList : suggestions;
        
        if (!activeList) return;

        const items = activeList.querySelectorAll('.search-result-item, .search-suggestion-item');
        const currentSelected = activeList.querySelector('.selected');
        let selectedIndex = currentSelected ? Array.from(items).indexOf(currentSelected) : -1;

        switch (e.key) {
            case 'ArrowDown':
                e.preventDefault();
                selectedIndex = Math.min(selectedIndex + 1, items.length - 1);
                this.selectSearchItem(items, selectedIndex);
                break;
            case 'ArrowUp':
                e.preventDefault();
                selectedIndex = Math.max(selectedIndex - 1, -1);
                this.selectSearchItem(items, selectedIndex);
                break;
            case 'Enter':
                e.preventDefault();
                if (currentSelected) {
                    currentSelected.click();
                } else {
                    this.performSearch(e.target.value);
                }
                break;
            case 'Escape':
                e.preventDefault();
                this.hideSearchResults();
                this.hideSearchSuggestions();
                e.target.blur();
                break;
        }
    }

    /**
     * Select search item by index
     */
    selectSearchItem(items, index) {
        items.forEach(item => item.classList.remove('selected'));
        if (index >= 0 && index < items.length) {
            items[index].classList.add('selected');
            items[index].scrollIntoView({ block: 'nearest' });
        }
    }

    /**
     * Perform search with current filters
     */
    async performSearch(query) {
        if (!query || query.length < this.searchMinLength) {
            this.hideSearchResults();
            return;
        }

        try {
            this.showSearchLoading();
            
            // Get active search types
            const activeTypes = this.getActiveSearchTypes();
            
            // Check cache first
            const cacheKey = `${query}_${activeTypes.join('_')}`;
            if (this.searchCache.has(cacheKey)) {
                const cachedResults = this.searchCache.get(cacheKey);
                this.displaySearchResults(cachedResults, query);
                return;
            }

            // Perform API search
            const results = await this.searchAPI(query, activeTypes);
            
            // Cache results
            this.searchCache.set(cacheKey, results);
            
            // Display results
            this.displaySearchResults(results, query);
            
            // Add to search history
            this.addToSearchHistory(query);
            
        } catch (error) {
            console.error('Search failed:', error);
            this.showSearchError('Search failed. Please try again.');
        }
    }

    /**
     * Get active search types from filters
     */
    getActiveSearchTypes() {
        const checkboxes = document.querySelectorAll('.search-filter-option input:checked');
        return Array.from(checkboxes).map(cb => cb.value);
    }

    /**
     * Search API call
     */
    async searchAPI(query, types) {
        const params = new URLSearchParams({
            query: query,
            limit: this.maxSearchResults
        });
        
        // Add types as array parameters
        if (types && types.length > 0) {
            types.forEach(type => params.append('types[]', type));
        }
        
        const response = await fetch(`/map/search?${params}`, {
            method: 'GET',
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
            }
        });

        if (!response.ok) {
            throw new Error(`Search API failed: ${response.status}`);
        }

        const data = await response.json();
        return data.results || [];
    }

    /**
     * Display search results
     */
    displaySearchResults(results, query) {
        const resultsList = document.querySelector('.search-results-list');
        const resultsCount = document.querySelector('.search-results-count');
        const searchResults = document.querySelector('.search-results');

        if (!resultsList || !resultsCount || !searchResults) return;

        // Update results count
        resultsCount.textContent = `${results.length} result${results.length !== 1 ? 's' : ''}`;

        // Clear previous results
        resultsList.innerHTML = '';

        if (results.length === 0) {
            resultsList.innerHTML = `
                <div class="search-no-results">
                    <div class="no-results-icon">🔍</div>
                    <div class="no-results-text">No results found for "${query}"</div>
                    <div class="no-results-suggestions">
                        Try searching for:
                        <ul>
                            <li>Barangay names (e.g., "Ermita", "Malate")</li>
                            <li>District numbers (e.g., "District 1")</li>
                            <li>Population ranges (e.g., "high population")</li>
                        </ul>
                    </div>
                </div>
            `;
        } else {
            // Group results by type
            const groupedResults = this.groupSearchResults(results);
            
            Object.entries(groupedResults).forEach(([type, items]) => {
                if (items.length > 0) {
                    const groupElement = this.createSearchResultGroup(type, items);
                    resultsList.appendChild(groupElement);
                }
            });
        }

        // Show results
        searchResults.style.display = 'block';
        this.hideSearchSuggestions();
        this.hideSearchLoading();
    }

    /**
     * Group search results by type
     */
    groupSearchResults(results) {
        const groups = {
            barangay: [],
            district: [],
            population: [],
            household: []
        };

        results.forEach(result => {
            if (groups[result.type]) {
                groups[result.type].push(result);
            }
        });

        return groups;
    }

    /**
     * Create search result group
     */
    createSearchResultGroup(type, items) {
        const group = document.createElement('div');
        group.className = 'search-result-group';
        
        const header = document.createElement('div');
        header.className = 'search-result-group-header';
        header.textContent = this.getSearchGroupTitle(type);
        
        const list = document.createElement('div');
        list.className = 'search-result-group-list';
        
        items.forEach(item => {
            const resultElement = this.createSearchResultItem(item);
            list.appendChild(resultElement);
        });
        
        group.appendChild(header);
        group.appendChild(list);
        
        return group;
    }

    /**
     * Create individual search result item
     */
    createSearchResultItem(result) {
        const item = document.createElement('div');
        item.className = 'search-result-item';
        item.dataset.id = result.id;
        item.dataset.type = result.type;
        
        const icon = this.getSearchResultIcon(result.type);
        const title = result.name || result.title;
        const subtitle = this.getSearchResultSubtitle(result);
        const metadata = this.getSearchResultMetadata(result);
        
        item.innerHTML = `
            <div class="search-result-icon">${icon}</div>
            <div class="search-result-content">
                <div class="search-result-title">${title}</div>
                ${subtitle ? `<div class="search-result-subtitle">${subtitle}</div>` : ''}
                ${metadata ? `<div class="search-result-metadata">${metadata}</div>` : ''}
            </div>
            <div class="search-result-actions">
                <button class="search-result-locate" title="Locate on map">
                    <svg width="14" height="14" viewBox="0 0 24 24">
                        <path fill="currentColor" d="M12,8A4,4 0 0,1 16,12A4,4 0 0,1 12,16A4,4 0 0,1 8,12A4,4 0 0,1 12,8M3.05,13H1V11H3.05C3.5,6.83 6.83,3.5 11,3.05V1H13V3.05C17.17,3.5 20.5,6.83 20.95,11H23V13H20.95C20.5,17.17 17.17,20.5 13,20.95V23H11V20.95C6.83,20.5 3.5,17.17 3.05,13M12,5A7,7 0 0,0 5,12A7,7 0 0,0 12,19A7,7 0 0,0 19,12A7,7 0 0,0 12,5Z"/>
                    </svg>
                </button>
            </div>
        `;
        
        // Add click handlers
        item.addEventListener('click', () => {
            this.selectSearchResult(result);
        });
        
        const locateButton = item.querySelector('.search-result-locate');
        locateButton.addEventListener('click', (e) => {
            e.stopPropagation();
            this.locateSearchResult(result);
        });
        
        return item;
    }

    /**
     * Get search group title
     */
    getSearchGroupTitle(type) {
        const titles = {
            barangay: 'Barangays',
            district: 'Districts',
            population: 'Population Data',
            household: 'Household Data'
        };
        return titles[type] || type;
    }

    /**
     * Get search result icon
     */
    getSearchResultIcon(type) {
        const icons = {
            barangay: '🏘️',
            district: '🏛️',
            population: '👥',
            household: '🏠'
        };
        return icons[type] || '📍';
    }

    /**
     * Get search result subtitle
     */
    getSearchResultSubtitle(result) {
        switch (result.type) {
            case 'barangay':
                return `District ${result.district || 'Unknown'}`;
            case 'district':
                return `${result.barangay_count || 0} barangays`;
            case 'population':
                return `Population: ${result.population?.toLocaleString() || 'N/A'}`;
            case 'household':
                return `Households: ${result.households?.toLocaleString() || 'N/A'}`;
            default:
                return '';
        }
    }

    /**
     * Get search result metadata
     */
    getSearchResultMetadata(result) {
        const metadata = [];
        
        if (result.population) {
            metadata.push(`Pop: ${result.population.toLocaleString()}`);
        }
        
        if (result.households) {
            metadata.push(`HH: ${result.households.toLocaleString()}`);
        }
        
        if (result.area) {
            metadata.push(`Area: ${result.area} km²`);
        }
        
        return metadata.join(' • ');
    }

    /**
     * Select and highlight search result
     */
    selectSearchResult(result) {
        this.selectedSearchResult = result;
        
        // Update UI to show selection
        document.querySelectorAll('.search-result-item').forEach(item => {
            item.classList.remove('selected');
        });
        
        const selectedItem = document.querySelector(`[data-id="${result.id}"]`);
        if (selectedItem) {
            selectedItem.classList.add('selected');
        }
        
        // Locate on map
        this.locateSearchResult(result);
    }

    /**
     * Locate search result on map
     */
    locateSearchResult(result) {
        if (result.coordinates) {
            const { lat, lng } = result.coordinates;
            
            // Pan to location
            this.map.setView([lat, lng], 15, {
                animate: true,
                duration: 1
            });
            
            // Add temporary marker
            this.addSearchMarker(lat, lng, result);
            
            // Highlight district if applicable
            this.highlightSearchResult(result);
            
        } else if (result.bounds) {
            // Fit to bounds for districts/areas
            const bounds = L.latLngBounds(result.bounds);
            this.map.fitBounds(bounds, {
                padding: [20, 20],
                animate: true,
                duration: 1
            });
            
            this.highlightSearchResult(result);
        }
        
        // Hide search results
        this.hideSearchResults();
        
        // Show search result details
        this.showSearchResultDetails(result);
    }

    /**
     * Add temporary search marker
     */
    addSearchMarker(lat, lng, result) {
        // Remove existing search marker
        if (this.searchMarker) {
            this.map.removeLayer(this.searchMarker);
        }
        
        // Create new marker
        this.searchMarker = L.marker([lat, lng], {
            icon: L.divIcon({
                className: 'search-marker',
                html: `
                    <div class="search-marker-content">
                        <div class="search-marker-icon">${this.getSearchResultIcon(result.type)}</div>
                        <div class="search-marker-label">${result.name}</div>
                    </div>
                `,
                iconSize: [120, 40],
                iconAnchor: [60, 40]
            })
        }).addTo(this.map);
        
        // Auto-remove after 10 seconds
        setTimeout(() => {
            if (this.searchMarker) {
                this.map.removeLayer(this.searchMarker);
                this.searchMarker = null;
            }
        }, 10000);
    }

    /**
     * Highlight search result on map
     */
    highlightSearchResult(result) {
        // Remove existing highlight
        this.clearSearchHighlight();
        
        if (result.type === 'barangay' || result.type === 'district') {
            // Find and highlight the corresponding district/barangay
            const layers = this.map.eachLayer(layer => {
                if (layer.feature && layer.feature.properties) {
                    const props = layer.feature.properties;
                    if ((result.type === 'barangay' && props.name === result.name) ||
                        (result.type === 'district' && props.district === result.id)) {
                        
                        this.searchHighlightLayer = layer;
                        layer.setStyle({
                            color: '#ff0000',
                            weight: 4,
                            opacity: 1,
                            fillOpacity: 0.3
                        });
                    }
                }
            });
        }
        
        // Auto-clear highlight after 15 seconds
        setTimeout(() => {
            this.clearSearchHighlight();
        }, 15000);
    }

    /**
     * Clear search highlight
     */
    clearSearchHighlight() {
        if (this.searchHighlightLayer) {
            this.searchHighlightLayer.setStyle(this.getDefaultLayerStyle());
            this.searchHighlightLayer = null;
        }
    }

    /**
     * Show search result details
     */
    showSearchResultDetails(result) {
        // Create details popup or panel
        const detailsHTML = `
            <div class="search-result-details">
                <h3>${result.name}</h3>
                <p><strong>Type:</strong> ${this.getSearchGroupTitle(result.type)}</p>
                ${result.district ? `<p><strong>District:</strong> ${result.district}</p>` : ''}
                ${result.population ? `<p><strong>Population:</strong> ${result.population.toLocaleString()}</p>` : ''}
                ${result.households ? `<p><strong>Households:</strong> ${result.households.toLocaleString()}</p>` : ''}
                ${result.area ? `<p><strong>Area:</strong> ${result.area} km²</p>` : ''}
            </div>
        `;
        
        // Show as notification
        this.showNotification(detailsHTML, 'info');
    }

    /**
     * Load search data and populate cache
     */
    async loadSearchData() {
        try {
            // Load commonly searched items for quick access
            const response = await fetch('/map/search-suggestions', {
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            if (response.ok) {
                const data = await response.json();
                this.searchSuggestions = data.suggestions || [];
            }
        } catch (error) {
            console.error('Failed to load search suggestions:', error);
        }
    }

    /**
     * Show search suggestions
     */
    showSearchSuggestions() {
        const suggestions = document.querySelector('.search-suggestions');
        const suggestionsList = document.querySelector('.search-suggestions-list');
        
        if (!suggestions || !suggestionsList) return;
        
        // Show recent searches and popular searches
        suggestionsList.innerHTML = '';
        
        // Recent searches
        if (this.searchHistory.length > 0) {
            this.searchHistory.slice(-5).reverse().forEach(query => {
                const item = this.createSuggestionItem(query, 'recent');
                suggestionsList.appendChild(item);
            });
        }
        
        // Popular suggestions
        if (this.searchSuggestions && this.searchSuggestions.length > 0) {
            const separator = document.createElement('div');
            separator.className = 'search-suggestions-separator';
            separator.textContent = 'Popular Searches';
            suggestionsList.appendChild(separator);
            
            this.searchSuggestions.slice(0, 5).forEach(suggestion => {
                const item = this.createSuggestionItem(suggestion, 'popular');
                suggestionsList.appendChild(item);
            });
        }
        
        suggestions.style.display = suggestionsList.children.length > 0 ? 'block' : 'none';
        this.hideSearchResults();
    }

    /**
     * Create suggestion item
     */
    createSuggestionItem(text, type) {
        const item = document.createElement('div');
        item.className = 'search-suggestion-item';
        item.innerHTML = `
            <div class="suggestion-icon">${type === 'recent' ? '🕒' : '🔥'}</div>
            <div class="suggestion-text">${text}</div>
        `;
        
        item.addEventListener('click', () => {
            const searchInput = document.querySelector('.search-input');
            if (searchInput) {
                searchInput.value = text;
                this.performSearch(text);
            }
        });
        
        return item;
    }

    /**
     * Add to search history
     */
    addToSearchHistory(query) {
        // Remove if already exists
        const index = this.searchHistory.indexOf(query);
        if (index > -1) {
            this.searchHistory.splice(index, 1);
        }
        
        // Add to beginning
        this.searchHistory.unshift(query);
        
        // Keep only last 10 searches
        this.searchHistory = this.searchHistory.slice(0, 10);
        
        // Save to localStorage
        try {
            localStorage.setItem('manila_map_search_history', JSON.stringify(this.searchHistory));
        } catch (error) {
            console.error('Failed to save search history:', error);
        }
    }

    /**
     * Clear search
     */
    clearSearch() {
        const searchInput = document.querySelector('.search-input');
        const clearButton = document.querySelector('.search-clear');
        
        if (searchInput) {
            searchInput.value = '';
            searchInput.focus();
        }
        
        if (clearButton) {
            clearButton.style.display = 'none';
        }
        
        this.currentSearchQuery = '';
        this.hideSearchResults();
        this.clearSearchHighlight();
        
        if (this.searchMarker) {
            this.map.removeLayer(this.searchMarker);
            this.searchMarker = null;
        }
    }

    /**
     * Hide/show search UI elements
     */
    hideSearchResults() {
        const searchResults = document.querySelector('.search-results');
        if (searchResults) {
            searchResults.style.display = 'none';
        }
    }

    hideSearchSuggestions() {
        const suggestions = document.querySelector('.search-suggestions');
        if (suggestions) {
            suggestions.style.display = 'none';
        }
    }

    showSearchLoading() {
        const resultsList = document.querySelector('.search-results-list');
        if (resultsList) {
            resultsList.innerHTML = `
                <div class="search-loading">
                    <div class="search-loading-spinner"></div>
                    <div class="search-loading-text">Searching...</div>
                </div>
            `;
        }
        
        const searchResults = document.querySelector('.search-results');
        if (searchResults) {
            searchResults.style.display = 'block';
        }
        
        this.hideSearchSuggestions();
    }

    hideSearchLoading() {
        // Loading is hidden when results are displayed
    }

    showSearchError(message) {
        const resultsList = document.querySelector('.search-results-list');
        if (resultsList) {
            resultsList.innerHTML = `
                <div class="search-error">
                    <div class="search-error-icon">⚠️</div>
                    <div class="search-error-message">${message}</div>
                </div>
            `;
        }
    }

    /**
     * Get default layer style
     */
    getDefaultLayerStyle() {
        return {
            color: '#3388ff',
            weight: 2,
            opacity: 0.8,
            fillOpacity: 0.2
        };
    }

    /**
     * Additional search helper methods (placeholders)
     */
    showSearchSortOptions() {
        // Placeholder for sort options - could show dropdown with sort by name, population, etc.
        console.log('Sort options not yet implemented');
    }

    loadMoreSearchResults() {
        // Placeholder for pagination - load additional results
        console.log('Load more results not yet implemented');
    }

    /**
     * Interactive feature methods
     */
    updateUIForZoomLevel(zoomLevel) {
        // Show/hide different details based on zoom level
        if (zoomLevel > 13) {
            // High zoom - show detailed labels
            this.showDetailedLabels();
        } else if (zoomLevel > 11) {
            // Medium zoom - show basic labels
            this.showBasicLabels();
        } else {
            // Low zoom - hide labels
            this.hideLabels();
        }
    }

    updateCoordinatesDisplay() {
        if (this.coordinatesDisplay && this.coordinatesDisplay.isEnabled) {
            const center = this.map.getCenter();
            this.coordinatesDisplay.update(center);
        }
    }

    updateMouseCoordinates(latlng) {
        if (this.mouseCoordinatesDisplay && this.mouseCoordinatesDisplay.isEnabled) {
            this.mouseCoordinatesDisplay.update(latlng);
        }
    }

    handleKeyboardNavigation(e) {
        const step = 0.01; // Degrees to move per key press
        const center = this.map.getCenter();
        
        switch (e.key) {
            case 'ArrowUp':
                this.map.setView([center.lat + step, center.lng]);
                e.preventDefault();
                break;
            case 'ArrowDown':
                this.map.setView([center.lat - step, center.lng]);
                e.preventDefault();
                break;
            case 'ArrowLeft':
                this.map.setView([center.lat, center.lng - step]);
                e.preventDefault();
                break;
            case 'ArrowRight':
                this.map.setView([center.lat, center.lng + step]);
                e.preventDefault();
                break;
            case '+':
            case '=':
                this.map.zoomIn();
                e.preventDefault();
                break;
            case '-':
                this.map.zoomOut();
                e.preventDefault();
                break;
            case 'Escape':
                this.clearSelection();
                this.hideDistrictTooltip();
                e.preventDefault();
                break;
        }
    }

    handleLongPress(e) {
        // Convert touch coordinates to map coordinates
        const rect = this.map.getContainer().getBoundingClientRect();
        const point = L.point(
            e.changedTouches[0].clientX - rect.left,
            e.changedTouches[0].clientY - rect.top
        );
        
        const latlng = this.map.containerPointToLatLng(point);
        
        // Show context menu at long press location
        this.showContextMenu({
            latlng: latlng,
            containerPoint: point
        });
    }

    /**
     * UI enhancement methods
     */
    showDetailedLabels() {
        if (this.barangayLayer) {
            this.barangayLayer.eachLayer((layer) => {
                if (layer.feature && layer.feature.properties) {
                    this.addDistrictLabel(layer, 'detailed');
                }
            });
        }
    }

    showBasicLabels() {
        if (this.barangayLayer) {
            this.barangayLayer.eachLayer((layer) => {
                if (layer.feature && layer.feature.properties) {
                    this.addDistrictLabel(layer, 'basic');
                }
            });
        }
    }

    hideLabels() {
        if (this.barangayLayer) {
            this.barangayLayer.eachLayer((layer) => {
                this.removeDistrictLabel(layer);
            });
        }
    }

    addDistrictLabel(layer, type = 'basic') {
        if (layer._districtLabel) {
            this.map.removeLayer(layer._districtLabel);
        }
        
        const bounds = layer.getBounds();
        const center = bounds.getCenter();
        const props = layer.feature.properties;
        
        // Calculate smart label position to avoid overlaps
        const labelPosition = this.calculateOptimalLabelPosition(layer, center, props.name);
        
        let labelText = props.name;
        if (type === 'detailed') {
            labelText += `\n${props.population_estimate.toLocaleString()} residents`;
        }
        
        layer._districtLabel = L.marker(labelPosition, {
            icon: L.divIcon({
                className: `district-label district-label-${type}`,
                html: `<div class="label-text">${labelText}</div>`,
                iconSize: [120, 30],
                iconAnchor: [60, 15]
            })
        }).addTo(this.map);
    }

    removeDistrictLabel(layer) {
        if (layer._districtLabel) {
            this.map.removeLayer(layer._districtLabel);
            delete layer._districtLabel;
        }
    }

    /**
     * Calculate optimal label position to reduce overlaps
     */
    calculateOptimalLabelPosition(layer, center, districtName) {
        // Initialize label positions tracking if not exists
        if (!this.labelPositions) {
            this.labelPositions = [];
        }
        
        const bounds = layer.getBounds();
        const districtArea = this.calculatePolygonArea(layer);
        
        // Define label positioning preferences based on district characteristics
        const labelOffsets = this.getDistrictLabelOffsets(districtName, bounds, districtArea);
        
        // Try each offset position to find the best one
        for (const offset of labelOffsets) {
            const testPosition = L.latLng(
                center.lat + offset.lat,
                center.lng + offset.lng
            );
            
            // Check if this position conflicts with existing labels
            if (this.isPositionAvailable(testPosition, districtName)) {
                this.labelPositions.push({
                    position: testPosition,
                    name: districtName,
                    bounds: this.getLabelBounds(testPosition)
                });
                return testPosition;
            }
        }
        
        // If no optimal position found, use center
        this.labelPositions.push({
            position: center,
            name: districtName,
            bounds: this.getLabelBounds(center)
        });
        return center;
    }

    /**
     * Get predefined label offsets for specific districts
     */
    getDistrictLabelOffsets(districtName, bounds, area) {
        // Custom positioning for known problematic districts
        const customOffsets = {
            'Tondo': [
                { lat: -0.003, lng: -0.008 }, // Move northwest
                { lat: -0.005, lng: 0.005 },   // Move southwest  
                { lat: 0.002, lng: -0.010 }   // Move west
            ],
            'Sampaloc': [
                { lat: 0.005, lng: 0.008 },   // Move northeast
                { lat: -0.002, lng: 0.010 },  // Move east
                { lat: 0.008, lng: -0.003 }   // Move north
            ],
            'San Nicolas': [
                { lat: -0.008, lng: 0.003 },  // Move southeast
                { lat: 0.003, lng: 0.008 },   // Move northeast
                { lat: -0.005, lng: -0.005 }  // Move southwest
            ],
            'Santa Cruz': [
                { lat: 0.006, lng: -0.005 },  // Move northwest
                { lat: -0.004, lng: 0.007 },  // Move southeast
                { lat: 0.008, lng: 0.002 }    // Move north
            ],
            'Quiapo': [
                { lat: -0.006, lng: -0.008 }, // Move southwest
                { lat: 0.005, lng: -0.006 },  // Move northwest
                { lat: -0.008, lng: 0.004 }   // Move southeast
            ]
        };
        
        if (customOffsets[districtName]) {
            return customOffsets[districtName];
        }
        
        // Default offset patterns for other districts
        const height = bounds.getNorth() - bounds.getSouth();
        const width = bounds.getEast() - bounds.getWest();
        
        return [
            { lat: 0, lng: 0 },                    // Center (original)
            { lat: height * 0.3, lng: 0 },         // North
            { lat: -height * 0.3, lng: 0 },        // South
            { lat: 0, lng: width * 0.3 },          // East
            { lat: 0, lng: -width * 0.3 },         // West
            { lat: height * 0.2, lng: width * 0.2 }, // Northeast
            { lat: -height * 0.2, lng: -width * 0.2 }, // Southwest
            { lat: height * 0.2, lng: -width * 0.2 }, // Northwest
            { lat: -height * 0.2, lng: width * 0.2 }  // Southeast
        ];
    }

    /**
     * Check if a label position is available (doesn't overlap)
     */
    isPositionAvailable(position, currentDistrict) {
        const labelBounds = this.getLabelBounds(position);
        const minDistance = 0.008; // Minimum distance between labels
        
        for (const existing of this.labelPositions) {
            if (existing.name === currentDistrict) continue;
            
            const distance = position.distanceTo(existing.position);
            if (distance < minDistance * 111000) { // Convert to meters
                return false;
            }
            
            // Check bounds overlap
            if (this.boundsOverlap(labelBounds, existing.bounds)) {
                return false;
            }
        }
        
        return true;
    }

    /**
     * Get the bounds that a label would occupy
     */
    getLabelBounds(position) {
        const labelWidth = 0.006;  // Approximate label width in degrees
        const labelHeight = 0.002; // Approximate label height in degrees
        
        return {
            north: position.lat + labelHeight / 2,
            south: position.lat - labelHeight / 2,
            east: position.lng + labelWidth / 2,
            west: position.lng - labelWidth / 2
        };
    }

    /**
     * Check if two bounds overlap
     */
    boundsOverlap(bounds1, bounds2) {
        return !(bounds1.east < bounds2.west || 
                bounds2.east < bounds1.west || 
                bounds1.north < bounds2.south || 
                bounds2.north < bounds1.south);
    }

    /**
     * Calculate approximate area of polygon
     */
    calculatePolygonArea(layer) {
        if (!layer.feature || !layer.feature.geometry) return 0;
        
        const coords = layer.feature.geometry.coordinates[0];
        let area = 0;
        
        for (let i = 0; i < coords.length - 1; i++) {
            area += (coords[i][0] * coords[i + 1][1] - coords[i + 1][0] * coords[i][1]);
        }
        
        return Math.abs(area) / 2;
    }

    /**
     * Reset label positions tracking (call when refreshing districts)
     */
    resetLabelPositions() {
        this.labelPositions = [];
    }

    showContextMenu(e) {
        // Create context menu if it doesn't exist
        if (!this.contextMenu) {
            this.createContextMenu();
        }
        
        // Position and show context menu
        const point = this.map.latLngToContainerPoint(e.latlng);
        this.contextMenu.show(point, e.latlng);
    }

    createContextMenu() {
        const menuItems = [
            {
                text: 'Center map here',
                callback: (latlng) => this.map.setView(latlng)
            },
            {
                text: 'Get coordinates',
                callback: (latlng) => this.showCoordinates(latlng)
            },
            {
                text: 'Search nearby',
                callback: (latlng) => this.searchNearby(latlng)
            }
        ];
        
        this.contextMenu = new MapContextMenu(menuItems);
    }

    clearSelection() {
        if (this.barangayLayer) {
            this.barangayLayer.eachLayer((layer) => {
                this.barangayLayer.resetStyle(layer);
            });
        }
        this.selectedDistrict = null;
    }

    adaptDistrictStyling(layerName) {
        // Adjust district colors based on base layer
        if (layerName === 'Satellite' && this.barangayLayer) {
            // Use high contrast colors for satellite view
            this.barangayLayer.setStyle({
                color: '#ffffff',
                weight: 3,
                opacity: 0.9
            });
        } else if (this.barangayLayer) {
            // Reset to default styling for street map
            this.barangayLayer.setStyle(mapStyles.defaultStyle);
        }
    }

    /**
     * Utility methods
     */
    triggerCustomEvent(eventName, data) {
        const event = new CustomEvent(eventName, {
            detail: { ...data, map: this }
        });
        window.dispatchEvent(event);
    }

    showCoordinates(latlng) {
        const coordText = `Latitude: ${latlng.lat.toFixed(6)}\nLongitude: ${latlng.lng.toFixed(6)}`;
        
        if (navigator.clipboard) {
            navigator.clipboard.writeText(coordText);
            this.showNotification('Coordinates copied to clipboard!');
        } else {
            alert(coordText);
        }
    }

    searchNearby(latlng) {
        // Trigger nearby search
        this.triggerCustomEvent('nearbySearchRequested', { latlng });
    }

    showNotification(message, type = 'info') {
        // Simple notification system
        const notification = L.control({ position: 'topright' });
        notification.onAdd = function() {
            const div = L.DomUtil.create('div', `map-notification ${type}`);
            div.innerHTML = message;
            
            setTimeout(() => {
                if (div.parentNode) {
                    div.parentNode.removeChild(div);
                }
            }, 3000);
            
            return div;
        };
        
        notification.addTo(this.map);
    }

    /**
     * Load barangay data from API endpoint
     */
    async loadBarangayData() {
        try {
            // This will be implemented when MapController is created
            const response = await fetch('/map/data', {
                method: 'GET',
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                }
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const data = await response.json();
            this.barangayData = data.barangays || [];
            this.userRole = data.userRole || 'guest';
            this.userBarangay = data.userBarangay || null;
            this.accessibleBarangays = data.accessibleBarangays || [];
            this.roleRestricted = data.roleRestricted || false;

            this.renderBarangayBoundaries();
            
            // Refresh choropleth with real data
            this.refreshChoropleth();
        } catch (error) {
            console.warn('Could not load barangay data:', error.message);
            // For development, we'll create some sample data
            this.createSampleData();
        }
    }

    /**
     * Create sample barangay data for development
     */
    createSampleData() {
        // Sample data for development and testing
        this.barangayData = [
            {
                id: 1,
                name: 'Ermita',
                district: 'District V',
                population: 8542,
                households: 2156,
                coordinates: [14.5833, 120.9833],
                bounds: [[14.58, 120.98], [14.59, 120.99]]
            },
            {
                id: 2,
                name: 'Intramuros',
                district: 'District I',
                population: 4925,
                households: 1231,
                coordinates: [14.5906, 120.9753],
                bounds: [[14.585, 120.970], [14.596, 120.981]]
            }
            // More sample data will be added when we have real GeoJSON
        ];

        this.renderSampleMarkers();
    }

    /**
     * Render sample markers for development
     */
    renderSampleMarkers() {
        this.barangayData.forEach(barangay => {
            const marker = L.marker(barangay.coordinates)
                .addTo(this.map)
                .bindPopup(`
                    <div class="p-3">
                        <h3 class="font-bold text-lg text-blue-800">${barangay.name}</h3>
                        <p class="text-sm text-gray-600">${barangay.district}</p>
                        <div class="mt-2 space-y-1">
                            <div class="flex justify-between">
                                <span>Population:</span>
                                <span class="font-semibold">${barangay.population.toLocaleString()}</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Households:</span>
                                <span class="font-semibold">${barangay.households.toLocaleString()}</span>
                            </div>
                        </div>
                    </div>
                `);

            // Add hover events for future tooltip implementation
            marker.on('mouseover', (e) => {
                this.showBarangayTooltip(e, barangay);
            });

            marker.on('mouseout', () => {
                this.hideBarangayTooltip();
            });
        });
    }

    /**
     * Filter districts based on user access rights
     */
    filterAccessibleDistricts(geoJsonData) {
        // If user is not role-restricted, return all districts
        if (!this.roleRestricted || this.accessibleBarangays.length === 0) {
            return geoJsonData;
        }

        // Create a filtered GeoJSON with only accessible districts
        const filteredFeatures = geoJsonData.features.filter(feature => {
            const districtName = feature.properties.name;
            
            // For development purposes, we'll map district names to barangay codes
            // In production, this should be properly mapped via the database
            return this.isDistrictAccessible(districtName);
        });

        return {
            ...geoJsonData,
            features: filteredFeatures
        };
    }

    /**
     * Check if a district is accessible to the current user
     */
    isDistrictAccessible(districtName) {
        // If no restrictions, allow access
        if (!this.roleRestricted) {
            return true;
        }

        // For encoders/limited users, check if their assigned barangay is in this district
        // This is a simplified check - in production you'd have proper mapping
        if (this.userBarangay && this.accessibleBarangays.length > 0) {
            // For now, if user has any accessible barangays, show all districts
            // This can be refined based on actual barangay-to-district mapping
            return this.accessibleBarangays.length > 0;
        }

        return false;
    }

    /**
     * Render Manila administrative district boundaries using GeoJSON
     */
    renderBarangayBoundaries() {
        // Remove existing barangay layer if it exists
        if (this.barangayLayer) {
            this.map.removeLayer(this.barangayLayer);
        }

        // Reset label positions for smart positioning
        this.resetLabelPositions();

        // Filter districts based on user access
        const accessibleDistricts = this.filterAccessibleDistricts(manilaDistrictBoundaries);

        // Create GeoJSON layer for Manila districts with dynamic styling
        this.barangayLayer = L.geoJSON(accessibleDistricts, {
            style: (feature) => {
                return this.getDistrictStyle(feature);
            },
            onEachFeature: (feature, layer) => {
                const props = feature.properties;
                
                // Create popup content
                const popupContent = `
                    <div class="p-4 min-w-64">
                        <h3 class="font-bold text-lg text-blue-800 mb-2">${props.name}</h3>
                        <p class="text-sm text-gray-600 mb-3">${props.description}</p>
                        
                        <div class="grid grid-cols-2 gap-3 text-sm">
                            <div class="space-y-1">
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Population:</span>
                                    <span class="font-semibold">${props.population_estimate.toLocaleString()}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Area:</span>
                                    <span class="font-semibold">${props.area_km2} km²</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Density:</span>
                                    <span class="font-semibold">${props.density_per_km2.toLocaleString()}/km²</span>
                                </div>
                            </div>
                            <div class="space-y-1">
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Barangays:</span>
                                    <span class="font-semibold">${props.barangay_count}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Legislative:</span>
                                    <span class="font-semibold">District ${props.legislative_district}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Type:</span>
                                    <span class="font-semibold">Admin District</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-3 pt-3 border-t border-gray-200">
                            <button class="w-full bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium py-2 px-3 rounded transition-colors"
                                    onclick="window.viewDistrictDetails('${props.name}')">
                                View Details
                            </button>
                        </div>
                    </div>
                `;
                
                layer.bindPopup(popupContent, {
                    maxWidth: 300,
                    className: 'district-popup'
                });

                // Hover events
                layer.on('mouseover', (e) => {
                    layer.setStyle(mapStyles.hoverStyle);
                    this.showDistrictTooltip(e, props);
                });

                layer.on('mouseout', (e) => {
                    this.barangayLayer.resetStyle(layer);
                    this.hideDistrictTooltip();
                });

                // Click events
                layer.on('click', (e) => {
                    this.selectDistrict(feature, layer);
                });
            }
        }).addTo(this.map);

        // Set optimal view for Manila city
        this.setOptimalManilaView();

        console.log('Manila administrative district boundaries loaded successfully');
    }

    /**
     * Set optimal view for Manila city with proper bounds and zoom
     */
    setOptimalManilaView() {
        // Define optimal Manila city bounds that show all districts clearly
        const manilaBounds = [
            [14.48, 120.93], // Southwest corner (more focused on Manila proper)
            [14.70, 121.05]  // Northeast corner (includes all Manila districts)
        ];

        // If we have layer data, use its bounds but constrain to Manila area
        if (this.barangayLayer && this.barangayLayer.getBounds().isValid()) {
            const layerBounds = this.barangayLayer.getBounds();
            
            // Use layer bounds but ensure they're within Manila bounds
            const constrainedBounds = [
                [
                    Math.max(layerBounds.getSouth(), manilaBounds[0][0]),
                    Math.max(layerBounds.getWest(), manilaBounds[0][1])
                ],
                [
                    Math.min(layerBounds.getNorth(), manilaBounds[1][0]),
                    Math.min(layerBounds.getEast(), manilaBounds[1][1])
                ]
            ];
            
            this.map.fitBounds(constrainedBounds, {
                padding: [30, 30],
                maxZoom: 13 // Prevent zooming too close
            });
        } else {
            // Fallback to centered Manila view
            this.map.setView([14.5995, 120.9842], 12, {
                animate: true,
                duration: 1.0
            });
        }
    }

    /**
     * Get style for a district based on current color scheme
     */
    getDistrictStyle(feature) {
        const fillColor = this.getDistrictColor(feature);
        
        return {
            ...mapStyles.defaultStyle,
            fillColor: fillColor,
            fillOpacity: 0.7
        };
    }

    /**
     * Get color for a district based on current color scheme
     */
    getDistrictColor(feature) {
        const props = feature.properties;
        
        // Try to get real API data first, fall back to static GeoJSON data
        const realData = this.getRealDistrictData(props.name);
        
        switch (this.currentColorScheme) {
            case 'population_density':
                if (realData && realData.population && realData.population.density_per_hectare) {
                    return this.getPopulationDensityColor(realData.population.density_per_hectare * 100); // Convert to per km²
                }
                return this.getPopulationDensityColor(props.density_per_km2);
                
            case 'household_density':
                if (realData && realData.households) {
                    const area = realData.area_hectares || props.area_km2 || 1;
                    const density = realData.households.total / area;
                    return this.getHouseholdDensityColor({ households: density, area_km2: 1 });
                }
                return this.getHouseholdDensityColor(props);
                
            case 'population_total':
                if (realData && realData.population) {
                    return this.getPopulationTotalColor(realData.population.total);
                }
                return this.getPopulationTotalColor(props.population_estimate);
                
            case 'household_total':
                if (realData && realData.households) {
                    return this.getHouseholdTotalColor(realData.households.total);
                }
                return this.getHouseholdTotalColor(props.barangay_count * 50);
                
            case 'legislative_district':
                return this.getLegislativeDistrictColor(props.legislative_district);
                
            case 'demographic_seniors':
                if (realData && realData.population && realData.population.special_populations) {
                    return this.getDemographicColor(realData.population.special_populations.seniors);
                }
                return this.getDemographicColor(props.population_estimate * 0.12);
                
            case 'demographic_children':
                if (realData && realData.population && realData.population.special_populations) {
                    return this.getDemographicColor(realData.population.special_populations.children);
                }
                return this.getDemographicColor(props.population_estimate * 0.25);
                
            case 'demographic_pwd':
                if (realData && realData.population && realData.population.special_populations) {
                    return this.getDemographicColor(realData.population.special_populations.pwd);
                }
                return this.getDemographicColor(props.population_estimate * 0.05);
                
            case 'demographic_4ps':
                if (realData && realData.population && realData.population.special_populations) {
                    return this.getDemographicColor(realData.population.special_populations.fourps_beneficiary);
                }
                return this.getDemographicColor(props.population_estimate * 0.15);
                
            case 'civic_voters':
                if (realData && realData.civic && realData.civic.voters) {
                    return this.getCivicColor(realData.civic.voters.registered);
                }
                return this.getCivicColor(props.population_estimate * 0.65);
                
            default:
                return this.getPopulationDensityColor(props.density_per_km2);
        }
    }

    /**
     * Get real district data from API response if available
     */
    getRealDistrictData(districtName) {
        if (!this.barangayData || !Array.isArray(this.barangayData)) {
            return null;
        }
        
        // Find district in API data
        return this.barangayData.find(data => data.name === districtName);
    }

    /**
     * Color scheme for population density (people per km²)
     */
    getPopulationDensityColor(density) {
        if (density > 75000) return '#800026'; // Very high density
        if (density > 60000) return '#BD0026'; // High density
        if (density > 45000) return '#E31A1C'; // Medium-high density
        if (density > 30000) return '#FC4E2A'; // Medium density
        if (density > 20000) return '#FD8D3C'; // Medium-low density
        if (density > 10000) return '#FEB24C'; // Low density
        if (density > 5000) return '#FED976';  // Very low density
        return '#FFEDA0'; // Extremely low density
    }

    /**
     * Color scheme for household density
     */
    getHouseholdDensityColor(props) {
        const households = props.barangay_count * 50; // Estimated households
        const area = props.area_km2 || 1;
        const density = households / area;
        
        if (density > 15000) return '#800026';
        if (density > 12000) return '#BD0026';
        if (density > 9000) return '#E31A1C';
        if (density > 6000) return '#FC4E2A';
        if (density > 4000) return '#FD8D3C';
        if (density > 2000) return '#FEB24C';
        if (density > 1000) return '#FED976';
        return '#FFEDA0';
    }

    /**
     * Color scheme for total population
     */
    getPopulationTotalColor(population) {
        if (population > 500000) return '#800026';
        if (population > 300000) return '#BD0026';
        if (population > 200000) return '#E31A1C';
        if (population > 150000) return '#FC4E2A';
        if (population > 100000) return '#FD8D3C';
        if (population > 50000) return '#FEB24C';
        if (population > 25000) return '#FED976';
        return '#FFEDA0';
    }

    /**
     * Color scheme for total households
     */
    getHouseholdTotalColor(households) {
        if (households > 100000) return '#800026';
        if (households > 75000) return '#BD0026';
        if (households > 50000) return '#E31A1C';
        if (households > 35000) return '#FC4E2A';
        if (households > 25000) return '#FD8D3C';
        if (households > 15000) return '#FEB24C';
        if (households > 8000) return '#FED976';
        return '#FFEDA0';
    }

    /**
     * Color scheme for legislative districts
     */
    getLegislativeDistrictColor(district) {
        const colors = {
            1: '#1f77b4', // Blue
            2: '#ff7f0e', // Orange
            3: '#2ca02c', // Green
            4: '#d62728', // Red
            5: '#9467bd', // Purple
            6: '#8c564b'  // Brown
        };
        return colors[district] || '#7f7f7f';
    }

    /**
     * Color scheme for demographic data
     */
    getDemographicColor(value) {
        if (value > 50000) return '#8c2d04';
        if (value > 30000) return '#cc4c02';
        if (value > 20000) return '#ec7014';
        if (value > 15000) return '#fe9929';
        if (value > 10000) return '#fec44f';
        if (value > 5000) return '#fee391';
        if (value > 2000) return '#fff7bc';
        return '#ffffe5';
    }

    /**
     * Color scheme for civic data
     */
    getCivicColor(value) {
        if (value > 300000) return '#08519c';
        if (value > 200000) return '#3182bd';
        if (value > 150000) return '#6baed6';
        if (value > 100000) return '#9ecae1';
        if (value > 50000) return '#c6dbef';
        if (value > 25000) return '#deebf7';
        if (value > 10000) return '#f7fbff';
        return '#ffffff';
    }

    /**
     * Change color scheme and refresh map
     */
    changeColorScheme(scheme) {
        this.currentColorScheme = scheme;
        
        // Update district styles
        if (this.barangayLayer) {
            this.barangayLayer.eachLayer((layer) => {
                const newStyle = this.getDistrictStyle(layer.feature);
                layer.setStyle(newStyle);
            });
        }
        
        // Update legend to match new color scheme
        this.updateLegend();
        
        // Trigger custom event
        this.triggerCustomEvent('colorSchemeChanged', {
            scheme: scheme
        });
        
        console.log('Color scheme changed to:', scheme);
    }

    /**
     * Update legend based on current color scheme
     */
    updateLegend() {
        // This will be implemented in task 5.12.10
        console.log('Legend update will be implemented in task 5.12.10');
    }

    /**
     * Refresh choropleth colors with current data
     */
    refreshChoropleth() {
        if (!this.barangayLayer) return;
        
        // Add animation class
        const mapContainer = this.map.getContainer();
        mapContainer.classList.add('color-scheme-changing');
        
        // Update each district's color
        this.barangayLayer.eachLayer((layer) => {
            const newStyle = this.getDistrictStyle(layer.feature);
            layer.setStyle(newStyle);
        });
        
        // Remove animation class after animation completes
        setTimeout(() => {
            mapContainer.classList.remove('color-scheme-changing');
        }, 500);
        
        console.log('Choropleth refreshed with current color scheme:', this.currentColorScheme);
    }

    /**
     * Get color scheme information for external use
     */
    getColorSchemeInfo() {
        const schemes = {
            'population_density': {
                name: 'Population Density',
                unit: 'people/km²',
                description: 'Color districts by population density per square kilometer',
                type: 'gradient'
            },
            'household_density': {
                name: 'Household Density',
                unit: 'households/km²',
                description: 'Color districts by household concentration',
                type: 'gradient'
            },
            'population_total': {
                name: 'Total Population',
                unit: 'people',
                description: 'Color districts by total population count',
                type: 'gradient'
            },
            'household_total': {
                name: 'Total Households',
                unit: 'households',
                description: 'Color districts by total household count',
                type: 'gradient'
            },
            'legislative_district': {
                name: 'Legislative Districts',
                unit: 'district',
                description: 'Color districts by legislative district assignment',
                type: 'categorical'
            },
            'demographic_seniors': {
                name: 'Senior Citizens',
                unit: 'seniors',
                description: 'Color districts by senior citizen population (60+)',
                type: 'gradient'
            },
            'demographic_children': {
                name: 'Children',
                unit: 'children',
                description: 'Color districts by child population (0-17)',
                type: 'gradient'
            },
            'demographic_pwd': {
                name: 'PWDs',
                unit: 'PWDs',
                description: 'Color districts by Persons with Disabilities count',
                type: 'gradient'
            },
            'demographic_4ps': {
                name: '4Ps Beneficiaries',
                unit: 'beneficiaries',
                description: 'Color districts by 4Ps program beneficiaries',
                type: 'gradient'
            },
            'civic_voters': {
                name: 'Registered Voters',
                unit: 'voters',
                description: 'Color districts by registered voter count',
                type: 'gradient'
            }
        };
        
        return {
            current: this.currentColorScheme,
            available: schemes,
            currentInfo: schemes[this.currentColorScheme]
        };
    }

    /**
     * Show district tooltip on hover
     */
    showDistrictTooltip(event, districtData) {
        // Hide any existing tooltip
        this.hideDistrictTooltip();
        
        // Create tooltip element
        this.currentTooltip = this.createTooltipElement(districtData);
        
        // Position tooltip near mouse cursor
        this.positionTooltip(event, this.currentTooltip);
        
        // Add to map container
        this.map.getContainer().appendChild(this.currentTooltip);
        
        // Animate in
        setTimeout(() => {
            if (this.currentTooltip) {
                this.currentTooltip.classList.add('tooltip-visible');
            }
        }, 10);
    }

    /**
     * Hide district tooltip
     */
    hideDistrictTooltip() {
        if (this.currentTooltip) {
            // Animate out
            this.currentTooltip.classList.add('tooltip-hiding');
            
            // Remove after animation
            setTimeout(() => {
                if (this.currentTooltip && this.currentTooltip.parentNode) {
                    this.currentTooltip.parentNode.removeChild(this.currentTooltip);
                }
                this.currentTooltip = null;
            }, 200);
        }
    }

    /**
     * Create tooltip element with district data
     */
    createTooltipElement(districtData) {
        const tooltip = document.createElement('div');
        tooltip.className = 'district-tooltip';
        
        // Build tooltip content based on data availability
        const content = this.buildTooltipContent(districtData);
        tooltip.innerHTML = content;
        
        return tooltip;
    }

    /**
     * Build comprehensive tooltip content
     */
    buildTooltipContent(data) {
        // Handle both real API data and GeoJSON static data
        const name = data.name || 'Unknown District';
        const population = this.getPopulationData(data);
        const households = this.getHouseholdData(data);
        const demographics = this.getDemographicData(data);
        const civic = this.getCivicData(data);
        
        return `
            <div class="tooltip-header">
                <h3 class="tooltip-title">${name}</h3>
                <span class="tooltip-district">${data.district || data.legislative_district ? `Legislative District ${data.legislative_district}` : ''}</span>
            </div>
            
            <div class="tooltip-body">
                <div class="tooltip-section">
                    <div class="tooltip-row">
                        <span class="tooltip-label">
                            <i class="tooltip-icon">👥</i>
                            Population:
                        </span>
                        <span class="tooltip-value">${population.total.toLocaleString()}</span>
                    </div>
                    
                    ${population.male !== undefined ? `
                    <div class="tooltip-row tooltip-sub">
                        <span class="tooltip-label">Male:</span>
                        <span class="tooltip-value">${population.male.toLocaleString()} (${this.calculatePercentage(population.male, population.total)}%)</span>
                    </div>
                    <div class="tooltip-row tooltip-sub">
                        <span class="tooltip-label">Female:</span>
                        <span class="tooltip-value">${population.female.toLocaleString()} (${this.calculatePercentage(population.female, population.total)}%)</span>
                    </div>
                    ` : ''}
                </div>
                
                <div class="tooltip-section">
                    <div class="tooltip-row">
                        <span class="tooltip-label">
                            <i class="tooltip-icon">🏠</i>
                            Households:
                        </span>
                        <span class="tooltip-value">${households.total.toLocaleString()}</span>
                    </div>
                    
                    ${households.averageSize ? `
                    <div class="tooltip-row tooltip-sub">
                        <span class="tooltip-label">Avg. Size:</span>
                        <span class="tooltip-value">${households.averageSize} persons</span>
                    </div>
                    ` : ''}
                </div>
                
                ${this.shouldShowDensity(data) ? `
                <div class="tooltip-section">
                    <div class="tooltip-row">
                        <span class="tooltip-label">
                            <i class="tooltip-icon">📊</i>
                            Density:
                        </span>
                        <span class="tooltip-value">${this.getDensityDisplay(data)}</span>
                    </div>
                </div>
                ` : ''}
                
                ${this.shouldShowDemographics(demographics) ? `
                <div class="tooltip-section">
                    <div class="tooltip-section-title">Demographics</div>
                    ${demographics.seniors > 0 ? `
                    <div class="tooltip-row tooltip-sub">
                        <span class="tooltip-label">Seniors (60+):</span>
                        <span class="tooltip-value">${demographics.seniors.toLocaleString()}</span>
                    </div>
                    ` : ''}
                    ${demographics.children > 0 ? `
                    <div class="tooltip-row tooltip-sub">
                        <span class="tooltip-label">Children (0-17):</span>
                        <span class="tooltip-value">${demographics.children.toLocaleString()}</span>
                    </div>
                    ` : ''}
                    ${demographics.pwd > 0 ? `
                    <div class="tooltip-row tooltip-sub">
                        <span class="tooltip-label">PWDs:</span>
                        <span class="tooltip-value">${demographics.pwd.toLocaleString()}</span>
                    </div>
                    ` : ''}
                    ${demographics.fourps_beneficiary > 0 ? `
                    <div class="tooltip-row tooltip-sub">
                        <span class="tooltip-label">4Ps:</span>
                        <span class="tooltip-value">${demographics.fourps_beneficiary.toLocaleString()}</span>
                    </div>
                    ` : ''}
                </div>
                ` : ''}
                
                ${this.shouldShowCivic(civic) ? `
                <div class="tooltip-section">
                    <div class="tooltip-section-title">Civic Participation</div>
                    ${civic.registered > 0 ? `
                    <div class="tooltip-row tooltip-sub">
                        <span class="tooltip-label">Registered Voters:</span>
                        <span class="tooltip-value">${civic.registered.toLocaleString()}</span>
                    </div>
                    ` : ''}
                    ${civic.registrationRate > 0 ? `
                    <div class="tooltip-row tooltip-sub">
                        <span class="tooltip-label">Registration Rate:</span>
                        <span class="tooltip-value">${civic.registrationRate}%</span>
                    </div>
                    ` : ''}
                </div>
                ` : ''}
            </div>
            
            <div class="tooltip-footer">
                <span class="tooltip-hint">Click for detailed view</span>
            </div>
        `;
    }

    /**
     * Extract population data from district data
     */
    getPopulationData(data) {
        // Handle API response format
        if (data.population && typeof data.population === 'object') {
            return {
                total: data.population.total || 0,
                male: data.population.male || undefined,
                female: data.population.female || undefined
            };
        }
        
        // Handle GeoJSON static data
        return {
            total: data.population_estimate || data.population || 0,
            male: undefined,
            female: undefined
        };
    }

    /**
     * Extract household data from district data
     */
    getHouseholdData(data) {
        // Handle API response format
        if (data.households && typeof data.households === 'object') {
            return {
                total: data.households.total || 0,
                averageSize: data.households.average_size || data.households.averageSize
            };
        }
        
        // Handle GeoJSON static data or simple number
        return {
            total: data.households || 0,
            averageSize: undefined
        };
    }

    /**
     * Extract demographic data from district data
     */
    getDemographicData(data) {
        // Handle API response format
        if (data.population && data.population.special_populations) {
            return data.population.special_populations;
        }
        
        // Return empty demographics for static data
        return {
            seniors: 0,
            children: 0,
            pwd: 0,
            fourps_beneficiary: 0
        };
    }

    /**
     * Extract civic data from district data
     */
    getCivicData(data) {
        // Handle API response format
        if (data.civic && data.civic.voters) {
            return {
                registered: data.civic.voters.registered || 0,
                registrationRate: data.civic.voters.registration_rate || 0
            };
        }
        
        // Return empty civic data for static data
        return {
            registered: 0,
            registrationRate: 0
        };
    }

    /**
     * Calculate percentage with proper rounding
     */
    calculatePercentage(part, total) {
        if (total === 0) return '0';
        return ((part / total) * 100).toFixed(1);
    }

    /**
     * Check if density should be shown
     */
    shouldShowDensity(data) {
        return data.density_per_km2 || data.area_hectares || data.area_km2;
    }

    /**
     * Get density display string
     */
    getDensityDisplay(data) {
        if (data.density_per_km2) {
            return `${data.density_per_km2.toLocaleString()}/km²`;
        }
        
        const population = this.getPopulationData(data).total;
        if (data.area_hectares && population > 0) {
            const densityPerHectare = population / data.area_hectares;
            return `${densityPerHectare.toFixed(1)}/hectare`;
        }
        
        if (data.area_km2 && population > 0) {
            const densityPerKm2 = population / data.area_km2;
            return `${densityPerKm2.toFixed(0)}/km²`;
        }
        
        return 'N/A';
    }

    /**
     * Check if demographics section should be shown
     */
    shouldShowDemographics(demographics) {
        if (!demographics) return false;
        
        return demographics.seniors > 0 || 
               demographics.children > 0 || 
               demographics.pwd > 0 || 
               demographics.fourps_beneficiary > 0;
    }

    /**
     * Check if civic section should be shown
     */
    shouldShowCivic(civic) {
        return civic.registered > 0 || civic.registrationRate > 0;
    }

    /**
     * Position tooltip relative to mouse cursor
     */
    positionTooltip(event, tooltip) {
        const map = this.map;
        const mapContainer = map.getContainer();
        const containerRect = mapContainer.getBoundingClientRect();
        
        // Get mouse position relative to map container
        let x = event.containerPoint ? event.containerPoint.x : event.layerPoint.x;
        let y = event.containerPoint ? event.containerPoint.y : event.layerPoint.y;
        
        // Offset from cursor
        const offsetX = 15;
        const offsetY = -10;
        
        // Set initial position
        tooltip.style.left = (x + offsetX) + 'px';
        tooltip.style.top = (y + offsetY) + 'px';
        
        // Check bounds after tooltip is added to DOM
        setTimeout(() => {
            if (!tooltip.parentNode) return;
            
            const tooltipRect = tooltip.getBoundingClientRect();
            const containerRect = mapContainer.getBoundingClientRect();
            
            let newX = x + offsetX;
            let newY = y + offsetY;
            
            // Adjust if tooltip goes off right edge
            if (newX + tooltipRect.width > containerRect.width) {
                newX = x - tooltipRect.width - offsetX;
            }
            
            // Adjust if tooltip goes off bottom edge
            if (newY + tooltipRect.height > containerRect.height) {
                newY = y - tooltipRect.height + offsetY;
            }
            
            // Adjust if tooltip goes off left edge
            if (newX < 0) {
                newX = offsetX;
            }
            
            // Adjust if tooltip goes off top edge
            if (newY < 0) {
                newY = offsetY;
            }
            
            tooltip.style.left = newX + 'px';
            tooltip.style.top = newY + 'px';
        }, 5);
    }

    /**
     * Show barangay tooltip on hover (legacy method for individual barangays)
     */
    showBarangayTooltip(event, barangayData) {
        // Use the same tooltip system for individual barangays
        this.showDistrictTooltip(event, barangayData);
    }

    /**
     * Hide barangay tooltip (legacy method for individual barangays)
     */
    hideBarangayTooltip() {
        // Use the same hide method
        this.hideDistrictTooltip();
    }

    /**
     * Select a district and highlight it
     */
    selectDistrict(feature, layer) {
        // Reset all layers to default style
        if (this.barangayLayer) {
            this.barangayLayer.eachLayer((l) => {
                this.barangayLayer.resetStyle(l);
            });
        }

        // Apply selected style to clicked district
        layer.setStyle(mapStyles.selectedStyle);

        // Store selected district
        this.selectedDistrict = feature.properties;

        console.log('Selected district:', feature.properties.name);

        // Show detailed information panel
        this.showDistrictDetails(feature.properties);

        // Trigger custom event for district selection
        if (typeof window.onDistrictSelected === 'function') {
            window.onDistrictSelected(feature.properties);
        }
    }

    /**
     * Show detailed district information panel
     */
    async showDistrictDetails(districtData) {
        // Show the panel
        this.showDetailsPanel();

        // Update title
        const title = this.detailsPanel.querySelector('.details-title');
        title.textContent = `${districtData.name} - District Information`;

        // Show loading state
        this.showDetailsPanelLoading();

        try {
            // Try to get detailed data from API
            const detailedData = await this.getDetailedDistrictData(districtData);
            
            // Build and show detailed content
            this.renderDetailedContent(detailedData);
            
        } catch (error) {
            console.error('Failed to load detailed district data:', error);
            this.showDetailsPanelError(error.message);
        }
    }

    /**
     * Get detailed district data from API
     */
    async getDetailedDistrictData(districtData) {
        // Try API first
        try {
            const response = await fetch(`/map/district/${encodeURIComponent(districtData.name)}/summary`, {
                method: 'GET',
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                }
            });

            if (response.ok) {
                const data = await response.json();
                return data.data;
            }
        } catch (error) {
            console.warn('API request failed, using static data:', error.message);
        }

        // Fallback to enhanced static data
        return this.buildDetailedStaticData(districtData);
    }

    /**
     * Build detailed data from static GeoJSON
     */
    buildDetailedStaticData(districtData) {
        const realData = this.getRealDistrictData(districtData.name);
        
        return {
            district: {
                name: districtData.name,
                legislative_district: districtData.legislative_district,
                description: districtData.description,
                area_km2: districtData.area_km2,
                barangay_count: districtData.barangay_count
            },
            summary: realData ? {
                total_population: realData.population?.total || districtData.population_estimate,
                total_households: realData.households?.total || (districtData.barangay_count * 50),
                average_density: realData.population?.density_per_hectare || districtData.density_per_km2
            } : {
                total_population: districtData.population_estimate,
                total_households: districtData.barangay_count * 50,
                average_density: districtData.density_per_km2
            },
            barangays: this.generateBarangayList(districtData),
            demographics: realData?.population?.special_populations || this.estimateDemographics(districtData),
            civic: realData?.civic || this.estimateCivicData(districtData),
            lastUpdated: new Date().toISOString()
        };
    }

    /**
     * Generate estimated barangay list for district
     */
    generateBarangayList(districtData) {
        const barangays = [];
        const avgPopulation = Math.floor(districtData.population_estimate / districtData.barangay_count);
        
        for (let i = 1; i <= Math.min(districtData.barangay_count, 10); i++) {
            barangays.push({
                name: `${districtData.name} Barangay ${i}`,
                population: avgPopulation + (Math.random() * 500 - 250),
                households: Math.floor(avgPopulation / 4.5),
                area_hectares: Math.random() * 50 + 10
            });
        }
        
        return barangays;
    }

    /**
     * Estimate demographics from district data
     */
    estimateDemographics(districtData) {
        const population = districtData.population_estimate;
        return {
            seniors: Math.floor(population * 0.12),
            children: Math.floor(population * 0.25),
            pwd: Math.floor(population * 0.05),
            fourps_beneficiary: Math.floor(population * 0.15),
            ofw: Math.floor(population * 0.08),
            indigenous: Math.floor(population * 0.02)
        };
    }

    /**
     * Estimate civic data from district data
     */
    estimateCivicData(districtData) {
        const population = districtData.population_estimate;
        const eligible = Math.floor(population * 0.65);
        const registered = Math.floor(eligible * 0.85);
        
        return {
            voters: {
                eligible: eligible,
                registered: registered,
                active: Math.floor(registered * 0.75),
                registration_rate: 85,
                participation_rate: 75
            }
        };
    }

    /**
     * Show details panel
     */
    showDetailsPanel() {
        if (this.detailsPanel) {
            this.detailsPanel.classList.add('visible');
            this.detailsPanelVisible = true;
            document.body.classList.add('details-panel-open');
        }
    }

    /**
     * Hide details panel
     */
    hideDetailsPanel() {
        if (this.detailsPanel) {
            this.detailsPanel.classList.remove('visible');
            this.detailsPanelVisible = false;
            document.body.classList.remove('details-panel-open');
        }

        // Clear district selection
        this.clearSelection();
    }

    /**
     * Show loading state in details panel
     */
    showDetailsPanelLoading() {
        const content = this.detailsPanel.querySelector('.details-content');
        content.innerHTML = `
            <div class="loading-state">
                <div class="loading-spinner"></div>
                <p>Loading district information...</p>
            </div>
        `;
    }

    /**
     * Show error state in details panel
     */
    showDetailsPanelError(message) {
        const content = this.detailsPanel.querySelector('.details-content');
        content.innerHTML = `
            <div class="error-state">
                <div class="error-icon">⚠️</div>
                <h4>Failed to Load Data</h4>
                <p>${message}</p>
                <button class="retry-button" onclick="this.closest('.details-panel').querySelector('.details-close').click()">
                    Close
                </button>
            </div>
        `;
    }

    /**
     * Render detailed content in the panel
     */
    renderDetailedContent(data) {
        const content = this.detailsPanel.querySelector('.details-content');
        
        content.innerHTML = `
            <div class="district-overview">
                <div class="overview-header">
                    <h4>${data.district.name}</h4>
                    <span class="legislative-badge">Legislative District ${data.district.legislative_district}</span>
                </div>
                <p class="district-description">${data.district.description}</p>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">👥</div>
                    <div class="stat-content">
                        <div class="stat-value">${data.summary.total_population.toLocaleString()}</div>
                        <div class="stat-label">Total Population</div>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">🏠</div>
                    <div class="stat-content">
                        <div class="stat-value">${data.summary.total_households.toLocaleString()}</div>
                        <div class="stat-label">Households</div>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">📊</div>
                    <div class="stat-content">
                        <div class="stat-value">${data.summary.average_density.toLocaleString()}</div>
                        <div class="stat-label">Density/km²</div>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">📍</div>
                    <div class="stat-content">
                        <div class="stat-value">${data.district.barangay_count}</div>
                        <div class="stat-label">Barangays</div>
                    </div>
                </div>
            </div>

            ${this.renderDemographicsSection(data.demographics)}
            ${this.renderCivicSection(data.civic)}
            ${this.renderBarangaysSection(data.barangays)}
            
            <div class="details-footer">
                <div class="last-updated">
                    Last updated: ${new Date(data.lastUpdated).toLocaleString()}
                </div>
                <div class="action-buttons">
                    <button class="action-btn secondary" onclick="window.exportDistrictData?.('${data.district.name}')">
                        Export Data
                    </button>
                    <button class="action-btn primary" onclick="window.viewDistrictReports?.('${data.district.name}')">
                        View Reports
                    </button>
                </div>
            </div>
        `;
    }

    /**
     * Render demographics section
     */
    renderDemographicsSection(demographics) {
        return `
            <div class="details-section">
                <h5 class="section-title">Demographics</h5>
                <div class="demographic-grid">
                    <div class="demo-item">
                        <span class="demo-label">Seniors (60+):</span>
                        <span class="demo-value">${demographics.seniors?.toLocaleString() || 'N/A'}</span>
                    </div>
                    <div class="demo-item">
                        <span class="demo-label">Children (0-17):</span>
                        <span class="demo-value">${demographics.children?.toLocaleString() || 'N/A'}</span>
                    </div>
                    <div class="demo-item">
                        <span class="demo-label">PWDs:</span>
                        <span class="demo-value">${demographics.pwd?.toLocaleString() || 'N/A'}</span>
                    </div>
                    <div class="demo-item">
                        <span class="demo-label">4Ps Beneficiaries:</span>
                        <span class="demo-value">${demographics.fourps_beneficiary?.toLocaleString() || 'N/A'}</span>
                    </div>
                    <div class="demo-item">
                        <span class="demo-label">OFWs:</span>
                        <span class="demo-value">${demographics.ofw?.toLocaleString() || 'N/A'}</span>
                    </div>
                    <div class="demo-item">
                        <span class="demo-label">Indigenous:</span>
                        <span class="demo-value">${demographics.indigenous?.toLocaleString() || 'N/A'}</span>
                    </div>
                </div>
            </div>
        `;
    }

    /**
     * Render civic participation section
     */
    renderCivicSection(civic) {
        const voters = civic.voters || {};
        return `
            <div class="details-section">
                <h5 class="section-title">Civic Participation</h5>
                <div class="civic-grid">
                    <div class="civic-item">
                        <span class="civic-label">Eligible Voters:</span>
                        <span class="civic-value">${voters.eligible?.toLocaleString() || 'N/A'}</span>
                    </div>
                    <div class="civic-item">
                        <span class="civic-label">Registered:</span>
                        <span class="civic-value">${voters.registered?.toLocaleString() || 'N/A'}</span>
                    </div>
                    <div class="civic-item">
                        <span class="civic-label">Registration Rate:</span>
                        <span class="civic-value">${voters.registration_rate || 'N/A'}%</span>
                    </div>
                    <div class="civic-item">
                        <span class="civic-label">Participation Rate:</span>
                        <span class="civic-value">${voters.participation_rate || 'N/A'}%</span>
                    </div>
                </div>
            </div>
        `;
    }

    /**
     * Render barangays section
     */
    renderBarangaysSection(barangays) {
        if (!barangays || barangays.length === 0) {
            return `
                <div class="details-section">
                    <h5 class="section-title">Barangays</h5>
                    <p class="no-data">No barangay data available</p>
                </div>
            `;
        }

        const barangaysList = barangays.slice(0, 10).map(barangay => `
            <div class="barangay-item">
                <div class="barangay-name">${barangay.name}</div>
                <div class="barangay-stats">
                    <span class="barangay-stat">
                        <small>Pop:</small> ${Math.floor(barangay.population).toLocaleString()}
                    </span>
                    <span class="barangay-stat">
                        <small>HH:</small> ${Math.floor(barangay.households).toLocaleString()}
                    </span>
                </div>
            </div>
        `).join('');

        return `
            <div class="details-section">
                <h5 class="section-title">Barangays <span class="section-count">(Showing ${Math.min(barangays.length, 10)} of ${barangays.length})</span></h5>
                <div class="barangays-list">
                    ${barangaysList}
                </div>
                ${barangays.length > 10 ? `
                    <div class="show-more">
                        <button class="show-more-btn" onclick="this.closest('.details-panel').dispatchEvent(new CustomEvent('showMoreBarangays'))">
                            Show ${barangays.length - 10} more barangays
                        </button>
                    </div>
                ` : ''}
            </div>
        `;
    }

    /**
     * Get map bounds for current view
     */
    getBounds() {
        return this.map.getBounds();
    }

    /**
     * Fit map to Manila bounds
     */
    fitToManila() {
        this.map.fitBounds(this.options.maxBounds);
    }

    /**
     * Destroy map instance
     */
    destroy() {
        if (this.map) {
            this.map.remove();
            this.map = null;
        }
    }
}

// Make ManilaMap available globally
window.ManilaMap = ManilaMap;

// Export for use in other modules
export default ManilaMap;

// Global initialization function for Blade templates
window.initManilaMap = function(containerId, options = {}) {
    return new ManilaMap(containerId, options);
};

// Global function for viewing district details
window.viewDistrictDetails = function(districtName) {
    console.log('Viewing details for district:', districtName);
    
    // This will be implemented when we have the proper controller endpoints
    // For now, we can trigger a custom event or redirect to a details page
    const district = getDistrictByName(districtName);
    if (district) {
        const event = new CustomEvent('districtDetailsRequested', {
            detail: district.properties
        });
        window.dispatchEvent(event);
    }
};

// Global function for district selection callback
window.onDistrictSelected = function(districtData) {
    console.log('District selected:', districtData.name);
    
    // Custom event for district selection
    const event = new CustomEvent('districtSelected', {
        detail: districtData
    });
    window.dispatchEvent(event);
};

/**
 * MapContextMenu class for right-click context menu
 */
class MapContextMenu {
    constructor(items) {
        this.items = items;
        this.element = null;
        this.currentLatlng = null;
        this.createMenu();
    }

    createMenu() {
        this.element = document.createElement('div');
        this.element.className = 'map-context-menu';
        this.element.style.cssText = `
            position: absolute;
            background: white;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
            z-index: 1000;
            display: none;
            min-width: 150px;
        `;

        this.items.forEach((item, index) => {
            const menuItem = document.createElement('div');
            menuItem.className = 'context-menu-item';
            menuItem.textContent = item.text;
            menuItem.style.cssText = `
                padding: 8px 12px;
                cursor: pointer;
                border-bottom: ${index < this.items.length - 1 ? '1px solid #eee' : 'none'};
            `;

            menuItem.addEventListener('mouseenter', () => {
                menuItem.style.backgroundColor = '#f0f0f0';
            });

            menuItem.addEventListener('mouseleave', () => {
                menuItem.style.backgroundColor = 'white';
            });

            menuItem.addEventListener('click', () => {
                if (item.callback && this.currentLatlng) {
                    item.callback(this.currentLatlng);
                }
                this.hide();
            });

            this.element.appendChild(menuItem);
        });

        document.body.appendChild(this.element);

        // Hide menu when clicking elsewhere
        document.addEventListener('click', (e) => {
            if (!this.element.contains(e.target)) {
                this.hide();
            }
        });
    }

    show(point, latlng) {
        this.currentLatlng = latlng;
        this.element.style.left = point.x + 'px';
        this.element.style.top = point.y + 'px';
        this.element.style.display = 'block';

        // Adjust position if menu goes off-screen
        const rect = this.element.getBoundingClientRect();
        const windowWidth = window.innerWidth;
        const windowHeight = window.innerHeight;

        if (rect.right > windowWidth) {
            this.element.style.left = (point.x - rect.width) + 'px';
        }

        if (rect.bottom > windowHeight) {
            this.element.style.top = (point.y - rect.height) + 'px';
        }
    }

    hide() {
        this.element.style.display = 'none';
        this.currentLatlng = null;
    }

    destroy() {
        if (this.element && this.element.parentNode) {
            this.element.parentNode.removeChild(this.element);
        }
    }
}
