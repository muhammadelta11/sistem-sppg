<template>
  <div class="p-4 space-y-6">
    <div class="mb-6">
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-900">Riwayat Pengajuan</h1>
          <p class="text-sm text-gray-600 mt-1">Lihat riwayat pengajuan bahan yang telah diajukan</p>
        </div>
        <button
          @click="$router.push({ name: 'nutritionist-dashboard' })"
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
        <label class="block text-sm font-medium text-gray-700 mb-2">Filter Tanggal</label>
        <input
          type="date"
          v-model="selectedDate"
          @change="loadRiwayat"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
        />
        <button
          @click="clearFilter"
          class="mt-2 text-sm text-blue-600 hover:text-blue-800"
        >
          Tampilkan Semua
        </button>
      </div>
    </AndroidCard>

    <!-- Loading -->
    <div v-if="loading" class="text-center py-12">
      <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
      <p class="mt-2 text-sm text-gray-600">Memuat data...</p>
    </div>

    <!-- Riwayat List -->
    <div v-else-if="riwayatData && riwayatData.length > 0" class="space-y-4">
      <div
        v-for="(item, index) in riwayatData"
        :key="index"
        class="p-4 bg-white rounded-lg border border-gray-200 hover:shadow-md transition-shadow"
      >
        <div class="flex items-start justify-between mb-3">
          <div class="flex items-center gap-3 flex-1">
            <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center flex-shrink-0">
              <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
              </svg>
            </div>
            <div class="flex-1">
              <p class="text-base font-semibold text-gray-900">{{ item.formatted_date }}</p>
              <div class="flex items-center gap-2 mt-1">
                <span class="px-2 py-0.5 text-xs rounded-full" :class="getStatusClass(item.status)">
                  {{ getStatusLabel(item.status) }}
                </span>
                <span class="text-xs text-gray-500">
                  {{ item.total_porsi }} porsi
                </span>
                <span class="text-xs text-gray-500">
                  • {{ formatDateTime(item.created_at) }}
                </span>
              </div>
            </div>
          </div>
        </div>

        <!-- Detail -->
        <div class="mt-3 pt-3 border-t border-gray-200 space-y-3">
          <!-- Penerima -->
          <div v-if="item.recipients && item.recipients.length > 0">
            <p class="text-xs font-medium text-gray-700 mb-2">Penerima:</p>
            <div class="space-y-1">
              <div
                v-for="(recipient, recIndex) in item.recipients"
                :key="recIndex"
                class="text-xs text-gray-600"
              >
                • {{ recipient.category_label }}: {{ recipient.porsi }} porsi
              </div>
            </div>
          </div>

          <!-- Bahan Pokok -->
          <div v-if="item.bahan_pokok && item.bahan_pokok.length > 0">
            <p class="text-xs font-medium text-gray-700 mb-2">Bahan Pokok:</p>
            <div class="flex flex-wrap gap-1">
              <span
                v-for="(bahan, bahanIndex) in item.bahan_pokok"
                :key="bahanIndex"
                class="px-2 py-0.5 text-xs bg-blue-100 text-blue-700 rounded"
              >
                {{ bahan }}
              </span>
            </div>
          </div>

          <!-- Bahan Masak -->
          <div v-if="item.bahan_masak && item.bahan_masak.length > 0">
            <p class="text-xs font-medium text-gray-700 mb-2">Bahan Masak:</p>
            <div class="flex flex-wrap gap-1">
              <span
                v-for="(bahan, bahanIndex) in item.bahan_masak"
                :key="bahanIndex"
                class="px-2 py-0.5 text-xs bg-teal-100 text-teal-700 rounded"
              >
                {{ bahan }}
              </span>
            </div>
          </div>

          <!-- Catatan -->
          <div v-if="item.catatan" class="pt-2 border-t border-gray-100">
            <p class="text-xs text-gray-600">
              <span class="font-medium">Catatan:</span> {{ item.catatan }}
            </p>
          </div>
        </div>
      </div>
    </div>

    <div v-else class="text-center py-12">
      <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
        </svg>
      </div>
      <p class="text-gray-500 text-sm">Belum ada riwayat pengajuan</p>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import AndroidCard from '../components/AndroidCard.vue';
import { useToastStore } from '../stores/toast';

const toast = useToastStore();

const selectedDate = ref('');
const riwayatData = ref([]);
const loading = ref(false);

const loadRiwayat = async () => {
  loading.value = true;
  try {
    const params = selectedDate.value ? { date: selectedDate.value } : {};
    const response = await axios.get('/ajukan-bahan/riwayat', { params });
    riwayatData.value = response.data?.data || response.data || [];
  } catch (error) {
    console.error('Error loading riwayat:', error);
    toast.error('Error', 'Gagal memuat riwayat pengajuan');
    riwayatData.value = [];
  } finally {
    loading.value = false;
  }
};

const clearFilter = () => {
  selectedDate.value = '';
  loadRiwayat();
};

const getStatusClass = (status) => {
  const classes = {
    'pengajuan': 'bg-purple-100 text-purple-700',
    'pending': 'bg-yellow-100 text-yellow-700',
    'diproses': 'bg-blue-100 text-blue-700',
    'diterima': 'bg-green-100 text-green-700',
    'ditolak': 'bg-red-100 text-red-700',
  };
  return classes[status] || 'bg-gray-100 text-gray-700';
};

const getStatusLabel = (status) => {
  const labels = {
    'pengajuan': 'Pengajuan',
    'pending': 'Pending',
    'diproses': 'Diproses',
    'diterima': 'Diterima',
    'ditolak': 'Ditolak',
  };
  return labels[status] || status;
};

const formatDateTime = (dateString) => {
  if (!dateString) return '-';
  try {
    return new Date(dateString).toLocaleString('id-ID', {
      day: 'numeric',
      month: 'short',
      year: 'numeric',
      hour: '2-digit',
      minute: '2-digit'
    });
  } catch (e) {
    return dateString;
  }
};

onMounted(() => {
  loadRiwayat();
});
</script>

