<template>
  <div class="p-4 space-y-4">
    <!-- Header -->
    <div class="flex items-center justify-between">
      <h2 class="text-xl font-bold text-gray-900">User Management</h2>
      <AndroidButton @click="showModal = true" variant="primary" size="sm">
        <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        Tambah User
      </AndroidButton>
    </div>

    <!-- Filters -->
    <div class="flex gap-2">
      <select v-model="filters.role_id" @change="loadData" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg">
        <option value="">Semua Role</option>
        <option v-for="role in roles" :key="role.id" :value="role.id">{{ role.name }}</option>
      </select>
      <AndroidInput
        v-model="filters.search"
        placeholder="Cari nama/email..."
        @input="loadData"
        class="flex-1"
      />
    </div>

    <!-- List -->
    <div v-if="loading" class="text-center py-8">
      <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
    </div>

    <div v-else-if="users.length === 0" class="text-center py-8 text-gray-500">
      Tidak ada user
    </div>

    <div v-else class="space-y-3">
      <AndroidCard
        v-for="user in users"
        :key="user.id"
        class="p-4"
      >
        <div class="flex items-start justify-between">
          <div class="flex-1">
            <h3 class="font-semibold text-gray-900">{{ user.name }}</h3>
            <p class="text-sm text-gray-600 mt-1">{{ user.email }}</p>
            <p class="text-xs text-gray-500 mt-1">
              Role: {{ user.role?.name || 'Tidak ada role' }}
            </p>
          </div>
          <div class="flex items-center gap-2">
            <span
              :class="user.role?.slug === 'admin-sppg' ? 'bg-purple-100 text-purple-700' : 'bg-gray-100 text-gray-700'"
              class="px-2 py-1 text-xs rounded-full"
            >
              {{ user.role?.name || 'No Role' }}
            </span>
            <button
              @click="editUser(user)"
              class="p-1 text-blue-600 hover:bg-blue-50 rounded"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
              </svg>
            </button>
            <button
              @click="deleteUser(user.id)"
              class="p-1 text-red-600 hover:bg-red-50 rounded"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
              </svg>
            </button>
          </div>
        </div>
      </AndroidCard>
    </div>

    <!-- Modal Form -->
    <AndroidModal v-model="showModal" :title="editingUser ? 'Edit User' : 'Tambah User'" @close="resetForm">
      <form @submit.prevent="saveUser" class="space-y-4">
        <AndroidInput
          v-model="form.name"
          label="Nama"
          required
          placeholder="Nama lengkap"
        />
        <AndroidInput
          v-model="form.email"
          label="Email"
          type="email"
          required
          placeholder="user@example.com"
        />
        <AndroidInput
          v-if="!editingUser"
          v-model="form.password"
          label="Password"
          type="password"
          required
          placeholder="Minimal 8 karakter"
        />
        <AndroidInput
          v-if="editingUser"
          v-model="form.password"
          label="Password Baru (Opsional)"
          type="password"
          placeholder="Kosongkan jika tidak ingin mengubah"
        />
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Role</label>
          <select v-model="form.role_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg">
            <option value="">Pilih Role</option>
            <option v-for="role in roles" :key="role.id" :value="role.id">{{ role.name }}</option>
          </select>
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

const users = ref([]);
const roles = ref([]);
const loading = ref(false);
const saving = ref(false);
const showModal = ref(false);
const editingUser = ref(null);

const filters = ref({
  role_id: '',
  search: ''
});

const form = ref({
  name: '',
  email: '',
  password: '',
  role_id: ''
});

const loadData = async () => {
  loading.value = true;
  try {
    const [usersRes, rolesRes] = await Promise.all([
      axios.get('/users'),
      axios.get('/roles')
    ]);
    
    let usersData = usersRes.data.data || usersRes.data;
    
    // Filter by role
    if (filters.value.role_id) {
      usersData = usersData.filter(u => u.role_id == filters.value.role_id);
    }
    
    // Filter by search
    if (filters.value.search) {
      usersData = usersData.filter(u => 
        u.name.toLowerCase().includes(filters.value.search.toLowerCase()) ||
        u.email.toLowerCase().includes(filters.value.search.toLowerCase())
      );
    }
    
    users.value = usersData;
    roles.value = rolesRes.data.data || rolesRes.data;
  } catch (error) {
    toast.error('Error', 'Gagal memuat data');
  } finally {
    loading.value = false;
  }
};

const saveUser = async () => {
  saving.value = true;
  try {
    const data = { ...form.value };
    if (!data.password || data.password === '') {
      delete data.password;
    }
    
    if (editingUser.value && editingUser.value.id) {
      await axios.put(`/users/${editingUser.value.id}`, data);
      toast.success('Berhasil', 'User berhasil diupdate');
    } else {
      await axios.post('/users', data);
      toast.success('Berhasil', 'User berhasil ditambahkan');
    }
    showModal.value = false;
    resetForm();
    loadData();
  } catch (error) {
    toast.error('Error', error.response?.data?.message || 'Gagal menyimpan');
  } finally {
    saving.value = false;
  }
};

const editUser = (user) => {
  if (!user || !user.id) {
    toast.error('Error', 'Data user tidak valid');
    return;
  }
  editingUser.value = { ...user };
  form.value = {
    name: user.name,
    email: user.email,
    password: '',
    role_id: user.role_id
  };
  showModal.value = true;
};

const deleteUser = async (id) => {
  if (!confirm('Yakin ingin menghapus user ini?')) return;
  
  try {
    await axios.delete(`/users/${id}`);
    toast.success('Berhasil', 'User berhasil dihapus');
    loadData();
  } catch (error) {
    toast.error('Error', 'Gagal menghapus');
  }
};

const resetForm = () => {
  form.value = {
    name: '',
    email: '',
    password: '',
    role_id: ''
  };
  editingUser.value = null;
};

onMounted(() => {
  loadData();
});
</script>
