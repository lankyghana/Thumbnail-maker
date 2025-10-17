<template>
  <div class="secure-form-wrapper">
    <form @submit="handleSubmit" :class="formClass">
      <slot :recaptcha="recaptcha" :loading="loading" :errors="errors"></slot>
      
      <!-- reCAPTCHA Component -->
      <div v-if="requiresCaptcha" class="captcha-container">
        <RecaptchaComponent
          ref="recaptcha"
          :version="captchaVersion"
          :theme="captchaTheme"
          :size="captchaSize"
          :action="captchaAction"
          @verified="onCaptchaVerified"
          @expired="onCaptchaExpired"
          @error="onCaptchaError"
        />
      </div>

      <!-- Form actions slot -->
      <div v-if="$slots.actions" class="form-actions">
        <slot name="actions" :submit="submit" :loading="loading" :canSubmit="canSubmit"></slot>
      </div>
    </form>
  </div>
</template>

<script>
import RecaptchaComponent from './RecaptchaComponent.vue'

export default {
  name: 'SecureForm',
  
  components: {
    RecaptchaComponent
  },

  props: {
    action: {
      type: String,
      required: true
    },
    method: {
      type: String,
      default: 'POST'
    },
    requiresCaptcha: {
      type: Boolean,
      default: true
    },
    captchaVersion: {
      type: String,
      default: 'v2'
    },
    captchaTheme: {
      type: String,
      default: 'light'
    },
    captchaSize: {
      type: String,
      default: 'normal'
    },
    captchaAction: {
      type: String,
      default: 'submit'
    },
    formClass: {
      type: String,
      default: 'space-y-6'
    },
    validateOnSubmit: {
      type: Boolean,
      default: true
    },
    resetOnSuccess: {
      type: Boolean,
      default: true
    }
  },

  emits: [
    'submit',
    'success',
    'error',
    'captcha-verified',
    'captcha-expired',
    'captcha-error'
  ],

  data() {
    return {
      loading: false,
      errors: {},
      captchaToken: null,
      formData: new FormData()
    }
  },

  computed: {
    canSubmit() {
      if (this.loading) return false
      if (this.requiresCaptcha && !this.captchaToken) return false
      return true
    },

    recaptcha() {
      return this.$refs.recaptcha
    }
  },

  methods: {
    async handleSubmit(event) {
      event.preventDefault()
      
      if (!this.canSubmit) {
        return
      }

      if (this.validateOnSubmit && !this.validate()) {
        return
      }

      await this.submit()
    },

    async submit() {
      try {
        this.loading = true
        this.errors = {}

        // Prepare form data
        const formData = new FormData(event.target)
        
        // Add CAPTCHA token if available
        if (this.captchaToken) {
          formData.append('g-recaptcha-response', this.captchaToken)
        }

        // Convert FormData to object for easier handling
        const data = Object.fromEntries(formData.entries())

        // Emit submit event
        this.$emit('submit', { data, formData })

        // Make API request
        const response = await this.makeRequest(data)

        if (response.success) {
          this.$emit('success', response)
          
          if (this.resetOnSuccess) {
            this.resetForm()
          }
        } else {
          this.handleErrors(response)
        }

      } catch (error) {
        console.error('Form submission error:', error)
        this.handleErrors({
          message: error.message || 'An unexpected error occurred',
          errors: {}
        })
      } finally {
        this.loading = false
      }
    },

    async makeRequest(data) {
      const headers = {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest'
      }

      // Add CSRF token if available
      const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content
      if (csrfToken) {
        headers['X-CSRF-TOKEN'] = csrfToken
      }

      // Add auth token if available
      const authToken = localStorage.getItem('auth_token') || sessionStorage.getItem('auth_token')
      if (authToken) {
        headers['Authorization'] = `Bearer ${authToken}`
      }

      const options = {
        method: this.method,
        headers,
      }

      if (this.method !== 'GET') {
        headers['Content-Type'] = 'application/json'
        options.body = JSON.stringify(data)
      }

      const response = await fetch(this.action, options)
      return await response.json()
    },

    handleErrors(response) {
      this.errors = response.errors || {}
      
      // Reset CAPTCHA on error
      if (this.requiresCaptcha && this.$refs.recaptcha) {
        this.$refs.recaptcha.reset()
        this.captchaToken = null
      }

      this.$emit('error', {
        message: response.message || 'Form submission failed',
        errors: this.errors
      })
    },

    validate() {
      // Custom validation can be added here
      // Return true if valid, false otherwise
      return true
    },

    resetForm() {
      // Reset form fields
      const form = this.$el.querySelector('form')
      if (form) {
        form.reset()
      }

      // Reset component state
      this.errors = {}
      this.captchaToken = null

      // Reset CAPTCHA
      if (this.$refs.recaptcha) {
        this.$refs.recaptcha.reset()
      }
    },

    onCaptchaVerified(token) {
      this.captchaToken = token
      this.$emit('captcha-verified', token)
    },

    onCaptchaExpired() {
      this.captchaToken = null
      this.$emit('captcha-expired')
    },

    onCaptchaError() {
      this.captchaToken = null
      this.$emit('captcha-error')
    },

    getError(field) {
      return this.errors[field] ? this.errors[field][0] : null
    },

    hasError(field) {
      return !!(this.errors[field] && this.errors[field].length > 0)
    },

    clearErrors() {
      this.errors = {}
    },

    setError(field, message) {
      this.errors[field] = [message]
    },

    // Public methods for external control
    executeCaptcha() {
      if (this.$refs.recaptcha) {
        this.$refs.recaptcha.execute()
      }
    },

    resetCaptcha() {
      if (this.$refs.recaptcha) {
        this.$refs.recaptcha.reset()
        this.captchaToken = null
      }
    }
  }
}
</script>

<style scoped>
.secure-form-wrapper {
  width: 100%;
}

.captcha-container {
  display: flex;
  justify-content: center;
  margin: 1.5rem 0;
}

.form-actions {
  margin-top: 1.5rem;
}

/* Responsive adjustments */
@media (max-width: 640px) {
  .captcha-container {
    margin: 1rem 0;
  }
}
</style>