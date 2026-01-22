<template>
  <div class="p-4 space-y-4">
    <div class="flex items-center justify-between mb-4">
      <h2 class="text-lg font-semibold text-gray-900">Purchase Order</h2>
      <div class="flex space-x-2">
        <select
          v-model="statusFilter"
          class="px-3 py-2 rounded-lg text-sm border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500"
          @change="loadPurchaseOrders"
        >
          <option value="">Semua Status</option>
          <option value="draft">Draft</option>
          <option value="sent">Terkirim</option>
          <option value="confirmed">Dikonfirmasi</option>
          <option value="completed">Selesai</option>
          <option value="cancelled">Dibatalkan</option>
        </select>
      </div>
    </div>

    <div v-if="loading" class="flex justify-center py-8">
      <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
    </div>

    <div v-else-if="purchaseOrders.length === 0" class="text-center py-12">
      <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
      </svg>
      <p class="mt-2 text-sm text-gray-500">Belum ada purchase order</p>
    </div>

    <div v-else class="space-y-3">
      <AndroidCard
        v-for="po in purchaseOrders"
        :key="po.id"
        clickable
        class="p-4"
        @click="viewPO(po)"
      >
        <div class="flex items-start justify-between">
          <div class="flex-1">
            <div class="flex items-center space-x-2 mb-2">
              <h3 class="font-semibold text-gray-900">{{ po.po_number }}</h3>
              <span 
                class="px-2 py-1 rounded-full text-xs font-medium"
                :class="getStatusClass(po.status)"
              >
                {{ getStatusLabel(po.status) }}
              </span>
              <span 
                v-if="po.type"
                class="px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800"
              >
                {{ po.type === 'daily' ? 'Harian' : 'Mingguan' }}
              </span>
            </div>
            <p class="text-sm text-gray-500 mb-1" v-if="po.supplier">
              {{ po.supplier.name }}
            </p>
            <p class="text-sm text-gray-500 mb-1">
              Tanggal Order: {{ formatDate(po.order_date) }}
            </p>
            <p class="text-sm text-gray-500 mb-2" v-if="po.target_date">
              Tanggal Target: {{ formatDate(po.target_date) }}
            </p>
            <div v-if="po.items && po.items.length > 0" class="mt-2">
              <p class="text-xs text-gray-500">
                {{ po.items.length }} item
              </p>
            </div>
          </div>
          <div class="ml-4 flex space-x-2">
            <button
              v-if="currentUser?.role?.slug === 'supplier' && po.status === 'sent'"
              @click.stop="confirmPO(po)"
              class="px-3 py-1.5 bg-green-600 text-white rounded-lg text-sm font-medium hover:bg-green-700 transition-colors"
            >
              Konfirmasi
            </button>
            <button
              v-if="currentUser?.role?.slug === 'supplier' && po.status === 'sent'"
              @click.stop="rejectPO(po)"
              class="px-3 py-1.5 bg-red-600 text-white rounded-lg text-sm font-medium hover:bg-red-700 transition-colors"
            >
              Tolak
            </button>
            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
          </div>
        </div>
      </AndroidCard>
    </div>

    <!-- Confirm PO Modal -->
    <AndroidModal
      v-model:show="showConfirmModal"
      title="Konfirmasi Purchase Order"
      @confirm="handleConfirmPO"
    >
      <div class="space-y-4">
        <p class="text-sm text-gray-600">
          Apakah Anda yakin ingin mengkonfirmasi Purchase Order <strong>{{ selectedPO?.po_number }}</strong>?
        </p>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">
            Catatan (Opsional)
          </label>
          <textarea
            v-model="confirmNotes"
            rows="3"
            class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            placeholder="Tambahkan catatan jika diperlukan..."
          ></textarea>
        </div>
      </div>
    </AndroidModal>

    <!-- Reject PO Modal -->
    <AndroidModal
      v-model:show="showRejectModal"
      title="Tolak Purchase Order"
      @confirm="handleRejectPO"
    >
      <div class="space-y-4">
        <p class="text-sm text-gray-600">
          Apakah Anda yakin ingin menolak Purchase Order <strong>{{ selectedPO?.po_number }}</strong>?
        </p>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">
            Alasan <span class="text-red-500">*</span>
          </label>
          <textarea
            v-model="rejectReason"
            rows="3"
            class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            placeholder="Alasan penolakan..."
            required
          ></textarea>
        </div>
      </div>
    </AndroidModal>

    <!-- PO Detail Modal -->
    <AndroidModal
      v-model:show="showDetailModal"
      title="Detail Purchase Order"
      size="lg"
    >
      <div v-if="loadingDetail" class="flex justify-center py-8">
        <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
      </div>

      <div v-else-if="selectedPODetail" class="space-y-6">
        <!-- PO Info -->
        <div class="space-y-3">
          <h3 class="text-lg font-semibold text-gray-900">Informasi Purchase Order</h3>
          <div class="grid grid-cols-2 gap-4">
            <div>
              <p class="text-xs text-gray-500 mb-1">Nomor PO</p>
              <p class="text-sm font-medium text-gray-900">{{ selectedPODetail.po_number }}</p>
            </div>
            <div>
              <p class="text-xs text-gray-500 mb-1">Tipe</p>
              <p class="text-sm font-medium text-gray-900">
                {{ selectedPODetail.type === 'daily' ? 'Harian' : 'Mingguan' }}
              </p>
            </div>
            <div>
              <p class="text-xs text-gray-500 mb-1">Tanggal Order</p>
              <p class="text-sm font-medium text-gray-900">{{ formatDate(selectedPODetail.order_date) }}</p>
            </div>
            <div>
              <p class="text-xs text-gray-500 mb-1">Tanggal Target</p>
              <p class="text-sm font-medium text-gray-900">{{ formatDate(selectedPODetail.target_date) }}</p>
            </div>
            <div>
              <p class="text-xs text-gray-500 mb-1">Supplier</p>
              <p class="text-sm font-medium text-gray-900">{{ selectedPODetail.supplier?.name || 'N/A' }}</p>
            </div>
            <div>
              <p class="text-xs text-gray-500 mb-1">Status</p>
              <span 
                class="px-2 py-1 rounded-full text-xs font-medium"
                :class="getStatusClass(selectedPODetail.status)"
              >
                {{ getStatusLabel(selectedPODetail.status) }}
              </span>
            </div>
            <div v-if="selectedPODetail.creator" class="col-span-2">
              <p class="text-xs text-gray-500 mb-1">Dibuat Oleh</p>
              <p class="text-sm font-medium text-gray-900">{{ selectedPODetail.creator.name }}</p>
            </div>
            <div v-if="selectedPODetail.notes" class="col-span-2">
              <p class="text-xs text-gray-500 mb-1">Catatan</p>
              <p class="text-sm text-gray-900 whitespace-pre-wrap">{{ selectedPODetail.notes }}</p>
            </div>
          </div>
        </div>

        <!-- PO Items -->
        <div class="space-y-3">
          <h3 class="text-lg font-semibold text-gray-900">
            Item Purchase Order ({{ selectedPODetail.items?.length || 0 }})
          </h3>
          <div v-if="!selectedPODetail.items || selectedPODetail.items.length === 0" class="text-center py-4 text-gray-500 text-sm">
            Tidak ada item
          </div>
          <div v-else class="space-y-2">
            <div
              v-for="(item, index) in selectedPODetail.items"
              :key="item.id || index"
              class="p-3 border border-gray-200 rounded-lg"
            >
              <div class="flex items-start justify-between">
                <div class="flex-1">
                  <p class="text-sm font-medium text-gray-900 mb-1">
                    {{ item.raw_material?.name || 'N/A' }}
                  </p>
                  <p class="text-xs text-gray-500 mb-1" v-if="item.raw_material?.code">
                    Kode: {{ item.raw_material.code }}
                  </p>
                  <div class="flex items-center space-x-4 mt-2">
                    <div>
                      <p class="text-xs text-gray-500">Jumlah</p>
                      <p class="text-sm font-medium text-gray-900">
                        {{ item.quantity }} {{ item.unit }}
                      </p>
                    </div>
                    <div v-if="item.estimated_price">
                      <p class="text-xs text-gray-500">Harga Estimasi</p>
                      <p class="text-sm font-medium text-gray-900">
                        {{ formatCurrency(item.estimated_price) }}
                      </p>
                    </div>
                    <div v-if="item.estimated_price && item.quantity">
                      <p class="text-xs text-gray-500">Subtotal</p>
                      <p class="text-sm font-medium text-blue-600">
                        {{ formatCurrency(item.estimated_price * item.quantity) }}
                      </p>
                    </div>
                  </div>
                  <p v-if="item.notes" class="text-xs text-gray-500 mt-2">
                    Catatan: {{ item.notes }}
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Related Purchases -->
        <div v-if="selectedPODetail.purchases && selectedPODetail.purchases.length > 0" class="space-y-3">
          <h3 class="text-lg font-semibold text-gray-900">
            Pembelian Terkait ({{ selectedPODetail.purchases.length }})
          </h3>
          <div class="space-y-2">
            <div
              v-for="(purchase, index) in selectedPODetail.purchases"
              :key="purchase.id || index"
              class="p-3 border border-gray-200 rounded-lg"
            >
              <div class="flex items-center justify-between">
                <div>
                  <p class="text-sm font-medium text-gray-900">{{ purchase.purchase_number }}</p>
                  <p class="text-xs text-gray-500">{{ formatDate(purchase.purchase_date) }}</p>
                </div>
                <div class="text-right">
                  <p class="text-sm font-medium text-blue-600">{{ formatCurrency(purchase.total_amount) }}</p>
                  <span 
                    class="px-2 py-1 rounded-full text-xs font-medium"
                    :class="getStatusClass(purchase.status)"
                  >
                    {{ purchase.status }}
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <template #footer>
        <AndroidButton variant="outline" @click="showDetailModal = false">
          Tutup
        </AndroidButton>
      </template>
    </AndroidModal>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import { useRouter } from 'vue-router';
