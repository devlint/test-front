<!--
    Chart.vue - Example Vue Component
    
    This is an EXAMPLE component showing how to migrate the AlpineJS chart to Vue.
    Shows Chart.js integration with Vue 3 Composition API.
-->

<template>
  <div class="chart-container">
    <div class="flex items-center justify-between mb-4">
      <div class="chart-controls">
        <button 
          v-for="type in chartTypes" 
          :key="type.value"
          @click="changeChartType(type.value)" 
          :class="{ 'active': chartType === type.value }"
          class="chart-btn"
        >
          {{ type.icon }} {{ type.label }}
        </button>
      </div>
      <span class="text-xs text-gray-500 px-2 py-1 bg-green-100 text-green-800 rounded font-medium">
        Vue
      </span>
    </div>
    
    <div class="relative h-96">
      <canvas ref="chartCanvas"></canvas>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted, watch } from 'vue';
import Chart from 'chart.js/auto';

// Props
const props = defineProps({
  data: {
    type: Object,
    default: () => ({
      labels: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin'],
      datasets: [{
        label: 'Ventes 2024',
        data: [12500, 19300, 15200, 22100, 18700, 25400],
      }]
    })
  },
  initialType: {
    type: String,
    default: 'bar'
  }
});

// State
const chartType = ref(props.initialType);
const chartInstance = ref(null);
const chartCanvas = ref(null);

const chartTypes = [
  { value: 'bar', label: 'Barres', icon: '📊' },
  { value: 'line', label: 'Ligne', icon: '📈' },
  { value: 'pie', label: 'Camembert', icon: '🥧' },
  { value: 'doughnut', label: 'Donut', icon: '🍩' },
];

// Methods
const getBackgroundColors = (type) => {
  if (type === 'pie' || type === 'doughnut') {
    return [
      'rgba(59, 130, 246, 0.8)',
      'rgba(34, 197, 94, 0.8)',
      'rgba(251, 191, 36, 0.8)',
      'rgba(239, 68, 68, 0.8)',
      'rgba(168, 85, 247, 0.8)',
      'rgba(236, 72, 153, 0.8)',
    ];
  }
  return Array(props.data.labels.length).fill('rgba(59, 130, 246, 0.8)');
};

const renderChart = () => {
  // Destroy existing chart
  if (chartInstance.value) {
    chartInstance.value.destroy();
  }
  
  if (!chartCanvas.value) return;
  
  const ctx = chartCanvas.value.getContext('2d');
  
  const config = {
    type: chartType.value,
    data: {
      labels: props.data.labels,
      datasets: [{
        ...props.data.datasets[0],
        backgroundColor: getBackgroundColors(chartType.value),
        borderColor: 'rgba(59, 130, 246, 1)',
        borderWidth: 2
      }]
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
      ...(chartType.value === 'bar' || chartType.value === 'line' ? {
        scales: {
          y: {
            beginAtZero: true,
            ticks: {
              callback: function(value) {
                return '€' + value.toLocaleString('fr-FR');
              }
            }
          }
        }
      } : {})
    }
  };
  
  chartInstance.value = new Chart(ctx, config);
};

const changeChartType = (type) => {
  chartType.value = type;
};

// Watchers
watch(chartType, () => {
  renderChart();
});

watch(() => props.data, () => {
  renderChart();
}, { deep: true });

// Lifecycle
onMounted(() => {
  renderChart();
});

onUnmounted(() => {
  if (chartInstance.value) {
    chartInstance.value.destroy();
  }
});
</script>

<style scoped>
/* Component-specific styles */
</style>
