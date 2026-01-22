<template>
  <div class="p-4 space-y-4">
    <div class="flex items-center justify-between mb-6">
      <h1 class="text-2xl font-bold text-gray-900">Manajemen Instansi</h1>
      <button
        @click="showModal = true"
        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors"
      >
        + Tambah Instansi
      </button>
    </div>

    <div v-if="loading" class="text-center py-8">
      <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
    </div>

    <div v-else-if="institutions.length === 0" class="text-center py-8 text-gray-500">
      Belum ada instansi
    </div>

    <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
      <div
        v-for="institution in institutions"
        :key="institution.id"
        class="bg-white rounded-lg shadow-sm border border-gray-200 p-4"
      >
        <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ institution.name }}</h3>
        <p class="text-sm text-gray-600 mb-1">Kode: {{ institution.code }}</p>
        <p v-if="institution.address" class="text-sm text-gray-600 mb-1">{{ institution.address }}</p>
        <p v-if="institution.phone" class="text-sm text-gray-600 mb-1">Telp: {{ institution.phone }}</p>
        <p v-if="institution.email" class="text-sm text-gray-600 mb-1">Email: {{ institution.email }}</p>
        <div class="mt-3 flex gap-2">
          <button
            @click="editInstitution(institution)"
            class="px-3 py-1 text-sm bg-blue-100 text-blue-700 rounded hover:bg-blue-200"
          >
            Edit
          </button>
          <button
            @click="deleteInstitution(institution.id)"
            class="px-3 py-1 text-sm bg-red-100 text-red-700 rounded hover:bg-red-200"
          >
            Hapus
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';

const institutions = ref([]);
const loading = ref(false);
const showModal = ref(false);

const loadInstitutions = async () => {
  loading.value = true;
  try {
    const response = await axios.get('/institutions');
    institutions.value = Array.isArray(response.data) ? response.data : [];
  } catch (error) {
    console.error('Error loading institutions:', error);
    institutions.value = [];
  } finally {
    loading.value = false;
  }
};

const editInstitution = (institution) => {
  // TODO: Implement edit functionality
  console.log('Edit institution:', institution);
};

const deleteInstitution = async (id) => {
  if (!confirm('Apakah Anda yakin ingin menghapus instansi ini?')) return;
  
  try {
    await axios.delete(`/institutions/${id}`);
    await loadInstitutions();
  } catch (error) {
    console.error('Error deleting institution:', error);
    alert('Gagal menghapus instansi');
  }
};

onMounted(() => {
  loadInstitutions();
});
</script>
