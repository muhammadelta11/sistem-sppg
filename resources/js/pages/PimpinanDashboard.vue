<template>
  <div class="p-4 space-y-6">
    <!-- Welcome Header -->
    <div class="mb-6">
      <h1 class="text-2xl font-bold text-gray-900">
        Dashboard Pimpinan SPPG
      </h1>
      <p class="text-sm text-gray-600 mt-1">
        Selamat datang, {{ currentUser?.name }}! Monitor dan evaluasi performa sistem dari sini.
      </p>
    </div>

    <!-- Executive Summary -->
    <div class="mb-6">
      <h3 class="text-lg font-semibold text-gray-900 mb-3">Executive Summary</h3>
      <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
        <AndroidCard class="p-4">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-xs text-gray-500 mb-1">Saldo Hari Ini</p>
              <p class="text-xl font-bold" :class="statistics.current_balance >= 0 ? 'text-gray-900' : 'text-red-600'">
                {{ formatCurrency(statistics.current_balance || 0) }}
              </p>
            </div>
            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
              <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
          </div>
        </AndroidCard>

        <AndroidCard class="p-4">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-xs text-gray-500 mb-1">Pending Approvals</p>
              <p class="text-2xl font-bold text-yellow-600">{{ statistics.pending_approvals || 0 }}</p>
              <p class="text-xs text-red-600 mt-1" v-if="statistics.pending_approvals_high_priority > 0">
                {{ statistics.pending_approvals_high_priority }} prioritas tinggi
              </p>
            </div>
            <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center">
              <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
          </div>
        </AndroidCard>

        <AndroidCard class="p-4">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-xs text-gray-500 mb-1">Invoice Overdue</p>
              <p class="text-2xl font-bold text-red-600">{{ statistics.invoices_overdue || 0 }}</p>
              <p class="text-xs text-gray-500 mt-1" v-if="statistics.overdue_amount > 0">
                {{ formatCurrency(statistics.overdue_amount) }}
              </p>
            </div>
            <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center">
              <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
              </svg>
            </div>
          </div>
        </AndroidCard>

        <AndroidCard class="p-4">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-xs text-gray-500 mb-1">Total Users</p>
              <p class="text-2xl font-bold text-blue-600">{{ statistics.total_users || 0 }}</p>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
              <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
              </svg>
            </div>
          </div>
        </AndroidCard>
      </div>
    </div>

    <!-- Financial Summary -->
    <div class="mb-6">
      <div class="flex items-center justify-between mb-3">
        <h3 class="text-lg font-semibold text-gray-900">Financial Summary (Bulan Ini)</h3>
        <select v-model="financialPeriod" @change="loadFinancialSummary" class="px-3 py-1 text-sm border border-gray-300 rounded-lg">
          <option value="month">Bulan Ini</option>
          <option value="quarter">Kuartal Ini</option>
          <option value="year">Tahun Ini</option>
        </select>
      </div>
      <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
        <AndroidCard class="p-4">
          <p class="text-xs text-gray-500 mb-1">Revenue</p>
          <p class="text-xl font-bold text-green-600">{{ formatCurrency(statistics.revenue_this_month || 0) }}</p>
          <p class="text-xs mt-1" :class="financialSummary.trends?.revenue >= 0 ? 'text-green-600' : 'text-red-600'" v-if="financialSummary.trends">
            <span v-if="financialSummary.trends.revenue >= 0">↑</span>
            <span v-else>↓</span>
            {{ Math.abs(financialSummary.trends.revenue || 0) }}% vs periode sebelumnya
          </p>
        </AndroidCard>
        <AndroidCard class="p-4">
          <p class="text-xs text-gray-500 mb-1">Expenses</p>
          <p class="text-xl font-bold text-red-600">{{ formatCurrency(statistics.expenses_this_month || 0) }}</p>
          <p class="text-xs mt-1" :class="financialSummary.trends?.expenses >= 0 ? 'text-red-600' : 'text-green-600'" v-if="financialSummary.trends">
            <span v-if="financialSummary.trends.expenses >= 0">↑</span>
            <span v-else>↓</span>
            {{ Math.abs(financialSummary.trends.expenses || 0) }}% vs periode sebelumnya
          </p>
        </AndroidCard>
        <AndroidCard class="p-4">
          <p class="text-xs text-gray-500 mb-1">Net Profit</p>
          <p class="text-xl font-bold" :class="(statistics.net_profit_this_month || 0) >= 0 ? 'text-green-600' : 'text-red-600'">
            {{ formatCurrency(statistics.net_profit_this_month || 0) }}
          </p>
          <p class="text-xs mt-1" :class="financialSummary.trends?.net_profit >= 0 ? 'text-green-600' : 'text-red-600'" v-if="financialSummary.trends">
            <span v-if="financialSummary.trends.net_profit >= 0">↑</span>
            <span v-else>↓</span>
            {{ Math.abs(financialSummary.trends.net_profit || 0) }}% vs periode sebelumnya
          </p>
        </AndroidCard>
        <AndroidCard class="p-4">
          <p class="text-xs text-gray-500 mb-1">Pending Invoices</p>
          <p class="text-xl font-bold text-yellow-600">{{ formatCurrency(statistics.pending_invoices_amount || 0) }}</p>
          <p class="text-xs text-gray-500 mt-1">{{ statistics.pending_invoices || 0 }} invoice</p>
        </AndroidCard>
      </div>
    </div>

    <!-- Performance Metrics -->
    <div class="mb-6">
      <div class="flex items-center justify-between mb-3">
        <h3 class="text-lg font-semibold text-gray-900">Performance Metrics</h3>
        <select v-model="performancePeriod" @change="loadPerformanceMetrics" class="px-3 py-1 text-sm border border-gray-300 rounded-lg">
          <option value="month">Bulan Ini</option>
          <option value="quarter">Kuartal Ini</option>
          <option value="year">Tahun Ini</option>
        </select>
      </div>
      <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
        <AndroidCard class="p-4">
          <p class="text-xs text-gray-500 mb-1">Cost per Portion</p>
          <p class="text-xl font-bold text-blue-600">{{ formatCurrency(performanceMetrics.cost_per_portion || 0) }}</p>
          <p class="text-xs text-gray-500 mt-1">Total: {{ performanceMetrics.total_portions || 0 }} porsi</p>
        </AndroidCard>
        <AndroidCard class="p-4">
          <p class="text-xs text-gray-500 mb-1">Break & Loss</p>
          <p class="text-xl font-bold text-orange-600">{{ performanceMetrics.break_loss_percentage?.toFixed(2) || 0 }}%</p>
          <p class="text-xs text-gray-500 mt-1">{{ formatCurrency(performanceMetrics.break_loss_amount || 0) }}</p>
        </AndroidCard>
        <AndroidCard class="p-4">
          <p class="text-xs text-gray-500 mb-1">Utilization Rate</p>
          <p class="text-xl font-bold" :class="(performanceMetrics.utilization_rate || 0) >= 90 ? 'text-green-600' : (performanceMetrics.utilization_rate || 0) >= 70 ? 'text-yellow-600' : 'text-red-600'">
            {{ performanceMetrics.utilization_rate?.toFixed(1) || 0 }}%
          </p>
          <p class="text-xs text-gray-500 mt-1">{{ performanceMetrics.total_portions || 0 }} / {{ performanceMetrics.planned_portions || 0 }} porsi</p>
        </AndroidCard>
        <AndroidCard class="p-4">
          <p class="text-xs text-gray-500 mb-1">Cooking Records</p>
          <p class="text-xl font-bold text-purple-600">{{ statistics.cooking_records_this_month || 0 }}</p>
          <p class="text-xs text-gray-500 mt-1">{{ statistics.total_portions_this_month || 0 }} total porsi</p>
        </AndroidCard>
      </div>
    </div>

    <!-- Quick Actions (Read-only + Approval) -->
    <div>
      <h2 class="text-lg font-semibold text-gray-900 mb-4">Akses Cepat</h2>
      <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
        <AndroidCard clickable class="p-4 text-center" @click="handleNavigation('approvals')">
          <div class="w-12 h-12 bg-amber-100 rounded-full flex items-center justify-center mx-auto mb-2 relative">
            <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span v-if="stats.pendingApprovals > 0" class="absolute -top-1 -right-1 w-5 h-5 bg-red-500 text-white text-xs rounded-full flex items-center justify-center">
              {{ stats.pendingApprovals > 9 ? '9+' : stats.pendingApprovals }}
            </span>
          </div>
          <p class="text-sm font-medium text-gray-900">Approval</p>
          <p class="text-xs text-gray-500">{{ stats.pendingApprovals }} pending</p>
        </AndroidCard>

        <AndroidCard clickable class="p-4 text-center" @click="handleNavigation('reports')">
          <div class="w-12 h-12 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-2">
            <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
          </div>
          <p class="text-sm font-medium text-gray-900">Laporan</p>
          <p class="text-xs text-gray-500">Cash flow & analisis</p>
        </AndroidCard>

        <AndroidCard clickable class="p-4 text-center" @click="handleNavigation('evaluations')">
          <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-2">
            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
            </svg>
          </div>
          <p class="text-sm font-medium text-gray-900">Evaluasi</p>
          <p class="text-xs text-gray-500">Review performa</p>
        </AndroidCard>

        <AndroidCard clickable class="p-4 text-center" @click="handleNavigation('invoices')">
          <div class="w-12 h-12 bg-cyan-100 rounded-full flex items-center justify-center mx-auto mb-2">
            <svg class="w-6 h-6 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
          </div>
          <p class="text-sm font-medium text-gray-900">Invoice</p>
          <p class="text-xs text-gray-500">Monitor invoice</p>
        </AndroidCard>

        <AndroidCard clickable class="p-4 text-center" @click="handleNavigation('daily-balance')">
          <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-2">
            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
            </svg>
          </div>
          <p class="text-sm font-medium text-gray-900">Neraca</p>
          <p class="text-xs text-gray-500">Daily balance</p>
        </AndroidCard>

        <AndroidCard clickable class="p-4 text-center" @click="handleNavigation('stocks')">
          <div class="w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-2">
            <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
            </svg>
          </div>
          <p class="text-sm font-medium text-gray-900">Stok</p>
          <p class="text-xs text-gray-500">Monitor stok</p>
        </AndroidCard>
      </div>
    </div>

    <!-- Recent Activities & Alerts -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <!-- Recent Activities -->
      <div>
        <h2 class="text-lg font-semibold text-gray-900 mb-3">Aktivitas Terkini</h2>
        <AndroidCard class="p-4">
          <div v-if="loading" class="text-center py-4">
            <div class="inline-block animate-spin rounded-full h-6 w-6 border-b-2 border-blue-600"></div>
          </div>
          <div v-else-if="recentActivities.length === 0" class="text-center py-4 text-gray-500 text-sm">
            Tidak ada aktivitas
          </div>
          <div v-else class="space-y-3">
            <div 
              v-for="activity in recentActivities" 
              :key="activity.id" 
              class="flex items-center space-x-3 pb-3 border-b border-gray-100 last:border-0 cursor-pointer hover:bg-gray-50 rounded p-2 -m-2"
              @click="activity.link && handleNavigation(activity.link)"
            >
              <div :class="['w-10 h-10 rounded-full flex items-center justify-center', activity.icon_bg || activity.iconBg || 'bg-gray-100']">
                <svg 
                  v-if="activity.icon === 'approval' || activity.type === 'approval'"
                  :class="['w-5 h-5', activity.icon_color || activity.iconColor || 'text-yellow-600']"
                  fill="none" stroke="currentColor" viewBox="0 0 24 24"
                >
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <svg 
                  v-else-if="activity.icon === 'invoice' || activity.type === 'invoice'"
                  :class="['w-5 h-5', activity.icon_color || activity.iconColor || 'text-blue-600']"
                  fill="none" stroke="currentColor" viewBox="0 0 24 24"
                >
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <svg 
                  v-else-if="activity.icon === 'purchase' || activity.type === 'purchase'"
                  :class="['w-5 h-5', activity.icon_color || activity.iconColor || 'text-green-600']"
                  fill="none" stroke="currentColor" viewBox="0 0 24 24"
                >
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <component 
                  v-else-if="activity.icon" 
                  :is="activity.icon" 
                  :class="['w-5 h-5', activity.icon_color || activity.iconColor || 'text-gray-600']" 
                />
              </div>
              <div class="flex-1 min-w-0">
                <p class="text-sm font-medium text-gray-900 truncate">{{ activity.title || 'Aktivitas' }}</p>
                <p class="text-xs text-gray-500">{{ activity.description || '' }}</p>
                <p class="text-xs text-gray-400 mt-1">{{ formatTimeAgo(activity.time) }}</p>
              </div>
            </div>
          </div>
        </AndroidCard>
      </div>

      <!-- Alerts & Warnings -->
      <div>
        <h2 class="text-lg font-semibold text-gray-900 mb-3">Alert & Peringatan</h2>
        <AndroidCard class="p-4">
          <div v-if="loading" class="text-center py-4">
            <div class="inline-block animate-spin rounded-full h-6 w-6 border-b-2 border-blue-600"></div>
          </div>
          <div v-else-if="alerts.length === 0" class="text-center py-4 text-gray-500 text-sm">
            Tidak ada alert
          </div>
          <div v-else class="space-y-2">
            <div
              v-for="alert in alerts"
              :key="alert.id"
              :class="[
                'p-3 rounded-lg border-l-4 cursor-pointer hover:shadow-md transition-shadow',
                alert.severity === 'critical' ? 'bg-red-50 border-red-500' :
                alert.severity === 'high' ? 'bg-orange-50 border-orange-500' :
                alert.severity === 'medium' ? 'bg-yellow-50 border-yellow-500' :
                'bg-blue-50 border-blue-500'
              ]"
              @click="alert.link && handleNavigation(alert.link)"
            >
              <div class="flex items-start justify-between">
                <div class="flex-1">
                  <p class="text-sm font-medium" :class="alert.severity === 'critical' ? 'text-red-900' : alert.severity === 'high' ? 'text-orange-900' : 'text-gray-900'">
                    {{ alert.title }}
                  </p>
                  <p class="text-xs mt-1" :class="alert.severity === 'critical' ? 'text-red-700' : alert.severity === 'high' ? 'text-orange-700' : 'text-gray-600'">
                    {{ alert.message }}
                  </p>
                </div>
                <span v-if="alert.count" class="ml-2 px-2 py-1 rounded-full text-xs font-medium"
                  :class="alert.severity === 'critical' ? 'bg-red-200 text-red-800' : 
                          alert.severity === 'high' ? 'bg-orange-200 text-orange-800' : 
                          'bg-yellow-200 text-yellow-800'">
                  {{ alert.count }}
                </span>
              </div>
            </div>
          </div>
        </AndroidCard>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed, h, markRaw } from 'vue';
