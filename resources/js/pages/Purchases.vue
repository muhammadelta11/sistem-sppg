<template>
  <div class="p-4 space-y-4">
    <div class="flex items-center justify-between mb-4">
      <h2 class="text-lg font-semibold text-gray-900">Pembelian</h2>
      <AndroidButton @click="showAddModal = true">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
        </svg>
        Tambah
      </AndroidButton>
    </div>

    <div v-if="loading" class="flex justify-center py-8">
      <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
    </div>

    <div v-else-if="purchases.length === 0" class="text-center py-12">
      <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
      </svg>
      <p class="mt-2 text-sm text-gray-500">Belum ada pembelian</p>
    </div>

    <div v-else class="space-y-3">
      <AndroidCard
        v-for="purchase in purchases"
        :key="purchase.id"
        clickable
        class="p-4"
        @click="viewPurchase(purchase)"
      >
        <div class="flex items-start justify-between">
          <div class="flex-1">
            <div class="flex items-center space-x-2 mb-2">
              <h3 class="font-semibold text-gray-900">{{ purchase.purchase_number }}</h3>
              <span 
                class="px-2 py-1 rounded-full text-xs font-medium"
                :class="getStatusClass(purchase.status)"
              >
                {{ purchase.status }}
              </span>
            </div>
            <p class="text-sm text-gray-500 mb-1">
              {{ purchase.supplier?.name }}
            </p>
            <p class="text-sm text-gray-500 mb-2">
              {{ formatDate(purchase.purchase_date) }}
            </p>
            <p class="text-lg font-bold text-blue-600">
              {{ formatCurrency(purchase.total_amount) }}
            </p>
          </div>
          <div class="ml-4">
            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
          </div>
        </div>
      </AndroidCard>
    </div>

    <!-- Add Purchase Modal -->
    <AndroidModal
      v-model:show="showAddModal"
      title="Tambah Pembelian"
      size="lg"
      @confirm="handleCreatePurchase"
    >
      <form @submit.prevent="handleCreatePurchase" class="space-y-4">
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
              Supplier <span class="text-red-500">*</span>
            </label>
            <select
              v-model="formData.supplier_id"
              class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
              :disabled="loadingSuppliers"
              required
            >
              <option value="">
                {{ loadingSuppliers ? 'Memuat supplier...' : 'Pilih Supplier' }}
              </option>
              <option v-for="supplier in suppliers" :key="supplier.id" :value="supplier.id">
                {{ supplier.name }}
              </option>
            </select>
            <p v-if="!loadingSuppliers && suppliers.length === 0" class="text-xs text-red-500 mt-1">
              Tidak ada supplier tersedia. Silakan tambah supplier terlebih dahulu.
            </p>
          </div>
          <AndroidInput
            v-model="formData.purchase_date"
            label="Tanggal Pembelian"
            type="date"
            :required="true"
          />
        </div>

        <AndroidInput
          v-model="formData.note_number"
          label="Nomor Nota"
          placeholder="Masukkan nomor nota"
        />

        <div class="space-y-2">
          <ImageUpload
            v-model="formData.note_photo"
            label="Foto Nota Belanja"
            :max-size="5"
            @upload="handleImageUpload"
          />
          
          <!-- OCR Processing Indicator -->
          <div v-if="processingOCR" class="flex items-center space-x-2 text-sm text-blue-600">
            <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-blue-600"></div>
            <span>Memproses OCR...</span>
          </div>
          
          <!-- OCR Results Preview -->
          <div v-if="ocrResult && !processingOCR" class="p-3 bg-blue-50 border border-blue-200 rounded-lg text-sm">
            <p class="font-medium text-blue-900 mb-2">Data yang diekstrak dari foto:</p>
            <div class="space-y-1 text-blue-800">
              <p v-if="ocrResult.invoice_number">
                <strong>Nomor Invoice:</strong> {{ ocrResult.invoice_number }}
              </p>
              <p v-if="ocrResult.supplier_name">
                <strong>Supplier:</strong> {{ ocrResult.supplier_name }}
              </p>
              <p v-if="ocrResult.date">
                <strong>Tanggal:</strong> {{ ocrResult.date }}
              </p>
              <p v-if="ocrResult.total_amount">
                <strong>Total:</strong> Rp {{ new Intl.NumberFormat('id-ID').format(ocrResult.total_amount) }}
              </p>
            </div>
            <button
              @click="ocrResult = null"
              class="mt-2 text-xs text-blue-600 hover:text-blue-800"
            >
              Tutup
            </button>
          </div>
        </div>

        <div class="space-y-2">
          <label class="block text-sm font-medium text-gray-700">Item Pembelian</label>
          <div
            v-for="(item, index) in formData.items"
            :key="index"
            class="p-4 border border-gray-200 rounded-lg space-y-3"
          >
            <div class="flex items-center justify-between">
              <span class="text-sm font-medium text-gray-700">Item {{ index + 1 }}</span>
              <button
                v-if="formData.items.length > 1"
                @click="removeItem(index)"
                type="button"
                class="text-red-600 hover:text-red-700 text-sm"
              >
                Hapus
              </button>
            </div>
            <div class="grid grid-cols-2 gap-3">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Bahan Baku <span class="text-red-500">*</span>
                </label>
                <select
                  v-model="item.raw_material_id"
                  class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                  :disabled="loadingRawMaterials"
                  required
                >
                  <option value="">
                    {{ loadingRawMaterials ? 'Memuat bahan baku...' : 'Pilih Bahan Baku' }}
                  </option>
                  <option v-for="material in rawMaterials" :key="material.id" :value="material.id">
                    {{ material.name }} ({{ material.unit }})
                  </option>
                </select>
              </div>
              <AndroidInput
                v-model="item.quantity"
                label="Jumlah"
                type="number"
                step="0.01"
                :required="true"
              />
              <AndroidInput
                v-model="item.unit"
                label="Satuan"
                :required="true"
              />
              <AndroidInput
                v-model="item.unit_price"
                label="Harga Satuan"
                type="number"
                step="0.01"
                :required="true"
              />
            </div>
          </div>
          <AndroidButton
            type="button"
            variant="outline"
            size="sm"
            @click="addItem"
            class="w-full"
          >
            + Tambah Item
          </AndroidButton>
        </div>
      </form>

      <template #footer>
        <AndroidButton variant="outline" @click="showAddModal = false">
          Batal
        </AndroidButton>
        <AndroidButton @click="handleCreatePurchase" :loading="submitting">
          Simpan
        </AndroidButton>
      </template>
    </AndroidModal>

    <!-- Purchase Detail Modal -->
    <AndroidModal
      v-model:show="showDetailModal"
      title="Detail Pembelian"
      size="lg"
    >
      <div v-if="loadingDetail" class="flex justify-center py-8">
        <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
      </div>

      <div v-else-if="selectedPurchase" class="space-y-6">
        <!-- Purchase Info -->
        <div class="space-y-3">
          <h3 class="text-lg font-semibold text-gray-900">Informasi Pembelian</h3>
          <div class="grid grid-cols-2 gap-4">
            <div>
              <p class="text-xs text-gray-500 mb-1">Nomor Pembelian</p>
              <p class="text-sm font-medium text-gray-900">{{ selectedPurchase.purchase_number }}</p>
            </div>
            <div>
              <p class="text-xs text-gray-500 mb-1">Tanggal Pembelian</p>
              <p class="text-sm font-medium text-gray-900">{{ formatDate(selectedPurchase.purchase_date) }}</p>
            </div>
            <div>
              <p class="text-xs text-gray-500 mb-1">Supplier</p>
              <p class="text-sm font-medium text-gray-900">{{ selectedPurchase.supplier?.name || 'N/A' }}</p>
            </div>
            <div>
              <p class="text-xs text-gray-500 mb-1">Status</p>
              <span 
                class="px-2 py-1 rounded-full text-xs font-medium"
                :class="getStatusClass(selectedPurchase.status)"
              >
                {{ selectedPurchase.status }}
              </span>
            </div>
            <div v-if="selectedPurchase.note_number">
              <p class="text-xs text-gray-500 mb-1">Nomor Nota</p>
              <p class="text-sm font-medium text-gray-900">{{ selectedPurchase.note_number }}</p>
            </div>
            <div>
              <p class="text-xs text-gray-500 mb-1">Total Pembelian</p>
              <p class="text-lg font-bold text-blue-600">{{ formatCurrency(selectedPurchase.total_amount) }}</p>
            </div>
          </div>
        </div>

        <!-- Photo Nota -->
        <div v-if="selectedPurchase.note_photo_path" class="space-y-2">
          <h3 class="text-lg font-semibold text-gray-900">Foto Nota</h3>
          <div class="border border-gray-200 rounded-lg p-2">
            <img 
              :src="`/storage/${selectedPurchase.note_photo_path}`" 
              alt="Foto Nota"
              class="w-full h-auto rounded-lg"
              @error="handleImageError"
            />
          </div>
        </div>

        <!-- Purchase Items Tabs -->
        <div class="space-y-3">
          <div class="border-b border-gray-200">
            <nav class="-mb-px flex space-x-8">
              <button
                @click="activeItemsTab = 'bahan-menu'"
                :class="[
                  'py-3 px-1 border-b-2 font-medium text-sm transition',
                  activeItemsTab === 'bahan-menu'
                    ? 'border-blue-500 text-blue-600'
                    : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'
                ]"
              >
                Bahan Menu
                <span v-if="selectedPurchase.items?.length" class="ml-2 px-2 py-0.5 bg-blue-100 text-blue-600 rounded-full text-xs">
                  {{ selectedPurchase.items.length }}
                </span>
              </button>
              <button
                @click="activeItemsTab = 'bahan-global'"
                :class="[
                  'py-3 px-1 border-b-2 font-medium text-sm transition',
                  activeItemsTab === 'bahan-global'
                    ? 'border-blue-500 text-blue-600'
                    : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'
                ]"
              >
                Bahan Global
                <span v-if="selectedPurchase.items_bahan_global?.length" class="ml-2 px-2 py-0.5 bg-teal-100 text-teal-600 rounded-full text-xs">
                  {{ selectedPurchase.items_bahan_global.length }}
                </span>
              </button>
            </nav>
          </div>

          <!-- Bahan Menu Tab -->
          <div v-if="activeItemsTab === 'bahan-menu'">
            <div v-if="!selectedPurchase.items || selectedPurchase.items.length === 0" class="text-center py-4 text-gray-500 text-sm">
              Tidak ada bahan menu
            </div>
            <div v-else class="space-y-2">
              <div
                v-for="(item, index) in selectedPurchase.items"
                :key="item.id || index"
                class="p-3 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors"
              >
                <div class="flex items-start justify-between">
                  <div class="flex-1">
                    <p class="font-medium text-gray-900">{{ item.raw_material?.name || 'N/A' }}</p>
                    <p class="text-xs text-gray-500 mt-1">{{ item.raw_material?.code || '' }}</p>
                  </div>
                  <div class="text-right ml-4">
                    <p class="text-sm font-medium text-gray-900">
                      {{ item.quantity }} {{ item.unit }}
                    </p>
                    <p class="text-xs text-gray-500">
                      @ {{ formatCurrency(item.unit_price) }}
                    </p>
                  </div>
                </div>
                <div class="mt-2 pt-2 border-t border-gray-100">
                  <p class="text-sm font-bold text-blue-600">
                    Subtotal: {{ formatCurrency(item.total_price) }}
                  </p>
                </div>
              </div>
            </div>
          </div>

          <!-- Bahan Global Tab -->
          <div v-if="activeItemsTab === 'bahan-global'">
            <div v-if="!selectedPurchase.items_bahan_global || selectedPurchase.items_bahan_global.length === 0" class="text-center py-4 text-gray-500 text-sm">
              Tidak ada bahan global
            </div>
            <div v-else class="space-y-2">
              <div
                v-for="(item, index) in selectedPurchase.items_bahan_global"
                :key="item.id || index"
                class="p-3 border border-teal-200 rounded-lg bg-teal-50 hover:bg-teal-100 transition-colors"
              >
                <div class="flex items-start justify-between">
                  <div class="flex-1">
                    <p class="font-medium text-gray-900">{{ item.master_bahan_global?.nama_bahan || 'N/A' }}</p>
                    <p class="text-xs text-gray-500 mt-1">Bahan Global</p>
                  </div>
                  <div class="text-right ml-4">
                    <p class="text-sm font-medium text-gray-900">
                      {{ item.quantity }} {{ item.unit }}
                    </p>
                    <p class="text-xs text-gray-500">
                      @ {{ formatCurrency(item.unit_price) }}
                    </p>
                  </div>
                </div>
                <div class="mt-2 pt-2 border-t border-teal-200">
                  <p class="text-sm font-bold text-teal-600">
                    Subtotal: {{ formatCurrency(item.total_price) }}
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Invoice Info -->
        <div v-if="selectedPurchase.invoice && selectedPurchase.invoice.length > 0" class="space-y-3">
          <h3 class="text-lg font-semibold text-gray-900">Invoice Terkait</h3>
          <div class="space-y-2">
            <div
              v-for="invoice in selectedPurchase.invoice"
              :key="invoice.id"
              class="p-3 border border-gray-200 rounded-lg"
            >
              <div class="flex items-center justify-between">
                <div>
                  <p class="font-medium text-gray-900">{{ invoice.invoice_number }}</p>
                  <p class="text-xs text-gray-500">{{ formatDate(invoice.invoice_date) }}</p>
                </div>
                <div class="text-right">
                  <p class="text-sm font-bold text-gray-900">{{ formatCurrency(invoice.total_amount) }}</p>
                  <span 
                    class="px-2 py-1 rounded-full text-xs"
                    :class="{
                      'bg-green-100 text-green-700': invoice.status === 'paid',
                      'bg-yellow-100 text-yellow-700': invoice.status === 'sent',
                      'bg-red-100 text-red-700': invoice.status === 'overdue',
                      'bg-gray-100 text-gray-700': invoice.status === 'draft'
                    }"
                  >
                    {{ invoice.status }}
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Notes -->
        <div v-if="selectedPurchase.notes" class="space-y-2">
          <h3 class="text-lg font-semibold text-gray-900">Catatan</h3>
          <p class="text-sm text-gray-700 bg-gray-50 p-3 rounded-lg">{{ selectedPurchase.notes }}</p>
        </div>
      </div>

      <template #footer>
        <AndroidButton variant="outline" @click="showDetailModal = false">
          Tutup
        </AndroidButton>
      </template>
    </AndroidModal>
  </div>
