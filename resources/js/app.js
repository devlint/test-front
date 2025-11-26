import './bootstrap';
import Alpine from 'alpinejs';
import $ from 'jquery';
import 'datatables.net-dt';

// Make jQuery globally available
window.$ = window.jQuery = $;

// jQuery components
import './jquery/stats-cards';

// Alpine components
import { chartComponent } from './alpine/chart-component';

// Make chartComponent globally available for Alpine
window.chartComponent = chartComponent;

// Initialize Alpine
window.Alpine = Alpine;
Alpine.start();

// Initialize DataTable when DOM is ready
$(document).ready(function () {
    if ($('#salesTable').length) {
        $('#salesTable').DataTable({
            ajax: {
                url: '/api/sales-data',
                dataSrc: ''
            },
            columns: [
                { data: 'id' },
                { data: 'product' },
                { data: 'category' },
                {
                    data: 'amount',
                    render: function (data) {
                        return '€' + parseFloat(data).toFixed(2);
                    }
                },
                { data: 'quantity' },
                {
                    data: 'date',
                    render: function (data) {
                        return new Date(data).toLocaleDateString('fr-FR');
                    }
                },
                {
                    data: 'status',
                    render: function (data) {
                        const colors = {
                            'completed': 'bg-success-100 text-success-800',
                            'pending': 'bg-warning-100 text-warning-800',
                            'cancelled': 'bg-danger-100 text-danger-800'
                        };
                        const labels = {
                            'completed': 'Terminé',
                            'pending': 'En attente',
                            'cancelled': 'Annulé'
                        };
                        return `<span class="px-2 py-1 rounded-full text-xs font-medium ${colors[data]}">${labels[data]}</span>`;
                    }
                }
            ],
            pageLength: 10,
            order: [[0, 'desc']],
            language: {
                url: '/i18n/datatables-fr-FR.json'
            },
            dom: '<"flex justify-between items-center mb-4"lf>rtip'
        });
    }
});

console.log('App initialized with jQuery, Alpine, and DataTables');