import { useRouter } from 'vue-router';
import axios from 'axios';
import AndroidCard from '../components/AndroidCard.vue';

const router = useRouter();
const currentUser = ref(null);
const statistics = ref({});
const stats = ref({
  balance: 0,
  pendingApprovals: 0,
  overdueInvoices: 0,
  totalUsers: 0
});
const financialSummary = ref({});
const performanceMetrics = ref({});
const recentActivities = ref([]);
const alerts = ref([]);
const loading = ref(false);
const financialPeriod = ref('month');
const performancePeriod = ref('month');

const formatCurrency = (amount) => {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0
  }).format(amount);
};

const loadDashboardData = async () => {
  loading.value = true;
  try {
    // Load comprehensive statistics from new endpoint
    const [statsRes, financialRes, performanceRes, activitiesRes, alertsRes] = await Promise.all([
      axios.get('/pimpinan-dashboard/statistics').catch(() => ({ data: { data: {} } })),
      axios.get(`/pimpinan-dashboard/financial-summary?period=${financialPeriod.value}`).catch(() => ({ data: { data: {} } })),
      axios.get(`/pimpinan-dashboard/performance-metrics?period=${performancePeriod.value}`).catch(() => ({ data: { data: {} } })),
      axios.get('/pimpinan-dashboard/recent-activities?limit=10').catch(() => ({ data: { data: [] } })),
      axios.get('/pimpinan-dashboard/alerts').catch(() => ({ data: { data: [] } }))
    ]);

    // Set statistics
    const statsData = statsRes.data?.data || statsRes.data || {};
    statistics.value = statsData;

    // Update legacy stats for backward compatibility
    stats.value.balance = statsData.current_balance || 0;
    stats.value.pendingApprovals = statsData.pending_approvals || 0;
    stats.value.overdueInvoices = statsData.invoices_overdue || 0;
    stats.value.totalUsers = statsData.total_users || 0;

    // Set financial summary
    const financialData = financialRes.data?.data || financialRes.data || {};
    financialSummary.value = financialData;

    // Set performance metrics
    const performanceData = performanceRes.data?.data || performanceRes.data || {};
    performanceMetrics.value = performanceData;

    // Set recent activities
    const activitiesData = activitiesRes.data?.data || activitiesRes.data || [];
    recentActivities.value = Array.isArray(activitiesData) ? activitiesData : [];

    // Set alerts
    const alertsData = alertsRes.data?.data || alertsRes.data || [];
    alerts.value = Array.isArray(alertsData) ? alertsData : [];
  } catch (error) {
    console.error('Error loading dashboard:', error);
    // Fallback to old method if new endpoint fails
    await loadDashboardDataLegacy();
  } finally {
    loading.value = false;
  }
};