</template>

<script setup>
import { ref, onMounted, watch } from 'vue';
import { useRouter } from 'vue-router';
import AndroidCard from '../components/AndroidCard.vue';
import AndroidButton from '../components/AndroidButton.vue';
import AndroidInput from '../components/AndroidInput.vue';
import AndroidModal from '../components/AndroidModal.vue';
import ImageUpload from '../components/ImageUpload.vue';
import { useToastStore } from '../stores/toast';
import axios from 'axios';

const router = useRouter();
const toast = useToastStore();
const purchases = ref([]);
const loading = ref(false);
const submitting = ref(false);
const showAddModal = ref(false);
const suppliers = ref([]);
const rawMaterials = ref([]);
const loadingSuppliers = ref(false);
const loadingRawMaterials = ref(false);

const formData = ref({
  supplier_id: '',
  purchase_date: new Date().toISOString().split('T')[0],
  purchase_order_id: null,
  note_number: '',
  note_photo: null,
  items: [
    {
      raw_material_id: '',
      quantity: '',
      unit: '',
      unit_price: ''
    }
  ]
});

const formatCurrency = (amount) => {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0
  }).format(amount);
};

const formatDate = (date) => {
  return new Intl.DateTimeFormat('id-ID', {
    day: 'numeric',
    month: 'long',
    year: 'numeric'
  }).format(new Date(date));
};

