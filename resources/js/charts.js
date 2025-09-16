/**
 * Dashboard Charts Implementation
 * Government-themed chart visualizations for Barangay Management Information System
 * Uses Chart.js for interactive demographic charts with barangay scope restrictions
 */

import Chart from 'chart.js/auto';
import 'chartjs-adapter-date-fns';

// Government color palette for consistent theming
const govColors = {
    primary: '#1E40AF',     // Gov Blue
    secondary: '#059669',   // Success Green
    accent: '#DC2626',      // Alert Red
    warning: '#F59E0B',     // Warning Amber
    info: '#0891B2',        // Info Cyan
    muted: '#6B7280',       // Gray
    light: '#F3F4F6',       // Light Gray
    gradients: {
        primary: ['#3B82F6', '#1E40AF'],
        secondary: ['#10B981', '#059669'],
        accent: ['#EF4444', '#DC2626'],
        warning: ['#F59E0B', '#D97706'],
        multi: ['#3B82F6', '#10B981', '#F59E0B', '#EF4444', '#8B5CF6', '#06B6D4']
    }
};

// Global chart configuration with government styling
Chart.defaults.font.family = '"Inter", system-ui, -apple-system, sans-serif';
Chart.defaults.font.size = 12;
Chart.defaults.color = '#374151';
Chart.defaults.plugins.legend.labels.usePointStyle = true;
Chart.defaults.plugins.legend.labels.boxWidth = 6;
Chart.defaults.plugins.tooltip.backgroundColor = 'rgba(17, 24, 39, 0.95)';
Chart.defaults.plugins.tooltip.titleColor = '#F9FAFB';
Chart.defaults.plugins.tooltip.bodyColor = '#F3F4F6';
Chart.defaults.plugins.tooltip.cornerRadius = 8;

class DashboardCharts {
    constructor() {
        this.charts = {};
        this.init();
    }

