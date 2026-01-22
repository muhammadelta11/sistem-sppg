<template>
  <div class="p-4 space-y-4">
    <!-- Header -->
    <div class="flex items-center justify-between">
      <h2 class="text-xl font-bold text-gray-900">Kategori Penerima Manfaat</h2>
      <AndroidButton @click="showModal = true" variant="primary" size="sm">
        <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        Tambah Kategori
      </AndroidButton>
    </div>

    <!-- Info -->
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
      <p class="text-sm text-blue-800">
        <strong>Info:</strong> Kategori penerima manfaat digunakan untuk mengelompokkan penerima manfaat berdasarkan usia dan kebutuhan gizi. Setiap kategori memiliki standar gizi yang berbeda.
      </p>
    </div>

    <!-- List -->
    <div v-if="loading" class="text-center py-8">
      <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
    </div>

    <div v-else-if="categories.length === 0" class="text-center py-8 text-gray-500">
      Belum ada kategori. Klik "Tambah Kategori" untuk membuat.
    </div>

    <div v-else class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <AndroidCard
        v-for="category in categories"
        :key="category.id"
        clickable
        @click="editCategory(category)"
        class="p-4"
      >
        <div class="flex items-start justify-between">
          <div class="flex-1">
            <div class="flex items-center gap-2 mb-2">
              <h3 class="font-semibold text-gray-900">{{ category.name }}</h3>
              <span 
                v-if="category.code"
                class="px-2 py-1 bg-gray-100 text-gray-700 rounded text-xs"
              >
                {{ category.code }}
              </span>
              <span 
                :class="category.is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'"
                class="px-2 py-1 rounded text-xs font-medium"
              >
                {{ category.is_active ? 'Aktif' : 'Nonaktif' }}
              </span>
            </div>
            <p v-if="category.description" class="text-sm text-gray-600 mb-2">
              {{ category.description }}
            </p>
            <div class="flex items-center gap-4 text-xs text-gray-500">
              <span v-if="category.min_age !== null || category.max_age !== null">
                Usia: 
                <span v-if="category.min_age !== null">{{ category.min_age }}</span>
                <span v-else>0</span>
                -
                <span v-if="category.max_age !== null">{{ category.max_age }}</span>
                <span v-else>∞</span>
                tahun
              </span>
              <span>
                {{ category.beneficiaries_count || 0 }} penerima manfaat
              </span>
            </div>
          </div>
          <div class="ml-4 flex gap-2">
            <button
              @click.stop="editCategory(category)"
              class="p-2 text-blue-600 hover:bg-blue-50 rounded"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
              </svg>
            </button>
            <button
              @click.stop="deleteCategory(category)"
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

    <!-- Add/Edit Modal -->
    <AndroidModal
      v-model:show="showModal"
      :title="editingCategory ? 'Edit Kategori' : 'Tambah Kategori'"
      size="md"
      :show-footer="false"
    >
      <form @submit.prevent="saveCategory" class="space-y-4">
        <AndroidInput
          v-model="form.name"
          label="Nama Kategori"
          placeholder="Contoh: Balita, Anak-anak, Lansia"
          :required="true"
        />

        <AndroidInput
          v-model="form.code"
          label="Kode (Opsional)"
          placeholder="Contoh: BALITA, ANAK, LANSIA"
        />

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
          <textarea
            v-model="form.description"
            rows="3"
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            placeholder="Deskripsi kategori..."
          ></textarea>
        </div>

        <div class="grid grid-cols-2 gap-4">
          <AndroidInput
            v-model.number="form.min_age"
            label="Usia Minimum (tahun)"
            type="number"
            min="0"
            placeholder="0"
          />
          <AndroidInput
            v-model.number="form.max_age"
            label="Usia Maksimum (tahun)"
            type="number"
            min="0"
            placeholder="99"
          />
        </div>

        <div class="flex items-center">
          <input
            v-model="form.is_active"
            type="checkbox"
            id="is_active"
            class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
          />
          <label for="is_active" class="ml-2 text-sm text-gray-700">
            Aktif
          </label>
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
import AndroidInput from '../components/AndroidInput.vue';
import AndroidModal from '../components/AndroidModal.vue';
import { useToastStore } from '../stores/toast';

const toast = useToastStore();

const categories = ref([]);
const loading = ref(false);
const saving = ref(false);
const showModal = ref(false);
const editingCategory = ref(null);

const form = ref({
  name: '',
  code: '',
  description: '',
  min_age: null,
  max_age: null,
  is_active: true,
});

const loadCategories = async () => {
  loading.value = true;
  try {
    const response = await axios.get('/beneficiary-categories');
    categories.value = response.data.data || response.data || [];
  } catch (error) {
    console.error('Error loading categories:', error);
    toast.error('Error', 'Gagal memuat kategori');
  } finally {
    loading.value = false;
  }
};

const saveCategory = async () => {
  if (!form.value.name) {
    toast.error('Error', 'Nama kategori wajib diisi');
    return;
  }

  saving.value = true;
  try {
    if (editingCategory.value) {
      await axios.put(`/beneficiary-categories/${editingCategory.value.id}`, form.value);
      toast.success('Berhasil', 'Kategori berhasil diupdate');
    } else {
      await axios.post('/beneficiary-categories', form.value);
      toast.success('Berhasil', 'Kategori berhasil ditambahkan');
    }
    closeModal();
    loadCategories();
  } catch (error) {
    console.error('Error saving category:', error);
    toast.error('Error', error.response?.data?.message || 'Gagal menyimpan kategori');
  } finally {
    saving.value = false;
  }
};

const editCategory = (category) => {
  editingCategory.value = category;
  form.value = {
    name: category.name,
    code: category.code || '',
    description: category.description || '',
    min_age: category.min_age,
    max_age: category.max_age,
    is_active: category.is_active,
  };
  showModal.value = true;
};

const deleteCategory = async (category) => {
  if (!confirm(`Apakah Anda yakin ingin menghapus kategori "${category.name}"?`)) return;
  
  try {
    await axios.delete(`/beneficiary-categories/${category.id}`);
    toast.success('Berhasil', 'Kategori berhasil dihapus');
    loadCategories();
  } catch (error) {
    console.error('Error deleting category:', error);
    toast.error('Error', error.response?.data?.message || 'Gagal menghapus kategori');
  }
};

const closeModal = () => {
  showModal.value = false;
  editingCategory.value = null;
  form.value = {
    name: '',
    code: '',
    description: '',
    min_age: null,
    max_age: null,
    is_active: true,
  };
};

onMounted(() => {
  loadCategories();
});
</script>
