<template>
  <div class="space-y-4">
    <div class="flex items-center justify-between">
      <div>
        <h2 class="text-xl font-bold text-gray-900">Total Porsi</h2>
        <p class="text-sm text-gray-600 mt-1">Rekap total porsi per tanggal</p>
      </div>
    </div>

    <div class="flex gap-2">
      <input 
        v-model="filters.date" 
        type="date" 
        @change="loadTotalPorsi" 
        class="px-3 py-2 border rounded-lg"
        placeholder="Pilih tanggal"
      />
      <AndroidButton @click="loadTotalPorsi" variant="outline" size="sm">Filter</AndroidButton>
      <AndroidButton @click="resetFilter" variant="outline" size="sm">Reset</AndroidButton>
    </div>

    <div v-if="loading" class="text-center py-8">
      <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
    </div>

    <div v-else-if="totalPorsi.length === 0" class="text-center py-8 text-gray-500">
      Tidak ada data total porsi.
    </div>

    <div v-else class="space-y-3">
      <AndroidCard v-for="item in totalPorsi" :key="item.date" class="p-4">
        <div class="flex items-center justify-between">
          <div class="flex-1">
            <div class="flex items-center gap-2 mb-2">
              <h3 class="font-semibold text-gray-900 capitalize">{{ item.day_name }}</h3>
              <span class="text-sm text-gray-500">•</span>
              <p class="text-sm text-gray-600">{{ item.formatted_date }}</p>
            </div>
            <div v-if="item.categories.length > 0" class="mt-2 space-y-1">
              <p class="text-xs text-gray-500 mb-1">Detail per kategori:</p>
              <div v-for="cat in item.categories" :key="cat.category" class="text-xs text-gray-600 flex items-center gap-2">
                <span class="w-32">{{ cat.category_label }}:</span>
                <span class="font-medium">{{ formatNumber(cat.count) }} porsi</span>
              </div>
            </div>
          </div>
          <div class="text-right ml-4">
            <p class="text-sm text-gray-500 mb-1">Total Porsi</p>
            <p class="text-2xl font-bold text-blue-600">{{ formatNumber(item.total_porsi) }}</p>
          </div>
        </div>
      </AndroidCard>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import AndroidCard from '../components/AndroidCard.vue';
import AndroidButton from '../components/AndroidButton.vue';

const totalPorsi = ref([]);
const loading = ref(false);

const filters = ref({
  date: ''
});

const loadTotalPorsi = async () => {
  loading.value = true;
  try {
    const params = {};
    if (filters.value.date) {
      params.date = filters.value.date;
    }
    const res = await axios.get('/daily-menu-details/total-porsi', { params });
    totalPorsi.value = res.data.data || [];
  } catch (error) {
    console.error('Error loading total porsi:', error);
  } finally {
    loading.value = false;
  }
};

const resetFilter = () => {
  filters.value.date = '';
  loadTotalPorsi();
};

const formatNumber = (num) => new Intl.NumberFormat('id-ID').format(num || 0);

onMounted(() => {
  loadTotalPorsi();
});
</script>

