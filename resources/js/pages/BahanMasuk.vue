<template>
  <div class="p-4 space-y-6">
    <div class="mb-6">
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-900">Bahan Masuk</h1>
          <p class="text-sm text-gray-600 mt-1">Data bahan yang dikirim dari Admin (PO selesai)</p>
        </div>
        <button
          @click="$router.push({ name: 'petugas-dapur-dashboard' })"
          class="flex items-center gap-2 px-4 py-2 text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-lg transition"
        >
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7l7-7" />
          </svg>
          Kembali
        </button>
      </div>
    </div>

    <!-- Filter Tanggal -->
    <AndroidCard class="p-4">
      <label class="block text-sm font-medium text-gray-700 mb-2">Filter Tanggal (Opsional)</label>
      <div class="flex gap-2">
        <input
          type="date"
          v-model="selectedDate"
          @change="loadData"
          class="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
        />
        <button
          v-if="selectedDate"
          @click="selectedDate = ''; loadData()"
          class="px-4 py-2 text-sm text-blue-600 hover:bg-blue-50 rounded-lg transition"
        >
          Hapus Filter
        </button>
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
        clickable
        class="p-4 hover:bg-gray-50 transition-colors border-l-4"
        :class="(item.dapur_status === 'diterima' || item.dapur_status === 'dikonfirmasi') ? 'border-green-400' : 'border-blue-400'"
        @click="openDetail(item)"
      >
        <div class="flex items-start justify-between">
          <div class="flex-1">
            <p class="text-base font-semibold text-gray-900">{{ item.formatted_date }}</p>
            <p class="text-xs text-gray-500 mt-1">Klik untuk lihat detail bahan total</p>
            <div class="flex items-center gap-2 mt-2 flex-wrap">
              <span class="px-2 py-0.5 text-xs rounded-full bg-blue-100 text-blue-700">
                Status: PO selesai
              </span>
              <span class="px-2 py-0.5 text-xs rounded-full" :class="dapurStatusClass(item.dapur_status)">
                Status Dapur: {{ dapurStatusLabel(item.dapur_status) }}
              </span>
              <span class="text-xs text-gray-500">{{ item.total_porsi }} porsi</span>
              <span class="text-xs text-gray-500">Penerima: {{ item.recipients_summary || '-' }}</span>
            </div>
          </div>
          <svg class="w-5 h-5 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
          </svg>
        </div>
      </AndroidCard>
    </div>

    <div v-else class="text-center py-12">
      <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8 4-8-4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
        </svg>
      </div>
      <p class="text-gray-500 text-sm">Belum ada data bahan masuk</p>
      <p class="text-xs text-gray-400 mt-2">Data akan muncul setelah Admin menekan "Proses Semua" di menu Pembelanjaan</p>
    </div>

    <!-- Modal Detail -->
    <AndroidModal
      v-model="showDetailModal"
      :title="detail ? `Detail Bahan Masuk - ${detail.formatted_date}` : 'Detail Bahan Masuk'"
      :show-footer="false"
      size="lg"
    >
      <template v-if="detail">
        <div v-if="loadingDetail" class="py-8 text-center">
          <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
        </div>
        <div v-else class="space-y-4">
          <div class="p-4 bg-blue-50 rounded-lg border border-blue-200">
            <p class="text-sm text-gray-700"><span class="font-medium">Tanggal:</span> {{ detail.formatted_date }}</p>
            <p class="text-sm text-gray-700 mt-1"><span class="font-medium">Penerima:</span> {{ penerimaLabel }}</p>
            <p class="text-sm text-gray-700 mt-1"><span class="font-medium">Status:</span> PO selesai</p>
            <p class="text-sm text-gray-700 mt-1"><span class="font-medium">Status Dapur:</span> {{ dapurStatusLabel(detail.dapur_status) }}</p>
            <p class="text-sm text-gray-700 mt-1"><span class="font-medium">Total porsi:</span> {{ detail.total_porsi }}</p>
          </div>

          <!-- Penerima & Menu -->
          <div v-if="detail.recipients && detail.recipients.length > 0">
            <h4 class="text-sm font-semibold text-gray-900 mb-2">Penerima & Menu</h4>
            <div class="space-y-2">
              <div
                v-for="(r, i) in detail.recipients"
                :key="i"
                class="p-3 bg-gray-50 rounded-lg border border-gray-200"
              >
                <p class="text-sm font-medium text-gray-900">{{ r.category_name || r.name || r.recipient || 'Penerima' }}</p>
                <p v-if="r.menus && r.menus.length" class="text-xs text-gray-600 mt-1">
                  Menu: {{ (r.menus || []).map(m => m.name || m).join(', ') }}
                </p>
                <p v-if="r.porsi" class="text-xs text-gray-500">Porsi: {{ r.porsi }}</p>
              </div>
            </div>
          </div>

          <!-- Detail Bahan Total -->
          <h4 class="text-sm font-semibold text-gray-900 mb-2 pt-2 border-t border-gray-200">Detail Bahan Total</h4>

          <!-- Bahan Utama -->
          <div v-if="parseBahan(detail.bahan_pokok_selected).length > 0">
            <h5 class="text-xs font-medium text-gray-700 mb-1">Bahan Utama</h5>
            <div class="space-y-2">
              <div
                v-for="(b, i) in parseBahan(detail.bahan_pokok_selected)"
                :key="i"
                class="p-3 bg-blue-50 rounded-lg border border-blue-200"
              >
                <p class="text-sm font-medium text-gray-900">{{ b.name }}</p>
                <p class="text-xs text-blue-600">Total: {{ formatNumber(b.total_quantity) }} {{ b.unit }}</p>
              </div>
            </div>
          </div>

          <!-- Bahan Dapur -->
          <div v-if="parseBahan(detail.bahan_masak_selected).length > 0">
            <h5 class="text-xs font-medium text-gray-700 mb-1">Bahan Dapur</h5>
            <div class="space-y-2">
              <div
                v-for="(b, i) in parseBahan(detail.bahan_masak_selected)"
                :key="i"
                class="p-3 bg-teal-50 rounded-lg border border-teal-200"
              >
                <p class="text-sm font-medium text-gray-900">{{ b.name }}</p>
                <p class="text-xs text-teal-600">Total: {{ formatNumber(b.total_quantity) }} {{ b.unit }}</p>
              </div>
            </div>
          </div>

          <div class="flex items-center justify-end gap-2 pt-4 border-t border-gray-200">
            <AndroidButton variant="outline" @click="showDetailModal = false">
              Tutup
            </AndroidButton>
            <AndroidButton
              v-if="detail.dapur_status !== 'diterima' && detail.dapur_status !== 'dikonfirmasi'"
              @click="konfirmasiBahanMasuk"
              :disabled="confirming"
              variant="primary"
            >
              <span v-if="confirming">Memproses...</span>
              <span v-else>Konfirmasi Bahan Masuk</span>
            </AndroidButton>
            <span v-else class="text-sm font-medium text-green-600 flex items-center gap-1">
              <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" /></svg>
              Diterima
            </span>
          </div>
        </div>
      </template>
    </AndroidModal>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import axios from 'axios';
