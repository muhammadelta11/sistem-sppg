<template>
  <div class="p-4 space-y-6">
    <div class="mb-6">
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-900">Permintaan Bahan</h1>
          <p class="text-sm text-gray-600 mt-1">Lihat bahan yang diminta per tanggal</p>
        </div>
        <button
          @click="$router.push({ name: 'admin-dashboard' })"
          class="flex items-center gap-2 px-4 py-2 text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-lg transition"
        >
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
          </svg>
          Kembali
        </button>
      </div>
    </div>

    <!-- Date Filter -->
    <AndroidCard class="p-4">
      <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700 mb-2">Filter Tanggal (Opsional)</label>
        <div class="flex gap-2">
          <input
            type="date"
            v-model="selectedDate"
            @change="loadPermintaanBahan"
            class="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
          />
          <button
            v-if="selectedDate"
            @click="clearFilter"
            class="px-4 py-2 text-sm text-blue-600 hover:text-blue-800 hover:bg-blue-50 rounded-lg transition"
          >
            Hapus Filter
          </button>
        </div>
        <p class="text-xs text-gray-500 mt-1">
          {{ selectedDate ? 'Menampilkan data untuk tanggal yang dipilih' : 'Menampilkan semua data permintaan' }}
        </p>
      </div>
    </AndroidCard>

    <!-- Permintaan Bahan List -->
    <div v-if="loading" class="text-center py-12">
      <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
      <p class="mt-2 text-sm text-gray-600">Memuat data...</p>
    </div>

    <div v-else-if="permintaanData" class="space-y-4">
      <!-- Info Card -->
      <AndroidCard class="p-4 bg-blue-50 border-blue-200">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-sm text-gray-600 mb-1">
              {{ selectedDate ? 'Tanggal' : 'Semua Data' }}
            </p>
            <p class="text-lg font-semibold text-gray-900">
              {{ selectedDate ? permintaanData.formatted_date : 'Semua Permintaan Bahan' }}
            </p>
          </div>
          <div class="text-right">
            <p class="text-sm text-gray-600 mb-1">Total Permintaan</p>
            <p class="text-2xl font-bold text-blue-600">{{ permintaanData.total || 0 }}</p>
          </div>
        </div>
      </AndroidCard>

      <!-- Pengajuan dari Ahli Gizi -->
      <div v-if="permintaanData.ajukan_ahli_gizi && permintaanData.ajukan_ahli_gizi.length > 0">
        <h3 class="text-lg font-semibold text-gray-900 mb-3">Pengajuan dari Ahli Gizi</h3>
        <div class="space-y-3">
          <div
            v-for="(ajukan, index) in permintaanData.ajukan_ahli_gizi"
            :key="index"
            @click="openDetailModal(ajukan)"
            class="cursor-pointer"
          >
          <AndroidCard
            class="p-4 hover:bg-gray-50 transition-colors border-l-4 border-purple-500"
          >
            <div class="flex items-start justify-between">
              <div class="flex items-center gap-3 flex-1">
                <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center flex-shrink-0">
                  <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                  </svg>
                </div>
                <div class="flex-1 min-w-0">
                  <p class="text-base font-semibold text-gray-900">{{ ajukan.formatted_date }}</p>
                  <p class="text-xs text-gray-500 mt-1">Klik untuk melihat detail lengkap</p>
                  
                  <!-- Penerima -->
                  <div v-if="ajukan.recipients && ajukan.recipients.length > 0" class="mt-2">
                    <p class="text-xs font-medium text-gray-700 mb-1">Penerima:</p>
                    <div class="flex flex-wrap gap-2">
                      <span
                        v-for="(recipient, recIndex) in ajukan.recipients"
                        :key="recIndex"
                        class="px-2 py-0.5 text-xs bg-gray-100 text-gray-700 rounded"
                      >
                        {{ recipient.category_label }}: {{ recipient.porsi }} porsi
                      </span>
                    </div>
                  </div>
                  
                  <!-- Total Porsi -->
                  <div class="mt-2 flex items-center gap-2 flex-wrap">
                    <span class="px-2 py-0.5 text-xs rounded-full bg-purple-100 text-purple-700">
                      Total: {{ ajukan.total_porsi }} porsi
                    </span>
                    <!-- Status untuk Dapur -->
                   <span class="px-2 py-0.5 text-xs rounded-full" :class="getStatusClass(ajukan.status)">
                      Status: {{ getStatusLabel(ajukan.status) }}
                    </span> 
                    <br/>
                    <!-- Status untuk Admin SPPG -->
                    <span class="px-2 py-0.5 text-xs rounded-full" :class="getStatusClass(ajukan.admin_status)">
                      Admin: {{ getStatusLabel(ajukan.admin_status) }}
                    </span>
                  </div>
                </div>
              </div>
              <div class="flex items-center gap-2">
                <button
                  @click.stop="deleteAjukanBahan(ajukan)"
                  :disabled="deleting === ajukan.id"
                  class="px-3 py-1.5 text-xs font-medium text-red-600 bg-red-50 hover:bg-red-100 rounded-lg transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                >
                  <span v-if="deleting === ajukan.id">Menghapus...</span>
                  <span v-else>Hapus</span>
                </button>
                <svg class="w-5 h-5 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
              </div>
            </div>
          </AndroidCard>
          </div>
        </div>
      </div>

      <!-- Pengajuan dari Pihak Dapur -->
      <div v-if="permintaanData.bahan && permintaanData.bahan.length > 0" class="mt-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-3">Pengajuan dari Pihak Dapur</h3>
        <div class="space-y-3">
          <AndroidCard
            v-for="(item, index) in permintaanData.bahan"
            :key="index"
            class="p-4 hover:bg-gray-50 transition-colors"
          >
            <div class="flex items-start justify-between mb-3">
              <div class="flex items-center gap-3 flex-1">
                <div class="w-12 h-12 bg-indigo-100 rounded-full flex items-center justify-center flex-shrink-0">
                  <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                  </svg>
                </div>
                <div class="flex-1 min-w-0">
                  <p class="text-base font-semibold text-gray-900">{{ item.nama_bahan }}</p>
                  <div class="flex items-center gap-2 mt-1">
                    <span class="px-2 py-0.5 text-xs rounded-full" :class="getTipeRequestClass(item.tipe_request)">
                      {{ item.tipe_request === 'bahan_lama' ? 'Bahan Lama' : 'Bahan Baru' }}
                    </span>
                    <span class="px-2 py-0.5 text-xs rounded-full" :class="getStatusClass(item.status)">
                      {{ getStatusLabel(item.status) }}
                    </span>
                    <span class="text-xs text-gray-500">
                      {{ item.count }} permintaan
                    </span>
                  </div>
                </div>
              </div>
            </div>

            <!-- Detail Requests -->
            <div v-if="item.requests && item.requests.length > 0" class="mt-3 pt-3 border-t border-gray-200">
              <p class="text-xs font-medium text-gray-700 mb-2">Detail Permintaan:</p>
              <div class="space-y-2">
                <div
                  v-for="(req, reqIndex) in item.requests"
                  :key="reqIndex"
                  class="p-2 bg-gray-50 rounded text-xs"
                >
                  <div class="flex items-center justify-between">
                    <div>
                      <p class="text-gray-900 font-medium">
                        {{ formatDateTime(req.created_at) }}
                      </p>
                      <p v-if="req.creator" class="text-gray-600 mt-0.5">
                        Oleh: {{ req.creator }}
                      </p>
                      <p v-if="req.catatan" class="text-gray-600 mt-1">
                        {{ req.catatan }}
                      </p>
                    </div>
                    <span class="px-2 py-0.5 text-xs rounded-full ml-2" :class="getStatusClass(req.status)">
                      {{ getStatusLabel(req.status) }}
                    </span>
                  </div>
                </div>
              </div>
            </div>
          </AndroidCard>
        </div>
      </div>

      <div v-else-if="(!permintaanData.ajukan_ahli_gizi || permintaanData.ajukan_ahli_gizi.length === 0) && (!permintaanData.bahan || permintaanData.bahan.length === 0)" class="text-center py-12">
        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
          <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
          </svg>
        </div>
        <p class="text-gray-500 text-sm">Tidak ada permintaan bahan pada tanggal ini</p>
      </div>
    </div>

    <div v-else class="text-center py-12">
      <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
        </svg>
      </div>
      <p class="text-gray-500 text-sm">Pilih tanggal untuk melihat permintaan bahan</p>
    </div>

    <!-- Modal Preview Detail (seperti di Ahli Gizi) -->
    <AndroidModal
      v-model="showDetailModal"
      :title="detailData ? `Preview - ${detailData.formatted_date}` : 'Preview Data'"
      size="lg"
    >
      <div v-if="loadingDetail" class="text-center py-8">
        <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
        <p class="mt-2 text-sm text-gray-600">Memuat detail...</p>
      </div>

      <div v-else-if="detailData" class="space-y-4">
        <div class="p-4 bg-yellow-50 rounded-lg border border-yellow-200">
          <div class="flex items-start gap-3">
            <svg class="w-5 h-5 text-yellow-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
            <div>
              <p class="text-sm font-medium text-yellow-900 mb-1">Preview Data Sebelum Memilih Bahan</p>
              <p class="text-sm text-yellow-800">
                Lihat detail lengkap menu dan bahan per porsi di bawah ini.
              </p>
            </div>
          </div>
        </div>

        <!-- Total Porsi -->
        <div class="p-4 bg-blue-50 rounded-lg border border-blue-200">
          <div class="flex items-center justify-between">
            <p class="text-sm text-gray-600">Total Porsi</p>
            <p class="text-2xl font-bold text-blue-600">{{ detailData.total_porsi || 0 }} porsi</p>
          </div>
        </div>

        <!-- Penerima -->
        <div>
          <h4 class="text-sm font-semibold text-gray-900 mb-3">Penerima</h4>
          <div class="space-y-2">
            <div
              v-for="(recipient, index) in detailData.recipients"
              :key="index"
              class="p-3 bg-gray-50 rounded-lg border border-gray-200"
            >
              <div class="flex items-center justify-between">
                <div>
                  <p class="text-sm font-medium text-gray-900">{{ recipient.category_label }}</p>
                  <p class="text-xs text-gray-600 mt-1">{{ recipient.porsi }} porsi</p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Menu & Bahan per Porsi -->
        <div>
          <h4 class="text-sm font-semibold text-gray-900 mb-3">Menu & Bahan per Porsi</h4>
          <div class="space-y-4">
            <div
              v-for="(recipient, index) in detailData.recipients"
              :key="index"
              class="p-4 bg-indigo-50 rounded-lg border border-indigo-200"
            >
              <div class="mb-3">
                <p class="text-sm font-semibold text-indigo-900">{{ recipient.category_label }}</p>
                <p class="text-xs text-gray-600 mt-1">{{ recipient.porsi }} porsi</p>
              </div>
              
              <div class="space-y-3">
                <!-- Menu Utama -->
                <div v-if="recipient.menus.main" class="bg-white rounded-lg p-3 border border-blue-200">
                  <p class="text-sm font-medium text-gray-900 mb-2">Menu Utama: {{ recipient.menus.main.name }}</p>
                  
                  <div v-if="recipient.menus.main.bahan_pokok && recipient.menus.main.bahan_pokok.length > 0" class="mb-2">
                    <p class="text-xs font-medium text-blue-700 mb-1">Bahan Pokok:</p>
                    <div class="space-y-1">
                      <div
                        v-for="(bahan, idx) in recipient.menus.main.bahan_pokok"
                        :key="idx"
                        class="text-xs text-gray-700 pl-2"
                      >
                        • {{ bahan.name }}: {{ formatNumber(bahan.quantity_per_portion) }} {{ bahan.unit }} / porsi
                      </div>
                    </div>
                  </div>
                  
                  <div v-if="recipient.menus.main.bahan_masak && recipient.menus.main.bahan_masak.length > 0">
                    <p class="text-xs font-medium text-teal-700 mb-1">Bahan Masak:</p>
                    <div class="space-y-1">
                      <div
                        v-for="(bahan, idx) in recipient.menus.main.bahan_masak"
                        :key="idx"
                        class="text-xs text-gray-700 pl-2"
                      >
                        • {{ bahan.name }}: {{ formatNumber(bahan.quantity_per_portion) }} {{ bahan.unit }} / porsi
                      </div>
                    </div>
                  </div>
                </div>
                
                <!-- Menu Sayur/Pelengkap -->
                <div v-if="recipient.menus.side" class="bg-white rounded-lg p-3 border border-green-200">
                  <p class="text-sm font-medium text-gray-900 mb-2">Sayur/Pelengkap: {{ recipient.menus.side.name }}</p>
                  
                  <div v-if="recipient.menus.side.bahan_pokok && recipient.menus.side.bahan_pokok.length > 0" class="mb-2">
                    <p class="text-xs font-medium text-blue-700 mb-1">Bahan Pokok:</p>
                    <div class="space-y-1">
                      <div
                        v-for="(bahan, idx) in recipient.menus.side.bahan_pokok"
                        :key="idx"
                        class="text-xs text-gray-700 pl-2"
                      >
                        • {{ bahan.name }}: {{ formatNumber(bahan.quantity_per_portion) }} {{ bahan.unit }} / porsi
                      </div>
                    </div>
                  </div>
                  
                  <div v-if="recipient.menus.side.bahan_masak && recipient.menus.side.bahan_masak.length > 0">
                    <p class="text-xs font-medium text-teal-700 mb-1">Bahan Masak:</p>
                    <div class="space-y-1">
                      <div
                        v-for="(bahan, idx) in recipient.menus.side.bahan_masak"
                        :key="idx"
                        class="text-xs text-gray-700 pl-2"
                      >
                        • {{ bahan.name }}: {{ formatNumber(bahan.quantity_per_portion) }} {{ bahan.unit }} / porsi
                      </div>
                    </div>
                  </div>
                </div>
                
                <!-- Menu Buah/Pelengkap -->
                <div v-if="recipient.menus.fruit" class="bg-white rounded-lg p-3 border border-yellow-200">
                  <p class="text-sm font-medium text-gray-900 mb-2">Buah/Pelengkap: {{ recipient.menus.fruit.name }}</p>
                  
                  <div v-if="recipient.menus.fruit.bahan_pokok && recipient.menus.fruit.bahan_pokok.length > 0" class="mb-2">
                    <p class="text-xs font-medium text-blue-700 mb-1">Bahan Pokok:</p>
                    <div class="space-y-1">
                      <div
                        v-for="(bahan, idx) in recipient.menus.fruit.bahan_pokok"
                        :key="idx"
                        class="text-xs text-gray-700 pl-2"
                      >
                        • {{ bahan.name }}: {{ formatNumber(bahan.quantity_per_portion) }} {{ bahan.unit }} / porsi
                      </div>
                    </div>
                  </div>
                  
                  <div v-if="recipient.menus.fruit.bahan_masak && recipient.menus.fruit.bahan_masak.length > 0">
                    <p class="text-xs font-medium text-teal-700 mb-1">Bahan Masak:</p>
                    <div class="space-y-1">
                      <div
                        v-for="(bahan, idx) in recipient.menus.fruit.bahan_masak"
                        :key="idx"
                        class="text-xs text-gray-700 pl-2"
                      >
                        • {{ bahan.name }}: {{ formatNumber(bahan.quantity_per_portion) }} {{ bahan.unit }} / porsi
                      </div>
                    </div>
                  </div>
                </div>
                
                <!-- Menu Minuman -->
                <div v-if="recipient.menus.drink" class="bg-white rounded-lg p-3 border border-purple-200">
                  <p class="text-sm font-medium text-gray-900 mb-2">Minuman: {{ recipient.menus.drink.name }}</p>
                  
                  <div v-if="recipient.menus.drink.bahan_pokok && recipient.menus.drink.bahan_pokok.length > 0" class="mb-2">
                    <p class="text-xs font-medium text-blue-700 mb-1">Bahan Pokok:</p>
                    <div class="space-y-1">
                      <div
                        v-for="(bahan, idx) in recipient.menus.drink.bahan_pokok"
                        :key="idx"
                        class="text-xs text-gray-700 pl-2"
                      >
                        • {{ bahan.name }}: {{ formatNumber(bahan.quantity_per_portion) }} {{ bahan.unit }} / porsi
                      </div>
                    </div>
                  </div>
                  
                  <div v-if="recipient.menus.drink.bahan_masak && recipient.menus.drink.bahan_masak.length > 0">
                    <p class="text-xs font-medium text-teal-700 mb-1">Bahan Masak:</p>
                    <div class="space-y-1">
                      <div
                        v-for="(bahan, idx) in recipient.menus.drink.bahan_masak"
                        :key="idx"
                        class="text-xs text-gray-700 pl-2"
                      >
                        • {{ bahan.name }}: {{ formatNumber(bahan.quantity_per_portion) }} {{ bahan.unit }} / porsi
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Bahan Pokok Total -->
        <div>
          <h4 class="text-sm font-semibold text-gray-900 mb-3">Bahan Pokok (Total)</h4>
          <div v-if="detailData.bahan_pokok && detailData.bahan_pokok.length > 0" class="space-y-2">
            <div
              v-for="(bahan, index) in detailData.bahan_pokok"
              :key="index"
              class="p-3 bg-blue-50 rounded-lg border border-blue-200"
            >
              <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-gray-900">{{ bahan.name || bahan }}</p>
                <p class="text-sm font-semibold text-blue-600">
                  {{ formatNumber(bahan.total_quantity || 0) }} {{ bahan.unit || '' }}
                </p>
              </div>
            </div>
          </div>
          <p v-else class="text-sm text-gray-500">Tidak ada bahan pokok</p>
        </div>

        <!-- Bahan Masak Total -->
        <div>
          <h4 class="text-sm font-semibold text-gray-900 mb-3">Bahan Masak (Total)</h4>
          <div v-if="detailData.bahan_masak && detailData.bahan_masak.length > 0" class="space-y-2">
            <div
              v-for="(bahan, index) in detailData.bahan_masak"
              :key="index"
              class="p-3 bg-teal-50 rounded-lg border border-teal-200"
            >
              <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-gray-900">{{ bahan.name || bahan }}</p>
                <p class="text-sm font-semibold text-teal-600">
                  {{ formatNumber(bahan.total_quantity || 0) }} {{ bahan.unit || '' }}
                </p>
              </div>
            </div>
          </div>
          <p v-else class="text-sm text-gray-500">Tidak ada bahan masak</p>
        </div>
      </div>

      <div v-else class="text-center py-8 text-gray-500 text-sm">
        Tidak ada data untuk preview
      </div>

      <template #footer>
        <AndroidButton variant="outline" @click="closeDetailModal">
          Tutup
        </AndroidButton>
        <AndroidButton @click="openPilihBahanModal" :disabled="!detailData">
          Pilih Bahan untuk Pembelanjaan
        </AndroidButton>
      </template>
    </AndroidModal>

    <!-- Modal Pilih Bahan untuk Pembelanjaan -->
    <AndroidModal
      v-model="showPilihBahanModal"
      :title="detailData ? `Pilih Bahan - ${detailData.formatted_date}` : 'Pilih Bahan'"
      size="lg"
    >
      <div v-if="detailData" class="space-y-4">
        <!-- Bahan Pokok -->
        <div>
          <div class="flex items-center justify-between mb-3">
            <h4 class="text-sm font-semibold text-gray-900">Bahan Pokok (Total)</h4>
            <button
              @click="selectAllBahanPokok"
              class="text-xs text-blue-600 hover:text-blue-800"
            >
              Pilih Semua
            </button>
          </div>
          <div v-if="detailData.bahan_pokok && detailData.bahan_pokok.length > 0" class="space-y-2">
            <label
              v-for="(bahan, index) in detailData.bahan_pokok"
              :key="index"
              class="flex items-center justify-between p-3 bg-gray-50 rounded-lg border border-gray-200 hover:bg-gray-100 cursor-pointer"
            >
              <div class="flex items-center flex-1">
                <input
                  type="checkbox"
                  :value="bahan"
                  v-model="selectedBahanPokok"
                  class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
                />
                <span class="ml-3 text-sm text-gray-900">{{ bahan.name || bahan }}</span>
              </div>
              <span class="text-sm font-semibold text-blue-600 ml-3">
                {{ formatNumber(bahan.total_quantity || 0) }} {{ bahan.unit || '' }}
              </span>
            </label>
          </div>
          <p v-else class="text-sm text-gray-500">Tidak ada bahan pokok</p>
        </div>

        <!-- Bahan Masak -->
        <div>
          <div class="flex items-center justify-between mb-3">
            <h4 class="text-sm font-semibold text-gray-900">Bahan Masak (Total)</h4>
            <button
              @click="selectAllBahanMasak"
              class="text-xs text-blue-600 hover:text-blue-800"
            >
              Pilih Semua
            </button>
          </div>
          <div v-if="detailData.bahan_masak && detailData.bahan_masak.length > 0" class="space-y-2">
            <label
              v-for="(bahan, index) in detailData.bahan_masak"
              :key="index"
              class="flex items-center justify-between p-3 bg-gray-50 rounded-lg border border-gray-200 hover:bg-gray-100 cursor-pointer"
            >
              <div class="flex items-center flex-1">
                <input
                  type="checkbox"
                  :value="bahan"
                  v-model="selectedBahanMasak"
                  class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
                />
                <span class="ml-3 text-sm text-gray-900">{{ bahan.name || bahan }}</span>
              </div>
              <span class="text-sm font-semibold text-teal-600 ml-3">
                {{ formatNumber(bahan.total_quantity || 0) }} {{ bahan.unit || '' }}
              </span>
            </label>
          </div>
          <p v-else class="text-sm text-gray-500">Tidak ada bahan masak</p>
        </div>

        <!-- Catatan -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Catatan (Opsional)</label>
          <textarea
            v-model="pembelanjaanCatatan"
            rows="3"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
            placeholder="Tambahkan catatan jika diperlukan..."
          ></textarea>
        </div>
      </div>

      <template #footer>
        <AndroidButton variant="outline" @click="closePilihBahanModal" :disabled="saving">
          Batal
        </AndroidButton>
        <AndroidButton @click="savePembelanjaan" :disabled="saving || (!selectedBahanPokok.length && !selectedBahanMasak.length)">
          <span v-if="saving">Menyimpan...</span>
          <span v-else>Simpan ke Pembelanjaan</span>
        </AndroidButton>
      </template>
    </AndroidModal>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import AndroidCard from '../components/AndroidCard.vue';
