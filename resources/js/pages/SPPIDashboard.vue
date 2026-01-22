<template>
  <div class="p-4 space-y-6">
    <!-- Welcome Header -->
    <div class="mb-6">
      <h1 class="text-2xl font-bold text-gray-900">
        Dashboard Staff SPPG
      </h1>
      <p class="text-sm text-gray-600 mt-1">
        Selamat datang, {{ currentUser?.name }}! Kelola operasional dapur, input cooking records, dan generate billing dari sini.
      </p>
    </div>

    <!-- Stats Overview -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
      <AndroidCard class="p-4">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs text-gray-500 mb-1">Saldo Hari Ini</p>
            <p class="text-xl font-bold text-gray-900">{{ formatCurrency(stats.balance) }}</p>
          </div>
          <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          </div>
        </div>
      </AndroidCard>

      <AndroidCard class="p-4">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs text-gray-500 mb-1">Pending Invoice</p>
            <p class="text-2xl font-bold text-orange-600">{{ stats.pendingInvoices }}</p>
          </div>
          <div class="w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center">
            <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
          </div>
        </div>
      </AndroidCard>

      <AndroidCard class="p-4">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs text-gray-500 mb-1">Cooking Records</p>
            <p class="text-2xl font-bold text-blue-600">{{ stats.cookingRecordsToday }}</p>
          </div>
          <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
            </svg>
          </div>
        </div>
      </AndroidCard>

      <AndroidCard class="p-4">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs text-gray-500 mb-1">Stok Rendah</p>
            <p class="text-2xl font-bold text-red-600">{{ stats.lowStockCount }}</p>
          </div>
          <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center">
            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
          </div>
        </div>
      </AndroidCard>
    </div>

    <!-- Quick Actions -->
    <div>
      <h2 class="text-lg font-semibold text-gray-900 mb-3">Akses Cepat</h2>
      <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
        <!-- Daily Cooking -->
        <AndroidCard 
          clickable 
          class="p-4 text-center"
          @click="$router.push({ name: 'evaluations' })"
        >
          <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-2">
            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
            </svg>
          </div>
          <p class="text-sm font-medium text-gray-900">Cooking Records</p>
          <p class="text-xs text-gray-500 mt-1">Input hasil masak</p>
        </AndroidCard>

        <!-- Break/Loss Records -->
        <AndroidCard 
          clickable 
          class="p-4 text-center"
          @click="$router.push({ name: 'evaluations' })"
        >
          <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-2">
            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
            </svg>
          </div>
          <p class="text-sm font-medium text-gray-900">Break/Loss</p>
          <p class="text-xs text-gray-500 mt-1">Input break & loss</p>
        </AndroidCard>

        <!-- Shopping List -->
        <AndroidCard 
          clickable 
          class="p-4 text-center"
          @click="$router.push({ name: 'shopping-lists' })"
        >
          <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-2">
            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
            </svg>
          </div>
          <p class="text-sm font-medium text-gray-900">Daftar Belanja</p>
          <p class="text-xs text-gray-500 mt-1">Lihat kebutuhan belanja</p>
        </AndroidCard>

        <!-- Purchases -->
        <AndroidCard 
          clickable 
          class="p-4 text-center"
          @click="$router.push({ name: 'purchases' })"
        >
          <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-2">
            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
            </svg>
          </div>
          <p class="text-sm font-medium text-gray-900">Pembelian</p>
          <p class="text-xs text-gray-500 mt-1">Input pembelian baru</p>
        </AndroidCard>

        <!-- Invoices -->
        <AndroidCard 
          clickable 
          class="p-4 text-center"
          @click="$router.push({ name: 'invoices' })"
        >
          <div class="w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-2">
            <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
          </div>
          <p class="text-sm font-medium text-gray-900">Invoice</p>
          <p class="text-xs text-gray-500 mt-1">Lihat & kelola invoice</p>
        </AndroidCard>

        <!-- Billings -->
        <AndroidCard 
          clickable 
          class="p-4 text-center"
          @click="$router.push({ name: 'reports' })"
        >
          <div class="w-12 h-12 bg-indigo-100 rounded-full flex items-center justify-center mx-auto mb-2">
            <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
          </div>
          <p class="text-sm font-medium text-gray-900">Billings</p>
          <p class="text-xs text-gray-500 mt-1">Generate billing instansi</p>
        </AndroidCard>

        <!-- Stocks -->
        <AndroidCard 
          clickable 
          class="p-4 text-center"
          @click="$router.push({ name: 'stocks' })"
        >
          <div class="w-12 h-12 bg-teal-100 rounded-full flex items-center justify-center mx-auto mb-2">
            <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
            </svg>
          </div>
          <p class="text-sm font-medium text-gray-900">Stok</p>
          <p class="text-xs text-gray-500 mt-1">Monitor stok bahan</p>
        </AndroidCard>

        <!-- Daily Balance -->
        <AndroidCard 
          clickable 
          class="p-4 text-center"
          @click="$router.push({ name: 'daily-balance' })"
        >
          <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-2">
            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
            </svg>
          </div>
          <p class="text-sm font-medium text-gray-900">Neraca</p>
          <p class="text-xs text-gray-500 mt-1">Lihat neraca keuangan</p>
        </AndroidCard>

        <!-- Evaluations -->
        <AndroidCard 
          clickable 
          class="p-4 text-center"
          @click="$router.push({ name: 'evaluations' })"
        >
          <div class="w-12 h-12 bg-pink-100 rounded-full flex items-center justify-center mx-auto mb-2">
            <svg class="w-6 h-6 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
            </svg>
          </div>
          <p class="text-sm font-medium text-gray-900">Evaluasi</p>
          <p class="text-xs text-gray-500 mt-1">Lihat evaluasi performa</p>
        </AndroidCard>
      </div>
    </div>

    <!-- Recent Activities -->
    <div>
      <h2 class="text-lg font-semibold text-gray-900 mb-3">Aktivitas Terkini</h2>
      <div v-if="loading" class="text-center py-8">
        <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
      </div>
      <div v-else-if="recentActivities.length === 0" class="text-center py-8 text-gray-500">
        Belum ada aktivitas
      </div>
      <div v-else class="space-y-2">
        <AndroidCard
          v-for="activity in recentActivities"
          :key="activity.id"
          class="p-3"
        >
          <div class="flex items-start gap-3">
            <div :class="['w-10 h-10 rounded-full flex items-center justify-center', activity.iconBg]">
              <svg class="w-5 h-5" :class="activity.iconColor" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="getIconPath(activity.icon)" />
              </svg>
            </div>
            <div class="flex-1">
              <p class="text-sm font-medium text-gray-900">{{ activity.title }}</p>
              <p class="text-xs text-gray-500 mt-1">{{ activity.time }}</p>
            </div>
          </div>
        </AndroidCard>
      </div>
    </div>

    <!-- Alerts & Warnings -->
    <div v-if="alerts.length > 0">
      <h2 class="text-lg font-semibold text-gray-900 mb-3">Peringatan</h2>
      <div class="space-y-2">
        <AndroidCard
          v-for="alert in alerts"
          :key="alert.id"
          class="p-3 border-l-4"
          :class="{
            'border-red-500 bg-red-50': alert.severity === 'high',
            'border-orange-500 bg-orange-50': alert.severity === 'medium',
            'border-yellow-500 bg-yellow-50': alert.severity === 'low'
          }"
        >
          <div class="flex items-start gap-3">
            <svg class="w-5 h-5 mt-0.5" :class="{
              'text-red-600': alert.severity === 'high',
              'text-orange-600': alert.severity === 'medium',
              'text-yellow-600': alert.severity === 'low'
            }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
            <div class="flex-1">
              <p class="text-sm font-medium text-gray-900">{{ alert.title }}</p>
              <p class="text-xs text-gray-600 mt-1">{{ alert.message }}</p>
            </div>
          </div>
        </AndroidCard>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import axios from 'axios';
