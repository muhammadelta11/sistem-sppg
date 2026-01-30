<template>
  <div class="p-4 space-y-4">
    <!-- Header -->
    <div class="mb-6">
      <h2 class="text-2xl font-bold text-gray-900">Mitra Dashboard</h2>
      <p class="text-sm text-gray-600">Monitoring & Overview - Lihat performa semua SPPG Anda</p>
    </div>

    <!-- Mitra Info -->
    <div v-if="mitraInfo" class="mb-6">
      <AndroidCard class="p-4 bg-orange-50 border-orange-200">
        <div class="flex items-center justify-between">
          <div>
            <h3 class="text-lg font-semibold text-gray-900">{{ mitraInfo.name }}</h3>
            <p class="text-sm text-gray-600">Code: {{ mitraInfo.code }}</p>
          </div>
          <span
            class="px-3 py-1 rounded-full text-sm font-medium"
            :class="getMitraStatusClass(mitraInfo.status)"
          >
            {{ mitraInfo.status }}
          </span>
        </div>
      </AndroidCard>
    </div>

    <!-- Statistics -->
    <div class="mb-6">
      <h3 class="text-lg font-semibold text-gray-900 mb-3">Overview Statistics</h3>
      <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <AndroidCard class="p-4">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-xs text-gray-500 mb-1">Total SPPGs</p>
              <p class="text-2xl font-bold text-gray-900">{{ statistics.total_sppgs || 0 }}</p>
              <p class="text-xs text-gray-400 mt-1">{{ statistics.active_sppgs || 0 }} aktif</p>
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
              <p class="text-xs text-gray-500 mb-1">Total Beneficiaries</p>
              <p class="text-2xl font-bold text-indigo-600">{{ statistics.total_beneficiaries || 0 }}</p>
              <p class="text-xs text-gray-400 mt-1">{{ statistics.total_institutions || 0 }} instansi</p>
            </div>
            <div class="w-12 h-12 bg-indigo-100 rounded-full flex items-center justify-center">
              <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
              </svg>
            </div>
          </div>
        </AndroidCard>
        <AndroidCard class="p-4">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-xs text-gray-500 mb-1">Total Users</p>
              <p class="text-2xl font-bold text-blue-600">{{ statistics.total_users || 0 }}</p>
              <p class="text-xs text-gray-400 mt-1">Aktif di semua SPPG</p>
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
              <p class="text-xs text-gray-500 mb-1">Aktivitas (30 hari)</p>
              <p class="text-2xl font-bold text-green-600">{{ (statistics.total_purchases_30d || 0) + (statistics.total_cooking_records_30d || 0) }}</p>
              <p class="text-xs text-gray-400 mt-1">{{ statistics.total_purchases_30d || 0 }} pembelian, {{ statistics.total_cooking_records_30d || 0 }} masak</p>
            </div>
            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
              <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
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

    <!-- Financial Summary -->
    <div class="mb-6">
      <div class="flex items-center justify-between mb-3">
        <h3 class="text-lg font-semibold text-gray-900">Financial Summary</h3>
        <select v-model="financialPeriod" @change="loadFinancialSummary" class="px-3 py-1 text-sm border border-gray-300 rounded-lg">
          <option value="month">Bulan Ini</option>
          <option value="last_month">Bulan Lalu</option>
          <option value="year">Tahun Ini</option>
          <option value="all">Semua</option>
        </select>
      </div>
      <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <AndroidCard class="p-4">
          <p class="text-xs text-gray-500 mb-1">Total Revenue</p>
          <p class="text-xl font-bold text-green-600">{{ formatCurrency(financialSummary.total_revenue || 0) }}</p>
          <p class="text-xs text-gray-400 mt-1">Dari billing yang sudah dibayar</p>
        </AndroidCard>
        <AndroidCard class="p-4">
          <p class="text-xs text-gray-500 mb-1">Total Expenses</p>
          <p class="text-xl font-bold text-red-600">{{ formatCurrency(financialSummary.total_expenses || 0) }}</p>
          <p class="text-xs text-gray-400 mt-1">Invoice yang sudah dibayar</p>
        </AndroidCard>
        <AndroidCard class="p-4">
          <p class="text-xs text-gray-500 mb-1">Net Balance</p>
          <p class="text-xl font-bold" :class="(financialSummary.net_balance || 0) >= 0 ? 'text-green-600' : 'text-red-600'">
            {{ formatCurrency(financialSummary.net_balance || 0) }}
          </p>
          <p class="text-xs text-gray-400 mt-1">Revenue - Expenses</p>
        </AndroidCard>
        <AndroidCard class="p-4">
          <p class="text-xs text-gray-500 mb-1">Pending Invoices</p>
          <p class="text-xl font-bold text-yellow-600">{{ formatCurrency(financialSummary.pending_invoices || 0) }}</p>
          <p class="text-xs text-gray-400 mt-1" v-if="financialSummary.overdue_invoices > 0">
            <span class="text-red-600 font-medium">{{ formatCurrency(financialSummary.overdue_invoices || 0) }}</span> overdue
          </p>
        </AndroidCard>
      </div>
    </div>

    <!-- Tabs -->
    <div class="mb-6">
      <div class="border-b border-gray-200">
        <nav class="-mb-px flex space-x-8">
          <button
            @click="activeTab = 'overview'"
            :class="[
              'py-4 px-1 border-b-2 font-medium text-sm',
              activeTab === 'overview'
                ? 'border-blue-500 text-blue-600'
                : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'
            ]"
          >
            Overview
          </button>
          <button
            @click="activeTab = 'sppgs'"
            :class="[
              'py-4 px-1 border-b-2 font-medium text-sm',
              activeTab === 'sppgs'
                ? 'border-blue-500 text-blue-600'
                : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'
            ]"
          >
            SPPG List
          </button>
          <button
            @click="activeTab = 'users'"
            :class="[
              'py-4 px-1 border-b-2 font-medium text-sm',
              activeTab === 'users'
                ? 'border-blue-500 text-blue-600'
                : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'
            ]"
          >
            Manajemen User
          </button>
          <button
            @click="activeTab = 'manage-kebutuhan'"
            :class="[
              'py-4 px-1 border-b-2 font-medium text-sm',
              activeTab === 'manage-kebutuhan'
                ? 'border-blue-500 text-blue-600'
                : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'
            ]"
          >
            Manage Kebutuhan
          </button>
        </nav>
      </div>
    </div>

    <!-- Overview Tab -->
    <div v-if="activeTab === 'overview'" class="space-y-6">
      <!-- Activity Summary -->
      <div class="mb-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-3">Aktivitas (30 Hari Terakhir)</h3>
        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
          <AndroidCard class="p-4">
            <p class="text-xs text-gray-500 mb-1">Total Purchases</p>
            <p class="text-2xl font-bold text-blue-600">{{ statistics.total_purchases_30d || 0 }}</p>
          </AndroidCard>
          <AndroidCard class="p-4">
            <p class="text-xs text-gray-500 mb-1">Total Menus</p>
            <p class="text-2xl font-bold text-purple-600">{{ statistics.total_menus_30d || 0 }}</p>
          </AndroidCard>
          <AndroidCard class="p-4">
            <p class="text-xs text-gray-500 mb-1">Cooking Records</p>
            <p class="text-2xl font-bold text-green-600">{{ statistics.total_cooking_records_30d || 0 }}</p>
          </AndroidCard>
        </div>
      </div>
    </div>

    <!-- SPPG List Tab -->
    <div v-if="activeTab === 'sppgs'" class="space-y-6">
      <!-- SPPG Management Section (Read-Only) -->
      <div class="mb-6">
        <div class="flex items-center justify-between mb-4">
          <h3 class="text-lg font-semibold text-gray-900">SPPG List</h3>
          <p class="text-sm text-gray-500">Total: {{ totalSppgs || sppgs.length }} SPPG</p>
        </div>
        
        <!-- Filters -->
        <div class="flex gap-2 mb-4">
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
        <div v-if="sppgs.length === 0" class="text-center py-8 text-gray-500">
          Tidak ada SPPG ditemukan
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
              <div class="mt-2 flex items-center justify-between">
                <div v-if="sppg.license_end_date">
                  <p class="text-xs text-gray-500">
                    License: {{ formatDate(sppg.license_start_date) }} - {{ formatDate(sppg.license_end_date) }}
                  </p>
                </div>
                <div v-if="sppg.last_activity_at" class="text-right">
                  <p class="text-xs text-gray-500">
                    Last Activity: {{ formatDateTime(sppg.last_activity_at) }}
                  </p>
                </div>
              </div>
            </div>
            <div class="ml-4">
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
            </div>
          </div>
        </AndroidCard>
      </div>
    </div>

    <!-- Manage Kebutuhan Tab - Langsung tampil form -->
    <div v-if="activeTab === 'manage-kebutuhan'" class="space-y-6">
      <ManageKebutuhan />
    </div>

    <!-- User Management Tab -->
    <div v-if="activeTab === 'users'" class="space-y-6">
      <div class="flex items-center justify-between mb-4">
        <h3 class="text-lg font-semibold text-gray-900">Manajemen User SPPG</h3>
        <AndroidButton @click="showUserModal = true" variant="primary" size="sm">
          <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
          </svg>
          Tambah User
        </AndroidButton>
      </div>

      <!-- Filters -->
      <div class="flex gap-2 mb-4">
        <select v-model="userFilters.sppg_id" @change="loadUsers" class="px-3 py-2 border border-gray-300 rounded-lg">
          <option value="">Semua SPPG</option>
          <option v-for="sppg in availableSppgs" :key="sppg.id" :value="sppg.id">
            {{ sppg.name }}
          </option>
        </select>
        <select v-model="userFilters.role_id" @change="loadUsers" class="px-3 py-2 border border-gray-300 rounded-lg">
          <option value="">Semua Role</option>
          <option v-for="role in availableRoles" :key="role.id" :value="role.id">
            {{ role.name }}
          </option>
        </select>
        <AndroidInput
          v-model="userFilters.search"
          placeholder="Cari user..."
          @input="loadUsers"
          class="flex-1"
        />
      </div>

      <!-- Loading -->
      <div v-if="loadingUsers" class="text-center py-8">
        <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
      </div>

      <!-- Users List -->
      <div v-else class="space-y-3">
        <div class="mb-3 text-sm text-gray-600">
          Total: <span class="font-semibold">{{ users.length }}</span> user
        </div>
        <div v-if="users.length === 0" class="text-center py-8 text-gray-500">
          Tidak ada user ditemukan
        </div>
        <AndroidCard
          v-for="user in users"
          :key="user.id"
          class="p-4"
        >
          <div class="flex items-start justify-between">
            <div class="flex-1">
              <div class="flex items-center space-x-2 mb-2">
                <h3 class="font-semibold text-gray-900">{{ user.name }}</h3>
                <span
                  class="px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-700"
                >
                  {{ user.role?.name || 'No Role' }}
                </span>
              </div>
              <p class="text-sm text-gray-500 mb-1">{{ user.email }}</p>
              <p v-if="user.sppg" class="text-xs text-gray-500">SPPG: {{ user.sppg.name }}</p>
            </div>
            <div class="ml-4 flex gap-2">
              <button
                @click="editUser(user)"
                class="p-2 text-green-600 hover:bg-green-50 rounded"
                title="Edit"
              >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
              </button>
              <button
                @click="deleteUser(user)"
                class="p-2 text-red-600 hover:bg-red-50 rounded"
                title="Delete"
              >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
              </button>
            </div>
          </div>
        </AndroidCard>
      </div>
    </div>

    <!-- Detail Modal -->
    <AndroidModal 
      v-model="showDetailModal" 
      :title="selectedSppg?.name || 'Detail SPPG'" 
      @close="closeDetailModal" 
      size="lg"
      :show-footer="false"
    >
      <!-- Loading State -->
      <div v-if="loadingDetail" class="flex items-center justify-center py-12">
        <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
        <p class="ml-3 text-sm text-gray-600">Memuat detail SPPG...</p>
      </div>
      
      <!-- Detail Content -->
      <div v-else-if="selectedSppg" class="space-y-6">
        <!-- Basic Information -->
        <div>
          <h4 class="text-sm font-semibold text-gray-900 mb-3">Informasi Dasar</h4>
          <div class="grid grid-cols-2 gap-4">
            <div>
              <p class="text-xs text-gray-500 mb-1">Nama SPPG</p>
              <p class="text-sm font-medium text-gray-900">{{ selectedSppg.name }}</p>
            </div>
            <div>
              <p class="text-xs text-gray-500 mb-1">Code</p>
              <p class="text-sm font-medium text-gray-900">{{ selectedSppg.code }}</p>
            </div>
            <div>
              <p class="text-xs text-gray-500 mb-1">Subdomain</p>
              <p class="text-sm font-medium text-gray-900">{{ selectedSppg.subdomain || '-' }}</p>
            </div>
            <div>
              <p class="text-xs text-gray-500 mb-1">Status</p>
              <span
                class="px-2 py-1 rounded-full text-xs font-medium inline-block"
                :class="selectedSppg.is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700'"
              >
                {{ selectedSppg.is_active ? 'Active' : 'Inactive' }}
              </span>
            </div>
            <div>
              <p class="text-xs text-gray-500 mb-1">License Status</p>
              <span
                class="px-2 py-1 rounded-full text-xs font-medium inline-block"
                :class="getLicenseStatusClass(selectedSppg.license_status)"
              >
                {{ selectedSppg.license_status }}
              </span>
            </div>
            <div v-if="selectedSppg.email">
              <p class="text-xs text-gray-500 mb-1">Email</p>
              <p class="text-sm font-medium text-gray-900">{{ selectedSppg.email }}</p>
            </div>
            <div v-if="selectedSppg.phone">
              <p class="text-xs text-gray-500 mb-1">Telepon</p>
              <p class="text-sm font-medium text-gray-900">{{ selectedSppg.phone }}</p>
            </div>
            <div v-if="selectedSppg.last_activity_at">
              <p class="text-xs text-gray-500 mb-1">Last Activity</p>
              <p class="text-sm font-medium text-gray-900">{{ formatDateTime(selectedSppg.last_activity_at) }}</p>
            </div>
          </div>
        </div>

        <!-- License Information -->
        <div v-if="selectedSppg.license_start_date || selectedSppg.license_end_date">
          <h4 class="text-sm font-semibold text-gray-900 mb-3">Informasi License</h4>
          <div class="grid grid-cols-2 gap-4">
            <div v-if="selectedSppg.license_start_date">
              <p class="text-xs text-gray-500 mb-1">Tanggal Mulai</p>
              <p class="text-sm font-medium text-gray-900">{{ formatDate(selectedSppg.license_start_date) }}</p>
            </div>
            <div v-if="selectedSppg.license_end_date">
              <p class="text-xs text-gray-500 mb-1">Tanggal Berakhir</p>
              <p class="text-sm font-medium text-gray-900">{{ formatDate(selectedSppg.license_end_date) }}</p>
            </div>
            <div v-if="selectedSppg.statistics">
              <p class="text-xs text-gray-500 mb-1">License Status</p>
              <p class="text-sm font-medium" :class="selectedSppg.statistics.is_license_active ? 'text-green-600' : 'text-red-600'">
                {{ selectedSppg.statistics.is_license_active ? 'Aktif' : 'Tidak Aktif' }}
              </p>
            </div>
            <div v-if="selectedSppg.statistics">
              <p class="text-xs text-gray-500 mb-1">User Limit</p>
              <p class="text-sm font-medium" :class="selectedSppg.statistics.is_user_limit_reached ? 'text-red-600' : 'text-gray-900'">
                {{ selectedSppg.statistics.is_user_limit_reached ? 'Limit Tercapai' : 'Masih Tersedia' }}
              </p>
            </div>
          </div>
        </div>

        <!-- Resource Limits -->
        <div>
          <h4 class="text-sm font-semibold text-gray-900 mb-3">Resource Limits</h4>
          <div class="grid grid-cols-2 gap-4">
            <div>
              <p class="text-xs text-gray-500 mb-1">Users</p>
              <p class="text-sm font-medium text-gray-900">
                {{ selectedSppg.statistics?.users_count || 0 }} / {{ selectedSppg.max_users }}
              </p>
              <div class="w-full bg-gray-200 rounded-full h-2 mt-1">
                <div 
                  class="bg-blue-600 h-2 rounded-full" 
                  :style="{ width: `${Math.min(((selectedSppg.statistics?.users_count || 0) / selectedSppg.max_users) * 100, 100)}%` }"
                ></div>
              </div>
            </div>
            <div>
              <p class="text-xs text-gray-500 mb-1">Institutions</p>
              <p class="text-sm font-medium text-gray-900">
                {{ selectedSppg.statistics?.institutions_count || 0 }} / {{ selectedSppg.max_institutions }}
              </p>
              <div class="w-full bg-gray-200 rounded-full h-2 mt-1">
                <div 
                  class="bg-indigo-600 h-2 rounded-full" 
                  :style="{ width: `${Math.min(((selectedSppg.statistics?.institutions_count || 0) / selectedSppg.max_institutions) * 100, 100)}%` }"
                ></div>
              </div>
            </div>
          </div>
        </div>

        <!-- Statistics -->
        <div v-if="selectedSppg.statistics">
          <h4 class="text-sm font-semibold text-gray-900 mb-3">Statistik SPPG</h4>
          <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
            <div class="p-3 bg-blue-50 rounded-lg">
              <p class="text-xs text-gray-500 mb-1">Suppliers</p>
              <p class="text-lg font-bold text-blue-600">{{ selectedSppg.statistics.suppliers_count || 0 }}</p>
            </div>
            <div class="p-3 bg-purple-50 rounded-lg">
              <p class="text-xs text-gray-500 mb-1">Raw Materials</p>
              <p class="text-lg font-bold text-purple-600">{{ selectedSppg.statistics.raw_materials_count || 0 }}</p>
            </div>
            <div class="p-3 bg-green-50 rounded-lg">
              <p class="text-xs text-gray-500 mb-1">Menus</p>
              <p class="text-lg font-bold text-green-600">{{ selectedSppg.statistics.menus_count || 0 }}</p>
            </div>
            <div class="p-3 bg-orange-50 rounded-lg">
              <p class="text-xs text-gray-500 mb-1">Purchases</p>
              <p class="text-lg font-bold text-orange-600">{{ selectedSppg.statistics.purchases_count || 0 }}</p>
            </div>
            <div class="p-3 bg-red-50 rounded-lg">
              <p class="text-xs text-gray-500 mb-1">Invoices</p>
              <p class="text-lg font-bold text-red-600">{{ selectedSppg.statistics.invoices_count || 0 }}</p>
            </div>
            <div class="p-3 bg-indigo-50 rounded-lg">
              <p class="text-xs text-gray-500 mb-1">Beneficiaries</p>
              <p class="text-lg font-bold text-indigo-600">{{ selectedSppg.statistics.total_beneficiaries || 0 }}</p>
            </div>
          </div>
        </div>

        <!-- Address -->
        <div v-if="selectedSppg.address">
          <h4 class="text-sm font-semibold text-gray-900 mb-3">Alamat</h4>
          <p class="text-sm text-gray-700">{{ selectedSppg.address }}</p>
        </div>
      </div>
    </AndroidModal>

    <!-- User Create/Edit Modal -->
    <AndroidModal 
      v-model="showUserModal" 
      :title="editingUser ? 'Edit User' : 'Tambah User SPPG'" 
      @close="() => { showUserModal = false; resetUserForm(); }"
      size="md"
      :show-footer="false"
    >
      <form @submit.prevent="saveUser" class="space-y-4">
        <AndroidInput
          v-model="userForm.name"
          label="Nama User"
          required
          placeholder="Nama lengkap"
        />
        <AndroidInput
          v-model="userForm.email"
          label="Email"
          type="email"
          required
          placeholder="user@example.com"
        />
        <AndroidInput
          v-model="userForm.password"
          label="Password"
          type="password"
          :required="!editingUser"
          :placeholder="editingUser ? 'Kosongkan jika tidak ingin mengubah' : 'Minimal 8 karakter'"
        />
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">SPPG</label>
          <select v-model="userForm.sppg_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg">
            <option value="">Pilih SPPG</option>
            <option v-for="sppg in availableSppgs" :key="sppg.id" :value="sppg.id">
              {{ sppg.name }} ({{ sppg.code }})
            </option>
          </select>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Role</label>
          <select v-model="userForm.role_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg">
            <option value="">Pilih Role</option>
            <option v-for="role in availableRoles" :key="role.id" :value="role.id">
              {{ role.name }} - {{ role.description }}
            </option>
          </select>
        </div>
        <div class="flex gap-2 pt-4">
          <AndroidButton type="button" variant="outline" @click="() => { showUserModal = false; resetUserForm(); }" class="flex-1">
            Batal
          </AndroidButton>
          <AndroidButton type="submit" variant="primary" class="flex-1">
            Simpan
          </AndroidButton>
        </div>
      </form>
    </AndroidModal>
  </div>
