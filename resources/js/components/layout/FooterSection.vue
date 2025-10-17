<template>
  <footer class="bg-gray-900 text-white">
  <!-- Main footer content — brand, links and contact details -->
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-16">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-8 lg:gap-12">
  <!-- Brand and logo -->
        <div class="lg:col-span-2 space-y-6">
          <!-- Website logo and name -->
          <router-link to="/" class="flex items-center space-x-3 group">
            <div class="w-12 h-12 bg-gradient-to-br from-primary-500 to-primary-700 rounded-xl shadow-lg group-hover:shadow-xl transition-all duration-300 flex items-center justify-center">
              <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 24 24">
                <path d="M4 4h16v12H4V4zm2 2v8h12V6H6zm2 2h8v4H8V8z"/>
              </svg>
            </div>
            <div>
              <h3 class="text-xl font-bold font-heading">thumbnail maker</h3>
              <p class="text-sm text-gray-400 -mt-1">AI-powered thumbnail generator</p>
            </div>
          </router-link>

          <!-- Short description of the product -->
          <p class="text-gray-300 max-w-md leading-relaxed">
            thumbnail maker is an AI-powered thumbnail and visual content creator. Generate stunning YouTube thumbnails, gig images, Reels covers, or branding kits in seconds.
          </p>

          <!-- Social links -->
          <div class="flex space-x-4">
            <template v-for="social in socialLinks" :key="social.name">
              <a
                :href="social.href"
                :aria-label="social.name"
                target="_blank"
                rel="noopener noreferrer"
                class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center hover:bg-primary-600 transition-all duration-300 group"
              >
                <svg class="w-5 h-5 text-gray-300 group-hover:text-white transition-colors duration-300" fill="currentColor" viewBox="0 0 24 24">
                  <!-- Social icons will be rendered based on social.icon -->
                  <component :is="getSocialIcon(social.icon)" />
                </svg>
              </a>
            </template>
          </div>
        </div>

  <!-- Useful links -->
        <div class="space-y-4">
          <h4 class="text-lg font-semibold text-white mb-4">Useful Links</h4>
          <nav class="space-y-3">
            <template v-for="link in links.useful" :key="link.name">
              <router-link
                :to="link.href"
                class="block text-gray-300 hover:text-white transition-colors duration-200 text-sm"
              >
                {{ link.name }}
              </router-link>
            </template>
          </nav>
        </div>

  <!-- Product features and quick links -->
        <div class="space-y-4">
          <h4 class="text-lg font-semibold text-white mb-4">Features</h4>
          <nav class="space-y-3">
            <template v-for="link in links.features" :key="link.name">
              <router-link
                :to="link.href"
                class="block text-gray-300 hover:text-white transition-colors duration-200 text-sm"
              >
                {{ link.name }}
              </router-link>
            </template>
          </nav>
        </div>

  <!-- Legal and policy links -->
        <div class="space-y-4">
          <h4 class="text-lg font-semibold text-white mb-4">Legal</h4>
          <nav class="space-y-3">
            <template v-for="link in links.policy" :key="link.name">
              <router-link
                :to="link.href"
                class="block text-gray-300 hover:text-white transition-colors duration-200 text-sm"
              >
                {{ link.name }}
              </router-link>
            </template>
          </nav>
        </div>
      </div>

  <!-- Contact information for support and inquiries -->
      <div class="mt-16 pt-8 border-t border-gray-800">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
          <!-- Physical address -->
          <div class="flex items-start space-x-3">
            <svg class="w-5 h-5 text-primary-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            <div>
              <p class="text-sm text-gray-400 mb-1">Address</p>
              <p class="text-sm text-gray-300">{{ contactInfo.address }}</p>
            </div>
          </div>

          <!-- Support email -->
          <div class="flex items-start space-x-3">
            <svg class="w-5 h-5 text-primary-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
            </svg>
            <div>
              <p class="text-sm text-gray-400 mb-1">Email</p>
              <a 
                :href="`mailto:${contactInfo.email}`" 
                class="text-sm text-gray-300 hover:text-white transition-colors duration-200"
              >
                {{ contactInfo.email }}
              </a>
            </div>
          </div>

          <!-- Support phone number -->
          <div class="flex items-start space-x-3">
            <svg class="w-5 h-5 text-primary-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
            </svg>
            <div>
              <p class="text-sm text-gray-400 mb-1">Phone</p>
              <a 
                :href="`tel:${contactInfo.phone}`" 
                class="text-sm text-gray-300 hover:text-white transition-colors duration-200"
              >
                {{ contactInfo.phone }}
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>

  <!-- Bottom bar with copyright and quick links -->
    <div class="border-t border-gray-800 bg-gray-900/50">
      <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div class="flex flex-col md:flex-row justify-between items-center space-y-4 md:space-y-0">
          <!-- Copyright notice -->
          <p class="text-sm text-gray-400 text-center md:text-left">
            Copyright © 
            <router-link to="/" class="text-white hover:text-primary-400 transition-colors duration-200">
              thumbnail maker
            </router-link> 
            {{ currentYear }}. All rights reserved.
          </p>

          <!-- Additional Links -->
          <div class="flex items-center space-x-6">
            <router-link
              to="/help"
              class="text-sm text-gray-400 hover:text-white transition-colors duration-200"
            >
              Help Center
            </router-link>
            <router-link
              to="/status"
              class="text-sm text-gray-400 hover:text-white transition-colors duration-200"
            >
              Status
            </router-link>
          </div>
        </div>
      </div>
    </div>

  <!-- Cookie notice (shown when the user hasn't consented) -->
  <CookieNotice v-if="showCookieNotice" @accept="acceptCookies" @learn-more="learnMoreCookies" />
  </footer>
</template>

<script>
import CookieNotice from './CookieNotice.vue'

export default {
  name: 'FooterSection',
  
  components: {
    CookieNotice
  },

  props: {
    links: {
      type: Object,
      default: () => ({
        useful: [],
        policy: [],
        features: []
      })
    },
    socialLinks: {
      type: Array,
      default: () => []
    },
    contactInfo: {
      type: Object,
      default: () => ({
        address: '',
        email: '',
        phone: ''
      })
    }
  },

  data() {
    return {
      showCookieNotice: false // Will be controlled by cookie preferences
    }
  },

  computed: {
    currentYear() {
      return new Date().getFullYear()
    }
  },

  mounted() {
    // If the user hasn't accepted cookies yet, we'll show the cookie notice
    this.checkCookieConsent()
  },

  methods: {
    getSocialIcon(iconName) {
      // Return the SVG path for the given social icon name
      const icons = {
        facebook: () => h('path', { d: 'M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z' }),
        twitter: () => h('path', { d: 'M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z' }),
        instagram: () => h('path', { d: 'M12.017 0C8.396 0 7.989.016 6.756.072 5.526.127 4.683.252 3.933.447c-.789.194-1.459.454-2.128 1.124C.936 2.24.677 2.91.483 3.699.288 4.449.163 5.292.108 6.522.052 7.755.036 8.162.036 11.783c0 3.621.016 4.028.072 5.261.055 1.23.18 2.073.375 2.823.194.789.454 1.459 1.124 2.128.669.669 1.339.93 2.128 1.124.75.195 1.593.32 2.823.375 1.233.056 1.64.072 5.261.072 3.621 0 4.028-.016 5.261-.072 1.23-.055 2.073-.18 2.823-.375.789-.194 1.459-.454 2.128-1.124.669-.669.93-1.339 1.124-2.128.195-.75.32-1.593.375-2.823.056-1.233.072-1.64.072-5.261 0-3.621-.016-4.028-.072-5.261-.055-1.23-.18-2.073-.375-2.823-.194-.789-.454-1.459-1.124-2.128C19.498.677 18.828.417 18.039.223 17.289.028 16.446-.097 15.216-.152 13.983-.208 13.576-.224 9.955-.224c-3.621 0-4.028.016-5.261.072-1.23.055-2.073.18-2.823.375-.789.194-1.459.454-2.128 1.124C.036 2.24-.223 2.91-.417 3.699-.612 4.449-.737 5.292-.792 6.522-.848 7.755-.864 8.162-.864 11.783c0 3.621.016 4.028.072 5.261.055 1.23.18 2.073.375 2.823.194.789.454 1.459 1.124 2.128.669.669 1.339.93 2.128 1.124.75.195 1.593.32 2.823.375 1.233.056 1.64.072 5.261.072 3.621 0 4.028-.016 5.261-.072 1.23-.055 2.073-.18 2.823-.375.789-.194 1.459-.454 2.128-1.124.669-.669.93-1.339 1.124-2.128.195-.75.32-1.593.375-2.823.056-1.233.072-1.64.072-5.261 0-3.621-.016-4.028-.072-5.261-.055-1.23-.18-2.073-.375-2.823-.194-.789-.454-1.459-1.124-2.128C19.498.677 18.828.417 18.039.223 17.289.028 16.446-.097 15.216-.152 13.983-.208 13.576-.224 9.955-.224zm0 5.838a6.188 6.188 0 110 12.375 6.188 6.188 0 010-12.375zM9.955 16c1.715 0 3.105-1.39 3.105-3.105S11.67 9.79 9.955 9.79s-3.105 1.39-3.105 3.105S8.24 16 9.955 16zm6.113-11.292a1.44 1.44 0 11-2.88 0 1.44 1.44 0 012.88 0z' }),
        linkedin: () => h('path', { d: 'M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z' })
      }
      
      return icons[iconName] || icons.facebook
    },

    checkCookieConsent() {
      // Show cookie notice if the user hasn't accepted cookies yet
      const consent = localStorage.getItem('cookie_consent')
      if (!consent) {
        this.showCookieNotice = true
      }
    },

    acceptCookies() {
      // Remember the user's choice and hide the notice
      localStorage.setItem('cookie_consent', 'accepted')
      this.showCookieNotice = false
    },

    learnMoreCookies() {
      this.$router.push('/cookie-policy')
    }
  }
}
</script>