<template>
  <div class="p-4 space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
      <div>
        <h2 class="text-2xl font-bold text-gray-900">Dashboard Petugas Dapur</h2>
        <p class="text-sm text-gray-600">Kelola Stok, Masak, dan Bahan Masuk</p>
      </div>
      <div class="flex gap-2">
        <select v-model="period" @change="loadStatistics" class="px-3 py-2 border border-gray-300 rounded-lg text-sm">
          <option value="week">Minggu Ini</option>
          <option value="month">Bulan Ini</option>
        </select>
        <AndroidButton @click="loadStatistics" variant="outline" size="sm">
          <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
          </svg>
          Refresh
        </AndroidButton>
      </div>
    </div>

    <!-- Today's Cooking -->
    <div class="grid grid-cols-3 gap-4 mb-6">
      <AndroidCard class="p-4">
        <p class="text-xs text-gray-500 mb-1">Record Masak Hari Ini</p>
        <p class="text-2xl font-bold text-gray-900">{{ statistics.today_cooking?.total_records || 0 }}</p>
      </AndroidCard>
      <AndroidCard class="p-4">
        <p class="text-xs text-gray-500 mb-1">Porsi Terencana</p>
        <p class="text-2xl font-bold text-blue-600">{{ statistics.today_cooking?.planned_portions || 0 }}</p>
      </AndroidCard>
      <AndroidCard class="p-4">
        <p class="text-xs text-gray-500 mb-1">Porsi Aktual</p>
        <p class="text-2xl font-bold text-green-600">{{ statistics.today_cooking?.total_portions || 0 }}</p>
      </AndroidCard>
    </div>

    <!-- Total Porsi per Tanggal -->
    <div class="mb-6">
      <h3 class="font-semibold text-gray-900 mb-3">Total Porsi per Tanggal</h3>
      <AndroidCard class="p-4">
        <div class="mb-4">
          <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Tanggal</label>
          <input
            type="date"
            v-model="selectedDate"
            @change="loadPortionsData"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
          />
        </div>

        <div v-if="loadingPortions" class="text-center py-8">
          <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
          <p class="mt-2 text-sm text-gray-600">Memuat data...</p>
        </div>

        <div v-else-if="portionsData && portionsData.total_porsi > 0">
          <div class="mb-4 p-4 bg-blue-50 rounded-lg border border-blue-200">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-sm text-gray-600 mb-1">Tanggal</p>
                <p class="text-lg font-semibold text-gray-900">{{ portionsData.formatted_date || selectedDate }}</p>
              </div>
              <div class="text-right">
                <p class="text-sm text-gray-600 mb-1">Total Porsi</p>
                <p class="text-3xl font-bold text-blue-600">{{ portionsData.total_porsi || 0 }}</p>
              </div>
            </div>
          </div>

          <div v-if="portionsData.recipients && portionsData.recipients.length > 0">
            <h4 class="text-sm font-semibold text-gray-900 mb-3">Data Penerima</h4>
            <div class="space-y-2">
              <div
                v-for="(recipient, index) in portionsData.recipients"
                :key="index"
                @click="viewRecipientDetail(recipient)"
                class="p-3 bg-gray-50 rounded-lg border border-gray-200 hover:bg-gray-100 transition-colors cursor-pointer"
              >
                <div class="flex items-center justify-between">
                  <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-indigo-100 rounded-full flex items-center justify-center">
                      <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                      </svg>
                    </div>
                    <div>
                      <p class="text-sm font-medium text-gray-900">{{ recipient.category_label }}</p>
                      <p class="text-xs text-gray-500">Kategori: {{ recipient.category }}</p>
                      <p class="text-xs text-blue-600 mt-1">Klik untuk melihat detail</p>
                    </div>
                  </div>
                  <div class="text-right">
                    <p class="text-lg font-bold text-indigo-600">{{ recipient.count }} porsi</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div v-else class="text-center py-8 text-gray-500 text-sm">
          Pilih tanggal untuk melihat data porsi
        </div>
      </AndroidCard>
    </div>

    <!-- Stock Status -->
    <div class="grid grid-cols-3 gap-4 mb-6">
      <AndroidCard class="p-4">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs text-gray-500 mb-1">Total Bahan Baku</p>
            <p class="text-2xl font-bold text-gray-900">{{ statistics.stock?.total_materials || 0 }}</p>
          </div>
          <div class="p-3 bg-blue-100 rounded-full">
            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
            </svg>
          </div>
        </div>
      </AndroidCard>
      <AndroidCard class="p-4">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs text-gray-500 mb-1">Stok Rendah</p>
            <p class="text-2xl font-bold text-yellow-600">{{ statistics.stock?.low_stock || 0 }}</p>
          </div>
          <div class="p-3 bg-yellow-100 rounded-full">
            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
          </div>
        </div>
      </AndroidCard>
      <AndroidCard class="p-4">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs text-gray-500 mb-1">Habis Stok</p>
            <p class="text-2xl font-bold text-red-600">{{ statistics.stock?.out_of_stock || 0 }}</p>
          </div>
          <div class="p-3 bg-red-100 rounded-full">
            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </div>
        </div>
      </AndroidCard>
    </div>

    <!-- Low Stock Alert -->
    <div v-if="statistics.stock?.low_stock_items && statistics.stock.low_stock_items.length > 0" class="mb-6">
      <h3 class="font-semibold text-gray-900 mb-3">⚠️ Bahan Baku Stok Rendah</h3>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
        <AndroidCard
          v-for="item in statistics.stock.low_stock_items"
          :key="item.id"
          class="p-3 border-l-4 border-l-yellow-500"
        >
          <div class="flex items-center justify-between">
            <div>
              <p class="font-medium text-gray-900">{{ item.name }}</p>
              <p class="text-xs text-gray-500">{{ item.code }}</p>
            </div>
            <div class="text-right">
              <p class="text-sm font-bold text-yellow-600">{{ item.current_stock }} {{ item.unit }}</p>
              <p class="text-xs text-gray-500">Min: {{ item.min_stock }} {{ item.unit }}</p>
            </div>
          </div>
        </AndroidCard>
      </div>
    </div>

    <!-- Break/Loss Summary -->
    <div class="grid grid-cols-3 gap-4 mb-6">
      <AndroidCard class="p-4">
        <p class="text-xs text-gray-500 mb-1">Break/Loss Hari Ini</p>
        <p class="text-2xl font-bold text-gray-900">{{ statistics.break_loss?.today || 0 }}</p>
      </AndroidCard>
      <AndroidCard class="p-4">
        <p class="text-xs text-gray-500 mb-1">Break/Loss Minggu Ini</p>
        <p class="text-2xl font-bold text-orange-600">{{ statistics.break_loss?.this_week || 0 }}</p>
      </AndroidCard>
      <AndroidCard class="p-4">
        <p class="text-xs text-gray-500 mb-1">Total Nilai Kerugian</p>
        <p class="text-2xl font-bold text-red-600">{{ formatCurrency(statistics.break_loss?.total_value || 0) }}</p>
      </AndroidCard>
    </div>

    <!-- Quick Actions -->
    <div class="mb-6">
      <h3 class="font-semibold text-gray-900 mb-3">Quick Actions</h3>
      <div class="grid grid-cols-2 md:grid-cols-7 gap-3">
        <router-link
          to="/bahan-dapur"
          class="p-4 bg-gradient-to-br from-orange-50 to-amber-50 hover:from-orange-100 hover:to-amber-100 border border-orange-200 rounded-lg transition-all text-center"
        >
          <div class="p-2 bg-orange-100 rounded-lg mb-2 inline-block">
            <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
            </svg>
          </div>
          <p class="text-sm font-semibold text-gray-900">Bahan Dapur</p>
        </router-link>
        <router-link
          to="/bahan-pokok"
          class="p-4 bg-gradient-to-br from-blue-50 to-indigo-50 hover:from-blue-100 hover:to-indigo-100 border border-blue-200 rounded-lg transition-all text-center"
        >
          <div class="p-2 bg-blue-100 rounded-lg mb-2 inline-block">
            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
            </svg>
          </div>
          <p class="text-sm font-semibold text-gray-900">Bahan Pokok</p>
        </router-link>
        <router-link
          to="/penggunaan-bahan"
          class="p-4 bg-gradient-to-br from-teal-50 to-cyan-50 hover:from-teal-100 hover:to-cyan-100 border border-teal-200 rounded-lg transition-all text-center"
        >
          <div class="p-2 bg-teal-100 rounded-lg mb-2 inline-block">
            <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
            </svg>
          </div>
          <p class="text-sm font-semibold text-gray-900">Penggunaan Bahan</p>
        </router-link>
        <router-link
          to="/tracking-bahan-menu"
          class="p-4 bg-gradient-to-br from-indigo-50 to-purple-50 hover:from-indigo-100 hover:to-purple-100 border border-indigo-200 rounded-lg transition-all text-center"
        >
          <div class="p-2 bg-indigo-100 rounded-lg mb-2 inline-block">
            <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
            </svg>
          </div>
          <p class="text-sm font-semibold text-gray-900">Tracking Bahan & Menu</p>
        </router-link>
        <router-link
          to="/stocks"
          class="p-4 bg-gradient-to-br from-blue-50 to-indigo-50 hover:from-blue-100 hover:to-indigo-100 border border-blue-200 rounded-lg transition-all text-center"
        >
          <div class="p-2 bg-blue-100 rounded-lg mb-2 inline-block">
            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
            </svg>
          </div>
          <p class="text-sm font-semibold text-gray-900">Kelola Stok</p>
        </router-link>
        <router-link
          to="/daily-cooking"
          class="p-4 bg-gradient-to-br from-green-50 to-emerald-50 hover:from-green-100 hover:to-emerald-100 border border-green-200 rounded-lg transition-all text-center"
        >
          <div class="p-2 bg-green-100 rounded-lg mb-2 inline-block">
            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
            </svg>
          </div>
          <p class="text-sm font-semibold text-gray-900">Record Masak</p>
        </router-link>
        <router-link
          to="/break-loss"
          class="p-4 bg-gradient-to-br from-red-50 to-rose-50 hover:from-red-100 hover:to-rose-100 border border-red-200 rounded-lg transition-all text-center"
        >
          <div class="p-2 bg-red-100 rounded-lg mb-2 inline-block">
            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </div>
          <p class="text-sm font-semibold text-gray-900">Break/Loss</p>
        </router-link>
        <router-link
          to="/bahan-masuk"
          class="p-4 bg-gradient-to-br from-purple-50 to-violet-50 hover:from-purple-100 hover:to-violet-100 border border-purple-200 rounded-lg transition-all text-center"
        >
          <div class="p-2 bg-purple-100 rounded-lg mb-2 inline-block">
            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8 4-8-4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
            </svg>
          </div>
          <p class="text-sm font-semibold text-gray-900">Bahan Masuk</p>
        </router-link>
      </div>
    </div>

    <!-- Recent Stock Movements -->
    <div class="mb-6">
      <h3 class="font-semibold text-gray-900 mb-3">Pergerakan Stok Terbaru</h3>
      <div v-if="statistics.recent_movements && statistics.recent_movements.length > 0" class="space-y-2">
        <AndroidCard
          v-for="movement in statistics.recent_movements"
          :key="movement.id"
          class="p-3"
        >
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm font-medium text-gray-900">{{ movement.raw_material?.name }}</p>
              <p class="text-xs text-gray-500">{{ movement.source }} • {{ formatDate(movement.created_at) }}</p>
            </div>
            <div class="text-right">
              <p class="text-sm font-bold" :class="movement.type === 'in' ? 'text-green-600' : 'text-red-600'">
                {{ movement.type === 'in' ? '+' : '-' }}{{ movement.quantity }} {{ movement.unit }}
              </p>
            </div>
          </div>
        </AndroidCard>
      </div>
      <div v-else class="text-center py-8 text-gray-500 text-sm">
        Tidak ada pergerakan stok terbaru
      </div>
    </div>

    <!-- Recent Purchases (for receiving) -->
    <div class="mb-6">
      <h3 class="font-semibold text-gray-900 mb-3">Pembelian Terbaru (Untuk Diterima)</h3>
      <div v-if="statistics.recent_purchases && statistics.recent_purchases.length > 0" class="space-y-2">
        <AndroidCard
          v-for="purchase in statistics.recent_purchases"
          :key="purchase.id"
          class="p-3"
        >
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm font-medium text-gray-900">{{ purchase.purchase_number }}</p>
              <p class="text-xs text-gray-500">{{ purchase.supplier?.name }} • {{ formatDate(purchase.purchase_date) }}</p>
            </div>
            <div class="text-right">
              <p class="text-sm font-bold">{{ formatCurrency(purchase.total_amount) }}</p>
              <span class="text-xs px-2 py-1 rounded-full" :class="getStatusClass(purchase.status)">
                {{ purchase.status }}
              </span>
            </div>
          </div>
        </AndroidCard>
      </div>
      <div v-else class="text-center py-8 text-gray-500 text-sm">
        Tidak ada pembelian terbaru
      </div>
    </div>

    <!-- Loading Overlay -->
    <div v-if="loading" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
      <div class="bg-white rounded-lg p-6">
        <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
        <p class="mt-2 text-sm text-gray-600">Memuat data...</p>
      </div>
    </div>

    <!-- Detail Modal -->
    <AndroidModal
      v-model="showDetailModal"
      :title="detailData ? `Detail Menu - ${detailData.category_label}` : 'Detail Menu'"
      size="lg"
    >
      <div v-if="loadingDetail" class="text-center py-8">
        <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
        <p class="mt-2 text-sm text-gray-600">Memuat detail...</p>
      </div>

      <div v-else-if="detailData" class="space-y-4">
        <!-- Info Header -->
        <div class="p-4 bg-blue-50 rounded-lg border border-blue-200">
          <div class="grid grid-cols-2 gap-4">
            <div>
              <p class="text-xs text-gray-600 mb-1">Tanggal</p>
              <p class="text-sm font-semibold text-gray-900">{{ detailData.formatted_date }}</p>
            </div>
            <div>
              <p class="text-xs text-gray-600 mb-1">Total Porsi</p>
              <p class="text-2xl font-bold text-blue-600">{{ detailData.porsi }} porsi</p>
            </div>
          </div>
        </div>

        <!-- Menu yang Didapat -->
        <div>
          <h4 class="text-sm font-semibold text-gray-900 mb-3 flex items-center gap-2">
            <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
            </svg>
            Menu yang Didapat
          </h4>
          <div class="space-y-2">
            <div v-if="detailData.menus.main" class="p-3 bg-blue-50 rounded-lg border border-blue-200">
              <p class="text-xs font-medium text-blue-900 mb-1">Menu Utama</p>
              <p class="text-sm text-gray-900">{{ detailData.menus.main.name }}</p>
              <p v-if="detailData.menus.main.description" class="text-xs text-gray-600 mt-1">{{ detailData.menus.main.description }}</p>
            </div>
            <div v-if="detailData.menus.side" class="p-3 bg-teal-50 rounded-lg border border-teal-200">
              <p class="text-xs font-medium text-teal-900 mb-1">Sayur/Pelengkap</p>
              <p class="text-sm text-gray-900">{{ detailData.menus.side.name }}</p>
              <p v-if="detailData.menus.side.description" class="text-xs text-gray-600 mt-1">{{ detailData.menus.side.description }}</p>
            </div>
            <div v-if="detailData.menus.fruit" class="p-3 bg-green-50 rounded-lg border border-green-200">
              <p class="text-xs font-medium text-green-900 mb-1">Buah/Pelengkap</p>
              <p class="text-sm text-gray-900">{{ detailData.menus.fruit.name }}</p>
              <p v-if="detailData.menus.fruit.description" class="text-xs text-gray-600 mt-1">{{ detailData.menus.fruit.description }}</p>
            </div>
            <div v-if="detailData.menus.drink" class="p-3 bg-purple-50 rounded-lg border border-purple-200">
              <p class="text-xs font-medium text-purple-900 mb-1">Minuman</p>
              <p class="text-sm text-gray-900">{{ detailData.menus.drink.name }}</p>
              <p v-if="detailData.menus.drink.description" class="text-xs text-gray-600 mt-1">{{ detailData.menus.drink.description }}</p>
            </div>
            <div v-if="!detailData.menus.main && !detailData.menus.side && !detailData.menus.fruit && !detailData.menus.drink" class="text-center py-4 text-gray-500 text-sm">
              Tidak ada menu yang ditetapkan
            </div>
          </div>
        </div>

        <!-- Bahan Pokok -->
        <div>
          <h4 class="text-sm font-semibold text-gray-900 mb-3 flex items-center gap-2">
            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
            </svg>
            Bahan Pokok (per porsi)
          </h4>
          <div v-if="detailData.bahan_pokok && detailData.bahan_pokok.length > 0" class="space-y-2">
            <div
              v-for="(bahan, index) in detailData.bahan_pokok"
              :key="index"
              class="p-3 bg-blue-50 rounded-lg border-l-4 border-blue-500"
            >
              <div class="flex items-start justify-between">
                <div class="flex-1">
                  <p class="text-sm font-medium text-gray-900">{{ bahan.name }}</p>
                  <p class="text-xs text-gray-600 mt-1">
                    <span class="font-medium">{{ formatNumber(bahan.quantity_per_portion) }} {{ bahan.unit }}</span>
                    <span class="mx-2">•</span>
                    <span>{{ bahan.recipe_type }}</span>
                  </p>
                  <p v-if="bahan.notes" class="text-xs text-gray-500 mt-1">{{ bahan.notes }}</p>
                </div>
              </div>
            </div>
          </div>
          <div v-else class="text-center py-4 text-gray-500 text-sm bg-gray-50 rounded-lg">
            Tidak ada bahan pokok
          </div>
        </div>

        <!-- Bahan Masak -->
        <div>
          <h4 class="text-sm font-semibold text-gray-900 mb-3 flex items-center gap-2">
            <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
            </svg>
            Bahan Masak (per porsi)
          </h4>
          <div v-if="detailData.bahan_masak && detailData.bahan_masak.length > 0" class="space-y-2">
            <div
              v-for="(bahan, index) in detailData.bahan_masak"
              :key="index"
              class="p-3 bg-teal-50 rounded-lg border-l-4 border-teal-500"
            >
              <div class="flex items-start justify-between">
                <div class="flex-1">
                  <p class="text-sm font-medium text-gray-900">{{ bahan.name }}</p>
                  <p class="text-xs text-gray-600 mt-1">
                    <span class="font-medium">{{ formatNumber(bahan.quantity_per_portion) }} {{ bahan.unit }}</span>
                    <span class="mx-2">•</span>
                    <span>{{ bahan.recipe_type }}</span>
                  </p>
                  <p v-if="bahan.notes" class="text-xs text-gray-500 mt-1">{{ bahan.notes }}</p>
                </div>
              </div>
            </div>
          </div>
          <div v-else class="text-center py-4 text-gray-500 text-sm bg-gray-50 rounded-lg">
            Tidak ada bahan masak
          </div>
        </div>

        <!-- Notes -->
        <div v-if="detailData.notes" class="p-3 bg-yellow-50 rounded-lg border border-yellow-200">
          <p class="text-xs font-medium text-yellow-900 mb-1">Catatan</p>
          <p class="text-sm text-gray-700">{{ detailData.notes }}</p>
        </div>
      </div>

      <div v-else class="text-center py-8 text-gray-500 text-sm">
        Tidak ada data detail
      </div>
    </AndroidModal>

  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import axios from 'axios';
