<template>
  <div class="p-4 space-y-4">
    <div class="flex items-center justify-between">
      <div>
        <h2 class="text-xl font-bold text-gray-900">Resep Menu</h2>
        <p class="text-sm text-gray-600 mt-1">Template resep per kategori</p>
      </div>
      <button
        @click="$router.push({ name: 'nutritionist-dashboard' })"
        class="flex items-center gap-2 px-4 py-2 text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-lg transition"
      >
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
        Kembali
      </button>
    </div>

    <div class="flex gap-2">
      <select v-model="filters.category" @change="loadData" class="flex-1 px-3 py-2 border rounded-lg">
        <option value="">Semua Kategori</option>
        <option value="main">Menu Utama</option>
        <option value="side">Sayur/Pelengkap</option>
        <option value="fruit">Buah/Pelengkap</option>
        <option value="drink">Minuman</option>
      </select>
      <AndroidInput v-model="filters.search" placeholder="Cari resep..." @input="loadData" class="flex-1" />
      <AndroidButton v-if="canCreate" @click="handleAddClick" variant="primary" size="sm">
        + Tambah Resep
      </AndroidButton>
    </div>

    <div v-if="loading" class="text-center py-8">
      <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
    </div>

    <div v-else-if="recipes.length === 0" class="text-center py-8 text-gray-500">
      Belum ada resep.
    </div>

    <div v-else class="space-y-3">
      <AndroidCard v-for="recipe in recipes" :key="recipe.id" class="p-4">
        <div class="flex items-start justify-between">
          <div class="flex-1">
            <div class="flex items-center gap-2">
              <h3 class="font-semibold text-gray-900">{{ recipe.recipe_name }}</h3>
              <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-700">
                {{ getCategoryLabel(recipe.category) }}
              </span>
            </div>
            <p class="text-sm text-gray-600 mt-1">{{ recipe.description || '-' }}</p>
            
            <!-- Bahan Utama -->
            <div v-if="recipe.ingredients && recipe.ingredients.length > 0" class="mt-2">
              <p class="text-xs font-medium text-gray-700 mb-1">Bahan Utama:</p>
              <div class="flex flex-wrap gap-1">
                <span
                  v-for="(ing, idx) in recipe.ingredients"
                  :key="idx"
                  class="px-2 py-0.5 text-xs bg-blue-50 text-blue-700 rounded"
                >
                  {{ ing.ingredient_name }} ({{ ing.quantity_per_portion }} {{ ing.unit }})
                </span>
              </div>
            </div>
            
            <!-- Bahan Dapur -->
            <div v-if="recipe.bahan_masak && recipe.bahan_masak.length > 0" class="mt-2">
              <p class="text-xs font-medium text-gray-700 mb-1">Bahan Dapur:</p>
              <div class="flex flex-wrap gap-1">
                <span
                  v-for="(bahan, idx) in recipe.bahan_masak"
                  :key="idx"
                  class="px-2 py-0.5 text-xs bg-teal-50 text-teal-700 rounded"
                >
                  {{ bahan.ingredient_name }} ({{ bahan.quantity_per_portion }} {{ bahan.unit }})
                </span>
              </div>
            </div>
            
            <p v-if="(!recipe.ingredients || recipe.ingredients.length === 0) && (!recipe.bahan_masak || recipe.bahan_masak.length === 0)" class="text-xs text-gray-500 mt-1">
              Belum ada bahan
            </p>
          </div>
          <div v-if="canEdit" class="flex items-center gap-2">
            <button @click.stop="editRecipe(recipe)" class="p-2 text-blue-600 hover:bg-blue-50 rounded">Edit</button>
            <button @click.stop="deleteRecipe(recipe)" class="p-2 text-red-600 hover:bg-red-50 rounded">Hapus</button>
          </div>
        </div>
      </AndroidCard>
    </div>

    <AndroidModal v-model="showModal" :title="editingRecipe ? 'Edit Resep' : 'Tambah Resep'" @close="handleModalClose" size="lg">
      <form @submit.prevent="saveRecipe" class="space-y-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Kategori *</label>
          <select v-model="form.category" required class="w-full px-3 py-2 border rounded-lg">
            <option value="">-- Pilih --</option>
            <option value="main">Menu Utama</option>
            <option value="side">Sayur/Pelengkap</option>
            <option value="fruit">Buah/Pelengkap</option>
            <option value="drink">Minuman</option>
          </select>
        </div>
        <AndroidInput v-model="form.recipe_name" label="Nama Menu *" required />
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
          <textarea v-model="form.description" rows="3" class="w-full px-3 py-2 border rounded-lg"></textarea>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Cara Masak (opsional)</label>
          <textarea v-model="form.cooking_instructions" rows="3" class="w-full px-3 py-2 border rounded-lg"></textarea>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Catatan</label>
          <textarea v-model="form.notes" rows="2" class="w-full px-3 py-2 border rounded-lg"></textarea>
        </div>

        <div>
          <div class="flex items-center justify-between mb-2">
            <label class="block text-sm font-medium text-gray-700">Bahan Utama *</label>
            <AndroidButton type="button" variant="outline" size="sm" @click="addIngredient">+ Tambah Bahan</AndroidButton>
          </div>
          <div v-if="form.ingredients.length === 0" class="text-sm text-gray-500">Belum ada bahan.</div>
          <div v-else class="space-y-2">
            <div v-for="(ing, index) in form.ingredients" :key="index" class="p-3 border rounded-lg space-y-2">
              <div class="grid grid-cols-3 gap-2">
                <div class="col-span-2">
                  <label class="block text-xs text-gray-500 mb-1">Nama Bahan</label>
                  <AndroidInput v-model="ing.ingredient_name" required placeholder="Contoh: Tahu, Kangkung" />
                </div>
                <div>
                  <label class="block text-xs text-gray-500 mb-1">Takaran/1 Penerima</label>
                  <AndroidInput v-model.number="ing.quantity_per_portion" type="number" step="0.01" min="0.01" required />
                </div>
              </div>
              <div class="grid grid-cols-2 gap-2">
                <div>
                  <label class="block text-xs text-gray-500 mb-1">Satuan</label>
                  <AndroidInput v-model="ing.unit" required />
                </div>
                <div>
                  <label class="block text-xs text-gray-500 mb-1">Catatan</label>
                  <AndroidInput v-model="ing.notes" />
                </div>
              </div>
              <div class="flex justify-end">
                <button type="button" class="text-red-600 text-sm" @click="removeIngredient(index)">Hapus</button>
              </div>
            </div>
          </div>
        </div>

        <div>
          <div class="flex items-center justify-between mb-2">
            <label class="block text-sm font-medium text-gray-700">Bahan Masak</label>
            <AndroidButton type="button" variant="outline" size="sm" @click="addBahanMasak">+ Tambah Bahan Masak</AndroidButton>
          </div>
          <div v-if="form.bahan_masak.length === 0" class="text-sm text-gray-500">Belum ada bahan masak (opsional).</div>
          <div v-else class="space-y-2">
            <div v-for="(bahan, index) in form.bahan_masak" :key="index" class="p-3 border border-teal-200 rounded-lg bg-teal-50 space-y-2">
              <div class="grid grid-cols-3 gap-2">
                <div class="col-span-2">
                  <label class="block text-xs text-gray-500 mb-1">Nama Bahan Masak</label>
                  <AndroidInput v-model="bahan.ingredient_name" required placeholder="Contoh: Garam, Minyak, Micin" />
                </div>
                <div>
                  <label class="block text-xs text-gray-500 mb-1">Takaran/1 Penerima</label>
                  <AndroidInput v-model.number="bahan.quantity_per_portion" type="number" step="0.01" min="0.01" required />
                </div>
              </div>
              <div class="grid grid-cols-2 gap-2">
                <div>
                  <label class="block text-xs text-gray-500 mb-1">Satuan</label>
                  <AndroidInput v-model="bahan.unit" required />
                </div>
                <div>
                  <label class="block text-xs text-gray-500 mb-1">Catatan</label>
                  <AndroidInput v-model="bahan.notes" />
                </div>
              </div>
              <div class="flex justify-end">
                <button type="button" class="text-red-600 text-sm" @click="removeBahanMasak(index)">Hapus</button>
              </div>
            </div>
          </div>
        </div>

        <!-- Ringkasan Bahan Baku -->
        <div v-if="form.ingredients.length > 0 || form.bahan_masak.length > 0" class="mt-6 pt-4 border-t border-gray-200">
          <h3 class="text-sm font-semibold text-gray-900 mb-3">Ringkasan Bahan Baku</h3>
          
          <!-- Bahan Pokok -->
          <div v-if="form.ingredients.length > 0" class="mb-4">
            <p class="text-xs font-medium text-gray-700 mb-2">Bahan Pokok:</p>
            <div class="space-y-1">
              <div
                v-for="(ing, index) in form.ingredients"
                :key="index"
                class="text-xs text-gray-600 pl-3 border-l-2 border-blue-300"
              >
                {{ ing.ingredient_name }} - {{ ing.quantity_per_portion }} {{ ing.unit }}
              </div>
            </div>
          </div>
          
          <!-- Bahan Masak -->
          <div v-if="form.bahan_masak.length > 0">
            <p class="text-xs font-medium text-gray-700 mb-2">Bahan Masak:</p>
            <div class="space-y-1">
              <div
                v-for="(bahan, index) in form.bahan_masak"
                :key="index"
                class="text-xs text-gray-600 pl-3 border-l-2 border-teal-300"
              >
                {{ bahan.ingredient_name }} - {{ bahan.quantity_per_portion }} {{ bahan.unit }}
              </div>
            </div>
          </div>
        </div>

        <div class="flex gap-2 pt-2">
          <AndroidButton type="button" variant="outline" class="flex-1" @click="handleModalClose">Batal</AndroidButton>
          <AndroidButton type="submit" variant="primary" class="flex-1" :loading="saving">Simpan</AndroidButton>
        </div>
      </form>
    </AndroidModal>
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
const recipes = ref([]);
const loading = ref(false);
const saving = ref(false);
const showModal = ref(false);
const editingRecipe = ref(null);
const currentUser = ref(null);

