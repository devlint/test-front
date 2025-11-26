<!--
    StatsCard.vue - Example Vue Component
    
    This is an EXAMPLE component showing how to migrate the jQuery stats cards to Vue.
    The candidate can use this as reference or create their own implementation.
-->

<template>
  <div 
    class="stat-card"
    :class="{ 'flipped': isFlipped }"
    @click="handleClick"
  >
    <div class="flex items-center justify-between">
      <div 
        class="stat-icon"
        :class="`bg-${color}-100 text-${color}-600`"
      >
        {{ icon }}
      </div>
      <span class="text-xs text-gray-500 px-2 py-1 bg-green-100 text-green-800 rounded font-medium">
        Vue
      </span>
    </div>
    
    <div class="stat-value" :data-format="format">
      {{ formattedValue }}
    </div>
    
    <div class="stat-label">
      {{ title }}
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';

// Props
const props = defineProps({
  title: {
    type: String,
    required: true
  },
  value: {
    type: Number,
    required: true
  },
  icon: {
    type: String,
    default: '📊'
  },
  color: {
    type: String,
    default: 'primary'
  },
  format: {
    type: String,
    default: 'number', // 'number', 'currency', 'percent'
    validator: (value) => ['number', 'currency', 'percent'].includes(value)
  },
  animateDuration: {
    type: Number,
    default: 1500
  }
});

// State
const isFlipped = ref(false);
const displayValue = ref(0);

// Computed
const formattedValue = computed(() => {
  switch (props.format) {
    case 'currency':
      return '€' + Math.round(displayValue.value).toLocaleString('fr-FR');
    case 'percent':
      return Math.round(displayValue.value) + '%';
    case 'number':
    default:
      return Math.round(displayValue.value).toLocaleString('fr-FR');
  }
});

// Methods
const handleClick = () => {
  isFlipped.value = !isFlipped.value;
};

const animateValue = () => {
  const steps = 60;
  const stepValue = props.value / steps;
  const stepDuration = props.animateDuration / steps;
  let currentValue = 0;
  
  const timer = setInterval(() => {
    currentValue += stepValue;
    
    if (currentValue >= props.value) {
      currentValue = props.value;
      clearInterval(timer);
    }
    
    displayValue.value = currentValue;
  }, stepDuration);
};

// Lifecycle
onMounted(() => {
  animateValue();
});
</script>

<style scoped>
/* Additional component-specific styles if needed */
.stat-card {
  transition: transform 0.6s;
}

.stat-card:active {
  transform: scale(0.98);
}
</style>
