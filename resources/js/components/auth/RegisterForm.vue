<template>
  <div class="w-full max-w-lg mx-auto">
    <!-- Header Section -->
    <div class="text-center mb-8">
      <div class="relative inline-block">
        <h1 class="text-4xl font-bold bg-gradient-to-r from-primary-600 via-primary-500 to-secondary-500 bg-clip-text text-transparent mb-2">
          Join thumbnail maker
        </h1>
        <div class="absolute -bottom-1 left-1/2 transform -translate-x-1/2 w-20 h-1 bg-gradient-to-r from-primary-500 to-secondary-500 rounded-full"></div>
      </div>
      <p class="text-gray-600 mt-4 text-lg">
        Start creating amazing thumbnails in minutes
      </p>
    </div>

    <!-- Registration Form Card -->
    <div class="bg-white rounded-2xl shadow-xl border border-gray-100 p-8 relative overflow-hidden">
      <!-- Decorative Elements -->
      <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-bl from-secondary-50 to-transparent rounded-full transform translate-x-16 -translate-y-16"></div>
      <div class="absolute bottom-0 left-0 w-24 h-24 bg-gradient-to-tr from-primary-50 to-transparent rounded-full transform -translate-x-12 translate-y-12"></div>
      
      <div class="relative z-10">
        <SecureForm 
          action="/api/auth/register"
          method="POST"
          :requires-captcha="true"
          captcha-version="v2"
          captcha-action="register"
          @success="onRegistrationSuccess"
          @error="onRegistrationError"
          @submit="onSubmit"
        >
          <template #default="{ loading, errors }">
            <div class="space-y-6">
              <!-- Name Field -->
              <div class="group">
                <label for="name" class="block text-sm font-semibold text-gray-700 mb-2 transition-colors group-focus-within:text-primary-600">
                  <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                  </svg>
                  Full Name
                </label>
                <div class="relative">
                  <input
                    id="name"
                    name="name"
                    type="text"
                    required
                    autocomplete="name"
                    :disabled="loading"
                    :class="[
                      'w-full px-4 py-3 pl-12 border-2 rounded-xl shadow-sm transition-all duration-300 focus:outline-none focus:ring-4 bg-gray-50/50 focus:bg-white',
                      errors.name 
                        ? 'border-red-300 focus:border-red-400 focus:ring-red-100' 
                        : 'border-gray-200 focus:border-primary-400 focus:ring-primary-100 hover:border-gray-300'
                    ]"
                    placeholder="Enter your full name"
                  />
                  <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="w-5 h-5 text-gray-400 transition-colors group-focus-within:text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                  </div>
                </div>
                <p v-if="errors.name" class="mt-2 text-sm text-red-600 flex items-center">
                  <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                  </svg>
                  {{ errors.name[0] }}
                </p>
              </div>

              <!-- Email Field -->
              <div class="group">
                <label for="email" class="block text-sm font-semibold text-gray-700 mb-2 transition-colors group-focus-within:text-primary-600">
                  <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                  </svg>
                  Email Address
                </label>
                <div class="relative">
                  <input
                    id="email"
                    name="email"
                    type="email"
                    required
                    autocomplete="email"
                    :disabled="loading"
                    :class="[
                      'w-full px-4 py-3 pl-12 border-2 rounded-xl shadow-sm transition-all duration-300 focus:outline-none focus:ring-4 bg-gray-50/50 focus:bg-white',
                      errors.email 
                        ? 'border-red-300 focus:border-red-400 focus:ring-red-100' 
                        : 'border-gray-200 focus:border-primary-400 focus:ring-primary-100 hover:border-gray-300'
                    ]"
                    placeholder="Enter your email address"
                  />
                  <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="w-5 h-5 text-gray-400 transition-colors group-focus-within:text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                    </svg>
                  </div>
                </div>
                <p v-if="errors.email" class="mt-2 text-sm text-red-600 flex items-center">
                  <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                  </svg>
                  {{ errors.email[0] }}
                </p>
              </div>

              <!-- Password Field -->
              <div class="group">
                <label for="password" class="block text-sm font-semibold text-gray-700 mb-2 transition-colors group-focus-within:text-primary-600">
                  <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                  </svg>
                  Password
                </label>
                <div class="relative">
                  <input
                    id="password"
                    name="password"
                    :type="showPassword ? 'text' : 'password'"
                    required
                    autocomplete="new-password"
                    :disabled="loading"
                    :class="[
                      'w-full px-4 py-3 pl-12 pr-12 border-2 rounded-xl shadow-sm transition-all duration-300 focus:outline-none focus:ring-4 bg-gray-50/50 focus:bg-white',
                      errors.password 
                        ? 'border-red-300 focus:border-red-400 focus:ring-red-100' 
                        : 'border-gray-200 focus:border-primary-400 focus:ring-primary-100 hover:border-gray-300'
                    ]"
                    placeholder="Choose a strong password"
                  />
                  <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="w-5 h-5 text-gray-400 transition-colors group-focus-within:text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                  </div>
                  <button
                    type="button"
                    @click="showPassword = !showPassword"
                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 transition-colors"
                  >
                    <svg v-if="showPassword" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21"/>
                    </svg>
                    <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.543 7-1.275 4.057-5.065 7-9.543 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                  </button>
                </div>
                <div class="mt-2 flex items-center space-x-1 text-xs">
                  <svg class="w-3 h-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                  </svg>
                  <span class="text-gray-500">Password must be at least 8 characters long</span>
                </div>
                <p v-if="errors.password" class="mt-2 text-sm text-red-600 flex items-center">
                  <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                  </svg>
                  {{ errors.password[0] }}
                </p>
              </div>

              <!-- Password Confirmation -->
              <div class="group">
                <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2 transition-colors group-focus-within:text-primary-600">
                  <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                  </svg>
                  Confirm Password
                </label>
                <div class="relative">
                  <input
                    id="password_confirmation"
                    name="password_confirmation"
                    :type="showPasswordConfirmation ? 'text' : 'password'"
                    required
                    autocomplete="new-password"
                    :disabled="loading"
                    :class="[
                      'w-full px-4 py-3 pl-12 pr-12 border-2 rounded-xl shadow-sm transition-all duration-300 focus:outline-none focus:ring-4 bg-gray-50/50 focus:bg-white',
                      errors.password_confirmation 
                        ? 'border-red-300 focus:border-red-400 focus:ring-red-100' 
                        : 'border-gray-200 focus:border-primary-400 focus:ring-primary-100 hover:border-gray-300'
                    ]"
                    placeholder="Confirm your password"
                  />
                  <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="w-5 h-5 text-gray-400 transition-colors group-focus-within:text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                  </div>
                  <button
                    type="button"
                    @click="showPasswordConfirmation = !showPasswordConfirmation"
                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 transition-colors"
                  >
                    <svg v-if="showPasswordConfirmation" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21"/>
                    </svg>
                    <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.543 7-1.275 4.057-5.065 7-9.543 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                  </button>
                </div>
                <p v-if="errors.password_confirmation" class="mt-2 text-sm text-red-600 flex items-center">
                  <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                  </svg>
                  {{ errors.password_confirmation[0] }}
                </p>
              </div>

              <!-- Terms and Conditions -->
              <div class="space-y-4 pt-2">
                <div class="flex items-start">
                  <input
                    id="terms"
                    name="terms"
                    type="checkbox"
                    required
                    :disabled="loading"
                    class="h-5 w-5 text-primary-600 focus:ring-primary-500 border-gray-300 rounded mt-0.5 transition-colors"
                  />
                  <label for="terms" class="ml-3 block text-sm text-gray-700 leading-relaxed">
                    I agree to the 
                    <a href="/terms" target="_blank" class="text-primary-600 hover:text-primary-500 underline font-medium">
                      Terms of Service
                    </a>
                    and 
                    <a href="/privacy" target="_blank" class="text-primary-600 hover:text-primary-500 underline font-medium">
                      Privacy Policy
                    </a>
                  </label>
                </div>
                <p v-if="errors.terms" class="text-sm text-red-600 flex items-center ml-8">
                  <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                  </svg>
                  {{ errors.terms[0] }}
                </p>

                <!-- Marketing emails (optional) -->
                <div class="flex items-start">
                  <input
                    id="marketing"
                    name="marketing"
                    type="checkbox"
                    :disabled="loading"
                    class="h-5 w-5 text-primary-600 focus:ring-primary-500 border-gray-300 rounded mt-0.5 transition-colors"
                  />
                  <label for="marketing" class="ml-3 block text-sm text-gray-600 leading-relaxed">
                    Send me product updates and marketing emails (optional)
                  </label>
                </div>
              </div>
            </div>
          </template>

          <template #actions="{ loading, canSubmit }">
            <div class="space-y-6 mt-8">
              <button
                type="submit"
                :disabled="!canSubmit"
                :class="[
                  'w-full flex justify-center items-center py-4 px-6 rounded-xl text-base font-semibold text-white transition-all duration-300 transform',
                  canSubmit && !loading
                    ? 'bg-gradient-to-r from-primary-600 to-primary-500 hover:from-primary-700 hover:to-primary-600 shadow-lg hover:shadow-xl hover:-translate-y-0.5 focus:ring-4 focus:ring-primary-200'
                    : 'bg-gray-400 cursor-not-allowed shadow-sm'
                ]"
              >
                <svg v-if="loading" class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <svg v-else class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                </svg>
                {{ loading ? 'Creating Your Account...' : 'Create Account' }}
              </button>

              <!-- Social Login Divider -->
              <div class="relative">
                <div class="absolute inset-0 flex items-center">
                  <div class="w-full border-t border-gray-200"></div>
                </div>
                <div class="relative flex justify-center text-sm">
                  <span class="px-4 bg-white text-gray-500">Already have an account?</span>
                </div>
              </div>

              <!-- Sign In Link -->
              <router-link 
                to="/login" 
                class="w-full flex justify-center items-center py-4 px-6 border-2 border-gray-200 rounded-xl text-base font-semibold text-gray-700 bg-white hover:bg-gray-50 hover:border-gray-300 transition-all duration-300 transform hover:-translate-y-0.5 focus:ring-4 focus:ring-gray-100"
              >
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                </svg>
                Sign In Instead
              </router-link>
            </div>
          </template>
        </SecureForm>
      </div>
    </div>

    <!-- Success Message -->
    <div v-if="successMessage" class="mt-4 bg-green-50 border border-green-200 rounded-md p-4">
      <p class="text-sm text-green-600">{{ successMessage }}</p>
    </div>

    <!-- Error Message -->
    <div v-if="errorMessage" class="mt-4 bg-red-50 border border-red-200 rounded-md p-4">
      <p class="text-sm text-red-600">{{ errorMessage }}</p>
    </div>
  </div>
</template>

<script>
import SecureForm from '../SecureForm.vue'

export default {
  name: 'RegisterForm',
  
  components: {
    SecureForm
  },

  data() {
    return {
      successMessage: '',
      errorMessage: '',
      showPassword: false,
      showPasswordConfirmation: false
    }
  },

  methods: {
    onSubmit({ data }) {
      console.log('Registration form submitted with data:', data)
      this.clearMessages()
    },

    onRegistrationSuccess(response) {
      console.log('Registration successful:', response)
      this.successMessage = 'Account created successfully! Please check your email for verification.'
      this.errorMessage = ''
      
      // Handle successful registration
      if (response.data && response.data.token) {
        localStorage.setItem('auth_token', response.data.token)
        
        // Redirect to email verification or dashboard
        setTimeout(() => {
          this.$router.push('/verify-email')
        }, 2000)
      }
    },

    onRegistrationError(error) {
      console.error('Registration failed:', error)
      this.errorMessage = error.message || 'Registration failed. Please try again.'
      this.successMessage = ''
    },

    clearMessages() {
      this.successMessage = ''
      this.errorMessage = ''
    }
  }
}
</script>