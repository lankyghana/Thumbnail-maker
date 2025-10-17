<template>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <!-- Admin Navigation Tabs -->
      <div class="mb-8">
        <nav class="flex space-x-8">
          <button
            @click="activeTab = 'overview'"
            :class="activeTab === 'overview' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
            class="whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm transition-colors"
          >
            Overview
          </button>
          <button
            @click="activeTab = 'users'"
            :class="activeTab === 'users' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
            class="whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm transition-colors"
          >
            Users
          </button>
          <button
            @click="activeTab = 'generations'"
            :class="activeTab === 'generations' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
            class="whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm transition-colors"
          >
            Generations
          </button>
          <button
            @click="activeTab = 'payments'"
            :class="activeTab === 'payments' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
            class="whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm transition-colors"
          >
            Payments
          </button>
          <button
            @click="activeTab = 'settings'"
            :class="activeTab === 'settings' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
            class="whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm transition-colors"
          >
            Settings
          </button>
        </nav>
      </div>

      <!-- Overview Tab -->
      <div v-if="activeTab === 'overview'" class="space-y-6">
        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
          <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
              <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                  <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
              </div>
              <div class="ml-4">
                <p class="text-2xl font-semibold text-gray-900">{{ stats.totalUsers }}</p>
                <p class="text-gray-600">Total Users</p>
              </div>
            </div>
          </div>

          <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
              <div class="p-3 rounded-full bg-green-100 text-green-600">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                  <path d="M4 4a2 2 0 00-2 2v8a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2H4z"/>
                </svg>
              </div>
              <div class="ml-4">
                <p class="text-2xl font-semibold text-gray-900">{{ stats.totalGenerations }}</p>
                <p class="text-gray-600">Generations</p>
              </div>
            </div>
          </div>

          <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
              <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                  <path d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z"/>
                </svg>
              </div>
              <div class="ml-4">
                <p class="text-2xl font-semibold text-gray-900">${{ stats.totalRevenue }}</p>
                <p class="text-gray-600">Revenue</p>
              </div>
            </div>
          </div>

          <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
              <div class="p-3 rounded-full bg-orange-100 text-orange-600">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M3 3a1 1 0 000 2v8a2 2 0 002 2h2.586l-1.293 1.293a1 1 0 101.414 1.414L10 15.414l2.293 2.293a1 1 0 001.414-1.414L12.414 15H15a2 2 0 002-2V5a1 1 0 100-2H3zm11.707 4.707a1 1 0 00-1.414-1.414L10 9.586 8.707 8.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/>
                </svg>
              </div>
              <div class="ml-4">
                <p class="text-2xl font-semibold text-gray-900">{{ stats.activeSubscriptions }}</p>
                <p class="text-gray-600">Active Subs</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Recent Activity -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
          <!-- Recent Users -->
          <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
              <h3 class="text-lg font-medium text-gray-900">Recent Users</h3>
            </div>
            <div class="p-6">
              <div class="space-y-4">
                <div v-for="user in recentUsers" :key="user.id" class="flex items-center space-x-4">
                  <div class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center">
                    <span class="text-sm font-medium text-gray-600">{{ user.name.charAt(0) }}</span>
                  </div>
                  <div class="flex-1">
                    <p class="text-sm font-medium text-gray-900">{{ user.name }}</p>
                    <p class="text-xs text-gray-500">{{ user.email }}</p>
                  </div>
                  <div class="text-xs text-gray-400">
                    {{ formatDate(user.created_at) }}
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- System Health -->
          <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
              <h3 class="text-lg font-medium text-gray-900">System Health</h3>
            </div>
            <div class="p-6 space-y-4">
              <div class="flex items-center justify-between">
                <span class="text-sm text-gray-600">Database</span>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                  Healthy
                </span>
              </div>
              <div class="flex items-center justify-between">
                <span class="text-sm text-gray-600">Queue System</span>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                  Running
                </span>
              </div>
              <div class="flex items-center justify-between">
                <span class="text-sm text-gray-600">Storage</span>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                  85% Used
                </span>
              </div>
              <div class="flex items-center justify-between">
                <span class="text-sm text-gray-600">AI Services</span>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                  Online
                </span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Users Tab -->
      <div v-if="activeTab === 'users'" class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
          <div class="flex justify-between items-center">
            <h3 class="text-lg font-medium text-gray-900">User Management</h3>
            <div class="flex space-x-2">
              <input
                v-model="userSearch"
                type="text"
                placeholder="Search users..."
                class="px-3 py-2 border border-gray-300 rounded-md text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent"
              />
              <select
                v-model="userFilter"
                class="px-3 py-2 border border-gray-300 rounded-md text-sm focus:ring-2 focus:ring-blue-500"
              >
                <option value="">All Users</option>
                <option value="admin">Admins</option>
                <option value="pro">Pro Users</option>
                <option value="basic">Basic Users</option>
                <option value="free">Free Users</option>
              </select>
            </div>
          </div>
        </div>
        
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Plan</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Generations</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Credits</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <tr v-for="user in filteredUsers" :key="user.id">
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="flex items-center">
                    <div class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center">
                      <span class="text-sm font-medium text-gray-600">{{ user.name.charAt(0) }}</span>
                    </div>
                    <div class="ml-4">
                      <div class="text-sm font-medium text-gray-900">{{ user.name }}</div>
                      <div class="text-sm text-gray-500">{{ user.email }}</div>
                    </div>
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span :class="getPlanClass(user.plan)" class="px-2 py-1 text-xs rounded-full">
                    {{ user.plan }}
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                  {{ user.total_generations }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                  {{ user.credits_remaining }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span :class="user.status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'" 
                        class="px-2 py-1 text-xs rounded-full">
                    {{ user.status }}
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                  <button
                    @click="viewUser(user)"
                    class="text-blue-600 hover:text-blue-500"
                  >
                    View
                  </button>
                  <button
                    @click="editUser(user)"
                    class="text-gray-600 hover:text-gray-500"
                  >
                    Edit
                  </button>
                  <button
                    @click="toggleUserStatus(user)"
                    :class="user.status === 'active' ? 'text-red-600 hover:text-red-500' : 'text-green-600 hover:text-green-500'"
                  >
                    {{ user.status === 'active' ? 'Suspend' : 'Activate' }}
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Other tabs would be implemented similarly -->
      <div v-if="activeTab === 'generations'" class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Generation Management</h3>
        <p class="text-gray-600">Content moderation and generation monitoring coming soon...</p>
      </div>

      <div v-if="activeTab === 'payments'" class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Payment Management</h3>
        <p class="text-gray-600">Transaction monitoring and refund processing coming soon...</p>
      </div>

      <div v-if="activeTab === 'settings'" class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">System Settings</h3>
        <div class="space-y-6">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">AI Provider Settings</label>
            <div class="space-y-2">
              <div class="flex items-center justify-between p-3 border rounded-lg">
                <span class="text-sm">OpenAI API Status</span>
                <span class="text-sm text-green-600">Connected</span>
              </div>
              <div class="flex items-center justify-between p-3 border rounded-lg">
                <span class="text-sm">Rate Limiting</span>
                <span class="text-sm text-blue-600">100/hour</span>
              </div>
            </div>
          </div>
          
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Application Settings</label>
            <div class="space-y-2">
              <div class="flex items-center justify-between p-3 border rounded-lg">
                <span class="text-sm">New User Registrations</span>
                <button class="text-sm bg-green-100 text-green-800 px-2 py-1 rounded">Enabled</button>
              </div>
              <div class="flex items-center justify-between p-3 border rounded-lg">
                <span class="text-sm">Maintenance Mode</span>
                <button class="text-sm bg-gray-100 text-gray-800 px-2 py-1 rounded">Disabled</button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'Admin',
  data() {
    return {
      activeTab: 'overview',
      user: { name: 'Admin User' },
      userSearch: '',
      userFilter: '',
      stats: {
        totalUsers: 0,
        totalGenerations: 0,
        totalRevenue: 0,
        activeSubscriptions: 0
      },
      recentUsers: [],
      allUsers: []
    };
  },
  computed: {
    filteredUsers() {
      let filtered = this.allUsers;
      
      if (this.userSearch) {
        filtered = filtered.filter(user => 
          user.name.toLowerCase().includes(this.userSearch.toLowerCase()) ||
          user.email.toLowerCase().includes(this.userSearch.toLowerCase())
        );
      }
      
      if (this.userFilter) {
        filtered = filtered.filter(user => user.plan.toLowerCase() === this.userFilter);
      }
      
      return filtered;
    }
  },
  methods: {
    async loadAdminData() {
      try {
        // Load admin statistics
        const statsResponse = await fetch('/api/admin/stats', {
          headers: {
            'Authorization': `Bearer ${localStorage.getItem('auth_token')}`
          }
        });
        
        if (statsResponse.ok) {
          this.stats = await statsResponse.json();
        } else {
          // Demo data
          this.stats = {
            totalUsers: 1247,
            totalGenerations: 8934,
            totalRevenue: 15632,
            activeSubscriptions: 342
          };
        }

        // Load recent users
        const usersResponse = await fetch('/api/admin/users/recent', {
          headers: {
            'Authorization': `Bearer ${localStorage.getItem('auth_token')}`
          }
        });
        
        if (usersResponse.ok) {
          this.recentUsers = await usersResponse.json();
        } else {
          // Demo data
          this.recentUsers = [
            { id: 1, name: 'John Doe', email: 'john@example.com', created_at: new Date().toISOString() },
            { id: 2, name: 'Jane Smith', email: 'jane@example.com', created_at: new Date(Date.now() - 86400000).toISOString() },
            { id: 3, name: 'Bob Wilson', email: 'bob@example.com', created_at: new Date(Date.now() - 172800000).toISOString() }
          ];
        }

        // Load all users for management
        this.allUsers = [
          { id: 1, name: 'John Doe', email: 'john@example.com', plan: 'Pro', total_generations: 45, credits_remaining: 120, status: 'active' },
          { id: 2, name: 'Jane Smith', email: 'jane@example.com', plan: 'Basic', total_generations: 23, credits_remaining: 15, status: 'active' },
          { id: 3, name: 'Bob Wilson', email: 'bob@example.com', plan: 'Free', total_generations: 5, credits_remaining: 0, status: 'active' },
          { id: 4, name: 'Alice Brown', email: 'alice@example.com', plan: 'Pro', total_generations: 78, credits_remaining: 200, status: 'suspended' }
        ];

      } catch (error) {
        console.error('Failed to load admin data:', error);
      }
    },

    getPlanClass(plan) {
      const classes = {
        'Free': 'bg-gray-100 text-gray-800',
        'Basic': 'bg-blue-100 text-blue-800',
        'Pro': 'bg-purple-100 text-purple-800',
        'Admin': 'bg-red-100 text-red-800'
      };
      return classes[plan] || 'bg-gray-100 text-gray-800';
    },

    viewUser(user) {
      // Open user details modal or navigate to user profile
      alert(`Viewing user: ${user.name}`);
    },

    editUser(user) {
      // Open user edit modal
      alert(`Editing user: ${user.name}`);
    },

    toggleUserStatus(user) {
      user.status = user.status === 'active' ? 'suspended' : 'active';
      // Make API call to update user status
    },

    formatDate(dateString) {
      return new Date(dateString).toLocaleDateString();
    }
  },

  mounted() {
    // Check if user has admin access
    const userRole = localStorage.getItem('user_role');
    if (userRole !== 'admin') {
      // Redirect to home if not admin
      // this.$router.push('/');
      // For demo purposes, we'll allow access
    }
    
    this.loadAdminData();
  }
};
</script>