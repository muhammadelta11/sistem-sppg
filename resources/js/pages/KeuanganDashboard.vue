<template>
  <div class="p-4 space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
      <div>
        <h2 class="text-2xl font-bold text-gray-900">Dashboard Keuangan</h2>
        <p class="text-sm text-gray-600">Verifikasi Invoice, Pembayaran, dan Laporan Keuangan</p>
      </div>
      <div class="flex gap-2">
        <select v-model="period" @change="loadStatistics" class="px-3 py-2 border border-gray-300 rounded-lg text-sm">
          <option value="week">Minggu Ini</option>
          <option value="month">Bulan Ini</option>
          <option value="year">Tahun Ini</option>
        </select>
        <AndroidButton @click="loadStatistics" variant="outline" size="sm">
          <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
          </svg>
          Refresh
        </AndroidButton>
      </div>
    </div>

    <!-- Current Balance -->
    <div class="grid grid-cols-4 gap-4 mb-6">
      <AndroidCard class="p-4 bg-gradient-to-br from-green-50 to-emerald-50 border-green-200">
        <p class="text-xs text-gray-500 mb-1">Saldo Saat Ini</p>
        <p class="text-2xl font-bold text-green-600">{{ formatCurrency(statistics.balance?.current || 0) }}</p>
      </AndroidCard>
      <AndroidCard class="p-4 bg-gradient-to-br from-blue-50 to-indigo-50 border-blue-200">
        <p class="text-xs text-gray-500 mb-1">Pemasukan Hari Ini</p>
        <p class="text-2xl font-bold text-blue-600">{{ formatCurrency(statistics.balance?.income || 0) }}</p>
      </AndroidCard>
      <AndroidCard class="p-4 bg-gradient-to-br from-red-50 to-rose-50 border-red-200">
        <p class="text-xs text-gray-500 mb-1">Pengeluaran Hari Ini</p>
        <p class="text-2xl font-bold text-red-600">{{ formatCurrency(statistics.balance?.expense || 0) }}</p>
      </AndroidCard>
      <AndroidCard class="p-4 bg-gradient-to-br from-purple-50 to-violet-50 border-purple-200">
        <p class="text-xs text-gray-500 mb-1">Saldo Awal Hari Ini</p>
        <p class="text-2xl font-bold text-purple-600">{{ formatCurrency(statistics.balance?.opening || 0) }}</p>
      </AndroidCard>
    </div>

    <!-- Invoice Statistics -->
    <div class="mb-6">
      <h3 class="font-semibold text-gray-900 mb-3">Statistik Invoice</h3>
      <div class="grid grid-cols-3 gap-4">
        <AndroidCard class="p-4">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-xs text-gray-500 mb-1">Pending</p>
              <p class="text-2xl font-bold text-yellow-600">{{ statistics.invoices?.pending || 0 }}</p>
              <p class="text-xs text-gray-500 mt-1">{{ formatCurrency(statistics.invoices?.total_pending_amount || 0) }}</p>
            </div>
            <div class="p-3 bg-yellow-100 rounded-full">
              <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
          </div>
        </AndroidCard>
        <AndroidCard class="p-4">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-xs text-gray-500 mb-1">Overdue</p>
              <p class="text-2xl font-bold text-red-600">{{ statistics.invoices?.overdue || 0 }}</p>
              <p class="text-xs text-gray-500 mt-1">{{ formatCurrency(statistics.invoices?.total_overdue_amount || 0) }}</p>
            </div>
            <div class="p-3 bg-red-100 rounded-full">
              <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
              </svg>
            </div>
          </div>
        </AndroidCard>
        <AndroidCard class="p-4">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-xs text-gray-500 mb-1">Sudah Dibayar</p>
              <p class="text-2xl font-bold text-green-600">{{ statistics.invoices?.paid || 0 }}</p>
              <p class="text-xs text-gray-500 mt-1">{{ formatCurrency(statistics.invoices?.total_paid_amount || 0) }}</p>
            </div>
            <div class="p-3 bg-green-100 rounded-full">
              <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
          </div>
        </AndroidCard>
      </div>
    </div>

    <!-- Financial Summary -->
    <div class="mb-6">
      <h3 class="font-semibold text-gray-900 mb-3">Ringkasan Keuangan ({{ getPeriodLabel(period) }})</h3>
      <div class="grid grid-cols-3 gap-4">
        <AndroidCard class="p-4">
          <p class="text-xs text-gray-500 mb-1">Total Pemasukan</p>
          <p class="text-2xl font-bold text-blue-600">{{ formatCurrency(statistics.financial_summary?.total_income || 0) }}</p>
        </AndroidCard>
        <AndroidCard class="p-4">
          <p class="text-xs text-gray-500 mb-1">Total Pengeluaran</p>
          <p class="text-2xl font-bold text-red-600">{{ formatCurrency(statistics.financial_summary?.total_expense || 0) }}</p>
        </AndroidCard>
        <AndroidCard class="p-4">
          <p class="text-xs text-gray-500 mb-1">Laba/Rugi Bersih</p>
          <p 
            class="text-2xl font-bold"
            :class="(statistics.financial_summary?.net_income || 0) >= 0 ? 'text-green-600' : 'text-red-600'"
          >
            {{ formatCurrency(statistics.financial_summary?.net_income || 0) }}
          </p>
        </AndroidCard>
      </div>
    </div>

    <!-- Billing Statistics -->
    <div class="mb-6">
      <h3 class="font-semibold text-gray-900 mb-3">Statistik Penagihan (Billing)</h3>
      <div class="grid grid-cols-3 gap-4">
        <AndroidCard class="p-4">
          <p class="text-xs text-gray-500 mb-1">Pending</p>
          <p class="text-2xl font-bold text-yellow-600">{{ statistics.billings?.pending || 0 }}</p>
          <p class="text-xs text-gray-500 mt-1">{{ formatCurrency(statistics.billings?.total_pending_amount || 0) }}</p>
        </AndroidCard>
        <AndroidCard class="p-4">
          <p class="text-xs text-gray-500 mb-1">Terkirim</p>
          <p class="text-2xl font-bold text-blue-600">{{ statistics.billings?.sent || 0 }}</p>
          <p class="text-xs text-gray-500 mt-1">{{ formatCurrency(statistics.billings?.total_sent_amount || 0) }}</p>
        </AndroidCard>
        <AndroidCard class="p-4">
          <p class="text-xs text-gray-500 mb-1">Sudah Dibayar</p>
          <p class="text-2xl font-bold text-green-600">{{ statistics.billings?.paid || 0 }}</p>
          <p class="text-xs text-gray-500 mt-1">{{ formatCurrency(statistics.billings?.total_paid_amount || 0) }}</p>
        </AndroidCard>
      </div>
    </div>

    <!-- Quick Actions -->
    <div class="mb-6">
      <h3 class="font-semibold text-gray-900 mb-3">Quick Actions</h3>
      <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
        <router-link
          to="/invoices"
          class="p-4 bg-gradient-to-br from-blue-50 to-indigo-50 hover:from-blue-100 hover:to-indigo-100 border border-blue-200 rounded-lg transition-all text-center"
        >
          <div class="p-2 bg-blue-100 rounded-lg mb-2 inline-block">
            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
          </div>
          <p class="text-sm font-semibold text-gray-900">Invoice</p>
        </router-link>
        <router-link
          to="/daily-balance"
          class="p-4 bg-gradient-to-br from-green-50 to-emerald-50 hover:from-green-100 hover:to-emerald-100 border border-green-200 rounded-lg transition-all text-center"
        >
          <div class="p-2 bg-green-100 rounded-lg mb-2 inline-block">
            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          </div>
          <p class="text-sm font-semibold text-gray-900">Neraca</p>
        </router-link>
        <router-link
          to="/reports"
          class="p-4 bg-gradient-to-br from-purple-50 to-violet-50 hover:from-purple-100 hover:to-violet-100 border border-purple-200 rounded-lg transition-all text-center"
        >
          <div class="p-2 bg-purple-100 rounded-lg mb-2 inline-block">
            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
          </div>
          <p class="text-sm font-semibold text-gray-900">Laporan</p>
        </router-link>
        <router-link
          to="/approvals"
          class="p-4 bg-gradient-to-br from-orange-50 to-amber-50 hover:from-orange-100 hover:to-amber-100 border border-orange-200 rounded-lg transition-all text-center"
        >
          <div class="p-2 bg-orange-100 rounded-lg mb-2 inline-block">
            <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          </div>
          <p class="text-sm font-semibold text-gray-900">Approval</p>
        </router-link>
      </div>
    </div>

    <!-- Pending Payments (Urgent) -->
    <div class="mb-6">
      <h3 class="font-semibold text-gray-900 mb-3">Pembayaran Pending (Perlu Perhatian)</h3>
      <div v-if="statistics.pending_payments && statistics.pending_payments.length > 0" class="space-y-2">
        <AndroidCard
          v-for="invoice in statistics.pending_payments"
          :key="invoice.id"
          clickable
          class="p-3"
          :class="invoice.days_overdue > 0 ? 'border-l-4 border-l-red-500' : 'border-l-4 border-l-yellow-500'"
          @click="viewInvoice(invoice)"
        >
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm font-medium text-gray-900">{{ invoice.invoice_number }}</p>
              <p class="text-xs text-gray-500">{{ invoice.supplier?.name }} • Jatuh Tempo: {{ formatDate(invoice.due_date) }}</p>
            </div>
            <div class="text-right">
              <p class="text-sm font-bold text-gray-900">{{ formatCurrency(invoice.total_amount) }}</p>
              <span 
                class="text-xs px-2 py-1 rounded-full"
                :class="invoice.days_overdue > 0 ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700'"
              >
                {{ invoice.days_overdue > 0 ? `${invoice.days_overdue} hari terlambat` : 'Akan jatuh tempo' }}
              </span>
            </div>
          </div>
        </AndroidCard>
      </div>
      <div v-else class="text-center py-8 text-gray-500 text-sm">
        Tidak ada pembayaran pending
      </div>
    </div>

    <!-- Recent Invoices -->
    <div class="mb-6">
      <h3 class="font-semibold text-gray-900 mb-3">Invoice Terbaru</h3>
      <div v-if="statistics.recent_invoices && statistics.recent_invoices.length > 0" class="space-y-2">
        <AndroidCard
          v-for="invoice in statistics.recent_invoices"
          :key="invoice.id"
          clickable
          class="p-3"
          @click="viewInvoice(invoice)"
        >
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm font-medium text-gray-900">{{ invoice.invoice_number }}</p>
              <p class="text-xs text-gray-500">{{ invoice.supplier?.name }} • {{ formatDate(invoice.invoice_date) }}</p>
            </div>
            <div class="text-right">
              <p class="text-sm font-bold text-gray-900">{{ formatCurrency(invoice.total_amount) }}</p>
              <span class="text-xs px-2 py-1 rounded-full" :class="getStatusClass(invoice.status)">
                {{ invoice.status }}
              </span>
            </div>
          </div>
        </AndroidCard>
      </div>
      <div v-else class="text-center py-8 text-gray-500 text-sm">
        Tidak ada invoice terbaru
      </div>
    </div>

    <!-- Loading Overlay -->
    <div v-if="loading" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
      <div class="bg-white rounded-lg p-6">
        <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
        <p class="mt-2 text-sm text-gray-600">Memuat data...</p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import axios from 'axios';
