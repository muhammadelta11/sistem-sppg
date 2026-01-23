<template>
  <div class="p-4 space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
      <div>
        <h2 class="text-2xl font-bold text-gray-900">Dashboard Petugas Dapur</h2>
        <p class="text-sm text-gray-600">Kelola Stok, Masak, dan Penerimaan Barang</p>
      </div>
      <div class="flex gap-2">
        <select v-model="period" @change="loadStatistics" class="px-3 py-2 border border-gray-300 rounded-lg text-sm">
          <option value="week">Minggu Ini</option>
          <option value="month">Bulan Ini</option>
        </select>
        <AndroidButton @click="loadStatistics" variant="outline" size="sm">
          <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
          </svg>
          Refresh
        </AndroidButton>
      </div>
    </div>

    <!-- Today's Cooking -->
    <div class="grid grid-cols-3 gap-4 mb-6">
      <AndroidCard class="p-4">
        <p class="text-xs text-gray-500 mb-1">Record Masak Hari Ini</p>
        <p class="text-2xl font-bold text-gray-900">{{ statistics.today_cooking?.total_records || 0 }}</p>
      </AndroidCard>
      <AndroidCard class="p-4">
        <p class="text-xs text-gray-500 mb-1">Porsi Terencana</p>
        <p class="text-2xl font-bold text-blue-600">{{ statistics.today_cooking?.planned_portions || 0 }}</p>
      </AndroidCard>
      <AndroidCard class="p-4">
        <p class="text-xs text-gray-500 mb-1">Porsi Aktual</p>
        <p class="text-2xl font-bold text-green-600">{{ statistics.today_cooking?.total_portions || 0 }}</p>
      </AndroidCard>
    </div>

    <!-- Stock Status -->
    <div class="grid grid-cols-3 gap-4 mb-6">
      <AndroidCard class="p-4">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs text-gray-500 mb-1">Total Bahan Baku</p>
            <p class="text-2xl font-bold text-gray-900">{{ statistics.stock?.total_materials || 0 }}</p>
          </div>
          <div class="p-3 bg-blue-100 rounded-full">
            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
            </svg>
          </div>
        </div>
      </AndroidCard>
      <AndroidCard class="p-4">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs text-gray-500 mb-1">Stok Rendah</p>
            <p class="text-2xl font-bold text-yellow-600">{{ statistics.stock?.low_stock || 0 }}</p>
          </div>
          <div class="p-3 bg-yellow-100 rounded-full">
            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
          </div>
        </div>
      </AndroidCard>
      <AndroidCard class="p-4">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs text-gray-500 mb-1">Habis Stok</p>
            <p class="text-2xl font-bold text-red-600">{{ statistics.stock?.out_of_stock || 0 }}</p>
          </div>
          <div class="p-3 bg-red-100 rounded-full">
            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </div>
        </div>
      </AndroidCard>
    </div>

    <!-- Low Stock Alert -->
    <div v-if="statistics.stock?.low_stock_items && statistics.stock.low_stock_items.length > 0" class="mb-6">
      <h3 class="font-semibold text-gray-900 mb-3">⚠️ Bahan Baku Stok Rendah</h3>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
        <AndroidCard
          v-for="item in statistics.stock.low_stock_items"
          :key="item.id"
          class="p-3 border-l-4 border-l-yellow-500"
        >
          <div class="flex items-center justify-between">
            <div>
              <p class="font-medium text-gray-900">{{ item.name }}</p>
              <p class="text-xs text-gray-500">{{ item.code }}</p>
            </div>
            <div class="text-right">
              <p class="text-sm font-bold text-yellow-600">{{ item.current_stock }} {{ item.unit }}</p>
              <p class="text-xs text-gray-500">Min: {{ item.min_stock }} {{ item.unit }}</p>
            </div>
          </div>
        </AndroidCard>
      </div>
    </div>

    <!-- Break/Loss Summary -->
    <div class="grid grid-cols-3 gap-4 mb-6">
      <AndroidCard class="p-4">
        <p class="text-xs text-gray-500 mb-1">Break/Loss Hari Ini</p>
        <p class="text-2xl font-bold text-gray-900">{{ statistics.break_loss?.today || 0 }}</p>
      </AndroidCard>
      <AndroidCard class="p-4">
        <p class="text-xs text-gray-500 mb-1">Break/Loss Minggu Ini</p>
        <p class="text-2xl font-bold text-orange-600">{{ statistics.break_loss?.this_week || 0 }}</p>
      </AndroidCard>
      <AndroidCard class="p-4">
        <p class="text-xs text-gray-500 mb-1">Total Nilai Kerugian</p>
        <p class="text-2xl font-bold text-red-600">{{ formatCurrency(statistics.break_loss?.total_value || 0) }}</p>
      </AndroidCard>
    </div>

    <!-- Quick Actions -->
    <div class="mb-6">
      <h3 class="font-semibold text-gray-900 mb-3">Quick Actions</h3>
      <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
        <router-link
          to="/stocks"
          class="p-4 bg-gradient-to-br from-blue-50 to-indigo-50 hover:from-blue-100 hover:to-indigo-100 border border-blue-200 rounded-lg transition-all text-center"
        >
          <div class="p-2 bg-blue-100 rounded-lg mb-2 inline-block">
            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
            </svg>
          </div>
          <p class="text-sm font-semibold text-gray-900">Kelola Stok</p>
        </router-link>
        <router-link
          to="/daily-cooking"
          class="p-4 bg-gradient-to-br from-green-50 to-emerald-50 hover:from-green-100 hover:to-emerald-100 border border-green-200 rounded-lg transition-all text-center"
        >
          <div class="p-2 bg-green-100 rounded-lg mb-2 inline-block">
            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
            </svg>
          </div>
          <p class="text-sm font-semibold text-gray-900">Record Masak</p>
        </router-link>
        <router-link
          to="/break-loss"
          class="p-4 bg-gradient-to-br from-red-50 to-rose-50 hover:from-red-100 hover:to-rose-100 border border-red-200 rounded-lg transition-all text-center"
        >
          <div class="p-2 bg-red-100 rounded-lg mb-2 inline-block">
            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </div>
          <p class="text-sm font-semibold text-gray-900">Break/Loss</p>
        </router-link>
        <router-link
          to="/purchases"
          class="p-4 bg-gradient-to-br from-purple-50 to-violet-50 hover:from-purple-100 hover:to-violet-100 border border-purple-200 rounded-lg transition-all text-center"
        >
          <div class="p-2 bg-purple-100 rounded-lg mb-2 inline-block">
            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
          </div>
          <p class="text-sm font-semibold text-gray-900">Penerimaan</p>
        </router-link>
      </div>
    </div>

    <!-- Recent Stock Movements -->
    <div class="mb-6">
      <h3 class="font-semibold text-gray-900 mb-3">Pergerakan Stok Terbaru</h3>
      <div v-if="statistics.recent_movements && statistics.recent_movements.length > 0" class="space-y-2">
        <AndroidCard
          v-for="movement in statistics.recent_movements"
          :key="movement.id"
          class="p-3"
        >
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm font-medium text-gray-900">{{ movement.raw_material?.name }}</p>
              <p class="text-xs text-gray-500">{{ movement.source }} • {{ formatDate(movement.created_at) }}</p>
            </div>
            <div class="text-right">
              <p class="text-sm font-bold" :class="movement.type === 'in' ? 'text-green-600' : 'text-red-600'">
                {{ movement.type === 'in' ? '+' : '-' }}{{ movement.quantity }} {{ movement.unit }}
              </p>
            </div>
          </div>
        </AndroidCard>
      </div>
      <div v-else class="text-center py-8 text-gray-500 text-sm">
        Tidak ada pergerakan stok terbaru
      </div>
    </div>

    <!-- Recent Purchases (for receiving) -->
    <div class="mb-6">
      <h3 class="font-semibold text-gray-900 mb-3">Pembelian Terbaru (Untuk Diterima)</h3>
      <div v-if="statistics.recent_purchases && statistics.recent_purchases.length > 0" class="space-y-2">
        <AndroidCard
          v-for="purchase in statistics.recent_purchases"
          :key="purchase.id"
          class="p-3"
        >
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm font-medium text-gray-900">{{ purchase.purchase_number }}</p>
              <p class="text-xs text-gray-500">{{ purchase.supplier?.name }} • {{ formatDate(purchase.purchase_date) }}</p>
            </div>
            <div class="text-right">
              <p class="text-sm font-bold">{{ formatCurrency(purchase.total_amount) }}</p>
              <span class="text-xs px-2 py-1 rounded-full" :class="getStatusClass(purchase.status)">
                {{ purchase.status }}
              </span>
            </div>
          </div>
        </AndroidCard>
      </div>
      <div v-else class="text-center py-8 text-gray-500 text-sm">
        Tidak ada pembelian terbaru
      </div>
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
const loading = ref(false);
const period = ref('week');

