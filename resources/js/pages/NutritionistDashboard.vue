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
            <p class="text-xs text-red-600 mt-1" v-if="stats.pendingMenusUrgent > 0">
              {{ stats.pendingMenusUrgent }} urgent
            </p>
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

    <!-- Menu Aktif Section -->
    <div>
      <h2 class="text-lg font-semibold text-gray-900 mb-3">Menu Aktif</h2>
      <AndroidCard class="p-4">
        <div class="space-y-4">
          <!-- Total Menu -->
          <div class="flex items-center justify-between pb-3 border-b border-gray-200">
            <div class="flex items-center gap-3">
              <div class="w-10 h-10 bg-indigo-100 rounded-full flex items-center justify-center">
                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
              </div>
              <div>
                <p class="text-sm font-medium text-gray-900">Total Menu yang Sudah Ada</p>
                <p class="text-xs text-gray-500">Semua kategori menu</p>
              </div>
            </div>
            <p class="text-2xl font-bold text-indigo-600">{{ menuStats.total || 0 }}</p>
          </div>

          <!-- Menu Breakdown -->
          <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
            <!-- Menu Utama -->
            <div class="p-3 bg-blue-50 rounded-lg border border-blue-200">
              <div class="flex items-center justify-between mb-2">
                <p class="text-xs font-medium text-blue-900">Menu Utama</p>
                <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                  <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                  </svg>
                </div>
              </div>
              <p class="text-xl font-bold text-blue-600">{{ menuStats.main || 0 }}</p>
            </div>

            <!-- Menu Buah -->
            <div class="p-3 bg-green-50 rounded-lg border border-green-200">
              <div class="flex items-center justify-between mb-2">
                <p class="text-xs font-medium text-green-900">Menu Buah</p>
                <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                  <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                  </svg>
                </div>
              </div>
              <p class="text-xl font-bold text-green-600">{{ menuStats.fruit || 0 }}</p>
            </div>

            <!-- Menu Sayur -->
            <div class="p-3 bg-teal-50 rounded-lg border border-teal-200">
              <div class="flex items-center justify-between mb-2">
                <p class="text-xs font-medium text-teal-900">Menu Sayur</p>
                <div class="w-8 h-8 bg-teal-100 rounded-full flex items-center justify-center">
                  <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                  </svg>
                </div>
              </div>
              <p class="text-xl font-bold text-teal-600">{{ menuStats.side || 0 }}</p>
            </div>

            <!-- Minuman -->
            <div class="p-3 bg-purple-50 rounded-lg border border-purple-200">
              <div class="flex items-center justify-between mb-2">
                <p class="text-xs font-medium text-purple-900">Minuman</p>
                <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center">
                  <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                  </svg>
                </div>
              </div>
              <p class="text-xl font-bold text-purple-600">{{ menuStats.drink || 0 }}</p>
            </div>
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

        <!-- Riwayat Pengajuan -->
        <AndroidCard 
          clickable 
          class="p-4 text-center"
          @click="$router.push({ name: 'riwayat-pengajuan' })"
        >
          <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-2">
            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
            </svg>
          </div>
          <p class="text-sm font-medium text-gray-900">Riwayat Pengajuan</p>
          <p class="text-xs text-gray-500 mt-1">Lihat riwayat pengajuan</p>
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

        <!-- Menu Penerima -->
        <AndroidCard
          clickable
          class="p-4 text-center cursor-pointer"
          @click="handleMenuPenerimaClick"
        >
          <div class="w-12 h-12 bg-teal-100 rounded-full flex items-center justify-center mx-auto mb-2">
            <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 0 018 0z" />
            </svg>
          </div>
          <p class="text-sm font-medium text-gray-900">Menu Penerima</p>
          <p class="text-xs text-gray-500 mt-1">Menu harian per kategori</p>
        </AndroidCard>

        <!-- Resep Menu -->
        <AndroidCard
          clickable
          class="p-4 text-center cursor-pointer"
          @click="handleResepMenuClick"
        >
          <div class="w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-2">
            <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
            </svg>
          </div>
          <p class="text-sm font-medium text-gray-900">Resep Menu</p>
          <p class="text-xs text-gray-500 mt-1">Template resep masakan</p>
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
      <div class="flex items-center justify-between mb-3">
        <h2 class="text-lg font-semibold text-gray-900">Menu Pending Validasi</h2>
        <span class="text-sm text-gray-500">{{ pendingValidations.length }} menu</span>
      </div>
      <div class="space-y-2">
        <AndroidCard
          v-for="validation in pendingValidations"
          :key="validation.id"
          :class="[
            'p-3 border-l-4',
            validation.compliance_status === 'non_compliant' ? 'border-red-500 bg-red-50' : 'border-orange-500 bg-orange-50'
          ]"
        >
          <div class="flex items-start justify-between">
            <div class="flex-1">
              <div class="flex items-center gap-2">
                <p class="text-sm font-medium text-gray-900">{{ validation.menu_item?.name || 'Menu Item' }}</p>
                <span v-if="validation.compliance_status === 'non_compliant'" class="px-2 py-0.5 bg-red-200 text-red-800 text-xs rounded">
                  Tidak Sesuai
                </span>
              </div>
              <p class="text-xs text-gray-600 mt-1">
                Kategori: {{ validation.beneficiary_category?.name || 'Semua' }}
                <span v-if="validation.menu_item?.date" class="ml-2">
                  - {{ new Date(validation.menu_item.date).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' }) }}
                </span>
              </p>
              <div class="mt-2 flex flex-wrap gap-3 text-xs">
                <span class="text-gray-600">Kalori: <strong>{{ validation.nutrition?.total_calories || 0 }} kkal</strong></span>
                <span class="text-gray-600">Protein: <strong>{{ validation.nutrition?.total_protein || 0 }}g</strong></span>
                <span class="text-gray-600">Karbohidrat: <strong>{{ validation.nutrition?.total_carbs || 0 }}g</strong></span>
                <span class="text-gray-600">Lemak: <strong>{{ validation.nutrition?.total_fat || 0 }}g</strong></span>
              </div>
            </div>
            <button
              @click="validateMenu(validation.id)"
              class="ml-3 px-3 py-1 bg-green-600 text-white text-xs rounded hover:bg-green-700 whitespace-nowrap"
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
          <div class="flex items-start gap-3 cursor-pointer hover:bg-gray-50 rounded p-2 -m-2" @click="activity.link && handleNavigation(activity.link)">
            <div :class="['w-10 h-10 rounded-full flex items-center justify-center', activity.icon_bg || activity.iconBg]">
              <svg 
                v-if="activity.icon === 'check' || activity.type === 'validation'"
                class="w-5 h-5" 
                :class="activity.icon_color || activity.iconColor || 'text-green-600'" 
                fill="none" 
                stroke="currentColor" 
                viewBox="0 0 24 24"
              >
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              <svg 
                v-else-if="activity.icon === 'chart' || activity.type === 'analysis'"
                class="w-5 h-5" 
                :class="activity.icon_color || activity.iconColor || 'text-blue-600'" 
                fill="none" 
                stroke="currentColor" 
                viewBox="0 0 24 24"
              >
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
              </svg>
              <svg 
                v-else-if="activity.icon === 'menu' || activity.type === 'menu_item'"
                class="w-5 h-5" 
                :class="activity.icon_color || activity.iconColor || 'text-purple-600'" 
                fill="none" 
                stroke="currentColor" 
                viewBox="0 0 24 24"
              >
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
              </svg>
              <svg 
                v-else
                class="w-5 h-5" 
                :class="activity.icon_color || activity.iconColor || 'text-gray-600'" 
                fill="none" 
                stroke="currentColor" 
                viewBox="0 0 24 24"
              >
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="getIconPath(activity.icon)" />
              </svg>
            </div>
            <div class="flex-1">
              <p class="text-sm font-medium text-gray-900">{{ activity.title }}</p>
              <p class="text-xs text-gray-500 mt-1">{{ activity.description || '' }}</p>
              <p class="text-xs text-gray-400 mt-1">{{ formatTimeAgo(activity.time) }}</p>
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
  pendingMenusUrgent: 0,
  analysesToday: 0
});

