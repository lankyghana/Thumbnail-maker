/**
 * Vue directive for scroll-triggered animations
 * Usage: v-scroll-animate="{ class: 'fade-in-up', delay: 200 }"
 */

const defaultOptions = {
  threshold: 0.1,
  rootMargin: '0px 0px -50px 0px',
  animationClass: 'animate-on-scroll',
  triggerOnce: true
}

const observers = new Map()

function createObserver(options) {
  const observerOptions = {
    threshold: options.threshold,
    rootMargin: options.rootMargin
  }

  return new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      const element = entry.target
      const elementOptions = element._scrollAnimateOptions || {}

      if (entry.isIntersecting) {
        // Add base animation class
        element.classList.add(elementOptions.animationClass)

        // Add custom animation class if specified
        if (elementOptions.customClass) {
          setTimeout(() => {
            element.classList.add(elementOptions.customClass)
          }, elementOptions.delay || 0)
        }

        // Mark as triggered
        element._animationTriggered = true

        // If triggerOnce is true, stop observing
        if (elementOptions.triggerOnce) {
          observers.get(element)?.unobserve(element)
        }
      } else if (!elementOptions.triggerOnce && element._animationTriggered) {
        // Remove animation classes if element goes out of view
        element.classList.remove(elementOptions.animationClass)
        if (elementOptions.customClass) {
          element.classList.remove(elementOptions.customClass)
        }
        element._animationTriggered = false
      }
    })
  }, observerOptions)
}

export const vScrollAnimate = {
  mounted(el, binding) {
    // Parse directive value
    const options = typeof binding.value === 'string' 
      ? { customClass: binding.value }
      : { ...defaultOptions, ...binding.value }

    // Store options on element
    el._scrollAnimateOptions = options

    // Add initial classes
    el.classList.add('animate-on-scroll')

    // Create or get observer
    const observerKey = `${options.threshold}-${options.rootMargin}`
    let observer = observers.get(observerKey)

    if (!observer) {
      observer = createObserver(options)
      observers.set(observerKey, observer)
    }

    // Store observer reference on element
    observers.set(el, observer)

    // Start observing
    observer.observe(el)
  },

  beforeUnmount(el) {
    // Stop observing and cleanup
    const observer = observers.get(el)
    if (observer) {
      observer.unobserve(el)
      observers.delete(el)
    }

    // Clean up element properties
    delete el._scrollAnimateOptions
    delete el._animationTriggered
  },

  updated(el, binding) {
    // Update options if binding value changes
    const newOptions = typeof binding.value === 'string' 
      ? { customClass: binding.value }
      : { ...defaultOptions, ...binding.value }

    el._scrollAnimateOptions = { ...el._scrollAnimateOptions, ...newOptions }
  }
}

/**
 * Vue directive for staggered animations
 * Usage: v-stagger-animate="{ delay: 100, index: 0 }"
 */
export const vStaggerAnimate = {
  mounted(el, binding) {
    const options = { 
      delay: 100, 
      animationClass: 'fade-in-up',
      index: 0,
      ...binding.value 
    }

    // Calculate stagger delay
    const staggerDelay = options.delay * options.index

    // Create modified options for scroll animate
    const scrollOptions = {
      ...options,
      delay: staggerDelay,
      customClass: options.animationClass
    }

    // Apply scroll animate directive
    vScrollAnimate.mounted(el, { value: scrollOptions })
  },

  beforeUnmount(el) {
    vScrollAnimate.beforeUnmount(el)
  }
}

/**
 * Vue directive for hover animations
 * Usage: v-hover-animate="'hover-lift'"
 */
export const vHoverAnimate = {
  mounted(el, binding) {
    const animationClass = binding.value || 'hover-lift'
    
    const handleMouseEnter = () => {
      el.classList.add(animationClass)
    }

    const handleMouseLeave = () => {
      el.classList.remove(animationClass)
    }

    // Store handlers for cleanup
    el._hoverHandlers = { handleMouseEnter, handleMouseLeave }

    // Add event listeners
    el.addEventListener('mouseenter', handleMouseEnter)
    el.addEventListener('mouseleave', handleMouseLeave)
  },

  beforeUnmount(el) {
    if (el._hoverHandlers) {
      el.removeEventListener('mouseenter', el._hoverHandlers.handleMouseEnter)
      el.removeEventListener('mouseleave', el._hoverHandlers.handleMouseLeave)
      delete el._hoverHandlers
    }
  }
}

