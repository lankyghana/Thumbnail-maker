<template>
  <section class="relative min-h-screen flex items-center justify-center overflow-hidden bg-gradient-to-br from-gray-50 via-white to-gray-100">
    <!-- Background Elements -->
    <div class="absolute inset-0 overflow-hidden">
      <!-- Animated Background Shapes -->
      <div class="absolute top-1/4 left-1/4 w-64 h-64 bg-gradient-to-br from-primary-200 to-primary-300 rounded-full opacity-20 animate-pulse-slow"></div>
      <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-gradient-to-br from-purple-200 to-pink-200 rounded-full opacity-20 animate-pulse-slow" style="animation-delay: 1s;"></div>
      <div class="absolute top-1/2 right-1/3 w-48 h-48 bg-gradient-to-br from-blue-200 to-cyan-200 rounded-full opacity-15 animate-pulse-slow" style="animation-delay: 2s;"></div>
      
      <!-- Grid Pattern -->
      <div class="absolute inset-0 opacity-5">
        <div class="w-full h-full" style="background-image: radial-gradient(circle at 1px 1px, rgba(0,0,0,0.15) 1px, transparent 0); background-size: 40px 40px;"></div>
      </div>
    </div>

    <div class="relative container mx-auto px-4 sm:px-6 lg:px-8 py-20">
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">
        <!-- Content Section -->
        <div class="text-center lg:text-left space-y-8 animate-fade-in-up">
          <!-- Badge -->
          <div class="inline-flex items-center px-4 py-2 bg-primary-50 border border-primary-200 rounded-full text-primary-700 text-sm font-medium">
            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24">
              <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
            </svg>
            AI-Powered Thumbnail Generation
          </div>

          <!-- Main Headline -->
          <div class="space-y-4">
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold font-heading leading-tight">
              <span class="text-gray-900">Generate AI</span>
              <br>
              <span class="bg-gradient-to-r from-primary-600 via-purple-600 to-pink-600 bg-clip-text text-transparent">
                Thumbnails
              </span>
              <br>
              <span class="text-gray-900">With Just Text</span>
            </h1>
            
            <p class="text-xl text-gray-600 max-w-2xl lg:max-w-lg leading-relaxed">
              Turn your ideas into eye-catching YouTube thumbnails, gig images, reels covers, and branding visuals with the power of AI.
            </p>
          </div>

          <!-- CTA Buttons -->
          <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
            <router-link
              to="/register"
              class="group px-8 py-4 bg-gradient-to-r from-primary-600 to-primary-700 text-white rounded-xl font-semibold text-lg shadow-lg hover:shadow-xl hover:from-primary-700 hover:to-primary-800 transition-all duration-300 transform hover:-translate-y-0.5"
            >
              <span class="flex items-center justify-center">
                Start Creating Free
                <svg class="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                </svg>
              </span>
            </router-link>
            
            <button
              @click="showDemo"
              class="px-8 py-4 border-2 border-gray-300 text-gray-700 rounded-xl font-semibold text-lg hover:border-primary-500 hover:text-primary-600 hover:bg-primary-50 transition-all duration-300 flex items-center justify-center"
            >
              <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h1.01M15 10h1.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              Watch Demo
            </button>
          </div>

          <!-- Trust Indicators -->
          <div class="pt-8">
            <p class="text-sm text-gray-500 mb-4">Trusted by 10,000+ creators worldwide</p>
            <div class="flex items-center justify-center lg:justify-start space-x-6 opacity-60">
              <!-- Trust badges/logos would go here -->
              <div class="flex items-center space-x-2">
                <svg class="w-5 h-5 text-yellow-500" fill="currentColor" viewBox="0 0 24 24">
                  <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                </svg>
                <span class="text-sm font-medium">4.9/5 Rating</span>
              </div>
              <div class="w-px h-4 bg-gray-300"></div>
              <div class="flex items-center space-x-2">
                <svg class="w-5 h-5 text-primary-500" fill="currentColor" viewBox="0 0 24 24">
                  <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="text-sm font-medium">100% Safe & Secure</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Interactive Demo Section -->
        <div class="relative animate-fade-in-up" style="animation-delay: 300ms;">
          <div class="relative bg-white rounded-2xl shadow-2xl p-6 lg:p-8 border border-gray-200">
            <!-- Demo Header -->
            <div class="flex items-center justify-between mb-6">
              <h3 class="text-lg font-semibold text-gray-900">Try it now</h3>
              <div class="flex space-x-2">
                <div class="w-3 h-3 bg-red-400 rounded-full"></div>
                <div class="w-3 h-3 bg-yellow-400 rounded-full"></div>
                <div class="w-3 h-3 bg-green-400 rounded-full"></div>
              </div>
            </div>

            <!-- Prompt Input -->
            <div class="space-y-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Describe your thumbnail
                </label>
                <textarea
                  v-model="demoPrompt"
                  placeholder="e.g., A dramatic gaming thumbnail with neon lights, futuristic design, and bold text saying 'EPIC BATTLE'"
                  class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors duration-200 resize-none"
                  rows="3"
                ></textarea>
              </div>

              <!-- Style Picker -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Style
                </label>
                <div class="grid grid-cols-3 gap-2">
                  <button
                    v-for="style in demoStyles"
                    :key="style.id"
                    @click="selectedStyle = style.id"
                    :class="[
                      'p-3 text-sm font-medium rounded-lg border-2 transition-all duration-200',
                      selectedStyle === style.id
                        ? 'border-primary-500 bg-primary-50 text-primary-700'
                        : 'border-gray-200 hover:border-gray-300 text-gray-700'
                    ]"
                  >
                    {{ style.name }}
                  </button>
                </div>
              </div>

              <!-- Ratio Picker -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Aspect Ratio
                </label>
                <div class="flex space-x-2">
                  <button
                    v-for="ratio in aspectRatios"
                    :key="ratio.id"
                    @click="selectedRatio = ratio.id"
                    :class="[
                      'px-4 py-2 text-sm font-medium rounded-lg border-2 transition-all duration-200',
                      selectedRatio === ratio.id
                        ? 'border-primary-500 bg-primary-50 text-primary-700'
                        : 'border-gray-200 hover:border-gray-300 text-gray-700'
                    ]"
                  >
                    {{ ratio.name }}
                  </button>
                </div>
              </div>

              <!-- Generate Button -->
              <button
                @click="generateDemo"
                :disabled="!demoPrompt || generating"
                :class="[
                  'w-full py-4 px-6 rounded-xl font-semibold text-white transition-all duration-200 shadow-sm hover:shadow-md',
                  demoPrompt && !generating
                    ? 'bg-gradient-to-r from-primary-600 to-primary-700 hover:from-primary-700 hover:to-primary-800'
                    : 'bg-gray-400 cursor-not-allowed'
                ]"
              >
                <span v-if="generating" class="flex items-center justify-center">
                  <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                  </svg>
                  Generating...
                </span>
                <span v-else class="flex items-center justify-center">
                  <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                  </svg>
                  Generate
                </span>
              </button>
            </div>

            <!-- Generated Preview -->
            <div v-if="generatedImage" class="mt-6 p-4 bg-gray-50 rounded-xl">
              <p class="text-sm text-gray-600 mb-3">Generated thumbnail:</p>
              <div class="aspect-video bg-gradient-to-br from-purple-400 via-pink-500 to-red-500 rounded-lg flex items-center justify-center text-white font-bold text-xl shadow-lg">
                Demo Thumbnail
              </div>
            </div>
          </div>

          <!-- Floating Elements -->
          <div class="absolute -top-4 -right-4 w-8 h-8 bg-primary-500 rounded-full animate-bounce" style="animation-delay: 2s;"></div>
          <div class="absolute -bottom-4 -left-4 w-6 h-6 bg-pink-500 rounded-full animate-bounce" style="animation-delay: 1s;"></div>
        </div>
      </div>
    </div>

    <!-- Scroll Indicator -->
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce">
      <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
      </svg>
    </div>
  </section>
