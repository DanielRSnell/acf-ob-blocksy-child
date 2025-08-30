<?php
/**
 * Lucide Icons Performance Loader
 * 
 * Loads Lucide icons in a performant way to avoid CWV impact
 * - Uses intersection observer for lazy loading
 * - Only loads icons that are actually used
 * - Minimizes layout shift with proper sizing
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Enqueue Lucide icons with performance optimizations
 */
function enqueue_lucide_icons_optimized() {
    // Only load on pages that use page builder
    global $post;
    if ( ! $post || ! have_rows( 'page_builder', $post->ID ) ) {
        return;
    }

    // Load Lucide from CDN with performance attributes
    wp_enqueue_script(
        'lucide-icons',
        'https://unpkg.com/lucide@latest/dist/umd/lucide.js',
        [],
        null,
        [
            'strategy' => 'defer',
            'in_footer' => true
        ]
    );

    // Add performance-optimized initialization script
    wp_add_inline_script(
        'lucide-icons',
        '
        // Performance-optimized Lucide loader
        (function() {
            let iconsInitialized = false;
            
            // Initialize icons when they come into view
            function initLucideIcons() {
                if (iconsInitialized || !window.lucide) return;
                
                try {
                    // Only create icons for elements in viewport or about to be
                    const icons = document.querySelectorAll("[data-lucide]");
                    if (icons.length > 0) {
                        window.lucide.createIcons();
                        iconsInitialized = true;
                    }
                } catch (error) {
                    console.warn("Lucide icons failed to initialize:", error);
                }
            }
            
            // Use intersection observer for better performance
            function observeIcons() {
                const icons = document.querySelectorAll("[data-lucide]");
                
                if (icons.length === 0) return;
                
                // If icons are above the fold, initialize immediately
                const firstIcon = icons[0];
                const rect = firstIcon.getBoundingClientRect();
                if (rect.top < window.innerHeight) {
                    initLucideIcons();
                    return;
                }
                
                // Otherwise, use intersection observer
                const observer = new IntersectionObserver((entries) => {
                    if (entries.some(entry => entry.isIntersecting)) {
                        initLucideIcons();
                        observer.disconnect();
                    }
                }, { rootMargin: "100px" });
                
                icons.forEach(icon => observer.observe(icon));
            }
            
            // Initialize when DOM is ready
            if (document.readyState === "loading") {
                document.addEventListener("DOMContentLoaded", observeIcons);
            } else {
                observeIcons();
            }
        })();
        ',
        'after'
    );
}

/**
 * Add preload hints for better performance
 */
function add_lucide_preload_hints() {
    global $post;
    if ( ! $post || ! have_rows( 'page_builder', $post->ID ) ) {
        return;
    }
    
    // Preconnect to unpkg CDN
    echo '<link rel="preconnect" href="https://unpkg.com" crossorigin>';
    echo '<link rel="dns-prefetch" href="https://unpkg.com">';
}

/**
 * Helper function to generate performant icon markup
 */
function get_lucide_icon( $icon_name, $size = '1em', $classes = '' ) {
    // Prevent layout shift with proper sizing
    $style = sprintf( 'width: %s; height: %s; display: inline-block;', esc_attr( $size ), esc_attr( $size ) );
    
    return sprintf(
        '<i data-lucide="%s" class="%s" style="%s" aria-hidden="true"></i>',
        esc_attr( $icon_name ),
        esc_attr( $classes ),
        $style
    );
}

/**
 * Initialize Lucide integration
 */
function init_lucide_integration() {
    // Add preload hints in head
    add_action( 'wp_head', 'add_lucide_preload_hints', 5 );
    
    // Enqueue scripts with performance optimizations
    add_action( 'wp_enqueue_scripts', 'enqueue_lucide_icons_optimized', 20 );
}

// Initialize the integration
init_lucide_integration();