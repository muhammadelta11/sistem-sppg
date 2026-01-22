<template>
  <div class="p-4 space-y-4">
    <div class="flex items-center justify-between mb-4">
      <h2 class="text-lg font-semibold text-gray-900">Stok Bahan Baku</h2>
      <AndroidButton variant="outline" size="sm" @click="showAddModal = true">
        Tambah Stok
      </AndroidButton>
    </div>

    <!-- Search -->
    <div class="mb-4">
      <input
        v-model="searchQuery"
        type="text"
        placeholder="Cari bahan baku..."
        class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
      />
    </div>

    <div v-if="loading" class="flex justify-center py-8">
      <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
    </div>

    <div v-else class="space-y-3">
      <AndroidCard
        v-for="stock in filteredStocks"
        :key="stock.id"
        clickable
        class="p-4"
        @click="viewStock(stock)"
      >
        <div class="flex items-start justify-between">
          <div class="flex-1">
            <h3 class="font-semibold text-gray-900 mb-1">{{ stock.name }}</h3>
            <p class="text-sm text-gray-500 mb-2">Kode: {{ stock.code }}</p>
            <div class="flex items-center space-x-4">
              <div>
                <p class="text-xs text-gray-500">Stok Saat Ini</p>
                <p 
                  class="text-lg font-bold"
                  :class="getStockClass(stock.current_stock, stock.min_stock)"
                >
                  {{ stock.current_stock }} {{ stock.unit }}
                </p>
              </div>
              <div v-if="stock.min_stock > 0">
                <p class="text-xs text-gray-500">Min. Stok</p>
                <p class="text-sm text-gray-600">{{ stock.min_stock }} {{ stock.unit }}</p>
              </div>
            </div>
            <div 
              v-if="stock.current_stock <= stock.min_stock"
              class="mt-2 px-2 py-1 bg-red-100 text-red-800 rounded text-xs font-medium"
            >
              Stok Rendah!
            </div>
          </div>
        </div>
      </AndroidCard>
    </div>

    <!-- Detail Modal -->
    <AndroidModal v-model="showDetailModal" :title="selectedStock?.name || 'Detail Stok'" @close="closeDetailModal">
      <div v-if="selectedStock" class="space-y-4">
        <!-- Stock Info -->
        <div class="space-y-2">
          <div>
            <p class="text-xs text-gray-500">Kode</p>
            <p class="text-sm font-medium">{{ selectedStock.code }}</p>
          </div>
          <div>
            <p class="text-xs text-gray-500">Unit</p>
            <p class="text-sm font-medium">{{ selectedStock.unit }}</p>
          </div>
          <div>
            <p class="text-xs text-gray-500">Stok Saat Ini</p>
            <p 
              class="text-lg font-bold"
              :class="getStockClass(selectedStock.current_stock, selectedStock.min_stock)"
            >
              {{ selectedStock.current_stock }} {{ selectedStock.unit }}
            </p>
          </div>
          <div v-if="selectedStock.min_stock > 0">
            <p class="text-xs text-gray-500">Min. Stok</p>
            <p class="text-sm text-gray-600">{{ selectedStock.min_stock }} {{ selectedStock.unit }}</p>
          </div>
          <div v-if="selectedStock.description">
            <p class="text-xs text-gray-500">Deskripsi</p>
            <p class="text-sm text-gray-700">{{ selectedStock.description }}</p>
          </div>
        </div>

        <!-- Stock Movements -->
        <div v-if="stockDetail?.raw_material?.stock_movements">
          <h4 class="text-sm font-semibold text-gray-900 mb-3">
            Riwayat Pergerakan Stok ({{ stockDetail.raw_material.stock_movements.length }})
          </h4>
          <div v-if="loadingDetail" class="text-center py-4">
            <div class="inline-block animate-spin rounded-full h-6 w-6 border-b-2 border-blue-600"></div>
          </div>
          <div v-else-if="stockDetail.raw_material.stock_movements.length === 0" class="text-center py-4 text-gray-500 text-sm">
            Belum ada pergerakan stok
          </div>
          <div v-else class="space-y-2 max-h-60 overflow-y-auto">
            <AndroidCard
              v-for="movement in stockDetail.raw_material.stock_movements"
              :key="movement.id"
              class="p-3"
            >
              <div class="flex items-center justify-between">
                <div class="flex-1">
                  <p class="text-xs font-medium text-gray-900">{{ movement.type }}</p>
                  <p class="text-xs text-gray-500">{{ formatDate(movement.created_at) }}</p>
                  <p v-if="movement.notes" class="text-xs text-gray-600 mt-1">{{ movement.notes }}</p>
                </div>
                <div class="text-right">
                  <p 
                    class="text-sm font-bold"
                    :class="movement.type === 'in' ? 'text-green-600' : 'text-red-600'"
                  >
                    {{ movement.type === 'in' ? '+' : '-' }}{{ movement.quantity }} {{ movement.unit }}
                  </p>
                </div>
              </div>
            </AndroidCard>
          </div>
        </div>

        <!-- Recent Purchases -->
        <div v-if="stockDetail?.raw_material?.purchase_items && stockDetail.raw_material.purchase_items.length > 0">
          <h4 class="text-sm font-semibold text-gray-900 mb-3">
            Pembelian Terakhir ({{ stockDetail.raw_material.purchase_items.length }})
          </h4>
          <div class="space-y-2 max-h-60 overflow-y-auto">
            <AndroidCard
              v-for="purchaseItem in stockDetail.raw_material.purchase_items"
              :key="purchaseItem.id"
              class="p-3"
            >
              <div class="flex items-center justify-between">
                <div class="flex-1">
                  <p class="text-xs font-medium text-gray-900">
                    {{ purchaseItem.purchase?.purchase_number || 'N/A' }}
                  </p>
                  <p class="text-xs text-gray-500">
                    {{ formatDate(purchaseItem.purchase?.purchase_date) }}
                  </p>
                </div>
                <div class="text-right">
                  <p class="text-sm font-medium text-gray-900">
                    {{ purchaseItem.quantity }} {{ purchaseItem.unit }}
                  </p>
                  <p class="text-xs text-gray-500">
                    {{ formatCurrency(purchaseItem.unit_price) }} / {{ purchaseItem.unit }}
                  </p>
                </div>
              </div>
            </AndroidCard>
          </div>
        </div>

        <!-- Foundation Stock -->
        <div v-if="stockDetail?.foundation_stock">
          <h4 class="text-sm font-semibold text-gray-900 mb-3">Stok Dasar</h4>
          <AndroidCard class="p-3">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-xs text-gray-500">Total Stok Dasar</p>
                <p class="text-sm font-medium">{{ stockDetail.foundation_stock.total_quantity || 0 }} {{ selectedStock.unit }}</p>
              </div>
              <div v-if="stockDetail.foundation_stock.total_value">
                <p class="text-xs text-gray-500">Nilai Total</p>
                <p class="text-sm font-medium">{{ formatCurrency(stockDetail.foundation_stock.total_value) }}</p>
              </div>
            </div>
          </AndroidCard>
        </div>
      </div>
    </AndroidModal>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import AndroidCard from '../components/AndroidCard.vue';
