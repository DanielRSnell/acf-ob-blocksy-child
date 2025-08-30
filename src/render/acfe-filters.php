<?php
/**
 * ACFE Template Path Filters
 *
 * Dynamic template routing for ACFE flexible content layouts
 * Routes template requests to the appropriate page builder component files
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * ACFE Template Path Controller
 */
class ACFETemplatePathController {
	
	/**
	 * Constructor - Set up filters
	 */
	public function __construct() {
		$this->setup_filters();
	}
	
	/**
	 * Setup ACFE template path filters
	 */
	private function setup_filters() {
		// Global template filter
		add_filter( 'acfe/flexible/render/template', [ $this, 'route_template_path' ], 10, 4 );
		
		// Specific field filters for page_builder field
		add_filter( 'acfe/flexible/render/template/name=page_builder', [ $this, 'route_page_builder_template' ], 10, 4 );
		
		// Layout-specific filters for known layouts
		add_filter( 'acfe/flexible/render/template/layout=hero-1', [ $this, 'route_hero_template' ], 10, 4 );
		add_filter( 'acfe/flexible/render/template/layout=hero-2', [ $this, 'route_hero_template' ], 10, 4 );
		add_filter( 'acfe/flexible/render/template/layout=features-1', [ $this, 'route_features_template' ], 10, 4 );
		
		// Style and script filters
		add_filter( 'acfe/flexible/render/style', [ $this, 'route_style_path' ], 10, 4 );
		add_filter( 'acfe/flexible/render/script', [ $this, 'route_script_path' ], 10, 4 );
	}
	
	/**
	 * Global template router
	 *
	 * @param string $file File path
	 * @param array $field Field settings
	 * @param array $layout Layout settings
	 * @param bool $is_preview True during admin preview
	 * @return string Modified file path
	 */
	public function route_template_path( $file, $field, $layout, $is_preview ) {
		// Only modify if it's our page_builder field
		if ( isset( $field['name'] ) && $field['name'] === 'page_builder' ) {
			return $this->get_page_builder_template_path( $layout, $is_preview );
		}
		
		return $file;
	}
	
	/**
	 * Page builder specific template router
	 *
	 * @param string $file File path
	 * @param array $field Field settings
	 * @param array $layout Layout settings
	 * @param bool $is_preview True during admin preview
	 * @return string Template file path
	 */
	public function route_page_builder_template( $file, $field, $layout, $is_preview ) {
		return $this->get_page_builder_template_path( $layout, $is_preview );
	}
	
	/**
	 * Hero template router
	 *
	 * @param string $file File path
	 * @param array $field Field settings
	 * @param array $layout Layout settings
	 * @param bool $is_preview True during admin preview
	 * @return string Template file path
	 */
	public function route_hero_template( $file, $field, $layout, $is_preview ) {
		$layout_name = isset( $layout['name'] ) ? $layout['name'] : '';
		$template_path = get_stylesheet_directory() . '/src/page-builder/hero/' . $layout_name . '/template.php';
		
		if ( file_exists( $template_path ) ) {
			return $template_path;
		}
		
		// Fallback to original path
		return $file;
	}
	
	/**
	 * Features template router
	 *
	 * @param string $file File path
	 * @param array $field Field settings
	 * @param array $layout Layout settings
	 * @param bool $is_preview True during admin preview
	 * @return string Template file path
	 */
	public function route_features_template( $file, $field, $layout, $is_preview ) {
		$layout_name = isset( $layout['name'] ) ? $layout['name'] : '';
		$template_path = get_stylesheet_directory() . '/src/page-builder/features/' . $layout_name . '/template.php';
		
		if ( file_exists( $template_path ) ) {
			return $template_path;
		}
		
		// Fallback to original path
		return $file;
	}
	
	/**
	 * Get page builder template path based on layout
	 *
	 * @param array $layout Layout settings
	 * @param bool $is_preview True during admin preview
	 * @return string Template file path
	 */
	private function get_page_builder_template_path( $layout, $is_preview ) {
		$layout_name = isset( $layout['name'] ) ? $layout['name'] : '';
		
		if ( empty( $layout_name ) ) {
			return false;
		}
		
		// Determine component category from layout name
		$category = $this->get_layout_category( $layout_name );
		
		// Build template path
		$template_path = get_stylesheet_directory() . '/src/page-builder/' . $category . '/' . $layout_name . '/template.php';
		
		// Check if template exists
		if ( file_exists( $template_path ) ) {
			return $template_path;
		}
		
		// Log missing template for development
		if ( WP_DEBUG ) {
			error_log( "ACFE Template not found: $template_path for layout: $layout_name" );
		}
		
		// Return false to skip rendering
		return false;
	}
	
	/**
	 * Route style file paths
	 *
	 * @param string $file File path
	 * @param array $field Field settings
	 * @param array $layout Layout settings
	 * @param bool $is_preview True during admin preview
	 * @return string Style file path
	 */
	public function route_style_path( $file, $field, $layout, $is_preview ) {
		// Only modify if it's our page_builder field
		if ( isset( $field['name'] ) && $field['name'] !== 'page_builder' ) {
			return $file;
		}
		
		$layout_name = isset( $layout['name'] ) ? $layout['name'] : '';
		
		if ( empty( $layout_name ) ) {
			return $file;
		}
		
		$category = $this->get_layout_category( $layout_name );
		$style_path = get_stylesheet_directory() . '/src/page-builder/' . $category . '/' . $layout_name . '/styles.css';
		
		if ( file_exists( $style_path ) ) {
			return $style_path;
		}
		
		return $file;
	}
	
	/**
	 * Route script file paths
	 *
	 * @param string $file File path
	 * @param array $field Field settings
	 * @param array $layout Layout settings
	 * @param bool $is_preview True during admin preview
	 * @return string Script file path
	 */
	public function route_script_path( $file, $field, $layout, $is_preview ) {
		// Only modify if it's our page_builder field
		if ( isset( $field['name'] ) && $field['name'] !== 'page_builder' ) {
			return $file;
		}
		
		$layout_name = isset( $layout['name'] ) ? $layout['name'] : '';
		
		if ( empty( $layout_name ) ) {
			return $file;
		}
		
		$category = $this->get_layout_category( $layout_name );
		$script_path = get_stylesheet_directory() . '/src/page-builder/' . $category . '/' . $layout_name . '/scripts.js';
		
		if ( file_exists( $script_path ) ) {
			return $script_path;
		}
		
		return $file;
	}
	
	/**
	 * Determine layout category from layout name
	 *
	 * @param string $layout_name Layout name
	 * @return string Category name
	 */
	private function get_layout_category( $layout_name ) {
		// Extract category from layout name pattern (e.g., "hero-1" -> "hero")
		$parts = explode( '-', $layout_name );
		$category = $parts[0];
		
		// Map known categories
		$category_map = [
			'hero' => 'hero',
			'features' => 'features',
			'testimonials' => 'testimonials',
			'pricing' => 'pricing',
			'contact' => 'contact',
			'gallery' => 'gallery',
			'team' => 'team',
			'faq' => 'faq',
			'blog' => 'blog',
			'cta' => 'cta'
		];
		
		return isset( $category_map[ $category ] ) ? $category_map[ $category ] : $category;
	}
}

// Initialize the template path controller
new ACFETemplatePathController();