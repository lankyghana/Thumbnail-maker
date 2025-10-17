import { ref, onMounted, onUnmounted } from 'vue'

/**
 * Composable for handling scroll-triggered animations
 * Uses Intersection Observer API for performance
 */
export function useScrollAnimation(options = {}) {
  const {
    threshold = 0.1,
    rootMargin = '0px 0px -50px 0px',
    triggerOnce = true,
    animationClass = 'in-view',
    delay = 0
  } = options

  const elements = ref([])
  let observer = null

  const registerElement = (el, customOptions = {}) => {
    if (!el) return

    const elementOptions = { ...options, ...customOptions }
    
    elements.value.push({
      element: el,
      options: elementOptions,
      triggered: false
    })

    if (observer) {
      observer.observe(el)
    }
  }

  const unregisterElement = (el) => {
    if (!el || !observer) return
    
    observer.unobserve(el)
    elements.value = elements.value.filter(item => item.element !== el)
  }

  const handleIntersection = (entries) => {
    entries.forEach(entry => {
      const elementData = elements.value.find(item => item.element === entry.target)
      if (!elementData) return

      const { element, options: elementOptions, triggered } = elementData

      if (entry.isIntersecting && (!triggered || !elementOptions.triggerOnce)) {
        // Add animation with delay if specified
        const animationDelay = elementOptions.delay || delay
        
        if (animationDelay > 0) {
          setTimeout(() => {
            element.classList.add(elementOptions.animationClass || animationClass)
            elementData.triggered = true
          }, animationDelay)
        } else {
          element.classList.add(elementOptions.animationClass || animationClass)
          elementData.triggered = true
        }

        // If triggerOnce is true, stop observing this element
        if (elementOptions.triggerOnce && observer) {
          observer.unobserve(element)
        }
      } else if (!entry.isIntersecting && !elementOptions.triggerOnce && triggered) {
        // Remove animation class if element is out of view and triggerOnce is false
        element.classList.remove(elementOptions.animationClass || animationClass)
        elementData.triggered = false
      }
    })
  }

  const initializeObserver = () => {
    if (typeof window === 'undefined' || !window.IntersectionObserver) {
      // Fallback for environments without Intersection Observer
      elements.value.forEach(({ element, options: elementOptions }) => {
        setTimeout(() => {
          element.classList.add(elementOptions.animationClass || animationClass)
        }, elementOptions.delay || delay)
      })
      return
    }

    observer = new IntersectionObserver(handleIntersection, {
      threshold,
      rootMargin
    })

    // Observe all registered elements
    elements.value.forEach(({ element }) => {
      observer.observe(element)
    })
  }

  const destroyObserver = () => {
    if (observer) {
      observer.disconnect()
      observer = null
    }
  }

  onMounted(() => {
    initializeObserver()
  })

  onUnmounted(() => {
    destroyObserver()
  })

  return {
    registerElement,
    unregisterElement,
    elements
  }
}

/**
 * Composable for staggered animations
 */
export function useStaggerAnimation(options = {}) {
  const {
    baseDelay = 100,
    animationClass = 'fade-in-up',
    triggerOnce = true
  } = options

  const { registerElement } = useScrollAnimation({
    triggerOnce,
    threshold: 0.1
  })

  const registerStaggeredElements = (elementArray, customOptions = {}) => {
    elementArray.forEach((el, index) => {
      if (!el) return
      
      const staggerDelay = (customOptions.baseDelay || baseDelay) * index
      
      registerElement(el, {
        animationClass: customOptions.animationClass || animationClass,
        delay: staggerDelay,
        ...customOptions
      })
    })
  }

  return {
    registerStaggeredElements
  }
}

/**
 * Composable for parallax scroll effects
 */
export function useParallaxScroll(options = {}) {
  const {
    speed = 0.5,
    direction = 'vertical', // 'vertical', 'horizontal'
    offset = 0
  } = options

  const elements = ref([])
  let ticking = false

  const registerElement = (el, elementOptions = {}) => {
    if (!el) return

    elements.value.push({
      element: el,
      options: { ...options, ...elementOptions }
    })
  }

  const updateParallax = () => {
    elements.value.forEach(({ element, options: elementOptions }) => {
      const rect = element.getBoundingClientRect()
      const windowHeight = window.innerHeight
      const elementTop = rect.top
      
      // Calculate scroll progress (0 to 1)
      const scrollProgress = Math.max(0, Math.min(1, 
        (windowHeight - elementTop + elementOptions.offset) / (windowHeight + rect.height)
      ))

      // Apply transform based on direction and speed
      const translateValue = scrollProgress * 100 * elementOptions.speed
      
      if (elementOptions.direction === 'horizontal') {
        element.style.transform = `translateX(${translateValue}px)`
      } else {
        element.style.transform = `translateY(${translateValue}px)`
      }
    })

    ticking = false
  }

  const handleScroll = () => {
    if (!ticking) {
      requestAnimationFrame(updateParallax)
      ticking = true
    }
  }

  onMounted(() => {
    window.addEventListener('scroll', handleScroll, { passive: true })
    updateParallax() // Initial update
  })

  onUnmounted(() => {
    window.removeEventListener('scroll', handleScroll)
  })

  return {
    registerElement
  }
}

