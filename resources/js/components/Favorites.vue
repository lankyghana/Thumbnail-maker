<template>
  <div :class="isDarkMode ? 'dark' : ''" class="min-h-screen transition-colors duration-300">
    <div class="min-h-screen bg-white dark:bg-gray-900 text-gray-900 dark:text-white">
      <!-- Navigation Header -->
      <nav class="sticky top-0 z-50 bg-white/80 dark:bg-gray-900/80 backdrop-blur-xl border-b border-gray-200 dark:border-gray-800">
        <div class="flex items-center justify-between p-4 lg:p-6 max-w-7xl mx-auto">
          <!-- Logo -->
          <div class="flex items-center space-x-3">
            <div class="relative">
              <div class="flex items-center justify-center w-10 h-10 bg-gradient-to-r from-primary-500 to-primary-600 dark:from-primary-400 dark:to-primary-500 rounded-xl shadow-lg">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
              </div>
              <div class="absolute -top-1 -right-1 w-3 h-3 bg-gradient-to-r from-green-400 to-green-500 rounded-full animate-pulse"></div>
            </div>
            <div class="hidden sm:block">
              <h1 class="text-xl lg:text-2xl font-bold font-heading">
                <span class="text-gray-900 dark:text-white">Thumb</span><span class="bg-gradient-to-r from-primary-500 to-primary-600 bg-clip-text text-transparent">Lab</span>
              </h1>
              <p class="text-xs text-gray-500 dark:text-gray-400 -mt-1">AI Thumbnail Generator</p>
            </div>
          </div>
          
          <!-- Navigation Menu -->
          <div class="hidden lg:flex items-center space-x-1">
            <router-link to="/" class="px-4 py-2 text-gray-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg transition-all duration-200">
              Home
            </router-link>
            <router-link to="/history" class="px-4 py-2 text-gray-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg transition-all duration-200">
              History
            </router-link>
            <router-link to="/favorites" class="px-4 py-2 text-primary-600 dark:text-primary-400 font-medium bg-primary-50 dark:bg-primary-900/20 rounded-lg transition-all duration-200">
              Favorites
            </router-link>
          </div>

          <!-- Theme Toggle -->
          <button 
            @click="toggleTheme"
            class="p-2 text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-xl transition-colors"
          >
            <svg v-if="isDarkMode" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
            </svg>
            <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
            </svg>
          </button>
        </div>
      </nav>

      <!-- Main Content -->
      <main class="relative">
        <!-- Background Elements -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
          <div class="absolute -top-40 -right-40 w-80 h-80 bg-gradient-to-r from-yellow-400/20 to-orange-600/20 rounded-full blur-3xl"></div>
          <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-gradient-to-r from-pink-400/20 to-yellow-600/20 rounded-full blur-3xl"></div>
        </div>

        <!-- Favorites Section -->
        <section class="relative max-w-7xl mx-auto px-4 lg:px-6 py-12">
          <!-- Header -->
          <div class="text-center mb-12">
            <div class="inline-flex items-center space-x-2 px-4 py-2 bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-full mb-6">
              <svg class="w-4 h-4 text-yellow-600 dark:text-yellow-400" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
              </svg>
              <span class="text-sm font-medium text-yellow-700 dark:text-yellow-300">Your Favorites</span>
            </div>
            
            <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold font-heading mb-4">
              <span class="text-gray-900 dark:text-white">Your</span>
              <span class="bg-gradient-to-r from-yellow-500 via-orange-600 to-red-600 bg-clip-text text-transparent"> Favorite</span>
              <span class="text-gray-900 dark:text-white"> Thumbnails</span>
            </h1>
            <p class="text-lg text-gray-600 dark:text-gray-300 max-w-2xl mx-auto">
              Your handpicked collection of the best AI-generated thumbnails. Download or unfavorite as needed.
            </p>
          </div>

          <!-- Stats -->
          <div class="flex justify-center mb-8">
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-lg border border-gray-200 dark:border-gray-700">
              <div class="text-center">
                <div class="text-3xl font-bold text-yellow-600 dark:text-yellow-400">{{ favoriteCount }}</div>
                <div class="text-sm text-gray-500 dark:text-gray-400">Favorite Thumbnails</div>
              </div>
            </div>
          </div>

          <!-- Loading State -->
          <div v-if="isLoading" class="flex justify-center items-center py-20">
            <div class="flex flex-col items-center space-y-4">
              <svg class="animate-spin w-12 h-12 text-yellow-500" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
              </svg>
              <p class="text-gray-500 dark:text-gray-400">Loading your favorites...</p>
            </div>
          </div>

          <!-- Empty State -->
          <div v-else-if="favorites.length === 0" class="text-center py-20">
            <div class="max-w-md mx-auto">
              <svg class="w-24 h-24 text-yellow-300 dark:text-yellow-600 mx-auto mb-6" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
              </svg>
              <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">No favorites yet</h3>
              <p class="text-gray-500 dark:text-gray-400 mb-6">
                Start favoriting thumbnails to build your collection of the best ones.
              </p>
              <router-link 
                to="/" 
                class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-yellow-500 to-orange-600 hover:from-yellow-600 hover:to-orange-700 text-white font-medium rounded-xl shadow-lg hover:shadow-xl transition-all duration-200 transform hover:scale-105"
              >
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
                Generate Thumbnails
              </router-link>
            </div>
          </div>

          <!-- Favorites Grid -->
          <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            <div 
              v-for="favorite in favorites" 
              :key="favorite.id"
              class="bg-white dark:bg-gray-800 rounded-2xl overflow-hidden shadow-md hover:shadow-2xl border border-gray-200 dark:border-gray-700 transition-all duration-200 hover:scale-105 group"
            >
              <!-- Image Display -->
              <div class="aspect-video bg-gradient-to-br from-gray-100 to-gray-200 dark:from-gray-700 dark:to-gray-800 relative overflow-hidden">
                <img 
                  v-if="favorite.generation?.image_url" 
                  :src="favorite.generation.image_url" 
                  :alt="favorite.generation.prompt"
                  class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300"
                />
                
                <!-- Placeholder -->
                <div v-else class="flex items-center justify-center h-full">
                  <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                  </svg>
                </div>

                <!-- Favorite Star -->
                <div class="absolute top-3 right-3">
                  <div class="bg-yellow-500 p-1.5 rounded-full shadow-lg">
                    <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                      <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                  </div>
                </div>

                <!-- Hover Overlay -->
                <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-30 transition-all duration-200 flex items-center justify-center opacity-0 group-hover:opacity-100">
                  <div class="flex space-x-2">
                    <button 
                      @click="downloadImage(favorite.generation)" 
                      class="p-2 bg-white bg-opacity-90 hover:bg-opacity-100 rounded-full shadow-lg transition-all transform hover:scale-110"
                      title="Download"
                    >
                      <svg class="w-5 h-5 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                      </svg>
                    </button>
                    <button 
                      @click="unfavoriteImage(favorite)" 
                      class="p-2 bg-red-500 bg-opacity-90 hover:bg-opacity-100 text-white rounded-full shadow-lg transition-all transform hover:scale-110"
                      title="Remove from favorites"
                    >
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                      </svg>
                    </button>
                  </div>
                </div>
              </div>
              
              <!-- Content -->
              <div class="p-4 space-y-3">
                <!-- Generation Info -->
                <div>
                  <h3 class="font-medium text-gray-900 dark:text-white truncate" :title="favorite.generation?.prompt">
                    {{ favorite.generation?.prompt || 'No prompt available' }}
                  </h3>
                  <div class="flex items-center justify-between text-sm text-gray-500 dark:text-gray-400 mt-1">
                    <span>{{ favorite.generation?.aspect_ratio || '16:9' }}</span>
                    <span>{{ formatDate(favorite.created_at) }}</span>
                  </div>
                </div>

                <!-- Actions -->
                <div class="flex items-center gap-2">
                  <button 
                    @click="downloadImage(favorite.generation)" 
                    class="flex-1 px-3 py-2 bg-gradient-to-r from-yellow-500 to-orange-600 hover:from-yellow-600 hover:to-orange-700 text-white rounded-lg text-sm font-medium transition-all duration-200 flex items-center justify-center space-x-1"
                  >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span>Download</span>
                  </button>
                  
                  <button 
                    @click="unfavoriteImage(favorite)" 
                    class="px-3 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg text-sm transition-colors"
                    title="Remove from favorites"
                  >
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                      <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                  </button>
                </div>
              </div>
            </div>
          </div>

          <!-- Load More Button -->
          <div v-if="hasMoreFavorites && !isLoading" class="text-center mt-12">
            <button 
              @click="loadMoreFavorites"
              class="inline-flex items-center px-6 py-3 bg-gray-100 dark:bg-gray-800 hover:bg-gray-200 dark:hover:bg-gray-700 text-gray-900 dark:text-white font-medium rounded-xl transition-colors"
            >
              <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
              </svg>
              Load More
            </button>
          </div>
        </section>
      </main>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'

