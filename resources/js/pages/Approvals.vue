<template>
  <div class="p-4 space-y-4">
    <!-- Header -->
    <div class="flex items-center justify-between">
      <h2 class="text-xl font-bold text-gray-900">Approval</h2>
      <div class="flex gap-2">
        <select v-model="filters.status" @change="loadData" class="px-3 py-2 border border-gray-300 rounded-lg text-sm">
          <option value="">Semua Status</option>
          <option value="pending">Pending</option>
          <option value="approved">Approved</option>
          <option value="rejected">Rejected</option>
        </select>
      </div>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-3 gap-2">
      <AndroidCard class="p-3 text-center">
        <p class="text-xs text-gray-500">Pending</p>
        <p class="text-xl font-bold text-yellow-600">{{ stats.pending }}</p>
      </AndroidCard>
      <AndroidCard class="p-3 text-center">
        <p class="text-xs text-gray-500">Approved</p>
        <p class="text-xl font-bold text-green-600">{{ stats.approved }}</p>
      </AndroidCard>
      <AndroidCard class="p-3 text-center">
        <p class="text-xs text-gray-500">Rejected</p>
        <p class="text-xl font-bold text-red-600">{{ stats.rejected }}</p>
      </AndroidCard>
    </div>

    <!-- List -->
    <div v-if="loading" class="text-center py-8">
      <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
    </div>

    <div v-else-if="approvals.length === 0" class="text-center py-8 text-gray-500">
      Tidak ada approval
    </div>

    <div v-else class="space-y-3">
      <AndroidCard
        v-for="approval in approvals"
        :key="approval.id"
        class="p-4"
        :class="{
          'border-yellow-500': approval.status === 'pending',
          'border-green-500': approval.status === 'approved',
          'border-red-500': approval.status === 'rejected'
        }"
      >
        <div class="flex items-start justify-between mb-3">
          <div class="flex-1">
            <h3 class="font-semibold text-gray-900">{{ getTypeLabel(approval.type) }}</h3>
            <p class="text-sm text-gray-600 mt-1">
              Diminta oleh: {{ approval.requester?.name }}
            </p>
            <p v-if="approval.amount" class="text-sm font-medium text-gray-900 mt-1">
              Jumlah: {{ formatCurrency(approval.amount) }}
            </p>
            <p class="text-xs text-gray-500 mt-1">
              {{ formatDate(approval.requested_at) }}
            </p>
          </div>
          <span
            :class="{
              'bg-yellow-100 text-yellow-700': approval.status === 'pending',
              'bg-green-100 text-green-700': approval.status === 'approved',
              'bg-red-100 text-red-700': approval.status === 'rejected'
            }"
            class="px-2 py-1 text-xs rounded-full"
          >
            {{ getStatusLabel(approval.status) }}
          </span>
        </div>
        <p v-if="approval.request_notes" class="text-sm text-gray-600 mb-3">
          {{ approval.request_notes }}
        </p>
        <div v-if="approval.status === 'pending' && canApprove" class="flex gap-2">
          <AndroidButton
            @click="approve(approval.id)"
            variant="primary"
            size="sm"
            class="flex-1"
          >
            Approve
          </AndroidButton>
          <AndroidButton
            @click="showRejectModal(approval.id)"
            variant="outline"
            size="sm"
            class="flex-1"
          >
            Reject
          </AndroidButton>
        </div>
        <div v-if="approval.status === 'rejected' && approval.rejection_reason" class="mt-2 p-2 bg-red-50 rounded text-sm text-red-700">
          Alasan: {{ approval.rejection_reason }}
        </div>
      </AndroidCard>
    </div>

    <!-- Reject Modal -->
    <AndroidModal v-model="showRejectModalState" title="Tolak Approval" @close="resetRejectForm">
      <form @submit.prevent="rejectApproval" class="space-y-4">
        <AndroidInput
          v-model="rejectForm.reason"
          label="Alasan Penolakan"
          type="textarea"
          required
          placeholder="Masukkan alasan penolakan..."
        />
        <div class="flex gap-2 pt-4">
          <AndroidButton type="button" variant="outline" @click="showRejectModalState = false" class="flex-1">
            Batal
          </AndroidButton>
          <AndroidButton type="submit" variant="primary" :loading="processing" class="flex-1">
            Tolak
          </AndroidButton>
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

const approvals = ref([]);
const loading = ref(false);
const processing = ref(false);
const showRejectModalState = ref(false);
const currentApprovalId = ref(null);

const filters = ref({
  status: 'pending'
});

const rejectForm = ref({
  reason: ''
});

const stats = computed(() => {
  const pending = approvals.value.filter(a => a.status === 'pending').length;
  const approved = approvals.value.filter(a => a.status === 'approved').length;
  const rejected = approvals.value.filter(a => a.status === 'rejected').length;
  return { pending, approved, rejected };
});

const canApprove = computed(() => {
  // Check if user role is pimpinan or admin
  // TODO: Get from auth store
  return true;
});

const loadData = async () => {
  loading.value = true;
  try {
    const params = {};
    if (filters.value.status) params.status = filters.value.status;
    
    const response = await axios.get('/approvals', { params });
    approvals.value = response.data.data || response.data;
  } catch (error) {
    toast.error('Error', 'Gagal memuat data');
  } finally {
    loading.value = false;
  }
};

const approve = async (id) => {
  processing.value = true;
  try {
    await axios.post(`/approvals/${id}/approve`);
    toast.success('Berhasil', 'Approval berhasil disetujui');
    loadData();
  } catch (error) {
    toast.error('Error', error.response?.data?.message || 'Gagal menyetujui');
  } finally {
    processing.value = false;
  }
};

const showRejectModal = (id) => {
  currentApprovalId.value = id;
  showRejectModalState.value = true;
};

const rejectApproval = async () => {
  if (!currentApprovalId.value) return;
  
  processing.value = true;
  try {
    await axios.post(`/approvals/${currentApprovalId.value}/reject`, {
      reason: rejectForm.value.reason
    });
    toast.success('Berhasil', 'Approval ditolak');
    showRejectModalState.value = false;
    resetRejectForm();
    loadData();
  } catch (error) {
    toast.error('Error', error.response?.data?.message || 'Gagal menolak');
  } finally {
    processing.value = false;
  }
};

const resetRejectForm = () => {
  rejectForm.value = { reason: '' };
  currentApprovalId.value = null;
};

const getTypeLabel = (type) => {
  const labels = {
    invoice: 'Invoice',
    purchase_order: 'Purchase Order',
    purchase: 'Pembelian',
    procurement: 'Pengadaan',
    other: 'Lainnya'
  };
  return labels[type] || type;
};

const getStatusLabel = (status) => {
  const labels = {
    pending: 'Pending',
    approved: 'Disetujui',
    rejected: 'Ditolak',
    cancelled: 'Dibatalkan'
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
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  });
};

onMounted(() => {
  loadData();
});
</script>
