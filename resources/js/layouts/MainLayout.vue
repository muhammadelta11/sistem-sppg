<template>
  <div class="flex flex-col h-screen bg-gray-50">
    <!-- Top App Bar -->
    <header class="bg-white shadow-sm z-10">
      <div class="px-4 py-3 flex items-center justify-between">
        <h1 class="text-xl font-semibold text-gray-900">
          {{ currentPageTitle }}
        </h1>
        <div class="flex items-center space-x-2">
          <span v-if="currentUser" class="text-sm text-gray-600 hidden sm:block">
            {{ currentUser.name }} 
            <span v-if="currentUser.is_super_admin" class="px-2 py-0.5 bg-purple-100 text-purple-700 rounded-full text-xs font-medium ml-1">
              Super Admin
            </span>
            <span v-else>({{ currentUser.role?.name }})</span>
          </span>
          <button 
            @click="handleLogout"
            class="p-2 rounded-full hover:bg-gray-100 transition-colors"
            title="Logout"
          >
            <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
            </svg>
          </button>
        </div>
      </div>
    </header>

    <!-- Main Content -->
    <main :class="['flex-1 overflow-y-auto pb-20', isAdmin ? 'md:ml-64' : '']">
      <router-view />
    </main>

    <!-- Bottom Navigation -->
    <nav class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 shadow-lg z-20">
      <div class="flex justify-around items-center h-16">
        <router-link
          v-for="item in navigationItems"
          :key="item.name"
          :to="{ name: item.name }"
          class="flex flex-col items-center justify-center flex-1 h-full transition-colors"
          :class="isActive(item.name) ? 'text-blue-600' : 'text-gray-500'"
        >
          <div class="mb-1">
            <component :is="item.icon" />
          </div>
          <span class="text-xs font-medium">{{ item.label }}</span>
        </router-link>
      </div>
    </nav>
  </div>
</template>

<script setup>
import { computed, ref, onMounted, h } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import axios from 'axios';
import { useToastStore } from '../stores/toast';

const route = useRoute();
const router = useRouter();
const toast = useToastStore();

const currentUser = ref(null);
const showNotifications = ref(false);
const notificationCount = ref(3);
const showSidebar = ref(false);

const isAdmin = computed(() => {
  const role = currentUser.value?.role?.slug || '';
  return role === 'admin' || role === 'admin-sppg';
});

// Icon components using h() render function
const HomeIcon = {
  setup() {
    return () => h('svg', {
      fill: 'none',
      stroke: 'currentColor',
      viewBox: '0 0 24 24',
      class: 'w-6 h-6'
    }, [
      h('path', {
        'stroke-linecap': 'round',
        'stroke-linejoin': 'round',
        'stroke-width': '2',
        d: 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'
      })
    ]);
  }
};

const ShoppingCartIcon = {
  setup() {
    return () => h('svg', {
      fill: 'none',
      stroke: 'currentColor',
      viewBox: '0 0 24 24',
      class: 'w-6 h-6'
    }, [
      h('path', {
        'stroke-linecap': 'round',
        'stroke-linejoin': 'round',
        'stroke-width': '2',
        d: 'M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z'
      })
    ]);
  }
};

const ReceiptIcon = {
  setup() {
    return () => h('svg', {
      fill: 'none',
      stroke: 'currentColor',
      viewBox: '0 0 24 24',
      class: 'w-6 h-6'
    }, [
      h('path', {
        'stroke-linecap': 'round',
        'stroke-linejoin': 'round',
        'stroke-width': '2',
        d: 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'
      })
    ]);
  }
};

const PackageIcon = {
  setup() {
    return () => h('svg', {
      fill: 'none',
      stroke: 'currentColor',
      viewBox: '0 0 24 24',
      class: 'w-6 h-6'
    }, [
      h('path', {
        'stroke-linecap': 'round',
        'stroke-linejoin': 'round',
        'stroke-width': '2',
        d: 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'
      })
    ]);
  }
};

