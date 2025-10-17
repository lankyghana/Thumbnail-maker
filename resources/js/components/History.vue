<template>
  <div :class="isDarkMode ? 'dark' : ''" class="min-h-screen transition-colors duration-300">
    <div class="min-h-screen bg-white dark:bg-gray-900 text-gray-900 dark:text-white">
      <!-- Navigation Header (same as home) -->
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
            <router-link to="/history" class="px-4 py-2 text-primary-600 dark:text-primary-400 font-medium bg-primary-50 dark:bg-primary-900/20 rounded-lg transition-all duration-200">
              History
            </router-link>
            <router-link to="/favorites" class="px-4 py-2 text-gray-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg transition-all duration-200">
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
          <div class="absolute -top-40 -right-40 w-80 h-80 bg-gradient-to-r from-primary-400/20 to-purple-600/20 rounded-full blur-3xl"></div>
          <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-gradient-to-r from-blue-400/20 to-primary-600/20 rounded-full blur-3xl"></div>
        </div>

        <!-- History Section -->
        <section class="relative max-w-7xl mx-auto px-4 lg:px-6 py-12">
          <!-- Header -->
          <div class="text-center mb-12">
            <div class="inline-flex items-center space-x-2 px-4 py-2 bg-primary-50 dark:bg-primary-900/20 border border-primary-200 dark:border-primary-800 rounded-full mb-6">
              <svg class="w-4 h-4 text-primary-600 dark:text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
              </svg>
              <span class="text-sm font-medium text-primary-700 dark:text-primary-300">Generation History</span>
            </div>
            
            <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold font-heading mb-4">
              <span class="text-gray-900 dark:text-white">Your</span>
              <span class="bg-gradient-to-r from-primary-500 via-primary-600 to-purple-600 bg-clip-text text-transparent"> Generated</span>
              <span class="text-gray-900 dark:text-white"> Thumbnails</span>
            </h1>
            <p class="text-lg text-gray-600 dark:text-gray-300 max-w-2xl mx-auto">
              Browse through your AI-generated thumbnails. Download, favorite, or regenerate any image.
            </p>
          </div>

          <!-- Filters and Stats -->
          <div class="flex flex-col lg:flex-row justify-between items-center mb-8 gap-4">
            <!-- Stats -->
            <div class="flex items-center space-x-6">
              <div class="text-center">
                <div class="text-2xl font-bold text-primary-600 dark:text-primary-400">{{ totalGenerations }}</div>
                <div class="text-sm text-gray-500 dark:text-gray-400">Total Generated</div>
              </div>
              <div class="text-center">
                <div class="text-2xl font-bold text-green-600 dark:text-green-400">{{ completedGenerations }}</div>
                <div class="text-sm text-gray-500 dark:text-gray-400">Completed</div>
              </div>
              <div class="text-center">
                <div class="text-2xl font-bold text-yellow-600 dark:text-yellow-400">{{ favoriteGenerations }}</div>
                <div class="text-sm text-gray-500 dark:text-gray-400">Favorites</div>
              </div>
            </div>

            <!-- Filter Controls -->
            <div class="flex items-center space-x-3">
              <!-- Status Filter -->
              <select v-model="statusFilter" class="px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-xl text-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                <option value="">All Status</option>
                <option value="completed">Completed</option>
                <option value="processing">Processing</option>
                <option value="failed">Failed</option>
              </select>

              <!-- Date Filter -->
              <select v-model="dateFilter" class="px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-xl text-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                <option value="">All Time</option>
                <option value="today">Today</option>
                <option value="week">This Week</option>
                <option value="month">This Month</option>
              </select>

              <!-- Sort -->
              <select v-model="sortOrder" class="px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-xl text-gray-900 dark:text-white focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                <option value="newest">Newest First</option>
                <option value="oldest">Oldest First</option>
              </select>
            </div>
          </div>

          <!-- Loading State -->
          <div v-if="isLoading" class="flex justify-center items-center py-20">
            <div class="flex flex-col items-center space-y-4">
              <svg class="animate-spin w-12 h-12 text-primary-500" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
              </svg>
              <p class="text-gray-500 dark:text-gray-400">Loading your thumbnails...</p>
            </div>
          </div>

          <!-- Empty State -->
          <div v-else-if="filteredGenerations.length === 0" class="text-center py-20">
            <div class="max-w-md mx-auto">
              <svg class="w-24 h-24 text-gray-300 dark:text-gray-600 mx-auto mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
              </svg>
              <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">No thumbnails found</h3>
              <p class="text-gray-500 dark:text-gray-400 mb-6">
                {{ generations.length === 0 ? "You haven't generated any thumbnails yet." : "No thumbnails match your current filters." }}
              </p>
              <router-link 
                to="/" 
                class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-primary-500 to-primary-600 hover:from-primary-600 hover:to-primary-700 text-white font-medium rounded-xl shadow-lg hover:shadow-xl transition-all duration-200 transform hover:scale-105"
              >
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
                Generate Your First Thumbnail
              </router-link>
            </div>
          </div>

          <!-- Generations Grid -->
          <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            <div 
              v-for="generation in filteredGenerations" 
              :key="generation.id"
              class="bg-white dark:bg-gray-800 rounded-2xl overflow-hidden shadow-md hover:shadow-xl border border-gray-200 dark:border-gray-700 transition-all duration-200 hover:scale-105"
            >
              <!-- Image Display -->
              <div class="aspect-video bg-gradient-to-br from-gray-100 to-gray-200 dark:from-gray-700 dark:to-gray-800 flex items-center justify-center relative">
                <!-- Loading State -->
                <div v-if="generation.status === 'processing'" class="flex flex-col items-center space-y-3">
                  <svg class="animate-spin w-8 h-8 text-primary-400" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                  </svg>
                  <span class="text-sm text-gray-600 dark:text-gray-400">Generating...</span>
                </div>
                
                <!-- Generated Image -->
                <img 
                  v-else-if="generation.status === 'completed' && generation.image_url" 
                  :src="generation.image_url" 
                  :alt="generation.prompt"
                  class="w-full h-full object-cover hover:scale-110 transition-transform duration-300"
                />
                
                <!-- Failed State -->
                <div v-else-if="generation.status === 'failed'" class="flex flex-col items-center space-y-3">
                  <svg class="w-12 h-12 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                  </svg>
                  <span class="text-sm text-red-400">Generation failed</span>
                </div>
                
                <!-- Placeholder -->
                <svg v-else class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>

                <!-- Status Badge -->
                <div class="absolute top-3 left-3">
                  <div 
                    :class="{
                      'bg-yellow-500': generation.status === 'processing',
                      'bg-green-500': generation.status === 'completed',
                      'bg-red-500': generation.status === 'failed',
                      'bg-gray-500': !generation.status
                    }"
                    class="px-2 py-1 rounded-full text-white text-xs font-medium"
                  >
                    {{ generation.status === 'processing' ? 'Processing' : generation.status === 'completed' ? 'Completed' : generation.status === 'failed' ? 'Failed' : 'Unknown' }}
                  </div>
                </div>

                <!-- Favorite Badge -->
                <div v-if="generation.is_favorite" class="absolute top-3 right-3">
                  <div class="bg-yellow-500 p-1 rounded-full">
                    <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                      <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                  </div>
                </div>
              </div>
              
              <!-- Content -->
              <div class="p-4 space-y-3">
                <!-- Generation Info -->
                <div>
                  <h3 class="font-medium text-gray-900 dark:text-white truncate" :title="generation.prompt">
                    {{ generation.prompt }}
                  </h3>
                  <div class="flex items-center justify-between text-sm text-gray-500 dark:text-gray-400 mt-1">
                    <span>{{ generation.aspect_ratio || '16:9' }}</span>
                    <span>{{ formatDate(generation.created_at) }}</span>
                  </div>
                </div>

                <!-- Actions -->
                <div class="flex items-center gap-2">
                  <button 
                    v-if="generation.status === 'completed' && generation.image_url" 
                    @click="downloadImage(generation)" 
                    class="flex-1 px-3 py-2 bg-primary-600 hover:bg-primary-700 text-white rounded-lg text-sm font-medium transition-colors flex items-center justify-center space-x-1"
                  >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span>Download</span>
                  </button>
                  
                  <button 
                    v-if="generation.status === 'completed' && generation.image_url" 
                    @click="toggleFavorite(generation)" 
                    :class="{
                      'bg-yellow-500 hover:bg-yellow-600': generation.is_favorite,
                      'bg-gray-500 hover:bg-gray-600': !generation.is_favorite
                    }"
                    class="px-3 py-2 text-white rounded-lg text-sm transition-colors"
                  >
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                      <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                  </button>
                  
                  <button 
                    v-if="generation.status === 'failed'" 
                    @click="regenerateImage(generation)" 
                    class="flex-1 px-3 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg text-sm font-medium transition-colors flex items-center justify-center space-x-1"
                  >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    <span>Regenerate</span>
                  </button>
                </div>
              </div>
            </div>
          </div>

          <!-- Load More Button -->
          <div v-if="hasMoreGenerations && !isLoading" class="text-center mt-12">
            <button 
              @click="loadMoreGenerations"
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
const generations = ref([])
const isLoading = ref(true)
const currentPage = ref(1)
const hasMoreGenerations = ref(true)