const loadDashboardDataLegacy = async () => {
  try {
    const [
      balanceRes,
      approvalsRes,
      invoicesRes,
      usersRes
    ] = await Promise.all([
      axios.get('/daily-balance/realtime').catch(() => ({ data: { closing_balance: 0 } })),
      axios.get('/approvals?status=pending').catch(() => ({ data: { data: [] } })),
      axios.get('/invoices?status=overdue').catch(() => ({ data: { data: [] } })),
      axios.get('/users').catch(() => ({ data: { data: [] } }))
    ]);

    stats.value.balance = balanceRes.data.closing_balance || 0;
    stats.value.pendingApprovals = approvalsRes.data.data?.length || 0;
    stats.value.overdueInvoices = invoicesRes.data.data?.length || 0;
    stats.value.totalUsers = usersRes.data.data?.length || usersRes.data.length || 0;

    await loadRecentActivities();
    await loadAlerts();
  } catch (error) {
    console.error('Error loading legacy dashboard:', error);
  }
};

const loadFinancialSummary = async () => {
  try {
    const response = await axios.get(`/pimpinan-dashboard/financial-summary?period=${financialPeriod.value}`);
    const data = response.data?.data || response.data || {};
    financialSummary.value = data;
  } catch (error) {
    console.error('Error loading financial summary:', error);
  }
};

