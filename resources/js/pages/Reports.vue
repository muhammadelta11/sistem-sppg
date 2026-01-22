<template>
  <div class="p-4 space-y-4">
    <!-- Header -->
    <h2 class="text-xl font-bold text-gray-900">Laporan</h2>

    <!-- Period Selector -->
    <div class="flex gap-2">
      <select v-model="reportType" @change="loadReport" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg">
        <option value="cash-flow">Cash Flow</option>
        <option value="cost-per-portion">Biaya per Porsi</option>
        <option value="periodic">Laporan Periodik</option>
      </select>
      <select v-model="period" @change="loadReport" class="px-3 py-2 border border-gray-300 rounded-lg">
        <option value="monthly">Bulanan</option>
        <option value="weekly">Mingguan</option>
      </select>
    </div>

    <!-- Date Range -->
    <div v-if="reportType !== 'periodic'" class="grid grid-cols-2 gap-2">
      <AndroidInput
        v-model="dateRange.start"
        label="Tanggal Mulai"
        type="date"
        @change="loadReport"
      />
      <AndroidInput
        v-model="dateRange.end"
        label="Tanggal Akhir"
        type="date"
        @change="loadReport"
      />
    </div>

    <!-- Loading -->
    <div v-if="loading" class="text-center py-8">
      <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
    </div>

    <!-- Cash Flow Report -->
    <div v-else-if="reportType === 'cash-flow' && report && report.summary" class="space-y-4">
      <AndroidCard class="p-4">
        <h3 class="font-semibold text-gray-900 mb-4">Ringkasan</h3>
        <div class="grid grid-cols-3 gap-4">
          <div>
            <p class="text-xs text-gray-500">Total Pemasukan</p>
            <p class="text-lg font-bold text-green-600">{{ formatCurrency(report?.summary?.total_income) }}</p>
          </div>
          <div>
            <p class="text-xs text-gray-500">Total Pengeluaran</p>
            <p class="text-lg font-bold text-red-600">{{ formatCurrency(report?.summary?.total_expense) }}</p>
          </div>
          <div>
            <p class="text-xs text-gray-500">Saldo Bersih</p>
            <p class="text-lg font-bold text-gray-900">{{ formatCurrency(report?.summary?.net_balance) }}</p>
          </div>
        </div>
      </AndroidCard>
      <AndroidCard class="p-4">
        <h3 class="font-semibold text-gray-900 mb-4">Riwayat Harian</h3>
        <div class="space-y-2">
          <div
            v-for="(day, index) in (report.daily || []).filter(d => d)"
            :key="day?.date || `day-${index}`"
            class="flex items-center justify-between p-2 border-b border-gray-100"
          >
            <div>
              <p class="text-sm font-medium text-gray-900">{{ formatDate(day?.date) }}</p>
            </div>
            <div class="flex gap-4 text-sm">
              <span class="text-green-600">+{{ formatCurrency(day?.income || 0) }}</span>
              <span class="text-red-600">-{{ formatCurrency(day?.expense || 0) }}</span>
              <span class="font-medium">{{ formatCurrency(day?.closing_balance || day?.balance || 0) }}</span>
            </div>
          </div>
        </div>
      </AndroidCard>
    </div>

    <!-- Cost Per Portion Report -->
    <div v-else-if="reportType === 'cost-per-portion' && report && report.summary" class="space-y-4">
      <AndroidCard class="p-4">
        <h3 class="font-semibold text-gray-900 mb-4">Ringkasan</h3>
        <div class="grid grid-cols-2 gap-4">
          <div>
            <p class="text-xs text-gray-500">Total Biaya</p>
            <p class="text-lg font-bold text-gray-900">{{ formatCurrency(report?.summary?.total_cost) }}</p>
          </div>
          <div>
            <p class="text-xs text-gray-500">Total Porsi</p>
            <p class="text-lg font-bold text-gray-900">{{ report?.summary?.total_portions || 0 }}</p>
          </div>
          <div class="col-span-2">
            <p class="text-xs text-gray-500">Rata-rata Biaya per Porsi</p>
            <p class="text-2xl font-bold text-blue-600">{{ formatCurrency(report?.summary?.average_cost_per_portion) }}</p>
          </div>
        </div>
      </AndroidCard>
      <AndroidCard class="p-4">
        <h3 class="font-semibold text-gray-900 mb-4">Per Menu Item</h3>
        <div class="space-y-2">
          <div
            v-for="(item, index) in (report.by_menu_item || []).filter(i => i)"
            :key="item?.menu_item_id || `item-${index}`"
            class="flex items-center justify-between p-2 border-b border-gray-100"
          >
            <div>
              <p class="text-sm font-medium text-gray-900">{{ item?.menu_item_name || '-' }}</p>
              <p class="text-xs text-gray-500">{{ item?.total_portions || 0 }} porsi</p>
            </div>
            <div class="text-right">
              <p class="text-sm font-medium text-gray-900">{{ formatCurrency(item?.average_cost_per_portion) }}</p>
              <p class="text-xs text-gray-500">per porsi</p>
            </div>
          </div>
        </div>
      </AndroidCard>
    </div>

    <!-- Periodic Report -->
    <div v-else-if="reportType === 'periodic' && report && report.cash_flow" class="space-y-4">
      <AndroidCard class="p-4">
        <h3 class="font-semibold text-gray-900 mb-4">Laporan {{ period === 'monthly' ? 'Bulanan' : 'Mingguan' }}</h3>
        <div class="space-y-4">
          <div>
            <h4 class="text-sm font-medium text-gray-700 mb-2">Cash Flow</h4>
            <div class="grid grid-cols-3 gap-2 text-sm">
              <div>
                <p class="text-gray-500">Pemasukan</p>
                <p class="font-medium text-green-600">{{ formatCurrency(report?.cash_flow?.summary?.total_income) }}</p>
              </div>
              <div>
                <p class="text-gray-500">Pengeluaran</p>
                <p class="font-medium text-red-600">{{ formatCurrency(report?.cash_flow?.summary?.total_expense) }}</p>
              </div>
              <div>
                <p class="text-gray-500">Saldo Bersih</p>
                <p class="font-medium">{{ formatCurrency(report?.cash_flow?.summary?.net_balance) }}</p>
              </div>
            </div>
          </div>
          <div>
            <h4 class="text-sm font-medium text-gray-700 mb-2">Pembelian</h4>
            <div class="grid grid-cols-2 gap-2 text-sm">
              <div>
                <p class="text-gray-500">Jumlah</p>
                <p class="font-medium">{{ report?.purchases?.count || 0 }}</p>
              </div>
              <div>
                <p class="text-gray-500">Total</p>
                <p class="font-medium">{{ formatCurrency(report?.purchases?.total_amount) }}</p>
              </div>
            </div>
          </div>
          <div>
            <h4 class="text-sm font-medium text-gray-700 mb-2">Invoice</h4>
            <div class="grid grid-cols-2 gap-2 text-sm">
              <div>
                <p class="text-gray-500">Total</p>
                <p class="font-medium">{{ formatCurrency(report?.invoices?.total_amount) }}</p>
              </div>
              <div>
                <p class="text-gray-500">Belum Dibayar</p>
                <p class="font-medium text-red-600">{{ formatCurrency(report?.invoices?.unpaid_amount) }}</p>
              </div>
            </div>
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
import AndroidInput from '../components/AndroidInput.vue';
import { useToastStore } from '../stores/toast';

