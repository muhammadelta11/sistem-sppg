<template>
  <div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 flex items-center justify-center p-4">
    <div class="w-full max-w-md">
      <!-- Logo/Header -->
      <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">SPPG Management</h1>
        <p class="text-gray-600">Sistem Pengelolaan Pangan dan Gizi</p>
      </div>

      <!-- Login Card -->
      <AndroidCard class="p-8">
        <h2 class="text-2xl font-semibold text-gray-900 mb-6 text-center">Masuk ke Akun</h2>

        <form @submit.prevent="handleLogin" class="space-y-4">
          <AndroidInput
            v-model="form.email"
            label="Email"
            type="email"
            placeholder="masukkan email"
            :required="true"
            :error="errors.email"
          />

          <AndroidInput
            v-model="form.password"
            label="Password"
            type="password"
            placeholder="masukkan password"
            autocomplete="current-password"
            :required="true"
            :error="errors.password"
          />

          <div class="flex items-center justify-between">
            <label class="flex items-center">
              <input
                v-model="form.remember"
                type="checkbox"
                class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"
              />
              <span class="ml-2 text-sm text-gray-600">Ingat saya</span>
            </label>
          </div>

          <AndroidButton
            type="submit"
            :loading="loading"
            :full-width="true"
            class="mt-6"
          >
            Masuk
          </AndroidButton>
        </form>

        <!-- Demo Users -->
        <div class="mt-6 pt-6 border-t border-gray-200">
          <p class="text-sm font-medium text-gray-700 mb-3 text-center">Akun Demo (Klik untuk Login Cepat):</p>
          <div class="max-h-96 overflow-y-auto space-y-2 pr-2">
            <button
              v-for="demo in demoUsers"
              :key="demo.email"
              @click="fillDemo(demo)"
              class="w-full text-left px-4 py-2.5 text-sm bg-gradient-to-r from-blue-50 to-indigo-50 hover:from-blue-100 hover:to-indigo-100 border border-blue-200 rounded-lg transition-all shadow-sm hover:shadow"
            >
              <div class="flex items-center justify-between">
                <div class="flex-1 min-w-0">
                  <div class="font-semibold text-gray-900 mb-0.5 truncate">{{ demo.name }}</div>
                  <div class="text-xs text-gray-600 mb-0.5 truncate">{{ demo.email }}</div>
                  <div class="text-xs text-gray-500 truncate">{{ demo.description }}</div>
                </div>
                <div class="ml-3 flex-shrink-0">
                  <span class="px-2 py-1 text-xs font-medium rounded-full whitespace-nowrap"
                    :class="demo.badgeClass">
                    {{ demo.role }}
                  </span>
                </div>
              </div>
            </button>
          </div>
          <p class="text-xs text-gray-500 mt-3 text-center">
            Password semua akun: <span class="font-mono font-semibold">password</span>
          </p>
          <p class="text-xs text-gray-400 mt-1 text-center">
            Total {{ demoUsers.length }} akun demo tersedia
          </p>
        </div>
      </AndroidCard>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import AndroidCard from '../components/AndroidCard.vue';
import AndroidInput from '../components/AndroidInput.vue';
import AndroidButton from '../components/AndroidButton.vue';
import { useToastStore } from '../stores/toast';
import axios from 'axios';

const router = useRouter();
const toast = useToastStore();

const form = ref({
  email: '',
  password: '',
  remember: false
});

const errors = ref({});
const loading = ref(false);