import AndroidButton from '../components/AndroidButton.vue';
import AndroidModal from '../components/AndroidModal.vue';
import axios from 'axios';

const stocks = ref([]);
const loading = ref(false);
const searchQuery = ref('');
const showAddModal = ref(false);
const showDetailModal = ref(false);
const selectedStock = ref(null);
const stockDetail = ref(null);
const loadingDetail = ref(false);

const filteredStocks = computed(() => {
  if (!searchQuery.value) return stocks.value;
  const query = searchQuery.value.toLowerCase();
  return stocks.value.filter(stock => 
    stock.name.toLowerCase().includes(query) ||
    stock.code.toLowerCase().includes(query)
  );
});

const getStockClass = (current, min) => {
  if (current <= min) return 'text-red-600';
  if (current <= min * 1.5) return 'text-yellow-600';
  return 'text-green-600';
};

const loadStocks = async () => {
  loading.value = true;
  try {
    const response = await axios.get('/stocks');
    // Handle response format: {success: true, data: [...]} or direct array
    stocks.value = response.data.data || response.data || [];
  } catch (error) {
    console.error('Error loading stocks:', error);
  } finally {
    loading.value = false;
  }
};

const viewStock = async (stock) => {
  if (!stock || !stock.id) {
    return;
  }

  selectedStock.value = stock;
  showDetailModal.value = true;
  loadingDetail.value = true;
  stockDetail.value = null;

  try {
    const response = await axios.get(`/stocks/${stock.id}`);
    // Handle response format: {success: true, data: {...}} or direct data
    stockDetail.value = response.data.data || response.data;
  } catch (error) {
    console.error('Error loading stock detail:', error);
    // Still show basic info even if detail load fails
    stockDetail.value = { raw_material: stock };
  } finally {
    loadingDetail.value = false;
  }
};

const closeDetailModal = () => {
  showDetailModal.value = false;
  selectedStock.value = null;
  stockDetail.value = null;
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

const formatCurrency = (amount) => {
  if (amount === null || amount === undefined || isNaN(amount)) {
    return 'Rp 0';
  }
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0
  }).format(amount);
};

onMounted(() => {
  loadStocks();
});
</script>
