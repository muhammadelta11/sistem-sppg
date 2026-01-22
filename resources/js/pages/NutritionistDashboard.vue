<template>
  <div class="p-4 space-y-6">
    <!-- Welcome Header -->
    <div class="mb-6">
      <h1 class="text-2xl font-bold text-gray-900">
        Dashboard Ahli Gizi
      </h1>
      <p class="text-sm text-gray-600 mt-1">
        Selamat datang, {{ currentUser?.name }}! Kelola standar gizi, validasi menu, dan analisis nutrisi dari sini.
      </p>
    </div>

    <!-- Stats Overview -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
      <AndroidCard class="p-4">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs text-gray-500 mb-1">Standar Gizi Aktif</p>
            <p class="text-2xl font-bold text-blue-600">{{ stats.activeStandards }}</p>
          </div>
          <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          </div>
        </div>
      </AndroidCard>

      <AndroidCard class="p-4">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs text-gray-500 mb-1">Menu Tervalidasi</p>
            <p class="text-2xl font-bold text-green-600">{{ stats.validatedMenus }}</p>
          </div>
          <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
            </svg>
          </div>
        </div>
      </AndroidCard>

      <AndroidCard class="p-4">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs text-gray-500 mb-1">Menu Pending</p>
            <p class="text-2xl font-bold text-orange-600">{{ stats.pendingMenus }}</p>
          </div>
          <div class="w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center">
            <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          </div>
        </div>
      </AndroidCard>

      <AndroidCard class="p-4">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs text-gray-500 mb-1">Analisis Hari Ini</p>
            <p class="text-2xl font-bold text-purple-600">{{ stats.analysesToday }}</p>
          </div>
          <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
            </svg>
          </div>
        </div>
      </AndroidCard>
    </div>

    <!-- Quick Actions -->
    <div>
      <h2 class="text-lg font-semibold text-gray-900 mb-3">Akses Cepat</h2>
      <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
        <!-- Nutrition Standards -->
        <AndroidCard 
          clickable 
          class="p-4 text-center"
          @click="$router.push({ name: 'nutrition' })"
        >
          <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-2">
            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          </div>
          <p class="text-sm font-medium text-gray-900">Standar Gizi</p>
          <p class="text-xs text-gray-500 mt-1">Kelola standar gizi</p>
        </AndroidCard>

        <!-- Menu Analysis -->
        <AndroidCard 
          clickable 
          class="p-4 text-center"
          @click="$router.push({ name: 'nutrition' })"
        >
          <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-2">
            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
            </svg>
          </div>
          <p class="text-sm font-medium text-gray-900">Analisis Menu</p>
          <p class="text-xs text-gray-500 mt-1">Analisis & validasi menu</p>
        </AndroidCard>

        <!-- Beneficiaries -->
        <AndroidCard 
          clickable 
          class="p-4 text-center"
          @click="$router.push({ name: 'beneficiaries' })"
        >
          <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-2">
            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
          </div>
          <p class="text-sm font-medium text-gray-900">Penerima Manfaat</p>
          <p class="text-xs text-gray-500 mt-1">Lihat kategori penerima</p>
        </AndroidCard>

        <!-- Menus -->
        <AndroidCard 
          clickable 
          class="p-4 text-center"
          @click="$router.push({ name: 'menus' })"
        >
          <div class="w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-2">
            <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
            </svg>
          </div>
          <p class="text-sm font-medium text-gray-900">Menu Plan</p>
          <p class="text-xs text-gray-500 mt-1">Lihat menu plan</p>
        </AndroidCard>

        <!-- Health Conditions -->
        <AndroidCard 
          clickable 
          class="p-4 text-center"
          @click="$router.push({ name: 'beneficiaries' })"
        >
          <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-2">
            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
            </svg>
          </div>
          <p class="text-sm font-medium text-gray-900">Kondisi Kesehatan</p>
          <p class="text-xs text-gray-500 mt-1">Lihat kondisi khusus</p>
        </AndroidCard>

        <!-- Reports -->
        <AndroidCard 
          clickable 
          class="p-4 text-center"
          @click="$router.push({ name: 'reports' })"
        >
          <div class="w-12 h-12 bg-indigo-100 rounded-full flex items-center justify-center mx-auto mb-2">
            <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
          </div>
          <p class="text-sm font-medium text-gray-900">Laporan Gizi</p>
          <p class="text-xs text-gray-500 mt-1">Lihat laporan nutrisi</p>
        </AndroidCard>
      </div>
    </div>

    <!-- Pending Validations -->
    <div v-if="pendingValidations.length > 0">
      <h2 class="text-lg font-semibold text-gray-900 mb-3">Menu Pending Validasi</h2>
      <div class="space-y-2">
        <AndroidCard
          v-for="validation in pendingValidations"
          :key="validation.id"
          class="p-3 border-l-4 border-orange-500 bg-orange-50"
        >
          <div class="flex items-start justify-between">
            <div class="flex-1">
              <p class="text-sm font-medium text-gray-900">{{ validation.menu_item?.name || 'Menu Item' }}</p>
              <p class="text-xs text-gray-600 mt-1">
                Kategori: {{ validation.beneficiary_category?.name || 'Semua' }}
              </p>
              <div class="mt-2 flex gap-2 text-xs">
                <span class="text-gray-600">Kalori: <strong>{{ validation.total_calories }} kkal</strong></span>
                <span class="text-gray-600">Protein: <strong>{{ validation.total_protein }}g</strong></span>
              </div>
            </div>
            <button
              @click="validateMenu(validation.id)"
              class="px-3 py-1 bg-green-600 text-white text-xs rounded hover:bg-green-700"
            >
              Validasi
            </button>
          </div>
        </AndroidCard>
      </div>
    </div>

    <!-- Recent Activities -->
    <div>
      <h2 class="text-lg font-semibold text-gray-900 mb-3">Aktivitas Terkini</h2>
      <div v-if="loading" class="text-center py-8">
        <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
      </div>
      <div v-else-if="recentActivities.length === 0" class="text-center py-8 text-gray-500">
        Belum ada aktivitas
      </div>
      <div v-else class="space-y-2">
        <AndroidCard
          v-for="activity in recentActivities"
          :key="activity.id"
          class="p-3"
        >
          <div class="flex items-start gap-3">
            <div :class="['w-10 h-10 rounded-full flex items-center justify-center', activity.iconBg]">
              <svg class="w-5 h-5" :class="activity.iconColor" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="getIconPath(activity.icon)" />
              </svg>
            </div>
            <div class="flex-1">
              <p class="text-sm font-medium text-gray-900">{{ activity.title }}</p>
              <p class="text-xs text-gray-500 mt-1">{{ activity.time }}</p>
            </div>
          </div>
        </AndroidCard>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import axios from 'axios';
