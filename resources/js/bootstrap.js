import axios from 'axios';
window.axios = axios;

// Get CSRF token from meta tag
const getCsrfToken = () => {
  const token = document.head.querySelector('meta[name="csrf-token"]');
  if (token) {
    return token.content;
  }
  // Fallback: try to get from cookie
  const cookies = document.cookie.split(';');
  for (let cookie of cookies) {
    const [name, value] = cookie.trim().split('=');
    if (name === 'XSRF-TOKEN') {
      return decodeURIComponent(value);
    }
  }
  return null;
};

// Set CSRF token for all requests
const csrfToken = getCsrfToken();
if (csrfToken) {
  window.axios.defaults.headers.common['X-CSRF-TOKEN'] = csrfToken;
  window.axios.defaults.headers.common['X-XSRF-TOKEN'] = csrfToken;
}

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
window.axios.defaults.headers.common['Accept'] = 'application/json';
window.axios.defaults.baseURL = '/api';
window.axios.defaults.withCredentials = true;

// Add request interceptor to include CSRF token in every request
axios.interceptors.request.use(
  config => {
    // Refresh CSRF token before each request
    const token = getCsrfToken();
    if (token) {
      config.headers['X-CSRF-TOKEN'] = token;
      config.headers['X-XSRF-TOKEN'] = token;
    }
    return config;
  },
  error => {
    return Promise.reject(error);
  }
);

// Suppress 401 errors in console (expected when not logged in)
axios.interceptors.response.use(
  response => response,
  error => {
    // Don't log 401 errors as they're expected when not authenticated
    if (error.response?.status === 401) {
      // Silently handle 401, don't log to console
      return Promise.reject(error);
    }
    // Log other errors
    return Promise.reject(error);
  }
);