</template>

<script setup>
import { ref, onMounted, watch } from 'vue';
import { useRouter } from 'vue-router';
import axios from 'axios';
import AndroidCard from '../components/AndroidCard.vue';
import AndroidInput from '../components/AndroidInput.vue';
import AndroidButton from '../components/AndroidButton.vue';
import AndroidModal from '../components/AndroidModal.vue';
import ManageKebutuhan from './ManageKebutuhan.vue';
import { useToastStore } from '../stores/toast';

const toast = useToastStore();
const router = useRouter();

const activeTab = ref('overview');
const statistics = ref({});
const mitraInfo = ref(null);
const financialSummary = ref({});
const sppgs = ref([]);
const totalSppgs = ref(0);
const loading = ref(false);
const loadingDetail = ref(false);
const showDetailModal = ref(false);
const selectedSppg = ref(null);
const financialPeriod = ref('month');

const filters = ref({
  license_status: '',
  search: ''
});

// User Management
const users = ref([]);
const availableRoles = ref([]);
const availableSppgs = ref([]);
const loadingUsers = ref(false);
const showUserModal = ref(false);
const editingUser = ref(null);
const userFilters = ref({
  sppg_id: '',
  role_id: '',
  search: ''
});

const userForm = ref({
  name: '',
  email: '',
  password: '',
  role_id: '',
  sppg_id: ''
});