import AndroidModal from '../components/AndroidModal.vue';
import AndroidButton from '../components/AndroidButton.vue';
import { useToastStore } from '../stores/toast';

const toast = useToastStore();

const selectedDate = ref('');
const permintaanData = ref(null);
const loading = ref(false);
const showDetailModal = ref(false);
const showPilihBahanModal = ref(false);
const selectedAjukan = ref(null);
const detailData = ref(null);
const loadingDetail = ref(false);
const selectedBahanPokok = ref([]);
const selectedBahanMasak = ref([]);
const pembelanjaanCatatan = ref('');
const saving = ref(false);
const deleting = ref(null);

const loadPermintaanBahan = async () => {
  loading.value = true;
  try {
    const url = selectedDate.value 
      ? `/request-bahan-dapur/by-date?date=${selectedDate.value}`
      : '/request-bahan-dapur/by-date';
    const response = await axios.get(url);
    permintaanData.value = response.data?.data || response.data || null;
    // Debug: log data untuk melihat admin_status
    if (permintaanData.value?.ajukan_ahli_gizi) {
      console.log('Ajukan data:', permintaanData.value.ajukan_ahli_gizi);
      permintaanData.value.ajukan_ahli_gizi.forEach((ajukan, idx) => {
        console.log(`Ajukan ${idx}: status=${ajukan.status}, admin_status=${ajukan.admin_status}`);
      });
    }
  } catch (error) {
    console.error('Error loading permintaan bahan:', error);
    toast.error('Error', 'Gagal memuat data permintaan bahan');
    permintaanData.value = null;
  } finally {
    loading.value = false;
  }
};

