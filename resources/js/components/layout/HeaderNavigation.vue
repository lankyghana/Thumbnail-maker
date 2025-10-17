<template>
  <header class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-gray-200/50 shadow-sm">
    <nav class="container mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between items-center h-16 lg:h-20">
        <!-- Logo -->
        <div class="flex-shrink-0 flex items-center">
          <router-link 
            to="/" 
            class="flex items-center space-x-3 group"
          >
            <!-- Logo Icon -->
            <div class="relative">
              <div class="w-10 h-10 bg-gradient-to-br from-primary-500 to-primary-700 rounded-xl shadow-lg group-hover:shadow-xl transition-all duration-300 flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                  <path d="M4 4h16v12H4V4zm2 2v8h12V6H6zm2 2h8v4H8V8z"/>
                </svg>
              </div>
              <div class="absolute -inset-1 bg-gradient-to-br from-primary-500 to-primary-700 rounded-xl opacity-0 group-hover:opacity-20 transition-opacity duration-300 blur"></div>
            </div>
            
            <!-- Logo Text -->
            <div class="hidden sm:block">
              <h1 class="text-xl lg:text-2xl font-bold font-heading bg-gradient-to-r from-gray-900 to-gray-700 bg-clip-text text-transparent">
                thumbnail maker
              </h1>
              <p class="text-xs text-gray-500 -mt-1">AI-powered thumbnail generator</p>
            </div>
          </router-link>
        </div>

  <!-- Desktop navigation links shown on larger screens -->
        <div class="hidden lg:flex lg:items-center lg:space-x-8">
          <div class="flex space-x-1">
            <template v-for="item in visibleNavigationItems" :key="item.name">
              <router-link
                :to="item.href"
                :class="[
                  'px-4 py-2 rounded-xl text-sm font-medium transition-all duration-200 relative',
                  item.current
                    ? 'text-primary-600 bg-primary-50 shadow-sm'
                    : 'text-gray-700 hover:text-primary-600 hover:bg-gray-50'
                ]"
              >
                {{ item.name }}
                <span 
                  v-if="item.current" 
                  class="absolute inset-x-2 -bottom-px h-0.5 bg-gradient-to-r from-primary-500 to-primary-600 rounded-full"
                ></span>
              </router-link>
            </template>
          </div>
        </div>

        <!-- User Menu & Actions -->
        <div class="flex items-center space-x-4">
          <!-- Credits Display (for authenticated users) -->
          <div v-if="user && user.credits" class="hidden sm:flex items-center space-x-2 bg-gray-50 px-3 py-1.5 rounded-lg">
            <svg class="w-4 h-4 text-warning-500" fill="currentColor" viewBox="0 0 24 24">
              <path d="M12 2L14.39 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L9.61 8.26L12 2Z"/>
            </svg>
            <span class="text-sm font-medium text-gray-700">{{ user.credits }}</span>
          </div>

          <!-- User Menu -->
          <div v-if="user" class="relative" ref="userMenu">
            <button
              @click="toggleUserMenu"
              class="flex items-center space-x-3 p-2 rounded-xl hover:bg-gray-50 transition-colors duration-200"
            >
              <!-- Avatar -->
              <div class="w-8 h-8 bg-gradient-to-br from-primary-500 to-primary-700 rounded-full flex items-center justify-center shadow-sm">
                <span class="text-sm font-semibold text-white">
                  {{ getUserInitials(user.name) }}
                </span>
              </div>
              
              <!-- Name (hidden on mobile) -->
              <span class="hidden md:block text-sm font-medium text-gray-700">
                {{ user.name }}
              </span>
              
              <!-- Dropdown Arrow -->
              <svg 
                :class="['w-4 h-4 text-gray-400 transition-transform duration-200', showUserMenu ? 'rotate-180' : '']"
                fill="none" 
                stroke="currentColor" 
                viewBox="0 0 24 24"
              >
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>

            <!-- User Dropdown Menu -->
            <transition
              enter-active-class="transition ease-out duration-200"
              enter-from-class="transform opacity-0 scale-95"
              enter-to-class="transform opacity-100 scale-100"
              leave-active-class="transition ease-in duration-75"
              leave-from-class="transform opacity-100 scale-100"
              leave-to-class="transform opacity-0 scale-95"
            >
              <div
                v-if="showUserMenu"
                class="absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-lg border border-gray-200/60 py-2 z-50"
              >
                <!-- User Info -->
                <div class="px-4 py-3 border-b border-gray-100">
                  <p class="text-sm font-medium text-gray-900">{{ user.name }}</p>
                  <p class="text-sm text-gray-500">{{ user.email }}</p>
                  <div v-if="user.credits" class="flex items-center space-x-1 mt-1">
                    <svg class="w-3 h-3 text-warning-500" fill="currentColor" viewBox="0 0 24 24">
                      <path d="M12 2L14.39 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L9.61 8.26L12 2Z"/>
                    </svg>
                    <span class="text-xs text-gray-500">{{ user.credits }} credits</span>
                  </div>
                </div>

                <!-- Menu Items -->
                <div class="py-1">
                  <router-link
                    v-for="item in userMenuItems"
                    :key="item.name"
                    :to="item.href"
                    class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-primary-600 transition-colors duration-150"
                    @click="closeUserMenu"
                  >
                    <component :is="item.icon" class="w-4 h-4 mr-3 text-gray-400" />
                    {{ item.name }}
                  </router-link>
                </div>

                <!-- Logout -->
                <div class="border-t border-gray-100 pt-1">
                  <button
                    @click="handleLogout"
                    class="flex items-center w-full px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors duration-150"
                  >
                    <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    Logout
                  </button>
                </div>
              </div>
            </transition>
          </div>

          <!-- Guest Actions -->
          <div v-else class="hidden sm:flex items-center space-x-3">
            <router-link
              to="/login"
              class="px-4 py-2 text-sm font-medium text-gray-700 hover:text-primary-600 transition-colors duration-200"
            >
              Sign In
            </router-link>
            <router-link
              to="/register"
              class="px-4 py-2 bg-gradient-to-r from-primary-600 to-primary-700 text-white text-sm font-medium rounded-xl hover:from-primary-700 hover:to-primary-800 transition-all duration-200 shadow-sm hover:shadow-md"
            >
              Get Started
            </router-link>
          </div>

          <!-- Mobile Menu Button -->
          <button
            @click="$emit('toggle-mobile-menu')"
            class="lg:hidden p-2 rounded-xl text-gray-600 hover:text-gray-900 hover:bg-gray-50 transition-colors duration-200"
          >
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
          </button>
        </div>
      </div>
    </nav>
  </header>
</template>

<script>
export default {
  name: 'HeaderNavigation',
  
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

  emits: ['toggle-mobile-menu', 'logout'],

  data() {
    return {
      showUserMenu: false,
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
    // Close user menu when clicking outside
    document.addEventListener('click', this.handleClickOutside)
  },

  beforeUnmount() {
    document.removeEventListener('click', this.handleClickOutside)
  },

  methods: {
    toggleUserMenu() {
      this.showUserMenu = !this.showUserMenu
    },

    closeUserMenu() {
      this.showUserMenu = false
    },

    handleClickOutside(event) {
      if (this.$refs.userMenu && !this.$refs.userMenu.contains(event.target)) {
        this.closeUserMenu()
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
      this.closeUserMenu()
      this.$emit('logout')
    }
  }
}
</script>