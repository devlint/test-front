<!--
    DataTable.vue - Example Vue Component
    
    This is an EXAMPLE component showing how to implement a data table in Vue.
    The candidate can adapt this or use a Vue table library.
-->

<template>
  <div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex items-center justify-between mb-4">
      <div>
        <h3 class="text-base font-medium text-gray-900">{{ title }}</h3>
        <p class="text-sm text-gray-600">{{ description }}</p>
      </div>
      <span class="text-xs text-gray-500 px-2 py-1 bg-green-100 text-green-800 rounded font-medium">
        Vue
      </span>
    </div>

    <!-- Search and Filter -->
    <div class="mb-4 flex justify-between items-center">
      <div class="flex-1 max-w-sm">
        <input
          v-model="searchQuery"
          type="text"
          placeholder="Rechercher..."
          class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-primary-500 focus:border-primary-500"
        />
      </div>
      <div class="flex items-center gap-4">
        <span class="text-sm text-gray-600">
          Afficher:
          <select 
            v-model="pageSize" 
            class="ml-2 border border-gray-300 rounded px-2 py-1"
          >
            <option :value="10">10</option>
            <option :value="25">25</option>
            <option :value="50">50</option>
          </select>
          entrées
        </span>
      </div>
    </div>

    <!-- Loading State -->
    <div v-if="isLoading" class="text-center py-8">
      <div class="spinner mx-auto"></div>
      <p class="text-gray-600 mt-2">Chargement...</p>
    </div>

    <!-- Error State -->
    <div v-else-if="error" class="text-center py-8 text-danger-600">
      ❌ Erreur: {{ error }}
    </div>

    <!-- Table -->
    <div v-else class="overflow-x-auto">
      <table class="w-full border-collapse">
        <thead>
          <tr class="bg-gray-100 border-b-2 border-gray-200">
            <th 
              v-for="column in columns" 
              :key="column.key"
              @click="sortBy(column.key)"
              class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider cursor-pointer hover:bg-gray-200"
            >
              {{ column.label }}
              <span v-if="sortColumn === column.key">
                {{ sortDirection === 'asc' ? '↑' : '↓' }}
              </span>
            </th>
          </tr>
        </thead>
        <tbody>
          <tr 
            v-for="row in paginatedData" 
            :key="row.id"
            class="border-b border-gray-200 hover:bg-gray-50"
          >
            <td class="px-4 py-3 text-sm text-gray-900">{{ row.id }}</td>
            <td class="px-4 py-3 text-sm text-gray-900">{{ row.product }}</td>
            <td class="px-4 py-3 text-sm text-gray-900">{{ row.category }}</td>
            <td class="px-4 py-3 text-sm text-gray-900">{{ formatCurrency(row.amount) }}</td>
            <td class="px-4 py-3 text-sm text-gray-900">{{ row.quantity }}</td>
            <td class="px-4 py-3 text-sm text-gray-900">{{ formatDate(row.date) }}</td>
            <td class="px-4 py-3 text-sm text-gray-900">
              <span :class="getStatusClass(row.status)">
                {{ getStatusLabel(row.status) }}
              </span>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <div v-if="!isLoading && !error" class="mt-4 flex justify-between items-center">
      <div class="text-sm text-gray-600">
        Affichage de {{ startIndex + 1 }} à {{ endIndex }} sur {{ filteredData.length }} entrées
      </div>
      <div class="flex gap-2">
        <button
          @click="prevPage"
          :disabled="currentPage === 1"
          class="px-4 py-2 border rounded-md disabled:opacity-50 disabled:cursor-not-allowed"
        >
          Précédent
        </button>
        <span class="px-4 py-2">Page {{ currentPage }} / {{ totalPages }}</span>
        <button
          @click="nextPage"
          :disabled="currentPage === totalPages"
          class="px-4 py-2 border rounded-md disabled:opacity-50 disabled:cursor-not-allowed"
        >
          Suivant
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';

// Props
const props = defineProps({
  title: {
    type: String,
    default: 'Liste des ventes'
  },
  description: {
    type: String,
    default: 'Tableau interactif avec recherche, tri et pagination'
  },
  apiUrl: {
    type: String,
    default: '/api/sales-data'
  }
});

// State
const data = ref([]);
const isLoading = ref(false);
const error = ref(null);
const searchQuery = ref('');
const sortColumn = ref('id');
const sortDirection = ref('desc');
const currentPage = ref(1);
const pageSize = ref(10);

// Columns definition
const columns = [
  { key: 'id', label: 'ID' },
  { key: 'product', label: 'Produit' },
  { key: 'category', label: 'Catégorie' },
  { key: 'amount', label: 'Montant' },
  { key: 'quantity', label: 'Quantité' },
  { key: 'date', label: 'Date' },
  { key: 'status', label: 'Statut' },
];

// Computed
const filteredData = computed(() => {
  let filtered = data.value;
  
  // Search filter
  if (searchQuery.value) {
    const query = searchQuery.value.toLowerCase();
    filtered = filtered.filter(row => 
      Object.values(row).some(val => 
        String(val).toLowerCase().includes(query)
      )
    );
  }
  
  // Sort
  filtered = [...filtered].sort((a, b) => {
    const aVal = a[sortColumn.value];
    const bVal = b[sortColumn.value];
    
    if (sortDirection.value === 'asc') {
      return aVal > bVal ? 1 : -1;
    } else {
      return aVal < bVal ? 1 : -1;
    }
  });
  
  return filtered;
});

const totalPages = computed(() => {
  return Math.ceil(filteredData.value.length / pageSize.value);
});

const startIndex = computed(() => {
  return (currentPage.value - 1) * pageSize.value;
});

const endIndex = computed(() => {
  return Math.min(startIndex.value + pageSize.value, filteredData.value.length);
});

const paginatedData = computed(() => {
  return filteredData.value.slice(startIndex.value, endIndex.value);
});

// Methods
const fetchData = async () => {
  isLoading.value = true;
  error.value = null;
  
  try {
    const response = await fetch(props.apiUrl);
    if (!response.ok) {
      throw new Error('Erreur lors du chargement des données');
    }
    data.value = await response.json();
  } catch (err) {
    error.value = err.message;
  } finally {
    isLoading.value = false;
  }
};

const sortBy = (column) => {
  if (sortColumn.value === column) {
    sortDirection.value = sortDirection.value === 'asc' ? 'desc' : 'asc';
  } else {
    sortColumn.value = column;
    sortDirection.value = 'asc';
  }
};

const prevPage = () => {
  if (currentPage.value > 1) {
    currentPage.value--;
  }
};

const nextPage = () => {
  if (currentPage.value < totalPages.value) {
    currentPage.value++;
  }
};

const formatCurrency = (amount) => {
  return '€' + parseFloat(amount).toFixed(2);
};

const formatDate = (date) => {
  return new Date(date).toLocaleDateString('fr-FR');
};

const getStatusClass = (status) => {
  const classes = {
    'completed': 'px-2 py-1 rounded-full text-xs font-medium bg-success-100 text-success-800',
    'pending': 'px-2 py-1 rounded-full text-xs font-medium bg-warning-100 text-warning-800',
    'cancelled': 'px-2 py-1 rounded-full text-xs font-medium bg-danger-100 text-danger-800'
  };
  return classes[status] || '';
};

const getStatusLabel = (status) => {
  const labels = {
    'completed': 'Terminé',
    'pending': 'En attente',
    'cancelled': 'Annulé'
  };
  return labels[status] || status;
};

// Lifecycle
onMounted(() => {
  fetchData();
});
</script>

<style scoped>
/* Component-specific styles */
</style>