const loadStatistics = async () => {
  try {
    const response = await axios.get('/mitra/dashboard/statistics');
    const responseData = response.data;
    
    // Handle different response structures
    let data = {};
    if (responseData && responseData.data) {
      // Response: { success: true, message: "...", data: {...} }
      data = responseData.data;
    } else if (responseData && typeof responseData === 'object') {
      // Direct data response
      data = responseData;
    }
    
    // Only set defaults for missing fields, don't overwrite existing values
    statistics.value = {
      total_sppgs: data.total_sppgs ?? 0,
      active_sppgs: data.active_sppgs ?? 0,
      suspended_sppgs: data.suspended_sppgs ?? 0,
      expired_sppgs: data.expired_sppgs ?? 0,
      trial_sppgs: data.trial_sppgs ?? 0,
      total_users: data.total_users ?? 0,
      total_institutions: data.total_institutions ?? 0,
      total_beneficiaries: data.total_beneficiaries ?? 0,
      total_suppliers: data.total_suppliers ?? 0,
      total_raw_materials: data.total_raw_materials ?? 0,
      total_purchases_30d: data.total_purchases_30d ?? 0,
      total_menus_30d: data.total_menus_30d ?? 0,
      total_cooking_records_30d: data.total_cooking_records_30d ?? 0,
      recent_activity: data.recent_activity || []
    };
    
    mitraInfo.value = data.mitra || null;
    
    // Debug log
    console.log('Statistics loaded:', statistics.value);
  } catch (error) {
    console.error('Error loading statistics:', error);
    toast.error('Error', 'Gagal memuat statistik');
    statistics.value = {
      total_sppgs: 0,
      active_sppgs: 0,
      suspended_sppgs: 0,
      expired_sppgs: 0,
      trial_sppgs: 0,
      total_users: 0,
      total_institutions: 0,
      total_beneficiaries: 0,
      total_suppliers: 0,
      total_raw_materials: 0,
      total_purchases_30d: 0,
      total_menus_30d: 0,
      total_cooking_records_30d: 0,
      recent_activity: []
    };
    mitraInfo.value = null;
  }
};

