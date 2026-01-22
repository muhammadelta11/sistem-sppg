import { ref } from 'vue';

const toasts = ref([]);
let toastId = 0;

const addToast = (toast) => {
  const id = ++toastId;
  const newToast = {
    id,
    type: toast.type || 'info',
    title: toast.title || '',
    message: toast.message || '',
    duration: toast.duration || 5000
  };

  toasts.value.push(newToast);

  // Auto remove after duration
  if (newToast.duration > 0) {
    setTimeout(() => {
      removeToast(id);
    }, newToast.duration);
  }

  return id;
};

const removeToast = (id) => {
  const index = toasts.value.findIndex(t => t.id === id);
  if (index > -1) {
    toasts.value.splice(index, 1);
  }
};

const success = (title, message = '', duration = 5000) => {
  return addToast({ type: 'success', title, message, duration });
};

const error = (title, message = '', duration = 5000) => {
  return addToast({ type: 'error', title, message, duration });
};

const warning = (title, message = '', duration = 5000) => {
  return addToast({ type: 'warning', title, message, duration });
};

const info = (title, message = '', duration = 5000) => {
  return addToast({ type: 'info', title, message, duration });
};

export function useToastStore() {
  return {
    toasts,
    addToast,
    removeToast,
    success,
    error,
    warning,
    info
  };
}
