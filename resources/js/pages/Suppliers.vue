<template>
  <div class="p-4 space-y-4">
    <div class="flex items-center justify-between mb-4">
      <h2 class="text-lg font-semibold text-gray-900">Supplier</h2>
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

    <div v-else-if="suppliers.length === 0" class="text-center py-12">
      <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
      </svg>
      <p class="mt-2 text-sm text-gray-500">Belum ada supplier</p>
    </div>

    <div v-else class="space-y-3">
      <AndroidCard
        v-for="supplier in suppliers"
        :key="supplier.id"
        clickable
        class="p-4"
        @click="viewSupplier(supplier)"
      >
        <div class="flex items-start justify-between">
          <div class="flex-1">
            <h3 class="font-semibold text-gray-900 mb-1">{{ supplier.name }}</h3>
            <p class="text-sm text-gray-500 mb-2">Kode: {{ supplier.code }}</p>
            <div class="flex items-center space-x-2">
              <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
              </svg>
              <p class="text-sm text-gray-600">{{ supplier.phone || '-' }}</p>
            </div>
            <div v-if="supplier.contacts && supplier.contacts.length > 0" class="mt-2">
              <p class="text-xs text-gray-500">
                {{ supplier.contacts.length }} kontak terdaftar
              </p>
            </div>
          </div>
          <div class="ml-4 flex space-x-2">
            <button
              @click.stop="editSupplier(supplier)"
              class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors"
              title="Edit"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
              </svg>
            </button>
            <button
              @click.stop="deleteSupplier(supplier)"
              class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors"
              title="Hapus"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
              </svg>
            </button>
          </div>
        </div>
      </AndroidCard>
    </div>

    <!-- Add/Edit Supplier Modal -->
    <AndroidModal
      v-model:show="showAddModal"
      :title="editingSupplier && editingSupplier.id ? 'Edit Supplier' : 'Tambah Supplier'"
      size="lg"
      @close="resetForm"
    >
      <form @submit.prevent="handleCreateSupplier" class="space-y-4">
        <AndroidInput
          v-model="formData.name"
          label="Nama Supplier"
          placeholder="Masukkan nama supplier"
          :required="true"
        />

        <AndroidInput
          v-model="formData.code"
          label="Kode Supplier"
          placeholder="Masukkan kode supplier"
          :required="true"
        />

        <AndroidInput
          v-model="formData.address"
          label="Alamat"
          placeholder="Masukkan alamat"
        />

        <div class="grid grid-cols-2 gap-4">
          <AndroidInput
            v-model="formData.phone"
            label="Telepon"
            placeholder="Masukkan nomor telepon"
          />

          <AndroidInput
            v-model="formData.email"
            label="Email"
            type="email"
            placeholder="Masukkan email"
          />
        </div>

        <div class="space-y-2">
          <label class="block text-sm font-medium text-gray-700">Kontak Supplier</label>
          <div
            v-for="(contact, index) in formData.contacts"
            :key="index"
            class="p-4 border border-gray-200 rounded-lg space-y-3"
          >
            <div class="flex items-center justify-between">
              <span class="text-sm font-medium text-gray-700">Kontak {{ index + 1 }}</span>
              <button
                v-if="formData.contacts.length > 1"
                @click="removeContact(index)"
                type="button"
                class="text-red-600 hover:text-red-700 text-sm"
              >
                Hapus
              </button>
            </div>
            <AndroidInput
              v-model="contact.name"
              label="Nama"
              placeholder="Nama kontak"
              :required="true"
            />
            <div class="grid grid-cols-2 gap-3">
              <AndroidInput
                v-model="contact.phone"
                label="Telepon"
                placeholder="Nomor telepon"
                :required="true"
              />
              <AndroidInput
                v-model="contact.email"
                label="Email"
                type="email"
                placeholder="Email kontak"
              />
            </div>
            <div class="grid grid-cols-2 gap-3">
              <AndroidInput
                v-model="contact.position"
                label="Jabatan"
                placeholder="Jabatan"
              />
              <div class="flex items-center space-x-2">
                <input
                  v-model="contact.is_primary"
                  type="checkbox"
                  :id="`primary-${index}`"
                  class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                />
                <label :for="`primary-${index}`" class="text-sm text-gray-700">
                  Kontak Utama
                </label>
              </div>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Metode Kontak</label>
              <select
                v-model="contact.contact_method"
                class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
              >
                <option value="whatsapp">WhatsApp</option>
                <option value="email">Email</option>
                <option value="phone">Telepon</option>
                <option value="sms">SMS</option>
              </select>
            </div>
          </div>
          <AndroidButton
            type="button"
            variant="outline"
            size="sm"
            @click="addContact"
            class="w-full"
          >
            + Tambah Kontak
          </AndroidButton>
        </div>
      </form>

      <template #footer>
        <AndroidButton variant="outline" @click="showAddModal = false; resetForm()">
          Batal
        </AndroidButton>
        <AndroidButton @click="handleCreateSupplier" :loading="submitting">
          {{ editingSupplier && editingSupplier.id ? 'Update' : 'Simpan' }}
        </AndroidButton>
      </template>
    </AndroidModal>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import AndroidCard from '../components/AndroidCard.vue';
import AndroidButton from '../components/AndroidButton.vue';
import AndroidInput from '../components/AndroidInput.vue';
import AndroidModal from '../components/AndroidModal.vue';
import { useToastStore } from '../stores/toast';
import axios from 'axios';

