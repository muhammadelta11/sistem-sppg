<template>
  <div class="p-4 space-y-4">
    <!-- Header -->
    <div class="flex items-center justify-between">
      <h2 class="text-xl font-bold text-gray-900">AI Engine</h2>
      <AndroidButton @click="generateAll" variant="primary" size="sm" :loading="generating">
        Generate All
      </AndroidButton>
    </div>

    <!-- Tabs -->
    <div class="flex border-b border-gray-200">
      <button
        v-for="tab in tabs"
        :key="tab.id"
        @click="activeTab = tab.id"
        :class="activeTab === tab.id ? 'border-b-2 border-blue-600 text-blue-600' : 'text-gray-600'"
        class="px-4 py-2 font-medium"
      >
        {{ tab.label }}
      </button>
    </div>

    <!-- Predictions Tab -->
    <div v-if="activeTab === 'predictions'" class="space-y-4">
      <div class="flex gap-2">
        <select v-model="predictionFilters.type" @change="loadPredictions" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg">
          <option value="">Semua Tipe</option>
          <option value="stock_depletion">Prediksi Stok Habis</option>
          <option value="consumption">Prediksi Konsumsi</option>
        </select>
        <select v-model="predictionFilters.status" @change="loadPredictions" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg">
          <option value="">Semua Status</option>
          <option value="active">Active</option>
          <option value="expired">Expired</option>
          <option value="validated">Validated</option>
        </select>
      </div>

      <div v-if="predictionsLoading" class="text-center py-8">
        <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
      </div>
      <div v-else-if="predictions.length === 0" class="text-center py-8 text-gray-500">
        Belum ada prediksi
      </div>
      <div v-else class="space-y-3">
        <AndroidCard v-for="prediction in predictions" :key="prediction.id" class="p-4">
          <div class="flex items-start justify-between mb-3">
            <div class="flex-1">
              <h3 class="font-semibold text-gray-900">{{ prediction.raw_material?.name }}</h3>
              <p class="text-sm text-gray-600 mt-1">
                {{ getTypeLabel(prediction.type) }}
              </p>
            </div>
            <span
              :class="{
                'bg-green-100 text-green-700': prediction.status === 'active',
                'bg-yellow-100 text-yellow-700': prediction.status === 'pending',
                'bg-gray-100 text-gray-700': prediction.status === 'expired'
              }"
              class="px-2 py-1 text-xs rounded-full"
            >
              {{ prediction.status }}
            </span>
          </div>
          <div class="space-y-2">
            <div class="flex justify-between text-sm">
              <span class="text-gray-600">Prediksi:</span>
              <span class="font-medium">
                {{ prediction.predicted_value }} {{ prediction.predicted_unit }}
              </span>
            </div>
            <div class="flex justify-between text-sm">
              <span class="text-gray-600">Tanggal:</span>
              <span class="font-medium">{{ formatDate(prediction.prediction_date) }}</span>
            </div>
            <div class="flex justify-between text-sm">
              <span class="text-gray-600">Confidence:</span>
              <span class="font-medium">{{ prediction.confidence_score }}%</span>
            </div>
          </div>
        </AndroidCard>
      </div>
    </div>

    <!-- Recommendations Tab -->
    <div v-if="activeTab === 'recommendations'" class="space-y-4">
      <div class="flex gap-2">
        <select v-model="recommendationFilters.type" @change="loadRecommendations" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg">
          <option value="">Semua Tipe</option>
          <option value="purchase_quantity">Rekomendasi Pembelian</option>
          <option value="menu_optimization">Optimasi Menu</option>
          <option value="cost_optimization">Optimasi Biaya</option>
          <option value="supplier_selection">Pemilihan Supplier</option>
        </select>
        <select v-model="recommendationFilters.status" @change="loadRecommendations" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg">
          <option value="">Semua Status</option>
          <option value="pending">Pending</option>
          <option value="accepted">Accepted</option>
          <option value="rejected">Rejected</option>
          <option value="implemented">Implemented</option>
        </select>
      </div>

      <div v-if="recommendationsLoading" class="text-center py-8">
        <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
      </div>
      <div v-else-if="recommendations.length === 0" class="text-center py-8 text-gray-500">
        Belum ada rekomendasi
      </div>
      <div v-else class="space-y-3">
        <AndroidCard v-for="recommendation in recommendations" :key="recommendation.id" class="p-4">
          <div class="flex items-start justify-between mb-3">
            <div class="flex-1">
              <h3 class="font-semibold text-gray-900">
                {{ recommendation.raw_material?.name || recommendation.menu?.name || 'Rekomendasi' }}
              </h3>
              <p class="text-sm text-gray-600 mt-1">
                {{ getTypeLabel(recommendation.type) }}
              </p>
            </div>
            <span
              :class="{
                'bg-yellow-100 text-yellow-700': recommendation.status === 'pending',
                'bg-green-100 text-green-700': recommendation.status === 'accepted',
                'bg-red-100 text-red-700': recommendation.status === 'rejected',
                'bg-blue-100 text-blue-700': recommendation.status === 'implemented'
              }"
              class="px-2 py-1 text-xs rounded-full"
            >
              {{ getStatusLabel(recommendation.status) }}
            </span>
          </div>
          <p class="text-sm text-gray-700 mb-3">{{ recommendation.recommendation }}</p>
          <div v-if="recommendation.expected_benefit" class="mb-3 p-2 bg-green-50 rounded text-sm">
            <span class="text-gray-600">Manfaat yang diharapkan:</span>
            <span class="font-medium text-green-700 ml-2">
              {{ formatCurrency(recommendation.expected_benefit) }}
            </span>
          </div>
          <div class="flex justify-between text-sm mb-3">
            <span class="text-gray-600">Confidence:</span>
            <span class="font-medium">{{ recommendation.confidence_score }}%</span>
          </div>
          <div v-if="recommendation.status === 'pending'" class="flex gap-2">
            <AndroidButton
              @click="acceptRecommendation(recommendation.id)"
              variant="primary"
              size="sm"
              class="flex-1"
            >
              Terima
            </AndroidButton>
            <AndroidButton
              @click="rejectRecommendation(recommendation.id)"
              variant="outline"
              size="sm"
              class="flex-1"
            >
              Tolak
            </AndroidButton>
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
import { useToastStore } from '../stores/toast';

