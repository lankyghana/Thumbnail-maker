<template>
  <div class="container mx-auto px-6 py-8">
    <div class="max-w-6xl mx-auto">
      <!-- Header -->
      <div class="text-center mb-12">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">Choose Your Plan</h1>
        <p class="text-xl text-gray-600">Start generating stunning thumbnails today</p>
      </div>

      <!-- Pricing Toggle -->
      <div class="flex justify-center mb-12">
        <div class="bg-gray-100 p-1 rounded-lg">
          <button
            @click="billingCycle = 'monthly'"
            :class="billingCycle === 'monthly' ? 'bg-white text-gray-900 shadow' : 'text-gray-600'"
            class="px-4 py-2 rounded-md font-medium transition-all"
          >
            Monthly
          </button>
          <button
            @click="billingCycle = 'yearly'"
            :class="billingCycle === 'yearly' ? 'bg-white text-gray-900 shadow' : 'text-gray-600'"
            class="px-4 py-2 rounded-md font-medium transition-all"
          >
            Yearly
            <span class="ml-1 text-xs bg-green-100 text-green-800 px-2 py-1 rounded-full">Save 20%</span>
          </button>
        </div>
      </div>

      <!-- Pricing Cards -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
        <!-- Free Plan -->
        <div class="bg-white rounded-2xl shadow-lg border-2 border-gray-100 p-8 relative">
          <div class="text-center mb-8">
            <h3 class="text-2xl font-bold text-gray-900 mb-2">Free</h3>
            <p class="text-gray-600 mb-6">Perfect for trying out thumbnail maker</p>
            <div class="mb-6">
              <span class="text-5xl font-bold text-gray-900">$0</span>
              <span class="text-gray-600">/month</span>
            </div>
            <button
              @click="selectPlan('free')"
              :disabled="currentPlan === 'free'"
              class="w-full bg-gray-100 hover:bg-gray-200 disabled:bg-gray-300 text-gray-800 font-semibold py-3 px-6 rounded-lg transition-colors"
            >
              {{ currentPlan === 'free' ? 'Current Plan' : 'Get Started' }}
            </button>
          </div>
          
          <div class="space-y-4">
            <div class="flex items-center">
              <svg class="w-5 h-5 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/>
              </svg>
              <span class="text-gray-700">5 generations per month</span>
            </div>
            <div class="flex items-center">
              <svg class="w-5 h-5 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/>
              </svg>
              <span class="text-gray-700">Basic AI models</span>
            </div>
            <div class="flex items-center">
              <svg class="w-5 h-5 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/>
              </svg>
              <span class="text-gray-700">All platforms</span>
            </div>
            <div class="flex items-center">
              <svg class="w-5 h-5 text-red-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"/>
              </svg>
              <span class="text-gray-400">Watermarked images</span>
            </div>
            <div class="flex items-center">
              <svg class="w-5 h-5 text-red-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"/>
              </svg>
              <span class="text-gray-400">No priority support</span>
            </div>
          </div>
        </div>

        <!-- Basic Plan -->
        <div class="bg-white rounded-2xl shadow-lg border-2 border-blue-200 p-8 relative">
          <div class="text-center mb-8">
            <h3 class="text-2xl font-bold text-gray-900 mb-2">Basic</h3>
            <p class="text-gray-600 mb-6">Great for content creators</p>
            <div class="mb-6">
              <span class="text-5xl font-bold text-gray-900">
                ${{ billingCycle === 'monthly' ? '9.99' : '95.88' }}
              </span>
              <span class="text-gray-600">
                /{{ billingCycle === 'monthly' ? 'month' : 'year' }}
              </span>
              <div v-if="billingCycle === 'yearly'" class="text-sm text-green-600 mt-1">
                Save $23.88/year
              </div>
            </div>
            <button
              @click="selectPlan('basic')"
              :disabled="currentPlan === 'basic'"
              class="w-full bg-blue-600 hover:bg-blue-700 disabled:bg-blue-400 text-white font-semibold py-3 px-6 rounded-lg transition-colors"
            >
              {{ currentPlan === 'basic' ? 'Current Plan' : 'Start Basic' }}
            </button>
          </div>
          
          <div class="space-y-4">
            <div class="flex items-center">
              <svg class="w-5 h-5 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/>
              </svg>
              <span class="text-gray-700">100 generations per month</span>
            </div>
            <div class="flex items-center">
              <svg class="w-5 h-5 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/>
              </svg>
              <span class="text-gray-700">Advanced AI models</span>
            </div>
            <div class="flex items-center">
              <svg class="w-5 h-5 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/>
              </svg>
              <span class="text-gray-700">All platforms</span>
            </div>
            <div class="flex items-center">
              <svg class="w-5 h-5 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/>
              </svg>
              <span class="text-gray-700">HD downloads</span>
            </div>
            <div class="flex items-center">
              <svg class="w-5 h-5 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/>
              </svg>
              <span class="text-gray-700">Email support</span>
            </div>
          </div>
        </div>

        <!-- Pro Plan -->
        <div class="bg-white rounded-2xl shadow-lg border-2 border-purple-200 p-8 relative">
          <div class="absolute -top-4 left-1/2 transform -translate-x-1/2">
            <span class="bg-purple-600 text-white px-4 py-1 rounded-full text-sm font-medium">
              Most Popular
            </span>
          </div>
          
          <div class="text-center mb-8">
            <h3 class="text-2xl font-bold text-gray-900 mb-2">Pro</h3>
            <p class="text-gray-600 mb-6">For professional creators</p>
            <div class="mb-6">
              <span class="text-5xl font-bold text-gray-900">
                ${{ billingCycle === 'monthly' ? '29.99' : '287.88' }}
              </span>
              <span class="text-gray-600">
                /{{ billingCycle === 'monthly' ? 'month' : 'year' }}
              </span>
              <div v-if="billingCycle === 'yearly'" class="text-sm text-green-600 mt-1">
                Save $71.88/year
              </div>
            </div>
            <button
              @click="selectPlan('pro')"
              :disabled="currentPlan === 'pro'"
              class="w-full bg-purple-600 hover:bg-purple-700 disabled:bg-purple-400 text-white font-semibold py-3 px-6 rounded-lg transition-colors"
            >
              {{ currentPlan === 'pro' ? 'Current Plan' : 'Start Pro' }}
            </button>
          </div>
          
          <div class="space-y-4">
            <div class="flex items-center">
              <svg class="w-5 h-5 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/>
              </svg>
              <span class="text-gray-700">500 generations per month</span>
            </div>
            <div class="flex items-center">
              <svg class="w-5 h-5 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/>
              </svg>
              <span class="text-gray-700">Premium AI models</span>
            </div>
            <div class="flex items-center">
              <svg class="w-5 h-5 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/>
              </svg>
              <span class="text-gray-700">All platforms + custom sizes</span>
            </div>
            <div class="flex items-center">
              <svg class="w-5 h-5 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/>
              </svg>
              <span class="text-gray-700">4K downloads</span>
            </div>
            <div class="flex items-center">
              <svg class="w-5 h-5 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/>
              </svg>
              <span class="text-gray-700">Priority support</span>
            </div>
            <div class="flex items-center">
              <svg class="w-5 h-5 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/>
              </svg>
              <span class="text-gray-700">API access</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Credit Packs -->
      <div class="bg-gray-50 rounded-2xl p-8 mb-12">
        <h2 class="text-2xl font-bold text-gray-900 text-center mb-8">Need More Credits?</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
          <div class="bg-white rounded-lg p-6 text-center">
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Starter Pack</h3>
            <div class="text-3xl font-bold text-gray-900 mb-4">$4.99</div>
            <div class="text-gray-600 mb-4">25 additional credits</div>
            <button
              @click="purchaseCredits(25, 4.99)"
              class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition-colors"
            >
              Buy Credits
            </button>
          </div>
          
          <div class="bg-white rounded-lg p-6 text-center border-2 border-green-200">
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Value Pack</h3>
            <div class="text-3xl font-bold text-gray-900 mb-2">$9.99</div>
            <div class="text-sm text-green-600 mb-2">Best Value</div>
            <div class="text-gray-600 mb-4">60 additional credits</div>
            <button
              @click="purchaseCredits(60, 9.99)"
              class="w-full bg-green-600 hover:bg-green-700 text-white font-medium py-2 px-4 rounded-lg transition-colors"
            >
              Buy Credits
            </button>
          </div>
          
          <div class="bg-white rounded-lg p-6 text-center">
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Power Pack</h3>
            <div class="text-3xl font-bold text-gray-900 mb-4">$19.99</div>
            <div class="text-gray-600 mb-4">150 additional credits</div>
            <button
              @click="purchaseCredits(150, 19.99)"
              class="w-full bg-purple-600 hover:bg-purple-700 text-white font-medium py-2 px-4 rounded-lg transition-colors"
            >
              Buy Credits
            </button>
          </div>
        </div>
      </div>

      <!-- FAQ -->
      <div class="max-w-3xl mx-auto">
        <h2 class="text-2xl font-bold text-gray-900 text-center mb-8">Frequently Asked Questions</h2>
        <div class="space-y-6">
          <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="font-semibold text-gray-900 mb-2">What happens when I run out of credits?</h3>
            <p class="text-gray-600">You can purchase additional credit packs or upgrade your plan at any time. Unused credits roll over to the next month on paid plans.</p>
          </div>
          
          <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="font-semibold text-gray-900 mb-2">Can I cancel my subscription anytime?</h3>
            <p class="text-gray-600">Yes, you can cancel your subscription at any time. You'll continue to have access to paid features until the end of your billing period.</p>
          </div>
          
          <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="font-semibold text-gray-900 mb-2">Do you offer refunds?</h3>
            <p class="text-gray-600">We offer a 7-day money-back guarantee on all paid plans. Credit packs are non-refundable once purchased.</p>
          </div>
          
          <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="font-semibold text-gray-900 mb-2">What payment methods do you accept?</h3>
            <p class="text-gray-600">We accept all major credit cards (Visa, MasterCard, American Express) and PayPal. All payments are processed securely through Stripe.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'Pricing',
  data() {
    return {
      billingCycle: 'monthly',
      currentPlan: null,
      isProcessingPayment: false
    };
  },
  methods: {
    async loadCurrentPlan() {
      try {
        const response = await fetch('/api/user/subscription', {
          headers: {
            'Authorization': `Bearer ${localStorage.getItem('auth_token')}`
          }
        });
        
        if (response.ok) {
          const subscription = await response.json();
          this.currentPlan = subscription.plan_name?.toLowerCase() || 'free';
        } else {
          this.currentPlan = 'free';
        }
      } catch (error) {
        console.error('Failed to load current plan:', error);
        this.currentPlan = 'free';
      }
    },

    async selectPlan(planType) {
      if (planType === 'free') {
        if (this.currentPlan !== 'free') {
          // Handle downgrade to free
          if (confirm('Are you sure you want to downgrade to the free plan? You will lose access to premium features.')) {
            await this.cancelSubscription();
          }
        }
        return;
      }

      this.isProcessingPayment = true;
      
      try {
        // Create checkout session
        const response = await fetch('/api/subscription/checkout', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Authorization': `Bearer ${localStorage.getItem('auth_token')}`
          },
          body: JSON.stringify({
            plan: planType,
            billing_cycle: this.billingCycle
          })
        });
        
        if (response.ok) {
          const { checkout_url } = await response.json();
          window.location.href = checkout_url;
        } else {
          throw new Error('Failed to create checkout session');
        }
      } catch (error) {
        console.error('Payment failed:', error);
        alert('Failed to process payment. Please try again.');
      } finally {
        this.isProcessingPayment = false;
      }
    },

    async purchaseCredits(credits, price) {
      this.isProcessingPayment = true;
      
      try {
        const response = await fetch('/api/credits/purchase', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Authorization': `Bearer ${localStorage.getItem('auth_token')}`
          },
          body: JSON.stringify({
            credits: credits,
            amount: price
          })
        });
        
        if (response.ok) {
          const { checkout_url } = await response.json();
          window.location.href = checkout_url;
        } else {
          throw new Error('Failed to create checkout session');
        }
      } catch (error) {
        console.error('Credit purchase failed:', error);
        alert('Failed to purchase credits. Please try again.');
      } finally {
        this.isProcessingPayment = false;
      }
    },

    async cancelSubscription() {
      try {
        const response = await fetch('/api/subscription/cancel', {
          method: 'POST',
          headers: {
            'Authorization': `Bearer ${localStorage.getItem('auth_token')}`
          }
        });
        
        if (response.ok) {
          this.currentPlan = 'free';
          alert('Subscription cancelled successfully');
        }
      } catch (error) {
        console.error('Failed to cancel subscription:', error);
        alert('Failed to cancel subscription');
      }
    }
  },

  mounted() {
    this.loadCurrentPlan();
    
    // Handle query parameters for direct navigation
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('tab') === 'credits') {
      // Scroll to credits section
      setTimeout(() => {
        document.querySelector('.bg-gray-50')?.scrollIntoView({ behavior: 'smooth' });
      }, 100);
    }
  }
};
</script>