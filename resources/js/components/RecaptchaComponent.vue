<template>
  <div class="recaptcha-wrapper">
    <!-- reCAPTCHA v2 -->
    <div 
      v-if="config.version === 'v2'" 
      :id="elementId"
      class="g-recaptcha"
      :data-sitekey="config.site_key"
      :data-theme="config.theme"
      :data-size="config.size"
      :data-callback="callbackName"
      :data-expired-callback="expiredCallbackName"
      :data-error-callback="errorCallbackName"
    ></div>

    <!-- reCAPTCHA Invisible -->
    <div 
      v-else-if="config.version === 'invisible'" 
      :id="elementId"
      class="g-recaptcha"
      :data-sitekey="config.site_key"
      data-size="invisible"
      :data-badge="config.badge"
      :data-callback="callbackName"
    ></div>

    <!-- reCAPTCHA v3 (hidden input) -->
    <input 
      v-else-if="config.version === 'v3'"
      type="hidden" 
      :name="inputName"
      :value="token"
    />

    <!-- Loading state -->
    <div v-if="loading" class="recaptcha-loading">
      <div class="flex items-center justify-center space-x-2">
        <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-blue-600"></div>
        <span class="text-sm text-gray-600">Loading CAPTCHA...</span>
      </div>
    </div>

    <!-- Error state -->
    <div v-if="error" class="recaptcha-error">
      <div class="bg-red-50 border border-red-200 rounded-md p-3">
        <p class="text-sm text-red-600">{{ error }}</p>
        <button 
          @click="retry" 
          class="mt-2 text-sm text-red-600 hover:text-red-800 underline"
        >
          Try again
        </button>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'RecaptchaComponent',
  
  props: {
    version: {
      type: String,
      default: 'v2', // v2, v3, invisible
      validator: value => ['v2', 'v3', 'invisible'].includes(value)
    },
    theme: {
      type: String,
      default: 'light', // light, dark
      validator: value => ['light', 'dark'].includes(value)
    },
    size: {
      type: String,
      default: 'normal', // normal, compact
      validator: value => ['normal', 'compact'].includes(value)
    },
    badge: {
      type: String,
      default: 'bottomright', // bottomright, bottomleft, inline
      validator: value => ['bottomright', 'bottomleft', 'inline'].includes(value)
    },
    action: {
      type: String,
      default: 'submit' // For reCAPTCHA v3
    },
    inputName: {
      type: String,
      default: 'g-recaptcha-response'
    },
    autoLoad: {
      type: Boolean,
      default: true
    }
  },

  data() {
    return {
      config: {},
      token: null,
      widgetId: null,
      loading: false,
      error: null,
      scriptLoaded: false,
      elementId: `recaptcha-${Math.random().toString(36).substr(2, 9)}`
    }
  },

  computed: {
    callbackName() {
      return `recaptchaCallback_${this.elementId}`
    },
    expiredCallbackName() {
      return `recaptchaExpired_${this.elementId}`
    },
    errorCallbackName() {
      return `recaptchaError_${this.elementId}`
    }
  },

  async mounted() {
    if (this.autoLoad) {
      await this.loadRecaptcha()
    }
  },

  beforeUnmount() {
    this.cleanup()
  },

  methods: {
    async loadRecaptcha() {
      try {
        this.loading = true
        this.error = null

        // Get reCAPTCHA configuration from backend
        await this.fetchConfig()
        
        // Load reCAPTCHA script
        await this.loadScript()
        
        // Initialize reCAPTCHA
        await this.initializeRecaptcha()
        
      } catch (error) {
        console.error('Failed to load reCAPTCHA:', error)
        this.error = 'Failed to load CAPTCHA. Please refresh the page.'
      } finally {
        this.loading = false
      }
    },

    async fetchConfig() {
      try {
        const response = await fetch('/api/captcha/config')
        const data = await response.json()
        
        if (!data.success) {
          throw new Error(data.message || 'Failed to get CAPTCHA configuration')
        }
        
        this.config = {
          ...data.data,
          version: this.version,
          theme: this.theme,
          size: this.size,
          badge: this.badge,
          action: this.action
        }
      } catch (error) {
        throw new Error('Failed to fetch CAPTCHA configuration')
      }
    },

    async loadScript() {
      if (this.scriptLoaded || window.grecaptcha) {
        return Promise.resolve()
      }

      return new Promise((resolve, reject) => {
        const script = document.createElement('script')
        script.async = true
        script.defer = true
        
        if (this.config.version === 'v3') {
          script.src = `https://www.google.com/recaptcha/api.js?render=${this.config.site_key}`
        } else {
          script.src = 'https://www.google.com/recaptcha/api.js'
        }
        
        script.onload = () => {
          this.scriptLoaded = true
          resolve()
        }
        
        script.onerror = () => {
          reject(new Error('Failed to load reCAPTCHA script'))
        }
        
        document.head.appendChild(script)
      })
    },

    async initializeRecaptcha() {
      if (!window.grecaptcha) {
        throw new Error('reCAPTCHA not loaded')
      }

      // Setup callbacks
      this.setupCallbacks()

      if (this.config.version === 'v3') {
        await this.initializeV3()
      } else {
        await this.initializeV2()
      }
    },

    setupCallbacks() {
      // Success callback
      window[this.callbackName] = (token) => {
        this.token = token
        this.$emit('verified', token)
      }

      // Expired callback
      window[this.expiredCallbackName] = () => {
        this.token = null
        this.$emit('expired')
      }

      // Error callback
      window[this.errorCallbackName] = () => {
        this.error = 'reCAPTCHA verification failed'
        this.$emit('error')
      }
    },

    async initializeV3() {
      return new Promise((resolve) => {
        window.grecaptcha.ready(() => {
          this.executeV3()
          resolve()
        })
      })
    },

    async initializeV2() {
      return new Promise((resolve) => {
        window.grecaptcha.ready(() => {
          this.widgetId = window.grecaptcha.render(this.elementId, {
            sitekey: this.config.site_key,
            theme: this.config.theme,
            size: this.config.size,
            callback: this.callbackName,
            'expired-callback': this.expiredCallbackName,
            'error-callback': this.errorCallbackName
          })
          resolve()
        })
      })
    },

    executeV3() {
      if (window.grecaptcha && this.config.version === 'v3') {
        window.grecaptcha.execute(this.config.site_key, {
          action: this.config.action
        }).then((token) => {
          this.token = token
          this.$emit('verified', token)
        }).catch((error) => {
          console.error('reCAPTCHA v3 execution failed:', error)
          this.error = 'reCAPTCHA verification failed'
          this.$emit('error')
        })
      }
    },

    reset() {
      if (this.widgetId !== null && window.grecaptcha) {
        window.grecaptcha.reset(this.widgetId)
      }
      
      if (this.config.version === 'v3') {
        this.executeV3()
      }
      
      this.token = null
      this.error = null
    },

    execute() {
      if (this.config.version === 'invisible' && this.widgetId !== null && window.grecaptcha) {
        window.grecaptcha.execute(this.widgetId)
      } else if (this.config.version === 'v3') {
        this.executeV3()
      }
    },

    async retry() {
      this.error = null
      await this.loadRecaptcha()
    },

    cleanup() {
      // Clean up global callbacks
      if (window[this.callbackName]) {
        delete window[this.callbackName]
      }
      if (window[this.expiredCallbackName]) {
        delete window[this.expiredCallbackName]
      }
      if (window[this.errorCallbackName]) {
        delete window[this.errorCallbackName]
      }
    },

    getToken() {
      return this.token
    },

    isVerified() {
      return !!this.token
    }
  }
}
</script>

<style scoped>
.recaptcha-wrapper {
  margin: 1rem 0;
}

.recaptcha-loading,
.recaptcha-error {
  margin: 0.5rem 0;
}

.g-recaptcha {
  display: inline-block;
}

@media (max-width: 640px) {
  .g-recaptcha {
    transform: scale(0.85);
    transform-origin: 0 0;
  }
}
</style>