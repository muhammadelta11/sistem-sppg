<template>
  <div class="space-y-4">
    <!-- Loading -->
    <div v-if="loading" class="text-center py-12">
      <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
      <p class="mt-2 text-sm text-gray-600">Memuat data...</p>
    </div>

    <!-- List Tanggal -->
    <div v-else-if="dates && dates.length > 0" class="space-y-3">
      <AndroidCard
        v-for="(dateItem, index) in dates"
        :key="index"
        class="p-4 hover:bg-gray-50 transition-colors"
      >
        <div class="flex items-center justify-between">
          <div class="flex items-center gap-4 flex-1 cursor-pointer" @click="viewDetail(dateItem.date)">
            <div class="w-12 h-12 rounded-full flex items-center justify-center" :class="dateItem.is_today ? 'bg-blue-100' : 'bg-gray-100'">
              <svg class="w-6 h-6" :class="dateItem.is_today ? 'text-blue-600' : 'text-gray-600'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
              </svg>
            </div>
            <div class="flex-1">
              <p class="text-sm font-semibold text-gray-900">{{ dateItem.formatted_date }}</p>
              <p v-if="dateItem.is_today" class="text-xs text-blue-600 font-medium">Hari Ini</p>
            </div>
          </div>
          <AndroidButton
            @click="openPreviewModal(dateItem.date)"
            :disabled="submitting"
            variant="primary"
            size="sm"
          >
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Ajukan ke Admin
          </AndroidButton>
        </div>
      </AndroidCard>
    </div>

    <div v-else class="text-center py-12">
      <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
        </svg>
      </div>
      <p class="text-gray-500 text-sm">Belum ada menu harian yang dibuat</p>
    </div>

    <!-- Preview Modal (Before Submit) -->
    <AndroidModal
      v-model="showPreviewModal"
      :title="previewData ? `Preview - ${previewData.formatted_date}` : 'Preview Data'"
      size="lg"
    >
      <div v-if="loadingPreview" class="text-center py-8">
        <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
        <p class="mt-2 text-sm text-gray-600">Memuat data...</p>
      </div>

      <div v-else-if="previewData" class="space-y-4">
        <div class="p-4 bg-yellow-50 rounded-lg border border-yellow-200">
          <div class="flex items-start gap-3">
            <svg class="w-5 h-5 text-yellow-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
            <div>
              <p class="text-sm font-medium text-yellow-900 mb-1">Periksa Data Sebelum Mengajukan</p>
              <p class="text-sm text-yellow-800">
                Pastikan semua data sudah benar sebelum mengajukan ke Admin SPPG.
              </p>
            </div>
          </div>
        </div>

        <!-- Total Porsi -->
        <div class="p-4 bg-blue-50 rounded-lg border border-blue-200">
          <div class="flex items-center justify-between">
            <p class="text-sm text-gray-600">Total Porsi</p>
            <p class="text-2xl font-bold text-blue-600">{{ previewData.total_porsi || 0 }} porsi</p>
          </div>
        </div>

        <!-- Penerima -->
        <div>
          <h4 class="text-sm font-semibold text-gray-900 mb-3">Penerima</h4>
          <div class="space-y-2">
            <div
              v-for="(recipient, index) in previewData.recipients"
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

        <!-- Menu -->
        <div>
          <h4 class="text-sm font-semibold text-gray-900 mb-3">Menu & Bahan per Porsi</h4>
          <div class="space-y-4">
            <div
              v-for="(recipient, index) in previewData.recipients"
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

        <!-- Bahan Pokok -->
        <div>
          <h4 class="text-sm font-semibold text-gray-900 mb-3">Bahan Pokok</h4>
          <div v-if="previewData.bahan_pokok && previewData.bahan_pokok.length > 0" class="space-y-2">
            <div
              v-for="(bahan, index) in previewData.bahan_pokok"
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

        <!-- Bahan Masak -->
        <div>
          <h4 class="text-sm font-semibold text-gray-900 mb-3">Bahan Masak</h4>
          <div v-if="previewData.bahan_masak && previewData.bahan_masak.length > 0" class="space-y-2">
            <div
              v-for="(bahan, index) in previewData.bahan_masak"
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

        <!-- Catatan -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Catatan (Opsional)</label>
          <textarea
            v-model="previewCatatan"
            rows="3"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
            placeholder="Tambahkan catatan jika diperlukan..."
          ></textarea>
        </div>
      </div>

      <div v-else class="text-center py-8 text-gray-500 text-sm">
        Tidak ada data untuk preview
      </div>

      <template #footer>
        <AndroidButton variant="outline" @click="showPreviewModal = false" :disabled="submitting">
          Batal
        </AndroidButton>
        <AndroidButton @click="confirmAjukan" :disabled="submitting || !previewData">
          <span v-if="submitting">Mengajukan...</span>
          <span v-else>Ajukan</span>
        </AndroidButton>
      </template>
    </AndroidModal>

    <!-- Detail Modal -->
    <AndroidModal
      v-model="showDetailModal"
      :title="detailData ? `Detail - ${detailData.formatted_date}` : 'Detail'"
      size="lg"
    >
      <div v-if="loadingDetail" class="text-center py-8">
        <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
        <p class="mt-2 text-sm text-gray-600">Memuat detail...</p>
      </div>

      <div v-else-if="detailData" class="space-y-4">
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

        <!-- Menu -->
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

        <!-- Bahan Pokok -->
        <div>
          <h4 class="text-sm font-semibold text-gray-900 mb-3">Bahan Pokok</h4>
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

        <!-- Bahan Masak -->
        <div>
          <h4 class="text-sm font-semibold text-gray-900 mb-3">Bahan Masak</h4>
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
        Tidak ada data detail
      </div>
    </AndroidModal>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import AndroidCard from '../components/AndroidCard.vue';
