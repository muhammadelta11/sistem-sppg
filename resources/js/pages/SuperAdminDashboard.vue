<template>
  <div class="p-4 space-y-4">
    <!-- Header -->
    <div class="mb-6">
      <div class="flex items-center justify-between">
        <div>
          <h2 class="text-2xl font-bold text-gray-900">Super Admin Dashboard</h2>
          <p class="text-sm text-gray-600">Platform Management & Monitoring - Kelola Mitra, SPPG, dan License</p>
        </div>
        <div class="text-right">
          <p class="text-xs text-gray-500">Last Updated</p>
          <p class="text-sm font-medium text-gray-700">{{ new Date().toLocaleString('id-ID') }}</p>
        </div>
      </div>
    </div>

    <!-- Platform Statistics -->
    <div class="mb-6">
      <h3 class="text-lg font-semibold text-gray-900 mb-3">Platform Statistics</h3>
      <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <AndroidCard class="p-4">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-xs text-gray-500 mb-1">Total SPPGs</p>
              <p class="text-2xl font-bold text-gray-900">{{ statistics.total_sppgs || 0 }}</p>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
              <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
              </svg>
            </div>
          </div>
        </AndroidCard>
        <AndroidCard class="p-4">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-xs text-gray-500 mb-1">Active SPPGs</p>
              <p class="text-2xl font-bold text-green-600">{{ statistics.active_sppgs || 0 }}</p>
            </div>
            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
              <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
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
            <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
              <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
              </svg>
            </div>
          </div>
        </AndroidCard>
        <AndroidCard class="p-4">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-xs text-gray-500 mb-1">Total Beneficiaries</p>
              <p class="text-2xl font-bold text-indigo-600">{{ statistics.total_beneficiaries || 0 }}</p>
            </div>
            <div class="w-12 h-12 bg-indigo-100 rounded-full flex items-center justify-center">
              <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
              </svg>
            </div>
          </div>
        </AndroidCard>
      </div>
    </div>

    <!-- License Status -->
    <div class="mb-6">
      <h3 class="text-lg font-semibold text-gray-900 mb-3">License Status</h3>
      <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <AndroidCard class="p-4">
          <p class="text-xs text-gray-500 mb-1">Trial</p>
          <p class="text-xl font-bold text-yellow-600">{{ statistics.trial_sppgs || 0 }}</p>
        </AndroidCard>
        <AndroidCard class="p-4">
          <p class="text-xs text-gray-500 mb-1">Suspended</p>
          <p class="text-xl font-bold text-red-600">{{ statistics.suspended_sppgs || 0 }}</p>
        </AndroidCard>
        <AndroidCard class="p-4">
          <p class="text-xs text-gray-500 mb-1">Expired</p>
          <p class="text-xl font-bold text-gray-600">{{ statistics.expired_sppgs || 0 }}</p>
        </AndroidCard>
        <AndroidCard class="p-4">
          <p class="text-xs text-gray-500 mb-1">Total Institutions</p>
          <p class="text-xl font-bold text-indigo-600">{{ statistics.total_institutions || 0 }}</p>
        </AndroidCard>
      </div>
    </div>

    <!-- Mitra Statistics -->
    <div class="mb-6">
      <h3 class="text-lg font-semibold text-gray-900 mb-3">Mitra Statistics</h3>
      <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
        <AndroidCard class="p-4">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-xs text-gray-500 mb-1">Total Mitras</p>
              <p class="text-2xl font-bold text-gray-900">{{ mitraStats.total_mitras || 0 }}</p>
            </div>
            <div class="w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center">
              <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
              </svg>
            </div>
          </div>
        </AndroidCard>
        <AndroidCard class="p-4">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-xs text-gray-500 mb-1">Active Mitras</p>
              <p class="text-2xl font-bold text-green-600">{{ mitraStats.active_mitras || 0 }}</p>
            </div>
            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
              <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
          </div>
        </AndroidCard>
        <AndroidCard class="p-4">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-xs text-gray-500 mb-1">Total SPPGs (All Mitras)</p>
              <p class="text-2xl font-bold text-blue-600">{{ mitraStats.total_sppgs || 0 }}</p>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
              <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4" />
              </svg>
            </div>
          </div>
        </AndroidCard>
      </div>
    </div>

    <!-- Quick Actions -->
    <div class="mb-6">
      <h3 class="text-lg font-semibold text-gray-900 mb-3">Quick Actions</h3>
      <div class="grid grid-cols-2 md:grid-cols-5 gap-3">
        <AndroidCard clickable class="p-4 text-center" @click="showMitraModal = true">
          <div class="w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-2">
            <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
          </div>
          <p class="text-sm font-medium text-gray-900">Tambah Mitra</p>
          <p class="text-xs text-gray-500">Buat mitra baru</p>
        </AndroidCard>
        <AndroidCard clickable class="p-4 text-center" @click="viewAllMitras">
          <div class="w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-2">
            <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
          </div>
          <p class="text-sm font-medium text-gray-900">Kelola Mitra</p>
          <p class="text-xs text-gray-500">Lihat semua mitra</p>
        </AndroidCard>
        <AndroidCard clickable class="p-4 text-center" @click="showCreateModal = true">
          <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-2">
            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
          </div>
          <p class="text-sm font-medium text-gray-900">Tambah SPPG</p>
          <p class="text-xs text-gray-500">Buat tenant baru</p>
        </AndroidCard>
        <AndroidCard clickable class="p-4 text-center" @click="viewAllSppgs">
          <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-2">
            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
          </div>
          <p class="text-sm font-medium text-gray-900">Kelola SPPG</p>
          <p class="text-xs text-gray-500">Lihat semua tenant</p>
        </AndroidCard>
        <AndroidCard clickable class="p-4 text-center" @click="viewLicenseManagement">
          <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-2">
            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
            </svg>
          </div>
          <p class="text-sm font-medium text-gray-900">License</p>
          <p class="text-xs text-gray-500">Kelola lisensi</p>
        </AndroidCard>
      </div>
    </div>

    <!-- Alerts & Warnings -->
    <div class="mb-6" v-if="alerts.length > 0">
      <h3 class="text-lg font-semibold text-gray-900 mb-3">Alerts & Warnings</h3>
      <div class="space-y-2">
        <div
          v-for="alert in alerts"
          :key="alert.id"
          :class="[
            'p-3 rounded-lg border-l-4',
            alert.severity === 'critical' ? 'bg-red-50 border-red-500' :
            alert.severity === 'high' ? 'bg-orange-50 border-orange-500' :
            alert.severity === 'medium' ? 'bg-yellow-50 border-yellow-500' :
            'bg-blue-50 border-blue-500'
          ]"
        >
          <p class="text-sm font-medium" :class="alert.severity === 'critical' ? 'text-red-900' : alert.severity === 'high' ? 'text-orange-900' : 'text-gray-900'">
            {{ alert.title }}
          </p>
          <p class="text-xs mt-1" :class="alert.severity === 'critical' ? 'text-red-700' : alert.severity === 'high' ? 'text-orange-700' : 'text-gray-600'">
            {{ alert.message }}
          </p>
        </div>
      </div>
    </div>

    <!-- Mitra Management Section -->
    <div class="mb-6">
      <div class="flex items-center justify-between mb-4">
        <h3 class="text-lg font-semibold text-gray-900">Mitra Management</h3>
        <AndroidButton @click="showMitraModal = true" variant="primary" size="sm">
          <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
          </svg>
          Tambah Mitra
        </AndroidButton>
      </div>
      
      <!-- Mitra List -->
      <div v-if="mitras.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-4">
        <AndroidCard
          v-for="mitra in mitras"
          :key="mitra.id"
          class="p-4"
        >
          <div class="flex items-start justify-between">
            <div class="flex-1">
              <div class="flex items-center space-x-2 mb-2">
                <h3 class="font-semibold text-gray-900">{{ mitra.name }}</h3>
                <span
                  class="px-2 py-1 rounded-full text-xs font-medium"
                  :class="getMitraStatusClass(mitra.status)"
                >
                  {{ mitra.status }}
                </span>
              </div>
              <p class="text-sm text-gray-500 mb-2">Code: {{ mitra.code }}</p>
              <div class="text-sm">
                <p class="text-gray-500">
                  <span class="font-medium">{{ mitra.sppgs_count || 0 }}</span> SPPG
                </p>
                <p v-if="mitra.email" class="text-gray-500 text-xs mt-1">{{ mitra.email }}</p>
              </div>
            </div>
            <div class="ml-4 flex gap-2">
              <button
                @click="viewMitra(mitra)"
                class="p-2 text-blue-600 hover:bg-blue-50 rounded"
                title="View Details"
              >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
              </button>
              <button
                @click="editMitra(mitra)"
                class="p-2 text-green-600 hover:bg-green-50 rounded"
                title="Edit"
              >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
              </button>
            </div>
          </div>
        </AndroidCard>
      </div>
      <div v-else class="text-center py-8 text-gray-500">
        Tidak ada mitra ditemukan
      </div>
    </div>

    <!-- SPPG Management Section -->
    <div class="mb-6">
      <div class="flex items-center justify-between mb-4">
        <h3 class="text-lg font-semibold text-gray-900">SPPG Management</h3>
        <AndroidButton @click="showCreateModal = true" variant="primary" size="sm">
          <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
          </svg>
          Tambah SPPG
        </AndroidButton>
      </div>
      
      <!-- Filters -->
      <div class="flex gap-2 mb-4">
        <select v-model="filters.mitra_id" @change="loadSppgs" class="px-3 py-2 border border-gray-300 rounded-lg">
          <option value="">Semua Mitra</option>
          <option v-for="mitra in allMitras" :key="mitra.id" :value="mitra.id">
            {{ mitra.name }}
          </option>
        </select>
        <select v-model="filters.license_status" @change="loadSppgs" class="px-3 py-2 border border-gray-300 rounded-lg">
          <option value="">Semua License</option>
          <option value="active">Active</option>
          <option value="trial">Trial</option>
          <option value="suspended">Suspended</option>
          <option value="expired">Expired</option>
        </select>
        <AndroidInput
          v-model="filters.search"
          placeholder="Cari SPPG..."
          @input="loadSppgs"
          class="flex-1"
        />
      </div>
    </div>

    <!-- Loading -->
    <div v-if="loading" class="text-center py-8">
      <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
    </div>

    <!-- SPPG List -->
    <div v-else class="space-y-3">
      <!-- Info -->
      <div v-if="sppgs.length === 0" class="text-center py-8 text-gray-500">
        Tidak ada SPPG ditemukan
      </div>
      <div v-else class="mb-2 text-sm text-gray-600">
        Menampilkan {{ sppgs.length }} dari {{ totalSppgs || sppgs.length }} SPPG
      </div>
      <AndroidCard
        v-for="sppg in sppgs"
        :key="sppg.id"
        class="p-4"
      >
        <div class="flex items-start justify-between">
          <div class="flex-1">
            <div class="flex items-center space-x-2 mb-2">
              <h3 class="font-semibold text-gray-900">{{ sppg.name }}</h3>
              <span
                class="px-2 py-1 rounded-full text-xs font-medium"
                :class="getLicenseStatusClass(sppg.license_status)"
              >
                {{ sppg.license_status }}
              </span>
              <span
                v-if="!sppg.is_active"
                class="px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-700"
              >
                Inactive
              </span>
            </div>
            <p class="text-sm text-gray-500 mb-2">Code: {{ sppg.code }}</p>
            <p v-if="sppg.mitra" class="text-sm text-gray-500 mb-2">
              Mitra: <span class="font-medium text-orange-600">{{ sppg.mitra.name }}</span>
            </p>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
              <div>
                <p class="text-xs text-gray-500">Users</p>
                <p class="font-medium">{{ sppg.users_count || 0 }} / {{ sppg.max_users }}</p>
              </div>
              <div>
                <p class="text-xs text-gray-500">Institutions</p>
                <p class="font-medium">{{ sppg.institutions_count || 0 }} / {{ sppg.max_institutions }}</p>
              </div>
              <div>
                <p class="text-xs text-gray-500">Suppliers</p>
                <p class="font-medium">{{ sppg.suppliers_count || 0 }}</p>
              </div>
              <div>
                <p class="text-xs text-gray-500">Raw Materials</p>
                <p class="font-medium">{{ sppg.raw_materials_count || 0 }}</p>
              </div>
            </div>
            <div v-if="sppg.license_end_date" class="mt-2">
              <p class="text-xs text-gray-500">
                License: {{ formatDate(sppg.license_start_date) }} - {{ formatDate(sppg.license_end_date) }}
              </p>
            </div>
          </div>
          <div class="ml-4 flex gap-2">
            <button
              @click="viewSppg(sppg)"
              class="p-2 text-blue-600 hover:bg-blue-50 rounded"
              title="View Details"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
              </svg>
            </button>
            <button
              @click="editSppg(sppg)"
              class="p-2 text-green-600 hover:bg-green-50 rounded"
              title="Edit"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
              </svg>
            </button>
            <button
              v-if="sppg.license_status === 'suspended'"
              @click="activateSppg(sppg.id)"
              class="p-2 text-green-600 hover:bg-green-50 rounded"
              title="Activate"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </button>
            <button
              v-else
              @click="suspendSppg(sppg.id)"
              class="p-2 text-red-600 hover:bg-red-50 rounded"
              title="Suspend"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
              </svg>
            </button>
          </div>
        </div>
      </AndroidCard>
    </div>

    <!-- Create/Edit Modal -->
    <AndroidModal v-model="showCreateModal" :title="editingSppg ? 'Edit SPPG' : 'Tambah SPPG'" @close="resetForm">
      <form @submit.prevent="saveSppg" class="space-y-4">
        <AndroidInput
          v-model="form.name"
          label="Nama SPPG"
          required
          placeholder="SPPG Jakarta Selatan"
        />
        <AndroidInput
          v-model="form.code"
          label="Kode SPPG"
          required
          placeholder="SPPG-JAKSEL"
        />
        <AndroidInput
          v-model="form.subdomain"
          label="Subdomain (Opsional)"
          placeholder="jaksel"
        />
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Mitra</label>
          <select v-model="form.mitra_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
            <option value="">Pilih Mitra (Opsional)</option>
            <option v-for="mitra in allMitras" :key="mitra.id" :value="mitra.id">
              {{ mitra.name }} ({{ mitra.code }})
            </option>
          </select>
        </div>
        <div class="grid grid-cols-2 gap-2">
          <AndroidInput
            v-model="form.email"
            label="Email"
            type="email"
          />
          <AndroidInput
            v-model="form.phone"
            label="Telepon"
          />
        </div>
        <AndroidInput
          v-model="form.address"
          label="Alamat"
          type="textarea"
        />
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">License Status</label>
          <select v-model="form.license_status" required class="w-full px-3 py-2 border border-gray-300 rounded-lg">
            <option value="trial">Trial</option>
            <option value="active">Active</option>
            <option value="suspended">Suspended</option>
            <option value="expired">Expired</option>
          </select>
        </div>
        <div class="grid grid-cols-2 gap-2">
          <AndroidInput
            v-model="form.license_start_date"
            label="Tanggal Mulai License"
            type="date"
          />
          <AndroidInput
            v-model="form.license_end_date"
            label="Tanggal Akhir License"
            type="date"
          />
        </div>
        <div class="grid grid-cols-2 gap-2">
          <AndroidInput
            v-model="form.max_users"
            label="Max Users"
            type="number"
            min="1"
          />
          <AndroidInput
            v-model="form.max_institutions"
            label="Max Institutions"
            type="number"
            min="1"
          />
        </div>
        <div class="flex gap-2 pt-4">
          <AndroidButton type="button" variant="outline" @click="showCreateModal = false" class="flex-1">
            Batal
          </AndroidButton>
          <AndroidButton type="submit" variant="primary" :loading="saving" class="flex-1">
            Simpan
          </AndroidButton>
        </div>
      </form>
    </AndroidModal>

    <!-- Mitra Create/Edit Modal -->
    <AndroidModal v-model="showMitraModal" :title="editingMitra ? 'Edit Mitra' : 'Tambah Mitra'" @close="resetMitraForm">
      <form @submit.prevent="saveMitra" class="space-y-4">
        <AndroidInput
          v-model="mitraForm.name"
          label="Nama Mitra"
          required
          placeholder="Mitra ABC"
        />
        <AndroidInput
          v-model="mitraForm.code"
          label="Kode Mitra"
          required
          placeholder="MITRA-ABC"
        />
        <div class="grid grid-cols-2 gap-2">
          <AndroidInput
            v-model="mitraForm.email"
            label="Email"
            type="email"
          />
          <AndroidInput
            v-model="mitraForm.phone"
            label="Telepon"
          />
        </div>
        <AndroidInput
          v-model="mitraForm.address"
          label="Alamat"
          type="textarea"
        />
        <AndroidInput
          v-model="mitraForm.notes"
          label="Catatan"
          type="textarea"
        />
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
          <select v-model="mitraForm.status" required class="w-full px-3 py-2 border border-gray-300 rounded-lg">
            <option value="active">Active</option>
            <option value="suspended">Suspended</option>
            <option value="inactive">Inactive</option>
          </select>
        </div>
        
        <!-- Create Mitra User Section -->
        <div class="border-t pt-4 mt-4">
          <div class="flex items-center mb-3">
            <input
              type="checkbox"
              v-model="mitraForm.create_user"
              id="create_mitra_user"
              class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
            />
            <label for="create_mitra_user" class="ml-2 text-sm font-medium text-gray-700">
              Buat User Mitra untuk Login
            </label>
          </div>
          
          <div v-if="mitraForm.create_user" class="space-y-3 mt-3 p-3 bg-gray-50 rounded-lg">
            <AndroidInput
              v-model="mitraForm.user_name"
              label="Nama User Mitra"
              required
              placeholder="Mitra Admin"
            />
            <AndroidInput
              v-model="mitraForm.user_email"
              label="Email User Mitra"
              type="email"
              required
              placeholder="mitra-admin@example.com"
            />
            <AndroidInput
              v-model="mitraForm.user_password"
              label="Password"
              type="password"
              required
              placeholder="Minimal 8 karakter"
            />
            <p class="text-xs text-gray-500">
              User ini akan bisa login dan mengakses Mitra Dashboard untuk melihat semua SPPG milik mitra ini (read-only).
            </p>
          </div>
        </div>
        
        <div class="flex gap-2 pt-4">
          <AndroidButton type="button" variant="outline" @click="showMitraModal = false" class="flex-1">
            Batal
          </AndroidButton>
          <AndroidButton type="submit" variant="primary" :loading="savingMitra" class="flex-1">
            Simpan
          </AndroidButton>
        </div>
      </form>
    </AndroidModal>

    <!-- Mitra Detail Modal -->
    <AndroidModal v-model="showMitraDetailModal" :title="selectedMitra?.name || 'Detail Mitra'" @close="showMitraDetailModal = false">
      <div v-if="selectedMitra" class="space-y-4">
        <div class="grid grid-cols-2 gap-4">
          <div>
            <p class="text-xs text-gray-500">Code</p>
            <p class="text-sm font-medium">{{ selectedMitra.code }}</p>
          </div>
          <div>
            <p class="text-xs text-gray-500">Status</p>
            <span
              class="px-2 py-1 rounded-full text-xs font-medium inline-block"
              :class="getMitraStatusClass(selectedMitra.status)"
            >
              {{ selectedMitra.status }}
            </span>
          </div>
          <div v-if="selectedMitra.email">
            <p class="text-xs text-gray-500">Email</p>
            <p class="text-sm font-medium">{{ selectedMitra.email }}</p>
          </div>
          <div v-if="selectedMitra.phone">
            <p class="text-xs text-gray-500">Phone</p>
            <p class="text-sm font-medium">{{ selectedMitra.phone }}</p>
          </div>
        </div>
        <div v-if="selectedMitra.users && selectedMitra.users.length > 0">
          <h4 class="text-sm font-semibold text-gray-900 mb-2">Mitra Users ({{ selectedMitra.users.length }})</h4>
          <div class="space-y-2">
            <div
              v-for="user in selectedMitra.users"
              :key="user.id"
              class="p-2 border border-gray-200 rounded-lg"
            >
              <p class="font-medium text-sm">{{ user.name }}</p>
              <p class="text-xs text-gray-500">{{ user.email }}</p>
            </div>
          </div>
        </div>
        <div v-if="selectedMitra.sppgs && selectedMitra.sppgs.length > 0" class="mt-4">
          <h4 class="text-sm font-semibold text-gray-900 mb-2">SPPGs ({{ selectedMitra.sppgs.length }})</h4>
          <div class="space-y-2">
            <div
              v-for="sppg in selectedMitra.sppgs"
              :key="sppg.id"
              class="p-2 border border-gray-200 rounded-lg"
            >
              <p class="font-medium text-sm">{{ sppg.name }}</p>
              <p class="text-xs text-gray-500">{{ sppg.code }}</p>
            </div>
          </div>
        </div>
      </div>
    </AndroidModal>

    <!-- Detail Modal -->
    <AndroidModal v-model="showDetailModal" :title="selectedSppg?.name || 'Detail SPPG'" @close="closeDetailModal">
      <div v-if="selectedSppg" class="space-y-4">
        <div class="grid grid-cols-2 gap-4">
          <div>
            <p class="text-xs text-gray-500">Code</p>
            <p class="text-sm font-medium">{{ selectedSppg.code }}</p>
          </div>
          <div>
            <p class="text-xs text-gray-500">License Status</p>
            <span
              class="px-2 py-1 rounded-full text-xs font-medium inline-block"
              :class="getLicenseStatusClass(selectedSppg.license_status)"
            >
              {{ selectedSppg.license_status }}
            </span>
          </div>
          <div>
            <p class="text-xs text-gray-500">Users</p>
            <p class="text-sm font-medium">{{ selectedSppg.statistics?.users_count || 0 }} / {{ selectedSppg.max_users }}</p>
          </div>
          <div>
            <p class="text-xs text-gray-500">Institutions</p>
            <p class="text-sm font-medium">{{ selectedSppg.statistics?.institutions_count || 0 }} / {{ selectedSppg.max_institutions }}</p>
          </div>
        </div>
        <div v-if="selectedSppg.statistics">
          <h4 class="text-sm font-semibold text-gray-900 mb-2">Statistics</h4>
          <div class="grid grid-cols-2 gap-2 text-sm">
            <div>
              <p class="text-gray-500">Suppliers</p>
              <p class="font-medium">{{ selectedSppg.statistics.suppliers_count || 0 }}</p>
            </div>
            <div>
              <p class="text-gray-500">Raw Materials</p>
              <p class="font-medium">{{ selectedSppg.statistics.raw_materials_count || 0 }}</p>
            </div>
            <div>
              <p class="text-gray-500">Menus</p>
              <p class="font-medium">{{ selectedSppg.statistics.menus_count || 0 }}</p>
            </div>
            <div>
              <p class="text-gray-500">Purchases</p>
              <p class="font-medium">{{ selectedSppg.statistics.purchases_count || 0 }}</p>
            </div>
            <div>
              <p class="text-gray-500">Invoices</p>
              <p class="font-medium">{{ selectedSppg.statistics.invoices_count || 0 }}</p>
            </div>
            <div>
              <p class="text-gray-500">Beneficiaries</p>
              <p class="font-medium">{{ selectedSppg.statistics.total_beneficiaries || 0 }}</p>
            </div>
          </div>
        </div>
      </div>
    </AndroidModal>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import AndroidCard from '../components/AndroidCard.vue';
