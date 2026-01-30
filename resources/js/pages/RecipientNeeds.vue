<template>
  <div class="p-4 space-y-4">
    <!-- Header -->
    <div class="flex items-center justify-between">
      <div>
        <h2 class="text-xl font-bold text-gray-900">Manage Penerima Manfaat</h2>
        <p class="text-sm text-gray-600 mt-1">Kelola data kebutuhan dan cakupan penerima manfaat</p>
      </div>
    </div>

    <!-- Tabs -->
    <div class="mb-6">
      <div class="border-b border-gray-200">
        <nav class="-mb-px flex space-x-8">
          <button
            @click="activeTab = 'needs'"
            :class="[
              'py-4 px-1 border-b-2 font-medium text-sm',
              activeTab === 'needs'
                ? 'border-blue-500 text-blue-600'
                : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'
            ]"
          >
            Kebutuhan per SPPG
          </button>
          <button
            v-if="isMitra"
            @click="activeTab = 'coverage'"
            :class="[
              'py-4 px-1 border-b-2 font-medium text-sm',
              activeTab === 'coverage'
                ? 'border-blue-500 text-blue-600'
                : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'
            ]"
          >
            Cakupan Global MITRA
          </button>
        </nav>
      </div>
    </div>

    <!-- Tab: Kebutuhan per SPPG -->
    <div v-if="activeTab === 'needs'">
      <div class="flex items-center justify-between mb-4">
        <div>
          <h3 class="text-lg font-semibold text-gray-900">Kebutuhan Penerima Manfaat per SPPG</h3>
          <p class="text-sm text-gray-600">Data kebutuhan penerima manfaat untuk setiap SPPG</p>
        </div>
        <AndroidButton 
          v-if="selectedSppgId && canCreate" 
          @click="showModal = true; formType = 'need'" 
          variant="primary" 
          size="sm"
        >
          <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
          </svg>
          Tambah Kebutuhan
        </AndroidButton>
      </div>

    <!-- SPPG Selector (MITRA only) -->
    <div v-if="isMitra" class="mb-4">
      <label class="block text-sm font-medium text-gray-700 mb-2">Pilih SPPG</label>
      <select 
        v-model="selectedSppgId" 
        @change="loadData"
        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
        required
      >
        <option value="">-- Pilih SPPG --</option>
        <option v-for="sppg in sppgs" :key="sppg.id" :value="sppg.id">
          {{ sppg.name }} ({{ sppg.code }})
        </option>
      </select>
    </div>

    <!-- Summary Card -->
    <div v-if="selectedSppgId && summary" class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4">
      <AndroidCard class="p-4">
        <p class="text-xs text-gray-500 mb-1">Total Porsi/Hari</p>
        <p class="text-2xl font-bold text-blue-600">{{ summary.total_portions_per_day || 0 }}</p>
      </AndroidCard>
      <AndroidCard class="p-4">
        <p class="text-xs text-gray-500 mb-1">Total Orang</p>
        <p class="text-2xl font-bold text-green-600">{{ summary.total_people || 0 }}</p>
      </AndroidCard>
      <AndroidCard class="p-4">
        <p class="text-xs text-gray-500 mb-1">Total Record</p>
        <p class="text-2xl font-bold text-purple-600">{{ summary.total_records || 0 }}</p>
      </AndroidCard>
      <AndroidCard class="p-4">
        <p class="text-xs text-gray-500 mb-1">Status</p>
        <p class="text-lg font-bold" :class="summary.total_records > 0 ? 'text-green-600' : 'text-gray-400'">
          {{ summary.total_records > 0 ? 'Aktif' : 'Belum Ada Data' }}
        </p>
      </AndroidCard>
    </div>

    <!-- Filters -->
    <div v-if="selectedSppgId" class="flex gap-2">
      <select 
        v-model="filters.recipient_type" 
        @change="loadData" 
        class="px-3 py-2 border border-gray-300 rounded-lg"
      >
        <option value="">Semua Jenis</option>
        <option v-for="(label, value) in recipientTypes" :key="value" :value="value">
          {{ label }}
        </option>
      </select>
      <select 
        v-model="filters.is_active" 
        @change="loadData" 
        class="px-3 py-2 border border-gray-300 rounded-lg"
      >
        <option value="">Semua Status</option>
        <option value="true">Aktif</option>
        <option value="false">Nonaktif</option>
      </select>
      <AndroidInput
        v-model="filters.search"
        placeholder="Cari..."
        @input="loadData"
        class="flex-1"
      />
    </div>

    <!-- Loading -->
    <div v-if="loading" class="text-center py-8">
      <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
    </div>

    <!-- Empty State -->
    <div v-else-if="!selectedSppgId" class="text-center py-12 bg-gray-50 rounded-lg">
      <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
      </svg>
      <p class="text-gray-500 font-medium">Pilih SPPG terlebih dahulu</p>
      <p class="text-sm text-gray-400 mt-1">Pilih SPPG untuk melihat dan mengelola kebutuhan penerima manfaat</p>
    </div>

    <!-- Empty Data -->
    <div v-else-if="needs.length === 0" class="text-center py-12 bg-gray-50 rounded-lg">
      <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
      </svg>
      <p class="text-gray-500 font-medium">Belum ada data kebutuhan penerima manfaat</p>
      <p class="text-sm text-gray-400 mt-1">Klik tombol "Tambah Kebutuhan" untuk menambahkan data</p>
    </div>

    <!-- List -->
    <div v-else class="space-y-3">
      <AndroidCard
        v-for="need in needs"
        :key="need.id"
        class="p-4"
        :class="{ 'opacity-60': !need.is_active }"
      >
        <div class="flex items-start justify-between">
          <div class="flex-1">
            <div class="flex items-center gap-2 mb-2">
              <h3 class="font-semibold text-gray-900">
                {{ recipientTypes[need.recipient_type] || need.recipient_type }}
              </h3>
              <span
                :class="need.is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700'"
                class="px-2 py-1 text-xs rounded-full"
              >
                {{ need.is_active ? 'Aktif' : 'Nonaktif' }}
              </span>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mt-3">
              <div>
                <p class="text-xs text-gray-500">Jumlah Orang</p>
                <p class="text-sm font-medium text-gray-900">{{ need.total_people }} orang</p>
              </div>
              <div>
                <p class="text-xs text-gray-500">Makan/Hari</p>
                <p class="text-sm font-medium text-gray-900">{{ need.meals_per_day }}x</p>
              </div>
              <div>
                <p class="text-xs text-gray-500">Total Porsi/Hari</p>
                <p class="text-sm font-medium text-blue-600">{{ need.total_portions_per_day || (need.total_people * need.meals_per_day) }}</p>
              </div>
              <div>
                <p class="text-xs text-gray-500">Periode</p>
                <p class="text-sm font-medium text-gray-900">
                  {{ formatDate(need.start_date) }}
                  <span v-if="need.end_date"> - {{ formatDate(need.end_date) }}</span>
                  <span v-else class="text-gray-400"> (Tidak terbatas)</span>
                </p>
              </div>
            </div>

            <div v-if="need.notes" class="mt-2">
              <p class="text-xs text-gray-500">Catatan:</p>
              <p class="text-sm text-gray-700">{{ need.notes }}</p>
            </div>
          </div>

          <div v-if="canEdit" class="flex items-center gap-2 ml-4">
            <button
              @click="editNeed(need)"
              class="p-2 text-blue-600 hover:bg-blue-50 rounded"
              title="Edit"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
              </svg>
            </button>
            <button
              @click="deleteNeed(need)"
              class="p-2 text-red-600 hover:bg-red-50 rounded"
              title="Nonaktifkan"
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

    <!-- Tab: Cakupan Global MITRA -->
    <div v-if="activeTab === 'coverage' && isMitra">
      <div class="flex items-center justify-between mb-4">
        <div>
          <h3 class="text-lg font-semibold text-gray-900">Cakupan Penerima Manfaat Global MITRA</h3>
          <p class="text-sm text-gray-600">Data total cakupan penerima manfaat keseluruhan MITRA (tidak terikat SPPG)</p>
        </div>
        <AndroidButton 
          @click="showModal = true; formType = 'coverage'" 
          variant="primary" 
          size="sm"
        >
          <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
          </svg>
          Tambah Cakupan
        </AndroidButton>
      </div>

      <!-- Summary Card -->
      <div v-if="coverageSummary" class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-4">
        <AndroidCard class="p-4">
          <p class="text-xs text-gray-500 mb-1">Total Porsi/Hari</p>
          <p class="text-2xl font-bold text-blue-600">{{ coverageSummary.total_portions_per_day || 0 }}</p>
        </AndroidCard>
        <AndroidCard class="p-4">
          <p class="text-xs text-gray-500 mb-1">Total Orang</p>
          <p class="text-2xl font-bold text-green-600">{{ coverageSummary.total_people || 0 }}</p>
        </AndroidCard>
        <AndroidCard class="p-4">
          <p class="text-xs text-gray-500 mb-1">Total Record</p>
          <p class="text-2xl font-bold text-purple-600">{{ coverageSummary.total_records || 0 }}</p>
        </AndroidCard>
      </div>

      <!-- Filters -->
      <div class="flex gap-2 mb-4">
        <select 
          v-model="coverageFilters.recipient_type" 
          @change="loadCoverageData" 
          class="px-3 py-2 border border-gray-300 rounded-lg"
        >
          <option value="">Semua Jenis</option>
          <option v-for="(label, value) in recipientTypes" :key="value" :value="value">
            {{ label }}
          </option>
        </select>
        <select 
          v-model="coverageFilters.is_active" 
          @change="loadCoverageData" 
          class="px-3 py-2 border border-gray-300 rounded-lg"
        >
          <option value="">Semua Status</option>
          <option value="true">Aktif</option>
          <option value="false">Nonaktif</option>
        </select>
      </div>

      <!-- Loading -->
      <div v-if="loadingCoverage" class="text-center py-8">
        <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
      </div>

      <!-- Empty Data -->
      <div v-else-if="coverage.length === 0" class="text-center py-12 bg-gray-50 rounded-lg">
        <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
        </svg>
        <p class="text-gray-500 font-medium">Belum ada data cakupan penerima manfaat</p>
        <p class="text-sm text-gray-400 mt-1">Klik tombol "Tambah Cakupan" untuk menambahkan data</p>
      </div>

      <!-- List -->
      <div v-else class="space-y-3">
        <AndroidCard
          v-for="item in coverage"
          :key="item.id"
          class="p-4"
          :class="{ 'opacity-60': !item.is_active }"
        >
          <div class="flex items-start justify-between">
            <div class="flex-1">
              <div class="flex items-center gap-2 mb-2">
                <h3 class="font-semibold text-gray-900">
                  {{ recipientTypes[item.recipient_type] || item.recipient_type }}
                </h3>
                <span
                  :class="item.is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700'"
                  class="px-2 py-1 text-xs rounded-full"
                >
                  {{ item.is_active ? 'Aktif' : 'Nonaktif' }}
                </span>
              </div>
              
              <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mt-3">
                <div>
                  <p class="text-xs text-gray-500">Jumlah Orang</p>
                  <p class="text-sm font-medium text-gray-900">{{ item.total_people }} orang</p>
                </div>
                <div>
                  <p class="text-xs text-gray-500">Makan/Hari</p>
                  <p class="text-sm font-medium text-gray-900">{{ item.meals_per_day }}x</p>
                </div>
                <div>
                  <p class="text-xs text-gray-500">Total Porsi/Hari</p>
                  <p class="text-sm font-medium text-blue-600">{{ item.total_portions_per_day || (item.total_people * item.meals_per_day) }}</p>
                </div>
                <div>
                  <p class="text-xs text-gray-500">Periode</p>
                  <p class="text-sm font-medium text-gray-900">
                    {{ formatDate(item.start_date) }}
                    <span v-if="item.end_date"> - {{ formatDate(item.end_date) }}</span>
                    <span v-else class="text-gray-400"> (Tidak terbatas)</span>
                  </p>
                </div>
              </div>

              <div v-if="item.notes" class="mt-2">
                <p class="text-xs text-gray-500">Catatan:</p>
                <p class="text-sm text-gray-700">{{ item.notes }}</p>
              </div>
            </div>

            <div class="flex items-center gap-2 ml-4">
              <button
                @click="editCoverage(item)"
                class="p-2 text-blue-600 hover:bg-blue-50 rounded"
                title="Edit"
              >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
              </button>
              <button
                @click="deleteCoverage(item)"
                class="p-2 text-red-600 hover:bg-red-50 rounded"
                title="Nonaktifkan"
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

    <!-- Modal Form -->
    <AndroidModal 
      v-model="showModal" 
      :title="getModalTitle()" 
      @close="resetForm"
    >
      <form @submit.prevent="saveNeed" class="space-y-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Penerima Manfaat *</label>
          <select 
            v-model="form.recipient_type" 
            required
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
          >
            <option value="">-- Pilih Jenis --</option>
            <option v-for="(label, value) in recipientTypes" :key="value" :value="value">
              {{ label }}
            </option>
          </select>
        </div>

        <AndroidInput
          v-model.number="form.total_people"
          label="Jumlah Orang *"
          type="number"
          required
          min="1"
          placeholder="500"
        />

        <AndroidInput
          v-model.number="form.meals_per_day"
          label="Jumlah Makan per Hari *"
          type="number"
          required
          min="1"
          max="5"
          placeholder="2"
        />

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Mulai *</label>
          <input
            v-model="form.start_date"
            type="date"
            required
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
          />
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Selesai</label>
          <input
            v-model="form.end_date"
            type="date"
            :min="form.start_date"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
          />
          <p class="text-xs text-gray-500 mt-1">Kosongkan jika tidak terbatas</p>
        </div>

        <div>
          <label class="flex items-center">
            <input
              v-model="form.is_active"
              type="checkbox"
              class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"
            />
            <span class="ml-2 text-sm text-gray-700">Aktif</span>
          </label>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Catatan</label>
          <textarea
            v-model="form.notes"
            rows="3"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
            placeholder="Catatan tambahan (opsional)"
          ></textarea>
        </div>

        <div class="flex gap-2 pt-4">
          <AndroidButton type="button" variant="outline" @click="resetForm" class="flex-1">
            Batal
          </AndroidButton>
          <AndroidButton type="submit" variant="primary" :loading="saving" class="flex-1">
            {{ editingNeed ? 'Update' : 'Simpan' }}
          </AndroidButton>
        </div>
      </form>
    </AndroidModal>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, watch } from 'vue';
