<template>
  <div class="min-h-screen bg-gray-50">
    <!-- Hero Section -->
    <section class="relative bg-gradient-to-br from-primary-600 via-primary-500 to-secondary-600 overflow-hidden">
      <!-- Animated Background Elements -->
      <div class="absolute inset-0">
        <div class="absolute top-1/4 left-1/4 w-64 h-64 bg-white/10 rounded-full blur-3xl animate-pulse float"></div>
        <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-secondary-400/20 rounded-full blur-3xl animate-pulse float-delayed"></div>
        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-128 h-128 bg-gradient-to-r from-primary-400/10 to-secondary-400/10 rounded-full blur-3xl rotate-slow"></div>
      </div>

      <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
        <div class="text-center">
          <h1 
            class="text-5xl md:text-7xl font-bold text-white mb-6 fade-in-up"
            v-typewriter="{ text: 'Modern thumbnail maker Design', speed: 100 }"
          ></h1>
          <p class="text-xl md:text-2xl text-white/90 mb-12 max-w-3xl mx-auto fade-in-up stagger-2">
            Experience the future of thumbnail generation with our completely redesigned interface
          </p>

          <div class="flex flex-col sm:flex-row gap-6 justify-center items-center fade-in-up stagger-3">
            <ModernButton
              text="Explore Components"
              variant="secondary"
              size="lg"
              :leading-icon="true"
              leading-icon-path="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
              @click="scrollToSection('components')"
            />
            <ModernButton
              text="View Examples"
              variant="outline"
              size="lg"
              :trailing-icon="true"
              trailing-icon-path="M17 8l4 4m0 0l-4 4m4-4H3"
              @click="scrollToSection('examples')"
            />
          </div>
        </div>
      </div>
    </section>

    <!-- Design System Overview -->
    <section id="components" class="py-24 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
          <h2 class="text-4xl font-bold text-gray-900 mb-4 animate-on-scroll">
            Design System Components
          </h2>
          <p class="text-xl text-gray-600 animate-on-scroll stagger-1">
            Built with modern design principles and accessibility in mind
          </p>
        </div>

        <!-- Color Palette -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 mb-16">
          <ModernCard title="Color Palette" decorative class="animate-on-scroll">
            <div class="space-y-3">
              <div v-for="(color, name) in colorPalette" :key="name" class="flex items-center space-x-3">
                <div 
                  :class="`w-8 h-8 rounded-lg shadow-sm ${color}`"
                  v-hover-animate="'hover-scale'"
                ></div>
                <div>
                  <p class="font-medium text-gray-900">{{ name }}</p>
                  <p class="text-sm text-gray-500">{{ color }}</p>
                </div>
              </div>
            </div>
          </ModernCard>

          <ModernCard title="Typography Scale" decorative class="animate-on-scroll stagger-1">
            <div class="space-y-4">
              <div v-for="(text, size) in typographyScale" :key="size">
                <p :class="text.class" class="text-gray-900">{{ text.label }}</p>
                <p class="text-sm text-gray-500 mt-1">{{ size }}</p>
              </div>
            </div>
          </ModernCard>

          <ModernCard title="Animations" decorative class="animate-on-scroll stagger-2">
            <div class="space-y-4">
              <div 
                v-for="animation in animationExamples" 
                :key="animation.name"
                :class="animation.class"
                class="p-3 bg-gray-50 rounded-lg text-center cursor-pointer"
                @click="triggerAnimation(animation.name)"
                v-hover-animate="'hover-lift'"
              >
                <p class="font-medium text-gray-900">{{ animation.name }}</p>
                <p class="text-xs text-gray-500">Click to demo</p>
              </div>
            </div>
          </ModernCard>
        </div>

        <!-- Component Showcase -->
        <div class="grid md:grid-cols-2 gap-8 mb-16">
          <!-- Buttons -->
          <ModernCard title="Modern Buttons" class="animate-on-scroll">
            <div class="space-y-4">
              <div class="flex flex-wrap gap-3">
                <ModernButton text="Primary" variant="primary" size="sm" />
                <ModernButton text="Secondary" variant="secondary" size="sm" />
                <ModernButton text="Outline" variant="outline" size="sm" />
                <ModernButton text="Danger" variant="danger" size="sm" />
              </div>
              <div class="flex flex-wrap gap-3">
                <ModernButton 
                  text="With Icon" 
                  variant="primary" 
                  :leading-icon="true"
                  leading-icon-path="M12 4v16m8-8H4"
                />
                <ModernButton 
                  text="Loading" 
                  variant="secondary" 
                  :loading="true"
                  loading-text="Please wait..."
                />
              </div>
            </div>
          </ModernCard>

          <!-- Inputs -->
          <ModernCard title="Form Inputs" class="animate-on-scroll stagger-1">
            <div class="space-y-4">
              <ModernInput
                v-model="demoForm.email"
                name="demo-email"
                type="email"
                label="Email Address"
                placeholder="Enter your email"
                icon="true"
                icon-path="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"
              />
              <ModernInput
                v-model="demoForm.password"
                name="demo-password"
                type="password"
                label="Password"
                placeholder="Enter your password"
                icon="true"
                icon-path="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"
                help-text="Must be at least 8 characters"
              />
            </div>
          </ModernCard>
        </div>
      </div>
    </section>

    <!-- Examples Section -->
    <section id="examples" class="py-24 bg-gradient-to-br from-gray-50 to-gray-100">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
          <h2 class="text-4xl font-bold text-gray-900 mb-4 animate-on-scroll">
            Interactive Examples
          </h2>
          <p class="text-xl text-gray-600 animate-on-scroll stagger-1">
            See our design system in action
          </p>
        </div>

        <!-- Interactive Demo -->
        <div class="grid lg:grid-cols-2 gap-12 items-center">
          <div class="animate-on-scroll">
            <h3 class="text-2xl font-bold text-gray-900 mb-6">
              Authentication Forms
            </h3>
            <p class="text-gray-600 mb-8">
              Experience our redesigned login and registration forms with modern styling, 
              smooth animations, and enhanced user experience.
            </p>

            <div class="flex space-x-4 mb-8">
              <ModernButton
                :text="activeForm === 'login' ? 'Login Form' : 'Switch to Login'"
                :variant="activeForm === 'login' ? 'primary' : 'outline'"
                @click="activeForm = 'login'"
              />
              <ModernButton
                :text="activeForm === 'register' ? 'Register Form' : 'Switch to Register'"
                :variant="activeForm === 'register' ? 'primary' : 'outline'"
                @click="activeForm = 'register'"
              />
            </div>
          </div>

          <div class="animate-on-scroll stagger-1">
            <div class="bg-white rounded-2xl shadow-xl p-8 max-w-md mx-auto">
              <Transition name="slide-fade" mode="out-in">
                <LoginForm v-if="activeForm === 'login'" key="login" />
                <RegisterForm v-else key="register" />
              </Transition>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Performance Features -->
    <section class="py-24 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
          <h2 class="text-4xl font-bold text-gray-900 mb-4 animate-on-scroll">
            Performance & Accessibility
          </h2>
          <p class="text-xl text-gray-600 animate-on-scroll stagger-1">
            Built with performance and accessibility as core principles
          </p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
          <ModernCard 
            title="Optimized Animations" 
            class="text-center animate-on-scroll hover-lift"
            :hover="true"
          >
            <div class="w-16 h-16 bg-gradient-to-br from-primary-500 to-secondary-500 rounded-full mx-auto mb-4 flex items-center justify-center">
              <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
              </svg>
            </div>
            <p class="text-gray-600">
              Hardware-accelerated animations with reduced motion support and optimal performance.
            </p>
          </ModernCard>

          <ModernCard 
            title="Responsive Design" 
            class="text-center animate-on-scroll hover-lift stagger-1"
            :hover="true"
          >
            <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-emerald-500 rounded-full mx-auto mb-4 flex items-center justify-center">
              <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
              </svg>
            </div>
            <p class="text-gray-600">
              Mobile-first responsive design that works perfectly across all device sizes.
            </p>
          </ModernCard>

          <ModernCard 
            title="Accessibility First" 
            class="text-center animate-on-scroll hover-lift stagger-2"
            :hover="true"
          >
            <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-pink-500 rounded-full mx-auto mb-4 flex items-center justify-center">
              <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.543 7-1.275 4.057-5.065 7-9.543 7-4.477 0-8.268-2.943-9.542-7z"/>
              </svg>
            </div>
            <p class="text-gray-600">
              WCAG compliant design with proper focus management and screen reader support.
            </p>
          </ModernCard>
        </div>
      </div>
    </section>

    <!-- Call to Action -->
    <section class="py-24 bg-gradient-to-r from-primary-600 to-secondary-600">
      <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-4xl font-bold text-white mb-6 animate-on-scroll">
          Ready to Create Amazing Thumbnails?
        </h2>
        <p class="text-xl text-white/90 mb-8 animate-on-scroll stagger-1">
          Experience the power of AI-driven thumbnail generation with our modern, intuitive interface.
        </p>
        
        <div class="flex flex-col sm:flex-row gap-6 justify-center items-center animate-on-scroll stagger-2">
          <ModernButton
            text="Get Started Free"
            variant="secondary"
            size="lg"
            :leading-icon="true"
            leading-icon-path="M12 4v16m8-8H4"
          />
          <ModernButton
            text="View Pricing"
            variant="outline"
            size="lg"
            :trailing-icon="true"
            trailing-icon-path="M9 5l7 7-7 7"
          />
        </div>
      </div>
    </section>
  </div>
