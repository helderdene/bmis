/**
 * Dashboard Widget Management System
 * Handles customizable widgets with drag-and-drop, settings, and user preferences
 */

import Sortable from 'sortablejs';

class DashboardWidgetManager {
    constructor() {
        this.widgets = {};
        this.sortableInstance = null;
        this.init();
    }

    /**
     * Initialize the widget management system
     */
    init() {
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', () => this.setup());
        } else {
            this.setup();
        }
    }

    /**
     * Setup widget management functionality
     */
    setup() {
        this.setupDragAndDrop();
        this.setupWidgetControls();
        this.setupCustomization();
        this.loadWidgetData();
        this.initializeManilaMapWidget();
        
        console.log('Dashboard Widget Manager initialized');
    }

    /**
     * Setup drag and drop functionality for widgets
     */
    setupDragAndDrop() {
        const container = document.getElementById('dashboard-widgets-container');
        if (!container) return;

        this.sortableInstance = Sortable.create(container, {
            handle: '.widget-drag-handle',
            animation: 150,
            ghostClass: 'widget-ghost',
            dragClass: 'widget-dragging',
            onStart: (evt) => {
                evt.item.classList.add('dragging');
                document.body.classList.add('widget-dragging-active');
            },
            onEnd: (evt) => {
                evt.item.classList.remove('dragging');
                document.body.classList.remove('widget-dragging-active');
                this.saveWidgetOrder();
            }
        });
    }

    /**
     * Setup widget control buttons (refresh, settings, hide)
     */
    setupWidgetControls() {
        // Refresh buttons
        document.addEventListener('click', (e) => {
            if (e.target.closest('.widget-refresh')) {
                const widgetId = e.target.closest('.widget-refresh').dataset.widgetId;
                this.refreshWidget(widgetId);
            }
        });

        // Settings buttons
        document.addEventListener('click', (e) => {
            if (e.target.closest('.widget-settings')) {
                const widgetId = e.target.closest('.widget-settings').dataset.widgetId;
                this.openWidgetSettings(widgetId);
            }
        });

        // Toggle/Hide buttons
        document.addEventListener('click', (e) => {
            if (e.target.closest('.widget-toggle')) {
                const widgetId = e.target.closest('.widget-toggle').dataset.widgetId;
                this.toggleWidget(widgetId);
            }
        });
    }

    /**
     * Setup customization panel and controls
     */
    setupCustomization() {
        // Dashboard customization button
        const customizeBtn = document.getElementById('customize-dashboard');
        if (customizeBtn) {
            customizeBtn.addEventListener('click', () => this.openCustomizationPanel());
        }

        // Reset dashboard button
        const resetBtn = document.getElementById('reset-dashboard');
        if (resetBtn) {
            resetBtn.addEventListener('click', () => this.resetDashboard());
        }
    }

    /**
     * Load initial widget data
     */
    async loadWidgetData() {
        try {
            const enabledWidgets = document.querySelectorAll('[data-widget-id]');
            
            for (const widget of enabledWidgets) {
                const widgetId = widget.dataset.widgetId;
                await this.loadWidget(widgetId);
            }
        } catch (error) {
            console.error('Error loading widget data:', error);
        }
    }

    /**
     * Load data for a specific widget
     */
    async loadWidget(widgetId) {
        const widgetElement = document.querySelector(`[data-widget-id="${widgetId}"]`);
        if (!widgetElement) return;

        const contentElement = widgetElement.querySelector('.widget-content');
        const loadingElement = widgetElement.querySelector('.widget-loading');
        const errorElement = widgetElement.querySelector('.widget-error');
        const dataElement = widgetElement.querySelector('.widget-data');

        try {
            // Show loading state
            this.setWidgetState(widgetElement, 'loading');
            
            const response = await fetch(`/dashboard/widgets/${widgetId}/data`);
            const result = await response.json();

            if (result.success) {
                // Update widget data
                this.widgets[widgetId] = result.data;
                
                // Hide loading, show content
                this.setWidgetState(widgetElement, 'loaded');
                
                // Trigger widget-specific loading if needed
                this.triggerWidgetLoad(widgetId, result.data);
            } else {
                throw new Error(result.message || 'Failed to load widget data');
            }
        } catch (error) {
            console.error(`Error loading widget ${widgetId}:`, error);
            this.setWidgetState(widgetElement, 'error');
        }
    }

    /**
     * Refresh a specific widget
     */
    async refreshWidget(widgetId) {
        await this.loadWidget(widgetId);
    }

    /**
     * Set widget display state
     */
    setWidgetState(widgetElement, state) {
        const contentElement = widgetElement.querySelector('.widget-content');
        const loadingElement = widgetElement.querySelector('.widget-loading');
        const errorElement = widgetElement.querySelector('.widget-error');
        const dataElement = widgetElement.querySelector('.widget-data');

        // Reset all states
        loadingElement?.classList.add('hidden');
        errorElement?.classList.add('hidden');
        dataElement?.classList.remove('hidden');
        contentElement?.setAttribute('data-loading', 'false');

        switch (state) {
            case 'loading':
                loadingElement?.classList.remove('hidden');
                dataElement?.classList.add('hidden');
                contentElement?.setAttribute('data-loading', 'true');
                break;
            case 'error':
                errorElement?.classList.remove('hidden');
                dataElement?.classList.add('hidden');
                break;
            case 'loaded':
            default:
                // Content is already visible
                break;
        }
    }

    /**
     * Trigger widget-specific loading (for charts, etc.)
     */
    triggerWidgetLoad(widgetId, data) {
        // For chart widgets, trigger chart loading
        if (widgetId === 'demographic_charts' && window.dashboardCharts) {
            setTimeout(() => {
                window.dashboardCharts.refreshCharts();
            }, 100);
        }

        // Dispatch custom event for other widgets
        const event = new CustomEvent('widgetLoaded', {
            detail: { widgetId, data }
        });
        document.dispatchEvent(event);
    }

    /**
     * Toggle widget visibility
     */
    async toggleWidget(widgetId) {
        const widgetElement = document.querySelector(`[data-widget-id="${widgetId}"]`);
        if (!widgetElement) return;

        try {
            const response = await fetch(`/dashboard/widgets/${widgetId}/toggle`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content
                },
                body: JSON.stringify({
                    enabled: false
                })
            });

            const result = await response.json();

            if (result.success) {
                // Animate widget removal
                widgetElement.style.transition = 'all 0.3s ease';
                widgetElement.style.opacity = '0';
                widgetElement.style.transform = 'scale(0.9)';
                
                setTimeout(() => {
                    widgetElement.remove();
                }, 300);

                this.showNotification('Widget hidden successfully', 'success');
            } else {
                throw new Error(result.message);
            }
        } catch (error) {
            console.error('Error toggling widget:', error);
            this.showNotification('Failed to hide widget', 'error');
        }
    }

    /**
     * Save widget order after drag and drop
     */
    async saveWidgetOrder() {
        const container = document.getElementById('dashboard-widgets-container');
        if (!container) return;

        const widgets = Array.from(container.children).map(el => el.dataset.widgetId).filter(Boolean);

        try {
            const response = await fetch('/dashboard/widgets/reorder', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content
                },
                body: JSON.stringify({ widgets })
            });

            const result = await response.json();

            if (result.success) {
                this.showNotification('Widget order updated', 'success');
            } else {
                throw new Error(result.message);
            }
        } catch (error) {
            console.error('Error saving widget order:', error);
            this.showNotification('Failed to save widget order', 'error');
        }
    }

    /**
     * Open widget settings modal
     */
    openWidgetSettings(widgetId) {
        // This would open a modal or panel for widget-specific settings
        console.log(`Opening settings for widget: ${widgetId}`);
        
        // Placeholder for future implementation
        this.showNotification('Widget settings coming soon', 'info');
    }

    /**
     * Open dashboard customization panel
     */
    async openCustomizationPanel() {
        try {
            const response = await fetch('/dashboard/widgets/available');
            const result = await response.json();

            // This would open a modal with available widgets
            console.log('Available widgets:', result.widgets);
            console.log('Categories:', result.categories);
            
            // Placeholder for modal implementation
            this.showNotification('Widget customization coming soon', 'info');
        } catch (error) {
            console.error('Error loading customization panel:', error);
            this.showNotification('Failed to load customization options', 'error');
        }
    }

    /**
     * Reset dashboard to default configuration
     */
    async resetDashboard() {
        if (!confirm('Are you sure you want to reset your dashboard to the default layout? This will remove all customizations.')) {
            return;
        }

        try {
            const response = await fetch('/dashboard/widgets/reset', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content
                }
            });

            const result = await response.json();

            if (result.success) {
                this.showNotification('Dashboard reset to defaults', 'success');
                // Reload page to show default layout
                setTimeout(() => window.location.reload(), 1000);
            } else {
                throw new Error(result.message);
            }
        } catch (error) {
            console.error('Error resetting dashboard:', error);
            this.showNotification('Failed to reset dashboard', 'error');
        }
    }

    /**
     * Show notification to user
     */
    showNotification(message, type = 'info') {
        // Create notification element
        const notification = document.createElement('div');
        notification.className = `fixed top-4 right-4 z-50 px-4 py-2 rounded-lg shadow-lg transition-all duration-300 transform translate-x-full opacity-0`;
        
        // Set type-specific styles
        switch (type) {
            case 'success':
                notification.classList.add('bg-success-100', 'text-success-800', 'border', 'border-success-200');
                break;
            case 'error':
                notification.classList.add('bg-danger-100', 'text-danger-800', 'border', 'border-danger-200');
                break;
            case 'warning':
                notification.classList.add('bg-warning-100', 'text-warning-800', 'border', 'border-warning-200');
                break;
            default:
                notification.classList.add('bg-blue-100', 'text-blue-800', 'border', 'border-blue-200');
                break;
        }

        notification.innerHTML = `
            <div class="flex items-center space-x-2">
                <span class="text-sm font-medium">${message}</span>
                <button class="text-gray-400 hover:text-gray-600 ml-2" onclick="this.parentElement.parentElement.remove()">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        `;

        document.body.appendChild(notification);

        // Animate in
        setTimeout(() => {
            notification.classList.remove('translate-x-full', 'opacity-0');
        }, 10);

        // Auto remove after 5 seconds
        setTimeout(() => {
            notification.classList.add('translate-x-full', 'opacity-0');
            setTimeout(() => notification.remove(), 300);
        }, 5000);
    }

    /**
     * Initialize Manila Map Widget for dashboard
     */
    initializeManilaMapWidget() {
        const mapContainer = document.getElementById('dashboard-manila-map');
        if (!mapContainer) {
            console.log('Manila map container not found on this page');
            return;
        }

        // Wait for dependencies to be available
        const initMap = () => {
            if (typeof ManilaMapWidget === 'undefined') {
                console.log('ManilaMapWidget not available yet, retrying...');
                setTimeout(initMap, 500);
                return;
            }

            try {
                console.log('Initializing Manila Map Widget for dashboard...');
                
                this.widgets.manilaMap = new ManilaMapWidget(mapContainer, {
                    mode: 'overview',
                    theme: 'government',
                    title: 'Manila Districts Overview',
                    height: '600px', // Match the container height
                    defaultColorScheme: 'population_density',
                    showTitle: false, // Title is handled by the card header
                    showStats: true,
                    compactStats: false,
                    interactive: true,
                    enableSearch: true,
                    enableExport: true,
                    enableLegend: true,
                    fullscreenEnabled: true,
                    dataRefreshInterval: 300000, // 5 minutes
                    onDistrictSelect: (district) => {
                        console.log('District selected:', district.name);
                        // You can add additional dashboard actions here
                    },
                    onDataLoad: (data) => {
                        console.log('Map data loaded:', data);
                    },
                    onError: (error) => {
                        console.error('Map error:', error);
                    }
                });

                console.log('Manila Map Widget initialized successfully');
                
            } catch (error) {
                console.error('Error initializing Manila Map Widget:', error);
            }
        };

        // Start initialization
        initMap();
    }

    /**
     * Get widget instance
     */
    getWidget(widgetId) {
        return this.widgets[widgetId] || null;
    }

    /**
     * Destroy widget manager
     */
    destroy() {
        if (this.sortableInstance) {
            this.sortableInstance.destroy();
        }
    }
}

// Initialize dashboard widget manager
const dashboardWidgetManager = new DashboardWidgetManager();

// Export for global access
window.dashboardWidgetManager = dashboardWidgetManager;

export default dashboardWidgetManager;