import AndroidCard from '../components/AndroidCard.vue';

const router = useRouter();

const currentUser = ref(null);
const loading = ref(false);
const stats = ref({
  balance: 0,
  pendingInvoices: 0,
  cookingRecordsToday: 0,
  lowStockCount: 0
});

const recentActivities = ref([]);
const alerts = ref([]);

const formatCurrency = (amount) => {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0
  }).format(amount);
};

const getIconPath = (iconName) => {
  const icons = {
    'ReceiptIcon': 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
    'DocumentIcon': 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
    'ShoppingIcon': 'M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z',
    'CookingIcon': 'M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4'
  };
  return icons[iconName] || icons['DocumentIcon'];
};

const loadUser = async () => {
  try {
    const response = await axios.get('/auth/user');
    currentUser.value = response.data.user;
  } catch (error) {
    console.error('Error loading user:', error);
  }
};

const loadDashboardData = async () => {
  loading.value = true;
  try {
    const today = new Date().toISOString().split('T')[0];
    const [balanceRes, invoicesRes, stocksRes] = await Promise.all([
      axios.get('/daily-balance/realtime').catch(() => ({ data: { closing_balance: 0, income: 0, expense: 0 } })),
      axios.get('/invoices?status=sent').catch(() => ({ data: { total: 0 } })),
      axios.get('/stocks').catch(() => ({ data: [] }))
    ]);
    
    // Try to get cooking records if endpoint exists
    let cookingRes = { data: { data: [] } };
    try {
      cookingRes = await axios.get(`/daily-cooking?date=${today}`).catch(() => ({ data: { data: [] } }));
    } catch (e) {
      // Endpoint might not exist yet
    }

    stats.value.balance = balanceRes.data.closing_balance || 0;
    stats.value.pendingInvoices = invoicesRes.data.total || 0;
    stats.value.cookingRecordsToday = cookingRes.data.data?.length || 0;
    
    // Count low stock
    const stocks = stocksRes.data || [];
    stats.value.lowStockCount = stocks.filter(s => s.current_stock <= s.min_stock).length;

    // Load recent activities
    await loadRecentActivities();
    
    // Load alerts
    await loadAlerts();
  } catch (error) {
    console.error('Error loading dashboard:', error);
  } finally {
    loading.value = false;
  }
};

