<template>
  <div class="space-y-4">
    <div class="flex items-center justify-between mb-4">
      <div>
        <h2 class="text-2xl font-bold text-gray-900">Penggunaan Bahan</h2>
        <p class="text-sm text-gray-600">Input penggunaan bahan dapur untuk masakan</p>
      </div>
      <AndroidButton @click="showForm = true" variant="primary">
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        Tambah Penggunaan
      </AndroidButton>
    </div>

    <!-- Form Modal -->
    <AndroidModal v-model="showForm" title="Tambah Penggunaan Bahan" @close="resetForm" size="lg">
      <form @submit.prevent="submitForm" class="space-y-4">
        <!-- Tanggal Penggunaan -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Penggunaan *</label>
          <AndroidInput 
            v-model="form.tanggal_penggunaan" 
            type="date" 
            required
          />
        </div>

        <!-- Menu Yang Dibuat -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Menu Yang Dibuat *</label>
          <div v-for="(menu, index) in form.menu_yang_dibuat" :key="index" class="flex gap-2 mb-2">
            <AndroidInput 
              v-model="form.menu_yang_dibuat[index]" 
              placeholder="Nama menu"
              class="flex-1"
            />
            <AndroidButton 
              type="button"
              @click="removeMenu(index)"
              variant="outline"
              size="sm"
              v-if="form.menu_yang_dibuat.length > 1"
            >
              Hapus
            </AndroidButton>
          </div>
          <AndroidButton 
            type="button"
            @click="addMenu"
            variant="outline"
            size="sm"
          >
            + Tambah Menu
          </AndroidButton>
        </div>

        <!-- Bahan Yang Digunakan (Bahan Pokok) -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Bahan Yang Digunakan (Bahan Pokok)</label>
          <div v-for="(bahan, index) in form.bahan_yang_digunakan" :key="index" class="flex gap-2 mb-2">
            <AndroidInput 
              v-model="form.bahan_yang_digunakan[index]" 
              placeholder="Nama bahan"
              class="flex-1"
            />
            <AndroidButton 
              type="button"
              @click="removeBahan(index)"
              variant="outline"
              size="sm"
              v-if="form.bahan_yang_digunakan.length > 1"
            >
              Hapus
            </AndroidButton>
          </div>
          <AndroidButton 
            type="button"
            @click="addBahan"
            variant="outline"
            size="sm"
          >
            + Tambah Bahan
          </AndroidButton>
        </div>

        <!-- Bahan Global -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Bahan Global (Dari Stock)</label>
          <div v-for="(bahanGlobal, index) in form.bahan_global" :key="index" class="flex gap-2 mb-2">
            <select 
              v-model="bahanGlobal.stock_bahan_dapur_id"
              class="flex-1 px-3 py-2 border rounded-lg"
              required
            >
              <option value="">Pilih Bahan Global</option>
              <option 
                v-for="stock in availableStock" 
                :key="stock.id" 
                :value="stock.id"
                :disabled="isStockSelected(stock.id, index)"
              >
                {{ stock.master_bahan_global?.nama_bahan }} 
                (Stock: {{ formatNumber(stock.quantity) }} {{ stock.master_bahan_global?.satuan }})
              </option>
            </select>
            <AndroidButton 
              type="button"
              @click="removeBahanGlobal(index)"
              variant="outline"
              size="sm"
              v-if="form.bahan_global.length > 1"
            >
              Hapus
            </AndroidButton>
          </div>
          <AndroidButton 
            type="button"
            @click="addBahanGlobal"
            variant="outline"
            size="sm"
          >
            + Tambah Bahan Global
          </AndroidButton>
        </div>

        <!-- Catatan -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Catatan</label>
          <textarea 
            v-model="form.catatan" 
            rows="3"
            class="w-full px-3 py-2 border rounded-lg"
            placeholder="Catatan tambahan..."
          ></textarea>
        </div>

        <div class="flex gap-2 pt-2">
          <AndroidButton type="button" variant="outline" class="flex-1" @click="resetForm">Batal</AndroidButton>
          <AndroidButton type="submit" variant="primary" class="flex-1" :loading="submitting">Simpan</AndroidButton>
        </div>
      </form>
    </AndroidModal>

    <!-- List Riwayat -->
    <div class="space-y-4">
      <div class="flex gap-2 mb-4">
        <div class="flex-1">
          <label class="block text-xs text-gray-600 mb-1">Filter Berdasarkan Tanggal Penggunaan</label>
          <AndroidInput 
            v-model="filters.tanggal" 
            type="date"
            placeholder="Pilih tanggal untuk filter (kosongkan untuk tampilkan semua)"
            @change="loadData"
            class="w-full"
          />
        </div>
        <div class="flex items-end">
          <AndroidButton @click="clearFilters" variant="outline" size="sm">Reset Filter</AndroidButton>
        </div>
      </div>
      <div v-if="filters.tanggal" class="mb-2">
        <p class="text-xs text-gray-500">
          Menampilkan data untuk tanggal: <strong>{{ formatDate(filters.tanggal) }}</strong>
        </p>
      </div>
      <div v-else class="mb-2">
        <p class="text-xs text-gray-500">
          Menampilkan <strong>semua data</strong> dari semua tanggal
        </p>
      </div>

      <div v-if="loading" class="text-center py-8">
        <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
      </div>

      <div v-else-if="penggunaanList.length === 0" class="text-center py-8 text-gray-500">
        Belum ada data penggunaan bahan
      </div>

      <div v-else class="space-y-3">
        <AndroidCard 
          v-for="item in penggunaanList" 
          :key="item.id" 
          class="p-4"
        >
          <div class="space-y-3">
            <div class="flex items-start justify-between">
              <div>
                <h3 class="font-semibold text-gray-900">
                  {{ formatDate(item.tanggal_penggunaan) }}
                </h3>
                <p class="text-xs text-gray-500 mt-1">
                  Dibuat oleh: {{ item.creator?.name || '-' }} • {{ formatDateTime(item.created_at) }}
                </p>
              </div>
              <div class="flex gap-2">
                <AndroidButton 
                  @click="editItem(item)"
                  variant="outline"
                  size="sm"
                >
                  Edit
                </AndroidButton>
                <AndroidButton 
                  @click="deleteItem(item)"
                  variant="outline"
                  size="sm"
                  class="text-red-600 hover:text-red-700"
                >
                  Hapus
                </AndroidButton>
              </div>
            </div>

            <div v-if="item.menu_yang_dibuat && item.menu_yang_dibuat.length > 0" class="border-t pt-2">
              <p class="text-xs text-gray-500 mb-1">Menu Yang Dibuat:</p>
              <div class="flex flex-wrap gap-2">
                <span 
                  v-for="(menu, idx) in item.menu_yang_dibuat" 
                  :key="idx"
                  class="px-2 py-1 bg-blue-100 text-blue-700 rounded text-sm"
                >
                  {{ menu }}
                </span>
              </div>
            </div>

            <!-- Data Bahan -->
            <div class="border-t pt-2">
              <p class="text-xs font-medium text-gray-700 mb-2">Data Bahan:</p>
              
              <!-- Bahan Pokok -->
              <div v-if="item.bahan_yang_digunakan && item.bahan_yang_digunakan.length > 0" class="mb-3">
                <p class="text-xs text-gray-500 mb-1.5">Bahan Pokok:</p>
                <div class="flex flex-wrap gap-2">
                  <span 
                    v-for="(bahan, idx) in item.bahan_yang_digunakan" 
                    :key="idx"
                    class="px-2.5 py-1 bg-gray-100 text-gray-700 rounded-md text-sm font-medium"
                  >
                    {{ typeof bahan === 'string' ? bahan : bahan.nama }}
                  </span>
                </div>
              </div>
              <div v-else class="mb-3">
                <p class="text-xs text-gray-400 italic">Tidak ada bahan pokok</p>
              </div>

              <!-- Bahan Global -->
              <div v-if="item.bahan_global && item.bahan_global.length > 0">
                <p class="text-xs text-gray-500 mb-1.5">Bahan Global (Dari Stock):</p>
                <div class="flex flex-wrap gap-2">
                  <span 
                    v-for="(bahan, idx) in item.bahan_global" 
                    :key="idx"
                    class="px-2.5 py-1 bg-teal-100 text-teal-700 rounded-md text-sm font-medium"
                  >
                    {{ bahan.master_bahan_global?.nama_bahan || '-' }}
                    <span v-if="bahan.master_bahan_global?.satuan" class="text-xs text-teal-600 ml-1">
                      ({{ bahan.master_bahan_global.satuan }})
                    </span>
                  </span>
                </div>
              </div>
              <div v-else>
                <p class="text-xs text-gray-400 italic">Tidak ada bahan global</p>
              </div>
            </div>

            <div v-if="item.catatan" class="border-t pt-2">
              <p class="text-xs text-gray-500 mb-1">Catatan:</p>
              <p class="text-sm text-gray-700">{{ item.catatan }}</p>
            </div>

            <!-- Debug Info (temporary) -->
            <div v-if="false" class="border-t pt-2 mt-2 text-xs text-gray-400">
              <p>Debug: bahan_yang_digunakan = {{ JSON.stringify(item.bahan_yang_digunakan) }}</p>
              <p>Debug: bahan_global = {{ JSON.stringify(item.bahan_global) }}</p>
            </div>
          </div>
        </AndroidCard>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import axios from 'axios';
