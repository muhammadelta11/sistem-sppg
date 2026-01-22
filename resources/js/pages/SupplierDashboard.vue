<template>
  <div class="p-4 space-y-6">
    <!-- Welcome Header -->
    <div class="mb-6">
      <h1 class="text-2xl font-bold text-gray-900">
        Dashboard Supplier
      </h1>
      <p class="text-sm text-gray-600 mt-1">
        Selamat datang, {{ currentUser?.name }}! Kelola PO, update harga & stok, dan response price queries dari sini.
      </p>
    </div>

    <!-- Stats Overview -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
      <AndroidCard class="p-4">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs text-gray-500 mb-1">PO Diterima</p>
            <p class="text-2xl font-bold text-blue-600">{{ stats.poReceived }}</p>
          </div>
          <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
          </div>
        </div>
      </AndroidCard>

      <AndroidCard class="p-4">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs text-gray-500 mb-1">Price Queries</p>
            <p class="text-2xl font-bold text-orange-600">{{ stats.priceQueries }}</p>
          </div>
          <div class="w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center">
            <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          </div>
        </div>
      </AndroidCard>

      <AndroidCard class="p-4">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs text-gray-500 mb-1">Invoice Terkirim</p>
            <p class="text-2xl font-bold text-green-600">{{ stats.invoicesSent }}</p>
          </div>
          <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
          </div>
        </div>
      </AndroidCard>

      <AndroidCard class="p-4">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs text-gray-500 mb-1">Pending Payment</p>
            <p class="text-2xl font-bold text-yellow-600">{{ stats.pendingPayment }}</p>
          </div>
          <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center">
            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          </div>
        </div>
      </AndroidCard>
    </div>

    <!-- Quick Actions -->
    <div>
      <h2 class="text-lg font-semibold text-gray-900 mb-3">Akses Cepat</h2>
      <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
        <!-- Purchase Orders -->
        <AndroidCard 
          clickable 
          class="p-4 text-center"
          @click="$router.push({ name: 'purchase-orders' })"
        >
          <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-2">
            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
          </div>
          <p class="text-sm font-medium text-gray-900">Purchase Orders</p>
          <p class="text-xs text-gray-500 mt-1">Lihat PO yang diterima</p>
        </AndroidCard>

        <!-- Price Queries -->
        <AndroidCard 
          clickable 
          class="p-4 text-center"
          @click="$router.push({ name: 'supplier-price-queries' })"
        >
          <div class="w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-2">
            <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          </div>
          <p class="text-sm font-medium text-gray-900">Price Queries</p>
          <p class="text-xs text-gray-500 mt-1">Response price queries</p>
        </AndroidCard>

        <!-- Update Prices -->
        <AndroidCard 
          clickable 
          class="p-4 text-center"
          @click="$router.push({ name: 'supplier-price-queries' })"
        >
          <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-2">
            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
            </svg>
          </div>
          <p class="text-sm font-medium text-gray-900">Update Harga</p>
          <p class="text-xs text-gray-500 mt-1">Update harga produk</p>
        </AndroidCard>

        <!-- Update Stock -->
        <AndroidCard 
          clickable 
          class="p-4 text-center"
          @click="$router.push({ name: 'supplier-price-queries' })"
        >
          <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-2">
            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
            </svg>
          </div>
          <p class="text-sm font-medium text-gray-900">Update Stok</p>
          <p class="text-xs text-gray-500 mt-1">Update ketersediaan stok</p>
        </AndroidCard>

        <!-- Invoices -->
        <AndroidCard 
          clickable 
          class="p-4 text-center"
          @click="$router.push({ name: 'invoices' })"
        >
          <div class="w-12 h-12 bg-indigo-100 rounded-full flex items-center justify-center mx-auto mb-2">
            <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
          </div>
          <p class="text-sm font-medium text-gray-900">Invoice</p>
          <p class="text-xs text-gray-500 mt-1">Lihat invoice terkirim</p>
        </AndroidCard>

      </div>
    </div>

    <!-- Recent Purchase Orders -->
    <div>
      <h2 class="text-lg font-semibold text-gray-900 mb-3">PO Terbaru</h2>
      <div v-if="loading" class="text-center py-8">
        <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
      </div>
      <div v-else-if="recentPOs.length === 0" class="text-center py-8 text-gray-500">
        Belum ada Purchase Order
      </div>
      <div v-else class="space-y-2">
        <AndroidCard
          v-for="po in recentPOs"
          :key="po.id"
          class="p-3"
        >
          <div class="flex items-start justify-between">
            <div class="flex-1">
              <div class="flex items-center gap-2 mb-1">
                <p class="text-sm font-medium text-gray-900">{{ po.po_number }}</p>
                <span :class="['px-2 py-0.5 rounded text-xs font-medium', getStatusClass(po.status)]">
                  {{ po.status }}
                </span>
              </div>
              <p class="text-xs text-gray-500">Tanggal: {{ formatDate(po.order_date || po.created_at) }}</p>
              <p class="text-xs text-gray-500 mt-1">Target: {{ formatDate(po.target_date) }}</p>
            </div>
            <button
              @click="viewPO(po.id)"
              class="p-2 text-blue-600 hover:bg-blue-50 rounded"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
              </svg>
            </button>
          </div>
        </AndroidCard>
      </div>
    </div>

    <!-- Pending Price Queries -->
    <div v-if="pendingQueries.length > 0">
      <h2 class="text-lg font-semibold text-gray-900 mb-3">Price Queries Pending</h2>
      <div class="space-y-2">
        <AndroidCard
          v-for="query in pendingQueries"
          :key="query.id"
          class="p-3 border-l-4 border-orange-500 bg-orange-50"
        >
          <div class="flex items-start justify-between">
            <div class="flex-1">
              <p class="text-sm font-medium text-gray-900">{{ query.raw_material?.name || 'Bahan Baku' }}</p>
              <p class="text-xs text-gray-600 mt-1">Diminta: {{ formatDate(query.created_at) }}</p>
              <p class="text-xs text-gray-600">Quantity: {{ query.quantity }} {{ query.raw_material?.unit || '' }}</p>
            </div>
            <button
              @click="respondQuery(query.id)"
              class="px-3 py-1 bg-orange-600 text-white text-xs rounded hover:bg-orange-700"
            >
              Response
            </button>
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
  poReceived: 0,
  priceQueries: 0,
  invoicesSent: 0,
  pendingPayment: 0
});

