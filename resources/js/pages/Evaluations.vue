<template>
  <div class="p-4 space-y-4">
    <h2 class="text-lg font-semibold text-gray-900 mb-4">Evaluasi SPPG</h2>

    <!-- Tabs -->
    <div class="flex space-x-2 overflow-x-auto pb-2">
      <button
        v-for="tab in tabs"
        :key="tab.id"
        @click="activeTab = tab.id"
        class="px-4 py-2 rounded-full text-sm font-medium whitespace-nowrap transition-colors"
        :class="activeTab === tab.id 
          ? 'bg-blue-600 text-white' 
          : 'bg-gray-100 text-gray-700 hover:bg-gray-200'"
      >
        {{ tab.label }}
      </button>
    </div>

    <!-- Remaining Portions -->
    <div v-if="activeTab === 'portions'" class="space-y-4">
      <!-- Chart -->
      <AndroidCard v-if="remainingPortions.length > 0" class="p-4">
        <h3 class="text-md font-semibold text-gray-900 mb-4">Grafik Sisa Porsi</h3>
        <div class="h-64">
          <BarChart :data="remainingPortionsChartData" />
        </div>
      </AndroidCard>

      <!-- List -->
      <div class="space-y-3">
        <AndroidCard v-for="item in remainingPortions" :key="item.date" class="p-4">
          <div class="flex items-start justify-between">
            <div class="flex-1">
              <h3 class="font-semibold text-gray-900 mb-1">{{ item.dish_name }}</h3>
              <p class="text-sm text-gray-500 mb-2">{{ formatDate(item.date) }}</p>
              <div class="flex items-center space-x-4">
                <div>
                  <p class="text-xs text-gray-500">Rencana</p>
                  <p class="text-sm font-medium">{{ item.planned_portions }} porsi</p>
                </div>
                <div>
                  <p class="text-xs text-gray-500">Aktual</p>
                  <p class="text-sm font-medium">{{ item.actual_portions }} porsi</p>
                </div>
                <div>
                  <p class="text-xs text-gray-500">Sisa</p>
                  <p class="text-sm font-bold text-orange-600">{{ item.remaining_portions }} porsi</p>
                </div>
              </div>
            </div>
          </div>
        </AndroidCard>
      </div>
    </div>

    <!-- Material Efficiency -->
    <div v-if="activeTab === 'efficiency'" class="space-y-4">
      <!-- Chart -->
      <AndroidCard v-if="materialEfficiency.length > 0" class="p-4">
        <h3 class="text-md font-semibold text-gray-900 mb-4">Top 10 Bahan Baku Paling Efisien</h3>
        <div class="h-80">
          <BarChart :data="efficiencyChartData" :options="efficiencyChartOptions" />
        </div>
      </AndroidCard>

      <!-- List -->
      <div class="space-y-3">
        <AndroidCard 
          v-for="(item, index) in materialEfficiency" 
          :key="item.raw_material_id"
          class="p-4"
        >
          <div class="flex items-start justify-between">
            <div class="flex-1">
              <div class="flex items-center space-x-2 mb-2">
                <span class="w-6 h-6 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-xs font-bold">
                  {{ index + 1 }}
                </span>
                <h3 class="font-semibold text-gray-900">{{ item.raw_material_name }}</h3>
              </div>
              <div class="grid grid-cols-2 gap-3 mt-3">
                <div>
                  <p class="text-xs text-gray-500">Total Porsi</p>
                  <p class="text-sm font-medium">{{ item.total_portions }}</p>
                </div>
                <div>
                  <p class="text-xs text-gray-500">Total Biaya</p>
                  <p class="text-sm font-medium">{{ formatCurrency(item.total_cost) }}</p>
                </div>
                <div>
                  <p class="text-xs text-gray-500">Efisiensi</p>
                  <p class="text-sm font-bold text-green-600">
                    {{ item.efficiency_ratio.toFixed(2) }} porsi/1000rp
                  </p>
                </div>
                <div>
                  <p class="text-xs text-gray-500">Harga Rata-rata</p>
                  <p class="text-sm font-medium">{{ formatCurrency(item.average_price) }}</p>
                </div>
              </div>
            </div>
          </div>
        </AndroidCard>
      </div>
    </div>

    <!-- Break & Loss -->
    <div v-if="activeTab === 'breakloss'" class="space-y-4">
      <div class="mb-4">
        <select 
          v-model="breakLossPeriod"
          @change="loadBreakLoss"
          class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
        >
          <option value="daily">Harian</option>
          <option value="weekly">Mingguan</option>
          <option value="monthly">Bulanan</option>
        </select>
      </div>

      <!-- Summary Card -->
      <AndroidCard class="p-4">
        <div class="mb-4">
          <h3 class="font-semibold text-gray-900 mb-2">Ringkasan</h3>
          <div class="grid grid-cols-2 gap-3">
            <div>
              <p class="text-xs text-gray-500">Total Break/Loss</p>
              <p class="text-lg font-bold text-red-600">{{ breakLossData.total_break_loss || 0 }}</p>
            </div>
            <div>
              <p class="text-xs text-gray-500">Total Nilai</p>
              <p class="text-lg font-bold text-red-600">{{ formatCurrency(breakLossData.total_value || 0) }}</p>
            </div>
          </div>
        </div>
      </AndroidCard>

      <!-- Chart by Type -->
      <AndroidCard v-if="breakLossData.by_type && Object.keys(breakLossData.by_type).length > 0" class="p-4">
        <h3 class="text-md font-semibold text-gray-900 mb-4">Breakdown by Type</h3>
        <div class="h-64">
          <DoughnutChart :data="breakLossChartData" />
        </div>
      </AndroidCard>

      <!-- Chart by Material -->
      <AndroidCard v-if="breakLossData.by_material && Object.keys(breakLossData.by_material).length > 0" class="p-4">
        <h3 class="text-md font-semibold text-gray-900 mb-4">Top 5 Bahan Baku dengan Break/Loss Terbanyak</h3>
        <div class="h-64">
          <BarChart :data="breakLossMaterialChartData" />
        </div>
      </AndroidCard>

      <!-- List -->
      <div class="space-y-3">
        <AndroidCard 
          v-for="detail in breakLossData.details" 
          :key="detail.date + detail.material"
          class="p-4"
        >
          <div class="flex items-start justify-between">
            <div class="flex-1">
              <h3 class="font-semibold text-gray-900 mb-1">{{ detail.material }}</h3>
              <p class="text-sm text-gray-500 mb-2">{{ formatDate(detail.date) }}</p>
              <div class="flex items-center space-x-4">
                <div>
                  <p class="text-xs text-gray-500">Jumlah</p>
                  <p class="text-sm font-medium">{{ detail.quantity }} {{ detail.unit }}</p>
                </div>
                <div>
                  <p class="text-xs text-gray-500">Tipe</p>
                  <p class="text-sm font-medium">{{ detail.type }}</p>
                </div>
                <div v-if="detail.value">
                  <p class="text-xs text-gray-500">Nilai</p>
                  <p class="text-sm font-medium">{{ formatCurrency(detail.value) }}</p>
                </div>
              </div>
            </div>
          </div>
        </AndroidCard>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, watch } from 'vue';