import AndroidCard from '../components/AndroidCard.vue';
import AndroidButton from '../components/AndroidButton.vue';
import AndroidInput from '../components/AndroidInput.vue';
import AndroidModal from '../components/AndroidModal.vue';
import { useToastStore } from '../stores/toast';

const toast = useToastStore();

const showForm = ref(false);
const loading = ref(false);
const submitting = ref(false);
const penggunaanList = ref([]);
const stockList = ref([]);
const filters = ref({ tanggal: '' });

const form = ref({
  id: null,
  tanggal_penggunaan: new Date().toISOString().split('T')[0],
  menu_yang_dibuat: [''],
  bahan_yang_digunakan: [''],
  bahan_global: [{ stock_bahan_dapur_id: '' }],
  catatan: '',
});

const availableStock = computed(() => {
  return stockList.value.filter(stock => stock.status === 'ada');
});

const loadData = async () => {
  loading.value = true;
  try {
    const params = {};
    // Hanya kirim filter tanggal jika ada nilai (tidak kosong)
    if (filters.value.tanggal && filters.value.tanggal.trim() !== '') {
      params.tanggal = filters.value.tanggal;
    }
    const res = await axios.get('/penggunaan-bahan', { params });
    const data = res.data?.data || res.data || [];
    penggunaanList.value = Array.isArray(data) ? data : [];
    console.log('Loaded penggunaan data:', {
      count: penggunaanList.value.length,
      data: penggunaanList.value,
      filter: filters.value.tanggal,
      rawResponse: res.data
    });
  } catch (error) {
    console.error('Error loading data:', error);
    toast.error('Error', 'Gagal memuat data penggunaan bahan');
    penggunaanList.value = [];
  } finally {
    loading.value = false;
  }
};