// Filters
const statusFilter = ref('')
const dateFilter = ref('')
const sortOrder = ref('newest')

// Computed properties
const filteredGenerations = computed(() => {
  let filtered = [...generations.value]
  
  // Filter by status
  if (statusFilter.value) {
    filtered = filtered.filter(gen => gen.status === statusFilter.value)
  }
  
  // Filter by date
  if (dateFilter.value) {
    const now = new Date()
    const today = new Date(now.getFullYear(), now.getMonth(), now.getDate())
    const weekAgo = new Date(today.getTime() - 7 * 24 * 60 * 60 * 1000)
    const monthAgo = new Date(today.getTime() - 30 * 24 * 60 * 60 * 1000)
    
    filtered = filtered.filter(gen => {
      const genDate = new Date(gen.created_at)
      switch (dateFilter.value) {
        case 'today':
          return genDate >= today
        case 'week':
          return genDate >= weekAgo
        case 'month':
          return genDate >= monthAgo
        default:
          return true
      }
    })
  }
  
  // Sort
  filtered.sort((a, b) => {
    const dateA = new Date(a.created_at)
    const dateB = new Date(b.created_at)
    return sortOrder.value === 'newest' ? dateB - dateA : dateA - dateB
  })
  
  return filtered
})

const totalGenerations = computed(() => generations.value.length)
const completedGenerations = computed(() => generations.value.filter(gen => gen.status === 'completed').length)
const favoriteGenerations = computed(() => generations.value.filter(gen => gen.is_favorite).length)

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

