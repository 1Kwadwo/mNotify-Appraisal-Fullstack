import './bootstrap';
import { Chart, registerables } from 'chart.js';
import zoomPlugin from 'chartjs-plugin-zoom';

// Register Chart.js components
Chart.register(...registerables, zoomPlugin);

// Make Chart available globally for Livewire components
window.Chart = Chart;

// Responsive chart configuration helper
window.ChartResponsiveConfig = {
    // Detect current breakpoint
    getBreakpoint() {
        const width = window.innerWidth;
        if (width < 768) return 'mobile';
        if (width < 1024) return 'tablet';
        return 'desktop';
    },

    // Get responsive configuration based on breakpoint
    getResponsiveOptions(chartType = 'line') {
        const breakpoint = this.getBreakpoint();
        const isMobile = breakpoint === 'mobile';
        const isTablet = breakpoint === 'tablet';

        const baseConfig = {
            responsive: true,
            maintainAspectRatio: false,
            aspectRatio: isMobile ? 1 : (isTablet ? 1.5 : 2),
            layout: {
                padding: {
                    top: isMobile ? 10 : 20,
                    right: isMobile ? 10 : 20,
                    bottom: isMobile ? 10 : 20,
                    left: isMobile ? 10 : 20
                }
            },
            plugins: {
                legend: {
                    display: true,
                    position: isMobile ? 'bottom' : 'top',
                    labels: {
                        boxWidth: isMobile ? 12 : 15,
                        padding: isMobile ? 8 : 10,
                        font: {
                            size: isMobile ? 10 : (isTablet ? 11 : 12)
                        }
                    }
                },
                tooltip: {
                    enabled: true,
                    mode: 'index',
                    intersect: false,
                    titleFont: {
                        size: isMobile ? 11 : 12
                    },
                    bodyFont: {
                        size: isMobile ? 10 : 11
                    },
                    padding: isMobile ? 8 : 10
                }
            },
            scales: {
                x: {
                    ticks: {
                        font: {
                            size: isMobile ? 9 : (isTablet ? 10 : 11)
                        },
                        maxRotation: isMobile ? 45 : 0,
                        minRotation: isMobile ? 45 : 0,
                        autoSkip: true,
                        maxTicksLimit: isMobile ? 4 : (isTablet ? 6 : 8)
                    },
                    grid: {
                        display: chartType === 'bar' ? false : true
                    }
                },
                y: {
                    ticks: {
                        font: {
                            size: isMobile ? 9 : (isTablet ? 10 : 11)
                        }
                    },
                    grid: {
                        color: 'rgba(0, 0, 0, 0.1)'
                    }
                }
            }
        };

        // Add bar chart specific responsive options
        if (chartType === 'bar') {
            baseConfig.scales.x.barPercentage = isMobile ? 0.7 : 0.8;
            baseConfig.scales.x.categoryPercentage = isMobile ? 0.8 : 0.9;
        }

        return baseConfig;
    },

    // Merge responsive options with custom config
    applyResponsiveConfig(config) {
        const chartType = config.type || 'line';
        const responsiveOptions = this.getResponsiveOptions(chartType);
        const breakpoint = this.getBreakpoint();
        const isMobile = breakpoint === 'mobile';

        // Check if this is a grouped bar chart (multiple datasets)
        const isGroupedBar = chartType === 'bar' && config.data?.datasets?.length > 1;

        // Build scales configuration
        const scales = {
            ...responsiveOptions.scales,
            ...config.options?.scales,
            x: {
                ...responsiveOptions.scales.x,
                ...config.options?.scales?.x,
                ticks: {
                    ...responsiveOptions.scales.x.ticks,
                    ...config.options?.scales?.x?.ticks
                }
            },
            y: {
                ...responsiveOptions.scales.y,
                ...config.options?.scales?.y,
                ticks: {
                    ...responsiveOptions.scales.y.ticks,
                    ...config.options?.scales?.y?.ticks
                }
            }
        };

        // Apply bar chart specific responsive settings
        if (chartType === 'bar') {
            // Set responsive bar widths and spacing
            scales.x.barPercentage = isMobile ? 0.7 : 0.8;
            scales.x.categoryPercentage = isMobile ? 0.8 : 0.9;

            // For grouped bars, adjust spacing to prevent overlapping
            if (isGroupedBar) {
                scales.x.barPercentage = isMobile ? 0.6 : 0.7;
                scales.x.categoryPercentage = isMobile ? 0.7 : 0.85;
            }
        }

        // Handle secondary y-axis if present (for comparison charts)
        if (config.options?.scales?.y1) {
            scales.y1 = {
                ...config.options.scales.y1,
                ticks: {
                    ...config.options.scales.y1.ticks,
                    font: {
                        size: isMobile ? 9 : 11
                    }
                }
            };
        }

        // Deep merge the configurations
        return {
            ...config,
            options: {
                ...responsiveOptions,
                ...config.options,
                plugins: {
                    ...responsiveOptions.plugins,
                    ...config.options?.plugins,
                    legend: {
                        ...responsiveOptions.plugins.legend,
                        ...config.options?.plugins?.legend
                    },
                    tooltip: {
                        ...responsiveOptions.plugins.tooltip,
                        ...config.options?.plugins?.tooltip
                    }
                },
                scales
            }
        };
    }
};