import AndroidButton from '../components/AndroidButton.vue';
import AndroidModal from '../components/AndroidModal.vue';
import { useToastStore } from '../stores/toast';

const toast = useToastStore();

const dates = ref([]);
const loading = ref(false);
const showDetailModal = ref(false);
const detailData = ref(null);
const loadingDetail = ref(false);
const showPreviewModal = ref(false);
const previewData = ref(null);
const loadingPreview = ref(false);
const previewDate = ref(null);
const previewCatatan = ref('');
const submitting = ref(false);

const loadDates = async () => {
  loading.value = true;
  try {
    const response = await axios.get('/daily-menu-details/available-dates');
    dates.value = response.data?.data || response.data || [];
  } catch (error) {
    console.error('Error loading dates:', error);
    toast.error('Error', 'Gagal memuat data tanggal');
    dates.value = [];
  } finally {
    loading.value = false;
  }
};

const viewDetail = async (date) => {
  showDetailModal.value = true;
  loadingDetail.value = true;
  detailData.value = null;
  
  try {
    const response = await axios.get(`/daily-menu-details/ajukan-detail?date=${date}`);
    detailData.value = response.data?.data || response.data || null;
  } catch (error) {
    console.error('Error loading detail:', error);
    toast.error('Error', 'Gagal memuat detail');
    detailData.value = null;
  } finally {
    loadingDetail.value = false;
  }
};

const openPreviewModal = async (date) => {
  previewDate.value = date;
  showPreviewModal.value = true;
  loadingPreview.value = true;
  previewData.value = null;
  previewCatatan.value = '';
  
  try {
    const response = await axios.get(`/daily-menu-details/ajukan-detail?date=${date}`);
    previewData.value = response.data?.data || response.data || null;
  } catch (error) {
    console.error('Error loading preview:', error);
    toast.error('Error', 'Gagal memuat data preview');
    previewData.value = null;
  } finally {
    loadingPreview.value = false;
  }
};

const confirmAjukan = async () => {
  if (!previewDate.value || !previewData.value) return;

  submitting.value = true;
  try {
    const response = await axios.post('/daily-menu-details/submit-ajukan', {
      date: previewDate.value,
      catatan: previewCatatan.value
    });
    toast.success('Berhasil', response.data?.message || 'Permintaan berhasil diajukan ke Admin');
    showPreviewModal.value = false;
    previewData.value = null;
    previewDate.value = null;
    previewCatatan.value = '';
    // Reload dates to refresh
    await loadDates();
  } catch (error) {
    console.error('Error submitting request:', error);
    toast.error('Error', error.response?.data?.message || 'Gagal mengajukan permintaan');
  } finally {
    submitting.value = false;
  }
};

const formatNumber = (num) => {
  return new Intl.NumberFormat('id-ID', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2
  }).format(num || 0);
};

onMounted(() => {
  loadDates();
});
</script>
