<template>
  <div class="py-16 bg-gradient-to-br from-gray-50 to-gray-100">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
      <!-- Header Section -->
      <div class="text-center mb-16">
        <h2 class="text-3xl md:text-4xl font-bold font-heading text-gray-900 mb-4">
          Simple & Transparent Pricing
        </h2>
        <p class="text-lg text-gray-600 max-w-2xl mx-auto mb-8">
          Choose a plan that fits your needs — no hidden fees, just powerful tools to create professional thumbnails with ease.
        </p>
        
        <!-- Billing Toggle -->
        <div class="inline-flex items-center bg-white rounded-xl p-1 shadow-sm border border-gray-200">
          <button
            @click="billingPeriod = 'monthly'"
            :class="[
              'px-6 py-2 rounded-lg text-sm font-medium transition-all duration-200',
              billingPeriod === 'monthly'
                ? 'bg-primary-600 text-white shadow-sm'
                : 'text-gray-600 hover:text-primary-600'
            ]"
          >
            Monthly
          </button>
          <button
            @click="billingPeriod = 'yearly'"
            :class="[
              'px-6 py-2 rounded-lg text-sm font-medium transition-all duration-200 relative',
              billingPeriod === 'yearly'
                ? 'bg-primary-600 text-white shadow-sm'
                : 'text-gray-600 hover:text-primary-600'
            ]"
          >
            Yearly
            <span class="absolute -top-2 -right-2 bg-success-500 text-white text-xs px-2 py-0.5 rounded-full">
              Save 20%
            </span>
          </button>
        </div>
      </div>

      <!-- Pricing Cards -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 lg:gap-6 max-w-7xl mx-auto">
        <template v-for="(plan, index) in pricingPlans" :key="plan.id">
          <div
            :class="[
              'relative bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1',
              plan.featured ? 'ring-2 ring-primary-500 ring-opacity-50' : '',
              'animate-fade-in-up'
            ]"
            :style="{ animationDelay: `${index * 100}ms` }"
          >
            <!-- Popular Badge -->
            <div v-if="plan.featured" class="absolute -top-4 left-1/2 transform -translate-x-1/2">
              <span class="bg-gradient-to-r from-primary-600 to-primary-700 text-white px-4 py-2 rounded-full text-sm font-semibold shadow-lg">
                Most Popular
              </span>
            </div>

            <div class="p-8">
              <!-- Plan Header -->
              <div class="text-center mb-8">
                <h3 class="text-xl font-bold text-gray-900 mb-2">{{ plan.name }}</h3>
                <p class="text-gray-600 mb-6">{{ plan.description }}</p>
                
                <!-- Price -->
                <div class="mb-6">
                  <div class="flex items-baseline justify-center">
                    <span class="text-4xl font-bold text-gray-900">
                      ${{ getCurrentPrice(plan) }}
                    </span>
                    <span class="text-lg text-gray-500 ml-1">
                      /{{ billingPeriod === 'monthly' ? 'month' : 'year' }}
                    </span>
                  </div>
                  
                  <!-- Original Price (if yearly with discount) -->
                  <div v-if="billingPeriod === 'yearly' && plan.yearlyDiscount" class="mt-2">
                    <span class="text-sm text-gray-500 line-through">
                      ${{ (plan.monthlyPrice * 12).toFixed(2) }}/year
                    </span>
                    <span class="text-sm text-success-600 font-medium ml-2">
                      Save {{ plan.yearlyDiscount }}%
                    </span>
                  </div>
                </div>

                <!-- CTA Button -->
                <button
                  @click="selectPlan(plan)"
                  :disabled="loading"
                  :class="[
                    'w-full py-3 px-6 rounded-xl font-semibold text-sm text-white transition-all duration-200 shadow-sm hover:shadow-md',
                    plan.featured
                      ? 'bg-gradient-to-r from-primary-600 to-primary-700 hover:from-primary-700 hover:to-primary-800'
                      : 'bg-gray-900 hover:bg-gray-800',
                    loading ? 'opacity-50 cursor-not-allowed' : ''
                  ]"
                >
                  <span v-if="loading && selectedPlan?.id === plan.id" class="flex items-center justify-center">
                    <svg class="animate-spin -ml-1 mr-3 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                      <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                      <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Processing...
                  </span>
                  <span v-else>
                    {{ plan.buttonText || 'Subscribe' }}
                  </span>
                </button>
              </div>

              <!-- Features List -->
              <div class="space-y-4">
                <template v-for="feature in plan.features" :key="feature.id">
                  <div class="flex items-start">
                    <!-- Feature Icon -->
                    <div :class="[
                      'flex-shrink-0 w-5 h-5 rounded-full flex items-center justify-center mt-0.5',
                      feature.included ? 'bg-success-100 text-success-600' : 'bg-gray-100 text-gray-400'
                    ]">
                      <svg v-if="feature.included" class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
                      </svg>
                      <svg v-else class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M19 13H5v-2h14v2z"/>
                      </svg>
                    </div>
                    
                    <!-- Feature Text -->
                    <div class="ml-3 flex-1">
                      <p :class="[
                        'text-sm',
                        feature.included ? 'text-gray-700' : 'text-gray-400'
                      ]">
                        {{ feature.name }}
                      </p>
                      <p v-if="feature.description" class="text-xs text-gray-500 mt-1">
                        {{ feature.description }}
                      </p>
                    </div>
                  </div>
                </template>
              </div>

              <!-- Additional Info -->
              <div v-if="plan.additionalInfo" class="mt-6 pt-6 border-t border-gray-100">
                <p class="text-xs text-gray-500 text-center">
                  {{ plan.additionalInfo }}
                </p>
              </div>
            </div>
          </div>
        </template>
      </div>

      <!-- Contact Section -->
      <div class="mt-16 text-center">
        <div class="bg-white rounded-2xl shadow-lg p-8 max-w-2xl mx-auto">
          <h3 class="text-xl font-bold text-gray-900 mb-4">
            Need a Custom Plan?
          </h3>
          <p class="text-gray-600 mb-6">
            Have questions or need a custom plan for your team or organization? We'd love to help you find the perfect solution.
          </p>
          <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <router-link
              to="/contact"
              class="px-6 py-3 bg-primary-600 text-white rounded-xl hover:bg-primary-700 transition-colors duration-200 font-medium"
            >
              Contact Sales
            </router-link>
            <a
              href="mailto:support@thumbnailmaker.com"
              class="px-6 py-3 border border-gray-300 text-gray-700 rounded-xl hover:border-gray-400 hover:bg-gray-50 transition-colors duration-200 font-medium"
            >
              Email Support
            </a>
          </div>
        </div>
      </div>

      <!-- FAQ Section -->
      <div class="mt-16">
        <h3 class="text-2xl font-bold text-center text-gray-900 mb-8">
          Frequently Asked Questions
        </h3>
        <div class="max-w-3xl mx-auto">
          <PricingFAQ :faqs="faqs" />
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import PricingFAQ from './PricingFAQ.vue'