// Theme management
const isDarkMode = ref(localStorage.getItem('theme') === 'dark' || 
                      (!localStorage.getItem('theme') && window.matchMedia('(prefers-color-scheme: dark)').matches))

// Data
const favorites = ref([])
const isLoading = ref(true)
const currentPage = ref(1)
const hasMoreFavorites = ref(true)

// Computed properties
const favoriteCount = computed(() => favorites.value.length)

// Methods
const toggleTheme = () => {
  isDarkMode.value = !isDarkMode.value
  localStorage.setItem('theme', isDarkMode.value ? 'dark' : 'light')
  
  if (isDarkMode.value) {
    document.documentElement.classList.add('dark')
  } else {
    document.documentElement.classList.remove('dark')
  }
}

const formatDate = (dateString) => {
  const date = new Date(dateString)
  const now = new Date()
  const diffTime = Math.abs(now - date)
  const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24))
  
  if (diffDays === 1) {
    return 'Today'
  } else if (diffDays <= 7) {
    return `${diffDays} days ago`
  } else {
    return date.toLocaleDateString()
  }
}

const fetchFavorites = async (page = 1) => {
  try {
    const token = localStorage.getItem('auth_token')
    if (!token) {
      window.location.href = '/login'
      return
    }

    const response = await fetch(`/api/favorites?page=${page}&per_page=20`, {
      headers: {
        'Authorization': `Bearer ${token}`,
        'X-Requested-With': 'XMLHttpRequest'
      }
    })

    if (response.ok) {
      const data = await response.json()
      
      if (page === 1) {
        favorites.value = data.favorites || []
      } else {
        favorites.value.push(...(data.favorites || []))
      }
      
      hasMoreFavorites.value = (data.favorites || []).length === 20
      currentPage.value = page
    } else if (response.status === 401) {
      localStorage.removeItem('auth_token')
      window.location.href = '/login'
    }
  } catch (error) {
    console.error('Failed to fetch favorites:', error)
  } finally {
    isLoading.value = false
  }
}

