<template>
  <div class="space-y-4">
    <!-- Form Input Stock Baru -->
    <AndroidCard class="p-4 bg-gray-50">
      <h3 class="font-semibold text-gray-900 mb-4">Input Stock Bahan Masuk</h3>
      <form @submit.prevent="saveStock" class="grid grid-cols-1 md:grid-cols-4 gap-3">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Bahan *</label>
          <select 
            v-model="form.master_bahan_global_id" 
            required 
            class="w-full px-3 py-2 border rounded-lg"
            @change="onBahanSelected"
          >
            <option value="">-- Pilih Bahan --</option>
            <option v-for="material in masterMaterials" :key="material.id" :value="material.id">
              {{ material.nama_bahan }}
            </option>
          </select>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah *</label>
          <AndroidInput 
            v-model.number="form.quantity" 
            type="number" 
            step="0.01" 
            min="0" 
            required 
            placeholder="0"
          />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Satuan</label>
          <input 
            :value="selectedBahanSatuan" 
            disabled
            class="w-full px-3 py-2 border rounded-lg bg-gray-100 text-gray-600"
          />
        </div>
        <div class="flex items-end">
          <AndroidButton 
            type="submit" 
            variant="primary" 
            size="sm" 
            :loading="saving"
            class="w-full"
          >
            Simpan
          </AndroidButton>
        </div>
      </form>
    </AndroidCard>

    <!-- Filter -->
    <div class="flex gap-2">
      <AndroidInput v-model="filters.search" placeholder="Cari bahan..." @input="loadData" class="flex-1" />
      <select v-model="filters.status" @change="loadData" class="px-3 py-2 border rounded-lg">
        <option value="">Semua Status</option>
        <option value="ada">Ada</option>
        <option value="hampir_habis">Hampir Habis</option>
        <option value="habis">Habis</option>
      </select>
    </div>

    <!-- List Stock -->
    <div v-if="loading" class="text-center py-8">
      <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
    </div>

    <div v-else-if="stocks.length === 0" class="text-center py-8 text-gray-500">
      Belum ada stock bahan. Silakan input stock terlebih dahulu.
    </div>

    <div v-else class="space-y-3">
      <AndroidCard 
        v-for="stock in filteredStocks" 
        :key="stock.id" 
        class="p-4"
        :class="getCardClass(stock.status)"
      >
        <div class="flex items-start justify-between">
          <div class="flex-1">
            <h3 class="font-semibold text-gray-900">{{ stock.master_bahan_global?.nama_bahan || '-' }}</h3>
            <div class="mt-2 grid grid-cols-3 gap-4">
              <div>
                <p class="text-xs text-gray-500">Stock</p>
                <p class="text-sm font-medium text-gray-900">
                  {{ formatNumber(stock.quantity) }} {{ stock.master_bahan_global?.satuan || '-' }}
                </p>
              </div>
              <div>
                <p class="text-xs text-gray-500">Status</p>
                <span 
                  class="inline-block px-3 py-1 text-sm font-medium rounded-full"
                  :class="getStatusClass(stock.status)"
                >
                  {{ getStatusLabel(stock.status) }}
                </span>
              </div>
              <div>
                <p class="text-xs text-gray-500">Ubah Status</p>
                <select 
                  v-model="stock.formStatus" 
                  @change="updateStatus(stock)"
                  class="w-full px-2 py-1 border rounded text-sm"
                  :disabled="stock.updatingStatus"
                >
                  <option value="ada">Ada</option>
                  <option value="hampir_habis">Hampir Habis</option>
                  <option value="habis">Habis</option>
                </select>
              </div>
            </div>
            <p v-if="stock.notes" class="text-xs text-gray-500 mt-2">{{ stock.notes }}</p>
            <p class="text-xs text-gray-400 mt-2">
              Dibuat: {{ formatDate(stock.created_at) }}
              <span v-if="stock.updated_at !== stock.created_at">
                • Update: {{ formatDate(stock.updated_at) }}
              </span>
            </p>
          </div>
        </div>
      </AndroidCard>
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
const stocks = ref([]);
const masterMaterials = ref([]);
const loading = ref(false);
const saving = ref(false);
const currentUser = ref(null);

const filters = ref({ search: '', status: '' });
const form = ref({
  master_bahan_global_id: '',
  quantity: null,
});