const loadFinancialSummary = async () => {
  try {
    let params = {};
    
    // Set date range based on period
    const now = new Date();
    if (financialPeriod.value === 'month') {
      params.start_date = new Date(now.getFullYear(), now.getMonth(), 1).toISOString().split('T')[0];
      params.end_date = new Date(now.getFullYear(), now.getMonth() + 1, 0).toISOString().split('T')[0];
    } else if (financialPeriod.value === 'last_month') {
      params.start_date = new Date(now.getFullYear(), now.getMonth() - 1, 1).toISOString().split('T')[0];
      params.end_date = new Date(now.getFullYear(), now.getMonth(), 0).toISOString().split('T')[0];
    } else if (financialPeriod.value === 'year') {
      params.start_date = new Date(now.getFullYear(), 0, 1).toISOString().split('T')[0];
      params.end_date = new Date(now.getFullYear(), 11, 31).toISOString().split('T')[0];
    }
    // 'all' doesn't need date params
    
    const response = await axios.get('/mitra/financial-summary', { params });
    const data = response.data.data || response.data || {};
    
    // Ensure all required fields exist with defaults
    financialSummary.value = {
      total_revenue: 0,
      total_expenses: 0,
      net_balance: 0,
      pending_invoices: 0,
      overdue_invoices: 0,
      period: {
        start_date: null,
        end_date: null
      },
      ...data
    };
  } catch (error) {
    console.error('Error loading financial summary:', error);
    financialSummary.value = {
      total_revenue: 0,
      total_expenses: 0,
      net_balance: 0,
      pending_invoices: 0,
      overdue_invoices: 0,
      period: {
        start_date: null,
        end_date: null
      }
    };
  }
};

