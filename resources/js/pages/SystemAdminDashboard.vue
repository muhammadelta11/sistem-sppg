<template>
  <div class="p-4 space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
      <div>
        <h2 class="text-2xl font-bold text-gray-900">Dashboard Administrator Sistem</h2>
        <p class="text-sm text-gray-600">Overview & Monitoring Sistem SPPG</p>
      </div>
      <div class="flex gap-2">
        <select v-model="period" @change="loadStatistics" class="px-3 py-2 border border-gray-300 rounded-lg text-sm">
          <option value="week">Minggu Ini</option>
          <option value="month">Bulan Ini</option>
          <option value="year">Tahun Ini</option>
        </select>
        <AndroidButton @click="loadStatistics" variant="outline" size="sm">
          <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
          </svg>
          Refresh
        </AndroidButton>
      </div>
    </div>

    <!-- System Health -->
    <div v-if="health" class="mb-6">
      <div class="flex items-center justify-between mb-2">
        <h3 class="text-lg font-semibold text-gray-900">System Health</h3>
        <span
          class="px-3 py-1 rounded-full text-xs font-medium"
          :class="getHealthStatusClass(health.status)"
        >
          {{ getHealthStatusLabel(health.status) }}
        </span>
      </div>
      <div v-if="health.checks && health.checks.length > 0" class="space-y-2">
        <AndroidCard
          v-for="(check, idx) in health.checks"
          :key="idx"
          class="p-3"
          :class="getCheckClass(check.type)"
        >
          <div class="flex items-center justify-between">
            <p class="text-sm">{{ check.message }}</p>
            <router-link :to="check.action" class="text-xs text-blue-600 hover:underline">
              Lihat →
            </router-link>
          </div>
        </AndroidCard>
      </div>
      <div v-else class="text-center py-4 text-gray-500 text-sm">
        Sistem berjalan dengan baik, tidak ada masalah yang perlu diperhatikan.
      </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
      <!-- Users -->
      <AndroidCard class="p-4">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs text-gray-500 mb-1">Total Users</p>
            <p class="text-2xl font-bold text-gray-900">{{ statistics.users?.total || 0 }}</p>
            <p class="text-xs text-green-600 mt-1">{{ statistics.users?.active || 0 }} aktif</p>
          </div>
          <div class="p-3 bg-blue-100 rounded-full">
            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
          </div>
        </div>
      </AndroidCard>

      <!-- Institutions -->
      <AndroidCard class="p-4">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs text-gray-500 mb-1">Instansi</p>
            <p class="text-2xl font-bold text-gray-900">{{ statistics.institutions?.total || 0 }}</p>
            <p class="text-xs text-green-600 mt-1">{{ statistics.institutions?.active || 0 }} aktif</p>
          </div>
          <div class="p-3 bg-green-100 rounded-full">
            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
            </svg>
          </div>
        </div>
      </AndroidCard>

      <!-- Beneficiaries -->
      <AndroidCard class="p-4">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs text-gray-500 mb-1">Penerima Manfaat</p>
            <p class="text-2xl font-bold text-gray-900">{{ statistics.beneficiaries?.total || 0 }}</p>
            <p class="text-xs text-green-600 mt-1">{{ statistics.beneficiaries?.active || 0 }} aktif</p>
          </div>
          <div class="p-3 bg-purple-100 rounded-full">
            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
          </div>
        </div>
      </AndroidCard>

      <!-- Financial Balance -->
      <AndroidCard class="p-4">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs text-gray-500 mb-1">Saldo Saat Ini</p>
            <p class="text-2xl font-bold" :class="statistics.financial?.current_balance >= 0 ? 'text-green-600' : 'text-red-600'">
              {{ formatCurrency(statistics.financial?.current_balance || 0) }}
            </p>
            <p class="text-xs text-gray-500 mt-1">Bulan ini</p>
          </div>
          <div class="p-3 bg-yellow-100 rounded-full">
            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          </div>
        </div>
      </AndroidCard>
    </div>

    <!-- Financial Overview -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
      <AndroidCard class="p-4">
        <p class="text-xs text-gray-500 mb-1">Pemasukan Bulan Ini</p>
        <p class="text-xl font-bold text-green-600">{{ formatCurrency(statistics.financial?.monthly_income || 0) }}</p>
      </AndroidCard>
      <AndroidCard class="p-4">
        <p class="text-xs text-gray-500 mb-1">Pengeluaran Bulan Ini</p>
        <p class="text-xl font-bold text-red-600">{{ formatCurrency(statistics.financial?.monthly_expense || 0) }}</p>
      </AndroidCard>
      <AndroidCard class="p-4">
        <p class="text-xs text-gray-500 mb-1">Invoice Belum Dibayar</p>
        <p class="text-xl font-bold text-orange-600">{{ formatCurrency(statistics.financial?.pending_invoices || 0) }}</p>
      </AndroidCard>
    </div>

    <!-- Operations Overview -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <!-- Purchases & Inventory -->
      <AndroidCard class="p-4">
        <h3 class="font-semibold text-gray-900 mb-3">Pembelian & Inventory</h3>
        <div class="space-y-2">
          <div class="flex justify-between">
            <span class="text-sm text-gray-600">Total Pembelian (Bulan Ini)</span>
            <span class="text-sm font-medium">{{ statistics.purchases?.this_month || 0 }}</span>
          </div>
          <div class="flex justify-between">
            <span class="text-sm text-gray-600">Total Nilai</span>
            <span class="text-sm font-medium">{{ formatCurrency(statistics.purchases?.total_amount || 0) }}</span>
          </div>
          <div class="flex justify-between">
            <span class="text-sm text-gray-600">PO Pending</span>
            <span class="text-sm font-medium text-orange-600">{{ statistics.purchases?.pending_po || 0 }}</span>
          </div>
          <div class="flex justify-between">
            <span class="text-sm text-gray-600">Bahan Baku</span>
            <span class="text-sm font-medium">{{ statistics.inventory?.total_materials || 0 }}</span>
          </div>
          <div class="flex justify-between">
            <span class="text-sm text-gray-600">Stok Rendah</span>
            <span class="text-sm font-medium text-red-600">{{ statistics.inventory?.low_stock || 0 }}</span>
          </div>
        </div>
      </AndroidCard>

      <!-- Menus & Cooking -->
      <AndroidCard class="p-4">
        <h3 class="font-semibold text-gray-900 mb-3">Menu & Masak</h3>
        <div class="space-y-2">
          <div class="flex justify-between">
            <span class="text-sm text-gray-600">Total Menu Plan</span>
            <span class="text-sm font-medium">{{ statistics.menus?.total || 0 }}</span>
          </div>
          <div class="flex justify-between">
            <span class="text-sm text-gray-600">Menu Aktif</span>
            <span class="text-sm font-medium text-green-600">{{ statistics.menus?.active || 0 }}</span>
          </div>
          <div class="flex justify-between">
            <span class="text-sm text-gray-600">Menu Bulan Ini</span>
            <span class="text-sm font-medium">{{ statistics.menus?.this_month || 0 }}</span>
          </div>
          <div class="flex justify-between">
            <span class="text-sm text-gray-600">Record Masak (Bulan Ini)</span>
            <span class="text-sm font-medium">{{ statistics.cooking?.this_month || 0 }}</span>
          </div>
          <div class="flex justify-between">
            <span class="text-sm text-gray-600">Total Porsi</span>
            <span class="text-sm font-medium">{{ statistics.cooking?.total_portions || 0 }}</span>
          </div>
        </div>
      </AndroidCard>
    </div>

    <!-- Quick Actions -->
    <div v-if="quickActions && quickActions.length > 0">
      <h3 class="font-semibold text-gray-900 mb-3">Quick Actions</h3>
      <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3">
        <button
          v-for="action in quickActions"
          :key="action.title"
          @click="handleQuickAction(action)"
          class="p-4 bg-gradient-to-br from-blue-50 to-indigo-50 hover:from-blue-100 hover:to-indigo-100 border border-blue-200 rounded-lg transition-all text-left"
        >
          <div class="flex items-center mb-2">
            <div class="p-2 bg-blue-100 rounded-lg mr-2">
              <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
              </svg>
            </div>
            <span class="text-sm font-semibold text-gray-900">{{ action.title }}</span>
          </div>
          <p class="text-xs text-gray-600">{{ action.description }}</p>
        </button>
      </div>
    </div>

    <!-- Recent Activity -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <!-- Recent Purchases -->
      <AndroidCard class="p-4">
        <h3 class="font-semibold text-gray-900 mb-3">Pembelian Terbaru</h3>
        <div v-if="statistics.recent_activity?.purchases && statistics.recent_activity.purchases.length > 0" class="space-y-2">
          <div
            v-for="purchase in statistics.recent_activity.purchases"
            :key="purchase.id"
            class="flex items-center justify-between p-2 bg-gray-50 rounded"
          >
            <div>
              <p class="text-sm font-medium">{{ purchase.purchase_number }}</p>
              <p class="text-xs text-gray-500">{{ formatDate(purchase.purchase_date) }}</p>
            </div>
            <div class="text-right">
              <p class="text-sm font-bold">{{ formatCurrency(purchase.total_amount) }}</p>
              <span class="text-xs px-2 py-1 rounded-full" :class="getStatusClass(purchase.status)">
                {{ purchase.status }}
              </span>
            </div>
          </div>
        </div>
        <div v-else class="text-center py-4 text-gray-500 text-sm">
          Tidak ada pembelian terbaru
        </div>
      </AndroidCard>

      <!-- Recent Invoices -->
      <AndroidCard class="p-4">
        <h3 class="font-semibold text-gray-900 mb-3">Invoice Terbaru</h3>
        <div v-if="statistics.recent_activity?.invoices && statistics.recent_activity.invoices.length > 0" class="space-y-2">
          <div
            v-for="invoice in statistics.recent_activity.invoices"
            :key="invoice.id"
            class="flex items-center justify-between p-2 bg-gray-50 rounded"
          >
            <div>
              <p class="text-sm font-medium">{{ invoice.invoice_number }}</p>
              <p class="text-xs text-gray-500">{{ invoice.supplier?.name }}</p>
            </div>
            <div class="text-right">
              <p class="text-sm font-bold">{{ formatCurrency(invoice.total_amount) }}</p>
              <span class="text-xs px-2 py-1 rounded-full" :class="getStatusClass(invoice.status)">
                {{ invoice.status }}
              </span>
            </div>
          </div>
        </div>
        <div v-else class="text-center py-4 text-gray-500 text-sm">
          Tidak ada invoice terbaru
        </div>
      </AndroidCard>
    </div>

    <!-- Loading Overlay -->
    <div v-if="loading" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
      <div class="bg-white rounded-lg p-6">
        <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
        <p class="mt-2 text-sm text-gray-600">Memuat data...</p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import axios from 'axios';
