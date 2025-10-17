<template>
  <div class="container mx-auto px-6 py-8">
    <div class="max-w-4xl mx-auto">
      <!-- Header -->
      <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">My Profile</h1>
        <p class="text-gray-600">Manage your account settings and preferences</p>
      </div>

      <!-- Profile Information -->
      <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <h2 class="text-xl font-semibold text-gray-900 mb-6">Profile Information</h2>
        
        <form @submit.prevent="updateProfile">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Avatar Section -->
            <div class="md:col-span-2 flex items-center space-x-6">
              <div class="w-24 h-24 bg-gray-200 rounded-full flex items-center justify-center">
                <img
                  v-if="profile.avatar"
                  :src="profile.avatar"
                  :alt="profile.name"
                  class="w-24 h-24 rounded-full object-cover"
                />
                <svg v-else class="w-12 h-12 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"/>
                </svg>
              </div>
              <div>
                <h3 class="text-lg font-medium text-gray-900">Profile Picture</h3>
                <p class="text-sm text-gray-600">Upload a new avatar for your profile</p>
                <button
                  type="button"
                  @click="$refs.avatarInput.click()"
                  class="mt-2 bg-white border border-gray-300 rounded-md py-2 px-3 text-sm leading-4 font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
                >
                  Change Avatar
                </button>
                <input
                  ref="avatarInput"
                  type="file"
                  accept="image/*"
                  @change="handleAvatarChange"
                  class="hidden"
                />
              </div>
            </div>

            <!-- Name -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
              <input
                v-model="profile.name"
                type="text"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                required
              />
            </div>

            <!-- Email -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
              <input
                v-model="profile.email"
                type="email"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                required
              />
            </div>

            <!-- Company (optional) -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Company</label>
              <input
                v-model="profile.company"
                type="text"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                placeholder="Optional"
              />
            </div>

            <!-- Website (optional) -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Website</label>
              <input
                v-model="profile.website"
                type="url"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                placeholder="https://example.com"
              />
            </div>
          </div>

          <div class="mt-6">
            <button
              type="submit"
              :disabled="isUpdatingProfile"
              class="bg-blue-600 hover:bg-blue-700 disabled:bg-gray-400 text-white font-semibold py-2 px-6 rounded-lg transition-colors"
            >
              <span v-if="isUpdatingProfile">Updating...</span>
              <span v-else>Update Profile</span>
            </button>
          </div>
        </form>
      </div>

      <!-- Account Statistics -->
      <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <h2 class="text-xl font-semibold text-gray-900 mb-6">Account Statistics</h2>
        
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
          <div class="text-center">
            <div class="text-2xl font-bold text-blue-600">{{ stats.totalGenerations }}</div>
            <div class="text-sm text-gray-600">Total Generated</div>
          </div>
          <div class="text-center">
            <div class="text-2xl font-bold text-green-600">{{ stats.creditsUsed }}</div>
            <div class="text-sm text-gray-600">Credits Used</div>
          </div>
          <div class="text-center">
            <div class="text-2xl font-bold text-purple-600">{{ stats.favorites }}</div>
            <div class="text-sm text-gray-600">Favorites</div>
          </div>
          <div class="text-center">
            <div class="text-2xl font-bold text-orange-600">{{ stats.daysActive }}</div>
            <div class="text-sm text-gray-600">Days Active</div>
          </div>
        </div>
      </div>

      <!-- Subscription Information -->
      <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <h2 class="text-xl font-semibold text-gray-900 mb-6">Subscription & Billing</h2>
        
        <div class="border border-gray-200 rounded-lg p-4">
          <div class="flex items-center justify-between mb-4">
            <div>
              <h3 class="font-semibold text-gray-900">{{ subscription.plan_name || 'Free Plan' }}</h3>
              <p class="text-sm text-gray-600">
                {{ subscription.status === 'active' ? 'Active subscription' : 'No active subscription' }}
              </p>
            </div>
            <div class="text-right">
              <div class="text-lg font-semibold text-gray-900">
                {{ subscription.price ? `$${subscription.price}/month` : 'Free' }}
              </div>
              <div v-if="subscription.next_billing_date" class="text-sm text-gray-600">
                Next billing: {{ formatDate(subscription.next_billing_date) }}
              </div>
            </div>
          </div>
          
          <!-- Credits Information -->
          <div class="bg-gray-50 rounded-lg p-3 mb-4">
            <div class="flex items-center justify-between">
              <span class="text-sm text-gray-700">Credits Remaining</span>
              <span class="font-semibold text-gray-900">{{ credits.balance }}</span>
            </div>
            <div class="mt-1 bg-gray-200 rounded-full h-2">
              <div
                class="bg-blue-600 h-2 rounded-full"
                :style="{ width: `${(credits.balance / credits.monthly_limit) * 100}%` }"
              ></div>
            </div>
          </div>

          <div class="flex space-x-3">
            <router-link
              to="/pricing"
              class="bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-lg text-sm font-medium transition-colors"
            >
              {{ subscription.status === 'active' ? 'Change Plan' : 'Upgrade Plan' }}
            </router-link>
            
            <button
              v-if="subscription.status === 'active'"
              @click="cancelSubscription"
              class="bg-gray-100 hover:bg-gray-200 text-gray-700 py-2 px-4 rounded-lg text-sm font-medium transition-colors"
            >
              Cancel Subscription
            </button>
            
            <button
              @click="purchaseCredits"
              class="bg-green-100 hover:bg-green-200 text-green-700 py-2 px-4 rounded-lg text-sm font-medium transition-colors"
            >
              Buy Credits
            </button>
          </div>
        </div>
      </div>

      <!-- Preferences -->
      <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <h2 class="text-xl font-semibold text-gray-900 mb-6">Preferences</h2>
        
        <div class="space-y-4">
          <!-- Default Platform -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Default Platform</label>
            <select
              v-model="preferences.defaultPlatform"
              @change="updatePreferences"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
            >
              <option value="youtube">YouTube</option>
              <option value="instagram">Instagram</option>
              <option value="twitter">Twitter</option>
              <option value="facebook">Facebook</option>
              <option value="linkedin">LinkedIn</option>
            </select>
          </div>

          <!-- Default Style -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Default Style</label>
            <select
              v-model="preferences.defaultStyle"
              @change="updatePreferences"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
            >
              <option value="modern">Modern</option>
              <option value="minimalist">Minimalist</option>
              <option value="vibrant">Vibrant</option>
              <option value="professional">Professional</option>
              <option value="playful">Playful</option>
            </select>
          </div>

          <!-- Email Notifications -->
          <div class="space-y-3">
            <label class="block text-sm font-medium text-gray-700">Email Notifications</label>
            
            <div class="flex items-center">
              <input
                v-model="preferences.notifications.generationComplete"
                @change="updatePreferences"
                type="checkbox"
                class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
              />
              <label class="ml-2 text-sm text-gray-700">Generation completed</label>
            </div>
            
            <div class="flex items-center">
              <input
                v-model="preferences.notifications.weeklyReport"
                @change="updatePreferences"
                type="checkbox"
                class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
              />
              <label class="ml-2 text-sm text-gray-700">Weekly usage report</label>
            </div>
            
            <div class="flex items-center">
              <input
                v-model="preferences.notifications.promotional"
                @change="updatePreferences"
                type="checkbox"
                class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
              />
              <label class="ml-2 text-sm text-gray-700">Promotional emails</label>
            </div>
          </div>
        </div>
      </div>

      <!-- Danger Zone -->
      <div class="bg-white rounded-lg shadow-md border border-red-200 p-6">
        <h2 class="text-xl font-semibold text-red-900 mb-6">Danger Zone</h2>
        
        <div class="space-y-4">
          <div class="flex items-center justify-between py-3 border-b border-red-100">
            <div>
              <h3 class="text-sm font-medium text-red-900">Export Account Data</h3>
              <p class="text-sm text-red-600">Download all your account data and generated content</p>
            </div>
            <button
              @click="exportData"
              class="bg-red-100 hover:bg-red-200 text-red-700 py-2 px-4 rounded-lg text-sm font-medium transition-colors"
            >
              Export Data
            </button>
          </div>
          
          <div class="flex items-center justify-between py-3">
            <div>
              <h3 class="text-sm font-medium text-red-900">Delete Account</h3>
              <p class="text-sm text-red-600">Permanently delete your account and all associated data</p>
            </div>
            <button
              @click="confirmDeleteAccount"
              class="bg-red-600 hover:bg-red-700 text-white py-2 px-4 rounded-lg text-sm font-medium transition-colors"
            >
              Delete Account
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'Profile',
  data() {
    return {
      profile: {
        name: '',
        email: '',
        company: '',
        website: '',
        avatar: null
      },
      stats: {
        totalGenerations: 0,
        creditsUsed: 0,
        favorites: 0,
        daysActive: 0
      },
      subscription: {},
      credits: {
        balance: 0,
        monthly_limit: 100
      },
      preferences: {
        defaultPlatform: 'youtube',
        defaultStyle: 'modern',
        notifications: {
          generationComplete: true,
          weeklyReport: false,
          promotional: false
        }
      },
      isUpdatingProfile: false
    };
  },
  methods: {
    async loadProfileData() {
      try {
        // Load profile info
        const profileResponse = await fetch('/api/user/profile', {
          headers: {
            'Authorization': `Bearer ${localStorage.getItem('auth_token')}`
          }
        });
        
        if (profileResponse.ok) {
          this.profile = await profileResponse.json();
        } else {
          // Demo data
          this.profile = {
            name: 'John Doe',
            email: 'john@example.com',
            company: 'thumbnail maker Inc.',
            website: 'https://thumbnailmaker.com',
            avatar: null
          };
        }

        // Load stats, subscription, etc. (similar pattern)
        this.stats = {
          totalGenerations: 42,
          creditsUsed: 178,
          favorites: 12,
          daysActive: 15
        };

        this.subscription = {
          plan_name: 'Pro Plan',
          status: 'active',
          price: 29.99,
          next_billing_date: new Date(Date.now() + 20 * 24 * 60 * 60 * 1000).toISOString()
        };

        this.credits = {
          balance: 322,
          monthly_limit: 500
        };

      } catch (error) {
        console.error('Failed to load profile data:', error);
      }
    },

    async updateProfile() {
      this.isUpdatingProfile = true;
      
      try {
        const response = await fetch('/api/user/profile', {
          method: 'PUT',
          headers: {
            'Content-Type': 'application/json',
            'Authorization': `Bearer ${localStorage.getItem('auth_token')}`
          },
          body: JSON.stringify(this.profile)
        });
        
        if (response.ok) {
          // Show success message
          console.log('Profile updated successfully');
        }
      } catch (error) {
        console.error('Failed to update profile:', error);
      } finally {
        this.isUpdatingProfile = false;
      }
    },

    async updatePreferences() {
      try {
        await fetch('/api/user/preferences', {
          method: 'PUT',
          headers: {
            'Content-Type': 'application/json',
            'Authorization': `Bearer ${localStorage.getItem('auth_token')}`
          },
          body: JSON.stringify(this.preferences)
        });
      } catch (error) {
        console.error('Failed to update preferences:', error);
      }
    },

    handleAvatarChange(event) {
      const file = event.target.files[0];
      if (file) {
        const reader = new FileReader();
        reader.onload = (e) => {
          this.profile.avatar = e.target.result;
        };
        reader.readAsDataURL(file);
      }
    },

    async cancelSubscription() {
      if (!confirm('Are you sure you want to cancel your subscription? You will lose access to Pro features at the end of your billing period.')) {
        return;
      }
      
      try {
        const response = await fetch('/api/subscription/cancel', {
          method: 'POST',
          headers: {
            'Authorization': `Bearer ${localStorage.getItem('auth_token')}`
          }
        });
        
        if (response.ok) {
          this.subscription.status = 'cancelled';
          alert('Subscription cancelled successfully');
        }
      } catch (error) {
        console.error('Failed to cancel subscription:', error);
        alert('Failed to cancel subscription. Please try again.');
      }
    },

    purchaseCredits() {
      this.$router.push('/pricing?tab=credits');
    },

    async exportData() {
      try {
        const response = await fetch('/api/user/export', {
          headers: {
            'Authorization': `Bearer ${localStorage.getItem('auth_token')}`
          }
        });
        
        if (response.ok) {
          const blob = await response.blob();
          const url = window.URL.createObjectURL(blob);
          const link = document.createElement('a');
          link.href = url;
          link.download = 'thumbnailmaker-export.zip';
          document.body.appendChild(link);
          link.click();
          document.body.removeChild(link);
          window.URL.revokeObjectURL(url);
        }
      } catch (error) {
        console.error('Failed to export data:', error);
        alert('Failed to export data. Please try again.');
      }
    },

    confirmDeleteAccount() {
      const confirmation = prompt('Type "DELETE" to confirm account deletion:');
      if (confirmation === 'DELETE') {
        this.deleteAccount();
      } else {
        alert('Account deletion cancelled.');
      }
    },

    async deleteAccount() {
      try {
        const response = await fetch('/api/user/delete', {
          method: 'DELETE',
          headers: {
            'Authorization': `Bearer ${localStorage.getItem('auth_token')}`
          }
        });
        
        if (response.ok) {
          localStorage.removeItem('auth_token');
          this.$router.push('/');
          alert('Account deleted successfully');
        }
      } catch (error) {
        console.error('Failed to delete account:', error);
        alert('Failed to delete account. Please try again.');
      }
    },

    formatDate(dateString) {
      return new Date(dateString).toLocaleDateString();
    }
  },

  mounted() {
    this.loadProfileData();
  }
};
</script>