<template>
  <div class="p-4 space-y-4">
    <!-- Header -->
    <div class="flex items-center justify-between">
      <h2 class="text-xl font-bold text-gray-900">Manajemen Gizi</h2>
      <div class="flex gap-2">
        <AndroidButton @click="showStandardModal = true" variant="outline" size="sm">
          Standar Gizi
        </AndroidButton>
        <AndroidButton @click="showAnalysisModal = true" variant="primary" size="sm">
          Analisis Menu
        </AndroidButton>
      </div>
    </div>

    <!-- Tabs -->
    <div class="flex border-b border-gray-200">
      <button
        v-for="tab in tabs"
        :key="tab.id"
        @click="activeTab = tab.id"
        :class="activeTab === tab.id ? 'border-b-2 border-blue-600 text-blue-600' : 'text-gray-600'"
        class="px-4 py-2 font-medium"
      >
        {{ tab.label }}
      </button>
    </div>

    <!-- Standards Tab -->
    <div v-if="activeTab === 'standards'" class="space-y-4">
      <div v-if="loading" class="text-center py-8">
        <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
      </div>
      <div v-else-if="standards.length === 0" class="text-center py-8 text-gray-500">
        Belum ada standar gizi. Klik tombol "Standar Gizi" untuk menambahkan.
      </div>
      <div v-else class="space-y-3">
        <AndroidCard v-for="standard in standards" :key="standard.id" class="p-4">
          <div class="flex items-start justify-between">
            <div class="flex-1">
              <h3 class="font-semibold text-gray-900">
                {{ standard.category?.name }} - {{ standard.meal_type }}
              </h3>
              <div class="mt-2 grid grid-cols-2 gap-2 text-sm">
                <div>
                  <span class="text-gray-600">Kalori:</span>
                  <span class="ml-2 font-medium">
                    {{ standard.calories_min || '-' }} - {{ standard.calories_max || '-' }} kkal
                  </span>
                </div>
                <div>
                  <span class="text-gray-600">Protein:</span>
                  <span class="ml-2 font-medium">
                    {{ standard.protein_min || '-' }} - {{ standard.protein_max || '-' }} g
                  </span>
                </div>
                <div>
                  <span class="text-gray-600">Karbohidrat:</span>
                  <span class="ml-2 font-medium">
                    {{ standard.carbs_min || '-' }} - {{ standard.carbs_max || '-' }} g
                  </span>
                </div>
                <div>
                  <span class="text-gray-600">Lemak:</span>
                  <span class="ml-2 font-medium">
                    {{ standard.fat_min || '-' }} - {{ standard.fat_max || '-' }} g
                  </span>
                </div>
              </div>
            </div>
            <span
              v-if="standard.validated_by"
              class="px-2 py-1 text-xs bg-green-100 text-green-700 rounded-full"
            >
              Tervalidasi
            </span>
          </div>
        </AndroidCard>
      </div>
    </div>

    <!-- Analysis Tab -->
    <div v-if="activeTab === 'analysis'" class="space-y-4">
      <div class="flex gap-2">
        <select v-model="analysisFilters.menu_item_id" @change="loadAnalysis" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg">
          <option value="">Pilih Menu Item</option>
          <option v-for="item in menuItems" :key="item.id" :value="item.id">{{ item.name }}</option>
        </select>
        <select v-model="analysisFilters.beneficiary_category_id" @change="loadAnalysis" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg">
          <option value="">Semua Kategori</option>
          <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
        </select>
      </div>

      <div v-if="analysisLoading" class="text-center py-8">
        <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
      </div>
      <div v-else-if="analyses.length === 0" class="text-center py-8 text-gray-500">
        Belum ada analisis. Pilih menu item untuk dianalisis.
      </div>
      <div v-else class="space-y-3">
        <AndroidCard
          v-for="analysis in analyses"
          :key="analysis.id"
          class="p-4"
          :class="{
            'border-green-500': analysis.compliance_status === 'compliant',
            'border-yellow-500': analysis.compliance_status === 'warning',
            'border-red-500': analysis.compliance_status === 'non_compliant'
          }"
        >
          <div class="flex items-start justify-between mb-3">
            <div>
              <h3 class="font-semibold text-gray-900">{{ analysis.menu_item?.name }}</h3>
              <p v-if="analysis.beneficiary_category" class="text-sm text-gray-600">
                {{ analysis.beneficiary_category.name }}
              </p>
            </div>
            <span
              :class="{
                'bg-green-100 text-green-700': analysis.compliance_status === 'compliant',
                'bg-yellow-100 text-yellow-700': analysis.compliance_status === 'warning',
                'bg-red-100 text-red-700': analysis.compliance_status === 'non_compliant'
              }"
              class="px-2 py-1 text-xs rounded-full"
            >
              {{ getStatusLabel(analysis.compliance_status) }}
            </span>
          </div>
          <div class="grid grid-cols-2 gap-2 text-sm">
            <div>
              <span class="text-gray-600">Kalori:</span>
              <span class="ml-2 font-medium">{{ analysis.total_calories }} kkal</span>
            </div>
            <div>
              <span class="text-gray-600">Protein:</span>
              <span class="ml-2 font-medium">{{ analysis.total_protein }} g</span>
            </div>
            <div>
              <span class="text-gray-600">Karbohidrat:</span>
              <span class="ml-2 font-medium">{{ analysis.total_carbs }} g</span>
            </div>
            <div>
              <span class="text-gray-600">Lemak:</span>
              <span class="ml-2 font-medium">{{ analysis.total_fat }} g</span>
            </div>
          </div>
          <div v-if="analysis.contraindications?.length > 0" class="mt-3 pt-3 border-t">
            <p class="text-xs font-medium text-red-600 mb-1">Kontraindikasi:</p>
            <div class="flex flex-wrap gap-1">
              <span
                v-for="(contra, idx) in analysis.contraindications"
                :key="idx"
                class="px-2 py-1 text-xs bg-red-100 text-red-700 rounded-full"
              >
                {{ contra.health_condition }}: {{ contra.restricted_item }}
              </span>
            </div>
          </div>
          <div v-if="!analysis.validated_by" class="mt-3">
            <AndroidButton
              @click="validateAnalysis(analysis.id)"
              variant="primary"
              size="sm"
            >
              Validasi
            </AndroidButton>
          </div>
        </AndroidCard>
      </div>
    </div>

    <!-- Standard Modal -->
    <AndroidModal v-model="showStandardModal" title="Tambah Standar Gizi" @close="resetStandardForm">
      <form @submit.prevent="saveStandard" class="space-y-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
          <select v-model="standardForm.beneficiary_category_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg">
            <option value="">Pilih Kategori</option>
            <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
          </select>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Makanan</label>
          <select v-model="standardForm.meal_type" required class="w-full px-3 py-2 border border-gray-300 rounded-lg">
            <option value="">Pilih</option>
            <option value="sarapan">Sarapan</option>
            <option value="makan_siang">Makan Siang</option>
            <option value="makan_malam">Makan Malam</option>
            <option value="snack">Snack</option>
          </select>
        </div>
        <div class="grid grid-cols-2 gap-2">
          <AndroidInput v-model="standardForm.calories_min" label="Kalori Min" type="number" />
          <AndroidInput v-model="standardForm.calories_max" label="Kalori Max" type="number" />
          <AndroidInput v-model="standardForm.protein_min" label="Protein Min (g)" type="number" />
          <AndroidInput v-model="standardForm.protein_max" label="Protein Max (g)" type="number" />
          <AndroidInput v-model="standardForm.carbs_min" label="Karbohidrat Min (g)" type="number" />
          <AndroidInput v-model="standardForm.carbs_max" label="Karbohidrat Max (g)" type="number" />
          <AndroidInput v-model="standardForm.fat_min" label="Lemak Min (g)" type="number" />
          <AndroidInput v-model="standardForm.fat_max" label="Lemak Max (g)" type="number" />
        </div>
        <div class="flex gap-2 pt-4">
          <AndroidButton type="button" variant="outline" @click="showStandardModal = false" class="flex-1">
            Batal
          </AndroidButton>
          <AndroidButton type="submit" variant="primary" :loading="saving" class="flex-1">
            Simpan
          </AndroidButton>
        </div>
      </form>
    </AndroidModal>

    <!-- Analysis Modal -->
    <AndroidModal v-model="showAnalysisModal" title="Analisis Menu" @close="resetAnalysisForm">
      <form @submit.prevent="analyzeMenu" class="space-y-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Menu Item</label>
          <select v-model="analysisForm.menu_item_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg">
            <option value="">Pilih Menu Item</option>
            <option v-for="item in menuItems" :key="item.id" :value="item.id">{{ item.name }}</option>
          </select>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Kategori Penerima (Opsional)</label>
          <select v-model="analysisForm.beneficiary_category_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
            <option value="">Semua Kategori</option>
            <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
          </select>
        </div>
        <div class="flex gap-2 pt-4">
          <AndroidButton type="button" variant="outline" @click="showAnalysisModal = false" class="flex-1">
            Batal
          </AndroidButton>
          <AndroidButton type="submit" variant="primary" :loading="analyzing" class="flex-1">
            Analisis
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