const clearFilter = () => {
  selectedDate.value = '';
  loadPermintaanBahan();
};

const getTipeRequestClass = (tipe) => {
  return tipe === 'bahan_lama' 
    ? 'bg-blue-100 text-blue-700' 
    : 'bg-green-100 text-green-700';
};

const getStatusClass = (status) => {
  const classes = {
    'pengajuan': 'bg-purple-100 text-purple-700',
    'pending': 'bg-yellow-100 text-yellow-700',
    'diproses': 'bg-blue-100 text-blue-700',
    'diterima': 'bg-green-100 text-green-700',
    'ditolak': 'bg-red-100 text-red-700',
  };
  return classes[status] || 'bg-gray-100 text-gray-700';
};

const getStatusLabel = (status) => {
  const labels = {
    'pengajuan': 'Pengajuan',
    'pending': 'Pending',
    'diproses': 'Diproses',
    'diterima': 'Diterima',
    'ditolak': 'Ditolak',
  };
  return labels[status] || status;
};

const formatDateTime = (dateString) => {
  if (!dateString) return '-';
  try {
    return new Date(dateString).toLocaleString('id-ID', {
      day: 'numeric',
      month: 'short',
      year: 'numeric',
      hour: '2-digit',
      minute: '2-digit'
    });
  } catch (e) {
    return dateString;
  }
};