const toast = useToastStore();

const activeTab = ref('predictions');
const tabs = [
  { id: 'predictions', label: 'Prediksi' },
  { id: 'recommendations', label: 'Rekomendasi' }
];

const predictions = ref([]);
const recommendations = ref([]);
const predictionsLoading = ref(false);
const recommendationsLoading = ref(false);
const generating = ref(false);

const predictionFilters = ref({
  type: '',
  status: ''
});

const recommendationFilters = ref({
  type: '',
  status: ''
});

const loadPredictions = async () => {
  predictionsLoading.value = true;
  try {
    const params = {};
    if (predictionFilters.value.type) params.type = predictionFilters.value.type;
    if (predictionFilters.value.status) params.status = predictionFilters.value.status;
    
    const response = await axios.get('/ai/predictions', { params });
    predictions.value = response.data.data || response.data;
  } catch (error) {
    toast.error('Error', 'Gagal memuat prediksi');
  } finally {
    predictionsLoading.value = false;
  }
};

const loadRecommendations = async () => {
  recommendationsLoading.value = true;
  try {
    const params = {};
    if (recommendationFilters.value.type) params.type = recommendationFilters.value.type;
    if (recommendationFilters.value.status) params.status = recommendationFilters.value.status;
    
    const response = await axios.get('/ai/recommendations', { params });
    recommendations.value = response.data.data || response.data;
  } catch (error) {
    toast.error('Error', 'Gagal memuat rekomendasi');
  } finally {
    recommendationsLoading.value = false;
  }
};

const generateAll = async () => {
  generating.value = true;
  try {
    await axios.post('/ai/generate-all');
    toast.success('Berhasil', 'Semua prediksi dan rekomendasi telah di-generate');
    loadPredictions();
    loadRecommendations();
  } catch (error) {
    toast.error('Error', 'Gagal generate');
  } finally {
    generating.value = false;
  }
};

const acceptRecommendation = async (id) => {
  try {
    await axios.post(`/ai/recommendations/${id}/accept`);
    toast.success('Berhasil', 'Rekomendasi diterima');
    loadRecommendations();
  } catch (error) {
    toast.error('Error', 'Gagal menerima rekomendasi');
  }
};

const rejectRecommendation = async (id) => {
  try {
    await axios.post(`/ai/recommendations/${id}/reject`, {
      reason: 'Ditolak oleh user'
    });
    toast.success('Berhasil', 'Rekomendasi ditolak');
    loadRecommendations();
  } catch (error) {
    toast.error('Error', 'Gagal menolak rekomendasi');
  }
};

const getTypeLabel = (type) => {
  const labels = {
    stock_depletion: 'Prediksi Stok Habis',
    consumption: 'Prediksi Konsumsi',
    purchase_quantity: 'Rekomendasi Pembelian',
    menu_optimization: 'Optimasi Menu',
    cost_optimization: 'Optimasi Biaya',
    supplier_selection: 'Pemilihan Supplier'
  };
  return labels[type] || type;
};

const getStatusLabel = (status) => {
  const labels = {
    pending: 'Pending',
    accepted: 'Diterima',
    rejected: 'Ditolak',
    implemented: 'Diimplementasikan'
  };
  return labels[status] || status;
};

const formatCurrency = (amount) => {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR'
  }).format(amount);
};

const formatDate = (date) => {
  return new Date(date).toLocaleDateString('id-ID', {
    day: 'numeric',
    month: 'short',
    year: 'numeric'
  });
};

onMounted(() => {
  loadPredictions();
  loadRecommendations();
});
</script>
