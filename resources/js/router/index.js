import { createRouter, createWebHistory } from 'vue-router';
import axios from 'axios';
import Layout from '../layouts/MainLayout.vue';
import Login from '../pages/Login.vue';

const routes = [
  {
    path: '/login',
    name: 'login',
    component: Login,
    meta: { requiresGuest: true }
  },
  {
    path: '/',
    component: Layout,
    meta: { requiresAuth: true },
    children: [
      {
        path: '',
        name: 'dashboard',
        component: () => import('../pages/Dashboard.vue'),
        meta: { title: 'Dashboard', icon: 'home' }
      },
      {
        path: 'admin-dashboard',
        name: 'admin-dashboard',
        component: () => import('../pages/AdminDashboard.vue'),
        meta: { title: 'Admin Dashboard', icon: 'home', requiresAdmin: true }
      },
      {
        path: 'system-admin-dashboard',
        name: 'system-admin-dashboard',
        component: () => import('../pages/SystemAdminDashboard.vue'),
        meta: { title: 'Dashboard Administrator', icon: 'settings', requiresAdmin: true }
      },
      {
        path: 'mitra-dashboard',
        name: 'mitra-dashboard',
        component: () => import('../pages/MitraDashboard.vue'),
        meta: { title: 'Dashboard Mitra', icon: 'home' }
      },
      {
        path: 'sppi-dashboard',
        name: 'sppi-dashboard',
        component: () => import('../pages/SPPIDashboard.vue'),
        meta: { title: 'Dashboard Staff SPPG', icon: 'home' }
      },
      {
        path: 'supplier-dashboard',
        name: 'supplier-dashboard',
        component: () => import('../pages/SupplierDashboard.vue'),
        meta: { title: 'Dashboard Supplier', icon: 'home' }
      },
      {
        path: 'nutritionist-dashboard',
        name: 'nutritionist-dashboard',
        component: () => import('../pages/NutritionistDashboard.vue'),
        meta: { title: 'Dashboard Ahli Gizi', icon: 'home' }
      },
      {
        path: 'riwayat-pengajuan',
        name: 'riwayat-pengajuan',
        component: () => import('../pages/RiwayatPengajuan.vue'),
        meta: { title: 'Riwayat Pengajuan', icon: 'clipboard', requiresAhliGizi: true }
      },
      {
        path: 'penerima',
        name: 'penerima',
        component: () => import('../pages/PenerimaMenu.vue'),
        meta: { title: 'Menu Penerima', icon: 'users', requiresAhliGizi: true }
      },
      {
        path: 'resep-menu',
        name: 'resep-menu',
        component: () => import('../pages/ResepMenu.vue'),
        meta: { title: 'Resep Menu', icon: 'book', requiresAhliGizi: true }
      },
      {
        path: 'petugas-dapur-dashboard',
        name: 'petugas-dapur-dashboard',
        component: () => import('../pages/PetugasDapurDashboard.vue'),
        meta: { title: 'Dashboard Petugas Dapur', icon: 'home' }
      },
      {
        path: 'bahan-masuk',
        name: 'bahan-masuk',
        component: () => import('../pages/BahanMasuk.vue'),
        meta: { title: 'Bahan Masuk', icon: 'package' }
      },
      {
        path: 'bahan-dapur',
        name: 'bahan-dapur',
        component: () => import('../pages/BahanDapur.vue'),
        meta: { title: 'Bahan Dapur', icon: 'package' }
      },
      {
        path: 'bahan-pokok',
        name: 'bahan-pokok',
        component: () => import('../pages/BahanPokok.vue'),
        meta: { title: 'Bahan Pokok', icon: 'package' }
      },
      {
        path: 'penggunaan-bahan',
        name: 'penggunaan-bahan',
        component: () => import('../pages/PenggunaanBahan.vue'),
        meta: { title: 'Penggunaan Bahan', icon: 'chart-bar' }
      },
      {
        path: 'tracking-bahan-menu',
        name: 'tracking-bahan-menu',
        component: () => import('../pages/TrackingBahanMenu.vue'),
        meta: { title: 'Tracking Bahan & Menu', icon: 'clipboard-list' }
      },
      {
        path: 'keuangan-dashboard',
        name: 'keuangan-dashboard',
        component: () => import('../pages/KeuanganDashboard.vue'),
        meta: { title: 'Dashboard Keuangan', icon: 'home' }
      },
      {
        path: 'pimpinan-dashboard',
        name: 'pimpinan-dashboard',
        component: () => import('../pages/PimpinanDashboard.vue'),
        meta: { title: 'Dashboard Pimpinan', icon: 'home' }
      },
      {
        path: 'mitra-dashboard',
        name: 'mitra-dashboard',
        component: () => import('../pages/MitraDashboard.vue'),
        meta: { title: 'Mitra Dashboard', icon: 'home' }
      },
      {
        path: 'shopping-lists',
        name: 'shopping-lists',
        component: () => import('../pages/ShoppingLists.vue'),
        meta: { title: 'Daftar Belanja', icon: 'shopping-cart' }
      },
      {
        path: 'purchases',
        name: 'purchases',
        component: () => import('../pages/Purchases.vue'),
        meta: { title: 'Pembelian', icon: 'receipt' }
      },
      {
        path: 'stocks',
        name: 'stocks',
        component: () => import('../pages/Stocks.vue'),
        meta: { title: 'Stok', icon: 'package' }
      },
      {
        path: 'invoices',
        name: 'invoices',
        component: () => import('../pages/Invoices.vue'),
        meta: { title: 'Invoice', icon: 'file-text' }
      },
      {
        path: 'purchase-orders',
        name: 'purchase-orders',
        component: () => import('../pages/PurchaseOrders.vue'),
        meta: { title: 'Purchase Orders', icon: 'shopping-cart' }
      },
      {
        path: 'supplier-price-queries',
        name: 'supplier-price-queries',
        component: () => import('../pages/SupplierPriceQueries.vue'),
        meta: { title: 'Price Queries', icon: 'receipt' }
      },
      {
        path: 'evaluations',
        name: 'evaluations',
        component: () => import('../pages/Evaluations.vue'),
        meta: { title: 'Evaluasi', icon: 'bar-chart' }
      },
      {
        path: 'daily-cooking',
        name: 'daily-cooking',
        component: () => import('../pages/DailyCooking.vue'),
        meta: { title: 'Record Masak', icon: 'clock' }
      },
      {
        path: 'break-loss',
        name: 'break-loss',
        component: () => import('../pages/BreakLoss.vue'),
        meta: { title: 'Break/Loss', icon: 'alert-circle' }
      },
      {
        path: 'daily-balance',
        name: 'daily-balance',
        component: () => import('../pages/DailyBalance.vue'),
        meta: { title: 'Neraca', icon: 'dollar-sign' }
      },
      {
        path: 'suppliers',
        name: 'suppliers',
        component: () => import('../pages/Suppliers.vue'),
        meta: { title: 'Supplier', icon: 'truck' }
      },
      {
        path: 'raw-materials',
        name: 'raw-materials',
        component: () => import('../pages/RawMaterials.vue'),
        meta: { title: 'Bahan Baku', icon: 'package' }
      },
      {
        path: 'permintaan-bahan',
        name: 'permintaan-bahan',
        component: () => import('../pages/PermintaanBahan.vue'),
        meta: { title: 'Permintaan Bahan', icon: 'clipboard-list' }
      },
      {
        path: 'pembelanjaan',
        name: 'pembelanjaan',
        component: () => import('../pages/Pembelanjaan.vue'),
        meta: { title: 'Pembelanjaan', icon: 'shopping-cart' }
      },
      {
        path: 'riwayat-belanja',
        name: 'riwayat-belanja',
        component: () => import('../pages/RiwayatBelanja.vue'),
        meta: { title: 'Riwayat Belanja', icon: 'receipt' }
      },
      {
        path: 'penerimaan-bahan',
        name: 'penerimaan-bahan',
        component: () => import('../pages/PenerimaanBahan.vue'),
        meta: { title: 'Penerimaan Bahan', icon: 'package' }
      },
      {
        path: 'beneficiaries',
        name: 'beneficiaries',
        component: () => import('../pages/Beneficiaries.vue'),
        meta: { title: 'Penerima Manfaat', icon: 'users' }
      },
      {
        path: 'beneficiary-categories',
        name: 'beneficiary-categories',
        component: () => import('../pages/BeneficiaryCategories.vue'),
        meta: { title: 'Kategori Penerima Manfaat', icon: 'tag', requiresAdmin: true }
      },
      {
        path: 'nutrition',
        name: 'nutrition',
        component: () => import('../pages/Nutrition.vue'),
        meta: { title: 'Gizi', icon: 'heart' }
      },
      {
        path: 'approvals',
        name: 'approvals',
        component: () => import('../pages/Approvals.vue'),
        meta: { title: 'Approval', icon: 'check-circle' }
      },
      {
        path: 'notifications',
        name: 'notifications',
        component: () => import('../pages/Notifications.vue'),
        meta: { title: 'Notifikasi', icon: 'bell' }
      },
      {
        path: 'ai-engine',
        name: 'ai-engine',
        component: () => import('../pages/AIEngine.vue'),
        meta: { title: 'AI Engine', icon: 'cpu' }
      },
      {
        path: 'reports',
        name: 'reports',
        component: () => import('../pages/Reports.vue'),
        meta: { title: 'Laporan', icon: 'file-text' }
      },
      {
        path: 'system-management',
        name: 'system-management',
        component: () => import('../pages/SystemManagement.vue'),
        meta: { title: 'Manajemen Sistem', icon: 'settings' }
      },
      {
        path: 'menus',
        name: 'menus',
        component: () => import('../pages/Menus.vue'),
        meta: { title: 'Menu Plan', icon: 'book', requiresAdmin: true }
      },
      {
        path: 'users',
        name: 'users',
        component: () => import('../pages/Users.vue'),
        meta: { title: 'User Management', icon: 'users', requiresAdmin: true }
      },
      {
        path: 'recipient-needs',
        name: 'recipient-needs',
        component: () => import('../pages/RecipientNeeds.vue'),
        meta: { title: 'Kebutuhan Penerima Manfaat', icon: 'users' }
      },
      {
        path: 'manage-kebutuhan',
        name: 'manage-kebutuhan',
        component: () => import('../pages/ManageKebutuhan.vue'),
        meta: { title: 'Manage Kebutuhan', icon: 'users' }
      },
      {
        path: 'menu-items',
        name: 'menu-items',
        component: () => import('../pages/MenuItems.vue'),
        meta: { title: 'Menu Items', icon: 'book-open', requiresAdmin: true }
      },
      {
        path: 'institutions',
        name: 'institutions',
        component: () => import('../pages/Institutions.vue'),
        meta: { title: 'Instansi', icon: 'building', requiresAdmin: true }
      },
      {
        path: 'super-admin',
        name: 'super-admin-dashboard',
        component: () => import('../pages/SuperAdminDashboard.vue'),
        meta: { title: 'Super Admin', icon: 'shield', requiresSuperAdmin: true }
      },
      {
        path: 'system-admin-dashboard',
        name: 'system-admin-dashboard',
        component: () => import('../pages/SystemAdminDashboard.vue'),
        meta: { title: 'Dashboard Administrator', icon: 'settings', requiresAdmin: true }
      }
    ]
  }
];

