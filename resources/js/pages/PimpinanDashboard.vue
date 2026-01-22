<template>
  <div class="p-4 space-y-6">
    <!-- Welcome Header -->
    <div class="mb-6">
      <h1 class="text-2xl font-bold text-gray-900">
        Dashboard Pimpinan SPPG
      </h1>
      <p class="text-sm text-gray-600 mt-1">
        Selamat datang, {{ currentUser?.name }}! Monitor dan evaluasi performa sistem dari sini.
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
            <p class="text-xs text-gray-500 mb-1">Pending Approvals</p>
            <p class="text-2xl font-bold text-yellow-600">{{ stats.pendingApprovals }}</p>
          </div>
          <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center">
            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          </div>
        </div>
      </AndroidCard>

      <AndroidCard class="p-4">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs text-gray-500 mb-1">Invoice Overdue</p>
            <p class="text-2xl font-bold text-red-600">{{ stats.overdueInvoices }}</p>
          </div>
          <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center">
            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
          </div>
        </div>
      </AndroidCard>

      <AndroidCard class="p-4">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs text-gray-500 mb-1">Total Users</p>
            <p class="text-2xl font-bold text-blue-600">{{ stats.totalUsers }}</p>
          </div>
          <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
          </div>
        </div>
      </AndroidCard>
    </div>

    <!-- Quick Actions (Read-only + Approval) -->
    <div>
      <h2 class="text-lg font-semibold text-gray-900 mb-4">Akses Cepat</h2>
      <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
        <AndroidCard clickable class="p-4 text-center" @click="handleNavigation('approvals')">
          <div class="w-12 h-12 bg-amber-100 rounded-full flex items-center justify-center mx-auto mb-2 relative">
            <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span v-if="stats.pendingApprovals > 0" class="absolute -top-1 -right-1 w-5 h-5 bg-red-500 text-white text-xs rounded-full flex items-center justify-center">
              {{ stats.pendingApprovals > 9 ? '9+' : stats.pendingApprovals }}
            </span>
          </div>
          <p class="text-sm font-medium text-gray-900">Approval</p>
          <p class="text-xs text-gray-500">{{ stats.pendingApprovals }} pending</p>
        </AndroidCard>

        <AndroidCard clickable class="p-4 text-center" @click="handleNavigation('reports')">
          <div class="w-12 h-12 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-2">
            <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
          </div>
          <p class="text-sm font-medium text-gray-900">Laporan</p>
          <p class="text-xs text-gray-500">Cash flow & analisis</p>
        </AndroidCard>

        <AndroidCard clickable class="p-4 text-center" @click="handleNavigation('evaluations')">
          <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-2">
            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
            </svg>
          </div>
          <p class="text-sm font-medium text-gray-900">Evaluasi</p>
          <p class="text-xs text-gray-500">Review performa</p>
        </AndroidCard>

        <AndroidCard clickable class="p-4 text-center" @click="handleNavigation('invoices')">
          <div class="w-12 h-12 bg-cyan-100 rounded-full flex items-center justify-center mx-auto mb-2">
            <svg class="w-6 h-6 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
          </div>
          <p class="text-sm font-medium text-gray-900">Invoice</p>
          <p class="text-xs text-gray-500">Monitor invoice</p>
        </AndroidCard>

        <AndroidCard clickable class="p-4 text-center" @click="handleNavigation('daily-balance')">
          <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-2">
            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
            </svg>
          </div>
          <p class="text-sm font-medium text-gray-900">Neraca</p>
          <p class="text-xs text-gray-500">Daily balance</p>
        </AndroidCard>

        <AndroidCard clickable class="p-4 text-center" @click="handleNavigation('stocks')">
          <div class="w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-2">
            <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
            </svg>
          </div>
          <p class="text-sm font-medium text-gray-900">Stok</p>
          <p class="text-xs text-gray-500">Monitor stok</p>
        </AndroidCard>
      </div>
    </div>

    <!-- Recent Activities & Alerts -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <!-- Recent Activities -->
      <div>
        <h2 class="text-lg font-semibold text-gray-900 mb-3">Aktivitas Terkini</h2>
        <AndroidCard class="p-4">
          <div v-if="loading" class="text-center py-4">
            <div class="inline-block animate-spin rounded-full h-6 w-6 border-b-2 border-blue-600"></div>
          </div>
          <div v-else-if="recentActivities.length === 0" class="text-center py-4 text-gray-500 text-sm">
            Tidak ada aktivitas
          </div>
          <div v-else class="space-y-3">
            <div 
              v-for="activity in recentActivities" 
              :key="activity.id" 
              class="flex items-center space-x-3 pb-3 border-b border-gray-100 last:border-0"
            >
              <div :class="['w-10 h-10 rounded-full flex items-center justify-center', activity.iconBg || 'bg-gray-100']">
                <component 
                  v-if="activity.icon" 
                  :is="activity.icon" 
                  :class="['w-5 h-5', activity.iconColor || 'text-gray-600']" 
                />
              </div>
              <div class="flex-1 min-w-0">
                <p class="text-sm font-medium text-gray-900 truncate">{{ activity.title || 'Aktivitas' }}</p>
                <p class="text-xs text-gray-500">{{ activity.time || 'Baru saja' }}</p>
              </div>
            </div>
          </div>
        </AndroidCard>
      </div>

      <!-- Alerts & Warnings -->
      <div>
        <h2 class="text-lg font-semibold text-gray-900 mb-3">Alert & Peringatan</h2>
        <AndroidCard class="p-4">
          <div v-if="loading" class="text-center py-4">
            <div class="inline-block animate-spin rounded-full h-6 w-6 border-b-2 border-blue-600"></div>
          </div>
          <div v-else-if="alerts.length === 0" class="text-center py-4 text-gray-500 text-sm">
            Tidak ada alert
          </div>
          <div v-else class="space-y-2">
            <div
              v-for="alert in alerts"
              :key="alert.id"
              :class="[
                'p-3 rounded-lg border-l-4',
                alert.severity === 'critical' ? 'bg-red-50 border-red-500' :
                alert.severity === 'high' ? 'bg-orange-50 border-orange-500' :
                alert.severity === 'medium' ? 'bg-yellow-50 border-yellow-500' :
                'bg-blue-50 border-blue-500'
              ]"
            >
              <p class="text-sm font-medium" :class="alert.severity === 'critical' ? 'text-red-900' : alert.severity === 'high' ? 'text-orange-900' : 'text-gray-900'">
                {{ alert.title }}
              </p>
              <p class="text-xs mt-1" :class="alert.severity === 'critical' ? 'text-red-700' : alert.severity === 'high' ? 'text-orange-700' : 'text-gray-600'">
                {{ alert.message }}
              </p>
            </div>
          </div>
        </AndroidCard>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed, h, markRaw } from 'vue';
