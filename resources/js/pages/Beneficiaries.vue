<template>
  <div class="p-4 space-y-4">
    <!-- Header -->
    <div class="flex items-center justify-between">
      <h2 class="text-xl font-bold text-gray-900">Penerima Manfaat</h2>
      <AndroidButton @click="showModal = true" variant="primary" size="sm">
        <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        Tambah
      </AndroidButton>
    </div>

    <!-- Filters -->
    <div class="flex gap-2">
      <select v-model="filters.category_id" @change="loadData" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg">
        <option value="">Semua Kategori</option>
        <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
      </select>
      <AndroidInput
        v-model="filters.search"
        placeholder="Cari nama..."
        @input="loadData"
        class="flex-1"
      />
    </div>

    <!-- List -->
    <div v-if="loading" class="text-center py-8">
      <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
    </div>

    <div v-else-if="beneficiaries.length === 0" class="text-center py-8 text-gray-500">
      Tidak ada data
    </div>

    <div v-else class="space-y-3">
      <AndroidCard
        v-for="beneficiary in beneficiaries"
        :key="beneficiary.id"
        clickable
        @click="viewDetail(beneficiary)"
        class="p-4"
      >
        <div class="flex items-start justify-between">
          <div class="flex-1">
            <h3 class="font-semibold text-gray-900">{{ beneficiary.name }}</h3>
            <p class="text-sm text-gray-600 mt-1">
              {{ beneficiary.category?.name }}
              <span v-if="beneficiary.birth_date" class="ml-2">
                • {{ calculateAge(beneficiary.birth_date) }} tahun
              </span>
            </p>
            <div v-if="beneficiary.health_conditions?.length > 0" class="mt-2 flex flex-wrap gap-1">
              <span
                v-for="hc in beneficiary.health_conditions"
                :key="hc.id"
                class="px-2 py-1 text-xs bg-red-100 text-red-700 rounded-full"
              >
                {{ hc.name }}
              </span>
            </div>
          </div>
          <span
            :class="beneficiary.is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700'"
            class="px-2 py-1 text-xs rounded-full"
          >
            {{ beneficiary.is_active ? 'Aktif' : 'Tidak Aktif' }}
          </span>
        </div>
      </AndroidCard>
    </div>

    <!-- Modal Form -->
    <AndroidModal v-model="showModal" title="Tambah Penerima Manfaat" @close="resetForm">
      <form @submit.prevent="saveBeneficiary" class="space-y-4">
        <AndroidInput
          v-model="form.name"
          label="Nama"
          required
          placeholder="Nama lengkap"
        />
        <AndroidInput
          v-model="form.code"
          label="Kode (Opsional)"
          placeholder="Kode unik"
        />
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
          <select v-model="form.beneficiary_category_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg">
            <option value="">Pilih Kategori</option>
            <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
          </select>
        </div>
        <AndroidInput
          v-model="form.birth_date"
          label="Tanggal Lahir"
          type="date"
        />
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Kelamin</label>
          <select v-model="form.gender" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
            <option value="">Pilih</option>
            <option value="male">Laki-laki</option>
            <option value="female">Perempuan</option>
          </select>
        </div>
        <AndroidInput
          v-model="form.phone"
          label="Telepon"
          placeholder="08xx-xxxx-xxxx"
        />
        <AndroidInput
          v-model="form.address"
          label="Alamat"
          type="textarea"
        />
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Kondisi Kesehatan</label>
          <div class="space-y-2 max-h-40 overflow-y-auto">
            <label
              v-for="hc in healthConditions"
              :key="hc.id"
              class="flex items-center space-x-2 p-2 hover:bg-gray-50 rounded"
            >
              <input
                type="checkbox"
                :value="hc.id"
                v-model="form.health_condition_ids"
                class="rounded border-gray-300"
              />
              <span class="text-sm">{{ hc.name }}</span>
            </label>
          </div>
        </div>
        <div class="flex gap-2 pt-4">
          <AndroidButton type="button" variant="outline" @click="showModal = false" class="flex-1">
            Batal
          </AndroidButton>
          <AndroidButton type="submit" variant="primary" :loading="saving" class="flex-1">
            Simpan
          </AndroidButton>
        </div>
      </form>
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

const beneficiaries = ref([]);
const categories = ref([]);
const healthConditions = ref([]);
const loading = ref(false);
const saving = ref(false);
const showModal = ref(false);

const filters = ref({
  category_id: '',
  search: ''
});

const form = ref({
  name: '',
  code: '',
  beneficiary_category_id: '',
  birth_date: '',
  gender: '',
  phone: '',
  address: '',
  health_condition_ids: []
});

const loadData = async () => {
  loading.value = true;
  try {
    const params = {};
    if (filters.value.category_id) params.category_id = filters.value.category_id;
    if (filters.value.search) params.search = filters.value.search;
    
    const [beneficiariesRes, categoriesRes, healthConditionsRes] = await Promise.all([
      axios.get('/beneficiaries', { params }),
      axios.get('/beneficiary-categories'),
      axios.get('/health-conditions')
    ]);
    
    beneficiaries.value = beneficiariesRes.data.data || beneficiariesRes.data;
    categories.value = categoriesRes.data.data || categoriesRes.data;
    healthConditions.value = healthConditionsRes.data.data || healthConditionsRes.data;
  } catch (error) {
    toast.error('Error', 'Gagal memuat data');
  } finally {
    loading.value = false;
  }
};

const saveBeneficiary = async () => {
  saving.value = true;
  try {
    await axios.post('/beneficiaries', form.value);
    toast.success('Berhasil', 'Penerima manfaat berhasil ditambahkan');
    showModal.value = false;
    resetForm();
    loadData();
  } catch (error) {
    toast.error('Error', error.response?.data?.message || 'Gagal menyimpan');
  } finally {
    saving.value = false;
  }
};

const resetForm = () => {
  form.value = {
    name: '',
    code: '',
    beneficiary_category_id: '',
    birth_date: '',
    gender: '',
    phone: '',
    address: '',
    health_condition_ids: []
  };
};

const viewDetail = (beneficiary) => {
  // TODO: Navigate to detail page or show detail modal
  console.log('View detail:', beneficiary);
};

const calculateAge = (birthDate) => {
  if (!birthDate) return '-';
  const today = new Date();
  const birth = new Date(birthDate);
  let age = today.getFullYear() - birth.getFullYear();
  const monthDiff = today.getMonth() - birth.getMonth();
  if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birth.getDate())) {
    age--;
  }
  return age;
};

onMounted(() => {
  loadData();
});
</script>