import AndroidButton from '../components/AndroidButton.vue';
import AndroidInput from '../components/AndroidInput.vue';
import AndroidModal from '../components/AndroidModal.vue';
import { useToastStore } from '../stores/toast';

const toast = useToastStore();

const sppgs = ref([]);
const totalSppgs = ref(0);
const statistics = ref({});
const mitraStats = ref({});
const mitras = ref([]);
const allMitras = ref([]);
const loading = ref(false);
const saving = ref(false);
const savingMitra = ref(false);
const showCreateModal = ref(false);
const showMitraModal = ref(false);
const showDetailModal = ref(false);
const showMitraDetailModal = ref(false);
const selectedSppg = ref(null);
const selectedMitra = ref(null);
const editingSppg = ref(null);
const editingMitra = ref(null);
const alerts = ref([]);

const filters = ref({
  mitra_id: '',
  license_status: '',
  search: ''
});

const form = ref({
  mitra_id: null,
  name: '',
  code: '',
  subdomain: '',
  email: '',
  phone: '',
  address: '',
  license_status: 'trial',
  license_start_date: new Date().toISOString().split('T')[0],
  license_end_date: '',
  max_users: 10,
  max_institutions: 5,
  timezone: 'Asia/Jakarta',
  currency: 'IDR',
});

