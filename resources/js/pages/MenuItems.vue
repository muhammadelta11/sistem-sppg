<template>
  <div class="p-4 space-y-4">
    <!-- Header -->
    <div class="flex items-center justify-between">
      <div>
        <h2 class="text-xl font-bold text-gray-900">Menu Items</h2>
        <p v-if="selectedMenu" class="text-sm text-gray-600 mt-1">
          Menu: {{ selectedMenu.name }}
        </p>
      </div>
      <AndroidButton 
        v-if="selectedMenu"
        @click="showModal = true" 
        variant="primary" 
        size="sm"
      >
        <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        Tambah Item
      </AndroidButton>
    </div>

    <!-- Menu Selector -->
    <div v-if="!selectedMenu">
      <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Menu</label>
      <select v-model="menuId" @change="loadMenuItems" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
        <option value="">Pilih Menu</option>
        <option v-for="menu in menus" :key="menu.id" :value="menu.id">{{ menu.name }}</option>
      </select>
    </div>

    <div v-else class="flex gap-2">
      <AndroidButton @click="selectedMenu = null; menuItems = []; menuId = ''" variant="outline" size="sm">
        Ganti Menu
      </AndroidButton>
    </div>

    <!-- List -->
    <div v-if="loading" class="text-center py-8">
      <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
    </div>

    <div v-else-if="!selectedMenu" class="text-center py-8 text-gray-500">
      Pilih menu terlebih dahulu
    </div>

    <div v-else-if="menuItems.length === 0" class="text-center py-8 text-gray-500">
      Belum ada menu item. Klik "Tambah Item" untuk membuat.
    </div>

    <div v-else class="space-y-3">
      <AndroidCard
        v-for="item in menuItems"
        :key="item.id"
        class="p-4"
      >
        <div class="flex items-start justify-between">
          <div class="flex-1">
            <h3 class="font-semibold text-gray-900">{{ item.dish_name || item.name }}</h3>
            <p class="text-sm text-gray-600 mt-1">
              {{ formatDate(item.date) }} • {{ item.portions }} porsi
            </p>
            <p v-if="item.raw_materials?.length > 0" class="text-xs text-gray-500 mt-2">
              Bahan: {{ item.raw_materials.map(rm => rm.name).join(', ') }}
            </p>
          </div>
          <div class="flex items-center gap-2">
            <button
              @click="editItem(item)"
              class="p-1 text-blue-600 hover:bg-blue-50 rounded"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
              </svg>
            </button>
            <button
              @click="deleteItem(item.id)"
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

    <!-- Modal Form -->
    <AndroidModal v-model="showModal" :title="editingItem ? 'Edit Menu Item' : 'Tambah Menu Item'" @close="resetForm" size="lg">
      <form @submit.prevent="saveItem" class="space-y-4">
        <AndroidInput
          v-model="form.name"
          label="Nama Menu Item"
          required
          placeholder="Nasi Goreng, Sayur Asem, dll"
        />
        <AndroidInput
          v-model="form.date"
          label="Tanggal"
          type="date"
          required
        />
        <AndroidInput
          v-model="form.portions"
          label="Jumlah Porsi"
          type="number"
          required
          min="1"
        />
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Bahan Baku</label>
          <div class="space-y-2 max-h-60 overflow-y-auto border border-gray-200 rounded-lg p-3">
            <div
              v-for="(rm, idx) in form.raw_materials"
              :key="idx"
              class="flex items-center gap-2 p-2 bg-gray-50 rounded"
            >
              <select v-model="rm.raw_material_id" class="flex-1 px-2 py-1 border border-gray-300 rounded text-sm">
                <option value="">Pilih Bahan</option>
                <option v-for="material in rawMaterials" :key="material.id" :value="material.id">
                  {{ material.name }} ({{ material.unit }})
                </option>
              </select>
              <AndroidInput
                v-model="rm.quantity_per_portion"
                type="number"
                placeholder="Qty"
                class="w-24"
                step="0.01"
                min="0"
              />
              <button
                type="button"
                @click="form.raw_materials.splice(idx, 1)"
                class="p-1 text-red-600 hover:bg-red-50 rounded"
              >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
              </button>
            </div>
            <button
              type="button"
              @click="form.raw_materials.push({ raw_material_id: '', quantity_per_portion: 0 })"
              class="w-full px-3 py-2 text-sm border border-dashed border-gray-300 rounded-lg text-gray-600 hover:bg-gray-50"
            >
              + Tambah Bahan Baku
            </button>
          </div>
        </div>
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
import { ref, onMounted } from 'vue';
import axios from 'axios';
import AndroidCard from '../components/AndroidCard.vue';
import AndroidButton from '../components/AndroidButton.vue';
import AndroidInput from '../components/AndroidInput.vue';
import AndroidModal from '../components/AndroidModal.vue';
import { useToastStore } from '../stores/toast';