const router = createRouter({
  history: createWebHistory(),
  routes
});

// Navigation guard
router.beforeEach(async (to, from, next) => {
  // Check if route requires auth
  if (to.meta.requiresAuth) {
    try {
      const response = await axios.get('/auth/user');
      if (!response.data.user) {
        next('/login');
        return;
      }
    } catch (error) {
      // 401 is expected if not logged in, redirect to login
      if (error.response?.status === 401) {
        next('/login');
        return;
      }
      // Other errors, still redirect to login
      next('/login');
      return;
    }
  }

  // Check if route requires guest (login page)
  if (to.meta.requiresGuest) {
    try {
      const response = await axios.get('/auth/user');
      if (response.data.user) {
        // Check if super admin first
        if (response.data.user.is_super_admin) {
          next('/super-admin');
          return;
        }
        
        // Redirect to appropriate dashboard based on role
        const userRole = response.data.user?.role?.slug;
        if (userRole === 'admin' || userRole === 'admin-sppg') {
          next('/admin-dashboard');
        } else if (userRole === 'mitra') {
          next('/mitra-dashboard');
        } else if (userRole === 'sppi') {
          next('/sppi-dashboard');
        } else if (userRole === 'supplier') {
          next('/supplier-dashboard');
        } else if (userRole === 'ahli-gizi') {
          next('/nutritionist-dashboard');
        } else if (userRole === 'petugas-dapur') {
          next('/petugas-dapur-dashboard');
        } else if (userRole === 'keuangan') {
          next('/keuangan-dashboard');
        } else if (userRole === 'pimpinan') {
          next('/pimpinan-dashboard');
        } else if (userRole === 'mitra') {
          next('/mitra-dashboard');
        } else {
          next('/');
        }
        return;
      }
    } catch (error) {
      // 401 or any error means not logged in, allow access to login page
      // Don't log this as it's expected behavior
      next();
      return;
    }
  }

  // Check super admin access
  if (to.meta.requiresSuperAdmin) {
    try {
      const response = await axios.get('/auth/user');
      if (!response.data.user || !response.data.user.is_super_admin) {
        next('/login');
        return;
      }
    } catch (error) {
      next('/login');
      return;
    }
  }

  // Check role-based access
  if (to.meta.requiresAdmin || to.meta.requiresRole || to.meta.requiresAhliGizi) {
    try {
      const response = await axios.get('/auth/user');
      if (!response.data.user) {
        next('/login');
        return;
      }

      // If super admin tries to access admin dashboard, redirect to super admin
      if (response.data.user.is_super_admin && to.name === 'admin-dashboard') {
        next('/super-admin');
        return;
      }

      const userRole = response.data.user?.role?.slug;
      
      // Check for Ahli Gizi access
      if (to.meta.requiresAhliGizi) {
        console.log('Route requiresAhliGizi check:', { routeName: to.name, userRole, isAhliGizi: userRole === 'ahli-gizi' });
        if (userRole !== 'ahli-gizi') {
          console.log('Access denied, redirecting to dashboard');
          next('/nutritionist-dashboard');
          return;
        }
        // If user is ahli-gizi, allow access
        console.log('Access granted for ahli-gizi');
        next();
        return;
      }
      
      const allowedRoles = to.meta.requiresAdmin 
        ? ['admin', 'admin-sppg']
        : (to.meta.requiresRole || []);

      if (!allowedRoles.includes(userRole)) {
        // Redirect to appropriate dashboard based on role
        if (response.data.user.is_super_admin) {
          next('/super-admin');
        } else if (userRole === 'admin' || userRole === 'admin-sppg') {
          next('/admin-dashboard');
        } else if (userRole === 'mitra') {
          next('/mitra-dashboard');
        } else if (userRole === 'sppi') {
          next('/sppi-dashboard');
        } else if (userRole === 'supplier') {
          next('/supplier-dashboard');
        } else if (userRole === 'ahli-gizi') {
          next('/nutritionist-dashboard');
        } else if (userRole === 'petugas-dapur') {
          next('/petugas-dapur-dashboard');
          } else if (userRole === 'keuangan') {
            next('/keuangan-dashboard');
          } else if (userRole === 'pimpinan') {
            next('/pimpinan-dashboard');
          } else {
            next('/');
          }
        return;
      }
    } catch (error) {
      if (error.response?.status === 401) {
        next('/login');
        return;
      }
      // Other errors, redirect to login
      next('/login');
      return;
    }
  }

  // Auto-redirect to role-specific dashboard if accessing root dashboard
  if (to.name === 'dashboard') {
    try {
      const response = await axios.get('/auth/user');
      if (response.data.user) {
        // Check if super admin first
        if (response.data.user.is_super_admin) {
          next('/super-admin');
          return;
        }
        
        const userRole = response.data.user?.role?.slug;
        if (userRole === 'admin' || userRole === 'admin-sppg') {
          next('/admin-dashboard');
          return;
        } else if (userRole === 'mitra') {
          next('/mitra-dashboard');
          return;
        } else if (userRole === 'sppi') {
          next('/sppi-dashboard');
          return;
        } else if (userRole === 'supplier') {
          next('/supplier-dashboard');
          return;
        } else if (userRole === 'ahli-gizi') {
          next('/nutritionist-dashboard');
          return;
        } else if (userRole === 'petugas-dapur') {
          next('/petugas-dapur-dashboard');
          return;
        } else if (userRole === 'keuangan') {
          next('/keuangan-dashboard');
          return;
        } else if (userRole === 'pimpinan') {
          next('/pimpinan-dashboard');
          return;
        } else if (userRole === 'pimpinan') {
          next('/pimpinan-dashboard');
          return;
        }
      }
    } catch (error) {
      // If error, continue to default dashboard
    }
  }

  next();
});

export default router;