const mitraForm = ref({
  name: '',
  code: '',
  address: '',
  phone: '',
  email: '',
  notes: '',
  status: 'active',
  create_user: false,
  user_name: '',
  user_email: '',
  user_password: '',
});

const loadStatistics = async () => {
  try {
    const response = await axios.get('/super-admin/sppgs/statistics');
    statistics.value = response.data.data || response.data || {};
    loadAlerts();
  } catch (error) {
    console.error('Error loading statistics:', error);
  }
};

const loadMitras = async () => {
  try {
    const response = await axios.get('/super-admin/mitras', { params: { per_page: 6 } });
    const data = response.data.data || response.data;
    if (data.data) {
      mitras.value = data.data;
    } else if (Array.isArray(data)) {
      mitras.value = data;
    }
    
    // Calculate mitra stats
    mitraStats.value = {
      total_mitras: mitras.value.length,
      active_mitras: mitras.value.filter(m => m.status === 'active').length,
      total_sppgs: mitras.value.reduce((sum, m) => sum + (m.sppgs_count || 0), 0),
    };
  } catch (error) {
    console.error('Error loading mitras:', error);
  }
};

const loadAllMitras = async () => {
  try {
    const response = await axios.get('/super-admin/mitras/all');
    allMitras.value = response.data.data || response.data || [];
  } catch (error) {
    console.error('Error loading all mitras:', error);
  }
};