const openDetailModal = async (ajukan) => {
  console.log('Opening detail modal for:', ajukan);
  console.log('Current showDetailModal value:', showDetailModal.value);
  
  selectedAjukan.value = ajukan;
  selectedBahanPokok.value = [];
  selectedBahanMasak.value = [];
  pembelanjaanCatatan.value = '';
  detailData.value = null;
  
  // Set modal visible first
  showDetailModal.value = true;
  console.log('After setting showDetailModal.value = true:', showDetailModal.value);
  
  // Fetch detail data
  if (ajukan.menu_date) {
    loadingDetail.value = true;
    try {
      const response = await axios.get(`/daily-menu-details/ajukan-detail?date=${ajukan.menu_date}`);
      console.log('Detail response:', response.data);
      detailData.value = response.data?.data || response.data || null;
    } catch (error) {
      console.error('Error loading detail:', error);
      toast.error('Error', error.response?.data?.message || 'Gagal memuat detail');
      // Fallback to existing data
      detailData.value = {
        formatted_date: ajukan.formatted_date,
        total_porsi: ajukan.total_porsi,
        recipients: ajukan.recipients || [],
        bahan_pokok: ajukan.bahan_pokok || [],
        bahan_masak: ajukan.bahan_masak || [],
      };
    } finally {
      loadingDetail.value = false;
    }
  } else {
    // If no menu_date, use existing data
    detailData.value = {
      formatted_date: ajukan.formatted_date,
      total_porsi: ajukan.total_porsi,
      recipients: ajukan.recipients || [],
      bahan_pokok: ajukan.bahan_pokok || [],
      bahan_masak: ajukan.bahan_masak || [],
    };
  }
};