import AndroidCard from '../components/AndroidCard.vue';
import BarChart from '../components/BarChart.vue';
import DoughnutChart from '../components/DoughnutChart.vue';
import axios from 'axios';

const activeTab = ref('portions');
const tabs = [
  { id: 'portions', label: 'Sisa Porsi' },
  { id: 'efficiency', label: 'Efisiensi Bahan' },
  { id: 'breakloss', label: 'Break & Loss' }
];

const remainingPortions = ref([]);
const materialEfficiency = ref([]);
const breakLossData = ref({ details: [], by_type: {}, by_material: {} });
const breakLossPeriod = ref('daily');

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

// Chart Data for Remaining Portions
const remainingPortionsChartData = computed(() => {
  const labels = remainingPortions.value.map(item => item.dish_name);
  const plannedData = remainingPortions.value.map(item => item.planned_portions);
  const actualData = remainingPortions.value.map(item => item.actual_portions);
  const remainingData = remainingPortions.value.map(item => item.remaining_portions);

  return {
    labels,
    datasets: [
      {
        label: 'Rencana',
        data: plannedData,
        backgroundColor: 'rgba(59, 130, 246, 0.5)',
        borderColor: 'rgb(59, 130, 246)',
        borderWidth: 1
      },
      {
        label: 'Aktual',
        data: actualData,
        backgroundColor: 'rgba(34, 197, 94, 0.5)',
        borderColor: 'rgb(34, 197, 94)',
        borderWidth: 1
      },
      {
        label: 'Sisa',
        data: remainingData,
        backgroundColor: 'rgba(249, 115, 22, 0.5)',
        borderColor: 'rgb(249, 115, 22)',
        borderWidth: 1
      }
    ]
  };
});

