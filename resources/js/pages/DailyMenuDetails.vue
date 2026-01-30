<template>
  <div class="p-4 space-y-4">
    <div class="flex items-center justify-between">
      <div>
        <h2 class="text-xl font-bold text-gray-900">Menu Harian</h2>
        <p class="text-sm text-gray-600 mt-1">Pilih resep per kategori penerima</p>
      </div>
      <AndroidButton v-if="canCreate" @click="handleAddClick" variant="primary" size="sm">Tambah Menu</AndroidButton>
    </div>

    <div class="flex gap-2">
      <input v-model="filters.date" type="date" @change="loadData" class="px-3 py-2 border rounded-lg" />
      <select v-model="filters.recipient_category" @change="loadData" class="flex-1 px-3 py-2 border rounded-lg">
        <option value="">Semua Kategori</option>
        <option v-for="cat in availableCategories" :key="cat.category" :value="cat.category">
          {{ cat.label }}
        </option>
      </select>
    </div>

    <div v-if="loading" class="text-center py-8">
      <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
    </div>

    <div v-else-if="menus.length === 0" class="text-center py-8 text-gray-500">
      Belum ada menu harian.
    </div>

    <div v-else class="space-y-3">
      <AndroidCard v-for="menu in menus" :key="menu.id" class="p-4">
        <div class="flex items-start justify-between">
          <div class="flex-1">
            <h3 class="font-semibold text-gray-900">{{ getCategoryLabel(menu.recipient_category) }}</h3>
            <p class="text-xs text-gray-500 mt-1">{{ formatDate(menu.menu_date) }}</p>
            <p class="text-sm text-gray-600 mt-1">
              <span v-if="menu.side_recipe?.recipe_name">{{ menu.side_recipe.recipe_name }} • </span>
              <span v-if="menu.fruit_recipe?.recipe_name">{{ menu.fruit_recipe.recipe_name }}</span>
              <span v-if="menu.fruit_recipe?.recipe_name && menu.drink_recipe?.recipe_name"> • </span>
              <span v-if="menu.drink_recipe?.recipe_name">{{ menu.drink_recipe.recipe_name }}</span>
            </p>
            <p class="text-sm text-gray-700 mt-1">
              Menu Utama: <span class="font-medium">{{ menu.main_recipe?.recipe_name || '-' }}</span>
            </p>
          </div>
          <div v-if="canEdit" class="flex items-center gap-2">
            <button @click.stop="editMenu(menu)" class="p-2 text-blue-600 hover:bg-blue-50 rounded">Edit</button>
            <button @click.stop="deleteMenu(menu)" class="p-2 text-red-600 hover:bg-red-50 rounded">Hapus</button>
          </div>
        </div>
      </AndroidCard>
    </div>

    <AndroidModal v-model="showModal" :title="editingMenu ? 'Edit Menu Harian' : 'Tambah Menu Harian'" @close="handleModalClose" size="lg">
      <form @submit.prevent="saveMenu" class="space-y-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal *</label>
          <input
            v-model="form.menu_date"
            type="date"
            required
            :min="minDate"
            class="w-full px-3 py-2 border rounded-lg"
          />
          <p class="text-xs text-gray-500 mt-1">Tanggal yang sudah lewat tidak dapat dipilih</p>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Kategori Penerima *</label>
          <select v-model="form.recipient_category" required class="w-full px-3 py-2 border rounded-lg">
            <option value="">-- Pilih --</option>
            <option v-for="cat in selectableCategories" :key="cat.category" :value="cat.category">
              {{ cat.label }} ({{ cat.total_count }} penerima)
            </option>
          </select>
          <p v-if="selectableCategories.length === 0" class="text-xs text-amber-600 mt-1">
            Semua kategori penerima sudah memiliki menu untuk tanggal ini.
          </p>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Menu Utama *</label>
          <select v-model="form.main_recipe_id" required class="w-full px-3 py-2 border rounded-lg">
            <option value="">-- Pilih Resep --</option>
            <option v-for="r in recipesByCategory.main" :key="r.id" :value="r.id">{{ r.recipe_name }}</option>
          </select>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Sayur/Pelengkap</label>
          <select v-model="form.side_recipe_id" class="w-full px-3 py-2 border rounded-lg">
            <option value="">-- Pilih Resep --</option>
            <option v-for="r in recipesByCategory.side" :key="r.id" :value="r.id">{{ r.recipe_name }}</option>
          </select>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Buah/Pelengkap</label>
          <select v-model="form.fruit_recipe_id" class="w-full px-3 py-2 border rounded-lg">
            <option value="">-- Pilih Resep --</option>
            <option v-for="r in recipesByCategory.fruit" :key="r.id" :value="r.id">{{ r.recipe_name }}</option>
          </select>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Minuman</label>
          <select v-model="form.drink_recipe_id" class="w-full px-3 py-2 border rounded-lg">
            <option value="">-- Pilih Resep --</option>
            <option v-for="r in recipesByCategory.drink" :key="r.id" :value="r.id">{{ r.recipe_name }}</option>
          </select>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Catatan</label>
          <textarea v-model="form.notes" rows="3" class="w-full px-3 py-2 border rounded-lg"></textarea>
        </div>

        <div class="flex gap-2 pt-2">
          <AndroidButton type="button" variant="outline" class="flex-1" @click="handleModalClose">Batal</AndroidButton>
          <AndroidButton
            type="submit"
            variant="primary"
            class="flex-1"
            :loading="saving"
            :disabled="selectableCategories.length === 0"
          >
            Simpan
          </AndroidButton>
        </div>
      </form>
    </AndroidModal>
  </div>
</template>

