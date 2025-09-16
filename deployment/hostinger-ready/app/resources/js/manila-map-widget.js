/**
 * Manila Map Widget Component
 * Reusable map widget for dashboard integration with customizable view options
 * 
 * Features:
 * - Compact dashboard display
 * - Customizable dimensions and themes
 * - Multiple view modes (overview, detailed, mini)
 * - Data filtering and role-based access
 * - Responsive design for various container sizes
 * - Integration with existing ManilaMap functionality
 */

import ManilaMap from './manila-map.js';

export class ManilaMapWidget {
    constructor(container, options = {}) {
        this.container = typeof container === 'string' ? document.querySelector(container) : container;
        this.options = {
            // Widget dimensions
            width: '100%',
            height: '400px',
            minHeight: '300px',
            
            // Widget mode configuration
            mode: 'overview', // 'overview', 'detailed', 'mini', 'compact'
            theme: 'default', // 'default', 'dark', 'light', 'government'
            
            // Map configuration
            interactive: true,
            showControls: true,
            showTooltips: true,
            showDetailsPanel: true,
            enableDrillDown: true,
            
            // Color scheme options
            defaultColorScheme: 'population_density',
            availableColorSchemes: ['population_density', 'household_density', 'legislative_district'],
            showColorSchemeControl: true,
            
            // Data filtering
            roleBasedFiltering: true,
            allowedBarangays: null, // Array of barangay codes or null for all
            dataRefreshInterval: 300000, // 5 minutes in milliseconds
            
            // UI customization
            showTitle: true,
            title: 'Manila Administrative Districts',
            showLegend: true,
            showStats: true,
            compactStats: false,
            
            // Event callbacks
            onDistrictSelect: null,
            onDataLoad: null,
            onError: null,
            
            // Integration options
            exportEnabled: false,
            fullscreenEnabled: false,
            
            ...options
        };
        
        this.map = null;
        this.widgetContainer = null;
        this.statsPanel = null;
        this.titleElement = null;
        this.loadingElement = null;
        this.errorElement = null;
        this.refreshTimer = null;
        
        this.init();
    }

    /**
     * Initialize the widget
     */
    init() {
        this.validateContainer();
        this.createWidgetStructure();
        this.applyTheme();
        this.initializeMap();
        this.setupEventListeners();
        this.startDataRefresh();
    }

    /**
     * Validate the container element
     */
    validateContainer() {
        if (!this.container) {
            throw new Error('ManilaMapWidget: Container element not found');
        }
        
        if (!this.container.offsetParent && this.container !== document.body) {
            console.warn('ManilaMapWidget: Container may not be visible');
        }
    }

    /**
     * Create the widget structure
     */
    createWidgetStructure() {
        // Clear existing content
        this.container.innerHTML = '';
        
        // Apply container classes
        this.container.classList.add('manila-map-widget', `mode-${this.options.mode}`, `theme-${this.options.theme}`);
        
        // Set dimensions
        this.container.style.width = this.options.width;
        this.container.style.height = this.options.height;
        this.container.style.minHeight = this.options.minHeight;
        
        // Create widget HTML structure
        this.container.innerHTML = `
            <div class="widget-header ${this.options.showTitle ? '' : 'hidden'}">
                <h3 class="widget-title">${this.options.title}</h3>
                <div class="widget-actions">
                    ${this.options.showColorSchemeControl ? this.createColorSchemeSelector() : ''}
                    ${this.options.fullscreenEnabled ? '<button class="action-btn fullscreen-btn" title="Fullscreen"><span>⛶</span></button>' : ''}
                    ${this.options.exportEnabled ? '<button class="action-btn export-btn" title="Export"><span>📤</span></button>' : ''}
                </div>
            </div>
            
            <div class="widget-body">
                <div class="map-container-widget" id="map-${this.generateId()}"></div>
                
                ${this.options.showStats ? this.createStatsPanel() : ''}
                
                <div class="widget-loading hidden">
                    <div class="loading-spinner"></div>
                    <span>Loading map data...</span>
                </div>
                
                <div class="widget-error hidden">
                    <div class="error-icon">⚠️</div>
                    <span class="error-message">Failed to load map</span>
                    <button class="retry-btn">Retry</button>
                </div>
            </div>
            
            <div class="widget-footer ${this.options.mode === 'mini' ? 'hidden' : ''}">
                <div class="last-update">Updated: <span class="update-time">--</span></div>
                <div class="data-coverage">Coverage: <span class="coverage-percent">--</span></div>
            </div>
        `;
        
        // Cache important elements
        this.widgetContainer = this.container.querySelector('.widget-body');
        this.statsPanel = this.container.querySelector('.stats-panel');
        this.titleElement = this.container.querySelector('.widget-title');
        this.loadingElement = this.container.querySelector('.widget-loading');
        this.errorElement = this.container.querySelector('.widget-error');
    }