const menuStats = ref({
  total: 0,
  main: 0,
  fruit: 0,
  side: 0,
  drink: 0
});

const recentActivities = ref([]);
const pendingValidations = ref([]);

const handleMenuPenerimaClick = () => {
  router.push({ name: 'penerima' }).then(() => {
    if (router.currentRoute.value.name !== 'penerima') {
      window.location.href = '/penerima';
    }
  }).catch((err) => {
    console.error('Navigation error:', err);
    window.location.href = '/penerima';
  });
};

const handleResepMenuClick = () => {
  router.push({ name: 'resep-menu' }).then(() => {
    if (router.currentRoute.value.name !== 'resep-menu') {
      window.location.href = '/resep-menu';
    }
  }).catch((err) => {
    console.error('Navigation error:', err);
    window.location.href = '/resep-menu';
  });
};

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
    // Load comprehensive statistics from new endpoint
    const [statsRes, validationsRes, activitiesRes, alertsRes, menuStatsRes] = await Promise.all([
      axios.get('/nutritionist-dashboard/statistics').catch(() => ({ data: { data: {} } })),
      axios.get('/nutritionist-dashboard/pending-validations?limit=10').catch(() => ({ data: { data: [] } })),
      axios.get('/nutritionist-dashboard/recent-activities?limit=10').catch(() => ({ data: { data: [] } })),
      axios.get('/nutritionist-dashboard/alerts').catch(() => ({ data: { data: [] } })),
      axios.get('/menu-recipes/statistics').catch(() => ({ data: { data: {} } }))
    ]);

    // Set statistics
    const statsData = statsRes.data?.data || statsRes.data || {};
    stats.value = {
      activeStandards: statsData.active_standards || 0,
      validatedMenus: statsData.validated_menus || 0,
      pendingMenus: statsData.pending_menus || 0,
      pendingMenusUrgent: statsData.pending_menus_urgent || 0,
      analysesToday: statsData.analyses_today || 0
    };

    // Set menu statistics
    const menuStatsData = menuStatsRes.data?.data || menuStatsRes.data || {};
    menuStats.value = {
      total: menuStatsData.total || 0,
      main: menuStatsData.main || 0,
      fruit: menuStatsData.fruit || 0,
      side: menuStatsData.side || 0,
      drink: menuStatsData.drink || 0
    };

    // Set pending validations
    const validationsData = validationsRes.data?.data || validationsRes.data || [];
    pendingValidations.value = Array.isArray(validationsData) ? validationsData : [];

    // Set recent activities
    const activitiesData = activitiesRes.data?.data || activitiesRes.data || [];
    recentActivities.value = Array.isArray(activitiesData) ? activitiesData : [];

    // Set alerts (for future use)
    const alertsData = alertsRes.data?.data || alertsRes.data || [];
    // alerts.value = Array.isArray(alertsData) ? alertsData : [];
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
    console.error('Error loading legacy dashboard:', error);
  }
};

const loadRecentActivities = async () => {
  try {
    // Activities are already loaded from loadDashboardData
    // This function is kept for backward compatibility
    if (recentActivities.value.length === 0) {
      const response = await axios.get('/nutritionist-dashboard/recent-activities?limit=10').catch(() => ({ data: { data: [] } }));
      const activitiesData = response.data?.data || response.data || [];
      recentActivities.value = Array.isArray(activitiesData) ? activitiesData : [];
    }
  } catch (error) {
    console.error('Error loading activities:', error);
  }
};

const validateMenu = async (analysisId) => {
  try {
    await axios.post(`/nutrition/validate/${analysisId}`, {
      notes: 'Validasi oleh ahli gizi'
    });
    
    alert('Menu berhasil divalidasi');
    await loadDashboardData();
  } catch (error) {
    console.error('Error validating menu:', error);
    alert('Gagal memvalidasi menu');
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