import AndroidCard from '../components/AndroidCard.vue';
import AndroidButton from '../components/AndroidButton.vue';
import AndroidModal from '../components/AndroidModal.vue';
import { useToastStore } from '../stores/toast';

const router = useRouter();
const toast = useToastStore();

const statistics = ref({});
const loading = ref(false);
const period = ref('week');
const selectedDate = ref(new Date().toISOString().split('T')[0]);
const portionsData = ref(null);
const loadingPortions = ref(false);
const showDetailModal = ref(false);
const detailData = ref(null);
const loadingDetail = ref(false);

const loadStatistics = async () => {
  loading.value = true;
  try {
    const response = await axios.get(`/petugas-dapur/statistics?period=${period.value}`);
    const data = response.data?.data || response.data || {};
    
    // Ensure all expected properties exist with defaults
    statistics.value = {
      today_cooking: data.today_cooking || { total_records: 0, total_portions: 0, planned_portions: 0 },
      stock: data.stock || { total_materials: 0, low_stock: 0, out_of_stock: 0, low_stock_items: [] },
      recent_movements: Array.isArray(data.recent_movements) ? data.recent_movements : [],
      break_loss: data.break_loss || { today: 0, this_week: 0, total_value: 0 },
      recent_purchases: Array.isArray(data.recent_purchases) ? data.recent_purchases : [],
      period: data.period || { type: period.value, start: '', end: '' }
    };
  } catch (error) {
    console.error('Error loading dashboard:', error);
    toast.error('Error', 'Gagal memuat data dashboard');
    // Set empty defaults on error
    statistics.value = {
      today_cooking: { total_records: 0, total_portions: 0, planned_portions: 0 },
      stock: { total_materials: 0, low_stock: 0, out_of_stock: 0, low_stock_items: [] },
      recent_movements: [],
      break_loss: { today: 0, this_week: 0, total_value: 0 },
      recent_purchases: [],
      period: { type: period.value, start: '', end: '' }
    };
  } finally {
    loading.value = false;
  }
};

