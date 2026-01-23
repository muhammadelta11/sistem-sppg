<template>
  <div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 flex items-center justify-center p-4">
    <div class="w-full max-w-md">
      <!-- Logo/Header -->
      <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">SPPG MBG</h1>
        <p class="text-gray-600">Sistem Pengelolaan Pangan Gizi</p>
      </div>

      <!-- Login Card -->
      <div class="bg-white rounded-2xl shadow-xl p-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-6 text-center">Masuk</h2>
        
        <form @submit.prevent="handleLogin" class="space-y-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
            <AndroidInput
              v-model="form.email"
              type="email"
              placeholder="masukkan email"
              required
              autocomplete="email"
            />
            <span v-if="errors.email" class="text-red-500 text-xs mt-1">{{ errors.email }}</span>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
            <AndroidInput
              v-model="form.password"
              type="password"
              placeholder="masukkan password"
              required
              autocomplete="current-password"
            />
            <span v-if="errors.password" class="text-red-500 text-xs mt-1">{{ errors.password }}</span>
          </div>

          <div class="flex items-center justify-between">
            <label class="flex items-center">
              <input
                type="checkbox"
                v-model="form.remember"
                class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
              />
              <span class="ml-2 text-sm text-gray-600">Ingat saya</span>
            </label>
          </div>

          <AndroidButton
            type="submit"
            variant="primary"
            :loading="loading"
            class="w-full"
          >
            Masuk
          </AndroidButton>
        </form>

        <!-- Demo Accounts Section -->
        <div class="mt-8 pt-6 border-t border-gray-200">
          <h3 class="text-sm font-semibold text-gray-700 mb-4 text-center">Akun Demo</h3>
          <div class="space-y-2 max-h-96 overflow-y-auto">
            <div
              v-for="(demo, index) in demoUsers"
              :key="index"
              @click="fillDemo(demo)"
              class="p-3 rounded-lg border border-gray-200 hover:border-blue-300 hover:bg-blue-50 cursor-pointer transition-all"
            >
              <div class="flex items-center justify-between">
                <div class="flex-1">
                  <div class="flex items-center space-x-2 mb-1">
                    <span class="text-sm font-medium text-gray-900">{{ demo.name }}</span>
                    <span
                      class="px-2 py-0.5 rounded-full text-xs font-medium"
                      :class="demo.badgeClass"
                    >
                      {{ demo.role }}
                    </span>
                  </div>
                  <p class="text-xs text-gray-500 mb-1">{{ demo.description }}</p>
                  <p class="text-xs text-gray-400 font-mono">{{ demo.email }}</p>
                </div>
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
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
  // Super Admin
  {
    name: 'Administrator Sistem',
    email: 'admin-sistem@sppg.test',
    password: 'password',
    role: 'Super Admin',
    description: 'Full control platform - Mengelola Mitra & SPPG',
    badgeClass: 'bg-purple-100 text-purple-700'
  },
  {
    name: 'Super Admin 1',
    email: 'super-admin1@sppg.test',
    password: 'password',
    role: 'Super Admin',
    description: 'Full control platform - Mengelola Mitra & SPPG',
    badgeClass: 'bg-purple-100 text-purple-700'
  },
  // Mitra (Platform Level)
  {
    name: 'Mitra Admin 1',
    email: 'mitra1@sppg.test',
    password: 'password',
    role: 'Mitra',
    description: 'Platform Level - Monitoring semua SPPG milik mitra (read-only)',
    badgeClass: 'bg-orange-100 text-orange-700'
  },
  {
    name: 'Mitra Admin 2',
    email: 'mitra2@sppg.test',
    password: 'password',
    role: 'Mitra',
    description: 'Platform Level - Monitoring semua SPPG milik mitra (read-only)',
    badgeClass: 'bg-orange-100 text-orange-700'
  },
  // Admin SPPG
  {
    name: 'Admin SPPG 1',
    email: 'admin-sppg1@sppg.test',
    password: 'password',
    role: 'Admin SPPG',
    description: 'Master Controller - Mengelola seluruh sistem SPPG, master data, dan konfigurasi',
    badgeClass: 'bg-red-100 text-red-700'
  },
  {
    name: 'Admin SPPG 2',
    email: 'admin-sppg2@sppg.test',
    password: 'password',
    role: 'Admin SPPG',
    description: 'Master Controller - Mengelola seluruh sistem SPPG, master data, dan konfigurasi',
    badgeClass: 'bg-red-100 text-red-700'
  },
  {
    name: 'Admin SPPG 3',
    email: 'admin-sppg3@sppg.test',
    password: 'password',
    role: 'Admin SPPG',
    description: 'Master Controller - Mengelola seluruh sistem SPPG, master data, dan konfigurasi',
    badgeClass: 'bg-red-100 text-red-700'
  },
  // Pimpinan (Kepala)
  {
    name: 'Kepala SPPG 1',
    email: 'pimpinan1@sppg.test',
    password: 'password',
    role: 'Pimpinan',
    description: 'Kepala SPPG - Monitoring, approval transaksi besar, evaluasi & laporan',
    badgeClass: 'bg-indigo-100 text-indigo-700'
  },
  {
    name: 'Kepala SPPG 2',
    email: 'pimpinan2@sppg.test',
    password: 'password',
    role: 'Pimpinan',
    description: 'Kepala SPPG - Monitoring, approval transaksi besar, evaluasi & laporan',
    badgeClass: 'bg-indigo-100 text-indigo-700'
  },
  {
    name: 'Kepala SPPG 3',
    email: 'pimpinan3@sppg.test',
    password: 'password',
    role: 'Pimpinan',
    description: 'Kepala SPPG - Monitoring, approval transaksi besar, evaluasi & laporan',
    badgeClass: 'bg-indigo-100 text-indigo-700'
  },
  // Ahli Gizi
  {
    name: 'Ahli Gizi 1',
    email: 'ahli-gizi1@sppg.test',
    password: 'password',
    role: 'Ahli Gizi',
    description: 'Menentukan standar gizi & validasi menu',
    badgeClass: 'bg-green-100 text-green-700'
  },
  {
    name: 'Ahli Gizi 2',
    email: 'ahli-gizi2@sppg.test',
    password: 'password',
    role: 'Ahli Gizi',
    description: 'Menentukan standar gizi & validasi menu',
    badgeClass: 'bg-green-100 text-green-700'
  },
  {
    name: 'Ahli Gizi 3',
    email: 'ahli-gizi3@sppg.test',
    password: 'password',
    role: 'Ahli Gizi',
    description: 'Menentukan standar gizi & validasi menu',
    badgeClass: 'bg-green-100 text-green-700'
  },
  // Operator Dapur
  {
    name: 'Operator Dapur 1',
    email: 'petugas-dapur1@sppg.test',
    password: 'password',
    role: 'Petugas Dapur',
    description: 'Operator Dapur - Input stok, pemakaian bahan, penerimaan barang',
    badgeClass: 'bg-yellow-100 text-yellow-700'
  },
  {
    name: 'Operator Dapur 2',
    email: 'petugas-dapur2@sppg.test',
    password: 'password',
    role: 'Petugas Dapur',
    description: 'Operator Dapur - Input stok, pemakaian bahan, penerimaan barang',
    badgeClass: 'bg-yellow-100 text-yellow-700'
  },
  {
    name: 'Operator Dapur 3',
    email: 'petugas-dapur3@sppg.test',
    password: 'password',
    role: 'Petugas Dapur',
    description: 'Operator Dapur - Input stok, pemakaian bahan, penerimaan barang',
    badgeClass: 'bg-yellow-100 text-yellow-700'
  },
  {
    name: 'Operator Dapur 4',
    email: 'petugas-dapur4@sppg.test',
    password: 'password',
    role: 'Petugas Dapur',
    description: 'Operator Dapur - Input stok, pemakaian bahan, penerimaan barang',
    badgeClass: 'bg-yellow-100 text-yellow-700'
  },
  {
    name: 'Operator Dapur 5',
    email: 'petugas-dapur5@sppg.test',
    password: 'password',
    role: 'Petugas Dapur',
    description: 'Operator Dapur - Input stok, pemakaian bahan, penerimaan barang',
    badgeClass: 'bg-yellow-100 text-yellow-700'
  },
  // Admin Keuangan
  {
    name: 'Admin Keuangan 1',
    email: 'keuangan1@sppg.test',
    password: 'password',
    role: 'Keuangan',
    description: 'Admin Keuangan - Verifikasi invoice, pembayaran, laporan keuangan',
    badgeClass: 'bg-blue-100 text-blue-700'
  },
  {
    name: 'Admin Keuangan 2',
    email: 'keuangan2@sppg.test',
    password: 'password',
    role: 'Keuangan',
    description: 'Admin Keuangan - Verifikasi invoice, pembayaran, laporan keuangan',
    badgeClass: 'bg-blue-100 text-blue-700'
  },
  {
    name: 'Admin Keuangan 3',
    email: 'keuangan3@sppg.test',
    password: 'password',
    role: 'Keuangan',
    description: 'Admin Keuangan - Verifikasi invoice, pembayaran, laporan keuangan',
    badgeClass: 'bg-blue-100 text-blue-700'
  },
  // Supplier (Vendor Bahan Baku)
  {
    name: 'Supplier Ayam',
    email: 'supplier1@sppg.test',
    password: 'password',
    role: 'Supplier',
    description: 'Vendor/Supplier bahan baku - Mengirim invoice & data pengiriman',
    badgeClass: 'bg-pink-100 text-pink-700'
  },
  {
    name: 'Supplier Sayur',
    email: 'supplier2@sppg.test',
    password: 'password',
    role: 'Supplier',
    description: 'Vendor/Supplier bahan baku - Mengirim invoice & data pengiriman',
    badgeClass: 'bg-pink-100 text-pink-700'
  },
  {
    name: 'Supplier Bumbu',
    email: 'supplier3@sppg.test',
    password: 'password',
    role: 'Supplier',
    description: 'Vendor/Supplier bahan baku - Mengirim invoice & data pengiriman',
    badgeClass: 'bg-pink-100 text-pink-700'
  },
  // Admin (Legacy)
  {
    name: 'Administrator',
    email: 'admin@sppg.test',
    password: 'password',
    role: 'Admin',
    description: 'Admin Legacy (maps to Admin SPPG)',
    badgeClass: 'bg-gray-100 text-gray-700'
  },
  {
    name: 'Admin 2',
    email: 'admin2@sppg.test',
    password: 'password',
    role: 'Admin',
    description: 'Admin Legacy (maps to Admin SPPG)',
    badgeClass: 'bg-gray-100 text-gray-700'
  },
  // SPPI (Legacy)
  {
    name: 'Staf SPPI',
    email: 'sppi@sppg.test',
    password: 'password',
    role: 'SPPI',
    description: 'Staf SPPI (Legacy)',
    badgeClass: 'bg-cyan-100 text-cyan-700'
  },
  {
    name: 'Staf SPPI 2',
    email: 'sppi2@sppg.test',
    password: 'password',
    role: 'SPPI',
    description: 'Staf SPPI (Legacy)',
    badgeClass: 'bg-cyan-100 text-cyan-700'
  },
  // Mitra (Legacy)
  {
    name: 'Mitra SPPG',
    email: 'mitra@sppg.test',
    password: 'password',
    role: 'Mitra',
    description: 'Mitra Legacy (untuk backward compatibility)',
    badgeClass: 'bg-gray-100 text-gray-700'
  },
  {
    name: 'Mitra 2',
    email: 'mitra2@sppg.test',
    password: 'password',
    role: 'Mitra',
    description: 'Mitra Legacy (untuk backward compatibility)',
    badgeClass: 'bg-gray-100 text-gray-700'
  }
]);

const fillDemo = (demo) => {
  form.value.email = demo.email;
  form.value.password = demo.password;
  // Auto submit after filling
  setTimeout(() => {
    handleLogin();
  }, 300);
};

const handleLogin = async () => {
  errors.value = {};
  loading.value = true;

  try {
    const response = await axios.post('/auth/login', {
      email: form.value.email,
      password: form.value.password,
      remember: form.value.remember
    });

    if (response.data.user) {
      toast.success('Berhasil', 'Login berhasil!');
      // Router will handle redirect based on role
      router.push('/');
    } else {
      toast.error('Error', 'Login gagal');
    }
  } catch (error) {
    if (error.response?.status === 422) {
      errors.value = error.response.data.errors || {};
      toast.error('Error', 'Validasi gagal');
    } else {
      toast.error('Error', error.response?.data?.message || 'Login gagal');
    }
  } finally {
    loading.value = false;
  }
};
</script>