const loadAlerts = () => {
  const alertsList = [];
  
  // Check expiring licenses (within 30 days)
  if (statistics.value.expired_sppgs > 0) {
    alertsList.push({
      id: 'expired-licenses',
      title: `${statistics.value.expired_sppgs} SPPG dengan License Expired`,
      message: 'Perlu segera diperpanjang atau di-suspend',
      severity: 'critical'
    });
  }
  
  // Check suspended SPPGs
  if (statistics.value.suspended_sppgs > 0) {
    alertsList.push({
      id: 'suspended-sppgs',
      title: `${statistics.value.suspended_sppgs} SPPG Suspended`,
      message: 'SPPG yang di-suspend perlu ditindaklanjuti',
      severity: 'high'
    });
  }
  
  // Check trial SPPGs (might need conversion)
  if (statistics.value.trial_sppgs > 0) {
    alertsList.push({
      id: 'trial-sppgs',
      title: `${statistics.value.trial_sppgs} SPPG dalam Status Trial`,
      message: 'Perlu konversi ke license aktif',
      severity: 'medium'
    });
  }
  
  alerts.value = alertsList;
};

const viewAllSppgs = () => {
  // Scroll to SPPG list or focus on it
  const sppgList = document.querySelector('.space-y-3');
  if (sppgList) {
    sppgList.scrollIntoView({ behavior: 'smooth' });
  }
};