const BarChartIcon = {
  setup() {
    return () => h('svg', {
      fill: 'none',
      stroke: 'currentColor',
      viewBox: '0 0 24 24',
      class: 'w-6 h-6'
    }, [
      h('path', {
        'stroke-linecap': 'round',
        'stroke-linejoin': 'round',
        'stroke-width': '2',
        d: 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'
      })
    ]);
  }
};

const navigationItems = computed(() => {
  const userRole = currentUser.value?.role?.slug || '';
  const isSuperAdmin = currentUser.value?.is_super_admin === true;
  const isAdmin = userRole === 'admin' || userRole === 'admin-sppg';
  const isMitra = userRole === 'mitra';
  const isSPPI = userRole === 'sppi';
  const isPetugasDapur = userRole === 'petugas-dapur';
  const isKeuangan = userRole === 'keuangan';
  
  // Super Admin gets special navigation - Platform Management
  if (isSuperAdmin) {
    return [
      { name: 'super-admin-dashboard', label: 'Beranda', icon: HomeIcon },
      { name: 'super-admin-dashboard', label: 'SPPG Management', icon: ShoppingCartIcon },
    ];
  }
  
  // Admin SPPG gets operational navigation
  if (isAdmin) {
    return [
      { name: 'admin-dashboard', label: 'Beranda', icon: HomeIcon },
      { name: 'raw-materials', label: 'Master Data', icon: PackageIcon },
      { name: 'menus', label: 'Operasional', icon: ShoppingCartIcon },
      { name: 'approvals', label: 'Manajemen', icon: BarChartIcon },
      { name: 'reports', label: 'Laporan', icon: ReceiptIcon },
    ];
  }
  
  if (isMitra) {
    return [
      { name: 'mitra-dashboard', label: 'Beranda', icon: HomeIcon },
      { name: 'shopping-lists', label: 'Belanja', icon: ShoppingCartIcon },
      { name: 'purchases', label: 'Pembelian', icon: ReceiptIcon },
      { name: 'invoices', label: 'Invoice', icon: ReceiptIcon },
      { name: 'stocks', label: 'Stok', icon: PackageIcon },
    ];
  }
  
  if (isSPPI) {
    return [
      { name: 'sppi-dashboard', label: 'Beranda', icon: HomeIcon },
      { name: 'daily-cooking', label: 'Cooking', icon: ShoppingCartIcon },
      { name: 'purchases', label: 'Pembelian', icon: ReceiptIcon },
      { name: 'invoices', label: 'Invoice', icon: ReceiptIcon },
      { name: 'evaluations', label: 'Evaluasi', icon: BarChartIcon },
    ];
  }
  
  if (isPetugasDapur) {
    return [
      { name: 'petugas-dapur-dashboard', label: 'Beranda', icon: HomeIcon },
      { name: 'stocks', label: 'Stok', icon: PackageIcon },
      { name: 'daily-cooking', label: 'Masak', icon: ShoppingCartIcon },
      { name: 'break-loss', label: 'Break/Loss', icon: BarChartIcon },
      { name: 'purchases', label: 'Penerimaan', icon: ReceiptIcon },
    ];
  }
  
  if (isKeuangan) {
    return [
      { name: 'keuangan-dashboard', label: 'Beranda', icon: HomeIcon },
      { name: 'invoices', label: 'Invoice', icon: ReceiptIcon },
      { name: 'daily-balance', label: 'Neraca', icon: BarChartIcon },
      { name: 'reports', label: 'Laporan', icon: BarChartIcon },
      { name: 'approvals', label: 'Approval', icon: BarChartIcon },
    ];
  }
  
  if (userRole === 'pimpinan') {
    return [
      { name: 'pimpinan-dashboard', label: 'Beranda', icon: HomeIcon },
      { name: 'approvals', label: 'Approval', icon: BarChartIcon },
      { name: 'reports', label: 'Laporan', icon: BarChartIcon },
      { name: 'evaluations', label: 'Evaluasi', icon: BarChartIcon },
      { name: 'invoices', label: 'Invoice', icon: ReceiptIcon },
    ];
  }
  
  if (userRole === 'supplier') {
    return [
      { name: 'supplier-dashboard', label: 'Beranda', icon: HomeIcon },
      { name: 'purchase-orders', label: 'PO', icon: ShoppingCartIcon },
      { name: 'supplier-price-queries', label: 'Queries', icon: ReceiptIcon },
      { name: 'invoices', label: 'Invoice', icon: ReceiptIcon },
    ];
  }
  
  if (userRole === 'ahli-gizi') {
    return [
      { name: 'nutritionist-dashboard', label: 'Beranda', icon: HomeIcon },
      { name: 'nutrition', label: 'Gizi', icon: ShoppingCartIcon },
      { name: 'beneficiaries', label: 'Penerima', icon: ReceiptIcon },
      { name: 'menus', label: 'Menu', icon: ReceiptIcon },
      { name: 'reports', label: 'Laporan', icon: BarChartIcon },
    ];
  }
  
  return [
    { name: 'dashboard', label: 'Beranda', icon: HomeIcon },
    { name: 'shopping-lists', label: 'Belanja', icon: ShoppingCartIcon },
    { name: 'purchases', label: 'Pembelian', icon: ReceiptIcon },
    { name: 'stocks', label: 'Stok', icon: PackageIcon },
    { name: 'evaluations', label: 'Evaluasi', icon: BarChartIcon },
  ];
});

