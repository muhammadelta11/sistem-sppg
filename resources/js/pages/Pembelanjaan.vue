<template>
  <div class="p-4 space-y-6">
    <div class="mb-6">
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-900">Pembelanjaan</h1>
          <p class="text-sm text-gray-600 mt-1">Kelola bahan yang akan dibelanjakan</p>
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
            @change="loadPembelanjaan"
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
      </div>
    </AndroidCard>

    <!-- Loading -->
    <div v-if="loading" class="text-center py-12">
      <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
      <p class="mt-2 text-sm text-gray-600">Memuat data...</p>
    </div>

    <!-- Pembelanjaan List -->
    <div v-else-if="pembelanjaanData && pembelanjaanData.length > 0" class="space-y-4">
      <div
        v-for="(item, index) in pembelanjaanData"
        :key="index"
        class="p-4 bg-white rounded-lg border border-gray-200 hover:shadow-md transition-shadow"
      >
        <div class="flex items-start justify-between mb-3">
          <div class="flex items-center gap-3 flex-1">
            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
              <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
              </svg>
            </div>
            <div class="flex-1">
              <p class="text-base font-semibold text-gray-900">{{ item.formatted_date }}</p>
              <div class="flex items-center gap-2 mt-1 flex-wrap">
                <!-- Status untuk Dapur -->
                <span class="px-2 py-0.5 text-xs rounded-full" :class="getStatusClass(item.status)">
                  Status: {{ getStatusLabel(item.status) }}
                </span>
                <!-- Status Admin dari ajukan_bahan -->
                <span class="px-2 py-0.5 text-xs rounded-full" :class="getStatusClass(item.ajukan_bahan?.admin_status || 'draft belanja')">
                  Admin: {{ getStatusLabel(item.ajukan_bahan?.admin_status || 'draft belanja') }}
                </span>
                <span class="text-xs text-gray-500">
                  {{ item.ajukan_bahan.total_porsi }} porsi
                </span>
                <span class="text-xs text-gray-500">
                  • {{ formatDateTime(item.created_at) }}
                </span>
              </div>
            </div>
          </div>
          <!-- Tombol di pojok kanan atas -->
          <div class="flex items-center gap-2 ml-4">
            <AndroidButton
              v-if="item.ajukan_bahan?.admin_status === 'draft belanja'"
              @click="openSiapPOModal(item)"
              :disabled="processingPO === item.id"
              size="sm"
              variant="primary"
            >
              <span v-if="processingPO === item.id">Memproses...</span>
              <span v-else>Siap PO</span>
            </AndroidButton>
            <button
              @click.stop="deletePembelanjaan(item)"
              :disabled="deleting === item.id"
              class="px-3 py-1.5 text-xs font-medium text-red-600 bg-red-50 hover:bg-red-100 rounded-lg transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
            >
              <span v-if="deleting === item.id">Menghapus...</span>
              <span v-else>Hapus</span>
            </button>
          </div>
        </div>

        <!-- Bahan yang Dipilih -->
        <div class="mt-3 pt-3 border-t border-gray-200 space-y-4">
          <!-- Bahan Pokok -->
          <div v-if="item.bahan_pokok_selected && item.bahan_pokok_selected.length > 0">
            <p class="text-sm font-semibold text-gray-900 mb-3">Bahan Utama</p>
            <div class="space-y-2">
              <div
                v-for="(bahan, bahanIndex) in parseBahanData(item.bahan_pokok_selected)"
                :key="bahanIndex"
                class="p-3 bg-blue-50 rounded-lg border border-blue-200"
              >
                <p class="text-sm font-medium text-gray-900">{{ bahan.name }}</p>
                <p class="text-xs text-blue-600 mt-1">
                  Total: {{ formatNumber(bahan.total_quantity) }} {{ bahan.unit }}
                </p>
              </div>
            </div>
          </div>

          <!-- Bahan Masak -->
          <div v-if="item.bahan_masak_selected && item.bahan_masak_selected.length > 0">
            <p class="text-sm font-semibold text-gray-900 mb-3">Bahan Dapur</p>
            <div class="space-y-2">
              <div
                v-for="(bahan, bahanIndex) in parseBahanData(item.bahan_masak_selected)"
                :key="bahanIndex"
                class="p-3 bg-teal-50 rounded-lg border border-teal-200"
              >
                <p class="text-sm font-medium text-gray-900">{{ bahan.name }}</p>
                <p class="text-xs text-teal-600 mt-1">
                  Total: {{ formatNumber(bahan.total_quantity) }} {{ bahan.unit }}
                </p>
              </div>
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
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
        </svg>
      </div>
      <p class="text-gray-500 text-sm">Belum ada data pembelanjaan</p>
    </div>

    <!-- Modal Detail Bahan (Siap PO) -->
    <AndroidModal
      v-model="showPODetailModal"
      :title="poDetailItem ? `Detail Bahan - ${poDetailItem.formatted_date}` : 'Detail Bahan'"
      :show-footer="false"
      size="lg"
    >
      <template v-if="poDetailItem">
        <p class="text-sm text-gray-600 mb-4">Bahan yang akan di-PO untuk tanggal ini:</p>
        <div class="space-y-3 max-h-80 overflow-y-auto">
          <!-- Bahan Utama -->
          <div v-if="getBahanList(poDetailItem).filter(b => b.type === 'pokok').length > 0">
            <p class="text-xs font-semibold text-gray-500 uppercase mb-2">Bahan Utama</p>
            <div
              v-for="(bahan, idx) in getBahanList(poDetailItem).filter(b => b.type === 'pokok')"
              :key="bahan.key"
              class="flex items-center justify-between gap-3 p-3 rounded-lg border"
              :class="bahanProsesSet.has(bahan.key) ? 'bg-green-50 border-green-200' : 'bg-blue-50 border-blue-200'"
            >
              <div class="flex-1 min-w-0">
                <p class="text-sm font-medium text-gray-900">{{ bahan.name }}</p>
                <p class="text-xs text-gray-600 mt-0.5">
                  Total: {{ formatNumber(bahan.total_quantity) }} {{ bahan.unit }}
                </p>
              </div>
              <AndroidButton
                v-if="!bahanProsesSet.has(bahan.key)"
                @click="prosesBahan(bahan.key)"
                size="sm"
                variant="primary"
              >
                Proses
              </AndroidButton>
              <span v-else class="text-xs font-medium text-green-600 flex items-center gap-1">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"> <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" /> </svg>
                Sudah diproses
              </span>
            </div>
          </div>
          <!-- Bahan Dapur -->
          <div v-if="getBahanList(poDetailItem).filter(b => b.type === 'masak').length > 0">
            <p class="text-xs font-semibold text-gray-500 uppercase mb-2">Bahan Dapur</p>
            <div
              v-for="(bahan, idx) in getBahanList(poDetailItem).filter(b => b.type === 'masak')"
              :key="bahan.key"
              class="flex items-center justify-between gap-3 p-3 rounded-lg border"
              :class="bahanProsesSet.has(bahan.key) ? 'bg-green-50 border-green-200' : 'bg-teal-50 border-teal-200'"
            >
              <div class="flex-1 min-w-0">
                <p class="text-sm font-medium text-gray-900">{{ bahan.name }}</p>
                <p class="text-xs text-gray-600 mt-0.5">
                  Total: {{ formatNumber(bahan.total_quantity) }} {{ bahan.unit }}
                </p>
              </div>
              <AndroidButton
                v-if="!bahanProsesSet.has(bahan.key)"
                @click="prosesBahan(bahan.key)"
                size="sm"
                variant="primary"
              >
                Proses
              </AndroidButton>
              <span v-else class="text-xs font-medium text-green-600 flex items-center gap-1">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"> <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" /> </svg>
                Sudah diproses
              </span>
            </div>
          </div>
        </div>
        <div class="flex items-center justify-end gap-2 mt-4 pt-4 border-t border-gray-200">
          <AndroidButton variant="outline" @click="closePODetailModal">
            Batal
          </AndroidButton>
          <AndroidButton
            @click="prosesSemuaBahan"
            :disabled="processingPO === poDetailItem.id"
            variant="primary"
          >
            <span v-if="processingPO === poDetailItem.id">Memproses...</span>
            <span v-else>Proses Semua</span>
          </AndroidButton>
        </div>
      </template>
    </AndroidModal>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import AndroidCard from '../components/AndroidCard.vue';