const loadMoreFavorites = () => {
  if (!isLoading.value && hasMoreFavorites.value) {
    fetchFavorites(currentPage.value + 1)
  }
}

const downloadImage = async (generation) => {
  if (!generation?.image_url) return
  
  try {
    const response = await fetch(generation.image_url)
    const blob = await response.blob()
    const url = window.URL.createObjectURL(blob)
    const a = document.createElement('a')
    a.href = url
    a.download = `thumbnail-${generation.id}.png`
    document.body.appendChild(a)
    a.click()
    document.body.removeChild(a)
    window.URL.revokeObjectURL(url)
  } catch (error) {
    console.error('Download failed:', error)
  }
}

const unfavoriteImage = async (favorite) => {
  try {
    const token = localStorage.getItem('auth_token')
    if (!token) return

    const response = await fetch(`/api/favorites/${favorite.id}`, {
      method: 'DELETE',
      headers: {
        'Authorization': `Bearer ${token}`,
        'X-Requested-With': 'XMLHttpRequest'
      }
    })

    if (response.ok) {
      // Remove from favorites list
      favorites.value = favorites.value.filter(f => f.id !== favorite.id)
    }
  } catch (error) {
    console.error('Failed to unfavorite:', error)
  }
}

// Initialize
onMounted(() => {
  // Initialize theme
  if (isDarkMode.value) {
    document.documentElement.classList.add('dark')
  } else {
    document.documentElement.classList.remove('dark')
  }
  
  fetchFavorites()
})
</script>