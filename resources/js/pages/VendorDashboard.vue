<template>
  <div class="p-4 space-y-4">
    <!-- Header -->
    <div class="mb-6">
      <h2 class="text-2xl font-bold text-gray-900">Vendor Dashboard</h2>
      <p class="text-sm text-gray-600">Monitoring & Overview - Lihat performa semua SPPG Anda</p>
    </div>

    <!-- Vendor Info -->
    <div v-if="vendorInfo" class="mb-6">
      <AndroidCard class="p-4 bg-orange-50 border-orange-200">
        <div class="flex items-center justify-between">
          <div>
            <h3 class="text-lg font-semibold text-gray-900">{{ vendorInfo.name }}</h3>
            <p class="text-sm text-gray-600">Code: {{ vendorInfo.code }}</p>
          </div>
          <span
            class="px-3 py-1 rounded-full text-sm font-medium"
            :class="getVendorStatusClass(vendorInfo.status)"
          >
            {{ vendorInfo.status }}
          </span>
        </div>
      </AndroidCard>
    </div>

    <!-- Statistics -->
    <div class="mb-6">
      <h3 class="text-lg font-semibold text-gray-900 mb-3">Overview Statistics</h3>
      <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <AndroidCard class="p-4">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-xs text-gray-500 mb-1">Total SPPGs</p>
              <p class="text-2xl font-bold text-gray-900">{{ statistics.total_sppgs || 0 }}</p>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
              <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
              </svg>
            </div>
          </div>
        </AndroidCard>
        <AndroidCard class="p-4">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-xs text-gray-500 mb-1">Active SPPGs</p>
              <p class="text-2xl font-bold text-green-600">{{ statistics.active_sppgs || 0 }}</p>
            </div>
            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
              <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
          </div>
        </AndroidCard>
        <AndroidCard class="p-4">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-xs text-gray-500 mb-1">Total Users</p>
              <p class="text-2xl font-bold text-blue-600">{{ statistics.total_users || 0 }}</p>
            </div>
            <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
              <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
              </svg>
            </div>
          </div>
        </AndroidCard>
        <AndroidCard class="p-4">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-xs text-gray-500 mb-1">Total Beneficiaries</p>
              <p class="text-2xl font-bold text-indigo-600">{{ statistics.total_beneficiaries || 0 }}</p>
            </div>
            <div class="w-12 h-12 bg-indigo-100 rounded-full flex items-center justify-center">
              <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
              </svg>
            </div>
          </div>
        </AndroidCard>
      </div>
    </div>

    <!-- License Status -->
    <div class="mb-6">
      <h3 class="text-lg font-semibold text-gray-900 mb-3">License Status</h3>
      <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <AndroidCard class="p-4">
          <p class="text-xs text-gray-500 mb-1">Trial</p>
          <p class="text-xl font-bold text-yellow-600">{{ statistics.trial_sppgs || 0 }}</p>
        </AndroidCard>
        <AndroidCard class="p-4">
          <p class="text-xs text-gray-500 mb-1">Suspended</p>
          <p class="text-xl font-bold text-red-600">{{ statistics.suspended_sppgs || 0 }}</p>
        </AndroidCard>
        <AndroidCard class="p-4">
          <p class="text-xs text-gray-500 mb-1">Expired</p>
          <p class="text-xl font-bold text-gray-600">{{ statistics.expired_sppgs || 0 }}</p>
        </AndroidCard>
        <AndroidCard class="p-4">
          <p class="text-xs text-gray-500 mb-1">Total Institutions</p>
          <p class="text-xl font-bold text-indigo-600">{{ statistics.total_institutions || 0 }}</p>
        </AndroidCard>
      </div>
    </div>

    <!-- Financial Summary -->
    <div class="mb-6">
      <h3 class="text-lg font-semibold text-gray-900 mb-3">Financial Summary</h3>
      <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <AndroidCard class="p-4">
          <p class="text-xs text-gray-500 mb-1">Total Revenue</p>
          <p class="text-xl font-bold text-green-600">{{ formatCurrency(financialSummary.total_revenue || 0) }}</p>
        </AndroidCard>
        <AndroidCard class="p-4">
          <p class="text-xs text-gray-500 mb-1">Total Expenses</p>
          <p class="text-xl font-bold text-red-600">{{ formatCurrency(financialSummary.total_expenses || 0) }}</p>
        </AndroidCard>
        <AndroidCard class="p-4">
          <p class="text-xs text-gray-500 mb-1">Net Balance</p>
          <p class="text-xl font-bold" :class="(financialSummary.net_balance || 0) >= 0 ? 'text-green-600' : 'text-red-600'">
            {{ formatCurrency(financialSummary.net_balance || 0) }}
          </p>
        </AndroidCard>
        <AndroidCard class="p-4">
          <p class="text-xs text-gray-500 mb-1">Pending Invoices</p>
          <p class="text-xl font-bold text-yellow-600">{{ formatCurrency(financialSummary.pending_invoices || 0) }}</p>
        </AndroidCard>
      </div>
    </div>

    <!-- SPPG Management Section (Read-Only) -->
    <div class="mb-6">
      <div class="flex items-center justify-between mb-4">
        <h3 class="text-lg font-semibold text-gray-900">SPPG List (Read-Only)</h3>
        <p class="text-sm text-gray-500">Total: {{ sppgs.length }} SPPG</p>
      </div>
      
      <!-- Filters -->
      <div class="flex gap-2 mb-4">
        <select v-model="filters.license_status" @change="loadSppgs" class="px-3 py-2 border border-gray-300 rounded-lg">
          <option value="">Semua License</option>
          <option value="active">Active</option>
          <option value="trial">Trial</option>
          <option value="suspended">Suspended</option>
          <option value="expired">Expired</option>
        </select>
        <AndroidInput
          v-model="filters.search"
          placeholder="Cari SPPG..."
          @input="loadSppgs"
          class="flex-1"
        />
      </div>
    </div>

    <!-- Loading -->
    <div v-if="loading" class="text-center py-8">
      <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
    </div>

    <!-- SPPG List -->
    <div v-else class="space-y-3">
      <div v-if="sppgs.length === 0" class="text-center py-8 text-gray-500">
        Tidak ada SPPG ditemukan
      </div>
      <AndroidCard
        v-for="sppg in sppgs"
        :key="sppg.id"
        class="p-4"
      >
        <div class="flex items-start justify-between">
          <div class="flex-1">
            <div class="flex items-center space-x-2 mb-2">
              <h3 class="font-semibold text-gray-900">{{ sppg.name }}</h3>
              <span
                class="px-2 py-1 rounded-full text-xs font-medium"
                :class="getLicenseStatusClass(sppg.license_status)"
              >
                {{ sppg.license_status }}
              </span>
              <span
                v-if="!sppg.is_active"
                class="px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-700"
              >
                Inactive
              </span>
            </div>
            <p class="text-sm text-gray-500 mb-2">Code: {{ sppg.code }}</p>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
              <div>
                <p class="text-xs text-gray-500">Users</p>
                <p class="font-medium">{{ sppg.users_count || 0 }} / {{ sppg.max_users }}</p>
              </div>
              <div>
                <p class="text-xs text-gray-500">Institutions</p>
                <p class="font-medium">{{ sppg.institutions_count || 0 }} / {{ sppg.max_institutions }}</p>
              </div>
              <div>
                <p class="text-xs text-gray-500">Suppliers</p>
                <p class="font-medium">{{ sppg.suppliers_count || 0 }}</p>
              </div>
              <div>
                <p class="text-xs text-gray-500">Raw Materials</p>
                <p class="font-medium">{{ sppg.raw_materials_count || 0 }}</p>
              </div>
            </div>
            <div v-if="sppg.license_end_date" class="mt-2">
              <p class="text-xs text-gray-500">
                License: {{ formatDate(sppg.license_start_date) }} - {{ formatDate(sppg.license_end_date) }}
              </p>
            </div>
          </div>
          <div class="ml-4">
            <button
              @click="viewSppg(sppg)"
              class="p-2 text-blue-600 hover:bg-blue-50 rounded"
              title="View Details"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
              </svg>
            </button>
          </div>
        </div>
      </AndroidCard>
    </div>

    <!-- Detail Modal -->
    <AndroidModal v-model="showDetailModal" :title="selectedSppg?.name || 'Detail SPPG'" @close="closeDetailModal">
      <div v-if="selectedSppg" class="space-y-4">
        <div class="grid grid-cols-2 gap-4">
          <div>
            <p class="text-xs text-gray-500">Code</p>
            <p class="text-sm font-medium">{{ selectedSppg.code }}</p>
          </div>
          <div>
            <p class="text-xs text-gray-500">License Status</p>
            <span
              class="px-2 py-1 rounded-full text-xs font-medium inline-block"
              :class="getLicenseStatusClass(selectedSppg.license_status)"
            >
              {{ selectedSppg.license_status }}
            </span>
          </div>
          <div>
            <p class="text-xs text-gray-500">Users</p>
            <p class="text-sm font-medium">{{ selectedSppg.statistics?.users_count || 0 }} / {{ selectedSppg.max_users }}</p>
          </div>
          <div>
            <p class="text-xs text-gray-500">Institutions</p>
            <p class="text-sm font-medium">{{ selectedSppg.statistics?.institutions_count || 0 }} / {{ selectedSppg.max_institutions }}</p>
          </div>
        </div>
        <div v-if="selectedSppg.statistics">
          <h4 class="text-sm font-semibold text-gray-900 mb-2">Statistics</h4>
          <div class="grid grid-cols-2 gap-2 text-sm">
            <div>
              <p class="text-gray-500">Suppliers</p>
              <p class="font-medium">{{ selectedSppg.statistics.suppliers_count || 0 }}</p>
            </div>
            <div>
              <p class="text-gray-500">Raw Materials</p>
              <p class="font-medium">{{ selectedSppg.statistics.raw_materials_count || 0 }}</p>
            </div>
            <div>
              <p class="text-gray-500">Menus</p>
              <p class="font-medium">{{ selectedSppg.statistics.menus_count || 0 }}</p>
            </div>
            <div>
              <p class="text-gray-500">Purchases</p>
              <p class="font-medium">{{ selectedSppg.statistics.purchases_count || 0 }}</p>
            </div>
            <div>
              <p class="text-gray-500">Invoices</p>
              <p class="font-medium">{{ selectedSppg.statistics.invoices_count || 0 }}</p>
            </div>
            <div>
              <p class="text-gray-500">Beneficiaries</p>
              <p class="font-medium">{{ selectedSppg.statistics.total_beneficiaries || 0 }}</p>
            </div>
          </div>
        </div>
      </div>
    </AndroidModal>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import AndroidCard from '../components/AndroidCard.vue';
