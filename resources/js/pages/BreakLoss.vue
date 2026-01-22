<template>
  <div class="p-4 space-y-4">
    <div class="flex items-center justify-between mb-4">
      <h2 class="text-lg font-semibold text-gray-900">Record Break/Loss</h2>
      <AndroidButton variant="outline" size="sm" @click="showAddModal = true">
        Tambah Record
      </AndroidButton>
    </div>

    <!-- Filters -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-3 mb-4">
      <input
        v-model="filters.date_from"
        type="date"
        placeholder="Dari Tanggal"
        class="px-4 py-2 bg-white border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
        @change="loadRecords"
      />
      <input
        v-model="filters.date_to"
        type="date"
        placeholder="Sampai Tanggal"
        class="px-4 py-2 bg-white border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
        @change="loadRecords"
      />
      <select
        v-model="filters.type"
        class="px-4 py-2 bg-white border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
        @change="loadRecords"
      >
        <option value="">Semua Tipe</option>
        <option value="break">Break</option>
        <option value="loss">Loss</option>
        <option value="expired">Expired</option>
        <option value="damaged">Damaged</option>
      </select>
      <AndroidButton variant="outline" size="sm" @click="resetFilters">
        Reset Filter
      </AndroidButton>
    </div>

    <div v-if="loading" class="flex justify-center py-8">
      <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
    </div>

    <div v-else-if="records.length === 0" class="text-center py-8 text-gray-500">
      Tidak ada record break/loss
    </div>

    <div v-else class="space-y-3">
      <AndroidCard
        v-for="record in records"
        :key="record.id"
        clickable
        class="p-4"
        @click="editRecord(record)"
      >
        <div class="flex items-start justify-between">
          <div class="flex-1">
            <div class="flex items-center gap-2 mb-1">
              <h3 class="font-semibold text-gray-900">{{ record.raw_material?.name || 'N/A' }}</h3>
              <span class="px-2 py-1 text-xs rounded-full" :class="getTypeClass(record.type)">
                {{ getTypeLabel(record.type) }}
              </span>
            </div>
            <p class="text-sm text-gray-500 mb-2">{{ formatDate(record.record_date) }}</p>
            <div class="grid grid-cols-2 gap-3 mt-3">
              <div>
                <p class="text-xs text-gray-500">Jumlah</p>
                <p class="text-sm font-medium">{{ record.quantity }} {{ record.unit }}</p>
              </div>
              <div v-if="record.estimated_value">
                <p class="text-xs text-gray-500">Nilai Estimasi</p>
                <p class="text-sm font-bold text-red-600">{{ formatCurrency(record.estimated_value) }}</p>
              </div>
            </div>
            <div v-if="record.reason" class="mt-2">
              <p class="text-xs text-gray-500">Alasan</p>
              <p class="text-sm text-gray-700">{{ record.reason }}</p>
            </div>
          </div>
          <div class="ml-4 flex gap-2">
            <button
              @click.stop="editRecord(record)"
              class="p-2 text-blue-600 hover:bg-blue-50 rounded"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
              </svg>
            </button>
            <button
              @click.stop="deleteRecord(record)"
              class="p-2 text-red-600 hover:bg-red-50 rounded"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
              </svg>
            </button>
          </div>
        </div>
      </AndroidCard>
    </div>

    <!-- Pagination -->
    <div v-if="pagination && pagination.last_page > 1" class="flex justify-center gap-2 mt-4">
      <AndroidButton
        variant="outline"
        size="sm"
        :disabled="pagination.current_page === 1"
        @click="loadRecords(pagination.current_page - 1)"
      >
        Previous
      </AndroidButton>
      <span class="px-4 py-2 text-sm text-gray-600">
        Page {{ pagination.current_page }} of {{ pagination.last_page }}
      </span>
      <AndroidButton
        variant="outline"
        size="sm"
        :disabled="pagination.current_page === pagination.last_page"
        @click="loadRecords(pagination.current_page + 1)"
      >
        Next
      </AndroidButton>
    </div>

    <!-- Add/Edit Modal -->
    <AndroidModal
      v-model="showAddModal"
      :title="editingRecord ? 'Edit Record Break/Loss' : 'Tambah Record Break/Loss'"
      @close="closeModal"
    >
      <form @submit.prevent="saveRecord" class="space-y-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal</label>
          <input
            v-model="form.record_date"
            type="date"
            required
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
          />
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Bahan Baku</label>
          <select
            v-model="form.raw_material_id"
            required
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            @change="updateUnit"
          >
            <option value="">Pilih Bahan Baku</option>
            <option
              v-for="material in rawMaterials"
              :key="material.id"
              :value="material.id"
            >
              {{ material.name }} ({{ material.code }})
            </option>
          </select>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Tipe</label>
          <select
            v-model="form.type"
            required
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
          >
            <option value="break">Break</option>
            <option value="loss">Loss</option>
            <option value="expired">Expired</option>
            <option value="damaged">Damaged</option>
          </select>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah</label>
          <input
            v-model.number="form.quantity"
            type="number"
            step="0.01"
            min="0.01"
            required
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
          />
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Unit</label>
          <input
            v-model="form.unit"
            type="text"
            required
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
          />
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Nilai Estimasi (Rp)</label>
          <input
            v-model.number="form.estimated_value"
            type="number"
            min="0"
            step="0.01"
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
          />
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Alasan</label>
          <textarea
            v-model="form.reason"
            rows="3"
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
          ></textarea>
        </div>

        <div class="flex gap-2 justify-end">
          <AndroidButton variant="outline" @click="closeModal">Batal</AndroidButton>
          <AndroidButton type="submit" :loading="saving">Simpan</AndroidButton>
        </div>
      </form>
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

