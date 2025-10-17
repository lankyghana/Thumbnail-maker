<template>
  <!-- Mobile Menu Overlay -->
  <div class="fixed inset-0 z-50 lg:hidden">
    <!-- Background Overlay -->
    <transition
      enter-active-class="transition-opacity ease-linear duration-300"
      enter-from-class="opacity-0"
      enter-to-class="opacity-100"
      leave-active-class="transition-opacity ease-linear duration-300"
      leave-from-class="opacity-100"
      leave-to-class="opacity-0"
    >
      <div 
        class="fixed inset-0 bg-black/50 backdrop-blur-sm"
        @click="$emit('close')"
      ></div>
    </transition>

    <!-- Mobile Menu Panel -->
    <transition
      enter-active-class="transition ease-in-out duration-300 transform"
      enter-from-class="translate-x-full"
      enter-to-class="translate-x-0"
      leave-active-class="transition ease-in-out duration-300 transform"
      leave-from-class="translate-x-0"
      leave-to-class="translate-x-full"
    >
      <div class="fixed top-0 right-0 w-full max-w-sm h-full bg-white shadow-xl">
        <div class="flex flex-col h-full">
          <!-- Header -->
          <div class="flex items-center justify-between p-4 border-b border-gray-200">
            <div class="flex items-center space-x-3">
              <!-- Logo -->
              <div class="w-8 h-8 bg-gradient-to-br from-primary-500 to-primary-700 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                  <path d="M4 4h16v12H4V4zm2 2v8h12V6H6zm2 2h8v4H8V8z"/>
                </svg>
              </div>
              <h2 class="text-lg font-bold text-gray-900">thumbnail maker</h2>
            </div>
            
            <!-- Close Button -->
            <button
              @click="$emit('close')"
              class="p-2 -mr-2 rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-50 transition-colors duration-200"
            >
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>

          <!-- User Info (if logged in) -->
          <div v-if="user" class="p-4 bg-gray-50 border-b border-gray-200">
            <div class="flex items-center space-x-3">
              <!-- Avatar -->
              <div class="w-12 h-12 bg-gradient-to-br from-primary-500 to-primary-700 rounded-xl flex items-center justify-center shadow-sm">
                <span class="text-lg font-semibold text-white">
                  {{ getUserInitials(user.name) }}
                </span>
              </div>
              
              <!-- User Details -->
              <div class="flex-1 min-w-0">
                <p class="text-sm font-medium text-gray-900 truncate">{{ user.name }}</p>
                <p class="text-sm text-gray-500 truncate">{{ user.email }}</p>
                <div v-if="user.credits" class="flex items-center space-x-1 mt-1">
                  <svg class="w-3 h-3 text-warning-500" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2L14.39 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L9.61 8.26L12 2Z"/>
                  </svg>
                  <span class="text-xs text-gray-600">{{ user.credits }} credits</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Menu Content -->
          <div class="flex-1 overflow-y-auto py-4">
            <!-- Main Navigation -->
            <nav class="px-4">
              <div class="space-y-2">
                <template v-for="item in visibleNavigationItems" :key="item.name">
                  <router-link
                    :to="item.href"
                    :class="[
                      'flex items-center px-4 py-3 rounded-xl text-base font-medium transition-all duration-200',
                      item.current
                        ? 'bg-primary-50 text-primary-700 border-l-4 border-primary-600'
                        : 'text-gray-700 hover:bg-gray-50 hover:text-primary-600'
                    ]"
                    @click="$emit('close')"
                  >
                    <span class="flex-1">{{ item.name }}</span>
                    <svg v-if="item.current" class="w-5 h-5 text-primary-600" fill="currentColor" viewBox="0 0 24 24">
                      <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
                    </svg>
                  </router-link>
                </template>
              </div>
            </nav>

            <!-- User Menu (if logged in) -->
            <div v-if="user" class="mt-8 px-4">
              <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">
                Account
              </h3>
              <div class="space-y-2">
                <template v-for="item in userMenuItems" :key="item.name">
                  <router-link
                    :to="item.href"
                    class="flex items-center px-4 py-3 rounded-xl text-sm font-medium text-gray-700 hover:bg-gray-50 hover:text-primary-600 transition-all duration-200"
                    @click="$emit('close')"
                  >
                    <component :is="item.icon" class="w-5 h-5 mr-3 text-gray-400" />
                    {{ item.name }}
                  </router-link>
                </template>
              </div>
            </div>
          </div>

          <!-- Footer Actions -->
          <div class="border-t border-gray-200 p-4">
            <!-- Guest Actions -->
            <div v-if="!user" class="space-y-3">
              <router-link
                to="/login"
                class="flex items-center justify-center w-full px-4 py-3 text-sm font-medium text-gray-700 bg-gray-50 rounded-xl hover:bg-gray-100 transition-colors duration-200"
                @click="$emit('close')"
              >
                Sign In
              </router-link>
              <router-link
                to="/register"
                class="flex items-center justify-center w-full px-4 py-3 text-sm font-medium text-white bg-gradient-to-r from-primary-600 to-primary-700 rounded-xl hover:from-primary-700 hover:to-primary-800 transition-all duration-200 shadow-sm"
                @click="$emit('close')"
              >
                Get Started Free
              </router-link>
            </div>

            <!-- Logout Button (for authenticated users) -->
            <button
              v-else
              @click="handleLogout"
              class="flex items-center justify-center w-full px-4 py-3 text-sm font-medium text-red-600 bg-red-50 rounded-xl hover:bg-red-100 transition-colors duration-200"
            >
              <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
              </svg>
              Sign Out
            </button>
          </div>
        </div>
      </div>
    </transition>
  </div>
</template>

<script>
export default {
  name: 'MobileMenuOverlay',
  
  props: {
    user: {
      type: Object,
      default: null
    },
    navigationItems: {
      type: Array,
      default: () => []
    }
  },

  emits: ['close', 'logout'],

  data() {
    return {
      userMenuItems: [
        {
          name: 'Dashboard',
          href: '/dashboard',
          icon: 'svg' // Will be replaced with actual icon component
        },
        {
          name: 'My Generations',
          href: '/generations',
          icon: 'svg'
        },
        {
          name: 'Favorites',
          href: '/favorites',
          icon: 'svg'
        },
        {
          name: 'Buy Credits',
          href: '/pricing',
          icon: 'svg'
        },
        {
          name: 'Settings',
          href: '/settings',
          icon: 'svg'
        }
      ]
    }
  },

  computed: {
    visibleNavigationItems() {
      return this.navigationItems.filter(item => {
        // Show item if it doesn't require auth, or if user is authenticated
        return !item.requiresAuth || this.user
      })
    }
  },

  mounted() {
    // Prevent body scroll when menu is open
    document.body.style.overflow = 'hidden'
    
    // Handle escape key
    document.addEventListener('keydown', this.handleEscape)
  },

  beforeUnmount() {
    // Restore body scroll
    document.body.style.overflow = ''
    
    // Remove event listener
    document.removeEventListener('keydown', this.handleEscape)
  },

  methods: {
    handleEscape(event) {
      if (event.key === 'Escape') {
        this.$emit('close')
      }
    },

    getUserInitials(name) {
      if (!name) return 'U'
      return name.split(' ')
        .map(word => word[0])
        .join('')
        .toUpperCase()
        .slice(0, 2)
    },

    handleLogout() {
      this.$emit('logout')
      this.$emit('close')
    }
  }
}
</script>