<template>
  <div class="p-4 space-y-6">
    <!-- Welcome Header -->
    <div class="mb-6">
      <h1 class="text-2xl font-bold text-gray-900">
        Dashboard Administrator
      </h1>
      <p class="text-sm text-gray-600 mt-1">
        Selamat datang, {{ currentUser?.name }}! Kelola seluruh sistem dari sini.
      </p>
    </div>

    <!-- Overview Statistics -->
    <div class="mb-6">
      <h3 class="text-lg font-semibold text-gray-900 mb-3">Overview Statistics</h3>
      
      <!-- Master Data Stats -->
      <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-4">
        <AndroidCard class="p-4">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-xs text-gray-500 mb-1">Bahan Baku</p>
              <p class="text-2xl font-bold text-gray-900">{{ statistics.total_raw_materials || 0 }}</p>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
              <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
              </svg>
            </div>
          </div>
        </AndroidCard>

        <AndroidCard class="p-4">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-xs text-gray-500 mb-1">Supplier</p>
              <p class="text-2xl font-bold text-green-600">{{ statistics.total_suppliers || 0 }}</p>
              <p class="text-xs text-gray-400 mt-1">Aktif</p>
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
              <p class="text-xs text-gray-500 mb-1">Menu</p>
              <p class="text-2xl font-bold text-purple-600">{{ statistics.total_menus || 0 }}</p>
              <p class="text-xs text-gray-400 mt-1">{{ statistics.active_menus || 0 }} aktif</p>
            </div>
            <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
              <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
              </svg>
            </div>
          </div>
        </AndroidCard>

        <AndroidCard class="p-4">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-xs text-gray-500 mb-1">Penerima Manfaat</p>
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
      </div>

      <!-- Operational Stats -->
      <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-4">
        <AndroidCard class="p-4">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-xs text-gray-500 mb-1">Pembelian (Bulan Ini)</p>
              <p class="text-2xl font-bold text-teal-600">{{ statistics.purchases_this_month || 0 }}</p>
              <p class="text-xs text-gray-400 mt-1">{{ statistics.purchases_today || 0 }} hari ini</p>
            </div>
            <div class="w-12 h-12 bg-teal-100 rounded-full flex items-center justify-center">
              <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
              </svg>
            </div>
          </div>
        </AndroidCard>

        <AndroidCard class="p-4">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-xs text-gray-500 mb-1">Invoice</p>
              <p class="text-2xl font-bold text-cyan-600">{{ statistics.invoices_pending || 0 }}</p>
              <p class="text-xs text-gray-400 mt-1">{{ statistics.invoices_overdue || 0 }} overdue</p>
            </div>
            <div class="w-12 h-12 bg-cyan-100 rounded-full flex items-center justify-center">
              <svg class="w-6 h-6 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
              </svg>
            </div>
          </div>
        </AndroidCard>

        <AndroidCard class="p-4">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-xs text-gray-500 mb-1">Stok Rendah</p>
              <p class="text-2xl font-bold text-red-600">{{ statistics.low_stock_count || 0 }}</p>
              <p class="text-xs text-gray-400 mt-1">Perlu pembelian</p>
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
              <p class="text-2xl font-bold text-gray-900">{{ statistics.total_users || 0 }}</p>
              <p class="text-xs text-gray-400 mt-1">Aktif di SPPG</p>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
              <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
              </svg>
            </div>
          </div>
        </AndroidCard>
      </div>

      <!-- Permintaan & Draft Belanja -->
      <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-4">
        <AndroidCard
          class="p-4 cursor-pointer hover:bg-gray-50 transition-colors"
          clickable
          @click="$router.push({ name: 'permintaan-bahan' })"
        >
          <div class="flex items-center justify-between">
            <div>
              <p class="text-xs text-gray-500 mb-1">Permintaan Masuk</p>
              <p class="text-2xl font-bold text-amber-600">{{ statistics.permintaan_masuk || 0 }}</p>
              <p class="text-xs text-gray-400 mt-1">Menunggu diproses</p>
            </div>
            <div class="w-12 h-12 bg-amber-100 rounded-full flex items-center justify-center">
              <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
              </svg>
            </div>
          </div>
        </AndroidCard>

        <AndroidCard
          class="p-4 cursor-pointer hover:bg-gray-50 transition-colors"
          clickable
          @click="$router.push({ name: 'pembelanjaan' })"
        >
          <div class="flex items-center justify-between">
            <div>
              <p class="text-xs text-gray-500 mb-1">Draft Belanja</p>
              <p class="text-2xl font-bold text-orange-600">{{ statistics.draft_belanja_count || 0 }}</p>
              <p class="text-xs text-gray-400 mt-1">Belum siap PO</p>
            </div>
            <div class="w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center">
              <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
              </svg>
            </div>
          </div>
        </AndroidCard>
      </div>
    </div>

    <!-- Financial Summary -->
    <div class="mb-6">
      <h3 class="text-lg font-semibold text-gray-900 mb-3">Financial Summary (Bulan Ini)</h3>
      <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
        <AndroidCard class="p-4">
          <p class="text-xs text-gray-500 mb-1">Saldo Saat Ini</p>
          <p class="text-xl font-bold text-gray-900">{{ formatCurrency(statistics.current_balance || 0) }}</p>
        </AndroidCard>
        <AndroidCard class="p-4">
          <p class="text-xs text-gray-500 mb-1">Revenue</p>
          <p class="text-xl font-bold text-green-600">{{ formatCurrency(statistics.revenue_this_month || 0) }}</p>
        </AndroidCard>
        <AndroidCard class="p-4">
          <p class="text-xs text-gray-500 mb-1">Expenses</p>
          <p class="text-xl font-bold text-red-600">{{ formatCurrency(statistics.expenses_this_month || 0) }}</p>
        </AndroidCard>
        <AndroidCard class="p-4">
          <p class="text-xs text-gray-500 mb-1">Pending Payments</p>
          <p class="text-xl font-bold text-yellow-600">{{ formatCurrency(statistics.pending_payments || 0) }}</p>
          <p class="text-xs text-red-600 mt-1" v-if="statistics.overdue_amount > 0">
            {{ formatCurrency(statistics.overdue_amount || 0) }} overdue
          </p>
        </AndroidCard>
      </div>
    </div>

    <!-- Quick Actions Grid (Grouped) -->
    <div class="space-y-6">
      <!-- Master Data -->
      <div>
        <h3 class="text-lg font-semibold text-gray-900 mb-3">Master Data</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
          <AndroidCard clickable class="p-4 text-center" @click="handleNavigation('raw-materials')">
            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-2">
              <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
              </svg>
            </div>
            <p class="text-sm font-medium text-gray-900">Bahan Baku</p>
            <p class="text-xs text-gray-500">Kelola bahan baku</p>
          </AndroidCard>

          <AndroidCard clickable class="p-4 text-center" @click="handleNavigation('suppliers')">
            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-2">
              <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
              </svg>
            </div>
            <p class="text-sm font-medium text-gray-900">Supplier</p>
            <p class="text-xs text-gray-500">Kelola supplier</p>
          </AndroidCard>

          <AndroidCard clickable class="p-4 text-center" @click="handleNavigation('institutions')">
            <div class="w-12 h-12 bg-indigo-100 rounded-full flex items-center justify-center mx-auto mb-2">
              <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
              </svg>
            </div>
            <p class="text-sm font-medium text-gray-900">Instansi</p>
            <p class="text-xs text-gray-500">Kelola instansi</p>
          </AndroidCard>

          <AndroidCard clickable class="p-4 text-center" @click="handleNavigation('beneficiaries')">
            <div class="w-12 h-12 bg-pink-100 rounded-full flex items-center justify-center mx-auto mb-2">
              <svg class="w-6 h-6 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
              </svg>
            </div>
            <p class="text-sm font-medium text-gray-900">Penerima Manfaat</p>
            <p class="text-xs text-gray-500">Kelola penerima</p>
          </AndroidCard>

          <AndroidCard clickable class="p-4 text-center" @click="handleNavigation('permintaan-bahan')">
            <div class="w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-2">
              <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
              </svg>
            </div>
            <p class="text-sm font-medium text-gray-900">Permintaan Bahan</p>
            <p class="text-xs text-gray-500">Lihat permintaan bahan</p>
          </AndroidCard>
        </div>
      </div>

      <!-- Operasional -->
      <div>
        <h3 class="text-lg font-semibold text-gray-900 mb-3">Operasional</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
          <AndroidCard clickable class="p-4 text-center" @click="handleNavigation('menus')">
            <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-2">
              <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
              </svg>
            </div>
            <p class="text-sm font-medium text-gray-900">Menu Plan</p>
            <p class="text-xs text-gray-500">Rencana menu</p>
          </AndroidCard>

          <AndroidCard clickable class="p-4 text-center" @click="handleNavigation('pembelanjaan')">
            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-2">
              <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
              </svg>
            </div>
            <p class="text-sm font-medium text-gray-900">Pembelanjaan</p>
            <p class="text-xs text-gray-500">Bahan yang akan dibeli</p>
          </AndroidCard>

          <AndroidCard clickable class="p-4 text-center" @click="handleNavigation('riwayat-belanja')">
            <div class="w-12 h-12 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-2">
              <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
              </svg>
            </div>
            <p class="text-sm font-medium text-gray-900">Riwayat Belanja</p>
            <p class="text-xs text-gray-500">Data yang sudah dikirim ke dapur</p>
          </AndroidCard>

          <AndroidCard clickable class="p-4 text-center" @click="handleNavigation('penerimaan-bahan')">
            <div class="w-12 h-12 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-2">
              <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
              </svg>
            </div>
            <p class="text-sm font-medium text-gray-900">Penerimaan Bahan</p>
            <p class="text-xs text-gray-500">Bahan yang diterima</p>
          </AndroidCard>

          <AndroidCard clickable class="p-4 text-center" @click="handleNavigation('shopping-lists')">
            <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-2">
              <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
              </svg>
            </div>
            <p class="text-sm font-medium text-gray-900">Shopping List</p>
            <p class="text-xs text-gray-500">Daftar belanja</p>
          </AndroidCard>

          <AndroidCard clickable class="p-4 text-center" @click="handleNavigation('purchases')">
            <div class="w-12 h-12 bg-teal-100 rounded-full flex items-center justify-center mx-auto mb-2">
              <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
              </svg>
            </div>
            <p class="text-sm font-medium text-gray-900">Pembelian</p>
            <p class="text-xs text-gray-500">Input pembelian</p>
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

      <!-- Manajemen -->
      <div>
        <h3 class="text-lg font-semibold text-gray-900 mb-3">Manajemen</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
          <AndroidCard clickable class="p-4 text-center" @click="handleNavigation('users')">
            <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-2">
              <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
              </svg>
            </div>
            <p class="text-sm font-medium text-gray-900">User Management</p>
            <p class="text-xs text-gray-500">Kelola pengguna</p>
          </AndroidCard>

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

          <AndroidCard clickable class="p-4 text-center" @click="handleNavigation('notifications')">
            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-2 relative">
              <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
              </svg>
              <span v-if="stats.unreadNotifications > 0" class="absolute -top-1 -right-1 w-5 h-5 bg-red-500 text-white text-xs rounded-full flex items-center justify-center">
                {{ stats.unreadNotifications > 9 ? '9+' : stats.unreadNotifications }}
              </span>
            </div>
            <p class="text-sm font-medium text-gray-900">Notifikasi</p>
            <p class="text-xs text-gray-500">{{ stats.unreadNotifications }} unread</p>
          </AndroidCard>

          <AndroidCard clickable class="p-4 text-center" @click="handleNavigation('nutrition')">
            <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-2">
              <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
              </svg>
            </div>
            <p class="text-sm font-medium text-gray-900">Manajemen Gizi</p>
            <p class="text-xs text-gray-500">Standar & analisis</p>
          </AndroidCard>
        </div>
      </div>

      <!-- Laporan & Analisis -->
      <div>
        <h3 class="text-lg font-semibold text-gray-900 mb-3">Laporan & Analisis</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
          <AndroidCard clickable class="p-4 text-center" @click="handleNavigation('reports')">
            <div class="w-12 h-12 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-2">
              <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
              </svg>
            </div>
            <p class="text-sm font-medium text-gray-900">Laporan</p>
            <p class="text-xs text-gray-500">Cash flow & analisis</p>
          </AndroidCard>

          <AndroidCard clickable class="p-4 text-center" @click="handleNavigation('ai-engine')">
            <div class="w-12 h-12 bg-violet-100 rounded-full flex items-center justify-center mx-auto mb-2">
              <svg class="w-6 h-6 text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
              </svg>
            </div>
            <p class="text-sm font-medium text-gray-900">AI Engine</p>
            <p class="text-xs text-gray-500">Prediksi & rekomendasi</p>
          </AndroidCard>

          <AndroidCard clickable class="p-4 text-center" @click="handleNavigation('system-management')">
            <div class="w-12 h-12 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-2">
              <svg class="w-6 h-6 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
              </svg>
            </div>
            <p class="text-sm font-medium text-gray-900">System Config</p>
            <p class="text-xs text-gray-500">Konfigurasi SPPG</p>
          </AndroidCard>
        </div>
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
          <div v-else-if="safeRecentActivities.length > 0" class="space-y-3">
            <div 
              v-for="activity in safeRecentActivities" 
              :key="activity.id" 
              class="flex items-center space-x-3 pb-3 border-b border-gray-100 last:border-0 cursor-pointer hover:bg-gray-50 rounded p-2 -m-2"
              @click="activity.link && handleNavigation(activity.link)"
            >
              <div :class="['w-10 h-10 rounded-full flex items-center justify-center', activity.icon_bg || activity.iconBg || 'bg-gray-100']">
                <svg 
                  v-if="activity.icon === 'purchase' || activity.type === 'purchase'"
                  :class="['w-5 h-5', activity.icon_color || activity.iconColor || 'text-green-600']"
                  fill="none" stroke="currentColor" viewBox="0 0 24 24"
                >
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <svg 
                  v-else-if="activity.icon === 'invoice' || activity.type === 'invoice'"
                  :class="['w-5 h-5', activity.icon_color || activity.iconColor || 'text-blue-600']"
                  fill="none" stroke="currentColor" viewBox="0 0 24 24"
                >
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <svg 
                  v-else-if="activity.icon === 'cooking' || activity.type === 'cooking'"
                  :class="['w-5 h-5', activity.icon_color || activity.iconColor || 'text-purple-600']"
                  fill="none" stroke="currentColor" viewBox="0 0 24 24"
                >
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                </svg>
                <svg 
                  v-else-if="activity.icon === 'menu' || activity.type === 'menu'"
                  :class="['w-5 h-5', activity.icon_color || activity.iconColor || 'text-yellow-600']"
                  fill="none" stroke="currentColor" viewBox="0 0 24 24"
                >
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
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
          <div v-else-if="safeAlerts.length > 0" class="space-y-2">
            <div
              v-for="alert in safeAlerts"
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
                    {{ alert.title || 'Alert' }}
                  </p>
                  <p class="text-xs mt-1" :class="alert.severity === 'critical' ? 'text-red-700' : alert.severity === 'high' ? 'text-orange-700' : 'text-gray-600'">
                    {{ alert.message || 'Tidak ada deskripsi' }}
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
  totalUsers: 0,
  balance: 0,
  pendingApprovals: 0,
  lowStock: 0,
  unreadNotifications: 0
});
const recentActivities = ref([]);
const alerts = ref([]);
const loading = ref(false);

