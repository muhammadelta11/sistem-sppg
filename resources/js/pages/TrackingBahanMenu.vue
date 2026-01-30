<template>
  <div class="space-y-4">
    <div class="flex items-center justify-between mb-4">
      <div>
        <h2 class="text-2xl font-bold text-gray-900">Tracking Bahan & Menu di Dapur</h2>
        <p class="text-sm text-gray-600">Lihat bahan apa saja yang keluar per hari</p>
      </div>
    </div>

    <!-- Filter Tanggal -->
    <div class="bg-white p-4 rounded-lg border border-gray-200 mb-4">
      <div class="flex gap-3 items-end">
        <div class="flex-1">
          <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Tanggal</label>
          <AndroidInput 
            v-model="selectedDate" 
            type="date"
            @change="loadTrackingData"
            class="w-full"
          />
        </div>
        <AndroidButton @click="setToday" variant="outline" size="sm">
          Hari Ini
        </AndroidButton>
        <AndroidButton @click="clearDate" variant="outline" size="sm">
          Semua Tanggal
        </AndroidButton>
      </div>
    </div>

    <!-- Loading -->
    <div v-if="loading" class="text-center py-8">
      <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
      <p class="text-sm text-gray-500 mt-2">Memuat data...</p>
    </div>

    <!-- Data Tracking -->
    <div v-else-if="trackingData.length === 0" class="text-center py-8 text-gray-500">
      <p>Tidak ada data penggunaan bahan untuk tanggal yang dipilih</p>
    </div>

    <!-- Tracking per Tanggal -->
    <div v-else class="space-y-4">
      <div 
        v-for="(group, tanggal) in groupedByDate" 
        :key="tanggal"
        class="bg-white rounded-lg border border-gray-200 overflow-hidden"
      >
        <!-- Header Tanggal -->
        <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white p-4">
          <div class="flex items-center justify-between">
            <div>
              <h3 class="text-lg font-bold">{{ formatDateLong(tanggal) }}</h3>
              <p class="text-sm text-blue-100 mt-1">
                {{ group.length }} {{ group.length > 1 ? 'penggunaan' : 'penggunaan' }}
              </p>
            </div>
            <div class="text-right">
              <p class="text-xs text-blue-100">Total Menu</p>
              <p class="text-xl font-bold">{{ getTotalMenu(group) }}</p>
            </div>
          </div>
        </div>

        <!-- Detail per Penggunaan -->
        <div class="divide-y divide-gray-200">
          <div 
            v-for="(item, idx) in group" 
            :key="item.id"
            class="p-4 hover:bg-gray-50 transition-colors"
          >
            <div class="space-y-3">
              <!-- Menu Yang Dibuat -->
              <div v-if="item.menu_yang_dibuat && item.menu_yang_dibuat.length > 0">
                <p class="text-xs font-semibold text-gray-500 mb-2 uppercase tracking-wide">Menu Yang Dibuat</p>
                <div class="flex flex-wrap gap-2">
                  <span 
                    v-for="(menu, menuIdx) in item.menu_yang_dibuat" 
                    :key="menuIdx"
                    class="px-3 py-1.5 bg-blue-100 text-blue-700 rounded-md text-sm font-medium"
                  >
                    {{ menu }}
                  </span>
                </div>
              </div>

              <!-- Bahan Pokok -->
              <div v-if="item.bahan_yang_digunakan && item.bahan_yang_digunakan.length > 0">
                <p class="text-xs font-semibold text-gray-500 mb-2 uppercase tracking-wide">Bahan Pokok</p>
                <div class="flex flex-wrap gap-2">
                  <span 
                    v-for="(bahan, bahanIdx) in item.bahan_yang_digunakan" 
                    :key="bahanIdx"
                    class="px-3 py-1.5 bg-gray-100 text-gray-700 rounded-md text-sm font-medium"
                  >
                    {{ typeof bahan === 'string' ? bahan : bahan.nama }}
                  </span>
                </div>
              </div>

              <!-- Bahan Global -->
              <div v-if="item.bahan_global && item.bahan_global.length > 0">
                <p class="text-xs font-semibold text-gray-500 mb-2 uppercase tracking-wide">Bahan Global (Dari Stock)</p>
                <div class="flex flex-wrap gap-2">
                  <span 
                    v-for="(bahan, bahanIdx) in item.bahan_global" 
                    :key="bahanIdx"
                    class="px-3 py-1.5 bg-teal-100 text-teal-700 rounded-md text-sm font-medium"
                  >
                    {{ bahan.master_bahan_global?.nama_bahan || '-' }}
                    <span v-if="bahan.master_bahan_global?.satuan" class="text-xs text-teal-600 ml-1">
                      ({{ bahan.master_bahan_global.satuan }})
                    </span>
                  </span>
                </div>
              </div>

              <!-- Catatan -->
              <div v-if="item.catatan" class="pt-2 border-t border-gray-100">
                <p class="text-xs text-gray-500 mb-1">Catatan:</p>
                <p class="text-sm text-gray-700">{{ item.catatan }}</p>
              </div>

              <!-- Info -->
              <div class="pt-2 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
                <span>Dibuat oleh: {{ item.creator?.name || '-' }}</span>
                <span>{{ formatDateTime(item.created_at) }}</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Summary Bahan Keluar -->
        <div class="bg-gray-50 p-4 border-t border-gray-200">
          <p class="text-xs font-semibold text-gray-700 mb-2 uppercase tracking-wide">Ringkasan Bahan Keluar</p>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            <!-- Bahan Pokok Summary -->
            <div v-if="getBahanPokokSummary(group).length > 0">
              <p class="text-xs text-gray-600 mb-1">Bahan Pokok:</p>
              <div class="space-y-1">
                <div 
                  v-for="(bahan, idx) in getBahanPokokSummary(group)" 
                  :key="idx"
                  class="text-sm text-gray-700"
                >
                  • {{ bahan }}
                </div>
              </div>
            </div>
            <!-- Bahan Global Summary -->
            <div v-if="getBahanGlobalSummary(group).length > 0">
              <p class="text-xs text-gray-600 mb-1">Bahan Global:</p>
              <div class="space-y-1">
                <div 
                  v-for="(bahan, idx) in getBahanGlobalSummary(group)" 
                  :key="idx"
                  class="text-sm text-gray-700"
                >
                  • {{ bahan.nama }}
                  <span v-if="bahan.satuan" class="text-xs text-gray-500">({{ bahan.satuan }})</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import axios from 'axios';