</template>

<script>
import { ref, reactive } from 'vue'
import ModernButton from './forms/ModernButton.vue'
import ModernInput from './forms/ModernInput.vue'
import ModernCard from './ui/ModernCard.vue'
import LoginForm from './auth/LoginForm.vue'
import RegisterForm from './auth/RegisterForm.vue'

export default {
  name: 'DesignShowcase',
  
  components: {
    ModernButton,
    ModernInput,
    ModernCard,
    LoginForm,
    RegisterForm
  },

  setup() {
    const activeForm = ref('login')
    
    const demoForm = reactive({
      email: '',
      password: ''
    })

    const colorPalette = {
      'Primary': 'bg-primary-500',
      'Secondary': 'bg-secondary-500',
      'Success': 'bg-green-500',
      'Warning': 'bg-yellow-500',
      'Danger': 'bg-red-500',
      'Gray': 'bg-gray-500'
    }

    const typographyScale = {
      'Heading 1': { class: 'text-4xl font-bold', label: 'The quick brown fox' },
      'Heading 2': { class: 'text-3xl font-bold', label: 'The quick brown fox' },
      'Heading 3': { class: 'text-xl font-semibold', label: 'The quick brown fox' },
      'Body': { class: 'text-base', label: 'The quick brown fox jumps over the lazy dog' },
      'Caption': { class: 'text-sm text-gray-600', label: 'The quick brown fox jumps over the lazy dog' }
    }

    const animationExamples = [
      { name: 'Fade In', class: 'fade-in' },
      { name: 'Slide Up', class: 'slide-in-up' },
      { name: 'Scale In', class: 'scale-in' },
      { name: 'Bounce', class: 'bounce-in' },
      { name: 'Float', class: 'float' }
    ]

    const scrollToSection = (sectionId) => {
      const element = document.getElementById(sectionId)
      if (element) {
        element.scrollIntoView({ behavior: 'smooth' })
      }
    }

    const triggerAnimation = (animationName) => {
      // Demo animation trigger
      console.log(`Triggering ${animationName} animation`)
    }

    return {
      activeForm,
      demoForm,
      colorPalette,
      typographyScale,
      animationExamples,
      scrollToSection,
      triggerAnimation
    }
  }
}
</script>

<style scoped>
/* Transition styles */
.slide-fade-enter-active {
  transition: all 0.3s ease-out;
}

.slide-fade-leave-active {
  transition: all 0.3s cubic-bezier(1, 0.5, 0.8, 1);
}

.slide-fade-enter-from,
.slide-fade-leave-to {
  transform: translateX(20px);
  opacity: 0;
}

/* Custom animations for this showcase */
.w-128 {
  width: 32rem;
}

.h-128 {
  height: 32rem;
}
</style>