const loadRecentActivities = async () => {
  try {
    const today = new Date().toISOString().split('T')[0];
    const [purchasesRes, invoicesRes] = await Promise.all([
      axios.get('/purchases?limit=2').catch(() => ({ data: { data: [] } })),
      axios.get('/invoices?status=sent&limit=2').catch(() => ({ data: { data: [] } }))
    ]);
    
    // Try to get cooking records if endpoint exists
    let cookingRes = { data: { data: [] } };
    try {
      cookingRes = await axios.get(`/daily-cooking?date=${today}&limit=2`).catch(() => ({ data: { data: [] } }));
    } catch (e) {
      // Endpoint might not exist yet
    }
    
    recentActivities.value = [
      ...(cookingRes.data.data || []).slice(0, 2).map((record, idx) => ({
        id: `cooking-${record.id}`,
        title: `Cooking Record: ${record.menu_item?.name || 'Menu'}`,
        time: idx === 0 ? 'Hari ini' : '1 hari yang lalu',
        icon: 'CookingIcon',
        iconBg: 'bg-blue-100',
        iconColor: 'text-blue-600'
      })),
      ...(purchasesRes.data.data || []).slice(0, 2).map((purchase, idx) => ({
        id: `purchase-${purchase.id}`,
        title: `Pembelian: ${purchase.purchase_number}`,
        time: `${idx + 1} hari yang lalu`,
        icon: 'ReceiptIcon',
        iconBg: 'bg-green-100',
        iconColor: 'text-green-600'
      })),
      ...(invoicesRes.data.data || []).slice(0, 1).map((invoice) => ({
        id: `invoice-${invoice.id}`,
        title: `Invoice: ${invoice.invoice_number}`,
        time: '2 hari yang lalu',
        icon: 'DocumentIcon',
        iconBg: 'bg-orange-100',
        iconColor: 'text-orange-600'
      }))
    ].slice(0, 5);
  } catch (error) {
    console.error('Error loading activities:', error);
  }
};

const loadAlerts = async () => {
  try {
    const [lowStockItems, invoicesRes] = await Promise.all([
      axios.get('/stocks').catch(() => ({ data: [] })),
      axios.get('/invoices?status=overdue').catch(() => ({ data: { data: [] } }))
    ]);

    const alertsList = [];

    // Low stock alerts
    const lowStocks = (lowStockItems.data || []).filter(s => s.current_stock <= s.min_stock);
    if (lowStocks.length > 0) {
      alertsList.push({
        id: 'low-stock',
        title: `${lowStocks.length} Bahan Baku Stok Rendah`,
        message: `Perlu segera dilakukan pembelian untuk ${lowStocks.length} bahan baku`,
        severity: lowStocks.length > 5 ? 'high' : 'medium'
      });
    }

    // Overdue invoices
    const overdueInvoices = invoicesRes.data.data || [];
    if (overdueInvoices.length > 0) {
      alertsList.push({
        id: 'overdue-invoices',
        title: `${overdueInvoices.length} Invoice Jatuh Tempo`,
        message: `Ada ${overdueInvoices.length} invoice yang sudah jatuh tempo dan perlu segera dibayar`,
        severity: overdueInvoices.length > 3 ? 'high' : 'medium'
      });
    }

    alerts.value = alertsList.slice(0, 5);
  } catch (error) {
    console.error('Error loading alerts:', error);
  }
};

onMounted(async () => {
  await loadUser();
  await loadDashboardData();
});
</script>
