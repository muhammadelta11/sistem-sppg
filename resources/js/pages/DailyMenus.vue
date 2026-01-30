<template>
  <div class="p-4 space-y-4">
    <!-- Header -->
    <div class="flex items-center justify-between">
      <div>
        <h2 class="text-xl font-bold text-gray-900">Menu Harian</h2>
        <p class="text-sm text-gray-600 mt-1">Input menu harian per kategori penerima manfaat</p>
      </div>
      <AndroidButton 
        v-if="canCreate" 
        @click="handleAddClick" 
        variant="primary" 
        size="sm"
      >
        <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        Tambah Menu
      </AndroidButton>
    </div>

    <!-- Filters -->
    <div class="flex gap-2">
      <input
        v-model="filters.date"
        type="date"
        @change="loadData"
        class="px-3 py-2 border border-gray-300 rounded-lg"
      />
      <select 
        v-model="filters.recipient_category" 
        @change="loadData" 
        class="px-3 py-2 border border-gray-300 rounded-lg"
      >
        <option value="">Semua Kategori</option>
        <option v-for="cat in availableCategories" :key="cat.category" :value="cat.category">
          {{ cat.label }} ({{ cat.total_count }} penerima)
        </option>
      </select>
      <AndroidInput
        v-model="filters.search"
        placeholder="Cari menu..."
        @input="loadData"
        class="flex-1"
      />
    </div>

    <!-- Summary Card -->
    <div v-if="summary" class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4">
      <AndroidCard class="p-4">
        <p class="text-xs text-gray-500 mb-1">Total Menu Hari Ini</p>
        <p class="text-2xl font-bold text-blue-600">{{ summary.today_count || 0 }}</p>
      </AndroidCard>
      <AndroidCard class="p-4">
        <p class="text-xs text-gray-500 mb-1">Total Menu Minggu Ini</p>
        <p class="text-2xl font-bold text-green-600">{{ summary.week_count || 0 }}</p>
      </AndroidCard>
      <AndroidCard class="p-4">
        <p class="text-xs text-gray-500 mb-1">Total Bahan Baku Hari Ini</p>
        <p class="text-2xl font-bold text-purple-600">{{ formatQuantity(summary.today_raw_materials || 0) }}</p>
      </AndroidCard>
      <AndroidCard class="p-4">
        <p class="text-xs text-gray-500 mb-1">Kategori Terisi</p>
        <p class="text-2xl font-bold text-orange-600">{{ summary.categories_count || 0 }}</p>
      </AndroidCard>
    </div>

    <!-- Loading -->
    <div v-if="loading" class="text-center py-8">
      <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
    </div>

    <!-- Empty State -->
    <div v-else-if="menus.length === 0" class="text-center py-12 bg-gray-50 rounded-lg">
      <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
      </svg>
      <p class="text-gray-500 font-medium">Belum ada menu harian</p>
      <p class="text-sm text-gray-400 mt-1" v-if="canCreate">Klik tombol "Tambah Menu" untuk menambahkan menu harian</p>
    </div>

    <!-- List -->
    <div v-else class="space-y-3">
      <AndroidCard
        v-for="menu in menus"
        :key="menu.id"
        class="p-4"
      >
        <div class="flex items-start justify-between">
          <div class="flex-1">
            <div class="flex items-center gap-2 mb-2">
              <h3 class="font-semibold text-gray-900">{{ menu.menu_name }}</h3>
              <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-700">
                {{ getCategoryLabel(menu.recipient_category) }}
              </span>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mt-3">
              <div>
                <p class="text-xs text-gray-500">Tanggal</p>
                <p class="text-sm font-medium text-gray-900">{{ formatDate(menu.menu_date) }}</p>
              </div>
              <div>
                <p class="text-xs text-gray-500">Bahan Baku</p>
                <p class="text-sm font-medium text-blue-600">{{ menu.raw_materials?.length || 0 }} jenis</p>
              </div>
              <div>
                <p class="text-xs text-gray-500">Total Bahan</p>
                <p class="text-sm font-medium text-green-600">{{ formatQuantity(menu.total_raw_materials || 0) }}</p>
              </div>
              <div>
                <p class="text-xs text-gray-500">Dibuat oleh</p>
                <p class="text-sm font-medium text-gray-900">{{ menu.creator?.name || '-' }}</p>
              </div>
            </div>

            <div v-if="menu.notes" class="mt-2">
              <p class="text-xs text-gray-500">Catatan:</p>
              <p class="text-sm text-gray-700">{{ menu.notes }}</p>
            </div>

            <!-- Raw Materials List -->
            <div v-if="menu.raw_materials && menu.raw_materials.length > 0" class="mt-3 pt-3 border-t">
              <p class="text-xs text-gray-500 mb-2">Bahan Baku:</p>
              <div class="flex flex-wrap gap-2">
                <span
                  v-for="rm in menu.raw_materials"
                  :key="rm.id"
                  class="px-2 py-1 text-xs bg-gray-100 text-gray-700 rounded"
                >
                  {{ rm.raw_material?.name || 'Unknown' }}: 
                  {{ rm.quantity_per_portion }} {{ rm.unit }}/porsi 
                  (Total: {{ formatQuantity(rm.total_quantity) }} {{ rm.unit }})
                </span>
              </div>
            </div>
          </div>

          <div v-if="canEdit" class="flex items-center gap-2 ml-4">
            <button
              @click="editMenu(menu)"
              class="p-2 text-blue-600 hover:bg-blue-50 rounded"
              title="Edit"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
              </svg>
            </button>
            <button
              @click="deleteMenu(menu)"
              class="p-2 text-red-600 hover:bg-red-50 rounded"
              title="Hapus"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
              </svg>
            </button>
          </div>
        </div>
      </AndroidCard>
    </div>

    <!-- Modal Form -->
    <AndroidModal 
      v-model="showModal" 
      :title="editingMenu ? 'Edit Menu Harian' : 'Tambah Menu Harian'" 
      @close="handleModalClose"
      size="lg"
    >
      <form @submit.prevent="saveMenu" class="space-y-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Menu *</label>
          <input
            v-model="form.menu_date"
            type="date"
            required
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
          />
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Kategori Penerima Manfaat *</label>
          <select 
            v-model="form.recipient_category" 
            required
            @change="onCategoryChange"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
          >
            <option value="">-- Pilih Kategori --</option>
            <option 
              v-for="cat in availableCategories" 
              :key="cat.category" 
              :value="cat.category"
            >
              {{ cat.label }} ({{ cat.total_count }} penerima)
            </option>
          </select>
          <p v-if="selectedCategoryCount" class="text-xs text-gray-500 mt-1">
            Jumlah penerima: <span class="font-medium">{{ selectedCategoryCount }}</span> orang
          </p>
        </div>

        <AndroidInput
          v-model="form.menu_name"
          label="Nama Menu *"
          required
          placeholder="Nasi Goreng, Sayur Asem, dll"
        />

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Catatan</label>
          <textarea
            v-model="form.notes"
            rows="3"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
            placeholder="Catatan tambahan (opsional)"
          ></textarea>
        </div>

        <!-- Raw Materials -->
        <div>
          <div class="flex items-center justify-between mb-2">
            <label class="block text-sm font-medium text-gray-700">Bahan Baku per Porsi *</label>
            <AndroidButton 
              type="button" 
              variant="outline" 
              size="sm"
              @click="addRawMaterial"
            >
              + Tambah Bahan
            </AndroidButton>
          </div>
          
          <div v-if="form.raw_materials.length === 0" class="text-sm text-gray-500 py-2">
            Belum ada bahan baku. Klik "Tambah Bahan" untuk menambahkan.
          </div>

          <div v-else class="space-y-3">
            <div
              v-for="(rm, index) in form.raw_materials"
              :key="index"
              class="p-3 border border-gray-200 rounded-lg space-y-2"
            >
              <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-gray-700">Bahan {{ index + 1 }}</span>
                <button
                  type="button"
                  @click="removeRawMaterial(index)"
                  class="text-red-600 hover:text-red-700"
                >
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                  </svg>
                </button>
              </div>

              <select 
                v-model="rm.raw_material_id" 
                required
                class="w-full px-3 py-2 border border-gray-300 rounded-lg"
              >
                <option value="">-- Pilih Bahan Baku --</option>
                <option v-for="material in rawMaterials" :key="material.id" :value="material.id">
                  {{ material.name }} ({{ material.unit }})
                </option>
              </select>

              <div class="grid grid-cols-2 gap-2">
                <div>
                  <label class="block text-xs text-gray-500 mb-1">Jumlah per Porsi</label>
                  <input
                    v-model.number="rm.quantity_per_portion"
                    type="number"
                    step="0.01"
                    min="0"
                    required
                    @input="calculateTotal(rm, index)"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg"
                    placeholder="200"
                  />
                </div>
                <div>
                  <label class="block text-xs text-gray-500 mb-1">Satuan</label>
                  <input
                    v-model="rm.unit"
                    type="text"
                    required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg"
                    placeholder="gram, kg, liter, dll"
                  />
                </div>
              </div>

              <div v-if="selectedCategoryCount && rm.quantity_per_portion" class="text-xs text-gray-600">
                Total: <span class="font-medium">{{ formatQuantity((rm.quantity_per_portion || 0) * selectedCategoryCount) }} {{ rm.unit }}</span>
                ({{ rm.quantity_per_portion }} {{ rm.unit }} × {{ selectedCategoryCount }} penerima)
              </div>
            </div>
          </div>
        </div>

        <div class="flex gap-2 pt-4">
          <AndroidButton type="button" variant="outline" @click="resetForm" class="flex-1">
            Batal
          </AndroidButton>
          <AndroidButton type="submit" variant="primary" :loading="saving" class="flex-1">
            {{ editingMenu ? 'Update' : 'Simpan' }}
          </AndroidButton>
        </div>
      </form>
    </AndroidModal>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import axios from 'axios';
