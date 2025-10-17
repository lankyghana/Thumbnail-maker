<template>
  <div class="min-h-screen">
    <!-- Navigation Header -->
    <header class="absolute top-0 left-0 right-0 z-50 bg-transparent">
      <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16 lg:h-20">
          <!-- Logo -->
          <div class="flex-shrink-0 flex items-center">
            <router-link to="/" class="flex items-center space-x-3">
              <div class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                  <path d="M4 4h16v12H4V4zm2 2v8h12V6H6zm2 2h8v4H8V8z"/>
                </svg>
              </div>
              <div class="text-white">
                <h1 class="text-xl lg:text-2xl font-bold">thumbnail maker</h1>
              </div>
            </router-link>
          </div>

          <!-- Navigation Links -->
          <div class="hidden md:flex items-center space-x-6">
            <router-link to="/pricing" class="text-white hover:text-yellow-400 transition-colors">Pricing</router-link>
            <router-link to="/login" class="text-white hover:text-yellow-400 transition-colors">Sign In</router-link>
            <router-link to="/register" class="bg-white text-primary-700 px-4 py-2 rounded-lg font-medium hover:bg-gray-100 transition-colors">Get Started</router-link>
          </div>
        </div>
      </nav>
    </header>
    
    <!-- Hero Section -->
    <div class="bg-gradient-to-br from-primary-600 via-primary-700 to-primary-800 text-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="text-center">
          <h1 class="text-4xl md:text-6xl font-bold mb-6">
            Create Stunning Thumbnails with 
            <span class="text-yellow-400">AI</span>
          </h1>
          <p class="text-xl md:text-2xl mb-8 text-primary-100 max-w-3xl mx-auto">
            Generate eye-catching thumbnails for YouTube, social media, and marketing campaigns in seconds using advanced AI technology.
          </p>
          <div class="space-x-4">
            <router-link to="/register" class="inline-flex items-center px-8 py-3 border border-transparent text-lg font-medium rounded-md text-primary-700 bg-white hover:bg-gray-50 transition-colors">
              Start Creating Free
            </router-link>
            <router-link to="/pricing" class="inline-flex items-center px-8 py-3 border border-white text-lg font-medium rounded-md text-white hover:bg-primary-700 transition-colors">
              View Pricing
            </router-link>
          </div>
        </div>
        
        <!-- Hero Image/Demo -->
        <div class="mt-16 relative">
          <img src="/demo-thumbnail.jpg" alt="Generated Thumbnails" class="rounded-lg shadow-2xl mx-auto max-w-4xl w-full" />
          <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent rounded-lg"></div>
        </div>
      </div>
    </div>

    <!-- Features Section -->
    <div class="py-20 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
          <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
            Why Choose thumbnail maker?
          </h2>
          <p class="text-xl text-gray-600 max-w-3xl mx-auto">
            Professional-quality thumbnails in minutes, not hours. Our AI understands what makes thumbnails click.
          </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
          <!-- Feature 1 -->
          <div class="card text-center">
            <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
              <svg class="w-8 h-8 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
              </svg>
            </div>
            <h3 class="text-xl font-semibold text-gray-900 mb-3">Lightning Fast</h3>
            <p class="text-gray-600">Generate professional thumbnails in under 30 seconds using cutting-edge AI technology.</p>
          </div>

          <!-- Feature 2 -->
          <div class="card text-center">
            <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
              <svg class="w-8 h-8 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zM21 5a2 2 0 00-2-2h-4a2 2 0 00-2 2v12a4 4 0 004 4h4a2 2 0 002-2V5z" />
              </svg>
            </div>
            <h3 class="text-xl font-semibold text-gray-900 mb-3">Platform Optimized</h3>
            <p class="text-gray-600">Pre-built templates for YouTube, Instagram, TikTok, and other major platforms.</p>
          </div>

          <!-- Feature 3 -->
          <div class="card text-center">
            <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
              <svg class="w-8 h-8 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4" />
              </svg>
            </div>
            <h3 class="text-xl font-semibold text-gray-900 mb-3">Fully Customizable</h3>
            <p class="text-gray-600">Adjust colors, fonts, layouts, and text to match your brand perfectly.</p>
          </div>

          <!-- Feature 4 -->
          <div class="card text-center">
            <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
              <svg class="w-8 h-8 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
            <h3 class="text-xl font-semibold text-gray-900 mb-3">High Quality</h3>
            <p class="text-gray-600">Get 4K resolution thumbnails that look crisp on any device or platform.</p>
          </div>

          <!-- Feature 5 -->
          <div class="card text-center">
            <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
              <svg class="w-8 h-8 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
              </svg>
            </div>
            <h3 class="text-xl font-semibold text-gray-900 mb-3">Smart Templates</h3>
            <p class="text-gray-600">AI-powered templates that know what works for different content types and audiences.</p>
          </div>

          <!-- Feature 6 -->
          <div class="card text-center">
            <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
              <svg class="w-8 h-8 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
              </svg>
            </div>
            <h3 class="text-xl font-semibold text-gray-900 mb-3">Boost Click Rates</h3>
            <p class="text-gray-600">Scientifically designed thumbnails that increase click-through rates by up to 300%.</p>
          </div>
        </div>
      </div>
    </div>

    <!-- How It Works Section -->
    <div class="py-20 bg-gray-50">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
          <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
            How It Works
          </h2>
          <p class="text-xl text-gray-600">
            Create professional thumbnails in just 3 simple steps
          </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
          <!-- Step 1 -->
          <div class="text-center">
            <div class="w-20 h-20 bg-primary-600 text-white rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-4">1</div>
            <h3 class="text-xl font-semibold text-gray-900 mb-3">Choose Your Style</h3>
            <p class="text-gray-600">Select from our library of proven templates or describe what you want in your own words.</p>
          </div>

          <!-- Step 2 -->
          <div class="text-center">
            <div class="w-20 h-20 bg-primary-600 text-white rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-4">2</div>
            <h3 class="text-xl font-semibold text-gray-900 mb-3">AI Generates</h3>
            <p class="text-gray-600">Our AI creates multiple high-quality thumbnail variations based on your requirements.</p>
          </div>

          <!-- Step 3 -->
          <div class="text-center">
            <div class="w-20 h-20 bg-primary-600 text-white rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-4">3</div>
            <h3 class="text-xl font-semibold text-gray-900 mb-3">Download & Use</h3>
            <p class="text-gray-600">Pick your favorite, make any final tweaks, and download in the perfect size for your platform.</p>
          </div>
        </div>
      </div>
    </div>

    <!-- CTA Section -->
    <div class="bg-primary-600 text-white py-20">
      <div class="max-w-4xl mx-auto text-center px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl md:text-4xl font-bold mb-6">
          Ready to Create Amazing Thumbnails?
        </h2>
          <p class="text-xl mb-8 text-primary-100">
          Join thousands of creators who use thumbnail maker to boost their click rates.
        </p>
        <router-link to="/register" class="inline-flex items-center px-8 py-3 border border-transparent text-lg font-medium rounded-md text-primary-700 bg-white hover:bg-gray-50 transition-colors">
          Start Free Trial
        </router-link>
        <p class="mt-4 text-primary-200">No credit card required • 5 free thumbnails</p>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'Home'
}
</script>