import AndroidCard from '../components/AndroidCard.vue';
import AndroidModal from '../components/AndroidModal.vue';
import AndroidButton from '../components/AndroidButton.vue';
import axios from 'axios';

const router = useRouter();
const purchaseOrders = ref([]);
const loading = ref(false);
const statusFilter = ref('');
const showConfirmModal = ref(false);
const showRejectModal = ref(false);
const showDetailModal = ref(false);
const selectedPO = ref(null);
const selectedPODetail = ref(null);
const loadingDetail = ref(false);
const confirmNotes = ref('');
const rejectReason = ref('');
const currentUser = ref(null);

const formatDate = (date) => {
  if (!date) return '-';
  return new Date(date).toLocaleDateString('id-ID', {
    year: 'numeric',
    month: 'long',
    day: 'numeric'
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
    'draft': 'bg-gray-100 text-gray-800',
    'sent': 'bg-blue-100 text-blue-800',
    'confirmed': 'bg-green-100 text-green-800',
    'completed': 'bg-purple-100 text-purple-800',
    'cancelled': 'bg-red-100 text-red-800',
  };
  return classes[status] || 'bg-gray-100 text-gray-800';
};

const getStatusLabel = (status) => {
  const labels = {
    'draft': 'Draft',
    'sent': 'Terkirim',
    'confirmed': 'Dikonfirmasi',
    'completed': 'Selesai',
    'cancelled': 'Dibatalkan',
  };
  return labels[status] || status;
};

const loadPurchaseOrders = async () => {
  loading.value = true;
  try {
    const params = {};
    if (statusFilter.value) {
      params.status = statusFilter.value;
    }
    
    const response = await axios.get('/purchase-orders', { params });
    purchaseOrders.value = response.data.data?.data || response.data.data || [];
  } catch (error) {
    console.error('Error loading purchase orders:', error);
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

const viewPO = async (po) => {
  selectedPODetail.value = null;
  showDetailModal.value = true;
  loadingDetail.value = true;
  
  try {
    const response = await axios.get(`/purchase-orders/${po.id}`);
    selectedPODetail.value = response.data.data || response.data;
  } catch (error) {
    console.error('Error loading PO detail:', error);
    alert(error.response?.data?.message || 'Gagal memuat detail Purchase Order');
    showDetailModal.value = false;
  } finally {
    loadingDetail.value = false;
  }
};

const confirmPO = (po) => {
  selectedPO.value = po;
  confirmNotes.value = '';
  showConfirmModal.value = true;
};

const handleConfirmPO = async () => {
  if (!selectedPO.value) return;
  
  try {
    await axios.post(`/purchase-orders/${selectedPO.value.id}/confirm`, {
      notes: confirmNotes.value
    });
    showConfirmModal.value = false;
    selectedPO.value = null;
    confirmNotes.value = '';
    await loadPurchaseOrders();
  } catch (error) {
    console.error('Error confirming PO:', error);
    alert(error.response?.data?.message || 'Gagal mengkonfirmasi Purchase Order');
  }
};

const rejectPO = (po) => {
  selectedPO.value = po;
  rejectReason.value = '';
  showRejectModal.value = true;
};

const handleRejectPO = async () => {
  if (!selectedPO.value || !rejectReason.value.trim()) {
    alert('Alasan penolakan harus diisi');
    return;
  }
  
  try {
    await axios.post(`/purchase-orders/${selectedPO.value.id}/reject`, {
      reason: rejectReason.value
    });
    showRejectModal.value = false;
    selectedPO.value = null;
    rejectReason.value = '';
    await loadPurchaseOrders();
  } catch (error) {
    console.error('Error rejecting PO:', error);
    alert(error.response?.data?.message || 'Gagal menolak Purchase Order');
  }
};

onMounted(async () => {
  await loadCurrentUser();
  await loadPurchaseOrders();
});
</script>