const viewAllMitras = () => {
  // Scroll to mitra list or focus on it
  const mitraList = document.querySelector('.grid.grid-cols-1.md\\:grid-cols-2');
  if (mitraList) {
    mitraList.scrollIntoView({ behavior: 'smooth' });
  }
};

const viewLicenseManagement = () => {
  // Filter by license status
  filters.value.license_status = '';
  loadSppgs();
  viewAllSppgs();
};

const viewPlatformReports = () => {
  // Navigate to reports or show modal
  console.log('View platform reports');
};

const loadSppgs = async () => {
  loading.value = true;
  try {
    const params = {
      per_page: 'all' // Get all SPPGs without pagination limit
    };
    if (filters.value.mitra_id) params.mitra_id = filters.value.mitra_id;
    if (filters.value.license_status) params.license_status = filters.value.license_status;
    if (filters.value.search) params.search = filters.value.search;
    
    const response = await axios.get('/super-admin/sppgs', { params });
    
    // Handle pagination response from Laravel
    // Laravel pagination returns: { data: [...], current_page: 1, per_page: 20, total: 3, ... }
    // Our successResponse wraps it: { success: true, data: [...], current_page: 1, total: 3, ... }
    
    // Check if response has successResponse structure
    if (response.data.success !== undefined) {
      // successResponse structure: { success: true, data: [...], message: "...", total: 3, ... }
      if (Array.isArray(response.data.data)) {
        sppgs.value = response.data.data;
        totalSppgs.value = response.data.total || response.data.data.length;
      } else if (response.data.data && Array.isArray(response.data.data.data)) {
        // Nested pagination: { success: true, data: { data: [...], total: 3, ... } }
        sppgs.value = response.data.data.data;
        totalSppgs.value = response.data.data.total || response.data.data.data.length;
      } else {
        sppgs.value = [];
        totalSppgs.value = 0;
      }
    } else if (Array.isArray(response.data.data)) {
      // Direct array response
      sppgs.value = response.data.data;
      totalSppgs.value = response.data.total || response.data.data.length;
    } else if (response.data.data?.data && Array.isArray(response.data.data.data)) {
      // Pagination object: { data: { data: [...], total: 3, ... } }
      sppgs.value = response.data.data.data;
      totalSppgs.value = response.data.data.total || response.data.data.data.length;
    } else {
      sppgs.value = [];
      totalSppgs.value = 0;
    }
    
    console.log('Loaded SPPGs:', sppgs.value.length, 'Total available:', totalSppgs.value);
  } catch (error) {
    console.error('Error loading SPPGs:', error);
    toast.error('Error', 'Gagal memuat data SPPG');
  } finally {
    loading.value = false;
  }
};