const filters = ref({ category: '', search: '' });
const form = ref({ category: '', recipe_name: '', description: '', cooking_instructions: '', notes: '', ingredients: [], bahan_masak: [] });

const canCreate = computed(() => currentUser.value?.role?.slug === 'ahli-gizi');
const canEdit = computed(() => currentUser.value?.role?.slug === 'ahli-gizi');

const loadUser = async () => {
  const res = await axios.get('/auth/user');
  currentUser.value = res.data.user;
};


const loadData = async () => {
  loading.value = true;
  try {
    const params = { ...filters.value };
    const res = await axios.get('/menu-recipes', { params });
    recipes.value = res.data.data || [];
  } catch (e) {
    toast.error('Error', 'Gagal memuat resep');
  } finally {
    loading.value = false;
  }
};

const handleAddClick = () => {
  resetForm();
  showModal.value = true;
};

const handleModalClose = () => {
  showModal.value = false;
  editingRecipe.value = null;
  resetForm();
};

const resetForm = () => {
  form.value = { category: '', recipe_name: '', description: '', cooking_instructions: '', notes: '', ingredients: [], bahan_masak: [] };
};

const addIngredient = () => {
  form.value.ingredients.push({ ingredient_name: '', quantity_per_portion: 0, unit: 'gram', notes: '' });
};

