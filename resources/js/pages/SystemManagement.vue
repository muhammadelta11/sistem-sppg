<template>
  <div class="p-4 space-y-4">
    <!-- Header -->
    <div class="mb-4">
      <h2 class="text-xl font-bold text-gray-900">Konfigurasi Sistem SPPG</h2>
      <p class="text-sm text-gray-600 mt-1">Kelola konfigurasi dan pengaturan untuk SPPG Anda</p>
    </div>

    <!-- Menu Grid -->
    <div class="grid grid-cols-2 gap-3">
      <router-link
        v-for="menu in managementMenus"
        :key="menu.name"
        :to="{ name: menu.name }"
        class="block"
      >
        <AndroidCard clickable class="p-4 text-center">
          <div class="w-12 h-12 mx-auto mb-2 bg-blue-100 rounded-full flex items-center justify-center">
            <component :is="menu.icon" class="w-6 h-6 text-blue-600" />
          </div>
          <p class="text-sm font-medium text-gray-900">{{ menu.label }}</p>
        </AndroidCard>
      </router-link>
    </div>

    <!-- System Config -->
    <AndroidCard class="p-4">
      <h3 class="font-semibold text-gray-900 mb-4">Pengaturan SPPG</h3>
      <p class="text-xs text-gray-500 mb-4">Konfigurasi khusus untuk SPPG Anda (bukan platform-wide)</p>
      <div class="space-y-3">
        <div v-for="config in systemConfigs" :key="config.key" class="flex items-center justify-between">
          <div>
            <p class="text-sm font-medium text-gray-900">{{ config.description || config.key }}</p>
            <p class="text-xs text-gray-500">{{ config.category }}</p>
          </div>
          <div class="flex items-center gap-2">
            <span class="text-sm text-gray-600">{{ config.value }}</span>
            <button
              @click="editConfig(config)"
              class="p-1 text-blue-600 hover:bg-blue-50 rounded"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
              </svg>
            </button>
          </div>
        </div>
      </div>
    </AndroidCard>
  </div>
</template>

<script setup>
import { ref, onMounted, h } from 'vue';
import axios from 'axios';
import AndroidCard from '../components/AndroidCard.vue';
import { useToastStore } from '../stores/toast';

const toast = useToastStore();

const systemConfigs = ref([]);

const managementMenus = [
  { name: 'beneficiaries', label: 'Penerima Manfaat', icon: 'UsersIcon' },
  { name: 'nutrition', label: 'Manajemen Gizi', icon: 'HeartIcon' },
  { name: 'approvals', label: 'Approval', icon: 'CheckIcon' },
  { name: 'notifications', label: 'Notifikasi', icon: 'BellIcon' },
  { name: 'ai-engine', label: 'AI Engine', icon: 'CpuIcon' },
  { name: 'reports', label: 'Laporan', icon: 'FileIcon' }
];

const UsersIcon = {
  setup: () => () => h('svg', {
    fill: 'none',
    stroke: 'currentColor',
    viewBox: '0 0 24 24'
  }, [
    h('path', {
      'stroke-linecap': 'round',
      'stroke-linejoin': 'round',
      'stroke-width': '2',
      d: 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z'
    })
  ])
};

const loadConfigs = async () => {
  try {
    // TODO: Create API endpoint for system configs
    // const response = await axios.get('/system-configs');
    // systemConfigs.value = response.data;
  } catch (error) {
    console.error('Error loading configs:', error);
  }
};

const editConfig = (config) => {
  // TODO: Show edit modal
  console.log('Edit config:', config);
};

onMounted(() => {
  loadConfigs();
});
</script>
