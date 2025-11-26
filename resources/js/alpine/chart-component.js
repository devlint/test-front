import Chart from 'chart.js/auto';

/**
 * Chart Component using AlpineJS
 * 
 * This demonstrates AlpineJS for reactive chart management.
 * Candidate should migrate this to a Vue component.
 */

export function chartComponent() {
    return {
        chartType: 'bar',
        chartInstance: null,

        // Sample data - in real app would come from API
        chartData: {
            labels: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin'],
            datasets: [{
                label: 'Ventes 2024',
                data: [12500, 19300, 15200, 22100, 18700, 25400],
                backgroundColor: [
                    'rgba(59, 130, 246, 0.8)',
                    'rgba(59, 130, 246, 0.8)',
                    'rgba(59, 130, 246, 0.8)',
                    'rgba(59, 130, 246, 0.8)',
                    'rgba(59, 130, 246, 0.8)',
                    'rgba(59, 130, 246, 0.8)',
                ],
                borderColor: 'rgba(59, 130, 246, 1)',
                borderWidth: 2
            }]
        },

        /**
         * Initialize chart on component mount
         */
        init() {
            this.$nextTick(() => {
                this.renderChart();
            });
        },

        /**
         * Change chart type and re-render
         */
        changeChartType(type) {
            this.chartType = type;
            this.renderChart();
        },

        /**
         * Render or update the chart
         */
        renderChart() {
            // Destroy existing chart if exists
            if (this.chartInstance) {
                this.chartInstance.destroy();
            }

            const ctx = this.$refs.chartCanvas.getContext('2d');

            // Adjust data based on chart type
            let datasets = [...this.chartData.datasets];

            if (this.chartType === 'pie' || this.chartType === 'doughnut') {
                datasets[0].backgroundColor = [
                    'rgba(59, 130, 246, 0.8)',
                    'rgba(34, 197, 94, 0.8)',
                    'rgba(251, 191, 36, 0.8)',
                    'rgba(239, 68, 68, 0.8)',
                    'rgba(168, 85, 247, 0.8)',
                    'rgba(236, 72, 153, 0.8)',
                ];
            }

            // Chart configuration
            const config = {
                type: this.chartType,
                data: {
                    labels: this.chartData.labels,
                    datasets: datasets
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {
                            position: 'top',
                        },
                        title: {
                            display: true,
                            text: 'Évolution des Ventes'
                        }
                    },
                    ...(this.chartType === 'bar' || this.chartType === 'line' ? {
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: function (value) {
                                        return '€' + value.toLocaleString('fr-FR');
                                    }
                                }
                            }
                        }
                    } : {})
                }
            };

            this.chartInstance = new Chart(ctx, config);
        },

        /**
         * Refresh chart data (simulated)
         */
        refreshData() {
            // Simulate API call
            this.chartData.datasets[0].data = this.chartData.datasets[0].data.map(value => {
                const variation = (Math.random() - 0.5) * 0.3;
                return Math.round(value * (1 + variation));
            });

            this.renderChart();
        }
    }
}