const toast = useToastStore();
const suppliers = ref([]);
const loading = ref(false);
const submitting = ref(false);
const showAddModal = ref(false);
const editingSupplier = ref(null);

const formData = ref({
  name: '',
  code: '',
  address: '',
  phone: '',
  email: '',
  contacts: [
    {
      name: '',
      phone: '',
      email: '',
      position: '',
      is_primary: true,
      contact_method: 'whatsapp'
    }
  ]
});

const loadSuppliers = async () => {
  loading.value = true;
  try {
    const response = await axios.get('/suppliers');
    // Handle both response formats: {data: [...]} or [...]
    suppliers.value = response.data?.data || response.data || [];
  } catch (error) {
    console.error('Error loading suppliers:', error);
    if (error.response?.status === 403) {
      toast.error('Error', 'Anda tidak memiliki akses untuk melihat supplier');
    } else {
      toast.error('Error', 'Gagal memuat data supplier');
    }
  } finally {
    loading.value = false;
  }
};

const addContact = () => {
  formData.value.contacts.push({
    name: '',
    phone: '',
    email: '',
    position: '',
    is_primary: false,
    contact_method: 'whatsapp'
  });
};

const removeContact = (index) => {
  formData.value.contacts.splice(index, 1);
};

const handleCreateSupplier = async () => {
  // Validate form
  if (!formData.value.name || !formData.value.code) {
    toast.error('Error', 'Nama dan kode supplier wajib diisi');
    return;
  }

  if (!formData.value.contacts || formData.value.contacts.length === 0) {
    toast.error('Error', 'Minimal harus ada 1 kontak supplier');
    return;
  }

  // Validate contacts
  for (let i = 0; i < formData.value.contacts.length; i++) {
    const contact = formData.value.contacts[i];
    if (!contact.name || !contact.phone) {
      toast.error('Error', `Kontak ${i + 1}: Nama dan telepon wajib diisi`);
      return;
    }
  }

  submitting.value = true;
  try {
    if (editingSupplier.value && editingSupplier.value.id) {
      const response = await axios.put(`/suppliers/${editingSupplier.value.id}`, formData.value);
      toast.success('Berhasil', response.data?.message || 'Supplier berhasil diupdate');
    } else {
      const response = await axios.post('/suppliers', formData.value);
      toast.success('Berhasil', response.data?.message || 'Supplier berhasil ditambahkan');
    }
    showAddModal.value = false;
    resetForm();
    loadSuppliers();
  } catch (error) {
    console.error('Error saving supplier:', error);
    
    if (error.response?.status === 403) {
      toast.error('Error', 'Anda tidak memiliki akses untuk mengubah supplier');
    } else if (error.response?.status === 422) {
      // Validation errors
      const errors = error.response.data?.errors || {};
      const errorMessages = Object.values(errors).flat();
      toast.error('Validasi Error', errorMessages.join(', ') || 'Periksa kembali form yang diisi');
    } else {
      const errorMessage = error.response?.data?.message 
        || error.response?.data?.errors 
        || 'Gagal menyimpan supplier';
      toast.error('Error', typeof errorMessage === 'string' ? errorMessage : 'Gagal menyimpan supplier');
    }
  } finally {
    submitting.value = false;
  }
};

const editSupplier = (supplier) => {
  if (!supplier || !supplier.id) {
    toast.error('Error', 'Data supplier tidak valid');
    return;
  }

  editingSupplier.value = { ...supplier }; // Create a copy to avoid reference issues
  formData.value = {
    name: supplier.name || '',
    code: supplier.code || '',
    address: supplier.address || '',
    phone: supplier.phone || '',
    email: supplier.email || '',
    contacts: supplier.contacts && supplier.contacts.length > 0
      ? supplier.contacts.map(c => ({
          name: c.name || '',
          phone: c.phone || '',
          email: c.email || '',
          position: c.position || '',
          is_primary: c.is_primary || false,
          contact_method: c.contact_method || 'whatsapp'
        }))
      : [{
          name: '',
          phone: '',
          email: '',
          position: '',
          is_primary: true,
          contact_method: 'whatsapp'
        }]
  };
  showAddModal.value = true;
};

const deleteSupplier = async (supplier) => {
  if (!confirm(`Yakin ingin menghapus supplier ${supplier.name}?`)) return;

  try {
    const response = await axios.delete(`/suppliers/${supplier.id}`);
    toast.success('Berhasil', response.data?.message || 'Supplier berhasil dihapus');
    loadSuppliers();
  } catch (error) {
    console.error('Error deleting supplier:', error);
    if (error.response?.status === 403) {
      toast.error('Error', 'Anda tidak memiliki akses untuk menghapus supplier');
    } else if (error.response?.status === 404) {
      toast.error('Error', 'Supplier tidak ditemukan');
    } else {
      const errorMessage = error.response?.data?.message || 'Gagal menghapus supplier';
      toast.error('Error', errorMessage);
    }
  }
};

const resetForm = () => {
  formData.value = {
    name: '',
    code: '',
    address: '',
    phone: '',
    email: '',
    contacts: [
      {
        name: '',
        phone: '',
        email: '',
        position: '',
        is_primary: true,
        contact_method: 'whatsapp'
      }
    ]
  };
  editingSupplier.value = null;
};

const viewSupplier = (supplier) => {
  console.log('View supplier:', supplier);
};

onMounted(() => {
  loadSuppliers();
});
</script>