const saveSppg = async () => {
  saving.value = true;
  try {
    if (editingSppg.value && editingSppg.value.id) {
      await axios.put(`/super-admin/sppgs/${editingSppg.value.id}`, form.value);
      toast.success('Berhasil', 'SPPG berhasil diupdate');
    } else {
      await axios.post('/super-admin/sppgs', form.value);
      toast.success('Berhasil', 'SPPG berhasil ditambahkan');
    }
    showCreateModal.value = false;
    resetForm();
    loadSppgs();
    loadStatistics();
  } catch (error) {
    console.error('Error saving SPPG:', error);
    toast.error('Error', error.response?.data?.message || 'Gagal menyimpan SPPG');
  } finally {
    saving.value = false;
  }
};

const editSppg = (sppg) => {
  editingSppg.value = { ...sppg };
  form.value = {
    mitra_id: sppg.mitra_id || null,
    name: sppg.name || '',
    code: sppg.code || '',
    subdomain: sppg.subdomain || '',
    email: sppg.email || '',
    phone: sppg.phone || '',
    address: sppg.address || '',
    license_status: sppg.license_status || 'trial',
    license_start_date: sppg.license_start_date ? sppg.license_start_date.split('T')[0] : new Date().toISOString().split('T')[0],
    license_end_date: sppg.license_end_date ? sppg.license_end_date.split('T')[0] : '',
    max_users: sppg.max_users || 10,
    max_institutions: sppg.max_institutions || 5,
    timezone: sppg.timezone || 'Asia/Jakarta',
    currency: sppg.currency || 'IDR',
  };
  showCreateModal.value = true;
};