const currentPageTitle = computed(() => {
  const matched = route.matched.find(r => r.meta?.title);
  return matched?.meta?.title || 'SPPG';
});

const isActive = (name) => {
  return route.name === name;
};

// Admin menu items
const adminMenuItems = {
  masterData: [
    { name: 'raw-materials', label: 'Bahan Baku', icon: PackageIcon },
    { name: 'suppliers', label: 'Supplier', icon: ShoppingCartIcon },
    { name: 'institutions', label: 'Instansi', icon: HomeIcon },
    { name: 'beneficiaries', label: 'Penerima Manfaat', icon: HomeIcon },
  ],
  operational: [
    { name: 'menus', label: 'Menu Plan', icon: ShoppingCartIcon },
    { name: 'menu-items', label: 'Menu Items', icon: ShoppingCartIcon },
    { name: 'shopping-lists', label: 'Shopping List', icon: ShoppingCartIcon },
    { name: 'purchases', label: 'Pembelian', icon: ReceiptIcon },
    { name: 'invoices', label: 'Invoice', icon: ReceiptIcon },
    { name: 'stocks', label: 'Stok', icon: PackageIcon },
  ],
  management: [
    { name: 'nutrition', label: 'Manajemen Gizi', icon: HomeIcon },
    { name: 'approvals', label: 'Approval', icon: BarChartIcon },
    { name: 'notifications', label: 'Notifikasi', icon: HomeIcon },
    { name: 'ai-engine', label: 'AI Engine', icon: HomeIcon },
    { name: 'reports', label: 'Laporan', icon: BarChartIcon },
    { name: 'users', label: 'User Management', icon: HomeIcon },
    { name: 'system-management', label: 'System Config', icon: HomeIcon },
  ]
};

const loadUser = async () => {
  try {
    const response = await axios.get('/auth/user');
    currentUser.value = response.data.user;
  } catch (error) {
    // 401 is expected if not logged in, don't log as error
    if (error.response?.status === 401) {
      currentUser.value = null;
      return;
    }
    console.error('Error loading user:', error);
  }
};

const handleLogout = async () => {
  try {
    await axios.post('/auth/logout');
    toast.success('Berhasil', 'Logout berhasil');
  } catch (error) {
    // Ignore errors on logout, just redirect
  } finally {
    // Always redirect to login after logout attempt
    currentUser.value = null;
    router.push('/login');
  }
};

onMounted(() => {
  loadUser();
});
</script>