// Chart management utilities
window.ChartManager = {
    charts: {},

    // Create or update a chart with responsive configuration
    createChart(canvasId, config) {
        // Validate config and data
        if (!config) {
            console.error(`Chart config is undefined for canvas '${canvasId}'`);
            return null;
        }

        if (!config.data || !config.data.datasets) {
            console.error(`Chart data is missing or invalid for canvas '${canvasId}'`);
            return null;
        }

        if (config.data.datasets.length === 0) {
            console.warn(`Chart has no datasets for canvas '${canvasId}', skipping creation`);
            return null;
        }

        // Destroy existing chart if it exists
        if (this.charts[canvasId]) {
            this.charts[canvasId].destroy();
        }

        const canvas = document.getElementById(canvasId);
        if (!canvas) {
            console.error(`Canvas element with id '${canvasId}' not found`);
            return null;
        }

        try {
            // Apply responsive configuration
            const responsiveConfig = window.ChartResponsiveConfig.applyResponsiveConfig(config);
            this.charts[canvasId] = new Chart(canvas, responsiveConfig);
            return this.charts[canvasId];
        } catch (error) {
            console.error(`Error creating chart '${canvasId}':`, error);
            return null;
        }
    },

    // Update chart data
    updateChart(canvasId, newData) {
        const chart = this.charts[canvasId];
        if (!chart) {
            console.error(`Chart with id '${canvasId}' not found`);
            return;
        }

        try {
            chart.data = newData;
            chart.update('active');
        } catch (error) {
            console.error('Error updating chart:', error);
        }
    },

    // Resize all charts with responsive configuration
    resizeAllCharts() {
        Object.keys(this.charts).forEach(canvasId => {
            const chart = this.charts[canvasId];
            if (chart) {
                try {
                    // Validate chart data before resizing
                    if (!chart.data || !chart.data.datasets || chart.data.datasets.length === 0) {
                        console.warn(`Chart ${canvasId} has no data, skipping resize`);
                        return;
                    }

                    // Get the original config
                    const originalConfig = {
                        type: chart.config.type,
                        data: chart.data,
                        options: chart.options
                    };

                    // Recreate chart with new responsive settings
                    this.createChart(canvasId, originalConfig);
                } catch (error) {
                    console.error(`Error resizing chart ${canvasId}:`, error);
                }
            }
        });
    },

    // Destroy a chart
    destroyChart(canvasId) {
        if (this.charts[canvasId]) {
            this.charts[canvasId].destroy();
            delete this.charts[canvasId];
        }
    },

    // Destroy all charts
    destroyAllCharts() {
        Object.keys(this.charts).forEach(canvasId => {
            this.destroyChart(canvasId);
        });
    }
};

// Window resize handler with debouncing
let resizeTimeout = null;
window.addEventListener('resize', function () {
    clearTimeout(resizeTimeout);
    resizeTimeout = setTimeout(function () {
        console.log('[ChartManager] Window resized, updating charts...');
        if (window.ChartManager) {
            window.ChartManager.resizeAllCharts();
        }
    }, 300);
});

// Livewire hooks for chart management
// NOTE: We do NOT destroy charts on livewire:navigated or livewire:navigating
// because these events fire on component updates, not just page navigation.
// Charts are protected with wire:ignore and will persist across updates.
// They will be cleaned up naturally when the page actually navigates away.