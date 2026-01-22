<template>
  <div class="p-4 space-y-4">
    <div class="flex items-center justify-between mb-4">
      <h2 class="text-lg font-semibold text-gray-900">Neraca Keuangan</h2>
      <AndroidButton 
        v-if="canSetOpeningBalance"
        @click="showSetBalanceModal = true"
        size="sm"
      >
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
        </svg>
        Set Saldo Awal
      </AndroidButton>
    </div>

    <!-- Real-time Balance Card -->
    <AndroidCard class="p-6 bg-gradient-to-br from-blue-500 to-blue-600 text-white">
      <div class="mb-4">
        <p class="text-blue-100 text-sm mb-1">Saldo Real-time</p>
        <p class="text-3xl font-bold">{{ formatCurrency(balance.closing_balance) }}</p>
        <p class="text-blue-100 text-xs mt-1">{{ formatDate(new Date()) }}</p>
      </div>
      
      <div class="grid grid-cols-2 gap-4 mt-4 pt-4 border-t border-blue-400">
        <div>
          <p class="text-blue-100 text-xs mb-1">Pemasukan</p>
          <p class="text-lg font-semibold">{{ formatCurrency(balance.income) }}</p>
        </div>
        <div>
          <p class="text-blue-100 text-xs mb-1">Pengeluaran</p>
          <p class="text-lg font-semibold">{{ formatCurrency(balance.expense) }}</p>
        </div>
      </div>
    </AndroidCard>

    <!-- Pending Transactions -->
    <div class="space-y-3">
      <h3 class="text-md font-semibold text-gray-900">Transaksi Pending</h3>
      
      <AndroidCard class="p-4">
        <div class="flex items-center justify-between mb-3">
          <div>
            <p class="text-sm text-gray-500">Pemasukan Pending</p>
            <p class="text-lg font-bold text-green-600">{{ formatCurrency(balance.pending_income) }}</p>
          </div>
        </div>
        <div class="flex items-center justify-between">
          <div>
            <p class="text-sm text-gray-500">Pengeluaran Pending</p>
            <p class="text-lg font-bold text-red-600">{{ formatCurrency(balance.pending_expense) }}</p>
          </div>
        </div>
      </AndroidCard>

      <AndroidCard class="p-4 bg-gray-50">
        <div class="flex items-center justify-between">
          <p class="text-sm font-medium text-gray-700">Proyeksi Saldo</p>
          <p class="text-xl font-bold text-blue-600">
            {{ formatCurrency(balance.projected_balance) }}
          </p>
        </div>
      </AndroidCard>
    </div>

    <!-- Daily History -->
    <div class="mt-6">
      <h3 class="text-md font-semibold text-gray-900 mb-3">Riwayat Harian</h3>
      <div class="space-y-2">
        <AndroidCard 
          v-for="day in dailyHistory" 
          :key="day.date"
          class="p-4"
        >
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm font-medium text-gray-900">{{ formatDate(day.balance_date || day.date) }}</p>
              <p class="text-xs text-gray-500">
                Saldo Awal: {{ formatCurrency(day.opening_balance || 0) }} | 
                Masuk: {{ formatCurrency(day.income || 0) }} | 
                Keluar: {{ formatCurrency(day.expense || 0) }}
              </p>
            </div>
            <p class="text-sm font-bold" :class="(day.closing_balance || day.balance || 0) >= 0 ? 'text-green-600' : 'text-red-600'">
              {{ formatCurrency(day.closing_balance || day.balance || 0) }}
            </p>
          </div>
        </AndroidCard>
      </div>
    </div>

    <!-- Set Opening Balance Modal -->
    <AndroidModal
      v-model:show="showSetBalanceModal"
      title="Set Saldo Awal"
      @close="resetSetBalanceForm"
    >
      <form @submit.prevent="handleSetOpeningBalance" class="space-y-4">
        <AndroidInput
          v-model="setBalanceForm.date"
          label="Tanggal"
          type="date"
          :required="true"
        />
        <AndroidInput
          v-model="setBalanceForm.opening_balance"
          label="Saldo Awal (Rp)"
          type="number"
          step="0.01"
          min="0"
          :required="true"
        />
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">
            Catatan (Opsional)
          </label>
          <textarea
            v-model="setBalanceForm.notes"
            rows="3"
            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            placeholder="Tambahkan catatan jika perlu"
          ></textarea>
        </div>
        <div class="flex gap-2">
          <AndroidButton
            type="button"
            variant="outline"
            @click="resetSetBalanceForm"
            class="flex-1"
          >
            Batal
          </AndroidButton>
          <AndroidButton
            type="submit"
            :loading="submitting"
            class="flex-1"
          >
            Simpan
          </AndroidButton>
        </div>
      </form>
    </AndroidModal>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import AndroidCard from '../components/AndroidCard.vue';
