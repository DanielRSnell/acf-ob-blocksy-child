/**
 * Features Component JavaScript Animation Controller
 * 
 * Handles intersection observer animations and interactive effects
 */

(function() {
    'use strict';

    // Configuration
    const ANIMATION_CONFIG = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px',
        staggerDelay: 150,
        observerOptions: {
            threshold: [0, 0.1, 0.5],
            rootMargin: '0px 0px -10% 0px'
        }
    };

    /**
     * Features Animation Controller
     */
    class FeaturesAnimationController {
        constructor(element) {
            this.element = element;
            this.isAnimated = false;
            this.featureItems = [];
            this.observer = null;
            
            this.init();
        }

        init() {
            this.cacheElements();
            this.setupIntersectionObserver();
            this.bindEvents();
            this.setupHoverEffects();
        }

        cacheElements() {
            this.header = this.element.querySelector('[data-animate-item="header"]');
            this.grid = this.element.querySelector('[data-animate-item="grid"]');
            this.featureItems = Array.from(this.element.querySelectorAll('[data-animate-item="feature"]'));
        }

        setupIntersectionObserver() {
            if (!('IntersectionObserver' in window)) {
                // Fallback for older browsers
                this.triggerAnimations();
                return;
            }

            this.observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting && !this.isAnimated) {
                        this.triggerAnimations();
                    }
                });
            }, ANIMATION_CONFIG.observerOptions);

            this.observer.observe(this.element);
        }

        triggerAnimations() {
            if (this.isAnimated) return;
            
            this.isAnimated = true;
            
            // Animate header first
            if (this.header) {
                this.animateElement(this.header, 0);
            }

            // Animate grid container
            if (this.grid) {
                this.animateElement(this.grid, 200);
            }

            // Stagger animate feature items
            this.featureItems.forEach((item, index) => {
                const delay = parseInt(item.dataset.delay) || (index * ANIMATION_CONFIG.staggerDelay);
                this.animateFeatureItem(item, 400 + delay);
            });
        }

        animateElement(element, delay = 0) {
            setTimeout(() => {
                element.classList.add('animate');
            }, delay);
        }

        animateFeatureItem(item, delay = 0) {
            setTimeout(() => {
                item.classList.add('animate');
                
                // Add subtle bounce effect
                const icon = item.querySelector('.feature-icon');
                if (icon) {
                    setTimeout(() => {
                        icon.style.transform = 'scale(1.1)';
                        setTimeout(() => {
                            icon.style.transform = 'scale(1)';
                        }, 150);
                    }, 200);
                }
            }, delay);
        }

        setupHoverEffects() {
            this.featureItems.forEach((item) => {
                const icon = item.querySelector('.feature-icon');
                
                item.addEventListener('mouseenter', () => {
                    if (icon) {
                        this.animateIconHover(icon, true);
                    }
                });

                item.addEventListener('mouseleave', () => {
                    if (icon) {
                        this.animateIconHover(icon, false);
                    }
                });
            });
        }

        animateIconHover(icon, isHovering) {
            if (isHovering) {
                icon.style.transform = 'scale(1.1) rotate(5deg)';
                icon.style.transition = 'transform 0.3s cubic-bezier(0.4, 0, 0.2, 1)';
            } else {
                icon.style.transform = 'scale(1) rotate(0deg)';
            }
        }

        bindEvents() {
            // Handle resize events
            let resizeTimeout;
            window.addEventListener('resize', () => {
                clearTimeout(resizeTimeout);
                resizeTimeout = setTimeout(() => {
                    this.handleResize();
                }, 250);
            });

            // Handle visibility change
            document.addEventListener('visibilitychange', () => {
                if (!document.hidden && !this.isAnimated) {
                    this.checkVisibility();
                }
            });
        }

        handleResize() {
            // Reset animations on significant resize
            if (this.isAnimated) {
                this.refreshAnimations();
            }
        }

        checkVisibility() {
            const rect = this.element.getBoundingClientRect();
            const isVisible = rect.top < window.innerHeight && rect.bottom > 0;
            
            if (isVisible && !this.isAnimated) {
                this.triggerAnimations();
            }
        }

        refreshAnimations() {
            // Remove all animation classes
            [this.header, this.grid, ...this.featureItems].forEach(el => {
                if (el) el.classList.remove('animate');
            });
            
            // Re-trigger after a brief delay
            setTimeout(() => {
                this.isAnimated = false;
                this.checkVisibility();
            }, 100);
        }

        destroy() {
            if (this.observer) {
                this.observer.disconnect();
            }
            
            // Clean up event listeners
            this.featureItems.forEach((item) => {
                item.replaceWith(item.cloneNode(true));
            });
        }
    }

    /**
     * Enhanced Animation Effects
     */
    class FeaturesEnhancedEffects {
        static addParallaxEffect(element) {
            let ticking = false;

            function updateParallax() {
                const rect = element.getBoundingClientRect();
                const speed = 0.5;
                const yPos = -(rect.top * speed);
                
                element.style.transform = `translateY(${yPos}px)`;
                ticking = false;
            }

            function requestParallax() {
                if (!ticking) {
                    requestAnimationFrame(updateParallax);
                    ticking = true;
                }
            }

            window.addEventListener('scroll', requestParallax, { passive: true });
        }

        static addCounterAnimation(element) {
            const numbers = element.querySelectorAll('[data-counter]');
            
            numbers.forEach(numberEl => {
                const target = parseInt(numberEl.dataset.counter);
                const duration = 2000;
                const increment = target / (duration / 16);
                let current = 0;

                const timer = setInterval(() => {
                    current += increment;
                    if (current >= target) {
                        current = target;
                        clearInterval(timer);
                    }
                    numberEl.textContent = Math.floor(current);
                }, 16);
            });
        }
    }

    /**
     * Initialize Features Components
     */
    function initializeFeaturesComponents() {
        const featuresElements = document.querySelectorAll('[data-animate="features"]');
        
        featuresElements.forEach((element) => {
            new FeaturesAnimationController(element);
            
            // Add enhanced effects if data attributes are present
            if (element.dataset.parallax !== undefined) {
                FeaturesEnhancedEffects.addParallaxEffect(element);
            }
            
            if (element.dataset.counter !== undefined) {
                FeaturesEnhancedEffects.addCounterAnimation(element);
            }
        });
    }

    /**
     * DOM Ready Handler
     */
    function onDOMReady(callback) {
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', callback);
        } else {
            callback();
        }
    }

    // Initialize when DOM is ready
    onDOMReady(initializeFeaturesComponents);

    // Re-initialize on dynamic content changes (useful for AJAX-loaded content)
    if (typeof MutationObserver !== 'undefined') {
        const observer = new MutationObserver((mutations) => {
            let shouldReinitialize = false;
            
            mutations.forEach((mutation) => {
                if (mutation.type === 'childList') {
                    mutation.addedNodes.forEach((node) => {
                        if (node.nodeType === 1 && 
                            (node.matches('[data-animate="features"]') || 
                             node.querySelector('[data-animate="features"]'))) {
                            shouldReinitialize = true;
                        }
                    });
                }
            });
            
            if (shouldReinitialize) {
                setTimeout(initializeFeaturesComponents, 100);
            }
        });

        observer.observe(document.body, {
            childList: true,
            subtree: true
        });
    }

    // Export for potential external use
    window.FeaturesAnimationController = FeaturesAnimationController;
    window.FeaturesEnhancedEffects = FeaturesEnhancedEffects;

})();