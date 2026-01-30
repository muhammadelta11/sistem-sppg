<template>
  <div class="p-4 space-y-6">
    <div class="mb-6">
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-900">Penerimaan Bahan</h1>
          <p class="text-sm text-gray-600 mt-1">Lihat bahan yang diterima dari supplier per tanggal</p>
        </div>
        <button
          @click="$router.push({ name: 'admin-dashboard' })"
          class="flex items-center gap-2 px-4 py-2 text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-lg transition"
        >
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
          </svg>
          Kembali
        </button>
      </div>
    </div>

    <!-- Date Filter -->
    <AndroidCard class="p-4">
      <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700 mb-2">Filter Tanggal (Opsional)</label>
        <div class="flex gap-2">
          <input
            type="date"
            v-model="selectedDate"
            @change="loadPenerimaan"
            class="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
          />
          <button
            v-if="selectedDate"
            @click="clearFilter"
            class="px-4 py-2 text-sm text-blue-600 hover:text-blue-800 hover:bg-blue-50 rounded-lg transition"
          >
            Hapus Filter
          </button>
        </div>
        <p class="text-xs text-gray-500 mt-1">
          {{ selectedDate ? 'Menampilkan data untuk tanggal yang dipilih' : 'Menampilkan semua data penerimaan' }}
        </p>
      </div>
    </AndroidCard>

    <!-- Loading -->
    <div v-if="loading" class="text-center py-12">
      <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
      <p class="mt-2 text-sm text-gray-600">Memuat data...</p>
    </div>

    <!-- Debug Info -->
    <div v-if="!loading" class="mb-4 text-xs text-gray-500">
      Debug: Data count = {{ penerimaanData?.length || 0 }}
    </div>

    <!-- Penerimaan List -->
    <div v-if="!loading && penerimaanData && penerimaanData.length > 0" class="space-y-4">
      <AndroidCard
        v-for="(item, index) in penerimaanData"
        :key="index"
        class="p-4 hover:bg-gray-50 transition-colors cursor-pointer border-l-4 border-green-500"
        @click="openDetailModal(item)"
      >
        <div class="flex items-start justify-between mb-3">
          <div class="flex items-center gap-3 flex-1">
            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
              <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
              </svg>
            </div>
            <div class="flex-1">
              <p class="text-base font-semibold text-gray-900">{{ item.formatted_date }}</p>
              <p class="text-xs text-gray-500 mt-1">Klik untuk melihat detail bahan</p>
              <div class="flex items-center gap-2 mt-2">
                <span class="px-2 py-0.5 text-xs bg-blue-100 text-blue-700 rounded">
                  {{ item.bahan_menu?.length || 0 }} bahan menu
                </span>
                <span class="px-2 py-0.5 text-xs bg-teal-100 text-teal-700 rounded">
                  {{ item.bahan_global?.length || 0 }} bahan global
                </span>
                <span class="text-xs text-gray-500">
                  ({{ item.total_purchases || 0 }} pembelian)
                </span>
              </div>
            </div>
          </div>
          <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
          </svg>
        </div>
      </AndroidCard>
    </div>

    <div v-else-if="!loading" class="text-center py-12">
      <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
        </svg>
      </div>
      <p class="text-gray-500 text-sm">Belum ada data penerimaan bahan</p>
      <p class="text-xs text-gray-400 mt-2">Pastikan sudah ada pembelian dengan status "completed"</p>
    </div>

    <!-- Detail Modal -->
    <AndroidModal
      v-model="showDetailModal"
      :title="selectedData ? `Detail Bahan - ${selectedData.formatted_date}` : 'Detail Bahan'"
      size="lg"
    >
      <div v-if="selectedData" class="space-y-4">
        <!-- Info -->
        <div class="p-4 bg-green-50 rounded-lg border border-green-200">
          <p class="text-sm text-gray-700">
            <span class="font-medium">Tanggal:</span> {{ selectedData.formatted_date }}
          </p>
          <p class="text-sm text-gray-700 mt-1">
            <span class="font-medium">Total Pembelian:</span> {{ selectedData.total_purchases }}
          </p>
        </div>

        <!-- Bahan Menu -->
        <div>
          <h4 class="text-sm font-semibold text-gray-900 mb-3">Bahan Menu</h4>
          <div v-if="selectedData.bahan_menu && selectedData.bahan_menu.length > 0" class="space-y-2">
            <div
              v-for="(bahan, index) in selectedData.bahan_menu"
              :key="index"
              class="p-3 bg-blue-50 rounded-lg border border-blue-200"
            >
              <div class="flex items-start justify-between">
                <div class="flex-1">
                  <p class="text-sm font-medium text-gray-900">{{ bahan.nama_bahan }}</p>
                  <p class="text-xs text-gray-600 mt-1">
                    {{ formatNumber(bahan.quantity) }} {{ bahan.unit }}
                  </p>
                  <p v-if="bahan.supplier" class="text-xs text-gray-500 mt-1">
                    Supplier: {{ bahan.supplier }}
                  </p>
                  <p v-if="bahan.purchase_number" class="text-xs text-gray-500 mt-0.5">
                    No. Pembelian: {{ bahan.purchase_number }}
                  </p>
                </div>
                <div class="text-right">
                  <p class="text-sm font-semibold text-blue-600">
                    {{ formatCurrency(bahan.total_price) }}
                  </p>
                  <p class="text-xs text-gray-500">
                    @ {{ formatCurrency(bahan.unit_price) }}/{{ bahan.unit }}
                  </p>
                </div>
              </div>
            </div>
          </div>
          <p v-else class="text-sm text-gray-500">Tidak ada bahan menu</p>
        </div>

        <!-- Bahan Global -->
        <div>
          <h4 class="text-sm font-semibold text-gray-900 mb-3">Bahan Global</h4>
          <div v-if="selectedData.bahan_global && selectedData.bahan_global.length > 0" class="space-y-2">
            <div
              v-for="(bahan, index) in selectedData.bahan_global"
              :key="index"
              class="p-3 bg-teal-50 rounded-lg border border-teal-200"
            >
              <div class="flex items-start justify-between">
                <div class="flex-1">
                  <p class="text-sm font-medium text-gray-900">{{ bahan.nama_bahan }}</p>
                  <p class="text-xs text-gray-600 mt-1">
                    {{ formatNumber(bahan.quantity) }} {{ bahan.unit }}
                  </p>
                  <p v-if="bahan.supplier" class="text-xs text-gray-500 mt-1">
                    Supplier: {{ bahan.supplier }}
                  </p>
                  <p v-if="bahan.purchase_number" class="text-xs text-gray-500 mt-0.5">
                    No. Pembelian: {{ bahan.purchase_number }}
                  </p>
                </div>
                <div class="text-right">
                  <p class="text-sm font-semibold text-teal-600">
                    {{ formatCurrency(bahan.total_price) }}
                  </p>
                  <p class="text-xs text-gray-500">
                    @ {{ formatCurrency(bahan.unit_price) }}/{{ bahan.unit }}
                  </p>
                </div>
              </div>
            </div>
          </div>
          <p v-else class="text-sm text-gray-500">Tidak ada bahan global</p>
        </div>
      </div>

      <template #footer>
        <AndroidButton @click="showDetailModal = false">
          Tutup
        </AndroidButton>
      </template>
    </AndroidModal>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import AndroidCard from '../components/AndroidCard.vue';