import { useRouter } from 'vue-router';
import axios from 'axios';
import AndroidCard from '../components/AndroidCard.vue';

const router = useRouter();
const currentUser = ref(null);
const stats = ref({
  balance: 0,
  pendingApprovals: 0,
  overdueInvoices: 0,
  totalUsers: 0
});
const recentActivities = ref([]);
const alerts = ref([]);
const loading = ref(false);

const formatCurrency = (amount) => {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0
  }).format(amount);
};

const loadDashboardData = async () => {
  loading.value = true;
  try {
    const [
      balanceRes,
      approvalsRes,
      invoicesRes,
      usersRes
    ] = await Promise.all([
      axios.get('/daily-balance/realtime').catch(() => ({ data: { closing_balance: 0 } })),
      axios.get('/approvals?status=pending').catch(() => ({ data: { data: [] } })),
      axios.get('/invoices?status=overdue').catch(() => ({ data: { data: [] } })),
      axios.get('/users').catch(() => ({ data: { data: [] } }))
    ]);

    stats.value.balance = balanceRes.data.closing_balance || 0;
    stats.value.pendingApprovals = approvalsRes.data.data?.length || 0;
    stats.value.overdueInvoices = invoicesRes.data.data?.length || 0;
    stats.value.totalUsers = usersRes.data.data?.length || usersRes.data.length || 0;

    await loadRecentActivities();
    await loadAlerts();
  } catch (error) {
    console.error('Error loading dashboard:', error);
  } finally {
    loading.value = false;
  }
};