import axios from 'axios';
import { useToastStore } from '../stores/toast';
import AndroidCard from '../components/AndroidCard.vue';
import AndroidButton from '../components/AndroidButton.vue';
import AndroidInput from '../components/AndroidInput.vue';
import AndroidModal from '../components/AndroidModal.vue';

const toast = useToastStore();

// Data
const activeTab = ref('needs');
const needs = ref([]);
const coverage = ref([]);
const sppgs = ref([]);
const recipientTypes = ref({});
const summary = ref(null);
const coverageSummary = ref(null);
const loading = ref(false);
const loadingCoverage = ref(false);
const saving = ref(false);
const showModal = ref(false);
const editingNeed = ref(null);
const editingCoverage = ref(null);
const selectedSppgId = ref(null);
const formType = ref('need'); // 'need' or 'coverage'

// Filters
const filters = ref({
  recipient_type: '',
  is_active: '',
  search: ''
});

const coverageFilters = ref({
  recipient_type: '',
  is_active: ''
});

// Form
const form = ref({
  recipient_type: '',
  total_people: 1,
  meals_per_day: 1,
  start_date: '',
  end_date: '',
  is_active: true,
  notes: ''
});

// Check user role
const currentUser = ref(null);
const isMitra = computed(() => currentUser.value?.role?.slug === 'mitra');
const canCreate = computed(() => isMitra.value);
const canEdit = computed(() => isMitra.value);