const loadSppgs = async () => {
  loading.value = true;
  try {
    const params = {};
    if (filters.value.license_status) params.license_status = filters.value.license_status;
    if (filters.value.search) params.search = filters.value.search;
    
    const response = await axios.get('/mitra/sppgs', { params });
    const responseData = response.data.data || response.data;
    
    // Handle paginated response
    if (responseData && Array.isArray(responseData)) {
      // Direct array response
      sppgs.value = responseData;
      totalSppgs.value = responseData.length;
    } else if (responseData && responseData.data && Array.isArray(responseData.data)) {
      // Paginated response from Laravel
      sppgs.value = responseData.data;
      totalSppgs.value = responseData.total || responseData.data.length;
    } else if (response.data && response.data.data && Array.isArray(response.data.data)) {
      // Nested paginated response
      sppgs.value = response.data.data;
      totalSppgs.value = response.data.total || response.data.data.length;
    } else {
      sppgs.value = [];
      totalSppgs.value = 0;
    }
  } catch (error) {
    console.error('Error loading SPPGs:', error);
    toast.error('Error', 'Gagal memuat data SPPG');
    sppgs.value = [];
    totalSppgs.value = 0;
  } finally {
    loading.value = false;
  }
};

const viewSppg = async (sppg) => {
  loadingDetail.value = true;
  showDetailModal.value = true;
  selectedSppg.value = null; // Clear previous data
  
  try {
    const response = await axios.get(`/mitra/sppgs/${sppg.id}`);
    const responseData = response.data.data || response.data;
    
    // Handle response structure: { sppg: {...}, statistics: {...} }
    if (responseData.sppg && responseData.statistics) {
      selectedSppg.value = {
        ...responseData.sppg,
        statistics: responseData.statistics
      };
    } else if (responseData.statistics) {
      // If statistics is nested in the main object
      selectedSppg.value = {
        ...responseData,
        statistics: responseData.statistics
      };
    } else {
      selectedSppg.value = responseData;
    }
  } catch (error) {
    console.error('Error loading SPPG detail:', error);
    toast.error('Error', 'Gagal memuat detail SPPG');
    showDetailModal.value = false;
  } finally {
    loadingDetail.value = false;
  }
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

const getMitraStatusClass = (status) => {
  const classes = {
    'active': 'bg-green-100 text-green-700',
    'suspended': 'bg-red-100 text-red-700',
    'inactive': 'bg-gray-100 text-gray-700',
  };
  return classes[status] || 'bg-gray-100 text-gray-700';
};

const formatCurrency = (amount) => {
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
      month: 'long',
      year: 'numeric'
    });
  } catch (e) {
    return date;
  }
};

