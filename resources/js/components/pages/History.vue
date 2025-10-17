<template>
  <div class="container mx-auto px-6 py-8">
    <div class="max-w-6xl mx-auto">
      <!-- Header -->
      <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Generation History</h1>
        <p class="text-gray-600">View and manage all your AI-generated thumbnails</p>
      </div>

      <!-- Filters -->
      <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Platform</label>
            <select
              v-model="filters.platform"
              @change="applyFilters"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
            >
              <option value="">All Platforms</option>
              <option value="youtube">YouTube</option>
              <option value="instagram">Instagram</option>
              <option value="twitter">Twitter</option>
              <option value="facebook">Facebook</option>
              <option value="linkedin">LinkedIn</option>
            </select>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
            <select
              v-model="filters.status"
              @change="applyFilters"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
            >
              <option value="">All Status</option>
              <option value="completed">Completed</option>
              <option value="processing">Processing</option>
              <option value="failed">Failed</option>
            </select>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Date Range</label>
            <select
              v-model="filters.dateRange"
              @change="applyFilters"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
            >
              <option value="">All Time</option>
              <option value="today">Today</option>
              <option value="week">This Week</option>
              <option value="month">This Month</option>
              <option value="year">This Year</option>
            </select>
          </div>

          <div class="flex items-end">
            <button
              @click="clearFilters"
              class="w-full px-4 py-2 text-sm text-gray-600 hover:text-gray-900 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors"
            >
              Clear Filters
            </button>
          </div>
        </div>
      </div>

      <!-- Results Summary -->
      <div class="mb-6 flex items-center justify-between">
        <p class="text-gray-600">
          Showing {{ filteredGenerations.length }} of {{ totalGenerations }} generations
        </p>
        <div class="flex items-center space-x-2">
          <label class="text-sm text-gray-600">View:</label>
          <button
            @click="viewMode = 'grid'"
            :class="viewMode === 'grid' ? 'bg-blue-100 text-blue-600' : 'text-gray-600'"
            class="p-2 rounded hover:bg-gray-100"
          >
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
              <path d="M5 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2H5zM5 11a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2H5zM11 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zM11 13a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
            </svg>
          </button>
          <button
            @click="viewMode = 'list'"
            :class="viewMode === 'list' ? 'bg-blue-100 text-blue-600' : 'text-gray-600'"
            class="p-2 rounded hover:bg-gray-100"
          >
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z"/>
            </svg>
          </button>
        </div>
      </div>

      <!-- Grid View -->
      <div v-if="viewMode === 'grid'" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        <div
          v-for="generation in paginatedGenerations"
          :key="generation.id"
          class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow"
        >
          <!-- Thumbnail -->
          <div class="aspect-video bg-gray-200 relative">
            <img
              v-if="generation.image_url"
              :src="generation.image_url"
              :alt="generation.prompt"
              class="w-full h-full object-cover"
            />
            <div v-else class="flex items-center justify-center h-full text-gray-400">
              <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z"/>
              </svg>
            </div>
            
            <!-- Status Badge -->
            <div class="absolute top-2 right-2">
              <span :class="statusBadgeClass(generation.status)" class="px-2 py-1 text-xs rounded-full">
                {{ generation.status }}
              </span>
            </div>

            <!-- Favorite Button -->
            <button
              @click="toggleFavorite(generation)"
              class="absolute top-2 left-2 p-1 rounded-full bg-white/80 hover:bg-white transition-colors"
            >
              <svg
                :class="generation.is_favorite ? 'text-red-500' : 'text-gray-400'"
                class="w-4 h-4"
                fill="currentColor"
                viewBox="0 0 20 20"
              >
                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
              </svg>
            </button>
          </div>

          <!-- Content -->
          <div class="p-4">
            <p class="text-sm text-gray-900 mb-2 line-clamp-2">{{ generation.prompt }}</p>
            <div class="flex items-center justify-between text-xs text-gray-500">
              <span>{{ generation.platform }}</span>
              <span>{{ formatDate(generation.created_at) }}</span>
            </div>
            
            <!-- Actions -->
            <div class="mt-3 flex space-x-2">
              <button
                v-if="generation.status === 'completed'"
                @click="downloadImage(generation)"
                class="flex-1 bg-blue-600 hover:bg-blue-700 text-white text-xs py-2 px-3 rounded transition-colors"
              >
                Download
              </button>
              <button
                @click="deleteGeneration(generation)"
                class="px-3 py-2 text-red-600 hover:text-red-700 transition-colors"
              >
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414L7.586 12l-1.293 1.293a1 1 0 101.414 1.414L9 13.414l1.293 1.293a1 1 0 001.414-1.414L10.414 12l1.293-1.293z"/>
                </svg>
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- List View -->
      <div v-else class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Thumbnail
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Prompt
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Platform
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Status
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Date
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Actions
                </th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <tr v-for="generation in paginatedGenerations" :key="generation.id">
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="w-16 h-12 bg-gray-200 rounded">
                    <img
                      v-if="generation.image_url"
                      :src="generation.image_url"
                      class="w-full h-full object-cover rounded"
                    />
                  </div>
                </td>
                <td class="px-6 py-4">
                  <div class="text-sm text-gray-900 max-w-xs truncate">{{ generation.prompt }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span class="px-2 py-1 text-xs bg-gray-100 text-gray-800 rounded-full">
                    {{ generation.platform }}
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span :class="statusBadgeClass(generation.status)" class="px-2 py-1 text-xs rounded-full">
                    {{ generation.status }}
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                  {{ formatDate(generation.created_at) }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                  <div class="flex space-x-2">
                    <button
                      @click="toggleFavorite(generation)"
                      :class="generation.is_favorite ? 'text-red-600' : 'text-gray-400'"
                      class="hover:text-red-500"
                    >
                      <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                      </svg>
                    </button>
                    <button
                      v-if="generation.status === 'completed'"
                      @click="downloadImage(generation)"
                      class="text-blue-600 hover:text-blue-500"
                    >
                      Download
                    </button>
                    <button
                      @click="deleteGeneration(generation)"
                      class="text-red-600 hover:text-red-500"
                    >
                      Delete
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Empty State -->
      <div v-if="filteredGenerations.length === 0" class="text-center py-12">
        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 002 2v12a2 2 0 002 2z"/>
        </svg>
        <h3 class="mt-2 text-sm font-medium text-gray-900">No generations found</h3>
        <p class="mt-1 text-sm text-gray-500">
          {{ Object.values(filters).some(f => f) ? 'Try adjusting your filters or' : 'Get started by' }}
          <router-link to="/generate" class="text-blue-600 hover:underline">creating your first thumbnail</router-link>
        </p>
      </div>

      <!-- Pagination -->
      <div v-if="totalPages > 1" class="mt-8 flex items-center justify-between">
        <div class="flex-1 flex justify-between sm:hidden">
          <button
            @click="currentPage--"
            :disabled="currentPage === 1"
            class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 disabled:opacity-50"
          >
            Previous
          </button>
          <button
            @click="currentPage++"
            :disabled="currentPage === totalPages"
            class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 disabled:opacity-50"
          >
            Next
          </button>
        </div>
        
        <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
          <div>
            <p class="text-sm text-gray-700">
              Showing {{ (currentPage - 1) * itemsPerPage + 1 }} to 
              {{ Math.min(currentPage * itemsPerPage, filteredGenerations.length) }} of 
              {{ filteredGenerations.length }} results
            </p>
          </div>
          <div>
            <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px">
              <button
                @click="currentPage--"
                :disabled="currentPage === 1"
                class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 disabled:opacity-50"
              >
                Previous
              </button>
              
              <button
                v-for="page in displayedPages"
                :key="page"
                @click="currentPage = page"
                :class="page === currentPage ? 'bg-blue-50 border-blue-500 text-blue-600' : 'bg-white border-gray-300 text-gray-500 hover:bg-gray-50'"
                class="relative inline-flex items-center px-4 py-2 border text-sm font-medium"
              >
                {{ page }}
              </button>
              
              <button
                @click="currentPage++"
                :disabled="currentPage === totalPages"
                class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 disabled:opacity-50"
              >
                Next
              </button>
            </nav>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'History',
  data() {
    return {
      generations: [],
      filteredGenerations: [],
      totalGenerations: 0,
      viewMode: 'grid',
      currentPage: 1,
      itemsPerPage: 12,
      filters: {
        platform: '',
        status: '',
        dateRange: ''
      }
    };
  },
  computed: {
    paginatedGenerations() {
      const start = (this.currentPage - 1) * this.itemsPerPage;
      const end = start + this.itemsPerPage;
      return this.filteredGenerations.slice(start, end);
    },
    
    totalPages() {
      return Math.ceil(this.filteredGenerations.length / this.itemsPerPage);
    },
    
    displayedPages() {
      const pages = [];
      const total = this.totalPages;
      const current = this.currentPage;
      
      if (total <= 7) {
        for (let i = 1; i <= total; i++) {
          pages.push(i);
        }
      } else {
        if (current <= 4) {
          for (let i = 1; i <= 5; i++) pages.push(i);
          pages.push('...');
          pages.push(total);
        } else if (current >= total - 3) {
          pages.push(1);
          pages.push('...');
          for (let i = total - 4; i <= total; i++) pages.push(i);
        } else {
          pages.push(1);
          pages.push('...');
          for (let i = current - 1; i <= current + 1; i++) pages.push(i);
          pages.push('...');
          pages.push(total);
        }
      }
      
      return pages;
    }
  },
  methods: {
    async loadGenerations() {
      try {
        const response = await fetch('/api/generations', {
          headers: {
            'Authorization': `Bearer ${localStorage.getItem('auth_token')}`
          }
        });
        
        if (response.ok) {
          this.generations = await response.json();
          this.filteredGenerations = [...this.generations];
          this.totalGenerations = this.generations.length;
        } else {
          // Demo data for now
          this.generations = this.createDemoData();
          this.filteredGenerations = [...this.generations];
          this.totalGenerations = this.generations.length;
        }
      } catch (error) {
        console.error('Failed to load generations:', error);
        // Use demo data
        this.generations = this.createDemoData();
        this.filteredGenerations = [...this.generations];
        this.totalGenerations = this.generations.length;
      }
    },

    createDemoData() {
      const platforms = ['youtube', 'instagram', 'twitter', 'facebook'];
      const statuses = ['completed', 'processing', 'failed'];
      const prompts = [
        'Epic gaming thumbnail with neon lights and surprised expression',
        'Minimalist tech review thumbnail with clean typography',
        'Vibrant food blog thumbnail with mouth-watering dishes',
        'Professional business presentation thumbnail',
        'Creative art tutorial thumbnail with colorful palette'
      ];

      return Array.from({ length: 25 }, (_, i) => ({
        id: i + 1,
        prompt: prompts[i % prompts.length],
        platform: platforms[Math.floor(Math.random() * platforms.length)],
        status: statuses[Math.floor(Math.random() * statuses.length)],
        image_url: Math.random() > 0.3 ? `https://picsum.photos/320/180?random=${i}` : null,
        is_favorite: Math.random() > 0.7,
        created_at: new Date(Date.now() - Math.random() * 30 * 24 * 60 * 60 * 1000).toISOString()
      }));
    },

    applyFilters() {
      this.filteredGenerations = this.generations.filter(generation => {
        if (this.filters.platform && generation.platform !== this.filters.platform) {
          return false;
        }
        
        if (this.filters.status && generation.status !== this.filters.status) {
          return false;
        }
        
        if (this.filters.dateRange) {
          const generationDate = new Date(generation.created_at);
          const now = new Date();
          
          switch (this.filters.dateRange) {
            case 'today':
              if (generationDate.toDateString() !== now.toDateString()) return false;
              break;
            case 'week':
              const weekAgo = new Date(now.getTime() - 7 * 24 * 60 * 60 * 1000);
              if (generationDate < weekAgo) return false;
              break;
            case 'month':
              const monthAgo = new Date(now.getFullYear(), now.getMonth() - 1, now.getDate());
              if (generationDate < monthAgo) return false;
              break;
            case 'year':
              const yearAgo = new Date(now.getFullYear() - 1, now.getMonth(), now.getDate());
              if (generationDate < yearAgo) return false;
              break;
          }
        }
        
        return true;
      });
      
      this.currentPage = 1;
    },

    clearFilters() {
      this.filters = {
        platform: '',
        status: '',
        dateRange: ''
      };
      this.applyFilters();
    },

    async toggleFavorite(generation) {
      try {
        const response = await fetch(`/api/generations/${generation.id}/favorite`, {
          method: 'POST',
          headers: {
            'Authorization': `Bearer ${localStorage.getItem('auth_token')}`
          }
        });
        
        if (response.ok) {
          generation.is_favorite = !generation.is_favorite;
        }
      } catch (error) {
        console.error('Failed to toggle favorite:', error);
        // Optimistic update for demo
        generation.is_favorite = !generation.is_favorite;
      }
    },

    async downloadImage(generation) {
      if (!generation.image_url) return;
      
      try {
        const link = document.createElement('a');
        link.href = generation.image_url;
        link.download = `thumbnail-${generation.id}.jpg`;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
      } catch (error) {
        console.error('Failed to download image:', error);
      }
    },

    async deleteGeneration(generation) {
      if (!confirm('Are you sure you want to delete this generation?')) {
        return;
      }
      
      try {
        const response = await fetch(`/api/generations/${generation.id}`, {
          method: 'DELETE',
          headers: {
            'Authorization': `Bearer ${localStorage.getItem('auth_token')}`
          }
        });
        
        if (response.ok) {
          this.generations = this.generations.filter(g => g.id !== generation.id);
          this.applyFilters();
        }
      } catch (error) {
        console.error('Failed to delete generation:', error);
        // Optimistic delete for demo
        this.generations = this.generations.filter(g => g.id !== generation.id);
        this.applyFilters();
      }
    },

    statusBadgeClass(status) {
      const classes = {
        'completed': 'bg-green-100 text-green-800',
        'processing': 'bg-blue-100 text-blue-800',
        'pending': 'bg-yellow-100 text-yellow-800',
        'failed': 'bg-red-100 text-red-800'
      };
      return classes[status] || 'bg-gray-100 text-gray-800';
    },

    formatDate(dateString) {
      return new Date(dateString).toLocaleDateString();
    }
  },

  mounted() {
    this.loadGenerations();
  }
};
</script>

<style scoped>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>