const closeDetailModal = () => {
  showDetailModal.value = false;
  selectedAjukan.value = null;
  detailData.value = null;
};

const openPilihBahanModal = () => {
  showDetailModal.value = false;
  showPilihBahanModal.value = true;
  selectedBahanPokok.value = [];
  selectedBahanMasak.value = [];
  pembelanjaanCatatan.value = '';
};

const closePilihBahanModal = () => {
  showPilihBahanModal.value = false;
  selectedBahanPokok.value = [];
  selectedBahanMasak.value = [];
  pembelanjaanCatatan.value = '';
};

const formatNumber = (num) => {
  return new Intl.NumberFormat('id-ID', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2
  }).format(num || 0);
};

const selectAllBahanPokok = () => {
  if (detailData.value && detailData.value.bahan_pokok) {
    if (selectedBahanPokok.value.length === detailData.value.bahan_pokok.length) {
      selectedBahanPokok.value = [];
    } else {
      selectedBahanPokok.value = [...detailData.value.bahan_pokok];
    }
  }
};

const selectAllBahanMasak = () => {
  if (detailData.value && detailData.value.bahan_masak) {
    if (selectedBahanMasak.value.length === detailData.value.bahan_masak.length) {
      selectedBahanMasak.value = [];
    } else {
      selectedBahanMasak.value = [...detailData.value.bahan_masak];
    }
  }
};