import AndroidInput from '../components/AndroidInput.vue';
import AndroidButton from '../components/AndroidButton.vue';
import { useToastStore } from '../stores/toast';

const toast = useToastStore();

const loading = ref(false);
const trackingData = ref([]);
const selectedDate = ref(new Date().toISOString().split('T')[0]);

const groupedByDate = computed(() => {
  const grouped = {};
  trackingData.value.forEach(item => {
    const tanggal = item.tanggal_penggunaan;
    if (!grouped[tanggal]) {
      grouped[tanggal] = [];
    }
    grouped[tanggal].push(item);
  });
  return grouped;
});

const loadTrackingData = async () => {
  loading.value = true;
  try {
    const params = {};
    if (selectedDate.value) {
      params.tanggal = selectedDate.value;
    }
    const res = await axios.get('/penggunaan-bahan', { params });
    const data = res.data?.data || res.data || [];
    trackingData.value = Array.isArray(data) ? data : [];
  } catch (error) {
    console.error('Error loading tracking data:', error);
    toast.error('Error', 'Gagal memuat data tracking');
    trackingData.value = [];
  } finally {
    loading.value = false;
  }
};

const setToday = () => {
  selectedDate.value = new Date().toISOString().split('T')[0];
  loadTrackingData();
};

const clearDate = () => {
  selectedDate.value = '';
  loadTrackingData();
};

const getTotalMenu = (group) => {
  const allMenus = new Set();
  group.forEach(item => {
    if (item.menu_yang_dibuat && Array.isArray(item.menu_yang_dibuat)) {
      item.menu_yang_dibuat.forEach(menu => {
        if (menu && menu.trim() !== '') {
          allMenus.add(menu);
        }
      });
    }
  });
  return allMenus.size;
};

const getBahanPokokSummary = (group) => {
  const bahanSet = new Set();
  group.forEach(item => {
    if (item.bahan_yang_digunakan && Array.isArray(item.bahan_yang_digunakan)) {
      item.bahan_yang_digunakan.forEach(bahan => {
        const namaBahan = typeof bahan === 'string' ? bahan : bahan.nama;
        if (namaBahan && namaBahan.trim() !== '') {
          bahanSet.add(namaBahan);
        }
      });
    }
  });
  return Array.from(bahanSet).sort();
};

const getBahanGlobalSummary = (group) => {
  const bahanMap = new Map();
  group.forEach(item => {
    if (item.bahan_global && Array.isArray(item.bahan_global)) {
      item.bahan_global.forEach(bahan => {
        const nama = bahan.master_bahan_global?.nama_bahan;
        const satuan = bahan.master_bahan_global?.satuan;
        if (nama) {
          const key = `${nama}_${satuan || ''}`;
          if (!bahanMap.has(key)) {
            bahanMap.set(key, { nama, satuan });
          }
        }
      });
    }
  });
  return Array.from(bahanMap.values()).sort((a, b) => a.nama.localeCompare(b.nama));
};

const formatDateLong = (date) => {
  if (!date) return '-';
  try {
    return new Date(date).toLocaleDateString('id-ID', {
      weekday: 'long',
      day: 'numeric',
      month: 'long',
      year: 'numeric',
    });
  } catch (e) {
    return date;
  }
};

const formatDateTime = (date) => {
  if (!date) return '-';
  try {
    return new Date(date).toLocaleString('id-ID', {
      day: 'numeric',
      month: 'short',
      year: 'numeric',
      hour: '2-digit',
      minute: '2-digit',
    });
  } catch (e) {
    return date;
  }
};

onMounted(() => {
  loadTrackingData();
});
</script>