const viewSppg = async (sppg) => {
  try {
    const response = await axios.get(`/super-admin/sppgs/${sppg.id}`);
    selectedSppg.value = response.data.data || response.data;
    showDetailModal.value = true;
  } catch (error) {
    console.error('Error loading SPPG detail:', error);
    toast.error('Error', 'Gagal memuat detail SPPG');
  }
};

const activateSppg = async (id) => {
  try {
    await axios.post(`/super-admin/sppgs/${id}/activate`);
    toast.success('Berhasil', 'SPPG berhasil diaktifkan');
    loadSppgs();
    loadStatistics();
  } catch (error) {
    toast.error('Error', 'Gagal mengaktifkan SPPG');
  }
};

const suspendSppg = async (id) => {
  if (!confirm('Yakin ingin suspend SPPG ini?')) return;
  
  try {
    await axios.post(`/super-admin/sppgs/${id}/suspend`);
    toast.success('Berhasil', 'SPPG berhasil di-suspend');
    loadSppgs();
    loadStatistics();
  } catch (error) {
    toast.error('Error', 'Gagal suspend SPPG');
  }
};

const resetForm = () => {
  form.value = {
    mitra_id: null,
    name: '',
    code: '',
    subdomain: '',
    email: '',
    phone: '',
    address: '',
    license_status: 'trial',
    license_start_date: new Date().toISOString().split('T')[0],
    license_end_date: '',
    max_users: 10,
    max_institutions: 5,
    timezone: 'Asia/Jakarta',
    currency: 'IDR',
  };
  editingSppg.value = null;
};

