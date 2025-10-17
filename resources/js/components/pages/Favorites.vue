<template>
  <div class="container mx-auto px-6 py-8">
    <div class="max-w-4xl mx-auto">
      <!-- Header -->
      <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">My Favorites</h1>
        <p class="text-gray-600">Your collection of favorite AI-generated thumbnails</p>
      </div>

      <!-- Favorites Grid -->
      <div v-if="favorites.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div
          v-for="favorite in favorites"
          :key="favorite.id"
          class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow"
        >
          <!-- Thumbnail -->
          <div class="aspect-video bg-gray-200 relative group">
            <img
              v-if="favorite.generation.image_url"
              :src="favorite.generation.image_url"
              :alt="favorite.generation.prompt"
              class="w-full h-full object-cover"
            />
            <div v-else class="flex items-center justify-center h-full text-gray-400">
              <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z"/>
              </svg>
            </div>
            
            <!-- Overlay Actions -->
            <div class="absolute inset-0 bg-black bg-opacity-50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center space-x-4">
              <button
                @click="downloadImage(favorite.generation)"
                class="bg-white text-gray-900 p-2 rounded-full hover:bg-gray-100 transition-colors"
                title="Download"
              >
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z"/>
                </svg>
              </button>
              
              <button
                @click="regenerateSimilar(favorite.generation)"
                class="bg-white text-gray-900 p-2 rounded-full hover:bg-gray-100 transition-colors"
                title="Generate Similar"
              >
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z"/>
                </svg>
              </button>
              
              <button
                @click="removeFavorite(favorite)"
                class="bg-red-500 text-white p-2 rounded-full hover:bg-red-600 transition-colors"
                title="Remove from Favorites"
              >
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414L7.586 12l-1.293 1.293a1 1 0 101.414 1.414L9 13.414l1.293 1.293a1 1 0 001.414-1.414L10.414 12l1.293-1.293z"/>
                </svg>
              </button>
            </div>

            <!-- Favorite Badge -->
            <div class="absolute top-2 left-2">
              <div class="bg-red-500 text-white p-1 rounded-full">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                  <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                </svg>
              </div>
            </div>
          </div>

          <!-- Content -->
          <div class="p-4">
            <p class="text-sm text-gray-900 mb-2 line-clamp-2">{{ favorite.generation.prompt }}</p>
            <div class="flex items-center justify-between text-xs text-gray-500 mb-3">
              <span class="px-2 py-1 bg-gray-100 rounded-full">{{ favorite.generation.platform }}</span>
              <span>{{ formatDate(favorite.created_at) }}</span>
            </div>
            
            <!-- Tags (if any) -->
            <div v-if="favorite.tags && favorite.tags.length" class="flex flex-wrap gap-1 mb-3">
              <span
                v-for="tag in favorite.tags"
                :key="tag"
                class="px-2 py-1 text-xs bg-blue-100 text-blue-800 rounded-full"
              >
                {{ tag }}
              </span>
            </div>

            <!-- Actions -->
            <div class="flex space-x-2">
              <button
                @click="useAsTemplate(favorite.generation)"
                class="flex-1 bg-blue-600 hover:bg-blue-700 text-white text-xs py-2 px-3 rounded transition-colors"
              >
                Use as Template
              </button>
              <button
                @click="shareGeneration(favorite.generation)"
                class="px-3 py-2 text-gray-600 hover:text-gray-900 transition-colors"
                title="Share"
              >
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                  <path d="M15 8a3 3 0 10-2.977-2.63l-4.94 2.47a3 3 0 100 4.319l4.94 2.47a3 3 0 10.895-1.789l-4.94-2.47a3.027 3.027 0 000-.74l4.94-2.47C13.456 7.68 14.19 8 15 8z"/>
                </svg>
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Empty State -->
      <div v-else class="text-center py-12">
        <div class="mx-auto h-24 w-24 bg-gray-100 rounded-full flex items-center justify-center mb-4">
          <svg class="h-12 w-12 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
          </svg>
        </div>
        <h3 class="text-lg font-medium text-gray-900 mb-2">No favorites yet</h3>
        <p class="text-gray-600 mb-6">
          Start favoriting thumbnails you love to build your collection
        </p>
        <div class="space-x-4">
          <router-link
            to="/generate"
            class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors"
          >
            Generate Thumbnails
          </router-link>
          <router-link
            to="/history"
            class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-lg transition-colors"
          >
            Browse History
          </router-link>
        </div>
      </div>

      <!-- Collections (Future Feature) -->
      <div v-if="favorites.length > 0" class="mt-12">
        <div class="bg-gradient-to-r from-purple-50 to-blue-50 rounded-lg p-6">
          <h2 class="text-lg font-semibold text-gray-900 mb-2">Coming Soon: Collections</h2>
          <p class="text-gray-600 mb-4">
            Organize your favorites into custom collections for different projects, clients, or themes.
          </p>
          <div class="flex space-x-3">
            <div class="bg-white rounded-lg p-3 border-2 border-dashed border-gray-300">
              <div class="text-sm text-gray-500">YouTube Thumbnails</div>
              <div class="text-xs text-gray-400 mt-1">0 items</div>
            </div>
            <div class="bg-white rounded-lg p-3 border-2 border-dashed border-gray-300">
              <div class="text-sm text-gray-500">Instagram Posts</div>
              <div class="text-xs text-gray-400 mt-1">0 items</div>
            </div>
            <div class="bg-white rounded-lg p-3 border-2 border-dashed border-gray-300">
              <div class="text-sm text-gray-500">+ Create Collection</div>
              <div class="text-xs text-gray-400 mt-1">Organize favorites</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'Favorites',
  data() {
    return {
      favorites: []
    };
  },
  methods: {
    async loadFavorites() {
      try {
        const response = await fetch('/api/favorites', {
          headers: {
            'Authorization': `Bearer ${localStorage.getItem('auth_token')}`
          }
        });
        
        if (response.ok) {
          this.favorites = await response.json();
        } else {
          // Demo data for now
          this.favorites = this.createDemoFavorites();
        }
      } catch (error) {
        console.error('Failed to load favorites:', error);
        // Use demo data
        this.favorites = this.createDemoFavorites();
      }
    },

    createDemoFavorites() {
      return [
        {
          id: 1,
          generation: {
            id: 1,
            prompt: 'Epic gaming thumbnail with neon lights and surprised expression, vibrant colors',
            platform: 'youtube',
            image_url: 'https://picsum.photos/320/180?random=1',
            status: 'completed'
          },
          tags: ['gaming', 'neon', 'youtube'],
          created_at: new Date(Date.now() - 2 * 24 * 60 * 60 * 1000).toISOString()
        },
        {
          id: 2,
          generation: {
            id: 2,
            prompt: 'Minimalist tech review thumbnail with clean typography and modern design',
            platform: 'youtube',
            image_url: 'https://picsum.photos/320/180?random=2',
            status: 'completed'
          },
          tags: ['tech', 'minimal', 'review'],
          created_at: new Date(Date.now() - 5 * 24 * 60 * 60 * 1000).toISOString()
        },
        {
          id: 3,
          generation: {
            id: 3,
            prompt: 'Vibrant food blog thumbnail showcasing delicious dishes with warm lighting',
            platform: 'instagram',
            image_url: 'https://picsum.photos/320/180?random=3',
            status: 'completed'
          },
          tags: ['food', 'vibrant', 'blog'],
          created_at: new Date(Date.now() - 7 * 24 * 60 * 60 * 1000).toISOString()
        }
      ];
    },

    async removeFavorite(favorite) {
      if (!confirm('Remove this thumbnail from your favorites?')) {
        return;
      }
      
      try {
        const response = await fetch(`/api/favorites/${favorite.id}`, {
          method: 'DELETE',
          headers: {
            'Authorization': `Bearer ${localStorage.getItem('auth_token')}`
          }
        });
        
        if (response.ok) {
          this.favorites = this.favorites.filter(f => f.id !== favorite.id);
        }
      } catch (error) {
        console.error('Failed to remove favorite:', error);
        // Optimistic removal for demo
        this.favorites = this.favorites.filter(f => f.id !== favorite.id);
      }
    },

    downloadImage(generation) {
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

    useAsTemplate(generation) {
      // Navigate to generate page with prefilled prompt
      this.$router.push({
        path: '/generate',
        query: {
          template: generation.prompt,
          platform: generation.platform
        }
      });
    },

    regenerateSimilar(generation) {
      // Navigate to generate page with similar prompt
      this.$router.push({
        path: '/generate',
        query: {
          template: `Create a similar thumbnail: ${generation.prompt}`,
          platform: generation.platform
        }
      });
    },

    async shareGeneration(generation) {
      if (navigator.share && generation.image_url) {
        try {
          await navigator.share({
            title: 'Check out this AI-generated thumbnail!',
            text: generation.prompt,
            url: generation.image_url
          });
        } catch (error) {
          console.log('Sharing failed:', error);
          this.copyToClipboard(generation.image_url);
        }
      } else {
        this.copyToClipboard(generation.image_url || window.location.href);
      }
    },

    copyToClipboard(text) {
      navigator.clipboard.writeText(text).then(() => {
        // Could show a toast notification here
        console.log('Copied to clipboard');
      }).catch(error => {
        console.error('Failed to copy:', error);
      });
    },

    formatDate(dateString) {
      return new Date(dateString).toLocaleDateString();
    }
  },

  mounted() {
    this.loadFavorites();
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