    /**
     * Create color scheme selector HTML
     */
    createColorSchemeSelector() {
        const schemes = this.options.availableColorSchemes;
        const options = schemes.map(scheme => {
            const labels = {
                'population_density': 'Population Density',
                'household_density': 'Household Density',
                'legislative_district': 'Legislative District',
                'total_population': 'Total Population',
                'total_households': 'Total Households'
            };
            return `<option value="${scheme}">${labels[scheme] || scheme}</option>`;
        }).join('');
        
        return `
            <select class="color-scheme-select" title="Color Scheme">
                ${options}
            </select>
        `;
    }

    /**
     * Create stats panel HTML
     */
    createStatsPanel() {
        const compactClass = this.options.compactStats ? 'compact' : '';
        
        return `
            <div class="stats-panel ${compactClass}">
                <div class="stat-item">
                    <span class="stat-label">Districts</span>
                    <span class="stat-value" data-stat="districts">--</span>
                </div>
                <div class="stat-item">
                    <span class="stat-label">Population</span>
                    <span class="stat-value" data-stat="population">--</span>
                </div>
                <div class="stat-item">
                    <span class="stat-label">Households</span>
                    <span class="stat-value" data-stat="households">--</span>
                </div>
                ${this.options.mode !== 'mini' ? `
                    <div class="stat-item">
                        <span class="stat-label">Avg Density</span>
                        <span class="stat-value" data-stat="density">--</span>
                    </div>
                ` : ''}
            </div>
        `;
    }

    /**
     * Apply theme styles
     */
    applyTheme() {
        // Theme-specific customizations will be handled via CSS classes
        // This method can be extended for dynamic theme application
        
        if (this.options.theme === 'dark') {
            this.container.classList.add('dark-theme');
        } else if (this.options.theme === 'government') {
            this.container.classList.add('government-theme');
        }
    }

    /**
     * Initialize the map component
     */
    initializeMap() {
        const mapContainer = this.container.querySelector('.map-container-widget');
        
        if (!mapContainer) {
            this.showError('Map container not found');
            return;
        }
        
        try {
            // Configure map options based on widget settings
            const mapOptions = {
                interactive: this.options.interactive,
                showControls: this.options.showControls && this.options.mode !== 'mini',
                showTooltips: this.options.showTooltips,
                showDetailsPanel: this.options.showDetailsPanel && this.options.enableDrillDown,
                showLegend: this.options.showLegend && this.options.mode !== 'mini',
                defaultColorScheme: this.options.defaultColorScheme,
                roleBasedFiltering: this.options.roleBasedFiltering,
                allowedBarangays: this.options.allowedBarangays,
                showRoleIndicator: this.options.mode !== 'mini',
                compactMode: this.options.mode === 'mini' || this.options.mode === 'compact'
            };
            
            // Initialize the map
            this.map = new ManilaMap(mapContainer, mapOptions);
            
            // Set up map event handlers
            this.setupMapEventHandlers();
            
        } catch (error) {
            console.error('Failed to initialize map:', error);
            this.showError('Failed to initialize map: ' + error.message);
        }
    }

    /**
     * Setup map-specific event handlers
     */
    setupMapEventHandlers() {
        if (!this.map) return;
        
        // Listen for district selection
        if (this.options.onDistrictSelect) {
            window.onDistrictSelected = (districtData) => {
                this.options.onDistrictSelect(districtData, this);
            };
        }
        
        // Listen for data load events
        this.map.map.on('dataload', (data) => {
            this.updateStats(data);
            this.updateFooter();
            
            if (this.options.onDataLoad) {
                this.options.onDataLoad(data, this);
            }
        });
        
        // Listen for map ready event
        this.map.map.whenReady(() => {
            this.hideLoading();
            this.loadInitialData();
        });
    }