const formatDateTime = (date) => {
  if (!date) return '-';
  try {
    return new Date(date).toLocaleString('id-ID', {
      day: 'numeric',
      month: 'short',
      year: 'numeric',
      hour: '2-digit',
      minute: '2-digit'
    });
  } catch (e) {
    return date;
  }
};

const loadUsers = async () => {
  loadingUsers.value = true;
  try {
    const params = { all: 'true' }; // Request all users without pagination
    if (userFilters.value.sppg_id) params.sppg_id = userFilters.value.sppg_id;
    if (userFilters.value.role_id) params.role_id = userFilters.value.role_id;
    if (userFilters.value.search) params.search = userFilters.value.search;
    
    const response = await axios.get('/mitra/users', { params });
    const responseData = response.data.data || response.data;
    
    if (responseData && Array.isArray(responseData)) {
      users.value = responseData;
    } else if (responseData && responseData.data && Array.isArray(responseData.data)) {
      users.value = responseData.data;
    } else {
      users.value = [];
    }
  } catch (error) {
    console.error('Error loading users:', error);
    toast.error('Error', 'Gagal memuat data user');
    users.value = [];
  } finally {
    loadingUsers.value = false;
  }
};

const loadRoles = async () => {
  try {
    const response = await axios.get('/mitra/users/roles');
    const data = response.data.data || response.data || [];
    availableRoles.value = Array.isArray(data) ? data : [];
  } catch (error) {
    console.error('Error loading roles:', error);
    availableRoles.value = [];
  }
};