// Load current user
const loadUser = async () => {
  try {
    const response = await axios.get('/auth/user');
    currentUser.value = response.data.user;
    
    // Auto-select SPPG for Admin SPPG
    if (currentUser.value?.sppg_id && !isMitra.value) {
      selectedSppgId.value = currentUser.value.sppg_id;
    }
  } catch (error) {
    console.error('Error loading user:', error);
  }
};

// Load SPPGs (for MITRA)
const loadSppgs = async () => {
  if (!isMitra.value) return;
  
  try {
    const response = await axios.get('/mitra/sppgs');
    sppgs.value = response.data.data || response.data || [];
  } catch (error) {
    console.error('Error loading SPPGs:', error);
    toast.error('Error', 'Gagal memuat daftar SPPG');
  }
};

// Load recipient types
const loadRecipientTypes = async () => {
  try {
    const response = await axios.get('/recipient-needs/types');
    recipientTypes.value = response.data.data || response.data || {};
  } catch (error) {
    console.error('Error loading recipient types:', error);
  }
};

// Load data
const loadData = async () => {
  if (!selectedSppgId.value) {
    needs.value = [];
    summary.value = null;
    return;
  }

  loading.value = true;
  try {
    const params = {
      sppg_id: selectedSppgId.value,
      ...filters.value
    };

    // Remove empty filters
    Object.keys(params).forEach(key => {
      if (params[key] === '' || params[key] === null) {
        delete params[key];
      }
    });

    const [needsResponse, summaryResponse] = await Promise.all([
      axios.get('/recipient-needs', { params }),
      axios.get('/recipient-needs/summary', { params: { sppg_id: selectedSppgId.value } })
    ]);

    needs.value = needsResponse.data.data || needsResponse.data || [];
    const summaryData = summaryResponse.data.data || summaryResponse.data || [];
    summary.value = summaryData[0] || null;
  } catch (error) {
    console.error('Error loading data:', error);
    toast.error('Error', 'Gagal memuat data');
  } finally {
    loading.value = false;
  }
};