const loadStock = async () => {
  try {
    const res = await axios.get('/stock-bahan-dapur', { params: { status: 'ada' } });
    stockList.value = res.data.data || [];
  } catch (error) {
    console.error('Error loading stock:', error);
  }
};

const addMenu = () => {
  form.value.menu_yang_dibuat.push('');
};

const removeMenu = (index) => {
  form.value.menu_yang_dibuat.splice(index, 1);
};

const addBahan = () => {
  form.value.bahan_yang_digunakan.push('');
};

const removeBahan = (index) => {
  form.value.bahan_yang_digunakan.splice(index, 1);
};

const addBahanGlobal = () => {
  form.value.bahan_global.push({ stock_bahan_dapur_id: '' });
};

const removeBahanGlobal = (index) => {
  form.value.bahan_global.splice(index, 1);
};

const isStockSelected = (stockId, currentIndex) => {
  return form.value.bahan_global.some((bg, idx) => 
    idx !== currentIndex && bg.stock_bahan_dapur_id === stockId
  );
};


const submitForm = async () => {
  // Validation
  if (!form.value.tanggal_penggunaan) {
    toast.error('Error', 'Tanggal penggunaan wajib diisi');
    return;
  }

  const validMenus = form.value.menu_yang_dibuat.filter(m => m.trim() !== '');
  if (validMenus.length === 0) {
    toast.error('Error', 'Minimal 1 menu yang dibuat harus diisi');
    return;
  }

  const validBahanGlobal = form.value.bahan_global.filter(bg => 
    bg.stock_bahan_dapur_id
  );

  submitting.value = true;
  try {
    const payload = {
      tanggal_penggunaan: form.value.tanggal_penggunaan,
      menu_yang_dibuat: validMenus,
      bahan_yang_digunakan: form.value.bahan_yang_digunakan.filter(b => b.trim() !== ''),
      bahan_global: validBahanGlobal.map(bg => ({ stock_bahan_dapur_id: bg.stock_bahan_dapur_id })),
      catatan: form.value.catatan || null,
    };

    if (form.value.id) {
      await axios.put(`/penggunaan-bahan/${form.value.id}`, payload);
      toast.success('Berhasil', 'Penggunaan bahan berhasil diupdate');
    } else {
      await axios.post('/penggunaan-bahan', payload);
      toast.success('Berhasil', 'Penggunaan bahan berhasil disimpan');
    }

    resetForm();
    // Reload data immediately
    await loadData();
  } catch (error) {
    console.error('Error submitting:', error);
    const message = error.response?.data?.message || 'Gagal menyimpan penggunaan bahan';
    toast.error('Error', message);
  } finally {
    submitting.value = false;
  }
};

