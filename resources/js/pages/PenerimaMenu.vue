<template>
  <div class="p-4 space-y-6">
    <div class="mb-6">
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-bold text-gray-900">Menu Penerima</h1>
          <p class="text-sm text-gray-600 mt-1">Kelola menu harian per kategori penerima</p>
        </div>
        <button
          @click="$router.push({ name: 'nutritionist-dashboard' })"
          class="flex items-center gap-2 px-4 py-2 text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-lg transition"
        >
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
          </svg>
          Kembali
        </button>
      </div>
    </div>

    <div class="mb-6">
      <div class="border-b border-gray-200">
        <nav class="-mb-px flex space-x-8">
          <button
            @click="activeTab = 'daily-menu'"
            :class="[
              'py-4 px-1 border-b-2 font-medium text-sm transition',
              activeTab === 'daily-menu'
                ? 'border-blue-500 text-blue-600'
                : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'
            ]"
          >
            Menu Harian
          </button>
          <button
            @click="activeTab = 'total-porsi'"
            :class="[
              'py-4 px-1 border-b-2 font-medium text-sm transition',
              activeTab === 'total-porsi'
                ? 'border-blue-500 text-blue-600'
                : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'
            ]"
          >
            Total Porsi
          </button>
          <button
            @click="activeTab = 'raw-materials-summary'"
            :class="[
              'py-4 px-1 border-b-2 font-medium text-sm transition',
              activeTab === 'raw-materials-summary'
                ? 'border-blue-500 text-blue-600'
                : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'
            ]"
          >
            Ringkasan Bahan Baku
          </button>
          <button
            @click="activeTab = 'ajukan'"
            :class="[
              'py-4 px-1 border-b-2 font-medium text-sm transition',
              activeTab === 'ajukan'
                ? 'border-blue-500 text-blue-600'
                : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'
            ]"
          >
            Ajukan
          </button>
        </nav>
      </div>
    </div>

    <div v-if="activeTab === 'daily-menu'">
      <DailyMenuDetails />
    </div>

    <div v-if="activeTab === 'total-porsi'">
      <TotalPorsi />
    </div>

    <div v-if="activeTab === 'raw-materials-summary'">
      <RawMaterialsSummary />
    </div>

    <div v-if="activeTab === 'ajukan'">
      <AjukanBahan />
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import DailyMenuDetails from './DailyMenuDetails.vue';
import RawMaterialsSummary from './RawMaterialsSummary.vue';
import TotalPorsi from './TotalPorsi.vue';
import AjukanBahan from './AjukanBahan.vue';

const activeTab = ref('daily-menu');
</script>