import AndroidCard from '../components/AndroidCard.vue';
import AndroidButton from '../components/AndroidButton.vue';
import { useToastStore } from '../stores/toast';

const router = useRouter();
const toast = useToastStore();

const statistics = ref({});
const health = ref(null);
const quickActions = ref([]);
const loading = ref(false);
const period = ref('month');

const loadStatistics = async () => {
  loading.value = true;
  try {
    const [statsRes, healthRes, actionsRes] = await Promise.all([
      axios.get(`/system-admin/statistics?period=${period.value}`),
      axios.get('/system-admin/health'),
      axios.get('/system-admin/quick-actions'),
    ]);
    
    statistics.value = statsRes.data.data || statsRes.data || {};
    health.value = healthRes.data.data || healthRes.data || {};
    quickActions.value = actionsRes.data.data || actionsRes.data || [];
  } catch (error) {
    console.error('Error loading dashboard:', error);
    toast.error('Error', 'Gagal memuat data dashboard');
  } finally {
    loading.value = false;
  }
};

const handleQuickAction = (action) => {
  if (action.route) {
    router.push(action.route);
  } else {
    toast.info('Info', `Aksi: ${action.title}`);
  }
};

const formatCurrency = (amount) => {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0
  }).format(amount || 0);
};

const formatDate = (date) => {
  if (!date) return '-';
  try {
    return new Date(date).toLocaleDateString('id-ID', {
      day: 'numeric',
      month: 'short',
      year: 'numeric'
    });
  } catch (e) {
    return date;
  }
};