import AndroidButton from '../components/AndroidButton.vue';
import AndroidModal from '../components/AndroidModal.vue';
import { useToastStore } from '../stores/toast';

const toast = useToastStore();

const selectedDate = ref('');
const pembelanjaanData = ref([]);
const loading = ref(false);
const processingPO = ref(null);
const deleting = ref(null);

// Modal Siap PO - detail bahan
const showPODetailModal = ref(false);
const poDetailItem = ref(null);
const bahanProsesSet = ref(new Set());

const loadPembelanjaan = async () => {
  loading.value = true;
  try {
    const params = selectedDate.value ? { date: selectedDate.value } : {};
    const response = await axios.get('/pembelanjaan', { params });
    pembelanjaanData.value = response.data?.data || response.data || [];
  } catch (error) {
    console.error('Error loading pembelanjaan:', error);
    toast.error('Error', 'Gagal memuat data pembelanjaan');
    pembelanjaanData.value = [];
  } finally {
    loading.value = false;
  }
};

const clearFilter = () => {
  selectedDate.value = '';
  loadPembelanjaan();
};

const getStatusClass = (status) => {
  const classes = {
    'pending': 'bg-yellow-100 text-yellow-700',
    'pengajuan': 'bg-purple-100 text-purple-700',
    'draft belanja': 'bg-blue-100 text-blue-700',
    'diproses': 'bg-indigo-100 text-indigo-700',
    'po selesai': 'bg-green-100 text-green-700',
    'masuk dapur': 'bg-green-100 text-green-700',
    'selesai': 'bg-green-100 text-green-700',
    'dibatalkan': 'bg-red-100 text-red-700',
  };
  return classes[status] || 'bg-gray-100 text-gray-700';
};

