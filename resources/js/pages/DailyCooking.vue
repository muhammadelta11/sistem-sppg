<template>
  <div class="p-4 space-y-4">
    <div class="flex items-center justify-between mb-4">
      <h2 class="text-lg font-semibold text-gray-900">Record Masak Harian</h2>
      <AndroidButton variant="outline" size="sm" @click="showAddModal = true">
        Tambah Record
      </AndroidButton>
    </div>

    <!-- Filters -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mb-4">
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
      <AndroidButton variant="outline" size="sm" @click="resetFilters">
        Reset Filter
      </AndroidButton>
    </div>

    <div v-if="loading" class="flex justify-center py-8">
      <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
    </div>

    <div v-else-if="records.length === 0" class="text-center py-8 text-gray-500">
      Tidak ada record masak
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
            <h3 class="font-semibold text-gray-900 mb-1">{{ record.menu_item?.dish_name || 'N/A' }}</h3>
            <p class="text-sm text-gray-500 mb-2">{{ formatDate(record.cooking_date) }}</p>
            <div class="grid grid-cols-3 gap-3 mt-3">
              <div>
                <p class="text-xs text-gray-500">Rencana</p>
                <p class="text-sm font-medium">{{ record.planned_portions }} porsi</p>
              </div>
              <div>
                <p class="text-xs text-gray-500">Aktual</p>
                <p class="text-sm font-medium text-blue-600">{{ record.actual_portions }} porsi</p>
              </div>
              <div>
                <p class="text-xs text-gray-500">Sisa</p>
                <p class="text-sm font-bold text-orange-600">{{ record.remaining_portions }} porsi</p>
              </div>
            </div>
            <div v-if="record.notes" class="mt-2">
              <p class="text-xs text-gray-500">Catatan</p>
              <p class="text-sm text-gray-700">{{ record.notes }}</p>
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
      :title="editingRecord ? 'Edit Record Masak' : 'Tambah Record Masak'"
      @close="closeModal"
    >
      <form @submit.prevent="saveRecord" class="space-y-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Masak</label>
          <input
            v-model="form.cooking_date"
            type="date"
            required
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
          />
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Menu Item</label>
          <select
            v-model="form.menu_item_id"
            required
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
          >
            <option value="">Pilih Menu Item</option>
            <option
              v-for="item in menuItems"
              :key="item.id"
              :value="item.id"
            >
              {{ item.dish_name }} - {{ formatDate(item.date) }} ({{ item.meal_type }})
            </option>
          </select>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Porsi Terencana</label>
          <input
            v-model.number="form.planned_portions"
            type="number"
            min="1"
            required
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
          />
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Porsi Aktual</label>
          <input
            v-model.number="form.actual_portions"
            type="number"
            min="0"
            required
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
          />
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Catatan</label>
          <textarea
            v-model="form.notes"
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
const menuItems = ref([]);
const loading = ref(false);
const saving = ref(false);
const showAddModal = ref(false);
const editingRecord = ref(null);
const pagination = ref(null);

const filters = ref({
  date_from: '',
  date_to: '',
});

const form = ref({
  cooking_date: new Date().toISOString().split('T')[0],
  menu_item_id: '',
  planned_portions: 0,
  actual_portions: 0,
  notes: '',
});

const loadMenuItems = async () => {
  try {
    const response = await axios.get('/menu-items');
    menuItems.value = response.data.data || response.data || [];
  } catch (error) {
    console.error('Error loading menu items:', error);
  }
};

const loadRecords = async (page = 1) => {
  loading.value = true;
  try {
    const params = {
      page,
      ...(filters.value.date_from && { date_from: filters.value.date_from }),
      ...(filters.value.date_to && { date_to: filters.value.date_to }),
    };
    const response = await axios.get('/daily-cooking', { params });
    records.value = response.data.data || response.data || [];
    pagination.value = response.data;
  } catch (error) {
    console.error('Error loading records:', error);
    toast.error('Error', 'Gagal memuat record masak');
  } finally {
    loading.value = false;
  }
};

const saveRecord = async () => {
  saving.value = true;
  try {
    if (editingRecord.value) {
      await axios.put(`/daily-cooking/${editingRecord.value.id}`, form.value);
      toast.success('Berhasil', 'Record masak berhasil diupdate');
    } else {
      await axios.post('/daily-cooking', form.value);
      toast.success('Berhasil', 'Record masak berhasil ditambahkan');
    }
    closeModal();
    loadRecords();
  } catch (error) {
    console.error('Error saving record:', error);
    toast.error('Error', error.response?.data?.message || 'Gagal menyimpan record masak');
  } finally {
    saving.value = false;
  }
};

const editRecord = (record) => {
  editingRecord.value = record;
  form.value = {
    cooking_date: record.cooking_date,
    menu_item_id: record.menu_item_id,
    planned_portions: record.planned_portions,
    actual_portions: record.actual_portions,
    notes: record.notes || '',
  };
  showAddModal.value = true;
};

const deleteRecord = async (record) => {
  if (!confirm('Apakah Anda yakin ingin menghapus record ini?')) return;
  
  try {
    await axios.delete(`/daily-cooking/${record.id}`);
    toast.success('Berhasil', 'Record masak berhasil dihapus');
    loadRecords();
  } catch (error) {
    console.error('Error deleting record:', error);
    toast.error('Error', 'Gagal menghapus record masak');
  }
};

const resetFilters = () => {
  filters.value = {
    date_from: '',
    date_to: '',
  };
  loadRecords();
};

const closeModal = () => {
  showAddModal.value = false;
  editingRecord.value = null;
  form.value = {
    cooking_date: new Date().toISOString().split('T')[0],
    menu_item_id: '',
    planned_portions: 0,
    actual_portions: 0,
    notes: '',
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

onMounted(() => {
  loadMenuItems();
  loadRecords();
});
</script>