import AndroidInput from '../components/AndroidInput.vue';
import AndroidModal from '../components/AndroidModal.vue';
import { useToastStore } from '../stores/toast';

const toast = useToastStore();

const statistics = ref({});
const vendorInfo = ref(null);
const financialSummary = ref({});
const sppgs = ref([]);
const loading = ref(false);
const showDetailModal = ref(false);
const selectedSppg = ref(null);

const filters = ref({
  license_status: '',
  search: ''
});

const loadStatistics = async () => {
  try {
    const response = await axios.get('/vendor/dashboard/statistics');
    const data = response.data.data || response.data || {};
    statistics.value = data;
    vendorInfo.value = data.vendor;
  } catch (error) {
    console.error('Error loading statistics:', error);
    toast.error('Error', 'Gagal memuat statistik');
  }
};

const loadFinancialSummary = async () => {
  try {
    const response = await axios.get('/vendor/financial-summary');
    financialSummary.value = response.data.data || response.data || {};
  } catch (error) {
    console.error('Error loading financial summary:', error);
  }
};

const loadSppgs = async () => {
  loading.value = true;
  try {
    const params = {};
    if (filters.value.license_status) params.license_status = filters.value.license_status;
    if (filters.value.search) params.search = filters.value.search;
    
    const response = await axios.get('/vendor/sppgs', { params });
    const data = response.data.data || response.data;
    if (data.data) {
      sppgs.value = data.data;
    } else if (Array.isArray(data)) {
      sppgs.value = data;
    }
  } catch (error) {
    console.error('Error loading SPPGs:', error);
    toast.error('Error', 'Gagal memuat data SPPG');
  } finally {
    loading.value = false;
  }
};