    /**
     * Setup widget event listeners
     */
    setupEventListeners() {
        // Color scheme change
        const colorSchemeSelect = this.container.querySelector('.color-scheme-select');
        if (colorSchemeSelect) {
            colorSchemeSelect.value = this.options.defaultColorScheme;
            colorSchemeSelect.addEventListener('change', (e) => {
                this.changeColorScheme(e.target.value);
            });
        }
        
        // Fullscreen toggle
        const fullscreenBtn = this.container.querySelector('.fullscreen-btn');
        if (fullscreenBtn) {
            fullscreenBtn.addEventListener('click', () => {
                this.toggleFullscreen();
            });
        }
        
        // Export functionality
        const exportBtn = this.container.querySelector('.export-btn');
        if (exportBtn) {
            exportBtn.addEventListener('click', () => {
                this.exportData();
            });
        }
        
        // Retry button
        const retryBtn = this.container.querySelector('.retry-btn');
        if (retryBtn) {
            retryBtn.addEventListener('click', () => {
                this.retry();
            });
        }
        
        // Window resize handling
        window.addEventListener('resize', () => {
            this.handleResize();
        });
    }

    /**
     * Load initial data
     */
    async loadInitialData() {
        this.showLoading();
        
        try {
            if (this.map && this.map.loadBarangayData) {
                await this.map.loadBarangayData();
            }
            
            this.hideLoading();
            
        } catch (error) {
            console.error('Failed to load initial data:', error);
            this.showError('Failed to load data: ' + error.message);
            
            if (this.options.onError) {
                this.options.onError(error, this);
            }
        }
    }

    /**
     * Start automatic data refresh
     */
    startDataRefresh() {
        if (this.options.dataRefreshInterval > 0) {
            this.refreshTimer = setInterval(() => {
                this.refreshData();
            }, this.options.dataRefreshInterval);
        }
    }

    /**
     * Refresh map data
     */
    async refreshData() {
        try {
            if (this.map && this.map.loadBarangayData) {
                await this.map.loadBarangayData();
                this.updateFooter();
            }
        } catch (error) {
            console.warn('Data refresh failed:', error);
        }
    }

    /**
     * Change color scheme
     */
    changeColorScheme(scheme) {
        if (this.map && this.map.changeColorScheme) {
            this.map.changeColorScheme(scheme);
            this.options.defaultColorScheme = scheme;
        }
    }

    /**
     * Update statistics panel
     */
    updateStats(data) {
        if (!this.statsPanel || !data) return;
        
        const stats = this.calculateStats(data);
        
        const districtsStat = this.statsPanel.querySelector('[data-stat="districts"]');
        const populationStat = this.statsPanel.querySelector('[data-stat="population"]');
        const householdsStat = this.statsPanel.querySelector('[data-stat="households"]');
        const densityStat = this.statsPanel.querySelector('[data-stat="density"]');
        
        if (districtsStat) districtsStat.textContent = stats.districts.toLocaleString();
        if (populationStat) populationStat.textContent = stats.population.toLocaleString();
        if (householdsStat) householdsStat.textContent = stats.households.toLocaleString();
        if (densityStat) densityStat.textContent = stats.averageDensity.toLocaleString();
    }

    /**
     * Calculate statistics from map data
     */
    calculateStats(data) {
        let totalPopulation = 0;
        let totalHouseholds = 0;
        let totalArea = 0;
        let districtCount = 0;
        
        if (Array.isArray(data)) {
            data.forEach(district => {
                districtCount++;
                totalPopulation += district.population || 0;
                totalHouseholds += district.households || 0;
                totalArea += district.area || 0;
            });
        } else if (this.map && this.map.barangayData) {
            // Use loaded barangay data
            Object.values(this.map.barangayData).forEach(district => {
                districtCount++;
                totalPopulation += district.population?.total || 0;
                totalHouseholds += district.households?.total || 0;
            });
        }
        
        return {
            districts: districtCount,
            population: totalPopulation,
            households: totalHouseholds,
            averageDensity: totalArea > 0 ? Math.round(totalPopulation / totalArea) : 0
        };
    }

    /**
     * Update footer information
     */
    updateFooter() {
        const updateTimeElement = this.container.querySelector('.update-time');
        const coverageElement = this.container.querySelector('.coverage-percent');
        
        if (updateTimeElement) {
            updateTimeElement.textContent = new Date().toLocaleTimeString();
        }
        
        if (coverageElement) {
            // Calculate data coverage percentage
            const coverage = this.calculateDataCoverage();
            coverageElement.textContent = `${coverage}%`;
        }
    }

    /**
     * Calculate data coverage percentage
     */
    calculateDataCoverage() {
        if (!this.map || !this.map.barangayData) return 0;
        
        const totalDistricts = 16; // Manila has 16 administrative districts
        const loadedDistricts = Object.keys(this.map.barangayData).length;
        
        return Math.round((loadedDistricts / totalDistricts) * 100);
    }

