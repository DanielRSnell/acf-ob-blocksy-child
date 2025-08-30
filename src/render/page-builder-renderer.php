<?php
/**
 * Page Builder Renderer
 *
 * Hooks into Blocksy's single page content and renders page builder sections
 * dynamically when the page_builder field exists on pages.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Page Builder Dynamic Renderer
 */
class PageBuilderRenderer {
	
	/**
	 * Page builder field name
	 */
	private $field_name = 'page_builder';
	
	/**
	 * Constructor
	 */
	public function __construct() {
		$this->setup_hooks();
	}
	
	/**
	 * Setup WordPress hooks
	 */
	private function setup_hooks() {
		// Hook into Blocksy's single content top
		add_action( 'blocksy:single:content:top', [ $this, 'render_page_builder' ], 10 );
		
		// Also hook into standard WordPress content filters as fallback
        /* Make the_content not render anything when page builder is active */
		add_filter( 'the_content', [ $this, 'maybe_render_page_builder_content' ], 5 );
		
		// Enqueue assets when page builder is active
		add_action( 'wp_enqueue_scripts', [ $this, 'maybe_enqueue_page_builder_assets' ] );
	}
	
	/**
	 * Render page builder sections on single pages
	 */
	public function render_page_builder() {
		// Only render on singular pages (not posts, archives, etc.)
		if ( ! is_singular( 'page' ) ) {
			return;
		}
		
		$post_id = get_the_ID();
		
		// Check if page builder field has content
		if ( ! $this->has_page_builder_content( $post_id ) ) {
			return;
		}
		
		// Render page builder sections
		$this->render_page_builder_sections( $post_id );
	}
	
	/**
	 * Maybe render page builder content in the_content filter
	 *
	 * @param string $content Post content
	 * @return string Modified content
	 */
	public function maybe_render_page_builder_content( $content ) {
		// Only on singular pages
		if ( ! is_singular( 'page' ) || ! in_the_loop() || ! is_main_query() ) {
			return $content;
		}
		
		$post_id = get_the_ID();
		
		// Check if page builder field has content
		if ( ! $this->has_page_builder_content( $post_id ) ) {
			return $content;
		}
		
		// If page builder is active, return empty string to suppress the_content
		return '';
	}
	
	/**
	 * Check if post has page builder content
	 *
	 * @param int $post_id Post ID
	 * @return bool True if has page builder content
	 */
	private function has_page_builder_content( $post_id ) {
		if ( ! function_exists( 'have_rows' ) ) {
			return false;
		}
		
		return have_rows( $this->field_name, $post_id );
	}
	
	/**
	 * Render page builder sections in order
	 *
	 * @param int $post_id Post ID
	 */
	private function render_page_builder_sections( $post_id ) {
		if ( ! function_exists( 'have_rows' ) || ! function_exists( 'the_row' ) ) {
			return;
		}
		
		// Start page builder container
		echo '<div class="page-builder-sections" data-post-id="' . esc_attr( $post_id ) . '">';
		
		// Track rendered sections for debugging
		$rendered_sections = [];
		$section_count = 0;
		
		// Loop through page builder rows
		if ( have_rows( $this->field_name, $post_id ) ) {
			while ( have_rows( $this->field_name, $post_id ) ) {
				the_row();
				$section_count++;
				
				$layout = get_row_layout();
				$rendered_sections[] = $layout;
				
				// Render individual section
				$this->render_section( $layout, $section_count, $post_id );
			}
		}
		
		// End page builder container
		echo '</div>';
		
		// Debug information (only for logged-in admin users)
		if ( WP_DEBUG && current_user_can( 'manage_options' ) ) {
			$this->render_debug_info( $rendered_sections, $post_id );
		}
	}
	
	/**
	 * Render individual page builder section
	 *
	 * @param string $layout Layout name
	 * @param int $section_count Section number
	 * @param int $post_id Post ID
	 */
	private function render_section( $layout, $section_count, $post_id ) {
		// Get layout template path
		$template_path = $this->get_section_template_path( $layout );
		
		if ( ! $template_path || ! file_exists( $template_path ) ) {
			// Render fallback for missing template
			$this->render_section_fallback( $layout, $section_count );
			return;
		}
		
		// Section wrapper with classes for styling and JavaScript targeting
		$section_classes = [
			'page-builder-section',
			'section-' . sanitize_html_class( $layout ),
			'section-' . $section_count
		];
		
		echo '<section class="' . esc_attr( implode( ' ', $section_classes ) ) . '" data-layout="' . esc_attr( $layout ) . '" data-section="' . esc_attr( $section_count ) . '">';
		
		// Set up template variables
		$field = get_field_object( $this->field_name, $post_id );
		$layout_settings = isset( $field['layouts'][ $layout ] ) ? $field['layouts'][ $layout ] : [];
		$is_preview = is_admin() && isset( $_GET['preview'] );
		
		// Include the template
		include $template_path;
		
		echo '</section>';
	}
	
