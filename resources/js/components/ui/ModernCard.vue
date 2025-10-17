<template>
  <div :class="cardClasses">
    <!-- Header -->
    <div v-if="$slots.header || title || subtitle" :class="headerClasses">
      <slot name="header">
        <div v-if="title || subtitle">
          <h3 v-if="title" :class="titleClasses">{{ title }}</h3>
          <p v-if="subtitle" :class="subtitleClasses">{{ subtitle }}</p>
        </div>
      </slot>
    </div>
    
    <!-- Body -->
    <div :class="bodyClasses">
      <slot></slot>
    </div>
    
    <!-- Footer -->
    <div v-if="$slots.footer" :class="footerClasses">
      <slot name="footer"></slot>
    </div>
    
    <!-- Decorative Elements -->
    <div v-if="decorative" class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-bl from-primary-50 to-transparent rounded-full transform translate-x-16 -translate-y-16"></div>
    <div v-if="decorative" class="absolute bottom-0 left-0 w-24 h-24 bg-gradient-to-tr from-secondary-50 to-transparent rounded-full transform -translate-x-12 translate-y-12"></div>
  </div>
</template>

<script>
import { computed } from 'vue'

export default {
  name: 'ModernCard',
  
  props: {
    // Content props
    title: {
      type: String,
      default: ''
    },
    subtitle: {
      type: String,
      default: ''
    },
    
    // Style props
    variant: {
      type: String,
      default: 'default',
      validator: value => ['default', 'elevated', 'outlined', 'filled', 'glass'].includes(value)
    },
    
    // Layout props
    padding: {
      type: String,
      default: 'md',
      validator: value => ['none', 'sm', 'md', 'lg', 'xl'].includes(value)
    },
    rounded: {
      type: String,
      default: 'xl',
      validator: value => ['none', 'sm', 'md', 'lg', 'xl', '2xl', '3xl'].includes(value)
    },
    
    // Features
    hover: {
      type: Boolean,
      default: false
    },
    clickable: {
      type: Boolean,
      default: false
    },
    decorative: {
      type: Boolean,
      default: false
    },
    gradient: {
      type: Boolean,
      default: false
    }
  },
  
  emits: ['click'],
  
  setup(props, { emit }) {
    const paddingClasses = computed(() => {
      const paddings = {
        none: 'p-0',
        sm: 'p-4',
        md: 'p-6',
        lg: 'p-8',
        xl: 'p-10'
      }
      return paddings[props.padding] || paddings.md
    })
    
    const roundedClasses = computed(() => {
      const rounded = {
        none: 'rounded-none',
        sm: 'rounded-sm',
        md: 'rounded-md',
        lg: 'rounded-lg',
        xl: 'rounded-xl',
        '2xl': 'rounded-2xl',
        '3xl': 'rounded-3xl'
      }
      return rounded[props.rounded] || rounded.xl
    })
    
    const variantClasses = computed(() => {
      const variants = {
        default: 'bg-white border border-gray-100 shadow-lg',
        elevated: 'bg-white shadow-xl border border-gray-100',
        outlined: 'bg-white border-2 border-gray-200 shadow-sm',
        filled: 'bg-gray-50 border border-gray-200 shadow-sm',
        glass: 'bg-white/80 backdrop-blur-sm border border-white/20 shadow-lg'
      }
      return variants[props.variant] || variants.default
    })
    
    const cardClasses = computed(() => [
      // Base classes
      'relative overflow-hidden transition-all duration-300',
      
      // Variant classes
      variantClasses.value,
      
      // Rounded classes
      roundedClasses.value,
      
      // Padding classes (applied to card if no header/footer)
      !props.title && !props.subtitle ? paddingClasses.value : '',
      
      // Hover effects
      props.hover ? 'hover:shadow-xl hover:-translate-y-1' : '',
      
      // Clickable cursor
      props.clickable ? 'cursor-pointer' : '',
      
      // Gradient background
      props.gradient ? 'bg-gradient-to-br from-white via-white to-primary-50/30' : ''
    ].filter(Boolean).join(' '))
    
    const headerClasses = computed(() => [
      'border-b border-gray-100',
      paddingClasses.value,
      'pb-4'
    ].join(' '))
    
    const bodyClasses = computed(() => [
      paddingClasses.value,
      props.title || props.subtitle ? 'pt-6' : ''
    ].join(' '))
    
    const footerClasses = computed(() => [
      'border-t border-gray-100 mt-6',
      paddingClasses.value,
      'pt-4'
    ].join(' '))
    
    const titleClasses = computed(() => [
      'text-xl font-bold text-gray-900 mb-1'
    ].join(' '))
    
    const subtitleClasses = computed(() => [
      'text-gray-600 text-sm'
    ].join(' '))
    
    const handleClick = (event) => {
      if (props.clickable) {
        emit('click', event)
      }
    }
    
    return {
      cardClasses,
      headerClasses,
      bodyClasses,
      footerClasses,
      titleClasses,
      subtitleClasses,
      handleClick
    }
  }
}
</script>