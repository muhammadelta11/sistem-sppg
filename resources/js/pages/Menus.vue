<template>
  <div class="p-4 space-y-4">
    <!-- Tabs -->
    <div class="mb-6">
      <div class="border-b border-gray-200">
        <nav class="-mb-px flex space-x-8">
          <button
            @click="activeTab = 'daily'"
            :class="[
              'py-4 px-1 border-b-2 font-medium text-sm',
              activeTab === 'daily'
                ? 'border-blue-500 text-blue-600'
                : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'
            ]"
          >
            Menu Harian
          </button>
          <button
            @click="activeTab = 'plan'"
            :class="[
              'py-4 px-1 border-b-2 font-medium text-sm',
              activeTab === 'plan'
                ? 'border-blue-500 text-blue-600'
                : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'
            ]"
          >
            Menu Plan
          </button>
        </nav>
      </div>
    </div>

    <!-- Tab: Menu Harian -->
    <DailyMenus v-if="activeTab === 'daily'" />

    <!-- Tab: Menu Plan -->
    <div v-if="activeTab === 'plan'">
    <!-- Header -->
    <div class="flex items-center justify-between">
      <h2 class="text-xl font-bold text-gray-900">Menu Plan</h2>
      <AndroidButton @click="showModal = true" variant="primary" size="sm">
        <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        Tambah Menu
      </AndroidButton>
    </div>
    </div>

    <!-- Filters (Menu Plan) -->
    <div v-if="activeTab === 'plan'" class="flex gap-2">
      <select v-model="filters.status" @change="loadData" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg">
        <option value="">Semua Status</option>
        <option value="draft">Draft</option>
        <option value="active">Active</option>
        <option value="completed">Completed</option>
      </select>
      <AndroidInput
        v-model="filters.search"
        placeholder="Cari menu..."
        @input="loadData"
        class="flex-1"
      />
    </div>

    <!-- List (Menu Plan) -->
    <div v-if="activeTab === 'plan' && loading" class="text-center py-8">
      <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
    </div>

    <div v-else-if="activeTab === 'plan' && menus.length === 0" class="text-center py-8 text-gray-500">
      Belum ada menu plan. Klik "Tambah Menu" untuk membuat.
    </div>

    <div v-else-if="activeTab === 'plan'" class="space-y-3">
      <AndroidCard
        v-for="menu in menus"
        :key="menu.id"
        clickable
        @click="viewDetail(menu)"
        class="p-4"
      >
        <div class="flex items-start justify-between">
          <div class="flex-1">
            <h3 class="font-semibold text-gray-900">{{ menu.name }}</h3>
            <p class="text-sm text-gray-600 mt-1">
              {{ getTypeLabel(menu.type) }} • 
              {{ formatDate(menu.start_date) }} - {{ formatDate(menu.end_date) }}
            </p>
            <p class="text-xs text-gray-500 mt-1">
              {{ menu.items?.length || 0 }} menu items
            </p>
          </div>
          <div class="flex items-center gap-2">
            <span
              :class="{
                'bg-gray-100 text-gray-700': menu.status === 'draft',
                'bg-green-100 text-green-700': menu.status === 'active',
                'bg-blue-100 text-blue-700': menu.status === 'completed'
              }"
              class="px-2 py-1 text-xs rounded-full"
            >
              {{ getStatusLabel(menu.status) }}
            </span>
            <button
              @click.stop="editMenu(menu)"
              class="p-1 text-blue-600 hover:bg-blue-50 rounded"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
              </svg>
            </button>
            <button
              @click.stop="deleteMenu(menu.id)"
              class="p-1 text-red-600 hover:bg-red-50 rounded"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
              </svg>
            </button>
          </div>
        </div>
      </AndroidCard>
    </div>

    <!-- Detail Modal (Menu Plan) -->
    <AndroidModal v-if="activeTab === 'plan'" v-model="showDetailModal" :title="selectedMenu?.name || 'Detail Menu'" @close="closeDetailModal">
      <div v-if="selectedMenu" class="space-y-4">
        <!-- Menu Info -->
        <div class="space-y-2">
          <div>
            <p class="text-xs text-gray-500">Tipe</p>
            <p class="text-sm font-medium">{{ getTypeLabel(selectedMenu.type) }}</p>
          </div>
          <div>
            <p class="text-xs text-gray-500">Periode</p>
            <p class="text-sm font-medium">
              {{ formatDate(selectedMenu.start_date) }} - {{ formatDate(selectedMenu.end_date) }}
            </p>
          </div>
          <div>
            <p class="text-xs text-gray-500">Status</p>
            <span
              :class="{
                'bg-gray-100 text-gray-700': selectedMenu.status === 'draft',
                'bg-green-100 text-green-700': selectedMenu.status === 'active',
                'bg-blue-100 text-blue-700': selectedMenu.status === 'completed'
              }"
              class="px-2 py-1 text-xs rounded-full inline-block"
            >
              {{ getStatusLabel(selectedMenu.status) }}
            </span>
          </div>
          <div v-if="selectedMenu.notes">
            <p class="text-xs text-gray-500">Catatan</p>
            <p class="text-sm text-gray-700">{{ selectedMenu.notes }}</p>
          </div>
        </div>

        <!-- Menu Items -->
        <div>
          <h4 class="text-sm font-semibold text-gray-900 mb-3">Menu Items ({{ selectedMenu.items?.length || 0 }})</h4>
          <div v-if="loadingDetail" class="text-center py-4">
            <div class="inline-block animate-spin rounded-full h-6 w-6 border-b-2 border-blue-600"></div>
          </div>
          <div v-else-if="!selectedMenu.items || selectedMenu.items.length === 0" class="text-center py-4 text-gray-500 text-sm">
            Belum ada menu items
          </div>
          <div v-else class="space-y-3">
            <AndroidCard
              v-for="item in selectedMenu.items"
              :key="item.id"
              class="p-3"
            >
              <div class="flex items-start justify-between mb-2">
                <div class="flex-1">
                  <h5 class="font-medium text-gray-900">{{ item.dish_name || item.name }}</h5>
                  <p class="text-xs text-gray-500 mt-1">{{ formatDate(item.date) }}</p>
                  <p class="text-xs text-gray-500">Porsi: {{ item.portions || 0 }}</p>
                </div>
              </div>
              <!-- Raw Materials -->
              <div v-if="item.raw_materials && item.raw_materials.length > 0" class="mt-2 pt-2 border-t border-gray-100">
                <p class="text-xs font-medium text-gray-700 mb-1">Bahan Baku:</p>
                <ul class="space-y-1">
                  <li
                    v-for="rm in item.raw_materials"
                    :key="rm.id"
                    class="text-xs text-gray-600 flex items-center justify-between"
                  >
                    <span>{{ rm.name }}</span>
                    <span class="text-gray-500">
                      {{ rm.pivot?.quantity_per_portion || 0 }} {{ rm.unit || '' }} per porsi
                    </span>
                  </li>
                </ul>
              </div>
            </AndroidCard>
          </div>
        </div>
      </div>
    </AndroidModal>

    <!-- Modal Form (Menu Plan) -->
    <AndroidModal v-if="activeTab === 'plan'" v-model="showModal" :title="editingMenu ? 'Edit Menu' : 'Tambah Menu'" @close="resetForm">
      <form @submit.prevent="saveMenu" class="space-y-4">
        <AndroidInput
          v-model="form.name"
          label="Nama Menu"
          required
          placeholder="Menu Mingguan Januari 2024"
        />
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Tipe</label>
          <select v-model="form.type" required class="w-full px-3 py-2 border border-gray-300 rounded-lg">
            <option value="">Pilih Tipe</option>
            <option value="daily">Harian</option>
            <option value="weekly">Mingguan</option>
            <option value="monthly">Bulanan</option>
          </select>
        </div>
        <div class="grid grid-cols-2 gap-2">
          <AndroidInput
            v-model="form.start_date"
            label="Tanggal Mulai"
            type="date"
            required
          />
          <AndroidInput
            v-model="form.end_date"
            label="Tanggal Akhir"
            type="date"
            required
          />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
          <select v-model="form.status" required class="w-full px-3 py-2 border border-gray-300 rounded-lg">
            <option value="draft">Draft</option>
            <option value="active">Active</option>
            <option value="completed">Completed</option>
          </select>
        </div>
        <AndroidInput
          v-model="form.notes"
          label="Catatan"
          type="textarea"
          placeholder="Catatan tambahan..."
        />
        <div class="flex gap-2 pt-4">
          <AndroidButton type="button" variant="outline" @click="showModal = false" class="flex-1">
            Batal
          </AndroidButton>
          <AndroidButton type="submit" variant="primary" :loading="saving" class="flex-1">
            Simpan
          </AndroidButton>
        </div>
      </form>
    </AndroidModal>
  </div>