// Save need or coverage
const saveNeed = async () => {
  if (formType.value === 'coverage') {
    await saveCoverage();
    return;
  }

  if (!selectedSppgId.value) {
    toast.error('Error', 'Pilih SPPG terlebih dahulu');
    return;
  }

  saving.value = true;
  try {
    const payload = {
      ...form.value,
      sppg_id: selectedSppgId.value
    };

    if (editingNeed.value) {
      await axios.put(`/recipient-needs/${editingNeed.value.id}`, payload);
      toast.success('Berhasil', 'Kebutuhan berhasil diupdate');
    } else {
      await axios.post('/recipient-needs', payload);
      toast.success('Berhasil', 'Kebutuhan berhasil ditambahkan');
    }

    showModal.value = false;
    resetForm();
    loadData();
  } catch (error) {
    console.error('Error saving need:', error);
    toast.error('Error', error.response?.data?.message || 'Gagal menyimpan data');
  } finally {
    saving.value = false;
  }
};

// Save coverage
const saveCoverage = async () => {
  saving.value = true;
  try {
    if (editingCoverage.value) {
      await axios.put(`/mitra-recipient-coverage/${editingCoverage.value.id}`, form.value);
      toast.success('Berhasil', 'Cakupan berhasil diupdate');
    } else {
      await axios.post('/mitra-recipient-coverage', form.value);
      toast.success('Berhasil', 'Cakupan berhasil ditambahkan');
    }

    showModal.value = false;
    resetForm();
    loadCoverageData();
  } catch (error) {
    console.error('Error saving coverage:', error);
    toast.error('Error', error.response?.data?.message || 'Gagal menyimpan data');
  } finally {
    saving.value = false;
  }
};