import { useToastStore } from '../stores/toast';
import AndroidCard from '../components/AndroidCard.vue';
import AndroidButton from '../components/AndroidButton.vue';
import AndroidInput from '../components/AndroidInput.vue';
import AndroidModal from '../components/AndroidModal.vue';

const toast = useToastStore();

// Data
const menus = ref([]);
const availableCategories = ref([]);
const rawMaterials = ref([]);
const summary = ref(null);
const loading = ref(false);
const saving = ref(false);
const showModal = ref(false);
const editingMenu = ref(null);
const selectedCategoryCount = ref(0);

// Filters
const filters = ref({
  date: new Date().toISOString().split('T')[0],
  recipient_category: '',
  search: ''
});

// Form
const form = ref({
  menu_date: new Date().toISOString().split('T')[0],
  recipient_category: '',
  menu_name: '',
  notes: '',
  raw_materials: []
});

// Check user role
const currentUser = ref(null);
const canCreate = computed(() => currentUser.value?.role?.slug === 'ahli-gizi');
const canEdit = computed(() => currentUser.value?.role?.slug === 'ahli-gizi');

// Load current user
const loadUser = async () => {
  try {
    const response = await axios.get('/auth/user');
    currentUser.value = response.data.user;
  } catch (error) {
    console.error('Error loading user:', error);
  }
};