const demoUsers = ref([
  // Admin SPPG
  {
    name: 'Admin SPPG 1',
    email: 'admin-sppg1@sppg.test',
    password: 'password',
    role: 'Admin SPPG',
    description: 'Operator - Mengelola operasional harian, master data, dan konfigurasi',
    badgeClass: 'bg-red-100 text-red-700'
  },
  {
    name: 'Admin SPPG 2',
    email: 'admin-sppg2@sppg.test',
    password: 'password',
    role: 'Admin SPPG',
    description: 'Operator - Mengelola operasional harian, master data, dan konfigurasi',
    badgeClass: 'bg-red-100 text-red-700'
  },
  {
    name: 'Admin SPPG 3',
    email: 'admin-sppg3@sppg.test',
    password: 'password',
    role: 'Admin SPPG',
    description: 'Operator - Mengelola operasional harian, master data, dan konfigurasi',
    badgeClass: 'bg-red-100 text-red-700'
  },
  // Admin (Legacy)
  {
    name: 'Administrator',
    email: 'admin@sppg.test',
    password: 'password',
    role: 'Admin',
    description: 'Full access ke semua fitur',
    badgeClass: 'bg-purple-100 text-purple-700'
  },
  {
    name: 'Admin 2',
    email: 'admin2@sppg.test',
    password: 'password',
    role: 'Admin',
    description: 'Full access ke semua fitur',
    badgeClass: 'bg-purple-100 text-purple-700'
  },
  // Petugas Dapur
  {
    name: 'Petugas Dapur 1',
    email: 'petugas-dapur1@sppg.test',
    password: 'password',
    role: 'Petugas Dapur',
    description: 'Input stok, pemakaian bahan, penerimaan barang',
    badgeClass: 'bg-yellow-100 text-yellow-700'
  },
  {
    name: 'Petugas Dapur 2',
    email: 'petugas-dapur2@sppg.test',
    password: 'password',
    role: 'Petugas Dapur',
    description: 'Input stok, pemakaian bahan, penerimaan barang',
    badgeClass: 'bg-yellow-100 text-yellow-700'
  },
  {
    name: 'Petugas Dapur 3',
    email: 'petugas-dapur3@sppg.test',
    password: 'password',
    role: 'Petugas Dapur',
    description: 'Input stok, pemakaian bahan, penerimaan barang',
    badgeClass: 'bg-yellow-100 text-yellow-700'
  },
  {
    name: 'Petugas Dapur 4',
    email: 'petugas-dapur4@sppg.test',
    password: 'password',
    role: 'Petugas Dapur',
    description: 'Input stok, pemakaian bahan, penerimaan barang',
    badgeClass: 'bg-yellow-100 text-yellow-700'
  },
  {
    name: 'Petugas Dapur 5',
    email: 'petugas-dapur5@sppg.test',
    password: 'password',
    role: 'Petugas Dapur',
    description: 'Input stok, pemakaian bahan, penerimaan barang',
    badgeClass: 'bg-yellow-100 text-yellow-700'
  },
  // Ahli Gizi
  {
    name: 'Ahli Gizi 1',
    email: 'ahli-gizi1@sppg.test',
    password: 'password',
    role: 'Ahli Gizi',
    description: 'Menentukan standar gizi & validasi menu',
    badgeClass: 'bg-pink-100 text-pink-700'
  },
  {
    name: 'Ahli Gizi 2',
    email: 'ahli-gizi2@sppg.test',
    password: 'password',
    role: 'Ahli Gizi',
    description: 'Menentukan standar gizi & validasi menu',
    badgeClass: 'bg-pink-100 text-pink-700'
  },
  {
    name: 'Ahli Gizi 3',
    email: 'ahli-gizi3@sppg.test',
    password: 'password',
    role: 'Ahli Gizi',
    description: 'Menentukan standar gizi & validasi menu',
    badgeClass: 'bg-pink-100 text-pink-700'
  },
  // Bagian Keuangan
  {
    name: 'Bagian Keuangan 1',
    email: 'keuangan1@sppg.test',
    password: 'password',
    role: 'Keuangan',
    description: 'Verifikasi invoice, pembayaran, laporan keuangan',
    badgeClass: 'bg-blue-100 text-blue-700'
  },
  {
    name: 'Bagian Keuangan 2',
    email: 'keuangan2@sppg.test',
    password: 'password',
    role: 'Keuangan',
    description: 'Verifikasi invoice, pembayaran, laporan keuangan',
    badgeClass: 'bg-blue-100 text-blue-700'
  },
  {
    name: 'Bagian Keuangan 3',
    email: 'keuangan3@sppg.test',
    password: 'password',
    role: 'Keuangan',
    description: 'Verifikasi invoice, pembayaran, laporan keuangan',
    badgeClass: 'bg-blue-100 text-blue-700'
  },
  // Pimpinan
  {
    name: 'Pimpinan 1',
    email: 'pimpinan1@sppg.test',
    password: 'password',
    role: 'Pimpinan',
    description: 'Supervisor - Monitoring, approval transaksi besar, evaluasi & laporan',
    badgeClass: 'bg-indigo-100 text-indigo-700'
  },
  {
    name: 'Pimpinan 2',
    email: 'pimpinan2@sppg.test',
    password: 'password',
    role: 'Pimpinan',
    description: 'Supervisor - Monitoring, approval transaksi besar, evaluasi & laporan',
    badgeClass: 'bg-indigo-100 text-indigo-700'
  },
  // Supplier
  {
    name: 'Supplier 1',
    email: 'supplier1@sppg.test',
    password: 'password',
    role: 'Supplier',
    description: 'Mengirim invoice & data pengiriman',
    badgeClass: 'bg-orange-100 text-orange-700'
  },
  {
    name: 'Supplier 2',
    email: 'supplier2@sppg.test',
    password: 'password',
    role: 'Supplier',
    description: 'Mengirim invoice & data pengiriman',
    badgeClass: 'bg-orange-100 text-orange-700'
  },
  {
    name: 'Supplier 3',
    email: 'supplier3@sppg.test',
    password: 'password',
    role: 'Supplier',
    description: 'Mengirim invoice & data pengiriman',
    badgeClass: 'bg-orange-100 text-orange-700'
  },
  // Mitra (Legacy)
  {
    name: 'Mitra SPPG',
    email: 'mitra@sppg.test',
    password: 'password',
    role: 'Mitra',
    description: 'Input pembelian, bayar invoice',
    badgeClass: 'bg-green-100 text-green-700'
  },
  {
    name: 'Mitra 2',
    email: 'mitra2@sppg.test',
    password: 'password',
    role: 'Mitra',
    description: 'Input pembelian, bayar invoice',
    badgeClass: 'bg-green-100 text-green-700'
  },
  // SPPI (Legacy)
  {
    name: 'Staf SPPI',
    email: 'sppi@sppg.test',
    password: 'password',
    role: 'SPPI',
    description: 'Staf SPPI',
    badgeClass: 'bg-cyan-100 text-cyan-700'
  },
  {
    name: 'Staf SPPI 2',
    email: 'sppi2@sppg.test',
    password: 'password',
    role: 'SPPI',
    description: 'Staf SPPI',
    badgeClass: 'bg-cyan-100 text-cyan-700'
  }
]);

