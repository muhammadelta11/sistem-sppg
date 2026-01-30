<template>
  <div class="space-y-4">
    <div class="flex items-center justify-between">
      <div>
        <h2 class="text-xl font-bold text-gray-900">Ringkasan Bahan Baku</h2>
        <p class="text-sm text-gray-600 mt-1">Rekap total bahan per tanggal</p>
      </div>
    </div>

    <div class="flex gap-2">
      <input v-model="filters.date" type="date" @change="loadSummary" class="px-3 py-2 border rounded-lg" />
      <select v-model="filters.recipient_category" @change="loadSummary" class="px-3 py-2 border rounded-lg">
        <option value="">Semua Kategori</option>
        <option v-for="cat in categories" :key="cat.category" :value="cat.category">{{ cat.label }}</option>
      </select>
      <AndroidButton @click="loadSummary" variant="outline" size="sm">Filter</AndroidButton>
    </div>

    <div v-if="loading" class="text-center py-8">
      <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
    </div>

    <div v-else-if="(!summary.bahan_pokok || summary.bahan_pokok.length === 0) && (!summary.bahan_masak || summary.bahan_masak.length === 0)" class="text-center py-8 text-gray-500">
      Tidak ada data ringkasan.
    </div>

    <div v-else class="space-y-4">
      <!-- Bahan Pokok -->
      <div v-if="summary.bahan_pokok && summary.bahan_pokok.length > 0">
        <h3 class="text-lg font-semibold text-gray-900 mb-3">Bahan Pokok</h3>
        <div class="space-y-2">
          <AndroidCard v-for="item in summary.bahan_pokok" :key="item.ingredient_name + item.unit" class="p-4 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
              <div>
                <p class="font-semibold text-gray-900">{{ item.ingredient_name }}</p>
                <p class="text-xs text-gray-500">Total</p>
              </div>
              <div class="text-right">
                <p class="text-lg font-bold text-blue-600">{{ formatQuantity(item.total_quantity) }} {{ item.unit }}</p>
              </div>
            </div>
          </AndroidCard>
        </div>
      </div>

      <!-- Bahan Masak -->
      <div v-if="summary.bahan_masak && summary.bahan_masak.length > 0">
        <h3 class="text-lg font-semibold text-gray-900 mb-3">Bahan Masak</h3>
        <div class="space-y-2">
          <AndroidCard v-for="item in summary.bahan_masak" :key="item.ingredient_name + item.unit" class="p-4 border-l-4 border-teal-500">
            <div class="flex items-center justify-between">
              <div>
                <p class="font-semibold text-gray-900">{{ item.ingredient_name }}</p>
                <p class="text-xs text-gray-500">Total</p>
              </div>
              <div class="text-right">
                <p class="text-lg font-bold text-teal-600">{{ formatQuantity(item.total_quantity) }} {{ item.unit }}</p>
              </div>
            </div>
          </AndroidCard>
        </div>
      </div>
    </div>

    <div class="pt-4 border-t">
      <h3 class="text-lg font-semibold text-gray-900 mb-3">Detail Menu & Bahan</h3>
      <div v-if="Object.keys(menuSummary).length === 0" class="text-sm text-gray-500">Belum ada menu.</div>
      <div v-else class="space-y-3">
        <AndroidCard v-for="group in Object.values(menuSummary)" :key="group.category" class="p-4">
          <div class="mb-2">
            <p class="font-semibold text-gray-900">{{ group.category_label }}</p>
            <p class="text-xs text-gray-500">{{ formatDate(filters.date) }}</p>
          </div>
          <div v-for="menu in group.menus" :key="menu.id" class="border-t pt-2 mt-2">
            <p class="text-sm text-gray-700">
              Menu: <span class="font-medium">{{ menu.main_menu || '-' }}</span>
              <span v-if="menu.side_menu"> • {{ menu.side_menu }}</span>
              <span v-if="menu.fruit_menu"> • {{ menu.fruit_menu }}</span>
              <span v-if="menu.drink_menu"> • {{ menu.drink_menu }}</span>
            </p>
            <div class="mt-2">
              <!-- Bahan Pokok -->
              <div v-if="menu.ingredients && menu.ingredients.length > 0">
                <p class="text-xs font-medium text-gray-700 mb-1">Bahan Pokok:</p>
                <div v-for="ing in menu.ingredients" :key="ing.ingredient_name + ing.unit" class="text-xs text-gray-700 flex justify-between pl-2 border-l-2 border-blue-300 mb-1">
                  <span>{{ ing.ingredient_name }}</span>
                  <span>{{ formatQuantity(ing.total_quantity) }} {{ ing.unit }}</span>
                </div>
              </div>
              
              <!-- Bahan Masak -->
              <div v-if="menu.bahan_masak && menu.bahan_masak.length > 0" class="mt-2">
                <p class="text-xs font-medium text-gray-700 mb-1">Bahan Masak:</p>
                <div v-for="bahan in menu.bahan_masak" :key="bahan.ingredient_name + bahan.unit" class="text-xs text-gray-700 flex justify-between pl-2 border-l-2 border-teal-300 mb-1">
                  <span>{{ bahan.ingredient_name }}</span>
                  <span>{{ formatQuantity(bahan.total_quantity) }} {{ bahan.unit }}</span>
                </div>
              </div>
              
              <p class="text-xs text-gray-500 mt-2">Total bahan menu: {{ formatQuantity(menu.total_materials) }}</p>
            </div>
          </div>
        </AndroidCard>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import AndroidCard from '../components/AndroidCard.vue';
import AndroidButton from '../components/AndroidButton.vue';

const summary = ref({ bahan_pokok: [], bahan_masak: [] });
const menuSummary = ref({});
const categories = ref([]);
const loading = ref(false);

const filters = ref({
  date: new Date().toISOString().split('T')[0],
  recipient_category: ''
});

const loadCategories = async () => {
  const res = await axios.get('/daily-menu-details/available-categories');
  categories.value = res.data.data || [];
};

const loadSummary = async () => {
  loading.value = true;
  try {
    const params = { date: filters.value.date, recipient_category: filters.value.recipient_category || undefined };
    const res = await axios.get('/daily-menu-details/materials-summary', { params });
    const data = res.data.data || { bahan_pokok: [], bahan_masak: [] };
    summary.value = {
      bahan_pokok: data.bahan_pokok || [],
      bahan_masak: data.bahan_masak || []
    };
    const menuRes = await axios.get('/daily-menu-details/menu-summary', { params });
    menuSummary.value = menuRes.data.data || {};
  } finally {
    loading.value = false;
  }
};

const formatQuantity = (qty) => new Intl.NumberFormat('id-ID').format(qty || 0);
const formatDate = (date) => new Date(date).toLocaleDateString('id-ID', {
  weekday: 'long',
  year: 'numeric',
  month: 'long',
  day: 'numeric'
});

onMounted(async () => {
  await loadCategories();
  await loadSummary();
});
</script>