const loadStatistics = async () => {
  loading.value = true;
  try {
    const response = await axios.get(`/petugas-dapur/statistics?period=${period.value}`);
    const data = response.data?.data || response.data || {};
    
    // Ensure all expected properties exist with defaults
    statistics.value = {
      today_cooking: data.today_cooking || { total_records: 0, total_portions: 0, planned_portions: 0 },
      stock: data.stock || { total_materials: 0, low_stock: 0, out_of_stock: 0, low_stock_items: [] },
      recent_movements: Array.isArray(data.recent_movements) ? data.recent_movements : [],
      break_loss: data.break_loss || { today: 0, this_week: 0, total_value: 0 },
      recent_purchases: Array.isArray(data.recent_purchases) ? data.recent_purchases : [],
      period: data.period || { type: period.value, start: '', end: '' }
    };
  } catch (error) {
    console.error('Error loading dashboard:', error);
    toast.error('Error', 'Gagal memuat data dashboard');
    // Set empty defaults on error
    statistics.value = {
      today_cooking: { total_records: 0, total_portions: 0, planned_portions: 0 },
      stock: { total_materials: 0, low_stock: 0, out_of_stock: 0, low_stock_items: [] },
      recent_movements: [],
      break_loss: { today: 0, this_week: 0, total_value: 0 },
      recent_purchases: [],
      period: { type: period.value, start: '', end: '' }
    };
  } finally {
    loading.value = false;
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
      year: 'numeric',
      hour: '2-digit',
      minute: '2-digit'
    });
  } catch (e) {
    return date;
  }
};

const getStatusClass = (status) => {
  const classes = {
    'pending': 'bg-yellow-100 text-yellow-700',
    'completed': 'bg-green-100 text-green-700',
    'received': 'bg-blue-100 text-blue-700',
    'cancelled': 'bg-red-100 text-red-700',
  };
  return classes[status?.toLowerCase()] || 'bg-gray-100 text-gray-700';
};

onMounted(() => {
  loadStatistics();
});
</script>
