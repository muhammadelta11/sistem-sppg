<template>
  <div class="space-y-4">
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-4">
      <p class="text-sm text-blue-800">
        <strong>Catatan:</strong> Master Bahan Global ini hanya diatur 1 kali dan bisa diubah kalau perlu. 
        Master bahan global digunakan sebagai rule book untuk perhitungan kebutuhan bahan.
      </p>
    </div>

    <div class="flex gap-2">
      <AndroidInput v-model="filters.search" placeholder="Cari bahan..." @input="loadData" class="flex-1" />
      <AndroidButton @click="handleAddClick" variant="primary" size="sm">
        + Tambah Bahan
      </AndroidButton>
    </div>

    <div v-if="loading" class="text-center py-8">
      <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
    </div>

    <div v-else-if="materials.length === 0" class="text-center py-8 text-gray-500">
      Belum ada master bahan global.
    </div>

    <div v-else class="space-y-3">
      <AndroidCard v-for="material in materials" :key="material.id" class="p-4">
        <div class="flex items-start justify-between">
          <div class="flex-1">
            <h3 class="font-semibold text-gray-900">{{ material.nama_bahan }}</h3>
            <div class="mt-2 grid grid-cols-2 gap-4">
              <div>
                <p class="text-xs text-gray-500">Satuan</p>
                <p class="text-sm font-medium text-gray-900">{{ material.satuan }}</p>
              </div>
              <div v-if="material.batas_hampir_habis || material.batas_habis">
                <p class="text-xs text-gray-500">Batas Alert</p>
                <p class="text-sm text-gray-700">
                  <span v-if="material.batas_hampir_habis">Hampir: {{ formatNumber(material.batas_hampir_habis) }}</span>
                  <span v-if="material.batas_hampir_habis && material.batas_habis"> • </span>
                  <span v-if="material.batas_habis">Habis: {{ formatNumber(material.batas_habis) }}</span>
                </p>
              </div>
            </div>
            <p v-if="material.notes" class="text-xs text-gray-500 mt-2">{{ material.notes }}</p>
            <p class="text-xs text-gray-400 mt-2">
              Dibuat oleh: {{ material.creator?.name || '-' }} • 
              {{ formatDate(material.created_at) }}
            </p>
          </div>
          <div v-if="canEdit" class="flex items-center gap-2">
            <button @click.stop="editMaterial(material)" class="p-2 text-blue-600 hover:bg-blue-50 rounded">Edit</button>
            <button @click.stop="deleteMaterial(material)" class="p-2 text-red-600 hover:bg-red-50 rounded">Hapus</button>
          </div>
        </div>
      </AndroidCard>
    </div>

    <AndroidModal v-model="showModal" :title="editingMaterial ? 'Edit Bahan' : 'Tambah Bahan'" @close="handleModalClose" size="md">
      <form @submit.prevent="saveMaterial" class="space-y-4">
        <AndroidInput v-model="form.nama_bahan" label="Nama Bahan Global *" required placeholder="Contoh: Minyak Goreng, Garam" />
        
        <AndroidInput 
          v-model="form.satuan" 
          label="Satuan *" 
          required 
          placeholder="Contoh: ml, gr, kg, liter, buah, sdm, sdt, butir, siung"
        />

        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Batas Hampir Habis (Opsional)</label>
            <AndroidInput 
              v-model.number="form.batas_hampir_habis" 
              type="number" 
              step="0.01" 
              min="0" 
              placeholder="Contoh: 10"
            />
            <p class="text-xs text-gray-500 mt-1">Stok akan status "Hampir Habis" jika ≤ nilai ini</p>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Batas Habis (Opsional)</label>
            <AndroidInput 
              v-model.number="form.batas_habis" 
              type="number" 
              step="0.01" 
              min="0" 
              placeholder="Contoh: 5"
            />
            <p class="text-xs text-gray-500 mt-1">Stok akan status "Habis" jika ≤ nilai ini</p>
          </div>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Catatan (Opsional)</label>
          <textarea v-model="form.notes" rows="3" class="w-full px-3 py-2 border rounded-lg" placeholder="Catatan tambahan tentang bahan ini..."></textarea>
        </div>

        <div class="flex gap-2 pt-2">
          <AndroidButton type="button" variant="outline" class="flex-1" @click="handleModalClose">Batal</AndroidButton>
          <AndroidButton type="submit" variant="primary" class="flex-1" :loading="saving">Simpan</AndroidButton>
        </div>
      </form>
    </AndroidModal>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import axios from 'axios';