import AndroidCard from '../components/AndroidCard.vue';
import AndroidButton from '../components/AndroidButton.vue';
import { useToastStore } from '../stores/toast';

const router = useRouter();
const toast = useToastStore();

const statistics = ref({});
const loading = ref(false);
const period = ref('month');

const loadStatistics = async () => {
  loading.value = true;
  try {
    const response = await axios.get(`/keuangan/statistics?period=${period.value}`);
    statistics.value = response.data.data || response.data || {};
  } catch (error) {
    console.error('Error loading dashboard:', error);
    toast.error('Error', 'Gagal memuat data dashboard');
  } finally {
    loading.value = false;
  }
};

const viewInvoice = (invoice) => {
  router.push({ name: 'invoices', query: { highlight: invoice.id } });
};

const formatCurrency = (amount) => {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0
  }).format(amount || 0);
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

const getStatusClass = (status) => {
  const classes = {
    'draft': 'bg-gray-100 text-gray-700',
    'sent': 'bg-yellow-100 text-yellow-700',
    'paid': 'bg-green-100 text-green-700',
    'overdue': 'bg-red-100 text-red-700',
  };
  return classes[status?.toLowerCase()] || 'bg-gray-100 text-gray-700';
};

const getPeriodLabel = (period) => {
  const labels = {
    'week': 'Minggu Ini',
    'month': 'Bulan Ini',
    'year': 'Tahun Ini',
  };
  return labels[period] || period;
};

onMounted(() => {
  loadStatistics();
});
</script>