const loadAvailableSppgs = async () => {
  try {
    const response = await axios.get('/mitra/users/sppgs');
    const data = response.data.data || response.data || [];
    availableSppgs.value = Array.isArray(data) ? data : [];
  } catch (error) {
    console.error('Error loading SPPGs:', error);
    availableSppgs.value = [];
  }
};

const resetUserForm = () => {
  userForm.value = {
    name: '',
    email: '',
    password: '',
    role_id: '',
    sppg_id: ''
  };
  editingUser.value = null;
};

const createUser = async () => {
  try {
    if (!userForm.value.name || !userForm.value.email || !userForm.value.password || !userForm.value.role_id || !userForm.value.sppg_id) {
      toast.error('Error', 'Semua field wajib diisi');
      return;
    }

    await axios.post('/mitra/users', userForm.value);
    toast.success('Success', 'User berhasil dibuat');
    showUserModal.value = false;
    resetUserForm();
    loadUsers();
  } catch (error) {
    console.error('Error creating user:', error);
    toast.error('Error', error.response?.data?.message || 'Gagal membuat user');
  }
};

const editUser = (user) => {
  editingUser.value = user;
  userForm.value = {
    name: user.name,
    email: user.email,
    password: '',
    role_id: user.role_id,
    sppg_id: user.sppg_id
  };
  showUserModal.value = true;
};