const records = ref([]);
const rawMaterials = ref([]);
const loading = ref(false);
const saving = ref(false);
const showAddModal = ref(false);
const editingRecord = ref(null);
const pagination = ref(null);

const filters = ref({
  date_from: '',
  date_to: '',
  type: '',
});

const form = ref({
  record_date: new Date().toISOString().split('T')[0],
  raw_material_id: '',
  quantity: 0,
  unit: '',
  type: 'break',
  estimated_value: 0,
  reason: '',
});

const loadRawMaterials = async () => {
  try {
    const response = await axios.get('/raw-materials');
    rawMaterials.value = response.data.data || response.data || [];
  } catch (error) {
    console.error('Error loading raw materials:', error);
  }
};

const loadRecords = async (page = 1) => {
  loading.value = true;
  try {
    const params = {
      page,
      ...(filters.value.date_from && { date_from: filters.value.date_from }),
      ...(filters.value.date_to && { date_to: filters.value.date_to }),
      ...(filters.value.type && { type: filters.value.type }),
    };
    const response = await axios.get('/break-loss', { params });
    records.value = response.data.data || response.data || [];
    pagination.value = response.data;
  } catch (error) {
    console.error('Error loading records:', error);
    toast.error('Error', 'Gagal memuat record break/loss');
  } finally {
    loading.value = false;
  }
};

const updateUnit = () => {
  const material = rawMaterials.value.find(m => m.id === form.value.raw_material_id);
  if (material) {
    form.value.unit = material.unit;
  }
};

const saveRecord = async () => {
  saving.value = true;
  try {
    if (editingRecord.value) {
      await axios.put(`/break-loss/${editingRecord.value.id}`, form.value);
      toast.success('Berhasil', 'Record break/loss berhasil diupdate');
    } else {
      await axios.post('/break-loss', form.value);
      toast.success('Berhasil', 'Record break/loss berhasil ditambahkan');
    }
    closeModal();
    loadRecords();
  } catch (error) {
    console.error('Error saving record:', error);
    toast.error('Error', error.response?.data?.message || 'Gagal menyimpan record break/loss');
  } finally {
    saving.value = false;
  }
};

const editRecord = (record) => {
  editingRecord.value = record;
  form.value = {
    record_date: record.record_date,
    raw_material_id: record.raw_material_id,
    quantity: record.quantity,
    unit: record.unit,
    type: record.type,
    estimated_value: record.estimated_value || 0,
    reason: record.reason || '',
  };
  showAddModal.value = true;
};

const deleteRecord = async (record) => {
  if (!confirm('Apakah Anda yakin ingin menghapus record ini?')) return;
  
  try {
    await axios.delete(`/break-loss/${record.id}`);
    toast.success('Berhasil', 'Record break/loss berhasil dihapus');
    loadRecords();
  } catch (error) {
    console.error('Error deleting record:', error);
    toast.error('Error', 'Gagal menghapus record break/loss');
  }
};

const resetFilters = () => {
  filters.value = {
    date_from: '',
    date_to: '',
    type: '',
  };
  loadRecords();
};

const closeModal = () => {
  showAddModal.value = false;
  editingRecord.value = null;
  form.value = {
    record_date: new Date().toISOString().split('T')[0],
    raw_material_id: '',
    quantity: 0,
    unit: '',
    type: 'break',
    estimated_value: 0,
    reason: '',
  };
};

const formatDate = (date) => {
  if (!date) return '-';
  try {
    return new Date(date).toLocaleDateString('id-ID', {
      day: 'numeric',
      month: 'long',
      year: 'numeric'
    });
  } catch (e) {
    return date;
  }
};

const formatCurrency = (amount) => {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0
  }).format(amount || 0);
};

const getTypeLabel = (type) => {
  const labels = {
    break: 'Break',
    loss: 'Loss',
    expired: 'Kedaluwarsa',
    damaged: 'Rusak',
  };
  return labels[type] || type;
};

const getTypeClass = (type) => {
  const classes = {
    break: 'bg-yellow-100 text-yellow-700',
    loss: 'bg-orange-100 text-orange-700',
    expired: 'bg-red-100 text-red-700',
    damaged: 'bg-gray-100 text-gray-700',
  };
  return classes[type] || 'bg-gray-100 text-gray-700';
};

onMounted(() => {
  loadRawMaterials();
  loadRecords();
});
</script>