</template>

<script setup>
import { ref, onMounted, watch } from 'vue';
import axios from 'axios';
import AndroidCard from '../components/AndroidCard.vue';
import AndroidButton from '../components/AndroidButton.vue';
import AndroidInput from '../components/AndroidInput.vue';
import AndroidModal from '../components/AndroidModal.vue';
import DailyMenus from './DailyMenus.vue';
import { useToastStore } from '../stores/toast';

const toast = useToastStore();

// Tab management
const activeTab = ref('daily'); // Default to daily menu

const menus = ref([]);
const loading = ref(false);
const saving = ref(false);
const showModal = ref(false);
const showDetailModal = ref(false);
const editingMenu = ref(null);
const selectedMenu = ref(null);
const loadingDetail = ref(false);

const filters = ref({
  status: '',
  search: ''
});

const form = ref({
  name: '',
  type: '',
  start_date: '',
  end_date: '',
  status: 'draft',
  notes: ''
});

const loadData = async () => {
  if (activeTab.value !== 'plan') return; // Only load if on plan tab
  
  loading.value = true;
  try {
    const params = {};
    if (filters.value.status) params.status = filters.value.status;
    
    const response = await axios.get('/menus', { params });
    // Handle response format: {success: true, data: [...]} or direct array
    let menuData = response.data.data || response.data || [];
    
    // Ensure it's an array
    if (!Array.isArray(menuData)) {
      menuData = [];
    }
    
    // Filter by search if provided
    if (filters.value.search) {
      menuData = menuData.filter(m => 
        m.name && m.name.toLowerCase().includes(filters.value.search.toLowerCase())
      );
    }
    
    menus.value = menuData;
  } catch (error) {
    console.error('Error loading menus:', error);
    toast.error('Error', error.response?.data?.message || 'Gagal memuat data');
  } finally {
    loading.value = false;
  }
};