const toast = useToastStore();

const reportType = ref('cash-flow');
const period = ref('monthly');
const report = ref(null);
const loading = ref(false);

const dateRange = ref({
  start: new Date(new Date().setDate(1)).toISOString().split('T')[0], // First day of month
  end: new Date().toISOString().split('T')[0] // Today
});

const loadReport = async () => {
  // Reset report before loading to avoid rendering issues
  report.value = null;
  loading.value = true;
  
  try {
    let response;
    
    if (reportType.value === 'cash-flow') {
      response = await axios.get('/reports/cash-flow', {
        params: {
          start_date: dateRange.value.start,
          end_date: dateRange.value.end
        }
      });
    } else if (reportType.value === 'cost-per-portion') {
      response = await axios.get('/reports/cost-per-portion', {
        params: {
          start_date: dateRange.value.start,
          end_date: dateRange.value.end
        }
      });
    } else {
      response = await axios.get('/reports/periodic', {
        params: {
          period: period.value
        }
      });
    }
    
    // Handle response format: {success: true, data: {...}} or direct data
    const reportData = response.data.data || response.data;
    
    // Ensure report data structure is valid
    if (reportData) {
      // Ensure arrays are arrays
      if (reportData.daily && !Array.isArray(reportData.daily)) {
        reportData.daily = [];
      }
      if (reportData.by_menu_item && !Array.isArray(reportData.by_menu_item)) {
        reportData.by_menu_item = [];
      }
      
      report.value = reportData;
    }
  } catch (error) {
    console.error('Error loading report:', error);
    report.value = null;
    const errorMessage = error.response?.data?.message || error.response?.data?.error || 'Gagal memuat laporan';
    toast.error('Error', errorMessage);
  } finally {
    loading.value = false;
  }
};

const formatCurrency = (amount) => {
  if (amount === null || amount === undefined || isNaN(amount)) {
    return 'Rp 0';
  }
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0
  }).format(amount);
};

const formatDate = (date) => {
  if (!date) return '-';
  try {
    return new Date(date).toLocaleDateString('id-ID', {
      day: 'numeric',
      month: 'short',
      year: 'numeric'
    });
  } catch (e) {
    return date;
  }
};

onMounted(() => {
  loadReport();
});
</script>