const fetchGenerations = async (page = 1) => {
  try {
    const token = localStorage.getItem('auth_token')
    if (!token) {
      window.location.href = '/login'
      return
    }

    const response = await fetch(`/api/generations?page=${page}&per_page=20`, {
      headers: {
        'Authorization': `Bearer ${token}`,
        'X-Requested-With': 'XMLHttpRequest'
      }
    })

    if (response.ok) {
      const data = await response.json()
      
      if (page === 1) {
        generations.value = data.generations || []
      } else {
        generations.value.push(...(data.generations || []))
      }
      
      hasMoreGenerations.value = (data.generations || []).length === 20
      currentPage.value = page
    } else if (response.status === 401) {
      localStorage.removeItem('auth_token')
      window.location.href = '/login'
    }
  } catch (error) {
    console.error('Failed to fetch generations:', error)
  } finally {
    isLoading.value = false
  }
}

const loadMoreGenerations = () => {
  if (!isLoading.value && hasMoreGenerations.value) {
    fetchGenerations(currentPage.value + 1)
  }
}

const downloadImage = async (generation) => {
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

const toggleFavorite = async (generation) => {
  try {
    const token = localStorage.getItem('auth_token')
    if (!token) return

    const method = generation.is_favorite ? 'DELETE' : 'POST'
    const url = generation.is_favorite 
      ? `/api/favorites/${generation.favorite_id}`
      : '/api/favorites'

    const body = generation.is_favorite 
      ? null 
      : JSON.stringify({ generation_id: generation.id })

    const response = await fetch(url, {
      method,
      headers: {
        'Content-Type': 'application/json',
        'Authorization': `Bearer ${token}`,
        'X-Requested-With': 'XMLHttpRequest'
      },
      body
    })

    if (response.ok) {
      generation.is_favorite = !generation.is_favorite
      if (!generation.is_favorite) {
        const data = await response.json()
        generation.favorite_id = data.favorite?.id
      } else {
        generation.favorite_id = null
      }
    }
  } catch (error) {
    console.error('Failed to toggle favorite:', error)
  }
}

const regenerateImage = async (generation) => {
  try {
    const token = localStorage.getItem('auth_token')
    if (!token) return

    const response = await fetch(`/api/generations/${generation.id}/regenerate`, {
      method: 'POST',
      headers: {
        'Authorization': `Bearer ${token}`,
        'X-Requested-With': 'XMLHttpRequest'
      }
    })

    if (response.ok) {
      const data = await response.json()
      if (data.generation) {
        // Add new generation to the beginning of the list
        generations.value.unshift({
          ...data.generation,
          status: 'processing'
        })
      }
    }
  } catch (error) {
    console.error('Regeneration failed:', error)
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
  
  fetchGenerations()
})
</script>