const savePembelanjaan = async () => {
  if (!selectedAjukan.value) return;
  if (!selectedBahanPokok.value.length && !selectedBahanMasak.value.length) {
    toast.error('Error', 'Pilih minimal satu bahan');
    return;
  }

  saving.value = true;
  try {
    const response = await axios.post('/pembelanjaan', {
      ajukan_bahan_id: selectedAjukan.value.id,
      menu_date: selectedAjukan.value.menu_date,
      bahan_pokok_selected: selectedBahanPokok.value,
      bahan_masak_selected: selectedBahanMasak.value,
      catatan: pembelanjaanCatatan.value,
    });
    toast.success('Berhasil', 'Bahan berhasil ditambahkan ke Pembelanjaan');
    closePilihBahanModal();
    await loadPermintaanBahan();
  } catch (error) {
    console.error('Error saving pembelanjaan:', error);
    toast.error('Error', error.response?.data?.message || 'Gagal menyimpan pembelanjaan');
  } finally {
    saving.value = false;
  }
};

const deleteAjukanBahan = async (ajukan) => {
  if (!ajukan || !ajukan.id) return;
  
  if (!confirm('Yakin ingin menghapus pengajuan bahan ini?')) return;
  
  deleting.value = ajukan.id;
  try {
    await axios.delete(`/ajukan-bahan/${ajukan.id}`);
    toast.success('Berhasil', 'Pengajuan bahan berhasil dihapus');
    await loadPermintaanBahan();
  } catch (error) {
    console.error('Error deleting ajukan bahan:', error);
    toast.error('Error', error.response?.data?.message || 'Gagal menghapus pengajuan bahan');
  } finally {
    deleting.value = null;
  }
};

onMounted(() => {
  loadPermintaanBahan();
});
</script>