const getStatusLabel = (status) => {
  const labels = {
    'pending': 'Pending',
    'pengajuan': 'Pengajuan',
    'draft belanja': 'Draft Belanja',
    'diproses': 'Diproses',
    'po selesai': 'PO Selesai',
    'masuk dapur': 'Masuk Dapur',
    'selesai': 'Selesai',
    'dibatalkan': 'Dibatalkan',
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

const formatNumber = (num) => {
  return new Intl.NumberFormat('id-ID', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2
  }).format(num || 0);
};

const parseBahanData = (bahanArray) => {
  if (!bahanArray || !Array.isArray(bahanArray)) return [];
  
  return bahanArray.map(bahan => {
    // If bahan is already an object with name, unit, total_quantity
    if (typeof bahan === 'object' && bahan !== null) {
      return {
        name: bahan.name || bahan.nama || 'N/A',
        unit: bahan.unit || bahan.satuan || '',
        total_quantity: bahan.total_quantity || bahan.quantity || 0
      };
    }
    
    // If bahan is a string, try to parse it
    if (typeof bahan === 'string') {
      try {
        const parsed = JSON.parse(bahan);
        return {
          name: parsed.name || parsed.nama || bahan,
          unit: parsed.unit || parsed.satuan || '',
          total_quantity: parsed.total_quantity || parsed.quantity || 0
        };
      } catch (e) {
        // If not JSON, return as name only
        return {
          name: bahan,
          unit: '',
          total_quantity: 0
        };
      }
    }
    
    return {
      name: 'N/A',
      unit: '',
      total_quantity: 0
    };
  });
};

/** Buka modal Siap PO: alert konfirmasi dulu, jika iya tampilkan detail bahan */
const openSiapPOModal = (item) => {
  if (!item || !item.id) return;
  const ok = confirm('Ingin PO bahan bahan ini? Jika iya maka akan muncul detail bahan bahan di tanggal itu.');
  if (!ok) return;
  poDetailItem.value = item;
  bahanProsesSet.value = new Set();
  showPODetailModal.value = true;
};

const closePODetailModal = () => {
  showPODetailModal.value = false;
  poDetailItem.value = null;
  bahanProsesSet.value = new Set();
};

/** Daftar bahan flat untuk modal (pokok + masak) dengan key unik */
const getBahanList = (item) => {
  const list = [];
  const pokok = parseBahanData(item.bahan_pokok_selected || []);
  pokok.forEach((b, i) => list.push({ ...b, key: `pokok-${i}`, type: 'pokok' }));
  const masak = parseBahanData(item.bahan_masak_selected || []);
  masak.forEach((b, i) => list.push({ ...b, key: `masak-${i}`, type: 'masak' }));
  return list;
};

/** Tandai satu bahan sebagai sudah diproses (hanya di UI) */
const prosesBahan = (key) => {
  const next = new Set(bahanProsesSet.value);
  next.add(key);
  bahanProsesSet.value = next;
};

/** Proses semua: panggil API siap PO lalu tutup modal */
const prosesSemuaBahan = async () => {
  if (!poDetailItem.value || !poDetailItem.value.id) return;
  processingPO.value = poDetailItem.value.id;
  try {
    const response = await axios.put(`/pembelanjaan/${poDetailItem.value.id}/siap-po`);
    toast.success('Berhasil', response.data?.message || 'Status berhasil diupdate menjadi Siap PO');
    closePODetailModal();
    await loadPembelanjaan();
  } catch (error) {
    console.error('Error marking as ready PO:', error);
    toast.error('Error', error.response?.data?.message || 'Gagal mengupdate status');
  } finally {
    processingPO.value = null;
  }
};

const deletePembelanjaan = async (item) => {
  if (!item || !item.id) return;
  
  if (!confirm('Yakin ingin menghapus pembelanjaan ini?')) return;
  
  deleting.value = item.id;
  try {
    await axios.delete(`/pembelanjaan/${item.id}`);
    toast.success('Berhasil', 'Pembelanjaan berhasil dihapus');
    await loadPembelanjaan();
  } catch (error) {
    console.error('Error deleting pembelanjaan:', error);
    toast.error('Error', error.response?.data?.message || 'Gagal menghapus pembelanjaan');
  } finally {
    deleting.value = null;
  }
};

onMounted(() => {
  loadPembelanjaan();
});
</script>