const formatCurrency = (amount) => {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0
  }).format(amount || 0);
};

const formatDate = (date) => {
  if (!date) return '-';
  try {
    return new Date(date).toLocaleDateString('id-ID', {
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

const getStatusClass = (status) => {
  const classes = {
    'pending': 'bg-yellow-100 text-yellow-700',
    'completed': 'bg-green-100 text-green-700',
    'received': 'bg-blue-100 text-blue-700',
    'cancelled': 'bg-red-100 text-red-700',
  };
  return classes[status?.toLowerCase()] || 'bg-gray-100 text-gray-700';
};

const loadPortionsData = async () => {
  if (!selectedDate.value) return;
  
  loadingPortions.value = true;
  try {
    const response = await axios.get(`/petugas-dapur/portions-by-date?date=${selectedDate.value}`);
    portionsData.value = response.data?.data || response.data || null;
  } catch (error) {
    console.error('Error loading portions data:', error);
    toast.error('Error', 'Gagal memuat data porsi');
    portionsData.value = null;
  } finally {
    loadingPortions.value = false;
  }
};

const viewRecipientDetail = async (recipient) => {
  if (!selectedDate.value || !recipient.category) return;
  
  showDetailModal.value = true;
  loadingDetail.value = true;
  detailData.value = null;
  
  try {
    const response = await axios.get(`/petugas-dapur/recipient-menu-detail`, {
      params: {
        date: selectedDate.value,
        category: recipient.category
      }
    });
    detailData.value = response.data?.data || response.data || null;
  } catch (error) {
    console.error('Error loading recipient detail:', error);
    toast.error('Error', 'Gagal memuat detail menu');
    detailData.value = null;
  } finally {
    loadingDetail.value = false;
  }
};

const formatNumber = (num) => {
  return new Intl.NumberFormat('id-ID', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2
  }).format(num || 0);
};

onMounted(() => {
  loadStatistics();
});
</script>
