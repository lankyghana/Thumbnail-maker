import { createApp } from 'vue';
import { createRouter, createWebHistory } from 'vue-router';
import axios from 'axios';

// Import main components
import App from './components/App.vue';
import AdminLayout from './components/AdminLayout.vue';

// Import page components
import Home from './components/pages/Home.vue';
import History from './components/History.vue';
import Favorites from './components/Favorites.vue';
import Login from './components/auth/Login.vue';
import Register from './components/auth/Register.vue';
import Dashboard from './components/pages/Dashboard.vue';
import Generate from './components/pages/Generate.vue';
import Profile from './components/pages/Profile.vue';
import Pricing from './components/pages/Pricing.vue';
import AdminDashboard from './components/pages/AdminDashboard.vue';

// Configure axios
axios.defaults.baseURL = '/api';
axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

// Set up CSRF token for Laravel Sanctum
const token = document.head.querySelector('meta[name="csrf-token"]');
if (token) {
  axios.defaults.headers.common['X-CSRF-TOKEN'] = token.content;
} else {
  console.error('CSRF token not found: https://laravel.com/docs/csrf#csrf-x-csrf-token');
}

// Configure axios for SPA authentication with Sanctum
axios.defaults.withCredentials = true;

// Initialize CSRF cookie for Sanctum SPA authentication
const initializeCSRF = async () => {
  try {
    await axios.get('/sanctum/csrf-cookie', { baseURL: '' });
  } catch (error) {
    console.error('Failed to initialize CSRF cookie:', error);
  }
};

// Add request interceptor to include auth token
axios.interceptors.request.use(
  (config) => {
    const token = localStorage.getItem('auth_token');
    if (token) {
      config.headers.Authorization = `Bearer ${token}`;
    }
    return config;
  },
  (error) => {
    return Promise.reject(error);
  }
);

// Add response interceptor to handle auth errors
axios.interceptors.response.use(
  (response) => response,
  (error) => {
    if (error.response?.status === 401) {
      localStorage.removeItem('auth_token');
      router.push('/login');
    }
    return Promise.reject(error);
  }
);

// Define routes
const routes = [
  // Public routes
  { path: '/', name: 'home', component: Home },
  { path: '/login', name: 'login', component: Login },
  { path: '/register', name: 'register', component: Register },
  { path: '/pricing', name: 'pricing', component: Pricing },
  
  // User routes (main app layout)
  { path: '/dashboard', name: 'dashboard', component: Dashboard, meta: { requiresAuth: true } },
  { path: '/generate', name: 'generate', component: Generate, meta: { requiresAuth: true } },
  { path: '/history', name: 'history', component: History, meta: { requiresAuth: true } },
  { path: '/favorites', name: 'favorites', component: Favorites, meta: { requiresAuth: true } },
  { path: '/profile', name: 'profile', component: Profile, meta: { requiresAuth: true } },
  
  // Admin routes (separate admin layout)
  {
    path: '/admin',
    component: AdminLayout,
    meta: { requiresAuth: true, requiresAdmin: true },
    children: [
      { path: '', name: 'admin-dashboard', component: AdminDashboard },
      { path: 'users', name: 'admin-users', component: AdminDashboard },
      { path: 'generations', name: 'admin-generations', component: AdminDashboard },
      { path: 'payments', name: 'admin-payments', component: AdminDashboard },
      { path: 'settings', name: 'admin-settings', component: AdminDashboard },
    ]
  },
];

// Create router
const router = createRouter({
  history: createWebHistory(),
  routes,
});

// Auth guard
router.beforeEach(async (to, from, next) => {
  const token = localStorage.getItem('auth_token');
  
  if (to.meta.requiresAuth && !token) {
    next('/login');
    return;
  }

  // Check admin access for admin routes
  if (to.meta.requiresAdmin && token) {
    try {
      // In a real app, you'd check user data from API or store
      // For now, we'll assume the admin user has proper access
      const userData = JSON.parse(localStorage.getItem('user_data') || '{}');
      if (!userData.is_admin) {
        next('/dashboard'); // Redirect non-admins to user dashboard
        return;
      }
    } catch (error) {
      console.error('Admin auth check failed:', error);
      next('/dashboard');
      return;
    }
  }
  
  if ((to.name === 'login' || to.name === 'register') && token) {
    // Check if user is admin to decide redirect destination
    try {
      const userData = JSON.parse(localStorage.getItem('user_data') || '{}');
      if (userData.is_admin) {
        next('/admin');
      } else {
        next('/dashboard');
      }
    } catch (error) {
      next('/dashboard');
    }
  } else {
    next();
  }
});

// Create app
const app = createApp(App);

// Install router
app.use(router);

// Global properties
app.config.globalProperties.$http = axios;

// Initialize CSRF and mount app
const startApp = async () => {
  await initializeCSRF();
  app.mount('#app');
};

startApp();