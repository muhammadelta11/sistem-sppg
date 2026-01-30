<template>
  <div class="p-4 space-y-6">
    <div class="mb-6">
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-900">Riwayat Belanja</h1>
          <p class="text-sm text-gray-600 mt-1">Data yang sudah Proses Semua (PO selesai, masuk dapur)</p>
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

    <!-- Filter Tanggal & Status -->
    <AndroidCard class="p-4">
      <div class="space-y-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Filter Tanggal (Opsional)</label>
          <div class="flex gap-2">
            <input
              type="date"
              v-model="selectedDate"
              @change="loadRiwayat"
              class="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
            />
            <button
              v-if="selectedDate"
              @click="selectedDate = ''; loadRiwayat()"
              class="px-4 py-2 text-sm text-blue-600 hover:bg-blue-50 rounded-lg transition"
            >
              Hapus
            </button>
          </div>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Filter Status</label>
          <select
            v-model="selectedStatus"
            @change="loadRiwayat"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
          >
            <option value="">Semua status</option>
            <option value="draft belanja">Draft Belanja</option>
            <option value="masuk dapur">Masuk Dapur</option>
          </select>
        </div>
      </div>
    </AndroidCard>

    <div v-if="loading" class="text-center py-12">
      <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
      <p class="mt-2 text-sm text-gray-600">Memuat data...</p>
    </div>

    <div v-else-if="list.length > 0" class="space-y-4">
      <AndroidCard
        v-for="(item, index) in list"
        :key="item.id"
        class="p-4 border-l-4 border-green-400"
      >
        <div class="flex items-center justify-between">
          <div>
            <p class="text-base font-semibold text-gray-900">{{ item.formatted_date }}</p>
            <p class="text-sm text-gray-600 mt-1">
              Status Admin: <span class="font-medium text-green-700">{{ getAdminStatusLabel(item.admin_status) }}</span>
            </p>
          </div>
        </div>
      </AndroidCard>
    </div>

    <div v-else class="text-center py-12">
      <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
        </svg>
      </div>
      <p class="text-gray-500 text-sm">Belum ada riwayat belanja</p>
      <p class="text-xs text-gray-400 mt-2">Data akan muncul setelah Anda menekan "Proses Semua" di menu Pembelanjaan</p>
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
const selectedStatus = ref('');
const list = ref([]);
const loading = ref(false);

const loadRiwayat = async () => {
  loading.value = true;
  try {
    const params = {};
    if (selectedDate.value) params.date = selectedDate.value;
    if (selectedStatus.value) params.admin_status = selectedStatus.value;
    const res = await axios.get('/pembelanjaan/riwayat', { params });
    list.value = res.data?.data || res.data || [];
  } catch (e) {
    console.error('Error loading riwayat belanja:', e);
    toast.error('Error', e.response?.data?.message || 'Gagal memuat riwayat belanja');
    list.value = [];
  } finally {
    loading.value = false;
  }
};

const getAdminStatusLabel = (status) => {
  const labels = {
    'draft belanja': 'Draft Belanja',
    'masuk dapur': 'Masuk Dapur',
    'po selesai': 'PO Selesai',
  };
  return labels[status] || status;
};

const getStatusBorderClass = (status) => {
  return status === 'masuk dapur' ? 'border-green-400' : 'border-blue-400';
};

const getStatusTextClass = (status) => {
  return status === 'masuk dapur' ? 'text-green-700' : 'text-blue-700';
};

onMounted(() => loadRiwayat());
</script>
