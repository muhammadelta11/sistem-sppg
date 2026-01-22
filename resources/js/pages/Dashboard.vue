<template>
  <div class="p-4 space-y-4">
    <!-- Welcome Message -->
    <div v-if="currentUser" class="mb-4">
      <h1 class="text-2xl font-bold text-gray-900">
        Selamat Datang, {{ currentUser.name }}!
      </h1>
      <p class="text-sm text-gray-600 mt-1">
        {{ getRoleWelcomeMessage(userRole) }}
      </p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-2 gap-3">
      <!-- Admin, Mitra, SPPI: Show balance -->
      <AndroidCard v-if="userRole !== 'supplier'" class="p-4">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs text-gray-500 mb-1">Saldo Hari Ini</p>
            <p class="text-xl font-bold text-gray-900">{{ formatCurrency(balance.closing_balance) }}</p>
          </div>
          <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          </div>
        </div>
      </AndroidCard>

      <!-- Supplier: Show PO received -->
      <AndroidCard v-if="userRole === 'supplier'" class="p-4">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs text-gray-500 mb-1">PO Diterima</p>
            <p class="text-xl font-bold text-gray-900">{{ pendingInvoices }}</p>
          </div>
          <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
          </div>
        </div>
      </AndroidCard>

      <!-- Admin, Mitra, SPPI: Show pending invoices -->
      <AndroidCard v-if="userRole !== 'supplier'" class="p-4">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs text-gray-500 mb-1">Pending Invoice</p>
            <p class="text-xl font-bold text-gray-900">{{ pendingInvoices }}</p>
          </div>
          <div class="w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center">
            <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
          </div>
        </div>
      </AndroidCard>

      <!-- Supplier: Show price queries -->
      <AndroidCard v-if="userRole === 'supplier'" class="p-4">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs text-gray-500 mb-1">Price Queries</p>
            <p class="text-xl font-bold text-gray-900">-</p>
          </div>
          <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
            </svg>
          </div>
        </div>
      </AndroidCard>

      <!-- Admin, Mitra, SPPI: Show shopping list -->
      <AndroidCard v-if="userRole !== 'supplier'" class="p-4">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs text-gray-500 mb-1">Shopping List</p>
            <p class="text-xl font-bold text-gray-900">{{ shoppingListCount }}</p>
          </div>
          <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
          </div>
        </div>
      </AndroidCard>

      <!-- Admin, Mitra, SPPI: Show low stock -->
      <AndroidCard v-if="userRole !== 'supplier'" class="p-4">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs text-gray-500 mb-1">Stok Rendah</p>
            <p class="text-xl font-bold text-gray-900">{{ lowStockCount }}</p>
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
      <h2 class="text-lg font-semibold text-gray-900 mb-3">Aksi Cepat</h2>
      <div class="grid grid-cols-2 gap-3">
        <AndroidCard clickable class="p-4" @click="$router.push({ name: 'shopping-lists' })">
          <div class="flex items-center space-x-3">
            <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
              <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
              </svg>
            </div>
            <div>
              <p class="font-medium text-gray-900">Daftar Belanja</p>
              <p class="text-xs text-gray-500">Lihat kebutuhan belanja</p>
            </div>
          </div>
        </AndroidCard>

        <AndroidCard clickable class="p-4" @click="$router.push({ name: 'purchases' })">
          <div class="flex items-center space-x-3">
            <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
              <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
              </svg>
            </div>
            <div>
              <p class="font-medium text-gray-900">Tambah Pembelian</p>
              <p class="text-xs text-gray-500">Input nota belanja</p>
            </div>
          </div>
        </AndroidCard>

        <AndroidCard clickable class="p-4" @click="$router.push({ name: 'daily-balance' })">
          <div class="flex items-center space-x-3">
            <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
              <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
              </svg>
            </div>
            <div>
              <p class="font-medium text-gray-900">Neraca Keuangan</p>
              <p class="text-xs text-gray-500">Lihat laporan keuangan</p>
            </div>
          </div>
        </AndroidCard>

        <AndroidCard clickable class="p-4" @click="$router.push({ name: 'evaluations' })">
          <div class="flex items-center space-x-3">
            <div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center">
              <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
              </svg>
            </div>
            <div>
              <p class="font-medium text-gray-900">Evaluasi</p>
              <p class="text-xs text-gray-500">Analisis performa</p>
            </div>
          </div>
        </AndroidCard>
      </div>
    </div>

    <!-- Recent Activity -->
    <div>
      <h2 class="text-lg font-semibold text-gray-900 mb-3">Aktivitas Terkini</h2>
      <AndroidCard class="p-4">
        <div class="space-y-3">
          <div v-for="activity in recentActivities" :key="activity.id" class="flex items-center space-x-3">
            <div :class="['w-10 h-10 rounded-full flex items-center justify-center', activity.iconBg]">
              <component :is="activity.icon" :class="['w-5 h-5', activity.iconColor]" />
            </div>
            <div class="flex-1">
              <p class="text-sm font-medium text-gray-900">{{ activity.title }}</p>
              <p class="text-xs text-gray-500">{{ activity.time }}</p>
            </div>
          </div>
        </div>
      </AndroidCard>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import { useRouter } from 'vue-router';