// Safe computed properties to prevent renderList warnings
const safeRecentActivities = computed(() => {
  return Array.isArray(recentActivities.value) ? recentActivities.value : [];
});

const safeAlerts = computed(() => {
  return Array.isArray(alerts.value) ? alerts.value : [];
});

// Icon components - markRaw to prevent reactivity overhead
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
    const [statsRes, activitiesRes, alertsRes] = await Promise.all([
      axios.get('/admin-dashboard/statistics').catch(() => ({ data: { data: {} } })),
      axios.get('/admin-dashboard/recent-activities?limit=10').catch(() => ({ data: { data: [] } })),
      axios.get('/admin-dashboard/alerts').catch(() => ({ data: { data: [] } }))
    ]);

    // Set statistics
    const statsData = statsRes.data?.data || statsRes.data || {};
    statistics.value = statsData;

    // Update legacy stats for backward compatibility
    stats.value.balance = statsData.current_balance || 0;
    stats.value.pendingApprovals = statsData.pending_approvals || 0;
    stats.value.lowStock = statsData.low_stock_count || 0;
    stats.value.totalUsers = statsData.total_users || 0;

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
      stocksRes,
      notificationsRes,
      usersRes
    ] = await Promise.all([
      axios.get('/daily-balance/realtime').catch(() => ({ data: { closing_balance: 0 } })),
      axios.get('/approvals?status=pending').catch(() => ({ data: { data: [] } })),
      axios.get('/stocks').catch(() => ({ data: [] })),
      axios.get('/notifications/unread-count').catch(() => ({ data: { count: 0 } })),
      axios.get('/users').catch(() => ({ data: { data: [] } }))
    ]);

    stats.value.balance = balanceRes.data.closing_balance || 0;
    stats.value.pendingApprovals = approvalsRes.data.data?.length || 0;
    stats.value.unreadNotifications = notificationsRes.data.count || 0;
    stats.value.totalUsers = usersRes.data.data?.length || usersRes.data.length || 0;

    const stocksData = stocksRes.data?.data || stocksRes.data || [];
    const stocks = Array.isArray(stocksData) ? stocksData : [];
    stats.value.lowStock = stocks.filter(s => s && s.current_stock !== undefined && s.min_stock !== undefined && s.current_stock <= s.min_stock).length;

    await loadRecentActivities();
    await loadAlerts();
  } catch (error) {
    console.error('Error loading legacy dashboard:', error);
  }
};