const recentPOs = ref([]);
const pendingQueries = ref([]);

const formatCurrency = (amount) => {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0
  }).format(amount || 0);
};

const formatDate = (date) => {
  if (!date) return '-';
  return new Date(date).toLocaleDateString('id-ID', {
    year: 'numeric',
    month: 'short',
    day: 'numeric'
  });
};

const getStatusClass = (status) => {
  const classes = {
    'pending': 'bg-yellow-100 text-yellow-800',
    'approved': 'bg-green-100 text-green-800',
    'rejected': 'bg-red-100 text-red-800',
    'completed': 'bg-blue-100 text-blue-800'
  };
  return classes[status?.toLowerCase()] || 'bg-gray-100 text-gray-800';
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
    // Load statistics from supplier dashboard endpoint
    try {
      const statsRes = await axios.get('/supplier/statistics');
      const data = statsRes.data.data || statsRes.data || {};
      
      stats.value.poReceived = data.purchase_orders?.total || 0;
      stats.value.priceQueries = data.price_queries?.pending || 0;
      stats.value.invoicesSent = data.invoices?.sent || 0;
      stats.value.pendingPayment = data.invoices?.total_pending_amount || 0;

      // Load recent POs
      recentPOs.value = data.recent_purchase_orders || [];
      
      // Load pending queries
      pendingQueries.value = data.pending_price_queries || [];
    } catch (e) {
      console.error('Error loading supplier statistics:', e);
      // Fallback: try individual endpoints
      try {
        const poRes = await axios.get('/purchase-orders');
        stats.value.poReceived = poRes.data.data?.total || poRes.data.data?.length || 0;
        recentPOs.value = (poRes.data.data?.data || poRes.data.data || []).slice(0, 5);
      } catch (e2) {
        console.error('Error loading POs:', e2);
      }

      try {
        const queriesRes = await axios.get('/supplier-price-queries?status=pending');
        stats.value.priceQueries = queriesRes.data.data?.data?.length || queriesRes.data.data?.length || 0;
        pendingQueries.value = (queriesRes.data.data?.data || queriesRes.data.data || []).slice(0, 5);
      } catch (e2) {
        console.error('Error loading price queries:', e2);
      }

      try {
        const invoicesRes = await axios.get('/invoices');
        const invoices = invoicesRes.data.data?.data || invoicesRes.data.data || [];
        stats.value.invoicesSent = invoices.filter(inv => inv.status === 'sent').length;
        stats.value.pendingPayment = invoices.filter(inv => inv.status === 'sent' || inv.status === 'pending').length;
      } catch (e2) {
        console.error('Error loading invoices:', e2);
      }
    }
  } catch (error) {
    console.error('Error loading dashboard:', error);
  } finally {
    loading.value = false;
  }
};

const viewPO = (poId) => {
  router.push({ name: 'purchase-orders', query: { id: poId } });
};

const respondQuery = (queryId) => {
  router.push({ name: 'supplier-price-queries', query: { id: queryId } });
};

onMounted(async () => {
  await loadUser();
  await loadDashboardData();
});
</script>