const editItem = (item) => {
  form.value = {
    id: item.id,
    tanggal_penggunaan: item.tanggal_penggunaan,
    menu_yang_dibuat: item.menu_yang_dibuat && item.menu_yang_dibuat.length > 0 
      ? item.menu_yang_dibuat 
      : [''],
    bahan_yang_digunakan: item.bahan_yang_digunakan && item.bahan_yang_digunakan.length > 0
      ? item.bahan_yang_digunakan.map(b => typeof b === 'string' ? b : b.nama)
      : [''],
    bahan_global: item.bahan_global && item.bahan_global.length > 0
      ? item.bahan_global.map(bg => ({
          stock_bahan_dapur_id: bg.id,
        }))
      : [{ stock_bahan_dapur_id: '' }],
    catatan: item.catatan || '',
  };
  showForm.value = true;
};

const deleteItem = async (item) => {
  if (!confirm(`Hapus penggunaan bahan pada tanggal ${formatDate(item.tanggal_penggunaan)}?`)) {
    return;
  }

  try {
    await axios.delete(`/penggunaan-bahan/${item.id}`);
    toast.success('Berhasil', 'Penggunaan bahan berhasil dihapus');
    await loadData();
  } catch (error) {
    console.error('Error deleting:', error);
    const message = error.response?.data?.message || 'Gagal menghapus penggunaan bahan';
    toast.error('Error', message);
  }
};

const resetForm = () => {
  form.value = {
    id: null,
    tanggal_penggunaan: new Date().toISOString().split('T')[0],
    menu_yang_dibuat: [''],
    bahan_yang_digunakan: [''],
    bahan_global: [{ stock_bahan_dapur_id: '' }],
    catatan: '',
  };
  showForm.value = false;
};

const clearFilters = () => {
  filters.value.tanggal = '';
  loadData();
};

const formatDate = (date) => {
  if (!date) return '-';
  try {
    return new Date(date).toLocaleDateString('id-ID', {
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

const formatNumber = (num) => {
  if (!num && num !== 0) return '0';
  return new Intl.NumberFormat('id-ID', {
    minimumFractionDigits: 0,
    maximumFractionDigits: 2,
  }).format(num);
};

onMounted(async () => {
  await loadStock();
  await loadData();
});
</script>
