<template>
  <div class="p-4 space-y-4">
    <!-- Header -->
    <div class="flex items-center justify-between">
      <h2 class="text-xl font-bold text-gray-900">Notifikasi</h2>
      <div class="flex items-center gap-2">
        <span v-if="unreadCount > 0" class="px-2 py-1 text-xs bg-red-500 text-white rounded-full">
          {{ unreadCount }}
        </span>
        <button
          @click="markAllAsRead"
          class="text-sm text-blue-600 hover:text-blue-700"
        >
          Tandai semua dibaca
        </button>
      </div>
    </div>

    <!-- Filters -->
    <div class="flex gap-2">
      <select v-model="filters.type" @change="loadData" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-sm">
        <option value="">Semua Tipe</option>
        <option value="stock_reminder">Reminder Stok</option>
        <option value="invoice_due">Invoice Jatuh Tempo</option>
        <option value="anomaly_alert">Alert Anomali</option>
        <option value="approval_request">Permintaan Approval</option>
      </select>
      <select v-model="filters.status" @change="loadData" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-sm">
        <option value="">Semua Status</option>
        <option value="pending">Pending</option>
        <option value="sent">Terkirim</option>
        <option value="read">Dibaca</option>
      </select>
    </div>

    <!-- List -->
    <div v-if="loading" class="text-center py-8">
      <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
    </div>

    <div v-else-if="notifications.length === 0" class="text-center py-8 text-gray-500">
      Tidak ada notifikasi
    </div>

    <div v-else class="space-y-3">
      <AndroidCard
        v-for="notification in notifications"
        :key="notification.id"
        class="p-4"
        :class="{
          'bg-blue-50 border-blue-200': notification.status !== 'read',
          'border-l-4': notification.status !== 'read',
          'border-l-blue-600': notification.priority === 'high' || notification.priority === 'urgent',
          'border-l-yellow-500': notification.priority === 'medium',
          'border-l-gray-400': notification.priority === 'low'
        }"
      >
        <div class="flex items-start justify-between">
          <div class="flex-1" @click="viewNotification(notification)">
            <div class="flex items-center gap-2 mb-1">
              <h3 class="font-semibold text-gray-900">{{ notification.title }}</h3>
              <span
                v-if="notification.status !== 'read'"
                class="w-2 h-2 bg-blue-600 rounded-full"
              ></span>
            </div>
            <p class="text-sm text-gray-600">{{ notification.message }}</p>
            <div class="flex items-center gap-2 mt-2">
              <span
                :class="{
                  'bg-red-100 text-red-700': notification.priority === 'urgent',
                  'bg-orange-100 text-orange-700': notification.priority === 'high',
                  'bg-yellow-100 text-yellow-700': notification.priority === 'medium',
                  'bg-gray-100 text-gray-700': notification.priority === 'low'
                }"
                class="px-2 py-1 text-xs rounded-full"
              >
                {{ getPriorityLabel(notification.priority) }}
              </span>
              <span class="text-xs text-gray-500">
                {{ formatDate(notification.created_at) }}
              </span>
            </div>
          </div>
          <div class="ml-4 flex items-center gap-2">
            <button
              v-if="notification.status !== 'read'"
              @click.stop="markAsRead(notification.id)"
              class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors"
              title="Tandai sebagai dibaca"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
              </svg>
            </button>
          </div>
        </div>
      </AndroidCard>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import AndroidCard from '../components/AndroidCard.vue';
import { useToastStore } from '../stores/toast';

const toast = useToastStore();

const notifications = ref([]);
const unreadCount = ref(0);
const loading = ref(false);

const filters = ref({
  type: '',
  status: ''
});

const loadData = async () => {
  loading.value = true;
  try {
    const params = {};
    if (filters.value.type) params.type = filters.value.type;
    if (filters.value.status) params.status = filters.value.status;
    
    const [notificationsRes, unreadRes] = await Promise.all([
      axios.get('/notifications', { params }),
      axios.get('/notifications/unread-count')
    ]);
    
    notifications.value = notificationsRes.data.data || notificationsRes.data;
    unreadCount.value = unreadRes.data.count || 0;
  } catch (error) {
    toast.error('Error', 'Gagal memuat notifikasi');
  } finally {
    loading.value = false;
  }
};

const viewNotification = (notification) => {
  // View notification details - navigate to related page if metadata exists
  if (notification.metadata) {
    // Handle different notification types
    if (notification.metadata.invoice_id) {
      // Navigate to invoice detail
      window.location.href = `/invoices/${notification.metadata.invoice_id}`;
    } else if (notification.metadata.raw_material_id) {
      // Navigate to stock detail
      window.location.href = `/stocks`;
    } else if (notification.metadata.approval_id) {
      // Navigate to approval detail
      window.location.href = `/approvals/${notification.metadata.approval_id}`;
    } else if (notification.metadata.alert_id) {
      // Navigate to anomaly alert
      window.location.href = `/anomalies/${notification.metadata.alert_id}`;
    }
  }
  
  // Auto mark as read when viewed (optional)
  if (notification.status !== 'read') {
    markAsRead(notification.id, false); // false = don't show toast
  }
};

const markAsRead = async (id, showToast = true) => {
  try {
    await axios.post(`/notifications/${id}/read`);
    // Update local state instead of reloading all data
    const notification = notifications.value.find(n => n.id === id);
    if (notification) {
      notification.status = 'read';
      notification.read_at = new Date().toISOString();
      unreadCount.value = Math.max(0, unreadCount.value - 1);
    }
    
    if (showToast) {
      toast.success('Berhasil', 'Notifikasi ditandai sebagai dibaca');
    }
    
    // Only reload if we have status filter that might hide read notifications
    if (filters.value.status && filters.value.status !== 'read') {
      loadData();
    }
  } catch (error) {
    if (showToast) {
      toast.error('Error', 'Gagal menandai sebagai dibaca');
    }
  }
};

const markAllAsRead = async () => {
  try {
    // Mark all unread as read
    const unread = notifications.value.filter(n => n.status !== 'read');
    await Promise.all(unread.map(n => axios.post(`/notifications/${n.id}/read`)));
    toast.success('Berhasil', 'Semua notifikasi ditandai sebagai dibaca');
    loadData();
  } catch (error) {
    toast.error('Error', 'Gagal menandai semua sebagai dibaca');
  }
};

const getPriorityLabel = (priority) => {
  const labels = {
    urgent: 'Urgent',
    high: 'Tinggi',
    medium: 'Sedang',
    low: 'Rendah'
  };
  return labels[priority] || priority;
};

const formatDate = (date) => {
  const now = new Date();
  const notifDate = new Date(date);
  const diff = now - notifDate;
  const minutes = Math.floor(diff / 60000);
  const hours = Math.floor(minutes / 60);
  const days = Math.floor(hours / 24);

  if (minutes < 1) return 'Baru saja';
  if (minutes < 60) return `${minutes} menit yang lalu`;
  if (hours < 24) return `${hours} jam yang lalu`;
  if (days < 7) return `${days} hari yang lalu`;
  
  return notifDate.toLocaleDateString('id-ID', {
    day: 'numeric',
    month: 'short',
    year: 'numeric'
  });
};

onMounted(() => {
  loadData();
  // Refresh every 30 seconds
  setInterval(loadData, 30000);
});
</script>
