<template>
  <div class="p-4 space-y-6">
    <div class="mb-6">
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-900">Bahan Dapur</h1>
          <p class="text-sm text-gray-600 mt-1">Lihat bahan dapur yang digunakan per tanggal</p>
        </div>
        <button
          @click="$router.push({ name: 'petugas-dapur-dashboard' })"
          class="flex items-center gap-2 px-4 py-2 text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-lg transition"
        >
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
          </svg>
          Kembali
        </button>
      </div>
    </div>

    <!-- Date Picker -->
    <AndroidCard class="p-4">
      <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Tanggal</label>
        <input
          type="date"
          v-model="selectedDate"
          @change="loadBahanDapur"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
        />
      </div>
    </AndroidCard>

    <!-- Bahan Dapur List -->
    <div v-if="loading" class="text-center py-12">
      <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
      <p class="mt-2 text-sm text-gray-600">Memuat data...</p>
    </div>

    <div v-else-if="bahanDapurData" class="space-y-4">
      <!-- Info Card -->
      <AndroidCard class="p-4 bg-blue-50 border-blue-200">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-sm text-gray-600 mb-1">Tanggal</p>
            <p class="text-lg font-semibold text-gray-900">{{ bahanDapurData.formatted_date }}</p>
          </div>
          <div class="text-right">
            <p class="text-sm text-gray-600 mb-1">Total Bahan Dapur</p>
            <p class="text-2xl font-bold text-blue-600">{{ bahanDapurData.total || 0 }}</p>
          </div>
        </div>
      </AndroidCard>

      <!-- Catatan -->
      <AndroidCard class="p-4 bg-yellow-50 border-yellow-200">
        <div class="flex items-start gap-3">
          <svg class="w-5 h-5 text-yellow-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
          <div>
            <p class="text-sm font-medium text-yellow-900 mb-1">Catatan</p>
            <p class="text-sm text-yellow-800">
              Data ini hanya menampilkan nama bahan dapur yang digunakan pada tanggal tersebut. 
              Informasi stock belum tersedia.
            </p>
          </div>
        </div>
      </AndroidCard>

      <!-- List Bahan Dapur -->
      <div v-if="bahanDapurData.bahan_dapur && bahanDapurData.bahan_dapur.length > 0">
        <h3 class="text-lg font-semibold text-gray-900 mb-3">Daftar Bahan Dapur</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
          <AndroidCard
            v-for="(bahan, index) in bahanDapurData.bahan_dapur"
            :key="index"
            class="p-4 hover:bg-gray-50 transition-colors"
          >
            <div class="flex items-center gap-3">
              <div class="w-10 h-10 bg-teal-100 rounded-full flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                </svg>
              </div>
              <div class="flex-1 min-w-0">
                <p class="text-sm font-medium text-gray-900 truncate">{{ typeof bahan === 'object' ? (bahan.name || bahan) : bahan }}</p>
                <p v-if="typeof bahan === 'object' && (bahan.total_quantity != null || bahan.unit)" class="text-xs text-teal-600 mt-0.5">
                  Total: {{ formatNumber(bahan.total_quantity) }} {{ bahan.unit || '' }}
                </p>
              </div>
            </div>
          </AndroidCard>
        </div>
      </div>

      <div v-else class="text-center py-12">
        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
          <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
          </svg>
        </div>
        <p class="text-gray-500 text-sm">Tidak ada bahan dapur yang digunakan pada tanggal ini</p>
      </div>
    </div>

    <div v-else class="text-center py-12">
      <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
        </svg>
      </div>
      <p class="text-gray-500 text-sm">Pilih tanggal untuk melihat bahan dapur yang digunakan</p>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import AndroidCard from '../components/AndroidCard.vue';
import { useToastStore } from '../stores/toast';

const toast = useToastStore();

const selectedDate = ref(new Date().toISOString().split('T')[0]);
const bahanDapurData = ref(null);
const loading = ref(false);

const loadBahanDapur = async () => {
  if (!selectedDate.value) return;
  
  loading.value = true;
  try {
    const response = await axios.get(`/petugas-dapur/bahan-dapur-by-date?date=${selectedDate.value}`);
    bahanDapurData.value = response.data?.data || response.data || null;
  } catch (error) {
    console.error('Error loading bahan dapur:', error);
    toast.error('Error', 'Gagal memuat data bahan dapur');
    bahanDapurData.value = null;
  } finally {
    loading.value = false;
  }
};

const formatNumber = (num) => {
  return new Intl.NumberFormat('id-ID', { minimumFractionDigits: 0, maximumFractionDigits: 2 }).format(num ?? 0);
};

onMounted(() => {
  loadBahanDapur();
});
</script>
