<template>
  <div class="container mx-auto px-6 py-8">
    <div class="max-w-4xl mx-auto">
      <!-- Header -->
      <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">
          Generate AI Thumbnails
        </h1>
        <p class="text-gray-600">
          Create stunning thumbnails for your content using AI
        </p>
      </div>

      <!-- Generation Form -->
      <div class="bg-white rounded-lg shadow-lg p-6 mb-8">
        <div class="mb-6">
          <label class="block text-sm font-medium text-gray-700 mb-2">
            Describe your thumbnail
          </label>
          <textarea
            v-model="prompt"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
            rows="4"
            placeholder="e.g., A vibrant YouTube thumbnail featuring a surprised person with colorful background, tech theme, bold text space"
          ></textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
              Platform
            </label>
            <select
              v-model="platform"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
            >
              <option value="youtube">YouTube</option>
              <option value="instagram">Instagram</option>
              <option value="twitter">Twitter</option>
              <option value="facebook">Facebook</option>
              <option value="linkedin">LinkedIn</option>
            </select>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
              Style
            </label>
            <select
              v-model="style"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
            >
              <option value="modern">Modern</option>
              <option value="minimalist">Minimalist</option>
              <option value="vibrant">Vibrant</option>
              <option value="professional">Professional</option>
              <option value="playful">Playful</option>
            </select>
          </div>
        </div>

        <div class="flex items-center justify-between">
          <div class="text-sm text-gray-500">
            Cost: {{ generationCost }} credits
          </div>
          <button
            @click="generateThumbnail"
            :disabled="isGenerating || !prompt.trim()"
            class="bg-blue-600 hover:bg-blue-700 disabled:bg-gray-400 text-white font-semibold py-2 px-6 rounded-lg transition-colors"
          >
            <span v-if="isGenerating">Generating...</span>
            <span v-else>Generate Thumbnail</span>
          </button>
        </div>
      </div>

      <!-- Generation Status -->
      <div v-if="currentGeneration" class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-8">
        <div class="flex items-center justify-between">
          <div>
            <h3 class="font-semibold text-blue-900">Generation in Progress</h3>
            <p class="text-blue-700">{{ currentGeneration.status }}</p>
          </div>
          <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-blue-600"></div>
        </div>
      </div>

      <!-- Recent Generations -->
      <div v-if="recentGenerations.length > 0">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">Recent Generations</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
          <div
            v-for="generation in recentGenerations"
            :key="generation.id"
            class="bg-white rounded-lg shadow-md overflow-hidden"
          >
            <div class="aspect-video bg-gray-200 flex items-center justify-center">
              <img
                v-if="generation.image_url"
                :src="generation.image_url"
                :alt="generation.prompt"
                class="w-full h-full object-cover"
              />
              <div v-else class="text-gray-500">
                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd" />
                </svg>
              </div>
            </div>
            <div class="p-4">
              <p class="text-sm text-gray-600 truncate">{{ generation.prompt }}</p>
              <div class="flex justify-between items-center mt-2">
                <span class="text-xs text-gray-500">{{ generation.platform }}</span>
                <span :class="statusClass(generation.status)" class="text-xs px-2 py-1 rounded-full">
                  {{ generation.status }}
                </span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Empty State -->
      <div v-else class="text-center py-12">
        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
        </svg>
        <h3 class="mt-2 text-sm font-medium text-gray-900">No generations yet</h3>
        <p class="mt-1 text-sm text-gray-500">Get started by creating your first AI thumbnail!</p>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'Generate',
  data() {
    return {
      prompt: '',
      platform: 'youtube',
      style: 'modern',
      isGenerating: false,
      currentGeneration: null,
      recentGenerations: []
    };
  },
  computed: {
    generationCost() {
      // Different platforms/styles could have different costs
      return this.style === 'professional' ? 3 : 1;
    }
  },
  methods: {
    async generateThumbnail() {
      if (!this.prompt.trim()) return;

      this.isGenerating = true;
      
      try {
        // Simulate API call - replace with actual API endpoint
        const response = await fetch('/api/generate', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Authorization': `Bearer ${localStorage.getItem('auth_token')}`
          },
          body: JSON.stringify({
            prompt: this.prompt,
            platform: this.platform,
            style: this.style
          })
        });

        if (response.ok) {
          const generation = await response.json();
          this.currentGeneration = generation;
          this.pollGenerationStatus(generation.id);
        } else {
          throw new Error('Generation failed');
        }
      } catch (error) {
        console.error('Generation error:', error);
        alert('Failed to start generation. Please try again.');
      } finally {
        this.isGenerating = false;
      }
    },

    async pollGenerationStatus(generationId) {
      const interval = setInterval(async () => {
        try {
          const response = await fetch(`/api/generations/${generationId}`);
          if (response.ok) {
            const generation = await response.json();
            this.currentGeneration = generation;
            
            if (generation.status === 'completed' || generation.status === 'failed') {
              clearInterval(interval);
              this.currentGeneration = null;
              this.loadRecentGenerations();
            }
          }
        } catch (error) {
          console.error('Status check error:', error);
          clearInterval(interval);
        }
      }, 2000);
    },

    async loadRecentGenerations() {
      try {
        const response = await fetch('/api/generations');
        if (response.ok) {
          this.recentGenerations = await response.json();
        }
      } catch (error) {
        console.error('Failed to load generations:', error);
      }
    },

    statusClass(status) {
      const classes = {
        'pending': 'bg-yellow-100 text-yellow-800',
        'processing': 'bg-blue-100 text-blue-800',
        'completed': 'bg-green-100 text-green-800',
        'failed': 'bg-red-100 text-red-800'
      };
      return classes[status] || 'bg-gray-100 text-gray-800';
    }
  },
  
  mounted() {
    this.loadRecentGenerations();
  }
};
</script>