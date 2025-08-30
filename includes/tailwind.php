<?php
/**
 * Tailwind CSS Integration
 * 
 * Handles enqueuing and advanced integration of Tailwind CSS
 * for the Blocksy child theme frontend.
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Enqueue Tailwind CSS for frontend (only when not handled by page builder)
 */
function enqueue_tailwind_css() {
    // Check if Tailwind is active from options
    $is_tailwind_active = function_exists( 'get_field' ) ? get_field( 'tailwind_active', 'option' ) : false;
    
    if ( ! $is_tailwind_active ) {
        return;
    }
    
    // Don't enqueue on pages with page builder (handled by dynamic-layouts.php)
    if ( is_singular( 'page' ) && function_exists( 'have_rows' ) ) {
        $post_id = get_the_ID();
        if ( have_rows( 'page_builder', $post_id ) ) {
            return; // Page builder will handle Tailwind enqueue
        }
    }
    
    // Get the production Tailwind CSS file
    $tailwind_file = get_stylesheet_directory_uri() . '/production/tailwind.min.css';
    $tailwind_path = get_stylesheet_directory() . '/production/tailwind.min.css';
    
    // Check if the compiled file exists
    if ( file_exists( $tailwind_path ) ) {
        wp_enqueue_style(
            'blocksy-child-tailwind',
            $tailwind_file,
            [], // No dependencies for now
            filemtime( $tailwind_path ), // Version based on file modification time
            'all'
        );
    } else {
        // Log error in debug mode
        if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
            error_log( 'Tailwind CSS file not found: ' . $tailwind_path );
        }
    }
}

/**
 * Initialize Tailwind CSS integration
 */
function init_tailwind_integration() {
    // Enqueue Tailwind CSS on frontend with high priority to render last
    add_action( 'wp_enqueue_scripts', 'enqueue_tailwind_css', 999 );
}

// Initialize the integration
init_tailwind_integration();