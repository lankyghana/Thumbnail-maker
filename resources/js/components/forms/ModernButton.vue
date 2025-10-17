<template>
  <component 
    :is="tag"
    :to="to"
    :href="href"
    :target="target"
    :type="type"
    :disabled="disabled"
    :class="buttonClasses"
    @click="handleClick"
  >
    <!-- Loading Spinner -->
    <svg v-if="loading" class="animate-spin -ml-1 mr-3 h-5 w-5 text-current" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
      <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
      <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
    </svg>
    
    <!-- Leading Icon -->
    <svg v-else-if="leadingIcon" :class="iconClasses" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="leadingIconPath"/>
    </svg>
    
    <!-- Button Text -->
    <span>{{ loading ? loadingText : text }}</span>
    
    <!-- Trailing Icon -->
    <svg v-if="trailingIcon && !loading" :class="iconClasses" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="trailingIconPath"/>
    </svg>
  </component>
</template>

<script>
import { computed } from 'vue'

export default {
  name: 'ModernButton',
  
  props: {
    // Content props
    text: {
      type: String,
      required: true
    },
    loadingText: {
      type: String,
      default: 'Loading...'
    },
    
    // State props
    loading: {
      type: Boolean,
      default: false
    },
    disabled: {
      type: Boolean,
      default: false
    },
    
    // Styling props
    variant: {
      type: String,
      default: 'primary',
      validator: value => ['primary', 'secondary', 'outline', 'ghost', 'danger', 'success', 'warning'].includes(value)
    },
    size: {
      type: String,
      default: 'md',
      validator: value => ['xs', 'sm', 'md', 'lg', 'xl'].includes(value)
    },
    rounded: {
      type: String,
      default: 'xl',
      validator: value => ['none', 'sm', 'md', 'lg', 'xl', 'full'].includes(value)
    },
    shadow: {
      type: Boolean,
      default: true
    },
    
    // Icon props
    leadingIcon: {
      type: Boolean,
      default: false
    },
    leadingIconPath: {
      type: String,
      default: ''
    },
    trailingIcon: {
      type: Boolean,
      default: false
    },
    trailingIconPath: {
      type: String,
      default: ''
    },
    
    // Link/Router props
    to: {
      type: [String, Object],
      default: null
    },
    href: {
      type: String,
      default: null
    },
    target: {
      type: String,
      default: null
    },
    
    // Button props
    type: {
      type: String,
      default: 'button'
    },
    
    // Layout props
    fullWidth: {
      type: Boolean,
      default: false
    }
  },
  
  emits: ['click'],
  
  setup(props, { emit }) {
    const tag = computed(() => {
      if (props.to) return 'router-link'
      if (props.href) return 'a'
      return 'button'
    })
    
    const isDisabled = computed(() => props.disabled || props.loading)
    
    const sizeClasses = computed(() => {
      const sizes = {
        xs: 'px-3 py-1.5 text-xs font-medium',
        sm: 'px-4 py-2 text-sm font-medium',
        md: 'px-6 py-3 text-base font-semibold',
        lg: 'px-8 py-4 text-lg font-semibold',
        xl: 'px-10 py-5 text-xl font-bold'
      }
      return sizes[props.size] || sizes.md
    })
    
    const roundedClasses = computed(() => {
      const rounded = {
        none: 'rounded-none',
        sm: 'rounded-sm',
        md: 'rounded-md',
        lg: 'rounded-lg',
        xl: 'rounded-xl',
        full: 'rounded-full'
      }
      return rounded[props.rounded] || rounded.xl
    })
    
    const variantClasses = computed(() => {
      if (isDisabled.value) {
        return 'bg-gray-400 text-white cursor-not-allowed'
      }
      
      const variants = {
        primary: 'bg-gradient-to-r from-primary-600 to-primary-500 hover:from-primary-700 hover:to-primary-600 text-white shadow-lg hover:shadow-xl focus:ring-4 focus:ring-primary-200',
        secondary: 'bg-gradient-to-r from-secondary-600 to-secondary-500 hover:from-secondary-700 hover:to-secondary-600 text-white shadow-lg hover:shadow-xl focus:ring-4 focus:ring-secondary-200',
        outline: 'border-2 border-primary-300 text-primary-600 bg-white hover:bg-primary-50 hover:border-primary-400 focus:ring-4 focus:ring-primary-100',
        ghost: 'text-primary-600 bg-transparent hover:bg-primary-50 focus:ring-4 focus:ring-primary-100',
        danger: 'bg-gradient-to-r from-red-600 to-red-500 hover:from-red-700 hover:to-red-600 text-white shadow-lg hover:shadow-xl focus:ring-4 focus:ring-red-200',
        success: 'bg-gradient-to-r from-green-600 to-green-500 hover:from-green-700 hover:to-green-600 text-white shadow-lg hover:shadow-xl focus:ring-4 focus:ring-green-200',
        warning: 'bg-gradient-to-r from-yellow-600 to-yellow-500 hover:from-yellow-700 hover:to-yellow-600 text-white shadow-lg hover:shadow-xl focus:ring-4 focus:ring-yellow-200'
      }
      
      return variants[props.variant] || variants.primary
    })
    
    const shadowClasses = computed(() => {
      if (!props.shadow || isDisabled.value) return ''
      return 'shadow-lg hover:shadow-xl'
    })
    
    const buttonClasses = computed(() => [
      // Base classes
      'inline-flex items-center justify-center font-medium transition-all duration-300 transform focus:outline-none',
      
      // Size classes
      sizeClasses.value,
      
      // Rounded classes
      roundedClasses.value,
      
      // Variant classes
      variantClasses.value,
      
      // Shadow classes
      shadowClasses.value,
      
      // Width classes
      props.fullWidth ? 'w-full' : '',
      
      // Hover transform (only if not disabled)
      !isDisabled.value ? 'hover:-translate-y-0.5 active:translate-y-0' : '',
      
      // Disabled cursor
      isDisabled.value ? 'cursor-not-allowed' : 'cursor-pointer'
    ].filter(Boolean).join(' '))
    
    const iconClasses = computed(() => {
      const iconSizes = {
        xs: 'w-3 h-3',
        sm: 'w-4 h-4',
        md: 'w-5 h-5',
        lg: 'w-6 h-6',
        xl: 'w-7 h-7'
      }
      
      const baseClasses = iconSizes[props.size] || iconSizes.md
      
      if (props.leadingIcon && props.trailingIcon) {
        return `${baseClasses} mx-2`
      } else if (props.leadingIcon) {
        return `${baseClasses} mr-2`
      } else if (props.trailingIcon) {
        return `${baseClasses} ml-2`
      }
      
      return baseClasses
    })
    
    const handleClick = (event) => {
      if (!isDisabled.value) {
        emit('click', event)
      }
    }
    
    return {
      tag,
      isDisabled,
      buttonClasses,
      iconClasses,
      handleClick
    }
  }
}
</script>