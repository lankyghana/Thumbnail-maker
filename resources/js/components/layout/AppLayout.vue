<template>
  <div class="min-h-screen bg-gray-50">
    <!-- Navigation Header -->
    <HeaderNavigation 
      :user="user"
      :navigation-items="navigationItems"
      @toggle-mobile-menu="toggleMobileMenu"
      @logout="handleLogout"
    />

    <!-- Mobile Menu Overlay -->
    <MobileMenuOverlay 
      v-if="showMobileMenu"
      :navigation-items="navigationItems"
      :user="user"
      @close="toggleMobileMenu"
      @logout="handleLogout"
    />

    <!-- Main Content -->
    <main class="relative">
      <!-- Page Header with Breadcrumbs -->
      <PageHeader 
        v-if="showPageHeader"
        :title="pageTitle"
        :subtitle="pageSubtitle"
        :breadcrumbs="breadcrumbs"
        :actions="headerActions"
      />

      <!-- Page Content -->
      <div :class="contentClasses">
        <slot />
      </div>
    </main>

    <!-- Footer -->
    <FooterSection 
      v-if="showFooter"
      :links="footerLinks"
      :social-links="socialLinks"
      :contact-info="contactInfo"
    />

    <!-- Global Notifications -->
    <NotificationContainer />

    <!-- Global Modals -->
    <slot name="modals" />
  </div>
</template>

<script>
import HeaderNavigation from './HeaderNavigation.vue'
import MobileMenuOverlay from './MobileMenuOverlay.vue'
import PageHeader from './PageHeader.vue'
import FooterSection from './FooterSection.vue'
import NotificationContainer from './NotificationContainer.vue'

export default {
  name: 'AppLayout',
  
  components: {
    HeaderNavigation,
    MobileMenuOverlay,
    PageHeader,
    FooterSection,
    NotificationContainer
  },

  props: {
    user: {
      type: Object,
      default: null
    },
    pageTitle: {
      type: String,
      default: ''
    },
    pageSubtitle: {
      type: String,
      default: ''
    },
    breadcrumbs: {
      type: Array,
      default: () => []
    },
    headerActions: {
      type: Array,
      default: () => []
    },
    showPageHeader: {
      type: Boolean,
      default: false
    },
    showFooter: {
      type: Boolean,
      default: true
    },
    containerized: {
      type: Boolean,
      default: true
    },
    paddingY: {
      type: String,
      default: 'py-8'
    }
  },

  data() {
    return {
      showMobileMenu: false,
      navigationItems: [
        { name: 'Home', href: '/', current: false },
        { name: 'Generate', href: '/generate', current: false, requiresAuth: true },
        { name: 'Gallery', href: '/gallery', current: false, requiresAuth: true },
        { name: 'Pricing', href: '/pricing', current: false },
        { name: 'Blog', href: '/blog', current: false },
        { name: 'Contact', href: '/contact', current: false },
      ],
      footerLinks: {
        useful: [
          { name: 'Home', href: '/' },
          { name: 'Blog', href: '/blog' },
          { name: 'Pricing', href: '/pricing' },
          { name: 'Contact', href: '/contact' },
        ],
        policy: [
          { name: 'Privacy Policy', href: '/privacy' },
          { name: 'Terms of Service', href: '/terms' },
          { name: 'Cookie Policy', href: '/cookies' },
        ],
        features: [
          { name: 'AI Thumbnail Generator', href: '/features/thumbnails' },
          { name: 'YouTube Covers', href: '/features/youtube' },
          { name: 'Social Media Graphics', href: '/features/social' },
          { name: 'Brand Assets', href: '/features/branding' },
        ]
      },
      socialLinks: [
        { name: 'Facebook', href: 'https://facebook.com', icon: 'facebook' },
        { name: 'Twitter', href: 'https://twitter.com', icon: 'twitter' },
        { name: 'Instagram', href: 'https://instagram.com', icon: 'instagram' },
        { name: 'LinkedIn', href: 'https://linkedin.com', icon: 'linkedin' },
      ],
      contactInfo: {
        address: '28 Benin, south of Niger #5 San Francisco',
        email: 'support@thumbnailmaker.com',
        phone: '+523-00000000'
      }
    }
  },

  computed: {
    contentClasses() {
      const classes = [this.paddingY]
      
      if (this.containerized) {
        classes.push('container mx-auto px-4 sm:px-6 lg:px-8')
      }
      
      return classes.join(' ')
    }
  },

  mounted() {
    this.updateCurrentNavigation()
  },

  watch: {
    $route() {
      this.updateCurrentNavigation()
      this.showMobileMenu = false
    }
  },

  methods: {
    toggleMobileMenu() {
      this.showMobileMenu = !this.showMobileMenu
    },

    updateCurrentNavigation() {
      const currentPath = this.$route.path
      this.navigationItems = this.navigationItems.map(item => ({
        ...item,
        current: item.href === currentPath || currentPath.startsWith(item.href + '/')
      }))
    },

    handleLogout() {
      this.$emit('logout')
    }
  }
}
</script>

<style scoped>
/* Custom scrollbar for webkit browsers */
::-webkit-scrollbar {
  width: 6px;
  height: 6px;
}

::-webkit-scrollbar-track {
  background: transparent;
}

::-webkit-scrollbar-thumb {
  background: rgba(156, 163, 175, 0.5);
  border-radius: 3px;
}

::-webkit-scrollbar-thumb:hover {
  background: rgba(156, 163, 175, 0.8);
}
</style>