import AndroidCard from '../components/AndroidCard.vue';
import AndroidButton from '../components/AndroidButton.vue';
import AndroidInput from '../components/AndroidInput.vue';
import AndroidModal from '../components/AndroidModal.vue';
import { useToastStore } from '../stores/toast';

const toast = useToastStore();
const materials = ref([]);
const loading = ref(false);
const saving = ref(false);
const showModal = ref(false);
const editingMaterial = ref(null);
const currentUser = ref(null);

const filters = ref({ search: '' });
const form = ref({
  nama_bahan: '',
  satuan: '',
  batas_hampir_habis: null,
  batas_habis: null,
  notes: '',
});

const canCreate = computed(() => {
  if (!currentUser.value) return false;
  const role = currentUser.value?.role?.slug;
  return ['petugas-dapur', 'admin-sppg', 'admin'].includes(role);
});

const canEdit = computed(() => {
  if (!currentUser.value) return false;
  const role = currentUser.value?.role?.slug;
  return ['petugas-dapur', 'admin-sppg', 'admin'].includes(role);
});

const loadData = async () => {
  loading.value = true;
  try {
    const params = {};
    if (filters.value.search) {
      params.search = filters.value.search;
    }
    const res = await axios.get('/master-bahan-global', { params });
    materials.value = res.data.data || [];
  } catch (error) {
    console.error('Error loading materials:', error);
    toast.error('Error', 'Gagal memuat data bahan');
  } finally {
    loading.value = false;
  }
};

const handleAddClick = () => {
  editingMaterial.value = null;
  form.value = {
    nama_bahan: '',
    satuan: '',
    batas_hampir_habis: null,
    batas_habis: null,
    notes: '',
  };
  showModal.value = true;
};

const editMaterial = (material) => {
  editingMaterial.value = material;
  form.value = {
    nama_bahan: material.nama_bahan,
    satuan: material.satuan,
    batas_hampir_habis: material.batas_hampir_habis || null,
    batas_habis: material.batas_habis || null,
    notes: material.notes || '',
  };
  showModal.value = true;
};

const saveMaterial = async () => {
  saving.value = true;
  try {
    const payload = {
      nama_bahan: form.value.nama_bahan,
      satuan: form.value.satuan,
      batas_hampir_habis: form.value.batas_hampir_habis || null,
      batas_habis: form.value.batas_habis || null,
      notes: form.value.notes || null,
    };

    if (editingMaterial.value) {
      await axios.put(`/master-bahan-global/${editingMaterial.value.id}`, payload);
      toast.success('Berhasil', 'Master bahan global berhasil diupdate');
    } else {
      await axios.post('/master-bahan-global', payload);
      toast.success('Berhasil', 'Master bahan global berhasil dibuat');
    }

    handleModalClose();
    await loadData();
  } catch (error) {
    console.error('Error saving material:', error);
    const message = error.response?.data?.message || 'Gagal menyimpan data';
    toast.error('Error', message);
  } finally {
    saving.value = false;
  }
};

const deleteMaterial = async (material) => {
  if (!confirm(`Yakin ingin menghapus "${material.nama_bahan}"?`)) {
    return;
  }

  try {
    await axios.delete(`/master-bahan-global/${material.id}`);
    toast.success('Berhasil', 'Master bahan global berhasil dihapus');
    await loadData();
  } catch (error) {
    console.error('Error deleting material:', error);
    const message = error.response?.data?.message || 'Gagal menghapus data';
    toast.error('Error', message);
  }
};

const handleModalClose = () => {
  showModal.value = false;
  editingMaterial.value = null;
  form.value = {
    nama_bahan: '',
    satuan: '',
    batas_hampir_habis: null,
    batas_habis: null,
    notes: '',
  };
};

const formatNumber = (num) => {
  if (!num) return '0';
  return new Intl.NumberFormat('id-ID', {
    minimumFractionDigits: 0,
    maximumFractionDigits: 2,
  }).format(num);
};

const formatDate = (date) => {
  if (!date) return '-';
  try {
    return new Date(date).toLocaleDateString('id-ID', {
      day: 'numeric',
      month: 'short',
      year: 'numeric',
    });
  } catch (e) {
    return date;
  }
};

const loadCurrentUser = async () => {
  try {
    const res = await axios.get('/auth/user');
    currentUser.value = res.data.user || res.data.data || res.data;
  } catch (error) {
    console.error('Error loading user:', error);
  }
};

onMounted(async () => {
  await loadCurrentUser();
  await loadData();
});
</script>