const loadPerformanceMetrics = async () => {
  try {
    const response = await axios.get(`/pimpinan-dashboard/performance-metrics?period=${performancePeriod.value}`);
    const data = response.data?.data || response.data || {};
    performanceMetrics.value = data;
  } catch (error) {
    console.error('Error loading performance metrics:', error);
  }
};

const loadRecentActivities = async () => {
  try {
    // Activities are already loaded from loadDashboardData
    // This function is kept for backward compatibility
    if (recentActivities.value.length === 0) {
      const response = await axios.get('/pimpinan-dashboard/recent-activities?limit=10').catch(() => ({ data: { data: [] } }));
      const activitiesData = response.data?.data || response.data || [];
      recentActivities.value = Array.isArray(activitiesData) ? activitiesData : [];
    }
  } catch (error) {
    console.error('Error loading activities:', error);
  }
};

const loadAlerts = async () => {
  try {
    // Alerts are already loaded from loadDashboardData
    // This function is kept for backward compatibility
    if (alerts.value.length === 0) {
      const response = await axios.get('/pimpinan-dashboard/alerts').catch(() => ({ data: { data: [] } }));
      const alertsData = response.data?.data || response.data || [];
      alerts.value = Array.isArray(alertsData) ? alertsData : [];
    }
  } catch (error) {
    console.error('Error loading alerts:', error);
  }
};