// Edit need
const editNeed = (need) => {
  formType.value = 'need';
  editingNeed.value = need;
  editingCoverage.value = null;
  form.value = {
    recipient_type: need.recipient_type,
    total_people: need.total_people,
    meals_per_day: need.meals_per_day,
    start_date: need.start_date,
    end_date: need.end_date || '',
    is_active: need.is_active,
    notes: need.notes || ''
  };
  showModal.value = true;
};

// Edit coverage
const editCoverage = (item) => {
  formType.value = 'coverage';
  editingCoverage.value = item;
  editingNeed.value = null;
  form.value = {
    recipient_type: item.recipient_type,
    total_people: item.total_people,
    meals_per_day: item.meals_per_day,
    start_date: item.start_date,
    end_date: item.end_date || '',
    is_active: item.is_active,
    notes: item.notes || ''
  };
  showModal.value = true;
};

// Delete need (soft delete)
const deleteNeed = async (need) => {
  if (!confirm(`Yakin ingin menonaktifkan kebutuhan "${recipientTypes.value[need.recipient_type]}"?`)) {
    return;
  }

  try {
    await axios.delete(`/recipient-needs/${need.id}`);
    toast.success('Berhasil', 'Kebutuhan berhasil dinonaktifkan');
    loadData();
  } catch (error) {
    console.error('Error deleting need:', error);
    toast.error('Error', error.response?.data?.message || 'Gagal menonaktifkan data');
  }
};