/**
 * Composable for hover animations
 */
export function useHoverAnimation() {
  const addHoverEffect = (el, options = {}) => {
    if (!el) return

    const {
      hoverClass = 'hover-lift',
      duration = 300,
      easing = 'cubic-bezier(0.25, 0.46, 0.45, 0.94)'
    } = options

    // Set transition properties
    el.style.transition = `all ${duration}ms ${easing}`

    const handleMouseEnter = () => {
      el.classList.add(hoverClass)
    }

    const handleMouseLeave = () => {
      el.classList.remove(hoverClass)
    }

    el.addEventListener('mouseenter', handleMouseEnter)
    el.addEventListener('mouseleave', handleMouseLeave)

    // Return cleanup function
    return () => {
      el.removeEventListener('mouseenter', handleMouseEnter)
      el.removeEventListener('mouseleave', handleMouseLeave)
    }
  }

  return {
    addHoverEffect
  }
}

/**
 * Composable for loading animations
 */
export function useLoadingAnimation() {
  const isLoading = ref(false)
  const loadingText = ref('Loading...')

  const startLoading = (text = 'Loading...') => {
    isLoading.value = true
    loadingText.value = text
  }

  const stopLoading = () => {
    isLoading.value = false
  }

  const withLoading = async (asyncFunction, text = 'Loading...') => {
    startLoading(text)
    try {
      const result = await asyncFunction()
      return result
    } finally {
      stopLoading()
    }
  }

  return {
    isLoading,
    loadingText,
    startLoading,
    stopLoading,
    withLoading
  }
}

/**
 * Composable for typewriter animation
 */
export function useTypewriter(options = {}) {
  const {
    speed = 50,
    deleteSpeed = 30,
    pauseDuration = 1000,
    loop = false
  } = options

  const displayText = ref('')
  const isTyping = ref(false)
  const currentIndex = ref(0)

  let timeoutId = null

  const typeText = async (text) => {
    if (!text) return

    isTyping.value = true
    displayText.value = ''

    for (let i = 0; i <= text.length; i++) {
      if (timeoutId) {
        displayText.value = text.slice(0, i)
        await new Promise(resolve => {
          timeoutId = setTimeout(resolve, speed)
        })
      }
    }

    isTyping.value = false
  }

  const deleteText = async (targetLength = 0) => {
    if (displayText.value.length <= targetLength) return

    isTyping.value = true

    while (displayText.value.length > targetLength) {
      displayText.value = displayText.value.slice(0, -1)
      await new Promise(resolve => {
        timeoutId = setTimeout(resolve, deleteSpeed)
      })
    }

    isTyping.value = false
  }

  const typeMultipleTexts = async (texts) => {
    if (!texts || texts.length === 0) return

    do {
      for (const text of texts) {
        await typeText(text)
        await new Promise(resolve => {
          timeoutId = setTimeout(resolve, pauseDuration)
        })
        
        if (texts.indexOf(text) < texts.length - 1 || loop) {
          await deleteText()
          await new Promise(resolve => {
            timeoutId = setTimeout(resolve, pauseDuration / 2)
          })
        }
      }
    } while (loop)
  }

  const stop = () => {
    if (timeoutId) {
      clearTimeout(timeoutId)
      timeoutId = null
    }
    isTyping.value = false
  }

  onUnmounted(() => {
    stop()
  })

  return {
    displayText,
    isTyping,
    typeText,
    deleteText,
    typeMultipleTexts,
    stop
  }
}

/**
 * Utility functions for animation management
 */
export const animationUtils = {
  // Add multiple animation classes with delays
  addAnimationClasses: (element, classes, delays = []) => {
    classes.forEach((className, index) => {
      const delay = delays[index] || 0
      setTimeout(() => {
        element.classList.add(className)
      }, delay)
    })
  },

  // Remove animation classes
  removeAnimationClasses: (element, classes) => {
    classes.forEach(className => {
      element.classList.remove(className)
    })
  },

  // Check if animations are supported
  supportsAnimations: () => {
    return typeof window !== 'undefined' && 
           'animate' in document.createElement('div')
  },

  // Check user preference for reduced motion
  prefersReducedMotion: () => {
    return typeof window !== 'undefined' && 
           window.matchMedia('(prefers-reduced-motion: reduce)').matches
  },

  // Create a promise that resolves after animation completes
  waitForAnimation: (element, animationName) => {
    return new Promise(resolve => {
      const handleAnimationEnd = (event) => {
        if (event.animationName === animationName) {
          element.removeEventListener('animationend', handleAnimationEnd)
          resolve()
        }
      }
      element.addEventListener('animationend', handleAnimationEnd)
    })
  }
}