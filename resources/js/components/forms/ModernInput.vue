<template>
  <div class="group">
    <label 
      v-if="label" 
      :for="inputId" 
      class="block text-sm font-semibold text-gray-700 mb-2 transition-colors group-focus-within:text-primary-600"
    >
      <svg v-if="icon" :class="iconClasses" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="iconPath"/>
      </svg>
      {{ label }}
      <span v-if="required" class="text-red-500 ml-1">*</span>
    </label>
    
    <div class="relative">
      <!-- Input Field -->
      <input
        :id="inputId"
        :name="name"
        :type="computedType"
        :required="required"
        :disabled="disabled"
        :autocomplete="autocomplete"
        :placeholder="placeholder"
        :value="modelValue"
        @input="$emit('update:modelValue', $event.target.value)"
        :class="inputClasses"
      />
      
      <!-- Leading Icon -->
      <div v-if="icon" class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
        <svg :class="leadingIconClasses" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="iconPath"/>
        </svg>
      </div>
      
      <!-- Password Toggle -->
      <button
        v-if="type === 'password'"
        type="button"
        @click="togglePasswordVisibility"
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
      
      <!-- Trailing Icon -->
      <div v-if="trailingIcon && type !== 'password'" class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
        <svg :class="trailingIconClasses" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="trailingIconPath"/>
        </svg>
      </div>
    </div>
    
    <!-- Helper Text -->
    <div v-if="helpText && !error" class="mt-2 flex items-center space-x-1 text-xs">
      <svg class="w-3 h-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
      </svg>
      <span class="text-gray-500">{{ helpText }}</span>
    </div>
    
    <!-- Error Message -->
    <p v-if="error" class="mt-2 text-sm text-red-600 flex items-center">
      <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
      </svg>
      {{ error }}
    </p>
  </div>
</template>

<script>
import { computed, ref } from 'vue'

export default {
  name: 'ModernInput',
  
  props: {
    modelValue: {
      type: [String, Number],
      default: ''
    },
    name: {
      type: String,
      required: true
    },
    type: {
      type: String,
      default: 'text'
    },
    label: {
      type: String,
      default: ''
    },
    placeholder: {
      type: String,
      default: ''
    },
    required: {
      type: Boolean,
      default: false
    },
    disabled: {
      type: Boolean,
      default: false
    },
    autocomplete: {
      type: String,
      default: ''
    },
    error: {
      type: String,
      default: ''
    },
    helpText: {
      type: String,
      default: ''
    },
    icon: {
      type: String,
      default: ''
    },
    iconPath: {
      type: String,
      default: ''
    },
    trailingIcon: {
      type: String,
      default: ''
    },
    trailingIconPath: {
      type: String,
      default: ''
    },
    size: {
      type: String,
      default: 'md',
      validator: value => ['sm', 'md', 'lg'].includes(value)
    }
  },
  
  emits: ['update:modelValue'],
  
  setup(props) {
    const showPassword = ref(false)
    
    const inputId = computed(() => `input-${props.name}-${Math.random().toString(36).substr(2, 9)}`)
    
    const computedType = computed(() => {
      if (props.type === 'password') {
        return showPassword.value ? 'text' : 'password'
      }
      return props.type
    })
    
    const togglePasswordVisibility = () => {
      showPassword.value = !showPassword.value
    }
    
    const sizeClasses = computed(() => {
      const sizes = {
        sm: 'px-3 py-2 text-sm',
        md: 'px-4 py-3 text-base',
        lg: 'px-6 py-4 text-lg'
      }
      return sizes[props.size] || sizes.md
    })
    
    const paddingClasses = computed(() => {
      let classes = ''
      if (props.icon) classes += props.size === 'sm' ? ' pl-10' : props.size === 'lg' ? ' pl-14' : ' pl-12'
      if (props.trailingIcon || props.type === 'password') classes += props.size === 'sm' ? ' pr-10' : props.size === 'lg' ? ' pr-14' : ' pr-12'
      return classes
    })
    
    const inputClasses = computed(() => [
      'w-full border-2 rounded-xl shadow-sm transition-all duration-300 focus:outline-none focus:ring-4 bg-gray-50/50 focus:bg-white',
      sizeClasses.value,
      paddingClasses.value,
      props.error 
        ? 'border-red-300 focus:border-red-400 focus:ring-red-100' 
        : 'border-gray-200 focus:border-primary-400 focus:ring-primary-100 hover:border-gray-300',
      props.disabled ? 'opacity-50 cursor-not-allowed' : ''
    ].join(' '))
    
    const iconClasses = computed(() => [
      'inline mr-2',
      props.size === 'sm' ? 'w-3 h-3' : props.size === 'lg' ? 'w-5 h-5' : 'w-4 h-4'
    ].join(' '))
    
    const leadingIconClasses = computed(() => [
      'text-gray-400 transition-colors group-focus-within:text-primary-500',
      props.size === 'sm' ? 'w-4 h-4' : props.size === 'lg' ? 'w-6 h-6' : 'w-5 h-5'
    ].join(' '))
    
    const trailingIconClasses = computed(() => [
      'text-gray-400',
      props.size === 'sm' ? 'w-4 h-4' : props.size === 'lg' ? 'w-6 h-6' : 'w-5 h-5'
    ].join(' '))
    
    return {
      showPassword,
      inputId,
      computedType,
      togglePasswordVisibility,
      inputClasses,
      iconClasses,
      leadingIconClasses,
      trailingIconClasses
    }
  }
}
</script>