const loadRecentActivities = async () => {
  try {
    // Activities are already loaded from loadDashboardData
    // This function is kept for backward compatibility
    if (recentActivities.value.length === 0) {
      const response = await axios.get('/admin-dashboard/recent-activities?limit=10').catch(() => ({ data: { data: [] } }));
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
      const response = await axios.get('/admin-dashboard/alerts').catch(() => ({ data: { data: [] } }));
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
      // Ignore navigation errors (e.g., navigating to same route)
      if (err.name !== 'NavigationDuplicated') {
        console.error(`Navigation error for route "${routeNameOrPath}":`, err);
      }
    });
  } catch (error) {
    console.error(`Route "${routeNameOrPath}" not found:`, error);
    // Fallback: try to navigate by path
    const routeMap = {
      'raw-materials': '/raw-materials',
      'suppliers': '/suppliers',
      'menus': '/menus',
      'institutions': '/institutions',
      'beneficiaries': '/beneficiaries',
      'nutrition': '/nutrition',
      'shopping-lists': '/shopping-lists',
      'purchases': '/purchases',
      'stocks': '/stocks',
      'invoices': '/invoices',
      'approvals': '/approvals',
      'notifications': '/notifications',
      'ai-engine': '/ai-engine',
      'reports': '/reports',
      'users': '/users',
      'system-management': '/system-management'
    };
    if (routeMap[routeNameOrPath]) {
      router.push(routeMap[routeNameOrPath]).catch(() => {
        // Ignore navigation errors
      });
    }
  }
};

onMounted(async () => {
  await loadUser();
  await loadDashboardData();
});
</script>