const getStatusClass = (status) => {
  const classes = {
    'completed': 'bg-green-100 text-green-800',
    'draft': 'bg-yellow-100 text-yellow-800',
    'cancelled': 'bg-red-100 text-red-800'
  };
  return classes[status] || 'bg-gray-100 text-gray-800';
};

const loadPurchases = async () => {
  loading.value = true;
  try {
    const response = await axios.get('/purchases');
    purchases.value = response.data.data || response.data || [];
  } catch (error) {
    console.error('Error loading purchases:', error);
    toast.error('Error', 'Gagal memuat data pembelian');
  } finally {
    loading.value = false;
  }
};

const loadSuppliers = async () => {
  loadingSuppliers.value = true;
  try {
    const response = await axios.get('/suppliers');
    // Handle both response formats: {data: [...]} or {success: true, data: [...]}
    suppliers.value = response.data.data || response.data || [];
    console.log('Loaded suppliers:', suppliers.value.length, 'items');
    if (suppliers.value.length === 0) {
      console.warn('No suppliers found');
    }
  } catch (error) {
    console.error('Error loading suppliers:', error);
    toast.error('Error', 'Gagal memuat daftar supplier');
    suppliers.value = [];
  } finally {
    loadingSuppliers.value = false;
  }
};

const loadRawMaterials = async () => {
  loadingRawMaterials.value = true;
  try {
    const response = await axios.get('/stocks');
    // Handle both response formats: {data: [...]} or {success: true, data: [...]}
    rawMaterials.value = response.data.data || response.data || [];
    console.log('Loaded raw materials:', rawMaterials.value.length, 'items');
    if (rawMaterials.value.length === 0) {
      console.warn('No raw materials found');
    }
  } catch (error) {
    console.error('Error loading raw materials:', error);
    toast.error('Error', 'Gagal memuat daftar bahan baku');
    rawMaterials.value = [];
  } finally {
    loadingRawMaterials.value = false;
  }
};

