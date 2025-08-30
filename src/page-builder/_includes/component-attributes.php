<?php
/**
 * Page Builder Component Attributes Helper
 * 
 * Provides standardized attributes and data for all page-builder components.
 * Include this file in component templates to get consistent structure.
 * 
 * @array   $layout      Layout settings (provided by ACFE)
 * @array   $field       Flexible content field settings (provided by ACFE)
 * @bool    $is_preview  True in Administration (provided by ACFE)
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Extract component information from layout data
 */
function get_component_attributes($layout, $is_preview = false) {
    // Extract basic component info
    $component_key = $layout['key'] ?? '';
    $component_name = $layout['name'] ?? '';
    $component_label = $layout['label'] ?? '';
    $component_category = $layout['category'] ?? $layout['acfe_flexible_category'] ?? '';
    
    // Extract category slug from category name
    $category_slug = sanitize_title($component_category);
    
    // Remove 'layout_' prefix from key if present
    $clean_key = str_replace('layout_', '', $component_key);
    
    // Extract category from directory structure if not available in layout
    if (empty($category_slug)) {
        // Try to extract from component name (e.g., 'hero-2' -> 'hero')
        $category_parts = explode('-', $component_name);
        $category_slug = $category_parts[0] ?? 'general';
    }
    
    return [
        'key' => $component_key,
        'name' => $component_name,
        'label' => $component_label,
        'category' => $component_category,
        'category_slug' => $category_slug,
        'clean_key' => $clean_key,
        'is_preview' => $is_preview,
        'css_classes' => get_component_css_classes($category_slug, $component_name, $is_preview),
        'data_attributes' => get_component_data_attributes($category_slug, $component_name, $clean_key),
    ];
}

/**
 * Generate standard CSS classes for component
 */
function get_component_css_classes($category_slug, $component_name, $is_preview = false) {
    $classes = [
        'layout-' . $category_slug,  // e.g., 'layout-hero'
        $component_name,             // e.g., 'hero-2'
        'page-builder-component'     // Standard identifier
    ];
    
    if ($is_preview) {
        $classes[] = 'is-preview';
    }
    
    return implode(' ', $classes);
}

/**
 * Generate standard data attributes for component
 */
function get_component_data_attributes($category_slug, $component_name, $clean_key) {
    $attributes = [
        'data-layout-type' => $category_slug,
        'data-layout' => $component_name,
        'data-component' => $clean_key,
        'data-animate' => $category_slug, // Default animation group
    ];
    
    return $attributes;
}

/**
 * Output data attributes as HTML string
 */
function render_component_data_attributes($attributes) {
    $output = [];
    foreach ($attributes as $key => $value) {
        $output[] = esc_attr($key) . '="' . esc_attr($value) . '"';
    }
    return implode(' ', $output);
}

/**
 * Get animation delay for staggered animations
 */
function get_animation_delay($counter, $base_delay = 100) {
    return $counter * $base_delay;
}

// Initialize component attributes if $layout is available
if (isset($layout)) {
    $component_attrs = get_component_attributes($layout, $is_preview ?? false);
    
    // Make individual variables available for easy access
    $COMPONENT_KEY = $component_attrs['key'];
    $COMPONENT_NAME = $component_attrs['name']; 
    $COMPONENT_LABEL = $component_attrs['label'];
    $CURRENT_CATEGORY = $component_attrs['category_slug'];
    $LAYOUT_NAME = $component_attrs['name'];
    
    // CSS and data attributes
    $component_classes = $component_attrs['css_classes'];
    $component_data_attrs = render_component_data_attributes($component_attrs['data_attributes']);
}

/**
 * Quick helper function to output the main component wrapper
 */
function render_component_wrapper_start($custom_classes = '', $custom_data = '') {
    global $component_classes, $component_data_attrs;
    
    $classes = $component_classes;
    if ($custom_classes) {
        $classes .= ' ' . $custom_classes;
    }
    
    $data_attrs = $component_data_attrs;
    if ($custom_data) {
        $data_attrs .= ' ' . $custom_data;
    }
    
    echo '<div class="' . esc_attr($classes) . '" ' . $data_attrs . '>';
}

function render_component_wrapper_end() {
    echo '</div>';
}