export default {
  name: 'PricingSection',
  
  components: {
    PricingFAQ
  },

  emits: ['select-plan'],

  data() {
    return {
      billingPeriod: 'monthly',
      loading: false,
      selectedPlan: null,
      pricingPlans: [
        {
          id: 'starter',
          name: 'Starter',
          description: 'Ideal for beginners',
          monthlyPrice: 19,
          yearlyPrice: 152, // 20% discount
          yearlyDiscount: 20,
          buttonText: 'Get Started',
          featured: false,
          features: [
            { id: 1, name: '500 AI credits for thumb generation', included: true },
            { id: 2, name: 'Available for 7 days', included: true },
            { id: 3, name: 'No daily limit', included: true },
            { id: 4, name: 'Priority processing queue', included: true },
            { id: 5, name: 'Watermark', included: true, description: 'Small watermark on generated images' },
            { id: 6, name: 'Commercial license', included: false },
            { id: 7, name: 'API access', included: false },
            { id: 8, name: 'Advanced editing tools', included: false }
          ],
          additionalInfo: 'Perfect for trying out our AI thumbnail generation'
        },
        {
          id: 'pro',
          name: 'Pro Plan',
          description: 'Perfect for creators and freelancers',
          monthlyPrice: 29,
          yearlyPrice: 278, // 20% discount
          yearlyDiscount: 20,
          buttonText: 'Go Pro',
          featured: true,
          features: [
            { id: 1, name: '1000 AI credits for thumb generation', included: true },
            { id: 2, name: 'Available for 14 days', included: true },
            { id: 3, name: 'No daily limit', included: true },
            { id: 4, name: 'Priority processing queue', included: true },
            { id: 5, name: 'No watermark', included: true },
            { id: 6, name: 'Commercial license', included: true },
            { id: 7, name: 'Basic API access', included: true, description: '1000 API calls/month' },
            { id: 8, name: 'Advanced editing tools', included: false }
          ],
          additionalInfo: 'Most popular choice for content creators'
        },
        {
          id: 'enterprise',
          name: 'Enterprise',
          description: 'For teams and agencies',
          monthlyPrice: 99,
          yearlyPrice: 950, // 20% discount
          yearlyDiscount: 20,
          buttonText: 'Contact Sales',
          featured: false,
          features: [
            { id: 1, name: 'Unlimited AI credits', included: true },
            { id: 2, name: 'No expiration', included: true },
            { id: 3, name: 'No daily limit', included: true },
            { id: 4, name: 'Highest priority processing', included: true },
            { id: 5, name: 'No watermark', included: true },
            { id: 6, name: 'Commercial license', included: true },
            { id: 7, name: 'Full API access', included: true, description: 'Unlimited API calls' },
            { id: 8, name: 'Advanced editing tools', included: true },
            { id: 9, name: 'Team management', included: true },
            { id: 10, name: 'Priority support', included: true }
          ],
          additionalInfo: 'Best for teams and high-volume usage'
        }
      ],
      faqs: [
        {
          question: 'What happens when I run out of credits?',
          answer: 'When you run out of credits, you can either wait for your next billing cycle to renew, or purchase additional credits. We also offer credit top-ups for existing subscribers.'
        },
        {
          question: 'Can I change my plan anytime?',
          answer: 'Yes, you can upgrade or downgrade your plan at any time. Changes will be prorated and reflected in your next billing cycle.'
        },
        {
          question: 'Do you offer refunds?',
          answer: 'We offer a 7-day money-back guarantee for all paid plans. If you\'re not satisfied, contact our support team for a full refund.'
        },
        {
          question: 'What formats do you support for thumbnails?',
          answer: 'We support JPG, PNG, and WebP formats. You can choose the format and quality settings when generating your thumbnails.'
        },
        {
          question: 'Is there an API available?',
          answer: 'Yes, we offer API access starting with the Pro plan. The API allows you to integrate our thumbnail generation into your own applications and workflows.'
        }
      ]
    }
  },

  computed: {
    getCurrentPrice(plan) {
      return (plan) => {
        if (this.billingPeriod === 'yearly') {
          return plan.yearlyPrice.toFixed(2)
        }
        return plan.monthlyPrice.toFixed(2)
      }
    }
  },

  methods: {
    async selectPlan(plan) {
      if (this.loading) return
      
      this.loading = true
      this.selectedPlan = plan
      
      try {
        // Emit the plan selection event
        this.$emit('select-plan', {
          plan,
          billingPeriod: this.billingPeriod,
          price: this.getCurrentPrice(plan)
        })
        
        // Simulate API call delay
        await new Promise(resolve => setTimeout(resolve, 1000))
        
        // Navigate to checkout or handle subscription
        if (plan.id === 'enterprise') {
          // Redirect to contact page for enterprise
          this.$router.push('/contact?plan=enterprise')
        } else {
          // Navigate to checkout
          this.$router.push(`/checkout?plan=${plan.id}&billing=${this.billingPeriod}`)
        }
        
      } catch (error) {
        console.error('Error selecting plan:', error)
        // Handle error (show notification, etc.)
      } finally {
        this.loading = false
        this.selectedPlan = null
      }
    }
  }
}
</script>