<script setup>
import { ref, onMounted, computed, watch } from 'vue';
import axios from 'axios';
import AndroidCard from '../components/AndroidCard.vue';
import AndroidButton from '../components/AndroidButton.vue';
import AndroidModal from '../components/AndroidModal.vue';
import { useToastStore } from '../stores/toast';

const toast = useToastStore();
const menus = ref([]);
const availableCategories = ref([]);
const recipesByCategory = ref({ main: [], side: [], fruit: [], drink: [] });
const menusForSelectedDate = ref([]);
const loading = ref(false);
const saving = ref(false);
const showModal = ref(false);
const editingMenu = ref(null);
const currentUser = ref(null);

const filters = ref({ date: '', recipient_category: '' });
const form = ref({
  menu_date: new Date().toISOString().split('T')[0],
  recipient_category: '',
  main_recipe_id: '',
  side_recipe_id: '',
  fruit_recipe_id: '',
  drink_recipe_id: '',
  notes: ''
});

const canCreate = computed(() => currentUser.value?.role?.slug === 'ahli-gizi');
const canEdit = computed(() => currentUser.value?.role?.slug === 'ahli-gizi');

const minDate = computed(() => {
  return new Date().toISOString().split('T')[0];
});

const categoriesTakenForDate = computed(() => {
  const taken = (menusForSelectedDate.value || []).map((m) => m.recipient_category);
  if (editingMenu.value?.recipient_category) {
    return taken.filter((c) => c !== editingMenu.value.recipient_category);
  }
  return taken;
});

const selectableCategories = computed(() => {
  const taken = categoriesTakenForDate.value;
  return (availableCategories.value || []).filter((cat) => !taken.includes(cat.category));
});

const loadMenusForSelectedDate = async () => {
  if (!form.value.menu_date) {
    menusForSelectedDate.value = [];
    return;
  }
  try {
    const res = await axios.get('/daily-menu-details', { params: { date: form.value.menu_date } });
    menusForSelectedDate.value = res.data.data || [];
  } catch (_) {
    menusForSelectedDate.value = [];
  }
};

const loadUser = async () => {
  const res = await axios.get('/auth/user');
  currentUser.value = res.data.user;
};

const loadAvailableCategories = async () => {
  const res = await axios.get('/daily-menu-details/available-categories');
  availableCategories.value = res.data.data || [];
};

const loadRecipes = async () => {
  const categories = ['main', 'side', 'fruit', 'drink'];
  const responses = await Promise.all(categories.map(c => axios.get('/menu-recipes/by-category', { params: { category: c } })));
  recipesByCategory.value = {
    main: responses[0].data.data || [],
    side: responses[1].data.data || [],
    fruit: responses[2].data.data || [],
    drink: responses[3].data.data || [],
  };
};

const loadData = async () => {
  loading.value = true;
  try {
    const params = {};
    if (filters.value.date) {
      params.date = filters.value.date;
    }
    if (filters.value.recipient_category) {
      params.recipient_category = filters.value.recipient_category;
    }
    const res = await axios.get('/daily-menu-details', { params });
    menus.value = res.data.data || [];
  } catch (e) {
    toast.error('Error', 'Gagal memuat menu');
  } finally {
    loading.value = false;
  }
};

const handleAddClick = () => {
  resetForm();
  showModal.value = true;
  loadMenusForSelectedDate();
};

const handleModalClose = () => {
  showModal.value = false;
  editingMenu.value = null;
  resetForm();
};

const resetForm = () => {
  form.value = {
    menu_date: filters.value.date || new Date().toISOString().split('T')[0],
    recipient_category: '',
    main_recipe_id: '',
    side_recipe_id: '',
    fruit_recipe_id: '',
    drink_recipe_id: '',
    notes: ''
  };
};

const saveMenu = async () => {
  saving.value = true;
  try {
    const url = editingMenu.value ? `/daily-menu-details/${editingMenu.value.id}` : '/daily-menu-details';
    const method = editingMenu.value ? 'put' : 'post';
    await axios[method](url, form.value);
    toast.success('Berhasil', 'Menu tersimpan');
    handleModalClose();
    loadData();
  } catch (e) {
    toast.error('Error', e.response?.data?.message || 'Gagal menyimpan menu');
  } finally {
    saving.value = false;
  }
};

const editMenu = (menu) => {
  editingMenu.value = menu;
  form.value = {
    menu_date: menu.menu_date,
    recipient_category: menu.recipient_category,
    main_recipe_id: menu.main_recipe_id || '',
    side_recipe_id: menu.side_recipe_id || '',
    fruit_recipe_id: menu.fruit_recipe_id || '',
    drink_recipe_id: menu.drink_recipe_id || '',
    notes: menu.notes || ''
  };
  showModal.value = true;
  loadMenusForSelectedDate();
};

const deleteMenu = async (menu) => {
  if (!confirm('Hapus menu ini?')) return;
  await axios.delete(`/daily-menu-details/${menu.id}`);
  loadData();
};

const formatDate = (date) => new Date(date).toLocaleDateString('id-ID', {
  weekday: 'long',
  year: 'numeric',
  month: 'long',
  day: 'numeric'
});
const getCategoryLabel = (category) => (availableCategories.value.find(c => c.category === category)?.label || category);

watch(
  () => form.value.menu_date,
  () => {
    if (showModal.value) loadMenusForSelectedDate();
  }
);

watch(
  selectableCategories,
  (cats) => {
    if (!showModal.value) return;
    const current = form.value.recipient_category;
    if (current && !(cats || []).some((c) => c.category === current)) {
      form.value.recipient_category = '';
    }
  },
  { deep: true }
);

onMounted(async () => {
  await loadUser();
  await loadAvailableCategories();
  await loadRecipes();
  await loadData();
});
</script>