import AndroidButton from '../components/AndroidButton.vue';
import AndroidInput from '../components/AndroidInput.vue';
import AndroidModal from '../components/AndroidModal.vue';
import { useToastStore } from '../stores/toast';
import axios from 'axios';

const toast = useToastStore();

const balance = ref({
  closing_balance: 0,
  income: 0,
  expense: 0,
  pending_income: 0,
  pending_expense: 0,
  projected_balance: 0
});

const dailyHistory = ref([]);
const showSetBalanceModal = ref(false);
const submitting = ref(false);
const canSetOpeningBalance = ref(false);
const currentUser = ref(null);

const setBalanceForm = ref({
  date: new Date().toISOString().split('T')[0],
  opening_balance: '',
  notes: ''
});

const formatCurrency = (amount) => {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0
  }).format(amount);
};

const formatDate = (date) => {
  return new Intl.DateTimeFormat('id-ID', {
    day: 'numeric',
    month: 'long',
    year: 'numeric'
  }).format(new Date(date));
};

const loadBalance = async () => {
  try {
    const [balanceRes, historyRes] = await Promise.all([
      axios.get('/daily-balance/realtime'),
      axios.get('/daily-balance/history?date_from=' + new Date(Date.now() - 30 * 24 * 60 * 60 * 1000).toISOString().split('T')[0])
    ]);
    
    balance.value = balanceRes.data;
    dailyHistory.value = historyRes.data.data || historyRes.data || [];
  } catch (error) {
    console.error('Error loading balance:', error);
    toast.error('Error', 'Gagal memuat data neraca');
  }
};

const loadUser = async () => {
  try {
    const response = await axios.get('/auth/user');
    currentUser.value = response.data.user;
    const userRole = currentUser.value?.role?.slug || '';
    // Only admin, admin-sppg, and keuangan can set opening balance
    canSetOpeningBalance.value = ['admin', 'admin-sppg', 'keuangan'].includes(userRole);
  } catch (error) {
    console.error('Error loading user:', error);
  }
};

const handleSetOpeningBalance = async () => {
  if (!setBalanceForm.value.date || !setBalanceForm.value.opening_balance) {
    toast.error('Error', 'Tanggal dan saldo awal wajib diisi');
    return;
  }

  submitting.value = true;
  try {
    await axios.post('/daily-balance/set-opening-balance', setBalanceForm.value);
    toast.success('Berhasil', 'Saldo awal berhasil diatur');
    showSetBalanceModal.value = false;
    resetSetBalanceForm();
    loadBalance();
  } catch (error) {
    console.error('Error setting opening balance:', error);
    if (error.response?.status === 403) {
      toast.error('Error', 'Anda tidak memiliki akses untuk mengatur saldo awal');
    } else {
      toast.error('Error', error.response?.data?.message || 'Gagal mengatur saldo awal');
    }
  } finally {
    submitting.value = false;
  }
};

const resetSetBalanceForm = () => {
  setBalanceForm.value = {
    date: new Date().toISOString().split('T')[0],
    opening_balance: '',
    notes: ''
  };
};

onMounted(() => {
  loadUser();
  loadBalance();
});
</script>