import AndroidCard from '../components/AndroidCard.vue';

const router = useRouter();

const currentUser = ref(null);
const loading = ref(false);
const stats = ref({
  activeStandards: 0,
  validatedMenus: 0,
  pendingMenus: 0,
  analysesToday: 0
});

const recentActivities = ref([]);
const pendingValidations = ref([]);

const getIconPath = (iconName) => {
  const icons = {
    'CheckIcon': 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
    'ChartIcon': 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
    'DocumentIcon': 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'
  };
  return icons[iconName] || icons['DocumentIcon'];
};

const loadUser = async () => {
  try {
    const response = await axios.get('/auth/user');
    currentUser.value = response.data.user;
  } catch (error) {
    console.error('Error loading user:', error);
  }
};

const loadDashboardData = async () => {
  loading.value = true;
  try {
    const today = new Date().toISOString().split('T')[0];
    
    // Load nutrition standards
    let standardsRes = { data: [] };
    try {
      standardsRes = await axios.get('/nutrition-standards').catch(() => ({ data: [] }));
    } catch (e) {
      // Endpoint might not exist yet
    }

    // Load menu analyses
    let analysesRes = { data: { data: [] } };
    try {
      analysesRes = await axios.get(`/nutrition/analyses?date=${today}`).catch(() => ({ data: { data: [] } }));
    } catch (e) {
      // Endpoint might not exist yet
    }

    // Load pending validations
    let pendingRes = { data: { data: [] } };
    try {
      pendingRes = await axios.get('/nutrition/analyses?status=pending').catch(() => ({ data: { data: [] } }));
    } catch (e) {
      // Endpoint might not exist yet
    }

    stats.value.activeStandards = standardsRes.data.length || 0;
    
    const analyses = analysesRes.data.data || [];
    stats.value.validatedMenus = analyses.filter(a => a.validated_by).length;
    stats.value.pendingMenus = analyses.filter(a => !a.validated_by).length;
    stats.value.analysesToday = analyses.filter(a => a.created_at?.startsWith(today)).length;

    // Load pending validations
    pendingValidations.value = (pendingRes.data.data || []).slice(0, 5);

    // Load recent activities
    await loadRecentActivities();
  } catch (error) {
    console.error('Error loading dashboard:', error);
  } finally {
    loading.value = false;
  }
};

const loadRecentActivities = async () => {
  try {
    const today = new Date().toISOString().split('T')[0];
    let analysesRes = { data: { data: [] } };
    try {
      analysesRes = await axios.get(`/nutrition/analyses?limit=5`).catch(() => ({ data: { data: [] } }));
    } catch (e) {
      // Endpoint might not exist yet
    }
    
    recentActivities.value = (analysesRes.data.data || []).slice(0, 5).map((analysis, idx) => ({
      id: `analysis-${analysis.id}`,
      title: analysis.validated_by 
        ? `Validasi: ${analysis.menu_item?.name || 'Menu'}`
        : `Analisis: ${analysis.menu_item?.name || 'Menu'}`,
      time: idx === 0 ? 'Hari ini' : `${idx + 1} hari yang lalu`,
      icon: analysis.validated_by ? 'CheckIcon' : 'ChartIcon',
      iconBg: analysis.validated_by ? 'bg-green-100' : 'bg-blue-100',
      iconColor: analysis.validated_by ? 'text-green-600' : 'text-blue-600'
    }));
  } catch (error) {
    console.error('Error loading activities:', error);
  }
};

const validateMenu = async (analysisId) => {
  try {
    await axios.post(`/nutrition/analyses/${analysisId}/validate`, {
      validated: true,
      notes: 'Validasi oleh ahli gizi'
    });
    
    alert('Menu berhasil divalidasi');
    await loadDashboardData();
  } catch (error) {
    console.error('Error validating menu:', error);
    alert('Gagal memvalidasi menu');
  }
};

onMounted(async () => {
  await loadUser();
  await loadDashboardData();
});
</script>