// Load available categories
const loadAvailableCategories = async () => {
  try {
    const response = await axios.get('/daily-menus/available-categories');
    availableCategories.value = response.data.data || response.data || [];
  } catch (error) {
    console.error('Error loading categories:', error);
    toast.error('Error', 'Gagal memuat kategori penerima manfaat');
  }
};

// Load raw materials
const loadRawMaterials = async () => {
  try {
    const response = await axios.get('/raw-materials');
    rawMaterials.value = response.data.data || response.data || [];
  } catch (error) {
    console.error('Error loading raw materials:', error);
    toast.error('Error', 'Gagal memuat bahan baku');
  }
};

// Load data
const loadData = async () => {
  loading.value = true;
  try {
    const params = { ...filters.value };
    
    // Remove empty filters
    Object.keys(params).forEach(key => {
      if (params[key] === '' || params[key] === null) {
        delete params[key];
      }
    });

    const [menusResponse, summaryResponse] = await Promise.all([
      axios.get('/daily-menus', { params }),
      axios.get('/daily-menus/raw-materials-summary', { 
        params: { date: filters.value.date || new Date().toISOString().split('T')[0] }
      })
    ]);

    menus.value = menusResponse.data.data || menusResponse.data || [];
    
    // Calculate summary
    const today = new Date().toISOString().split('T')[0];
    const todayMenus = menus.value.filter(m => m.menu_date === today);
    const weekStart = new Date();
    weekStart.setDate(weekStart.getDate() - weekStart.getDay());
    const weekMenus = menus.value.filter(m => {
      const menuDate = new Date(m.menu_date);
      return menuDate >= weekStart;
    });

    summary.value = {
      today_count: todayMenus.length,
      week_count: weekMenus.length,
      today_raw_materials: summaryResponse.data.data?.reduce((sum, item) => sum + (item.total_quantity || 0), 0) || 0,
      categories_count: new Set(menus.value.map(m => m.recipient_category)).size
    };
  } catch (error) {
    console.error('Error loading data:', error);
    toast.error('Error', 'Gagal memuat data');
  } finally {
    loading.value = false;
  }
};