import AndroidCard from '../components/AndroidCard.vue';
import AndroidModal from '../components/AndroidModal.vue';
import AndroidButton from '../components/AndroidButton.vue';
import { useToastStore } from '../stores/toast';

const toast = useToastStore();

const selectedDate = ref('');
const list = ref([]);
const loading = ref(false);
const showDetailModal = ref(false);
const detail = ref(null);
const loadingDetail = ref(false);
const confirming = ref(false);

const loadData = async () => {
  loading.value = true;
  try {
    const params = selectedDate.value ? { date: selectedDate.value } : {};
    const res = await axios.get('/bahan-masuk-dapur', { params });
    list.value = res.data?.data || res.data || [];
  } catch (e) {
    console.error('Error loading bahan masuk:', e);
    toast.error('Error', e.response?.data?.message || 'Gagal memuat data bahan masuk');
    list.value = [];
  } finally {
    loading.value = false;
  }
};

const openDetail = async (item) => {
  detail.value = { ...item };
  showDetailModal.value = true;
  loadingDetail.value = true;
  try {
    const res = await axios.get(`/bahan-masuk-dapur/${item.id}`);
    detail.value = res.data?.data || res.data || detail.value;
  } catch (e) {
    console.error('Error loading detail:', e);
    toast.error('Error', e.response?.data?.message || 'Gagal memuat detail');
  } finally {
    loadingDetail.value = false;
  }
};

const konfirmasiBahanMasuk = async () => {
  if (!detail.value?.id) return;
  confirming.value = true;
  try {
    await axios.put(`/bahan-masuk-dapur/${detail.value.id}/konfirmasi`);
    toast.success('Berhasil', 'Bahan masuk berhasil dikonfirmasi (diterima)');
    detail.value = { ...detail.value, dapur_status: 'diterima' };
    await loadData();
  } catch (e) {
    console.error('Error konfirmasi:', e);
    toast.error('Error', e.response?.data?.message || 'Gagal mengonfirmasi bahan masuk');
  } finally {
    confirming.value = false;
  }
};

const dapurStatusLabel = (status) => {
  if (status === 'diterima') return 'Diterima';
  if (status === 'dikonfirmasi') return 'Dikonfirmasi';
  return 'Bahan masuk';
};

const dapurStatusClass = (status) => {
  return (status === 'diterima' || status === 'dikonfirmasi') ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700';
};

const parseBahan = (arr) => {
  if (!arr || !Array.isArray(arr)) return [];
  return arr.map(b => {
    if (typeof b === 'object' && b !== null) {
      return {
        name: b.name || b.nama || 'N/A',
        unit: b.unit || b.satuan || '',
        total_quantity: b.total_quantity ?? b.quantity ?? 0
      };
    }
    if (typeof b === 'string') {
      try {
        const p = JSON.parse(b);
        return { name: p.name || p.nama || b, unit: p.unit || '', total_quantity: p.total_quantity ?? 0 };
      } catch (_) {
        return { name: b, unit: '', total_quantity: 0 };
      }
    }
    return { name: 'N/A', unit: '', total_quantity: 0 };
  });
};

const formatNumber = (num) => {
  return new Intl.NumberFormat('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(num ?? 0);
};

const penerimaLabel = computed(() => {
  if (!detail.value?.recipients || !Array.isArray(detail.value.recipients)) return '-';
  const names = detail.value.recipients
    .map(r => r.category_name || r.category_label || r.name || r.recipient)
    .filter(Boolean);
  return names.length ? names.join(', ') : '-';
});

onMounted(() => loadData());
</script>