const addItem = () => {
  formData.value.items.push({
    raw_material_id: '',
    quantity: '',
    unit: '',
    unit_price: ''
  });
};

const removeItem = (index) => {
  formData.value.items.splice(index, 1);
};

const processingOCR = ref(false);
const ocrResult = ref(null);

const handleImageUpload = async (file) => {
  formData.value.note_photo = file;
  
  // Process OCR if file is uploaded
  if (file) {
    await processOCR(file);
  }
};

const processOCR = async (file) => {
  processingOCR.value = true;
  ocrResult.value = null;
  
  try {
    const formDataToSend = new FormData();
    formDataToSend.append('photo', file);
    
    if (formData.value.supplier_id) {
      formDataToSend.append('supplier_id', formData.value.supplier_id);
    }
    
    const response = await axios.post('/purchases/process-ocr', formDataToSend, {
      headers: {
        'Content-Type': 'multipart/form-data'
      }
    });
    
    if (response.data.success && response.data.data.success) {
      ocrResult.value = response.data.data.data;
      
      // Auto-fill form dengan data yang diekstrak
      if (ocrResult.value.invoice_number && !formData.value.note_number) {
        formData.value.note_number = ocrResult.value.invoice_number;
      }
      
      // Auto-select supplier jika cocok
      if (ocrResult.value.supplier_id && !formData.value.supplier_id) {
        formData.value.supplier_id = ocrResult.value.supplier_id;
      }
      
      // Set purchase date jika terdeteksi
      if (ocrResult.value.date && !formData.value.purchase_date) {
        formData.value.purchase_date = ocrResult.value.date.split('T')[0];
      }
      
      toast.success('Berhasil', 'Data invoice berhasil diekstrak dari foto');
    } else {
      toast.warning('Peringatan', 'OCR berhasil, tapi beberapa data tidak terdeteksi. Silakan isi manual.');
    }
  } catch (error) {
    console.error('OCR processing error:', error);
    // Don't show error, OCR is optional feature
    // toast.error('Error', 'Gagal memproses OCR. Silakan isi manual.');
  } finally {
    processingOCR.value = false;
  }
};