</template>

<script>
export default {
  name: 'HeroSection',

  data() {
    return {
      demoPrompt: '',
      selectedStyle: 'gaming',
      selectedRatio: '16:9',
      generating: false,
      generatedImage: null,
      demoStyles: [
        { id: 'gaming', name: 'Gaming' },
        { id: 'tech', name: 'Tech' },
        { id: 'lifestyle', name: 'Lifestyle' },
        { id: 'business', name: 'Business' },
        { id: 'art', name: 'Art' },
        { id: 'minimal', name: 'Minimal' }
      ],
      aspectRatios: [
        { id: '16:9', name: '16:9' },
        { id: '1:1', name: '1:1' },
        { id: '4:3', name: '4:3' }
      ]
    }
  },

  methods: {
    async generateDemo() {
      if (!this.demoPrompt || this.generating) return
      
      this.generating = true
      
      try {
        // Simulate API call
        await new Promise(resolve => setTimeout(resolve, 3000))
        
        this.generatedImage = {
          url: '/demo-thumbnail.jpg',
          prompt: this.demoPrompt,
          style: this.selectedStyle,
          ratio: this.selectedRatio
        }
        
        // Show success message or redirect to signup
        this.$emit('demo-generated', this.generatedImage)
        
      } catch (error) {
        console.error('Demo generation failed:', error)
        // Show error message
      } finally {
        this.generating = false
      }
    },

    showDemo() {
      // Scroll to demo section or show video modal
      this.$emit('show-demo')
    }
  }
}
</script>