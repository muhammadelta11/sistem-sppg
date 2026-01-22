<template>
  <div class="p-4 space-y-4">
    <div class="flex items-center justify-between mb-4">
      <h2 class="text-lg font-semibold text-gray-900">Invoice</h2>
      <div class="flex space-x-2">
        <button
          @click="filter = filter === 'overdue' ? '' : 'overdue'"
          class="px-3 py-2 rounded-lg text-sm font-medium transition-colors"
          :class="filter === 'overdue' 
            ? 'bg-red-100 text-red-700' 
            : 'bg-gray-100 text-gray-700'"
        >
          Jatuh Tempo
        </button>
      </div>
    </div>

    <div v-if="loading" class="flex justify-center py-8">
      <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
    </div>

    <div v-else-if="invoices.length === 0" class="text-center py-12">
      <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
      </svg>
      <p class="mt-2 text-sm text-gray-500">Belum ada invoice</p>
    </div>

    <div v-else class="space-y-3">
      <AndroidCard
        v-for="invoice in invoices"
        :key="invoice?.id || invoice?.invoice_number || Math.random()"
        clickable
        class="p-4"
        @click="viewInvoice(invoice)"
        v-if="invoice && invoice.id"
      >
        <div class="flex items-start justify-between">
          <div class="flex-1">
            <div class="flex items-center space-x-2 mb-2">
              <h3 class="font-semibold text-gray-900">{{ invoice?.invoice_number || '-' }}</h3>
              <span 
                v-if="invoice?.status"
                class="px-2 py-1 rounded-full text-xs font-medium"
                :class="getStatusClass(invoice.status)"
              >
                {{ invoice.status }}
              </span>
              <span 
                v-if="invoice?.due_date && new Date(invoice.due_date) < new Date() && invoice?.status !== 'paid'"
                class="px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800"
              >
                Jatuh Tempo
              </span>
            </div>
            <p class="text-sm text-gray-500 mb-1" v-if="invoice?.supplier">
              {{ invoice.supplier.name || '-' }}
            </p>
            <p class="text-sm text-gray-500 mb-2" v-if="invoice?.due_date">
              Jatuh Tempo: {{ formatDate(invoice.due_date) }}
            </p>
            <div class="flex items-center justify-between">
              <div>
                <p class="text-xs text-gray-500">Total</p>
                <p class="text-lg font-bold text-blue-600">
                  {{ formatCurrency(invoice?.total_amount) }}
                </p>
              </div>
              <div v-if="invoice?.paid_amount && invoice.paid_amount > 0">
                <p class="text-xs text-gray-500">Dibayar</p>
                <p class="text-sm font-medium text-green-600">
                  {{ formatCurrency(invoice.paid_amount) }}
                </p>
              </div>
            </div>
          </div>
        </div>
      </AndroidCard>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, watch } from 'vue';
import AndroidCard from '../components/AndroidCard.vue';
import axios from 'axios';

const invoices = ref([]);
const loading = ref(false);
const filter = ref('');

const formatCurrency = (amount) => {
  if (!amount && amount !== 0) return 'Rp 0';
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0
  }).format(amount || 0);
};

const formatDate = (date) => {
  if (!date) return '-';
  try {
    return new Intl.DateTimeFormat('id-ID', {
      day: 'numeric',
      month: 'long',
      year: 'numeric'
    }).format(new Date(date));
  } catch (e) {
    return date;
  }
};

const getStatusClass = (status) => {
  const classes = {
    'paid': 'bg-green-100 text-green-800',
    'sent': 'bg-blue-100 text-blue-800',
    'overdue': 'bg-red-100 text-red-800',
    'draft': 'bg-yellow-100 text-yellow-800',
    'cancelled': 'bg-gray-100 text-gray-800'
  };
  return classes[status] || 'bg-gray-100 text-gray-800';
};

const loadInvoices = async () => {
  loading.value = true;
  try {
    const params = {};
    if (filter.value === 'overdue') {
      params.overdue = true;
    }
    const response = await axios.get('/invoices', { params });
    
    // Handle paginated response
    let data = [];
    if (response.data.data) {
      // Paginated response: { data: [...], current_page: 1, ... }
      data = response.data.data;
    } else if (Array.isArray(response.data)) {
      // Direct array response
      data = response.data;
    } else if (response.data && typeof response.data === 'object') {
      // Try to extract data from response object
      data = response.data.invoices || response.data.items || [];
    }
    
    // Filter out any null/undefined invoices and ensure they have id
    invoices.value = Array.isArray(data) 
      ? data.filter(invoice => invoice && invoice.id !== null && invoice.id !== undefined) 
      : [];
  } catch (error) {
    console.error('Error loading invoices:', error);
    invoices.value = []; // Set to empty array on error
  } finally {
    loading.value = false;
  }
};

const viewInvoice = (invoice) => {
  console.log('View invoice:', invoice);
};

watch(filter, () => {
  loadInvoices();
});

onMounted(() => {
  loadInvoices();
});
</script>