const handleCreatePurchase = async () => {
  // Validation
  if (!formData.value.supplier_id) {
    toast.error('Error', 'Pilih supplier terlebih dahulu');
    return;
  }

  if (!formData.value.items || formData.value.items.length === 0) {
    toast.error('Error', 'Tambah minimal 1 item');
    return;
  }

  // Validate items
  for (let i = 0; i < formData.value.items.length; i++) {
    const item = formData.value.items[i];
    if (!item.raw_material_id) {
      toast.error('Error', `Item ${i + 1}: Pilih bahan baku`);
      return;
    }
    if (!item.quantity || item.quantity <= 0) {
      toast.error('Error', `Item ${i + 1}: Jumlah harus lebih dari 0`);
      return;
    }
    if (!item.unit) {
      toast.error('Error', `Item ${i + 1}: Masukkan satuan`);
      return;
    }
    if (!item.unit_price || item.unit_price <= 0) {
      toast.error('Error', `Item ${i + 1}: Harga satuan harus lebih dari 0`);
      return;
    }
  }

  submitting.value = true;
  try {
    const formDataToSend = new FormData();
    formDataToSend.append('supplier_id', formData.value.supplier_id);
    formDataToSend.append('purchase_date', formData.value.purchase_date);
    
    if (formData.value.note_number) {
      formDataToSend.append('note_number', formData.value.note_number);
    }
    
    if (formData.value.note_photo) {
      formDataToSend.append('note_photo', formData.value.note_photo);
    }

    formData.value.items.forEach((item, index) => {
      formDataToSend.append(`items[${index}][raw_material_id]`, item.raw_material_id);
      formDataToSend.append(`items[${index}][quantity]`, parseFloat(item.quantity));
      formDataToSend.append(`items[${index}][unit]`, item.unit);
      formDataToSend.append(`items[${index}][unit_price]`, parseFloat(item.unit_price));
    });

    await axios.post('/purchases', formDataToSend, {
      headers: {
        'Content-Type': 'multipart/form-data'
      }
    });

    toast.success('Berhasil', 'Pembelian berhasil ditambahkan');
    showAddModal.value = false;
    resetForm();
    loadPurchases();
  } catch (error) {
    console.error('Error creating purchase:', error);
    
    // Show validation errors
    if (error.response?.status === 422) {
      const errors = error.response.data.errors || {};
      let errorMessage = 'Validasi gagal: ';
      const errorList = [];
      
      Object.keys(errors).forEach(key => {
        const fieldName = key.replace(/_/g, ' ').replace(/\./g, ' ');
        errorList.push(`${fieldName}: ${errors[key][0]}`);
      });
      
      if (errorList.length > 0) {
        errorMessage = errorList.join(', ');
      } else {
        errorMessage = error.response.data.message || 'Validasi gagal';
      }
      
      toast.error('Validasi Error', errorMessage);
      
      // Log untuk debugging
      console.error('Validation errors:', errors);
      console.error('Form data:', formData.value);
    } else {
      toast.error('Error', error.response?.data?.message || 'Gagal menambahkan pembelian');
    }
  } finally {
    submitting.value = false;
  }
};