import AndroidCard from '../components/AndroidCard.vue';
import axios from 'axios';

const router = useRouter();

const balance = ref({
  closing_balance: 0,
  income: 0,
  expense: 0
});
const pendingInvoices = ref(0);
const shoppingListCount = ref(0);
const lowStockCount = ref(0);
const recentActivities = ref([]);
const currentUser = ref(null);
const userRole = computed(() => currentUser.value?.role?.slug || '');

const formatCurrency = (amount) => {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0
  }).format(amount);
};

const getRoleWelcomeMessage = (role) => {
  const messages = {
    'admin': 'Anda memiliki akses penuh ke semua fitur sistem',
    'admin-sppg': 'Anda memiliki akses penuh ke semua fitur sistem',
    'mitra': 'Kelola pembelian, invoice, dan monitor stok',
    'sppi': 'Input cooking records, break/loss, dan generate billing',
    'supplier': 'Lihat PO dan update harga & stok'
  };
  return messages[role] || 'Selamat bekerja!';
};

const loadUser = async () => {
  try {
    const response = await axios.get('/auth/user');
    currentUser.value = response.data.user;
  } catch (error) {
    // Ignore 401
  }
};

const loadDashboardData = async () => {
  try {
    // Load based on role
    if (userRole.value === 'supplier') {
      // Supplier dashboard - limited data
      const [invoicesRes] = await Promise.all([
        axios.get('/invoices?status=sent')
      ]);
      pendingInvoices.value = invoicesRes.data.total || 0;
    } else {
      // Admin, Mitra, SPPI - full data
      const [balanceRes, invoicesRes, shoppingRes, stocksRes] = await Promise.all([
        axios.get('/daily-balance/realtime'),
        axios.get('/invoices?status=sent'),
        axios.get('/shopping-lists'),
        axios.get('/stocks')
      ]);

      balance.value = balanceRes.data;
      pendingInvoices.value = invoicesRes.data.total || 0;
      shoppingListCount.value = shoppingRes.data.items?.length || 0;
      
      // Count low stock
      const stocks = stocksRes.data || [];
      lowStockCount.value = stocks.filter(s => s.current_stock <= s.min_stock).length;
    }

    // Load recent activities based on role
    await loadRecentActivities();
  } catch (error) {
    console.error('Error loading dashboard:', error);
  }
};

const loadRecentActivities = async () => {
  try {
    if (userRole.value === 'supplier') {
      // Supplier: Show PO received
      recentActivities.value = [
        {
          id: 1,
          title: 'PO baru diterima',
          time: '1 jam yang lalu',
          icon: 'DocumentIcon',
          iconBg: 'bg-blue-100',
          iconColor: 'text-blue-600'
        }
      ];
    } else if (userRole.value === 'sppi') {
      // SPPI: Show cooking records and billings
      const [cookingRes] = await Promise.all([
        axios.get('/daily-cooking?limit=5')
      ]);
      
      recentActivities.value = (cookingRes.data.data || []).slice(0, 5).map((record, idx) => ({
        id: record.id,
        title: `Masak: ${record.menuItem?.dish_name || 'N/A'}`,
        time: `${idx + 1} hari yang lalu`,
        icon: 'FireIcon',
        iconBg: 'bg-orange-100',
        iconColor: 'text-orange-600'
      }));
    } else {
      // Admin & Mitra: Show purchases and invoices
      const [purchasesRes, invoicesRes] = await Promise.all([
        axios.get('/purchases?limit=3'),
        axios.get('/invoices?status=sent&limit=2')
      ]);
      
      recentActivities.value = [
        ...(purchasesRes.data.data || []).slice(0, 3).map((purchase, idx) => ({
          id: purchase.id,
          title: `Pembelian: ${purchase.purchase_number}`,
          time: `${idx + 1} hari yang lalu`,
          icon: 'ReceiptIcon',
          iconBg: 'bg-green-100',
          iconColor: 'text-green-600'
        })),
        ...(invoicesRes.data.data || []).slice(0, 2).map((invoice, idx) => ({
          id: invoice.id,
          title: `Invoice: ${invoice.invoice_number}`,
          time: `${idx + 1} hari yang lalu`,
          icon: 'DocumentIcon',
          iconBg: 'bg-blue-100',
          iconColor: 'text-blue-600'
        }))
      ].slice(0, 5);
    }
  } catch (error) {
    console.error('Error loading activities:', error);
  }
};

onMounted(async () => {
  await loadUser();
  
  // Redirect based on role
  const role = userRole.value;
  if (role === 'admin' || role === 'admin-sppg') {
    router.push({ name: 'admin-dashboard' });
    return;
  }
  
  if (role === 'mitra') {
    router.push({ name: 'mitra-dashboard' });
    return;
  }
  
  if (role === 'sppi') {
    router.push({ name: 'sppi-dashboard' });
    return;
  }
  
  if (role === 'supplier') {
    router.push({ name: 'supplier-dashboard' });
    return;
  }
  
  if (role === 'ahli-gizi') {
    router.push({ name: 'nutritionist-dashboard' });
    return;
  }
  
  await loadDashboardData();
});
</script>
