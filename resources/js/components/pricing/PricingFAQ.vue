<template>
  <div class="space-y-4">
    <template v-for="(faq, index) in faqs" :key="index">
      <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <button
          @click="toggleFAQ(index)"
          class="w-full px-6 py-4 text-left flex items-center justify-between hover:bg-gray-50 transition-colors duration-200"
        >
          <h4 class="text-lg font-semibold text-gray-900 pr-4">
            {{ faq.question }}
          </h4>
          <svg
            :class="[
              'w-5 h-5 text-gray-500 transition-transform duration-200 flex-shrink-0',
              openFAQs.includes(index) ? 'transform rotate-180' : ''
            ]"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
          </svg>
        </button>
        
        <transition
          enter-active-class="transition-all duration-300 ease-out"
          enter-from-class="opacity-0 max-h-0"
          enter-to-class="opacity-100 max-h-96"
          leave-active-class="transition-all duration-200 ease-in"
          leave-from-class="opacity-100 max-h-96"
          leave-to-class="opacity-0 max-h-0"
        >
          <div v-if="openFAQs.includes(index)" class="overflow-hidden">
            <div class="px-6 pb-4 text-gray-600 leading-relaxed">
              {{ faq.answer }}
            </div>
          </div>
        </transition>
      </div>
    </template>
  </div>
</template>

<script>
export default {
  name: 'PricingFAQ',
  
  props: {
    faqs: {
      type: Array,
      required: true
    }
  },

  data() {
    return {
      openFAQs: []
    }
  },

  methods: {
    toggleFAQ(index) {
      if (this.openFAQs.includes(index)) {
        this.openFAQs = this.openFAQs.filter(i => i !== index)
      } else {
        this.openFAQs.push(index)
      }
    }
  }
}
</script>