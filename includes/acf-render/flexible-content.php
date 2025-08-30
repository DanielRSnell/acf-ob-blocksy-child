<?php
/**
 * ACF Extended Flexible Content Dynamic Render System
 *
 * This file handles all flexible content rendering functionality
 * including custom render helpers and ACFE integration filters.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Custom render helper function for flexible content
 *
 * @param string $field_name The ACF field name (default: 'page_builder')
 * @param int|null $post_id The post ID (default: current post)
 */
function render_flexible_content( $field_name = 'page_builder', $post_id = null ) {
	if ( ! $post_id ) {
		$post_id = get_the_ID();
	}
	
	if ( have_rows( $field_name, $post_id ) ) {
		while ( have_rows( $field_name, $post_id ) ) {
			the_row();
			$layout = get_row_layout();
			
			// Get layout settings for template path
			$field = get_field_object( $field_name, $post_id );
			if ( $field && isset( $field['layouts'][$layout] ) ) {
				$layout_settings = $field['layouts'][$layout];
				
				// Check if custom template is defined
				if ( isset( $layout_settings['acfe_flexible_render_template'] ) && $layout_settings['acfe_flexible_render_template'] ) {
					$template_path = get_stylesheet_directory() . '/' . $layout_settings['acfe_flexible_render_template'];
					
					// Pass layout data to template
					$layout_data = array(
						'layout' => $layout_settings,
						'field' => $field,
						'is_preview' => is_admin() && isset( $_GET['preview'] )
					);
					
					// Include template if it exists
					if ( file_exists( $template_path ) ) {
						extract( $layout_data );
						include( $template_path );
					} else {
						// Fallback: try to include based on layout name
						$fallback_template = get_stylesheet_directory() . '/src/page-builder/' . str_replace( '_', '-', $layout ) . '/template.php';
						if ( file_exists( $fallback_template ) ) {
							extract( $layout_data );
							include( $fallback_template );
						}
					}
				}
			}
		}
	}
}

/**
 * Check if a file path is absolute (using WordPress core function if available)
 *
 * @param string $path The file path to check
 * @return bool True if path is absolute
 */
function acf_render_path_is_absolute( $path ) {
	// Use WordPress core function if available (WP 5.6+)
	if ( function_exists( 'wp_is_file_mod_allowed' ) && function_exists( 'path_is_absolute' ) ) {
		return path_is_absolute( $path );
	}
	
	// Fallback for older WordPress versions
	return $path[0] === DIRECTORY_SEPARATOR || preg_match( '~\A[A-Z]:(?![^/\\\\])~i', $path ) > 0;
}

// ACFE Dynamic Render Filters for enhanced control
add_filter( 'acfe/flexible/render/template', 'acf_render_filter_template_path', 10, 4 );
add_filter( 'acfe/flexible/render/style', 'acf_render_filter_style_path', 10, 4 );
add_filter( 'acfe/flexible/render/script', 'acf_render_filter_script_path', 10, 4 );

/**
 * Ensure template path is absolute
 */
function acf_render_filter_template_path( $template, $field, $layout, $is_preview ) {
	if ( $template && ! acf_render_path_is_absolute( $template ) ) {
		$template = get_stylesheet_directory() . '/' . $template;
	}
	return $template;
}

/**
 * Ensure style path is absolute
 */
function acf_render_filter_style_path( $style, $field, $layout, $is_preview ) {
	if ( $style && ! acf_render_path_is_absolute( $style ) ) {
		$style = get_stylesheet_directory() . '/' . $style;
	}
	return $style;
}

/**
 * Ensure script path is absolute
 */
function acf_render_filter_script_path( $script, $field, $layout, $is_preview ) {
	if ( $script && ! acf_render_path_is_absolute( $script ) ) {
		$script = get_stylesheet_directory() . '/' . $script;
	}
	return $script;
}