// Delete coverage (soft delete)
const deleteCoverage = async (item) => {
  if (!confirm(`Yakin ingin menonaktifkan cakupan "${recipientTypes.value[item.recipient_type]}"?`)) {
    return;
  }

  try {
    await axios.delete(`/mitra-recipient-coverage/${item.id}`);
    toast.success('Berhasil', 'Cakupan berhasil dinonaktifkan');
    loadCoverageData();
  } catch (error) {
    console.error('Error deleting coverage:', error);
    toast.error('Error', error.response?.data?.message || 'Gagal menonaktifkan data');
  }
};

// Load coverage data
const loadCoverageData = async () => {
  if (!isMitra.value) return;

  loadingCoverage.value = true;
  try {
    const params = { ...coverageFilters.value };

    // Remove empty filters
    Object.keys(params).forEach(key => {
      if (params[key] === '' || params[key] === null) {
        delete params[key];
      }
    });

    const [coverageResponse, summaryResponse] = await Promise.all([
      axios.get('/mitra-recipient-coverage', { params }),
      axios.get('/mitra-recipient-coverage/summary')
    ]);

    coverage.value = coverageResponse.data.data || coverageResponse.data || [];
    coverageSummary.value = summaryResponse.data.data || summaryResponse.data || null;
  } catch (error) {
    console.error('Error loading coverage data:', error);
    toast.error('Error', 'Gagal memuat data cakupan');
  } finally {
    loadingCoverage.value = false;
  }
};

// Get modal title
const getModalTitle = () => {
  if (formType.value === 'coverage') {
    return editingCoverage.value ? 'Edit Cakupan' : 'Tambah Cakupan';
  }
  return editingNeed.value ? 'Edit Kebutuhan' : 'Tambah Kebutuhan';
};

// Reset form
const resetForm = () => {
  editingNeed.value = null;
  editingCoverage.value = null;
  formType.value = 'need';
  form.value = {
    recipient_type: '',
    total_people: 1,
    meals_per_day: 1,
    start_date: '',
    end_date: '',
    is_active: true,
    notes: ''
  };
  showModal.value = false;
};

// Format date
const formatDate = (date) => {
  if (!date) return '-';
  return new Date(date).toLocaleDateString('id-ID', {
    year: 'numeric',
    month: 'long',
    day: 'numeric'
  });
};

// Watch activeTab to load data
watch(activeTab, (newTab) => {
  if (newTab === 'coverage' && isMitra.value) {
    loadCoverageData();
  } else if (newTab === 'needs' && selectedSppgId.value) {
    loadData();
  }
});

onMounted(async () => {
  await loadUser();
  await loadSppgs();
  await loadRecipientTypes();
  if (selectedSppgId.value) {
    await loadData();
  }
  if (isMitra.value && activeTab.value === 'coverage') {
    await loadCoverageData();
  }
});
</script>

