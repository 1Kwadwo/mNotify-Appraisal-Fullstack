import './bootstrap';
import { Chart, registerables } from 'chart.js';
import zoomPlugin from 'chartjs-plugin-zoom';

// Register Chart.js components
Chart.register(...registerables, zoomPlugin);

// Make Chart available globally for Livewire components
window.Chart = Chart;

// Chart management utilities
window.ChartManager = {
    charts: {},

    // Create or update a chart
    createChart(canvasId, config) {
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
            this.charts[canvasId] = new Chart(canvas, config);
            return this.charts[canvasId];
        } catch (error) {
            console.error('Error creating chart:', error);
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

// Livewire hooks for chart management
document.addEventListener('livewire:navigated', () => {
    // Clean up charts when navigating away
    window.ChartManager.destroyAllCharts();
});

document.addEventListener('livewire:navigating', () => {
    // Clean up charts before navigation
    window.ChartManager.destroyAllCharts();
});