const fillDemo = (demo) => {
  form.value.email = demo.email;
  form.value.password = demo.password;
  // Auto submit after filling
  setTimeout(() => {
    handleLogin();
  }, 100);
};

const handleLogin = async () => {
  errors.value = {};
  loading.value = true;

  try {
    // Get CSRF token from meta tag or fetch from API
    let csrfToken = document.head.querySelector('meta[name="csrf-token"]')?.content;
    
    // If no token in meta, fetch from API
    if (!csrfToken) {
      try {
        const tokenResponse = await axios.get('/csrf-token');
        csrfToken = tokenResponse.data.token;
      } catch (e) {
        console.warn('Could not fetch CSRF token:', e);
      }
    }
    
    const response = await axios.post('/auth/login', form.value, {
      headers: {
        'X-CSRF-TOKEN': csrfToken,
        'X-XSRF-TOKEN': csrfToken,
        'Accept': 'application/json',
        'Content-Type': 'application/json'
      },
      withCredentials: true
    });
    
    toast.success('Berhasil', 'Login berhasil');
    
    // Redirect based on user type
    const user = response.data.user;
    if (user?.is_super_admin) {
      // Super admin goes to super admin dashboard
      router.push('/super-admin');
    } else {
      // Regular users go to root (router will handle redirect)
      router.push('/');
    }
  } catch (error) {
    console.error('Login error:', error);
    if (error.response?.status === 422) {
      errors.value = error.response.data.errors || {};
      toast.error('Error', 'Email atau password salah');
    } else if (error.response?.status === 419) {
      // Try to refresh page to get new CSRF token
      toast.error('Error', 'Session expired. Silakan refresh halaman dan coba lagi.');
      setTimeout(() => {
        window.location.reload();
      }, 2000);
    } else {
      toast.error('Error', error.response?.data?.message || 'Terjadi kesalahan');
    }
  } finally {
    loading.value = false;
  }
};
</script>