const saveMenu = async () => {
  saving.value = true;
  try {
    if (editingMenu.value && editingMenu.value.id) {
      await axios.put(`/menus/${editingMenu.value.id}`, form.value);
      toast.success('Berhasil', 'Menu berhasil diupdate');
    } else {
      await axios.post('/menus', form.value);
      toast.success('Berhasil', 'Menu berhasil ditambahkan');
    }
    showModal.value = false;
    resetForm();
    loadData();
  } catch (error) {
    toast.error('Error', error.response?.data?.message || 'Gagal menyimpan');
  } finally {
    saving.value = false;
  }
};

const editMenu = (menu) => {
  if (!menu || !menu.id) {
    toast.error('Error', 'Data menu tidak valid');
    return;
  }
  editingMenu.value = { ...menu };
  form.value = {
    name: menu.name,
    type: menu.type,
    start_date: menu.start_date,
    end_date: menu.end_date,
    status: menu.status,
    notes: menu.notes || ''
  };
  showModal.value = true;
};

const deleteMenu = async (id) => {
  if (!confirm('Yakin ingin menghapus menu ini?')) return;
  
  try {
    await axios.delete(`/menus/${id}`);
    toast.success('Berhasil', 'Menu berhasil dihapus');
    loadData();
  } catch (error) {
    toast.error('Error', 'Gagal menghapus');
  }
};

const viewDetail = async (menu) => {
  if (!menu || !menu.id) {
    toast.error('Error', 'Data menu tidak valid');
    return;
  }

  selectedMenu.value = menu;
  showDetailModal.value = true;
  loadingDetail.value = true;

  try {
    // Fetch full menu details with items and raw materials
    const response = await axios.get(`/menus/${menu.id}`);
    const menuData = response.data.data || response.data;
    
    // Ensure items array exists
    if (menuData.items && Array.isArray(menuData.items)) {
      selectedMenu.value = menuData;
    } else {
      // If items not loaded, try to load them separately
      const itemsResponse = await axios.get('/menu-items', {
        params: { menu_id: menu.id }
      });
      const items = itemsResponse.data.data || itemsResponse.data || [];
      selectedMenu.value = {
        ...menuData,
        items: Array.isArray(items) ? items : []
      };
    }
  } catch (error) {
    console.error('Error loading menu detail:', error);
    toast.error('Error', 'Gagal memuat detail menu');
    // Still show basic info even if detail load fails
    selectedMenu.value = menu;
  } finally {
    loadingDetail.value = false;
  }
};

const closeDetailModal = () => {
  showDetailModal.value = false;
  selectedMenu.value = null;
};

const resetForm = () => {
  form.value = {
    name: '',
    type: '',
    start_date: '',
    end_date: '',
    status: 'draft',
    notes: ''
  };
  editingMenu.value = null;
};

const getTypeLabel = (type) => {
  const labels = {
    daily: 'Harian',
    weekly: 'Mingguan',
    monthly: 'Bulanan'
  };
  return labels[type] || type;
};

const getStatusLabel = (status) => {
  const labels = {
    draft: 'Draft',
    active: 'Aktif',
    completed: 'Selesai'
  };
  return labels[status] || status;
};

const formatDate = (date) => {
  return new Date(date).toLocaleDateString('id-ID', {
    day: 'numeric',
    month: 'short',
    year: 'numeric'
  });
};

// Watch activeTab to load data when switching tabs
watch(activeTab, (newTab) => {
  if (newTab === 'plan') {
    loadData();
  }
});

onMounted(() => {
  // Load menu plan data only if on plan tab
  if (activeTab.value === 'plan') {
  loadData();
  }
});
</script>
