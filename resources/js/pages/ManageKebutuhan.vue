<template>
  <div class="p-4 space-y-4">
    <!-- Header -->
    <div class="mb-6">
      <h2 class="text-xl font-bold text-gray-900">Manage Kebutuhan</h2>
      <p class="text-sm text-gray-600 mt-1">Input jumlah penerima manfaat per kategori</p>
    </div>

    <!-- Summary Card -->
    <div v-if="summary" class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-6">
      <AndroidCard class="p-4">
        <p class="text-xs text-gray-500 mb-1">Total Penerima</p>
        <p class="text-2xl font-bold text-blue-600">{{ summary.total_count || 0 }}</p>
      </AndroidCard>
      <AndroidCard class="p-4">
        <p class="text-xs text-gray-500 mb-1">Kategori Terisi</p>
        <p class="text-2xl font-bold text-green-600">{{ summary.categories_count || 0 }} / {{ requirements.length }}</p>
      </AndroidCard>
      <AndroidCard class="p-4">
        <p class="text-xs text-gray-500 mb-1">Status</p>
        <p class="text-lg font-bold" :class="summary.total_count > 0 ? 'text-green-600' : 'text-gray-400'">
          {{ summary.total_count > 0 ? 'Ada Data' : 'Belum Ada Data' }}
        </p>
      </AndroidCard>
    </div>

    <!-- Loading -->
    <div v-if="loading" class="text-center py-8">
      <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
    </div>

    <!-- Form -->
    <div v-else class="space-y-4">
      <AndroidCard class="p-6">
        <form @submit.prevent="saveAll" class="space-y-4">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div
              v-for="req in requirements"
              :key="req.recipient_category"
              class="space-y-2"
            >
              <label class="block text-sm font-medium text-gray-700">
                {{ req.category_label }}
              </label>
              <AndroidInput
                v-model.number="req.total_count"
                type="number"
                min="0"
                placeholder="0"
                class="w-full"
              />
            </div>
          </div>

          <div class="flex gap-2 pt-4 border-t">
            <AndroidButton 
              type="button" 
              variant="outline" 
              @click="resetForm" 
              class="flex-1"
            >
              Reset
            </AndroidButton>
            <AndroidButton 
              type="submit" 
              variant="primary" 
              :loading="saving" 
              class="flex-1"
            >
              Simpan Semua
            </AndroidButton>
          </div>
        </form>
      </AndroidCard>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import { useToastStore } from '../stores/toast';
import AndroidCard from '../components/AndroidCard.vue';
import AndroidButton from '../components/AndroidButton.vue';
import AndroidInput from '../components/AndroidInput.vue';

const toast = useToastStore();

// Data
const requirements = ref([]);
const summary = ref(null);
const loading = ref(false);
const saving = ref(false);
const originalData = ref([]);

// Load data
const loadData = async () => {
  loading.value = true;
  try {
    const [requirementsResponse, summaryResponse] = await Promise.all([
      axios.get('/mitra-recipient-requirements'),
      axios.get('/mitra-recipient-requirements/summary')
    ]);

    requirements.value = requirementsResponse.data.data || requirementsResponse.data || [];
    summary.value = summaryResponse.data.data || summaryResponse.data || null;
    
    // Save original data for reset
    originalData.value = JSON.parse(JSON.stringify(requirements.value));
  } catch (error) {
    console.error('Error loading data:', error);
    toast.error('Error', 'Gagal memuat data');
  } finally {
    loading.value = false;
  }
};

// Save all
const saveAll = async () => {
  saving.value = true;
  try {
    const payload = {
      requirements: requirements.value.map(req => ({
        recipient_category: req.recipient_category,
        total_count: req.total_count || 0
      }))
    };

    await axios.post('/mitra-recipient-requirements/bulk-update', payload);
    toast.success('Berhasil', 'Semua data berhasil disimpan');
    
    // Reload data
    await loadData();
  } catch (error) {
    console.error('Error saving data:', error);
    toast.error('Error', error.response?.data?.message || 'Gagal menyimpan data');
  } finally {
    saving.value = false;
  }
};

// Reset form
const resetForm = () => {
  if (confirm('Yakin ingin reset semua data ke nilai sebelumnya?')) {
    requirements.value = JSON.parse(JSON.stringify(originalData.value));
    toast.success('Berhasil', 'Data direset');
  }
};

onMounted(async () => {
  await loadData();
});
</script>

