<template>
  <div class="p-4 space-y-4">
    <div class="flex items-center justify-between mb-4">
      <h2 class="text-lg font-semibold text-gray-900">Bahan Baku</h2>
      <AndroidButton @click="showAddModal = true">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
        </svg>
        Tambah
      </AndroidButton>
    </div>

    <!-- Search -->
    <div class="mb-4">
      <AndroidInput
        v-model="searchQuery"
        placeholder="Cari bahan baku..."
        type="text"
      />
    </div>

    <div v-if="loading" class="flex justify-center py-8">
      <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
    </div>

    <div v-else class="space-y-3">
      <AndroidCard
        v-for="material in filteredMaterials"
        :key="material.id"
        class="p-4"
      >
        <div class="flex items-start justify-between">
          <div class="flex-1">
            <div class="flex items-center justify-between mb-2">
              <h3 class="font-semibold text-gray-900">{{ material.name }}</h3>
              <div class="flex space-x-2">
                <button
                  @click.stop="editMaterial(material)"
                  class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors"
                  title="Edit"
                >
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                  </svg>
                </button>
                <button
                  @click.stop="deleteMaterial(material)"
                  class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors"
                  title="Hapus"
                >
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                  </svg>
                </button>
              </div>
            </div>
            <p class="text-sm text-gray-500 mb-2">Kode: {{ material.code }}</p>
            <div class="grid grid-cols-2 gap-3 mt-3">
              <div>
                <p class="text-xs text-gray-500">Stok Saat Ini</p>
                <p class="text-sm font-medium">{{ material.current_stock || 0 }} {{ material.unit }}</p>
              </div>
              <div>
                <p class="text-xs text-gray-500">Min. Stok</p>
                <p class="text-sm font-medium">{{ material.min_stock || 0 }} {{ material.unit }}</p>
              </div>
            </div>
            <div v-if="material.description" class="mt-2">
              <p class="text-xs text-gray-500">{{ material.description }}</p>
            </div>
          </div>
        </div>
      </AndroidCard>
    </div>

    <!-- Add/Edit Modal -->
    <AndroidModal
      v-model:show="showAddModal"
      :title="editingMaterial ? 'Edit Bahan Baku' : 'Tambah Bahan Baku'"
      size="md"
    >
      <form @submit.prevent="handleSubmit" class="space-y-4">
        <AndroidInput
          v-model="formData.name"
          label="Nama Bahan Baku"
          placeholder="Masukkan nama bahan baku"
          :required="true"
          :error="errors.name"
        />

        <AndroidInput
          v-model="formData.code"
          label="Kode"
          placeholder="Masukkan kode"
          :required="true"
          :error="errors.code"
        />

        <AndroidInput
          v-model="formData.unit"
          label="Satuan"
          placeholder="kg, liter, botol, dll"
          :required="true"
          :error="errors.unit"
        />

        <AndroidInput
          v-model="formData.min_stock"
          label="Min. Stok"
          type="number"
          step="0.01"
          placeholder="0"
        />

        <AndroidInput
          v-model="formData.current_stock"
          label="Stok Saat Ini"
          type="number"
          step="0.01"
          placeholder="0"
        />

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
          <textarea
            v-model="formData.description"
            rows="3"
            class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            placeholder="Masukkan deskripsi (opsional)"
          ></textarea>
        </div>
      </form>

      <template #footer>
        <AndroidButton variant="outline" @click="closeModal">
          Batal
        </AndroidButton>
        <AndroidButton @click="handleSubmit" :loading="submitting">
          {{ editingMaterial ? 'Update' : 'Simpan' }}
        </AndroidButton>
      </template>
    </AndroidModal>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import AndroidCard from '../components/AndroidCard.vue';
import AndroidButton from '../components/AndroidButton.vue';
import AndroidInput from '../components/AndroidInput.vue';
import AndroidModal from '../components/AndroidModal.vue';
import { useToastStore } from '../stores/toast';
import axios from 'axios';

const toast = useToastStore();
const materials = ref([]);
const loading = ref(false);
const searchQuery = ref('');
const showAddModal = ref(false);
const submitting = ref(false);
const editingMaterial = ref(null);
const errors = ref({});

const formData = ref({
  name: '',
  code: '',
  unit: '',
  min_stock: 0,
  current_stock: 0,
  description: ''
});

const filteredMaterials = computed(() => {
  if (!searchQuery.value) return materials.value;
  const query = searchQuery.value.toLowerCase();
  return materials.value.filter(m => 
    m.name.toLowerCase().includes(query) ||
    m.code.toLowerCase().includes(query)
  );
});

const loadMaterials = async () => {
  loading.value = true;
  try {
    const response = await axios.get('/raw-materials');
    materials.value = response.data || [];
  } catch (error) {
    console.error('Error loading materials:', error);
    toast.error('Error', 'Gagal memuat data bahan baku');
  } finally {
    loading.value = false;
  }
};

const editMaterial = (material) => {
  if (!material || !material.id) {
    toast.error('Error', 'Data bahan baku tidak valid');
    return;
  }
  editingMaterial.value = { ...material };
  formData.value = {
    name: material.name,
    code: material.code,
    unit: material.unit,
    min_stock: material.min_stock || 0,
    current_stock: material.current_stock || 0,
    description: material.description || ''
  };
  showAddModal.value = true;
};

const deleteMaterial = async (material) => {
  if (!confirm(`Yakin ingin menghapus ${material.name}?`)) return;

  try {
    await axios.delete(`/raw-materials/${material.id}`);
    toast.success('Berhasil', 'Bahan baku berhasil dihapus');
    loadMaterials();
  } catch (error) {
    toast.error('Error', 'Gagal menghapus bahan baku');
  }
};

const handleSubmit = async () => {
  errors.value = {};
  submitting.value = true;

  try {
    const url = editingMaterial.value && editingMaterial.value.id
      ? `/raw-materials/${editingMaterial.value.id}`
      : '/raw-materials';
    
    const method = editingMaterial.value && editingMaterial.value.id ? 'put' : 'post';
    
    await axios[method](url, formData.value);
    
    toast.success('Berhasil', editingMaterial.value ? 'Bahan baku berhasil diupdate' : 'Bahan baku berhasil ditambahkan');
    closeModal();
    loadMaterials();
  } catch (error) {
    if (error.response?.status === 422) {
      errors.value = error.response.data.errors || {};
      toast.error('Validasi Error', 'Periksa kembali form yang diisi');
    } else {
      toast.error('Error', error.response?.data?.message || 'Terjadi kesalahan');
    }
  } finally {
    submitting.value = false;
  }
};

const closeModal = () => {
  showAddModal.value = false;
  editingMaterial.value = null;
  formData.value = {
    name: '',
    code: '',
    unit: '',
    min_stock: 0,
    current_stock: 0,
    description: ''
  };
  errors.value = {};
};

onMounted(() => {
  loadMaterials();
});
</script>