const selectedBahanSatuan = computed(() => {
  if (!form.value.master_bahan_global_id) return '';
  const material = masterMaterials.value.find(m => m.id === form.value.master_bahan_global_id);
  return material?.satuan || '';
});

const filteredStocks = computed(() => {
  let result = stocks.value;

  if (filters.value.search) {
    const search = filters.value.search.toLowerCase();
    result = result.filter(s => 
      s.master_bahan_global?.nama_bahan?.toLowerCase().includes(search)
    );
  }

  if (filters.value.status) {
    result = result.filter(s => s.status === filters.value.status);
  }

  return result;
});


const loadData = async () => {
  loading.value = true;
  try {
    // Load master materials
    const materialsRes = await axios.get('/master-bahan-global');
    masterMaterials.value = materialsRes.data.data || [];

    // Load stocks
    const stocksRes = await axios.get('/stock-bahan-dapur');
    const stocksData = stocksRes.data.data || [];
    
    // Add formStatus for inline editing
    stocks.value = stocksData.map(stock => ({
      ...stock,
      formStatus: stock.status,
      updatingStatus: false,
    }));
  } catch (error) {
    console.error('Error loading data:', error);
    toast.error('Error', 'Gagal memuat data');
  } finally {
    loading.value = false;
  }
};

const onBahanSelected = () => {
  // Reset quantity when bahan changes
  form.value.quantity = null;
};

const saveStock = async () => {
  if (!form.value.master_bahan_global_id || !form.value.quantity || form.value.quantity <= 0) {
    toast.error('Error', 'Pilih bahan dan isi jumlah yang valid');
    return;
  }

  saving.value = true;
  try {
    const payload = {
      master_bahan_global_id: form.value.master_bahan_global_id,
      quantity: parseFloat(form.value.quantity),
      status: 'ada', // Default status
    };

    await axios.post('/stock-bahan-dapur', payload);
    toast.success('Berhasil', 'Stock bahan berhasil ditambahkan');

    // Reset form
    form.value = {
      master_bahan_global_id: '',
      quantity: null,
    };

    await loadData();
  } catch (error) {
    console.error('Error saving stock:', error);
    const message = error.response?.data?.message || 'Gagal menyimpan data';
    toast.error('Error', message);
  } finally {
    saving.value = false;
  }
};

const updateStatus = async (stock) => {
  if (stock.status === stock.formStatus) return;

  stock.updatingStatus = true;
  try {
    await axios.put(`/stock-bahan-dapur/${stock.id}`, {
      status: stock.formStatus,
    });
    toast.success('Berhasil', 'Status berhasil diupdate');
    stock.status = stock.formStatus;
    await loadData();
  } catch (error) {
    console.error('Error updating status:', error);
    stock.formStatus = stock.status; // Revert on error
    const message = error.response?.data?.message || 'Gagal mengupdate status';
    toast.error('Error', message);
  } finally {
    stock.updatingStatus = false;
  }
};


const getStatusClass = (status) => {
  const classes = {
    'ada': 'bg-green-100 text-green-700',
    'hampir_habis': 'bg-yellow-100 text-yellow-700',
    'habis': 'bg-red-100 text-red-700',
  };
  return classes[status] || 'bg-gray-100 text-gray-700';
};

const getStatusLabel = (status) => {
  const labels = {
    'ada': 'Ada',
    'hampir_habis': 'Hampir Habis',
    'habis': 'Habis',
  };
  return labels[status] || status;
};

const getCardClass = (status) => {
  if (status === 'habis') return 'border-l-4 border-l-red-500';
  if (status === 'hampir_habis') return 'border-l-4 border-l-yellow-500';
  return '';
};

const formatNumber = (num) => {
  if (!num && num !== 0) return '0';
  return new Intl.NumberFormat('id-ID', {
    minimumFractionDigits: 0,
    maximumFractionDigits: 2,
  }).format(num);
};

const formatDate = (date) => {
  if (!date) return '-';
  try {
    return new Date(date).toLocaleDateString('id-ID', {
      day: 'numeric',
      month: 'short',
      year: 'numeric',
    });
  } catch (e) {
    return date;
  }
};

const loadCurrentUser = async () => {
  try {
    const res = await axios.get('/auth/user');
    currentUser.value = res.data.user || res.data.data || res.data;
  } catch (error) {
    console.error('Error loading user:', error);
  }
};

onMounted(async () => {
  await loadCurrentUser();
  await loadData();
});
</script>
