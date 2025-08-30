<?php
/**
 * ACF Render Helper Functions
 *
 * Additional utility functions for ACF/ACFE rendering system
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Get layout template path
 *
 * @param string $layout_name The layout name
 * @param string $template_type The template type (template, style, script)
 * @return string|false The template path or false if not found
 */
function get_layout_template_path( $layout_name, $template_type = 'template' ) {
	$extension = $template_type === 'template' ? '.php' : ( $template_type === 'style' ? '.css' : '.js' );
	$template_path = get_stylesheet_directory() . '/src/page-builder/' . str_replace( '_', '-', $layout_name ) . '/' . $template_type . $extension;
	
	return file_exists( $template_path ) ? $template_path : false;
}

/**
 * Render layout with fallback
 *
 * @param string $layout_name The layout name
 * @param array $data Additional data to pass to template
 */
function render_layout_with_fallback( $layout_name, $data = [] ) {
	$template_path = get_layout_template_path( $layout_name );
	
	if ( $template_path ) {
		// Extract data for template use
		if ( ! empty( $data ) ) {
			extract( $data );
		}
		
		include $template_path;
	} else {
		// Fallback: render basic layout structure
		echo '<div class="layout-' . esc_attr( str_replace( '_', '-', $layout_name ) ) . '">';
		echo '<p>Template not found for layout: ' . esc_html( $layout_name ) . '</p>';
		echo '</div>';
	}
}

/**
 * Check if ACF Extended is active
 *
 * @return bool True if ACFE is active
 */
function is_acfe_active() {
	return class_exists( 'ACFE' );
}

/**
 * Get flexible content layouts
 *
 * @param string $field_name The field name
 * @param int|null $post_id The post ID
 * @return array Array of layouts
 */
function get_flexible_content_layouts( $field_name = 'page_builder', $post_id = null ) {
	if ( ! $post_id ) {
		$post_id = get_the_ID();
	}
	
	$layouts = [];
	$field = get_field_object( $field_name, $post_id );
	
	if ( $field && isset( $field['layouts'] ) ) {
		$layouts = $field['layouts'];
	}
	
	return $layouts;
}