    /**
     * Show loading state
     */
    showLoading() {
        if (this.loadingElement) {
            this.loadingElement.classList.remove('hidden');
        }
        if (this.errorElement) {
            this.errorElement.classList.add('hidden');
        }
    }

    /**
     * Hide loading state
     */
    hideLoading() {
        if (this.loadingElement) {
            this.loadingElement.classList.add('hidden');
        }
    }

    /**
     * Show error state
     */
    showError(message) {
        if (this.errorElement) {
            const messageElement = this.errorElement.querySelector('.error-message');
            if (messageElement) {
                messageElement.textContent = message;
            }
            this.errorElement.classList.remove('hidden');
        }
        if (this.loadingElement) {
            this.loadingElement.classList.add('hidden');
        }
    }

    /**
     * Hide error state
     */
    hideError() {
        if (this.errorElement) {
            this.errorElement.classList.add('hidden');
        }
    }

    /**
     * Retry initialization
     */
    retry() {
        this.hideError();
        this.initializeMap();
    }

    /**
     * Toggle fullscreen mode
     */
    toggleFullscreen() {
        if (!document.fullscreenElement) {
            this.container.requestFullscreen().catch(err => {
                console.warn('Failed to enter fullscreen:', err);
                // Fallback to modal-like fullscreen
                this.container.classList.add('pseudo-fullscreen');
            });
        } else {
            document.exitFullscreen();
        }
    }

    /**
     * Export widget data
     */
    exportData() {
        if (this.map && this.map.exportMapData) {
            this.map.exportMapData();
        } else {
            // Fallback export
            this.generateDataExport();
        }
    }

    /**
     * Generate data export
     */
    generateDataExport() {
        const data = {
            widget: {
                mode: this.options.mode,
                theme: this.options.theme,
                colorScheme: this.options.defaultColorScheme
            },
            statistics: this.calculateStats(),
            timestamp: new Date().toISOString(),
            coverage: this.calculateDataCoverage()
        };
        
        const blob = new Blob([JSON.stringify(data, null, 2)], { type: 'application/json' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = `manila-map-widget-${Date.now()}.json`;
        a.click();
        URL.revokeObjectURL(url);
    }

    /**
     * Handle window resize
     */
    handleResize() {
        if (this.map && this.map.map) {
            // Delay resize to allow container to settle
            setTimeout(() => {
                this.map.map.invalidateSize();
            }, 100);
        }
    }

    /**
     * Update widget options
     */
    updateOptions(newOptions) {
        this.options = { ...this.options, ...newOptions };
        
        // Reinitialize if necessary
        if (newOptions.mode || newOptions.theme) {
            this.createWidgetStructure();
            this.applyTheme();
            this.initializeMap();
        }
        
        // Update specific properties
        if (newOptions.title && this.titleElement) {
            this.titleElement.textContent = newOptions.title;
        }
        
        if (newOptions.defaultColorScheme) {
            this.changeColorScheme(newOptions.defaultColorScheme);
        }
    }

    /**
     * Get current widget state
     */
    getState() {
        return {
            options: { ...this.options },
            mapBounds: this.map ? this.map.getBounds() : null,
            selectedDistrict: this.map ? this.map.selectedDistrict : null,
            colorScheme: this.map ? this.map.currentColorScheme : null,
            dataLoaded: this.map ? Object.keys(this.map.barangayData || {}).length > 0 : false
        };
    }

    /**
     * Destroy the widget
     */
    destroy() {
        // Clear refresh timer
        if (this.refreshTimer) {
            clearInterval(this.refreshTimer);
            this.refreshTimer = null;
        }
        
        // Destroy map instance
        if (this.map && this.map.destroy) {
            this.map.destroy();
        }
        
        // Remove event listeners
        window.removeEventListener('resize', this.handleResize);
        
        // Clear container
        if (this.container) {
            this.container.innerHTML = '';
            this.container.classList.remove('manila-map-widget');
        }
        
        // Clear references
        this.map = null;
        this.container = null;
        this.widgetContainer = null;
        this.statsPanel = null;
    }

    /**
     * Generate unique ID
     */
    generateId() {
        return Math.random().toString(36).substr(2, 9);
    }
}

// Global widget factory function
window.createManilaMapWidget = function(container, options) {
    return new ManilaMapWidget(container, options);
};

// Make globally available
window.ManilaMapWidget = ManilaMapWidget;

// Export for module usage
export default ManilaMapWidget;