import AndroidModal from '../components/AndroidModal.vue';
import AndroidButton from '../components/AndroidButton.vue';
import { useToastStore } from '../stores/toast';

const toast = useToastStore();

const selectedDate = ref('');
const penerimaanData = ref([]);
const loading = ref(false);
const showDetailModal = ref(false);
const selectedData = ref(null);

const loadPenerimaan = async () => {
  loading.value = true;
  try {
    const params = selectedDate.value ? { date: selectedDate.value } : {};
    const response = await axios.get('/purchases/penerimaan-by-date', { params });
    console.log('Penerimaan response:', response.data);
    penerimaanData.value = response.data?.data || response.data || [];
    console.log('Penerimaan data:', penerimaanData.value);
  } catch (error) {
    console.error('Error loading penerimaan:', error);
    console.error('Error response:', error.response);
    toast.error('Error', error.response?.data?.message || 'Gagal memuat data penerimaan bahan');
    penerimaanData.value = [];
  } finally {
    loading.value = false;
  }
};

const clearFilter = () => {
  selectedDate.value = '';
  loadPenerimaan();
};

const openDetailModal = (data) => {
  selectedData.value = data;
  showDetailModal.value = true;
};

const formatNumber = (num) => {
  return new Intl.NumberFormat('id-ID', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2
  }).format(num || 0);
};

const formatCurrency = (amount) => {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0
  }).format(amount || 0);
};

onMounted(() => {
  loadPenerimaan();
});
</script>