const updateUser = async () => {
  try {
    if (!editingUser.value) return;
    
    const payload = { ...userForm.value };
    if (!payload.password) {
      delete payload.password;
    }

    await axios.put(`/mitra/users/${editingUser.value.id}`, payload);
    toast.success('Success', 'User berhasil diupdate');
    showUserModal.value = false;
    resetUserForm();
    loadUsers();
  } catch (error) {
    console.error('Error updating user:', error);
    toast.error('Error', error.response?.data?.message || 'Gagal mengupdate user');
  }
};

const deleteUser = async (user) => {
  if (!confirm(`Apakah Anda yakin ingin menghapus user ${user.name}?`)) {
    return;
  }

  try {
    await axios.delete(`/mitra/users/${user.id}`);
    toast.success('Success', 'User berhasil dihapus');
    loadUsers();
  } catch (error) {
    console.error('Error deleting user:', error);
    toast.error('Error', error.response?.data?.message || 'Gagal menghapus user');
  }
};

const saveUser = () => {
  if (editingUser.value) {
    updateUser();
  } else {
    createUser();
  }
};

// Watch activeTab to load data when switching tabs
watch(activeTab, (newTab) => {
  if (newTab === 'users') {
    loadUsers();
    loadRoles();
    loadAvailableSppgs();
  } else if (newTab === 'sppgs') {
    loadSppgs();
  }
});

onMounted(() => {
  loadStatistics();
  loadFinancialSummary();
  loadSppgs();
});
</script>
