<template>
  <div class="p-4 space-y-4">
    <div class="flex items-center justify-between mb-4">
      <h2 class="text-lg font-semibold text-gray-900">Query Harga</h2>
      <div class="flex space-x-2">
        <select
          v-model="statusFilter"
          class="px-3 py-2 rounded-lg text-sm border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500"
          @change="loadPriceQueries"
        >
          <option value="">Semua Status</option>
          <option value="pending">Menunggu</option>
          <option value="contacted">Dihubungi</option>
          <option value="responded">Sudah Direspons</option>
          <option value="failed">Gagal</option>
        </select>
      </div>
    </div>

    <div v-if="loading" class="flex justify-center py-8">
      <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
    </div>

    <div v-else-if="priceQueries.length === 0" class="text-center py-12">
      <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
      </svg>
      <p class="mt-2 text-sm text-gray-500">Belum ada query harga</p>
    </div>

    <div v-else class="space-y-3">
      <AndroidCard
        v-for="query in priceQueries"
        :key="query.id"
        clickable
        class="p-4"
        @click="viewQuery(query)"
      >
        <div class="flex items-start justify-between">
          <div class="flex-1">
            <div class="flex items-center space-x-2 mb-2">
              <span 
                class="px-2 py-1 rounded-full text-xs font-medium"
                :class="getStatusClass(query.status)"
              >
                {{ getStatusLabel(query.status) }}
              </span>
            </div>
            <p class="text-sm font-medium text-gray-900 mb-1" v-if="query.raw_material">
              {{ query.raw_material.name }} ({{ query.raw_material.code }})
            </p>
            <p class="text-sm text-gray-500 mb-1" v-if="query.raw_material">
              Satuan: {{ query.raw_material.unit }}
            </p>
            <div v-if="query.quoted_price" class="mt-2">
              <p class="text-sm text-gray-600">
                Harga yang Dikutip: <span class="font-semibold text-blue-600">{{ formatCurrency(query.quoted_price) }}</span>
              </p>
            </div>
            <div v-if="query.quoted_stock" class="mt-1">
              <p class="text-sm text-gray-600">
                Stok Tersedia: <span class="font-semibold">{{ query.quoted_stock }} {{ query.raw_material?.unit }}</span>
              </p>
            </div>
            <p class="text-xs text-gray-500 mt-2">
              Dibuat: {{ formatDate(query.created_at) }}
            </p>
            <p class="text-xs text-gray-500" v-if="query.responded_at">
              Direspons: {{ formatDate(query.responded_at) }}
            </p>
          </div>
          <div class="ml-4 flex space-x-2">
            <button
              v-if="currentUser?.role?.slug === 'supplier' && (query.status === 'pending' || query.status === 'contacted')"
              @click.stop="respondQuery(query)"
              class="px-3 py-1.5 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors"
            >
              Respons
            </button>
            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
          </div>
        </div>
      </AndroidCard>
    </div>

    <!-- Respond Query Modal -->
    <AndroidModal
      v-model:show="showRespondModal"
      title="Respons Query Harga"
      @confirm="handleRespondQuery"
    >
      <div class="space-y-4">
        <div v-if="selectedQuery?.raw_material">
          <p class="text-sm text-gray-600 mb-2">
            <strong>Bahan Baku:</strong> {{ selectedQuery.raw_material.name }} ({{ selectedQuery.raw_material.code }})
          </p>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">
            Harga yang Dikutip <span class="text-red-500">*</span>
          </label>
          <input
            v-model.number="respondForm.quoted_price"
            type="number"
            step="0.01"
            min="0"
            class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            placeholder="0.00"
            required
          />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">
            Stok Tersedia
          </label>
          <input
            v-model.number="respondForm.quoted_stock"
            type="number"
            step="0.01"
            min="0"
            class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            placeholder="0.00"
          />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">
            Catatan Respons
          </label>
          <textarea
            v-model="respondForm.response_notes"
            rows="3"
            class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            placeholder="Tambahkan catatan jika diperlukan..."
          ></textarea>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">
            Rekomendasi
          </label>
          <select
            v-model="respondForm.recommendation"
            class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
          >
            <option value="">Pilih Rekomendasi</option>
            <option value="buy">Beli</option>
            <option value="wait">Tunggu</option>
            <option value="alternative">Alternatif</option>
          </select>
        </div>
      </div>
    </AndroidModal>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import AndroidCard from '../components/AndroidCard.vue';
import AndroidModal from '../components/AndroidModal.vue';
import axios from 'axios';

const router = useRouter();
const priceQueries = ref([]);
const loading = ref(false);
const statusFilter = ref('');
const showRespondModal = ref(false);
const selectedQuery = ref(null);
const respondForm = ref({
  quoted_price: null,
  quoted_stock: null,
  response_notes: '',
  recommendation: ''
});
const currentUser = ref(null);

const formatDate = (date) => {
  if (!date) return '-';
  return new Date(date).toLocaleDateString('id-ID', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  });
};

const formatCurrency = (amount) => {
  if (!amount && amount !== 0) return 'Rp 0';
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0
  }).format(amount || 0);
};

const getStatusClass = (status) => {
  const classes = {
    'pending': 'bg-yellow-100 text-yellow-800',
    'contacted': 'bg-blue-100 text-blue-800',
    'responded': 'bg-green-100 text-green-800',
    'failed': 'bg-red-100 text-red-800',
  };
  return classes[status] || 'bg-gray-100 text-gray-800';
};

const getStatusLabel = (status) => {
  const labels = {
    'pending': 'Menunggu',
    'contacted': 'Dihubungi',
    'responded': 'Sudah Direspons',
    'failed': 'Gagal',
  };
  return labels[status] || status;
};

const loadPriceQueries = async () => {
  loading.value = true;
  try {
    const params = {};
    if (statusFilter.value) {
      params.status = statusFilter.value;
    }
    
    const response = await axios.get('/supplier-price-queries', { params });
    priceQueries.value = response.data.data?.data || response.data.data || [];
  } catch (error) {
    console.error('Error loading price queries:', error);
  } finally {
    loading.value = false;
  }
};

const loadCurrentUser = async () => {
  try {
    const response = await axios.get('/auth/user');
    currentUser.value = response.data.user;
  } catch (error) {
    console.error('Error loading user:', error);
  }
};

const viewQuery = (query) => {
  // Navigate to query detail or show modal
  console.log('View Query:', query);
};

const respondQuery = (query) => {
  selectedQuery.value = query;
  respondForm.value = {
    quoted_price: null,
    quoted_stock: null,
    response_notes: '',
    recommendation: ''
  };
  showRespondModal.value = true;
};

const handleRespondQuery = async () => {
  if (!selectedQuery.value || !respondForm.value.quoted_price) {
    alert('Harga yang dikutip harus diisi');
    return;
  }
  
  try {
    await axios.post(`/supplier-price-queries/${selectedQuery.value.id}/respond`, respondForm.value);
    showRespondModal.value = false;
    selectedQuery.value = null;
    respondForm.value = {
      quoted_price: null,
      quoted_stock: null,
      response_notes: '',
      recommendation: ''
    };
    await loadPriceQueries();
  } catch (error) {
    console.error('Error responding to query:', error);
    alert(error.response?.data?.message || 'Gagal merespons query harga');
  }
};

onMounted(async () => {
  await loadCurrentUser();
  await loadPriceQueries();
});
</script>