const toast = useToastStore();

const menus = ref([]);
const menuItems = ref([]);
const rawMaterials = ref([]);
const selectedMenu = ref(null);
const menuId = ref('');
const loading = ref(false);
const saving = ref(false);
const showModal = ref(false);
const editingItem = ref(null);

const form = ref({
  name: '',
  date: '',
  portions: 1,
  raw_materials: []
});

const loadMenus = async () => {
  try {
    const response = await axios.get('/menus');
    menus.value = response.data;
  } catch (error) {
    console.error('Error loading menus:', error);
  }
};

const loadMenuItems = async () => {
  if (!menuId.value) return;
  
  loading.value = true;
  try {
    const [menuRes, itemsRes] = await Promise.all([
      axios.get(`/menus/${menuId.value}`),
      axios.get(`/menus/${menuId.value}`)
    ]);
    
    selectedMenu.value = menuRes.data;
    menuItems.value = menuRes.data.items || [];
  } catch (error) {
    toast.error('Error', 'Gagal memuat menu items');
  } finally {
    loading.value = false;
  }
};

const loadRawMaterials = async () => {
  try {
    const response = await axios.get('/raw-materials');
    rawMaterials.value = response.data;
  } catch (error) {
    console.error('Error loading raw materials:', error);
  }
};

const saveItem = async () => {
  saving.value = true;
  try {
    const data = {
      menu_id: selectedMenu.value.id,
      name: form.value.name,
      date: form.value.date,
      portions: form.value.portions,
      raw_materials: form.value.raw_materials.filter(rm => rm.raw_material_id && rm.quantity_per_portion > 0)
    };

    if (editingItem.value && editingItem.value.id) {
      await axios.put(`/menu-items/${editingItem.value.id}`, data);
      toast.success('Berhasil', 'Menu item berhasil diupdate');
    } else {
      await axios.post('/menu-items', data);
      toast.success('Berhasil', 'Menu item berhasil ditambahkan');
    }
    showModal.value = false;
    resetForm();
    loadMenuItems();
  } catch (error) {
    toast.error('Error', error.response?.data?.message || 'Gagal menyimpan');
  } finally {
    saving.value = false;
  }
};

const editItem = (item) => {
  if (!item || !item.id) {
    toast.error('Error', 'Data menu item tidak valid');
    return;
  }
  editingItem.value = { ...item };
  form.value = {
    name: item.dish_name || item.name,
    date: item.date,
    portions: item.portions,
    raw_materials: item.raw_materials?.map(rm => ({
      raw_material_id: rm.id,
      quantity_per_portion: rm.pivot?.quantity_per_portion || 0
    })) || []
  };
  showModal.value = true;
};

const deleteItem = async (id) => {
  if (!confirm('Yakin ingin menghapus menu item ini?')) return;
  
  try {
    await axios.delete(`/menu-items/${id}`);
    toast.success('Berhasil', 'Menu item berhasil dihapus');
    loadMenuItems();
  } catch (error) {
    toast.error('Error', 'Gagal menghapus');
  }
};

const resetForm = () => {
  form.value = {
    name: '',
    date: '',
    portions: 1,
    raw_materials: []
  };
  editingItem.value = null;
};

const formatDate = (date) => {
  return new Date(date).toLocaleDateString('id-ID', {
    day: 'numeric',
    month: 'short',
    year: 'numeric'
  });
};

onMounted(() => {
  loadMenus();
  loadRawMaterials();
});
</script>