    /**
     * Initialize all dashboard charts
     */
    init() {
        // Wait for DOM to be ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', () => this.loadAllCharts());
        } else {
            this.loadAllCharts();
        }
    }

    /**
     * Load all available charts on the dashboard
     */
    async loadAllCharts() {
        try {
            // Age Distribution Pie Chart
            if (document.getElementById('ageDistributionChart')) {
                await this.loadAgeDistributionChart();
            }

            // Monthly Registrations Line Chart  
            if (document.getElementById('monthlyRegistrationsChart')) {
                await this.loadMonthlyRegistrationsChart();
            }

            // Gender Distribution Doughnut Chart
            if (document.getElementById('genderDistributionChart')) {
                await this.loadGenderDistributionChart();
            }

            // Program Enrollment Bar Chart
            if (document.getElementById('programEnrollmentChart')) {
                await this.loadProgramEnrollmentChart();
            }

            // Household Types Bar Chart
            if (document.getElementById('householdTypesChart')) {
                await this.loadHouseholdTypesChart();
            }

            // Voter Status Distribution
            if (document.getElementById('voterStatusChart')) {
                await this.loadVoterStatusChart();
            }

            console.log('Dashboard charts initialized successfully');
        } catch (error) {
            console.error('Error initializing dashboard charts:', error);
        }
    }

    /**
     * Load age distribution pie chart
     */
    async loadAgeDistributionChart() {
        try {
            const response = await fetch('/dashboard/charts/age_distribution');
            const data = await response.json();

            const ctx = document.getElementById('ageDistributionChart').getContext('2d');
            
            this.charts.ageDistribution = new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: data.map(item => `${item.age_group} years`),
                    datasets: [{
                        data: data.map(item => item.count),
                        backgroundColor: govColors.gradients.multi,
                        borderWidth: 2,
                        borderColor: '#ffffff',
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 15,
                                usePointStyle: true,
                                font: { size: 11 }
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const percentage = ((context.parsed / total) * 100).toFixed(1);
                                    return `${context.label}: ${context.parsed.toLocaleString()} (${percentage}%)`;
                                }
                            }
                        }
                    },
                    cutout: '50%'
                }
            });
        } catch (error) {
            console.error('Error loading age distribution chart:', error);
        }
    }

    /**
     * Load monthly registrations line chart
     */
    async loadMonthlyRegistrationsChart() {
        try {
            console.log('Loading monthly registrations chart...');
            const response = await fetch('/dashboard/charts/monthly_registrations');
            const data = await response.json();
            
            console.log('Monthly registrations data:', data);

            // Process data for chart
            const chartData = data.map(item => ({
                x: `${item.year}-${String(item.month).padStart(2, '0')}-01`,
                y: item.count
            }));
            
            console.log('Processed chart data:', chartData);

            const ctx = document.getElementById('monthlyRegistrationsChart').getContext('2d');
            console.log('Canvas context:', ctx);
            
            console.log('Creating Chart.js instance...');
            
            this.charts.monthlyRegistrations = new Chart(ctx, {
                type: 'line',
                data: {
                    datasets: [{
                        label: 'New Registrations',
                        data: chartData,
                        borderColor: govColors.primary,
                        backgroundColor: `${govColors.primary}20`,
                        fill: true,
                        tension: 0.4,
                        borderWidth: 3,
                        pointRadius: 4,
                        pointBackgroundColor: govColors.primary,
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointHoverRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: {
                            type: 'time',
                            time: {
                                unit: 'month',
                                displayFormats: {
                                    month: 'MMM yyyy'
                                }
                            },
                            grid: {
                                display: false
                            },
                            ticks: {
                                font: { size: 11 }
                            }
                        },
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: '#E5E7EB'
                            },
                            ticks: {
                                font: { size: 11 },
                                callback: function(value) {
                                    return value.toLocaleString();
                                }
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                title: function(context) {
                                    return new Date(context[0].parsed.x).toLocaleDateString('en-US', {
                                        month: 'long',
                                        year: 'numeric'
                                    });
                                },
                                label: function(context) {
                                    return `Registrations: ${context.parsed.y.toLocaleString()}`;
                                }
                            }
                        }
                    }
                }
            });
            
            console.log('Monthly registrations chart created successfully!');
        } catch (error) {
            console.error('Error loading monthly registrations chart:', error);
        }
    }

    /**
     * Load gender distribution chart
     */
    async loadGenderDistributionChart() {
        try {
            const response = await fetch('/dashboard/charts/gender_distribution');
            const data = await response.json();

            const ctx = document.getElementById('genderDistributionChart').getContext('2d');
            
            this.charts.genderDistribution = new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: data.map(item => item.gender),
                    datasets: [{
                        data: data.map(item => item.count),
                        backgroundColor: [govColors.primary, govColors.secondary, govColors.muted],
                        borderWidth: 2,
                        borderColor: '#ffffff',
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 15,
                                usePointStyle: true,
                                font: { size: 11 }
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const percentage = ((context.parsed / total) * 100).toFixed(1);
                                    return `${context.label}: ${context.parsed.toLocaleString()} (${percentage}%)`;
                                }
                            }
                        }
                    },
                    cutout: '50%'
                }
            });
        } catch (error) {
            console.error('Error loading gender distribution chart:', error);
        }
    }

    /**
     * Load program enrollment bar chart
     */
    async loadProgramEnrollmentChart() {
        try {
            const response = await fetch('/dashboard/charts/program_enrollment');
            const data = await response.json();

            const ctx = document.getElementById('programEnrollmentChart').getContext('2d');
            
            this.charts.programEnrollment = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: data.map(item => item.program_name.length > 20 ? 
                        item.program_name.substring(0, 20) + '...' : item.program_name),
                    datasets: [{
                        label: 'Enrolled Beneficiaries',
                        data: data.map(item => item.beneficiary_count),
                        backgroundColor: govColors.gradients.primary[0],
                        borderColor: govColors.gradients.primary[1],
                        borderWidth: 1,
                        borderRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                font: { size: 10 },
                                maxRotation: 45
                            }
                        },
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: '#E5E7EB'
                            },
                            ticks: {
                                font: { size: 11 },
                                callback: function(value) {
                                    return value.toLocaleString();
                                }
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return `Beneficiaries: ${context.parsed.y.toLocaleString()}`;
                                }
                            }
                        }
                    }
                }
            });
        } catch (error) {
            console.error('Error loading program enrollment chart:', error);
        }
    }

    /**
     * Load household types chart
     */
    async loadHouseholdTypesChart() {
        try {
            const response = await fetch('/dashboard/charts/household_types');
            const data = await response.json();

            const ctx = document.getElementById('householdTypesChart').getContext('2d');
            
            this.charts.householdTypes = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: data.map(item => item.household_type),
                    datasets: [{
                        label: 'Households',
                        data: data.map(item => item.count),
                        backgroundColor: govColors.gradients.secondary[0],
                        borderColor: govColors.gradients.secondary[1],
                        borderWidth: 1,
                        borderRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    indexAxis: 'y',
                    scales: {
                        x: {
                            beginAtZero: true,
                            grid: {
                                color: '#E5E7EB'
                            },
                            ticks: {
                                font: { size: 11 },
                                callback: function(value) {
                                    return value.toLocaleString();
                                }
                            }
                        },
                        y: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                font: { size: 10 }
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return `Households: ${context.parsed.x.toLocaleString()}`;
                                }
                            }
                        }
                    }
                }
            });
        } catch (error) {
            console.error('Error loading household types chart:', error);
        }
    }

    /**
     * Load voter status distribution chart
     */
    async loadVoterStatusChart() {
        try {
            const response = await fetch('/dashboard/charts/voter_status');
            const data = await response.json();

            const ctx = document.getElementById('voterStatusChart').getContext('2d');
            
            this.charts.voterStatus = new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: data.map(item => item.voter_status === '1' ? 'Registered Voters' : 'Not Registered'),
                    datasets: [{
                        data: data.map(item => item.count),
                        backgroundColor: [govColors.secondary, govColors.muted],
                        borderWidth: 2,
                        borderColor: '#ffffff',
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 15,
                                usePointStyle: true,
                                font: { size: 11 }
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const percentage = ((context.parsed / total) * 100).toFixed(1);
                                    return `${context.label}: ${context.parsed.toLocaleString()} (${percentage}%)`;
                                }
                            }
                        }
                    },
                    cutout: '50%'
                }
            });
        } catch (error) {
            console.error('Error loading voter status chart:', error);
        }
    }

    /**
     * Refresh all charts with new data
     */
    async refreshCharts() {
        // Destroy existing charts
        Object.values(this.charts).forEach(chart => {
            if (chart) chart.destroy();
        });
        
        // Clear charts object
        this.charts = {};
        
        // Reload all charts
        await this.loadAllCharts();
    }

    /**
     * Refresh a specific chart by name
     */
    async refreshChart(chartName) {
        if (this.charts[chartName]) {
            this.charts[chartName].destroy();
            delete this.charts[chartName];
        }

        // Map chart names to their load methods
        const chartLoaders = {
            'ageDistribution': () => this.loadAgeDistributionChart(),
            'monthlyRegistrations': () => this.loadMonthlyRegistrationsChart(),
            'genderDistribution': () => this.loadGenderDistributionChart(),
            'programEnrollment': () => this.loadProgramEnrollmentChart(),
            'householdTypes': () => this.loadHouseholdTypesChart(),
            'voterStatus': () => this.loadVoterStatusChart()
        };

        if (chartLoaders[chartName]) {
            await chartLoaders[chartName]();
        }
    }

    /**
     * Get chart instance by name
     */
    getChart(chartName) {
        return this.charts[chartName] || null;
    }

    /**
     * Destroy all charts (useful for cleanup)
     */
    destroyAll() {
        Object.values(this.charts).forEach(chart => {
            if (chart) chart.destroy();
        });
        this.charts = {};
    }
}

// Initialize dashboard charts when the module is loaded
const dashboardCharts = new DashboardCharts();

// Export for global access
window.dashboardCharts = dashboardCharts;

export default dashboardCharts;