const activeTab = ref('standards');
const tabs = [
  { id: 'standards', label: 'Standar Gizi' },
  { id: 'analysis', label: 'Analisis Menu' }
];

const standards = ref([]);
const analyses = ref([]);
const categories = ref([]);
const menuItems = ref([]);
const loading = ref(false);
const analysisLoading = ref(false);
const saving = ref(false);
const analyzing = ref(false);
const showStandardModal = ref(false);
const showAnalysisModal = ref(false);

const analysisFilters = ref({
  menu_item_id: '',
  beneficiary_category_id: ''
});

const standardForm = ref({
  beneficiary_category_id: '',
  meal_type: '',
  calories_min: '',
  calories_max: '',
  protein_min: '',
  protein_max: '',
  carbs_min: '',
  carbs_max: '',
  fat_min: '',
  fat_max: ''
});

const analysisForm = ref({
  menu_item_id: '',
  beneficiary_category_id: ''
});

const loadData = async () => {
  loading.value = true;
  try {
    const [standardsRes, categoriesRes, menuItemsRes] = await Promise.all([
      axios.get('/nutrition/standards'),
      axios.get('/beneficiary-categories'),
      axios.get('/menu-items')
    ]);
    
    standards.value = standardsRes.data.data || standardsRes.data;
    categories.value = categoriesRes.data.data || categoriesRes.data;
    menuItems.value = menuItemsRes.data.data || menuItemsRes.data;
  } catch (error) {
    toast.error('Error', 'Gagal memuat data');
  } finally {
    loading.value = false;
  }
};