const saveMitra = async () => {
  savingMitra.value = true;
  try {
    if (editingMitra.value && editingMitra.value.id) {
      await axios.put(`/super-admin/mitras/${editingMitra.value.id}`, mitraForm.value);
      toast.success('Berhasil', 'Mitra berhasil diupdate');
    } else {
      await axios.post('/super-admin/mitras', mitraForm.value);
      toast.success('Berhasil', 'Mitra berhasil ditambahkan');
    }
    showMitraModal.value = false;
    resetMitraForm();
    loadMitras();
    loadAllMitras();
  } catch (error) {
    console.error('Error saving mitra:', error);
    toast.error('Error', error.response?.data?.message || 'Gagal menyimpan mitra');
  } finally {
    savingMitra.value = false;
  }
};

const editMitra = (mitra) => {
  editingMitra.value = { ...mitra };
  mitraForm.value = {
    name: mitra.name || '',
    code: mitra.code || '',
    address: mitra.address || '',
    phone: mitra.phone || '',
    email: mitra.email || '',
    notes: mitra.notes || '',
    status: mitra.status || 'active',
    create_user: false, // Don't show create user when editing
    user_name: '',
    user_email: '',
    user_password: '',
  };
  showMitraModal.value = true;
};

const viewMitra = async (mitra) => {
  try {
    const response = await axios.get(`/super-admin/mitras/${mitra.id}`);
    selectedMitra.value = response.data.data || response.data;
    showMitraDetailModal.value = true;
  } catch (error) {
    console.error('Error loading mitra detail:', error);
    toast.error('Error', 'Gagal memuat detail mitra');
  }
};

const resetMitraForm = () => {
  mitraForm.value = {
    name: '',
    code: '',
    address: '',
    phone: '',
    email: '',
    notes: '',
    status: 'active',
    create_user: false,
    user_name: '',
    user_email: '',
    user_password: '',
  };
  editingMitra.value = null;
};

const getMitraStatusClass = (status) => {
  const classes = {
    'active': 'bg-green-100 text-green-700',
    'suspended': 'bg-red-100 text-red-700',
    'inactive': 'bg-gray-100 text-gray-700',
  };
  return classes[status] || 'bg-gray-100 text-gray-700';
};

const closeDetailModal = () => {
  showDetailModal.value = false;
  selectedSppg.value = null;
};

const getLicenseStatusClass = (status) => {
  const classes = {
    'active': 'bg-green-100 text-green-700',
    'trial': 'bg-yellow-100 text-yellow-700',
    'suspended': 'bg-red-100 text-red-700',
    'expired': 'bg-gray-100 text-gray-700',
  };
  return classes[status] || 'bg-gray-100 text-gray-700';
};

const formatDate = (date) => {
  if (!date) return '-';
  try {
    return new Date(date).toLocaleDateString('id-ID', {
      day: 'numeric',
      month: 'long',
      year: 'numeric'
    });
  } catch (e) {
    return date;
  }
};

onMounted(() => {
  loadStatistics();
  loadMitras();
  loadAllMitras();
  loadSppgs();
});
</script>