const formatTimeAgo = (date) => {
  if (!date) return 'Baru saja';
  try {
    const now = new Date();
    const past = new Date(date);
    if (isNaN(past.getTime())) return 'Baru saja';
    
    const diff = now - past;
    const minutes = Math.floor(diff / 60000);
    const hours = Math.floor(minutes / 60);
    const days = Math.floor(hours / 24);

    if (minutes < 1) return 'Baru saja';
    if (minutes < 60) return `${minutes} menit yang lalu`;
    if (hours < 24) return `${hours} jam yang lalu`;
    if (days < 7) return `${days} hari yang lalu`;
    return past.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });
  } catch (e) {
    return 'Baru saja';
  }
};

const createIcon = (d) => markRaw({
  setup: () => () => h('svg', {
    fill: 'none',
    stroke: 'currentColor',
    viewBox: '0 0 24 24',
    class: 'w-5 h-5'
  }, [
    h('path', {
      'stroke-linecap': 'round',
      'stroke-linejoin': 'round',
      'stroke-width': '2',
      d
    })
  ])
});

const loadUser = async () => {
  try {
    const response = await axios.get('/auth/user');
    currentUser.value = response.data.user;
  } catch (error) {
    console.error('Error loading user:', error);
  }
};

const handleNavigation = (routeNameOrPath) => {
  try {
    // If it's a path (starts with /), use it directly
    if (routeNameOrPath && routeNameOrPath.startsWith('/')) {
      router.push(routeNameOrPath).catch((err) => {
        if (err.name !== 'NavigationDuplicated') {
          console.error(`Navigation error for path "${routeNameOrPath}":`, err);
        }
      });
      return;
    }

    // Otherwise, treat as route name
    router.push({ name: routeNameOrPath }).catch((err) => {
      if (err.name !== 'NavigationDuplicated') {
        console.error(`Navigation error for route "${routeNameOrPath}":`, err);
      }
    });
  } catch (error) {
    console.error(`Route "${routeNameOrPath}" not found:`, error);
  }
};

onMounted(async () => {
  await loadUser();
  await loadDashboardData();
});
</script>