const resetForm = () => {
  formData.value = {
    supplier_id: '',
    purchase_date: new Date().toISOString().split('T')[0],
    purchase_order_id: null,
    note_number: '',
    note_photo: null,
    items: [
      {
        raw_material_id: '',
        quantity: '',
        unit: '',
        unit_price: ''
      }
    ]
  };
};

const handleImageError = (event) => {
  event.target.style.display = 'none';
  const parent = event.target.parentElement;
  if (parent) {
    parent.innerHTML = '<p class="text-sm text-gray-500 text-center py-4">Foto tidak dapat dimuat</p>';
  }
};

const selectedPurchase = ref(null);
const loadingDetail = ref(false);
const showDetailModal = ref(false);
const activeItemsTab = ref('bahan-menu');

const viewPurchase = async (purchase) => {
  activeItemsTab.value = 'bahan-menu'; // Reset tab saat buka detail baru
  selectedPurchase.value = purchase;
  loadingDetail.value = true;
  showDetailModal.value = true;
  
  try {
    // Load full purchase details
    const response = await axios.get(`/purchases/${purchase.id}`);
    selectedPurchase.value = response.data.data || response.data || purchase;
  } catch (error) {
    console.error('Error loading purchase detail:', error);
    toast.error('Error', 'Gagal memuat detail pembelian');
  } finally {
    loadingDetail.value = false;
  }
};

// Watch for modal opening to reload data
watch(showAddModal, (isOpen) => {
  if (isOpen) {
    // Reload suppliers and raw materials when modal opens
    loadSuppliers();
    loadRawMaterials();
  }
});

onMounted(() => {
  loadPurchases();
  // Load suppliers and raw materials on mount, but will reload when modal opens
  loadSuppliers();
  loadRawMaterials();
});
</script>
