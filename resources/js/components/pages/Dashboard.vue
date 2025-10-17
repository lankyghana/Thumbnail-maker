<template>
  <div class="container mx-auto px-6 py-8">
    <div class="max-w-6xl mx-auto">
      <!-- Dashboard Header -->
      <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Dashboard</h1>
  <p class="text-gray-600">Welcome back! Here's your thumbnail maker overview.</p>
      </div>

      <!-- Stats Cards -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-md p-6">
          <div class="flex items-center">
            <div class="p-3 rounded-full bg-blue-100 text-blue-600">
              <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                <path d="M4 4a2 2 0 00-2 2v8a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2H4z"/>
              </svg>
            </div>
            <div class="ml-4">
              <p class="text-2xl font-semibold text-gray-900">{{ stats.totalGenerations }}</p>
              <p class="text-gray-600">Total Generated</p>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
          <div class="flex items-center">
            <div class="p-3 rounded-full bg-green-100 text-green-600">
              <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z"/>
              </svg>
            </div>
            <div class="ml-4">
              <p class="text-2xl font-semibold text-gray-900">{{ stats.creditsRemaining }}</p>
              <p class="text-gray-600">Credits Left</p>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
          <div class="flex items-center">
            <div class="p-3 rounded-full bg-purple-100 text-purple-600">
              <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
              </svg>
            </div>
            <div class="ml-4">
              <p class="text-2xl font-semibold text-gray-900">{{ stats.favorites }}</p>
              <p class="text-gray-600">Favorites</p>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
          <div class="flex items-center">
            <div class="p-3 rounded-full bg-orange-100 text-orange-600">
              <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z"/>
              </svg>
            </div>
            <div class="ml-4">
              <p class="text-2xl font-semibold text-gray-900">{{ stats.thisMonth }}</p>
              <p class="text-gray-600">This Month</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Recent Activity -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Recent Generations -->
        <div class="bg-white rounded-lg shadow-md">
          <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Recent Generations</h2>
          </div>
          <div class="p-6">
            <div v-if="recentGenerations.length > 0" class="space-y-4">
              <div
                v-for="generation in recentGenerations.slice(0, 5)"
                :key="generation.id"
                class="flex items-center space-x-4"
              >
                <div class="w-16 h-12 bg-gray-200 rounded flex-shrink-0">
                  <img
                    v-if="generation.thumbnail_url"
                    :src="generation.thumbnail_url"
                    class="w-full h-full object-cover rounded"
                  />
                </div>
                <div class="flex-1 min-w-0">
                  <p class="text-sm text-gray-900 truncate">{{ generation.prompt }}</p>
                  <p class="text-xs text-gray-500">{{ generation.platform }} • {{ formatDate(generation.created_at) }}</p>
                </div>
                <span :class="statusBadgeClass(generation.status)" class="px-2 py-1 text-xs rounded-full">
                  {{ generation.status }}
                </span>
              </div>
            </div>
            <div v-else class="text-center py-8 text-gray-500">
              <p>No generations yet. <router-link to="/generate" class="text-blue-600 hover:underline">Create your first thumbnail!</router-link></p>
            </div>
          </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white rounded-lg shadow-md">
          <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Quick Actions</h2>
          </div>
          <div class="p-6 space-y-4">
            <router-link
              to="/generate"
              class="block w-full bg-blue-600 hover:bg-blue-700 text-white text-center py-3 px-4 rounded-lg transition-colors"
            >
              Generate New Thumbnail
            </router-link>
            
            <router-link
              to="/history"
              class="block w-full bg-gray-100 hover:bg-gray-200 text-gray-700 text-center py-3 px-4 rounded-lg transition-colors"
            >
              View All Generations
            </router-link>
            
            <router-link
              to="/favorites"
              class="block w-full bg-gray-100 hover:bg-gray-200 text-gray-700 text-center py-3 px-4 rounded-lg transition-colors"
            >
              My Favorites
            </router-link>

            <div class="border-t border-gray-200 pt-4">
              <div class="bg-gradient-to-r from-purple-50 to-blue-50 rounded-lg p-4">
                <h3 class="text-sm font-semibold text-gray-900 mb-2">Subscription Status</h3>
                <div class="flex items-center justify-between">
                  <div>
                    <p class="text-sm text-gray-600">{{ subscription.plan_name || 'Free Plan' }}</p>
                    <p class="text-xs text-gray-500">{{ stats.creditsRemaining }} credits remaining</p>
                  </div>
                  <router-link
                    to="/pricing"
                    class="text-xs bg-purple-600 hover:bg-purple-700 text-white py-1 px-3 rounded-full transition-colors"
                  >
                    Upgrade
                  </router-link>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Usage Chart (Placeholder) -->
      <div class="mt-8 bg-white rounded-lg shadow-md">
        <div class="px-6 py-4 border-b border-gray-200">
          <h2 class="text-lg font-semibold text-gray-900">Usage Trends</h2>
        </div>
        <div class="p-6">
          <div class="bg-gray-50 rounded-lg h-64 flex items-center justify-center">
            <p class="text-gray-500">Usage chart coming soon...</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'Dashboard',
  data() {
    return {
      stats: {
        totalGenerations: 0,
        creditsRemaining: 0,
        favorites: 0,
        thisMonth: 0
      },
      recentGenerations: [],
      subscription: {}
    };
  },
  methods: {
    async loadDashboardData() {
      try {
        // Load user stats
        const statsResponse = await fetch('/api/user/stats', {
          headers: {
            'Authorization': `Bearer ${localStorage.getItem('auth_token')}`
          }
        });
        if (statsResponse.ok) {
          this.stats = await statsResponse.json();
        }

        // Load recent generations
        const generationsResponse = await fetch('/api/generations?limit=5', {
          headers: {
            'Authorization': `Bearer ${localStorage.getItem('auth_token')}`
          }
        });
        if (generationsResponse.ok) {
          this.recentGenerations = await generationsResponse.json();
        }

        // Load subscription info
        const subscriptionResponse = await fetch('/api/user/subscription', {
          headers: {
            'Authorization': `Bearer ${localStorage.getItem('auth_token')}`
          }
        });
        if (subscriptionResponse.ok) {
          this.subscription = await subscriptionResponse.json();
        }

      } catch (error) {
        console.error('Failed to load dashboard data:', error);
        // Set default values for demo
        this.stats = {
          totalGenerations: 12,
          creditsRemaining: 88,
          favorites: 3,
          thisMonth: 8
        };
      }
    },

    formatDate(dateString) {
      if (!dateString) return '';
      return new Date(dateString).toLocaleDateString();
    },

    statusBadgeClass(status) {
      const classes = {
        'completed': 'bg-green-100 text-green-800',
        'processing': 'bg-blue-100 text-blue-800',
        'pending': 'bg-yellow-100 text-yellow-800',
        'failed': 'bg-red-100 text-red-800'
      };
      return classes[status] || 'bg-gray-100 text-gray-800';
    }
  },

  mounted() {
    this.loadDashboardData();
  }
};
</script>