/**
 * Vue directive for parallax effects
 * Usage: v-parallax="{ speed: 0.5, direction: 'vertical' }"
 */
export const vParallax = {
  mounted(el, binding) {
    const options = {
      speed: 0.5,
      direction: 'vertical',
      offset: 0,
      ...binding.value
    }

    let ticking = false

    const updateParallax = () => {
      const rect = el.getBoundingClientRect()
      const windowHeight = window.innerHeight
      const elementTop = rect.top

      // Calculate scroll progress
      const scrollProgress = Math.max(0, Math.min(1, 
        (windowHeight - elementTop + options.offset) / (windowHeight + rect.height)
      ))

      // Apply transform
      const translateValue = scrollProgress * 100 * options.speed

      if (options.direction === 'horizontal') {
        el.style.transform = `translateX(${translateValue}px)`
      } else {
        el.style.transform = `translateY(${translateValue}px)`
      }

      ticking = false
    }

    const handleScroll = () => {
      if (!ticking) {
        requestAnimationFrame(updateParallax)
        ticking = true
      }
    }

    // Store handler for cleanup
    el._parallaxHandler = handleScroll

    // Add scroll listener
    window.addEventListener('scroll', handleScroll, { passive: true })

    // Initial update
    updateParallax()
  },

  beforeUnmount(el) {
    if (el._parallaxHandler) {
      window.removeEventListener('scroll', el._parallaxHandler)
      delete el._parallaxHandler
    }
  }
}

/**
 * Vue directive for loading states
 * Usage: v-loading="isLoading"
 */
export const vLoading = {
  mounted(el, binding) {
    // Create loading overlay
    const overlay = document.createElement('div')
    overlay.className = 'absolute inset-0 bg-white/80 backdrop-blur-sm flex items-center justify-center z-50 transition-opacity duration-300'
    
    const spinner = document.createElement('div')
    spinner.className = 'animate-spin w-8 h-8 border-4 border-primary-200 border-t-primary-600 rounded-full'
    
    overlay.appendChild(spinner)
    el._loadingOverlay = overlay

    // Set initial state
    el.style.position = el.style.position || 'relative'
    
    if (binding.value) {
      el.appendChild(overlay)
    }
  },

  updated(el, binding) {
    const overlay = el._loadingOverlay
    if (!overlay) return

    if (binding.value && !overlay.parentNode) {
      el.appendChild(overlay)
    } else if (!binding.value && overlay.parentNode) {
      overlay.remove()
    }
  },

  beforeUnmount(el) {
    if (el._loadingOverlay) {
      el._loadingOverlay.remove()
      delete el._loadingOverlay
    }
  }
}

/**
 * Vue directive for typewriter effects
 * Usage: v-typewriter="{ text: 'Hello World!', speed: 50 }"
 */
export const vTypewriter = {
  mounted(el, binding) {
    const options = {
      speed: 50,
      cursor: true,
      loop: false,
      ...binding.value
    }

    let currentIndex = 0
    let timeoutId = null
    
    const originalText = options.text || el.textContent
    el.textContent = ''

    const typeText = () => {
      if (currentIndex < originalText.length) {
        el.textContent = originalText.slice(0, currentIndex + 1)
        currentIndex++
        timeoutId = setTimeout(typeText, options.speed)
      } else if (options.cursor) {
        el.textContent += '|'
      }
    }

    // Store cleanup function
    el._typewriterCleanup = () => {
      if (timeoutId) {
        clearTimeout(timeoutId)
      }
    }

    // Start typing animation
    typeText()
  },

  beforeUnmount(el) {
    if (el._typewriterCleanup) {
      el._typewriterCleanup()
      delete el._typewriterCleanup
    }
  }
}

/**
 * Export all directives as a plugin
 */
export default {
  install(app) {
    app.directive('scroll-animate', vScrollAnimate)
    app.directive('stagger-animate', vStaggerAnimate)
    app.directive('hover-animate', vHoverAnimate)
    app.directive('parallax', vParallax)
    app.directive('loading', vLoading)
    app.directive('typewriter', vTypewriter)
  }
}