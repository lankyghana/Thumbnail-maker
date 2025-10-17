<template>
  <div id="admin-app" class="min-h-screen bg-gray-50">
    <!-- Admin Navigation -->
    <nav class="bg-gray-900 text-white shadow-sm">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
          <div class="flex items-center">
            <router-link to="/admin" class="flex-shrink-0 flex items-center">
              <img class="h-8 w-auto" src="/logo.png" alt="thumbnail maker Admin" />
              <span class="ml-2 text-xl font-bold">thumbnail maker Admin</span>
            </router-link>
          </div>

          <!-- Admin Navigation Links -->
          <div class="hidden md:flex items-center space-x-8">
            <router-link to="/admin" class="text-gray-300 hover:text-white px-3 py-2 rounded-md text-sm font-medium">
              Dashboard
            </router-link>
            <router-link to="/admin/users" class="text-gray-300 hover:text-white px-3 py-2 rounded-md text-sm font-medium">
              Users
            </router-link>
            <router-link to="/admin/generations" class="text-gray-300 hover:text-white px-3 py-2 rounded-md text-sm font-medium">
              Generations
            </router-link>
            <router-link to="/admin/payments" class="text-gray-300 hover:text-white px-3 py-2 rounded-md text-sm font-medium">
              Payments
            </router-link>
            <router-link to="/admin/settings" class="text-gray-300 hover:text-white px-3 py-2 rounded-md text-sm font-medium">
              Settings
            </router-link>
            
            <!-- Admin User Menu -->
            <div class="relative">
              <button @click="showUserMenu = !showUserMenu" class="flex items-center space-x-2 text-gray-300 hover:text-white">
                <img class="h-8 w-8 rounded-full" :src="user?.avatar_path || '/default-avatar.png'" :alt="user?.name" />
                <span class="hidden md:block text-sm font-medium">{{ user?.name }}</span>
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                </svg>
              </button>
              
              <div v-if="showUserMenu" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50 text-gray-700">
                <router-link to="/" class="block px-4 py-2 text-sm hover:bg-gray-100">View Site</router-link>
                <router-link to="/profile" class="block px-4 py-2 text-sm hover:bg-gray-100">Profile</router-link>
                <button @click="logout" class="block w-full text-left px-4 py-2 text-sm hover:bg-gray-100">Logout</button>
              </div>
            </div>
          </div>

          <!-- Mobile menu button -->
          <div class="md:hidden flex items-center">
            <button @click="showMobileMenu = !showMobileMenu" class="text-gray-300 hover:text-white">
              <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
              </svg>
            </button>
          </div>
        </div>

        <!-- Mobile menu -->
        <div v-if="showMobileMenu" class="md:hidden">
          <div class="px-2 pt-2 pb-3 space-y-1 border-t border-gray-700">
            <router-link to="/admin" class="block px-3 py-2 text-gray-300 hover:text-white">Dashboard</router-link>
            <router-link to="/admin/users" class="block px-3 py-2 text-gray-300 hover:text-white">Users</router-link>
            <router-link to="/admin/generations" class="block px-3 py-2 text-gray-300 hover:text-white">Generations</router-link>
            <router-link to="/admin/payments" class="block px-3 py-2 text-gray-300 hover:text-white">Payments</router-link>
            <router-link to="/admin/settings" class="block px-3 py-2 text-gray-300 hover:text-white">Settings</router-link>
            <router-link to="/" class="block px-3 py-2 text-gray-300 hover:text-white">View Site</router-link>
            <button @click="logout" class="block w-full text-left px-3 py-2 text-gray-300 hover:text-white">Logout</button>
          </div>
        </div>
      </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-1">
      <router-view />
    </main>
  </div>
</template>

<script>
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'

export default {
  name: 'AdminLayout',
  setup() {
    const router = useRouter()
    const showUserMenu = ref(false)
    const showMobileMenu = ref(false)
    const user = ref(null)

  // Mock user data for the admin layout. Replace with real auth data in production.
    const loadUser = () => {
      // This would be replaced with actual auth data
      user.value = {
        id: 1,
        name: 'Admin User',
  email: 'admin@thumbnailmaker.com',
        avatar_path: null,
        is_admin: true
      }
    }

    const logout = async () => {
      try {
        // Clear user data
        user.value = null
        
        // Redirect to home
        await router.push('/')
      } catch (error) {
        console.error('Logout error:', error)
      }
    }

    // Close dropdowns when clicking outside
    const closeMenus = () => {
      showUserMenu.value = false
      showMobileMenu.value = false
    }

    onMounted(() => {
      loadUser()
      document.addEventListener('click', closeMenus)
    })

    return {
      showUserMenu,
      showMobileMenu,
      user,
      logout
    }
  }
}
</script>

<style scoped>
.router-link-active {
  @apply text-white bg-gray-800;
}
</style>