// On category change
const onCategoryChange = () => {
  const category = availableCategories.value.find(c => c.category === form.value.recipient_category);
  selectedCategoryCount.value = category ? category.total_count : 0;
  
  // Recalculate totals for all raw materials
  form.value.raw_materials.forEach((rm, index) => {
    calculateTotal(rm, index);
  });
};

// Add raw material
const addRawMaterial = () => {
  form.value.raw_materials.push({
    raw_material_id: '',
    quantity_per_portion: 0,
    unit: 'gram'
  });
};

// Remove raw material
const removeRawMaterial = (index) => {
  form.value.raw_materials.splice(index, 1);
};

// Calculate total (for preview only, actual calculation on backend)
const calculateTotal = (rm, index) => {
  // Total will be calculated on backend
  // This is just for preview in UI
  if (selectedCategoryCount.value && rm.quantity_per_portion) {
    // Preview is shown in template
  }
};

// Save menu
const saveMenu = async () => {
  if (form.value.raw_materials.length === 0) {
    toast.error('Error', 'Minimal harus ada 1 bahan baku');
    return;
  }

  saving.value = true;
  try {
    if (editingMenu.value) {
      await axios.put(`/daily-menus/${editingMenu.value.id}`, form.value);
      toast.success('Berhasil', 'Menu harian berhasil diupdate');
    } else {
      await axios.post('/daily-menus', form.value);
      toast.success('Berhasil', 'Menu harian berhasil ditambahkan');
    }

    showModal.value = false;
    resetForm();
    loadData();
  } catch (error) {
    console.error('Error saving menu:', error);
    toast.error('Error', error.response?.data?.message || 'Gagal menyimpan menu');
  } finally {
    saving.value = false;
  }
};

// Edit menu
const editMenu = (menu) => {
  editingMenu.value = menu;
  form.value = {
    menu_date: menu.menu_date,
    recipient_category: menu.recipient_category,
    menu_name: menu.menu_name,
    notes: menu.notes || '',
    raw_materials: (menu.raw_materials || []).map(rm => ({
      raw_material_id: rm.raw_material_id,
      quantity_per_portion: rm.quantity_per_portion,
      unit: rm.unit
    }))
  };
  
  const category = availableCategories.value.find(c => c.category === menu.recipient_category);
  selectedCategoryCount.value = category ? category.total_count : 0;
  
  showModal.value = true;
};

// Delete menu
const deleteMenu = async (menu) => {
  if (!confirm(`Yakin ingin menghapus menu "${menu.menu_name}"?`)) {
    return;
  }

  try {
    await axios.delete(`/daily-menus/${menu.id}`);
    toast.success('Berhasil', 'Menu harian berhasil dihapus');
    loadData();
  } catch (error) {
    console.error('Error deleting menu:', error);
    toast.error('Error', error.response?.data?.message || 'Gagal menghapus menu');
  }
};

// Handle add click
const handleAddClick = () => {
  console.log('handleAddClick called');
  console.log('canCreate:', canCreate.value);
  console.log('currentUser:', currentUser.value);
  resetForm();
  showModal.value = true;
  console.log('showModal set to:', showModal.value);
};

// Handle modal close
const handleModalClose = () => {
  console.log('Modal close called');
  showModal.value = false;
  resetForm();
};

// Reset form
const resetForm = () => {
  editingMenu.value = null;
  selectedCategoryCount.value = 0;
  form.value = {
    menu_date: new Date().toISOString().split('T')[0],
    recipient_category: '',
    menu_name: '',
    notes: '',
    raw_materials: []
  };
};

// Format date
const formatDate = (date) => {
  if (!date) return '-';
  return new Date(date).toLocaleDateString('id-ID', {
    year: 'numeric',
    month: 'long',
    day: 'numeric'
  });
};

// Format quantity
const formatQuantity = (qty) => {
  if (!qty) return '0';
  return new Intl.NumberFormat('id-ID').format(qty);
};

// Get category label
const getCategoryLabel = (category) => {
  const cat = availableCategories.value.find(c => c.category === category);
  return cat ? cat.label : category;
};

onMounted(async () => {
  await loadUser();
  await loadAvailableCategories();
  await loadRawMaterials();
  await loadData();
});
</script>