const removeIngredient = (index) => {
  form.value.ingredients.splice(index, 1);
};

const addBahanMasak = () => {
  form.value.bahan_masak.push({ ingredient_name: '', quantity_per_portion: 0, unit: 'gram', notes: '' });
};

const removeBahanMasak = (index) => {
  form.value.bahan_masak.splice(index, 1);
};


const saveRecipe = async () => {
  if (form.value.ingredients.length === 0) {
    toast.error('Error', 'Minimal 1 bahan');
    return;
  }
  saving.value = true;
  try {
    const url = editingRecipe.value ? `/menu-recipes/${editingRecipe.value.id}` : '/menu-recipes';
    const method = editingRecipe.value ? 'put' : 'post';
    await axios[method](url, form.value);
    toast.success('Berhasil', 'Resep tersimpan');
    handleModalClose();
    loadData();
  } catch (e) {
    console.error('Error saving recipe:', e);
    const errorMessage = e.response?.data?.message || e.response?.data?.errors || 'Gagal menyimpan resep';
    toast.error('Error', errorMessage);
  } finally {
    saving.value = false;
  }
};

const editRecipe = (recipe) => {
  editingRecipe.value = recipe;
  form.value = {
    category: recipe.category,
    recipe_name: recipe.recipe_name,
    description: recipe.description || '',
    cooking_instructions: recipe.cooking_instructions || '',
    notes: recipe.notes || '',
    ingredients: (recipe.ingredients || []).map(i => ({
      ingredient_name: i.ingredient_name,
      quantity_per_portion: parseFloat(i.quantity_per_portion),
      unit: i.unit,
      notes: i.notes || '',
    })),
    bahan_masak: (recipe.bahan_masak || []).map(b => ({
      ingredient_name: b.ingredient_name,
      quantity_per_portion: parseFloat(b.quantity_per_portion),
      unit: b.unit,
      notes: b.notes || '',
    }))
  };
  showModal.value = true;
};

const deleteRecipe = async (recipe) => {
  if (!confirm('Hapus resep ini?')) return;
  try {
    await axios.delete(`/menu-recipes/${recipe.id}`);
    toast.success('Berhasil', 'Resep dihapus');
    loadData();
  } catch (e) {
    toast.error('Error', 'Gagal menghapus resep');
  }
};

const getCategoryLabel = (category) => {
  const labels = { main: 'Menu Utama', side: 'Sayur/Pelengkap', fruit: 'Buah/Pelengkap', drink: 'Minuman' };
  return labels[category] || category;
};

onMounted(async () => {
  await loadUser();
  await loadData();
});
</script>