// Chart Data for Material Efficiency
const efficiencyChartData = computed(() => {
  const top10 = materialEfficiency.value.slice(0, 10);
  const labels = top10.map(item => item.raw_material_name);
  const efficiencyData = top10.map(item => item.efficiency_ratio);

  return {
    labels,
    datasets: [
      {
        label: 'Efisiensi (porsi/1000rp)',
        data: efficiencyData,
        backgroundColor: 'rgba(34, 197, 94, 0.6)',
        borderColor: 'rgb(34, 197, 94)',
        borderWidth: 1
      }
    ]
  };
});

const efficiencyChartOptions = {
  indexAxis: 'y',
  plugins: {
    legend: {
      display: false
    }
  }
};

// Chart Data for Break & Loss by Type
const breakLossChartData = computed(() => {
  if (!breakLossData.value.by_type || Object.keys(breakLossData.value.by_type).length === 0) {
    return { labels: [], datasets: [] };
  }

  const labels = Object.keys(breakLossData.value.by_type);
  const values = labels.map(type => breakLossData.value.by_type[type].value || 0);

  const colors = [
    'rgba(239, 68, 68, 0.6)',
    'rgba(249, 115, 22, 0.6)',
    'rgba(234, 179, 8, 0.6)',
    'rgba(34, 197, 94, 0.6)'
  ];

  return {
    labels,
    datasets: [
      {
        data: values,
        backgroundColor: colors.slice(0, labels.length),
        borderWidth: 1
      }
    ]
  };
});

// Chart Data for Break & Loss by Material
const breakLossMaterialChartData = computed(() => {
  if (!breakLossData.value.by_material || Object.keys(breakLossData.value.by_material).length === 0) {
    return { labels: [], datasets: [] };
  }

  const materials = Object.entries(breakLossData.value.by_material)
    .sort((a, b) => b[1].value - a[1].value)
    .slice(0, 5);

  const labels = materials.map(([name]) => name);
  const values = materials.map(([, data]) => data.value || 0);

  return {
    labels,
    datasets: [
      {
        label: 'Nilai Break/Loss (Rp)',
        data: values,
        backgroundColor: 'rgba(239, 68, 68, 0.6)',
        borderColor: 'rgb(239, 68, 68)',
        borderWidth: 1
      }
    ]
  };
});

const loadRemainingPortions = async () => {
  try {
    const response = await axios.get('/evaluations/remaining-portions');
    remainingPortions.value = response.data.data || [];
  } catch (error) {
    console.error('Error loading remaining portions:', error);
  }
};

const loadMaterialEfficiency = async () => {
  try {
    const response = await axios.get('/evaluations/material-efficiency');
    materialEfficiency.value = response.data.data || [];
  } catch (error) {
    console.error('Error loading material efficiency:', error);
  }
};

const loadBreakLoss = async () => {
  try {
    const response = await axios.get('/evaluations/break-loss', {
      params: {
        period: breakLossPeriod.value
      }
    });
    breakLossData.value = response.data || { details: [], by_type: {}, by_material: {} };
  } catch (error) {
    console.error('Error loading break loss:', error);
  }
};

watch(breakLossPeriod, () => {
  loadBreakLoss();
});

onMounted(() => {
  loadRemainingPortions();
  loadMaterialEfficiency();
  loadBreakLoss();
});
</script>