const getHealthStatusClass = (status) => {
  const classes = {
    'healthy': 'bg-green-100 text-green-700',
    'warning': 'bg-yellow-100 text-yellow-700',
    'critical': 'bg-red-100 text-red-700',
  };
  return classes[status] || 'bg-gray-100 text-gray-700';
};

const getHealthStatusLabel = (status) => {
  const labels = {
    'healthy': 'Sehat',
    'warning': 'Peringatan',
    'critical': 'Kritis',
  };
  return labels[status] || status;
};

const getCheckClass = (type) => {
  const classes = {
    'error': 'border-l-4 border-l-red-500 bg-red-50',
    'warning': 'border-l-4 border-l-yellow-500 bg-yellow-50',
    'info': 'border-l-4 border-l-blue-500 bg-blue-50',
  };
  return classes[type] || 'bg-gray-50';
};

const getStatusClass = (status) => {
  const classes = {
    'pending': 'bg-yellow-100 text-yellow-700',
    'approved': 'bg-green-100 text-green-700',
    'paid': 'bg-green-100 text-green-700',
    'rejected': 'bg-red-100 text-red-700',
    'completed': 'bg-blue-100 text-blue-700',
  };
  return classes[status?.toLowerCase()] || 'bg-gray-100 text-gray-700';
};

onMounted(() => {
  loadStatistics();
});
</script>