	/**
	 * Get template path for a section layout
	 *
	 * @param string $layout Layout name
	 * @return string|false Template path or false if not found
	 */
	private function get_section_template_path( $layout ) {
		// Determine category from layout name
		$category = $this->get_layout_category( $layout );
		
		// Build template path
		$template_path = get_stylesheet_directory() . '/src/page-builder/' . $category . '/' . $layout . '/template.php';
		
		return file_exists( $template_path ) ? $template_path : false;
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
		return $parts[0];
	}
	
	/**
	 * Render fallback for missing section template
	 *
	 * @param string $layout Layout name
	 * @param int $section_count Section number
	 */
	private function render_section_fallback( $layout, $section_count ) {
		if ( ! WP_DEBUG ) {
			return;
		}
		
		echo '<section class="page-builder-section section-missing section-' . esc_attr( $section_count ) . '">';
		echo '<div class="missing-template-notice" style="padding: 20px; background: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; margin: 20px 0;">';
		echo '<h4>Missing Template: ' . esc_html( $layout ) . '</h4>';
		echo '<p>Template not found: <code>' . esc_html( $this->get_section_template_path( $layout ) ) . '</code></p>';
		echo '<p>Create the template file to render this section.</p>';
		echo '</div>';
		echo '</section>';
	}
	
	/**
	 * Render debug information
	 *
	 * @param array $rendered_sections List of rendered sections
	 * @param int $post_id Post ID
	 */
	private function render_debug_info( $rendered_sections, $post_id ) {
		echo '<!-- Page Builder Debug -->';
		echo '<div class="page-builder-debug" style="display: none;">';
		echo '<!-- Post ID: ' . esc_html( $post_id ) . ' -->';
		echo '<!-- Sections: ' . esc_html( implode( ', ', $rendered_sections ) ) . ' -->';
		echo '<!-- Total Sections: ' . count( $rendered_sections ) . ' -->';
		echo '</div>';
	}
	
	/**
	 * Maybe enqueue page builder assets
	 */
	public function maybe_enqueue_page_builder_assets() {
		// Only on singular pages with page builder content
		if ( ! is_singular( 'page' ) ) {
			return;
		}
		
		$post_id = get_the_ID();
		
		if ( ! $this->has_page_builder_content( $post_id ) ) {
			return;
		}
		
		// Enqueue any global page builder styles/scripts
		$this->enqueue_page_builder_assets( $post_id );
	}
	
	/**
	 * Enqueue page builder assets
	 *
	 * @param int $post_id Post ID
	 */
	private function enqueue_page_builder_assets( $post_id ) {
		// Get list of active layouts
		$active_layouts = $this->get_active_layouts( $post_id );
		
		// Enqueue assets for each active layout
		foreach ( $active_layouts as $layout ) {
			$this->enqueue_layout_assets( $layout );
		}
		
		// Enqueue global page builder assets
		$this->enqueue_global_assets();
	}
	
	/**
	 * Get list of active layouts on the page
	 *
	 * @param int $post_id Post ID
	 * @return array Active layout names
	 */
	private function get_active_layouts( $post_id ) {
		$layouts = [];
		
		if ( have_rows( $this->field_name, $post_id ) ) {
			while ( have_rows( $this->field_name, $post_id ) ) {
				the_row();
				$layouts[] = get_row_layout();
			}
		}
		
		return array_unique( $layouts );
	}
	
	/**
	 * Enqueue assets for specific layout
	 *
	 * @param string $layout Layout name
	 */
	private function enqueue_layout_assets( $layout ) {
		$category = $this->get_layout_category( $layout );
		$base_path = '/src/page-builder/' . $category . '/' . $layout;
		$base_dir = get_stylesheet_directory() . $base_path;
		
		// Enqueue CSS if exists
		$css_path = $base_dir . '/styles.css';
		if ( file_exists( $css_path ) ) {
			$css_url = get_stylesheet_directory_uri() . $base_path . '/styles.css';
			wp_enqueue_style( 'page-builder-' . $layout, $css_url, [], filemtime( $css_path ) );
		}
		
		// Enqueue JS if exists
		$js_path = $base_dir . '/scripts.js';
		if ( file_exists( $js_path ) ) {
			$js_url = get_stylesheet_directory_uri() . $base_path . '/scripts.js';
			wp_enqueue_script( 'page-builder-' . $layout, $js_url, [ 'jquery' ], filemtime( $js_path ), true );
		}
	}
	
	/**
	 * Enqueue global page builder assets
	 */
	private function enqueue_global_assets() {
		// Enqueue global page builder styles
		$global_css = get_stylesheet_directory() . '/src/assets/styles/page-builder.css';
		if ( file_exists( $global_css ) ) {
			wp_enqueue_style( 'page-builder-global', get_stylesheet_directory_uri() . '/src/assets/styles/page-builder.css', [], filemtime( $global_css ) );
		}
		
		// Enqueue global page builder scripts
		$global_js = get_stylesheet_directory() . '/src/assets/scripts/page-builder.js';
		if ( file_exists( $global_js ) ) {
			wp_enqueue_script( 'page-builder-global', get_stylesheet_directory_uri() . '/src/assets/scripts/page-builder.js', [ 'jquery' ], filemtime( $global_js ), true );
		}
	}
}

// Initialize the page builder renderer
new PageBuilderRenderer();