const loadRecentActivities = async () => {
  try {
    const [purchasesRes, invoicesRes, approvalsRes] = await Promise.all([
      axios.get('/purchases?limit=3').catch(() => ({ data: { data: [] } })),
      axios.get('/invoices?limit=2').catch(() => ({ data: { data: [] } })),
      axios.get('/approvals?status=pending&limit=2').catch(() => ({ data: [] }))
    ]);

    const purchases = Array.isArray(purchasesRes.data?.data) ? purchasesRes.data.data : [];
    const invoices = Array.isArray(invoicesRes.data?.data) ? invoicesRes.data.data : [];
    const approvals = Array.isArray(approvalsRes.data?.data) 
      ? approvalsRes.data.data 
      : (Array.isArray(approvalsRes.data) ? approvalsRes.data : []);

    const activities = [
      ...purchases
        .filter(p => p && p.id)
        .map((p) => ({
          id: `purchase-${p.id}`,
          title: `Pembelian baru: ${p.purchase_number || 'N/A'}`,
          time: formatTimeAgo(p.created_at),
          icon: createIcon('M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'),
          iconBg: 'bg-green-100',
          iconColor: 'text-green-600'
        })),
      ...invoices
        .filter(i => i && i.id)
        .map((i) => ({
          id: `invoice-${i.id}`,
          title: `Invoice: ${i.invoice_number || 'N/A'}`,
          time: formatTimeAgo(i.created_at),
          icon: createIcon('M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'),
          iconBg: 'bg-blue-100',
          iconColor: 'text-blue-600'
        })),
      ...approvals
        .filter(a => a && a.id)
        .map((a) => ({
          id: `approval-${a.id}`,
          title: `Approval pending: ${a.type || 'Unknown'}`,
          time: formatTimeAgo(a.requested_at || a.created_at),
          icon: createIcon('M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'),
          iconBg: 'bg-yellow-100',
          iconColor: 'text-yellow-600'
        }))
    ];

    recentActivities.value = activities.slice(0, 5);
  } catch (error) {
    console.error('Error loading activities:', error);
  }
};

const loadAlerts = async () => {
  try {
    const [overdueInvoices, lowStockItems] = await Promise.all([
      axios.get('/invoices?status=overdue').catch(() => ({ data: { data: [] } })),
      axios.get('/stocks').catch(() => ({ data: [] }))
    ]);

    const alertsList = [];

    const overdue = Array.isArray(overdueInvoices.data?.data) ? overdueInvoices.data.data : [];
    if (overdue.length > 0) {
      alertsList.push({
        id: 'overdue-invoices',
        title: `${overdue.length} Invoice Jatuh Tempo`,
        message: 'Perlu segera ditindaklanjuti',
        severity: 'critical'
      });
    }

    const stocks = Array.isArray(lowStockItems.data) ? lowStockItems.data : [];
    const lowStocks = stocks.filter(s => s && s.current_stock !== undefined && s.min_stock !== undefined && s.current_stock <= s.min_stock);
    if (lowStocks.length > 0) {
      alertsList.push({
        id: 'low-stock',
        title: `${lowStocks.length} Bahan Baku Stok Rendah`,
        message: 'Perlu segera dilakukan pembelian',
        severity: lowStocks.length > 5 ? 'high' : 'medium'
      });
    }

    if (stats.value.pendingApprovals > 5) {
      alertsList.push({
        id: 'pending-approvals',
        title: `${stats.value.pendingApprovals} Approval Menunggu`,
        message: 'Perlu segera ditinjau dan disetujui',
        severity: 'high'
      });
    }

    alerts.value = alertsList.slice(0, 5);
  } catch (error) {
    console.error('Error loading alerts:', error);
  }
};

const formatTimeAgo = (date) => {
  if (!date) return 'Baru saja';
  const now = new Date();
  const past = new Date(date);
  const diff = now - past;
  const minutes = Math.floor(diff / 60000);
  const hours = Math.floor(minutes / 60);
  const days = Math.floor(hours / 24);

  if (minutes < 1) return 'Baru saja';
  if (minutes < 60) return `${minutes} menit yang lalu`;
  if (hours < 24) return `${hours} jam yang lalu`;
  if (days < 7) return `${days} hari yang lalu`;
  return new Date(date).toLocaleDateString('id-ID');
};

const createIcon = (d) => markRaw({
  setup: () => () => h('svg', {
    fill: 'none',
    stroke: 'currentColor',
    viewBox: '0 0 24 24',
    class: 'w-5 h-5'
  }, [
    h('path', {
      'stroke-linecap': 'round',
      'stroke-linejoin': 'round',
      'stroke-width': '2',
      d
    })
  ])
});

const loadUser = async () => {
  try {
    const response = await axios.get('/auth/user');
    currentUser.value = response.data.user;
  } catch (error) {
    console.error('Error loading user:', error);
  }
};

const handleNavigation = (routeName) => {
  try {
    router.push({ name: routeName }).catch((err) => {
      if (err.name !== 'NavigationDuplicated') {
        console.error(`Navigation error for route "${routeName}":`, err);
      }
    });
  } catch (error) {
    console.error(`Route "${routeName}" not found:`, error);
  }
};

onMounted(async () => {
  await loadUser();
  await loadDashboardData();
});
</script>
