<template>
  <div class="p-4 space-y-4">
    <!-- Header Actions -->
    <div class="flex items-center justify-between mb-4">
      <div>
        <h2 class="text-lg font-semibold text-gray-900">Daftar Belanja</h2>
        <p class="text-sm text-gray-500">Tanggal: {{ formatDate(shoppingDate) }}</p>
      </div>
      <AndroidButton @click="generateShoppingList" :loading="generating">
        Generate
      </AndroidButton>
    </div>

    <!-- Filter -->
    <div class="flex space-x-2 overflow-x-auto pb-2">
      <button
        v-for="day in daysOptions"
        :key="day.value"
        @click="selectedDay = day.value"
        class="px-4 py-2 rounded-full text-sm font-medium whitespace-nowrap transition-colors"
        :class="selectedDay === day.value 
          ? 'bg-blue-600 text-white' 
          : 'bg-gray-100 text-gray-700 hover:bg-gray-200'"
      >
        {{ day.label }}
      </button>
    </div>

    <!-- Shopping List Items -->
    <div v-if="loading" class="flex justify-center py-8">
      <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
    </div>

    <div v-else-if="shoppingList.length === 0" class="text-center py-12">
      <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
      </svg>
      <p class="mt-2 text-sm text-gray-500">Tidak ada item belanja</p>
    </div>

    <div v-else class="space-y-3">
      <AndroidCard
        v-for="item in shoppingList"
        :key="item.id"
        clickable
        class="p-4"
      >
        <div class="flex items-start justify-between">
          <div class="flex-1">
            <h3 class="font-semibold text-gray-900">{{ item.raw_material?.name }}</h3>
            <p class="text-sm text-gray-500 mt-1">
              Kode: {{ item.raw_material?.code }}
            </p>
            <div class="flex items-center space-x-4 mt-2">
              <span class="text-lg font-bold text-blue-600">
                {{ item.required_quantity }} {{ item.unit }}
              </span>
              <span 
                class="px-2 py-1 rounded-full text-xs font-medium"
                :class="item.status === 'pending' 
                  ? 'bg-yellow-100 text-yellow-800' 
                  : 'bg-green-100 text-green-800'"
              >
                {{ item.status === 'pending' ? 'Pending' : 'Dibeli' }}
              </span>
            </div>
          </div>
        </div>
      </AndroidCard>
    </div>

    <!-- FAB -->
    <button
      @click="showAddModal = true"
      class="fixed bottom-24 right-4 w-14 h-14 bg-blue-600 text-white rounded-full shadow-lg flex items-center justify-center hover:bg-blue-700 active:scale-95 transition-all z-10"
    >
      <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
      </svg>
    </button>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import AndroidCard from '../components/AndroidCard.vue';
import AndroidButton from '../components/AndroidButton.vue';
import axios from 'axios';

const shoppingList = ref([]);
const loading = ref(false);
const generating = ref(false);
const selectedDay = ref(1);
const showAddModal = ref(false);

const shoppingDate = computed(() => {
  const date = new Date();
  date.setDate(date.getDate() + selectedDay.value);
  return date;
});

const daysOptions = [
  { label: 'H-1', value: 1 },
  { label: 'H-2', value: 2 },
  { label: 'H-3', value: 3 },
  { label: 'H-7', value: 7 },
];

const formatDate = (date) => {
  return new Intl.DateTimeFormat('id-ID', {
    day: 'numeric',
    month: 'long',
    year: 'numeric'
  }).format(date);
};

const loadShoppingList = async () => {
  loading.value = true;
  try {
    const response = await axios.get('/shopping-lists', {
      params: {
        date: shoppingDate.value.toISOString().split('T')[0],
        days_ahead: selectedDay.value
      }
    });
    shoppingList.value = response.data.items || [];
  } catch (error) {
    console.error('Error loading shopping list:', error);
  } finally {
    loading.value = false;
  }
};

const generateShoppingList = async () => {
  generating.value = true;
  try {
    await axios.post('/shopping-lists/generate', {
      days: 7
    });
    await loadShoppingList();
  } catch (error) {
    console.error('Error generating shopping list:', error);
  } finally {
    generating.value = false;
  }
};

onMounted(() => {
  loadShoppingList();
});
</script>