const loadAnalysis = async () => {
  if (!analysisFilters.value.menu_item_id) return;
  
  analysisLoading.value = true;
  try {
    // Load menu item with analyses
    const params = {};
    if (analysisFilters.value.beneficiary_category_id) {
      params.beneficiary_category_id = analysisFilters.value.beneficiary_category_id;
    }
    
    const response = await axios.get(`/menu-items/${analysisFilters.value.menu_item_id}`, { params });
    const menuItem = response.data.data || response.data;
    
    // Extract analyses from menu item
    analyses.value = menuItem.nutrition_analyses || menuItem.nutritionAnalyses || [];
  } catch (error) {
    console.error('Error loading analysis:', error);
    if (error.response?.status === 405) {
      toast.error('Error', 'Endpoint tidak tersedia. Pastikan route sudah terdaftar.');
    } else {
      toast.error('Error', 'Gagal memuat analisis');
    }
  } finally {
    analysisLoading.value = false;
  }
};

const saveStandard = async () => {
  saving.value = true;
  try {
    await axios.post('/nutrition/standards', standardForm.value);
    toast.success('Berhasil', 'Standar gizi berhasil ditambahkan');
    showStandardModal.value = false;
    resetStandardForm();
    loadData();
  } catch (error) {
    toast.error('Error', error.response?.data?.message || 'Gagal menyimpan');
  } finally {
    saving.value = false;
  }
};

const analyzeMenu = async () => {
  analyzing.value = true;
  try {
    const response = await axios.post(`/nutrition/analyze/${analysisForm.value.menu_item_id}`, {
      beneficiary_category_id: analysisForm.value.beneficiary_category_id || null
    });
    toast.success('Berhasil', 'Menu berhasil dianalisis');
    showAnalysisModal.value = false;
    resetAnalysisForm();
    activeTab.value = 'analysis';
    loadAnalysis();
  } catch (error) {
    toast.error('Error', error.response?.data?.message || 'Gagal menganalisis');
  } finally {
    analyzing.value = false;
  }
};

const validateAnalysis = async (analysisId) => {
  try {
    await axios.post(`/nutrition/validate/${analysisId}`);
    toast.success('Berhasil', 'Analisis tervalidasi');
    loadAnalysis();
  } catch (error) {
    toast.error('Error', 'Gagal memvalidasi');
  }
};

const resetStandardForm = () => {
  standardForm.value = {
    beneficiary_category_id: '',
    meal_type: '',
    calories_min: '',
    calories_max: '',
    protein_min: '',
    protein_max: '',
    carbs_min: '',
    carbs_max: '',
    fat_min: '',
    fat_max: ''
  };
};

const resetAnalysisForm = () => {
  analysisForm.value = {
    menu_item_id: '',
    beneficiary_category_id: ''
  };
};

const getStatusLabel = (status) => {
  const labels = {
    compliant: 'Sesuai',
    warning: 'Peringatan',
    non_compliant: 'Tidak Sesuai'
  };
  return labels[status] || status;
};

onMounted(() => {
  loadData();
});
</script>