const viewSppg = async (sppg) => {
  try {
    const response = await axios.get(`/vendor/sppgs/${sppg.id}`);
    selectedSppg.value = response.data.data || response.data;
    showDetailModal.value = true;
  } catch (error) {
    console.error('Error loading SPPG detail:', error);
    toast.error('Error', 'Gagal memuat detail SPPG');
  }
};

const closeDetailModal = () => {
  showDetailModal.value = false;
  selectedSppg.value = null;
};

const getLicenseStatusClass = (status) => {
  const classes = {
    'active': 'bg-green-100 text-green-700',
    'trial': 'bg-yellow-100 text-yellow-700',
    'suspended': 'bg-red-100 text-red-700',
    'expired': 'bg-gray-100 text-gray-700',
  };
  return classes[status] || 'bg-gray-100 text-gray-700';
};

const getVendorStatusClass = (status) => {
  const classes = {
    'active': 'bg-green-100 text-green-700',
    'suspended': 'bg-red-100 text-red-700',
    'inactive': 'bg-gray-100 text-gray-700',
  };
  return classes[status] || 'bg-gray-100 text-gray-700';
};

const formatCurrency = (amount) => {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0
  }).format(amount);
};

const formatDate = (date) => {
  if (!date) return '-';
  try {
    return new Date(date).toLocaleDateString('id-ID', {
      day: 'numeric',
      month: 'long',
      year: 'numeric'
    });
  } catch (e) {
    return date;
  }
};

onMounted(() => {
  loadStatistics();
  loadFinancialSummary();
  loadSppgs();
});
</script>
